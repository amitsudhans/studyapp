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

class Class5MathsChapter12RacingSecondsBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. On p. 155, Raghav started yoga at 6:00 a.m. and finished at 6:25 a.m. Express 6:25 a.m. in 24-hour format.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '06:25 hours.',
                'options' => [
                    ['06:25 hours', true],
                    ['18:25 hours', false],
                    ['16:25 hours', false],
                    ['05:25 hours', false],
                ],
            ],
            [
                'name' => 'Q2. How many minutes are in 2 hours 10 minutes (Rani’s painting time)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 60 + 10 = 130 minutes.',
                'options' => [
                    ['130 minutes', true],
                    ['120 minutes', false],
                    ['210 minutes', false],
                    ['90 minutes', false],
                ],
            ],
            [
                'name' => 'Q3. Write 02:30 p.m. in 24-hour format.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 + 12 = 14, so 14:30 hours.',
                'options' => [
                    ['14:30 hours', true],
                    ['02:30 hours', false],
                    ['12:30 hours', false],
                    ['16:30 hours', false],
                ],
            ],
            [
                'name' => 'Q4. Write 19:30 hours in 12-hour format.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '19 − 12 = 7, so 07:30 p.m.',
                'options' => [
                    ['07:30 p.m.', true],
                    ['07:30 a.m.', false],
                    ['09:30 p.m.', false],
                    ['05:30 p.m.', false],
                ],
            ],
            [
                'name' => 'Q5. Which of these is the 3rd place finish time in the 200m walking race (p. 156)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '01:57 (1 min 57 sec) is the slowest of the three, so it is 3rd place.',
                'options' => [
                    ['01:57 (1 min 57 sec)', true],
                    ['01:55 (1 min 55 sec)', false],
                    ['01:56 (1 min 56 sec)', false],
                    ['01:50 (1 min 50 sec)', false],
                ],
            ],
            [
                'name' => 'Q6. Convert 01:56 (1 min 56 sec) into seconds.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 + 56 = 116 seconds.',
                'options' => [
                    ['116 seconds', true],
                    ['156 seconds', false],
                    ['106 seconds', false],
                    ['96 seconds', false],
                ],
            ],
            [
                'name' => 'Q7. Which activity on p. 157 takes seconds?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Switching on and switching off the lights takes only a few seconds.',
                'options' => [
                    ['Switching on and switching off the lights', true],
                    ['Melting of an ice-cube', false],
                    ['Studying 4 subjects', false],
                    ['Going on a 4-hour picnic', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 159 (Clock 1), Rani’s seconds hand moves from 12 to 6. How many seconds is that?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 5 = 30 seconds.',
                'options' => [
                    ['30 seconds', true],
                    ['6 seconds', false],
                    ['15 seconds', false],
                    ['45 seconds', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 160 (Clock 1), Raghu starts at 12 and reads a sentence in 20 seconds. Where does the seconds hand point?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 ÷ 5 = 4.',
                'options' => [
                    ['4', true],
                    ['5', false],
                    ['2', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q10. How many minutes are in 4 hours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 60 = 240 minutes.',
                'options' => [
                    ['240 minutes', true],
                    ['180 minutes', false],
                    ['300 minutes', false],
                    ['120 minutes', false],
                ],
            ],
            [
                'name' => 'Q11. How many hours are in 720 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '720 ÷ 60 = 12 hours.',
                'options' => [
                    ['12 hours', true],
                    ['10 hours', false],
                    ['11 hours', false],
                    ['8 hours', false],
                ],
            ],
            [
                'name' => 'Q12. Convert 4 hours 20 minutes into minutes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 60 + 20 = 260 minutes.',
                'options' => [
                    ['260 minutes', true],
                    ['240 minutes', false],
                    ['420 minutes', false],
                    ['220 minutes', false],
                ],
            ],
            [
                'name' => 'Q13. Convert 390 minutes into hours and minutes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '390 = 6 × 60 + 30 = 6 hours 30 minutes.',
                'options' => [
                    ['6 hours 30 minutes', true],
                    ['6 hours 10 minutes', false],
                    ['5 hours 30 minutes', false],
                    ['6 hours 50 minutes', false],
                ],
            ],
            [
                'name' => 'Q14. How many seconds are in 10 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 60 = 600 seconds.',
                'options' => [
                    ['600 seconds', true],
                    ['300 seconds', false],
                    ['900 seconds', false],
                    ['1,200 seconds', false],
                ],
            ],
            [
                'name' => 'Q15. Convert 700 seconds into minutes and seconds.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '700 = 11 × 60 + 40 = 11 min 40 sec.',
                'options' => [
                    ['11 min 40 sec', true],
                    ['11 min 20 sec', false],
                    ['10 min 40 sec', false],
                    ['12 min 40 sec', false],
                ],
            ],
            [
                'name' => 'Q16. Convert 1,000 seconds into minutes and seconds.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1,000 = 16 × 60 + 40 = 16 min 40 sec.',
                'options' => [
                    ['16 min 40 sec', true],
                    ['16 min 20 sec', false],
                    ['15 min 40 sec', false],
                    ['10 min 00 sec', false],
                ],
            ],
            [
                'name' => 'Q17. Raji started her homework at 06:00 PM and finished in 1 hour 30 minutes. When did she finish?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '06:00 PM + 1 hr 30 min = 07:30 PM.',
                'options' => [
                    ['07:30 PM', true],
                    ['07:00 PM', false],
                    ['08:30 PM', false],
                    ['06:30 PM', false],
                ],
            ],
            [
                'name' => 'Q18. A school lunch break starts at 12:30 PM and ends in 35 minutes. When does it end?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12:30 PM + 35 min = 01:05 PM.',
                'options' => [
                    ['01:05 PM', true],
                    ['12:55 PM', false],
                    ['01:15 PM', false],
                    ['01:35 PM', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 2 hours 45 minutes equals 165 minutes. Reason (R): 2 hours = 120 minutes, and 120 + 45 = 165 minutes.',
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
                'name' => 'Q20. Assertion (A): 08:35 PM plus 8 hours 25 minutes gives 05:00 PM. Reason (R): Crossing midnight changes PM to AM.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (08:35 PM + 8 hr 25 min crosses midnight to 05:00 AM, not 05:00 PM), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Find the time elapsed between 09:15 a.m. and 11:30 a.m.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 hours 15 minutes.',
                'options' => [
                    ['2 hours 15 minutes', true],
                    ['2 hours 45 minutes', false],
                    ['1 hour 45 minutes', false],
                    ['3 hours 15 minutes', false],
                ],
            ],
            [
                'name' => 'Q22. Convert 05:30 p.m. and 11:55 a.m. into 24-hour format.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '17:30 hours and 11:55 hours.',
                'options' => [
                    ['17:30 hours and 11:55 hours', true],
                    ['15:30 hours and 11:55 hours', false],
                    ['17:30 hours and 23:55 hours', false],
                    ['05:30 hours and 11:55 hours', false],
                ],
            ],
            [
                'name' => 'Q23. Convert 1 hour 10 minutes into minutes and 75 minutes into hours and minutes.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '70 minutes and 1 hour 15 minutes.',
                'options' => [
                    ['70 min and 1 hr 15 min', true],
                    ['70 min and 1 hr 25 min', false],
                    ['80 min and 1 hr 15 min', false],
                    ['110 min and 1 hr 15 min', false],
                ],
            ],
            [
                'name' => 'Q24. Convert 15 minutes 40 seconds into seconds.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '15 × 60 + 40 = 940 seconds.',
                'options' => [
                    ['940 seconds', true],
                    ['900 seconds', false],
                    ['960 seconds', false],
                    ['1,540 seconds', false],
                ],
            ],
            [
                'name' => 'Q25. On p. 159 (Clock 4), Raghu’s seconds hand moves clockwise from 6 to 5. How many seconds did he take?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '55 seconds.',
                'options' => [
                    ['55 seconds', true],
                    ['5 seconds', false],
                    ['25 seconds', false],
                    ['35 seconds', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Convert 08:35 hours, 14:30 hours, and 23:45 hours into 12-hour format.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '08:35 a.m., 02:30 p.m., and 11:45 p.m.',
                'options' => [
                    ['08:35 a.m., 02:30 p.m., 11:45 p.m.', true],
                    ['08:35 p.m., 02:30 p.m., 11:45 p.m.', false],
                    ['08:35 a.m., 04:30 p.m., 11:45 a.m.', false],
                    ['08:35 a.m., 02:30 a.m., 01:45 p.m.', false],
                ],
            ],
            [
                'name' => 'Q27. Convert: (i) 4 hr 20 min to minutes, (ii) 220 min to hours and minutes, (iii) 660 min to hours.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 260 min; (ii) 3 hr 40 min; (iii) 11 hours.',
                'options' => [
                    ['(i) 260 min, (ii) 3 hr 40 min, (iii) 11 hr', true],
                    ['(i) 240 min, (ii) 3 hr 40 min, (iii) 11 hr', false],
                    ['(i) 260 min, (ii) 3 hr 20 min, (iii) 10 hr', false],
                    ['(i) 260 min, (ii) 4 hr 20 min, (iii) 11 hr', false],
                ],
            ],
            [
                'name' => 'Q28. Convert: (i) 225 sec to min and sec, (ii) 4 min 8 sec to sec, (iii) 10 min 13 sec to sec.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 3 min 45 sec; (ii) 248 sec; (iii) 613 sec.',
                'options' => [
                    ['(i) 3 min 45 sec, (ii) 248 sec, (iii) 613 sec', true],
                    ['(i) 3 min 25 sec, (ii) 248 sec, (iii) 613 sec', false],
                    ['(i) 3 min 45 sec, (ii) 240 sec, (iii) 603 sec', false],
                    ['(i) 4 min 25 sec, (ii) 248 sec, (iii) 613 sec', false],
                ],
            ],
            [
                'name' => 'Q29. Raghav studies 4 subjects for 50 minutes each. Raghu walks from 08:00 hours to 09:05 hours. Express both durations in minutes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Raghav: 4 × 50 = 200 minutes. Raghu: 1 hr 5 min = 65 minutes.',
                'options' => [
                    ['200 minutes and 65 minutes', true],
                    ['200 minutes and 55 minutes', false],
                    ['180 minutes and 65 minutes', false],
                    ['200 minutes and 105 minutes', false],
                ],
            ],
            [
                'name' => 'Q30. Jyoti plays from 06:15 PM for 1 hr 45 min, and Alya plays from 05:30 PM for 1 hr 10 min. Find when each returns home.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Jyoti: 08:00 PM; Alya: 06:40 PM.',
                'options' => [
                    ['Jyoti: 08:00 PM; Alya: 06:40 PM', true],
                    ['Jyoti: 07:45 PM; Alya: 06:40 PM', false],
                    ['Jyoti: 08:00 PM; Alya: 06:50 PM', false],
                    ['Jyoti: 08:15 PM; Alya: 06:30 PM', false],
                ],
            ],
            [
                'name' => 'Q31. In the 200m walking race (p. 156), the podium times are 01:55, 01:56, and 01:57. Convert all three times into seconds.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '115 sec, 116 sec, and 117 sec.',
                'options' => [
                    ['115 sec, 116 sec, and 117 sec', true],
                    ['155 sec, 156 sec, and 157 sec', false],
                    ['105 sec, 106 sec, and 107 sec', false],
                    ['115 sec, 126 sec, and 137 sec', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Convert all 6 times from p. 156 Q6: 05:30 a.m., 08:35 hours (to 12h), 11:55 a.m., 02:30 p.m., 05:30 p.m., 09:35 p.m.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '05:30 hours, 08:35 a.m., 11:55 hours, 14:30 hours, 17:30 hours, 21:35 hours.',
                'options' => [
                    ['05:30 h, 08:35 a.m., 11:55 h, 14:30 h, 17:30 h, 21:35 h', true],
                    ['05:30 h, 08:35 p.m., 23:55 h, 14:30 h, 17:30 h, 21:35 h', false],
                    ['05:30 h, 08:35 a.m., 11:55 h, 12:30 h, 15:30 h, 19:35 h', false],
                    ['17:30 h, 08:35 a.m., 11:55 h, 14:30 h, 17:30 h, 21:35 h', false],
                ],
            ],
            [
                'name' => 'Q33. Complete all conversions on p. 161 (b): (i) 1 hr 10 min, (ii) 2 hr 45 min, (iii) 3 hr 15 min, (iv) 4 hr 20 min, and (v) 75 min, (vi) 150 min.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) 70 min, (ii) 165 min, (iii) 195 min, (iv) 260 min, (v) 1 hr 15 min, (vi) 2 hr 30 min.',
                'options' => [
                    ['70, 165, 195, 260 min; 1h 15m, 2h 30m', true],
                    ['70, 145, 195, 260 min; 1h 25m, 2h 30m', false],
                    ['80, 165, 185, 240 min; 1h 15m, 2h 20m', false],
                    ['70, 165, 215, 260 min; 1h 15m, 2h 30m', false],
                ],
            ],
            [
                'name' => 'Q34. Solve the seconds hand problems on p. 160: (1) 12 + 20s, (2) 3 + 30s, (3) 9 + 60s, (4) 11 + 40s, and state the final clock numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) points to 4; (2) points to 9; (3) points to 9; (4) points to 7.',
                'options' => [
                    ['(1) 4, (2) 9, (3) 9, (4) 7', true],
                    ['(1) 4, (2) 6, (3) 12, (4) 7', false],
                    ['(1) 2, (2) 9, (3) 3, (4) 7', false],
                    ['(1) 4, (2) 9, (3) 9, (4) 5', false],
                ],
            ],
            [
                'name' => 'Q35. Solve: (a) Picnic starts 08:30 AM for 4 hr 10 min; (b) Ragini finishes at 09:40 PM after 1 hr 10 min; (c) Lunch starts 12:30 PM for 35 min; (d) Now 08:35 PM, find time after 8 hr 25 min.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 12:40 PM; (b) 08:30 PM; (c) 01:05 PM; (d) 05:00 AM.',
                'options' => [
                    ['(a) 12:40 PM, (b) 08:30 PM, (c) 01:05 PM, (d) 05:00 AM', true],
                    ['(a) 12:40 AM, (b) 08:30 PM, (c) 01:05 PM, (d) 05:00 PM', false],
                    ['(a) 12:40 PM, (b) 08:20 PM, (c) 12:55 PM, (d) 05:00 AM', false],
                    ['(a) 01:40 PM, (b) 08:30 PM, (c) 01:05 PM, (d) 04:00 AM', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Painting Contest): Raghav takes 1 hr 20 min, Rani takes 2 hr 10 min, and Ritu takes 1 hr 35 min. Answer: (i) Who was fastest? (ii) Who was slowest? (iii) Difference in minutes between slowest and fastest.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Raghav (80 min); (ii) Rani (130 min); (iii) 130 − 80 = 50 minutes.',
                'options' => [
                    ['(i) Raghav, (ii) Rani, (iii) 50 min', true],
                    ['(i) Ritu, (ii) Rani, (iii) 35 min', false],
                    ['(i) Raghav, (ii) Ritu, (iii) 15 min', false],
                    ['(i) Rani, (ii) Raghav, (iii) 50 min', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Seconds Clock Activity): On p. 159, Rani takes 30 sec (12 to 6), Raghav takes 20 sec (3 to 7), Ritu takes 15 sec (9 to 12). Answer: (i) Total seconds for all three, (ii) Express total in min and sec, (iii) Who took the least time?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 30 + 20 + 15 = 65 sec; (ii) 1 min 5 sec; (iii) Ritu (15 sec).',
                'options' => [
                    ['(i) 65 sec, (ii) 1 min 5 sec, (iii) Ritu', true],
                    ['(i) 60 sec, (ii) 1 min, (iii) Raghav', false],
                    ['(i) 75 sec, (ii) 1 min 15 sec, (iii) Ritu', false],
                    ['(i) 65 sec, (ii) 1 min 5 sec, (iii) Rani', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Hours & Minutes Double Line): On p. 161, 1 hr = 60 min, 2 hr = 120 min, 7 hr = 420 min, 8 hr = 480 min. Answer: (i) Minutes in 9 hr, (ii) Hours in 660 min, (iii) Hours in 720 min.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 9 × 60 = 540 min; (ii) 660 ÷ 60 = 11 hr; (iii) 720 ÷ 60 = 12 hr.',
                'options' => [
                    ['(i) 540 min, (ii) 11 hr, (iii) 12 hr', true],
                    ['(i) 540 min, (ii) 10 hr, (iii) 12 hr', false],
                    ['(i) 480 min, (ii) 11 hr, (iii) 14 hr', false],
                    ['(i) 560 min, (ii) 11 hr, (iii) 12 hr', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Racing Seconds, Board Set-4', $questions);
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
