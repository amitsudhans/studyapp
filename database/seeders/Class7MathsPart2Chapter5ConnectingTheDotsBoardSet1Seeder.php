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

class Class7MathsPart2Chapter5ConnectingTheDotsBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. Which of the following is a statistical question?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['What are the ages of the dogs on your street?', true],
                    ['Do you like reading?', false],
                    ['What is the capital of India?', false],
                    ['How many sides does a pentagon have?', false],
                ],
                'solution' => "Step 1: A statistical question is answered by collecting data that varies across individuals or observations.\nStep 2: 'What are the ages of the dogs on your street?' requires collecting varying ages from multiple dogs.\nStep 3: The other questions have a single fixed answer or ask one person yes/no.\nAnswer: What are the ages of the dogs on your street?",
            ],
            [
                'name' => '[Board S1] Q2. In Cricket Series 1, Shubman scored 0, 17, 21, and 90 runs in 4 matches. What is his mean score?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32', true],
                    ['30', false],
                    ['21', false],
                    ['42.67', false],
                ],
                'solution' => "Step 1: Find the sum of Shubman's runs: 0 + 17 + 21 + 90 = 128.\nStep 2: Divide the total by the number of matches (4): 128 ÷ 4 = 32.\nAnswer: 32",
            ],
            [
                'name' => '[Board S1] Q3. In Cricket Series 1, Yashasvi scored 67, 55, 18, and 35 runs. What is the range of his scores?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['49', true],
                    ['32', false],
                    ['55', false],
                    ['90', false],
                ],
                'solution' => "Step 1: Identify the highest score: 67.\nStep 2: Identify the lowest score: 18.\nStep 3: Range = Highest − Lowest = 67 − 18 = 49.\nAnswer: 49",
            ],
            [
                'name' => '[Board S1] Q4. Shreyas’s group of 5 friends picked 3, 8, 10, 5, and 4 guavas. If they share them equally, how many guavas does each get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['7', false],
                    ['30', false],
                ],
                'solution' => "Step 1: Total guavas picked = 3 + 8 + 10 + 5 + 4 = 30.\nStep 2: Number of friends = 5.\nStep 3: Equal share (mean) = 30 ÷ 5 = 6 guavas.\nAnswer: 6",
            ],
            [
                'name' => '[Board S1] Q5. Which ancient Indian mathematician used the term samamiti (around 1150 CE) for the arithmetic mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bhāskarācārya', true],
                    ['Brahmagupta', false],
                    ['Mahāvīrācārya', false],
                    ['Śrīpati', false],
                ],
                'solution' => "Step 1: Bhāskarācārya (1150 CE) and later Gaṇeṣa (1545 CE) used the term 'samamiti' for the mean.\nStep 2: Brahmagupta used 'samarajju', Mahāvīrācārya used 'samīkaraṇa', and Śrīpati used 'sāmya'.\nAnswer: Bhāskarācārya",
            ],
            [
                'name' => '[Board S1] Q6. Shreyas bounced a ball 6, 2, 9, 5, 4, 6, 3, and 5 times in 8 attempts. What is the mean number of bounces per attempt?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['6', false],
                    ['4', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Add all 8 counts: 6 + 2 + 9 + 5 + 4 + 6 + 3 + 5 = 40.\nStep 2: Divide by 8 attempts: 40 ÷ 8 = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S1] Q7. What is the median of the data set: 10, 16, 16, 18, 20, 22, 26?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18', true],
                    ['16', false],
                    ['20', false],
                    ['18.29', false],
                ],
                'solution' => "Step 1: The 7 values are already arranged in ascending order: 10, 16, 16, 18, 20, 22, 26.\nStep 2: The middle position for 7 values is the 4th value.\nStep 3: The 4th value is 18, so the median is 18.\nAnswer: 18",
            ],
            [
                'name' => '[Board S1] Q8. A student has reading times (in minutes): 0, 0, 1, 2, 3, 5, 5, 6, 7, 8, 8, 10, 12, 15, 40. Which measure is greater here, and why?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Mean is greater than median because 40 is a high outlier.', true],
                    ['Median is greater than mean because of the two zeros.', false],
                    ['Mean and median are equal.', false],
                    ['Median cannot be found for 15 values.', false],
                ],
                'solution' => "Step 1: For the 15 sorted values, the 8th value is the median = 6.\nStep 2: Sum = 122, so mean = 122 ÷ 15 ≈ 8.13.\nStep 3: The high outlier 40 pulls the mean upward above the median.\nAnswer: Mean is greater than median because 40 is a high outlier.",
            ],
            [
                'name' => '[Board S1] Q9. In Series 2, Yashasvi’s scores were 26, 53, 2, —, 15 (where — means he did not play). How should his mean be calculated?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(26 + 53 + 2 + 15) ÷ 4 = 24', true],
                    ['(26 + 53 + 2 + 15) ÷ 5 = 19.2', false],
                    ['(26 + 53 + 2 + 0 + 15) ÷ 5 = 19.2', false],
                    ['(53 + 26) ÷ 2 = 39.5', false],
                ],
                'solution' => "Step 1: '—' means no value (did not play), unlike a score of 0.\nStep 2: Sum of runs in matches played = 26 + 53 + 2 + 15 = 96.\nStep 3: Divide by 4 matches actually played: 96 ÷ 4 = 24.\nAnswer: (26 + 53 + 2 + 15) ÷ 4 = 24",
            ],
            [
                'name' => '[Board S1] Q10. Daily water consumption in a household varies from a minimum of 3.09 litres to a maximum of 20.5 litres. Which statement is ALWAYS true?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both the mean and median lie between 3.09 and 20.5.', true],
                    ['The mean must be greater than 20.5.', false],
                    ['The median must be less than 3.09.', false],
                    ['The mean equals 3.09 + 20.5.', false],
                ],
                'solution' => "Step 1: Both the arithmetic mean and the median are representative central values of a data set.\nStep 2: Neither can be smaller than the minimum (3.09) or larger than the maximum (20.5).\nAnswer: Both the mean and median lie between 3.09 and 20.5.",
            ],
            [
                'name' => '[Board S1] Q11. Poovizhi’s team has heights (in cm): 118, 165, 170, 173, 175. What is the median height?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['170 cm', true],
                    ['160.2 cm', false],
                    ['173 cm', false],
                    ['165 cm', false],
                ],
                'solution' => "Step 1: The 5 heights are in ascending order: 118, 165, 170, 173, 175.\nStep 2: The middle value (3rd position) is 170 cm.\nAnswer: 170 cm",
            ],
            [
                'name' => '[Board S1] Q12. A peregrine falcon can reach a speed of 322 kph and a humpback whale 26 kph. Which animal is faster than a cheetah (103 kph) but slower than a spine-tailed swift (170 kph)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Sailfish (109 kph)', true],
                    ['Peregrine falcon (322 kph)', false],
                    ['Humpback whale (26 kph)', false],
                    ['Australian tiger beetle (8 kph)', false],
                ],
                'solution' => "Step 1: Check speeds between 103 kph and 170 kph.\nStep 2: Sailfish has a speed of 109 kph, which satisfies 103 < 109 < 170.\nAnswer: Sailfish (109 kph)",
            ],
            [
                'name' => '[Board S1] Q13. On a cricket over-by-over bar graph where 1 unit = 5 runs, a blue bar reaches 3 units in over 12. How many runs were scored in over 12?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15 runs', true],
                    ['3 runs', false],
                    ['12 runs', false],
                    ['5 runs', false],
                ],
                'solution' => "Step 1: Scale is 1 unit = 5 runs.\nStep 2: Height of bar = 3 units.\nStep 3: Runs scored = 3 × 5 = 15 runs.\nAnswer: 15 runs",
            ],
            [
                'name' => '[Board S1] Q14. In a double bar graph comparing EV registrations across 2022, 2023, and 2024, why are bars placed side by side for each state?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['To easily compare values across years for the same state and across states.', true],
                    ['To add the values of all three years automatically.', false],
                    ['To hide the scale on the vertical axis.', false],
                    ['To show only the median value.', false],
                ],
                'solution' => "Step 1: Clustered (double/multiple) bar graphs place related bars side by side for each category.\nStep 2: This lets us compare changes over time within each state as well as compare different states.\nAnswer: To easily compare values across years for the same state and across states.",
            ],
            [
                'name' => '[Board S1] Q15. City 1 gets about 18 hours of daylight in June and 6 hours in December. City 2 gets about 9 hours in June and 15 hours in December. Which city is in the Southern Hemisphere?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['City 2', true],
                    ['City 1', false],
                    ['Both City 1 and City 2', false],
                    ['Neither city', false],
                ],
                'solution' => "Step 1: In the Southern Hemisphere, December is summer (longest days) and June is winter (shortest days).\nStep 2: City 2 has 15 hours of daylight in December and 9 hours in June, matching the Southern Hemisphere.\nAnswer: City 2",
            ],
            [
                'name' => '[Board S1] Q16. A 7th grade class has a mean height of 145 cm. What can be said about the mean height of another 7th grade section in the same school?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It cannot be determined from the given information.', true],
                    ['It must also be exactly 145 cm.', false],
                    ['It must be greater than 145 cm.', false],
                    ['It must be less than 145 cm.', false],
                ],
                'solution' => "Step 1: Each section has its own set of students with different individual heights.\nStep 2: Knowing the mean of one section does not determine the mean of another section.\nAnswer: It cannot be determined from the given information.",
            ],
            [
                'name' => '[Board S1] Q17. In a survey of 17 students, their heights are arranged in ascending order. Which position gives the median height?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9th student', true],
                    ['8th student', false],
                    ['10th student', false],
                    ['Average of 8th and 9th students', false],
                ],
                'solution' => "Step 1: Total number of students n = 17 (odd).\nStep 2: Middle position = (17 + 1) ÷ 2 = 18 ÷ 2 = 9th position.\nAnswer: 9th student",
            ],
            [
                'name' => '[Board S1] Q18. What is the correct 3-digit code for the number lock puzzle with clues: 265 (1 correct, right place), 271 (1 correct, wrong place), 542 (2 correct, wrong places), 036 (none correct), 064 (1 correct, wrong place)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['415', true],
                    ['451', false],
                    ['245', false],
                    ['514', false],
                ],
                'solution' => "Step 1: From 036 (none correct), digits 0, 3, 6 are ruled out.\nStep 2: From 064 (1 correct, wrong place), 4 is in the code but not in the 3rd place.\nStep 3: From 542 (2 correct, wrong places) and 265 (1 correct, right place): if 2 were right in 265, it would be in 1st place, contradicting 271 (wrong place). So 2 is ruled out, meaning 5 is in 3rd place and 4 is in 1st place (since 4 cannot be 2nd or 3rd).\nStep 4: From 271 (1 correct, wrong place), 2 is out and 7 cannot be 2nd; if 1 is correct, 1 goes in 2nd place.\nStep 5: Check 415: 265 -> 5 in 3rd; 271 -> 1 wrong place; 542 -> 5, 4 wrong places; 036 -> none; 064 -> 4 wrong place.\nAnswer: 415",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): An extreme outlier affects the arithmetic mean much more than it affects the median. Reason (R): The mean uses the actual numerical value of every observation, whereas the median depends only on the middle position(s).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Assertion (A) is true because a very large or very small outlier pulls the mean toward itself, while the median stays near the centre.\nStep 2: Reason (R) is true and explains why: the mean sums all values, whereas the median only looks at the middle rank(s).\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): A score of 0 in an exam or cricket innings must be included when finding the mean. Reason (R): A value of 0 is an actual observation, unlike a blank or "did not participate" entry.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Assertion (A) is true because 0 contributes to the count of observations even though it adds 0 to the sum.\nStep 2: Reason (R) is true and correctly explains A: 0 is recorded data, whereas a missing entry ('—') is not an observation.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Classify the following as statistical or non-statistical questions, and justify your answer: (a) What is the rainfall pattern in Barmer over the year? (b) How many centimetres are there in a metre?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Statistical (rainfall varies across months); (b) Non-statistical (fixed conversion of 100 cm).', true],
                    ['(a) Non-statistical; (b) Statistical.', false],
                    ['Both are statistical questions.', false],
                    ['Both are non-statistical questions.', false],
                ],
                'solution' => "Step 1: For (a), rainfall in Barmer varies from month to month and year to year, so data with variability must be collected -> Statistical question.\nStep 2: For (b), 1 metre is always 100 cm with no variability -> Non-statistical question.\nAnswer: (a) Statistical; (b) Non-statistical.",
            ],
            [
                'name' => '[Board S1] Q22. Parag’s group of 6 friends picked 5, 4, 6, 3, 4, and 8 guavas. Find the mean number of guavas per friend and compare it with Shreyas’s group (mean 6).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Parag’s group mean = 5 guavas; Shreyas’s group has a higher mean by 1 guava.', true],
                    ['Parag’s group mean = 6 guavas; both groups are equal.', false],
                    ['Parag’s group mean = 4 guavas; Shreyas’s group is higher by 2.', false],
                    ['Parag’s group mean = 5.5 guavas; Shreyas’s group is higher by 0.5.', false],
                ],
                'solution' => "Step 1: Sum of guavas in Parag's group = 5 + 4 + 6 + 3 + 4 + 8 = 30.\nStep 2: Mean = 30 ÷ 6 = 5 guavas.\nStep 3: Comparing with Shreyas's group (30 ÷ 5 = 6), Shreyas's group has a higher mean by 6 − 5 = 1 guava.\nAnswer: Parag’s group mean = 5 guavas; Shreyas’s group has a higher mean by 1 guava.",
            ],
            [
                'name' => '[Board S1] Q23. The heights of Yaangba’s 6 teammates (in cm) are 155, 160, 164, 165, 169, and 173. Find the median height.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['164.5 cm', true],
                    ['164 cm', false],
                    ['165 cm', false],
                    ['164.33 cm', false],
                ],
                'solution' => "Step 1: The 6 values are already in ascending order: 155, 160, 164, 165, 169, 173.\nStep 2: Since n = 6 is even, the median is the mean of the 3rd and 4th values: 164 and 165.\nStep 3: Median = (164 + 165) ÷ 2 = 329 ÷ 2 = 164.5 cm.\nAnswer: 164.5 cm",
            ],
            [
                'name' => '[Board S1] Q24. In a series of numbers: 57, 13, 0, 84, —, 51, 27 (where — means missing/not played), find the arithmetic mean.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['38.67', true],
                    ['33.14', false],
                    ['46.4', false],
                    ['39', false],
                ],
                'solution' => "Step 1: Include 0 as a valid observation, and exclude '—' (no value). So there are 6 observations.\nStep 2: Sum = 57 + 13 + 0 + 84 + 51 + 27 = 232.\nStep 3: Mean = 232 ÷ 6 = 38.67 (rounded to two decimal places).\nAnswer: 38.67",
            ],
            [
                'name' => '[Board S1] Q25. The table of skyscraper counts shows Hong Kong has 553, Shenzhen has 367, Dubai has 251, and Mumbai has 86. How many more skyscrapers does Hong Kong have than Dubai and Mumbai combined?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['216', true],
                    ['337', false],
                    ['302', false],
                    ['186', false],
                ],
                'solution' => "Step 1: Add Dubai and Mumbai: 251 + 86 = 337 skyscrapers.\nStep 2: Subtract from Hong Kong: 553 − 337 = 216 skyscrapers.\nAnswer: 216",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. A school’s enrolment over 6 consecutive years was 1555, 1670, 1750, 2013, 2040, and 2126. Find the mean enrolment and the range.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mean = 1859, Range = 571', true],
                    ['Mean = 1859, Range = 471', false],
                    ['Mean = 1880, Range = 571', false],
                    ['Mean = 1850, Range = 571', false],
                ],
                'solution' => "Step 1: Sum of enrolments = 1555 + 1670 + 1750 + 2013 + 2040 + 2126 = 11154.\nStep 2: Mean = 11154 ÷ 6 = 1859.\nStep 3: Range = Maximum − Minimum = 2126 − 1555 = 571.\nAnswer: Mean = 1859, Range = 571",
            ],
            [
                'name' => '[Board S1] Q27. In Cricket Series 2, Shubman scored 23, 7, 10, 52, 18 in 5 matches, and Yashasvi scored 26, 53, 2, —, 15 in 4 matches played. Who had the higher mean score and by how much?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yashasvi had a higher mean (24 runs vs 22 runs) by 2 runs.', true],
                    ['Shubman had a higher mean (22 runs vs 19.2 runs) by 2.8 runs.', false],
                    ['Both had the exact same mean of 22 runs.', false],
                    ['Yashasvi had a higher mean (25 runs vs 22 runs) by 3 runs.', false],
                ],
                'solution' => "Step 1: Shubman's total = 23 + 7 + 10 + 52 + 18 = 110 runs across 5 matches -> Mean = 110 ÷ 5 = 22 runs.\nStep 2: Yashasvi's total = 26 + 53 + 2 + 15 = 96 runs across 4 matches played -> Mean = 96 ÷ 4 = 24 runs.\nStep 3: Difference = 24 − 22 = 2 runs in Yashasvi's favour.\nAnswer: Yashasvi had a higher mean (24 runs vs 22 runs) by 2 runs.",
            ],
            [
                'name' => '[Board S1] Q28. Poovizhi’s team has heights (in cm): 118, 165, 170, 173, 175. Find the mean and median with 118 included, and again after removing the outlier 118.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['With 118: Mean = 160.2 cm, Median = 170 cm; Without 118: Mean = 170.75 cm, Median = 171.5 cm.', true],
                    ['With 118: Mean = 160.2 cm, Median = 165 cm; Without 118: Mean = 170 cm, Median = 171 cm.', false],
                    ['With 118: Mean = 170 cm, Median = 160.2 cm; Without 118: Mean = 171.5 cm, Median = 170.75 cm.', false],
                    ['With 118: Mean = 160.2 cm, Median = 170 cm; Without 118: Mean = 170.75 cm, Median = 173 cm.', false],
                ],
                'solution' => "Step 1: With 118 (5 values): Sum = 801 -> Mean = 801 ÷ 5 = 160.2 cm; Median (3rd value) = 170 cm.\nStep 2: Without 118 (4 values: 165, 170, 173, 175): Sum = 683 -> Mean = 683 ÷ 4 = 170.75 cm.\nStep 3: New median = (170 + 173) ÷ 2 = 171.5 cm.\nStep 4: Notice the mean jumped by 10.55 cm while the median changed by only 1.5 cm.\nAnswer: With 118: Mean = 160.2 cm, Median = 170 cm; Without 118: Mean = 170.75 cm, Median = 171.5 cm.",
            ],
            [
                'name' => '[Board S1] Q29. The birth weights (in kg) of 6 baby boys are 3.2, 3.5, 3.8, 3.1, 3.6, 3.4, and of 6 baby girls are 3.0, 3.3, 3.5, 3.4, 3.2, 3.7. Find the mean birth weight of boys and girls.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Boys mean = 3.43 kg, Girls mean = 3.35 kg (Boys heavier by 0.08 kg).', true],
                    ['Boys mean = 3.35 kg, Girls mean = 3.43 kg.', false],
                    ['Both groups have a mean of 3.40 kg.', false],
                    ['Boys mean = 3.50 kg, Girls mean = 3.30 kg.', false],
                ],
                'solution' => "Step 1: Boys sum = 3.2 + 3.5 + 3.8 + 3.1 + 3.6 + 3.4 = 20.6 kg -> Mean = 20.6 ÷ 6 ≈ 3.43 kg.\nStep 2: Girls sum = 3.0 + 3.3 + 3.5 + 3.4 + 3.2 + 3.7 = 20.1 kg -> Mean = 20.1 ÷ 6 = 3.35 kg.\nStep 3: Difference = 3.43 − 3.35 = 0.08 kg.\nAnswer: Boys mean = 3.43 kg, Girls mean = 3.35 kg.",
            ],
            [
                'name' => '[Board S1] Q30. In a GK quiz, Group 1 scored 65, 72, 78, 79, 82, 62 and Group 2 scored 70, 74, 79, 80, 81, 70. Compare their means and medians.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Group 1: Mean = 73, Median = 75; Group 2: Mean = 75.67, Median = 76.5 (Group 2 is higher in both).', true],
                    ['Group 1: Mean = 75, Median = 73; Group 2: Mean = 76.5, Median = 75.67.', false],
                    ['Group 1: Mean = 73, Median = 78.5; Group 2: Mean = 75.67, Median = 79.', false],
                    ['Both groups have the same mean and median.', false],
                ],
                'solution' => "Step 1: Sort Group 1: 62, 65, 72, 78, 79, 82. Sum = 438 -> Mean = 438 ÷ 6 = 73. Median = (72 + 78) ÷ 2 = 75.\nStep 2: Sort Group 2: 70, 70, 74, 79, 80, 81. Sum = 454 -> Mean = 454 ÷ 6 ≈ 75.67. Median = (74 + 79) ÷ 2 = 76.5.\nStep 3: Group 2 performed better on both mean and median.\nAnswer: Group 1: Mean = 73, Median = 75; Group 2: Mean = 75.67, Median = 76.5.",
            ],
            [
                'name' => '[Board S1] Q31. In an EV registration bar graph, West Bengal had ~11,000 EVs in 2022 and ~43,000 EVs in 2024, while Assam had ~40,000 in 2022 and ~60,000 in 2023. Compare their growth.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['West Bengal grew nearly 4 times from 2022 to 2024 (~32,000 increase), while Assam grew by ~20,000 (1.5 times) from 2022 to 2023.', true],
                    ['Assam grew 4 times while West Bengal grew 1.5 times.', false],
                    ['West Bengal had more EVs than Assam in 2022.', false],
                    ['Both states had identical EV counts in 2022.', false],
                ],
                'solution' => "Step 1: West Bengal increased from ~11,000 (2022) to ~43,000 (2024), an increase of ~32,000, which is nearly 4 times (43,000 ÷ 11,000 ≈ 3.91).\nStep 2: Assam increased from ~40,000 (2022) to ~60,000 (2023), an increase of ~20,000, which is 1.5 times.\nAnswer: West Bengal grew nearly 4 times from 2022 to 2024 (~32,000 increase), while Assam grew by ~20,000 (1.5 times) from 2022 to 2023.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Monthly onion prices (₹/kg) in Yahapur for 12 months are 25, 24, 26, 28, 30, 35, 39, 43, 49, 56, 59, 44. Find the total, mean, minimum, maximum, range, and median price.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Total = 458, Mean = ₹38.17, Min = ₹24, Max = ₹59, Range = ₹35, Median = ₹37.', true],
                    ['Total = 450, Mean = ₹37.50, Min = ₹17, Max = ₹60, Range = ₹43, Median = ₹38.5.', false],
                    ['Total = 458, Mean = ₹38.17, Min = ₹24, Max = ₹59, Range = ₹35, Median = ₹39.', false],
                    ['Total = 458, Mean = ₹37.00, Min = ₹24, Max = ₹59, Range = ₹35, Median = ₹37.', false],
                ],
                'solution' => "Step 1: Sum of 12 prices = 25 + 24 + 26 + 28 + 30 + 35 + 39 + 43 + 49 + 56 + 59 + 44 = 458.\nStep 2: Mean = 458 ÷ 12 = 38.17.\nStep 3: Minimum = 24, Maximum = 59, so Range = 59 − 24 = 35.\nStep 4: Sort ascending: 24, 25, 26, 28, 30, 35, 39, 43, 44, 49, 56, 59.\nStep 5: Median (mean of 6th and 7th values) = (35 + 39) ÷ 2 = 37.\nAnswer: Total = 458, Mean = ₹38.17, Min = ₹24, Max = ₹59, Range = ₹35, Median = ₹37.",
            ],
            [
                'name' => '[Board S1] Q33. Monthly onion prices (₹/kg) in Wahapur are 19, 17, 23, 30, 38, 35, 42, 39, 53, 60, 52, 42. Find its mean, range, and median, and compare price stability with Yahapur (Mean ₹38.17, Range ₹35, Median ₹37).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Wahapur: Mean = ₹37.50, Range = ₹43, Median = ₹38.50; Yahapur has more stable prices (smaller range).', true],
                    ['Wahapur: Mean = ₹38.17, Range = ₹35, Median = ₹37; Wahapur has more stable prices.', false],
                    ['Wahapur: Mean = ₹37.50, Range = ₹43, Median = ₹39; both have equal stability.', false],
                    ['Wahapur: Mean = ₹36.50, Range = ₹40, Median = ₹38; Yahapur is less stable.', false],
                ],
                'solution' => "Step 1: Sum for Wahapur = 19 + 17 + 23 + 30 + 38 + 35 + 42 + 39 + 53 + 60 + 52 + 42 = 450.\nStep 2: Mean = 450 ÷ 12 = ₹37.50.\nStep 3: Min = 17, Max = 60 -> Range = 60 − 17 = ₹43.\nStep 4: Sort ascending: 17, 19, 23, 30, 35, 38, 39, 42, 42, 52, 53, 60 -> Median = (38 + 39) ÷ 2 = ₹38.50.\nStep 5: Wahapur has a slightly lower mean (₹37.50 vs ₹38.17), but Yahapur has a smaller range (₹35 vs ₹43), meaning Yahapur's prices were more stable.\nAnswer: Wahapur: Mean = ₹37.50, Range = ₹43, Median = ₹38.50; Yahapur has more stable prices.",
            ],
            [
                'name' => '[Board S1] Q34. England scored 407/10 in an innings (including 19 extras). If the 11 batters scored 0, 0, 2, 0, 15, 0, 84, 158, 129, 0, 0, calculate the mean and median runs per batter.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Mean = 35.27 runs, Median = 0 runs.', true],
                    ['Mean = 37.00 runs, Median = 2 runs.', false],
                    ['Mean = 35.27 runs, Median = 15 runs.', false],
                    ['Mean = 77.60 runs, Median = 0 runs.', false],
                ],
                'solution' => "Step 1: Total runs scored by the 11 batters = Team total − Extras = 407 − 19 = 388 runs.\nStep 2: Check sum of individual scores: 0 + 0 + 2 + 0 + 15 + 0 + 84 + 158 + 129 + 0 + 0 = 388.\nStep 3: Include all 11 batters (including the six 0s): Mean = 388 ÷ 11 ≈ 35.27 runs.\nStep 4: Sort all 11 scores: 0, 0, 0, 0, 0, 0, 2, 15, 84, 129, 158.\nStep 5: The 6th value (median) is 0 runs.\nAnswer: Mean = 35.27 runs, Median = 0 runs.",
            ],
            [
                'name' => '[Board S1] Q35. The mean weight of 8 sumo wrestlers is 240.38 kg and the mean weight of 12 ballet dancers is 42.42 kg. Find their combined total weights and how many times heavier a typical sumo wrestler is than a ballet dancer.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Sumo total ≈ 1923.04 kg, Ballet total ≈ 509.04 kg; a sumo wrestler is about 5.7 times heavier.', true],
                    ['Sumo total ≈ 1923.04 kg, Ballet total ≈ 509.04 kg; a sumo wrestler is about 3.8 times heavier.', false],
                    ['Sumo total ≈ 2884.56 kg, Ballet total ≈ 339.36 kg; a sumo wrestler is about 8.5 times heavier.', false],
                    ['Sumo total ≈ 1923.04 kg, Ballet total ≈ 509.04 kg; a sumo wrestler is about 10 times heavier.', false],
                ],
                'solution' => "Step 1: Total weight of 8 sumo wrestlers = 8 × 240.38 = 1923.04 kg.\nStep 2: Total weight of 12 ballet dancers = 12 × 42.42 = 509.04 kg.\nStep 3: Ratio of means = 240.38 ÷ 42.42 ≈ 5.67 ≈ 5.7.\nStep 4: Thus, on average, a sumo wrestler is about 5.7 times heavier than a ballet dancer.\nAnswer: Sumo total ≈ 1923.04 kg, Ballet total ≈ 509.04 kg; about 5.7 times heavier.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S1] Q36. Case Study (Pocket Survey): A survey recorded the number of pockets in clothes worn by boys (3, 4, 4, 5, 5, 6, 4, 3, 5, 5) and girls (1, 2, 2, 3, 3, 3, 4, 4, 5, 6, 3, 2, 5). Which statements are true: (i) Boys median is 4.5, (ii) Girls mean is 3.31, (iii) Boys have more pockets on average?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['All three statements (i), (ii), and (iii) are true.', true],
                    ['Only (i) and (ii) are true.', false],
                    ['Only (ii) and (iii) are true.', false],
                    ['Only (i) is true.', false],
                ],
                'solution' => "Step 1: Sort boys' pockets (10): 3, 3, 4, 4, 4, 5, 5, 5, 5, 6. Sum = 44 -> Mean = 4.4. Median = (4 + 5) ÷ 2 = 4.5. Statement (i) is true.\nStep 2: Sort girls' pockets (13): 1, 2, 2, 2, 3, 3, 3, 3, 4, 4, 5, 5, 6. Sum = 43 -> Mean = 43 ÷ 13 ≈ 3.31. Median = 3. Statement (ii) is true.\nStep 3: Boys' mean (4.4) and median (4.5) are both higher than girls' (3.31 and 3). Statement (iii) is true.\nAnswer: All three statements (i), (ii), and (iii) are true.",
            ],
            [
                'name' => '[Board S1] Q37. Case Study (Cricket Over Graph): In a double bar graph comparing Red and Blue teams over 20 overs (1 unit = 5 runs, circle = wicket), Blue scored 15 runs in over 12, and Red’s lowest bar was 2 runs in over 4. If Red scored 8, 12, 10, 2, 15 in overs 1–5, what is Red’s mean runs per over in overs 1–5 and in which over did Red score the least?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Mean = 9.4 runs/over; least runs in over 4 (2 runs).', true],
                    ['Mean = 9.4 runs/over; least runs in over 12 (15 runs).', false],
                    ['Mean = 10.5 runs/over; least runs in over 4 (2 runs).', false],
                    ['Mean = 8.4 runs/over; least runs in over 3 (10 runs).', false],
                ],
                'solution' => "Step 1: Red's runs in overs 1–5 = 8 + 12 + 10 + 2 + 15 = 47 runs.\nStep 2: Mean runs per over = 47 ÷ 5 = 9.4 runs/over.\nStep 3: From the graph data, Red's lowest score was in over 4 with 2 runs.\nAnswer: Mean = 9.4 runs/over; least runs in over 4 (2 runs).",
            ],
            [
                'name' => '[Board S1] Q38. Case Study (Aditi’s Sudoku Times): Aditi recorded her Sudoku solving times (in seconds). In Week 1 (9 games): 420, 390, 360, 380, 350, 340, 360, 320, 320. In Week 2 (8 games): 310, 300, 290, 280, 270, 260, 270, 250. Find the mean and median for both weeks and state whether she improved.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Week 1: Mean = 360 s, Median = 360 s; Week 2: Mean = 278.75 s, Median = 275 s; Yes, she became much faster.', true],
                    ['Week 1: Mean = 350 s, Median = 360 s; Week 2: Mean = 275 s, Median = 278.75 s; No improvement.', false],
                    ['Week 1: Mean = 360 s, Median = 350 s; Week 2: Mean = 280 s, Median = 275 s; She became slower.', false],
                    ['Week 1: Mean = 360 s, Median = 360 s; Week 2: Mean = 278.75 s, Median = 270 s; Yes, she improved.', false],
                ],
                'solution' => "Step 1: Week 1 sorted (9): 320, 320, 340, 350, 360, 360, 380, 390, 420. Sum = 3240 -> Mean = 3240 ÷ 9 = 360 s. Median (5th) = 360 s.\nStep 2: Week 2 sorted (8): 250, 260, 270, 270, 280, 290, 300, 310. Sum = 2230 -> Mean = 2230 ÷ 8 = 278.75 s. Median = (270 + 280) ÷ 2 = 275 s.\nStep 3: Both her mean and median solving times dropped by over 80 seconds, showing clear improvement.\nAnswer: Week 1: Mean = 360 s, Median = 360 s; Week 2: Mean = 278.75 s, Median = 275 s; Yes, she became much faster.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Connecting the Dots…, Board Set-1',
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
