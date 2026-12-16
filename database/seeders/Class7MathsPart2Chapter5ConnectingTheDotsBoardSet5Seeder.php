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

class Class7MathsPart2Chapter5ConnectingTheDotsBoardSet5Seeder extends Seeder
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
            ['name' => 'Class 7', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part II - Chapter 5: Connecting the Dots…', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S5] Q1. Which of the following questions requires collecting data with variability?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['How many hours per week do Class 7 students spend reading?', true],
                    ['How many days are there in a leap year?', false],
                    ['What is the square of 12?', false],
                    ['Who wrote the Ganita Prakash textbook?', false],
                ],
                'solution' => "Step 1: Different students spend different numbers of hours reading, so collecting data yields varying answers.\nStep 2: Hence it is a statistical question.\nAnswer: How many hours per week do Class 7 students spend reading?",
            ],
            [
                'name' => '[Board S5] Q2. If the mean of 7 numbers is 15, what is their total sum?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['105', true],
                    ['90', false],
                    ['112', false],
                    ['22', false],
                ],
                'solution' => "Step 1: Sum = Mean × Count = 15 × 7 = 105.\nAnswer: 105",
            ],
            [
                'name' => '[Board S5] Q3. Find the median of: 9, 3, 14, 7, 11, 5, 17, 13.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['9', false],
                    ['11', false],
                    ['9.88', false],
                ],
                'solution' => "Step 1: Sort ascending: 3, 5, 7, 9, 11, 13, 14, 17.\nStep 2: For 8 values, take the mean of the 4th and 5th values: (9 + 11) ÷ 2 = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S5] Q4. What is the range of the data set: 55, 67, 18, 35?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['49', true],
                    ['32', false],
                    ['43.75', false],
                    ['50', false],
                ],
                'solution' => "Step 1: Maximum = 67, Minimum = 18.\nStep 2: Range = 67 − 18 = 49.\nAnswer: 49",
            ],
            [
                'name' => '[Board S5] Q5. If each value in a data set is multiplied by 2, what happens to the mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The mean is multiplied by 2.', true],
                    ['The mean stays the same.', false],
                    ['The mean increases by 2.', false],
                    ['The mean is halved.', false],
                ],
                'solution' => "Step 1: Multiplying every value by 2 doubles the total sum.\nStep 2: Dividing the doubled sum by the same count doubles the mean.\nAnswer: The mean is multiplied by 2.",
            ],
            [
                'name' => '[Board S5] Q6. Which ancient Indian mathematician wrote samamiti in 1545 CE, following Bhāskarācārya?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Gaṇeṣa', true],
                    ['Brahmagupta', false],
                    ['Mahāvīrācārya', false],
                    ['Śrīpati', false],
                ],
                'solution' => "Step 1: Both Bhāskarācārya (1150 CE) and Gaṇeṣa (1545 CE) used 'samamiti'.\nAnswer: Gaṇeṣa",
            ],
            [
                'name' => '[Board S5] Q7. A data set has values 4, 4, 4, 4, 24. What is its median?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['8', false],
                    ['14', false],
                    ['20', false],
                ],
                'solution' => "Step 1: The 5 values are already sorted: 4, 4, 4, 4, 24.\nStep 2: The middle (3rd) value is 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S5] Q8. On a bar graph with scale 1 unit = 10,000 EVs, how many units tall is a bar representing 75,000 EVs?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7.5 units', true],
                    ['75 units', false],
                    ['6.5 units', false],
                    ['8 units', false],
                ],
                'solution' => "Step 1: Height in units = 75,000 ÷ 10,000 = 7.5 units.\nAnswer: 7.5 units",
            ],
            [
                'name' => '[Board S5] Q9. A spine-tailed swift flies at 170 kph and a humpback whale swims at 26 kph. What is the difference in their speeds?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['144 kph', true],
                    ['196 kph', false],
                    ['154 kph', false],
                    ['134 kph', false],
                ],
                'solution' => "Step 1: Difference = 170 − 26 = 144 kph.\nAnswer: 144 kph",
            ],
            [
                'name' => '[Board S5] Q10. If the minimum of a data set is 12 and the range is 38, what is the maximum value?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50', true],
                    ['26', false],
                    ['38', false],
                    ['48', false],
                ],
                'solution' => "Step 1: Range = Maximum − Minimum -> Maximum = Minimum + Range = 12 + 38 = 50.\nAnswer: 50",
            ],
            [
                'name' => '[Board S5] Q11. In a cricket match, Team A scored 120 runs in 15 overs. What is Team A’s mean runs per over?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 runs/over', true],
                    ['6 runs/over', false],
                    ['10 runs/over', false],
                    ['7.5 runs/over', false],
                ],
                'solution' => "Step 1: Mean runs per over = 120 ÷ 15 = 8 runs/over.\nAnswer: 8 runs/over",
            ],
            [
                'name' => '[Board S5] Q12. Which city has 367 skyscrapers: Hong Kong, Shenzhen, Dubai, or Mumbai?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Shenzhen', true],
                    ['Hong Kong', false],
                    ['Dubai', false],
                    ['Mumbai', false],
                ],
                'solution' => "Step 1: The skyscraper counts are Hong Kong (553), Shenzhen (367), Dubai (251), Mumbai (86).\nAnswer: Shenzhen",
            ],
            [
                'name' => '[Board S5] Q13. In City 1 (Helsinki), daylight is ~18 hours in June and ~6 hours in December. In which month would you expect daylight to be closest to 12 hours?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['March (or September)', true],
                    ['June', false],
                    ['December', false],
                    ['January', false],
                ],
                'solution' => "Step 1: Between the June peak (~18 hrs) and December trough (~6 hrs), daylight passes through ~12 hours at the March and September equinoxes.\nAnswer: March (or September)",
            ],
            [
                'name' => '[Board S5] Q14. A student has marks 15, 18, 20, 22, 25. If 25 is changed to 40, by how much does the mean increase?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['15', false],
                    ['5', false],
                    ['2', false],
                ],
                'solution' => "Step 1: Increase in total sum = 40 − 25 = 15.\nStep 2: Increase in mean = 15 ÷ 5 = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S5] Q15. What is the mean of 10, 20, 30, 40, — (where — means missing)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25', true],
                    ['20', false],
                    ['30', false],
                    ['100', false],
                ],
                'solution' => "Step 1: Exclude '—' (missing value), so there are 4 observations: 10, 20, 30, 40.\nStep 2: Sum = 100 -> Mean = 100 ÷ 4 = 25.\nAnswer: 25",
            ],
            [
                'name' => '[Board S5] Q16. A bag has 5 groups of marbles with counts 8, 12, 10, 14, 6. If they are redistributed equally, how many marbles are in each group?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['12', false],
                    ['8', false],
                    ['11', false],
                ],
                'solution' => "Step 1: Total marbles = 8 + 12 + 10 + 14 + 6 = 50.\nStep 2: Equal share = 50 ÷ 5 = 10 marbles.\nAnswer: 10",
            ],
            [
                'name' => '[Board S5] Q17. What is the median of 100, 200, 300, 400, 500, 600?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['350', true],
                    ['300', false],
                    ['400', false],
                    ['325', false],
                ],
                'solution' => "Step 1: For 6 sorted values, take the mean of the 3rd and 4th values: (300 + 400) ÷ 2 = 350.\nAnswer: 350",
            ],
            [
                'name' => '[Board S5] Q18. Why does a single number like the mean not tell the full story of a data set?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because two data sets can have the same mean but very different spreads (ranges) or outliers.', true],
                    ['Because the mean is always equal to the minimum.', false],
                    ['Because the mean is only used for odd counts.', false],
                    ['Because the mean is always larger than the maximum.', false],
                ],
                'solution' => "Step 1: Knowing only the mean hides how spread out the values are (range) and whether extreme outliers exist.\nAnswer: Because two data sets can have the same mean but very different spreads (ranges) or outliers.",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): The median of a data set is always one of the numbers in the data set when the number of observations is odd. Reason (R): For an odd number of observations, the median is the single middle observation after sorting.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: When n is odd, there is a unique middle observation at position (n+1)/2, which is an actual element of the data set.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): Knowing that one Class 7 section has a mean height of 145 cm allows us to calculate the exact mean height of another Class 7 section. Reason (R): Every section of the same grade must have the same mean height.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are false.', true],
                    ['Both A and R are true and R is the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Different sections have different students with different heights, so neither A nor R is true.\nAnswer: Both A and R are false.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Find the mean of the first 5 even natural numbers (2, 4, 6, 8, 10) and verify that it equals the median.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Mean = 6, Median = 6 (both equal).', true],
                    ['Mean = 5, Median = 6.', false],
                    ['Mean = 6, Median = 8.', false],
                    ['Mean = 7, Median = 6.', false],
                ],
                'solution' => "Step 1: Sum = 2 + 4 + 6 + 8 + 10 = 30 -> Mean = 30 ÷ 5 = 6.\nStep 2: The 3rd (middle) value is 6, so Median = 6.\nStep 3: Both equal 6.\nAnswer: Mean = 6, Median = 6 (both equal).",
            ],
            [
                'name' => '[Board S5] Q22. A batsman scored 45, 12, 0, 78, —, 35 in a 6-match series. Find his mean score per innings batted.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['34 runs', true],
                    ['28.33 runs', false],
                    ['42.5 runs', false],
                    ['35 runs', false],
                ],
                'solution' => "Step 1: Include 0 and exclude '—', so 5 innings batted: 45, 12, 0, 78, 35.\nStep 2: Sum = 170 -> Mean = 170 ÷ 5 = 34 runs.\nAnswer: 34 runs",
            ],
            [
                'name' => '[Board S5] Q23. The mean of 4 numbers is 30. When a 5th number is added, the mean remains 30. What is the 5th number?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['30', true],
                    ['0', false],
                    ['150', false],
                    ['120', false],
                ],
                'solution' => "Step 1: Sum of 4 numbers = 4 × 30 = 120.\nStep 2: Sum of 5 numbers = 5 × 30 = 150.\nStep 3: 5th number = 150 − 120 = 30.\nAnswer: 30",
            ],
            [
                'name' => '[Board S5] Q24. What is the ratio (approx) of the mean weight of a sumo wrestler (240.38 kg) to a ballet dancer (42.42 kg)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['About 5.7 : 1', true],
                    ['About 3.5 : 1', false],
                    ['About 8.2 : 1', false],
                    ['About 2.5 : 1', false],
                ],
                'solution' => "Step 1: Divide 240.38 by 42.42: 240.38 ÷ 42.42 ≈ 5.67 ≈ 5.7.\nAnswer: About 5.7 : 1",
            ],
            [
                'name' => '[Board S5] Q25. Write one statistical question you could ask your classmates about their travel to school.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['How many minutes does each student in our class take to travel to school?', true],
                    ['What is the name of our school?', false],
                    ['How many wheels does a bicycle have?', false],
                    ['What time does the school bell ring?', false],
                ],
                'solution' => "Step 1: Travel time varies from student to student, so collecting these times gives a data set with variability.\nAnswer: How many minutes does each student in our class take to travel to school?",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Find the mean, median, and range of the following daily rainfall (in mm) over 8 days: 0, 12, 5, 0, 18, 24, 9, 4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mean = 9 mm, Median = 7 mm, Range = 24 mm.', true],
                    ['Mean = 9 mm, Median = 9 mm, Range = 24 mm.', false],
                    ['Mean = 12 mm, Median = 7 mm, Range = 18 mm.', false],
                    ['Mean = 8 mm, Median = 6.5 mm, Range = 24 mm.', false],
                ],
                'solution' => "Step 1: Sort ascending: 0, 0, 4, 5, 9, 12, 18, 24.\nStep 2: Sum = 72 -> Mean = 72 ÷ 8 = 9 mm.\nStep 3: Median = (5 + 9) ÷ 2 = 7 mm.\nStep 4: Range = 24 − 0 = 24 mm.\nAnswer: Mean = 9 mm, Median = 7 mm, Range = 24 mm.",
            ],
            [
                'name' => '[Board S5] Q27. In a class, 10 boys had a mean pocket count of 4.4 and 13 girls had a mean pocket count of 3.31. Explain why the combined mean is NOT simply (4.4 + 3.31) ÷ 2 = 3.855.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because the two groups have different sizes (10 boys and 13 girls), so the combined mean must be total pockets ÷ 23 ≈ 3.78.', true],
                    ['Because boys and girls cannot be combined.', false],
                    ['Because the median must be used instead.', false],
                    ['Because 4.4 + 3.31 is actually 7.81.', false],
                ],
                'solution' => "Step 1: Averaging two group means works only if both groups have the exact same number of members.\nStep 2: Here there are 10 boys (44 pockets) and 13 girls (43 pockets).\nStep 3: Combined mean = (44 + 43) ÷ (10 + 13) = 87 ÷ 23 ≈ 3.78, not 3.855.\nAnswer: Because the two groups have different sizes (10 and 13), so combined mean = total pockets ÷ 23 ≈ 3.78.",
            ],
            [
                'name' => '[Board S5] Q28. Aditi’s Sudoku times in Week 1 had mean 360 s (9 games) and in Week 2 had mean 278.75 s (8 games). Find her combined mean time across all 17 games.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['321.76 seconds (approx)', true],
                    ['319.38 seconds', false],
                    ['310.00 seconds', false],
                    ['325.50 seconds', false],
                ],
                'solution' => "Step 1: Week 1 total = 9 × 360 = 3240 seconds.\nStep 2: Week 2 total = 8 × 278.75 = 2230 seconds.\nStep 3: Combined total = 3240 + 2230 = 5470 seconds across 17 games.\nStep 4: Combined mean = 5470 ÷ 17 ≈ 321.76 seconds.\nAnswer: 321.76 seconds (approx)",
            ],
            [
                'name' => '[Board S5] Q29. A data set of 7 sorted numbers is 8, 12, 15, x, 24, 28, 32. If the mean is 20, find x and then find the median.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['x = 21, Median = 21.', true],
                    ['x = 20, Median = 20.', false],
                    ['x = 19, Median = 19.', false],
                    ['x = 22, Median = 22.', false],
                ],
                'solution' => "Step 1: Sum of 7 numbers = 7 × 20 = 140.\nStep 2: Known sum = 8 + 12 + 15 + 24 + 28 + 32 = 119.\nStep 3: x = 140 − 119 = 21.\nStep 4: Since the data is sorted and x = 21 is the 4th value, Median = 21.\nAnswer: x = 21, Median = 21.",
            ],
            [
                'name' => '[Board S5] Q30. On a cricket over graph (1 unit = 5 runs), Team Red scored 2 runs in over 4 (lowest) and 20 runs in over 10 (highest). If Team Blue’s highest over was 25 runs and lowest was 5 runs, compare the ranges of runs per over for both teams.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Red’s range = 18 runs (20 − 2); Blue’s range = 20 runs (25 − 5); Blue had a slightly larger spread.', true],
                    ['Red’s range = 20 runs; Blue’s range = 18 runs.', false],
                    ['Both teams had the same range of 20 runs.', false],
                    ['Red’s range = 22 runs; Blue’s range = 30 runs.', false],
                ],
                'solution' => "Step 1: Red's range = 20 − 2 = 18 runs.\nStep 2: Blue's range = 25 − 5 = 20 runs.\nStep 3: Blue's runs per over varied slightly more (20 > 18).\nAnswer: Red’s range = 18 runs; Blue’s range = 20 runs; Blue had a slightly larger spread.",
            ],
            [
                'name' => '[Board S5] Q31. In the skyscraper table (Hong Kong 553, Shenzhen 367, Dubai 251, Mumbai 86), if a 5th city with 143 skyscrapers is added, find the new mean and new median.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['New mean = 280, New median = 251.', true],
                    ['New mean = 314.25, New median = 309.', false],
                    ['New mean = 280, New median = 367.', false],
                    ['New mean = 290, New median = 251.', false],
                ],
                'solution' => "Step 1: New total = 553 + 367 + 251 + 86 + 143 = 1400.\nStep 2: New mean = 1400 ÷ 5 = 280.\nStep 3: Sort all 5: 86, 143, 251, 367, 553 -> New median (3rd value) = 251.\nAnswer: New mean = 280, New median = 251.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. A group of 9 students scored 42, 48, 50, 52, 54, 56, 58, 60, 120 in a scholarship test (out of 120). Calculate the mean, median, and range, and explain why the median is a better representative value here.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Mean = 60, Median = 54, Range = 78; Median (54) is better because 8 of 9 students scored 60 or below, and 120 is an extreme outlier pulling the mean up.', true],
                    ['Mean = 54, Median = 60, Range = 78; Mean is better.', false],
                    ['Mean = 60, Median = 52, Range = 78; Mean is better.', false],
                    ['Mean = 58, Median = 54, Range = 60; Median is better.', false],
                ],
                'solution' => "Step 1: Sum = 42+48+50+52+54+56+58+60+120 = 540 -> Mean = 540 ÷ 9 = 60.\nStep 2: Since 9 values are sorted, the 5th value is the median = 54.\nStep 3: Range = 120 − 42 = 78.\nStep 4: The outlier 120 pulls the mean up to 60 (higher than 7 of the 9 scores, equal to the 8th), so the median (54) represents the typical student better.\nAnswer: Mean = 60, Median = 54, Range = 78; Median is better.",
            ],
            [
                'name' => '[Board S5] Q33. A school’s enrolment for 6 years was 1555, 1670, 1750, 2013, 2040, 2126 (mean 1859). If Year 7 enrolment is 2256, find the new mean, new median, and new range.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['New mean = 1915.71, New median = 2013, New range = 701.', true],
                    ['New mean = 1859, New median = 1881.5, New range = 571.', false],
                    ['New mean = 1915.71, New median = 1750, New range = 701.', false],
                    ['New mean = 1920.00, New median = 2013, New range = 601.', false],
                ],
                'solution' => "Step 1: Previous sum = 11154. New sum = 11154 + 2256 = 13410.\nStep 2: New mean = 13410 ÷ 7 ≈ 1915.71.\nStep 3: Sorted 7 values: 1555, 1670, 1750, 2013, 2040, 2126, 2256 -> New median (4th) = 2013.\nStep 4: New range = 2256 − 1555 = 701.\nAnswer: New mean = 1915.71, New median = 2013, New range = 701.",
            ],
            [
                'name' => '[Board S5] Q34. Two teams A and B each played 5 matches. Team A’s scores were 30, 32, 34, 36, 38 and Team B’s scores were 10, 20, 34, 46, 60. Find the mean, median, and range of both teams and explain which team is more reliable.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Both have Mean = 34 and Median = 34; Team A has Range = 8 while Team B has Range = 50, so Team A is much more reliable.', true],
                    ['Team A has Mean = 34, Team B has Mean = 36; Team B is more reliable.', false],
                    ['Both have Range = 8; both are equally reliable.', false],
                    ['Team B is more reliable because its maximum score is 60.', false],
                ],
                'solution' => "Step 1: Team A: Sum = 170 -> Mean = 34, Median (3rd) = 34, Range = 38 − 30 = 8.\nStep 2: Team B: Sum = 170 -> Mean = 34, Median (3rd) = 34, Range = 60 − 10 = 50.\nStep 3: Although both teams have the same mean and median, Team A's scores stay tightly clustered (range 8 vs 50), making Team A far more reliable.\nAnswer: Both have Mean = 34 and Median = 34; Team A has Range = 8 vs 50, so Team A is more reliable.",
            ],
            [
                'name' => '[Board S5] Q35. Using the EV registrations table — Assam (2022: 40k, 2023: 60k), West Bengal (2022: 11k, 2023: 25k, 2024: 43k), Gujarat (2022: 69k, 2023: 89k, 2024: 78k), Delhi (2022: 62k, 2023: 74k, 2024: 81k) — find: (a) Total EVs across all 4 states in 2022, (b) Total EVs across all 4 states in 2023, (c) Increase from 2022 to 2023.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1,82,000 in 2022; (b) 2,48,000 in 2023; (c) Increase of 66,000 EVs.', true],
                    ['(a) 1,62,000 in 2022; (b) 2,48,000 in 2023; (c) Increase of 86,000 EVs.', false],
                    ['(a) 1,82,000 in 2022; (b) 2,38,000 in 2023; (c) Increase of 56,000 EVs.', false],
                    ['(a) 1,92,000 in 2022; (b) 2,58,000 in 2023; (c) Increase of 66,000 EVs.', false],
                ],
                'solution' => "Step 1: (a) 2022 total = 40,000 + 11,000 + 69,000 + 62,000 = 1,82,000.\nStep 2: (b) 2023 total = 60,000 + 25,000 + 89,000 + 74,000 = 2,48,000.\nStep 3: (c) Increase = 2,48,000 − 1,82,000 = 66,000 EVs.\nAnswer: (a) 1,82,000; (b) 2,48,000; (c) Increase of 66,000 EVs.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S5] Q36. Case Study (Shreyas vs Parag Guava Picking): Shreyas’s group (5 friends) picked 3, 8, 10, 5, 4 guavas and Parag’s group (6 friends) picked 5, 4, 6, 3, 4, 8 guavas. Find each group’s median and compare it with their means (6 and 5).',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Shreyas’s group: Mean = 6, Median = 5; Parag’s group: Mean = 5, Median = 4.5.', true],
                    ['Shreyas’s group: Mean = 5, Median = 6; Parag’s group: Mean = 4.5, Median = 5.', false],
                    ['Both groups have Median = 5.', false],
                    ['Shreyas’s group: Mean = 6, Median = 8; Parag’s group: Mean = 5, Median = 4.', false],
                ],
                'solution' => "Step 1: Shreyas's group sorted: 3, 4, 5, 8, 10 -> Mean = 30 ÷ 5 = 6; Median (3rd) = 5.\nStep 2: Parag's group sorted: 3, 4, 4, 5, 6, 8 -> Mean = 30 ÷ 6 = 5; Median = (4 + 5) ÷ 2 = 4.5.\nAnswer: Shreyas’s group: Mean = 6, Median = 5; Parag’s group: Mean = 5, Median = 4.5.",
            ],
            [
                'name' => '[Board S5] Q37. Case Study (Date-Palm Harvest): 29 date-palms had a total yield of 1620 kg (mean 55.86 kg, median 56 kg). If the minimum yield was 32 kg and maximum yield was 84 kg, find the range and check whether both mean and median lie between the minimum and maximum.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Range = 52 kg; Yes, 32 < 55.86 < 56 < 84, so both lie between min and max.', true],
                    ['Range = 42 kg; No, median is outside the range.', false],
                    ['Range = 52 kg; No, mean is greater than 84.', false],
                    ['Range = 56 kg; Yes, both equal 56.', false],
                ],
                'solution' => "Step 1: Range = Maximum − Minimum = 84 − 32 = 52 kg.\nStep 2: Check inequality: 32 < 55.86 < 56 < 84.\nStep 3: Both the mean and median always lie within [min, max].\nAnswer: Range = 52 kg; Yes, both lie between min and max.",
            ],
            [
                'name' => '[Board S5] Q38. Case Study (Number Lock Deduction): Using the 5 clues — 265 (1 correct, right place), 271 (1 correct, wrong place), 542 (2 correct, wrong places), 036 (none correct), 064 (1 correct, wrong place) — identify which single clue eliminates 3 digits at once and state the final 3-digit code.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Clue 036 eliminates 0, 3, and 6 at once; the final 3-digit code is 415.', true],
                    ['Clue 265 eliminates 2, 6, and 5 at once; the final code is 415.', false],
                    ['Clue 036 eliminates 0, 3, and 6 at once; the final code is 514.', false],
                    ['Clue 542 eliminates 5, 4, and 2 at once; the final code is 176.', false],
                ],
                'solution' => "Step 1: Clue 036 states 'none of the digits are correct', immediately eliminating 0, 3, and 6.\nStep 2: Following the remaining clues, 2 is eliminated by comparing 265 and 271, 5 is placed 3rd, 4 is placed 1st, and 1 is placed 2nd.\nStep 3: The final 3-digit code is 415.\nAnswer: Clue 036 eliminates 0, 3, and 6 at once; the final 3-digit code is 415.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Connecting the Dots…, Board Set-5',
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
