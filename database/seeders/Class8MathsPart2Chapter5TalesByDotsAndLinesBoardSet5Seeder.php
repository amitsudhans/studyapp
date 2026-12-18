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

class Class8MathsPart2Chapter5TalesByDotsAndLinesBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. The arithmetic mean of 2 and 4 is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Mean = (2 + 4) / 2 = 6 / 2 = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S5] Q2. On a dot plot for 2, 4, 9, what is the arithmetic mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['7', false],
                ],
                'solution' => "Step 1: Mean = (2 + 4 + 9) / 3 = 15 / 3 = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S5] Q3. If the mean of 11 numbers is 79/11 (≈ 7.18), what is the mean when every number is increased by 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['189/11 (≈ 17.18)', true],
                    ['79/11', false],
                    ['10', false],
                    ['790/11', false],
                ],
                'solution' => "Step 1: Adding 10 to each number adds 10 to the mean: 79/11 + 10 = 189/11 ≈ 17.18.\nAnswer: 189/11 (≈ 17.18)",
            ],
            [
                'name' => '[Board S5] Q4. If every value in a data set is multiplied by 5, the new average is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 times the previous average', true],
                    ['5 more than the previous average', false],
                    ['5 less than the previous average', false],
                    ['One-fifth of the previous average', false],
                ],
                'solution' => "Step 1: Scaling every data value by 5 scales the arithmetic mean by 5.\nAnswer: 5 times the previous average",
            ],
            [
                'name' => '[Board S5] Q5. What is the mean of the first 50 natural numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25.5', true],
                    ['25', false],
                    ['50', false],
                    ['50.5', false],
                ],
                'solution' => "Step 1: Mean = (1 + 50) / 2 = 25.5.\nAnswer: 25.5",
            ],
            [
                'name' => '[Board S5] Q6. What is the median of the sorted numbers 3, 5, 7, 8, 9, 11, 13?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['9', false],
                    ['11', false],
                ],
                'solution' => "Step 1: The middle (4th) value out of 7 sorted numbers is 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S5] Q7. In the sorted list 8, 10, 19, 23, 26, 34, 40, 41, 41, 48, 51, 55, 70, 84, 91, 92, what is the median?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['41', true],
                    ['40', false],
                    ['44.5', false],
                    ['48', false],
                ],
                'solution' => "Step 1: The 8th and 9th values in the 16-item list are both 41, so Median = (41 + 41) / 2 = 41.\nAnswer: 41",
            ],
            [
                'name' => '[Board S5] Q8. In the data 12, 47, 8, 73, 18, 35, 39, 8, 29, 25, p, if the median is 29, which of the following can be p?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', true],
                    ['8', false],
                    ['10', false],
                    ['20', false],
                ],
                'solution' => "Step 1: Sorted known values: 8, 8, 12, 18, 25, 29, 35, 39, 47, 73.\nStep 2: For p = 30, the 6th value in 8, 8, 12, 18, 25, 29, 30, 35, 39, 47, 73 is 29.\nAnswer: 30",
            ],
            [
                'name' => '[Board S5] Q9. If the mean of 8 numbers is 10.375, what is their sum?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['83', true],
                    ['80', false],
                    ['84', false],
                    ['88', false],
                ],
                'solution' => "Step 1: Sum = 8 × 10.375 = 83.\nAnswer: 83",
            ],
            [
                'name' => '[Board S5] Q10. In a spreadsheet, which formula calculates the sum of cells B3 through G3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['=SUM(B3:G3)', true],
                    ['=AVERAGE(B3:G3)', false],
                    ['=COUNT(B3:G3)', false],
                    ['=MIN(B3:G3)', false],
                ],
                'solution' => "Step 1: =SUM(B3:G3) sums the range from B3 to G3.\nAnswer: =SUM(B3:G3)",
            ],
            [
                'name' => '[Board S5] Q11. In a spreadsheet table with columns A (Name), B (Odia), C (Telugu), D (English), E (Maths), F (Social), G (Science), which cell contains the first student’s (Ratna, row 2) Science marks?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['G2', true],
                    ['E2', false],
                    ['F2', false],
                    ['H2', false],
                ],
                'solution' => "Step 1: Column G is Science and Ratna is in row 2, giving cell G2.\nAnswer: G2",
            ],
            [
                'name' => '[Board S5] Q12. Line graphs are particularly useful for showing:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Changes over time or across an ordered variable', true],
                    ['Only static counts in one single instant', false],
                    ['Cell formulas in a spreadsheet', false],
                    ['Geometric angle bisectors', false],
                ],
                'solution' => "Step 1: Line graphs effectively display trends and changes across time or an ordered numerical axis.\nAnswer: Changes over time or across an ordered variable",
            ],
            [
                'name' => '[Board S5] Q13. In the monthly maximum temperature graph (Kerala vs. Punjab), Punjab’s monthly maximum temperature is lowest around which month?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['January (around 19°C)', true],
                    ['June (around 38°C)', false],
                    ['August (around 35°C)', false],
                    ['October (around 33°C)', false],
                ],
                'solution' => "Step 1: Punjab’s monthly maximum temperature is lowest in winter around January (about 19°C).\nAnswer: January (around 19°C)",
            ],
            [
                'name' => '[Board S5] Q14. In the space object launches graph (2012–2024), what is the approximate worldwide launch count shown in 2023?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Around 2,900', true],
                    ['Around 500', false],
                    ['Around 1,500', false],
                    ['Around 4,500', false],
                ],
                'solution' => "Step 1: On the space object launches graph, worldwide launches in 2023 reached roughly 2,900.\nAnswer: Around 2,900",
            ],
            [
                'name' => '[Board S5] Q15. In the coastal rainfall graphs, Kovalam, Udupi, and Mumbai are located along which coast?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['West coast', true],
                    ['East coast', false],
                    ['Northern mountains', false],
                    ['Central plateau', false],
                ],
                'solution' => "Step 1: Kovalam, Udupi, and Mumbai lie along India’s west coast.\nAnswer: West coast",
            ],
            [
                'name' => '[Board S5] Q16. In the “Wheat vs Rice” infographic, which state has a score of −93?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rajasthan', true],
                    ['Kerala', false],
                    ['Manipur', false],
                    ['Odisha', false],
                ],
                'solution' => "Step 1: Rajasthan has a score of −93, indicating strong wheat preference.\nAnswer: Rajasthan",
            ],
            [
                'name' => '[Board S5] Q17. On Manoj’s 24-hour activity strip, how many boxes make up a 1-hour period?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 boxes', true],
                    ['1 box', false],
                    ['3 boxes', false],
                    ['4 boxes', false],
                ],
                'solution' => "Step 1: Each box represents 30 minutes, so 2 boxes make 1 hour.\nAnswer: 2 boxes",
            ],
            [
                'name' => '[Board S5] Q18. In the “Night sleep across ages” graph, why does the plot look like a smooth curve rather than a jagged line of a few segments?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because it has 80 closely spaced data points', true],
                    ['Because it has only 2 data points', false],
                    ['Because it uses negative numbers', false],
                    ['Because it measures rainfall', false],
                ],
                'solution' => "Step 1: Connecting 80 closely spaced age data points (ages 6 to 75+) gives the appearance of a smooth curve.\nAnswer: Because it has 80 closely spaced data points",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): Inserting a value greater than the current mean increases the mean.\nReason (R): The new value adds more than the current average share, raising the total divided by the increased count.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why adding an above-mean value pulls the mean upward.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): Using distinct markers on a multi-line graph improves readability.\nReason (R): Readers can tell series apart even without relying solely on colour.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Distinct marker shapes make multi-line graphs accessible in greyscale printouts and for colour-vision differences.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Find the mean of 3 and 7.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['10', false],
                ],
                'solution' => "Step 1: Mean = (3 + 7) / 2 = 10 / 2 = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S5] Q22. What happens to the mean of a data set when a value equal to the mean is included?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['The mean remains unchanged', true],
                    ['The mean increases', false],
                    ['The mean decreases', false],
                    ['The mean doubles', false],
                ],
                'solution' => "Step 1: Including a value equal to the mean adds zero net imbalance, so the mean stays the same.\nAnswer: The mean remains unchanged",
            ],
            [
                'name' => '[Board S5] Q23. State the median of 3, 5, 7, 8, 9, 11, 13 after adding 11.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8.5', true],
                    ['8', false],
                    ['9', false],
                    ['9.5', false],
                ],
                'solution' => "Step 1: New sorted list: 3, 5, 7, 8, 9, 11, 11, 13 (8 values).\nStep 2: Median = (8 + 9) / 2 = 8.5.\nAnswer: 8.5",
            ],
            [
                'name' => '[Board S5] Q24. Which city in the east-coast rainfall graph receives its main peak around November?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Rameswaram (and Chennai)', true],
                    ['Udupi', false],
                    ['Mumbai', false],
                    ['Kovalam', false],
                ],
                'solution' => "Step 1: On the east-coast rainfall graph, Rameswaram (and Chennai) peak around November during the northeast monsoon.\nAnswer: Rameswaram (and Chennai)",
            ],
            [
                'name' => '[Board S5] Q25. How many 30-minute boxes represent 24 hours on Manoj’s strip?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['48 boxes', true],
                    ['24 boxes', false],
                    ['12 boxes', false],
                    ['30 boxes', false],
                ],
                'solution' => "Step 1: 24 hours ÷ 0.5 hour per box = 48 boxes.\nAnswer: 48 boxes",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. For 10, 10, 11, 17 with mean 12, explain what happens to LHS and RHS distances if a candidate centre larger than 12 is chosen.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['LHS distance sum increases above 5 while RHS distance sum decreases below 5, so LHS > RHS and it fails to balance', true],
                    ['LHS distance sum decreases while RHS distance sum increases', false],
                    ['Both LHS and RHS distance sums stay equal to 5', false],
                    ['Both LHS and RHS distance sums become 0', false],
                ],
                'solution' => "Step 1: Moving the candidate centre right past 12 moves it farther from 10, 10, 11 (increasing LHS) and closer to 17 (decreasing RHS).\nStep 2: Thus LHS > RHS, proving any point > 12 cannot be the balance point.\nAnswer: LHS distance sum increases above 5 while RHS distance sum decreases below 5, so LHS > RHS and it fails to balance",
            ],
            [
                'name' => '[Board S5] Q27. Using algebra, prove that if every value x₁, x₂, ..., xₙ with mean a is multiplied by 5, the new mean is 5a.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['New mean = (5x₁ + 5x₂ + ... + 5xₙ)/n = 5(x₁ + x₂ + ... + xₙ)/n = 5a', true],
                    ['New mean = (5x₁ + x₂ + ... + xₙ)/n = a + 5', false],
                    ['New mean = 5a/n', false],
                    ['New mean = a + 5', false],
                ],
                'solution' => "Step 1: Given (x₁ + ... + xₙ)/n = a.\nStep 2: New mean = (5x₁ + 5x₂ + ... + 5xₙ)/n = 5[(x₁ + ... + xₙ)/n] = 5a.\nAnswer: New mean = (5x₁ + 5x₂ + ... + 5xₙ)/n = 5(x₁ + x₂ + ... + xₙ)/n = 5a",
            ],
            [
                'name' => '[Board S5] Q28. Coach Balwan recorded wrestler weights 42, 40, 39, 33, 48, 38, 42, 35, 32, and one smudged weight w kg with mean 39.2 kg. Find w.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['43 kg', true],
                    ['41 kg', false],
                    ['45 kg', false],
                    ['39 kg', false],
                ],
                'solution' => "Step 1: Total weight of 10 wrestlers = 10 × 39.2 = 392 kg.\nStep 2: Sum of 9 known weights = 349 kg ⇒ w = 392 − 349 = 43 kg.\nAnswer: 43 kg",
            ],
            [
                'name' => '[Board S5] Q29. Venkayya’s average coconut harvest across 15 trees was recorded as 25.6, with one tree’s count overstated by 3. Find the actual total and the corrected average.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Actual total = 381; Corrected average = 25.4', true],
                    ['Actual total = 387; Corrected average = 25.8', false],
                    ['Actual total = 384; Corrected average = 25.6', false],
                    ['Actual total = 381; Corrected average = 25.2', false],
                ],
                'solution' => "Step 1: Recorded total = 15 × 25.6 = 384.\nStep 2: Actual total = 384 − 3 = 381.\nStep 3: Corrected average = 381 / 15 = 25.4.\nAnswer: Actual total = 381; Corrected average = 25.4",
            ],
            [
                'name' => '[Board S5] Q30. Explain why a line graph is preferred over a clustered column graph for 13 years and 4 categories of space launches (52 bars).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['52 clustered bars crowd the chart and hide year-to-year changes, whereas 4 trend lines clearly display growth and comparisons over time', true],
                    ['Column graphs cannot represent 4 categories', false],
                    ['Line graphs automatically double all values', false],
                    ['Clustered column graphs cannot show years', false],
                ],
                'solution' => "Step 1: 52 bars packed into 13 clusters create heavy visual clutter.\nStep 2: A line graph with 4 distinct lines cleanly highlights trajectories and turning points across 2012–2024.\nAnswer: 52 clustered bars crowd the chart and hide year-to-year changes, whereas 4 trend lines clearly display growth and comparisons over time",
            ],
            [
                'name' => '[Board S5] Q31. In the “Wheat vs Rice” infographic, explain what the colour scale from −100 to +100 represents.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['−100 represents 100% wheat preference, +100 represents 100% rice preference, and 0 represents an equal balance between wheat and rice', true],
                    ['−100 represents 100% rice and +100 represents 100% wheat', false],
                    ['−100 to +100 represents temperature in °C', false],
                    ['−100 to +100 represents annual rainfall in mm', false],
                ],
                'solution' => "Step 1: Negative values (down to −100) indicate wheat dominance, positive values (up to +100) indicate rice dominance, and 0 indicates balanced preference.\nAnswer: −100 represents 100% wheat preference, +100 represents 100% rice preference, and 0 represents an equal balance between wheat and rice",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. In a class of 36 students, family sizes 3, 4, 5, 6, 7, 8, 9, 10 have frequencies 3, 11, 9, 7, 3, 1, 1, 1. Find the mean and median family size, and explain how cumulative frequencies locate the middle values.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Mean = 188/36 ≈ 5.22, Median = 5; cumulative frequencies (3, 14, 23...) show both 18th and 19th ordered values lie in family size 5', true],
                    ['Mean = 5.0, Median = 4; 18th and 19th values lie in size 4', false],
                    ['Mean = 188/36 ≈ 5.22, Median = 5.5', false],
                    ['Mean = 6.0, Median = 6', false],
                ],
                'solution' => "Step 1: Sum = 3(3)+4(11)+5(9)+6(7)+7(3)+8(1)+9(1)+10(1) = 188 ⇒ Mean = 188/36 ≈ 5.22.\nStep 2: Cumulative frequencies: 3 (size 3), 14 (up to size 4), 23 (up to size 5).\nStep 3: The 18th and 19th values fall between 15 and 23, so both are 5 ⇒ Median = 5.\nAnswer: Mean = 188/36 ≈ 5.22, Median = 5; cumulative frequencies (3, 14, 23...) show both 18th and 19th ordered values lie in family size 5",
            ],
            [
                'name' => '[Board S5] Q33. Apply the two-step graph-reading process (Step 1: Identify what is given; Step 2: Infer and interpret) to compare Kerala and Punjab in the monthly maximum temperature graph.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Step 1: Punjab swings from ~19°C (Jan) to ~38°C (Jun) while Kerala stays steady (29°C–33°C); Step 2: Coastal Kerala is moderated by the sea whereas inland Punjab has extreme summer and winter seasons', true],
                    ['Step 1: Both states peak at 38°C; Step 2: Kerala is inland and Punjab is coastal', false],
                    ['Step 1: Kerala swings more than Punjab; Step 2: Seasons do not affect Punjab', false],
                    ['Step 1: Read only December; Step 2: Temperatures are identical', false],
                ],
                'solution' => "Step 1 (Identify what is given): Punjab rises sharply from ~19°C in Jan to ~38°C in Jun and falls to ~23°C in Dec; Kerala stays relatively flat between ~29°C and ~33°C.\nStep 2 (Infer & interpret): Kerala’s proximity to the sea moderates temperatures, whereas inland Punjab experiences large seasonal extremes.\nAnswer: Step 1: Punjab swings from ~19°C (Jan) to ~38°C (Jun) while Kerala stays steady (29°C–33°C); Step 2: Coastal Kerala is moderated by the sea whereas inland Punjab has extreme summer and winter seasons",
            ],
            [
                'name' => '[Board S5] Q34. Sudhakar’s class (24 students) had an average height of 150.2 cm measured while wearing shoes adding 1 cm each. Explain why re-measuring is unnecessary and give the true average height.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Subtracting 1 cm from all 24 measurements shifts the mean by −1 cm, so re-measuring is unnecessary; True average height = 149.2 cm', true],
                    ['True average height = 151.2 cm', false],
                    ['True average height = 150.2 − 24 = 126.2 cm', false],
                    ['Re-measuring is required because averages cannot be adjusted', false],
                ],
                'solution' => "Step 1: By the shift property of the arithmetic mean, subtracting a constant 1 cm from every student’s height reduces the mean by 1 cm.\nStep 2: True average height = 150.2 − 1 = 149.2 cm.\nAnswer: Subtracting 1 cm from all 24 measurements shifts the mean by −1 cm, so re-measuring is unnecessary; True average height = 149.2 cm",
            ],
            [
                'name' => '[Board S5] Q35. Justify whether each statement is always true, sometimes true, or never true: (i) Removing a value less than the median decreases the median; (ii) Including a value less than the mean decreases the mean; (iii) Including any 4 values does not affect the median.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Never true (median stays same or increases); (ii) Always true (lowers the balance point); (iii) Sometimes true (depends on whether added values balance around the median)', true],
                    ['(i) Always true; (ii) Always true; (iii) Never true', false],
                    ['(i) Sometimes true; (ii) Never true; (iii) Always true', false],
                    ['(i) Never true; (ii) Sometimes true; (iii) Always true', false],
                ],
                'solution' => "Step 1: (i) Never true — removing a value smaller than the median shifts the middle rank right, so the median never decreases.\nStep 2: (ii) Always true — adding a value smaller than the mean reduces the mean.\nStep 3: (iii) Sometimes true — e.g. adding 2 values below and 2 above the median can keep it unchanged, while adding 4 values above it raises the median.\nAnswer: (i) Never true (median stays same or increases); (ii) Always true (lowers the balance point); (iii) Sometimes true (depends on whether added values balance around the median)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Weekly Cycle Rides:\nA dot plot shows weekly cycle rides of students (4 students rode twice).\n(i) If every student rides 1 more time next week, what are the new mean and median relative to this week’s?\n(ii) State the algebraic property behind this shift in the mean.\n(iii) How do you find the median from a dot plot?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Both increase by 1; (ii) If mean of xᵢ is a, mean of (xᵢ + c) is a + c; (iii) Count dots from either end to find the middle dot(s)', true],
                    ['(i) Mean increases by 1, median stays same; (ii) Mean becomes c·a; (iii) Find the tallest stack', false],
                    ['(i) Both stay unchanged; (ii) Mean is invariant under addition; (iii) Average min and max', false],
                    ['(i) Mean increases by 4; (ii) 4 students rode twice; (iii) Read the leftmost dot', false],
                ],
                'solution' => "Step 1: Shifting every data value by +1 shifts both mean and median by +1.\nStep 2: Algebraically, adding c to every observation adds c to the mean.\nStep 3: On a dot plot, the median is the middle dot when counting in order from the ends.\nAnswer: (i) Both increase by 1; (ii) If mean of xᵢ is a, mean of (xᵢ + c) is a + c; (iii) Count dots from either end to find the middle dot(s)",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Coastal Rainfall:\nLine graphs show monthly average rainfall across west-coast and east-coast cities.\n(i) Which months have peak rainfall for Udupi, Mumbai, and Kovalam?\n(ii) Which months are relatively dry?\n(iii) How is monthly average rainfall compiled over several years?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) June–July (southwest monsoon); (ii) January–March; (iii) Take the arithmetic mean of each month’s total rainfall across multiple years', true],
                    ['(i) November–December; (ii) June–July; (iii) Record only the wettest year', false],
                    ['(i) January–February; (ii) August–September; (iii) Multiply monthly rain by 12', false],
                    ['(i) April–May; (ii) July–August; (iii) Take the median of daily temperatures', false],
                ],
                'solution' => "Step 1: Udupi, Mumbai, and Kovalam peak in June–July.\nStep 2: January–March are relatively dry.\nStep 3: Multi-year monthly average rainfall is computed by averaging each month’s rainfall totals over many years.\nAnswer: (i) June–July (southwest monsoon); (ii) January–March; (iii) Take the arithmetic mean of each month’s total rainfall across multiple years",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Night Sleep Across Ages:\nLine graphs from the National Time Use Survey show typical night sleep hours across ages 6 to 75.\n(i) Around what value is typical night sleep near age 6?\n(ii) Around which ages is daily night sleep close to 8 hours?\n(iii) What happens to typical daily night sleep after age 50?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Around 9.5–10 hours; (ii) Roughly ages 20–50; (iii) It increases slightly again into older age', true],
                    ['(i) Around 5 hours; (ii) Ages 6–10; (iii) It drops to 3 hours', false],
                    ['(i) Around 12 hours; (ii) Ages 60–75; (iii) It stays flat at 8 hours', false],
                    ['(i) Around 7 hours; (ii) Age 6 only; (iii) It falls steadily to 0', false],
                ],
                'solution' => "Step 1: Near age 6, night sleep is around 9.5–10 hours.\nStep 2: Between roughly ages 20 and 50, it is close to 8 hours.\nStep 3: After age 50, typical daily night sleep rises slightly again.\nAnswer: (i) Around 9.5–10 hours; (ii) Roughly ages 20–50; (iii) It increases slightly again into older age",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Tales by Dots and Lines, Board Set-5',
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
