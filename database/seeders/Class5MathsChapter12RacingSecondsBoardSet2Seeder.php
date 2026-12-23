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

class Class5MathsChapter12RacingSecondsBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. On p. 155, Raghav finished practising yoga at:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The right clock shows the hour hand just past 6 and the minute hand at 5, which is 6:25 a.m.',
                'options' => [
                    ['6:25 a.m.', true],
                    ['6:00 a.m.', false],
                    ['5:25 a.m.', false],
                    ['6:05 a.m.', false],
                ],
            ],
            [
                'name' => 'Q2. How much time elapses between 09:15 a.m. and 11:30 a.m.?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '09:15 to 11:15 is 2 hours; + 15 min = 2 hours 15 minutes.',
                'options' => [
                    ['2 hours 15 minutes', true],
                    ['2 hours 45 minutes', false],
                    ['1 hour 45 minutes', false],
                    ['3 hours 15 minutes', false],
                ],
            ],
            [
                'name' => 'Q3. Who took the least time to paint a picture among Raghav (1 hr 20 min), Rani (2 hr 10 min), and Ritu (1 hr 35 min)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Raghav took 1 hour 20 minutes, which is the least.',
                'options' => [
                    ['Raghav', true],
                    ['Rani', false],
                    ['Ritu', false],
                    ['All took equal time', false],
                ],
            ],
            [
                'name' => 'Q4. Write 08:35 hours in 12-hour format.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Hours less than 12 represent a.m.: 08:35 a.m.',
                'options' => [
                    ['08:35 a.m.', true],
                    ['08:35 p.m.', false],
                    ['12:35 p.m.', false],
                    ['20:35 p.m.', false],
                ],
            ],
            [
                'name' => 'Q5. Write 11:45 p.m. in 24-hour format.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '11 + 12 = 23, so 23:45 hours.',
                'options' => [
                    ['23:45 hours', true],
                    ['11:45 hours', false],
                    ['21:45 hours', false],
                    ['01:45 hours', false],
                ],
            ],
            [
                'name' => 'Q6. How many movements (ticks) of the seconds hand lead to a 1-minute shift of the minute hand?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 movements (60 seconds) of the seconds hand equal 1 minute.',
                'options' => [
                    ['60', true],
                    ['12', false],
                    ['30', false],
                    ['100', false],
                ],
            ],
            [
                'name' => 'Q7. Which of the following activities takes minutes rather than just a few seconds?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Melting of an ice-cube takes several minutes, whereas blinking, snapping fingers, and switching a light take seconds.',
                'options' => [
                    ['Melting of an ice-cube', true],
                    ['Blinking of eyes', false],
                    ['Snapping fingers', false],
                    ['Switching off a light', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 159 (Clock 4), Raghu’s seconds hand moves clockwise from 6 to 5. How many seconds did Raghu take?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From 6 to 12 is 30 sec, plus 12 to 5 is 25 sec = 55 seconds.',
                'options' => [
                    ['55 seconds', true],
                    ['5 seconds', false],
                    ['25 seconds', false],
                    ['35 seconds', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 160 (Clock 2), Rani’s seconds hand starts at 3 and she takes 30 seconds. Where should the seconds hand point?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 sec + 30 sec = 45 sec, which points to 9.',
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['12', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q10. On p. 160 (Clock 4), Ritu’s seconds hand starts at 11 and she takes 40 seconds. Where should the seconds hand point?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '55 + 40 = 95; 95 − 60 = 35 sec, which points to 7.',
                'options' => [
                    ['7', true],
                    ['5', false],
                    ['9', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q11. Convert 1 hour 10 minutes into minutes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 + 10 = 70 minutes.',
                'options' => [
                    ['70 minutes', true],
                    ['110 minutes', false],
                    ['80 minutes', false],
                    ['50 minutes', false],
                ],
            ],
            [
                'name' => 'Q12. Convert 4 hours 20 minutes into minutes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 60 + 20 = 240 + 20 = 260 minutes.',
                'options' => [
                    ['260 minutes', true],
                    ['240 minutes', false],
                    ['420 minutes', false],
                    ['220 minutes', false],
                ],
            ],
            [
                'name' => 'Q13. Convert 220 minutes into hours and minutes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '220 = 3 × 60 + 40 = 3 hours 40 minutes.',
                'options' => [
                    ['3 hours 40 minutes', true],
                    ['3 hours 20 minutes', false],
                    ['2 hours 40 minutes', false],
                    ['4 hours 20 minutes', false],
                ],
            ],
            [
                'name' => 'Q14. How many seconds are there in 15 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 × 60 = 900 seconds.',
                'options' => [
                    ['900 seconds', true],
                    ['600 seconds', false],
                    ['1,200 seconds', false],
                    ['150 seconds', false],
                ],
            ],
            [
                'name' => 'Q15. Convert 225 seconds into minutes and seconds.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '225 = 3 × 60 + 45 = 3 min 45 sec.',
                'options' => [
                    ['3 min 45 sec', true],
                    ['3 min 25 sec', false],
                    ['4 min 25 sec', false],
                    ['2 min 45 sec', false],
                ],
            ],
            [
                'name' => 'Q16. Convert 15 minutes 40 seconds into seconds.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 × 60 + 40 = 900 + 40 = 940 seconds.',
                'options' => [
                    ['940 seconds', true],
                    ['900 seconds', false],
                    ['960 seconds', false],
                    ['1,540 seconds', false],
                ],
            ],
            [
                'name' => 'Q17. Raghav takes 50 minutes to study each of 4 subjects. What is his total study time?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 50 = 200 minutes = 3 hours 20 minutes.',
                'options' => [
                    ['3 hours 20 minutes', true],
                    ['3 hours 10 minutes', false],
                    ['2 hours 40 minutes', false],
                    ['4 hours 20 minutes', false],
                ],
            ],
            [
                'name' => 'Q18. Ragini finished her homework at 09:40 PM after working for 1 hour 10 minutes. At what time did she start?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '09:40 PM − 1 hr 10 min = 08:30 PM.',
                'options' => [
                    ['08:30 PM', true],
                    ['08:20 PM', false],
                    ['08:50 PM', false],
                    ['07:30 PM', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In a race where finish times are 01:55, 01:56, and 01:57, the participant with 01:55 stands 1st. Reason (R): The person who takes the least time to cover the race distance wins.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): 390 minutes is equal to 6 hours 10 minutes. Reason (R): 6 × 60 = 360 minutes, and 390 − 360 = 30 minutes.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (390 minutes = 6 hours 30 minutes, not 6 hours 10 minutes), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. At what time did Raghav start yoga, and at what time did he finish (p. 155)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Started at 6:00 a.m. and finished at 6:25 a.m. (25 minutes).',
                'options' => [
                    ['Started at 6:00 a.m., finished at 6:25 a.m.', true],
                    ['Started at 6:00 a.m., finished at 6:30 a.m.', false],
                    ['Started at 5:30 a.m., finished at 6:00 a.m.', false],
                    ['Started at 6:05 a.m., finished at 6:25 a.m.', false],
                ],
            ],
            [
                'name' => 'Q22. Convert 07:30 p.m. and 01:30 a.m. into 24-hour format.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '07:30 p.m. = 19:30 hours; 01:30 a.m. = 01:30 hours.',
                'options' => [
                    ['19:30 hours and 01:30 hours', true],
                    ['07:30 hours and 13:30 hours', false],
                    ['17:30 hours and 01:30 hours', false],
                    ['19:30 hours and 13:30 hours', false],
                ],
            ],
            [
                'name' => 'Q23. Convert 3 hours 15 minutes to minutes, and 150 minutes to hours and minutes.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3 hr 15 min = 195 min; 150 min = 2 hr 30 min.',
                'options' => [
                    ['195 min and 2 hr 30 min', true],
                    ['185 min and 2 hr 30 min', false],
                    ['195 min and 1 hr 50 min', false],
                    ['195 min and 2 hr 15 min', false],
                ],
            ],
            [
                'name' => 'Q24. Convert 10 minutes 13 seconds into seconds.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '10 × 60 + 13 = 613 seconds.',
                'options' => [
                    ['613 seconds', true],
                    ['630 seconds', false],
                    ['113 seconds', false],
                    ['1,013 seconds', false],
                ],
            ],
            [
                'name' => 'Q25. Raji started homework at 06:00 PM and finished in 1 hour 30 minutes. At what time did she finish?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '06:00 PM + 1 hr 30 min = 07:30 PM.',
                'options' => [
                    ['07:30 PM', true],
                    ['07:00 PM', false],
                    ['08:00 PM', false],
                    ['07:15 PM', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Find the time elapsed between: (a) 01:15 p.m. to 01:42 p.m., (b) 03:18 p.m. to 08:18 p.m., and (c) 09:15 a.m. to 11:30 a.m.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 27 min; (b) 5 hours; (c) 2 hours 15 minutes.',
                'options' => [
                    ['(a) 27 min, (b) 5 hr, (c) 2 hr 15 min', true],
                    ['(a) 25 min, (b) 5 hr, (c) 2 hr 15 min', false],
                    ['(a) 27 min, (b) 4 hr, (c) 2 hr 30 min', false],
                    ['(a) 37 min, (b) 5 hr, (c) 1 hr 45 min', false],
                ],
            ],
            [
                'name' => 'Q27. Read the seconds clocks on p. 159: (1) Rani (12 to 6), (2) Raghav (3 to 7), (3) Ritu (9 to 12), (4) Raghu (6 to 5). State the seconds taken by Rani and Raghu.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Rani took 30 seconds; Raghu took 55 seconds.',
                'options' => [
                    ['Rani: 30 sec; Raghu: 55 sec', true],
                    ['Rani: 30 sec; Raghu: 5 sec', false],
                    ['Rani: 6 sec; Raghu: 55 sec', false],
                    ['Rani: 30 sec; Raghu: 25 sec', false],
                ],
            ],
            [
                'name' => 'Q28. Convert: (i) 700 sec to min and sec, (ii) 1,000 sec to min and sec.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 700 = 11×60 + 40 = 11 min 40 sec; (ii) 1,000 = 16×60 + 40 = 16 min 40 sec.',
                'options' => [
                    ['(i) 11 min 40 sec, (ii) 16 min 40 sec', true],
                    ['(i) 11 min 20 sec, (ii) 16 min 40 sec', false],
                    ['(i) 10 min 40 sec, (ii) 16 min 20 sec', false],
                    ['(i) 12 min 40 sec, (ii) 15 min 40 sec', false],
                ],
            ],
            [
                'name' => 'Q29. Raghu left at 08:00 hours and reached Nana ji’s house at 09:05 hours. How long did he take? Also express that duration in minutes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1 hour 5 minutes = 60 + 5 = 65 minutes.',
                'options' => [
                    ['1 hour 5 minutes (65 minutes)', true],
                    ['1 hour 50 minutes (110 minutes)', false],
                    ['55 minutes', false],
                    ['1 hour 15 minutes (75 minutes)', false],
                ],
            ],
            [
                'name' => 'Q30. Alya goes out to play at 05:30 PM and returns after 1 hour 10 minutes. Lunch break starts at 12:30 PM and ends in 35 minutes. Find both end times.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Alya returns at 06:40 PM; lunch ends at 01:05 PM.',
                'options' => [
                    ['Alya: 06:40 PM; Lunch: 01:05 PM', true],
                    ['Alya: 06:50 PM; Lunch: 01:05 PM', false],
                    ['Alya: 06:40 PM; Lunch: 12:55 PM', false],
                    ['Alya: 06:30 PM; Lunch: 01:15 PM', false],
                ],
            ],
            [
                'name' => 'Q31. It is 08:35 PM right now. What time will it be after 8 hours and 25 minutes? Explain orally in two steps.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Step 1: Add 25 minutes to 08:35 PM to get 09:00 PM. Step 2: Add 8 hours to 09:00 PM (9 + 8 = 17, 17 − 12 = 5) to get 05:00 AM.',
                'options' => [
                    ['05:00 AM (08:35 PM + 25 min = 09:00 PM, + 8 hr = 05:00 AM)', true],
                    ['05:00 PM (08:35 PM + 25 min = 09:00 PM, + 8 hr = 05:00 PM)', false],
                    ['04:00 AM', false],
                    ['04:35 AM', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Fill in the 12-hour and 24-hour table (p. 156 Q6): (a) ___ → 08:35 hours, (b) 11:55 a.m. → ___, (c) 05:30 p.m. → ___, (d) 09:35 p.m. → ___.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 08:35 a.m., (b) 11:55 hours, (c) 17:30 hours, (d) 21:35 hours.',
                'options' => [
                    ['(a) 08:35 a.m., (b) 11:55 hours, (c) 17:30 hours, (d) 21:35 hours', true],
                    ['(a) 08:35 p.m., (b) 11:55 hours, (c) 15:30 hours, (d) 19:35 hours', false],
                    ['(a) 08:35 a.m., (b) 23:55 hours, (c) 17:30 hours, (d) 21:35 hours', false],
                    ['(a) 08:35 a.m., (b) 11:55 hours, (c) 05:30 hours, (d) 09:35 hours', false],
                ],
            ],
            [
                'name' => 'Q33. Convert all four hours-and-minutes values on p. 161 (b) into minutes: (i) 1 hr 10 min, (ii) 2 hr 45 min, (iii) 3 hr 15 min, (iv) 4 hr 20 min.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) 70 min, (ii) 165 min, (iii) 195 min, (iv) 260 min.',
                'options' => [
                    ['(i) 70, (ii) 165, (iii) 195, (iv) 260 minutes', true],
                    ['(i) 70, (ii) 145, (iii) 195, (iv) 260 minutes', false],
                    ['(i) 80, (ii) 165, (iii) 185, (iv) 240 minutes', false],
                    ['(i) 70, (ii) 165, (iii) 215, (iv) 280 minutes', false],
                ],
            ],
            [
                'name' => 'Q34. Convert all four minute values on p. 161 (b) into hours and minutes: (v) 75 min, (vi) 150 min, (vii) 220 min, (viii) 390 min.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(v) 1 hr 15 min, (vi) 2 hr 30 min, (vii) 3 hr 40 min, (viii) 6 hr 30 min.',
                'options' => [
                    ['(v) 1h 15m, (vi) 2h 30m, (vii) 3h 40m, (viii) 6h 30m', true],
                    ['(v) 1h 15m, (vi) 2h 20m, (vii) 3h 40m, (viii) 6h 10m', false],
                    ['(v) 1h 25m, (vi) 2h 30m, (vii) 3h 20m, (viii) 6h 30m', false],
                    ['(v) 1h 15m, (vi) 2h 30m, (vii) 4h 20m, (viii) 6h 30m', false],
                ],
            ],
            [
                'name' => 'Q35. Convert all seconds/minutes problems on p. 162: (i) 320 sec, (ii) 225 sec, (iii) 700 sec, (iv) 1,000 sec, and (v) 10 min 13 sec, (vi) 4 min 8 sec, (vii) 15 min 40 sec.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '320s = 5m 20s; 225s = 3m 45s; 700s = 11m 40s; 1000s = 16m 40s; 10m 13s = 613s; 4m 8s = 248s; 15m 40s = 940s.',
                'options' => [
                    ['5m20s, 3m45s, 11m40s, 16m40s; 613s, 248s, 940s', true],
                    ['5m20s, 3m25s, 11m40s, 16m40s; 613s, 248s, 900s', false],
                    ['5m10s, 3m45s, 11m20s, 16m40s; 603s, 248s, 940s', false],
                    ['5m20s, 3m45s, 12m40s, 16m20s; 613s, 240s, 940s', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Raghav’s Study Routine): Raghav studies 4 subjects (Maths, English, Hindi, The World Around Us) for 50 minutes each. Answer: (i) Total study time in minutes, (ii) Total study time in hours and minutes, (iii) If he starts at 04:00 PM with no breaks, when does he finish?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 × 50 = 200 minutes; (ii) 3 hours 20 minutes; (iii) 04:00 PM + 3 hr 20 min = 07:20 PM.',
                'options' => [
                    ['(i) 200 min, (ii) 3 hr 20 min, (iii) 07:20 PM', true],
                    ['(i) 200 min, (ii) 3 hr 10 min, (iii) 07:10 PM', false],
                    ['(i) 180 min, (ii) 3 hr, (iii) 07:00 PM', false],
                    ['(i) 240 min, (ii) 4 hr, (iii) 08:00 PM', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Seconds Hand Practice): On p. 160, Raghu reads a sentence in 20 sec (from 12), Rani colours a rectangle in 30 sec (from 3), and Raghav walks to the garden in 60 sec (from 9). Answer: (i) Where does Raghu’s hand point? (ii) Where does Rani’s hand point? (iii) Where does Raghav’s hand point?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4; (ii) 9; (iii) 9 (60 seconds = 1 full rotation).',
                'options' => [
                    ['(i) 4, (ii) 9, (iii) 9', true],
                    ['(i) 4, (ii) 6, (iii) 12', false],
                    ['(i) 2, (ii) 9, (iii) 3', false],
                    ['(i) 4, (ii) 9, (iii) 12', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (School Picnic): A school group leaves for a picnic at 08:30 AM and returns after 4 hours 10 minutes. Answer: (i) Return time in 12-hour format, (ii) Return time in 24-hour format, (iii) Total picnic duration in minutes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12:40 PM; (ii) 12:40 hours; (iii) 4 × 60 + 10 = 250 minutes.',
                'options' => [
                    ['(i) 12:40 PM, (ii) 12:40 hours, (iii) 250 min', true],
                    ['(i) 12:40 AM, (ii) 00:40 hours, (iii) 250 min', false],
                    ['(i) 12:40 PM, (ii) 12:40 hours, (iii) 240 min', false],
                    ['(i) 01:40 PM, (ii) 13:40 hours, (iii) 250 min', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Racing Seconds, Board Set-2', $questions);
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
