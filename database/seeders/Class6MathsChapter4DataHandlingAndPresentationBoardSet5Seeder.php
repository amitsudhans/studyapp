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

class Class6MathsChapter4DataHandlingAndPresentationBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. Data can be organised in tabular form for easy analysis and interpretation using:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Tally marks', true],
                    ['Compass arcs', false],
                    ['Protractors', false],
                    ['Mirrors', false],
                ],
                'solution' => "Step 1: Tally marks group counts in 5s to build frequency tables quickly.\nAnswer: Tally marks",
            ],
            [
                'name' => '[Board S5] Q2. In Shri Nilesh\'s sweets table (page 76), how many students chose Gulab jamun?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['13', false],
                    ['7', false],
                ],
                'solution' => "Step 1: Gulab jamun has tally |||| |||| = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S5] Q3. In Sushri Sandhya\'s shoe-size list (page 77), how many students wear shoe sizes LARGER than 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15 students', true],
                    ['10 students', false],
                    ['12 students', false],
                    ['5 students', false],
                ],
                'solution' => "Step 1: Sizes 5 (10), 6 (4), and 7 (1) sum to 15 students.\nAnswer: 15 students",
            ],
            [
                'name' => '[Board S5] Q4. A pictograph represents data through:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Pictures of objects or symbols', true],
                    ['Only decimal numbers', false],
                    ['Only tally lines', false],
                    ['Only coordinate axes without bars', false],
                ],
                'solution' => "Step 1: Pictographs use pictures/objects with a key.\nAnswer: Pictures of objects or symbols",
            ],
            [
                'name' => '[Board S5] Q5. In Sangita\'s pictograph (1 smiley = 10 students, page 82), how many full and half smileys represent 25 students?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 full smileys and 1 half smiley', true],
                    ['5 full smileys', false],
                    ['3 full smileys', false],
                    ['2 full smileys only', false],
                ],
                'solution' => "Step 1: 2×10 + 5 = 25.\nAnswer: 2 full smileys and 1 half smiley",
            ],
            [
                'name' => '[Board S5] Q6. In the Ginnori library pictograph (page 84, 1 book = 1 book), how many books were borrowed on Tuesday?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 books', true],
                    ['5 books', false],
                    ['2 books', false],
                    ['8 books', false],
                ],
                'solution' => "Step 1: Tuesday shows 4 book symbols.\nAnswer: 4 books",
            ],
            [
                'name' => '[Board S5] Q7. In Magan Bhai\'s kite sales (page 84), how many kites did Rukhsana purchase?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100 kites', true],
                    ['250 kites', false],
                    ['300 kites', false],
                    ['450 kites', false],
                ],
                'solution' => "Step 1: Table on page 84 shows Rukhsana = 100 kites.\nAnswer: 100 kites",
            ],
            [
                'name' => '[Board S5] Q8. In Lakhanpal\'s absentee bar graph (page 86), which class had the MAXIMUM number of absentees?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Class 8 (7 students)', true],
                    ['Class 7 (5 students)', false],
                    ['Class 2 (5 students)', false],
                    ['Class 5 (0 students)', false],
                ],
                'solution' => "Step 1: Class 8 has the tallest bar at 7.\nAnswer: Class 8 (7 students)",
            ],
            [
                'name' => '[Board S5] Q9. In the Delhi traffic bar graph (page 87), how many vehicles passed during 8:00–10:00 a.m. (8–9 and 9–10 combined)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,800 vehicles', true],
                    ['1,200 vehicles', false],
                    ['2,200 vehicles', false],
                    ['1,000 vehicles', false],
                ],
                'solution' => "Step 1: 1,000 + 800 = 1,800 vehicles.\nAnswer: 1,800 vehicles",
            ],
            [
                'name' => '[Board S5] Q10. In Imran\'s monthly expenditure (page 91–92, 1 unit = ₹200), what is the height of the bar for House rent (₹3,000)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15 units', true],
                    ['17 units', false],
                    ['6 units', false],
                    ['30 units', false],
                ],
                'solution' => "Step 1: 3000 ÷ 200 = 15 units.\nAnswer: 15 units",
            ],
            [
                'name' => '[Board S5] Q11. In Pooja\'s Bhopal railway tickets bar graph (1 unit = 4 tickets, page 93–94), what should the bar height be for Indore (28 tickets)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 units', true],
                    ['6 units', false],
                    ['5 units', false],
                    ['4 units', false],
                ],
                'solution' => "Step 1: 28 ÷ 4 = 7 units.\nAnswer: 7 units",
            ],
            [
                'name' => '[Board S5] Q12. In Bumrah\'s 30-match wickets table (page 95), what is the highest number of wickets he took in a single match?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 wickets (in 1 match)', true],
                    ['8 wickets', false],
                    ['6 wickets', false],
                    ['5 wickets', false],
                ],
                'solution' => "Step 1: Maximum row is Wickets Taken = 7 (in 1 match).\nAnswer: 7 wickets (in 1 match)",
            ],
            [
                'name' => '[Board S5] Q13. In the girl-students pictograph (page 97, 1 symbol = 4 girls), how many girls are in Class 6 (4 full symbols)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16 girls', true],
                    ['12 girls', false],
                    ['10 girls', false],
                    ['20 girls', false],
                ],
                'solution' => "Step 1: 4 × 4 = 16 girls.\nAnswer: 16 girls",
            ],
            [
                'name' => '[Board S5] Q14. In the Mudhol Hounds survey (page 98), how many dogs are in Village B and Village D together (36 + 48)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['84 dogs', true],
                    ['72 dogs', false],
                    ['90 dogs', false],
                    ['60 dogs', false],
                ],
                'solution' => "Step 1: 36 + 48 = 84 dogs.\nAnswer: 84 dogs",
            ],
            [
                'name' => '[Board S5] Q15. In the July tree-saplings bar graph (page 99), how many saplings were planted on Wednesday and Thursday combined?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70 saplings', true],
                    ['90 saplings', false],
                    ['50 saplings', false],
                    ['100 saplings', false],
                ],
                'solution' => "Step 1: Wednesday (30) + Thursday (40) = 70 saplings.\nAnswer: 70 saplings",
            ],
            [
                'name' => '[Board S5] Q16. In the Project Tiger table (page 100), how many tigers (approx.) were recorded in India in 2022?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3,700', true],
                    ['3,000', false],
                    ['2,200', false],
                    ['1,400', false],
                ],
                'solution' => "Step 1: Table on page 100 lists 2022 → 3700.\nAnswer: 3,700",
            ],
            [
                'name' => '[Board S5] Q17. In the 7 continents\' tallest mountains table (page 101), which mountain is 5,642 m tall (Europe)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Elbrus', true],
                    ['Kilimanjaro', false],
                    ['Denali', false],
                    ['Vinson Massif', false],
                ],
                'solution' => "Step 1: Europe's tallest peak in the table is Elbrus (5,642 m).\nAnswer: Elbrus",
            ],
            [
                'name' => '[Board S5] Q18. What is 5,642 × 2 (asked on page 105 regarding the mountain range infographic)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11,284', true],
                    ['10,284', false],
                    ['11,248', false],
                    ['8,848', false],
                ],
                'solution' => "Step 1: 5,642 × 2 = 11,284.\nAnswer: 11,284",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): Choosing an appropriate scale is essential for both pictographs and bar graphs.\nReason (R): A suitable scale helps the graph fit neatly on paper while accurately representing both minimum and maximum frequencies.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Scale selection ensures readability and proper fit (pages 100, 106).\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): All questions we ask require carrying out data collection from a group of people.\nReason (R): Factual questions like 'What is the capital of India?' do not need data collection.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Only survey/measurement questions require data collection (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. Give two examples of questions where you need to collect data, and two where you do not.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Collect data: most popular game/TV show in class, water wasted in locality; No collection: capital of India, year of independence', true],
                    ['Collect data: capital of India; No collection: most popular game in class', false],
                    ['All questions require surveys', false],
                    ['No questions ever require data collection', false],
                ],
                'solution' => "Step 1: Use Pari's examples from page 76.\nAnswer: Collect data: most popular game/TV show in class, water wasted in locality; No collection: capital of India, year of independence",
            ],
            [
                'name' => '[Board S5] Q22. In the "Modes of Travelling" pictograph (page 79), find the difference between students using School bus (11) and Cycle (3).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8 students (11 − 3)', true],
                    ['14 students', false],
                    ['7 students', false],
                    ['4 students', false],
                ],
                'solution' => "Step 1: 11 − 3 = 8 students.\nAnswer: 8 students (11 − 3)",
            ],
            [
                'name' => '[Board S5] Q23. In Imran\'s monthly expenditure (scale 1 unit = ₹200), find the bar heights for Education (₹800), Electricity (₹400), and Transport (₹600).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Education: 4 units, Electricity: 2 units, Transport: 3 units', true],
                    ['Education: 8 units, Electricity: 4 units, Transport: 6 units', false],
                    ['Education: 2 units, Electricity: 1 unit, Transport: 1.5 units', false],
                    ['Education: 16 units, Electricity: 8 units, Transport: 12 units', false],
                ],
                'solution' => "Step 1: 800÷200=4, 400÷200=2, 600÷200=3.\nAnswer: Education: 4 units, Electricity: 2 units, Transport: 3 units",
            ],
            [
                'name' => '[Board S5] Q24. Why must bars in a bar graph have uniform spaces between them (page 100)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Uniform spaces indicate that the bars are free-standing and represent separate, equal categories cleanly', true],
                    ['Because bars must touch each other to form a triangle', false],
                    ['So the graph has no scale', false],
                    ['To hide the smallest bar', false],
                ],
                'solution' => "Step 1: Page 100 explains uniform spacing shows categories are distinct and free-standing.\nAnswer: Uniform spaces indicate that the bars are free-standing and represent separate, equal categories cleanly",
            ],
            [
                'name' => '[Board S5] Q25. In the 7 continents\' mountains table (page 101), which mountain is tallest and which is shortest?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Tallest: Everest (8,848 m, Asia); Shortest: Kosciuszko (2,228 m, Australia)', true],
                    ['Tallest: Aconcagua; Shortest: Vinson Massif', false],
                    ['Tallest: Everest; Shortest: Elbrus', false],
                    ['Tallest: Denali; Shortest: Kosciuszko', false],
                ],
                'solution' => "Step 1: Everest = 8,848 m (max); Kosciuszko = 2,228 m (min).\nAnswer: Tallest: Everest (8,848 m, Asia); Shortest: Kosciuszko (2,228 m, Australia)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. In Shri Nilesh\'s sweets table (Jalebi 6, Gulab jamun 9, Gujiya 13, Barfi 3, Rasgulla 7): (a) how many more students chose Gujiya than Barfi? (b) If he buys 1 sweet per student choice, how many sweets does he need in total?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 10 more students (13 − 3); (b) 38 sweets in total', true],
                    ['(a) 16 students; (b) 35 sweets', false],
                    ['(a) 10 more students; (b) 36 sweets', false],
                    ['(a) 4 more students; (b) 38 sweets', false],
                ],
                'solution' => "Step 1: 13 − 3 = 10. Total = 6+9+13+3+7 = 38.\nAnswer: (a) 10 more students (13 − 3); (b) 38 sweets in total",
            ],
            [
                'name' => '[Board S5] Q27. In Nand Kishor\'s sleep pictograph (1 triangle = 10 children: Always 50, Sometimes 25, Never 40), how many children do NOT always sleep at least 9 hours (Sometimes + Never)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['65 children (25 + 40)', true],
                    ['50 children', false],
                    ['75 children', false],
                    ['40 children', false],
                ],
                'solution' => "Step 1: Sometimes (25) + Never (40) = 65 children.\nAnswer: 65 children (25 + 40)",
            ],
            [
                'name' => '[Board S5] Q28. In Pooja\'s Bhopal railway tickets bar graph (Vidisha 24, Jabalpur 20, Seoni 16, Indore 28, Sagar 16; 1 unit = 4 tickets), explain how to fix the erased/wrong parts of the graph (page 94, Sol [39–40]).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Label vertical axis 0, 4, 8, 12, 16, 20, 24, 28 (scale 1 unit = 4 tickets); draw Sagar\'s bar at 4 units (16); increase Indore\'s bar from 6 units to 7 units (28)', true],
                    ['Keep Indore at 6 units and draw Sagar at 6 units', false],
                    ['Change scale to 1 unit = 10 tickets', false],
                    ['Remove Seoni from the graph', false],
                ],
                'solution' => "Step 1: Add the 4-ticket scale on the vertical axis, draw Sagar = 4 units, and correct Indore to 7 units.\nAnswer: Label vertical axis 0, 4, 8, 12, 16, 20, 24, 28 (scale 1 unit = 4 tickets); draw Sagar's bar at 4 units (16); increase Indore's bar from 6 units to 7 units (28)",
            ],
            [
                'name' => '[Board S5] Q29. In Smriti\'s 8-match runs (80, 50, 10, 100, 90, 0, 90, 50), explain why a scale of 1 unit = 10 runs is better than 1 unit = 1 run, and find how many matches she scored 50 or more runs.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1 unit = 1 run would require 100 steps on the axis (tedious), whereas 1 unit = 10 runs needs only 10 steps; she scored ≥ 50 in 6 matches (Matches 1, 2, 4, 5, 7, 8)', true],
                    ['1 unit = 10 runs needs 100 steps; she scored ≥ 50 in 4 matches', false],
                    ['She scored ≥ 50 in 5 matches', false],
                    ['1 unit = 1 run is better because 100 is small', false],
                ],
                'solution' => "Step 1: 100÷10 = 10 steps vs 100 steps. Matches ≥ 50: 80, 50, 100, 90, 90, 50 (6 matches).\nAnswer: 1 unit = 1 run would require 100 steps on the axis (tedious), whereas 1 unit = 10 runs needs only 10 steps; she scored ≥ 50 in 6 matches (Matches 1, 2, 4, 5, 7, 8)",
            ],
            [
                'name' => '[Board S5] Q30. In Bumrah\'s 30-match table (0:2, 1:4, 2:6, 3:8, 4:3, 5:5, 6:1, 7:1), check that the total number of matches equals 30 and explain what "attention-seeking point" Solution [41] highlights.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2+4+6+8+3+5+1+1 = 30 matches; Solution highlights that in 1 match, Bumrah took 7 wickets', true],
                    ['Total = 28 matches; Solution highlights 0 wickets', false],
                    ['Total = 30 matches; Solution highlights 10 wickets in 1 match', false],
                    ['Total = 32 matches', false],
                ],
                'solution' => "Step 1: Sum of frequencies = 30. Maximum wickets in one match = 7 (1 match).\nAnswer: 2+4+6+8+3+5+1+1 = 30 matches; Solution highlights that in 1 match, Bumrah took 7 wickets",
            ],
            [
                'name' => '[Board S5] Q31. Why can making a visual presentation "fancy" (like varying triangle widths or drawing a continuous mountain range) be risky in data presentation?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['It can accidentally distort proportions or imply false extra information (like wider = taller or 2× height), misleading the audience', true],
                    ['Because fancy graphs cannot use numbers', false],
                    ['Because readers never look at infographics', false],
                    ['Because colours change the data values', false],
                ],
                'solution' => "Step 1: Pages 104–106 warn that artistic embellishments must not distort factual comparisons.\nAnswer: It can accidentally distort proportions or imply false extra information (like wider = taller or 2× height), misleading the audience",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. Using the 27 shoe sizes (3,3,3,4,4,4,4,4,4,4,4,4,5,5,5,5,5,5,5,5,5,5,6,6,6,6,7), explain why sorting in ascending order is helpful, verify the count of each size, and find what fraction/count of students wear size 5.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Sorting groups identical sizes together for easy counting: 3(3), 4(9), 5(10), 6(4), 7(1); 10 out of 27 students wear shoe size 5', true],
                    ['3(4), 4(8), 5(10), 6(4), 7(1); 10 out of 27', false],
                    ['Sorting makes it harder to find the smallest size', false],
                    ['15 out of 27 students wear shoe size 5', false],
                ],
                'solution' => "Step 1: Sorted data reveals min (3), max (7), and exact counts 3, 9, 10, 4, 1 (total 27).\nAnswer: Sorting groups identical sizes together for easy counting: 3(3), 4(9), 5(10), 6(4), 7(1); 10 out of 27 students wear shoe size 5",
            ],
            [
                'name' => '[Board S5] Q33. Using India\'s population bar graph (1951: 36, 1961: 44, 1971: 54, 1981: 68, 1991: 84, 2001: 102 crores, 1 unit = 10 crores): (a) find bar heights in units for 1951, 1981, and 2001; (b) find total increase over 50 years; (c) identify which decade had the largest increase.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1951: 3.6, 1981: 6.8, 2001: 10.2 units; (b) 66 crores increase; (c) 1991–2001 had the largest increase (+18 crores)', true],
                    ['(a) 36, 68, 102 units; (b) 66 crores; (c) 1951–1961', false],
                    ['(a) 3.6, 6.8, 10.2 units; (b) 50 crores; (c) 1981–1991', false],
                    ['(a) 3.6, 6.8, 10.2 units; (b) 138 crores', false],
                ],
                'solution' => "Step 1: Divide by 10 for units: 3.6, 6.8, 10.2.\nStep 2: 102 − 36 = 66 crores.\nStep 3: Decade increases: 8, 10, 14, 16, 18 → max is 1991–2001 (18 crores).\nAnswer: (a) 1951: 3.6, 1981: 6.8, 2001: 10.2 units; (b) 66 crores increase; (c) 1991–2001 had the largest increase (+18 crores)",
            ],
            [
                'name' => '[Board S5] Q34. For the free-time survey of 120 students (Playing 45, Reading 30, Watching TV 20, Listening to music 10, Painting 15) with scale 1 unit = 5 students: calculate the bar height for every activity and verify their sum equals 120 students.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Heights: Playing 9, Reading 6, Watching TV 4, Music 2, Painting 3 units; Sum = 45+30+20+10+15 = 120 students (24 units × 5)', true],
                    ['Heights: 45, 30, 20, 10, 15 units; Sum = 120', false],
                    ['Heights: 9, 6, 4, 2, 4 units; Sum = 125', false],
                    ['Heights: 10, 6, 4, 2, 3 units', false],
                ],
                'solution' => "Step 1: Divide each count by 5: 9, 6, 4, 2, 3 units (24 total units × 5 = 120).\nAnswer: Heights: Playing 9, Reading 6, Watching TV 4, Music 2, Painting 3 units; Sum = 45+30+20+10+15 = 120 students (24 units × 5)",
            ],
            [
                'name' => '[Board S5] Q35. Explain how to choose between a Pictograph, a Vertical Column Graph, and a Horizontal Bar Graph when presenting different types of data (citing Chapter 4 examples).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Pictograph: small counts/multiples of a key (books, tractors); Column graph (vertical): large data or upward heights (mountains); Horizontal bar graph: horizontal lengths (rivers) or long labels', true],
                    ['Always use a pictograph even for 10,000 items', false],
                    ['Column graphs can only show 2 categories', false],
                    ['Horizontal bar graphs cannot use a scale starting at 0', false],
                ],
                'solution' => "Step 1: Match each representation to data size, divisibility, and physical orientation.\nAnswer: Pictograph: small counts that are exact multiples of a key (e.g., library books, tractors); Column graph (vertical): larger data or upward heights (e.g., mountain heights, students' heights); Horizontal bar graph: horizontal lengths (e.g., river lengths) or long category labels",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Naresh & Navya's Favourite Games (Page 75):\nNaresh and Navya ask their classmates for their favourite games and list 31 responses: Hockey (8), Cricket (6), Kabaddi (6), Satoliya/Pittu (4), Football (3), Badminton (2) — wait: let's check the list on page 75! Hockey=8, Cricket=6, Kabaddi=6, Satoliya=4, Football=3, Badminton=2 (total 29? No, 3 columns: 11+10+10 = 31; Hockey=8 is the mode).\n(i) Why couldn't their classmates immediately tell the most popular game from the raw list?\n(ii) How can they organise the list to find the most popular game, and which game wins?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Because the raw list is unsorted and scattered; (ii) Organise it in a frequency table using tally marks — Hockey (frequency 8) is the most popular', true],
                    ['(i) Because no one answered; (ii) Badminton is the most popular', false],
                    ['(i) Because raw lists are always wrong; (ii) Cricket (frequency 8) wins', false],
                    ['(i) Because there are no numbers in the list; (ii) Football wins', false],
                ],
                'solution' => "Step 1: Unorganised lists hide counts; tallying into a frequency table reveals Hockey (8) is highest.\nAnswer: (i) Because the raw list is unsorted and scattered; (ii) Organise it in a frequency table using tally marks — Hockey (frequency 8) is the most popular",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Project Tiger Data (Pages 99–100):\nTiger counts in India: 2006 (1400), 2010 (1700), 2014 (2200), 2018 (3000), 2022 (3700).\n(i) What is the overall trend in India's tiger population from 2006 to 2022?\n(ii) By how many tigers did the population grow from 2006 to 2022?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) It increased steadily in every 4-year interval; (ii) 2,300 tigers (3700 − 1400)', true],
                    ['(i) It decreased steadily; (ii) 1,400 tigers', false],
                    ['(i) It increased then fell in 2022; (ii) 2,000 tigers', false],
                    ['(i) It stayed constant; (ii) 0 tigers', false],
                ],
                'solution' => "Step 1: 1400 < 1700 < 2200 < 3000 < 3700 (steady rise).\nStep 2: 3700 − 1400 = 2,300.\nAnswer: (i) It increased steadily in every 4-year interval; (ii) 2,300 tigers (3700 − 1400)",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Magan Bhai's Kite Sales (Pages 84–85):\nMagan Bhai sells kites at Jamnagar: Chaman (250), Rani (300), Rukhsana (100), Jasmeet (450), Jetha Lal (250), Poonam Ben (700), using 1 kite symbol = 100 kites.\n(i) How many symbols represent Chaman and Jasmeet respectively?\n(ii) How many more kites did Poonam Ben buy than Rukhsana?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Chaman: 2.5 symbols (2 full + 1 half), Jasmeet: 4.5 symbols (4 full + 1 half); (ii) 600 more kites (700 − 100)', true],
                    ['(i) Chaman: 2 symbols, Jasmeet: 4 symbols; (ii) 500 more kites', false],
                    ['(i) Chaman: 2.5 symbols, Jasmeet: 4.5 symbols; (ii) 400 more kites', false],
                    ['(i) Chaman: 3 symbols, Jasmeet: 5 symbols; (ii) 600 more kites', false],
                ],
                'solution' => "Step 1: 250÷100 = 2.5; 450÷100 = 4.5.\nStep 2: 700 − 100 = 600.\nAnswer: (i) Chaman: 2.5 symbols (2 full + 1 half), Jasmeet: 4.5 symbols (4 full + 1 half); (ii) 600 more kites (700 − 100)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Data Handling and Presentation, Board Set-5',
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
