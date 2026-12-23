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

class Class5MathsChapter12RacingSecondsBoardSet1Seeder extends Seeder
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
            ['name' => 'Chapter 12: Racing Seconds', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1-Q18) & Assertion-Reason (Q19-Q20)
            [
                'name' => 'Q1. On p. 155, Raghav starts practising yoga at 6:00 a.m. and finishes at 6:25 a.m. How much time did he spend practising yoga?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From 6:00 a.m. to 6:25 a.m. is 25 minutes.',
                'options' => [
                    ['25 minutes', true],
                    ['20 minutes', false],
                    ['30 minutes', false],
                    ['15 minutes', false],
                ],
            ],
            [
                'name' => 'Q2. Find the time elapsed from 01:15 p.m. to 01:42 p.m.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '42 − 15 = 27 minutes.',
                'options' => [
                    ['27 minutes', true],
                    ['25 minutes', false],
                    ['37 minutes', false],
                    ['17 minutes', false],
                ],
            ],
            [
                'name' => 'Q3. Who took the longest time to paint a picture among Raghav (1 hr 20 min), Rani (2 hr 10 min), and Ritu (1 hr 35 min)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rani took 2 hours 10 minutes, which is longer than both Ritu and Raghav.',
                'options' => [
                    ['Rani', true],
                    ['Raghav', false],
                    ['Ritu', false],
                    ['Raghav and Ritu tied', false],
                ],
            ],
            [
                'name' => 'Q4. Write 05:30 p.m. in 24-hour clock format.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Add 12 to the hour for p.m.: 5 + 12 = 17, so 17:30 hours.',
                'options' => [
                    ['17:30 hours', true],
                    ['05:30 hours', false],
                    ['15:30 hours', false],
                    ['19:30 hours', false],
                ],
            ],
            [
                'name' => 'Q5. Which 12-hour time corresponds to 20:45 hours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 − 12 = 8, so 20:45 hours is 08:45 p.m.',
                'options' => [
                    ['08:45 p.m.', true],
                    ['08:45 a.m.', false],
                    ['10:45 p.m.', false],
                    ['06:45 p.m.', false],
                ],
            ],
            [
                'name' => 'Q6. How many seconds are there in 1 minute?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 min = 60 seconds.',
                'options' => [
                    ['60 seconds', true],
                    ['30 seconds', false],
                    ['100 seconds', false],
                    ['12 seconds', false],
                ],
            ],
            [
                'name' => 'Q7. In the 200m walking race (p. 156), the three podium times are 01:55, 01:56, and 01:57 (Min. Sec.). Which time won 1st place?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The shortest time wins a race: 1 min 55 sec (01:55).',
                'options' => [
                    ['01:55 (1 min 55 sec)', true],
                    ['01:56 (1 min 56 sec)', false],
                    ['01:57 (1 min 57 sec)', false],
                    ['All tied', false],
                ],
            ],
            [
                'name' => 'Q8. Which of the following activities takes only seconds rather than minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Blinking of eyes (or snapping fingers) takes a second or less.',
                'options' => [
                    ['Blinking of eyes', true],
                    ['Melting of an ice-cube', false],
                    ['Cooking a full meal', false],
                    ['Watching a movie', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 159 (Clock 1), Rani’s seconds hand moves from 12 to 6. How many seconds did Rani take to get out of bed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From 12 to 6 is half a minute = 30 seconds.',
                'options' => [
                    ['30 seconds', true],
                    ['15 seconds', false],
                    ['6 seconds', false],
                    ['60 seconds', false],
                ],
            ],
            [
                'name' => 'Q10. On p. 160 (Clock 1), Raghu starts with the seconds hand at 12 and takes 20 seconds to read a sentence. To which number does the seconds hand point?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 ÷ 5 = 4, so the seconds hand points to 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['5', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q11. How many minutes are there in 7 hours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 × 60 = 420 minutes.',
                'options' => [
                    ['420 minutes', true],
                    ['360 minutes', false],
                    ['480 minutes', false],
                    ['400 minutes', false],
                ],
            ],
            [
                'name' => 'Q12. Convert 2 hours 45 minutes into minutes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 60 + 45 = 120 + 45 = 165 minutes.',
                'options' => [
                    ['165 minutes', true],
                    ['145 minutes', false],
                    ['245 minutes', false],
                    ['125 minutes', false],
                ],
            ],
            [
                'name' => 'Q13. Convert 150 minutes into hours and minutes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '150 = 120 + 30 = 2 hours 30 minutes.',
                'options' => [
                    ['2 hours 30 minutes', true],
                    ['1 hour 50 minutes', false],
                    ['2 hours 15 minutes', false],
                    ['3 hours 30 minutes', false],
                ],
            ],
            [
                'name' => 'Q14. Convert 10 minutes 13 seconds into seconds.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 60 + 13 = 600 + 13 = 613 seconds.',
                'options' => [
                    ['613 seconds', true],
                    ['113 seconds', false],
                    ['630 seconds', false],
                    ['1,013 seconds', false],
                ],
            ],
            [
                'name' => 'Q15. Convert 320 seconds into minutes and seconds.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '320 = 5 × 60 + 20 = 5 minutes 20 seconds.',
                'options' => [
                    ['5 min 20 sec', true],
                    ['3 min 20 sec', false],
                    ['5 min 10 sec', false],
                    ['6 min 20 sec', false],
                ],
            ],
            [
                'name' => 'Q16. Jyoti went to play at 06:15 PM and came back after 1 hour 45 minutes. At what time did she reach home?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '06:15 PM + 45 min = 07:00 PM; + 1 hr = 08:00 PM.',
                'options' => [
                    ['08:00 PM', true],
                    ['07:45 PM', false],
                    ['07:30 PM', false],
                    ['08:15 PM', false],
                ],
            ],
            [
                'name' => 'Q17. A school lunch break starts at 12:30 PM and ends in 35 minutes. At what time will lunch end?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12:30 PM + 30 min = 01:00 PM; + 5 min = 01:05 PM.',
                'options' => [
                    ['01:05 PM', true],
                    ['12:55 PM', false],
                    ['01:15 PM', false],
                    ['01:35 PM', false],
                ],
            ],
            [
                'name' => 'Q18. It is 08:35 PM right now. What time will it be after 8 hours and 25 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '08:35 PM + 25 min = 09:00 PM; + 8 hours = 05:00 AM.',
                'options' => [
                    ['05:00 AM', true],
                    ['05:00 PM', false],
                    ['04:00 AM', false],
                    ['04:35 AM', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 480 minutes equals 8 hours. Reason (R): There are 60 minutes in 1 hour, and 480 ÷ 60 = 8.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): 09:35 p.m. in 24-hour format is 19:35 hours. Reason (R): To convert p.m. times after 12:59 p.m. to 24-hour format, we add 12 to the hour.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (9 + 12 = 21, so 09:35 p.m. is 21:35 hours, not 19:35), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Find the time elapsed between: (a) 03:18 p.m. to 08:18 p.m., and (b) 09:15 a.m. to 11:30 a.m.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 5 hours; (b) 2 hours 15 minutes.',
                'options' => [
                    ['(a) 5 hours, (b) 2 hours 15 minutes', true],
                    ['(a) 4 hours, (b) 2 hours 15 minutes', false],
                    ['(a) 5 hours, (b) 1 hour 45 minutes', false],
                    ['(a) 6 hours, (b) 2 hours 30 minutes', false],
                ],
            ],
            [
                'name' => 'Q22. Convert 11:55 a.m. and 09:35 p.m. into 24-hour format.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '11:55 a.m. = 11:55 hours; 09:35 p.m. = 21:35 hours.',
                'options' => [
                    ['11:55 hours and 21:35 hours', true],
                    ['23:55 hours and 21:35 hours', false],
                    ['11:55 hours and 09:35 hours', false],
                    ['11:55 hours and 19:35 hours', false],
                ],
            ],
            [
                'name' => 'Q23. Convert 75 minutes and 220 minutes into hours and minutes.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '75 min = 1 hr 15 min; 220 min = 3 hr 40 min.',
                'options' => [
                    ['1 hr 15 min and 3 hr 40 min', true],
                    ['1 hr 25 min and 3 hr 40 min', false],
                    ['1 hr 15 min and 3 hr 20 min', false],
                    ['1 hr 15 min and 4 hr 20 min', false],
                ],
            ],
            [
                'name' => 'Q24. Convert 4 minutes 8 seconds into seconds, and 225 seconds into minutes and seconds.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 min 8 sec = 4×60 + 8 = 248 sec; 225 sec = 3×60 + 45 = 3 min 45 sec.',
                'options' => [
                    ['248 sec and 3 min 45 sec', true],
                    ['248 sec and 3 min 25 sec', false],
                    ['408 sec and 3 min 45 sec', false],
                    ['240 sec and 4 min 25 sec', false],
                ],
            ],
            [
                'name' => 'Q25. Raghu left his house at 08:00 hours and reached Nana ji’s house at 09:05 hours. How long did he take?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '08:00 to 09:00 is 1 hour, plus 5 minutes = 1 hour 5 minutes.',
                'options' => [
                    ['1 hour 5 minutes', true],
                    ['1 hour 50 minutes', false],
                    ['55 minutes', false],
                    ['2 hours 5 minutes', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Match the 12-hour times to 24-hour format: 06:30 a.m., 11:45 p.m., 07:30 p.m.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '06:30 a.m. = 06:30 hours; 11:45 p.m. = 23:45 hours; 07:30 p.m. = 19:30 hours.',
                'options' => [
                    ['06:30 hours, 23:45 hours, 19:30 hours', true],
                    ['18:30 hours, 23:45 hours, 07:30 hours', false],
                    ['06:30 hours, 11:45 hours, 19:30 hours', false],
                    ['06:30 hours, 21:45 hours, 17:30 hours', false],
                ],
            ],
            [
                'name' => 'Q27. Read the seconds clocks on p. 159: (i) Raghav’s seconds hand moves from 3 to 7; (ii) Ritu’s seconds hand moves from 9 to 12. How many seconds did each take?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Raghav: from 3 (15 sec) to 7 (35 sec) = 20 seconds. Ritu: from 9 (45 sec) to 12 (60 sec) = 15 seconds.',
                'options' => [
                    ['Raghav: 20 sec; Ritu: 15 sec', true],
                    ['Raghav: 4 sec; Ritu: 3 sec', false],
                    ['Raghav: 25 sec; Ritu: 15 sec', false],
                    ['Raghav: 20 sec; Ritu: 20 sec', false],
                ],
            ],
            [
                'name' => 'Q28. Convert: (i) 3 hours 15 minutes to minutes, (ii) 4 hours 20 minutes to minutes, (iii) 390 minutes to hours and minutes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 195 min; (ii) 260 min; (iii) 6 hours 30 minutes.',
                'options' => [
                    ['(i) 195 min, (ii) 260 min, (iii) 6 hr 30 min', true],
                    ['(i) 185 min, (ii) 260 min, (iii) 6 hr 30 min', false],
                    ['(i) 195 min, (ii) 240 min, (iii) 6 hr 15 min', false],
                    ['(i) 195 min, (ii) 260 min, (iii) 5 hr 30 min', false],
                ],
            ],
            [
                'name' => 'Q29. Raghav studies 4 subjects (Mathematics, English, Hindi, The World Around Us) and takes 50 minutes for each. Find the total study time in hours and minutes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '4 × 50 = 200 minutes = 3 hours 20 minutes.',
                'options' => [
                    ['3 hours 20 minutes', true],
                    ['3 hours 10 minutes', false],
                    ['2 hours 50 minutes', false],
                    ['4 hours 20 minutes', false],
                ],
            ],
            [
                'name' => 'Q30. Ragini took 1 hour 10 minutes to finish her homework at 09:40 PM. At what time did she start? Also, if Raji started at 06:00 PM and took 1 hour 30 minutes, when did Raji finish?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Ragini started at 09:40 PM − 1 hr 10 min = 08:30 PM. Raji finished at 06:00 PM + 1 hr 30 min = 07:30 PM.',
                'options' => [
                    ['Ragini started at 08:30 PM; Raji finished at 07:30 PM', true],
                    ['Ragini started at 08:20 PM; Raji finished at 07:30 PM', false],
                    ['Ragini started at 08:30 PM; Raji finished at 07:00 PM', false],
                    ['Ragini started at 08:50 PM; Raji finished at 07:30 PM', false],
                ],
            ],
            [
                'name' => 'Q31. A group of children left for a picnic at 08:30 AM and returned after 4 hours and 10 minutes. At what time did they return?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '08:30 AM + 4 hours = 12:30 PM; + 10 minutes = 12:40 PM.',
                'options' => [
                    ['12:40 PM', true],
                    ['12:40 AM', false],
                    ['01:40 PM', false],
                    ['12:20 PM', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Complete the double number line conversions (p. 161): find the missing minutes for 4 hr, 7 hr, and 9 hr, and find the missing hours for 120 min, 480 min, 660 min, and 720 min.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '4 hr = 240 min, 7 hr = 420 min, 9 hr = 540 min; 120 min = 2 hr, 480 min = 8 hr, 660 min = 11 hr, 720 min = 12 hr.',
                'options' => [
                    ['4h=240m, 7h=420m, 9h=540m; 120m=2h, 480m=8h, 660m=11h, 720m=12h', true],
                    ['4h=240m, 7h=400m, 9h=540m; 120m=2h, 480m=6h, 660m=11h, 720m=12h', false],
                    ['4h=180m, 7h=420m, 9h=560m; 120m=2h, 480m=8h, 660m=10h, 720m=12h', false],
                    ['4h=240m, 7h=420m, 9h=520m; 120m=3h, 480m=8h, 660m=11h, 720m=12h', false],
                ],
            ],
            [
                'name' => 'Q33. Complete the seconds double number line (p. 162): find the missing seconds for 5 min, 10 min, and 15 min, and find the missing minutes for 120 sec, 1,200 sec, and 1,500 sec.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '5 min = 300 sec, 10 min = 600 sec, 15 min = 900 sec; 120 sec = 2 min, 1,200 sec = 20 min, 1,500 sec = 25 min.',
                'options' => [
                    ['5m=300s, 10m=600s, 15m=900s; 120s=2m, 1200s=20m, 1500s=25m', true],
                    ['5m=300s, 10m=500s, 15m=900s; 120s=2m, 1200s=20m, 1500s=30m', false],
                    ['5m=250s, 10m=600s, 15m=800s; 120s=2m, 1200s=12m, 1500s=15m', false],
                    ['5m=300s, 10m=600s, 15m=900s; 120s=3m, 1200s=25m, 1500s=30m', false],
                ],
            ],
            [
                'name' => 'Q34. On p. 160, find where the missing seconds hand should point on the right clock for all 4 cases: (1) starts at 12, takes 20 sec; (2) starts at 3, takes 30 sec; (3) starts at 9, takes 60 sec; (4) starts at 11, takes 40 sec.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 0 + 20 = 20 sec → 4; (2) 15 + 30 = 45 sec → 9; (3) 45 + 60 = 105 → 45 sec → 9; (4) 55 + 40 = 95 → 35 sec → 7.',
                'options' => [
                    ['(1) 4, (2) 9, (3) 9, (4) 7', true],
                    ['(1) 4, (2) 6, (3) 12, (4) 7', false],
                    ['(1) 2, (2) 9, (3) 9, (4) 8', false],
                    ['(1) 4, (2) 9, (3) 3, (4) 5', false],
                ],
            ],
            [
                'name' => 'Q35. Convert the following (p. 162): (a) 700 sec to min and sec, (b) 1,000 sec to min and sec, (c) 15 min 40 sec to sec.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 700 = 11×60 + 40 = 11 min 40 sec; (b) 1,000 = 16×60 + 40 = 16 min 40 sec; (c) 15×60 + 40 = 940 sec.',
                'options' => [
                    ['(a) 11 min 40 sec, (b) 16 min 40 sec, (c) 940 sec', true],
                    ['(a) 11 min 20 sec, (b) 16 min 40 sec, (c) 940 sec', false],
                    ['(a) 11 min 40 sec, (b) 15 min 40 sec, (c) 900 sec', false],
                    ['(a) 12 min 40 sec, (b) 16 min 20 sec, (c) 960 sec', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (200m Walking Race): Akira, Sunita, and Mary finish a 200m race in 01:55, 01:56, and 01:57 (Min. Sec.). Answer: (i) How many seconds did the 1st-place winner take? (ii) What is the time difference between 1st and 3rd place? (iii) Why is "seconds" useful in races?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1 min 55 sec = 60 + 55 = 115 seconds; (ii) 57 − 55 = 2 seconds; (iii) Seconds measure small differences in short durations accurately.',
                'options' => [
                    ['(i) 115 sec, (ii) 2 sec, (iii) Measures small time differences accurately', true],
                    ['(i) 155 sec, (ii) 2 sec, (iii) Only measures hours', false],
                    ['(i) 115 sec, (ii) 1 sec, (iii) Replaces minutes completely', false],
                    ['(i) 117 sec, (ii) 2 sec, (iii) Measures distance', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Evening Schedule): Alya goes out to play at 05:30 PM and returns after 1 hour 10 minutes. Jyoti goes out at 06:15 PM and returns after 1 hour 45 minutes. Answer: (i) When does Alya return? (ii) When does Jyoti return? (iii) Who reaches home later and by how much?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Alya: 06:40 PM; (ii) Jyoti: 08:00 PM; (iii) Jyoti reaches later by 1 hour 20 minutes.',
                'options' => [
                    ['(i) 06:40 PM, (ii) 08:00 PM, (iii) Jyoti by 1 hr 20 min', true],
                    ['(i) 06:40 PM, (ii) 07:45 PM, (iii) Jyoti by 1 hr 05 min', false],
                    ['(i) 06:50 PM, (ii) 08:00 PM, (iii) Jyoti by 1 hr 10 min', false],
                    ['(i) 06:40 PM, (ii) 08:00 PM, (iii) Alya by 1 hr 20 min', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Painting Competition): Raghav takes 1 hr 20 min, Rani takes 2 hr 10 min, and Ritu takes 1 hr 35 min to paint a picture (p. 155). Answer: (i) Express Raghav’s time in minutes. (ii) Express Rani’s time in minutes. (iii) How much more time did Rani take than Ritu?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 80 min; (ii) 130 min; (iii) 130 − 95 = 35 minutes.',
                'options' => [
                    ['(i) 80 min, (ii) 130 min, (iii) 35 min', true],
                    ['(i) 80 min, (ii) 120 min, (iii) 25 min', false],
                    ['(i) 70 min, (ii) 130 min, (iii) 45 min', false],
                    ['(i) 80 min, (ii) 130 min, (iii) 50 min', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Racing Seconds, Board Set-1', $questions);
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
                ['name' => $examName, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                ['syllabus_id' => $syllabus->id, 'standard_id' => $standard->id, 'type' => 1, 'duration' => 180, 'status' => 1, 'created_by' => $admin->id, 'total_mark' => 80]
            );

            $questionSync = [];
            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    ['name' => $qData['name'], 'standard_id' => $standard->id, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                    ['description' => $qData['description'], 'type' => 1, 'marks' => $qData['marks'], 'status' => 1, 'created_by' => $admin->id, 'solution' => $qData['solution']]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create(['question_id' => $question->id, 'name' => $optText, 'is_correct' => $isCorrect ? 1 : 0, 'status' => 1]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
