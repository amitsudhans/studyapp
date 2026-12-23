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

class Class4MathsChapter12TickingClocksAndTurningCalendarBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. Which of these years is a leap year?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2028 is a leap year (occurs 4 years after 2024).',
                'options' => [
                    ['2028', true],
                    ['2025', false],
                    ['2027', false],
                    ['2029', false],
                ],
            ],
            [
                'name' => 'Q2. Why does a leap year have 366 days instead of 365 days?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Because February has 29 days (1 additional day) in a leap year.',
                'options' => [
                    ['February has 29 days (1 extra day)', true],
                    ['July has 32 days', false],
                    ['There are 13 months in a leap year', false],
                    ['December has 32 days', false],
                ],
            ],
            [
                'name' => 'Q3. If Today is Tuesday, what day was Yesterday?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The day before Tuesday is Monday.',
                'options' => [
                    ['Monday', true],
                    ['Wednesday', false],
                    ['Sunday', false],
                    ['Thursday', false],
                ],
            ],
            [
                'name' => 'Q4. If July 1 is Monday, what day of the week is July 15?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'July 15 is 14 days (2 weeks) after July 1, so it is also Monday.',
                'options' => [
                    ['Monday', true],
                    ['Tuesday', false],
                    ['Sunday', false],
                    ['Wednesday', false],
                ],
            ],
            [
                'name' => 'Q5. What is the date 10 years after 04/12/2019?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2019 + 10 = 2029, so 04/12/2029.',
                'options' => [
                    ['04/12/2029', true],
                    ['04/12/2024', false],
                    ['04/07/2029', false],
                    ['14/12/2029', false],
                ],
            ],
            [
                'name' => 'Q6. Which of the following correctly matches 8:00 AM and 8:00 PM on a 24-hour digital clock?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8:00 AM = 08:00, and 8:00 PM = 20:00.',
                'options' => [
                    ['08:00 and 20:00', true],
                    ['20:00 and 08:00', false],
                    ['08:00 and 18:00', false],
                    ['08:00 and 08:00', false],
                ],
            ],
            [
                'name' => 'Q7. What is 11:20 hours in AM/PM format?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '11:20 hours is before 12 noon, so 11:20 AM.',
                'options' => [
                    ['11:20 AM', true],
                    ['11:20 PM', false],
                    ['1:20 PM', false],
                    ['1:20 AM', false],
                ],
            ],
            [
                'name' => 'Q8. What is 17:20 hours in AM/PM format?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '17 − 12 = 5, so 17:20 hours = 5:20 PM.',
                'options' => [
                    ['5:20 PM', true],
                    ['5:20 AM', false],
                    ['7:20 PM', false],
                    ['3:20 PM', false],
                ],
            ],
            [
                'name' => 'Q9. What is 15:00 hours in AM/PM format?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '15 − 12 = 3, so 15:00 hours = 3:00 PM.',
                'options' => [
                    ['3:00 PM', true],
                    ['3:00 AM', false],
                    ['5:00 PM', false],
                    ['1:00 PM', false],
                ],
            ],
            [
                'name' => 'Q10. How many minutes are in 1/4 of an hour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/4 of 60 = 15 minutes.',
                'options' => [
                    ['15 minutes', true],
                    ['30 minutes', false],
                    ['45 minutes', false],
                    ['10 minutes', false],
                ],
            ],
            [
                'name' => 'Q11. How many minutes are in 1/2 of an hour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 of 60 = 30 minutes.',
                'options' => [
                    ['30 minutes', true],
                    ['15 minutes', false],
                    ['45 minutes', false],
                    ['20 minutes', false],
                ],
            ],
            [
                'name' => 'Q12. Akira finishes school assembly at 8:30 AM. Her dance practice takes 20 minutes. At what time does dance practice end?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8:30 AM + 20 minutes = 8:50 AM.',
                'options' => [
                    ['8:50 AM', true],
                    ['8:45 AM', false],
                    ['9:00 AM', false],
                    ['8:40 AM', false],
                ],
            ],
            [
                'name' => 'Q13. What time is 25 minutes after 10:20 AM?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10:20 AM + 25 minutes = 10:45 AM.',
                'options' => [
                    ['10:45 AM', true],
                    ['10:35 AM', false],
                    ['10:55 AM', false],
                    ['11:05 AM', false],
                ],
            ],
            [
                'name' => 'Q14. What time is 45 minutes after 4:15 PM?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4:15 PM + 45 minutes = 5:00 PM.',
                'options' => [
                    ['5:00 PM', true],
                    ['4:50 PM', false],
                    ['5:15 PM', false],
                    ['4:45 PM', false],
                ],
            ],
            [
                'name' => 'Q15. On a clock face, if the minute hand points to 4, how many minutes past the hour is it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 5 = 20 minutes.',
                'options' => [
                    ['20 minutes', true],
                    ['4 minutes', false],
                    ['15 minutes', false],
                    ['40 minutes', false],
                ],
            ],
            [
                'name' => 'Q16. On a clock face, if the minute hand points to 5, how many minutes past the hour is it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 5 = 25 minutes.',
                'options' => [
                    ['25 minutes', true],
                    ['5 minutes', false],
                    ['35 minutes', false],
                    ['15 minutes', false],
                ],
            ],
            [
                'name' => 'Q17. On a clock face, if the minute hand points to 3, how many minutes past the hour is it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 5 = 15 minutes (quarter past).',
                'options' => [
                    ['15 minutes', true],
                    ['3 minutes', false],
                    ['30 minutes', false],
                    ['45 minutes', false],
                ],
            ],
            [
                'name' => 'Q18. On the FEB 2024 calendar (page 175), how many Mondays were there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In FEB 2024, Mondays were 5, 12, 19, and 26 (4 Mondays).',
                'options' => [
                    ['4', true],
                    ['5', false],
                    ['3', false],
                    ['2', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 3/4 of an hour is 45 minutes. Reason (R): 1/4 of an hour is 15 minutes, so 3 quarters equal 3 × 15 = 45 minutes.',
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
                'name' => 'Q20. Assertion (A): 2025 was a leap year. Reason (R): February 2025 had 28 days.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (2025 had 28 days in Feb, so it was not a leap year), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. State the number of hours in: (a) 1 day and (b) 2 days.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 24 hours; (b) 48 hours.',
                'options' => [
                    ['(a) 24 hours, (b) 48 hours', true],
                    ['(a) 12 hours, (b) 24 hours', false],
                    ['(a) 24 hours, (b) 36 hours', false],
                    ['(a) 60 hours, (b) 120 hours', false],
                ],
            ],
            [
                'name' => 'Q22. Write in 24-hour digital clock format: (a) 12:00 PM and (b) 11:45 PM.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 12:00 hours; (b) 23:45 hours.',
                'options' => [
                    ['(a) 12:00 hours, (b) 23:45 hours', true],
                    ['(a) 00:00 hours, (b) 23:45 hours', false],
                    ['(a) 12:00 hours, (b) 11:45 hours', false],
                    ['(a) 24:00 hours, (b) 23:45 hours', false],
                ],
            ],
            [
                'name' => 'Q23. If a movie starts at 2:30 PM and ends at 4:00 PM, how many minutes long is the movie?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1 hour 30 minutes = 60 + 30 = 90 minutes.',
                'options' => [
                    ['90 minutes (1 hour 30 minutes)', true],
                    ['60 minutes (1 hour)', false],
                    ['120 minutes (2 hours)', false],
                    ['75 minutes', false],
                ],
            ],
            [
                'name' => 'Q24. Write the date 04/07/2014 in words (DD/MM/YYYY format).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4th of July 2014.',
                'options' => [
                    ['4th of July 2014', true],
                    ['7th of April 2014', false],
                    ['4th of June 2014', false],
                    ['4th of July 2024', false],
                ],
            ],
            [
                'name' => 'Q25. Which two friends got Clock 1 and Clock 3 right on page 183?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Raghav got Clock 1 (12:20) right, and Rani got Clock 3 (07:15) right.',
                'options' => [
                    ['Clock 1: Raghav (12:20); Clock 3: Rani (07:15)', true],
                    ['Clock 1: Raghu (12:04); Clock 3: Raghu (03:07)', false],
                    ['Clock 1: Rani (04:00); Clock 3: Raghav (03:35)', false],
                    ['Both clocks: Raghu', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Write 5 consecutive leap years starting from 2016.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2016, 2020, 2024, 2028, 2032.',
                'options' => [
                    ['2016, 2020, 2024, 2028, 2032', true],
                    ['2016, 2018, 2020, 2022, 2024', false],
                    ['2016, 2021, 2026, 2031, 2036', false],
                    ['2015, 2019, 2023, 2027, 2031', false],
                ],
            ],
            [
                'name' => 'Q27. Convert to AM/PM format: (a) 00:00 hours, (b) 7:15 hours, and (c) 17:20 hours.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 12:00 AM; (b) 7:15 AM; (c) 5:20 PM.',
                'options' => [
                    ['(a) 12:00 AM, (b) 7:15 AM, (c) 5:20 PM', true],
                    ['(a) 12:00 PM, (b) 7:15 AM, (c) 5:20 PM', false],
                    ['(a) 12:00 AM, (b) 7:15 PM, (c) 5:20 AM', false],
                    ['(a) 12:00 AM, (b) 7:15 AM, (c) 7:20 PM', false],
                ],
            ],
            [
                'name' => 'Q28. Find the ending time for each: (a) 8:20 AM + 15 minutes; (b) 10:20 AM + 25 minutes; (c) 4:15 PM + 45 minutes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 8:35 AM; (b) 10:45 AM; (c) 5:00 PM.',
                'options' => [
                    ['(a) 8:35 AM, (b) 10:45 AM, (c) 5:00 PM', true],
                    ['(a) 8:35 AM, (b) 10:35 AM, (c) 4:50 PM', false],
                    ['(a) 8:40 AM, (b) 10:45 AM, (c) 5:15 PM', false],
                    ['(a) 8:35 PM, (b) 10:45 PM, (c) 5:00 AM', false],
                ],
            ],
            [
                'name' => 'Q29. If Today is Wednesday, find: (a) Yesterday, (b) Tomorrow, and (c) Day before yesterday.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Tuesday; (b) Thursday; (c) Monday.',
                'options' => [
                    ['(a) Tuesday, (b) Thursday, (c) Monday', true],
                    ['(a) Thursday, (b) Tuesday, (c) Monday', false],
                    ['(a) Tuesday, (b) Friday, (c) Sunday', false],
                    ['(a) Monday, (b) Thursday, (c) Sunday', false],
                ],
            ],
            [
                'name' => 'Q30. A biscuit packet has Manufacturing Date 01/05/2026 and Expiry Date 01/08/2026. If today is 01/07/2026: (a) How many months old is the packet? (b) How many more months is it safe to eat?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) May 1 to July 1 = 2 months old; (b) July 1 to August 1 = 1 month safe to eat.',
                'options' => [
                    ['(a) 2 months old, (b) 1 month safe to eat', true],
                    ['(a) 1 month old, (b) 2 months safe to eat', false],
                    ['(a) 3 months old, (b) 1 month safe to eat', false],
                    ['(a) 2 months old, (b) 3 months safe to eat', false],
                ],
            ],
            [
                'name' => 'Q31. Why is 1 hour equal to 60 minutes, and how many minutes are in 1/4 hour, 1/2 hour, and 3/4 hour?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1 hour is divided into 60 equal minutes: 1/4 hour = 15 min, 1/2 hour = 30 min, 3/4 hour = 45 min.',
                'options' => [
                    ['1/4 hr = 15 min, 1/2 hr = 30 min, 3/4 hr = 45 min', true],
                    ['1/4 hr = 25 min, 1/2 hr = 50 min, 3/4 hr = 75 min', false],
                    ['1/4 hr = 10 min, 1/2 hr = 30 min, 3/4 hr = 50 min', false],
                    ['1/4 hr = 15 min, 1/2 hr = 45 min, 3/4 hr = 60 min', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Complete the full AM/PM and 24-hour digital clock conversion: (a) 12:00 AM, (b) 1:00 AM, (c) 3:00 AM, (d) 1:00 PM, (e) 3:00 PM.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 00:00; (b) 1:00; (c) 3:00; (d) 13:00; (e) 15:00.',
                'options' => [
                    ['(a) 00:00, (b) 1:00, (c) 3:00, (d) 13:00, (e) 15:00', true],
                    ['(a) 12:00, (b) 1:00, (c) 3:00, (d) 1:00, (e) 3:00', false],
                    ['(a) 00:00, (b) 13:00, (c) 15:00, (d) 1:00, (e) 3:00', false],
                    ['(a) 24:00, (b) 1:00, (c) 3:00, (d) 13:00, (e) 18:00', false],
                ],
            ],
            [
                'name' => 'Q33. Look at the FEB 2024 and FEB 2025 calendars on page 175: (a) How many days are in FEB 2024? (b) How many days are in FEB 2025? (c) Which dates in FEB 2024 are Sundays? (d) Which dates in FEB 2025 are Sundays?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 29 days; (b) 28 days; (c) Feb 4, 11, 18, 25; (d) Feb 2, 9, 16, 23.',
                'options' => [
                    ['(a) 29, (b) 28, (c) 4, 11, 18, 25; (d) 2, 9, 16, 23', true],
                    ['(a) 28, (b) 29, (c) 2, 9, 16, 23; (d) 4, 11, 18, 25', false],
                    ['(a) 29, (b) 28, (c) 1, 8, 15, 22, 29; (d) 1, 8, 15, 22', false],
                    ['(a) 29, (b) 28, (c) 3, 10, 17, 24; (d) 2, 9, 16, 23', false],
                ],
            ],
            [
                'name' => 'Q34. Akira\'s school morning (page 182): Starts at 8:00 AM, reaches school after 15 min, assembly finishes after 15 min more, dance practice ends after 20 min more, break ends after 10 min more. Write all four ending times and verify that the total time is 1 hour.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '8:15 AM, 8:30 AM, 8:50 AM, 9:00 AM. Total = 15 + 15 + 20 + 10 = 60 minutes = 1 hour.',
                'options' => [
                    ['8:15 AM, 8:30 AM, 8:50 AM, 9:00 AM; 15+15+20+10 = 60 min (1 hour)', true],
                    ['8:15 AM, 8:30 AM, 8:45 AM, 9:00 AM; 15+15+15+15 = 60 min', false],
                    ['8:10 AM, 8:25 AM, 8:45 AM, 8:55 AM; 55 min', false],
                    ['8:15 AM, 8:30 AM, 8:50 AM, 9:10 AM; 70 min', false],
                ],
            ],
            [
                'name' => 'Q35. Explain the mistakes made by Raghu, Raghav, and Rani in "Let Us Check" (page 183): (a) On Clock 1 (12:20), what mistake did Raghu make? (b) On Clock 2 (07:25), what mistake did Rani make? (c) On Clock 3 (07:15), what mistake did Raghu and Raghav make?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Raghu wrote 12:04 (read the dial number 4 instead of 4×5 = 20 minutes). (b) Rani wrote 05:35 (swapped hour and minute hands). (c) On Clock 3, Raghu (03:07) and Raghav (03:35) swapped the hour and minute hands.',
                'options' => [
                    ['(a) Read 4 as 04 min instead of 20; (b) Swapped hands; (c) Swapped hands', true],
                    ['(a) Swapped hands; (b) Read 5 as 05; (c) Added 12 hours', false],
                    ['(a) All three read 12:20 correctly; (b) Clock 2 was 05:35; (c) Clock 3 was 03:07', false],
                    ['(a) Used 24-hour clock; (b) Used 24-hour clock; (c) Used 24-hour clock', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Monthly Date Pattern): July 15 falls on a Monday. July has 31 days and August has 31 days (page 177). Answer: (i) What day is July 22? (ii) What day is August 15? (iii) What day is September 15?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Monday. (ii) 31 days = 4 weeks + 3 days, so Monday + 3 = Thursday. (iii) Thursday + 3 = Sunday.',
                'options' => [
                    ['(i) Monday, (ii) Thursday, (iii) Sunday', true],
                    ['(i) Tuesday, (ii) Thursday, (iii) Sunday', false],
                    ['(i) Monday, (ii) Wednesday, (iii) Saturday', false],
                    ['(i) Monday, (ii) Monday, (iii) Monday', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (24-Hour Clock at Home): A student wakes up at 6:00 AM, eats lunch at 1:00 PM, plays at 5:20 PM, and goes to sleep at 9:30 PM. Answer: (i) Write 6:00 AM in 24-hour format. (ii) Write 1:00 PM in 24-hour format. (iii) Write 5:20 PM in 24-hour format.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 06:00 hours. (ii) 13:00 hours. (iii) 17:20 hours.',
                'options' => [
                    ['(i) 06:00 hours, (ii) 13:00 hours, (iii) 17:20 hours', true],
                    ['(i) 06:00 hours, (ii) 01:00 hours, (iii) 05:20 hours', false],
                    ['(i) 18:00 hours, (ii) 13:00 hours, (iii) 17:20 hours', false],
                    ['(i) 06:00 hours, (ii) 13:00 hours, (iii) 15:20 hours', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Age & Leap Year Check): Parv was born on 29/02/2016 and Laali was born on 04/07/2014. Answer: (i) Who is older, Laali or Parv? (ii) How many years old was Parv in 2024? (iii) How many times did 29 February occur from 2016 to 2024 (including both)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Laali (2014 is before 2016). (ii) 2024 − 2016 = 8 years old. (iii) 3 times (2016, 2020, 2024).',
                'options' => [
                    ['(i) Laali, (ii) 8 years old, (iii) 3 times (2016, 2020, 2024)', true],
                    ['(i) Parv, (ii) 8 years old, (iii) 2 times', false],
                    ['(i) Laali, (ii) 10 years old, (iii) 3 times', false],
                    ['(i) Laali, (ii) 8 years old, (iii) 9 times', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Ticking Clocks and Turning Calendar, Board Set-4', $questions);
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
