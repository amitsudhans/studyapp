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

class Class8MathsPart2Chapter5TalesByDotsAndLinesBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. The arithmetic mean of 10, 10, 11, 17 is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['10', false],
                    ['11', false],
                    ['13', false],
                ],
                'solution' => "Step 1: Mean = (10 + 10 + 11 + 17) / 4 = 48 / 4 = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S4] Q2. What is the sum of the first 50 odd numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2500', true],
                    ['1250', false],
                    ['2550', false],
                    ['5000', false],
                ],
                'solution' => "Step 1: Sum of first n odd numbers = n² ⇒ 50² = 2500.\nAnswer: 2500",
            ],
            [
                'name' => '[Board S4] Q3. What is the sum of the first 50 multiples of 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5100', true],
                    ['2550', false],
                    ['5000', false],
                    ['10200', false],
                ],
                'solution' => "Step 1: 4 × (1 + 2 + ... + 50) = 4 × 1275 = 5100.\nAnswer: 5100",
            ],
            [
                'name' => '[Board S4] Q4. If every value in a collection has 2 subtracted from it, the mean:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Decreases by 2', true],
                    ['Increases by 2', false],
                    ['Increases by 2n', false],
                    ['Stays the same', false],
                ],
                'solution' => "Step 1: Subtracting 2 from every value shifts the mean by −2 (decreases by 2).\nAnswer: Decreases by 2",
            ],
            [
                'name' => '[Board S4] Q5. When a value less than the median is included in a sorted data set, the median:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Decreases (or moves toward smaller values / stays tied)', true],
                    ['Always increases', false],
                    ['Always equals 0', false],
                    ['Doubles', false],
                ],
                'solution' => "Step 1: Adding a value smaller than the median shifts the middle position leftward toward smaller values.\nAnswer: Decreases (or moves toward smaller values / stays tied)",
            ],
            [
                'name' => '[Board S4] Q6. For the data 8, 10, 19, 23, 26, 34, 40, 41, 41, 48, 51, 55, 70, 84, 91, 92, what is the 9th value?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['41', true],
                    ['40', false],
                    ['48', false],
                    ['51', false],
                ],
                'solution' => "Step 1: Counting from the left: 8th = 41 and 9th = 41.\nAnswer: 41",
            ],
            [
                'name' => '[Board S4] Q7. In the data 12, 47, 8, 73, 18, 35, 39, 8, 29, 25, p, if the median is 29, which value of p works?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['29', true],
                    ['10', false],
                    ['73', false],
                    ['100', false],
                ],
                'solution' => "Step 1: Sort the 10 known values: 8, 8, 12, 18, 25, 29, 35, 39, 47, 73.\nStep 2: When p = 29, the 11 sorted numbers are 8, 8, 12, 18, 25, 29, 29, 35, 39, 47, 73, and the middle (6th) value is 29.\nAnswer: 29",
            ],
            [
                'name' => '[Board S4] Q8. In a spreadsheet, what is the cell address of the box in column E and row 5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['E5', true],
                    ['5E', false],
                    ['B5', false],
                    ['E2', false],
                ],
                'solution' => "Step 1: Spreadsheet cell addresses write the column letter first, followed by the row number: E5.\nAnswer: E5",
            ],
            [
                'name' => '[Board S4] Q9. Which spreadsheet expression represents the range of cells from B3 to G3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['B3:G3', true],
                    ['B3-G3', false],
                    ['B3+G3', false],
                    ['B3/G3', false],
                ],
                'solution' => "Step 1: Spreadsheets use a colon (:) to denote a contiguous range: B3:G3.\nAnswer: B3:G3",
            ],
            [
                'name' => '[Board S4] Q10. Why do we check how data was produced before drawing strong conclusions from a graph?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['To understand scope, possible bias, or limitations', true],
                    ['To ignore missing data', false],
                    ['To change the numbers arbitrarily', false],
                    ['Because graphs never have scales', false],
                ],
                'solution' => "Step 1: Checking data collection methods reveals the scope, sample size, possible bias, and limitations of the graph.\nAnswer: To understand scope, possible bias, or limitations",
            ],
            [
                'name' => '[Board S4] Q11. In the monthly maximum temperature graph, around what value is Kerala’s monthly maximum temperature in July?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['About 29°C', true],
                    ['About 19°C', false],
                    ['About 38°C', false],
                    ['About 40°C', false],
                ],
                'solution' => "Step 1: During the monsoon in July, Kerala’s monthly maximum temperature dips slightly to around 29°C.\nAnswer: About 29°C",
            ],
            [
                'name' => '[Board S4] Q12. In the monthly maximum temperature graph, when does Punjab’s temperature line cross above Kerala’s line?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Around April', true],
                    ['Around August', false],
                    ['Around November', false],
                    ['Never', false],
                ],
                'solution' => "Step 1: Punjab’s monthly maximum temperature rises rapidly in spring and crosses above Kerala’s line around April.\nAnswer: Around April",
            ],
            [
                'name' => '[Board S4] Q13. In the space object launches graph (2012–2024), what does a steeper upward line segment between two consecutive years indicate?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A larger increase over that year', true],
                    ['A smaller increase', false],
                    ['A decrease to zero', false],
                    ['Constant values', false],
                ],
                'solution' => "Step 1: A steeper upward slope indicates a larger year-over-year increase.\nAnswer: A larger increase over that year",
            ],
            [
                'name' => '[Board S4] Q14. In the coastal rainfall graphs, which city shows a peak in November around 350 mm on the east-coast chart?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rameswaram', true],
                    ['Kovalam', false],
                    ['Mumbai', false],
                    ['Udupi', false],
                ],
                'solution' => "Step 1: Rameswaram (on the east coast) peaks in November around 350 mm due to the northeast monsoon.\nAnswer: Rameswaram",
            ],
            [
                'name' => '[Board S4] Q15. In the average rainy days table, which city among Mangaluru, Port Blair, and Rameswaram has the lowest average rainy days in June (0.4)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rameswaram', true],
                    ['Mangaluru', false],
                    ['Port Blair', false],
                    ['All three are equal', false],
                ],
                'solution' => "Step 1: In June, Rameswaram averages just 0.4 rainy days, whereas Mangaluru and Port Blair are in peak monsoon.\nAnswer: Rameswaram",
            ],
            [
                'name' => '[Board S4] Q16. In the “Wheat vs Rice” infographic, a value near 0 indicates:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['More balanced preference between rice and wheat', true],
                    ['Exclusive wheat consumption', false],
                    ['Exclusive rice consumption', false],
                    ['No food consumed', false],
                ],
                'solution' => "Step 1: On the −100 (wheat) to +100 (rice) scale, values near 0 indicate balanced consumption of both grains.\nAnswer: More balanced preference between rice and wheat",
            ],
            [
                'name' => '[Board S4] Q17. On Manoj’s daily activity strip, each full day of 24 hours is divided into:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['48 intervals of 30 minutes', true],
                    ['12 intervals of 2 hours', false],
                    ['24 intervals of 1 hour', false],
                    ['60 intervals of 24 minutes', false],
                ],
                'solution' => "Step 1: 24 hours = 48 intervals of 30 minutes each.\nAnswer: 48 intervals of 30 minutes",
            ],
            [
                'name' => '[Board S4] Q18. According to the “Night sleep across ages” graph, typical daily night sleep hours for Indians:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Decrease from around 9.5 hours at age 6 to around 8 hours in middle adulthood, then rise slightly after 50', true],
                    ['Stay at 12 hours from age 6 to 75', false],
                    ['Drop to 2 hours at age 30', false],
                    ['Increase linearly from 6 to 75', false],
                ],
                'solution' => "Step 1: Night sleep drops from ~9.5 hours in childhood (age 6) to ~8 hours in middle adulthood, then increases slightly after age 50.\nAnswer: Decrease from around 9.5 hours at age 6 to around 8 hours in middle adulthood, then rise slightly after 50",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): A collection of numbers has a unique mean as its distance-balance point.\nReason (R): For any point other than the mean, the sum of distances on one side strictly exceeds the sum of distances on the other side.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why only one point balances left and right distance sums.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): In the monthly births line graph in India, 2M is above 1.5M on the vertical axis.\nReason (R): 2 million is greater than 1.5 million.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Since values increase upward along the vertical axis and 2 million > 1.5 million, 2M is placed above 1.5M.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Find the mean of 2, 6, 10, 12.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['7.5', true],
                    ['7', false],
                    ['8', false],
                    ['10', false],
                ],
                'solution' => "Step 1: Mean = (2 + 6 + 10 + 12) / 4 = 30 / 4 = 7.5.\nAnswer: 7.5",
            ],
            [
                'name' => '[Board S4] Q22. What happens to the mean of a collection of numbers if a value greater than the mean is inserted?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['The mean increases', true],
                    ['The mean decreases', false],
                    ['The mean stays the same', false],
                    ['The mean becomes zero', false],
                ],
                'solution' => "Step 1: Inserting a value strictly greater than the existing mean pulls the balance point upward, so the mean increases.\nAnswer: The mean increases",
            ],
            [
                'name' => '[Board S4] Q23. State the median of 3, 5, 7, 8, 9, 11, 13.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['9', false],
                    ['8.5', false],
                ],
                'solution' => "Step 1: The middle (4th) value in the 7 sorted numbers is 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S4] Q24. Which month shows the highest monthly maximum temperature for Punjab in the temperature line graph?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['June (around 38°C)', true],
                    ['January', false],
                    ['December', false],
                    ['August', false],
                ],
                'solution' => "Step 1: Punjab’s monthly maximum temperature peaks in June at around 38°C.\nAnswer: June (around 38°C)",
            ],
            [
                'name' => '[Board S4] Q25. Name the two lighting energy sources compared in the Rural and Urban line graphs in Section 5.2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Electricity and Kerosene', true],
                    ['Solar and Wind', false],
                    ['Coal and Gas', false],
                    ['Wood and Diesel', false],
                ],
                'solution' => "Step 1: Section 5.2 compares Electricity and Kerosene as primary household lighting sources from 1983 to 2023.\nAnswer: Electricity and Kerosene",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Verify that for 2, 6, 10, 12 (mean = 7.5), the left and right distance sums equal 7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['LHS = (7.5 − 2) + (7.5 − 6) = 5.5 + 1.5 = 7; RHS = (10 − 7.5) + (12 − 7.5) = 2.5 + 4.5 = 7', true],
                    ['LHS = 2 + 6 = 8; RHS = 10 + 12 = 22', false],
                    ['LHS = 5.5 + 2.5 = 8; RHS = 1.5 + 4.5 = 6', false],
                    ['LHS = 6; RHS = 7', false],
                ],
                'solution' => "Step 1: Left of 7.5 are 2 and 6: (7.5 − 2) + (7.5 − 6) = 5.5 + 1.5 = 7.\nStep 2: Right of 7.5 are 10 and 12: (10 − 7.5) + (12 − 7.5) = 2.5 + 4.5 = 7.\nStep 3: Both sides equal 7.\nAnswer: LHS = (7.5 − 2) + (7.5 − 6) = 5.5 + 1.5 = 7; RHS = (10 − 7.5) + (12 − 7.5) = 2.5 + 4.5 = 7",
            ],
            [
                'name' => '[Board S4] Q27. Using algebra, show that subtracting 2 from every value x₁, x₂, ..., xₙ with mean a changes the mean to a − 2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['New mean = [(x₁−2) + (x₂−2) + ... + (xₙ−2)] / n = (x₁ + ... + xₙ)/n − 2n/n = a − 2', true],
                    ['New mean = (x₁ + ... + xₙ − 2) / n = a − 2/n', false],
                    ['New mean = a / 2', false],
                    ['New mean = a − 2n', false],
                ],
                'solution' => "Step 1: Given (x₁ + x₂ + ... + xₙ)/n = a.\nStep 2: New mean = [(x₁ − 2) + ... + (xₙ − 2)] / n = [(x₁ + ... + xₙ) − 2n] / n = a − 2.\nAnswer: New mean = [(x₁−2) + (x₂−2) + ... + (xₙ−2)] / n = (x₁ + ... + xₙ)/n − 2n/n = a − 2",
            ],
            [
                'name' => '[Board S4] Q28. Which pair of collections correctly gives: (i) 5 numbers with mean 13.6; and (ii) 6 numbers where mean = median?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 10, 12, 14, 15, 17 (sum = 68, mean = 13.6); (ii) 4, 6, 8, 10, 12, 14 (mean = median = 9)', true],
                    ['(i) 10, 12, 14, 16, 18 (mean = 14); (ii) 1, 2, 3, 4, 5, 45 (mean > median)', false],
                    ['(i) 10, 12, 13, 15, 17 (mean = 13.4); (ii) 4, 6, 8, 10, 12, 14', false],
                    ['(i) 11, 12, 13, 14, 15 (mean = 13); (ii) 2, 4, 8, 16, 32, 64', false],
                ],
                'solution' => "Step 1: (i) 5 numbers with mean 13.6 must sum to 5 × 13.6 = 68 (e.g., 10+12+14+15+17 = 68).\nStep 2: (ii) Symmetric data like 4, 6, 8, 10, 12, 14 has mean = median = 9.\nAnswer: (i) 10, 12, 14, 15, 17 (sum = 68, mean = 13.6); (ii) 4, 6, 8, 10, 12, 14 (mean = median = 9)",
            ],
            [
                'name' => '[Board S4] Q29. Suppose a group’s previous monthly mean weight was 65.3 kg and median was 67 kg. If one person loses 2 kg and two gain 1 kg each, explain why the mean is unchanged and discuss the median.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Net change = −2 + 1 + 1 = 0 kg so the sum and mean remain 65.3 kg; the median may stay 67 kg or change if any of those 3 people cross the middle rank', true],
                    ['Mean becomes 65.0 kg and median becomes 66.5 kg', false],
                    ['Both mean and median must increase by 1 kg', false],
                    ['Mean changes while median is guaranteed never to change', false],
                ],
                'solution' => "Step 1: Total weight change = −2 + 1 + 1 = 0 kg, so the mean stays 65.3 kg.\nStep 2: The median depends on the middle sorted value(s) and could stay 67 kg or shift slightly depending on which people changed weight.\nAnswer: Net change = −2 + 1 + 1 = 0 kg so the sum and mean remain 65.3 kg; the median may stay 67 kg or change if any of those 3 people cross the middle rank",
            ],
            [
                'name' => '[Board S4] Q30. Explain why a line graph is better than a column graph when tracking 80 closely spaced age points from 6 to 75.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['80 bars would look heavily crowded and hard to read, whereas a line graph smoothly connects the points to reveal the overall age trend clearly', true],
                    ['Column graphs cannot display numbers greater than 50', false],
                    ['Line graphs require only 2 data points', false],
                    ['Column graphs cannot show ages on the horizontal axis', false],
                ],
                'solution' => "Step 1: Plotting 80 vertical bars side-by-side creates severe visual clutter.\nStep 2: A line graph joins the 80 points cleanly, making rises, dips, and plateaus immediately clear.\nAnswer: 80 bars would look heavily crowded and hard to read, whereas a line graph smoothly connects the points to reveal the overall age trend clearly",
            ],
            [
                'name' => '[Board S4] Q31. In the “Average Daily Time Spent on Hobbies and Games” graph, how do rural and urban trends compare across ages 10 to 20?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Both rural and urban children spend less time on hobbies/games as they grow from age 10 to 20, with urban children generally averaging slightly more time than rural children', true],
                    ['Both rural and urban children double their hobby time from age 10 to 20', false],
                    ['Rural children spend 5 hours/day while urban children spend 0 hours/day', false],
                    ['Both curves stay completely flat at 2 hours/day', false],
                ],
                'solution' => "Step 1: Across ages 10 to 20, daily hobby/game time trends downward in both rural and urban areas as study/work responsibilities grow.\nStep 2: Urban children generally show slightly higher average time than rural children across this span.\nAnswer: Both rural and urban children spend less time on hobbies/games as they grow from age 10 to 20, with urban children generally averaging slightly more time than rural children",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. A class of 36 students has family sizes 3, 4, 5, 6, 7, 8, 9, 10 with frequencies 3, 11, 9, 7, 3, 1, 1, 1. Calculate the mean and explain how to find the median without listing all 36 numbers in order.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Sum = 188, Mean = 188/36 ≈ 5.22; add cumulative frequencies (3, 14, 23...) to locate the 18th and 19th values, both of which are 5, so Median = 5', true],
                    ['Sum = 180, Mean = 5.0; 18th and 19th values are both 4, so Median = 4', false],
                    ['Sum = 188, Mean = 5.22; Median = (5 + 6)/2 = 5.5', false],
                    ['Sum = 192, Mean = 5.33; Median = 6', false],
                ],
                'solution' => "Step 1: Sum = 3(3)+4(11)+5(9)+6(7)+7(3)+8(1)+9(1)+10(1) = 188 ⇒ Mean = 188/36 ≈ 5.22.\nStep 2: Cumulative frequencies: up to 3 → 3; up to 4 → 14; up to 5 → 23.\nStep 3: Positions 15 through 23 are all size 5, so both the 18th and 19th ordered values equal 5 ⇒ Median = 5.\nAnswer: Sum = 188, Mean = 188/36 ≈ 5.22; add cumulative frequencies (3, 14, 23...) to locate the 18th and 19th values, both of which are 5, so Median = 5",
            ],
            [
                'name' => '[Board S4] Q33. Explain the two-step framework for reading and interpreting line graphs, and apply it to the monthly maximum temperature graph of Kerala and Punjab.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Step 1 (Read): identify axes, scale, peaks/lows (Punjab ~38°C in June, ~23°C in Dec; Kerala steady 29°C–33°C); Step 2 (Interpret): explain why (inland Punjab has extreme seasons, coastal Kerala is moderated by the sea)', true],
                    ['Step 1: ignore the axes; Step 2: compute only the mode. Kerala is hotter than Punjab in June', false],
                    ['Step 1: add all temperatures; Step 2: draw a bar chart. Both states have identical curves', false],
                    ['Step 1: read only January; Step 2: guess December', false],
                ],
                'solution' => "Step 1 (Identify what is given): Read axes, units (°C), and patterns — Punjab peaks around 38°C in June and drops in winter, whereas Kerala stays steady around 29°C–33°C.\nStep 2 (Interpret): Connect the data to geography/climate — coastal Kerala experiences sea-moderated temperatures, while inland Punjab has sharp summer–winter extremes.\nAnswer: Step 1 (Read): identify axes, scale, peaks/lows (Punjab ~38°C in June, ~23°C in Dec; Kerala steady 29°C–33°C); Step 2 (Interpret): explain why (inland Punjab has extreme seasons, coastal Kerala is moderated by the sea)",
            ],
            [
                'name' => '[Board S4] Q34. Sudhakar’s class (24 students) had an average height of 150.2 cm measured in 1 cm shoes. Explain the shortcut method to get the true average height and state the result.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['By the shift property of mean, subtracting 1 cm from each of the 24 heights lowers the mean by 1 cm, giving 150.2 − 1 = 149.2 cm without re-measuring', true],
                    ['Add 1 cm to get 151.2 cm', false],
                    ['Subtract 24 cm to get 126.2 cm', false],
                    ['Divide 150.2 by 24 to get 6.26 cm', false],
                ],
                'solution' => "Step 1: Removing 1 cm shoes subtracts 1 cm from every student’s measured height.\nStep 2: Using the shift property, new mean = 150.2 − 1 = 149.2 cm.\nAnswer: By the shift property of mean, subtracting 1 cm from each of the 24 heights lowers the mean by 1 cm, giving 150.2 − 1 = 149.2 cm without re-measuring",
            ],
            [
                'name' => '[Board S4] Q35. Evaluate these statements with justification: (i) Removing a value less than the median decreases the median; (ii) Including a value less than the mean decreases the mean; (iii) Including 4 values less than the median increases the median.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Never true (median stays same or increases); (ii) Always true (pulls balance point left); (iii) Never true (adding smaller values shifts middle left, so median stays same or decreases)', true],
                    ['(i) Always true; (ii) Always true; (iii) Always true', false],
                    ['(i) Sometimes true; (ii) Never true; (iii) Always true', false],
                    ['(i) Never true; (ii) Sometimes true; (iii) Always true', false],
                ],
                'solution' => "Step 1: (i) Never true — removing a value < median shifts the middle position right, so the median stays the same or increases.\nStep 2: (ii) Always true — adding a value < mean lowers the balance point.\nStep 3: (iii) Never true — adding 4 values < median shifts the middle position left, so the median stays the same or decreases, never increases.\nAnswer: (i) Never true (median stays same or increases); (ii) Always true (pulls balance point left); (iii) Never true (adding smaller values shifts middle left, so median stays same or decreases)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Cycling Frequency:\nA dot plot shows how many times students rode cycles in a week (4 students rode twice).\n(i) If everyone rides 1 more time next week, what happens to the mean and median?\n(ii) Why does shifting every data value by +1 shift the mean by +1?\n(iii) How do you find the median from a dot plot?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Both mean and median increase by 1; (ii) Adding 1 to all n values adds n to the sum, adding n/n = 1 to the mean; (iii) Count dots from either end to find the middle dot(s)', true],
                    ['(i) Only mean increases by 1; (ii) Mean multiplies by 1; (iii) Find the tallest column of dots', false],
                    ['(i) Both stay unchanged; (ii) Adding 1 cancels out; (iii) Take the rightmost dot', false],
                    ['(i) Mean increases by 4; (ii) 4 students rode twice; (iii) Average the minimum and maximum dots', false],
                ],
                'solution' => "Step 1: Adding 1 to every observation shifts both the mean and median by +1.\nStep 2: Algebraically, (Σxᵢ + n)/n = Σxᵢ/n + 1.\nStep 3: On a dot plot, count the ordered dots from the ends to locate the middle dot (or average of the two middle dots).\nAnswer: (i) Both mean and median increase by 1; (ii) Adding 1 to all n values adds n to the sum, adding n/n = 1 to the mean; (iii) Count dots from either end to find the middle dot(s)",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Coastal Rainfall:\nLine graphs compare monthly average rainfall across west-coast and east-coast cities.\n(i) Which months generally bring peak rain to Udupi, Mumbai, and Kovalam?\n(ii) Which months are typically drier across these cities?\n(iii) How is a multi-year monthly average compiled?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) June–July (southwest monsoon); (ii) January–March; (iii) Sum each month’s rainfall over several years and divide by the number of years', true],
                    ['(i) November–December; (ii) June–July; (iii) Take only the wettest year’s rainfall', false],
                    ['(i) January–February; (ii) August–September; (iii) Divide annual rainfall by 365', false],
                    ['(i) March–April; (ii) July–August; (iii) Take the mode of daily rainfall', false],
                ],
                'solution' => "Step 1: West-coast cities (Udupi, Mumbai, Kovalam) peak in June–July.\nStep 2: January–March are typically dry.\nStep 3: A multi-year monthly average is the arithmetic mean of that month’s total rainfall across multiple years.\nAnswer: (i) June–July (southwest monsoon); (ii) January–March; (iii) Sum each month’s rainfall over several years and divide by the number of years",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Night Sleep Patterns:\nLine graphs show typical night sleep hours across ages 6 to 75 from the National Time Use Survey.\n(i) What is the typical daily night sleep near age 6?\n(ii) Around what ages is daily night sleep closest to 8 hours?\n(iii) How does the curve behave after age 50?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Around 9.5–10 hours; (ii) Roughly ages 20–50 (middle adulthood); (iii) It rises slightly again into older age', true],
                    ['(i) Around 6 hours; (ii) Ages 6–12; (iii) It drops to 3 hours', false],
                    ['(i) Around 12 hours; (ii) Ages 65–75; (iii) It stays flat at 8 hours', false],
                    ['(i) Around 8 hours; (ii) Age 6 only; (iii) It falls steadily to 0', false],
                ],
                'solution' => "Step 1: Near age 6, night sleep is around 9.5–10 hours.\nStep 2: Between roughly ages 20 and 50, it settles near 8 hours.\nStep 3: After age 50, typical sleep duration increases slightly again.\nAnswer: (i) Around 9.5–10 hours; (ii) Roughly ages 20–50 (middle adulthood); (iii) It rises slightly again into older age",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Tales by Dots and Lines, Board Set-4',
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
