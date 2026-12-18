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

class Class8MathsPart2Chapter5TalesByDotsAndLinesBoardSet3Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part-II Chapter 5: Tales by Dots and Lines', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S3] Q1. Which of the following is the arithmetic mean of 4, 6, 8, 10, 12, 14?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['8', false],
                    ['10', false],
                    ['11', false],
                ],
                'solution' => "Step 1: Sum = 4 + 6 + 8 + 10 + 12 + 14 = 54.\nStep 2: Mean = 54 / 6 = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S3] Q2. On a dot plot, if the sum of distances to the left of a line is 6.5 and to the right is 4.5, that line is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Not the balance point (mean)', true],
                    ['The mean', false],
                    ['Always the maximum value', false],
                    ['Always the minimum value', false],
                ],
                'solution' => "Step 1: For the mean (balance point), the sum of distances to the left must equal the sum of distances to the right.\nStep 2: Since 6.5 ≠ 4.5, the line is not the balance point.\nAnswer: Not the balance point (mean)",
            ],
            [
                'name' => '[Board S3] Q3. If every value in a collection is increased by 10 and then decreased by 1, how does the mean change compared to the original mean a?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a + 9', true],
                    ['a − 9', false],
                    ['9a', false],
                    ['a + 11', false],
                ],
                'solution' => "Step 1: Net change to every value is +10 − 1 = +9.\nStep 2: Therefore, the new mean is a + 9.\nAnswer: a + 9",
            ],
            [
                'name' => '[Board S3] Q4. Using the “fair-share” interpretation of mean, if every person gets 2 fewer apples, the fair share per person:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Decreases by 2', true],
                    ['Increases by 2', false],
                    ['Stays the same', false],
                    ['Multiplies by 2', false],
                ],
                'solution' => "Step 1: Reducing everyone’s share by 2 reduces the fair share (mean) per person by 2.\nAnswer: Decreases by 2",
            ],
            [
                'name' => '[Board S3] Q5. What is the mean of the first 50 multiples of 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['102', true],
                    ['50', false],
                    ['100', false],
                    ['200', false],
                ],
                'solution' => "Step 1: Multiples are 4, 8, ..., 200.\nStep 2: Mean = (4 + 200) / 2 = 204 / 2 = 102.\nAnswer: 102",
            ],
            [
                'name' => '[Board S3] Q6. Which of the following is true about the median of a data set?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['In sorted data, there are an equal number of values less than and greater than the median (when values are distinct)', true],
                    ['It is always equal to the mean', false],
                    ['It is found by adding all values and dividing by 2', false],
                    ['It is unaffected by adding any number of large values', false],
                ],
                'solution' => "Step 1: The median is the middle value of sorted data, splitting the ordered observations into two equal halves.\nAnswer: In sorted data, there are an equal number of values less than and greater than the median (when values are distinct)",
            ],
            [
                'name' => '[Board S3] Q7. In the data 8, 10, 19, 23, 26, 34, 40, 41, 41, 48, 51, 55, 70, 84, 91, 92, what is the 8th value?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['41', true],
                    ['34', false],
                    ['40', false],
                    ['48', false],
                ],
                'solution' => "Step 1: Counting from the left: 1st=8, 2nd=10, 3rd=19, 4th=23, 5th=26, 6th=34, 7th=40, 8th=41.\nAnswer: 41",
            ],
            [
                'name' => '[Board S3] Q8. Consider the data 12, 47, 8, 73, 18, 35, 39, 8, 29, 25, p (11 numbers). When p = 29 or p = 30, what is the median?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['29', true],
                    ['8', false],
                    ['25', false],
                    ['35', false],
                ],
                'solution' => "Step 1: Sort the 10 known numbers: 8, 8, 12, 18, 25, 29, 35, 39, 47, 73.\nStep 2: With 11 numbers, the median is the 6th value. For p = 29 or p = 30, the 6th value in sorted order is 29.\nAnswer: 29",
            ],
            [
                'name' => '[Board S3] Q9. If the mean of 15 data values is 134, what is their sum?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2010', true],
                    ['149', false],
                    ['1910', false],
                    ['2110', false],
                ],
                'solution' => "Step 1: Sum = 15 × 134 = 2010.\nAnswer: 2010",
            ],
            [
                'name' => '[Board S3] Q10. In a spreadsheet, what does =AVERAGE(B7:D7) compute?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Average of values in cells B7, C7, and D7', true],
                    ['Sum of B7:D7', false],
                    ['Maximum value in B7:D7', false],
                    ['Number of rows in column B', false],
                ],
                'solution' => "Step 1: =AVERAGE(B7:D7) computes the arithmetic mean of the cells B7, C7, and D7.\nAnswer: Average of values in cells B7, C7, and D7",
            ],
            [
                'name' => '[Board S3] Q11. In Sudhakar’s marks spreadsheet, which column contains Maths marks in the sample table (A to H)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Column E', true],
                    ['Column C', false],
                    ['Column D', false],
                    ['Column F', false],
                ],
                'solution' => "Step 1: In the Grade 8 marks spreadsheet, Column E holds Mathematics marks.\nAnswer: Column E",
            ],
            [
                'name' => '[Board S3] Q12. When interpreting a line graph, Step 1 (“Identify what is given”) focuses on:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['How the graph is organised, the scale used, and visible patterns', true],
                    ['Guessing future values without reading axes', false],
                    ['Erasing the legend', false],
                    ['Ignoring units on the vertical axis', false],
                ],
                'solution' => "Step 1: Step 1 examines the axes, units, scale, legend, and visible highs, lows, and trends.\nAnswer: How the graph is organised, the scale used, and visible patterns",
            ],
            [
                'name' => '[Board S3] Q13. In the monthly maximum temperature graph, around what value is Punjab’s monthly maximum temperature in December?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['About 23°C', true],
                    ['About 38°C', false],
                    ['About 33°C', false],
                    ['About 10°C', false],
                ],
                'solution' => "Step 1: In December, Punjab’s monthly maximum temperature cools down to around 23°C.\nAnswer: About 23°C",
            ],
            [
                'name' => '[Board S3] Q14. In the space object launches graph (2012–2024), which country shown has the steepest upward climb from around 2019 to 2023?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['United States', true],
                    ['Russia', false],
                    ['China', false],
                    ['None of them', false],
                ],
                'solution' => "Step 1: The United States line rises most steeply from 2019 to 2023 on the space object launches graph.\nAnswer: United States",
            ],
            [
                'name' => '[Board S3] Q15. In the coastal rainfall graphs, which months are dry with low rainfall across the listed west- and east-coast cities?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['January–March', true],
                    ['June–August', false],
                    ['July–September', false],
                    ['October–November', false],
                ],
                'solution' => "Step 1: Both west-coast and east-coast cities show very low rainfall during January–March.\nAnswer: January–March",
            ],
            [
                'name' => '[Board S3] Q16. In the average number of days of rainfall table (Mangaluru, Port Blair, Rameswaram), which month has the highest average rainy days for Mangaluru (27.7)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['July', true],
                    ['May', false],
                    ['June', false],
                    ['November', false],
                ],
                'solution' => "Step 1: Mangaluru averages 27.7 rainy days in July, the highest month in the table.\nAnswer: July",
            ],
            [
                'name' => '[Board S3] Q17. In the “Wheat vs Rice” infographic, which state has a score of +100?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Manipur', true],
                    ['Punjab', false],
                    ['Rajasthan', false],
                    ['Gujarat', false],
                ],
                'solution' => "Step 1: Manipur (along with northeastern/southern rice-dominant states) has a score of +100 on the Wheat vs Rice map.\nAnswer: Manipur",
            ],
            [
                'name' => '[Board S3] Q18. In the “Wheat vs Rice” infographic, what is the national preference score shown?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+13.48 (Rice Wins)', true],
                    ['−13.48', false],
                    ['0', false],
                    ['+100', false],
                ],
                'solution' => "Step 1: The national preference score shown on the infographic is +13.48 (Rice Wins).\nAnswer: +13.48 (Rice Wins)",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): If a value equal to the mean is removed from a data set, the mean remains unchanged.\nReason (R): Removing a value equal to the mean changes both the sum and the count in the exact same proportion as the mean.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: If mean = m and count = n, sum = mn. Removing m gives new sum = m(n − 1) and new count = n − 1, so new mean = m(n − 1)/(n − 1) = m.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): A clustered column graph for 13 years and 4 categories would require 52 bars.\nReason (R): 13 × 4 = 52.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Each of the 13 years has 4 category bars, giving 13 × 4 = 52 bars in total.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Find the mean of 8, 3, 10, 13, 4, 6, 7, 7, 8, 8, 5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['79/11 ≈ 7.18', true],
                    ['7.5', false],
                    ['8', false],
                    ['6.8', false],
                ],
                'solution' => "Step 1: Sum = 8+3+10+13+4+6+7+7+8+8+5 = 79.\nStep 2: Count = 11 ⇒ Mean = 79 / 11 ≈ 7.18.\nAnswer: 79/11 ≈ 7.18",
            ],
            [
                'name' => '[Board S3] Q22. What is the new mean of the data in Question 21 (mean ≈ 7.18) if every value is increased by 10?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['189/11 ≈ 17.18', true],
                    ['71.8', false],
                    ['7.18', false],
                    ['10.18', false],
                ],
                'solution' => "Step 1: Adding 10 to every value adds 10 to the mean: 7.18 + 10 = 17.18 (exact: 189/11).\nAnswer: 189/11 ≈ 17.18",
            ],
            [
                'name' => '[Board S3] Q23. State the median of 3, 5, 7, 8, 9, 11, 13 after adding 11.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8.5', true],
                    ['8', false],
                    ['9', false],
                    ['9.5', false],
                ],
                'solution' => "Step 1: Sorted list becomes 3, 5, 7, 8, 9, 11, 11, 13 (8 values).\nStep 2: Median = (8 + 9) / 2 = 8.5.\nAnswer: 8.5",
            ],
            [
                'name' => '[Board S3] Q24. Which two months have the highest average rainy days for Mangaluru in the table (June: 24.1, July: 27.7, August: 24.5)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['July (27.7) and August (24.5)', true],
                    ['June (24.1) and July (27.7)', false],
                    ['June (24.1) and August (24.5)', false],
                    ['May and June', false],
                ],
                'solution' => "Step 1: Comparing 24.1 (June), 27.7 (July), and 24.5 (August), the highest two are July (27.7) and August (24.5).\nAnswer: July (27.7) and August (24.5)",
            ],
            [
                'name' => '[Board S3] Q25. What does 2M stand for on the vertical axis of the monthly births line graph in India?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 million (20 lakh) live births', true],
                    ['2 thousand live births', false],
                    ['2 months', false],
                    ['200 million live births', false],
                ],
                'solution' => "Step 1: On the vertical axis, M stands for million, so 2M represents 2 million (20,00,000) live births.\nAnswer: 2 million (20 lakh) live births",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Show why a balance point smaller than 12 for the collection 10, 10, 11, 17 (say at 11) fails to balance LHS and RHS distances.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['At 11, LHS distance sum = (11−10) + (11−10) + (11−11) = 2, while RHS distance sum = 17 − 11 = 6; since 2 ≠ 6, it does not balance', true],
                    ['At 11, LHS sum = 6 and RHS sum = 2', false],
                    ['At 11, LHS sum = 4 and RHS sum = 4', false],
                    ['At 11, LHS sum = 0 and RHS sum = 17', false],
                ],
                'solution' => "Step 1: At candidate point 11: distances to the left (from 10, 10, 11) are 1 + 1 + 0 = 2.\nStep 2: Distance to the right (from 17) is 17 − 11 = 6.\nStep 3: Since LHS (2) < RHS (6), 11 is not the balance point; moving right toward 12 increases LHS and decreases RHS until both equal 5.\nAnswer: At 11, LHS distance sum = (11−10) + (11−10) + (11−11) = 2, while RHS distance sum = 17 − 11 = 6; since 2 ≠ 6, it does not balance",
            ],
            [
                'name' => '[Board S3] Q27. Fill in the blank so that the mean of 3, 11, 15, 6, ___ (5 numbers) is 6.5.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['−2.5', true],
                    ['2.5', false],
                    ['0', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Required sum = 5 × 6.5 = 32.5.\nStep 2: Sum of 4 known numbers = 3 + 11 + 15 + 6 = 35.\nStep 3: Missing value = 32.5 − 35 = −2.5.\nAnswer: −2.5",
            ],
            [
                'name' => '[Board S3] Q28. Which pair of 6-number collections correctly illustrates: (i) mean = median; and (ii) mean > median?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 2, 4, 6, 8, 10, 12 (mean = median = 7); (ii) 1, 2, 3, 4, 5, 45 (median = 3.5, mean = 10)', true],
                    ['(i) 1, 2, 3, 4, 5, 20 (mean = median); (ii) 2, 4, 6, 8, 10, 12 (mean > median)', false],
                    ['(i) 1, 1, 1, 10, 10, 100 (mean = median); (ii) 5, 5, 5, 5, 5, 5 (mean > median)', false],
                    ['(i) 1, 2, 4, 8, 16, 32 (mean = median); (ii) 10, 10, 10, 10, 10, 10 (mean > median)', false],
                ],
                'solution' => "Step 1: In a symmetric set like 2, 4, 6, 8, 10, 12, both mean and median equal (6+8)/2 = 7.\nStep 2: Adding a large right-skewed outlier like 1, 2, 3, 4, 5, 45 gives median = 3.5 and mean = 60/6 = 10 > 3.5.\nAnswer: (i) 2, 4, 6, 8, 10, 12 (mean = median = 7); (ii) 1, 2, 3, 4, 5, 45 (median = 3.5, mean = 10)",
            ],
            [
                'name' => '[Board S3] Q29. Check the statement: “The average of any two even numbers is even, and the average of two multiples of 5 is a multiple of 5.” Which part is true and why?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Both are false in general: (2m + 2k)/2 = m + k can be odd (e.g. mean of 2 and 4 is 3), and (5m + 5k)/2 = 5(m+k)/2 need not be a multiple of 5 (e.g. mean of 5 and 10 is 7.5)', true],
                    ['Both are always true for all integers m and k', false],
                    ['First is always true, second is always false', false],
                    ['First is always false, second is always true', false],
                ],
                'solution' => "Step 1: Two even numbers 2m and 2k have average m + k, which is odd whenever m and k have opposite parity (e.g., 2 and 4 give 3).\nStep 2: Two multiples of 5 (5m and 5k) have average 5(m + k)/2, which is not a multiple of 5 when m + k is odd (e.g., 5 and 10 give 7.5).\nAnswer: Both are false in general: (2m + 2k)/2 = m + k can be odd (e.g. mean of 2 and 4 is 3), and (5m + 5k)/2 = 5(m+k)/2 need not be a multiple of 5 (e.g. mean of 5 and 10 is 7.5)",
            ],
            [
                'name' => '[Board S3] Q30. Explain why understanding how data is collected (such as weather stations or multi-year averages) helps interpret a line graph responsibly.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Knowing whether values are multi-year averages, single-year readings, or sample surveys prevents misinterpreting smoothed trends as exact predictions for a single day or place', true],
                    ['Because it lets you change the numbers on the graph', false],
                    ['Because multi-year averages are always larger than maximum values', false],
                    ['It is only needed for pie charts, not line graphs', false],
                ],
                'solution' => "Step 1: Multi-year averages smooth out extreme single-year weather events, and station locations (urban vs. coastal) affect readings.\nStep 2: Understanding the data source ensures accurate, responsible conclusions without overgeneralising.\nAnswer: Knowing whether values are multi-year averages, single-year readings, or sample surveys prevents misinterpreting smoothed trends as exact predictions for a single day or place",
            ],
            [
                'name' => '[Board S3] Q31. What can a 48-box daily activity strip tell us about a person’s routine across weekdays and weekends?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each 30-minute box shows sleep, school/work, meals, study, and leisure blocks, revealing how wake-up times, sleep duration, and free time shift between weekdays and weekends', true],
                    ['It only tells us the person’s weight and height', false],
                    ['It shows annual rainfall across 48 months', false],
                    ['It cannot show sleep duration', false],
                ],
                'solution' => "Step 1: With 48 half-hour boxes covering 24 hours, comparing weekday strips against weekend strips highlights differences in sleep schedules, school/work hours, and leisure time.\nAnswer: Each 30-minute box shows sleep, school/work, meals, study, and leisure blocks, revealing how wake-up times, sleep duration, and free time shift between weekdays and weekends",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. A shop records visiting and purchasing customers across Monday to Sunday: Visiting: Mon 16, Tue 19, Wed 10, Thu 14, Fri 20, Sat 22, Sun 35; Purchasing: Mon 10, Tue 8, Wed 7, Thu 11, Fri 12, Sat 16, Sun 26. Compare the weekly pattern and find the mean visiting and purchasing customers per day.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Both peak on Sunday (35 visiting, 26 purchasing) and dip mid-week (Wed: 10 visiting, 7 purchasing); Mean visiting = 136/7 ≈ 19.43, Mean purchasing = 90/7 ≈ 12.86', true],
                    ['Both peak on Monday and dip on Sunday; Mean visiting = 15, Mean purchasing = 10', false],
                    ['Visiting peaks on Sunday while purchasing peaks on Wednesday; Mean visiting = 25', false],
                    ['Mean visiting = 136/7 ≈ 19.43, Mean purchasing = 100/7 ≈ 14.29', false],
                ],
                'solution' => "Step 1: Plot days (Mon–Sun) on the x-axis and customer counts on the y-axis with two distinct lines (visiting vs. purchasing).\nStep 2: Both series dip to their lowest on Wednesday (10, 7) and climb sharply toward the weekend, peaking on Sunday (35, 26).\nStep 3: Total visiting = 16+19+10+14+20+22+35 = 136 ⇒ Mean = 136/7 ≈ 19.43. Total purchasing = 10+8+7+11+12+16+26 = 90 ⇒ Mean = 90/7 ≈ 12.86.\nAnswer: Both peak on Sunday (35 visiting, 26 purchasing) and dip mid-week (Wed: 10 visiting, 7 purchasing); Mean visiting = 136/7 ≈ 19.43, Mean purchasing = 90/7 ≈ 12.86",
            ],
            [
                'name' => '[Board S3] Q33. Using the “Average Daily Time Spent on Hobbies and Games” graph, answer: (i) daily time for 10-year-olds in urban areas; (ii) age when rural kids average 1.5 hours daily; and (iii) whether all rural kids aged 15 spend at least 1 hour daily.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) ~1.8 hours; (ii) ~13–14 years; (iii) No — the graph shows an average across many children, so individual 15-year-olds may spend less than 1 hour', true],
                    ['(i) ~1.8 hours; (ii) ~13–14 years; (iii) Yes — every single child spends at least 1 hour', false],
                    ['(i) ~0.5 hours; (ii) ~6 years; (iii) Yes — the curve is a minimum bound', false],
                    ['(i) ~3.0 hours; (ii) ~18 years; (iii) No — rural kids spend 0 hours', false],
                ],
                'solution' => "Step 1: Urban 10-year-olds average about 1.8 hours/day.\nStep 2: Rural children average about 1.5 hours/day around age 13–14.\nStep 3: Because a line graph of averages represents the group mean, it does not mean every individual 15-year-old spends at least 1 hour.\nAnswer: (i) ~1.8 hours; (ii) ~13–14 years; (iii) No — the graph shows an average across many children, so individual 15-year-olds may spend less than 1 hour",
            ],
            [
                'name' => '[Board S3] Q34. Explain how to fill a 3 × 3 grid with 9 distinct numbers so that the mean along every row, column, and both diagonals is 10.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Each line of 3 numbers must sum to 3 × 10 = 30 (a magic square with centre 10), e.g., Row 1: (13, 6, 11), Row 2: (8, 10, 12), Row 3: (9, 14, 7)', true],
                    ['Put 10 in all 9 cells so every row and column has mean 10', false],
                    ['Each line of 3 numbers must sum to 10, e.g., (2, 3, 5)', false],
                    ['Put 1 to 9 in order; every row has mean 10', false],
                ],
                'solution' => "Step 1: For a 3-number row, column, or diagonal to have mean 10, its sum must be 3 × 10 = 30.\nStep 2: Take a standard 1–9 magic square (magic sum 15, centre 5) and add 5 to every entry (or double every entry): adding 5 gives 6 to 14 with centre 10 and magic sum 30: [13,6,11 / 8,10,12 / 9,14,7].\nAnswer: Each line of 3 numbers must sum to 3 × 10 = 30 (a magic square with centre 10), e.g., Row 1: (13, 6, 11), Row 2: (8, 10, 12), Row 3: (9, 14, 7)",
            ],
            [
                'name' => '[Board S3] Q35. Sudhakar’s class of 24 students (mean height 150.2 cm) gets 2 new admissions of heights 149 cm and 152 cm. Explain what happens to the class mean and why the median cannot be claimed without knowing the full sorted list.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['New mean = (24×150.2 + 149 + 152) / 26 = 3905.8 / 26 ≈ 150.22 cm (increases slightly since 150.5 > 150.2); median cannot be found without knowing the 12th–14th sorted values', true],
                    ['New mean = 150.5 cm; median is guaranteed to stay unchanged', false],
                    ['New mean decreases to 149.5 cm; median becomes 150.5 cm', false],
                    ['New mean stays 150.2 cm exactly; median is 150.2 cm', false],
                ],
                'solution' => "Step 1: Original sum = 24 × 150.2 = 3604.8 cm. New sum = 3604.8 + 149 + 152 = 3905.8 cm.\nStep 2: New mean = 3905.8 ÷ 26 ≈ 150.22 cm (slightly higher because the average of the two new heights, 150.5 cm, exceeds 150.2 cm).\nStep 3: Because the median depends on the exact middle values in sorted order, we cannot determine it without the full list.\nAnswer: New mean = (24×150.2 + 149 + 152) / 26 = 3905.8 / 26 ≈ 150.22 cm (increases slightly since 150.5 > 150.2); median cannot be found without knowing the 12th–14th sorted values",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Dart Competition Trials:\nA table gives trials taken to hit the bull’s eye: trials 1, 2, 3, 4, 5, 6, 7, 8, 9, 10 have student counts 1, 0, 0, 1, 4, 9, 12, 15, 10, 10.\n(i) Find the total number of students.\n(ii) Identify the minimum and maximum number of trials.\n(iii) Find the mean and median number of trials.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 62 students; (ii) Min = 1, Max = 10; (iii) Mean = 473/62 ≈ 7.63, Median = 8', true],
                    ['(i) 60 students; (ii) Min = 0, Max = 15; (iii) Mean = 7.5, Median = 7', false],
                    ['(i) 62 students; (ii) Min = 1, Max = 10; (iii) Mean = 8.0, Median = 7', false],
                    ['(i) 52 students; (ii) Min = 1, Max = 10; (iii) Mean = 7.63, Median = 9', false],
                ],
                'solution' => "Step 1: Total students = 1+0+0+1+4+9+12+15+10+10 = 62.\nStep 2: Min = 1 trial, Max = 10 trials.\nStep 3: Weighted sum = 1(1)+4(1)+5(4)+6(9)+7(12)+8(15)+9(10)+10(10) = 473 ⇒ Mean = 473/62 ≈ 7.63.\nStep 4: Cumulative frequencies reach 27 at 7 trials and 42 at 8 trials, so the 31st and 32nd values are both 8 ⇒ Median = 8.\nAnswer: (i) 62 students; (ii) Min = 1, Max = 10; (iii) Mean = 473/62 ≈ 7.63, Median = 8",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Lighting Energy Transition:\nLine graphs show household primary lighting energy (electricity vs. kerosene) from 1983 to 2023 in rural and urban areas.\n(i) Describe what happened to electricity share in rural areas from 1983 to 2023.\n(ii) Describe what happened to kerosene share in both rural and urban areas.\n(iii) Explain why a claim like “there were no power cuts in 2023” is not supported by a household primary lighting source chart.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Rose dramatically from low share in 1983 to near 100% by 2023; (ii) Dropped sharply toward near 0% in both; (iii) Chart only shows primary lighting source, not electricity reliability or power cuts', true],
                    ['(i) Fell to 0%; (ii) Rose to 100%; (iii) Chart proves zero power cuts occurred', false],
                    ['(i) Stayed constant at 50%; (ii) Stayed constant at 50%; (iii) Chart measures voltage', false],
                    ['(i) Rose only in urban areas; (ii) Increased in rural areas; (iii) Power cuts are plotted on the x-axis', false],
                ],
                'solution' => "Step 1: Rural electricity share climbed from under 20% in 1983 to nearly 100% by 2023.\nStep 2: Kerosene declined steeply to near zero in both rural and urban areas.\nStep 3: Having electricity as the primary source of lighting does not measure grid uptime or power-cut frequency.\nAnswer: (i) Rose dramatically from low share in 1983 to near 100% by 2023; (ii) Dropped sharply toward near 0% in both; (iii) Chart only shows primary lighting source, not electricity reliability or power cuts",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Regional Food Preferences:\nAn infographic maps state-level preferences between wheat (negative values down to −100) and rice (positive values up to +100).\n(i) Name the top states strongly favouring rice and the top states strongly favouring wheat from the map.\n(ii) Identify states near 0 where preference is more balanced.\n(iii) What geographic pattern appears across the map?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Rice: Manipur/Kerala/Tamil Nadu/Odisha (+90 to +100); Wheat: Rajasthan (−93)/Punjab/Haryana; (ii) Maharashtra/Jharkhand/Bihar/UP-border areas; (iii) North-west prefers wheat while east & south prefer rice', true],
                    ['(i) Wheat: Kerala (+100); Rice: Rajasthan (−93); (ii) Punjab; (iii) South prefers wheat and north prefers rice', false],
                    ['(i) All states equal 0; (ii) None; (iii) No geographic pattern exists', false],
                    ['(i) Rice: Rajasthan; Wheat: Tamil Nadu; (ii) Manipur; (iii) Coastal states prefer only wheat', false],
                ],
                'solution' => "Step 1: Eastern and southern states (e.g., Manipur, Tamil Nadu, Kerala, Odisha) score near +100 (rice), while northwestern states (e.g., Rajasthan at −93, Punjab, Haryana) strongly favour wheat.\nStep 2: Central/transitional states show values closer to 0 (balanced consumption).\nStep 3: Geographic pattern: wheat dominates the northwest and rice dominates the south and east.\nAnswer: (i) Rice: Manipur/Kerala/Tamil Nadu/Odisha (+90 to +100); Wheat: Rajasthan (−93)/Punjab/Haryana; (ii) Maharashtra/Jharkhand/Bihar/UP-border areas; (iii) North-west prefers wheat while east & south prefer rice",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Tales by Dots and Lines, Board Set-3',
            $questionsData
        );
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
                [
                    'name' => $examName,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'type' => 1,
                    'duration' => 180,
                    'status' => 1,
                    'created_by' => $admin->id,
                    'total_mark' => 80,
                ]
            );

            $questionSync = [];

            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    [
                        'name' => $qData['name'],
                        'standard_id' => $standard->id,
                        'subject_id' => $subject->id,
                        'chapter_id' => $chapter->id,
                    ],
                    [
                        'description' => $qData['description'],
                        'type' => 1,
                        'marks' => $qData['marks'],
                        'status' => 1,
                        'created_by' => $admin->id,
                        'solution' => $qData['solution'],
                    ]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create([
                        'question_id' => $question->id,
                        'name' => $optText,
                        'is_correct' => $isCorrect ? 1 : 0,
                        'status' => 1,
                    ]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
