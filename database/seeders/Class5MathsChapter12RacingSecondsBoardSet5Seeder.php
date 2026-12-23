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

class Class5MathsChapter12RacingSecondsBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. On p. 155, Raghav starts yoga at 6:00 a.m. What is this time in 24-hour format?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '06:00 hours.',
                'options' => [
                    ['06:00 hours', true],
                    ['18:00 hours', false],
                    ['00:06 hours', false],
                    ['16:00 hours', false],
                ],
            ],
            [
                'name' => 'Q2. Find the elapsed time from 01:15 p.m. to 01:42 p.m.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '42 − 15 = 27 minutes.',
                'options' => [
                    ['27 minutes', true],
                    ['25 minutes', false],
                    ['17 minutes', false],
                    ['37 minutes', false],
                ],
            ],
            [
                'name' => 'Q3. Write 07:30 p.m. in 24-hour format.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 + 12 = 19, so 19:30 hours.',
                'options' => [
                    ['19:30 hours', true],
                    ['07:30 hours', false],
                    ['17:30 hours', false],
                    ['21:30 hours', false],
                ],
            ],
            [
                'name' => 'Q4. Write 01:30 a.m. in 24-hour format.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '01:30 hours.',
                'options' => [
                    ['01:30 hours', true],
                    ['13:30 hours', false],
                    ['11:30 hours', false],
                    ['21:30 hours', false],
                ],
            ],
            [
                'name' => 'Q5. Convert 01:55 (1 min 55 sec) into seconds.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 + 55 = 115 seconds.',
                'options' => [
                    ['115 seconds', true],
                    ['155 seconds', false],
                    ['105 seconds', false],
                    ['95 seconds', false],
                ],
            ],
            [
                'name' => 'Q6. Which activity takes minutes rather than seconds?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Making a phone call or melting an ice-cube takes minutes.',
                'options' => [
                    ['Making a phone call', true],
                    ['Blinking of eyes', false],
                    ['Snapping fingers', false],
                    ['Switching off a light', false],
                ],
            ],
            [
                'name' => 'Q7. On p. 159 (Clock 3), Ritu’s seconds hand moves from 9 to 12. How many seconds did she take?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 seconds.',
                'options' => [
                    ['15 seconds', true],
                    ['3 seconds', false],
                    ['45 seconds', false],
                    ['20 seconds', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 160 (Clock 2), Rani starts with the seconds hand at 3 and takes 30 seconds. Where does the hand point?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 + 30 = 45 sec → points to 9.',
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['12', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q9. How many minutes are in 9 hours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 × 60 = 540 minutes.',
                'options' => [
                    ['540 minutes', true],
                    ['480 minutes', false],
                    ['600 minutes', false],
                    ['450 minutes', false],
                ],
            ],
            [
                'name' => 'Q10. How many hours are in 660 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '660 ÷ 60 = 11 hours.',
                'options' => [
                    ['11 hours', true],
                    ['10 hours', false],
                    ['12 hours', false],
                    ['9 hours', false],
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
                    ['60 minutes', false],
                ],
            ],
            [
                'name' => 'Q12. Convert 150 minutes into hours and minutes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 hours 30 minutes.',
                'options' => [
                    ['2 hours 30 minutes', true],
                    ['2 hours 15 minutes', false],
                    ['1 hour 50 minutes', false],
                    ['3 hours', false],
                ],
            ],
            [
                'name' => 'Q13. How many seconds are in 25 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 × 60 = 1,500 seconds.',
                'options' => [
                    ['1,500 seconds', true],
                    ['1,200 seconds', false],
                    ['250 seconds', false],
                    ['1,800 seconds', false],
                ],
            ],
            [
                'name' => 'Q14. Convert 320 seconds into minutes and seconds.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 min 20 sec.',
                'options' => [
                    ['5 min 20 sec', true],
                    ['3 min 20 sec', false],
                    ['5 min 10 sec', false],
                    ['6 min 20 sec', false],
                ],
            ],
            [
                'name' => 'Q15. Convert 15 minutes 40 seconds into seconds.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 × 60 + 40 = 940 seconds.',
                'options' => [
                    ['940 seconds', true],
                    ['900 seconds', false],
                    ['1,540 seconds', false],
                    ['960 seconds', false],
                ],
            ],
            [
                'name' => 'Q16. Jyoti went to play at 06:15 PM and returned after 1 hour 45 minutes. When did she return?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '08:00 PM.',
                'options' => [
                    ['08:00 PM', true],
                    ['07:45 PM', false],
                    ['08:15 PM', false],
                    ['07:30 PM', false],
                ],
            ],
            [
                'name' => 'Q17. A picnic group left at 08:30 AM and returned after 4 hours 10 minutes. When did they return?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12:40 PM.',
                'options' => [
                    ['12:40 PM', true],
                    ['12:40 AM', false],
                    ['01:40 PM', false],
                    ['12:20 PM', false],
                ],
            ],
            [
                'name' => 'Q18. It is 08:35 PM right now. What time will it be after 8 hours 25 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '05:00 AM.',
                'options' => [
                    ['05:00 AM', true],
                    ['05:00 PM', false],
                    ['04:00 AM', false],
                    ['04:35 AM', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 3 hours 15 minutes equals 195 minutes. Reason (R): 3 × 60 = 180 minutes, and 180 + 15 = 195 minutes.',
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
                'name' => 'Q20. Assertion (A): 220 minutes is equal to 3 hours 20 minutes. Reason (R): 3 hours = 180 minutes, and 220 − 180 = 40 minutes.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (220 minutes = 3 hours 40 minutes, not 3 hours 20 minutes), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Find the time elapsed between 03:18 p.m. and 08:18 p.m.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8 − 3 = 5 hours.',
                'options' => [
                    ['5 hours', true],
                    ['4 hours', false],
                    ['6 hours', false],
                    ['5 hours 18 minutes', false],
                ],
            ],
            [
                'name' => 'Q22. Convert 04:30 a.m. and 08:45 p.m. into 24-hour format.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '04:30 hours and 20:45 hours.',
                'options' => [
                    ['04:30 hours and 20:45 hours', true],
                    ['16:30 hours and 20:45 hours', false],
                    ['04:30 hours and 18:45 hours', false],
                    ['04:30 hours and 08:45 hours', false],
                ],
            ],
            [
                'name' => 'Q23. Convert 7 hours into minutes and 480 minutes into hours.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '420 minutes and 8 hours.',
                'options' => [
                    ['420 minutes and 8 hours', true],
                    ['420 minutes and 6 hours', false],
                    ['360 minutes and 8 hours', false],
                    ['480 minutes and 7 hours', false],
                ],
            ],
            [
                'name' => 'Q24. Convert 4 minutes 8 seconds into seconds.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 × 60 + 8 = 248 seconds.',
                'options' => [
                    ['248 seconds', true],
                    ['240 seconds', false],
                    ['408 seconds', false],
                    ['48 seconds', false],
                ],
            ],
            [
                'name' => 'Q25. Alya goes out to play at 05:30 PM and comes back after 1 hour 10 minutes. At what time does she return?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '06:40 PM.',
                'options' => [
                    ['06:40 PM', true],
                    ['06:50 PM', false],
                    ['06:30 PM', false],
                    ['07:40 PM', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. On p. 155, Raghav took 1 hr 20 min, Rani took 2 hr 10 min, and Ritu took 1 hr 35 min to paint. Find the difference in minutes between Rani’s time and Raghav’s time.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Rani = 130 min, Raghav = 80 min. Difference = 130 − 80 = 50 minutes.',
                'options' => [
                    ['50 minutes', true],
                    ['35 minutes', false],
                    ['15 minutes', false],
                    ['40 minutes', false],
                ],
            ],
            [
                'name' => 'Q27. Read the seconds clocks on p. 159: (2) Raghav (3 to 7), (3) Ritu (9 to 12), and (4) Raghu (6 to 5). State all three durations in seconds.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Raghav = 20 sec, Ritu = 15 sec, Raghu = 55 sec.',
                'options' => [
                    ['20 sec, 15 sec, and 55 sec', true],
                    ['20 sec, 15 sec, and 5 sec', false],
                    ['25 sec, 15 sec, and 55 sec', false],
                    ['20 sec, 30 sec, and 55 sec', false],
                ],
            ],
            [
                'name' => 'Q28. Convert: (i) 2 hr 45 min to min, (ii) 75 min to hr and min, (iii) 390 min to hr and min.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 165 min; (ii) 1 hr 15 min; (iii) 6 hr 30 min.',
                'options' => [
                    ['(i) 165 min, (ii) 1 hr 15 min, (iii) 6 hr 30 min', true],
                    ['(i) 145 min, (ii) 1 hr 15 min, (iii) 6 hr 30 min', false],
                    ['(i) 165 min, (ii) 1 hr 25 min, (iii) 6 hr 10 min', false],
                    ['(i) 165 min, (ii) 1 hr 15 min, (iii) 5 hr 30 min', false],
                ],
            ],
            [
                'name' => 'Q29. Convert: (i) 225 sec to min and sec, (ii) 700 sec to min and sec, (iii) 10 min 13 sec to sec.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 3 min 45 sec; (ii) 11 min 40 sec; (iii) 613 sec.',
                'options' => [
                    ['(i) 3 min 45 sec, (ii) 11 min 40 sec, (iii) 613 sec', true],
                    ['(i) 3 min 25 sec, (ii) 11 min 40 sec, (iii) 613 sec', false],
                    ['(i) 3 min 45 sec, (ii) 11 min 20 sec, (iii) 603 sec', false],
                    ['(i) 4 min 25 sec, (ii) 11 min 40 sec, (iii) 613 sec', false],
                ],
            ],
            [
                'name' => 'Q30. Raghav studies 4 subjects for 50 minutes each (p. 162). Raghu leaves at 08:00 hours and arrives at 09:05 hours. State both durations in hours and minutes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Raghav: 3 hours 20 minutes; Raghu: 1 hour 5 minutes.',
                'options' => [
                    ['3 hr 20 min and 1 hr 5 min', true],
                    ['3 hr 10 min and 1 hr 5 min', false],
                    ['3 hr 20 min and 1 hr 50 min', false],
                    ['4 hr 20 min and 55 min', false],
                ],
            ],
            [
                'name' => 'Q31. Ragini finished homework at 09:40 PM after 1 hr 10 min. Lunch break started at 12:30 PM and lasted 35 min. Find when Ragini started and when lunch ended.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Ragini started at 08:30 PM; lunch ended at 01:05 PM.',
                'options' => [
                    ['08:30 PM and 01:05 PM', true],
                    ['08:20 PM and 01:05 PM', false],
                    ['08:30 PM and 12:55 PM', false],
                    ['08:50 PM and 01:15 PM', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Match all 6 pairs between 12-hour and 24-hour formats (p. 156 Q7): 06:30 a.m., 08:45 p.m., 11:45 p.m., 04:30 a.m., 07:30 p.m., 01:30 a.m.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '06:30 hours, 20:45 hours, 23:45 hours, 04:30 hours, 19:30 hours, 01:30 hours.',
                'options' => [
                    ['06:30, 20:45, 23:45, 04:30, 19:30, 01:30 hours', true],
                    ['06:30, 18:45, 23:45, 04:30, 17:30, 01:30 hours', false],
                    ['18:30, 20:45, 23:45, 16:30, 19:30, 13:30 hours', false],
                    ['06:30, 20:45, 21:45, 04:30, 19:30, 13:30 hours', false],
                ],
            ],
            [
                'name' => 'Q33. Complete the double number lines (pp. 161–162): (a) 4 hr = ___ min, 7 hr = ___ min, 9 hr = ___ min; (b) 5 min = ___ sec, 10 min = ___ sec, 15 min = ___ sec.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 240 min, 420 min, 540 min; (b) 300 sec, 600 sec, 900 sec.',
                'options' => [
                    ['(a) 240, 420, 540 min; (b) 300, 600, 900 sec', true],
                    ['(a) 240, 400, 540 min; (b) 300, 500, 900 sec', false],
                    ['(a) 180, 420, 540 min; (b) 250, 600, 800 sec', false],
                    ['(a) 240, 420, 560 min; (b) 300, 600, 1,000 sec', false],
                ],
            ],
            [
                'name' => 'Q34. On p. 160, find the clock numbers where the missing seconds hand points: (1) 12 + 20 sec, (2) 3 + 30 sec, (3) 9 + 60 sec, (4) 11 + 40 sec.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) 4; (2) 9; (3) 9; (4) 7.',
                'options' => [
                    ['(1) 4, (2) 9, (3) 9, (4) 7', true],
                    ['(1) 4, (2) 6, (3) 12, (4) 7', false],
                    ['(1) 2, (2) 9, (3) 9, (4) 5', false],
                    ['(1) 4, (2) 9, (3) 3, (4) 7', false],
                ],
            ],
            [
                'name' => 'Q35. Solve all four oral time problems (p. 163): (a) Jyoti: 06:15 PM + 1 hr 45 min; (b) Raji: 06:00 PM + 1 hr 30 min; (c) Picnic: 08:30 AM + 4 hr 10 min; (d) 08:35 PM + 8 hr 25 min.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 08:00 PM; (b) 07:30 PM; (c) 12:40 PM; (d) 05:00 AM.',
                'options' => [
                    ['(a) 08:00 PM, (b) 07:30 PM, (c) 12:40 PM, (d) 05:00 AM', true],
                    ['(a) 07:45 PM, (b) 07:30 PM, (c) 12:40 PM, (d) 05:00 PM', false],
                    ['(a) 08:00 PM, (b) 07:00 PM, (c) 01:40 PM, (d) 05:00 AM', false],
                    ['(a) 08:00 PM, (b) 07:30 PM, (c) 12:40 AM, (d) 04:00 AM', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (200m Walking Race): Akira, Sunita, and Mary finish in 01:55, 01:56, and 01:57 (Min. Sec.). Answer: (i) Who won 1st place (time)? (ii) Express 01:57 in seconds. (iii) How many seconds ahead of 3rd place was 1st place?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 01:55; (ii) 60 + 57 = 117 seconds; (iii) 117 − 115 = 2 seconds.',
                'options' => [
                    ['(i) 01:55, (ii) 117 sec, (iii) 2 sec', true],
                    ['(i) 01:57, (ii) 117 sec, (iii) 2 sec', false],
                    ['(i) 01:55, (ii) 157 sec, (iii) 1 sec', false],
                    ['(i) 01:56, (ii) 116 sec, (iii) 2 sec', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Seconds & Minutes Conversions): A student converts p. 162 values. Answer: (i) 1,000 sec in min and sec, (ii) 15 min 40 sec in sec, (iii) 1,500 sec in min.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 16 min 40 sec; (ii) 940 sec; (iii) 25 min.',
                'options' => [
                    ['(i) 16 min 40 sec, (ii) 940 sec, (iii) 25 min', true],
                    ['(i) 16 min 20 sec, (ii) 940 sec, (iii) 25 min', false],
                    ['(i) 16 min 40 sec, (ii) 900 sec, (iii) 20 min', false],
                    ['(i) 15 min 40 sec, (ii) 960 sec, (iii) 25 min', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Morning Yoga & Study): Raghav practises yoga from 6:00 a.m. to 6:25 a.m., then later studies 4 subjects for 50 minutes each. Answer: (i) Yoga duration in minutes, (ii) Study duration in hours and minutes, (iii) Total time spent on yoga and study.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 25 min; (ii) 3 hr 20 min (200 min); (iii) 200 + 25 = 225 min = 3 hr 45 min.',
                'options' => [
                    ['(i) 25 min, (ii) 3 hr 20 min, (iii) 3 hr 45 min', true],
                    ['(i) 25 min, (ii) 3 hr 10 min, (iii) 3 hr 35 min', false],
                    ['(i) 20 min, (ii) 3 hr 20 min, (iii) 3 hr 40 min', false],
                    ['(i) 25 min, (ii) 3 hr 20 min, (iii) 4 hr 05 min', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Racing Seconds, Board Set-5', $questions);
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
