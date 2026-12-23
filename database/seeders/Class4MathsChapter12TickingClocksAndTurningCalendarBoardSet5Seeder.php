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

class Class4MathsChapter12TickingClocksAndTurningCalendarBoardSet5Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 4', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 12: Ticking Clocks and Turning Calendar', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1–Q18) & Assertion–Reason (Q19–Q20)
            [
                'name' => 'Q1. How many days did February 2024 have (page 175)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2024 was a leap year, so February 2024 had 29 days.',
                'options' => [
                    ['29 days', true],
                    ['28 days', false],
                    ['30 days', false],
                    ['31 days', false],
                ],
            ],
            [
                'name' => 'Q2. Which leap year comes immediately before 2024?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2024 − 4 = 2020.',
                'options' => [
                    ['2020', true],
                    ['2016', false],
                    ['2022', false],
                    ['2023', false],
                ],
            ],
            [
                'name' => 'Q3. How many more days does a leap year have compared to a normal year?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '366 − 365 = 1 additional day.',
                'options' => [
                    ['1 day', true],
                    ['2 days', false],
                    ['4 days', false],
                    ['7 days', false],
                ],
            ],
            [
                'name' => 'Q4. If Today is Sunday, what day is Tomorrow?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The day after Sunday is Monday.',
                'options' => [
                    ['Monday', true],
                    ['Saturday', false],
                    ['Tuesday', false],
                    ['Friday', false],
                ],
            ],
            [
                'name' => 'Q5. In DD/MM/YYYY format, which number represents the month in 04/07/2024?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'MM = 07, which is July (the 7th month).',
                'options' => [
                    ['07 (July)', true],
                    ['04 (April)', false],
                    ['20 (20th)', false],
                    ['24 (24th)', false],
                ],
            ],
            [
                'name' => 'Q6. How many hours are there in 1 full day?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 day = 24 hours.',
                'options' => [
                    ['24 hours', true],
                    ['12 hours', false],
                    ['48 hours', false],
                    ['60 hours', false],
                ],
            ],
            [
                'name' => 'Q7. On a 24-hour digital clock, what is 12:00 AM?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12:00 AM is 00:00 hours.',
                'options' => [
                    ['00:00 hours', true],
                    ['12:00 hours', false],
                    ['24:00 hours', false],
                    ['01:00 hours', false],
                ],
            ],
            [
                'name' => 'Q8. On a 24-hour digital clock, what is 3:00 AM?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3:00 AM = 3:00 hours.',
                'options' => [
                    ['3:00 hours', true],
                    ['15:00 hours', false],
                    ['13:00 hours', false],
                    ['23:00 hours', false],
                ],
            ],
            [
                'name' => 'Q9. What is 13:00 hours in AM/PM format?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 − 12 = 1, so 13:00 hours = 1:00 PM.',
                'options' => [
                    ['1:00 PM', true],
                    ['1:00 AM', false],
                    ['3:00 PM', false],
                    ['11:00 AM', false],
                ],
            ],
            [
                'name' => 'Q10. What is 8:00 PM on a 24-hour digital clock?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 + 8 = 20:00 hours.',
                'options' => [
                    ['20:00 hours', true],
                    ['08:00 hours', false],
                    ['18:00 hours', false],
                    ['22:00 hours', false],
                ],
            ],
            [
                'name' => 'Q11. How many minutes are in 1 hour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 hour = 60 minutes.',
                'options' => [
                    ['60 minutes', true],
                    ['30 minutes', false],
                    ['45 minutes', false],
                    ['15 minutes', false],
                ],
            ],
            [
                'name' => 'Q12. How many minutes are in 3/4 of an hour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/4 of 60 = 45 minutes.',
                'options' => [
                    ['45 minutes', true],
                    ['15 minutes', false],
                    ['30 minutes', false],
                    ['60 minutes', false],
                ],
            ],
            [
                'name' => 'Q13. Raghav leaves at 8:20 AM and returns at 8:35 AM. How long was he out?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8:35 − 8:20 = 15 minutes.',
                'options' => [
                    ['15 minutes', true],
                    ['10 minutes', false],
                    ['25 minutes', false],
                    ['35 minutes', false],
                ],
            ],
            [
                'name' => 'Q14. Akira reaches school at 8:15 AM and assembly ends at 8:30 AM. How long was the assembly?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8:30 − 8:15 = 15 minutes.',
                'options' => [
                    ['15 minutes', true],
                    ['10 minutes', false],
                    ['20 minutes', false],
                    ['30 minutes', false],
                ],
            ],
            [
                'name' => 'Q15. On Clock 1 (page 183), the hour hand is at 12 and the minute hand is at 4. What is the correct time?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 5 = 20 minutes, so 12:20.',
                'options' => [
                    ['12:20', true],
                    ['12:04', false],
                    ['04:00', false],
                    ['12:40', false],
                ],
            ],
            [
                'name' => 'Q16. Who read Clock 2 (07:25) correctly on page 183?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Raghav wrote 07:25.',
                'options' => [
                    ['Raghav', true],
                    ['Raghu', false],
                    ['Rani', false],
                    ['None of them', false],
                ],
            ],
            [
                'name' => 'Q17. If July 1 is a Monday, what day is July 8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 days after Monday is Monday.',
                'options' => [
                    ['Monday', true],
                    ['Tuesday', false],
                    ['Sunday', false],
                    ['Friday', false],
                ],
            ],
            [
                'name' => 'Q18. Which of these is a leap year occurring 12 years after 2024?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2024 + 12 = 2036.',
                'options' => [
                    ['2036', true],
                    ['2034', false],
                    ['2035', false],
                    ['2030', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 5:20 PM is written as 17:20 hours on a 24-hour digital clock. Reason (R): For PM hours after 12 noon, we add 12 to the hour number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true and R is the correct explanation of A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): On a clock face, the minute hand pointing to 5 shows 5 minutes. Reason (R): Each number on the clock face represents 5 minutes for the minute hand.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (5 on the minute hand shows 25 minutes), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Define a "leap year". How many days are in February during a leap year?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A year having 29 February (366 days) is a leap year; February has 29 days.',
                'options' => [
                    ['A year having 29 February (366 days); 29 days in February', true],
                    ['A year with 365 days; 28 days in February', false],
                    ['A year occurring every 2 years; 30 days in February', false],
                    ['A year with 13 months; 29 days in February', false],
                ],
            ],
            [
                'name' => 'Q22. Write in 24-hour digital format: (a) 7:15 AM and (b) 3:00 PM.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 7:15 hours; (b) 15:00 hours.',
                'options' => [
                    ['(a) 7:15 hours, (b) 15:00 hours', true],
                    ['(a) 19:15 hours, (b) 15:00 hours', false],
                    ['(a) 7:15 hours, (b) 03:00 hours', false],
                    ['(a) 7:15 hours, (b) 13:00 hours', false],
                ],
            ],
            [
                'name' => 'Q23. How many minutes are in: (a) 1/4 hour and (b) 1/2 hour?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 15 minutes; (b) 30 minutes.',
                'options' => [
                    ['(a) 15 minutes, (b) 30 minutes', true],
                    ['(a) 25 minutes, (b) 50 minutes', false],
                    ['(a) 15 minutes, (b) 45 minutes', false],
                    ['(a) 20 minutes, (b) 30 minutes', false],
                ],
            ],
            [
                'name' => 'Q24. Find the finishing time: (a) 10:20 AM + 25 minutes; (b) 4:15 PM + 45 minutes.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 10:45 AM; (b) 5:00 PM.',
                'options' => [
                    ['(a) 10:45 AM, (b) 5:00 PM', true],
                    ['(a) 10:35 AM, (b) 4:50 PM', false],
                    ['(a) 10:45 AM, (b) 5:15 PM', false],
                    ['(a) 10:55 AM, (b) 5:00 PM', false],
                ],
            ],
            [
                'name' => 'Q25. If Today is Thursday, write: (a) Tomorrow and (b) Day before yesterday.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Friday; (b) Tuesday.',
                'options' => [
                    ['(a) Friday, (b) Tuesday', true],
                    ['(a) Wednesday, (b) Tuesday', false],
                    ['(a) Friday, (b) Wednesday', false],
                    ['(a) Saturday, (b) Monday', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Fill in the blanks with consecutive leap years: ____, ____, 2024, ____, ____, ____.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2016, 2020, (2024), 2028, 2032, 2036.',
                'options' => [
                    ['2016, 2020, (2024), 2028, 2032, 2036', true],
                    ['2018, 2022, (2024), 2026, 2028, 2030', false],
                    ['2016, 2020, (2024), 2028, 2030, 2034', false],
                    ['2014, 2019, (2024), 2029, 2034, 2039', false],
                ],
            ],
            [
                'name' => 'Q27. Convert to AM/PM format: (a) 11:20 hours, (b) 13:00 hours, and (c) 20:00 hours.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 11:20 AM; (b) 1:00 PM; (c) 8:00 PM.',
                'options' => [
                    ['(a) 11:20 AM, (b) 1:00 PM, (c) 8:00 PM', true],
                    ['(a) 11:20 PM, (b) 1:00 PM, (c) 8:00 PM', false],
                    ['(a) 11:20 AM, (b) 3:00 PM, (c) 10:00 PM', false],
                    ['(a) 11:20 AM, (b) 1:00 AM, (c) 8:00 AM', false],
                ],
            ],
            [
                'name' => 'Q28. Laali was born on 04/07/2014 and Chotu was born on 04/12/2019. (a) Who is older and by how much? (b) When will Chotu celebrate his 10th birthday?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Laali is older by 5 years and 5 months. (b) 04/12/2029.',
                'options' => [
                    ['(a) Laali by 5 years and 5 months; (b) 04/12/2029', true],
                    ['(a) Chotu by 5 years and 5 months; (b) 04/12/2029', false],
                    ['(a) Laali by 5 years and 5 months; (b) 04/07/2024', false],
                    ['(a) Laali by 4 years and 7 months; (b) 04/12/2029', false],
                ],
            ],
            [
                'name' => 'Q29. On page 182, one girl says Akira spent 1 hour from 8:00 AM to 9:00 AM, and the other says she spent 60 minutes. Explain why both are correct.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1 hour is equal to 60 minutes, so both statements describe the exact same duration from 8:00 AM to 9:00 AM.',
                'options' => [
                    ['Both are correct because 1 hour = 60 minutes', true],
                    ['Only 1 hour is correct', false],
                    ['Only 60 minutes is correct', false],
                    ['They describe different durations', false],
                ],
            ],
            [
                'name' => 'Q30. Read the three clocks on page 183 and write their correct times: Clock 1 (hour 12, minute 4), Clock 2 (hour between 7 and 8, minute 5), Clock 3 (hour 7, minute 3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Clock 1: 12:20, Clock 2: 07:25, Clock 3: 07:15.',
                'options' => [
                    ['12:20, 07:25, 07:15', true],
                    ['12:04, 07:07, 03:07', false],
                    ['04:00, 05:35, 03:35', false],
                    ['12:20, 07:25, 03:35', false],
                ],
            ],
            [
                'name' => 'Q31. Look at the FEB 2024 and FEB 2025 calendars on page 175. (a) What day of the week is 29 Feb 2024? (b) What day of the week is 1 Feb 2025? (c) How many days are there in FEB 2024 + FEB 2025 together?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Thursday; (b) Saturday; (c) 29 + 28 = 57 days.',
                'options' => [
                    ['(a) Thursday, (b) Saturday, (c) 57 days', true],
                    ['(a) Friday, (b) Saturday, (c) 56 days', false],
                    ['(a) Thursday, (b) Sunday, (c) 58 days', false],
                    ['(a) Wednesday, (b) Friday, (c) 57 days', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Complete Akira\'s school morning timeline (page 182): Starts at 8:00 AM → (+15 min) Reaches school → (+15 min) Assembly ends → (+20 min) Dance ends → (+10 min) Break ends. Write all times in both AM/PM and 24-hour digital format.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '8:15 AM (08:15), 8:30 AM (08:30), 8:50 AM (08:50), 9:00 AM (09:00).',
                'options' => [
                    ['8:15 AM (08:15), 8:30 AM (08:30), 8:50 AM (08:50), 9:00 AM (09:00)', true],
                    ['8:15 AM (08:15), 8:30 AM (08:30), 8:45 AM (08:45), 9:00 AM (09:00)', false],
                    ['8:10 AM (08:10), 8:25 AM (08:25), 8:45 AM (08:45), 8:55 AM (08:55)', false],
                    ['8:15 PM (20:15), 8:30 PM (20:30), 8:50 PM (20:50), 9:00 PM (21:00)', false],
                ],
            ],
            [
                'name' => 'Q33. Convert all five times from page 180 to 24-hour digital format: (a) 12:00 AM, (b) 9:45 AM, (c) 12:00 PM, (d) 5:20 PM, (e) 11:45 PM.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 00:00 hours; (b) 9:45 hours; (c) 12:00 hours; (d) 17:20 hours; (e) 23:45 hours.',
                'options' => [
                    ['(a) 00:00, (b) 9:45, (c) 12:00, (d) 17:20, (e) 23:45', true],
                    ['(a) 12:00, (b) 9:45, (c) 00:00, (d) 17:20, (e) 23:45', false],
                    ['(a) 00:00, (b) 21:45, (c) 12:00, (d) 05:20, (e) 11:45', false],
                    ['(a) 24:00, (b) 9:45, (c) 12:00, (d) 15:20, (e) 21:45', false],
                ],
            ],
            [
                'name' => 'Q34. Answer these calendar questions (pages 175–177): (a) July 1 is Monday; write the next two Mondays. (b) How many days are in a leap year vs normal year? (c) Laali was born on 04/07/2014; when did she turn 5 years old? (d) Chotu was born on 04/12/2019; when is his 10th birthday?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) July 8 and July 15; (b) 366 vs 365 days; (c) 04/07/2019; (d) 04/12/2029.',
                'options' => [
                    ['(a) July 8, 15; (b) 366 vs 365; (c) 04/07/2019; (d) 04/12/2029', true],
                    ['(a) July 7, 14; (b) 365 vs 366; (c) 04/07/2019; (d) 04/12/2029', false],
                    ['(a) July 8, 15; (b) 366 vs 365; (c) 04/12/2019; (d) 04/07/2029', false],
                    ['(a) July 8, 15; (b) 360 vs 365; (c) 04/07/2019; (d) 04/12/2024', false],
                ],
            ],
            [
                'name' => 'Q35. Write the number of minutes in: (a) 1/4 hour, (b) 1/2 hour, (c) 3/4 hour, (d) 1 hour, and (e) 1 hour 45 minutes.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 15 min, (b) 30 min, (c) 45 min, (d) 60 min, (e) 60 + 45 = 105 min.',
                'options' => [
                    ['(a) 15, (b) 30, (c) 45, (d) 60, (e) 105 minutes', true],
                    ['(a) 15, (b) 30, (c) 45, (d) 60, (e) 90 minutes', false],
                    ['(a) 25, (b) 50, (c) 75, (d) 100, (e) 145 minutes', false],
                    ['(a) 10, (b) 30, (c) 45, (d) 60, (e) 105 minutes', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Raghav\'s Morning Routine): Raghav leaves home at 8:20 AM to buy milk and returns at 8:35 AM. Later, he starts homework at 10:20 AM and takes 25 minutes to finish (page 181). Answer: (i) How long did it take to buy milk? (ii) When did he finish homework? (iii) How many minutes did he spend on both tasks together?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 15 minutes. (ii) 10:45 AM. (iii) 15 + 25 = 40 minutes.',
                'options' => [
                    ['(i) 15 minutes, (ii) 10:45 AM, (iii) 40 minutes', true],
                    ['(i) 25 minutes, (ii) 10:45 AM, (iii) 40 minutes', false],
                    ['(i) 15 minutes, (ii) 10:35 AM, (iii) 30 minutes', false],
                    ['(i) 15 minutes, (ii) 10:45 AM, (iii) 45 minutes', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (24-Hour Day Cycle): A doctor\'s 24-hour day (page 178) starts at 6:00 AM, reaches 12:00 noon, 6:00 PM, 12:00 midnight, and 6:00 AM next day. Answer: (i) How many hours pass from 6:00 AM to 6:00 PM? (ii) Write 6:00 PM in 24-hour format. (iii) How many hours are in the complete day cycle?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12 hours. (ii) 18:00 hours. (iii) 24 hours.',
                'options' => [
                    ['(i) 12 hours, (ii) 18:00 hours, (iii) 24 hours', true],
                    ['(i) 6 hours, (ii) 18:00 hours, (iii) 24 hours', false],
                    ['(i) 12 hours, (ii) 06:00 hours, (iii) 24 hours', false],
                    ['(i) 12 hours, (ii) 16:00 hours, (iii) 12 hours', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Checking Three Clocks): In class (page 183), Raghu, Raghav, and Rani read three clocks. Answer: (i) What is the correct time on Clock 1 (hour 12, minute 4)? (ii) What is the correct time on Clock 2 (hour between 7 and 8, minute 5)? (iii) What is the correct time on Clock 3 (hour 7, minute 3)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12:20. (ii) 07:25. (iii) 07:15.',
                'options' => [
                    ['(i) 12:20, (ii) 07:25, (iii) 07:15', true],
                    ['(i) 12:04, (ii) 07:07, (iii) 03:07', false],
                    ['(i) 04:00, (ii) 05:35, (iii) 07:15', false],
                    ['(i) 12:20, (ii) 07:25, (iii) 03:35', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Ticking Clocks and Turning Calendar, Board Set-5', $questions);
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
