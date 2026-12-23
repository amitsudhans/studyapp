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

class Class5MathsChapter5FarAndNearBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. Which unit is appropriate for measuring the height of India Gate (42 ___)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Centimetre (cm)', false],
                    ['Metre (m)', true],
                    ['Millimetre (mm)', false],
                    ['Kilometre (km)', false],
                ],
                'solution' => "Step 1: India Gate is 42 m tall.\nAnswer: Metre (m)",
            ],
            [
                'name' => '[Board S1] Q2. Which measure is equal to 240 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 metre 4 cm', false],
                    ['2 metre 40 cm', true],
                    ['24 metre', false],
                    ['2 metre 400 cm', false],
                ],
                'solution' => "Step 1: 240 cm = 200 cm + 40 cm = 2 m 40 cm.\nAnswer: 2 metre 40 cm",
            ],
            [
                'name' => '[Board S1] Q3. Compare 456 cm ___ 5 m.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['>', false],
                    ['<', true],
                    ['=', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 5 m = 500 cm, and 456 cm < 500 cm.\nAnswer: <",
            ],
            [
                'name' => '[Board S1] Q4. What is the difference in height between the Statue of Unity (182 m) and the Statue of Liberty (93 m)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['79 m', false],
                    ['89 m', true],
                    ['91 m', false],
                    ['99 m', false],
                ],
                'solution' => "Step 1: 182 − 93 = 89 m.\nAnswer: 89 m",
            ],
            [
                'name' => '[Board S1] Q5. How many 200 m ropes are needed to make 1 km (1,000 m)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['4', false],
                    ['5', true],
                    ['10', false],
                ],
                'solution' => "Step 1: 1,000 ÷ 200 = 5 ropes.\nAnswer: 5",
            ],
            [
                'name' => '[Board S1] Q6. In a 3-km race, water stations are placed after every 500 m. How many water stations are set up?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', false],
                    ['6', true],
                    ['8', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 3 km = 3,000 m; 3,000 ÷ 500 = 6 water stations.\nAnswer: 6",
            ],
            [
                'name' => '[Board S1] Q7. What is the total length of India’s longest train journey (Vivek Express from Dibrugarh to Kanniyakumari, page 60)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,675 km', false],
                    ['4,187 km', true],
                    ['2,800 km', false],
                    ['2,450 km', false],
                ],
                'solution' => "Step 1: From the table on page 60, Kanniyakumari is 4,187 km from Dibrugarh.\nAnswer: 4,187 km",
            ],
            [
                'name' => '[Board S1] Q8. One centimetre is divided into how many equal millimetres (mm)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 mm', false],
                    ['10 mm', true],
                    ['100 mm', false],
                    ['1,000 mm', false],
                ],
                'solution' => "Step 1: 1 cm = 10 mm.\nAnswer: 10 mm",
            ],
            [
                'name' => '[Board S1] Q9. Convert 89 mm into cm and mm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 cm 9 mm', true],
                    ['89 cm 0 mm', false],
                    ['9 cm 8 mm', false],
                    ['80 cm 9 mm', false],
                ],
                'solution' => "Step 1: 89 mm = 80 mm + 9 mm = 8 cm 9 mm.\nAnswer: 8 cm 9 mm",
            ],
            [
                'name' => '[Board S1] Q10. Convert 6 m 34 cm into centimetres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['634 cm', true],
                    ['6,034 cm', false],
                    ['63.4 cm', false],
                    ['346 cm', false],
                ],
                'solution' => "Step 1: 6 × 100 + 34 = 634 cm.\nAnswer: 634 cm",
            ],
            [
                'name' => '[Board S1] Q11. Convert 29 km 30 m into metres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,930 m', false],
                    ['29,030 m', true],
                    ['29,300 m', false],
                    ['2,903 m', false],
                ],
                'solution' => "Step 1: 29,000 m + 30 m = 29,030 m.\nAnswer: 29,030 m",
            ],
            [
                'name' => '[Board S1] Q12. Saji walked 3 km 450 m in the morning and 4 km 650 m in the evening. How far did he walk in total?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 km 100 m', false],
                    ['8 km 100 m', true],
                    ['8 km 200 m', false],
                    ['7 km 900 m', false],
                ],
                'solution' => "Step 1: 3,450 m + 4,650 m = 8,100 m = 8 km 100 m.\nAnswer: 8 km 100 m",
            ],
            [
                'name' => '[Board S1] Q13. Electricians need 63 m of cable and used 16 m 75 cm in the first room. How much cable is left?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['46 m 25 cm', true],
                    ['47 m 25 cm', false],
                    ['46 m 75 cm', false],
                    ['45 m 25 cm', false],
                ],
                'solution' => "Step 1: 6,300 cm − 1,675 cm = 4,625 cm = 46 m 25 cm.\nAnswer: 46 m 25 cm",
            ],
            [
                'name' => '[Board S1] Q14. Rani has two ribbon rolls of lengths 3 m 75 cm and 2 m 25 cm. What is their total length?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 m', false],
                    ['6 m', true],
                    ['5 m 50 cm', false],
                    ['6 m 50 cm', false],
                ],
                'solution' => "Step 1: 3 m 75 cm + 2 m 25 cm = 5 m + 100 cm = 6 m.\nAnswer: 6 m",
            ],
            [
                'name' => '[Board S1] Q15. Which length is bigger: 6 km 1,480 m or 7 km 479 m?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 km 479 m', false],
                    ['6 km 1,480 m (by 1 m)', true],
                    ['Both are equal', false],
                    ['6 km 1,480 m (by 1,001 m)', false],
                ],
                'solution' => "Step 1: 6 km 1,480 m = 7,480 m, while 7 km 479 m = 7,479 m (diff = 1 m).\nAnswer: 6 km 1,480 m (by 1 m)",
            ],
            [
                'name' => '[Board S1] Q16. A shirt needs 1 m 80 cm of cloth. How much cloth is needed for 20 such shirts?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['26 m', false],
                    ['36 m', true],
                    ['38 m', false],
                    ['20 m 80 cm', false],
                ],
                'solution' => "Step 1: 20 × 1 m + 20 × 80 cm = 20 m + 1,600 cm = 36 m.\nAnswer: 36 m",
            ],
            [
                'name' => '[Board S1] Q17. One foot equals how many inches (or centimetres) as given on page 68?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 inches or 25 cm', false],
                    ['12 inches or 30 cm', true],
                    ['12 inches or 24 cm', false],
                    ['6 inches or 15 cm', false],
                ],
                'solution' => "Step 1: Page 68 states 1 foot = 12 inches or 30 cm.\nAnswer: 12 inches or 30 cm",
            ],
            [
                'name' => '[Board S1] Q18. A road 12 km 600 m long is laid equally over 6 days. How much road is laid each day?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 km 10 m', false],
                    ['2 km 100 m', true],
                    ['2 km 60 m', false],
                    ['3 km 100 m', false],
                ],
                'solution' => "Step 1: 12,600 m ÷ 6 = 2,100 m = 2 km 100 m.\nAnswer: 2 km 100 m",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): 2 m 150 cm is equal to 3 m 50 cm.\nReason (R): 150 cm = 100 cm + 50 cm = 1 m 50 cm, so 2 m + 1 m 50 cm = 3 m 50 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both equal 350 cm.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): The word "Kilo" in kilometre stands for thousand.\nReason (R): 1 kilometre is equal to 1,000 metres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Kilo means thousand; 1 km = 1,000 m.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Write the appropriate unit (m or cm) for: (a) Depth of a well (50 ___); and (b) Length of a mobile phone (13 ___).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) m; (b) cm', true],
                    ['(a) cm; (b) m', false],
                    ['(a) m; (b) m', false],
                    ['(a) cm; (b) cm', false],
                ],
                'solution' => "Step 1: Depth of a well is 50 m; mobile phone length is 13 cm.\nAnswer: (a) m; (b) cm",
            ],
            [
                'name' => '[Board S1] Q22. Convert: (a) 4 cm 5 mm into mm; and (b) 234 cm into mm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 45 mm; (b) 2,340 mm', true],
                    ['(a) 405 mm; (b) 234 mm', false],
                    ['(a) 45 mm; (b) 23,400 mm', false],
                    ['(a) 4.5 mm; (b) 2,340 mm', false],
                ],
                'solution' => "Step 1: 4×10+5 = 45 mm; 234×10 = 2,340 mm.\nAnswer: (a) 45 mm; (b) 2,340 mm",
            ],
            [
                'name' => '[Board S1] Q23. Compare using <, =, or >: (a) 6 m 5 cm ___ 6 m 50 cm; (b) 238 cm ___ 138 cm + 1 m.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) < ; (b) =', true],
                    ['(a) > ; (b) =', false],
                    ['(a) < ; (b) >', false],
                    ['(a) = ; (b) <', false],
                ],
                'solution' => "Step 1: 605 cm < 650 cm; 238 cm = 138 cm + 100 cm.\nAnswer: (a) < ; (b) =",
            ],
            [
                'name' => '[Board S1] Q24. Using the Vivek Express table (page 60), find the distance between Vijayawada (2,800 km) and Visakhapatnam (2,450 km).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['350 km', true],
                    ['450 km', false],
                    ['250 km', false],
                    ['550 km', false],
                ],
                'solution' => "Step 1: 2,800 − 2,450 = 350 km.\nAnswer: 350 km",
            ],
            [
                'name' => '[Board S1] Q25. How many cm and mm equal 1 inch (page 68)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 cm 5 mm', true],
                    ['3 cm 5 mm', false],
                    ['1 cm 5 mm', false],
                    ['2 cm 0 mm', false],
                ],
                'solution' => "Step 1: Page 68 states 1 inch = 2 cm 5 mm.\nAnswer: 2 cm 5 mm",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Match the equivalent measures from page 58: (a) 204 cm; (b) 540 cm; (c) 750 cm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2 m 4 cm; (b) 5 m 40 cm; (c) 6 m 150 cm', true],
                    ['(a) 2 m 40 cm; (b) 5 m 4 cm; (c) 6 m 150 cm', false],
                    ['(a) 2 m 204 cm; (b) 5 m 40 cm; (c) 2 m 4 cm', false],
                    ['(a) 2 m 4 cm; (b) 6 m 150 cm; (c) 5 m 40 cm', false],
                ],
                'solution' => "Step 1: 204=2m 4cm; 540=5m 40cm; 750=600+150=6m 150cm.\nAnswer: (a) 2 m 4 cm; (b) 5 m 40 cm; (c) 6 m 150 cm",
            ],
            [
                'name' => '[Board S1] Q27. Find how many ropes of each length are needed to make 1 km (1,000 m): (a) 100 m; (b) 10 m; and (c) 250 m.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 10 ropes; (b) 100 ropes; (c) 4 ropes', true],
                    ['(a) 100 ropes; (b) 10 ropes; (c) 5 ropes', false],
                    ['(a) 10 ropes; (b) 50 ropes; (c) 4 ropes', false],
                    ['(a) 5 ropes; (b) 100 ropes; (c) 2 ropes', false],
                ],
                'solution' => "Step 1: 1000÷100=10; 1000÷10=100; 1000÷250=4.\nAnswer: (a) 10 ropes; (b) 100 ropes; (c) 4 ropes",
            ],
            [
                'name' => '[Board S1] Q28. Convert: (a) 514 mm into cm and mm; (b) 5,792 cm into m and cm; and (c) 6,870 m into km and m.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 51 cm 4 mm; (b) 57 m 92 cm; (c) 6 km 870 m', true],
                    ['(a) 5 cm 14 mm; (b) 5 m 792 cm; (c) 68 km 70 m', false],
                    ['(a) 51 cm 4 mm; (b) 579 m 2 cm; (c) 6 km 87 m', false],
                    ['(a) 50 cm 14 mm; (b) 57 m 92 cm; (c) 6 km 870 m', false],
                ],
                'solution' => "Step 1: 514÷10 = 51 cm 4 mm; 5792÷100 = 57 m 92 cm; 6870÷1000 = 6 km 870 m.\nAnswer: (a) 51 cm 4 mm; (b) 57 m 92 cm; (c) 6 km 870 m",
            ],
            [
                'name' => '[Board S1] Q29. The distance from Bhopal to Sanchi is 48 km 700 m. Bhadbhada Ghat waterfall is on the way, 17 km 900 m from Bhopal. How far is Sanchi from the waterfall?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['30 km 800 m', true],
                    ['31 km 800 m', false],
                    ['30 km 200 m', false],
                    ['31 km 200 m', false],
                ],
                'solution' => "Step 1: 48,700 m − 17,900 m = 30,800 m = 30 km 800 m.\nAnswer: 30 km 800 m",
            ],
            [
                'name' => '[Board S1] Q30. Gulmarg Gondola has two sections: 2 km 300 m and 2 km 650 m. Find the total distance covered by the cable car.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 km 950 m', true],
                    ['4 km 850 m', false],
                    ['5 km 950 m', false],
                    ['4 km 350 m', false],
                ],
                'solution' => "Step 1: 2 km 300 m + 2 km 650 m = 4 km 950 m.\nAnswer: 4 km 950 m",
            ],
            [
                'name' => '[Board S1] Q31. Circle the bigger length and find the difference for: (a) 11 mm and 1 cm; (b) 20 cm and 201 mm; (c) 5,678 m and 6 km.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 11 mm (diff 1 mm); (b) 201 mm (diff 1 mm); (c) 6 km (diff 322 m)', true],
                    ['(a) 1 cm (diff 10 mm); (b) 20 cm (diff 1 mm); (c) 6 km (diff 422 m)', false],
                    ['(a) 11 mm (diff 1 mm); (b) 201 mm (diff 10 mm); (c) 5,678 m (diff 322 m)', false],
                    ['(a) 11 mm (diff 2 mm); (b) 201 mm (diff 1 mm); (c) 6 km (diff 332 m)', false],
                ],
                'solution' => "Step 1: 11 mm vs 10 mm (1 mm); 201 mm vs 200 mm (1 mm); 6,000 m vs 5,678 m (322 m).\nAnswer: (a) 11 mm (diff 1 mm); (b) 201 mm (diff 1 mm); (c) 6 km (diff 322 m)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Answer all 4 questions about World’s Tallest Statues (page 58): Unity (182 m), Spring Temple Buddha (128 m), Guanyin (108 m), Liberty (93 m), Motherland Calls (91 m), Christ the Redeemer (38 m). Find: (a) Unity − Liberty; (b) statues with least height difference; (c) statues with largest height difference; (d) statue whose doubled height equals Unity.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 89 m; (b) Liberty & Motherland Calls (2 m); (c) Unity & Christ the Redeemer (144 m); (d) The Motherland Calls (91 m)', true],
                    ['(a) 91 m; (b) Unity & Buddha; (c) Buddha & Redeemer; (d) Liberty (93 m)', false],
                    ['(a) 89 m; (b) Guanyin & Liberty (15 m); (c) Unity & Redeemer (154 m); (d) Guanyin (108 m)', false],
                    ['(a) 79 m; (b) Liberty & Motherland Calls; (c) Unity & Motherland Calls; (d) Motherland Calls', false],
                ],
                'solution' => "Step 1: 182−93=89; 93−91=2; 182−38=144; 91×2=182.\nAnswer: (a) 89 m; (b) Liberty & Motherland Calls (2 m); (c) Unity & Christ the Redeemer (144 m); (d) The Motherland Calls (91 m)",
            ],
            [
                'name' => '[Board S1] Q33. Using the Vivek Express table (pages 60–61): (a) total length Dibrugarh to Kanniyakumari; (b) Vijayawada (2,800) to Jalpaiguri Road (983); (c) which pair is farther apart — Guwahati (556) & Dimapur (306) OR Bhubaneswar (2,007) & Jalpaiguri Road (983); and (d) Guwahati (556) to Coimbatore JN (3,675).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 4,187 km; (b) 1,817 km; (c) Bhubaneswar & Jalpaiguri Road (1,024 km vs 250 km); (d) 3,119 km', true],
                    ['(a) 4,187 km; (b) 1,917 km; (c) Guwahati & Dimapur; (d) 3,219 km', false],
                    ['(a) 3,675 km; (b) 1,817 km; (c) Bhubaneswar & Jalpaiguri Road; (d) 3,119 km', false],
                    ['(a) 4,187 km; (b) 1,817 km; (c) Equal; (d) 3,019 km', false],
                ],
                'solution' => "Step 1: 4,187; 2800−983=1817; 2007−983=1024 > 556−306=250; 3675−556=3119.\nAnswer: (a) 4,187 km; (b) 1,817 km; (c) Bhubaneswar & Jalpaiguri Road (1,024 km vs 250 km); (d) 3,119 km",
            ],
            [
                'name' => '[Board S1] Q34. Complete the 3-km race arrangements (page 60): (a) number and positions of water stations every 500 m; (b) number and positions of children every 300 m; and (c) number of red and blue flags placed alternately every 50 m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 6 stations (500, 1000, 1500, 2000, 2500, 3000 m); (b) 10 children (300, 600, ..., 3000 m); (c) 60 flags total (30 red, 30 blue)', true],
                    ['(a) 5 stations; (b) 9 children; (c) 30 flags total (15 red, 15 blue)', false],
                    ['(a) 6 stations; (b) 10 children; (c) 50 flags total (25 red, 25 blue)', false],
                    ['(a) 10 stations; (b) 6 children; (c) 60 red and 60 blue flags', false],
                ],
                'solution' => "Step 1: 3000÷500=6; 3000÷300=10; 3000÷50=60 (half red=30, half blue=30).\nAnswer: (a) 6 stations (500, 1000, 1500, 2000, 2500, 3000 m); (b) 10 children (300, 600, ..., 3000 m); (c) 60 flags total (30 red, 30 blue)",
            ],
            [
                'name' => '[Board S1] Q35. Solve all 5 conversions from pages 63–64: (a) 20 m 12 cm = ___ cm; (b) 397 m = ___ cm; (c) 9,108 cm = ___ m ___ cm; (d) 10,552 m = ___ km ___ m; and (e) 32 km 359 m = ___ m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2,012 cm; (b) 39,700 cm; (c) 91 m 8 cm; (d) 10 km 552 m; (e) 32,359 m', true],
                    ['(a) 212 cm; (b) 3,970 cm; (c) 9 m 108 cm; (d) 105 km 52 m; (e) 3,235 m', false],
                    ['(a) 2,012 cm; (b) 39,700 cm; (c) 91 m 80 cm; (d) 1 km 552 m; (e) 32,359 m', false],
                    ['(a) 2,120 cm; (b) 39,700 cm; (c) 91 m 8 cm; (d) 10 km 552 m; (e) 3,259 m', false],
                ],
                'solution' => "Step 1: Use 1 m = 100 cm and 1 km = 1,000 m.\nAnswer: (a) 2,012 cm; (b) 39,700 cm; (c) 91 m 8 cm; (d) 10 km 552 m; (e) 32,359 m",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Bag Cloth Shop (Page 67):\nA shop sells cloth for making bags at ₹100 for 5 m.\n(i) What is the cost of 1 m of cloth?\n(ii) What is the cost of 40 m of cloth, and how many metres can be bought for ₹2,000?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹20; (ii) ₹800 for 40 m, and 100 m for ₹2,000', true],
                    ['(i) ₹25; (ii) ₹1,000 for 40 m, and 80 m for ₹2,000', false],
                    ['(i) ₹20; (ii) ₹400 for 40 m, and 50 m for ₹2,000', false],
                    ['(i) ₹10; (ii) ₹400 for 40 m, and 200 m for ₹2,000', false],
                ],
                'solution' => "Step 1: 100 ÷ 5 = ₹20/m.\nStep 2: 40 × 20 = ₹800; 2,000 ÷ 20 = 100 m.\nAnswer: (i) ₹20; (ii) ₹800 for 40 m, and 100 m for ₹2,000",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Anita’s Sari Embroidery (Page 67):\nAnita needs 1 m of embroidery thread for a 50 cm sari border. Thread costs ₹50 per metre.\n(i) How much thread is needed for a 5 m sari border?\n(ii) How much money will she need to buy the thread?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 10 m of thread; (ii) ₹500', true],
                    ['(i) 5 m of thread; (ii) ₹250', false],
                    ['(i) 10 m of thread; (ii) ₹250', false],
                    ['(i) 20 m of thread; (ii) ₹1,000', false],
                ],
                'solution' => "Step 1: 5 m = 500 cm = 10 × 50 cm, so 10 × 1 m = 10 m thread.\nStep 2: 10 × ₹50 = ₹500.\nAnswer: (i) 10 m of thread; (ii) ₹500",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Measuring Tools (Page 59):\nStudents measure playground distances of 100 m and 200 m and explore long-distance tools.\n(i) Name two instruments shown on page 59 for measuring long distances.\n(ii) How many 250 m ropes make 1 km?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Long Tape and Rodometer (or Rangefinder / Laser Distance Meter); (ii) 4 ropes', true],
                    ['(i) Protractor and Compass; (ii) 5 ropes', false],
                    ['(i) Long Tape and Rodometer; (ii) 2 ropes', false],
                    ['(i) Thermometer and Clock; (ii) 10 ropes', false],
                ],
                'solution' => "Step 1: Tools on page 59: Long Tape, Rodometer (measuring wheel), Rangefinder, Laser Distance Meter.\nStep 2: 1,000 ÷ 250 = 4.\nAnswer: (i) Long Tape and Rodometer (or Rangefinder / Laser Distance Meter); (ii) 4 ropes",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Far and Near, Board Set-1',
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
