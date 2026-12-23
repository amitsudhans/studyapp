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

class Class5MathsChapter5FarAndNearBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. Which unit is appropriate for measuring the length of an elephant’s trunk (2 ___)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Centimetre (cm)', false],
                    ['Metre (m)', true],
                    ['Millimetre (mm)', false],
                    ['Kilometre (km)', false],
                ],
                'solution' => "Step 1: An elephant’s trunk is about 2 m.\nAnswer: Metre (m)",
            ],
            [
                'name' => '[Board S5] Q2. Which measure equals 404 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 metre 204 cm', true],
                    ['5 metre 40 cm', false],
                    ['2 metre 4 cm', false],
                    ['2 metre 40 cm', false],
                ],
                'solution' => "Step 1: 2 m 204 cm = 200 cm + 204 cm = 404 cm.\nAnswer: 2 metre 204 cm",
            ],
            [
                'name' => '[Board S5] Q3. Compare: 238 cm ___ 138 cm + 1 m.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['<', false],
                    ['>', false],
                    ['=', true],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 138 cm + 100 cm = 238 cm.\nAnswer: =",
            ],
            [
                'name' => '[Board S5] Q4. What is the difference in height between the tallest statue (Statue of Unity, 182 m) and shortest statue (Christ the Redeemer, 38 m) on page 58?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['134 m', false],
                    ['144 m', true],
                    ['154 m', false],
                    ['89 m', false],
                ],
                'solution' => "Step 1: 182 − 38 = 144 m.\nAnswer: 144 m",
            ],
            [
                'name' => '[Board S5] Q5. How many 250 m ropes are needed to make 1 km?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['4', true],
                    ['5', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 1,000 ÷ 250 = 4 ropes.\nAnswer: 4",
            ],
            [
                'name' => '[Board S5] Q6. In a 3-km race, red and blue flags are placed alternately every 50 m. How many total flags are needed till the finish line?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', false],
                    ['50', false],
                    ['60', true],
                    ['100', false],
                ],
                'solution' => "Step 1: 3,000 ÷ 50 = 60 flags.\nAnswer: 60",
            ],
            [
                'name' => '[Board S5] Q7. From the Vivek Express table (page 60), what is the distance between Bhubaneswar (2,007 km) and Jalpaiguri Road (983 km)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,024 km', true],
                    ['1,124 km', false],
                    ['924 km', false],
                    ['1,014 km', false],
                ],
                'solution' => "Step 1: 2,007 − 983 = 1,024 km.\nAnswer: 1,024 km",
            ],
            [
                'name' => '[Board S5] Q8. On a ruler, 5 cm 5 mm equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['55 mm', true],
                    ['505 mm', false],
                    ['5.5 mm', false],
                    ['10 mm', false],
                ],
                'solution' => "Step 1: 5 × 10 + 5 = 55 mm.\nAnswer: 55 mm",
            ],
            [
                'name' => '[Board S5] Q9. On the cm–mm double number line (page 63a), 450 mm equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4.5 cm', false],
                    ['45 cm', true],
                    ['450 cm', false],
                    ['4,500 cm', false],
                ],
                'solution' => "Step 1: 450 ÷ 10 = 45 cm.\nAnswer: 45 cm",
            ],
            [
                'name' => '[Board S5] Q10. On the m–cm double number line (page 63b), 1,200 cm equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.2 m', false],
                    ['12 m', true],
                    ['120 m', false],
                    ['1,200 m', false],
                ],
                'solution' => "Step 1: 1,200 ÷ 100 = 12 m.\nAnswer: 12 m",
            ],
            [
                'name' => '[Board S5] Q11. On the km–m double number line (page 63c), 41,000 m equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4.1 km', false],
                    ['41 km', true],
                    ['410 km', false],
                    ['4,100 km', false],
                ],
                'solution' => "Step 1: 41,000 ÷ 1,000 = 41 km.\nAnswer: 41 km",
            ],
            [
                'name' => '[Board S5] Q12. What is 50 cm written in metres?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2 m (0.5 m)', true],
                    ['5 m', false],
                    ['50 m', false],
                    ['1/4 m', false],
                ],
                'solution' => "Step 1: 50 cm is half of 100 cm (1 m), i.e., 1/2 m or 0.5 m.\nAnswer: 1/2 m (0.5 m)",
            ],
            [
                'name' => '[Board S5] Q13. Saji walked 3,450 m in the morning and 4,650 m in the evening. What is the total distance in metres?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7,100 m', false],
                    ['8,100 m', true],
                    ['8,000 m', false],
                    ['9,100 m', false],
                ],
                'solution' => "Step 1: 3,450 + 4,650 = 8,100 m.\nAnswer: 8,100 m",
            ],
            [
                'name' => '[Board S5] Q14. Electricians had 63 m of cable and used 1,675 cm. How many centimetres of cable remain?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4,625 cm', true],
                    ['4,725 cm', false],
                    ['4,525 cm', false],
                    ['5,625 cm', false],
                ],
                'solution' => "Step 1: 6,300 − 1,675 = 4,625 cm.\nAnswer: 4,625 cm",
            ],
            [
                'name' => '[Board S5] Q15. Which is bigger: 6 km or 5,678 m, and by how much?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 km by 322 m', true],
                    ['5,678 m by 322 m', false],
                    ['6 km by 422 m', false],
                    ['6 km by 332 m', false],
                ],
                'solution' => "Step 1: 6,000 − 5,678 = 322 m.\nAnswer: 6 km by 322 m",
            ],
            [
                'name' => '[Board S5] Q16. On the bag cloth double number line (₹100 for 5 m), what is the cost of 10 m of cloth?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹150', false],
                    ['₹200', true],
                    ['₹400', false],
                    ['₹500', false],
                ],
                'solution' => "Step 1: 10 m = 2 × 5 m → 2 × ₹100 = ₹200.\nAnswer: ₹200",
            ],
            [
                'name' => '[Board S5] Q17. One foot equals 12 inches. How many centimetres is 1 foot (page 68)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 cm', false],
                    ['25 cm', false],
                    ['30 cm', true],
                    ['36 cm', false],
                ],
                'solution' => "Step 1: Page 68 states 1 foot = 12 inches or 30 cm.\nAnswer: 30 cm",
            ],
            [
                'name' => '[Board S5] Q18. Convert 32 km 359 m into metres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,259 m', false],
                    ['32,359 m', true],
                    ['32,590 m', false],
                    ['323,590 m', false],
                ],
                'solution' => "Step 1: 32,000 + 359 = 32,359 m.\nAnswer: 32,359 m",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): 5,792 cm equals 57 m 92 cm.\nReason (R): 100 cm = 1 m, so 5,700 cm = 57 m and 92 cm remains.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 5,700 + 92 cm = 57 m 92 cm.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): 11 mm is greater than 1 cm.\nReason (R): 1 cm = 10 mm, and 11 mm > 10 mm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 11 mm − 10 mm = 1 mm.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Convert: (a) 234 cm into mm; and (b) 397 m into cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2,340 mm; (b) 39,700 cm', true],
                    ['(a) 234 mm; (b) 3,970 cm', false],
                    ['(a) 2,340 mm; (b) 3,970 cm', false],
                    ['(a) 23,400 mm; (b) 39,700 cm', false],
                ],
                'solution' => "Step 1: 234×10 = 2,340 mm; 397×100 = 39,700 cm.\nAnswer: (a) 2,340 mm; (b) 39,700 cm",
            ],
            [
                'name' => '[Board S5] Q22. Convert: (a) 34 km into m; and (b) 6,870 m into km and m.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 34,000 m; (b) 6 km 870 m', true],
                    ['(a) 3,400 m; (b) 68 km 70 m', false],
                    ['(a) 34,000 m; (b) 6 km 87 m', false],
                    ['(a) 340,000 m; (b) 6 km 870 m', false],
                ],
                'solution' => "Step 1: 34×1,000 = 34,000 m; 6,870 m = 6 km 870 m.\nAnswer: (a) 34,000 m; (b) 6 km 870 m",
            ],
            [
                'name' => '[Board S5] Q23. Compare using <, =, or >: (a) 55 cm + 200 cm ___ 200 cm + 54 cm; (b) 6 m 5 cm ___ 6 m 50 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) > ; (b) <', true],
                    ['(a) < ; (b) >', false],
                    ['(a) = ; (b) <', false],
                    ['(a) > ; (b) =', false],
                ],
                'solution' => "Step 1: 255 > 254; 605 < 650.\nAnswer: (a) > ; (b) <",
            ],
            [
                'name' => '[Board S5] Q24. Find the difference between 20 cm and 201 mm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1 mm (201 mm is bigger)', true],
                    ['10 mm', false],
                    ['181 mm', false],
                    ['20 mm', false],
                ],
                'solution' => "Step 1: 20 cm = 200 mm; 201 − 200 = 1 mm.\nAnswer: 1 mm (201 mm is bigger)",
            ],
            [
                'name' => '[Board S5] Q25. A 12 km 600 m road is laid equally in 6 days. Find the length laid each day.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 km 100 m', true],
                    ['2 km 10 m', false],
                    ['2 km 600 m', false],
                    ['3 km 100 m', false],
                ],
                'solution' => "Step 1: 12,600 ÷ 6 = 2,100 m = 2 km 100 m.\nAnswer: 2 km 100 m",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Write the appropriate units (m or cm) for all 6 items on page 57: India Gate (42), handkerchief (40), well depth (50), mobile phone (13), elephant trunk (2), shirt buttons (5).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['India Gate 42 m; handkerchief 40 cm; well 50 m; mobile 13 cm; trunk 2 m; buttons 5 cm', true],
                    ['India Gate 42 cm; handkerchief 40 m; well 50 cm; mobile 13 m; trunk 2 cm; buttons 5 m', false],
                    ['All six are in metres (m)', false],
                    ['All six are in centimetres (cm)', false],
                ],
                'solution' => "Step 1: Large heights/depths/elephant trunk → m; small objects → cm.\nAnswer: India Gate 42 m; handkerchief 40 cm; well 50 m; mobile 13 cm; trunk 2 m; buttons 5 cm",
            ],
            [
                'name' => '[Board S5] Q27. Complete the conversions: (a) 89 mm = ___ cm ___ mm; (b) 20 m 12 cm = ___ cm; and (c) 29 km 30 m = ___ m.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 8 cm 9 mm; (b) 2,012 cm; (c) 29,030 m', true],
                    ['(a) 8 cm 9 mm; (b) 212 cm; (c) 2,930 m', false],
                    ['(a) 9 cm 8 mm; (b) 2,012 cm; (c) 29,300 m', false],
                    ['(a) 8 cm 9 mm; (b) 2,120 cm; (c) 29,030 m', false],
                ],
                'solution' => "Step 1: 8 cm 9 mm; 2,012 cm; 29,030 m.\nAnswer: (a) 8 cm 9 mm; (b) 2,012 cm; (c) 29,030 m",
            ],
            [
                'name' => '[Board S5] Q28. Add or subtract: (a) 3 km 450 m + 4 km 650 m; (b) 2 km 300 m + 2 km 650 m; and (c) 48 km 700 m − 17 km 900 m.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 8 km 100 m; (b) 4 km 950 m; (c) 30 km 800 m', true],
                    ['(a) 7 km 100 m; (b) 4 km 850 m; (c) 31 km 800 m', false],
                    ['(a) 8 km 100 m; (b) 5 km 950 m; (c) 30 km 200 m', false],
                    ['(a) 8 km 200 m; (b) 4 km 950 m; (c) 30 km 800 m', false],
                ],
                'solution' => "Step 1: 8 km 100 m; 4 km 950 m; 30 km 800 m.\nAnswer: (a) 8 km 100 m; (b) 4 km 950 m; (c) 30 km 800 m",
            ],
            [
                'name' => '[Board S5] Q29. Using the Vivek Express table (page 60), find: (a) Dibrugarh to Kanniyakumari; (b) Guwahati (556) to Coimbatore JN (3,675); and (c) Vijayawada (2,800) to Visakhapatnam (2,450).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 4,187 km; (b) 3,119 km; (c) 350 km', true],
                    ['(a) 4,187 km; (b) 3,219 km; (c) 450 km', false],
                    ['(a) 3,675 km; (b) 3,119 km; (c) 350 km', false],
                    ['(a) 4,187 km; (b) 3,019 km; (c) 250 km', false],
                ],
                'solution' => "Step 1: 4,187; 3,675−556=3,119; 2,800−2,450=350.\nAnswer: (a) 4,187 km; (b) 3,119 km; (c) 350 km",
            ],
            [
                'name' => '[Board S5] Q30. Explain why 1 m 80 cm × 20 equals 36 m using two methods (splitting m and cm, or converting to cm).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Splitting: 20×1 m + 20×80 cm = 20 m + 1,600 cm = 20 m + 16 m = 36 m; Converting: 180 cm × 20 = 3,600 cm = 36 m', true],
                    ['20×1 m + 80 cm = 20 m 80 cm', false],
                    ['180 cm × 20 = 360 cm = 3 m 60 cm', false],
                    ['20 × 1.8 = 360 m', false],
                ],
                'solution' => "Step 1: Both methods give 3,600 cm = 36 m.\nAnswer: Splitting: 20×1 m + 20×80 cm = 20 m + 1,600 cm = 20 m + 16 m = 36 m; Converting: 180 cm × 20 = 3,600 cm = 36 m",
            ],
            [
                'name' => '[Board S5] Q31. On the 4×4 operation grid (page 69), each row and column must contain +, −, ×, ÷ without repeating. If row 1 has ÷ in column 1 and + in column 4, what two operations must go in columns 2 and 3 of row 1?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['− and × (in some order)', true],
                    ['+ and ÷', false],
                    ['+ and −', false],
                    ['× and ÷', false],
                ],
                'solution' => "Step 1: Since ÷ and + are already used in row 1, the remaining two signs are − and ×.\nAnswer: − and × (in some order)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Complete all three double number lines from page 63: (a) 15 cm = ___ mm, 320 mm = ___ cm; (b) 4 m = ___ cm, 1,400 cm = ___ m; (c) 25 km = ___ m, 55,000 m = ___ km.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 150 mm, 32 cm; (b) 400 cm, 14 m; (c) 25,000 m, 55 km', true],
                    ['(a) 1,500 mm, 3.2 cm; (b) 40 cm, 140 m; (c) 2,500 m, 550 km', false],
                    ['(a) 150 mm, 32 cm; (b) 400 cm, 140 m; (c) 25,000 m, 5.5 km', false],
                    ['(a) 15 mm, 320 cm; (b) 400 cm, 14 m; (c) 25,000 m, 55 km', false],
                ],
                'solution' => "Step 1: Use ×10 (cm→mm), ×100 (m→cm), ×1,000 (km→m).\nAnswer: (a) 150 mm, 32 cm; (b) 400 cm, 14 m; (c) 25,000 m, 55 km",
            ],
            [
                'name' => '[Board S5] Q33. Solve all 5 conversions from page 64: (a) 5,792 cm = ___ m ___ cm; (b) 9,108 cm = ___ m ___ cm; (c) 6,870 m = ___ km ___ m; (d) 10,552 m = ___ km ___ m; and (e) 32 km 359 m = ___ m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 57 m 92 cm; (b) 91 m 8 cm; (c) 6 km 870 m; (d) 10 km 552 m; (e) 32,359 m', true],
                    ['(a) 5 m 792 cm; (b) 9 m 108 cm; (c) 68 km 70 m; (d) 1 km 552 m; (e) 3,259 m', false],
                    ['(a) 57 m 92 cm; (b) 91 m 80 cm; (c) 6 km 87 m; (d) 10 km 552 m; (e) 32,359 m', false],
                    ['(a) 579 m 2 cm; (b) 91 m 8 cm; (c) 6 km 870 m; (d) 105 km 52 m; (e) 32,359 m', false],
                ],
                'solution' => "Step 1: Separate hundreds for m/cm and thousands for km/m.\nAnswer: (a) 57 m 92 cm; (b) 91 m 8 cm; (c) 6 km 870 m; (d) 10 km 552 m; (e) 32,359 m",
            ],
            [
                'name' => '[Board S5] Q34. For the 3-km race (page 60), find: (a) water stations every 500 m (count & positions); (b) children every 300 m (count & last position); and (c) red and blue flags placed alternately every 50 m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 6 stations (500 to 3000 m); (b) 10 children (last at 3000 m); (c) 60 flags total (30 red, 30 blue)', true],
                    ['(a) 5 stations; (b) 9 children; (c) 30 flags (15 red, 15 blue)', false],
                    ['(a) 6 stations; (b) 10 children; (c) 50 flags (25 red, 25 blue)', false],
                    ['(a) 10 stations; (b) 6 children; (c) 60 red, 60 blue', false],
                ],
                'solution' => "Step 1: 3000÷500=6; 3000÷300=10; 3000÷50=60 (30 red + 30 blue).\nAnswer: (a) 6 stations (500 to 3000 m); (b) 10 children (last at 3000 m); (c) 60 flags total (30 red, 30 blue)",
            ],
            [
                'name' => '[Board S5] Q35. Solve these 4 cloth & road problems (pages 66–67): (a) 20 shirts × 1 m 80 cm; (b) 40 m of bag cloth at ₹100 for 5 m; (c) Anita’s thread and cost for a 5 m sari border (1 m per 50 cm, ₹50/m); and (d) 12 km 600 m road ÷ 6 days.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 36 m; (b) ₹800; (c) 10 m thread, ₹500; (d) 2 km 100 m', true],
                    ['(a) 26 m; (b) ₹400; (c) 5 m thread, ₹250; (d) 2 km 10 m', false],
                    ['(a) 36 m; (b) ₹1,000; (c) 10 m thread, ₹250; (d) 2 km 600 m', false],
                    ['(a) 38 m; (b) ₹800; (c) 20 m thread, ₹1,000; (d) 2 km 100 m', false],
                ],
                'solution' => "Step 1: Compute each quantity step-by-step.\nAnswer: (a) 36 m; (b) ₹800; (c) 10 m thread, ₹500; (d) 2 km 100 m",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Tallest Statues Comparison (Page 58):\nStatue of Unity is 182 m, Spring Temple Buddha is 128 m, Statue of Liberty is 93 m, and The Motherland Calls is 91 m.\n(i) How much taller is Statue of Unity than Statue of Liberty?\n(ii) Which two statues differ in height by only 2 m?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 89 m; (ii) Statue of Liberty (93 m) and The Motherland Calls (91 m)', true],
                    ['(i) 91 m; (ii) Statue of Unity and Spring Temple Buddha', false],
                    ['(i) 89 m; (ii) Spring Temple Buddha and Guanyin', false],
                    ['(i) 79 m; (ii) Statue of Liberty and Christ the Redeemer', false],
                ],
                'solution' => "Step 1: 182 − 93 = 89 m.\nStep 2: 93 − 91 = 2 m.\nAnswer: (i) 89 m; (ii) Statue of Liberty (93 m) and The Motherland Calls (91 m)",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Electricians’ Cable & Rani’s Ribbons (Pages 65–66):\nElectricians have 63 m of cable and use 16 m 75 cm in the first room. Rani has two ribbon rolls of 3 m 75 cm and 2 m 25 cm.\n(i) How much cable is left with the electricians?\n(ii) What is the total length of Rani’s ribbons?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 46 m 25 cm; (ii) 6 m', true],
                    ['(i) 47 m 25 cm; (ii) 5 m', false],
                    ['(i) 46 m 75 cm; (ii) 6 m', false],
                    ['(i) 45 m 25 cm; (ii) 5 m 50 cm', false],
                ],
                'solution' => "Step 1: 63 m − 16 m 75 cm = 46 m 25 cm.\nStep 2: 3 m 75 cm + 2 m 25 cm = 6 m.\nAnswer: (i) 46 m 25 cm; (ii) 6 m",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Comparing Mixed Units (Page 66 Q4):\nStudents compare 6 km 1,480 m with 7 km 479 m, and 5,678 m with 6 km.\n(i) Between 6 km 1,480 m and 7 km 479 m, which is larger and by how much?\n(ii) Between 5,678 m and 6 km, which is larger and by how much?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 6 km 1,480 m by 1 m; (ii) 6 km by 322 m', true],
                    ['(i) 7 km 479 m by 1 m; (ii) 6 km by 322 m', false],
                    ['(i) 6 km 1,480 m by 1,001 m; (ii) 6 km by 422 m', false],
                    ['(i) 6 km 1,480 m by 1 m; (ii) 5,678 m by 322 m', false],
                ],
                'solution' => "Step 1: 7,480 m − 7,479 m = 1 m.\nStep 2: 6,000 m − 5,678 m = 322 m.\nAnswer: (i) 6 km 1,480 m by 1 m; (ii) 6 km by 322 m",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Far and Near, Board Set-5',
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
