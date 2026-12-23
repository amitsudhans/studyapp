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

class Class5MathsChapter5FarAndNearBoardSet3Seeder extends Seeder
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
            ['name' => 'Chapter 5: Far and Near', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S3] Q1. Which unit is appropriate for the depth of a well (50 ___)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Centimetre (cm)', false],
                    ['Metre (m)', true],
                    ['Millimetre (mm)', false],
                    ['Inch', false],
                ],
                'solution' => "Step 1: Depth of a well is 50 m.\nAnswer: Metre (m)",
            ],
            [
                'name' => '[Board S3] Q2. Which measure equals 750 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 metre 150 cm', true],
                    ['5 metre 40 cm', false],
                    ['2 metre 204 cm', false],
                    ['7 metre 5 cm', false],
                ],
                'solution' => "Step 1: 6 m 150 cm = 600 cm + 150 cm = 750 cm.\nAnswer: 6 metre 150 cm",
            ],
            [
                'name' => '[Board S3] Q3. Compare: 6 m 5 cm ___ 6 m 50 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['>', false],
                    ['<', true],
                    ['=', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 605 cm < 650 cm.\nAnswer: <",
            ],
            [
                'name' => '[Board S3] Q4. On page 58, the height of which statue is half the height of the Statue of Unity (182 m)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Statue of Liberty (93 m)', false],
                    ['The Motherland Calls, Russia (91 m)', true],
                    ['Guanyin of Nanshan (108 m)', false],
                    ['Christ the Redeemer (38 m)', false],
                ],
                'solution' => "Step 1: 182 ÷ 2 = 91 m (The Motherland Calls).\nAnswer: The Motherland Calls, Russia (91 m)",
            ],
            [
                'name' => '[Board S3] Q5. How many 10 m ropes are needed to make 1 km (1,000 m)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', false],
                    ['50', false],
                    ['100', true],
                    ['1,000', false],
                ],
                'solution' => "Step 1: 1,000 ÷ 10 = 100 ropes.\nAnswer: 100",
            ],
            [
                'name' => '[Board S3] Q6. In a 3-km race, how many red flags are needed if red and blue flags alternate every 50 m?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', false],
                    ['30', true],
                    ['50', false],
                    ['60', false],
                ],
                'solution' => "Step 1: 3,000 ÷ 50 = 60 flags total → 30 red and 30 blue.\nAnswer: 30",
            ],
            [
                'name' => '[Board S3] Q7. From the Vivek Express table (page 60), what is the distance between Guwahati (556 km) and Coimbatore JN (3,675 km)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,019 km', false],
                    ['3,119 km', true],
                    ['3,219 km', false],
                    ['4,231 km', false],
                ],
                'solution' => "Step 1: 3,675 − 556 = 3,119 km.\nAnswer: 3,119 km",
            ],
            [
                'name' => '[Board S3] Q8. What is 3 cm 6 mm in millimetres?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36 mm', true],
                    ['63 mm', false],
                    ['306 mm', false],
                    ['3.6 mm', false],
                ],
                'solution' => "Step 1: 3 × 10 + 6 = 36 mm.\nAnswer: 36 mm",
            ],
            [
                'name' => '[Board S3] Q9. Convert 514 mm into cm and mm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 cm 14 mm', false],
                    ['51 cm 4 mm', true],
                    ['514 cm', false],
                    ['50 cm 14 mm', false],
                ],
                'solution' => "Step 1: 510 mm + 4 mm = 51 cm 4 mm.\nAnswer: 51 cm 4 mm",
            ],
            [
                'name' => '[Board S3] Q10. Convert 20 m 12 cm into centimetres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['212 cm', false],
                    ['2,012 cm', true],
                    ['2,120 cm', false],
                    ['20,012 cm', false],
                ],
                'solution' => "Step 1: 20 × 100 + 12 = 2,012 cm.\nAnswer: 2,012 cm",
            ],
            [
                'name' => '[Board S3] Q11. Convert 6,870 m into km and m.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['68 km 70 m', false],
                    ['6 km 870 m', true],
                    ['6 km 87 m', false],
                    ['60 km 870 m', false],
                ],
                'solution' => "Step 1: 6,000 m + 870 m = 6 km 870 m.\nAnswer: 6 km 870 m",
            ],
            [
                'name' => '[Board S3] Q12. Find the difference between 11 mm and 1 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 mm', true],
                    ['10 mm', false],
                    ['9 mm', false],
                    ['11 mm', false],
                ],
                'solution' => "Step 1: 1 cm = 10 mm; 11 − 10 = 1 mm.\nAnswer: 1 mm",
            ],
            [
                'name' => '[Board S3] Q13. Find the difference between 20 cm and 201 mm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 mm', true],
                    ['10 mm', false],
                    ['181 mm', false],
                    ['20 mm', false],
                ],
                'solution' => "Step 1: 20 cm = 200 mm; 201 − 200 = 1 mm.\nAnswer: 1 mm",
            ],
            [
                'name' => '[Board S3] Q14. What is the cost of 40 m of bag cloth if 5 m costs ₹100?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹400', false],
                    ['₹800', true],
                    ['₹1,000', false],
                    ['₹2,000', false],
                ],
                'solution' => "Step 1: ₹20/m × 40 m = ₹800.\nAnswer: ₹800",
            ],
            [
                'name' => '[Board S3] Q15. Anita needs 1 m of thread for a 50 cm sari border. How much thread does she need for a 5 m sari border?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 m', false],
                    ['10 m', true],
                    ['15 m', false],
                    ['50 m', false],
                ],
                'solution' => "Step 1: 5 m = 10 × 50 cm, so 10 m thread.\nAnswer: 10 m",
            ],
            [
                'name' => '[Board S3] Q16. On a double number line for cm and mm, 320 mm equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 cm', false],
                    ['32 cm', true],
                    ['320 cm', false],
                    ['3.2 mm', false],
                ],
                'solution' => "Step 1: 320 ÷ 10 = 32 cm.\nAnswer: 32 cm",
            ],
            [
                'name' => '[Board S3] Q17. One inch is equal to:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 cm 5 mm', false],
                    ['2 cm 5 mm', true],
                    ['3 cm 5 mm', false],
                    ['10 cm', false],
                ],
                'solution' => "Step 1: Page 68 states 1 inch = 2 cm 5 mm.\nAnswer: 2 cm 5 mm",
            ],
            [
                'name' => '[Board S3] Q18. What is 100 cm equal to?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 mm', false],
                    ['1 m', true],
                    ['1 km', false],
                    ['10 m', false],
                ],
                'solution' => "Step 1: 100 cm = 1 m.\nAnswer: 1 m",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): 238 cm is equal to 138 cm + 1 m.\nReason (R): 1 m = 100 cm, and 138 cm + 100 cm = 238 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 138 + 100 = 238 cm.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): Adding 1 mm marks between centimetre marks on a scale increases precision.\nReason (R): Each centimetre is divided into 10 equal parts of 1 mm, allowing measurement of smaller lengths.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 1 cm = 10 mm gives finer measurement precision.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Write the unit (m or cm) for: (a) Height of India Gate (42 ___); and (b) Distance between two buttons on a shirt (5 ___).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) m; (b) cm', true],
                    ['(a) cm; (b) m', false],
                    ['(a) m; (b) m', false],
                    ['(a) cm; (b) cm', false],
                ],
                'solution' => "Step 1: India Gate = 42 m; buttons = 5 cm.\nAnswer: (a) m; (b) cm",
            ],
            [
                'name' => '[Board S3] Q22. Convert: (a) 8 cm 3 mm into mm; and (b) 67 mm into cm and mm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 83 mm; (b) 6 cm 7 mm', true],
                    ['(a) 803 mm; (b) 6 cm 7 mm', false],
                    ['(a) 83 mm; (b) 7 cm 6 mm', false],
                    ['(a) 38 mm; (b) 60 cm 7 mm', false],
                ],
                'solution' => "Step 1: 8×10+3 = 83 mm; 67 mm = 6 cm 7 mm.\nAnswer: (a) 83 mm; (b) 6 cm 7 mm",
            ],
            [
                'name' => '[Board S3] Q23. Find the difference between: (a) 2 m and 245 cm; and (b) 5,678 m and 6 km.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 45 cm; (b) 322 m', true],
                    ['(a) 55 cm; (b) 422 m', false],
                    ['(a) 45 cm; (b) 332 m', false],
                    ['(a) 243 cm; (b) 322 m', false],
                ],
                'solution' => "Step 1: 245−200 = 45 cm; 6,000−5,678 = 322 m.\nAnswer: (a) 45 cm; (b) 322 m",
            ],
            [
                'name' => '[Board S3] Q24. Add 3 m 75 cm and 2 m 25 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6 m', true],
                    ['5 m 50 cm', false],
                    ['5 m', false],
                    ['6 m 50 cm', false],
                ],
                'solution' => "Step 1: 3 m 75 cm + 2 m 25 cm = 6 m.\nAnswer: 6 m",
            ],
            [
                'name' => '[Board S3] Q25. Divide 12 km 600 m equally into 6 parts.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 km 100 m', true],
                    ['2 km 10 m', false],
                    ['2 km 600 m', false],
                    ['3 km 100 m', false],
                ],
                'solution' => "Step 1: 12 km ÷ 6 = 2 km; 600 m ÷ 6 = 100 m.\nAnswer: 2 km 100 m",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Fill in the cm–mm double number line (page 63a): 7 cm = ___ mm, 15 cm = ___ mm, ___ cm = 250 mm, ___ cm = 450 mm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['70 mm, 150 mm, 25 cm, 45 cm', true],
                    ['700 mm, 1500 mm, 25 cm, 45 cm', false],
                    ['70 mm, 150 mm, 2.5 cm, 4.5 cm', false],
                    ['7 mm, 15 mm, 25 cm, 45 cm', false],
                ],
                'solution' => "Step 1: Multiply cm by 10 to get mm; divide mm by 10 to get cm.\nAnswer: 70 mm, 150 mm, 25 cm, 45 cm",
            ],
            [
                'name' => '[Board S3] Q27. Complete the 1 km rope table (page 59) for: (a) 1,000 m; (b) 100 m; (c) 10 m; (d) 200 m; (e) 500 m; and (f) 250 m.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1, 10, 100, 5, 2, 4 ropes', true],
                    ['1, 100, 10, 5, 2, 4 ropes', false],
                    ['1, 10, 100, 4, 2, 5 ropes', false],
                    ['10, 100, 1000, 5, 2, 4 ropes', false],
                ],
                'solution' => "Step 1: Divide 1,000 m by each rope length.\nAnswer: 1, 10, 100, 5, 2, 4 ropes",
            ],
            [
                'name' => '[Board S3] Q28. Convert: (a) 9,108 cm to m and cm; (b) 29 km 30 m to m; and (c) 32 km 359 m to m.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 91 m 8 cm; (b) 29,030 m; (c) 32,359 m', true],
                    ['(a) 9 m 108 cm; (b) 2,930 m; (c) 3,259 m', false],
                    ['(a) 91 m 80 cm; (b) 29,300 m; (c) 32,359 m', false],
                    ['(a) 91 m 8 cm; (b) 29,003 m; (c) 32,590 m', false],
                ],
                'solution' => "Step 1: 91 m 8 cm; 29,030 m; 32,359 m.\nAnswer: (a) 91 m 8 cm; (b) 29,030 m; (c) 32,359 m",
            ],
            [
                'name' => '[Board S3] Q29. Using the Vivek Express table (page 60), find: (a) Dimapur (306 km) to Guwahati (556 km); and (b) Jalpaiguri Road (983 km) to Bhubaneswar (2,007 km).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 250 km; (b) 1,024 km', true],
                    ['(a) 250 km; (b) 1,124 km', false],
                    ['(a) 350 km; (b) 1,024 km', false],
                    ['(a) 150 km; (b) 924 km', false],
                ],
                'solution' => "Step 1: 556 − 306 = 250 km; 2,007 − 983 = 1,024 km.\nAnswer: (a) 250 km; (b) 1,024 km",
            ],
            [
                'name' => '[Board S3] Q30. Explain why 6 km 1,480 m is bigger than 7 km 479 m, and find their difference.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1,480 m = 1 km 480 m, so 6 km 1,480 m = 7 km 480 m = 7,480 m, which is 1 m greater than 7,479 m', true],
                    ['7 km 479 m is bigger by 1 m', false],
                    ['6 km 1,480 m is bigger by 1,001 m', false],
                    ['Both are equal', false],
                ],
                'solution' => "Step 1: Convert both to metres: 7,480 m vs 7,479 m.\nAnswer: 1,480 m = 1 km 480 m, so 6 km 1,480 m = 7 km 480 m = 7,480 m, which is 1 m greater than 7,479 m",
            ],
            [
                'name' => '[Board S3] Q31. Anita needs 1 m of thread for a 50 cm sari border, and 1 m costs ₹50. How much thread and money does she need for a 5 m sari border?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['10 m of thread; ₹500', true],
                    ['5 m of thread; ₹250', false],
                    ['10 m of thread; ₹250', false],
                    ['20 m of thread; ₹1,000', false],
                ],
                'solution' => "Step 1: 5 m = 10 × 50 cm → 10 m thread; 10 × ₹50 = ₹500.\nAnswer: 10 m of thread; ₹500",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Solve all 4 length word problems: (a) Saji’s walk (3 km 450 m + 4 km 650 m); (b) Cable left (63 m − 16 m 75 cm); (c) Bhopal–Sanchi minus waterfall (48 km 700 m − 17 km 900 m); and (d) Gulmarg Gondola (2 km 300 m + 2 km 650 m).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 8 km 100 m; (b) 46 m 25 cm; (c) 30 km 800 m; (d) 4 km 950 m', true],
                    ['(a) 7 km 100 m; (b) 47 m 25 cm; (c) 31 km 800 m; (d) 4 km 950 m', false],
                    ['(a) 8 km 100 m; (b) 46 m 75 cm; (c) 30 km 200 m; (d) 5 km 950 m', false],
                    ['(a) 8 km 200 m; (b) 46 m 25 cm; (c) 30 km 800 m; (d) 4 km 850 m', false],
                ],
                'solution' => "Step 1: Solve each using unit conversion or column regrouping.\nAnswer: (a) 8 km 100 m; (b) 46 m 25 cm; (c) 30 km 800 m; (d) 4 km 950 m",
            ],
            [
                'name' => '[Board S3] Q33. Circle the bigger length and find the difference for all 7 pairs on page 66 Q4: (a) 11 mm & 1 cm; (b) 26 mm & 2 cm; (c) 20 cm & 201 mm; (d) 1,020 mm & 1 m; (e) 2 m & 245 cm; (f) 5,678 m & 6 km; (g) 6 km 1,480 m & 7 km 479 m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 11 mm (1 mm); (b) 26 mm (6 mm); (c) 201 mm (1 mm); (d) 1,020 mm (20 mm); (e) 245 cm (45 cm); (f) 6 km (322 m); (g) 6 km 1,480 m (1 m)', true],
                    ['(a) 1 cm (1 mm); (b) 2 cm (6 mm); (c) 20 cm (1 mm); (d) 1 m (20 mm); (e) 2 m (45 cm); (f) 5,678 m (322 m); (g) 7 km 479 m (1 m)', false],
                    ['All first values are bigger', false],
                    ['All second values are bigger', false],
                ],
                'solution' => "Step 1: Convert each pair to the same unit before subtracting.\nAnswer: (a) 11 mm (1 mm); (b) 26 mm (6 mm); (c) 201 mm (1 mm); (d) 1,020 mm (20 mm); (e) 245 cm (45 cm); (f) 6 km (322 m); (g) 6 km 1,480 m (1 m)",
            ],
            [
                'name' => '[Board S3] Q34. For the 3-km race (page 60), explain the exact counts and positions for: (a) water stations every 500 m; (b) children every 300 m; and (c) alternating red and blue flags every 50 m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 6 stations (500, 1000, 1500, 2000, 2500, 3000 m); (b) 10 children (300, 600, ..., 3000 m); (c) 60 flags (30 red, 30 blue)', true],
                    ['(a) 5 stations; (b) 9 children; (c) 30 flags (15 red, 15 blue)', false],
                    ['(a) 6 stations; (b) 10 children; (c) 30 flags (15 red, 15 blue)', false],
                    ['(a) 10 stations; (b) 6 children; (c) 60 red, 60 blue', false],
                ],
                'solution' => "Step 1: 3000÷500=6; 3000÷300=10; 3000÷50=60 (30 red + 30 blue).\nAnswer: (a) 6 stations (500, 1000, 1500, 2000, 2500, 3000 m); (b) 10 children (300, 600, ..., 3000 m); (c) 60 flags (30 red, 30 blue)",
            ],
            [
                'name' => '[Board S3] Q35. Using the World’s Tallest Statues (page 58), arrange all 6 statues in descending order of height and find the difference between the tallest (182 m) and shortest (38 m).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Unity (182 m) > Buddha (128 m) > Guanyin (108 m) > Liberty (93 m) > Motherland Calls (91 m) > Redeemer (38 m); Diff = 144 m', true],
                    ['Unity > Guanyin > Buddha > Liberty > Motherland Calls > Redeemer; Diff = 144 m', false],
                    ['Unity > Buddha > Guanyin > Motherland Calls > Liberty > Redeemer; Diff = 154 m', false],
                    ['Redeemer < Motherland Calls < Liberty < Guanyin < Buddha < Unity; Diff = 89 m', false],
                ],
                'solution' => "Step 1: 182 > 128 > 108 > 93 > 91 > 38; 182 − 38 = 144 m.\nAnswer: Unity (182 m) > Buddha (128 m) > Guanyin (108 m) > Liberty (93 m) > Motherland Calls (91 m) > Redeemer (38 m); Diff = 144 m",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Cloth & Shirts (Pages 66–67):\nA tailor uses 1 m 80 cm cloth per shirt for 20 children. A bag shop sells cloth at ₹100 for 5 m.\n(i) How much cloth does the tailor need for 20 shirts?\n(ii) How much would 20 m of bag cloth cost at ₹100 for 5 m?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 36 m; (ii) ₹400', true],
                    ['(i) 36 m; (ii) ₹200', false],
                    ['(i) 26 m; (ii) ₹400', false],
                    ['(i) 38 m; (ii) ₹800', false],
                ],
                'solution' => "Step 1: 20 × 1 m 80 cm = 36 m.\nStep 2: 20 m × ₹20/m = ₹400.\nAnswer: (i) 36 m; (ii) ₹400",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Sari & Stoles (Pages 57–58):\nShikha and Sonu measure saris and stoles in cm and m: 240 cm, 404 cm, 540 cm.\n(i) Express 540 cm in m and cm.\n(ii) Which of these equals 2 m 204 cm?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 5 m 40 cm; (ii) 404 cm', true],
                    ['(i) 5 m 4 cm; (ii) 240 cm', false],
                    ['(i) 5 m 40 cm; (ii) 240 cm', false],
                    ['(i) 4 m 50 cm; (ii) 540 cm', false],
                ],
                'solution' => "Step 1: 540 cm = 5 m 40 cm.\nStep 2: 2 m 204 cm = 200 + 204 = 404 cm.\nAnswer: (i) 5 m 40 cm; (ii) 404 cm",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Inches & Feet (Page 68):\nA ruler shows both centimetres and inches. 1 inch = 2 cm 5 mm, and 1 foot = 12 inches or 30 cm.\n(i) How many millimetres are in 1 inch?\n(ii) How many centimetres are in 2 feet?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 25 mm; (ii) 60 cm', true],
                    ['(i) 250 mm; (ii) 60 cm', false],
                    ['(i) 25 mm; (ii) 24 cm', false],
                    ['(i) 15 mm; (ii) 30 cm', false],
                ],
                'solution' => "Step 1: 2 cm 5 mm = 25 mm.\nStep 2: 2 × 30 cm = 60 cm.\nAnswer: (i) 25 mm; (ii) 60 cm",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Far and Near, Board Set-3',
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
