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

class Class8MathsPart2Chapter5TalesByDotsAndLinesBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. The arithmetic mean of 3 and 7 is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['10', false],
                ],
                'solution' => "Step 1: Mean = (3 + 7) / 2 = 10 / 2 = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S1] Q2. On a dot plot, the arithmetic mean acts as a balance point where:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The sum of distances to values on the left equals the sum of distances to values on the right', true],
                    ['The number of dots on the left always equals the number of dots on the right', false],
                    ['It is always equal to the largest value in the data', false],
                    ['It is always equal to the smallest value in the data', false],
                ],
                'solution' => "Step 1: On a dot plot, the arithmetic mean is the unique balance point where the total distance of all dots to its left equals the total distance of all dots to its right.\nAnswer: The sum of distances to values on the left equals the sum of distances to values on the right",
            ],
            [
                'name' => '[Board S1] Q3. For the collection 2, 4, 9, what is the arithmetic mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['7.5', false],
                ],
                'solution' => "Step 1: Mean = (2 + 4 + 9) / 3 = 15 / 3 = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S1] Q4. When a new value greater than the existing mean is added to a data set, the new mean:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Increases', true],
                    ['Always decreases', false],
                    ['Always stays the same', false],
                    ['Becomes zero', false],
                ],
                'solution' => "Step 1: Adding a value greater than the mean pulls the balance point to the right, so the new mean increases.\nAnswer: Increases",
            ],
            [
                'name' => '[Board S1] Q5. When a new value smaller than the existing mean is added to a data set, the new mean:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Decreases', true],
                    ['Increases', false],
                    ['Stays the same', false],
                    ['Doubles', false],
                ],
                'solution' => "Step 1: Adding a value smaller than the mean pulls the balance point to the left, so the new mean decreases.\nAnswer: Decreases",
            ],
            [
                'name' => '[Board S1] Q6. What happens to the mean of a data set if a value equal to the mean is included?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It remains the same', true],
                    ['It increases', false],
                    ['It decreases', false],
                    ['It becomes half', false],
                ],
                'solution' => "Step 1: A value equal to the mean has zero distance from the balance point, so the balance point (mean) remains unchanged.\nAnswer: It remains the same",
            ],
            [
                'name' => '[Board S1] Q7. If every value in a data set with mean a is increased by 10, the new mean becomes:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a + 10', true],
                    ['10a', false],
                    ['a − 10', false],
                    ['a / 10', false],
                ],
                'solution' => "Step 1: Adding a constant c to every data value adds c to the mean, giving a + 10.\nAnswer: a + 10",
            ],
            [
                'name' => '[Board S1] Q8. If every value in a data set with mean a is multiplied by 5, the new mean becomes:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5a', true],
                    ['a + 5', false],
                    ['a − 5', false],
                    ['a / 5', false],
                ],
                'solution' => "Step 1: Multiplying every data value by k multiplies the mean by k, giving 5a.\nAnswer: 5a",
            ],
            [
                'name' => '[Board S1] Q9. What is the mean of the first 50 natural numbers (1 to 50)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25.5', true],
                    ['25', false],
                    ['26', false],
                    ['50', false],
                ],
                'solution' => "Step 1: By symmetry of 1 to 50, Mean = (1 + 50) / 2 = 51 / 2 = 25.5.\nAnswer: 25.5",
            ],
            [
                'name' => '[Board S1] Q10. What is the mean of the first 50 odd numbers (1, 3, 5, ..., 99)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50', true],
                    ['25', false],
                    ['49.5', false],
                    ['100', false],
                ],
                'solution' => "Step 1: Sum of the first 50 odd numbers = 50² = 2500.\nStep 2: Mean = 2500 / 50 = 50.\nAnswer: 50",
            ],
            [
                'name' => '[Board S1] Q11. What is the mean of the first 50 multiples of 4 (4, 8, 12, ..., 200)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['102', true],
                    ['100', false],
                    ['104', false],
                    ['200', false],
                ],
                'solution' => "Step 1: Multiplying 1, 2, ..., 50 by 4 multiplies their mean (25.5) by 4: 4 × 25.5 = 102.\nAnswer: 102",
            ],
            [
                'name' => '[Board S1] Q12. For the sorted data 3, 5, 7, 8, 9, 11, 13, the median is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['9', false],
                    ['9.5', false],
                ],
                'solution' => "Step 1: There are 7 sorted values; the middle (4th) value is 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S1] Q13. If the median of 3, 5, 7, 8, 9, 11, 13 is 8 and we include the number 11, the new median is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8.5', true],
                    ['8', false],
                    ['9.5', false],
                    ['11', false],
                ],
                'solution' => "Step 1: The new sorted list is 3, 5, 7, 8, 9, 11, 11, 13 (8 values).\nStep 2: Median = average of 4th and 5th values = (8 + 9) / 2 = 8.5.\nAnswer: 8.5",
            ],
            [
                'name' => '[Board S1] Q14. In a spreadsheet shown in the chapter, Nagesh’s marks across subjects are in row 3 from column B to column G. Which formula calculates Nagesh’s total marks?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['=SUM(B3:G3)', true],
                    ['=AVERAGE(B3:G3)', false],
                    ['=MEAN(B3:G3)', false],
                    ['=TOTAL(B3:G3)', false],
                ],
                'solution' => "Step 1: Spreadsheets use =SUM(B3:G3) to add all values in cells B3 through G3.\nAnswer: =SUM(B3:G3)",
            ],
            [
                'name' => '[Board S1] Q15. In the spreadsheet table for Grade 8 marks, which cell contains Farooq’s marks in Mathematics?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['E5', true],
                    ['D5', false],
                    ['F5', false],
                    ['G5', false],
                ],
                'solution' => "Step 1: In the Grade 8 marks spreadsheet, Farooq is in row 5 and Mathematics is in column E, giving cell E5.\nAnswer: E5",
            ],
            [
                'name' => '[Board S1] Q16. Which type of graph is generally best suited to visualise changes in data over time without cluttering dozens of bars?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Line graph', true],
                    ['Dot plot only', false],
                    ['Single cell entry', false],
                    ['Tally mark', false],
                ],
                'solution' => "Step 1: A line graph cleanly shows trends and changes over time without visual clutter.\nAnswer: Line graph",
            ],
            [
                'name' => '[Board S1] Q17. In the monthly maximum temperature line graph (Kerala vs. Punjab), which state reaches a peak around 38°C in June?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Punjab', true],
                    ['Kerala', false],
                    ['Both equally', false],
                    ['Neither', false],
                ],
                'solution' => "Step 1: Punjab’s monthly maximum temperature rises sharply in summer, peaking around 38°C in June.\nAnswer: Punjab",
            ],
            [
                'name' => '[Board S1] Q18. In the monthly maximum temperature line graph, Kerala’s monthly maximum temperature across the year:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Stays relatively flat between roughly 29°C and 33°C', true],
                    ['Varies wildly from 5°C to 45°C', false],
                    ['Drops below 10°C in July', false],
                    ['Peaks in December at 38°C', false],
                ],
                'solution' => "Step 1: Kerala’s coastal climate keeps its monthly maximum temperature fairly steady between about 29°C and 33°C all year.\nAnswer: Stays relatively flat between roughly 29°C and 33°C",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): There is only one balance point (mean) for a collection of numbers where the sum of distances to the left equals the sum of distances to the right.\nReason (R): Moving a candidate point to the right increases distances on the left and decreases distances on the right, and moving it left does the reverse.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why the balance point is unique: any shift breaks the equality of left and right distance sums.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): A line graph with 80 closely spaced points can look like a smooth curve.\nReason (R): Using 70 or more separate columns in a column graph for fine age/time intervals would look heavy and crowded.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why line graphs are preferred for many closely spaced data points (such as age 6 to 75).\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Find the mean of 8 and 9.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8.5', true],
                    ['8', false],
                    ['9', false],
                    ['17', false],
                ],
                'solution' => "Step 1: Mean = (8 + 9) / 2 = 17 / 2 = 8.5.\nAnswer: 8.5",
            ],
            [
                'name' => '[Board S1] Q22. What is the sum of data values if the mean of 15 values is 134?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2,010', true],
                    ['1,950', false],
                    ['2,100', false],
                    ['1,340', false],
                ],
                'solution' => "Step 1: Sum = Mean × Number of values = 134 × 15 = 2,010.\nAnswer: 2,010",
            ],
            [
                'name' => '[Board S1] Q23. State the formula used in a spreadsheet to find Gowri’s average marks across Odia, Telugu, and English in row 7 (columns B to D).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['=AVERAGE(B7:D7)', true],
                    ['=SUM(B7:D7)', false],
                    ['=MEAN(B7:D7)', false],
                    ['=AVERAGE(B3:D3)', false],
                ],
                'solution' => "Step 1: The spreadsheet function for arithmetic mean across cells B7 to D7 is =AVERAGE(B7:D7).\nAnswer: =AVERAGE(B7:D7)",
            ],
            [
                'name' => '[Board S1] Q24. Name the two states compared in the monthly maximum temperature line graph in Section 5.2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Kerala and Punjab', true],
                    ['Rajasthan and Assam', false],
                    ['Tamil Nadu and Gujarat', false],
                    ['Maharashtra and Odisha', false],
                ],
                'solution' => "Step 1: Section 5.2 compares the monthly maximum temperatures of Kerala and Punjab.\nAnswer: Kerala and Punjab",
            ],
            [
                'name' => '[Board S1] Q25. How many 30-minute time intervals (boxes) are on Manoj’s daily activity strip from midnight to midnight?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['48 boxes', true],
                    ['24 boxes', false],
                    ['30 boxes', false],
                    ['60 boxes', false],
                ],
                'solution' => "Step 1: A full day has 24 hours, and each hour has two 30-minute intervals: 24 × 2 = 48 boxes.\nAnswer: 48 boxes",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Show using the dot-plot balance idea that for 10, 10, 11, 17 (mean = 12), the sum of distances on the LHS equals the sum of distances on the RHS.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['LHS sum = (12 − 10) + (12 − 10) + (12 − 11) = 2 + 2 + 1 = 5; RHS sum = (17 − 12) = 5; hence LHS = RHS', true],
                    ['LHS sum = 10 + 10 + 11 = 31; RHS sum = 17', false],
                    ['LHS sum = 3; RHS sum = 1', false],
                    ['LHS sum = 4; RHS sum = 5', false],
                ],
                'solution' => "Step 1: Values to the left of 12 are 10, 10, and 11; their distances from 12 are 2, 2, and 1, giving LHS sum = 2 + 2 + 1 = 5.\nStep 2: The only value to the right of 12 is 17; its distance from 12 is 17 − 12 = 5.\nStep 3: Since LHS = RHS = 5, 12 is the balance point (mean).\nAnswer: LHS sum = (12 − 10) + (12 − 10) + (12 − 11) = 2 + 2 + 1 = 5; RHS sum = (17 − 12) = 5; hence LHS = RHS",
            ],
            [
                'name' => '[Board S1] Q27. Using algebra, prove that if every value x₁, x₂, ..., xₙ with mean a has a fixed number 3 added to it, the new mean is a + 3.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['New mean = [(x₁+3) + (x₂+3) + ... + (xₙ+3)] / n = (x₁ + x₂ + ... + xₙ)/n + 3n/n = a + 3', true],
                    ['New mean = (x₁ + ... + xₙ + 3) / n = a + 3/n', false],
                    ['New mean = 3(x₁ + ... + xₙ) / n = 3a', false],
                    ['New mean = a + 3n', false],
                ],
                'solution' => "Step 1: Given (x₁ + x₂ + ... + xₙ) / n = a.\nStep 2: New mean = [(x₁ + 3) + (x₂ + 3) + ... + (xₙ + 3)] / n = [(x₁ + x₂ + ... + xₙ) + 3n] / n = a + 3.\nAnswer: New mean = [(x₁+3) + (x₂+3) + ... + (xₙ+3)] / n = (x₁ + x₂ + ... + xₙ)/n + 3n/n = a + 3",
            ],
            [
                'name' => '[Board S1] Q28. Coach Balwan recorded wrestler weights 42, 40, 39, 33, 48, 38, 42, 35, 32, and one smudged weight w kg with mean 39.2 kg. Find w.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['43 kg', true],
                    ['41 kg', false],
                    ['45 kg', false],
                    ['39 kg', false],
                ],
                'solution' => "Step 1: Total weight of 10 wrestlers = 10 × 39.2 = 392 kg.\nStep 2: Sum of 9 known weights = 42 + 40 + 39 + 33 + 48 + 38 + 42 + 35 + 32 = 349 kg.\nStep 3: w = 392 − 349 = 43 kg.\nAnswer: 43 kg",
            ],
            [
                'name' => '[Board S1] Q29. Venkayya’s average coconut harvest across 15 trees was noted as 25.6, but one tree’s count was recorded 3 more than actual. Find the actual total and correct average harvest.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Actual total = 381; Correct average = 25.4', true],
                    ['Actual total = 387; Correct average = 25.8', false],
                    ['Actual total = 384; Correct average = 25.6', false],
                    ['Actual total = 381; Correct average = 25.2', false],
                ],
                'solution' => "Step 1: Recorded total = 15 × 25.6 = 384.\nStep 2: Subtract the extra 3: Actual total = 384 − 3 = 381.\nStep 3: Correct average = 381 / 15 = 25.4.\nAnswer: Actual total = 381; Correct average = 25.4",
            ],
            [
                'name' => '[Board S1] Q30. Explain why a line graph is preferred over a clustered column graph when plotting annual space object launches across 13 years for 4 categories (52 bars).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['52 closely packed bars create heavy visual clutter, whereas a line graph with 4 distinct lines clearly shows trends and comparisons over time', true],
                    ['Column graphs cannot represent numbers greater than 10', false],
                    ['Line graphs automatically calculate the arithmetic mean', false],
                    ['Clustered column graphs cannot display 4 categories', false],
                ],
                'solution' => "Step 1: Plotting 52 bars side-by-side crowds the chart and makes year-to-year changes hard to track.\nStep 2: A line graph uses 4 clean trend lines over the 13 years, making comparisons and growth patterns immediately visible.\nAnswer: 52 closely packed bars create heavy visual clutter, whereas a line graph with 4 distinct lines clearly shows trends and comparisons over time",
            ],
            [
                'name' => '[Board S1] Q31. In the “Wheat vs Rice” infographic, what does a score of +100 mean, and what does −93 (Rajasthan) indicate?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['+100 means 100% rice consumption (no wheat); −93 indicates overwhelming wheat preference (almost all wheat, very little rice)', true],
                    ['+100 means 100 kg wheat; −93 means 93 kg rice', false],
                    ['+100 means equal wheat and rice; −93 means no grain consumed', false],
                    ['+100 means 100°C temperature; −93 means −93°C', false],
                ],
                'solution' => "Step 1: On the rice-versus-wheat scale, +100 represents exclusive rice consumption (100% rice, 0% wheat).\nStep 2: A score of −93 (Rajasthan) is near −100, indicating strong dominance of wheat over rice in daily consumption.\nAnswer: +100 means 100% rice consumption (no wheat); −93 indicates overwhelming wheat preference (almost all wheat, very little rice)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. In a class of 36 students, family sizes have frequencies: 3 (freq 3), 4 (freq 11), 5 (freq 9), 6 (freq 7), 7 (freq 3), 8 (freq 1), 9 (freq 1), 10 (freq 1). Calculate both the mean and the median family size using frequency addition.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Mean = 188/36 ≈ 5.22; Median = 5', true],
                    ['Mean = 5.5; Median = 6', false],
                    ['Mean = 188/36 ≈ 5.22; Median = 4.5', false],
                    ['Mean = 6.5; Median = 5', false],
                ],
                'solution' => "Step 1: Total frequency = 3+11+9+7+3+1+1+1 = 36.\nStep 2: Total sum = 3(3) + 4(11) + 5(9) + 6(7) + 7(3) + 8(1) + 9(1) + 10(1) = 9+44+45+42+21+8+9+10 = 188.\nStep 3: Mean = 188 / 36 ≈ 5.22.\nStep 4: Median is the average of the 18th and 19th values. Cumulative frequencies: 3, 14, 23... Both 18th and 19th values fall in size 5, so Median = 5.\nAnswer: Mean = 188/36 ≈ 5.22; Median = 5",
            ],
            [
                'name' => '[Board S1] Q33. Explain the two-step process for reading and interpreting line graphs given in the chapter, and apply it to compare Kerala and Punjab’s monthly maximum temperatures.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Step 1: Read values, peaks, lows, and trends from the graph; Step 2: Interpret causes/context. Kerala stays steady (29°C–33°C) due to coastal climate, while Punjab swings widely (peaking ~38°C in June and dropping in winter)', true],
                    ['Step 1: Erase the axes; Step 2: Guess the mean. Both Kerala and Punjab peak at 38°C', false],
                    ['Step 1: Add all y-values; Step 2: Draw a pie chart. Kerala is hotter than Punjab in June', false],
                    ['Only read the first and last months; Kerala and Punjab have identical temperature curves', false],
                ],
                'solution' => "Step 1 (Reading): Read individual values, highs, lows, and overall shape (Punjab rises to ~38°C in June and falls in winter; Kerala stays flat between ~29°C and ~33°C).\nStep 2 (Interpreting): Explain the patterns using real-world context (Kerala’s coastal location moderates temperatures year-round, whereas inland Punjab experiences extreme summer and winter seasons).\nAnswer: Step 1: Read values, peaks, lows, and trends from the graph; Step 2: Interpret causes/context. Kerala stays steady (29°C–33°C) due to coastal climate, while Punjab swings widely (peaking ~38°C in June and dropping in winter)",
            ],
            [
                'name' => '[Board S1] Q34. Sudhakar’s class of 24 students has an average measured height of 150.2 cm while wearing shoes that add 1 cm to each student’s height. Explain why re-measuring everyone is unnecessary and find the true average height.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Subtracting 1 cm from every measurement shifts the mean by −1 cm, so re-measuring is unnecessary; True average height = 149.2 cm', true],
                    ['True average height = 151.2 cm because 1 cm must be added', false],
                    ['True average height = 150.2 − 24 = 126.2 cm', false],
                    ['Re-measuring is mandatory because averages cannot be shifted', false],
                ],
                'solution' => "Step 1: By the shift property of the arithmetic mean, subtracting a constant c = 1 cm from all 24 values reduces the mean by 1 cm.\nStep 2: True average height = 150.2 − 1 = 149.2 cm.\nAnswer: Subtracting 1 cm from every measurement shifts the mean by −1 cm, so re-measuring is unnecessary; True average height = 149.2 cm",
            ],
            [
                'name' => '[Board S1] Q35. Examine the statements: (i) Removing a value less than the median will decrease the median; (ii) Including a value less than the mean will decrease the mean; (iii) Including any 4 values will not affect the median. Classify each as always true, sometimes true, or never true with justification.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Never true (removing a smaller value shifts the middle right, so median stays same or increases); (ii) Always true (pulls balance point left); (iii) Sometimes true (depends on whether added values balance around the median)', true],
                    ['(i) Always true; (ii) Always true; (iii) Never true', false],
                    ['(i) Sometimes true; (ii) Sometimes true; (iii) Always true', false],
                    ['(i) Never true; (ii) Never true; (iii) Always true', false],
                ],
                'solution' => "Step 1: (i) Never true — removing a value smaller than the median shifts the middle position to the right, so the median either stays the same or increases, never decreases.\nStep 2: (ii) Always true — adding a value strictly less than the mean reduces the balance point.\nStep 3: (iii) Sometimes true — adding 2 values below and 2 above the median preserves it, whereas adding 4 values all above it increases the median.\nAnswer: (i) Never true (removing a smaller value shifts the middle right, so median stays same or increases); (ii) Always true (pulls balance point left); (iii) Sometimes true (depends on whether added values balance around the median)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Weekly Cycling Log:\nA dot plot records how many times students rode their cycles in a week, with 4 students riding twice.\n(i) If every student rides 1 more time next week, how do the mean and median change?\n(ii) Explain this change using the shift property of mean.\n(iii) How can you read the mean and median from a dot plot?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Both mean and median increase by 1; (ii) Adding 1 to every value shifts the balance point by +1; (iii) Mean is the balance point of distances, median is the middle dot(s)', true],
                    ['(i) Mean increases by 1, median stays unchanged; (ii) Mean doubles; (iii) Mean is the tallest stack of dots', false],
                    ['(i) Both stay the same; (ii) Shifting data leaves mean unchanged; (iii) Median is the largest value', false],
                    ['(i) Mean increases by 4, median by 1; (ii) Adding 1 multiplies mean by 4; (iii) Both are read from the leftmost dot', false],
                ],
                'solution' => "Step 1: Increasing every student’s count by 1 shifts the entire dot plot 1 unit to the right, so both mean and median increase by 1.\nStep 2: On a dot plot, the mean is the balance point where left and right distance sums are equal, and the median is the middle dot when counting from the ends.\nAnswer: (i) Both mean and median increase by 1; (ii) Adding 1 to every value shifts the balance point by +1; (iii) Mean is the balance point of distances, median is the middle dot(s)",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Coastal Rainfall Patterns:\nLine graphs show monthly average rainfall across the year for west-coast cities (Kovalam, Udupi, Mumbai) and east-coast cities (Rameswaram, Chennai, Puri).\n(i) During which months do Udupi, Mumbai, and Kovalam generally see peak rainfall?\n(ii) Which months are typically dry across these cities?\n(iii) How is monthly average rainfall over several years compiled?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) June–July (southwest monsoon); (ii) January–March; (iii) By recording each month’s total rainfall over multiple years and taking their arithmetic mean', true],
                    ['(i) November–December; (ii) June–July; (iii) By taking the maximum single day’s rain', false],
                    ['(i) January–February; (ii) July–August; (iii) By multiplying monthly rainfall by 12', false],
                    ['(i) June–July; (ii) August–September; (iii) By taking the median of daily temperatures', false],
                ],
                'solution' => "Step 1: West-coast cities (Udupi, Mumbai, Kovalam) receive peak southwest monsoon rainfall around June–July.\nStep 2: January–March are typically dry.\nStep 3: Monthly average rainfall is compiled by summing each month’s rainfall across several years and dividing by the number of years.\nAnswer: (i) June–July (southwest monsoon); (ii) January–March; (iii) By recording each month’s total rainfall over multiple years and taking their arithmetic mean",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Night Sleep Across Ages:\nLine graphs from the National Time Use Survey show typical daily night sleep hours for Indians from age 6 to 75.\n(i) Around what value is typical daily night sleep near age 6?\n(ii) Roughly between which ages does daily night sleep touch about 8 hours?\n(iii) What happens to typical daily sleep duration after age 50?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Around 9.5–10 hours; (ii) Roughly between ages 20 and 50; (iii) It increases slightly again into older age', true],
                    ['(i) Around 5 hours; (ii) Ages 6 to 10; (iii) It drops to 2 hours', false],
                    ['(i) Around 14 hours; (ii) Ages 60 to 75; (iii) It stays completely flat at 8 hours', false],
                    ['(i) Around 7 hours; (ii) Ages 10 to 15; (iii) It decreases rapidly to 4 hours', false],
                ],
                'solution' => "Step 1: Near age 6, children sleep roughly 9.5–10 hours per night.\nStep 2: During working adulthood (roughly ages 20 to 50), typical night sleep dips to around 8 hours.\nStep 3: After age 50, typical daily sleep duration rises slightly again.\nAnswer: (i) Around 9.5–10 hours; (ii) Roughly between ages 20 and 50; (iii) It increases slightly again into older age",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Tales by Dots and Lines, Board Set-1',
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
