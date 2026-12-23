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

class Class4MathsChapter12TickingClocksAndTurningCalendarBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. How many days were there in February 2024 and February 2025 respectively (page 175)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2024 was a leap year, so Feb 2024 had 29 days and Feb 2025 had 28 days.',
                'options' => [
                    ['29 days and 28 days', true],
                    ['28 days and 29 days', false],
                    ['30 days and 28 days', false],
                    ['29 days and 29 days', false],
                ],
            ],
            [
                'name' => 'Q2. How many days does a leap year have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Most years have 365 days, while a leap year has 1 additional day, making 366 days.',
                'options' => [
                    ['366 days', true],
                    ['365 days', false],
                    ['364 days', false],
                    ['360 days', false],
                ],
            ],
            [
                'name' => 'Q3. Which of the following is the next leap year immediately after 2024?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Leap years occur every 4 years: 2024 + 4 = 2028.',
                'options' => [
                    ['2028', true],
                    ['2025', false],
                    ['2026', false],
                    ['2030', false],
                ],
            ],
            [
                'name' => 'Q4. If July 1 is a Monday, what are the dates of the next two Mondays?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Adding 7 days each time: 1 + 7 = July 8, and 8 + 7 = July 15.',
                'options' => [
                    ['July 8 and July 15', true],
                    ['July 7 and July 14', false],
                    ['July 8 and July 16', false],
                    ['July 9 and July 17', false],
                ],
            ],
            [
                'name' => 'Q5. In the DD/MM/YYYY format, how is the date 04/07/2024 read (page 176)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'DD = 04, MM = 07 (July), YYYY = 2024, so it is 4th of July 2024.',
                'options' => [
                    ['4th of July 2024', true],
                    ['7th of April 2024', false],
                    ['4th of June 2024', false],
                    ['24th of July 2004', false],
                ],
            ],
            [
                'name' => 'Q6. Laali was born on 04/07/2014. On which date did she turn 5 years old?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2014 + 5 = 2019, so she turned 5 years old on 04/07/2019.',
                'options' => [
                    ['04/07/2019', true],
                    ['04/07/2024', false],
                    ['04/12/2019', false],
                    ['04/07/2018', false],
                ],
            ],
            [
                'name' => 'Q7. How many hours are there in one full day (from 6 o\'clock morning to 6 o\'clock morning of the next day)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'There are 24 hours in a day.',
                'options' => [
                    ['24 hours', true],
                    ['12 hours', false],
                    ['18 hours', false],
                    ['36 hours', false],
                ],
            ],
            [
                'name' => 'Q8. On a 24-hour digital clock, how is 8:00 PM written (page 179)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8:00 PM = 12 + 8 = 20:00 hours.',
                'options' => [
                    ['20:00', true],
                    ['08:00', false],
                    ['18:00', false],
                    ['22:00', false],
                ],
            ],
            [
                'name' => 'Q9. On a 24-hour digital clock, how is 12:00 AM (midnight) written (page 180)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12:00 AM is written as 00:00 hours.',
                'options' => [
                    ['00:00 hours', true],
                    ['12:00 hours', false],
                    ['24:00 hours', false],
                    ['01:00 hours', false],
                ],
            ],
            [
                'name' => 'Q10. What is 3:00 PM on a 24-hour digital clock?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 + 3 = 15:00 hours.',
                'options' => [
                    ['15:00 hours', true],
                    ['03:00 hours', false],
                    ['13:00 hours', false],
                    ['18:00 hours', false],
                ],
            ],
            [
                'name' => 'Q11. Raghav leaves home at 8:20 AM and returns at 8:35 AM. How much time has he taken?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From 8:20 AM to 8:35 AM is 35 − 20 = 15 minutes.',
                'options' => [
                    ['15 minutes', true],
                    ['10 minutes', false],
                    ['20 minutes', false],
                    ['25 minutes', false],
                ],
            ],
            [
                'name' => 'Q12. Raghav started doing his homework at 10:20 AM and took 25 minutes to finish it. At what time did he finish?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10:20 AM + 25 minutes = 10:45 AM.',
                'options' => [
                    ['10:45 AM', true],
                    ['10:35 AM', false],
                    ['10:50 AM', false],
                    ['11:05 AM', false],
                ],
            ],
            [
                'name' => 'Q13. Muneera starts reading a story at 4:15 PM and finishes in 45 minutes. At what time does she finish?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 + 45 = 60 minutes = 1 hour, so 4:15 PM + 45 minutes = 5:00 PM.',
                'options' => [
                    ['5:00 PM', true],
                    ['4:50 PM', false],
                    ['4:60 PM', false],
                    ['5:15 PM', false],
                ],
            ],
            [
                'name' => 'Q14. How many minutes are in 1 hour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 hour = 60 minutes.',
                'options' => [
                    ['60 minutes', true],
                    ['30 minutes', false],
                    ['45 minutes', false],
                    ['100 minutes', false],
                ],
            ],
            [
                'name' => 'Q15. How many minutes make half an hour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Half of 60 minutes = 30 minutes.',
                'options' => [
                    ['30 minutes', true],
                    ['15 minutes', false],
                    ['45 minutes', false],
                    ['20 minutes', false],
                ],
            ],
            [
                'name' => 'Q16. Three quarters (3/4) of an hour equals how many minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 15 minutes = 45 minutes.',
                'options' => [
                    ['45 minutes', true],
                    ['15 minutes', false],
                    ['30 minutes', false],
                    ['50 minutes', false],
                ],
            ],
            [
                'name' => 'Q17. On the first clock on page 183, the hour hand is near 12 and the minute hand points to 4. Who read the time correctly: Raghu (12:04), Raghav (12:20), or Rani (04:00)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each number on the clock face represents 5 minutes, so 4 on the minute hand is 4 × 5 = 20 minutes. Raghav (12:20) is right.',
                'options' => [
                    ['Raghav (12:20)', true],
                    ['Raghu (12:04)', false],
                    ['Rani (04:00)', false],
                    ['None of them', false],
                ],
            ],
            [
                'name' => 'Q18. If Today is Wednesday, what day is "Day after tomorrow"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Tomorrow is Thursday, so day after tomorrow is Friday.',
                'options' => [
                    ['Friday', true],
                    ['Thursday', false],
                    ['Saturday', false],
                    ['Tuesday', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 2024 was a leap year. Reason (R): February 2024 had 29 days.',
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
                'name' => 'Q20. Assertion (A): 8:00 AM and 8:00 PM are shown identically on a 24-hour digital clock. Reason (R): A 24-hour digital clock shows 8:00 AM as 08:00 and 8:00 PM as 20:00.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (they are shown differently as 08:00 and 20:00), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Fill in the consecutive leap years before and after 2024: ____, ____, 2024, ____, ____.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2016, 2020, 2024, 2028, 2032.',
                'options' => [
                    ['2016, 2020, (2024), 2028, 2032', true],
                    ['2018, 2022, (2024), 2026, 2030', false],
                    ['2014, 2019, (2024), 2029, 2034', false],
                    ['2015, 2020, (2024), 2028, 2035', false],
                ],
            ],
            [
                'name' => 'Q22. Write the 24-hour digital clock time for: (a) 9:45 AM and (b) 5:20 PM.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 9:45 hours (09:45); (b) 17:20 hours.',
                'options' => [
                    ['(a) 9:45 hours, (b) 17:20 hours', true],
                    ['(a) 21:45 hours, (b) 5:20 hours', false],
                    ['(a) 9:45 hours, (b) 15:20 hours', false],
                    ['(a) 19:45 hours, (b) 17:20 hours', false],
                ],
            ],
            [
                'name' => 'Q23. Write the AM/PM time for: (a) 11:20 hours and (b) 20:00 hours.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 11:20 AM; (b) 8:00 PM.',
                'options' => [
                    ['(a) 11:20 AM, (b) 8:00 PM', true],
                    ['(a) 11:20 PM, (b) 8:00 AM', false],
                    ['(a) 11:20 AM, (b) 10:00 PM', false],
                    ['(a) 1:20 AM, (b) 8:00 PM', false],
                ],
            ],
            [
                'name' => 'Q24. How many minutes are there in: (a) 1/4 hour and (b) 3/4 hour?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 15 minutes; (b) 45 minutes.',
                'options' => [
                    ['(a) 15 minutes, (b) 45 minutes', true],
                    ['(a) 25 minutes, (b) 75 minutes', false],
                    ['(a) 15 minutes, (b) 30 minutes', false],
                    ['(a) 20 minutes, (b) 40 minutes', false],
                ],
            ],
            [
                'name' => 'Q25. Chotu was born on 04/12/2019. On what date will his 10th birthday be celebrated?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2019 + 10 = 2029, so 04/12/2029 (4th December 2029).',
                'options' => [
                    ['04/12/2029 (4th December 2029)', true],
                    ['04/12/2024', false],
                    ['04/07/2029', false],
                    ['14/12/2029', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Laali was born on 04/07/2014 and Chotu was born on 04/12/2019. Who is older among the two and by how much?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Laali is older. From 04/07/2014 to 04/07/2019 is 5 years, and from July 4 to December 4 is 5 months, so Laali is older by 5 years and 5 months.',
                'options' => [
                    ['Laali is older by 5 years and 5 months', true],
                    ['Chotu is older by 5 years and 5 months', false],
                    ['Laali is older by 5 years exactly', false],
                    ['Laali is older by 4 years and 7 months', false],
                ],
            ],
            [
                'name' => 'Q27. Complete the 24-hour clock conversions (page 180): (a) 3:00 PM = ____ hours, (b) 5:20 PM = ____ hours, (c) ____ = 20:00 hours.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 15:00 hours; (b) 17:20 hours; (c) 8:00 PM.',
                'options' => [
                    ['(a) 15:00 hours, (b) 17:20 hours, (c) 8:00 PM', true],
                    ['(a) 13:00 hours, (b) 17:20 hours, (c) 8:00 AM', false],
                    ['(a) 15:00 hours, (b) 15:20 hours, (c) 10:00 PM', false],
                    ['(a) 18:00 hours, (b) 19:20 hours, (c) 8:00 PM', false],
                ],
            ],
            [
                'name' => 'Q28. Akira starts for school at 8:00 AM. She reaches school after 15 minutes, finishes assembly 15 minutes later, finishes dance practice 20 minutes later, and her break ends 10 minutes later. Find the time when: (a) she reaches school, (b) assembly finishes, and (c) break ends.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 8:00 + 15 min = 8:15 AM; (b) 8:15 + 15 min = 8:30 AM; (c) 8:30 + 20 + 10 = 9:00 AM.',
                'options' => [
                    ['(a) 8:15 AM, (b) 8:30 AM, (c) 9:00 AM', true],
                    ['(a) 8:15 AM, (b) 8:45 AM, (c) 9:15 AM', false],
                    ['(a) 8:10 AM, (b) 8:25 AM, (c) 8:55 AM', false],
                    ['(a) 8:15 AM, (b) 8:30 AM, (c) 8:50 AM', false],
                ],
            ],
            [
                'name' => 'Q29. On page 182, one girl says Akira spent 1 hour from 8:00 AM to 9:00 AM, and the other girl says she spent 60 minutes. Who is correct and why?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Both girls are correct because 1 hour is equal to 60 minutes.',
                'options' => [
                    ['Both are correct because 1 hour = 60 minutes', true],
                    ['Only the first girl is correct', false],
                    ['Only the second girl is correct', false],
                    ['Neither girl is correct', false],
                ],
            ],
            [
                'name' => 'Q30. On the second clock on page 183, the hour hand is between 7 and 8 and the minute hand points to 5. Who read it right: Raghu (07:07), Raghav (07:25), or Rani (05:35)? Explain Raghu\'s error.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Raghav (07:25) is right because 5 on the minute hand means 5 × 5 = 25 minutes. Raghu misread the minutes as 07 instead of multiplying by 5.',
                'options' => [
                    ['Raghav (07:25) is right; 5 on the clock means 5 × 5 = 25 minutes', true],
                    ['Raghu (07:07) is right', false],
                    ['Rani (05:35) is right', false],
                    ['None of them is right', false],
                ],
            ],
            [
                'name' => 'Q31. If Today is Friday, find: (a) Yesterday, (b) Day before yesterday, and (c) Day after tomorrow.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Thursday; (b) Wednesday; (c) Sunday.',
                'options' => [
                    ['(a) Thursday, (b) Wednesday, (c) Sunday', true],
                    ['(a) Saturday, (b) Sunday, (c) Wednesday', false],
                    ['(a) Thursday, (b) Tuesday, (c) Saturday', false],
                    ['(a) Wednesday, (b) Tuesday, (c) Sunday', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Complete Akira\'s morning schedule (page 182): Starts at 8:00 AM → (+15 min) Reaches school → (+15 min) Finishes assembly → (+20 min) Dance practice ends → (+10 min) Break ends. Find all four times and the total duration from start to break end.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Reaches school: 8:15 AM; Finishes assembly: 8:30 AM; Dance practice ends: 8:50 AM; Break ends: 9:00 AM. Total duration = 15 + 15 + 20 + 10 = 60 minutes (1 hour).',
                'options' => [
                    ['8:15 AM, 8:30 AM, 8:50 AM, 9:00 AM; Total = 60 minutes (1 hour)', true],
                    ['8:15 AM, 8:30 AM, 8:45 AM, 9:00 AM; Total = 60 minutes', false],
                    ['8:10 AM, 8:25 AM, 8:45 AM, 8:55 AM; Total = 55 minutes', false],
                    ['8:15 AM, 8:35 AM, 8:55 AM, 9:05 AM; Total = 65 minutes', false],
                ],
            ],
            [
                'name' => 'Q33. Convert between AM/PM and 24-hour digital format (page 180): (a) 12:00 AM, (b) 7:15 AM, (c) 12:00 PM, (d) 1:00 PM, (e) 11:45 PM.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 00:00 hours; (b) 7:15 hours; (c) 12:00 hours; (d) 13:00 hours; (e) 23:45 hours.',
                'options' => [
                    ['(a) 00:00, (b) 7:15, (c) 12:00, (d) 13:00, (e) 23:45', true],
                    ['(a) 12:00, (b) 7:15, (c) 00:00, (d) 13:00, (e) 23:45', false],
                    ['(a) 00:00, (b) 19:15, (c) 12:00, (d) 1:00, (e) 11:45', false],
                    ['(a) 24:00, (b) 7:15, (c) 12:00, (d) 14:00, (e) 22:45', false],
                ],
            ],
            [
                'name' => 'Q34. In "Let Us Check" (page 183), check the three clocks: Clock 1 (hour at 12, minute at 4), Clock 2 (hour between 7 and 8, minute at 5), Clock 3 (hour at 7, minute at 3). State the correct time for each clock and who among Raghu, Raghav, and Rani got each right.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Clock 1: 12:20 (Raghav right). Clock 2: 07:25 (Raghav right). Clock 3: 07:15 (Rani right).',
                'options' => [
                    ['Clock 1: 12:20 (Raghav), Clock 2: 07:25 (Raghav), Clock 3: 07:15 (Rani)', true],
                    ['Clock 1: 12:04 (Raghu), Clock 2: 07:07 (Raghu), Clock 3: 03:07 (Raghu)', false],
                    ['Clock 1: 04:00 (Rani), Clock 2: 05:35 (Rani), Clock 3: 07:15 (Rani)', false],
                    ['Clock 1: 12:20 (Raghav), Clock 2: 07:25 (Raghav), Clock 3: 03:35 (Raghav)', false],
                ],
            ],
            [
                'name' => 'Q35. Explain what a leap year is (page 175–176). Answer: (a) How often do leap years occur? (b) Why does Feb 2024 have 29 days while Feb 2025 has 28 days? (c) How many total days are in a leap year vs a normal year? (d) Write 3 consecutive leap years after 2024.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Every 4 years. (b) 2024 is a leap year (29 days in Feb); 2025 is a non-leap year (28 days). (c) 366 days vs 365 days. (d) 2028, 2032, 2036.',
                'options' => [
                    ['(a) Every 4 years; (b) 2024 is leap, 2025 is not; (c) 366 vs 365; (d) 2028, 2032, 2036', true],
                    ['(a) Every 2 years; (b) Both are leap; (c) 365 vs 364; (d) 2026, 2028, 2030', false],
                    ['(a) Every 4 years; (b) 2025 is leap; (c) 366 vs 365; (d) 2028, 2030, 2032', false],
                    ['(a) Every 5 years; (b) 2024 is leap; (c) 360 vs 365; (d) 2029, 2034, 2039', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Parv\'s Leap Year Birthday): Parv was born on 29 February 2016 (page 175). Answer: (i) In which year after 2016 did 29 February occur next? (ii) Did 29 February occur in 2025? (iii) How many days were in the full year 2024?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2020. (ii) No, Feb 2025 had only 28 days. (iii) 366 days.',
                'options' => [
                    ['(i) 2020, (ii) No, (iii) 366 days', true],
                    ['(i) 2018, (ii) Yes, (iii) 365 days', false],
                    ['(i) 2020, (ii) No, (iii) 365 days', false],
                    ['(i) 2024, (ii) Yes, (iii) 366 days', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Raghav & Muneera\'s Afternoon): Raghav starts homework at 10:20 AM and finishes in 25 minutes. Muneera starts reading at 4:15 PM and finishes in 45 minutes (page 181). Answer: (i) When does Raghav finish homework? (ii) When does Muneera finish reading? (iii) What is Muneera\'s finishing time in 24-hour digital format?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 10:45 AM. (ii) 5:00 PM. (iii) 17:00 hours.',
                'options' => [
                    ['(i) 10:45 AM, (ii) 5:00 PM, (iii) 17:00 hours', true],
                    ['(i) 10:45 AM, (ii) 5:00 PM, (iii) 05:00 hours', false],
                    ['(i) 10:35 AM, (ii) 4:50 PM, (iii) 16:50 hours', false],
                    ['(i) 10:45 PM, (ii) 5:00 PM, (iii) 17:00 hours', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Shaded Clock Fractions): A teacher shades portions of a clock face to teach fractions of an hour (page 182). Answer: (i) How many minutes are in 1/4 of an hour? (ii) How many minutes are in 1/2 of an hour? (iii) How many minutes are in 3/4 of an hour?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 15 minutes. (ii) 30 minutes. (iii) 45 minutes.',
                'options' => [
                    ['(i) 15 minutes, (ii) 30 minutes, (iii) 45 minutes', true],
                    ['(i) 10 minutes, (ii) 30 minutes, (iii) 45 minutes', false],
                    ['(i) 15 minutes, (ii) 25 minutes, (iii) 50 minutes', false],
                    ['(i) 20 minutes, (ii) 30 minutes, (iii) 40 minutes', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Ticking Clocks and Turning Calendar, Board Set-1', $questions);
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
