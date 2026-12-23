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

class Class5MathsChapter12RacingSecondsBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. How much time elapses between 03:18 p.m. and 08:18 p.m.?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 − 3 = 5 hours.',
                'options' => [
                    ['5 hours', true],
                    ['4 hours', false],
                    ['6 hours', false],
                    ['5 hours 18 minutes', false],
                ],
            ],
            [
                'name' => 'Q2. How many minutes did Ritu take to paint a picture if her time was 1 hour 35 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 + 35 = 95 minutes.',
                'options' => [
                    ['95 minutes', true],
                    ['85 minutes', false],
                    ['105 minutes', false],
                    ['135 minutes', false],
                ],
            ],
            [
                'name' => 'Q3. Write 09:35 p.m. in 24-hour clock format.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 + 12 = 21, so 21:35 hours.',
                'options' => [
                    ['21:35 hours', true],
                    ['19:35 hours', false],
                    ['09:35 hours', false],
                    ['23:35 hours', false],
                ],
            ],
            [
                'name' => 'Q4. Write 04:30 a.m. in 24-hour format.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Morning time before noon stays 04:30 hours.',
                'options' => [
                    ['04:30 hours', true],
                    ['16:30 hours', false],
                    ['14:30 hours', false],
                    ['06:30 hours', false],
                ],
            ],
            [
                'name' => 'Q5. Which 12-hour time matches 14:30 hours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 − 12 = 2, so 02:30 p.m.',
                'options' => [
                    ['02:30 p.m.', true],
                    ['04:30 p.m.', false],
                    ['02:30 a.m.', false],
                    ['12:30 p.m.', false],
                ],
            ],
            [
                'name' => 'Q6. In the 200m walking race (p. 156), which time stood 2nd among 01:55, 01:56, and 01:57?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '01:56 is 2nd place.',
                'options' => [
                    ['01:56 (1 min 56 sec)', true],
                    ['01:55 (1 min 55 sec)', false],
                    ['01:57 (1 min 57 sec)', false],
                    ['02:00 (2 min)', false],
                ],
            ],
            [
                'name' => 'Q7. Which activity usually takes seconds to complete?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Snapping fingers takes less than a second.',
                'options' => [
                    ['Snapping fingers', true],
                    ['Melting of an ice-cube', false],
                    ['Reading a chapter', false],
                    ['Painting a picture for 1 hour', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 159 (Clock 2), Raghav’s seconds hand moves from 3 to 7. How many seconds is that?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(7 − 3) × 5 = 4 × 5 = 20 seconds.',
                'options' => [
                    ['20 seconds', true],
                    ['4 seconds', false],
                    ['15 seconds', false],
                    ['25 seconds', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 159 (Clock 3), Ritu’s seconds hand moves from 9 to 12. How many seconds did she take?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(12 − 9) × 5 = 3 × 5 = 15 seconds.',
                'options' => [
                    ['15 seconds', true],
                    ['3 seconds', false],
                    ['45 seconds', false],
                    ['12 seconds', false],
                ],
            ],
            [
                'name' => 'Q10. On p. 160 (Clock 3), Raghav’s seconds hand starts at 9 and moves for 60 seconds. Where does it point?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 seconds is 1 full round, so it returns to 9.',
                'options' => [
                    ['9', true],
                    ['12', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q11. How many hours equal 480 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '480 ÷ 60 = 8 hours.',
                'options' => [
                    ['8 hours', true],
                    ['6 hours', false],
                    ['7 hours', false],
                    ['9 hours', false],
                ],
            ],
            [
                'name' => 'Q12. Convert 3 hours 15 minutes into minutes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 60 + 15 = 180 + 15 = 195 minutes.',
                'options' => [
                    ['195 minutes', true],
                    ['185 minutes', false],
                    ['215 minutes', false],
                    ['165 minutes', false],
                ],
            ],
            [
                'name' => 'Q13. Convert 75 minutes into hours and minutes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '75 = 60 + 15 = 1 hour 15 minutes.',
                'options' => [
                    ['1 hour 15 minutes', true],
                    ['1 hour 25 minutes', false],
                    ['1 hour 5 minutes', false],
                    ['2 hours 15 minutes', false],
                ],
            ],
            [
                'name' => 'Q14. How many seconds equal 5 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 60 = 300 seconds.',
                'options' => [
                    ['300 seconds', true],
                    ['120 seconds', false],
                    ['600 seconds', false],
                    ['250 seconds', false],
                ],
            ],
            [
                'name' => 'Q15. How many minutes equal 1,200 seconds?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1,200 ÷ 60 = 20 minutes.',
                'options' => [
                    ['20 minutes', true],
                    ['12 minutes', false],
                    ['15 minutes', false],
                    ['25 minutes', false],
                ],
            ],
            [
                'name' => 'Q16. Convert 4 minutes 8 seconds into seconds.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 60 + 8 = 240 + 8 = 248 seconds.',
                'options' => [
                    ['248 seconds', true],
                    ['48 seconds', false],
                    ['408 seconds', false],
                    ['288 seconds', false],
                ],
            ],
            [
                'name' => 'Q17. Alya goes out to play at 05:30 PM and comes back after 1 hour 10 minutes. At what time does she return?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '05:30 PM + 1 hr 10 min = 06:40 PM.',
                'options' => [
                    ['06:40 PM', true],
                    ['06:50 PM', false],
                    ['06:30 PM', false],
                    ['07:40 PM', false],
                ],
            ],
            [
                'name' => 'Q18. Raghu left at 08:00 hours and reached Nana ji’s house at 09:05 hours. How many minutes did his journey take?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 hour 5 minutes = 65 minutes.',
                'options' => [
                    ['65 minutes', true],
                    ['55 minutes', false],
                    ['75 minutes', false],
                    ['105 minutes', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 1,500 seconds equals 25 minutes. Reason (R): 1 minute = 60 seconds, and 25 × 60 = 1,500.',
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
                'name' => 'Q20. Assertion (A): 11:55 a.m. in 24-hour format is 23:55 hours. Reason (R): Morning times from 00:00 to 11:59 a.m. keep the same hour in 24-hour format.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (11:55 a.m. is 11:55 hours, whereas 23:55 hours is 11:55 p.m.), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Find the time elapsed between 01:15 p.m. and 01:42 p.m.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '42 − 15 = 27 minutes.',
                'options' => [
                    ['27 minutes', true],
                    ['37 minutes', false],
                    ['25 minutes', false],
                    ['17 minutes', false],
                ],
            ],
            [
                'name' => 'Q22. Convert 08:45 p.m. and 11:45 p.m. into 24-hour format.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '20:45 hours and 23:45 hours.',
                'options' => [
                    ['20:45 hours and 23:45 hours', true],
                    ['18:45 hours and 23:45 hours', false],
                    ['20:45 hours and 21:45 hours', false],
                    ['08:45 hours and 11:45 hours', false],
                ],
            ],
            [
                'name' => 'Q23. Convert 9 hours into minutes and 660 minutes into hours.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9 × 60 = 540 minutes; 660 ÷ 60 = 11 hours.',
                'options' => [
                    ['540 minutes and 11 hours', true],
                    ['540 minutes and 10 hours', false],
                    ['480 minutes and 11 hours', false],
                    ['560 minutes and 12 hours', false],
                ],
            ],
            [
                'name' => 'Q24. Convert 320 seconds into minutes and seconds.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '320 = 5 × 60 + 20 = 5 min 20 sec.',
                'options' => [
                    ['5 min 20 sec', true],
                    ['5 min 10 sec', false],
                    ['4 min 40 sec', false],
                    ['6 min 20 sec', false],
                ],
            ],
            [
                'name' => 'Q25. If lunch break starts at 12:30 PM and ends in 35 minutes, what time will lunch end?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '12:30 PM + 35 min = 01:05 PM.',
                'options' => [
                    ['01:05 PM', true],
                    ['01:15 PM', false],
                    ['12:55 PM', false],
                    ['01:00 PM', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. From the painting table (p. 155): Raghav 1 hr 20 min, Rani 2 hr 10 min, Ritu 1 hr 35 min. Find each child’s time in minutes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Raghav = 80 min, Rani = 130 min, Ritu = 95 min.',
                'options' => [
                    ['Raghav: 80 min, Rani: 130 min, Ritu: 95 min', true],
                    ['Raghav: 80 min, Rani: 120 min, Ritu: 95 min', false],
                    ['Raghav: 70 min, Rani: 130 min, Ritu: 85 min', false],
                    ['Raghav: 80 min, Rani: 130 min, Ritu: 105 min', false],
                ],
            ],
            [
                'name' => 'Q27. Convert 06:30 a.m., 02:30 p.m., and 05:30 p.m. into 24-hour format.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '06:30 hours, 14:30 hours, and 17:30 hours.',
                'options' => [
                    ['06:30 hours, 14:30 hours, 17:30 hours', true],
                    ['06:30 hours, 12:30 hours, 15:30 hours', false],
                    ['18:30 hours, 14:30 hours, 17:30 hours', false],
                    ['06:30 hours, 14:30 hours, 19:30 hours', false],
                ],
            ],
            [
                'name' => 'Q28. Convert: (i) 2 hours 45 minutes to minutes, (ii) 220 minutes to hours and minutes, (iii) 390 minutes to hours and minutes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 165 min; (ii) 3 hr 40 min; (iii) 6 hr 30 min.',
                'options' => [
                    ['(i) 165 min, (ii) 3 hr 40 min, (iii) 6 hr 30 min', true],
                    ['(i) 145 min, (ii) 3 hr 40 min, (iii) 6 hr 30 min', false],
                    ['(i) 165 min, (ii) 3 hr 20 min, (iii) 6 hr 10 min', false],
                    ['(i) 165 min, (ii) 4 hr 20 min, (iii) 6 hr 30 min', false],
                ],
            ],
            [
                'name' => 'Q29. Convert: (i) 10 min 13 sec to seconds, (ii) 15 min 40 sec to seconds, (iii) 700 sec to minutes and seconds.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 613 sec; (ii) 940 sec; (iii) 11 min 40 sec.',
                'options' => [
                    ['(i) 613 sec, (ii) 940 sec, (iii) 11 min 40 sec', true],
                    ['(i) 613 sec, (ii) 900 sec, (iii) 11 min 20 sec', false],
                    ['(i) 603 sec, (ii) 940 sec, (iii) 11 min 40 sec', false],
                    ['(i) 613 sec, (ii) 940 sec, (iii) 10 min 40 sec', false],
                ],
            ],
            [
                'name' => 'Q30. Jyoti went to play at 06:15 PM and returned after 1 hr 45 min. Ragini finished homework at 09:40 PM after 1 hr 10 min. Find when Jyoti returned and when Ragini started.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Jyoti returned at 08:00 PM; Ragini started at 08:30 PM.',
                'options' => [
                    ['Jyoti returned: 08:00 PM; Ragini started: 08:30 PM', true],
                    ['Jyoti returned: 07:45 PM; Ragini started: 08:30 PM', false],
                    ['Jyoti returned: 08:00 PM; Ragini started: 08:20 PM', false],
                    ['Jyoti returned: 08:15 PM; Ragini started: 08:30 PM', false],
                ],
            ],
            [
                'name' => 'Q31. On p. 160, Ritu’s seconds hand starts at 11 and she takes 40 seconds to wash a plate. Explain how to find the final position of the seconds hand.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'At 11, the hand is at 55 sec. Adding 5 sec reaches 12 (0 sec); the remaining 35 sec moves to 35 ÷ 5 = 7.',
                'options' => [
                    ['From 11 (55 sec), + 5 sec reaches 12, + 35 sec reaches 7', true],
                    ['From 11 (55 sec), + 40 sec reaches 9', false],
                    ['From 11, move 4 steps to 3', false],
                    ['From 11, move back to 5', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Match all 6 pairs from p. 156 Q7: 06:30 a.m., 08:45 p.m., 11:45 p.m., 04:30 a.m., 07:30 p.m., and 01:30 a.m. to their 24-hour clock times.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '06:30 a.m. = 06:30 hours; 08:45 p.m. = 20:45 hours; 11:45 p.m. = 23:45 hours; 04:30 a.m. = 04:30 hours; 07:30 p.m. = 19:30 hours; 01:30 a.m. = 01:30 hours.',
                'options' => [
                    ['06:30, 20:45, 23:45, 04:30, 19:30, 01:30 hours', true],
                    ['06:30, 18:45, 23:45, 04:30, 17:30, 01:30 hours', false],
                    ['18:30, 20:45, 23:45, 16:30, 19:30, 13:30 hours', false],
                    ['06:30, 20:45, 21:45, 04:30, 19:30, 13:30 hours', false],
                ],
            ],
            [
                'name' => 'Q33. Find the seconds taken in all 4 clocks on p. 159: (1) Rani: 12 to 6, (2) Raghav: 3 to 7, (3) Ritu: 9 to 12, (4) Raghu: 6 to 5. Also find the total time in minutes and seconds.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Rani = 30s, Raghav = 20s, Ritu = 15s, Raghu = 55s. Total = 30 + 20 + 15 + 55 = 120 seconds = 2 minutes.',
                'options' => [
                    ['30s, 20s, 15s, 55s; Total = 120 sec (2 minutes)', true],
                    ['30s, 20s, 15s, 5s; Total = 70 sec (1 min 10 sec)', false],
                    ['30s, 25s, 15s, 55s; Total = 125 sec (2 min 5 sec)', false],
                    ['15s, 20s, 30s, 55s; Total = 120 sec (2 minutes)', false],
                ],
            ],
            [
                'name' => 'Q34. Raghav studies 4 subjects for 50 minutes each (p. 162). Raghu travels from 08:00 hours to 09:05 hours. A picnic runs from 08:30 AM for 4 hours 10 minutes. Find: (a) Raghav’s total study time, (b) Raghu’s travel time, (c) Picnic return time.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 200 min = 3 hr 20 min; (b) 1 hr 5 min; (c) 12:40 PM.',
                'options' => [
                    ['(a) 3 hr 20 min, (b) 1 hr 5 min, (c) 12:40 PM', true],
                    ['(a) 3 hr 10 min, (b) 1 hr 5 min, (c) 12:40 PM', false],
                    ['(a) 3 hr 20 min, (b) 1 hr 50 min, (c) 01:40 PM', false],
                    ['(a) 4 hr 20 min, (b) 55 min, (c) 12:40 AM', false],
                ],
            ],
            [
                'name' => 'Q35. Solve all three: (a) Raji starts at 06:00 PM and finishes in 1 hr 30 min; (b) Alya starts at 05:30 PM and returns after 1 hr 10 min; (c) Current time is 08:35 PM, find the time after 8 hr 25 min.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 07:30 PM; (b) 06:40 PM; (c) 05:00 AM.',
                'options' => [
                    ['(a) 07:30 PM, (b) 06:40 PM, (c) 05:00 AM', true],
                    ['(a) 07:30 PM, (b) 06:40 PM, (c) 05:00 PM', false],
                    ['(a) 07:00 PM, (b) 06:50 PM, (c) 04:00 AM', false],
                    ['(a) 07:30 PM, (b) 06:30 PM, (c) 05:00 AM', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Yoga & Daily Routine): Raghav practises yoga from 6:00 a.m. to 6:25 a.m. Later he reads from 01:15 p.m. to 01:42 p.m. Answer: (i) Yoga duration, (ii) Reading duration, (iii) Combined time of both activities.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 25 min; (ii) 27 min; (iii) 25 + 27 = 52 minutes.',
                'options' => [
                    ['(i) 25 min, (ii) 27 min, (iii) 52 min', true],
                    ['(i) 25 min, (ii) 25 min, (iii) 50 min', false],
                    ['(i) 20 min, (ii) 27 min, (iii) 47 min', false],
                    ['(i) 25 min, (ii) 37 min, (iii) 62 min', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Seconds vs Minutes): A student lists activities from p. 157: Blinking of eyes, Snapping fingers, Melting of an ice-cube, Making a phone call. Answer: (i) Which two take seconds? (ii) Which two take minutes? (iii) How many seconds equal 1 minute?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Blinking of eyes and snapping fingers; (ii) Melting of an ice-cube and making a phone call; (iii) 60 seconds.',
                'options' => [
                    ['(i) Blinking & snapping, (ii) Ice-cube & phone call, (iii) 60 sec', true],
                    ['(i) Ice-cube & phone call, (ii) Blinking & snapping, (iii) 60 sec', false],
                    ['(i) Blinking & ice-cube, (ii) Snapping & phone call, (iii) 100 sec', false],
                    ['(i) Blinking & snapping, (ii) Ice-cube & phone call, (iii) 30 sec', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Double Number Line Conversions): On p. 162, 1 min = 60 sec, 2 min = 120 sec, 5 min = 300 sec, 10 min = 600 sec. Answer: (i) Seconds in 15 min, (ii) Seconds in 20 min, (iii) Minutes in 1,500 sec.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 900 sec; (ii) 1,200 sec; (iii) 25 min.',
                'options' => [
                    ['(i) 900 sec, (ii) 1,200 sec, (iii) 25 min', true],
                    ['(i) 900 sec, (ii) 1,000 sec, (iii) 25 min', false],
                    ['(i) 800 sec, (ii) 1,200 sec, (iii) 20 min', false],
                    ['(i) 900 sec, (ii) 1,200 sec, (iii) 30 min', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Racing Seconds, Board Set-3', $questions);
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
