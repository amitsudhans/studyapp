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

class Class6MathsChapter4DataHandlingAndPresentationBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. If you ask your classmates about their favourite colours and write down the list, this list is an example of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Data', true],
                    ['A bar graph', false],
                    ['A scale', false],
                    ['A column', false],
                ],
                'solution' => "Step 1: Page 74 gives a list of favourite colours as a primary example of data.\nAnswer: Data",
            ],
            [
                'name' => '[Board S4] Q2. In Shri Nilesh\'s sweets table (page 76), how many total students gave their preference (6 + 9 + 13 + 3 + 7)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['38 students', true],
                    ['35 students', false],
                    ['40 students', false],
                    ['32 students', false],
                ],
                'solution' => "Step 1: 6 + 9 + 13 + 3 + 7 = 38 students.\nAnswer: 38 students",
            ],
            [
                'name' => '[Board S4] Q3. In Sushri Sandhya\'s shoe-size data (page 77), what is the LARGEST shoe size in the class?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['6', false],
                    ['5', false],
                    ['8', false],
                ],
                'solution' => "Step 1: The sorted list ends at 7.\nAnswer: 7",
            ],
            [
                'name' => '[Board S4] Q4. In the "Modes of Travelling" pictograph (page 79, 1 smiley = 1 student), how many students travel by Walking?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 students', true],
                    ['5 students', false],
                    ['4 students', false],
                    ['11 students', false],
                ],
                'solution' => "Step 1: Walking has 7 smiley symbols.\nAnswer: 7 students",
            ],
            [
                'name' => '[Board S4] Q5. In Nand Kishor\'s sleep pictograph (page 80, 1 triangle = 10 children), how many children "Always" slept at least 9 hours (5 triangles)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50 children', true],
                    ['25 children', false],
                    ['40 children', false],
                    ['5 children', false],
                ],
                'solution' => "Step 1: 5 × 10 = 50 children.\nAnswer: 50 children",
            ],
            [
                'name' => '[Board S4] Q6. In Magan Bhai\'s kite sales (1 symbol = 100 kites, page 84–85), how many kites did Jasmeet purchase (4 full symbols + 1 half symbol)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['450 kites', true],
                    ['400 kites', false],
                    ['250 kites', false],
                    ['500 kites', false],
                ],
                'solution' => "Step 1: 4.5 × 100 = 450 kites.\nAnswer: 450 kites",
            ],
            [
                'name' => '[Board S4] Q7. In the village tractors pictograph (page 96, 1 symbol = 1 tractor), which village has 8 tractors (the most)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Village C', true],
                    ['Village A', false],
                    ['Village B', false],
                    ['Village E', false],
                ],
                'solution' => "Step 1: Village C shows 8 tractors.\nAnswer: Village C",
            ],
            [
                'name' => '[Board S4] Q8. In the girl-students pictograph (page 97, 1 symbol = 4 girls), which class has the LEAST number of girls?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Class 8 (6 girls)', true],
                    ['Class 7 (12 girls)', false],
                    ['Class 5 (10 girls)', false],
                    ['Class 1 (24 girls)', false],
                ],
                'solution' => "Step 1: Class 8 has 1.5 symbols = 6 girls, the fewest.\nAnswer: Class 8 (6 girls)",
            ],
            [
                'name' => '[Board S4] Q9. In the Mudhol Hounds pictograph (1 symbol = 6 dogs, page 98), how many symbols represent Village D (48 dogs)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 symbols', true],
                    ['6 symbols', false],
                    ['4 symbols', false],
                    ['12 symbols', false],
                ],
                'solution' => "Step 1: 48 ÷ 6 = 8 symbols.\nAnswer: 8 symbols",
            ],
            [
                'name' => '[Board S4] Q10. In Lakhanpal\'s absentee bar graph (page 86), how many students were absent in Class 8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 students', true],
                    ['5 students', false],
                    ['6 students', false],
                    ['0 students', false],
                ],
                'solution' => "Step 1: Class 8 bar has height 7.\nAnswer: 7 students",
            ],
            [
                'name' => '[Board S4] Q11. In the Delhi traffic bar graph (page 87), how many vehicles passed during 11 a.m.–12 noon (the second smallest bar)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['About 600 vehicles', true],
                    ['About 150 vehicles', false],
                    ['About 1,000 vehicles', false],
                    ['About 1,200 vehicles', false],
                ],
                'solution' => "Step 1: Page 87 states the second smallest bar (11 a.m.–12 noon) shows about 600 vehicles.\nAnswer: About 600 vehicles",
            ],
            [
                'name' => '[Board S4] Q12. In India\'s population bar graph (1 unit = 10 crores, page 88–89), a bar of length 5 units represents:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50 crores', true],
                    ['5 crores', false],
                    ['500 crores', false],
                    ['10 crores', false],
                ],
                'solution' => "Step 1: 5 × 10 crores = 50 crores.\nAnswer: 50 crores",
            ],
            [
                'name' => '[Board S4] Q13. In Smriti\'s 8-match runs bar graph (page 90–91), what was her highest score and in which match?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100 runs in Match 4', true],
                    ['90 runs in Match 5', false],
                    ['80 runs in Match 1', false],
                    ['100 runs in Match 7', false],
                ],
                'solution' => "Step 1: Match 4 has 100 runs (10 units).\nAnswer: 100 runs in Match 4",
            ],
            [
                'name' => '[Board S4] Q14. In Imran\'s monthly expenditure (page 91–92), which item is the SECOND most expensive (₹3,000)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['House rent', true],
                    ['Food', false],
                    ['Miscellaneous', false],
                    ['Education', false],
                ],
                'solution' => "Step 1: Food is #1 (₹3,400) and House rent is #2 (₹3,000).\nAnswer: House rent",
            ],
            [
                'name' => '[Board S4] Q15. In Chinu\'s 1-hour transport survey (Solution [40]), which means of transport was seen the LEAST (2 times)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bullock cart', true],
                    ['Bus', false],
                    ['Car', false],
                    ['Bicycle', false],
                ],
                'solution' => "Step 1: Bullock cart had frequency 2, Bus had 4.\nAnswer: Bullock cart",
            ],
            [
                'name' => '[Board S4] Q16. In the free-time survey of 120 students (page 98), other than Playing (45), which activity is preferred by the MOST students?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Reading story books (30 students)', true],
                    ['Watching TV (20 students)', false],
                    ['Painting (15 students)', false],
                    ['Listening to music (10 students)', false],
                ],
                'solution' => "Step 1: Reading story books (30) is the highest after Playing (45).\nAnswer: Reading story books (30 students)",
            ],
            [
                'name' => '[Board S4] Q17. In what year was Project Tiger launched in India to track and protect tigers (page 99)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1973', true],
                    ['2006', false],
                    ['1900', false],
                    ['2022', false],
                ],
                'solution' => "Step 1: Page 99 states Project Tiger was launched in 1973.\nAnswer: 1973",
            ],
            [
                'name' => '[Board S4] Q18. On page 101, how much taller is Mount Everest (8,848 m) than Mount Kosciuszko (2,228 m)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6,620 m', true],
                    ['6,520 m', false],
                    ['7,620 m', false],
                    ['5,620 m', false],
                ],
                'solution' => "Step 1: 8848 − 2228 = 6,620 m.\nAnswer: 6,620 m",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): In a pictograph, categories can be arranged either horizontally or vertically.\nReason (R): As long as the scale/key is clearly specified, both horizontal and vertical layouts convey the frequencies accurately.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Page 83 states categories can be arranged horizontally or vertically with a clear key.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): A bar graph scale can start from 500 instead of 0 to save space on paper.\nReason (R): Starting the scale at 0 ensures that the lengths/heights of bars are proportional to the actual quantities.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Scales must start from 0 so bar lengths remain proportional (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. Write the tally marks for frequencies 6, 9, and 13.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6: one 5-bundle + 1 stroke; 9: one 5-bundle + 4 strokes; 13: two 5-bundles + 3 strokes', true],
                    ['6: six strokes without bundling; 9: nine strokes; 13: thirteen strokes', false],
                    ['6: one 5-bundle; 9: two 5-bundles; 13: three 5-bundles', false],
                    ['Tally marks can only count up to 5', false],
                ],
                'solution' => "Step 1: Bundle every 5th mark with a diagonal line across the 4 vertical marks.\nAnswer: 6: one 5-bundle + 1 stroke; 9: one 5-bundle + 4 strokes; 13: two 5-bundles + 3 strokes",
            ],
            [
                'name' => '[Board S4] Q22. In the "Modes of Travelling" pictograph (page 79, 1 smiley = 1 student), how many more students use the School bus (11) than Walking (7)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4 more students (11 − 7)', true],
                    ['18 students (11 + 7)', false],
                    ['6 more students', false],
                    ['3 more students', false],
                ],
                'solution' => "Step 1: 11 − 7 = 4 students.\nAnswer: 4 more students (11 − 7)",
            ],
            [
                'name' => '[Board S4] Q23. In Lakhanpal\'s absentees table (page 81: I=3, II=5, III=4, IV=2, V=0, VI=1, VII=5, VIII=7), how many students were absent in Classes VI, VII, and VIII combined?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['13 students (1 + 5 + 7)', true],
                    ['12 students', false],
                    ['15 students', false],
                    ['10 students', false],
                ],
                'solution' => "Step 1: 1 + 5 + 7 = 13 students.\nAnswer: 13 students (1 + 5 + 7)",
            ],
            [
                'name' => '[Board S4] Q24. What is the difference between a horizontal bar graph and a column graph?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['In a horizontal bar graph, bars run horizontally (left-to-right); in a column graph, bars rise vertically upward from the horizontal axis', true],
                    ['A column graph has no scale; a horizontal bar graph has no bars', false],
                    ['A column graph uses smiley faces; a bar graph uses triangles', false],
                    ['There is no difference', false],
                ],
                'solution' => "Step 1: Column graphs have vertical bars; horizontal bar graphs have horizontal bars.\nAnswer: In a horizontal bar graph, bars run horizontally (left-to-right); in a column graph, bars rise vertically upward from the horizontal axis",
            ],
            [
                'name' => '[Board S4] Q25. In Samantha\'s tea-garden insect table (Mites 6, Caterpillars 10, Beetles 5, Butterflies 3, Grasshoppers 2), find the bar heights if 1 unit = 1 insect.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Mites: 6, Caterpillars: 10, Beetles: 5, Butterflies: 3, Grasshoppers: 2 units', true],
                    ['Mites: 3, Caterpillars: 5, Beetles: 2.5, Butterflies: 1.5, Grasshoppers: 1 units', false],
                    ['Mites: 12, Caterpillars: 20, Beetles: 10, Butterflies: 6, Grasshoppers: 4 units', false],
                    ['All bars are 10 units high', false],
                ],
                'solution' => "Step 1: At 1 unit = 1 insect, bar height equals the frequency directly.\nAnswer: Mites: 6, Caterpillars: 10, Beetles: 5, Butterflies: 3, Grasshoppers: 2 units",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. In Magan Bhai\'s kite sales (Chaman 250, Rani 300, Rukhsana 100, Jasmeet 450, Jetha Lal 250, Poonam Ben 700), answer: (a) Who bought more kites: Jasmeet or Chaman, and by how many? (b) Which two shopkeepers bought the same number of kites?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Jasmeet bought 200 more kites than Chaman (450 − 250); (b) Chaman and Jetha Lal (250 each)', true],
                    ['(a) Chaman bought more; (b) Rani and Rukhsana', false],
                    ['(a) Jasmeet bought 150 more; (b) Chaman and Jetha Lal', false],
                    ['(a) Jasmeet bought 200 more; (b) Jasmeet and Poonam Ben', false],
                ],
                'solution' => "Step 1: 450 − 250 = 200. Chaman = 250 and Jetha Lal = 250.\nAnswer: (a) Jasmeet bought 200 more kites than Chaman (450 − 250); (b) Chaman and Jetha Lal (250 each)",
            ],
            [
                'name' => '[Board S4] Q27. In Jarina\'s pictograph (1 smiley = 5 students) for present students (I:30, II:35, III:20, IV:25, V:30, VI:25, VII:30, VIII:20), find the number of smileys for Classes I, II, III, IV, and VIII.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['I: 6, II: 7, III: 4, IV: 5, VIII: 4 smileys', true],
                    ['I: 3, II: 3.5, III: 2, IV: 2.5, VIII: 2 smileys', false],
                    ['I: 5, II: 6, III: 4, IV: 5, VIII: 4 smileys', false],
                    ['I: 30, II: 35, III: 20, IV: 25, VIII: 20 smileys', false],
                ],
                'solution' => "Step 1: Divide each count by 5: 30/5=6, 35/5=7, 20/5=4, 25/5=5, 20/5=4.\nAnswer: I: 6, II: 7, III: 4, IV: 5, VIII: 4 smileys",
            ],
            [
                'name' => '[Board S4] Q28. In Faiz\'s table of Bumrah\'s wickets (0:2, 1:4, 2:6, 3:8, 4:3, 5:5, 6:1, 7:1): (a) in how many matches did he take 5 or more wickets? (b) in how many matches did he take 0 wickets?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 7 matches (5+1+1); (b) 2 matches', true],
                    ['(a) 5 matches; (b) 0 matches', false],
                    ['(a) 10 matches; (b) 2 matches', false],
                    ['(a) 3 matches; (b) 4 matches', false],
                ],
                'solution' => "Step 1: 5 wickets (5) + 6 wickets (1) + 7 wickets (1) = 7 matches. 0 wickets = 2 matches.\nAnswer: (a) 7 matches (5+1+1); (b) 2 matches",
            ],
            [
                'name' => '[Board S4] Q29. In Smriti\'s 8 matches (80, 50, 10, 100, 90, 0, 90, 50), calculate her total runs across all 8 matches and name the matches in which she scored 90 runs.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Total = 470 runs; 90 runs in Match 5 and Match 7', true],
                    ['Total = 450 runs; 90 runs in Match 4 and Match 5', false],
                    ['Total = 470 runs; 90 runs in Match 2 and Match 8', false],
                    ['Total = 500 runs; 90 runs in Match 1', false],
                ],
                'solution' => "Step 1: 80+50+10+100+90+0+90+50 = 470 runs.\nStep 2: 90 appears in Match 5 and Match 7.\nAnswer: Total = 470 runs; 90 runs in Match 5 and Match 7",
            ],
            [
                'name' => '[Board S4] Q30. Explain why an imaginary mountain range infographic (page 104–105) can mislead readers about the height ratio between Mount Everest (8,848 m) and Mount Elbrus (5,642 m).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['The artwork makes Everest appear twice as tall as Elbrus (which would require 5642 × 2 = 11,284 m), whereas Everest is actually 8,848 m', true],
                    ['Because Everest is actually shorter than Elbrus', false],
                    ['Because 5642 × 2 = 8,848 m', false],
                    ['Because mountain heights cannot be measured in metres', false],
                ],
                'solution' => "Step 1: 5642 × 2 = 11,284 m ≠ 8,848 m; artistic placement without a common zero baseline distorts the visual ratio.\nAnswer: The artwork makes Everest appear twice as tall as Elbrus (which would require 5642 × 2 = 11,284 m), whereas Everest is actually 8,848 m",
            ],
            [
                'name' => '[Board S4] Q31. What are the advantages of choosing 1 unit = 10 crores in India\'s population bar graph (page 88–89) instead of 1 unit = 1 person or 1 unit = 1 crore?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1 unit = 1 person is impossible on paper, and 1 unit = 1 crore would need 102 units; 1 unit = 10 crores keeps the graph compact (~11 units) and readable', true],
                    ['1 unit = 10 crores makes every bar 1 unit tall', false],
                    ['Because 1 crore is larger than 10 crores', false],
                    ['Because bar graphs only allow multiples of 10', false],
                ],
                'solution' => "Step 1: Choosing 1 unit = 10 crores scales 36–102 crores into 3.6–10.2 units, fitting cleanly on a page.\nAnswer: 1 unit = 1 person is impossible on paper, and 1 unit = 1 crore would need 102 units; 1 unit = 10 crores keeps the graph compact (~11 units) and readable",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. Compare the Delhi vehicular traffic across all six hourly intervals (page 87: 6–7=150, 7–8=1200, 8–9=1000, 9–10=800, 10–11=700, 11–12=600): find the total vehicles, the peak hour, the quietest hour, and the difference between peak and quietest hours.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Total = 4,450 vehicles; Peak: 7–8 a.m. (1,200); Quietest: 6–7 a.m. (150); Difference = 1,050 vehicles', true],
                    ['Total = 4,350 vehicles; Peak: 8–9 a.m.; Difference = 850', false],
                    ['Total = 4,450 vehicles; Peak: 7–8 a.m.; Difference = 600', false],
                    ['Total = 3,850 vehicles; Quietest: 11–12 noon', false],
                ],
                'solution' => "Step 1: Total = 150+1200+1000+800+700+600 = 4,450.\nStep 2: 1200 − 150 = 1,050.\nAnswer: Total = 4,450 vehicles; Peak: 7–8 a.m. (1,200); Quietest: 6–7 a.m. (150); Difference = 1,050 vehicles",
            ],
            [
                'name' => '[Board S4] Q33. In the Mudhol Hounds survey (A=18, B=36, C=12, D=48, E=18, F=24): (a) find the total Mudhol Hounds across all 6 villages, (b) verify why scale = 6 dogs works cleanly, and (c) find how many more dogs Village D has than Village C.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Total = 156 dogs; (b) All six counts (12, 18, 24, 36, 48) are exact multiples of 6, avoiding fractional symbols; (c) 36 more dogs (48 − 12)', true],
                    ['(a) Total = 144 dogs; (c) 24 more dogs', false],
                    ['(a) Total = 156 dogs; (c) 12 more dogs', false],
                    ['(a) Total = 160 dogs; (b) Scale = 10 works without fractions', false],
                ],
                'solution' => "Step 1: 18+36+12+48+18+24 = 156.\nStep 2: HCF of counts is 6, so no half/partial symbols needed.\nStep 3: 48 − 12 = 36.\nAnswer: (a) Total = 156 dogs; (b) All six counts (12, 18, 24, 36, 48) are exact multiples of 6, avoiding fractional symbols; (c) 36 more dogs (48 − 12)",
            ],
            [
                'name' => '[Board S4] Q34. Explain the difference between collecting data, organising data (tally/frequency tables), and presenting data (pictographs, bar graphs, infographics), giving one example of each from Chapter 4.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Collecting: gathering raw facts (e.g., asking classmates\' favourite games); Organising: sorting/counting with tally marks (e.g., Shri Nilesh\'s sweets table); Presenting: visual display (e.g., Imran\'s expenditure bar graph or mountain infographic)', true],
                    ['Collecting means drawing triangles; Organising means erasing bars; Presenting means hiding numbers', false],
                    ['All three terms mean drawing a pictograph', false],
                    ['Organising data is only done after drawing a bar graph', false],
                ],
                'solution' => "Step 1: Explain the 3-stage data handling workflow with chapter examples.\nAnswer: Collecting: gathering raw facts (e.g., asking classmates' favourite games); Organising: sorting/counting with tally marks (e.g., Shri Nilesh's sweets table); Presenting: visual display (e.g., Imran's expenditure bar graph or mountain infographic)",
            ],
            [
                'name' => '[Board S4] Q35. Using the Project Tiger table (2006: 1400, 2010: 1700, 2014: 2200, 2018: 3000, 2022: 3700), calculate the increase in tiger population in each 4-year interval and the overall increase from 2006 to 2022.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['2006–10: +300; 2010–14: +500; 2014–18: +800; 2018–22: +700; Overall (2006–22): +2,300 tigers', true],
                    ['+400, +500, +800, +700; Overall: +2,400', false],
                    ['+300, +600, +700, +700; Overall: +2,300', false],
                    ['Overall increase = 1,700 tigers', false],
                ],
                'solution' => "Step 1: 1700−1400=300; 2200−1700=500; 3000−2200=800; 3700−3000=700.\nStep 2: 3700 − 1400 = 2,300.\nAnswer: 2006–10: +300; 2010–14: +500; 2014–18: +800; 2018–22: +700; Overall (2006–22): +2,300 tigers",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Chinu's Road Transport Survey (Page 94–95):\nChinu records vehicles passing his house in 1 hour: Bike (13), Scooter (9), Bicycle (8), Auto Rickshaw (8), Car (6), Bus (4), Bullock Cart (2).\n(i) How many total vehicles did Chinu count in that hour?\n(ii) How many two-wheelers (Bike + Scooter + Bicycle) passed in total?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 50 vehicles; (ii) 30 two-wheelers (13 + 9 + 8)', true],
                    ['(i) 48 vehicles; (ii) 22 two-wheelers', false],
                    ['(i) 50 vehicles; (ii) 21 two-wheelers', false],
                    ['(i) 52 vehicles; (ii) 30 two-wheelers', false],
                ],
                'solution' => "Step 1: 13+9+8+8+6+4+2 = 50.\nStep 2: 13 + 9 + 8 = 30.\nAnswer: (i) 50 vehicles; (ii) 30 two-wheelers (13 + 9 + 8)",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Village Tractors Pictograph (Page 96):\nTractors in 5 villages (1 symbol = 1 tractor): A (6), B (5), C (8), D (3), E (6).\n(i) Find the total number of tractors in all five villages.\n(ii) Which two villages have the same number of tractors?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 28 tractors; (ii) Village A and Village E (6 tractors each)', true],
                    ['(i) 25 tractors; (ii) Village B and Village D', false],
                    ['(i) 28 tractors; (ii) Village A and Village C', false],
                    ['(i) 30 tractors; (ii) Village A and Village E', false],
                ],
                'solution' => "Step 1: 6 + 5 + 8 + 3 + 6 = 28.\nStep 2: A = 6 and E = 6.\nAnswer: (i) 28 tractors; (ii) Village A and Village E (6 tractors each)",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — July Tree-Saplings Drive (Page 99):\nA school plants saplings in July's first week: Mon (50), Tue (40), Wed (30), Thu (40), Fri (50), Sat (60), Sun (40).\n(i) On which days were exactly 40 saplings planted?\n(ii) How many more saplings were planted on Saturday than on Wednesday?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Tuesday, Thursday, and Sunday; (ii) 30 more saplings (60 − 30)', true],
                    ['(i) Monday and Friday; (ii) 20 more saplings', false],
                    ['(i) Tuesday and Thursday only; (ii) 30 more saplings', false],
                    ['(i) Wednesday and Sunday; (ii) 60 more saplings', false],
                ],
                'solution' => "Step 1: 40 appears on Tue, Thu, Sun.\nStep 2: 60 − 30 = 30.\nAnswer: (i) Tuesday, Thursday, and Sunday; (ii) 30 more saplings (60 − 30)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Data Handling and Presentation, Board Set-4',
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
