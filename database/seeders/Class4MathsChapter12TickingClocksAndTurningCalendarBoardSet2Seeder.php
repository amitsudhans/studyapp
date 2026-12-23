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

class Class4MathsChapter12TickingClocksAndTurningCalendarBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. Years having the date 29 February are called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 175 states: "Years having the date 29 February are called leap years."',
                'options' => [
                    ['Leap years', true],
                    ['Normal years', false],
                    ['Half years', false],
                    ['Short years', false],
                ],
            ],
            [
                'name' => 'Q2. Which of the following is NOT a leap year?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2016, 2020, and 2024 are leap years; 2025 is not a leap year.',
                'options' => [
                    ['2025', true],
                    ['2016', false],
                    ['2020', false],
                    ['2024', false],
                ],
            ],
            [
                'name' => 'Q3. How many days are there in a normal (non-leap) year?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Most years (non-leap years) have 365 days.',
                'options' => [
                    ['365 days', true],
                    ['366 days', false],
                    ['360 days', false],
                    ['356 days', false],
                ],
            ],
            [
                'name' => 'Q4. If Today is Monday, what day was "Day before yesterday"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Yesterday was Sunday, so day before yesterday was Saturday.',
                'options' => [
                    ['Saturday', true],
                    ['Sunday', false],
                    ['Tuesday', false],
                    ['Wednesday', false],
                ],
            ],
            [
                'name' => 'Q5. Laali was born on 04/07/2014 and Chotu on 04/12/2019. Who is older?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2014 is earlier than 2019, so Laali is older.',
                'options' => [
                    ['Laali', true],
                    ['Chotu', false],
                    ['Both are the same age', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => 'Q6. On a 24-hour digital clock, what is 1:00 PM?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 + 1 = 13:00 hours.',
                'options' => [
                    ['13:00 hours', true],
                    ['01:00 hours', false],
                    ['11:00 hours', false],
                    ['21:00 hours', false],
                ],
            ],
            [
                'name' => 'Q7. On a 24-hour digital clock, 23:45 hours in AM/PM format is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '23 − 12 = 11, so 23:45 hours = 11:45 PM.',
                'options' => [
                    ['11:45 PM', true],
                    ['11:45 AM', false],
                    ['10:45 PM', false],
                    ['9:45 PM', false],
                ],
            ],
            [
                'name' => 'Q8. On a 24-hour digital clock, 7:15 AM is written as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Morning AM times before noon stay the same: 7:15 hours.',
                'options' => [
                    ['7:15 hours', true],
                    ['19:15 hours', false],
                    ['17:15 hours', false],
                    ['7:45 hours', false],
                ],
            ],
            [
                'name' => 'Q9. How many hours pass between 6 o\'clock morning and 6 o\'clock evening?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6:00 AM to 6:00 PM is 12 hours.',
                'options' => [
                    ['12 hours', true],
                    ['24 hours', false],
                    ['6 hours', false],
                    ['10 hours', false],
                ],
            ],
            [
                'name' => 'Q10. Akira leaves for school at 8:00 AM and reaches school in 15 minutes. At what time does she reach school?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8:00 AM + 15 minutes = 8:15 AM.',
                'options' => [
                    ['8:15 AM', true],
                    ['8:30 AM', false],
                    ['8:45 AM', false],
                    ['7:45 AM', false],
                ],
            ],
            [
                'name' => 'Q11. Akira\'s school assembly finishes 15 minutes after she reaches school at 8:15 AM. At what time does assembly finish?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8:15 AM + 15 minutes = 8:30 AM.',
                'options' => [
                    ['8:30 AM', true],
                    ['8:45 AM', false],
                    ['8:20 AM', false],
                    ['9:00 AM', false],
                ],
            ],
            [
                'name' => 'Q12. A quarter (1/4) of an hour equals how many minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60 ÷ 4 = 15 minutes.',
                'options' => [
                    ['15 minutes', true],
                    ['30 minutes', false],
                    ['45 minutes', false],
                    ['20 minutes', false],
                ],
            ],
            [
                'name' => 'Q13. How many minutes are there in 2 hours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 60 = 120 minutes.',
                'options' => [
                    ['120 minutes', true],
                    ['60 minutes', false],
                    ['90 minutes', false],
                    ['100 minutes', false],
                ],
            ],
            [
                'name' => 'Q14. On Clock 3 on page 183, the hour hand is at 7 and the minute hand is at 3. What is the correct time?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Hour hand at 7 and minute hand at 3 (3 × 5 = 15 minutes) is 07:15.',
                'options' => [
                    ['07:15', true],
                    ['03:07', false],
                    ['03:35', false],
                    ['07:03', false],
                ],
            ],
            [
                'name' => 'Q15. If July 15 is a Tuesday, what day is July 22?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 days after Tuesday is Tuesday.',
                'options' => [
                    ['Tuesday', true],
                    ['Wednesday', false],
                    ['Monday', false],
                    ['Friday', false],
                ],
            ],
            [
                'name' => 'Q16. On a biscuit packet wrapper (page 177), which two dates help you find how old the packet is and how long it is safe to eat?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Manufacturing date and expiry date.',
                'options' => [
                    ['Manufacturing date and expiry date', true],
                    ['Only the price tag', false],
                    ['Only the weight in grams', false],
                    ['Only the shop address', false],
                ],
            ],
            [
                'name' => 'Q17. What is 5:20 PM on a 24-hour digital clock?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 + 5 = 17, so 5:20 PM = 17:20 hours.',
                'options' => [
                    ['17:20 hours', true],
                    ['05:20 hours', false],
                    ['15:20 hours', false],
                    ['20:20 hours', false],
                ],
            ],
            [
                'name' => 'Q18. Which of these is equal to 3/4 of an hour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3/4 of 60 minutes = 45 minutes.',
                'options' => [
                    ['45 minutes', true],
                    ['15 minutes', false],
                    ['30 minutes', false],
                    ['60 minutes', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): 11:20 AM is written as 11:20 hours on a 24-hour digital clock. Reason (R): Times from 1:00 AM to 11:59 AM keep the same hour number on a 24-hour clock.',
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
                'name' => 'Q20. Assertion (A): A leap year has 365 days. Reason (R): February has 29 days in a leap year instead of 28.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (a leap year has 366 days), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. Write the number of days in: (a) February 2024 and (b) February 2025.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 29 days; (b) 28 days.',
                'options' => [
                    ['(a) 29 days, (b) 28 days', true],
                    ['(a) 28 days, (b) 29 days', false],
                    ['(a) 30 days, (b) 28 days', false],
                    ['(a) 29 days, (b) 29 days', false],
                ],
            ],
            [
                'name' => 'Q22. Convert to 24-hour digital format: (a) 12:00 AM and (b) 3:00 PM.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 00:00 hours; (b) 15:00 hours.',
                'options' => [
                    ['(a) 00:00 hours, (b) 15:00 hours', true],
                    ['(a) 12:00 hours, (b) 15:00 hours', false],
                    ['(a) 00:00 hours, (b) 13:00 hours', false],
                    ['(a) 24:00 hours, (b) 3:00 hours', false],
                ],
            ],
            [
                'name' => 'Q23. How many minutes are in: (a) Half an hour and (b) One hour?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 30 minutes; (b) 60 minutes.',
                'options' => [
                    ['(a) 30 minutes, (b) 60 minutes', true],
                    ['(a) 15 minutes, (b) 60 minutes', false],
                    ['(a) 30 minutes, (b) 45 minutes', false],
                    ['(a) 20 minutes, (b) 60 minutes', false],
                ],
            ],
            [
                'name' => 'Q24. Raghav leaves home at 8:20 AM and returns at 8:35 AM. How many minutes did he take?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '15 minutes.',
                'options' => [
                    ['15 minutes', true],
                    ['25 minutes', false],
                    ['10 minutes', false],
                    ['20 minutes', false],
                ],
            ],
            [
                'name' => 'Q25. Read the date 04/07/2024 in words (DD/MM/YYYY format).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4th of July 2024 (or July 4, 2024).',
                'options' => [
                    ['4th of July 2024', true],
                    ['7th of April 2024', false],
                    ['4th of June 2024', false],
                    ['24th of July 2004', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. If July 1 is a Monday, find the dates of: (a) the next two Mondays, and (b) the fourth Monday of July.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Mondays: July 1, July 8, July 15, July 22. Next two Mondays: July 8 and July 15; fourth Monday: July 22.',
                'options' => [
                    ['Next two: July 8, July 15; Fourth Monday: July 22', true],
                    ['Next two: July 7, July 14; Fourth Monday: July 21', false],
                    ['Next two: July 8, July 15; Fourth Monday: July 29', false],
                    ['Next two: July 9, July 16; Fourth Monday: July 23', false],
                ],
            ],
            [
                'name' => 'Q27. Convert to AM/PM format: (a) 00:00 hours, (b) 13:00 hours, and (c) 23:45 hours.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 12:00 AM; (b) 1:00 PM; (c) 11:45 PM.',
                'options' => [
                    ['(a) 12:00 AM, (b) 1:00 PM, (c) 11:45 PM', true],
                    ['(a) 12:00 PM, (b) 1:00 PM, (c) 11:45 AM', false],
                    ['(a) 12:00 AM, (b) 3:00 PM, (c) 11:45 PM', false],
                    ['(a) 1:00 AM, (b) 1:00 PM, (c) 10:45 PM', false],
                ],
            ],
            [
                'name' => 'Q28. Find the finishing time for each: (a) Homework starts at 10:20 AM and takes 25 minutes; (b) Story reading starts at 4:15 PM and takes 45 minutes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 10:45 AM; (b) 5:00 PM.',
                'options' => [
                    ['(a) 10:45 AM, (b) 5:00 PM', true],
                    ['(a) 10:35 AM, (b) 4:50 PM', false],
                    ['(a) 10:45 AM, (b) 5:15 PM', false],
                    ['(a) 10:55 AM, (b) 5:00 PM', false],
                ],
            ],
            [
                'name' => 'Q29. If July 15 is a Monday in a calendar, find the day of the week on: (a) August 15 (July has 31 days), and (b) September 15 (August has 31 days).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '31 days = 4 weeks + 3 days. So August 15 is Monday + 3 days = Thursday. September 15 is Thursday + 3 days = Sunday.',
                'options' => [
                    ['(a) Thursday, (b) Sunday', true],
                    ['(a) Wednesday, (b) Saturday', false],
                    ['(a) Tuesday, (b) Wednesday', false],
                    ['(a) Monday, (b) Monday', false],
                ],
            ],
            [
                'name' => 'Q30. Explain why 8:00 AM and 8:00 PM are written differently on a 24-hour digital clock, and write both in 24-hour format.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AM is morning (08:00) and PM is night (12 + 8 = 20:00). The 24-hour clock counts all 24 hours of the day from 00:00 to 23:59 so morning and night times are never confused.',
                'options' => [
                    ['Morning is 08:00 and night is 20:00; 24-hour clock avoids confusion between AM and PM', true],
                    ['Both are written as 08:00 because the clock hands look the same', false],
                    ['Morning is 20:00 and night is 08:00', false],
                    ['AM is 18:00 and PM is 28:00', false],
                ],
            ],
            [
                'name' => 'Q31. On Clock 3 (page 183), the hour hand points to 7 and the minute hand points to 3. Who is right among Raghu (03:07), Raghav (03:35), and Rani (07:15)? Explain.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Rani (07:15) is right. The short hour hand is at 7 (7 hours) and the long minute hand is at 3 (3 × 5 = 15 minutes). Raghu and Raghav swapped the hour and minute hands.',
                'options' => [
                    ['Rani (07:15) is right; hour hand is at 7 and minute hand at 3 (15 min)', true],
                    ['Raghu (03:07) is right', false],
                    ['Raghav (03:35) is right', false],
                    ['All three are wrong', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Laali was born on 04/07/2014 and Chotu was born on 04/12/2019. (a) Who is older and by how many years and months? (b) When did Laali turn 5 years old? (c) When will Chotu celebrate his 10th birthday? (d) When did Laali turn 10 years old?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Laali is older by 5 years and 5 months. (b) 04/07/2019. (c) 04/12/2029. (d) 04/07/2024.',
                'options' => [
                    ['(a) Laali by 5 yrs 5 mos, (b) 04/07/2019, (c) 04/12/2029, (d) 04/07/2024', true],
                    ['(a) Chotu by 5 yrs 5 mos, (b) 04/07/2019, (c) 04/12/2029, (d) 04/07/2024', false],
                    ['(a) Laali by 5 yrs 5 mos, (b) 04/12/2019, (c) 04/07/2029, (d) 04/07/2024', false],
                    ['(a) Laali by 4 yrs 7 mos, (b) 04/07/2019, (c) 04/12/2029, (d) 04/07/2025', false],
                ],
            ],
            [
                'name' => 'Q33. Answer the following about hours and minutes (page 182): (a) 1 hour = ____ minutes; (b) 1/2 hour = ____ minutes; (c) 1/4 hour = ____ minutes; (d) 3/4 hour = ____ minutes; (e) How many quarter hours make 1 full hour?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 60, (b) 30, (c) 15, (d) 45, (e) 4 quarter hours.',
                'options' => [
                    ['(a) 60, (b) 30, (c) 15, (d) 45, (e) 4 quarter hours', true],
                    ['(a) 60, (b) 30, (c) 25, (d) 75, (e) 4 quarter hours', false],
                    ['(a) 100, (b) 50, (c) 25, (d) 75, (e) 4 quarter hours', false],
                    ['(a) 60, (b) 30, (c) 15, (d) 45, (e) 2 quarter hours', false],
                ],
            ],
            [
                'name' => 'Q34. Complete the 24-hour clock table (page 180): (a) 1:00 AM → ____; (b) 9:45 AM → ____; (c) ____ → 11:20 hours; (d) 3:00 PM → ____; (e) 5:20 PM → ____; (f) ____ → 20:00 hours.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 1:00 hours; (b) 9:45 hours; (c) 11:20 AM; (d) 15:00 hours; (e) 17:20 hours; (f) 8:00 PM.',
                'options' => [
                    ['(a) 1:00, (b) 9:45, (c) 11:20 AM, (d) 15:00, (e) 17:20, (f) 8:00 PM', true],
                    ['(a) 13:00, (b) 9:45, (c) 11:20 PM, (d) 15:00, (e) 17:20, (f) 8:00 PM', false],
                    ['(a) 1:00, (b) 21:45, (c) 11:20 AM, (d) 13:00, (e) 17:20, (f) 10:00 PM', false],
                    ['(a) 1:00, (b) 9:45, (c) 11:20 AM, (d) 15:00, (e) 15:20, (f) 8:00 AM', false],
                ],
            ],
            [
                'name' => 'Q35. A school day starts for Akira at 8:00 AM (page 182). She takes 15 min to reach school, 15 min for assembly, 20 min for dance practice, and 10 min for break. (a) At what time does dance practice end? (b) At what time does break end? (c) How many total minutes pass from 8:00 AM to break end? (d) Express this total time in hours.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 8:50 AM. (b) 9:00 AM. (c) 60 minutes. (d) 1 hour.',
                'options' => [
                    ['(a) 8:50 AM, (b) 9:00 AM, (c) 60 minutes, (d) 1 hour', true],
                    ['(a) 8:45 AM, (b) 9:00 AM, (c) 60 minutes, (d) 1 hour', false],
                    ['(a) 8:50 AM, (b) 9:10 AM, (c) 70 minutes, (d) 1 hour 10 min', false],
                    ['(a) 8:30 AM, (b) 8:50 AM, (c) 50 minutes, (d) 1/2 hour', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (February Calendar Comparison): A student compares the FEB 2024 and FEB 2025 calendars on page 175. Answer: (i) On which day of the week did 1 February 2024 fall? (ii) On which day of the week did 1 February 2025 fall? (iii) How many Sundays were in FEB 2024?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Thursday (page 175 calendar). (ii) Saturday. (iii) 4 Sundays (Feb 4, 11, 18, 25).',
                'options' => [
                    ['(i) Thursday, (ii) Saturday, (iii) 4 Sundays', true],
                    ['(i) Wednesday, (ii) Friday, (iii) 5 Sundays', false],
                    ['(i) Thursday, (ii) Sunday, (iii) 4 Sundays', false],
                    ['(i) Friday, (ii) Saturday, (iii) 4 Sundays', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (24-Hour Digital Schedule): A train leaves at 07:15 hours, reaches the next station at 15:00 hours, and arrives at its final stop at 23:45 hours. Answer: (i) Write 07:15 hours in AM/PM format. (ii) Write 15:00 hours in AM/PM format. (iii) Write 23:45 hours in AM/PM format.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 7:15 AM. (ii) 3:00 PM. (iii) 11:45 PM.',
                'options' => [
                    ['(i) 7:15 AM, (ii) 3:00 PM, (iii) 11:45 PM', true],
                    ['(i) 7:15 PM, (ii) 3:00 PM, (iii) 11:45 PM', false],
                    ['(i) 7:15 AM, (ii) 5:00 PM, (iii) 11:45 PM', false],
                    ['(i) 7:15 AM, (ii) 3:00 AM, (iii) 11:45 AM', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Reading Clocks Correctly): Three friends Raghu, Raghav, and Rani read three clocks on page 183. Answer: (i) What is the correct time on Clock 1 (hour at 12, minute at 4)? (ii) What is the correct time on Clock 2 (hour between 7 and 8, minute at 5)? (iii) Why is multiplying the minute-hand number by 5 important?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12:20. (ii) 07:25. (iii) Because each number on the clock face stands for 5 minutes (60 ÷ 12 = 5).',
                'options' => [
                    ['(i) 12:20, (ii) 07:25, (iii) Each number stands for 5 minutes', true],
                    ['(i) 12:04, (ii) 07:07, (iii) Each number stands for 1 minute', false],
                    ['(i) 04:00, (ii) 05:35, (iii) Each number stands for 5 minutes', false],
                    ['(i) 12:20, (ii) 07:25, (iii) Each number stands for 10 minutes', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Ticking Clocks and Turning Calendar, Board Set-2', $questions);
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
