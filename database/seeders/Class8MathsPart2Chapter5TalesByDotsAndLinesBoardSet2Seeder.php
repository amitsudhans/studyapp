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

class Class8MathsPart2Chapter5TalesByDotsAndLinesBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. If two numbers are 8 and 9, their arithmetic mean is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8.5', true],
                    ['8', false],
                    ['9', false],
                    ['17', false],
                ],
                'solution' => "Step 1: Mean = (8 + 9) / 2 = 17 / 2 = 8.5.\nAnswer: 8.5",
            ],
            [
                'name' => '[Board S2] Q2. In a dot plot for 10, 10, 11, 17 with mean 12, what is the sum of distances on the LHS?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['3', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Distances on the LHS of 12: (12 − 10) + (12 − 10) + (12 − 11) = 2 + 2 + 1 = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S2] Q3. In the same collection 10, 10, 11, 17 with mean 12, what is the sum of distances on the RHS?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['3', false],
                    ['4', false],
                    ['7', false],
                ],
                'solution' => "Step 1: Only 17 lies to the right of 12, so RHS distance = 17 − 12 = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S2] Q4. If the mean of a collection is 11 and a new value 17 (greater than 11) is inserted, the mean becomes:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Greater than 11 (12.2 in the chapter’s example)', true],
                    ['Less than 11', false],
                    ['Equal to 11', false],
                    ['Equal to 17', false],
                ],
                'solution' => "Step 1: Adding a value greater than the existing mean increases the mean (in the chapter’s 4-item example, (44 + 17)/5 = 61/5 = 12.2).\nAnswer: Greater than 11 (12.2 in the chapter’s example)",
            ],
            [
                'name' => '[Board S2] Q5. What happens to the mean of a collection if every value is decreased by 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It decreases by 2', true],
                    ['It increases by 2', false],
                    ['It is divided by 2', false],
                    ['It stays unchanged', false],
                ],
                'solution' => "Step 1: Decreasing every observation by a constant c decreases the arithmetic mean by c, so it decreases by 2.\nAnswer: It decreases by 2",
            ],
            [
                'name' => '[Board S2] Q6. If every value in a collection with mean 7.18 is doubled, the new mean is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14.36', true],
                    ['7.18', false],
                    ['9.18', false],
                    ['3.59', false],
                ],
                'solution' => "Step 1: Multiplying every value by 2 multiplies the mean by 2: 2 × 7.18 = 14.36.\nAnswer: 14.36",
            ],
            [
                'name' => '[Board S2] Q7. What is the sum of the first 50 natural numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1275', true],
                    ['1250', false],
                    ['2550', false],
                    ['5050', false],
                ],
                'solution' => "Step 1: Sum = 50 × 51 / 2 = 25 × 51 = 1275.\nAnswer: 1275",
            ],
            [
                'name' => '[Board S2] Q8. What is the median of the data 8, 10, 19, 23, 26, 34, 40, 41, 41, 48, 51, 55, 70, 84, 91, 92 (16 values)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['41', true],
                    ['40', false],
                    ['40.5', false],
                    ['48', false],
                ],
                'solution' => "Step 1: For 16 sorted values, the 8th value is 41 and the 9th value is 41.\nStep 2: Median = (41 + 41) / 2 = 41.\nAnswer: 41",
            ],
            [
                'name' => '[Board S2] Q9. For a set of 16 sorted values, the median is the average of which positions?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8th and 9th', true],
                    ['7th and 8th', false],
                    ['9th and 10th', false],
                    ['1st and 16th', false],
                ],
                'solution' => "Step 1: When n = 16 (even), the middle positions are n/2 = 8th and (n/2 + 1) = 9th.\nAnswer: 8th and 9th",
            ],
            [
                'name' => '[Board S2] Q10. When a new value less than the existing median is included in a data set, the median generally:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Decreases (or stays tied depending on data)', true],
                    ['Increases', false],
                    ['Always doubles', false],
                    ['Becomes equal to the mean', false],
                ],
                'solution' => "Step 1: Inserting a value below the median shifts the middle position leftward, so the median either decreases or remains tied.\nAnswer: Decreases (or stays tied depending on data)",
            ],
            [
                'name' => '[Board S2] Q11. The mean of 8, 13, 10, 4, 5, 20, y, 10 (8 numbers) is 10.375. What is the sum of all 8 numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['83', true],
                    ['74', false],
                    ['84', false],
                    ['93', false],
                ],
                'solution' => "Step 1: Sum = Mean × Count = 10.375 × 8 = 83.\nAnswer: 83",
            ],
            [
                'name' => '[Board S2] Q12. In the example from Question 11, what is the value of y?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13', true],
                    ['19', false],
                    ['23', false],
                    ['29', false],
                ],
                'solution' => "Step 1: Sum of the 7 known numbers = 8 + 13 + 10 + 4 + 5 + 20 + 10 = 70.\nStep 2: y = 83 − 70 = 13.\nAnswer: 13",
            ],
            [
                'name' => '[Board S2] Q13. In a spreadsheet, a contiguous range of cells from D2 to D6 represents:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A column of 5 cells (English marks for first 5 students)', true],
                    ['A single row of 5 cells', false],
                    ['All cells in row 2', false],
                    ['All cells in column D', false],
                ],
                'solution' => "Step 1: D2:D6 spans rows 2 through 6 in column D, forming a vertical range of 5 cells.\nAnswer: A column of 5 cells (English marks for first 5 students)",
            ],
            [
                'name' => '[Board S2] Q14. Using different shape markers (like circles vs. squares or triangles) on a line graph helps when:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The graph is printed in greyscale/black-and-white or viewed with colour-vision difficulty', true],
                    ['The data has no numbers', false],
                    ['The axes are missing', false],
                    ['There is only one data point', false],
                ],
                'solution' => "Step 1: Distinct marker shapes ensure each data series remains clearly distinguishable even without colour.\nAnswer: The graph is printed in greyscale/black-and-white or viewed with colour-vision difficulty",
            ],
            [
                'name' => '[Board S2] Q15. In the space object launches line graph (2012–2024), which year had the highest worldwide launch count shown on the graph?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2024', true],
                    ['2012', false],
                    ['2016', false],
                    ['2023', false],
                ],
                'solution' => "Step 1: Worldwide space object launches rose sharply in recent years, reaching the highest point on the graph in 2024.\nAnswer: 2024",
            ],
            [
                'name' => '[Board S2] Q16. In the space object launches line graph, if the line segment from 2022 to 2023 is steeper upward than from 2023 to 2024 for the USA, it means:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The annual increase was greater from 2022 to 2023 than from 2023 to 2024', true],
                    ['The USA had fewer launches in 2023 than in 2022', false],
                    ['The count was zero in 2023', false],
                    ['The scale changed', false],
                ],
                'solution' => "Step 1: A steeper upward slope over a 1-year interval indicates a larger year-over-year increase.\nAnswer: The annual increase was greater from 2022 to 2023 than from 2023 to 2024",
            ],
            [
                'name' => '[Board S2] Q17. In the coastal rainfall line graphs, which city receives most of its rain during October–December rather than mid-year?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rameswaram', true],
                    ['Udupi', false],
                    ['Mumbai', false],
                    ['Mangaluru', false],
                ],
                'solution' => "Step 1: Rameswaram (on the east coast) receives its main rainfall during the northeast monsoon in October–December.\nAnswer: Rameswaram",
            ],
            [
                'name' => '[Board S2] Q18. In Manoj’s 24-hour activity strips, each row/box represents how much time?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 minutes', true],
                    ['15 minutes', false],
                    ['1 hour', false],
                    ['2 hours', false],
                ],
                'solution' => "Step 1: Manoj’s daily strip divides 24 hours into 48 equal intervals of 30 minutes each.\nAnswer: 30 minutes",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): Adding the counts of the USA, China, and Russia in the space launches graph does not equal the worldwide count.\nReason (R): Other countries and entities also launch objects into space and are included in the worldwide total.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true; launches by other nations/agencies (such as India, Europe, Japan, etc.) make up the remaining portion of the worldwide total.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): The average of any two even numbers is always an even number.\nReason (R): Two even numbers can be written as 2m and 2k, and their average is (2m + 2k)/2 = m + k, which is odd whenever m and k have opposite parity.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false — for example, the average of 2 and 4 is (2 + 4)/2 = 3, which is odd.\nStep 2: R is true and explains why: (2m + 2k)/2 = m + k is odd when one of m, k is even and the other is odd.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Find the mean of 2, 6, 10, 12.',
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
                'name' => '[Board S2] Q22. What happens to the mean of a data set when every value is multiplied by 5?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['The mean is also multiplied by 5', true],
                    ['The mean increases by 5', false],
                    ['The mean stays the same', false],
                    ['The mean is divided by 5', false],
                ],
                'solution' => "Step 1: Multiplying every observation by a constant k multiplies the arithmetic mean by k, so the mean becomes 5 times the original mean.\nAnswer: The mean is also multiplied by 5",
            ],
            [
                'name' => '[Board S2] Q23. State the median of 3, 5, 7, 8, 9, 11, 13.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['9', false],
                    ['8.5', false],
                ],
                'solution' => "Step 1: The 7 values are already sorted; the middle (4th) value is 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S2] Q24. Which state in the monthly maximum temperature graph (Kerala vs. Punjab) shows a sharp rise from January to June?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Punjab (rising sharply from cool winter to ~38°C in June), while Kerala stays relatively steady', true],
                    ['Kerala shows the sharp rise while Punjab stays flat', false],
                    ['Both Kerala and Punjab drop sharply from January to June', false],
                    ['Neither state changes temperature from January to June', false],
                ],
                'solution' => "Step 1: Punjab’s monthly maximum temperature climbs steeply from January to June (peaking around 38°C), whereas Kerala’s stays fairly steady between 29°C and 33°C.\nAnswer: Punjab (rising sharply from cool winter to ~38°C in June), while Kerala stays relatively steady",
            ],
            [
                'name' => '[Board S2] Q25. Name the six cities grouped along the west and east coasts in the monthly average rainfall graphs in Section 5.2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['West coast: Kovalam, Udupi, Mumbai; East coast: Rameswaram, Chennai, Puri', true],
                    ['West coast: Delhi, Jaipur, Agra; East coast: Patna, Lucknow, Bhopal', false],
                    ['West coast: Kochi, Goa, Surat; East coast: Kolkata, Visakhapatnam, Cuttack', false],
                    ['West coast: Mumbai, Pune, Nagpur; East coast: Chennai, Madurai, Salem', false],
                ],
                'solution' => "Step 1: Section 5.2 compares three west-coast cities (Kovalam, Udupi, Mumbai) and three east-coast cities (Rameswaram, Chennai, Puri).\nAnswer: West coast: Kovalam, Udupi, Mumbai; East coast: Rameswaram, Chennai, Puri",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Explain using the dot plot for 2, 6, 10, 12 (mean = 7.5) how the sum of distances on the LHS equals the sum of distances on the RHS.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['LHS sum = (7.5 − 2) + (7.5 − 6) = 5.5 + 1.5 = 7; RHS sum = (10 − 7.5) + (12 − 7.5) = 2.5 + 4.5 = 7; LHS = RHS', true],
                    ['LHS sum = 2 + 6 = 8; RHS sum = 10 + 12 = 22', false],
                    ['LHS sum = 5.5 + 2.5 = 8; RHS sum = 1.5 + 4.5 = 6', false],
                    ['LHS sum = 6; RHS sum = 7', false],
                ],
                'solution' => "Step 1: Values left of 7.5 are 2 and 6: distances = (7.5 − 2) + (7.5 − 6) = 5.5 + 1.5 = 7.\nStep 2: Values right of 7.5 are 10 and 12: distances = (10 − 7.5) + (12 − 7.5) = 2.5 + 4.5 = 7.\nStep 3: Since LHS = RHS = 7, 7.5 is the balance point.\nAnswer: LHS sum = (7.5 − 2) + (7.5 − 6) = 5.5 + 1.5 = 7; RHS sum = (10 − 7.5) + (12 − 7.5) = 2.5 + 4.5 = 7; LHS = RHS",
            ],
            [
                'name' => '[Board S2] Q27. Using algebra, show that when every value x₁, x₂, ..., xₙ with mean a is multiplied by 5, the new mean is 5a.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['New mean = (5x₁ + 5x₂ + ... + 5xₙ)/n = 5(x₁ + x₂ + ... + xₙ)/n = 5a', true],
                    ['New mean = (5x₁ + x₂ + ... + xₙ)/n = a + 5', false],
                    ['New mean = 5n(x₁ + ... + xₙ)/n = 5na', false],
                    ['New mean = (x₁ + ... + xₙ)/(5n) = a/5', false],
                ],
                'solution' => "Step 1: Given (x₁ + x₂ + ... + xₙ)/n = a.\nStep 2: New mean = (5x₁ + 5x₂ + ... + 5xₙ)/n = 5[(x₁ + x₂ + ... + xₙ)/n] = 5a.\nAnswer: New mean = (5x₁ + 5x₂ + ... + 5xₙ)/n = 5(x₁ + x₂ + ... + xₙ)/n = 5a",
            ],
            [
                'name' => '[Board S2] Q28. Identify the valid example pair for: (i) 3 numbers with mean 8; and (ii) 4 numbers with median 15.5.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 6, 8, 10 (sum 24, mean 8); (ii) 10, 15, 16, 20 (middle pair 15 and 16 → median 15.5)', true],
                    ['(i) 6, 8, 12 (mean 8.67); (ii) 10, 15, 17, 20 (median 16)', false],
                    ['(i) 5, 8, 9 (mean 7.33); (ii) 12, 15, 15, 20 (median 15)', false],
                    ['(i) 8, 8, 10 (mean 8.67); (ii) 10, 14, 16, 20 (median 15)', false],
                ],
                'solution' => "Step 1: (i) Any 3 numbers summing to 3 × 8 = 24 have mean 8 (e.g., 6, 8, 10).\nStep 2: (ii) Any 4 sorted numbers whose 2nd and 3rd terms average to 15.5 (sum to 31) have median 15.5 (e.g., 10, 15, 16, 20).\nAnswer: (i) 6, 8, 10 (sum 24, mean 8); (ii) 10, 15, 16, 20 (middle pair 15 and 16 → median 15.5)",
            ],
            [
                'name' => '[Board S2] Q29. Find the counting number to fill the blank in 5, 21, 14, ___ so that the median of the collection is 13.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['12 (only 12, because (12 + 14)/2 = 13)', true],
                    ['13 (because 13 must be in the data)', false],
                    ['11 (because (11 + 14)/2 = 12.5)', false],
                    ['Any counting number less than 14', false],
                ],
                'solution' => "Step 1: Sort the known values: 5, 14, 21. Let the missing number be x.\nStep 2: For median = 13 with 4 values, the two middle values must average to 13 (sum to 26).\nStep 3: Since 14 is one of the middle values when 5 ≤ x ≤ 14, we need (x + 14)/2 = 13 ⇒ x = 12.\nAnswer: 12 (only 12, because (12 + 14)/2 = 13)",
            ],
            [
                'name' => '[Board S2] Q30. Explain why a line graph is cleaner than a column graph when displaying 80 closely spaced data points across ages 6 to 75.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Drawing 70–80 separate vertical bars crowds the chart and obscures the trend, whereas a line graph connects closely spaced points into a clean, readable curve', true],
                    ['Column graphs cannot display ages above 50', false],
                    ['Line graphs require fewer than 5 data points', false],
                    ['Column graphs automatically hide the vertical axis', false],
                ],
                'solution' => "Step 1: With 70+ age intervals, a column graph becomes overly dense and heavy.\nStep 2: A line graph plots one point per age and joins them smoothly, making overall rises and dips effortless to read.\nAnswer: Drawing 70–80 separate vertical bars crowds the chart and obscures the trend, whereas a line graph connects closely spaced points into a clean, readable curve",
            ],
            [
                'name' => '[Board S2] Q31. In the “Primary source of energy for household lighting over time” graph (1983–2023), compare the trend of kerosene in rural and urban areas.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['In 1983 kerosene was the dominant lighting source in rural areas (over 80%) and substantial in urban areas (~35%), and both declined sharply over time toward near-zero by 2023 as electricity replaced it', true],
                    ['Kerosene usage increased steadily in both rural and urban areas from 1983 to 2023', false],
                    ['Urban areas used more kerosene than rural areas in 1983', false],
                    ['Kerosene remained constant at 50% in rural areas throughout 1983–2023', false],
                ],
                'solution' => "Step 1: In 1983, rural households relied heavily on kerosene for lighting, while urban reliance was much lower.\nStep 2: Over the decades 1983–2023, kerosene usage dropped dramatically in both rural and urban households as electricity became nearly universal.\nAnswer: In 1983 kerosene was the dominant lighting source in rural areas (over 80%) and substantial in urban areas (~35%), and both declined sharply over time toward near-zero by 2023 as electricity replaced it",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. In the class family-size table (36 students: 3×3, 4×11, 5×9, 6×7, 7×3, 8×1, 9×1, 10×1), show the step-by-step calculation of the total sum of family members and the mean, and explain how cumulative frequencies find the 18th and 19th ordered values.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Total sum = 9+44+45+42+21+8+9+10 = 188; Mean = 188/36 ≈ 5.22; Cumulative frequencies (3, 14, 23...) place both 18th and 19th values in size 5, so Median = 5', true],
                    ['Total sum = 180; Mean = 5.0; Cumulative frequencies place 18th and 19th values in size 4', false],
                    ['Total sum = 188; Mean = 5.22; Cumulative frequencies place 18th and 19th values in size 6', false],
                    ['Total sum = 196; Mean = 5.44; Median = 5.5', false],
                ],
                'solution' => "Step 1: Sum = 3(3) + 4(11) + 5(9) + 6(7) + 7(3) + 8(1) + 9(1) + 10(1) = 9 + 44 + 45 + 42 + 21 + 8 + 9 + 10 = 188.\nStep 2: Mean = 188 ÷ 36 ≈ 5.22.\nStep 3: Cumulative frequencies: up to 3 → 3; up to 4 → 3+11 = 14; up to 5 → 14+9 = 23. Since positions 15 to 23 are all 5, both the 18th and 19th values are 5, giving Median = 5.\nAnswer: Total sum = 9+44+45+42+21+8+9+10 = 188; Mean = 188/36 ≈ 5.22; Cumulative frequencies (3, 14, 23...) place both 18th and 19th values in size 5, so Median = 5",
            ],
            [
                'name' => '[Board S2] Q33. Explain what happens to the mean and median of a group’s weights (previous mean = 65.3 kg, median = 67 kg) when one person loses 2 kg and two people each gain 1 kg.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Net change in sum = −2 + 1 + 1 = 0, so the mean stays 65.3 kg; the median may stay 67 kg or change slightly depending on whether those 3 people cross the middle rank', true],
                    ['Mean decreases to 63.3 kg and median drops to 65 kg', false],
                    ['Both mean and median must increase by 1 kg', false],
                    ['Mean changes while median is guaranteed never to change', false],
                ],
                'solution' => "Step 1: Total weight change = −2 + 1 + 1 = 0 kg, so the sum of weights is unchanged and the mean remains 65.3 kg.\nStep 2: The median depends on the middle value(s) in sorted order; depending on which individuals changed weights, the middle rank could stay 67 kg or shift slightly.\nAnswer: Net change in sum = −2 + 1 + 1 = 0, so the mean stays 65.3 kg; the median may stay 67 kg or change slightly depending on whether those 3 people cross the middle rank",
            ],
            [
                'name' => '[Board S2] Q34. Read the “Average Daily Time Spent on Hobbies and Games” graph and answer: (i) approximate daily time for a 10-year-old in urban areas; (ii) age at which rural kids spend about 1.5 hours daily; and (iii) evaluate whether kids aged 15 spend twice as much time as kids aged 10.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Around 1.8 hours; (ii) Around age 13–14; (iii) False — time actually decreases from age 10 to age 15 (not doubled)', true],
                    ['(i) Around 0.5 hours; (ii) Age 6; (iii) True — 15-year-olds spend exactly double', false],
                    ['(i) Around 3.5 hours; (ii) Age 18; (iii) True — time increases linearly with age', false],
                    ['(i) Around 1.8 hours; (ii) Age 8; (iii) False — both spend 0 hours', false],
                ],
                'solution' => "Step 1: At age 10 in urban areas, the curve is near 1.8 hours/day.\nStep 2: Rural children spend around 1.5 hours/day near age 13–14.\nStep 3: From age 10 to age 15, daily time spent on hobbies/games declines rather than doubling, so the claim is false.\nAnswer: (i) Around 1.8 hours; (ii) Around age 13–14; (iii) False — time actually decreases from age 10 to age 15 (not doubled)",
            ],
            [
                'name' => '[Board S2] Q35. Interpret the sunrise and sunset line graphs across the year for Indian locations (such as Kibithu, Ghuar Moti, Srinagar, and Kanyakumari): how do you tell sunrise lines from sunset lines, and what patterns appear across seasons?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Sunrise is morning (~5–7:30 AM) & sunset evening (~5–7:30 PM); Kibithu is earlier than Ghuar Moti; Srinagar swings widely while Kanyakumari stays steady', true],
                    ['Sunrise lines are always at 12:00 noon and sunset lines at midnight', false],
                    ['Kanyakumari has the largest seasonal variation while Srinagar stays constant', false],
                    ['Western Ghuar Moti sees earlier sunrise than eastern Kibithu', false],
                ],
                'solution' => "Step 1: Sunrise curves sit in the morning band (~5 AM–7:30 AM) and sunset curves sit in the evening band (~5 PM–7:30 PM).\nStep 2: Easternmost Kibithu experiences both sunrise and sunset earlier than westernmost Ghuar Moti.\nStep 3: Higher-latitude Srinagar shows wide seasonal shifts (early sunrise/late sunset in summer, late sunrise/early sunset in winter), whereas equatorial Kanyakumari has much smaller seasonal variation.\nAnswer: Sunrise lines lie in the morning hours (~5:00–7:30 AM) and sunset lines in the evening (~5:00–7:30 PM); eastern Kibithu sees earlier sunrise/sunset than western Ghuar Moti; northern Srinagar has large seasonal day-length swings while southern Kanyakumari stays nearly constant",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Salt Price Trends:\nA table records retail prices of iodised salt in January from 2016 to 2025 across several states including Andaman and Nicobar Islands, Assam, Gujarat, Mizoram, Uttar Pradesh, and West Bengal.\n(i) Why is choosing an appropriate vertical scale important before plotting a line graph?\n(ii) How can you compare price stability vs. fluctuation between two states?\n(iii) What does a steady rise from 2016 to 2025 indicate?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) It ensures all data points fit cleanly and differences are clearly visible without distortion; (ii) Flat lines show stability while jagged/steep lines show fluctuation; (iii) General price inflation over the decade', true],
                    ['(i) Vertical scale has no effect on a graph; (ii) Steep lines mean zero change; (iii) Salt became free in 2025', false],
                    ['(i) To hide high values; (ii) Only the first year matters; (iii) Steady rise means prices fell', false],
                    ['(i) To make all states overlap; (ii) Horizontal lines mean rapid fluctuation; (iii) Population decreased', false],
                ],
                'solution' => "Step 1: A suitable vertical scale keeps all state prices legible and prevents misleading exaggeration or flattening.\nStep 2: Smooth/flat segments indicate price stability, while sharp ups and downs indicate fluctuations.\nStep 3: A steady upward trend from 2016 to 2025 reflects gradual inflation in retail salt prices.\nAnswer: (i) It ensures all data points fit cleanly and differences are clearly visible without distortion; (ii) Flat lines show stability while jagged/steep lines show fluctuation; (iii) General price inflation over the decade",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Monthly Births in India:\nA line graph tracks monthly live births in India from around mid-2017 to early 2020 on a scale marked in millions (0.5M, 1M, 1.5M, 2M).\n(i) What does 1.5M represent on the vertical axis?\n(ii) Approximately how many live births per month are shown around mid-2017?\n(iii) How can you estimate the total number of births in a full year like 2019 from monthly points?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1.5 million (15 lakh) live births; (ii) Around 1.5M–1.8M births/month; (iii) Sum the 12 monthly values for 2019 (or multiply the 2019 monthly average by 12)', true],
                    ['(i) 1,500 births; (ii) 0.2M; (iii) Multiply only January’s value by 2', false],
                    ['(i) 150 million; (ii) 5M; (iii) Subtract December from January', false],
                    ['(i) 1.5 thousand; (ii) 10M; (iii) Take the median of 2017 and 2020', false],
                ],
                'solution' => "Step 1: 1.5M stands for 1.5 million (15,00,000) live births.\nStep 2: Mid-2017 values sit around 1.5M–1.8M per month.\nStep 3: Summing the 12 monthly readings from January to December 2019 gives the estimated annual total.\nAnswer: (i) 1.5 million (15 lakh) live births; (ii) Around 1.5M–1.8M births/month; (iii) Sum the 12 monthly values for 2019 (or multiply the 2019 monthly average by 12)",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Moonrise and Moonset Cycle:\nA graph plots moonrise and moonset times across dates 1 to 31 of a month.\n(i) How do moonrise and moonset times shift from day to day compared to sunrise and sunset?\n(ii) How do new moon (amavasya) and full moon (purnima) relate to when the Moon rises and sets relative to the Sun?\n(iii) Why do the curves show breaks or wrap-around across midnight (00:00)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Shifts ~50 min later daily; (ii) New moon rises/sets with Sun, full moon rises near sunset & sets near sunrise; (iii) Wraps from 24:00 to 00:00 across midnight', true],
                    ['(i) Moonrise stays fixed at 6:00 PM; (ii) Full moon rises at noon; (iii) Breaks mean the Moon disappeared for a week', false],
                    ['(i) Moonrise shifts earlier by 3 hours daily; (ii) New moon rises at midnight; (iii) Midnight is not plotted on clocks', false],
                    ['(i) Identical to sunrise/sunset; (ii) Unrelated to lunar phases; (iii) Caused by printing errors', false],
                ],
                'solution' => "Step 1: Unlike sunrise/sunset, moonrise and moonset shift later by roughly 50 minutes every day.\nStep 2: On amavasya (new moon), the Moon rises and sets near sunrise and sunset; on purnima (full moon), it rises around sunset and sets around sunrise.\nStep 3: Because the time axis runs from 00:00 to 24:00, crossing midnight wraps the plotted line from the top (24:00) back to the bottom (00:00).\nAnswer: (i) Moonrise/moonset shift later by ~50 minutes each day (unlike sunrise/sunset which change slowly); (ii) At new moon it rises/sets with the Sun, at full moon it rises near sunset and sets near sunrise; (iii) When the time passes 24:00 (midnight), it wraps to 00:00 on the next day",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Tales by Dots and Lines, Board Set-2',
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
