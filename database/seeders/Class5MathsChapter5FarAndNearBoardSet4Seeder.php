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

class Class5MathsChapter5FarAndNearBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Which unit is appropriate for measuring the length of a handkerchief (40 ___)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Metre (m)', false],
                    ['Centimetre (cm)', true],
                    ['Kilometre (km)', false],
                    ['Millimetre (mm)', false],
                ],
                'solution' => "Step 1: Handkerchief length is 40 cm.\nAnswer: Centimetre (cm)",
            ],
            [
                'name' => '[Board S4] Q2. Which measure equals 204 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 metre 4 cm', true],
                    ['2 metre 40 cm', false],
                    ['20 metre 4 cm', false],
                    ['2 metre 204 cm', false],
                ],
                'solution' => "Step 1: 204 cm = 200 cm + 4 cm = 2 m 4 cm.\nAnswer: 2 metre 4 cm",
            ],
            [
                'name' => '[Board S4] Q3. Compare: 2 m 150 cm ___ 3 m 50 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['<', false],
                    ['>', false],
                    ['=', true],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: Both equal 350 cm.\nAnswer: =",
            ],
            [
                'name' => '[Board S4] Q4. What is the height of the Statue of Unity (India) shown on page 58?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['128 m', false],
                    ['182 m', true],
                    ['108 m', false],
                    ['93 m', false],
                ],
                'solution' => "Step 1: Statue of Unity is 182 m tall.\nAnswer: 182 m",
            ],
            [
                'name' => '[Board S4] Q5. How many 500 m ropes are needed to make 1 km (1,000 m)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['5', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 1,000 ÷ 500 = 2 ropes.\nAnswer: 2",
            ],
            [
                'name' => '[Board S4] Q6. Which pair of stations on the Vivek Express route (page 60) is farther apart?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Guwahati (556 km) and Dimapur (306 km)', false],
                    ['Bhubaneswar (2,007 km) and Jalpaiguri Road (983 km)', true],
                    ['Both pairs are equal', false],
                    ['Vijayawada and Visakhapatnam', false],
                ],
                'solution' => "Step 1: 2,007 − 983 = 1,024 km > 556 − 306 = 250 km.\nAnswer: Bhubaneswar (2,007 km) and Jalpaiguri Road (983 km)",
            ],
            [
                'name' => '[Board S4] Q7. Convert 234 cm into millimetres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['23.4 mm', false],
                    ['2,340 mm', true],
                    ['23,400 mm', false],
                    ['234 mm', false],
                ],
                'solution' => "Step 1: 234 × 10 = 2,340 mm.\nAnswer: 2,340 mm",
            ],
            [
                'name' => '[Board S4] Q8. Convert 9,108 cm into metres and centimetres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 m 108 cm', false],
                    ['91 m 8 cm', true],
                    ['91 m 80 cm', false],
                    ['910 m 8 cm', false],
                ],
                'solution' => "Step 1: 9,100 cm + 8 cm = 91 m 8 cm.\nAnswer: 91 m 8 cm",
            ],
            [
                'name' => '[Board S4] Q9. Convert 397 m into centimetres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,970 cm', false],
                    ['39,700 cm', true],
                    ['397,000 cm', false],
                    ['39.7 cm', false],
                ],
                'solution' => "Step 1: 397 × 100 = 39,700 cm.\nAnswer: 39,700 cm",
            ],
            [
                'name' => '[Board S4] Q10. Convert 29 km 30 m into metres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,930 m', false],
                    ['29,030 m', true],
                    ['29,300 m', false],
                    ['290,030 m', false],
                ],
                'solution' => "Step 1: 29,000 + 30 = 29,030 m.\nAnswer: 29,030 m",
            ],
            [
                'name' => '[Board S4] Q11. What is the difference between 26 mm and 2 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 mm', true],
                    ['4 mm', false],
                    ['24 mm', false],
                    ['16 mm', false],
                ],
                'solution' => "Step 1: 2 cm = 20 mm; 26 − 20 = 6 mm.\nAnswer: 6 mm",
            ],
            [
                'name' => '[Board S4] Q12. What is the difference between 1,020 mm and 1 m?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 mm', false],
                    ['20 mm', true],
                    ['200 mm', false],
                    ['1,019 mm', false],
                ],
                'solution' => "Step 1: 1 m = 1,000 mm; 1,020 − 1,000 = 20 mm.\nAnswer: 20 mm",
            ],
            [
                'name' => '[Board S4] Q13. On the km–m double number line (page 63c), 67,000 m equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6.7 km', false],
                    ['67 km', true],
                    ['670 km', false],
                    ['6,700 km', false],
                ],
                'solution' => "Step 1: 67,000 ÷ 1,000 = 67 km.\nAnswer: 67 km",
            ],
            [
                'name' => '[Board S4] Q14. A rope of length 1 m equals how many millimetres?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 mm', false],
                    ['100 mm', false],
                    ['1,000 mm', true],
                    ['10,000 mm', false],
                ],
                'solution' => "Step 1: 1 m = 100 cm × 10 mm/cm = 1,000 mm.\nAnswer: 1,000 mm",
            ],
            [
                'name' => '[Board S4] Q15. On the bag cloth double number line (₹100 for 5 m), what is the cost of 20 m of cloth?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹200', false],
                    ['₹400', true],
                    ['₹800', false],
                    ['₹1,000', false],
                ],
                'solution' => "Step 1: 20 m is 4 × 5 m → 4 × ₹100 = ₹400.\nAnswer: ₹400",
            ],
            [
                'name' => '[Board S4] Q16. How many metres of thread cost ₹500 if 1 m costs ₹50?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 m', false],
                    ['10 m', true],
                    ['25 m', false],
                    ['50 m', false],
                ],
                'solution' => "Step 1: 500 ÷ 50 = 10 m.\nAnswer: 10 m",
            ],
            [
                'name' => '[Board S4] Q17. One foot equals how many centimetres (page 68)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 cm', false],
                    ['25 cm', false],
                    ['30 cm', true],
                    ['100 cm', false],
                ],
                'solution' => "Step 1: Page 68 states 1 foot = 12 inches or 30 cm.\nAnswer: 30 cm",
            ],
            [
                'name' => '[Board S4] Q18. A 12 km 600 m road is laid equally in 6 days. How many metres of road are laid each day?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['210 m', false],
                    ['2,100 m (2 km 100 m)', true],
                    ['2,600 m', false],
                    ['1,260 m', false],
                ],
                'solution' => "Step 1: 12,600 ÷ 6 = 2,100 m.\nAnswer: 2,100 m (2 km 100 m)",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): 63 m − 16 m 75 cm = 46 m 25 cm.\nReason (R): 63 m = 6,300 cm and 16 m 75 cm = 1,675 cm, and 6,300 − 1,675 = 4,625 cm = 46 m 25 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Converting both to cm gives 4,625 cm = 46 m 25 cm.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): 20 shirts each needing 1 m 80 cm require 36 m of cloth.\nReason (R): 20 × 1 m = 20 m and 20 × 80 cm = 1,600 cm = 16 m, and 20 m + 16 m = 36 m.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 20 m + 16 m = 36 m.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Write the appropriate unit (m or cm) for: (a) Length of an elephant’s trunk (2 ___); and (b) Length of a mobile phone (13 ___).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) m; (b) cm', true],
                    ['(a) cm; (b) m', false],
                    ['(a) m; (b) m', false],
                    ['(a) cm; (b) cm', false],
                ],
                'solution' => "Step 1: Elephant’s trunk = 2 m; mobile phone = 13 cm.\nAnswer: (a) m; (b) cm",
            ],
            [
                'name' => '[Board S4] Q22. Convert: (a) 10,552 m into km and m; and (b) 32 km 359 m into m.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 10 km 552 m; (b) 32,359 m', true],
                    ['(a) 1 km 552 m; (b) 3,259 m', false],
                    ['(a) 105 km 52 m; (b) 32,359 m', false],
                    ['(a) 10 km 552 m; (b) 323,590 m', false],
                ],
                'solution' => "Step 1: 10,552 m = 10 km 552 m; 32 km 359 m = 32,359 m.\nAnswer: (a) 10 km 552 m; (b) 32,359 m",
            ],
            [
                'name' => '[Board S4] Q23. Compare using <, =, or >: (a) 456 cm ___ 5 m; (b) 2 m 150 cm ___ 3 m 50 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) < ; (b) =', true],
                    ['(a) > ; (b) =', false],
                    ['(a) < ; (b) <', false],
                    ['(a) > ; (b) >', false],
                ],
                'solution' => "Step 1: 456 cm < 500 cm; 350 cm = 350 cm.\nAnswer: (a) < ; (b) =",
            ],
            [
                'name' => '[Board S4] Q24. Find the total distance of Gulmarg Gondola if Section 1 is 2 km 300 m and Section 2 is 2 km 650 m.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4 km 950 m', true],
                    ['4 km 850 m', false],
                    ['5 km 950 m', false],
                    ['4 km 350 m', false],
                ],
                'solution' => "Step 1: 2 km 300 m + 2 km 650 m = 4 km 950 m.\nAnswer: 4 km 950 m",
            ],
            [
                'name' => '[Board S4] Q25. State the three unit relationships given in the box on page 62.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10 mm = 1 cm; 100 cm = 1 m; 1,000 m = 1 km', true],
                    ['100 mm = 1 cm; 10 cm = 1 m; 100 m = 1 km', false],
                    ['10 mm = 1 cm; 1,000 cm = 1 m; 100 m = 1 km', false],
                    ['12 mm = 1 cm; 30 cm = 1 m; 1,000 m = 1 km', false],
                ],
                'solution' => "Step 1: 10 mm = 1 cm; 100 cm = 1 m; 1,000 m = 1 km.\nAnswer: 10 mm = 1 cm; 100 cm = 1 m; 1,000 m = 1 km",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Find the missing values in the double number line (page 57): 1 m = 100 cm, 2 m = ___ cm, ___ m = 400 cm, ___ m = 500 cm, ___ m = 700 cm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['200 cm, 4 m, 5 m, 7 m', true],
                    ['20 cm, 4 m, 5 m, 7 m', false],
                    ['200 cm, 40 m, 50 m, 70 m', false],
                    ['102 cm, 4 m, 5 m, 7 m', false],
                ],
                'solution' => "Step 1: 2×100 = 200 cm; 400÷100 = 4 m; 500÷100 = 5 m; 700÷100 = 7 m.\nAnswer: 200 cm, 4 m, 5 m, 7 m",
            ],
            [
                'name' => '[Board S4] Q27. Convert: (a) 4 cm 5 mm to mm; (b) 89 mm to cm and mm; and (c) 514 mm to cm and mm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 45 mm; (b) 8 cm 9 mm; (c) 51 cm 4 mm', true],
                    ['(a) 405 mm; (b) 8 cm 9 mm; (c) 5 cm 14 mm', false],
                    ['(a) 45 mm; (b) 9 cm 8 mm; (c) 51 cm 4 mm', false],
                    ['(a) 45 mm; (b) 8 cm 90 mm; (c) 51 cm 40 mm', false],
                ],
                'solution' => "Step 1: 45 mm; 8 cm 9 mm; 51 cm 4 mm.\nAnswer: (a) 45 mm; (b) 8 cm 9 mm; (c) 51 cm 4 mm",
            ],
            [
                'name' => '[Board S4] Q28. Find: (a) 48 km 700 m − 17 km 900 m; (b) 3 m 75 cm + 2 m 25 cm; and (c) 63 m − 16 m 75 cm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 30 km 800 m; (b) 6 m; (c) 46 m 25 cm', true],
                    ['(a) 31 km 800 m; (b) 5 m; (c) 47 m 25 cm', false],
                    ['(a) 30 km 200 m; (b) 6 m; (c) 46 m 75 cm', false],
                    ['(a) 30 km 800 m; (b) 6 m 50 cm; (c) 45 m 25 cm', false],
                ],
                'solution' => "Step 1: 30 km 800 m; 6 m; 46 m 25 cm.\nAnswer: (a) 30 km 800 m; (b) 6 m; (c) 46 m 25 cm",
            ],
            [
                'name' => '[Board S4] Q29. Using the Vivek Express table (page 60), find the distances between: (a) Dibrugarh (0) and Kanniyakumari; (b) Vijayawada (2,800) and Visakhapatnam (2,450); and (c) Vijayawada (2,800) and Jalpaiguri Road (983).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 4,187 km; (b) 350 km; (c) 1,817 km', true],
                    ['(a) 4,187 km; (b) 450 km; (c) 1,917 km', false],
                    ['(a) 3,675 km; (b) 350 km; (c) 1,817 km', false],
                    ['(a) 4,187 km; (b) 350 km; (c) 1,717 km', false],
                ],
                'solution' => "Step 1: 4,187; 2800−2450=350; 2800−983=1817.\nAnswer: (a) 4,187 km; (b) 350 km; (c) 1,817 km",
            ],
            [
                'name' => '[Board S4] Q30. Circle the bigger length and find the difference: (a) 26 mm and 2 cm; (b) 2 m and 245 cm; and (c) 6 km 1,480 m and 7 km 479 m.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 26 mm (diff 6 mm); (b) 245 cm (diff 45 cm); (c) 6 km 1,480 m (diff 1 m)', true],
                    ['(a) 2 cm (diff 6 mm); (b) 2 m (diff 45 cm); (c) 7 km 479 m (diff 1 m)', false],
                    ['(a) 26 mm (diff 4 mm); (b) 245 cm (diff 55 cm); (c) 6 km 1,480 m (diff 1,001 m)', false],
                    ['(a) 26 mm (diff 6 mm); (b) 245 cm (diff 45 cm); (c) 7 km 479 m (diff 999 m)', false],
                ],
                'solution' => "Step 1: 26−20=6 mm; 245−200=45 cm; 7,480−7,479=1 m.\nAnswer: (a) 26 mm (diff 6 mm); (b) 245 cm (diff 45 cm); (c) 6 km 1,480 m (diff 1 m)",
            ],
            [
                'name' => '[Board S4] Q31. Name four instruments used to measure long distances (page 59) and state how many 200 m ropes make 1 km.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Long Tape, Rodometer (measuring wheel), Rangefinder, Laser Distance Meter; 5 ropes of 200 m make 1 km', true],
                    ['Ruler, Protractor, Compass, Set Square; 10 ropes', false],
                    ['Long Tape and Rodometer only; 4 ropes', false],
                    ['Balance, Thermometer, Clock, Tape; 2 ropes', false],
                ],
                'solution' => "Step 1: Page 59 shows Long Tape, Rodometer, Rangefinder, Laser Distance Meter; 1,000÷200 = 5.\nAnswer: Long Tape, Rodometer (measuring wheel), Rangefinder, Laser Distance Meter; 5 ropes of 200 m make 1 km",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Solve all 5 conversions from pages 63–64: (a) 6 m 34 cm = ___ cm; (b) 20 m 12 cm = ___ cm; (c) 5,792 cm = ___ m ___ cm; (d) 34 km = ___ m; and (e) 6,870 m = ___ km ___ m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 634 cm; (b) 2,012 cm; (c) 57 m 92 cm; (d) 34,000 m; (e) 6 km 870 m', true],
                    ['(a) 6,034 cm; (b) 212 cm; (c) 5 m 792 cm; (d) 3,400 m; (e) 68 km 70 m', false],
                    ['(a) 634 cm; (b) 2,012 cm; (c) 579 m 2 cm; (d) 34,000 m; (e) 6 km 87 m', false],
                    ['(a) 634 cm; (b) 2,120 cm; (c) 57 m 92 cm; (d) 340,000 m; (e) 6 km 870 m', false],
                ],
                'solution' => "Step 1: Use 1 m = 100 cm and 1 km = 1,000 m.\nAnswer: (a) 634 cm; (b) 2,012 cm; (c) 57 m 92 cm; (d) 34,000 m; (e) 6 km 870 m",
            ],
            [
                'name' => '[Board S4] Q33. Complete the entire 1 km rope table (page 59) for rope lengths: 1,000 m, 100 m, 10 m, 200 m, 500 m, and 250 m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1, 10, 100, 5, 2, and 4 ropes', true],
                    ['1, 100, 10, 5, 2, and 4 ropes', false],
                    ['1, 10, 100, 4, 5, and 2 ropes', false],
                    ['10, 100, 1000, 5, 2, and 4 ropes', false],
                ],
                'solution' => "Step 1: Divide 1,000 by 1000, 100, 10, 200, 500, and 250.\nAnswer: 1, 10, 100, 5, 2, and 4 ropes",
            ],
            [
                'name' => '[Board S4] Q34. Solve these 4 real-life length problems (pages 66–67): (a) Rani’s ribbons (3 m 75 cm + 2 m 25 cm); (b) 20 shirts × 1 m 80 cm; (c) Anita’s thread for 5 m sari (1 m per 50 cm) at ₹50/m; and (d) 12 km 600 m road ÷ 6 days.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 6 m; (b) 36 m; (c) 10 m thread costing ₹500; (d) 2 km 100 m per day', true],
                    ['(a) 5 m; (b) 26 m; (c) 5 m thread costing ₹250; (d) 2 km 10 m per day', false],
                    ['(a) 6 m; (b) 36 m; (c) 10 m thread costing ₹250; (d) 2 km 600 m per day', false],
                    ['(a) 5 m 50 cm; (b) 38 m; (c) 20 m thread costing ₹1,000; (d) 2 km 100 m per day', false],
                ],
                'solution' => "Step 1: Compute each total, product, cost, and daily length.\nAnswer: (a) 6 m; (b) 36 m; (c) 10 m thread costing ₹500; (d) 2 km 100 m per day",
            ],
            [
                'name' => '[Board S4] Q35. Using the World’s Tallest Statues (page 58), answer: (a) Statue of Unity (182 m) − Statue of Liberty (93 m); (b) least difference pair; (c) largest difference pair; and (d) which statue doubled equals 182 m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 89 m; (b) Statue of Liberty & The Motherland Calls (2 m); (c) Statue of Unity & Christ the Redeemer (144 m); (d) The Motherland Calls (91 m)', true],
                    ['(a) 91 m; (b) Unity & Buddha; (c) Buddha & Redeemer; (d) Liberty (93 m)', false],
                    ['(a) 89 m; (b) Guanyin & Liberty; (c) Unity & Redeemer (154 m); (d) Guanyin', false],
                    ['(a) 79 m; (b) Liberty & Motherland Calls; (c) Unity & Motherland Calls; (d) Redeemer', false],
                ],
                'solution' => "Step 1: 182−93=89; 93−91=2; 182−38=144; 91×2=182.\nAnswer: (a) 89 m; (b) Statue of Liberty & The Motherland Calls (2 m); (c) Statue of Unity & Christ the Redeemer (144 m); (d) The Motherland Calls (91 m)",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — 3-km Race Planning (Page 60):\nSheena and Jennifer organise a 3-km (3,000 m) race.\n(i) How many water stations are needed if placed every 500 m?\n(ii) How many children are needed if positioned every 300 m?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 6 water stations; (ii) 10 children', true],
                    ['(i) 5 water stations; (ii) 9 children', false],
                    ['(i) 10 water stations; (ii) 6 children', false],
                    ['(i) 6 water stations; (ii) 12 children', false],
                ],
                'solution' => "Step 1: 3,000 ÷ 500 = 6 stations.\nStep 2: 3,000 ÷ 300 = 10 children.\nAnswer: (i) 6 water stations; (ii) 10 children",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Bhopal to Sanchi (Page 66):\nThe distance from Bhopal to Sanchi is 48 km 700 m. Bhadbhada Ghat waterfall is on the way, 17 km 900 m from Bhopal.\n(i) Express both distances in metres.\n(ii) How far is Sanchi from the waterfall?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 48,700 m and 17,900 m; (ii) 30 km 800 m (30,800 m)', true],
                    ['(i) 4,870 m and 1,790 m; (ii) 30 km 800 m', false],
                    ['(i) 48,700 m and 17,900 m; (ii) 31 km 800 m', false],
                    ['(i) 48,700 m and 17,900 m; (ii) 30 km 200 m', false],
                ],
                'solution' => "Step 1: 48,700 m and 17,900 m.\nStep 2: 48,700 − 17,900 = 30,800 m = 30 km 800 m.\nAnswer: (i) 48,700 m and 17,900 m; (ii) 30 km 800 m (30,800 m)",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Bag Cloth Double Number Line (Page 67):\nA shop sells bag cloth at ₹100 for 5 m.\n(i) How much does 10 m of cloth cost?\n(ii) How many metres of cloth can be bought for ₹2,000?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹200; (ii) 100 m', true],
                    ['(i) ₹150; (ii) 80 m', false],
                    ['(i) ₹200; (ii) 50 m', false],
                    ['(i) ₹400; (ii) 200 m', false],
                ],
                'solution' => "Step 1: 10 m = 2 × 5 m → ₹200.\nStep 2: ₹2,000 ÷ ₹20/m = 100 m.\nAnswer: (i) ₹200; (ii) 100 m",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Far and Near, Board Set-4',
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
