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

class Class7MathsPart2Chapter5ConnectingTheDotsBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Which ancient Indian astronomer used the term sāmya (1039 CE) for the arithmetic mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Śrīpati', true],
                    ['Brahmagupta', false],
                    ['Mahāvīrācārya', false],
                    ['Gaṇeṣa', false],
                ],
                'solution' => "Step 1: Śrīpati (1039 CE) used the Sanskrit term 'sāmya' for the mean.\nStep 2: Gaṇeṣa (1545 CE) and Bhāskarācārya (1150 CE) used 'samamiti'.\nAnswer: Śrīpati",
            ],
            [
                'name' => '[Board S4] Q2. What is the arithmetic mean of the first 6 odd natural numbers (1, 3, 5, 7, 9, 11)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['7', false],
                    ['36', false],
                ],
                'solution' => "Step 1: Sum = 1 + 3 + 5 + 7 + 9 + 11 = 36.\nStep 2: Mean = 36 ÷ 6 = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S4] Q3. Find the median of: 31, 18, 25, 42, 19, 27, 35.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['27', true],
                    ['25', false],
                    ['31', false],
                    ['19', false],
                ],
                'solution' => "Step 1: Arrange in ascending order: 18, 19, 25, 27, 31, 35, 42.\nStep 2: For 7 numbers, the 4th value is the median = 27.\nAnswer: 27",
            ],
            [
                'name' => '[Board S4] Q4. What is the range of the scores 12, 18, 25, 9, 34, 21?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25', true],
                    ['22', false],
                    ['19.83', false],
                    ['26', false],
                ],
                'solution' => "Step 1: Maximum = 34, Minimum = 9.\nStep 2: Range = 34 − 9 = 25.\nAnswer: 25",
            ],
            [
                'name' => '[Board S4] Q5. Which of the following is a statistical statement?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The mean birth weight of baby boys in the ward is 3.43 kg.', true],
                    ['Every square has four right angles.', false],
                    ['Water boils at 100°C at sea level.', false],
                    ['23 + 17 = 40.', false],
                ],
                'solution' => "Step 1: A statistical statement summarizes collected numerical data (here, birth weights of a group of baby boys).\nStep 2: The others are geometric, physical, or arithmetic facts.\nAnswer: The mean birth weight of baby boys in the ward is 3.43 kg.",
            ],
            [
                'name' => '[Board S4] Q6. In a data set of 8 observations, the sum is 104. What is the mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13', true],
                    ['12', false],
                    ['14', false],
                    ['16', false],
                ],
                'solution' => "Step 1: Mean = Sum ÷ Count = 104 ÷ 8 = 13.\nAnswer: 13",
            ],
            [
                'name' => '[Board S4] Q7. If a data set has 20 observations arranged in ascending order, which positions are averaged to find the median?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10th and 11th observations', true],
                    ['9th and 10th observations', false],
                    ['11th and 12th observations', false],
                    ['10th observation only', false],
                ],
                'solution' => "Step 1: For an even count n = 20, the middle positions are n/2 = 10th and (n/2 + 1) = 11th.\nAnswer: 10th and 11th observations",
            ],
            [
                'name' => '[Board S4] Q8. On a cricket over graph, a small circle is drawn above a bar. What does this circle represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A wicket fell in that over.', true],
                    ['A six was hit in that over.', false],
                    ['Zero runs were scored.', false],
                    ['The match ended.', false],
                ],
                'solution' => "Step 1: In the textbook's cricket over-by-over bar graph, circles indicate wickets fallen in that over.\nAnswer: A wicket fell in that over.",
            ],
            [
                'name' => '[Board S4] Q9. Which of the following speeds is the fastest?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Peregrine falcon (322 kph)', true],
                    ['Spine-tailed swift (170 kph)', false],
                    ['Sailfish (109 kph)', false],
                    ['Cheetah (103 kph)', false],
                ],
                'solution' => "Step 1: Compare speeds: 322 > 170 > 109 > 103.\nStep 2: The peregrine falcon is the fastest at 322 kph.\nAnswer: Peregrine falcon (322 kph)",
            ],
            [
                'name' => '[Board S4] Q10. In a bar graph of EV registrations, which state had ~40,000 registrations in 2022 and ~60,000 in 2023?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Assam', true],
                    ['West Bengal', false],
                    ['Gujarat', false],
                    ['Delhi', false],
                ],
                'solution' => "Step 1: Assam's EV registrations rose from ~40,000 in 2022 to ~60,000 in 2023.\nAnswer: Assam",
            ],
            [
                'name' => '[Board S4] Q11. A data set has values 10, 20, 30, 40, 50. If 100 is added as a 6th value, what happens to the mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It increases from 30 to 41.67.', true],
                    ['It stays at 30.', false],
                    ['It decreases to 25.', false],
                    ['It increases to 50.', false],
                ],
                'solution' => "Step 1: Original mean = (10+20+30+40+50) ÷ 5 = 150 ÷ 5 = 30.\nStep 2: New sum = 150 + 100 = 250 -> New mean = 250 ÷ 6 ≈ 41.67.\nAnswer: It increases from 30 to 41.67.",
            ],
            [
                'name' => '[Board S4] Q12. For the same data set (10, 20, 30, 40, 50), when 100 is added, what happens to the median?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It increases from 30 to 35.', true],
                    ['It increases from 30 to 41.67.', false],
                    ['It stays at 30.', false],
                    ['It increases to 40.', false],
                ],
                'solution' => "Step 1: Original median (3rd of 5) = 30.\nStep 2: With 100 added: 10, 20, 30, 40, 50, 100 -> New median = (30 + 40) ÷ 2 = 35.\nAnswer: It increases from 30 to 35.",
            ],
            [
                'name' => '[Board S4] Q13. In a survey of 12 students, 3 students forgot to submit their height ('."'—'".'). By what number should the sum of the submitted heights be divided to find the mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['12', false],
                    ['3', false],
                    ['15', false],
                ],
                'solution' => "Step 1: Only 12 − 3 = 9 students have recorded heights; '—' means no value.\nStep 2: Divide the sum of the 9 recorded heights by 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S4] Q14. City 1 gets 18 hours of daylight in June and 6 hours in December. What is its mean daylight duration for these two extreme months?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 hours', true],
                    ['10 hours', false],
                    ['14 hours', false],
                    ['9 hours', false],
                ],
                'solution' => "Step 1: Mean = (18 + 6) ÷ 2 = 24 ÷ 2 = 12 hours.\nAnswer: 12 hours",
            ],
            [
                'name' => '[Board S4] Q15. If the range of a data set is 0, what must be true about all the values in the data set?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['All values are identical.', true],
                    ['All values are zero.', false],
                    ['There is only one value equal to 10.', false],
                    ['The mean is 0.', false],
                ],
                'solution' => "Step 1: Range = Maximum − Minimum = 0 implies Maximum = Minimum.\nStep 2: Therefore, every value in the data set must be equal.\nAnswer: All values are identical.",
            ],
            [
                'name' => '[Board S4] Q16. A student scored 70, 80, 90 in three tests. What must she score in the 4th test to achieve a mean of 85?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100', true],
                    ['95', false],
                    ['90', false],
                    ['85', false],
                ],
                'solution' => "Step 1: Desired total for 4 tests = 85 × 4 = 340.\nStep 2: Current sum = 70 + 80 + 90 = 240.\nStep 3: Required 4th score = 340 − 240 = 100.\nAnswer: 100",
            ],
            [
                'name' => '[Board S4] Q17. In the 3-digit lock puzzle (code 415), which clue tells you that two digits from {5, 4, 2} are in the code, both in wrong places?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Clue 542', true],
                    ['Clue 265', false],
                    ['Clue 271', false],
                    ['Clue 036', false],
                ],
                'solution' => "Step 1: Clue 542 states '2 correct digits, both in wrong places'.\nAnswer: Clue 542",
            ],
            [
                'name' => '[Board S4] Q18. What is the mean of 0, 0, 0, 0, 25?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['25', false],
                    ['0', false],
                    ['6.25', false],
                ],
                'solution' => "Step 1: Sum = 0 + 0 + 0 + 0 + 25 = 25.\nStep 2: Count = 5 (zeros are included).\nStep 3: Mean = 25 ÷ 5 = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): In a double bar graph, choosing a clear scale (such as 1 unit = 5 runs or 1 unit = 10,000 EVs) is essential before reading values. Reason (R): The height of a bar represents a quantity only when multiplied by the scale on the axis.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Assertion (A) is true because without the scale we cannot read actual values from bar heights.\nStep 2: Reason (R) is true and explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): If a data set has 29 observations, the median is always the 15th observation after sorting. Reason (R): For any odd number of observations n, the median is at the (n + 1)/2-th position.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: (29 + 1) ÷ 2 = 15th observation.\nStep 2: Both A and R are true and R correctly explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. The mean of 5 numbers is 18. If one number is removed, the mean becomes 16. Find the removed number.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['26', true],
                    ['20', false],
                    ['24', false],
                    ['18', false],
                ],
                'solution' => "Step 1: Sum of 5 numbers = 5 × 18 = 90.\nStep 2: Sum of 4 numbers = 4 × 16 = 64.\nStep 3: Removed number = 90 − 64 = 26.\nAnswer: 26",
            ],
            [
                'name' => '[Board S4] Q22. Find the mean and median of the first 5 whole numbers (0, 1, 2, 3, 4).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Mean = 2, Median = 2', true],
                    ['Mean = 2.5, Median = 2', false],
                    ['Mean = 2, Median = 3', false],
                    ['Mean = 3, Median = 3', false],
                ],
                'solution' => "Step 1: First 5 whole numbers are 0, 1, 2, 3, 4 (sorted).\nStep 2: Mean = (0 + 1 + 2 + 3 + 4) ÷ 5 = 10 ÷ 5 = 2.\nStep 3: Median (3rd value) = 2.\nAnswer: Mean = 2, Median = 2",
            ],
            [
                'name' => '[Board S4] Q23. Why is the median often preferred over the mean when reporting household incomes or property prices in a city?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because a few extremely high values (outliers) pull the mean upward, whereas the median reflects the typical middle value.', true],
                    ['Because the median is always larger than the mean.', false],
                    ['Because the mean cannot be calculated for money.', false],
                    ['Because the median ignores all middle values.', false],
                ],
                'solution' => "Step 1: Incomes and property prices often have a few extraordinarily high outliers.\nStep 2: These outliers inflate the mean, making it unrepresentative of a typical household.\nStep 3: The median is resistant to extreme outliers.\nAnswer: Because a few extremely high outliers pull the mean upward, whereas the median reflects the typical middle value.",
            ],
            [
                'name' => '[Board S4] Q24. On a bar graph, Mumbai has 86 skyscrapers and Dubai has 251. How many times (to the nearest whole number) as many skyscrapers does Dubai have compared to Mumbai?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['About 3 times', true],
                    ['About 2 times', false],
                    ['About 4 times', false],
                    ['About 5 times', false],
                ],
                'solution' => "Step 1: Divide 251 by 86: 251 ÷ 86 ≈ 2.92.\nStep 2: Rounding to the nearest whole number gives about 3 times.\nAnswer: About 3 times",
            ],
            [
                'name' => '[Board S4] Q25. Explain the difference between 0 and ‘—’ (dash) in a data table using an example from cricket.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['0 means a batter batted and scored zero runs (counted in mean/median), whereas — means the batter did not bat (not counted).', true],
                    ['Both 0 and — are treated identically as 0.', false],
                    ['— means the batter scored 10 runs, whereas 0 means out.', false],
                    ['0 is excluded from the mean, whereas — is included.', false],
                ],
                'solution' => "Step 1: A score of 0 is an actual observation (batter played and scored 0), so it must be included in the count.\nStep 2: A dash '—' indicates no observation exists (batter did not bat), so it is excluded from the count.\nAnswer: 0 means batted and scored zero runs (counted), whereas — means did not bat (not counted).",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. A student’s marks in 6 subjects are 74, 82, 68, 90, 76, and 84. Find the mean, median, and range of her marks.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mean = 79, Median = 79, Range = 22.', true],
                    ['Mean = 79, Median = 80, Range = 22.', false],
                    ['Mean = 78, Median = 79, Range = 20.', false],
                    ['Mean = 80, Median = 79, Range = 22.', false],
                ],
                'solution' => "Step 1: Sort ascending: 68, 74, 76, 82, 84, 90.\nStep 2: Sum = 474 -> Mean = 474 ÷ 6 = 79.\nStep 3: Median = (76 + 82) ÷ 2 = 158 ÷ 2 = 79.\nStep 4: Range = 90 − 68 = 22.\nAnswer: Mean = 79, Median = 79, Range = 22.",
            ],
            [
                'name' => '[Board S4] Q27. The weights (in kg) of 5 boxes are 12, 15, 18, 20, and 35. Find the mean and median. If the heaviest box (35 kg) is replaced by 15 kg, find the new mean and median.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Original: Mean = 20 kg, Median = 18 kg; New: Mean = 16 kg, Median = 15 kg.', true],
                    ['Original: Mean = 18 kg, Median = 20 kg; New: Mean = 16 kg, Median = 18 kg.', false],
                    ['Original: Mean = 20 kg, Median = 18 kg; New: Mean = 15 kg, Median = 16 kg.', false],
                    ['Original: Mean = 22 kg, Median = 18 kg; New: Mean = 16 kg, Median = 15 kg.', false],
                ],
                'solution' => "Step 1: Original: Sum = 100 -> Mean = 100 ÷ 5 = 20 kg; Median (3rd) = 18 kg.\nStep 2: New sorted list: 12, 15, 15, 18, 20.\nStep 3: New sum = 80 -> New mean = 80 ÷ 5 = 16 kg; New median (3rd) = 15 kg.\nAnswer: Original: Mean = 20 kg, Median = 18 kg; New: Mean = 16 kg, Median = 15 kg.",
            ],
            [
                'name' => '[Board S4] Q28. In a school survey of 10 boys and 13 girls, boys had a total of 44 pockets and girls had a total of 43 pockets. Find the mean number of pockets for boys, for girls, and for all 23 students combined.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Boys mean = 4.4, Girls mean ≈ 3.31, Combined mean ≈ 3.78.', true],
                    ['Boys mean = 4.4, Girls mean ≈ 3.31, Combined mean = 3.85.', false],
                    ['Boys mean = 4.0, Girls mean = 3.3, Combined mean = 3.65.', false],
                    ['Boys mean = 4.4, Girls mean = 3.5, Combined mean = 3.9.', false],
                ],
                'solution' => "Step 1: Boys mean = 44 ÷ 10 = 4.4 pockets.\nStep 2: Girls mean = 43 ÷ 13 ≈ 3.31 pockets.\nStep 3: Combined total = 44 + 43 = 87 pockets across 10 + 13 = 23 students -> Combined mean = 87 ÷ 23 ≈ 3.78 pockets.\nAnswer: Boys mean = 4.4, Girls mean ≈ 3.31, Combined mean ≈ 3.78.",
            ],
            [
                'name' => '[Board S4] Q29. Using the EV registration numbers for Delhi (62,000; 74,000; 81,000) and West Bengal (11,000; 25,000; 43,000) for 2022–2024, find the range and mean for both states.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Delhi: Mean = 72,333.33, Range = 19,000; West Bengal: Mean = 26,333.33, Range = 32,000.', true],
                    ['Delhi: Mean = 74,000, Range = 12,000; West Bengal: Mean = 25,000, Range = 18,000.', false],
                    ['Delhi: Mean = 72,333.33, Range = 32,000; West Bengal: Mean = 26,333.33, Range = 19,000.', false],
                    ['Delhi: Mean = 70,000, Range = 19,000; West Bengal: Mean = 27,000, Range = 32,000.', false],
                ],
                'solution' => "Step 1: Delhi: Mean = (62,000 + 74,000 + 81,000) ÷ 3 = 72,333.33; Range = 81,000 − 62,000 = 19,000.\nStep 2: West Bengal: Mean = (11,000 + 25,000 + 43,000) ÷ 3 = 26,333.33; Range = 43,000 − 11,000 = 32,000.\nAnswer: Delhi: Mean = 72,333.33, Range = 19,000; West Bengal: Mean = 26,333.33, Range = 32,000.",
            ],
            [
                'name' => '[Board S4] Q30. A cricketer’s scores in 7 innings are 45, 0, 72, 18, 0, 56, 33. Find his mean score, median score, and range.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mean = 32, Median = 33, Range = 72.', true],
                    ['Mean = 44.8, Median = 45, Range = 72.', false],
                    ['Mean = 32, Median = 18, Range = 54.', false],
                    ['Mean = 33, Median = 32, Range = 72.', false],
                ],
                'solution' => "Step 1: Sort ascending: 0, 0, 18, 33, 45, 56, 72.\nStep 2: Sum = 224 -> Mean = 224 ÷ 7 = 32.\nStep 3: Median (4th value) = 33.\nStep 4: Range = 72 − 0 = 72.\nAnswer: Mean = 32, Median = 33, Range = 72.",
            ],
            [
                'name' => '[Board S4] Q31. In a 3-digit lock puzzle with clues 265 (1 right, right place), 271 (1 right, wrong place), 542 (2 right, wrong places), 036 (none right), 064 (1 right, wrong place), explain why 5 must be in the units place.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['From 036, 6 is ruled out; from 265 and 271, 2 is ruled out; thus in 265 the only remaining digit 5 must be in the right (units) place.', true],
                    ['Because 5 is the largest digit in 265.', false],
                    ['Because 542 puts 5 in the hundreds place.', false],
                    ['Because 064 has 4 in the units place.', false],
                ],
                'solution' => "Step 1: Clue 036 eliminates 6.\nStep 2: Comparing 265 (1 right, right place) and 271 (1 right, wrong place), 2 cannot be in the 1st place in both, so 2 is eliminated.\nStep 3: Therefore, in 265, only 5 remains, and since it is in the 'right place', 5 must be in the units place.\nAnswer: From 036, 6 is out; from 265 and 271, 2 is out; so in 265, 5 must be in the units place.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Compare the monthly onion prices of Yahapur (mean ₹38.17, median ₹37, min ₹24, max ₹59) and Wahapur (mean ₹37.50, median ₹38.50, min ₹17, max ₹60). Answer: (a) Which town has a lower mean price? (b) Which town has a lower median price? (c) Which town has more consistent prices and why?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Wahapur (₹37.50 < ₹38.17); (b) Yahapur (₹37 < ₹38.50); (c) Yahapur is more consistent (smaller range ₹35 vs ₹43).', true],
                    ['(a) Yahapur; (b) Wahapur; (c) Wahapur is more consistent.', false],
                    ['(a) Wahapur; (b) Wahapur; (c) Yahapur is more consistent.', false],
                    ['(a) Yahapur; (b) Yahapur; (c) Both have equal consistency.', false],
                ],
                'solution' => "Step 1: (a) Comparing means: Wahapur (₹37.50) < Yahapur (₹38.17), so Wahapur has the lower mean.\nStep 2: (b) Comparing medians: Yahapur (₹37) < Wahapur (₹38.50), so Yahapur has the lower median.\nStep 3: (c) Yahapur's range = 59 − 24 = ₹35, while Wahapur's range = 60 − 17 = ₹43. Since ₹35 < ₹43, Yahapur has more consistent prices.\nAnswer: (a) Wahapur; (b) Yahapur; (c) Yahapur is more consistent (smaller range ₹35 vs ₹43).",
            ],
            [
                'name' => '[Board S4] Q33. The mean of 8 observations is 25. If one observation 11 is replaced by 35, and another observation 19 is removed completely, find the new mean of the remaining 7 observations.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['29.29 (approx)', true],
                    ['28.00', false],
                    ['25.00', false],
                    ['31.43', false],
                ],
                'solution' => "Step 1: Original sum of 8 observations = 8 × 25 = 200.\nStep 2: Replace 11 with 35: sum changes by +24 -> 200 + 24 = 224.\nStep 3: Remove 19: new sum = 224 − 19 = 205.\nStep 4: Remaining count = 8 − 1 = 7.\nStep 5: New mean = 205 ÷ 7 ≈ 29.29.\nAnswer: 29.29 (approx)",
            ],
            [
                'name' => '[Board S4] Q34. A class recorded the number of hours spent on homework in a week by 11 students: 4, 6, 8, 5, 7, 6, 9, 5, 6, 8, 24. Find the mean, median, and range. Explain which measure (mean or median) better represents a typical student’s homework hours.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Mean = 8 hours, Median = 6 hours, Range = 20 hours; Median (6 hours) better represents a typical student because 24 is an outlier.', true],
                    ['Mean = 6 hours, Median = 8 hours, Range = 20 hours; Mean is better.', false],
                    ['Mean = 8 hours, Median = 7 hours, Range = 19 hours; Mean is better.', false],
                    ['Mean = 7.5 hours, Median = 6 hours, Range = 20 hours; Range is better.', false],
                ],
                'solution' => "Step 1: Sort ascending: 4, 5, 5, 6, 6, 6, 7, 8, 8, 9, 24.\nStep 2: Sum = 88 -> Mean = 88 ÷ 11 = 8 hours.\nStep 3: Median (6th of 11 values) = 6 hours.\nStep 4: Range = 24 − 4 = 20 hours.\nStep 5: Ten out of 11 students spend 4 to 9 hours, so the median (6 hours) represents the group much better than the mean (8 hours), which is pulled up by 24.\nAnswer: Mean = 8 hours, Median = 6 hours, Range = 20 hours; Median is better.",
            ],
            [
                'name' => '[Board S4] Q35. On a double bar graph of animal speeds (Peregrine falcon 322, Spine-tailed swift 170, Sailfish 109, Cheetah 103, Humpback whale 26, Tiger beetle 8 kph), answer: (a) Which animal is closest in speed to the cheetah? (b) What is the difference between the fastest bird and fastest land animal? (c) What is the median speed of all 6 animals?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Sailfish (109 kph); (b) 219 kph (322 − 103); (c) 106 kph.', true],
                    ['(a) Spine-tailed swift; (b) 152 kph; (c) 109 kph.', false],
                    ['(a) Sailfish (109 kph); (b) 219 kph; (c) 123 kph.', false],
                    ['(a) Humpback whale; (b) 296 kph; (c) 103 kph.', false],
                ],
                'solution' => "Step 1: (a) Sailfish (109 kph) is only 6 kph faster than the cheetah (103 kph).\nStep 2: (b) Fastest bird (Peregrine falcon, 322 kph) − Fastest land animal (Cheetah, 103 kph) = 219 kph.\nStep 3: (c) Sorted speeds: 8, 26, 103, 109, 170, 322 -> Median = (103 + 109) ÷ 2 = 106 kph.\nAnswer: (a) Sailfish (109 kph); (b) 219 kph; (c) 106 kph.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S4] Q36. Case Study (Water Consumption): A household’s daily water use (in litres) for drinking and cooking over 8 days was: 3.09, 5.20, 8.40, 10.50, 12.00, 14.80, 16.51, 20.50. Find the range, median, and mean.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Range = 17.41 L, Median = 11.25 L, Mean = 11.38 L (approx).', true],
                    ['Range = 17.41 L, Median = 10.50 L, Mean = 11.38 L.', false],
                    ['Range = 16.41 L, Median = 11.25 L, Mean = 12.00 L.', false],
                    ['Range = 17.41 L, Median = 12.00 L, Mean = 10.50 L.', false],
                ],
                'solution' => "Step 1: Range = 20.50 − 3.09 = 17.41 L.\nStep 2: Median (mean of 4th and 5th sorted values) = (10.50 + 12.00) ÷ 2 = 11.25 L.\nStep 3: Sum = 91.00 L -> Mean = 91.00 ÷ 8 = 11.375 ≈ 11.38 L.\nAnswer: Range = 17.41 L, Median = 11.25 L, Mean = 11.38 L.",
            ],
            [
                'name' => '[Board S4] Q37. Case Study (Birth Weights): In a hospital, 6 baby boys had mean weight 3.43 kg (total 20.6 kg) and 6 baby girls had mean weight 3.35 kg (total 20.1 kg). What is the combined mean weight of all 12 babies?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['3.39 kg (approx)', true],
                    ['3.43 kg', false],
                    ['3.35 kg', false],
                    ['3.45 kg', false],
                ],
                'solution' => "Step 1: Total weight of all 12 babies = 20.6 + 20.1 = 40.7 kg.\nStep 2: Combined mean = 40.7 ÷ 12 ≈ 3.39 kg.\nAnswer: 3.39 kg (approx)",
            ],
            [
                'name' => '[Board S4] Q38. Case Study (EV Growth): Gujarat recorded 69,000 (2022), 89,000 (2023), 78,000 (2024) EVs, while Delhi recorded 62,000 (2022), 74,000 (2023), 81,000 (2024). Compare their 3-year totals and identify which state showed steady year-on-year growth.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Gujarat total = 2,36,000; Delhi total = 2,17,000; Delhi showed steady year-on-year growth.', true],
                    ['Gujarat total = 2,17,000; Delhi total = 2,36,000; Gujarat showed steady growth.', false],
                    ['Both states had equal 3-year totals.', false],
                    ['Gujarat showed steady year-on-year growth in all 3 years.', false],
                ],
                'solution' => "Step 1: Gujarat total = 69,000 + 89,000 + 78,000 = 2,36,000 (dropped in 2024).\nStep 2: Delhi total = 62,000 + 74,000 + 81,000 = 2,17,000 (increased every year: 62k -> 74k -> 81k).\nStep 3: Delhi showed steady year-on-year growth.\nAnswer: Gujarat total = 2,36,000; Delhi total = 2,17,000; Delhi showed steady year-on-year growth.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Connecting the Dots…, Board Set-4',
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
