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

class Class5MathsChapter5FarAndNearBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. Which unit is appropriate for the distance between two buttons on a shirt (5 ___)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Metre (m)', false],
                    ['Centimetre (cm)', true],
                    ['Kilometre (km)', false],
                    ['Foot', false],
                ],
                'solution' => "Step 1: Distance between shirt buttons is 5 cm.\nAnswer: Centimetre (cm)",
            ],
            [
                'name' => '[Board S2] Q2. Which measure equals 540 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 metre 4 cm', false],
                    ['5 metre 40 cm', true],
                    ['54 metre', false],
                    ['4 metre 50 cm', false],
                ],
                'solution' => "Step 1: 540 cm = 500 cm + 40 cm = 5 m 40 cm.\nAnswer: 5 metre 40 cm",
            ],
            [
                'name' => '[Board S2] Q3. Compare: 55 cm + 200 cm ___ 200 cm + 54 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['<', false],
                    ['>', true],
                    ['=', false],
                    ['Cannot compare', false],
                ],
                'solution' => "Step 1: 255 cm > 254 cm.\nAnswer: >",
            ],
            [
                'name' => '[Board S2] Q4. Which two statues on page 58 have the LEAST difference in height (2 m)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Statue of Unity and Spring Temple Buddha', false],
                    ['Statue of Liberty (93 m) and The Motherland Calls (91 m)', true],
                    ['Guanyin of Nanshan and Statue of Liberty', false],
                    ['The Motherland Calls and Christ the Redeemer', false],
                ],
                'solution' => "Step 1: 93 m − 91 m = 2 m, the smallest difference.\nAnswer: Statue of Liberty (93 m) and The Motherland Calls (91 m)",
            ],
            [
                'name' => '[Board S2] Q5. How many 100 m ropes are needed to make 1 km?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', false],
                    ['10', true],
                    ['50', false],
                    ['100', false],
                ],
                'solution' => "Step 1: 1,000 ÷ 100 = 10 ropes.\nAnswer: 10",
            ],
            [
                'name' => '[Board S2] Q6. In a 3-km race, children stand at intervals of 300 m. How many children are needed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', false],
                    ['9', false],
                    ['10', true],
                    ['12', false],
                ],
                'solution' => "Step 1: 3,000 ÷ 300 = 10 children.\nAnswer: 10",
            ],
            [
                'name' => '[Board S2] Q7. From the Vivek Express table (page 60), what is the distance between Vijayawada (2,800 km) and Jalpaiguri Road (983 km)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,717 km', false],
                    ['1,817 km', true],
                    ['1,917 km', false],
                    ['1,827 km', false],
                ],
                'solution' => "Step 1: 2,800 − 983 = 1,817 km.\nAnswer: 1,817 km",
            ],
            [
                'name' => '[Board S2] Q8. Convert 4 cm 5 mm into millimetres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45 mm', true],
                    ['405 mm', false],
                    ['54 mm', false],
                    ['4.5 mm', false],
                ],
                'solution' => "Step 1: 4 × 10 + 5 = 45 mm.\nAnswer: 45 mm",
            ],
            [
                'name' => '[Board S2] Q9. Convert 5,792 cm into metres and centimetres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 m 792 cm', false],
                    ['57 m 92 cm', true],
                    ['579 m 2 cm', false],
                    ['57 m 9 cm', false],
                ],
                'solution' => "Step 1: 5,700 cm + 92 cm = 57 m 92 cm.\nAnswer: 57 m 92 cm",
            ],
            [
                'name' => '[Board S2] Q10. Convert 34 km into metres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['340 m', false],
                    ['3,400 m', false],
                    ['34,000 m', true],
                    ['3,40,000 m', false],
                ],
                'solution' => "Step 1: 34 × 1,000 = 34,000 m.\nAnswer: 34,000 m",
            ],
            [
                'name' => '[Board S2] Q11. Convert 10,552 m into km and m.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 km 552 m', false],
                    ['10 km 552 m', true],
                    ['105 km 52 m', false],
                    ['10 km 52 m', false],
                ],
                'solution' => "Step 1: 10,000 m + 552 m = 10 km 552 m.\nAnswer: 10 km 552 m",
            ],
            [
                'name' => '[Board S2] Q12. Find the difference between 2 m and 245 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45 cm (245 cm is bigger)', true],
                    ['243 cm', false],
                    ['55 cm', false],
                    ['2 m is bigger', false],
                ],
                'solution' => "Step 1: 2 m = 200 cm; 245 − 200 = 45 cm.\nAnswer: 45 cm (245 cm is bigger)",
            ],
            [
                'name' => '[Board S2] Q13. Find the difference between 5,678 m and 6 km.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['322 m (6 km is bigger)', true],
                    ['422 m', false],
                    ['332 m', false],
                    ['5,672 m', false],
                ],
                'solution' => "Step 1: 6 km = 6,000 m; 6,000 − 5,678 = 322 m.\nAnswer: 322 m (6 km is bigger)",
            ],
            [
                'name' => '[Board S2] Q14. A shop sells cloth at ₹100 for 5 m. What is the cost of 1 m of cloth?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹10', false],
                    ['₹20', true],
                    ['₹25', false],
                    ['₹50', false],
                ],
                'solution' => "Step 1: 100 ÷ 5 = ₹20.\nAnswer: ₹20",
            ],
            [
                'name' => '[Board S2] Q15. How many metres of cloth can you buy for ₹2,000 if 5 m costs ₹100?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50 m', false],
                    ['80 m', false],
                    ['100 m', true],
                    ['200 m', false],
                ],
                'solution' => "Step 1: ₹2,000 ÷ ₹20/m = 100 m.\nAnswer: 100 m",
            ],
            [
                'name' => '[Board S2] Q16. On a double number line for cm and m, 7 m equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70 cm', false],
                    ['700 cm', true],
                    ['7,000 cm', false],
                    ['17 cm', false],
                ],
                'solution' => "Step 1: 7 × 100 = 700 cm.\nAnswer: 700 cm",
            ],
            [
                'name' => '[Board S2] Q17. Which instrument on page 59 is a measuring wheel?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rangefinder', false],
                    ['Rodometer', true],
                    ['Laser Distance Meter', false],
                    ['Ruler', false],
                ],
                'solution' => "Step 1: Page 59 labels it 'Rodometer—measuring wheel'.\nAnswer: Rodometer",
            ],
            [
                'name' => '[Board S2] Q18. Convert 32 km 359 m into metres.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,259 m', false],
                    ['32,359 m', true],
                    ['32,0359 m', false],
                    ['323,590 m', false],
                ],
                'solution' => "Step 1: 32,000 + 359 = 32,359 m.\nAnswer: 32,359 m",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): 6 km 1,480 m is greater than 7 km 479 m.\nReason (R): 6 km 1,480 m = 7,480 m, whereas 7 km 479 m = 7,479 m.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 7,480 m > 7,479 m by 1 m.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): 404 cm is equal to 2 m 204 cm.\nReason (R): 2 m = 200 cm, and 200 cm + 204 cm = 404 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 2 m + 204 cm = 200 cm + 204 cm = 404 cm.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Write the appropriate unit (m or cm) for: (a) Length of a handkerchief (40 ___); and (b) Length of an elephant’s trunk (2 ___).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) cm; (b) m', true],
                    ['(a) m; (b) cm', false],
                    ['(a) cm; (b) cm', false],
                    ['(a) m; (b) m', false],
                ],
                'solution' => "Step 1: Handkerchief = 40 cm; elephant’s trunk = 2 m.\nAnswer: (a) cm; (b) m",
            ],
            [
                'name' => '[Board S2] Q22. Convert: (a) 397 m into cm; and (b) 9,108 cm into m and cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 39,700 cm; (b) 91 m 8 cm', true],
                    ['(a) 3,970 cm; (b) 9 m 108 cm', false],
                    ['(a) 39,700 cm; (b) 91 m 80 cm', false],
                    ['(a) 397 cm; (b) 910 m 8 cm', false],
                ],
                'solution' => "Step 1: 397×100 = 39,700 cm; 9,108 cm = 91 m 8 cm.\nAnswer: (a) 39,700 cm; (b) 91 m 8 cm",
            ],
            [
                'name' => '[Board S2] Q23. Find the difference between: (a) 26 mm and 2 cm; and (b) 1,020 mm and 1 m.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 6 mm (26 mm > 2 cm); (b) 20 mm (1,020 mm > 1 m)', true],
                    ['(a) 24 mm; (b) 1,019 mm', false],
                    ['(a) 6 mm; (b) 200 mm', false],
                    ['(a) 4 mm; (b) 20 mm', false],
                ],
                'solution' => "Step 1: 2 cm = 20 mm (diff 6 mm); 1 m = 1,000 mm (diff 20 mm).\nAnswer: (a) 6 mm (26 mm > 2 cm); (b) 20 mm (1,020 mm > 1 m)",
            ],
            [
                'name' => '[Board S2] Q24. How many 500 m ropes and how many 250 m ropes are needed to make 1 km?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 ropes of 500 m; 4 ropes of 250 m', true],
                    ['4 ropes of 500 m; 2 ropes of 250 m', false],
                    ['5 ropes of 500 m; 10 ropes of 250 m', false],
                    ['2 ropes of 500 m; 8 ropes of 250 m', false],
                ],
                'solution' => "Step 1: 1,000÷500 = 2; 1,000÷250 = 4.\nAnswer: 2 ropes of 500 m; 4 ropes of 250 m",
            ],
            [
                'name' => '[Board S2] Q25. Multiply 1 m 80 cm by 20.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['36 m', true],
                    ['21 m 60 cm', false],
                    ['32 m', false],
                    ['20 m 80 cm', false],
                ],
                'solution' => "Step 1: 20×1 m + 20×80 cm = 20 m + 16 m = 36 m.\nAnswer: 36 m",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Fill in the missing cm values on the double number line (page 63b): 1 m = ___ cm, 4 m = ___ cm, 10 m = ___ cm, ___ m = 1,400 cm, ___ m = 1,700 cm, 21 m = ___ cm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['100 cm, 400 cm, 1,000 cm, 14 m, 17 m, 2,100 cm', true],
                    ['10 cm, 40 cm, 100 cm, 14 m, 17 m, 210 cm', false],
                    ['100 cm, 400 cm, 1,000 cm, 140 m, 170 m, 2,100 cm', false],
                    ['100 cm, 200 cm, 1,000 cm, 14 m, 17 m, 2,100 cm', false],
                ],
                'solution' => "Step 1: Multiply metres by 100 to get cm; divide cm by 100 to get m.\nAnswer: 100 cm, 400 cm, 1,000 cm, 14 m, 17 m, 2,100 cm",
            ],
            [
                'name' => '[Board S2] Q27. Fill in the km–m double number line (page 63c): 9 km = ___ m, 25 km = ___ m, ___ km = 41,000 m, ___ km = 55,000 m, 82 km = ___ m.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['9,000 m, 25,000 m, 41 km, 55 km, 82,000 m', true],
                    ['900 m, 2,500 m, 41 km, 55 km, 8,200 m', false],
                    ['9,000 m, 25,000 m, 410 km, 550 km, 82,000 m', false],
                    ['9,000 m, 25,000 m, 41 km, 55 km, 820,000 m', false],
                ],
                'solution' => "Step 1: Multiply km by 1,000 to get m.\nAnswer: 9,000 m, 25,000 m, 41 km, 55 km, 82,000 m",
            ],
            [
                'name' => '[Board S2] Q28. Add or subtract: (a) 3 km 450 m + 4 km 650 m; (b) 63 m − 16 m 75 cm; and (c) 3 m 75 cm + 2 m 25 cm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 8 km 100 m; (b) 46 m 25 cm; (c) 6 m', true],
                    ['(a) 7 km 100 m; (b) 47 m 25 cm; (c) 5 m', false],
                    ['(a) 8 km 100 m; (b) 46 m 75 cm; (c) 6 m', false],
                    ['(a) 8 km 200 m; (b) 45 m 25 cm; (c) 5 m 50 cm', false],
                ],
                'solution' => "Step 1: 8 km 100 m; 46 m 25 cm; 6 m.\nAnswer: (a) 8 km 100 m; (b) 46 m 25 cm; (c) 6 m",
            ],
            [
                'name' => '[Board S2] Q29. Using the Vivek Express table (page 60), compare the distance between Guwahati (556 km) & Dimapur (306 km) with Bhubaneswar (2,007 km) & Jalpaiguri Road (983 km). Which pair is farther apart?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Bhubaneswar and Jalpaiguri Road (1,024 km > 250 km)', true],
                    ['Guwahati and Dimapur (250 km > 1,024 km)', false],
                    ['Both pairs are equally far apart', false],
                    ['Bhubaneswar and Jalpaiguri Road (1,124 km)', false],
                ],
                'solution' => "Step 1: 556 − 306 = 250 km; 2,007 − 983 = 1,024 km.\nAnswer: Bhubaneswar and Jalpaiguri Road (1,024 km > 250 km)",
            ],
            [
                'name' => '[Board S2] Q30. A 3-km race needs red and blue flags placed alternately every 50 m till the finish line. How many total flags, red flags, and blue flags are needed?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['60 flags total: 30 red and 30 blue', true],
                    ['30 flags total: 15 red and 15 blue', false],
                    ['50 flags total: 25 red and 25 blue', false],
                    ['60 red and 60 blue flags', false],
                ],
                'solution' => "Step 1: 3,000 ÷ 50 = 60 flags; alternating gives 30 red and 30 blue.\nAnswer: 60 flags total: 30 red and 30 blue",
            ],
            [
                'name' => '[Board S2] Q31. On the bag cloth double number line (page 67, ₹100 for 5 m), find the cost of 10 m, 20 m, and 40 m of cloth.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['10 m: ₹200; 20 m: ₹400; 40 m: ₹800', true],
                    ['10 m: ₹150; 20 m: ₹300; 40 m: ₹600', false],
                    ['10 m: ₹200; 20 m: ₹500; 40 m: ₹1,000', false],
                    ['10 m: ₹100; 20 m: ₹200; 40 m: ₹400', false],
                ],
                'solution' => "Step 1: At ₹20/m: 10×20=₹200; 20×20=₹400; 40×20=₹800.\nAnswer: 10 m: ₹200; 20 m: ₹400; 40 m: ₹800",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Compare all 5 pairs of rods from page 58 Q1 using <, =, >: (a) 456 cm ___ 5 m; (b) 55 cm + 200 cm ___ 200 cm + 54 cm; (c) 6 m 5 cm ___ 6 m 50 cm; (d) 2 m 150 cm ___ 3 m 50 cm; (e) 238 cm ___ 138 cm + 1 m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) < ; (b) > ; (c) < ; (d) = ; (e) =', true],
                    ['(a) > ; (b) > ; (c) < ; (d) = ; (e) =', false],
                    ['(a) < ; (b) < ; (c) > ; (d) < ; (e) =', false],
                    ['(a) < ; (b) > ; (c) < ; (d) > ; (e) <', false],
                ],
                'solution' => "Step 1: 456 < 500; 255 > 254; 605 < 650; 350 = 350; 238 = 238.\nAnswer: (a) < ; (b) > ; (c) < ; (d) = ; (e) =",
            ],
            [
                'name' => '[Board S2] Q33. Match all 5 pairs from page 58: 204 cm, 540 cm, 750 cm, 240 cm, and 404 cm with [5 m 40 cm, 2 m 204 cm, 2 m 4 cm, 2 m 40 cm, 6 m 150 cm].',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['204 cm = 2 m 4 cm; 540 cm = 5 m 40 cm; 750 cm = 6 m 150 cm; 240 cm = 2 m 40 cm; 404 cm = 2 m 204 cm', true],
                    ['204 cm = 2 m 40 cm; 540 cm = 5 m 40 cm; 750 cm = 2 m 204 cm; 240 cm = 2 m 4 cm; 404 cm = 6 m 150 cm', false],
                    ['204 cm = 2 m 204 cm; 540 cm = 6 m 150 cm; 750 cm = 5 m 40 cm', false],
                    ['None of them match each other', false],
                ],
                'solution' => "Step 1: Convert each m+cm expression to total cm (200+4, 500+40, 600+150, 200+40, 200+204).\nAnswer: 204 cm = 2 m 4 cm; 540 cm = 5 m 40 cm; 750 cm = 6 m 150 cm; 240 cm = 2 m 40 cm; 404 cm = 2 m 204 cm",
            ],
            [
                'name' => '[Board S2] Q34. Solve all 5 conversions from page 63: (a) 4 cm 5 mm = ___ mm; (b) 89 mm = ___ cm ___ mm; (c) 234 cm = ___ mm; (d) 514 mm = ___ cm ___ mm; (e) 6 m 34 cm = ___ cm.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 45 mm; (b) 8 cm 9 mm; (c) 2,340 mm; (d) 51 cm 4 mm; (e) 634 cm', true],
                    ['(a) 45 mm; (b) 8 cm 9 mm; (c) 234 mm; (d) 5 cm 14 mm; (e) 6,034 cm', false],
                    ['(a) 405 mm; (b) 9 cm 8 mm; (c) 2,340 mm; (d) 51 cm 4 mm; (e) 634 cm', false],
                    ['(a) 45 mm; (b) 8 cm 9 mm; (c) 23,400 mm; (d) 51 cm 4 mm; (e) 634 cm', false],
                ],
                'solution' => "Step 1: Use 1 cm = 10 mm and 1 m = 100 cm.\nAnswer: (a) 45 mm; (b) 8 cm 9 mm; (c) 2,340 mm; (d) 51 cm 4 mm; (e) 634 cm",
            ],
            [
                'name' => '[Board S2] Q35. Solve all 4 length problems: (a) Bhopal to Sanchi (48 km 700 m) minus Bhopal to waterfall (17 km 900 m); (b) Gulmarg Gondola (2 km 300 m + 2 km 650 m); (c) 20 shirts × 1 m 80 cm; and (d) 12 km 600 m road ÷ 6 days.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 30 km 800 m; (b) 4 km 950 m; (c) 36 m; (d) 2 km 100 m', true],
                    ['(a) 31 km 800 m; (b) 4 km 950 m; (c) 36 m; (d) 2 km 10 m', false],
                    ['(a) 30 km 800 m; (b) 5 km 950 m; (c) 26 m; (d) 2 km 100 m', false],
                    ['(a) 30 km 200 m; (b) 4 km 850 m; (c) 36 m; (d) 2 km 600 m', false],
                ],
                'solution' => "Step 1: Compute each subtraction, addition, multiplication, and division.\nAnswer: (a) 30 km 800 m; (b) 4 km 950 m; (c) 36 m; (d) 2 km 100 m",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Saji’s Walk & Electrician’s Cable (Pages 64–65):\nSaji walked 3 km 450 m in the morning and 4 km 650 m in the evening. Electricians needed 63 m of cable and used 16 m 75 cm.\n(i) How much did Saji walk in total?\n(ii) How much cable is left?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 8 km 100 m; (ii) 46 m 25 cm', true],
                    ['(i) 7 km 100 m; (ii) 46 m 25 cm', false],
                    ['(i) 8 km 100 m; (ii) 47 m 25 cm', false],
                    ['(i) 8 km 200 m; (ii) 45 m 25 cm', false],
                ],
                'solution' => "Step 1: 3,450+4,650 = 8,100 m = 8 km 100 m.\nStep 2: 6,300−1,675 = 4,625 cm = 46 m 25 cm.\nAnswer: (i) 8 km 100 m; (ii) 46 m 25 cm",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — World’s Tallest Statues (Page 58):\nStatue of Unity is 182 m, Statue of Liberty is 93 m, The Motherland Calls is 91 m, and Christ the Redeemer is 38 m.\n(i) Which two statues have the largest height difference, and what is it?\n(ii) Which statue’s height, when doubled, equals the Statue of Unity?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Statue of Unity and Christ the Redeemer (144 m); (ii) The Motherland Calls (91 m)', true],
                    ['(i) Statue of Unity and Statue of Liberty (89 m); (ii) Statue of Liberty (93 m)', false],
                    ['(i) Statue of Unity and Christ the Redeemer (154 m); (ii) The Motherland Calls', false],
                    ['(i) Statue of Liberty and Christ the Redeemer (55 m); (ii) Christ the Redeemer', false],
                ],
                'solution' => "Step 1: 182 − 38 = 144 m.\nStep 2: 91 × 2 = 182 m.\nAnswer: (i) Statue of Unity and Christ the Redeemer (144 m); (ii) The Motherland Calls (91 m)",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Vivek Express Journey (Pages 60–61):\nVivek Express runs from Dibrugarh to Kanniyakumari (4,187 km). Guwahati is at 556 km and Coimbatore JN is at 3,675 km from Dibrugarh.\n(i) What is the distance between Guwahati and Coimbatore JN?\n(ii) What is the distance between Kanniyakumari and Coimbatore JN?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3,119 km; (ii) 512 km', true],
                    ['(i) 3,219 km; (ii) 512 km', false],
                    ['(i) 3,119 km; (ii) 612 km', false],
                    ['(i) 3,019 km; (ii) 412 km', false],
                ],
                'solution' => "Step 1: 3,675 − 556 = 3,119 km.\nStep 2: 4,187 − 3,675 = 512 km.\nAnswer: (i) 3,119 km; (ii) 512 km",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Far and Near, Board Set-2',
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
