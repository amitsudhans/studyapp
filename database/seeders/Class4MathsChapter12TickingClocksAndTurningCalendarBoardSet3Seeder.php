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

class Class4MathsChapter12TickingClocksAndTurningCalendarBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. Parv was born on 29 February 2016. How often do leap years occur?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Leap years occur every four years.',
                'options' => [
                    ['Every 4 years', true],
                    ['Every 2 years', false],
                    ['Every 5 years', false],
                    ['Every 10 years', false],
                ],
            ],
            [
                'name' => 'Q2. Which of these years is a leap year?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2032 is a leap year (2024 + 4 + 4 = 2032).',
                'options' => [
                    ['2032', true],
                    ['2025', false],
                    ['2026', false],
                    ['2027', false],
                ],
            ],
            [
                'name' => 'Q3. How many Saturdays were there in February 2024 (page 175 calendar)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In FEB 2024, Saturdays were 3, 10, 17, and 24 (4 Saturdays).',
                'options' => [
                    ['4', true],
                    ['5', false],
                    ['3', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'Q4. If Yesterday was Thursday, what is Tomorrow?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'If yesterday was Thursday, today is Friday, so tomorrow is Saturday.',
                'options' => [
                    ['Saturday', true],
                    ['Friday', false],
                    ['Sunday', false],
                    ['Wednesday', false],
                ],
            ],
            [
                'name' => 'Q5. In DD/MM/YYYY format, what does "04/12/2019" represent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'DD = 04, MM = 12 (December), YYYY = 2019, so 4th December 2019.',
                'options' => [
                    ['4th December 2019', true],
                    ['12th April 2019', false],
                    ['4th November 2019', false],
                    ['4th December 2029', false],
                ],
            ],
            [
                'name' => 'Q6. On a 24-hour digital clock, what is 12:00 PM (noon)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12:00 PM is 12:00 hours.',
                'options' => [
                    ['12:00 hours', true],
                    ['00:00 hours', false],
                    ['24:00 hours', false],
                    ['01:00 hours', false],
                ],
            ],
            [
                'name' => 'Q7. On a 24-hour digital clock, what is 9:45 AM?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9:45 AM = 9:45 hours.',
                'options' => [
                    ['9:45 hours', true],
                    ['21:45 hours', false],
                    ['19:45 hours', false],
                    ['9:15 hours', false],
                ],
            ],
            [
                'name' => 'Q8. Convert 20:00 hours to AM/PM format.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 − 12 = 8, so 20:00 hours = 8:00 PM.',
                'options' => [
                    ['8:00 PM', true],
                    ['8:00 AM', false],
                    ['10:00 PM', false],
                    ['6:00 PM', false],
                ],
            ],
            [
                'name' => 'Q9. What is 11:45 PM on a 24-hour digital clock?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 + 11 = 23, so 11:45 PM = 23:45 hours.',
                'options' => [
                    ['23:45 hours', true],
                    ['11:45 hours', false],
                    ['21:45 hours', false],
                    ['00:45 hours', false],
                ],
            ],
            [
                'name' => 'Q10. Akira\'s dance practice ends at 8:50 AM and her break ends 10 minutes later. When does her break end?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8:50 AM + 10 minutes = 9:00 AM.',
                'options' => [
                    ['9:00 AM', true],
                    ['8:55 AM', false],
                    ['9:10 AM', false],
                    ['8:40 AM', false],
                ],
            ],
            [
                'name' => 'Q11. If a class starts at 10:20 AM and ends at 10:45 AM, how long was the class?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 − 20 = 25 minutes.',
                'options' => [
                    ['25 minutes', true],
                    ['20 minutes', false],
                    ['30 minutes', false],
                    ['15 minutes', false],
                ],
            ],
            [
                'name' => 'Q12. How many minutes make 1/2 hour + 1/4 hour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 minutes + 15 minutes = 45 minutes (3/4 hour).',
                'options' => [
                    ['45 minutes', true],
                    ['30 minutes', false],
                    ['60 minutes', false],
                    ['15 minutes', false],
                ],
            ],
            [
                'name' => 'Q13. On Clock 2 (page 183), the hour hand is between 7 and 8 and the minute hand is at 5. What is the correct time?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 5 = 25 minutes, so the time is 07:25.',
                'options' => [
                    ['07:25', true],
                    ['07:07', false],
                    ['05:35', false],
                    ['07:05', false],
                ],
            ],
            [
                'name' => 'Q14. Which of these activities usually takes about 5 minutes (page 183)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Brushing teeth or filling a bucket of water from a tap takes a few minutes (around 5 minutes), whereas sleeping at night takes hours.',
                'options' => [
                    ['Brushing teeth / filling a water bucket', true],
                    ['Sleeping through the night', false],
                    ['Growing from age 5 to age 10', false],
                    ['Waiting for the next leap year', false],
                ],
            ],
            [
                'name' => 'Q15. How many hours are there from 12 o\'clock midnight to 12 o\'clock noon?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 hours.',
                'options' => [
                    ['12 hours', true],
                    ['24 hours', false],
                    ['6 hours', false],
                    ['18 hours', false],
                ],
            ],
            [
                'name' => 'Q16. On the FEB 2025 calendar (page 175), what day of the week was 28 February 2025?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'According to the FEB 2025 calendar on page 175, 28 is under Fri (Friday).',
                'options' => [
                    ['Friday', true],
                    ['Thursday', false],
                    ['Saturday', false],
                    ['Sunday', false],
                ],
            ],
            [
                'name' => 'Q17. On the FEB 2024 calendar (page 175), what day of the week was 29 February 2024?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'According to the FEB 2024 calendar on page 175, 29 is under Thu (Thursday).',
                'options' => [
                    ['Thursday', true],
                    ['Friday', false],
                    ['Wednesday', false],
                    ['Monday', false],
                ],
            ],
            [
                'name' => 'Q18. How many minutes are in 1 hour and 15 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 + 15 = 75 minutes.',
                'options' => [
                    ['75 minutes', true],
                    ['65 minutes', false],
                    ['85 minutes', false],
                    ['90 minutes', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 1 hour and 60 minutes represent the exact same duration. Reason (R): There are 60 minutes in 1 hour.',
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
                'name' => 'Q20. Assertion (A): 12:00 AM is written as 24:00 hours in the table on page 180. Reason (R): A new day starts at 00:00 hours (12:00 AM).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (page 180 writes 12:00 AM as 00:00 hours), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. How many days are there in: (a) a normal year and (b) a leap year?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 365 days; (b) 366 days.',
                'options' => [
                    ['(a) 365 days, (b) 366 days', true],
                    ['(a) 366 days, (b) 365 days', false],
                    ['(a) 364 days, (b) 365 days', false],
                    ['(a) 365 days, (b) 368 days', false],
                ],
            ],
            [
                'name' => 'Q22. Write the 24-hour digital clock time for: (a) 1:00 PM and (b) 8:00 PM.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 13:00 hours; (b) 20:00 hours.',
                'options' => [
                    ['(a) 13:00 hours, (b) 20:00 hours', true],
                    ['(a) 01:00 hours, (b) 08:00 hours', false],
                    ['(a) 13:00 hours, (b) 18:00 hours', false],
                    ['(a) 14:00 hours, (b) 20:00 hours', false],
                ],
            ],
            [
                'name' => 'Q23. Convert into minutes: (a) 3/4 hour and (b) 1 hour 30 minutes.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 45 minutes; (b) 60 + 30 = 90 minutes.',
                'options' => [
                    ['(a) 45 minutes, (b) 90 minutes', true],
                    ['(a) 30 minutes, (b) 90 minutes', false],
                    ['(a) 45 minutes, (b) 75 minutes', false],
                    ['(a) 15 minutes, (b) 100 minutes', false],
                ],
            ],
            [
                'name' => 'Q24. If Today is Saturday, write: (a) Yesterday and (b) Day after tomorrow.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Friday; (b) Monday.',
                'options' => [
                    ['(a) Friday, (b) Monday', true],
                    ['(a) Sunday, (b) Monday', false],
                    ['(a) Friday, (b) Sunday', false],
                    ['(a) Thursday, (b) Tuesday', false],
                ],
            ],
            [
                'name' => 'Q25. On Clock 1 (page 183), the hour hand is at 12 and the minute hand is at 4. What is the correct time?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '12:20.',
                'options' => [
                    ['12:20', true],
                    ['12:04', false],
                    ['04:00', false],
                    ['12:40', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Write three consecutive leap years before 2024 and two consecutive leap years after 2024.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Before 2024: 2012, 2016, 2020. After 2024: 2028, 2032.',
                'options' => [
                    ['Before: 2012, 2016, 2020; After: 2028, 2032', true],
                    ['Before: 2014, 2018, 2022; After: 2026, 2030', false],
                    ['Before: 2012, 2016, 2020; After: 2026, 2028', false],
                    ['Before: 2010, 2015, 2020; After: 2025, 2030', false],
                ],
            ],
            [
                'name' => 'Q27. Convert to 24-hour digital format: (a) 3:00 AM, (b) 7:15 AM, and (c) 11:45 PM.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 3:00 hours; (b) 7:15 hours; (c) 23:45 hours.',
                'options' => [
                    ['(a) 3:00 hours, (b) 7:15 hours, (c) 23:45 hours', true],
                    ['(a) 15:00 hours, (b) 7:15 hours, (c) 11:45 hours', false],
                    ['(a) 3:00 hours, (b) 19:15 hours, (c) 23:45 hours', false],
                    ['(a) 3:00 hours, (b) 7:15 hours, (c) 21:45 hours', false],
                ],
            ],
            [
                'name' => 'Q28. Muneera starts reading at 4:15 PM and finishes in 45 minutes. (a) At what time does she finish? (b) Write her starting time and finishing time in 24-hour digital format.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 5:00 PM; (b) Start: 16:15 hours, Finish: 17:00 hours.',
                'options' => [
                    ['(a) 5:00 PM; (b) Start: 16:15 hours, Finish: 17:00 hours', true],
                    ['(a) 5:00 PM; (b) Start: 04:15 hours, Finish: 05:00 hours', false],
                    ['(a) 4:60 PM; (b) Start: 16:15 hours, Finish: 16:60 hours', false],
                    ['(a) 5:15 PM; (b) Start: 16:15 hours, Finish: 17:15 hours', false],
                ],
            ],
            [
                'name' => 'Q29. Laali was born on 04/07/2014 and Chotu was born on 04/12/2019. (a) Who is older? (b) On which date did Laali turn 5? (c) On which date will Chotu turn 10?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Laali; (b) 04/07/2019; (c) 04/12/2029.',
                'options' => [
                    ['(a) Laali, (b) 04/07/2019, (c) 04/12/2029', true],
                    ['(a) Chotu, (b) 04/07/2019, (c) 04/12/2029', false],
                    ['(a) Laali, (b) 04/12/2019, (c) 04/07/2029', false],
                    ['(a) Laali, (b) 04/07/2020, (c) 04/12/2028', false],
                ],
            ],
            [
                'name' => 'Q30. Find the time duration between: (a) 8:20 AM and 8:35 AM; (b) 10:20 AM and 10:45 AM; (c) 8:00 AM and 9:00 AM.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 15 minutes; (b) 25 minutes; (c) 60 minutes (1 hour).',
                'options' => [
                    ['(a) 15 min, (b) 25 min, (c) 60 min (1 hour)', true],
                    ['(a) 10 min, (b) 25 min, (c) 60 min (1 hour)', false],
                    ['(a) 15 min, (b) 20 min, (c) 45 min', false],
                    ['(a) 25 min, (b) 15 min, (c) 60 min (1 hour)', false],
                ],
            ],
            [
                'name' => 'Q31. Look at the FEB 2024 and FEB 2025 calendars on page 175. (a) On which day did 29 Feb 2024 fall? (b) On which day did 1 Feb 2025 fall? (c) How many Tuesdays were in FEB 2025?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Thursday; (b) Saturday; (c) 4 Tuesdays (Feb 4, 11, 18, 25).',
                'options' => [
                    ['(a) Thursday, (b) Saturday, (c) 4 Tuesdays', true],
                    ['(a) Friday, (b) Saturday, (c) 5 Tuesdays', false],
                    ['(a) Thursday, (b) Sunday, (c) 4 Tuesdays', false],
                    ['(a) Wednesday, (b) Friday, (c) 4 Tuesdays', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Explain the difference between AM and PM (page 179) and convert these times to 24-hour digital format: (a) 8:00 AM, (b) 8:00 PM, (c) 12:00 AM, (d) 12:00 PM, (e) 5:20 PM.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AM is from midnight to noon (morning), PM is from noon to midnight (afternoon/evening/night). (a) 08:00; (b) 20:00; (c) 00:00; (d) 12:00; (e) 17:20.',
                'options' => [
                    ['(a) 08:00, (b) 20:00, (c) 00:00, (d) 12:00, (e) 17:20', true],
                    ['(a) 08:00, (b) 18:00, (c) 12:00, (d) 00:00, (e) 17:20', false],
                    ['(a) 20:00, (b) 08:00, (c) 00:00, (d) 12:00, (e) 05:20', false],
                    ['(a) 08:00, (b) 20:00, (c) 24:00, (d) 12:00, (e) 15:20', false],
                ],
            ],
            [
                'name' => 'Q33. A doctor\'s daily cycle (page 178) runs for 24 hours from 6:00 AM to 6:00 AM the next day. Answer: (a) How many hours are between 6:00 AM and 12:00 noon? (b) How many hours are between 12:00 noon and 6:00 PM? (c) How many hours are between 6:00 PM and 12:00 midnight? (d) How many hours are in the whole day?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 6 hours; (b) 6 hours; (c) 6 hours; (d) 24 hours.',
                'options' => [
                    ['(a) 6 hours, (b) 6 hours, (c) 6 hours, (d) 24 hours', true],
                    ['(a) 12 hours, (b) 6 hours, (c) 6 hours, (d) 24 hours', false],
                    ['(a) 6 hours, (b) 6 hours, (c) 12 hours, (d) 24 hours', false],
                    ['(a) 4 hours, (b) 8 hours, (c) 6 hours, (d) 18 hours', false],
                ],
            ],
            [
                'name' => 'Q34. Solve these calendar problems (pages 175–176): (a) Parv was born on 29 Feb 2016; list his first three leap-year birthday years after 2016. (b) July 1 is Monday; list all Monday dates in July (July has 31 days).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 2020, 2024, 2028. (b) July 1, July 8, July 15, July 22, July 29 (5 Mondays).',
                'options' => [
                    ['(a) 2020, 2024, 2028; (b) July 1, 8, 15, 22, 29', true],
                    ['(a) 2017, 2018, 2019; (b) July 1, 8, 15, 22 only', false],
                    ['(a) 2020, 2024, 2028; (b) July 1, 7, 14, 21, 28', false],
                    ['(a) 2018, 2020, 2022; (b) July 1, 8, 15, 22, 29', false],
                ],
            ],
            [
                'name' => 'Q35. How do you read an analog clock correctly? Explain using the three clocks on page 183: Clock 1 (hour 12, minute 4), Clock 2 (hour between 7 and 8, minute 5), and Clock 3 (hour 7, minute 3).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'The short hand shows the hour and the long hand shows the minutes (each number = 5 minutes). Clock 1 = 12:20, Clock 2 = 07:25, Clock 3 = 07:15.',
                'options' => [
                    ['Short hand = hours, long hand × 5 = minutes; 12:20, 07:25, 07:15', true],
                    ['Short hand = minutes, long hand = hours; 12:04, 07:07, 03:07', false],
                    ['Short hand = hours, long hand = exact number; 12:04, 07:05, 07:03', false],
                    ['Both hands show hours; 04:00, 05:35, 03:35', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Akira\'s School Morning): Akira starts for school at 8:00 AM, reaches at 8:15 AM, finishes assembly at 8:30 AM, finishes dance practice at 8:50 AM, and finishes break at 9:00 AM (page 182). Answer: (i) How long is her walk/travel to school? (ii) How long is her dance practice? (iii) How much total time does she spend from 8:00 AM to 9:00 AM?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 15 minutes. (ii) 8:30 to 8:50 = 20 minutes. (iii) 1 hour (or 60 minutes).',
                'options' => [
                    ['(i) 15 minutes, (ii) 20 minutes, (iii) 1 hour (60 minutes)', true],
                    ['(i) 15 minutes, (ii) 15 minutes, (iii) 45 minutes', false],
                    ['(i) 10 minutes, (ii) 20 minutes, (iii) 60 minutes', false],
                    ['(i) 20 minutes, (ii) 10 minutes, (iii) 1 hour', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Birthdays & Age Difference): Laali was born on 04/07/2014 and Chotu was born on 04/12/2019 (page 176). Answer: (i) Write Laali\'s birth date in words. (ii) By how many years and months is Laali older than Chotu? (iii) In which year will Chotu turn 10 years old?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4th of July 2014. (ii) 5 years and 5 months. (iii) 2029.',
                'options' => [
                    ['(i) 4th of July 2014, (ii) 5 years and 5 months, (iii) 2029', true],
                    ['(i) 7th of April 2014, (ii) 5 years and 5 months, (iii) 2029', false],
                    ['(i) 4th of July 2014, (ii) 4 years and 7 months, (iii) 2024', false],
                    ['(i) 4th of December 2014, (ii) 5 years, (iii) 2029', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Digital Clock Board): A railway station displays times on a 24-hour digital clock: 00:00, 08:00, 12:00, 15:00, and 20:00. Answer: (i) What AM/PM time is 00:00? (ii) What AM/PM time is 15:00? (iii) How many hours pass from 08:00 to 20:00?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12:00 AM (midnight). (ii) 3:00 PM. (iii) 20 − 8 = 12 hours.',
                'options' => [
                    ['(i) 12:00 AM, (ii) 3:00 PM, (iii) 12 hours', true],
                    ['(i) 12:00 PM, (ii) 3:00 PM, (iii) 12 hours', false],
                    ['(i) 12:00 AM, (ii) 5:00 PM, (iii) 10 hours', false],
                    ['(i) 1:00 AM, (ii) 3:00 AM, (iii) 8 hours', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Ticking Clocks and Turning Calendar, Board Set-3', $questions);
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
