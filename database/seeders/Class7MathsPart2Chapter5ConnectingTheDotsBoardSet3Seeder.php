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

class Class7MathsPart2Chapter5ConnectingTheDotsBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Which term did Mahāvīrācārya (850 CE) use for the arithmetic mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['samīkaraṇa', true],
                    ['samarajju', false],
                    ['sāmya', false],
                    ['samamiti', false],
                ],
                'solution' => "Step 1: Mahāvīrācārya (850 CE) used the term 'samīkaraṇa'.\nStep 2: Brahmagupta used 'samarajju', Śrīpati used 'sāmya', and Bhāskarācārya used 'samamiti'.\nAnswer: samīkaraṇa",
            ],
            [
                'name' => '[Board S3] Q2. If the mean of 4, 8, x, 12, and 16 is 10, what is the value of x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['12', false],
                    ['8', false],
                    ['14', false],
                ],
                'solution' => "Step 1: Total sum of 5 numbers = Mean × 5 = 10 × 5 = 50.\nStep 2: Known sum = 4 + 8 + 12 + 16 = 40.\nStep 3: x = 50 − 40 = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S3] Q3. What is the median of the first 9 prime numbers: 2, 3, 5, 7, 11, 13, 17, 19, 23?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11', true],
                    ['13', false],
                    ['7', false],
                    ['10', false],
                ],
                'solution' => "Step 1: There are 9 prime numbers in ascending order.\nStep 2: Middle position = (9 + 1) ÷ 2 = 5th position.\nStep 3: The 5th prime number is 11.\nAnswer: 11",
            ],
            [
                'name' => '[Board S3] Q4. What is the range of the data: 24, 25, 26, 28, 30, 35, 39, 43, 44, 49, 56, 59?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35', true],
                    ['37', false],
                    ['38.17', false],
                    ['34', false],
                ],
                'solution' => "Step 1: Maximum value = 59, Minimum value = 24.\nStep 2: Range = 59 − 24 = 35.\nAnswer: 35",
            ],
            [
                'name' => '[Board S3] Q5. Which of the following is a statistical question?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['What fraction of your class likes walking in the hills?', true],
                    ['How tall is Mount Everest?', false],
                    ['What is 15 × 12?', false],
                    ['In which year did India get independence?', false],
                ],
                'solution' => "Step 1: Asking each student in the class whether they like walking in the hills yields varying responses that can be summarized as a fraction.\nStep 2: The other questions have fixed factual answers.\nAnswer: What fraction of your class likes walking in the hills?",
            ],
            [
                'name' => '[Board S3] Q6. A cricketer scored 0, 0, 0, 45, 55 in 5 innings. What is his mean score?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20', true],
                    ['50', false],
                    ['25', false],
                    ['0', false],
                ],
                'solution' => "Step 1: Sum of all 5 innings = 0 + 0 + 0 + 45 + 55 = 100.\nStep 2: Divide by all 5 innings (including the three 0s): 100 ÷ 5 = 20.\nAnswer: 20",
            ],
            [
                'name' => '[Board S3] Q7. In the data set 0, 0, 0, 45, 55, what is the median score?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['20', false],
                    ['45', false],
                    ['50', false],
                ],
                'solution' => "Step 1: The 5 values in ascending order are 0, 0, 0, 45, 55.\nStep 2: The middle (3rd) value is 0.\nAnswer: 0",
            ],
            [
                'name' => '[Board S3] Q8. What is the median of the even-count data set: 14, 18, 22, 26, 30, 34?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24', true],
                    ['22', false],
                    ['26', false],
                    ['20', false],
                ],
                'solution' => "Step 1: There are 6 sorted values.\nStep 2: The two middle values (3rd and 4th) are 22 and 26.\nStep 3: Median = (22 + 26) ÷ 2 = 48 ÷ 2 = 24.\nAnswer: 24",
            ],
            [
                'name' => '[Board S3] Q9. On a bar graph with scale 1 unit = 5 runs, how many units tall is a bar representing 35 runs?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 units', true],
                    ['5 units', false],
                    ['35 units', false],
                    ['6 units', false],
                ],
                'solution' => "Step 1: Height in units = Value ÷ Scale = 35 ÷ 5 = 7 units.\nAnswer: 7 units",
            ],
            [
                'name' => '[Board S3] Q10. A cheetah runs at 103 kph and an Australian tiger beetle runs at 8 kph. Approximately how many times faster is the cheetah than the beetle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['About 13 times', true],
                    ['About 5 times', false],
                    ['About 20 times', false],
                    ['About 8 times', false],
                ],
                'solution' => "Step 1: 103 ÷ 8 = 12.875 ≈ 13 times.\nAnswer: About 13 times",
            ],
            [
                'name' => '[Board S3] Q11. If all 6 values in a data set are equal to 15, what are its mean, median, and range?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Mean = 15, Median = 15, Range = 0', true],
                    ['Mean = 15, Median = 0, Range = 15', false],
                    ['Mean = 90, Median = 15, Range = 0', false],
                    ['Mean = 15, Median = 15, Range = 15', false],
                ],
                'solution' => "Step 1: Mean = (15 × 6) ÷ 6 = 15.\nStep 2: Median = (15 + 15) ÷ 2 = 15.\nStep 3: Range = 15 − 15 = 0.\nAnswer: Mean = 15, Median = 15, Range = 0",
            ],
            [
                'name' => '[Board S3] Q12. Which measure is best to represent a data set that has one extremely high outlier, such as 0, 2, 3, 4, 5, 6, 100?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Median (4)', true],
                    ['Mean (17.14)', false],
                    ['Range (100)', false],
                    ['Maximum (100)', false],
                ],
                'solution' => "Step 1: The outlier 100 pulls the mean up to 17.14, which is larger than 6 of the 7 values.\nStep 2: The median (4) represents the typical middle value accurately.\nAnswer: Median (4)",
            ],
            [
                'name' => '[Board S3] Q13. In a city in the Southern Hemisphere, when is the daylight duration shortest?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['June', true],
                    ['December', false],
                    ['March', false],
                    ['January', false],
                ],
                'solution' => "Step 1: In the Southern Hemisphere, June is winter, so daylight hours are at their minimum in June.\nAnswer: June",
            ],
            [
                'name' => '[Board S3] Q14. What is the sum of the first 5 multiples of 4, and what is their mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Sum = 60, Mean = 12', true],
                    ['Sum = 40, Mean = 8', false],
                    ['Sum = 60, Mean = 15', false],
                    ['Sum = 50, Mean = 10', false],
                ],
                'solution' => "Step 1: First 5 multiples of 4 are 4, 8, 12, 16, 20.\nStep 2: Sum = 4 + 8 + 12 + 16 + 20 = 60.\nStep 3: Mean = 60 ÷ 5 = 12.\nAnswer: Sum = 60, Mean = 12",
            ],
            [
                'name' => '[Board S3] Q15. If each observation in a data set is increased by 3, what happens to the mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The mean increases by 3.', true],
                    ['The mean stays the same.', false],
                    ['The mean multiplies by 3.', false],
                    ['The mean decreases by 3.', false],
                ],
                'solution' => "Step 1: If every value increases by 3, the total sum of n values increases by 3n.\nStep 2: New mean = (Old sum + 3n) ÷ n = Old mean + 3.\nAnswer: The mean increases by 3.",
            ],
            [
                'name' => '[Board S3] Q16. If each observation in a data set is increased by 3, what happens to the range?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The range stays the same.', true],
                    ['The range increases by 3.', false],
                    ['The range increases by 6.', false],
                    ['The range multiplies by 3.', false],
                ],
                'solution' => "Step 1: New max = Old max + 3, New min = Old min + 3.\nStep 2: New range = (Old max + 3) − (Old min + 3) = Old max − Old min = Old range.\nAnswer: The range stays the same.",
            ],
            [
                'name' => '[Board S3] Q17. In the 3-digit lock puzzle where the code is 415, why does clue 064 ('."'1 correct digit, wrong place'".') confirm that 4 is not in the units place?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because 0 and 6 are eliminated by clue 036, leaving 4 as the correct digit in the wrong (units) place.', true],
                    ['Because 0 is in the hundreds place.', false],
                    ['Because 6 is in the tens place.', false],
                    ['Because 4 is greater than 3.', false],
                ],
                'solution' => "Step 1: Clue 036 eliminates 0, 3, and 6.\nStep 2: In 064, 0 and 6 cannot be in the code, so 4 must be the 1 correct digit.\nStep 3: Since the clue says 'wrong place' and 4 is in the units place of 064, 4 cannot be in the units place of the code.\nAnswer: Because 0 and 6 are eliminated by clue 036, leaving 4 as the correct digit in the wrong (units) place.",
            ],
            [
                'name' => '[Board S3] Q18. A data set has a minimum of 17 and a maximum of 60. What is its range?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['43', true],
                    ['77', false],
                    ['38.5', false],
                    ['40', false],
                ],
                'solution' => "Step 1: Range = Maximum − Minimum = 60 − 17 = 43.\nAnswer: 43",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): Increasing every number in a data set by 5 increases both the mean and the median by 5. Reason (R): Shifting every value by +5 shifts the equal-share centre and the middle value by +5.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Adding 5 to every observation increases both the mean and the median by 5.\nStep 2: Reason (R) is true and correctly explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): Two different data sets can have the exact same mean and median, yet different spreads. Reason (R): Mean and median measure the centre of data, while range measures how spread out the values are.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Assertion (A) is true (for example, Nikhil and Sunil had the same mean and median but ranges 3 and 5).\nStep 2: Reason (R) is true and explains why central measures do not capture spread.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. The mean of 6 numbers is 25. If one number is excluded, the mean of the remaining 5 numbers becomes 22. Find the excluded number.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['40', true],
                    ['35', false],
                    ['25', false],
                    ['30', false],
                ],
                'solution' => "Step 1: Sum of 6 numbers = 6 × 25 = 150.\nStep 2: Sum of remaining 5 numbers = 5 × 22 = 110.\nStep 3: Excluded number = 150 − 110 = 40.\nAnswer: 40",
            ],
            [
                'name' => '[Board S3] Q22. Find the median of the following marks out of 25: 18, 12, 24, 15, 20, 12, 22, 19.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['18.5', true],
                    ['18', false],
                    ['19', false],
                    ['17.75', false],
                ],
                'solution' => "Step 1: Sort ascending: 12, 12, 15, 18, 19, 20, 22, 24.\nStep 2: Since n = 8, take the mean of the 4th and 5th values: 18 and 19.\nStep 3: Median = (18 + 19) ÷ 2 = 18.5.\nAnswer: 18.5",
            ],
            [
                'name' => '[Board S3] Q23. Which ancient Indian scholar used sāmya (1039 CE) for the mean, and what does the idea of mean represent in everyday sharing?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Śrīpati used sāmya; the mean represents equal sharing or levelling out values.', true],
                    ['Brahmagupta used sāmya; the mean represents the largest value.', false],
                    ['Bhāskarācārya used sāmya; the mean represents the smallest value.', false],
                    ['Mahāvīrācārya used sāmya; the mean represents the middle rank.', false],
                ],
                'solution' => "Step 1: Śrīpati (1039 CE) used the term 'sāmya' for the arithmetic mean.\nStep 2: In everyday sharing, the mean is the equal share each gets when the total is distributed evenly.\nAnswer: Śrīpati used sāmya; the mean represents equal sharing or levelling out values.",
            ],
            [
                'name' => '[Board S3] Q24. On a cricket over graph (1 unit = 5 runs), Team Blue scored 3 units in over 12 and 4 units in over 15. How many total runs did Blue score in these two overs?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['35 runs', true],
                    ['7 runs', false],
                    ['25 runs', false],
                    ['40 runs', false],
                ],
                'solution' => "Step 1: Over 12 runs = 3 × 5 = 15 runs.\nStep 2: Over 15 runs = 4 × 5 = 20 runs.\nStep 3: Total = 15 + 20 = 35 runs.\nAnswer: 35 runs",
            ],
            [
                'name' => '[Board S3] Q25. Give two examples of data sets where the mean is much higher than the median, and explain why.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Data with a few very high outliers (e.g., 1, 2, 3, 4, 100 and reading times 0..15, 40) because outliers pull the mean up.', true],
                    ['Data where all values are equal (e.g., 5, 5, 5, 5).', false],
                    ['Data with a very low outlier (e.g., 1, 50, 51, 52, 53).', false],
                    ['Symmetric data (e.g., 10, 20, 30, 40, 50).', false],
                ],
                'solution' => "Step 1: Example 1: 1, 2, 3, 4, 100 (Median = 3, Mean = 22).\nStep 2: Example 2: 0, 0, 1, 2, 3, 5, 5, 6, 7, 8, 8, 10, 12, 15, 40 (Median = 6, Mean ≈ 8.13).\nStep 3: In both cases, extreme high values pull the mean upward while the median stays near the centre.\nAnswer: Data with very high outliers pull the mean above the median.",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. A basketball player scored 14, 22, 18, 0, 26, and — (did not play) in 6 scheduled matches. Find the mean and median runs/points per match played.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mean = 16 points, Median = 18 points.', true],
                    ['Mean = 13.33 points, Median = 16 points.', false],
                    ['Mean = 20 points, Median = 20 points.', false],
                    ['Mean = 16 points, Median = 20 points.', false],
                ],
                'solution' => "Step 1: Exclude '—' (did not play), leaving 5 matches played: 0, 14, 18, 22, 26.\nStep 2: Sum = 0 + 14 + 18 + 22 + 26 = 80.\nStep 3: Mean = 80 ÷ 5 = 16 points.\nStep 4: Median (3rd of 5 sorted values) = 18 points.\nAnswer: Mean = 16 points, Median = 18 points.",
            ],
            [
                'name' => '[Board S3] Q27. Five friends have a mean pocket money of ₹120. When a sixth friend joins, the mean becomes ₹130. How much pocket money does the sixth friend have?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹180', true],
                    ['₹130', false],
                    ['₹150', false],
                    ['₹170', false],
                ],
                'solution' => "Step 1: Total of 5 friends = 5 × 120 = ₹600.\nStep 2: Total of 6 friends = 6 × 130 = ₹780.\nStep 3: Sixth friend's pocket money = 780 − 600 = ₹180.\nAnswer: ₹180",
            ],
            [
                'name' => '[Board S3] Q28. Compare the skyscraper counts of Hong Kong (553), Shenzhen (367), Dubai (251), and Mumbai (86): (a) How many more skyscrapers does Shenzhen have than Mumbai? (b) What percentage (approx) of the 4-city total does Hong Kong have?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 281 more skyscrapers; (b) About 44% (553 ÷ 1257).', true],
                    ['(a) 281 more skyscrapers; (b) About 55%.', false],
                    ['(a) 186 more skyscrapers; (b) About 44%.', false],
                    ['(a) 302 more skyscrapers; (b) About 30%.', false],
                ],
                'solution' => "Step 1: Difference between Shenzhen and Mumbai = 367 − 86 = 281.\nStep 2: Total skyscrapers across 4 cities = 553 + 367 + 251 + 86 = 1257.\nStep 3: Hong Kong's share = (553 ÷ 1257) × 100 ≈ 43.99% ≈ 44%.\nAnswer: (a) 281 more skyscrapers; (b) About 44%.",
            ],
            [
                'name' => '[Board S3] Q29. The daily temperatures (°C) in a week are 28, 30, 31, 29, 32, 30, 30. Find the mean, median, and range.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mean = 30°C, Median = 30°C, Range = 4°C.', true],
                    ['Mean = 30°C, Median = 29°C, Range = 4°C.', false],
                    ['Mean = 31°C, Median = 30°C, Range = 5°C.', false],
                    ['Mean = 29°C, Median = 30°C, Range = 4°C.', false],
                ],
                'solution' => "Step 1: Sort ascending: 28, 29, 30, 30, 30, 31, 32.\nStep 2: Sum = 210 -> Mean = 210 ÷ 7 = 30°C.\nStep 3: Median (4th value) = 30°C.\nStep 4: Range = 32 − 28 = 4°C.\nAnswer: Mean = 30°C, Median = 30°C, Range = 4°C.",
            ],
            [
                'name' => '[Board S3] Q30. In an EV registrations bar graph, Assam grew from ~40,000 (2022) to ~60,000 (2023), while Gujarat went 69,000 (2022), 89,000 (2023), 78,000 (2024). Which state had higher registrations in 2023 and by how much?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Gujarat had ~29,000 more registrations than Assam in 2023 (89,000 vs 60,000).', true],
                    ['Assam had ~29,000 more than Gujarat in 2023.', false],
                    ['Gujarat had ~20,000 more than Assam in 2023.', false],
                    ['Both states had 60,000 registrations in 2023.', false],
                ],
                'solution' => "Step 1: In 2023, Gujarat had ~89,000 EV registrations.\nStep 2: In 2023, Assam had ~60,000 EV registrations.\nStep 3: Difference = 89,000 − 60,000 = 29,000.\nAnswer: Gujarat had ~29,000 more registrations than Assam in 2023.",
            ],
            [
                'name' => '[Board S3] Q31. A data set of 6 numbers is 12, 15, x, 21, 24, 30 in ascending order. If the median is 19, find x and then find the mean.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['x = 17, Mean = 19.83.', true],
                    ['x = 19, Mean = 20.17.', false],
                    ['x = 18, Mean = 20.00.', false],
                    ['x = 16, Mean = 19.67.', false],
                ],
                'solution' => "Step 1: For 6 sorted values, the median is the mean of the 3rd and 4th values: (x + 21) ÷ 2 = 19.\nStep 2: x + 21 = 38 -> x = 17.\nStep 3: Sum = 12 + 15 + 17 + 21 + 24 + 30 = 119 -> Mean = 119 ÷ 6 ≈ 19.83.\nAnswer: x = 17, Mean = 19.83.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. A farmer harvested mangoes (in kg) from 10 trees: 45, 52, 48, 50, 55, 42, 48, 50, 50, 160. Find the mean, median, and range with 160 included, and again after removing the outlier 160.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['With 160: Mean = 60 kg, Median = 50 kg, Range = 118 kg; Without 160: Mean = 48.89 kg, Median = 50 kg, Range = 13 kg.', true],
                    ['With 160: Mean = 50 kg, Median = 60 kg, Range = 118 kg; Without 160: Mean = 48.89 kg, Median = 48 kg, Range = 13 kg.', false],
                    ['With 160: Mean = 60 kg, Median = 48 kg, Range = 118 kg; Without 160: Mean = 50 kg, Median = 50 kg, Range = 13 kg.', false],
                    ['With 160: Mean = 55 kg, Median = 50 kg, Range = 118 kg; Without 160: Mean = 49 kg, Median = 49 kg, Range = 15 kg.', false],
                ],
                'solution' => "Step 1: Sort all 10: 42, 45, 48, 48, 50, 50, 50, 52, 55, 160.\nStep 2: Sum = 600 -> Mean = 600 ÷ 10 = 60 kg; Median = (50 + 50) ÷ 2 = 50 kg; Range = 160 − 42 = 118 kg.\nStep 3: Without 160 (9 trees): Sum = 440 -> Mean = 440 ÷ 9 ≈ 48.89 kg; Median (5th) = 50 kg; Range = 55 − 42 = 13 kg.\nAnswer: With 160: Mean = 60 kg, Median = 50 kg, Range = 118 kg; Without 160: Mean = 48.89 kg, Median = 50 kg, Range = 13 kg.",
            ],
            [
                'name' => '[Board S3] Q33. In a GK quiz, Group 1 scored 60, 70, 78, 79, 80, 71 and Group 2 scored 68, 74, 78, 80, 82, 72. Find the mean, median, and range for both groups and decide which group performed better overall.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Group 1: Mean = 73, Median = 74.5, Range = 20; Group 2: Mean = 75.67, Median = 76, Range = 14. Group 2 performed better and more consistently.', true],
                    ['Group 1: Mean = 75.67, Median = 76, Range = 14; Group 2: Mean = 73, Median = 74.5, Range = 20.', false],
                    ['Both groups have identical mean and median.', false],
                    ['Group 1 performed better because its range is larger.', false],
                ],
                'solution' => "Step 1: Group 1 sorted: 60, 70, 71, 78, 79, 80 -> Sum = 438, Mean = 73, Median = (71 + 78) ÷ 2 = 74.5, Range = 80 − 60 = 20.\nStep 2: Group 2 sorted: 68, 72, 74, 78, 80, 82 -> Sum = 454, Mean = 75.67, Median = (74 + 78) ÷ 2 = 76, Range = 82 − 68 = 14.\nStep 3: Group 2 has higher mean and median and a smaller range.\nAnswer: Group 1: Mean = 73, Median = 74.5, Range = 20; Group 2: Mean = 75.67, Median = 76, Range = 14. Group 2 performed better and more consistently.",
            ],
            [
                'name' => '[Board S3] Q34. The table of animal speeds shows Peregrine falcon (322 kph), Spine-tailed swift (170 kph), Sailfish (109 kph), Cheetah (103 kph), Humpback whale (26 kph), and Tiger beetle (8 kph). Calculate (a) how many times faster the falcon is than the tiger beetle, and (b) the mean speed of the 3 fastest animals vs the 3 slowest animals.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 40.25 times faster; (b) 3 fastest mean = 200.33 kph, 3 slowest mean = 45.67 kph.', true],
                    ['(a) 30.25 times faster; (b) 3 fastest mean = 200.33 kph, 3 slowest mean = 45.67 kph.', false],
                    ['(a) 40.25 times faster; (b) 3 fastest mean = 170 kph, 3 slowest mean = 26 kph.', false],
                    ['(a) 12.88 times faster; (b) 3 fastest mean = 210 kph, 3 slowest mean = 40 kph.', false],
                ],
                'solution' => "Step 1: Falcon ÷ Tiger beetle = 322 ÷ 8 = 40.25 times.\nStep 2: 3 fastest animals: 322 + 170 + 109 = 601 -> Mean = 601 ÷ 3 ≈ 200.33 kph.\nStep 3: 3 slowest animals: 103 + 26 + 8 = 137 -> Mean = 137 ÷ 3 ≈ 45.67 kph.\nAnswer: (a) 40.25 times faster; (b) 3 fastest mean = 200.33 kph, 3 slowest mean = 45.67 kph.",
            ],
            [
                'name' => '[Board S3] Q35. Solve the 3-digit Number Lock Puzzle step by step: 265 (1 correct, right place); 271 (1 correct, wrong place); 542 (2 correct, wrong places); 036 (none correct); 064 (1 correct, wrong place).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Code is 415.', true],
                    ['Code is 451.', false],
                    ['Code is 541.', false],
                    ['Code is 145.', false],
                ],
                'solution' => "Step 1: 036 (none correct) eliminates 0, 3, 6.\nStep 2: 064 (1 correct, wrong place) means 4 is in the code, not in the 3rd place.\nStep 3: Comparing 265 (1 right place) and 271 (1 wrong place): 2 cannot be in both right and wrong 1st place, so 2 is eliminated.\nStep 4: From 542 (2 correct, wrong places) without 2, both 5 and 4 are in the code. Since 4 cannot be 2nd (from 542) or 3rd (from 064), 4 is in the 1st place.\nStep 5: From 265 without 2 and 6, 5 must be in the 3rd place. From 271 without 2, 1 is the correct digit in the wrong (3rd) place, so 1 goes in the 2nd place -> 415.\nAnswer: Code is 415.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S3] Q36. Case Study (School Enrolment): A school’s student enrolment over 6 years was 1555, 1670, 1750, 2013, 2040, and 2126. Find the mean, median, and total increase from Year 1 to Year 6.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Mean = 1859, Median = 1881.5, Total increase = 571 students.', true],
                    ['Mean = 1881.5, Median = 1859, Total increase = 571 students.', false],
                    ['Mean = 1859, Median = 1750, Total increase = 471 students.', false],
                    ['Mean = 1850, Median = 1880, Total increase = 571 students.', false],
                ],
                'solution' => "Step 1: Sum = 1555 + 1670 + 1750 + 2013 + 2040 + 2126 = 11154 -> Mean = 11154 ÷ 6 = 1859.\nStep 2: Median (mean of 3rd and 4th sorted values) = (1750 + 2013) ÷ 2 = 3763 ÷ 2 = 1881.5.\nStep 3: Total increase = 2126 − 1555 = 571 students.\nAnswer: Mean = 1859, Median = 1881.5, Total increase = 571 students.",
            ],
            [
                'name' => '[Board S3] Q37. Case Study (Daylight Detective): City 1 (Helsinki) has 18 hrs daylight in June and 6 hrs in December. City 2 (Wellington) has 9 hrs in June and 15 hrs in December. Which city has greater seasonal daylight variation, and why do both have ~12 hrs in March and September?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['City 1 has greater variation (12 hrs range vs 6 hrs range); March and September are equinoxes with ~12 hrs day and night everywhere.', true],
                    ['City 2 has greater variation; June and December are equinoxes.', false],
                    ['Both have the same variation of 12 hrs.', false],
                    ['City 1 is near the equator, so it varies more.', false],
                ],
                'solution' => "Step 1: City 1 range = 18 − 6 = 12 hours; City 2 range = 15 − 9 = 6 hours.\nStep 2: City 1 has twice the variation because it is at a higher latitude.\nStep 3: In March and September (the equinoxes), day and night are nearly equal (~12 hours) across the globe.\nAnswer: City 1 has greater variation (12 hrs range vs 6 hrs range); March and September are equinoxes with ~12 hrs day and night everywhere.",
            ],
            [
                'name' => '[Board S3] Q38. Case Study (Cricket Selection): In Series 1, Shubman had mean 32 (range 90) and Yashasvi had mean 43.75 (range 49). In Series 2, Shubman had mean 22 (scores 23, 7, 10, 52, 18) and Yashasvi had mean 24 (scores 26, 53, 2, —, 15). Across all 9 matches Shubman played and 8 matches Yashasvi played, find each player’s overall mean.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Shubman overall mean = 26.44 runs (238 ÷ 9); Yashasvi overall mean = 33.88 runs (271 ÷ 8).', true],
                    ['Shubman overall mean = 27.00 runs; Yashasvi overall mean = 33.88 runs.', false],
                    ['Shubman overall mean = 26.44 runs; Yashasvi overall mean = 30.11 runs (271 ÷ 9).', false],
                    ['Both have the same overall mean of 30 runs.', false],
                ],
                'solution' => "Step 1: Shubman total runs = 128 (Series 1) + 110 (Series 2) = 238 runs in 9 matches -> Mean = 238 ÷ 9 ≈ 26.44 runs.\nStep 2: Yashasvi total runs = 175 (Series 1) + 96 (Series 2) = 271 runs in 8 matches played (excluding '—') -> Mean = 271 ÷ 8 = 33.875 ≈ 33.88 runs.\nAnswer: Shubman overall mean = 26.44 runs; Yashasvi overall mean = 33.88 runs.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Connecting the Dots…, Board Set-3',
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
