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

class Class5MathsChapter6TheDairyFarmBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Which multiplication arrangement of 60 buttermilk pouches is shown on page 70?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 × 2 = 60', true],
                    ['30 × 3 = 90', false],
                    ['25 × 2 = 50', false],
                    ['15 × 3 = 45', false],
                ],
                'solution' => "Step 1: Page 70 shows 30 × 2 = 60.\nAnswer: 30 × 2 = 60",
            ],
            [
                'name' => '[Board S3] Q2. What happens to the digits of a number when it is multiplied by 100?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Each digit shifts 1 place to the left', false],
                    ['Each digit shifts 2 places to the left (100 times larger)', true],
                    ['Each digit shifts 1 place to the right', false],
                    ['Only the ones digit changes', false],
                ],
                'solution' => "Step 1: Multiplying by 100 shifts each digit two place values to the left.\nAnswer: Each digit shifts 2 places to the left (100 times larger)",
            ],
            [
                'name' => '[Board S3] Q3. Find: 70 × 600.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4,200', false],
                    ['42,000', true],
                    ['420,000', false],
                    ['4,020', false],
                ],
                'solution' => "Step 1: 7 × 6 = 42, followed by three zeros = 42,000.\nAnswer: 42,000",
            ],
            [
                'name' => '[Board S3] Q4. Using doubling and halving, 16 × 45 equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 × 90 = 720', true],
                    ['8 × 45 = 360', false],
                    ['16 × 90 = 1,440', false],
                    ['32 × 90 = 2,880', false],
                ],
                'solution' => "Step 1: Halve 16 → 8 and double 45 → 90: 8 × 90 = 720.\nAnswer: 8 × 90 = 720",
            ],
            [
                'name' => '[Board S3] Q5. Find 75 × 31 using the nearest multiple strategy.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['75 × 30 + 75 = 2,325', true],
                    ['75 × 30 − 75 = 2,175', false],
                    ['75 × 30 + 31 = 2,281', false],
                    ['75 × 30 = 2,250', false],
                ],
                'solution' => "Step 1: 75 × 30 + 75 = 2,250 + 75 = 2,325.\nAnswer: 75 × 30 + 75 = 2,325",
            ],
            [
                'name' => '[Board S3] Q6. Find: 682 × 3.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,046', true],
                    ['2,036', false],
                    ['1,946', false],
                    ['2,146', false],
                ],
                'solution' => "Step 1: 682 × 3 = 2,046.\nAnswer: 2,046",
            ],
            [
                'name' => '[Board S3] Q7. Find: 592 × 5.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,960', true],
                    ['2,860', false],
                    ['3,060', false],
                    ['2,950', false],
                ],
                'solution' => "Step 1: 592 × 5 = 296 × 10 = 2,960.\nAnswer: 2,960",
            ],
            [
                'name' => '[Board S3] Q8. Find: 101 × 22.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,222', true],
                    ['2,202', false],
                    ['2,022', false],
                    ['2,422', false],
                ],
                'solution' => "Step 1: 100×22 + 22 = 2,222.\nAnswer: 2,222",
            ],
            [
                'name' => '[Board S3] Q9. Find: 302 × 13.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,926', true],
                    ['3,906', false],
                    ['3,826', false],
                    ['4,026', false],
                ],
                'solution' => "Step 1: 300×13 + 2×13 = 3,900 + 26 = 3,926.\nAnswer: 3,926",
            ],
            [
                'name' => '[Board S3] Q10. Find: 112 × 23.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,576', true],
                    ['2,476', false],
                    ['2,676', false],
                    ['2,566', false],
                ],
                'solution' => "Step 1: 112 × 23 = 2,576.\nAnswer: 2,576",
            ],
            [
                'name' => '[Board S3] Q11. Which expression has the SAME value as 55 × 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['54 × 10', false],
                    ['55 × 10 − 55', true],
                    ['50 × 9 + 5', false],
                    ['55 × 10 − 9', false],
                ],
                'solution' => "Step 1: 55 × (10 − 1) = 55 × 10 − 55.\nAnswer: 55 × 10 − 55",
            ],
            [
                'name' => '[Board S3] Q12. Using 17 × 23 = 391, what is 18 × 23?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['391 + 17 = 408', false],
                    ['391 + 23 = 414', true],
                    ['391 − 23 = 368', false],
                    ['391 + 18 = 409', false],
                ],
                'solution' => "Step 1: Adding 1 to 17 adds one group of 23: 391 + 23 = 414.\nAnswer: 391 + 23 = 414",
            ],
            [
                'name' => '[Board S3] Q13. What is 28 × 75?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,400', false],
                    ['2,100', true],
                    ['2,800', false],
                    ['1,800', false],
                ],
                'solution' => "Step 1: 28 × 75 = 14 × 150 = 7 × 300 = 2,100.\nAnswer: 2,100",
            ],
            [
                'name' => '[Board S3] Q14. What is 50 × 78?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,900', true],
                    ['3,800', false],
                    ['4,000', false],
                    ['7,800', false],
                ],
                'solution' => "Step 1: 50 × 78 = 100 × 39 = 3,900.\nAnswer: 3,900",
            ],
            [
                'name' => '[Board S3] Q15. On page 85, Lado’s solution for 38 × 150 (1,900 + 3,800 = 5,700) is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Correct', true],
                    ['Incorrect because 38×100 = 380', false],
                    ['Incorrect because 38×50 = 1,800', false],
                    ['Incorrect because 38×150 = 5,600', false],
                ],
                'solution' => "Step 1: 38×50 = 1,900 and 38×100 = 3,800; sum = 5,700.\nAnswer: Correct",
            ],
            [
                'name' => '[Board S3] Q16. Find: 72 × 7.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['494', false],
                    ['504', true],
                    ['514', false],
                    ['484', false],
                ],
                'solution' => "Step 1: 72 × 7 = 490 + 14 = 504.\nAnswer: 504",
            ],
            [
                'name' => '[Board S3] Q17. Find: 66 × 22.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,352', false],
                    ['1,452', true],
                    ['1,552', false],
                    ['1,442', false],
                ],
                'solution' => "Step 1: 66 × 22 = 1,452.\nAnswer: 1,452",
            ],
            [
                'name' => '[Board S3] Q18. Find: 237 × 19.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4,503', true],
                    ['4,403', false],
                    ['4,603', false],
                    ['4,513', false],
                ],
                'solution' => "Step 1: 237×20 − 237 = 4,740 − 237 = 4,503.\nAnswer: 4,503",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): 247 × 8 = 250 × 8 − 24.\nReason (R): 247 is 3 less than 250, so 247 × 8 is 3 × 8 = 24 less than 250 × 8.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: (250 − 3) × 8 = 2,000 − 24 = 1,976.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): 1001 × 5 = 1,000 × 5 + 5.\nReason (R): 1001 = 1,000 + 1, so multiplying by 5 gives 1,000 × 5 + 1 × 5 = 5,005.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Distributive property gives 5,000 + 5 = 5,005.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Find: (a) 40 × 500; and (b) 60 × 300.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 20,000; (b) 18,000', true],
                    ['(a) 2,000; (b) 1,800', false],
                    ['(a) 20,000; (b) 1,800', false],
                    ['(a) 200,000; (b) 18,000', false],
                ],
                'solution' => "Step 1: 40×500=20,000; 60×300=18,000.\nAnswer: (a) 20,000; (b) 18,000",
            ],
            [
                'name' => '[Board S3] Q22. Find: (a) 16 × 4; and (b) 300 × 15.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 64; (b) 4,500', true],
                    ['(a) 64; (b) 450', false],
                    ['(a) 54; (b) 4,500', false],
                    ['(a) 64; (b) 3,500', false],
                ],
                'solution' => "Step 1: 16×4=64; 300×15=4,500.\nAnswer: (a) 64; (b) 4,500",
            ],
            [
                'name' => '[Board S3] Q23. Multiply: (a) 49 × 6; and (b) 86 × 3.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 294; (b) 258', true],
                    ['(a) 284; (b) 248', false],
                    ['(a) 294; (b) 268', false],
                    ['(a) 304; (b) 258', false],
                ],
                'solution' => "Step 1: 49×6=294; 86×3=258.\nAnswer: (a) 294; (b) 258",
            ],
            [
                'name' => '[Board S3] Q24. Find: (a) 309 × 9; and (b) 807 × 5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2,781; (b) 4,035', true],
                    ['(a) 2,791; (b) 4,035', false],
                    ['(a) 2,781; (b) 4,350', false],
                    ['(a) 2,681; (b) 4,035', false],
                ],
                'solution' => "Step 1: 309×9=2,781; 807×5=4,035.\nAnswer: (a) 2,781; (b) 4,035",
            ],
            [
                'name' => '[Board S3] Q25. Without full multiplication, find 67 × 68 (given 67 × 67 = 4,489) and 99 × 99 (given 99 × 100 = 9,900).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4,556 and 9,801', true],
                    ['4,557 and 9,801', false],
                    ['4,556 and 9,999', false],
                    ['4,422 and 9,800', false],
                ],
                'solution' => "Step 1: 4,489+67=4,556; 9,900−99=9,801.\nAnswer: 4,556 and 9,801",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Multiply: (a) 37 × 53; (b) 28 × 79; and (c) 94 × 36.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1,961; (b) 2,212; (c) 3,384', true],
                    ['(a) 1,961; (b) 2,112; (c) 3,384', false],
                    ['(a) 1,861; (b) 2,212; (c) 3,284', false],
                    ['(a) 1,961; (b) 2,212; (c) 3,484', false],
                ],
                'solution' => "Step 1: 37×53=1,961; 28×79=2,212; 94×36=3,384.\nAnswer: (a) 1,961; (b) 2,212; (c) 3,384",
            ],
            [
                'name' => '[Board S3] Q27. Find: (a) 159 × 324; and (b) 143 × 208.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 51,516; (b) 29,744', true],
                    ['(a) 51,416; (b) 29,744', false],
                    ['(a) 51,516; (b) 28,744', false],
                    ['(a) 50,516; (b) 29,644', false],
                ],
                'solution' => "Step 1: 159×324=51,516; 143×208=29,744.\nAnswer: (a) 51,516; (b) 29,744",
            ],
            [
                'name' => '[Board S3] Q28. Find: (a) 455 × 26; (b) 584 × 23; and (c) 128 × 35.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 11,830; (b) 13,432; (c) 4,480', true],
                    ['(a) 11,730; (b) 13,432; (c) 4,480', false],
                    ['(a) 11,830; (b) 13,332; (c) 4,380', false],
                    ['(a) 11,830; (b) 13,432; (c) 4,580', false],
                ],
                'solution' => "Step 1: 455×26=11,830; 584×23=13,432; 128×35=4,480.\nAnswer: (a) 11,830; (b) 13,432; (c) 4,480",
            ],
            [
                'name' => '[Board S3] Q29. Find: (a) 22 × 42; (b) 7 × 52; and (c) 12 × 28 using nearest multiples.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 924; (b) 364; (c) 336', true],
                    ['(a) 914; (b) 364; (c) 336', false],
                    ['(a) 924; (b) 354; (c) 346', false],
                    ['(a) 884; (b) 364; (c) 336', false],
                ],
                'solution' => "Step 1: 880+44=924; 350+14=364; 360−24=336.\nAnswer: (a) 924; (b) 364; (c) 336",
            ],
            [
                'name' => '[Board S3] Q30. Explain three different ways to multiply 18 × 5 to get 90 (page 74).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(1) 9×10 = 90 (halve & double); (2) 10×5 + 8×5 = 50 + 40 = 90; (3) 20×5 − 2×5 = 100 − 10 = 90', true],
                    ['18×5 = 18+5 = 23', false],
                    ['10×5 + 8 = 58', false],
                    ['20×5 + 2×5 = 110', false],
                ],
                'solution' => "Step 1: Halving/doubling, splitting 10+8, and nearest multiple 20−2 all give 90.\nAnswer: (1) 9×10 = 90 (halve & double); (2) 10×5 + 8×5 = 50 + 40 = 90; (3) 20×5 − 2×5 = 100 − 10 = 90",
            ],
            [
                'name' => '[Board S3] Q31. Using 17 × 23 = 391, find: (a) 17 × 24; (b) 17 × 22; and (c) 18 × 23.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 408; (b) 374; (c) 414', true],
                    ['(a) 414; (b) 368; (c) 408', false],
                    ['(a) 408; (b) 374; (c) 408', false],
                    ['(a) 401; (b) 374; (c) 414', false],
                ],
                'solution' => "Step 1: 391+17=408; 391−17=374; 391+23=414.\nAnswer: (a) 408; (b) 374; (c) 414",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Compare the three methods of multiplying 12 × 35 = 420 (Nida’s box method, Kanti’s 4-part method, and John’s 2-part method on pages 77–78).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['All three split 35=30+5 and 12=10+2: Nida & Kanti compute 4 partial products (10, 60, 50, 300 = 420), while John combines rows into 2×35=70 and 10×35=350 (= 420)', true],
                    ['Only Nida gets 420; Kanti and John get 350', false],
                    ['John adds 12 and 35 instead of multiplying', false],
                    ['Kanti’s method only works for 1-digit numbers', false],
                ],
                'solution' => "Step 1: Partial products are identical; John groups pairs for fewer addition steps.\nAnswer: All three split 35=30+5 and 12=10+2: Nida & Kanti compute 4 partial products (10, 60, 50, 300 = 420), while John combines rows into 2×35=70 and 10×35=350 (= 420)",
            ],
            [
                'name' => '[Board S3] Q33. Solve all 4 problems from page 80 Q4: (a) Anjali’s bill for 15 bulbs (₹25) + 12 tube lights (₹34); (b) 28 rice bags at ₹350 each; (c) 86 shelves × 162 books; and (d) Test match runs (twenty-four 4s, eighteen 6s, 234 running, 23 extras).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) ₹783; (b) ₹9,800; (c) 13,932 books; (d) 461 runs', true],
                    ['(a) ₹773; (b) ₹9,800; (c) 13,832 books; (d) 461 runs', false],
                    ['(a) ₹783; (b) ₹9,600; (c) 13,932 books; (d) 438 runs', false],
                    ['(a) ₹793; (b) ₹8,800; (c) 14,932 books; (d) 451 runs', false],
                ],
                'solution' => "Step 1: 375+408=783; 28×350=9,800; 86×162=13,932; 96+108+234+23=461.\nAnswer: (a) ₹783; (b) ₹9,800; (c) 13,932 books; (d) 461 runs",
            ],
            [
                'name' => '[Board S3] Q34. Complete all 4 multiplication patterns on page 90: (a) 1111 × 1111; (b) 45 × 45 and 55 × 55; (c) 11 × 54 and 11 × 82; and (d) 1,234 × 9 + 4.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1,234,321; (b) 2,025 and 3,025; (c) 594 and 902; (d) 11,110', true],
                    ['(a) 123,321; (b) 2,025 and 3,025; (c) 594 and 802; (d) 11,110', false],
                    ['(a) 1,234,321; (b) 2,525 and 3,525; (c) 584 and 902; (d) 11,100', false],
                    ['(a) 1,234,321; (b) 2,025 and 3,025; (c) 594 and 902; (d) 11,111', false],
                ],
                'solution' => "Step 1: Apply each pattern rule.\nAnswer: (a) 1,234,321; (b) 2,025 and 3,025; (c) 594 and 902; (d) 11,110",
            ],
            [
                'name' => '[Board S3] Q35. Solve all 5 easy-way multiplications (page 86 Q2): (a) 16 × 25; (b) 12 × 125; (c) 24 × 250; (d) 36 × 25; and (e) 28 × 75.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 400; (b) 1,500; (c) 6,000; (d) 900; (e) 2,100', true],
                    ['(a) 400; (b) 1,250; (c) 6,000; (d) 800; (e) 2,100', false],
                    ['(a) 300; (b) 1,500; (c) 5,000; (d) 900; (e) 2,000', false],
                    ['(a) 400; (b) 1,500; (c) 6,000; (d) 900; (e) 2,200', false],
                ],
                'solution' => "Step 1: Halve/double or group factors of 2 and 5 to form 100s and 1,000s.\nAnswer: (a) 400; (b) 1,500; (c) 6,000; (d) 900; (e) 2,100",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Republic Day Ground (Page 91):\nAnanya sits with 12 rows in front of her and 17 rows behind her, 18 students to her right and 22 students to her left.\n(i) How many rows and how many students per row are there?\n(ii) What is the total number of students on the ground?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 30 rows and 41 students per row; (ii) 1,230 students', true],
                    ['(i) 29 rows and 40 students per row; (ii) 1,160 students', false],
                    ['(i) 30 rows and 40 students per row; (ii) 1,200 students', false],
                    ['(i) 29 rows and 41 students per row; (ii) 1,189 students', false],
                ],
                'solution' => "Step 1: 12+1+17 = 30 rows; 18+1+22 = 41 students.\nStep 2: 30 × 41 = 1,230 students.\nAnswer: (i) 30 rows and 41 students per row; (ii) 1,230 students",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Ghee Production (Page 83):\nA dairy cooperative sells 1 kg of cow ghee for ₹574 and produces 125 kg in a month.\n(i) How much do they earn from 100 kg of ghee?\n(ii) How much do they earn in total from all 125 kg?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹57,400; (ii) ₹71,750', true],
                    ['(i) ₹5,740; (ii) ₹71,750', false],
                    ['(i) ₹57,400; (ii) ₹68,880', false],
                    ['(i) ₹57,400; (ii) ₹70,750', false],
                ],
                'solution' => "Step 1: 100 × 574 = ₹57,400.\nStep 2: 125 × 574 = ₹71,750.\nAnswer: (i) ₹57,400; (ii) ₹71,750",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Auditorium & Fodder (Page 77):\nA school auditorium has 35 rows of 42 seats each. Maska Cow Farm has 297 cows, each needing 18 kg of fodder per day.\n(i) How many seats are in the auditorium?\n(ii) How much fodder is needed daily for 297 cows?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1,470 seats; (ii) 5,346 kg', true],
                    ['(i) 1,370 seats; (ii) 5,346 kg', false],
                    ['(i) 1,470 seats; (ii) 5,246 kg', false],
                    ['(i) 1,450 seats; (ii) 5,446 kg', false],
                ],
                'solution' => "Step 1: 35 × 42 = 1,470.\nStep 2: 297 × 18 = 5,346 kg.\nAnswer: (i) 1,470 seats; (ii) 5,346 kg",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'The Dairy Farm, Board Set-3',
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
