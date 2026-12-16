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

class Class7MathsPart2Chapter5ConnectingTheDotsBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. Which of the following is NOT a statistical question?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Do you like reading?', true],
                    ['What fraction of your class likes walking in the hills?', false],
                    ['What are the ages of the dogs on your street?', false],
                    ['What is the rainfall pattern in Barmer?', false],
                ],
                'solution' => "Step 1: 'Do you like reading?' is asked to a single person and has a single yes/no answer without data variability.\nStep 2: The other questions require collecting data that varies across individuals or time.\nAnswer: Do you like reading?",
            ],
            [
                'name' => '[Board S2] Q2. In Cricket Series 1, Yashasvi scored 67, 55, 18, and 35 runs. What is his mean score?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['43.75', true],
                    ['32', false],
                    ['49', false],
                    ['45', false],
                ],
                'solution' => "Step 1: Total runs = 67 + 55 + 18 + 35 = 175.\nStep 2: Divide by 4 matches: 175 ÷ 4 = 43.75.\nAnswer: 43.75",
            ],
            [
                'name' => '[Board S2] Q3. Five hibiscus plants had 2, 7, 9, 4, and 3 flowers. What is the mean number of flowers per plant?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['25', false],
                ],
                'solution' => "Step 1: Sum of flowers = 2 + 7 + 9 + 4 + 3 = 25.\nStep 2: Mean = 25 ÷ 5 = 5 flowers per plant.\nAnswer: 5",
            ],
            [
                'name' => '[Board S2] Q4. Which ancient Indian scholar used the word samarajju (628 CE) to refer to the mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Brahmagupta', true],
                    ['Bhāskarācārya', false],
                    ['Mahāvīrācārya', false],
                    ['Śrīpati', false],
                ],
                'solution' => "Step 1: Brahmagupta (628 CE) used 'samarajju'.\nStep 2: Mahāvīrācārya used 'samīkaraṇa', Śrīpati used 'sāmya', and Bhāskarācārya used 'samamiti'.\nAnswer: Brahmagupta",
            ],
            [
                'name' => '[Board S2] Q5. Nikhil and Sunil both ran a race over 7 days and each had a total time of 122 seconds, with a median of 17 seconds. What is their mean time?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['17.43 s (approx)', true],
                    ['17.00 s', false],
                    ['18.00 s', false],
                    ['16.43 s', false],
                ],
                'solution' => "Step 1: Total time = 122 seconds.\nStep 2: Number of days = 7.\nStep 3: Mean = 122 ÷ 7 ≈ 17.43 seconds.\nAnswer: 17.43 s (approx)",
            ],
            [
                'name' => '[Board S2] Q6. What is the arithmetic mean of Yaangba’s 6 teammates’ heights: 155, 160, 164, 165, 169, 173 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['164.33 cm', true],
                    ['164.5 cm', false],
                    ['165 cm', false],
                    ['162.5 cm', false],
                ],
                'solution' => "Step 1: Sum of heights = 155 + 160 + 164 + 165 + 169 + 173 = 986 cm.\nStep 2: Mean = 986 ÷ 6 = 164.33 cm.\nAnswer: 164.33 cm",
            ],
            [
                'name' => '[Board S2] Q7. A person spent 10, 16, 16, 18, 20, 22, and 26 minutes reading the newspaper over 7 days. What is the mean reading time?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18.29 minutes', true],
                    ['18 minutes', false],
                    ['16 minutes', false],
                    ['20 minutes', false],
                ],
                'solution' => "Step 1: Sum = 10 + 16 + 16 + 18 + 20 + 22 + 26 = 128 minutes.\nStep 2: Mean = 128 ÷ 7 ≈ 18.29 minutes.\nAnswer: 18.29 minutes",
            ],
            [
                'name' => '[Board S2] Q8. A data set of 29 date-palms has a total yield of 1620 kg. What is the mean yield per palm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['55.86 kg', true],
                    ['56 kg', false],
                    ['54.5 kg', false],
                    ['58.2 kg', false],
                ],
                'solution' => "Step 1: Total yield = 1620 kg.\nStep 2: Number of date-palms = 29.\nStep 3: Mean = 1620 ÷ 29 ≈ 55.86 kg.\nAnswer: 55.86 kg",
            ],
            [
                'name' => '[Board S2] Q9. A sailfish swims at 109 kph and a humpback whale swims at 26 kph. Approximately how many times faster is the sailfish than the whale?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['About 4 times', true],
                    ['About 2 times', false],
                    ['About 8 times', false],
                    ['About 10 times', false],
                ],
                'solution' => "Step 1: Divide sailfish speed by whale speed: 109 ÷ 26 ≈ 4.19.\nStep 2: So the sailfish is about 4 times faster than the humpback whale.\nAnswer: About 4 times",
            ],
            [
                'name' => '[Board S2] Q10. On a bar graph, if Gujarat’s EV registrations were 69,000 (2022), 89,000 (2023), and 78,000 (2024), in which year did Gujarat see a decrease?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2024', true],
                    ['2023', false],
                    ['2022', false],
                    ['There was no decrease', false],
                ],
                'solution' => "Step 1: From 2022 to 2023, registrations rose from 69,000 to 89,000.\nStep 2: From 2023 to 2024, registrations fell from 89,000 to 78,000.\nAnswer: 2024",
            ],
            [
                'name' => '[Board S2] Q11. In the EV registrations graph, Delhi recorded 62,000 (2022), 74,000 (2023), and 81,000 (2024). What is the total increase from 2022 to 2024?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['19,000', true],
                    ['12,000', false],
                    ['7,000', false],
                    ['21,000', false],
                ],
                'solution' => "Step 1: 2022 registrations = 62,000.\nStep 2: 2024 registrations = 81,000.\nStep 3: Increase = 81,000 − 62,000 = 19,000.\nAnswer: 19,000",
            ],
            [
                'name' => '[Board S2] Q12. A cricketer’s team C scored 32 points in 3 games. How should Team C’s mean points per game be calculated?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32 ÷ 3 ≈ 10.67', true],
                    ['32 ÷ 2 = 16', false],
                    ['32 × 3 = 96', false],
                    ['32 ÷ 4 = 8', false],
                ],
                'solution' => "Step 1: Mean points per game = Total points ÷ Number of games played.\nStep 2: Since Team C played 3 games, divide 32 by 3: 32 ÷ 3 ≈ 10.67.\nAnswer: 32 ÷ 3 ≈ 10.67",
            ],
            [
                'name' => '[Board S2] Q13. Which city has the most skyscrapers among Hong Kong (553), Shenzhen (367), Dubai (251), and Mumbai (86)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Hong Kong', true],
                    ['Shenzhen', false],
                    ['Dubai', false],
                    ['Mumbai', false],
                ],
                'solution' => "Step 1: Compare the counts: 553 > 367 > 251 > 86.\nStep 2: Hong Kong has the highest count (553).\nAnswer: Hong Kong",
            ],
            [
                'name' => '[Board S2] Q14. What is the two-step process for reading and visualising data from a graph?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Step 1: Identify what is given; Step 2: Infer from what is given.', true],
                    ['Step 1: Guess the answer; Step 2: Ignore the scale.', false],
                    ['Step 1: Erase outliers; Step 2: Redraw the axes.', false],
                    ['Step 1: Multiply all bars; Step 2: Divide by 10.', false],
                ],
                'solution' => "Step 1: First read the axes, legend, and bar heights to identify what is given.\nStep 2: Then compare, compute differences/ratios, and infer conclusions from what is given.\nAnswer: Step 1: Identify what is given; Step 2: Infer from what is given.",
            ],
            [
                'name' => '[Board S2] Q15. If the mean of 5 numbers is 14, what is the sum of all 5 numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70', true],
                    ['19', false],
                    ['2.8', false],
                    ['65', false],
                ],
                'solution' => "Step 1: Mean = Sum ÷ Count.\nStep 2: Sum = Mean × Count = 14 × 5 = 70.\nAnswer: 70",
            ],
            [
                'name' => '[Board S2] Q16. A survey of 20 families recorded the number of pets, with a total of 72 pets and a median of 2. What is the mean number of pets per family?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3.6', true],
                    ['2.0', false],
                    ['3.0', false],
                    ['4.2', false],
                ],
                'solution' => "Step 1: Total pets = 72.\nStep 2: Number of families = 20.\nStep 3: Mean = 72 ÷ 20 = 3.6 pets per family.\nAnswer: 3.6",
            ],
            [
                'name' => '[Board S2] Q17. Which of the following is a statistical statement?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['About 70% of students in Class 7 walk to school.', true],
                    ['A triangle has three vertices.', false],
                    ['New Delhi is the capital of India.', false],
                    ['5 + 7 equals 12.', false],
                ],
                'solution' => "Step 1: A statistical statement makes a claim or summary using numerical data, proportions, or percentages from observations.\nStep 2: 'About 70% of students in Class 7 walk to school' summarizes survey data.\nAnswer: About 70% of students in Class 7 walk to school.",
            ],
            [
                'name' => '[Board S2] Q18. For the data set 4, 8, 12, 16, 20, if 20 is replaced by 200, which of the following stays unchanged?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Median', true],
                    ['Mean', false],
                    ['Range', false],
                    ['Sum', false],
                ],
                'solution' => "Step 1: Original sorted data: 4, 8, 12, 16, 20 -> Median = 12.\nStep 2: New sorted data: 4, 8, 12, 16, 200 -> Median = 12 (unchanged).\nStep 3: Mean, Range, and Sum all increase.\nAnswer: Median",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): In a cricket team’s innings, if a batter does not bat (‘—’), we do not divide by 11 when finding the mean runs per batter who batted. Reason (R): ‘—’ represents a missing observation, not a score of 0.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Assertion (A) is true because only batters who actually batted have recorded scores.\nStep 2: Reason (R) is true and explains A: '—' means no value exists, unlike 0.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): City 1 (June: 18 hrs daylight, Dec: 6 hrs) lies in the Northern Hemisphere. Reason (R): In the Northern Hemisphere, days are longest in June and shortest in December.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Assertion (A) is true (e.g., Helsinki is in the Northern Hemisphere).\nStep 2: Reason (R) is true and explains why June has 18 hours and December has 6 hours.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Write one statistical question and one non-statistical question about books in your school library.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Statistical: How many pages are in each book in the library? Non-statistical: How many shelves are in Room 1?', true],
                    ['Statistical: How many shelves are in Room 1? Non-statistical: What is the weight of each book?', false],
                    ['Both: What is the colour of the library door?', false],
                    ['Both: What is the title of the first book?', false],
                ],
                'solution' => "Step 1: A statistical question involves variability across many items: e.g., 'How many pages are in each book in the library?'\nStep 2: A non-statistical question has a single fixed answer: e.g., 'How many shelves are in Room 1?'\nAnswer: Statistical: How many pages are in each book in the library? Non-statistical: How many shelves are in Room 1?",
            ],
            [
                'name' => '[Board S2] Q22. Find the range and median of the data: 12, 5, 19, 8, 15, 22, 10.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Range = 17, Median = 12', true],
                    ['Range = 17, Median = 15', false],
                    ['Range = 14, Median = 12', false],
                    ['Range = 17, Median = 13', false],
                ],
                'solution' => "Step 1: Arrange in ascending order: 5, 8, 10, 12, 15, 19, 22.\nStep 2: Range = Max − Min = 22 − 5 = 17.\nStep 3: For 7 values, the 4th value is the median = 12.\nAnswer: Range = 17, Median = 12",
            ],
            [
                'name' => '[Board S2] Q23. Team A scored 12.5 points per game, Team B scored 4.5 points per game, and Team C scored 32 points in 3 games. Rank the three teams from highest to lowest mean points per game.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Team A (12.5) > Team C (10.67) > Team B (4.5)', true],
                    ['Team C (32) > Team A (12.5) > Team B (4.5)', false],
                    ['Team A (12.5) > Team B (4.5) > Team C (3.2)', false],
                    ['Team B (4.5) > Team C (10.67) > Team A (12.5)', false],
                ],
                'solution' => "Step 1: Team C's mean = 32 ÷ 3 ≈ 10.67 points per game.\nStep 2: Compare all three: 12.5 (Team A) > 10.67 (Team C) > 4.5 (Team B).\nAnswer: Team A (12.5) > Team C (10.67) > Team B (4.5)",
            ],
            [
                'name' => '[Board S2] Q24. Find the mean of the speeds of these 6 animals (in kph): 322, 170, 109, 103, 26, 8.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['123 kph', true],
                    ['106 kph', false],
                    ['147.6 kph', false],
                    ['120 kph', false],
                ],
                'solution' => "Step 1: Sum of speeds = 322 + 170 + 109 + 103 + 26 + 8 = 738 kph.\nStep 2: Divide by 6 animals: 738 ÷ 6 = 123 kph.\nAnswer: 123 kph",
            ],
            [
                'name' => '[Board S2] Q25. Match the ancient Indian terms for mean with their scholars: Brahmagupta, Mahāvīrācārya, Śrīpati, Bhāskarācārya.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Brahmagupta: samarajju; Mahāvīrācārya: samīkaraṇa; Śrīpati: sāmya; Bhāskarācārya: samamiti.', true],
                    ['Brahmagupta: samamiti; Mahāvīrācārya: sāmya; Śrīpati: samarajju; Bhāskarācārya: samīkaraṇa.', false],
                    ['Brahmagupta: sāmya; Mahāvīrācārya: samarajju; Śrīpati: samamiti; Bhāskarācārya: samīkaraṇa.', false],
                    ['All four used only the word samamiti.', false],
                ],
                'solution' => "Step 1: Brahmagupta (628 CE) -> samarajju.\nStep 2: Mahāvīrācārya (850 CE) -> samīkaraṇa.\nStep 3: Śrīpati (1039 CE) -> sāmya.\nStep 4: Bhāskarācārya (1150 CE) -> samamiti.\nAnswer: Brahmagupta: samarajju; Mahāvīrācārya: samīkaraṇa; Śrīpati: sāmya; Bhāskarācārya: samamiti.",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. In Cricket Series 1, Shubman scored 0, 17, 21, 90 and Yashasvi scored 67, 55, 18, 35. Compare their total runs, mean, and range to decide who was more consistent.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Shubman: Total 128, Mean 32, Range 90; Yashasvi: Total 175, Mean 43.75, Range 49. Yashasvi was higher and more consistent.', true],
                    ['Shubman: Total 175, Mean 43.75, Range 49; Yashasvi: Total 128, Mean 32, Range 90.', false],
                    ['Both had the same range of 49.', false],
                    ['Shubman was more consistent because his range is larger.', false],
                ],
                'solution' => "Step 1: Shubman: Total = 128, Mean = 128 ÷ 4 = 32, Range = 90 − 0 = 90.\nStep 2: Yashasvi: Total = 175, Mean = 175 ÷ 4 = 43.75, Range = 67 − 18 = 49.\nStep 3: Yashasvi scored more runs on average and had a smaller range (49 < 90), showing greater consistency.\nAnswer: Shubman: Total 128, Mean 32, Range 90; Yashasvi: Total 175, Mean 43.75, Range 49. Yashasvi was higher and more consistent.",
            ],
            [
                'name' => '[Board S2] Q27. The median of 15 reading times (0, 0, 1, 2, 3, 5, 5, 6, 7, 8, 8, 10, 12, 15, 40) is 6 minutes. Find the mean and explain why mean > median.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mean ≈ 8.13 minutes; Mean > Median because the extreme value 40 pulls the mean upward.', true],
                    ['Mean = 6.00 minutes; Mean equals Median.', false],
                    ['Mean ≈ 5.13 minutes; Mean < Median because of 0s.', false],
                    ['Mean ≈ 10.20 minutes; Mean > Median because 15 is large.', false],
                ],
                'solution' => "Step 1: Sum = 0 + 0 + 1 + 2 + 3 + 5 + 5 + 6 + 7 + 8 + 8 + 10 + 12 + 15 + 40 = 122.\nStep 2: Mean = 122 ÷ 15 ≈ 8.13 minutes.\nStep 3: Since 40 is much larger than the rest of the values, it pulls the mean up to 8.13 while the median stays at 6.\nAnswer: Mean ≈ 8.13 minutes; Mean > Median because the extreme value 40 pulls the mean upward.",
            ],
            [
                'name' => '[Board S2] Q28. Nikhil’s 7-day race times (in s) are 16, 17, 17, 18, 18, 17, 19 and Sunil’s are 15, 16, 17, 17, 18, 19, 20. Verify that both have the same mean and median, and compare their ranges.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Both have Mean ≈ 17.43 s and Median = 17 s; Nikhil’s range is 3 s while Sunil’s range is 5 s.', true],
                    ['Both have Mean = 17 s and Median = 17.43 s; Nikhil’s range is 5 s.', false],
                    ['Nikhil has Mean = 18 s and Sunil has Mean = 17 s.', false],
                    ['Both have the same range of 4 s.', false],
                ],
                'solution' => "Step 1: Nikhil sorted: 16, 17, 17, 17, 18, 18, 19 -> Sum = 122, Mean = 122 ÷ 7 ≈ 17.43 s, Median = 17 s, Range = 19 − 16 = 3 s.\nStep 2: Sunil sorted: 15, 16, 17, 17, 18, 19, 20 -> Sum = 122, Mean = 122 ÷ 7 ≈ 17.43 s, Median = 17 s, Range = 20 − 15 = 5 s.\nStep 3: Even with equal means and medians, Nikhil is more consistent (smaller range).\nAnswer: Both have Mean ≈ 17.43 s and Median = 17 s; Nikhil’s range is 3 s while Sunil’s range is 5 s.",
            ],
            [
                'name' => '[Board S2] Q29. A survey of 20 families recorded pets as: 0, 1, 1, 2, 2, 2, 2, 2, 2, 2, 2, 3, 3, 4, 5, 5, 6, 7, 9, 10. Find the mean, median, and range.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mean = 3.6, Median = 2, Range = 10.', true],
                    ['Mean = 3.5, Median = 2.5, Range = 10.', false],
                    ['Mean = 3.6, Median = 3, Range = 9.', false],
                    ['Mean = 4.0, Median = 2, Range = 10.', false],
                ],
                'solution' => "Step 1: Sum of all 20 values = 0 + 1 + 1 + 2×8 + 3 + 3 + 4 + 5 + 5 + 6 + 7 + 9 + 10 = 72.\nStep 2: Mean = 72 ÷ 20 = 3.6.\nStep 3: For 20 sorted values, the 10th and 11th values are both 2, so Median = (2 + 2) ÷ 2 = 2.\nStep 4: Range = 10 − 0 = 10.\nAnswer: Mean = 3.6, Median = 2, Range = 10.",
            ],
            [
                'name' => '[Board S2] Q30. Using the EV registration data for Gujarat (69,000; 89,000; 78,000) and Delhi (62,000; 74,000; 81,000) for 2022–2024, find the mean annual registrations for each.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Gujarat mean = 78,666.67; Delhi mean = 72,333.33.', true],
                    ['Gujarat mean = 72,333.33; Delhi mean = 78,666.67.', false],
                    ['Gujarat mean = 78,000; Delhi mean = 74,000.', false],
                    ['Gujarat mean = 80,000; Delhi mean = 75,000.', false],
                ],
                'solution' => "Step 1: Gujarat sum = 69,000 + 89,000 + 78,000 = 236,000 -> Mean = 236,000 ÷ 3 = 78,666.67.\nStep 2: Delhi sum = 62,000 + 74,000 + 81,000 = 217,000 -> Mean = 217,000 ÷ 3 = 72,333.33.\nAnswer: Gujarat mean = 78,666.67; Delhi mean = 72,333.33.",
            ],
            [
                'name' => '[Board S2] Q31. In a 3-digit number lock puzzle: 265 has 1 correct digit in the right place; 271 has 1 correct digit in the wrong place; 036 has no correct digits. Explain what digits can be eliminated from these three clues.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['0, 3, 6 are eliminated by 036; and 2 is eliminated by comparing 265 and 271 (both place 2 first).', true],
                    ['Only 0, 3, 6 are eliminated; 2 must be in the code.', false],
                    ['5, 7, 1 are eliminated immediately.', false],
                    ['None of the digits can be eliminated.', false],
                ],
                'solution' => "Step 1: Clue 036 ('none correct') eliminates 0, 3, and 6.\nStep 2: In 265, if 2 were correct, it would be in the 1st place ('right place').\nStep 3: In 271, 2 is also in the 1st place, yet the clue says 'wrong place'. Thus 2 cannot be in the code.\nAnswer: 0, 3, 6 are eliminated by 036; and 2 is eliminated by comparing 265 and 271.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. A school records the heights (in cm) of 17 students in ascending order: 105, 108, 110, 111, 112, 113, 114, 114, 115, 116, 118, 119, 120, 122, 125, 128, 130. Find the median, range, and mean height.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Median = 115 cm, Range = 25 cm, Mean = 116.47 cm.', true],
                    ['Median = 114 cm, Range = 25 cm, Mean = 115.00 cm.', false],
                    ['Median = 115 cm, Range = 20 cm, Mean = 116.47 cm.', false],
                    ['Median = 116 cm, Range = 25 cm, Mean = 117.50 cm.', false],
                ],
                'solution' => "Step 1: Since n = 17, median is the 9th value = 115 cm.\nStep 2: Range = 130 − 105 = 25 cm.\nStep 3: Sum = 105+108+110+111+112+113+114+114+115+116+118+119+120+122+125+128+130 = 1980 cm.\nStep 4: Mean = 1980 ÷ 17 ≈ 116.47 cm.\nAnswer: Median = 115 cm, Range = 25 cm, Mean = 116.47 cm.",
            ],
            [
                'name' => '[Board S2] Q33. The yields (in kg) of 29 date-palms have a total of 1620 kg and a median of 56 kg. If a 30th date-palm with a yield of 60 kg is added, find the new mean and explain what happens to the median if the 15th and 16th values were both 56 kg.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['New mean = 56 kg (1680 ÷ 30); Median stays 56 kg.', true],
                    ['New mean = 55.86 kg; Median becomes 58 kg.', false],
                    ['New mean = 56.5 kg; Median becomes 60 kg.', false],
                    ['New mean = 54 kg; Median becomes 55 kg.', false],
                ],
                'solution' => "Step 1: New total yield = 1620 + 60 = 1680 kg.\nStep 2: New count = 29 + 1 = 30 palms.\nStep 3: New mean = 1680 ÷ 30 = 56 kg.\nStep 4: For 30 values, the median is the mean of the 15th and 16th values. Since both are 56 kg, Median = (56 + 56) ÷ 2 = 56 kg.\nAnswer: New mean = 56 kg; Median stays 56 kg.",
            ],
            [
                'name' => '[Board S2] Q34. In a double bar graph of animal speeds (kph): Peregrine falcon 322, Spine-tailed swift 170, Sailfish 109, Cheetah 103, Humpback whale 26, Australian tiger beetle 8. Find the mean, median, and range of these 6 speeds.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Mean = 123 kph, Median = 106 kph, Range = 314 kph.', true],
                    ['Mean = 123 kph, Median = 109 kph, Range = 314 kph.', false],
                    ['Mean = 106 kph, Median = 123 kph, Range = 322 kph.', false],
                    ['Mean = 120 kph, Median = 103 kph, Range = 314 kph.', false],
                ],
                'solution' => "Step 1: Sum = 322 + 170 + 109 + 103 + 26 + 8 = 738 kph.\nStep 2: Mean = 738 ÷ 6 = 123 kph.\nStep 3: Sort ascending: 8, 26, 103, 109, 170, 322.\nStep 4: Median = (103 + 109) ÷ 2 = 212 ÷ 2 = 106 kph.\nStep 5: Range = 322 − 8 = 314 kph.\nAnswer: Mean = 123 kph, Median = 106 kph, Range = 314 kph.",
            ],
            [
                'name' => '[Board S2] Q35. Compare the daylight hours of City 1 (Jan: 6.5, Mar: 12, Jun: 18.5, Sep: 12.5, Dec: 6) and City 2 (Jan: 14.5, Mar: 12, Jun: 9, Sep: 12, Dec: 15). Which city has the larger range of daylight hours, and in which months do both have about 12 hours of daylight?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['City 1 has a larger range (12.5 hrs vs 6 hrs); both have ~12 hrs in March and September.', true],
                    ['City 2 has a larger range (12.5 hrs vs 6 hrs); both have ~12 hrs in June and December.', false],
                    ['Both have the same range of 9 hrs; both have ~12 hrs in January.', false],
                    ['City 1 has a larger range (18.5 hrs); both have ~12 hrs in June.', false],
                ],
                'solution' => "Step 1: City 1 range = 18.5 − 6 = 12.5 hours.\nStep 2: City 2 range = 15 − 9 = 6 hours.\nStep 3: City 1 has a much larger seasonal variation (12.5 hrs > 6 hrs), indicating it is closer to the pole.\nStep 4: Both cities have about 12 hours of daylight around the equinoxes in March and September.\nAnswer: City 1 has a larger range (12.5 hrs vs 6 hrs); both have ~12 hrs in March and September.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S2] Q36. Case Study (Cricket Over Analysis): In a 20-over match, Red scored 8, 12, 10, 2, 15, 6 in overs 1–6 (with a wicket in over 4), and Blue scored 10, 8, 14, 12, 6, 10 in overs 1–6 (scale: 1 unit = 5 runs). Find each team’s total and mean runs per over in the first 6 overs.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Red: Total 53, Mean 8.83 runs/over; Blue: Total 60, Mean 10 runs/over.', true],
                    ['Red: Total 60, Mean 10 runs/over; Blue: Total 53, Mean 8.83 runs/over.', false],
                    ['Red: Total 53, Mean 10.6 runs/over; Blue: Total 60, Mean 12 runs/over.', false],
                    ['Both teams scored 55 runs with mean 9.17.', false],
                ],
                'solution' => "Step 1: Red's total = 8 + 12 + 10 + 2 + 15 + 6 = 53 runs -> Mean = 53 ÷ 6 ≈ 8.83 runs/over.\nStep 2: Blue's total = 10 + 8 + 14 + 12 + 6 + 10 = 60 runs -> Mean = 60 ÷ 6 = 10 runs/over.\nAnswer: Red: Total 53, Mean 8.83 runs/over; Blue: Total 60, Mean 10 runs/over.",
            ],
            [
                'name' => '[Board S2] Q37. Case Study (Skyscrapers): The number of skyscrapers in four cities is Hong Kong (553), Shenzhen (367), Dubai (251), and Mumbai (86). Find the mean, median, and range of skyscrapers across these four cities.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Mean = 314.25, Median = 309, Range = 467.', true],
                    ['Mean = 309, Median = 314.25, Range = 467.', false],
                    ['Mean = 314.25, Median = 367, Range = 467.', false],
                    ['Mean = 320, Median = 251, Range = 450.', false],
                ],
                'solution' => "Step 1: Sum = 553 + 367 + 251 + 86 = 1257 -> Mean = 1257 ÷ 4 = 314.25.\nStep 2: Sort ascending: 86, 251, 367, 553.\nStep 3: Median = (251 + 367) ÷ 2 = 618 ÷ 2 = 309.\nStep 4: Range = 553 − 86 = 467.\nAnswer: Mean = 314.25, Median = 309, Range = 467.",
            ],
            [
                'name' => '[Board S2] Q38. Case Study (Newspaper Reading): Over a week, a student read the newspaper for 10, 16, 16, 18, 20, 22, and 26 minutes. If on the 8th day she reads for 50 minutes, find the new mean and new median.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['New mean = 22.25 minutes, New median = 19 minutes.', true],
                    ['New mean = 19 minutes, New median = 22.25 minutes.', false],
                    ['New mean = 22.25 minutes, New median = 18 minutes.', false],
                    ['New mean = 20.5 minutes, New median = 20 minutes.', false],
                ],
                'solution' => "Step 1: Previous sum (7 days) = 10 + 16 + 16 + 18 + 20 + 22 + 26 = 128 minutes.\nStep 2: New sum (8 days) = 128 + 50 = 178 minutes -> New mean = 178 ÷ 8 = 22.25 minutes.\nStep 3: Sorted 8 values: 10, 16, 16, 18, 20, 22, 26, 50.\nStep 4: New median (mean of 4th and 5th) = (18 + 20) ÷ 2 = 19 minutes.\nAnswer: New mean = 22.25 minutes, New median = 19 minutes.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Connecting the Dots…, Board Set-2',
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
