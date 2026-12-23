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

class Class6MathsChapter4DataHandlingAndPresentationBoardSet2Seeder extends Seeder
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
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 4: Data Handling and Presentation', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S2] Q1. When recording tally marks, how is a count of 5 represented?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Four vertical strokes with a line drawn through them', true],
                    ['Five separate horizontal lines', false],
                    ['A circle around 5 dots', false],
                    ['A single thick bar', false],
                ],
                'solution' => "Step 1: On reaching 5, a diagonal/cross line is drawn through the previous 4 vertical strokes.\nAnswer: Four vertical strokes with a line drawn through them",
            ],
            [
                'name' => '[Board S2] Q2. For which question DOES Pari need to carry out data collection (page 76)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['How much water is getting wasted in her locality?', true],
                    ['When did India get independence?', false],
                    ['What is the capital of India?', false],
                    ['How many days are in a week?', false],
                ],
                'solution' => "Step 1: Measuring local water wastage requires observing/collecting data.\nAnswer: How much water is getting wasted in her locality?",
            ],
            [
                'name' => '[Board S2] Q3. In Shri Nilesh\'s sweets table (page 76), how many students chose Barfi and Rasgulla respectively?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 and 7', true],
                    ['6 and 9', false],
                    ['13 and 3', false],
                    ['7 and 9', false],
                ],
                'solution' => "Step 1: Barfi = ||| (3); Rasgulla = |||| || (7).\nAnswer: 3 and 7",
            ],
            [
                'name' => '[Board S2] Q4. In Sushri Sandhya\'s shoe-size data (page 77), what is the smallest shoe size in the class?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['4', false],
                    ['5', false],
                    ['2', false],
                ],
                'solution' => "Step 1: The sorted list starts at 3, 3, 3, ...\nAnswer: 3",
            ],
            [
                'name' => '[Board S2] Q5. When students count the letters c, e, i, r, x in any English news article (page 78), which letter is almost always found the LEAST number of times?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['x', true],
                    ['e', false],
                    ['i', false],
                    ['r', false],
                ],
                'solution' => "Step 1: Page 78 notes almost everyone gets the ascending order 'x, c, r, i, e'.\nAnswer: x",
            ],
            [
                'name' => '[Board S2] Q6. In the "Modes of Travelling" pictograph (page 79, 1 symbol = 1 student), which mode of travel is used by the LEAST number of students?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Cycle (3 students)', true],
                    ['Private car (4 students)', false],
                    ['Public bus (5 students)', false],
                    ['Walking (7 students)', false],
                ],
                'solution' => "Step 1: Cycle has only 3 symbols, the fewest.\nAnswer: Cycle (3 students)",
            ],
            [
                'name' => '[Board S2] Q7. In Nand Kishor\'s sleep pictograph (1 triangle = 10 children, page 80), how many children "Never" slept at least 9 hours (4 triangles)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40 children', true],
                    ['50 children', false],
                    ['25 children', false],
                    ['4 children', false],
                ],
                'solution' => "Step 1: 4 × 10 = 40 children.\nAnswer: 40 children",
            ],
            [
                'name' => '[Board S2] Q8. In Jarina\'s pictograph of present students (page 82, 1 smiley = 5 students), how many smileys are needed for Class II (35 students)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 smileys', true],
                    ['5 smileys', false],
                    ['6 smileys', false],
                    ['3.5 smileys', false],
                ],
                'solution' => "Step 1: 35 ÷ 5 = 7 smileys.\nAnswer: 7 smileys",
            ],
            [
                'name' => '[Board S2] Q9. In Magan Bhai\'s kite sales (page 84–85), who purchased the MAXIMUM number of kites?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Poonam Ben (700 kites)', true],
                    ['Jasmeet (450 kites)', false],
                    ['Rani (300 kites)', false],
                    ['Chaman (250 kites)', false],
                ],
                'solution' => "Step 1: Poonam Ben purchased 700 kites, the highest.\nAnswer: Poonam Ben (700 kites)",
            ],
            [
                'name' => '[Board S2] Q10. In Lakhanpal\'s absentee bar graph (page 86), how many students were absent in Class 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 students', true],
                    ['3 students', false],
                    ['4 students', false],
                    ['7 students', false],
                ],
                'solution' => "Step 1: Bar for Class 2 reaches height 5.\nAnswer: 5 students",
            ],
            [
                'name' => '[Board S2] Q11. In the Delhi traffic bar graph (page 87), during which hour was traffic the HEAVIEST (1,200 vehicles)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7–8 a.m.', true],
                    ['8–9 a.m.', false],
                    ['6–7 a.m.', false],
                    ['11 a.m.–12 noon', false],
                ],
                'solution' => "Step 1: The longest bar is for 7–8 a.m. with 1,200 vehicles.\nAnswer: 7–8 a.m.",
            ],
            [
                'name' => '[Board S2] Q12. In India\'s population bar graph (page 88–89, 1 unit = 10 crores), a bar of length 8 units represents:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['80 crores', true],
                    ['8 crores', false],
                    ['50 crores', false],
                    ['100 crores', false],
                ],
                'solution' => "Step 1: 8 × 10 crores = 80 crores.\nAnswer: 80 crores",
            ],
            [
                'name' => '[Board S2] Q13. In Smriti\'s 8-match runs bar graph (page 90–91), which scale was chosen so the graph would not be tediously tall?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 unit length = 10 runs', true],
                    ['1 unit length = 1 run', false],
                    ['1 unit length = 500 runs', false],
                    ['1 unit length = 2 runs', false],
                ],
                'solution' => "Step 1: With scores up to 100, 1 unit = 10 runs keeps the graph to 10 units high.\nAnswer: 1 unit length = 10 runs",
            ],
            [
                'name' => '[Board S2] Q14. In Samantha\'s tea-garden insect survey (page 93), which insect was seen the MOST (10) and which the LEAST (2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Most: Caterpillars (10); Least: Grasshoppers (2)', true],
                    ['Most: Mites (6); Least: Butterflies (3)', false],
                    ['Most: Beetles (5); Least: Caterpillars (10)', false],
                    ['Most: Butterflies (3); Least: Mites (6)', false],
                ],
                'solution' => "Step 1: Data: Mites 6, Caterpillars 10, Beetles 5, Butterflies 3, Grasshoppers 2.\nAnswer: Most: Caterpillars (10); Least: Grasshoppers (2)",
            ],
            [
                'name' => '[Board S2] Q15. In Chinu\'s transport frequency table (Solution [40]), which means of transport was used the MOST?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bike (13)', true],
                    ['Scooter (9)', false],
                    ['Car (6)', false],
                    ['Bus (4)', false],
                ],
                'solution' => "Step 1: Bike had frequency 13, the highest.\nAnswer: Bike (13)",
            ],
            [
                'name' => '[Board S2] Q16. In Bumrah\'s 30-match wickets table (page 95), in how many matches did he take 4 wickets?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 matches', true],
                    ['4 matches', false],
                    ['8 matches', false],
                    ['5 matches', false],
                ],
                'solution' => "Step 1: Reading row '4' in the table gives Number of Matches = 3.\nAnswer: 3 matches",
            ],
            [
                'name' => '[Board S2] Q17. In Shagufta and Divya\'s Project Tiger bar graph (page 100, Solution [44]), which years have mistakes in their drawn bars?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2006, 2010, 2014, and 2018', true],
                    ['Only 2022', false],
                    ['None of the bars have mistakes', false],
                    ['Only 2006', false],
                ],
                'solution' => "Step 1: Comparing bar lengths against table (1400, 1700, 2200, 3000, 3700) shows 2006, 2010, 2014, and 2018 are misplotted.\nAnswer: 2006, 2010, 2014, and 2018",
            ],
            [
                'name' => '[Board S2] Q18. To represent the heights of the tallest persons in each class in your school, which graph is more intuitive (page 103)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A bar graph with vertical bars (column graph)', true],
                    ['A horizontal bar graph only', false],
                    ['A tally table without numbers', false],
                    ['A 3D triangle with varying widths', false],
                ],
                'solution' => "Step 1: Heights measured upward from the ground are best shown with vertical bars.\nAnswer: A bar graph with vertical bars (column graph)",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): A bar graph is preferred over a pictograph when the data values are very large or not exact multiples of a convenient symbol.\nReason (R): Drawing hundreds of symbols or fractional parts of a symbol (like 3/10 of a smiley) is time-consuming and hard to read accurately.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Bar graphs handle large and non-multiple frequencies smoothly via a continuous scale.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): In an infographic of mountain heights, using wider triangles for taller mountains gives a completely unbiased comparison of heights.\nReason (R): Varying the width of triangles implies extra information about mountain width that may mislead the viewer.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Equal-width bars compare heights fairly; wider triangles can mislead (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. Define "data" and "pictograph" in one sentence each.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Data is any collection of facts, numbers, measures, or observations conveying information; a pictograph represents data using pictures or symbols with a specified scale', true],
                    ['Data is only a bar graph; a pictograph is only a tally mark', false],
                    ['Data means 3D mountains; a pictograph means vertical columns', false],
                    ['Both mean frequency tables with no pictures', false],
                ],
                'solution' => "Step 1: State the Summary definitions from pages 105–106.\nAnswer: Data is any collection of facts, numbers, measures, or observations conveying information; a pictograph represents data using pictures or symbols with a specified scale",
            ],
            [
                'name' => '[Board S2] Q22. How did arranging the 27 shoe sizes in ascending order help Sushri Sandhya (page 77)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['In ascending order, identical sizes are grouped together, making frequencies easy to count and min/max values immediately visible', true],
                    ['It doubled the number of students', false],
                    ['It hid the smallest shoe size', false],
                    ['It converted shoe sizes into bar heights automatically', false],
                ],
                'solution' => "Step 1: Ordered data groups repeated values together for quick counting.\nAnswer: In ascending order, identical sizes are grouped together, making frequencies easy to count and min/max values immediately visible",
            ],
            [
                'name' => '[Board S2] Q23. In Magan Bhai\'s kite sales (Chaman 250, Rani 300, Rukhsana 100, Jasmeet 450, Jetha Lal 250, Poonam Ben 700), is Rukhsana right that Poonam Ben bought more than double Rani\'s kites?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, because double of Rani\'s 300 kites is 600, and Poonam Ben bought 700 kites (700 > 600)', true],
                    ['No, because 700 < 600', false],
                    ['No, because Poonam Ben bought 450 kites', false],
                    ['Yes, because 300 × 2 = 700', false],
                ],
                'solution' => "Step 1: 2 × 300 = 600, and 700 = 600 + 100 > 600.\nAnswer: Yes, because double of Rani's 300 kites is 600, and Poonam Ben bought 700 kites (700 > 600)",
            ],
            [
                'name' => '[Board S2] Q24. In Lakhanpal\'s absentee bar graph (page 86), which class had the maximum absentees and how many students were absent in Class 2?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Maximum absentees: Class 8 (7 students); Class 2: 5 students', true],
                    ['Maximum absentees: Class 5; Class 2: 3 students', false],
                    ['Maximum absentees: Class 7; Class 2: 5 students', false],
                    ['Maximum absentees: Class 8; Class 2: 4 students', false],
                ],
                'solution' => "Step 1: Class 8 has 7 absentees (max); Class 2 has 5 absentees.\nAnswer: Maximum absentees: Class 8 (7 students); Class 2: 5 students",
            ],
            [
                'name' => '[Board S2] Q25. In the Delhi traffic bar graph (page 87), find the total vehicles during 8:00–10:00 a.m. and identify the hour with minimum traffic.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8:00–10:00 a.m. total = 1,800 vehicles (1000 + 800); Minimum traffic during 6–7 a.m. (~150 vehicles)', true],
                    ['1,200 vehicles; Minimum during 11–12 noon', false],
                    ['1,500 vehicles; Minimum during 7–8 a.m.', false],
                    ['2,200 vehicles; Minimum during 6–7 a.m.', false],
                ],
                'solution' => "Step 1: 8–9 a.m. (1000) + 9–10 a.m. (800) = 1,800. Minimum is 6–7 a.m. (~150).\nAnswer: 8:00–10:00 a.m. total = 1,800 vehicles (1000 + 800); Minimum traffic during 6–7 a.m. (~150 vehicles)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. Classify Pari\'s four questions (page 76) into those requiring data collection and those that do not: (a) Most popular TV show among classmates, (b) When India got independence, (c) Water wasted in her locality, (d) Capital of India.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Need data collection: (a) and (c); Do NOT need data collection: (b) and (d)', true],
                    ['Need data collection: (b) and (d); Do NOT need: (a) and (c)', false],
                    ['All four need data collection', false],
                    ['Only (a) needs data collection', false],
                ],
                'solution' => "Step 1: (a) and (c) require surveying/measuring; (b) 1947 and (d) New Delhi are fixed facts.\nAnswer: Need data collection: (a) and (c); Do NOT need data collection: (b) and (d)",
            ],
            [
                'name' => '[Board S2] Q27. In Nand Kishor\'s sleep pictograph (page 80, 1 triangle = 10 children), "Always" has 5 triangles, "Sometimes" has 2.5 triangles, and "Never" has 4 triangles. Find the number in each category and the total children surveyed.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Always = 50, Sometimes = 25, Never = 40; Total = 115 children', true],
                    ['Always = 5, Sometimes = 2.5, Never = 4; Total = 11.5', false],
                    ['Always = 50, Sometimes = 30, Never = 40; Total = 120', false],
                    ['Always = 40, Sometimes = 25, Never = 50; Total = 115', false],
                ],
                'solution' => "Step 1: 5×10=50, 2.5×10=25, 4×10=40.\nStep 2: 50 + 25 + 40 = 115.\nAnswer: Always = 50, Sometimes = 25, Never = 40; Total = 115 children",
            ],
            [
                'name' => '[Board S2] Q28. Describe the steps Chinu can follow to collect and organise data on vehicles passing his house from 9 a.m. to 10 a.m. (Solution [40]).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1) Prepare a 2-column table (Means of Transport, Frequency); 2) List vehicle types as they pass; 3) Record each passing vehicle using tally marks and count totals', true],
                    ['1) Guess the numbers without looking; 2) Draw a circle', false],
                    ['1) Write only the total number of vehicles without categories', false],
                    ['1) Count only bikes and ignore all other vehicles', false],
                ],
                'solution' => "Step 1: Use a 2-column frequency table with tally marks.\nAnswer: 1) Prepare a 2-column table (Means of Transport, Frequency); 2) List vehicle types as they pass; 3) Record each passing vehicle using tally marks and count totals",
            ],
            [
                'name' => '[Board S2] Q29. Explain why vertical bars (column graphs) are suited for heights of tallest students in each class, whereas horizontal bars are suited for lengths of longest rivers on each continent (page 103).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Vertical bars grow upward like physical heights; horizontal bars run sideways like river lengths parallel to the ground, matching intuition', true],
                    ['Vertical bars cannot show numbers above 100; horizontal bars cannot show numbers below 100', false],
                    ['Only horizontal bars can have a scale', false],
                    ['Only vertical bars can have equal spacing', false],
                ],
                'solution' => "Step 1: Matching visual orientation (vertical for height, horizontal for ground length) makes comparisons intuitive.\nAnswer: Vertical bars grow upward like physical heights; horizontal bars run sideways like river lengths parallel to the ground, matching intuition",
            ],
            [
                'name' => '[Board S2] Q30. In Pooja\'s Bhopal railway tickets bar graph (page 93–94: Vidisha 24, Jabalpur 20, Seoni 16, Indore 28, Sagar 16), find the bar height in units for all 5 cities using scale 1 unit = 4 tickets.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Vidisha: 6, Jabalpur: 5, Seoni: 4, Indore: 7, Sagar: 4 units', true],
                    ['Vidisha: 24, Jabalpur: 20, Seoni: 16, Indore: 28, Sagar: 16 units', false],
                    ['Vidisha: 6, Jabalpur: 5, Seoni: 4, Indore: 6, Sagar: 4 units', false],
                    ['Vidisha: 8, Jabalpur: 5, Seoni: 4, Indore: 7, Sagar: 4 units', false],
                ],
                'solution' => "Step 1: Divide each ticket count by 4: 24/4=6, 20/4=5, 16/4=4, 28/4=7, 16/4=4.\nAnswer: Vidisha: 6, Jabalpur: 5, Seoni: 4, Indore: 7, Sagar: 4 units",
            ],
            [
                'name' => '[Board S2] Q31. In the newspaper letter-counting activity (page 78), why do almost all students get the ascending frequency order "x, c, r, i, e" even when using different news articles?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because in English words, vowels like "e" and "i" and common consonants like "r" occur far more often than "c", while "x" is very rare', true],
                    ['Because every newspaper prints the exact same number of letters', false],
                    ['Because "x" is the most common letter in English', false],
                    ['Because students only count the first line of the article', false],
                ],
                'solution' => "Step 1: Letter frequencies in standard English text naturally follow this relative order across articles.\nAnswer: Because in English words, vowels like \"e\" and \"i\" and common consonants like \"r\" occur far more often than \"c\", while \"x\" is very rare",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. Using the 7 continents\' tallest mountains table (page 101: Everest 8848m, Aconcagua 6962m, Denali 6194m, Kilimanjaro 5895m, Elbrus 5642m, Vinson Massif 4892m, Kosciuszko 2228m), find: (a) how much taller Everest is than Kosciuszko, (b) the difference between Denali and Kilimanjaro, and (c) why a column graph is better than a table here.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 6,620 m (8848 − 2228); (b) 299 m (6194 − 5895); (c) A column graph lets you visually compare all heights at a glance', true],
                    ['(a) 5,620 m; (b) 399 m; (c) Tables cannot hold 4-digit numbers', false],
                    ['(a) 6,620 m; (b) 299 m; (c) Only pictographs work for mountains', false],
                    ['(a) 11,076 m; (b) 12,089 m', false],
                ],
                'solution' => "Step 1: 8848 − 2228 = 6,620 m.\nStep 2: 6194 − 5895 = 299 m.\nStep 3: Column graphs show relative heights immediately.\nAnswer: (a) 6,620 m (8848 − 2228); (b) 299 m (6194 − 5895); (c) A column graph lets you visually compare all heights at a glance",
            ],
            [
                'name' => '[Board S2] Q33. In Magan Bhai\'s kite sales (Chaman 250, Rani 300, Rukhsana 100, Jasmeet 450, Jetha Lal 250, Poonam Ben 700), determine the number of kite symbols (1 symbol = 100 kites) for all 6 shopkeepers and find the total kites sold.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Chaman: 2.5, Rani: 3, Rukhsana: 1, Jasmeet: 4.5, Jetha Lal: 2.5, Poonam Ben: 7 symbols; Total = 2,050 kites', true],
                    ['Chaman: 2, Rani: 3, Rukhsana: 1, Jasmeet: 4, Jetha Lal: 2, Poonam Ben: 7 symbols; Total = 1,900 kites', false],
                    ['Chaman: 25, Rani: 30, Rukhsana: 10, Jasmeet: 45, Jetha Lal: 25, Poonam Ben: 70; Total = 2,050', false],
                    ['Total = 2,150 kites', false],
                ],
                'solution' => "Step 1: Divide each by 100 (0.5 = half kite). Sum = 250+300+100+450+250+700 = 2,050.\nAnswer: Chaman: 2.5, Rani: 3, Rukhsana: 1, Jasmeet: 4.5, Jetha Lal: 2.5, Poonam Ben: 7 symbols; Total = 2,050 kites",
            ],
            [
                'name' => '[Board S2] Q34. In the Project Tiger bar graph (page 100: 2006=1400, 2010=1700, 2014=2200, 2018=3000, 2022=3700), explain what mistakes Shagufta and Divya made in plotting the bars and how to fix them.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['The bars for 2006 (~800 instead of 1400), 2010 (~1500 instead of 1700), 2014 (~3000 instead of 2200), and 2018 (~2200 instead of 3000) do not match the table; redraw each bar to its exact table value', true],
                    ['Only 2022 is wrong; all other bars match the table', false],
                    ['The scale should start at 1000 instead of 0', false],
                    ['The years 2014 and 2018 should be removed', false],
                ],
                'solution' => "Step 1: Check each bar against the horizontal axis (0–4000): 2014 and 2018 were swapped/misread, and 2006/2010 are too short.\nAnswer: The bars for 2006 (~800 instead of 1400), 2010 (~1500 instead of 1700), 2014 (~3000 instead of 2200), and 2018 (~2200 instead of 3000) do not match the table; redraw each bar to its exact table value",
            ],
            [
                'name' => '[Board S2] Q35. Compare Pictographs and Bar Graphs: state two advantages of pictographs, two limitations of pictographs, and why bar graphs are often preferred for large datasets.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Advantages: visual/suggestive and easy to read at a glance; Limitations: hard when data is large or not exact multiples of the key; Bar graphs use a continuous scale from 0 to show any frequency accurately', true],
                    ['Pictographs have no limitations and never need a scale', false],
                    ['Bar graphs cannot show frequencies above 50', false],
                    ['Pictographs are only used for negative numbers', false],
                ],
                'solution' => "Step 1: Contrast visual appeal of pictographs with scalability/precision of bar graphs (pp. 83, 85, 100, 106).\nAnswer: Advantages: visual/suggestive and easy to read at a glance; Limitations: hard when data is large or not exact multiples of the key; Bar graphs use a continuous scale from 0 to show any frequency accurately",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Present Students Pictograph (Pages 81–82):\nJarina and Sangita record students present in Classes I–VIII: 30, 35, 20, 25, 30, 25, 30, 20. Jarina uses 1 smiley = 5 students, while Sangita uses 1 smiley = 10 students (and half smiley = 5).\n(i) How many symbols does Jarina draw for Class IV (25 students)?\n(ii) How does Sangita represent Class II (35 students)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 5 smileys (25 ÷ 5); (ii) 3 full smileys and 1 half smiley (3×10 + 5 = 35)', true],
                    ['(i) 2.5 smileys; (ii) 7 full smileys', false],
                    ['(i) 6 smileys; (ii) 4 full smileys', false],
                    ['(i) 5 smileys; (ii) 3 full smileys only', false],
                ],
                'solution' => "Step 1: Jarina: 25 ÷ 5 = 5.\nStep 2: Sangita: 35 = 3×10 + 5 → 3 full + 1 half smiley.\nAnswer: (i) 5 smileys (25 ÷ 5); (ii) 3 full smileys and 1 half smiley (3×10 + 5 = 35)",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Jaspreet Bumrah's 30 Matches (Page 95–96):\nFaiz's table shows wickets taken: 0(2), 1(4), 2(6), 3(8), 4(3), 5(5), 6(1), 7(1).\n(i) Which wicket count occurred most frequently (in 8 matches)?\n(ii) Why is Mayank's sum (0+1+2+3+4+5+6+7 = 28) wrong, and what is the true total wickets?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3 wickets; (ii) It ignores how many matches each count occurred in; true total = 90 wickets', true],
                    ['(i) 7 wickets; (ii) True total = 30 wickets', false],
                    ['(i) 3 wickets; (ii) True total = 28 wickets', false],
                    ['(i) 5 wickets; (ii) True total = 90 wickets', false],
                ],
                'solution' => "Step 1: Highest frequency is 8 matches for 3 wickets.\nStep 2: Sum of (wickets × matches) = 90.\nAnswer: (i) 3 wickets; (ii) It ignores how many matches each count occurred in; true total = 90 wickets",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Samantha's Tea-Garden Insects (Page 93):\nSamantha counts Mites (6), Caterpillars (10), Beetles (5), Butterflies (3), Grasshoppers (2).\n(i) What is the total number of insects and critters Samantha saw?\n(ii) If she draws a bar graph with scale 1 unit = 2 insects, what are the bar heights for Caterpillars and Beetles?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 26; (ii) Caterpillars = 5 units, Beetles = 2.5 units', true],
                    ['(i) 24; (ii) Caterpillars = 10 units, Beetles = 5 units', false],
                    ['(i) 26; (ii) Caterpillars = 10 units, Beetles = 5 units', false],
                    ['(i) 28; (ii) Caterpillars = 5 units, Beetles = 3 units', false],
                ],
                'solution' => "Step 1: 6 + 10 + 5 + 3 + 2 = 26.\nStep 2: 10 ÷ 2 = 5 units; 5 ÷ 2 = 2.5 units.\nAnswer: (i) 26; (ii) Caterpillars = 5 units, Beetles = 2.5 units",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Data Handling and Presentation, Board Set-2',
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
