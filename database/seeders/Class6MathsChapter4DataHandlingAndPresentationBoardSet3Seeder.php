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

class Class6MathsChapter4DataHandlingAndPresentationBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. In Shri Nilesh\'s sweets survey (page 76), which sweet had the HIGHEST frequency (13 students)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Gujiya', true],
                    ['Gulab jamun', false],
                    ['Rasgulla', false],
                    ['Jalebi', false],
                ],
                'solution' => "Step 1: Gujiya = 13, Gulab jamun = 9, Rasgulla = 7, Jalebi = 6, Barfi = 3.\nAnswer: Gujiya",
            ],
            [
                'name' => '[Board S3] Q2. In Shri Nilesh\'s sweets survey, which sweet was chosen by the FEWEST students (3 students)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Barfi', true],
                    ['Jalebi', false],
                    ['Rasgulla', false],
                    ['Gulab jamun', false],
                ],
                'solution' => "Step 1: Barfi had tally ||| = 3 students.\nAnswer: Barfi",
            ],
            [
                'name' => '[Board S3] Q3. How many students in total wore shoe sizes 3, 4, 5, 6, or 7 in Sushri Sandhya\'s class (page 77)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['27 students', true],
                    ['25 students', false],
                    ['30 students', false],
                    ['20 students', false],
                ],
                'solution' => "Step 1: The table has 3 rows of 9 values = 27 students.\nAnswer: 27 students",
            ],
            [
                'name' => '[Board S3] Q4. In a pictograph, what does a "scale" or "key" tell us?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['How many units or items each picture/symbol represents', true],
                    ['The colour of the paper', false],
                    ['The name of the school', false],
                    ['The width of the border', false],
                ],
                'solution' => "Step 1: A scale/key specifies the frequency represented by one symbol (e.g., 1 smiley = 5 students).\nAnswer: How many units or items each picture/symbol represents",
            ],
            [
                'name' => '[Board S3] Q5. In the Ginnori library pictograph (page 84), on which day were the MAXIMUM number of books borrowed (8 books)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Saturday', true],
                    ['Monday', false],
                    ['Friday', false],
                    ['Wednesday', false],
                ],
                'solution' => "Step 1: Saturday has 8 book symbols, likely because students borrow books to read on Sunday.\nAnswer: Saturday",
            ],
            [
                'name' => '[Board S3] Q6. In Sangita\'s pictograph (page 82, 1 full smiley = 10 students), what does a half smiley represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 students', true],
                    ['1 student', false],
                    ['10 students', false],
                    ['2 students', false],
                ],
                'solution' => "Step 1: Half of 10 students = 5 students.\nAnswer: 5 students",
            ],
            [
                'name' => '[Board S3] Q7. In the village tractors pictograph (page 96, 1 symbol = 1 tractor), which village has the SMALLEST number of tractors (3)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Village D', true],
                    ['Village B', false],
                    ['Village A', false],
                    ['Village C', false],
                ],
                'solution' => "Step 1: Village D has 3 tractors, fewer than A(6), B(5), C(8), E(6).\nAnswer: Village D",
            ],
            [
                'name' => '[Board S3] Q8. In the girl-students pictograph (page 97, 1 face = 4 girls), what is the difference between the number of girls in Class 6 (16) and Class 5 (10)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 girls', true],
                    ['4 girls', false],
                    ['2 girls', false],
                    ['8 girls', false],
                ],
                'solution' => "Step 1: Class 6 has 4×4 = 16; Class 5 has 2.5×4 = 10; 16 − 10 = 6 girls.\nAnswer: 6 girls",
            ],
            [
                'name' => '[Board S3] Q9. In the Mudhol Hounds pictograph (page 98: A=18, B=36, C=12, D=48, E=18, F=24), what is the most useful scale for 1 symbol?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 dogs', true],
                    ['5 dogs', false],
                    ['10 dogs', false],
                    ['7 dogs', false],
                ],
                'solution' => "Step 1: Every count (12, 18, 24, 36, 48) is an exact multiple of 6.\nAnswer: 6 dogs",
            ],
            [
                'name' => '[Board S3] Q10. On a bar graph, the scale markings along the frequency axis must ALWAYS start from:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['10', false],
                    ['The minimum data value', false],
                ],
                'solution' => "Step 1: Page 100 states the markings of unit lengths as per the scale must start from zero.\nAnswer: 0",
            ],
            [
                'name' => '[Board S3] Q11. In India\'s population bar graph (page 88), what was the population of India in 1951 and in 2001?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36 crores in 1951 and 102 crores in 2001', true],
                    ['44 crores in 1951 and 84 crores in 2001', false],
                    ['30 crores in 1951 and 100 crores in 2001', false],
                    ['54 crores in 1951 and 68 crores in 2001', false],
                ],
                'solution' => "Step 1: Reading the graph on page 88: 1951 = 36 crores, 2001 = 102 crores.\nAnswer: 36 crores in 1951 and 102 crores in 2001",
            ],
            [
                'name' => '[Board S3] Q12. In Smriti\'s 8-match runs table (80, 50, 10, 100, 90, 0, 90, 50), in which match did she score 0 runs?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Match 6', true],
                    ['Match 3', false],
                    ['Match 4', false],
                    ['Match 8', false],
                ],
                'solution' => "Step 1: Match 6 has 0 runs (no bar rises above 0).\nAnswer: Match 6",
            ],
            [
                'name' => '[Board S3] Q13. In Imran\'s monthly expenditure (scale 1 unit = ₹200), what is the bar height for Miscellaneous (₹1,200)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 units', true],
                    ['4 units', false],
                    ['15 units', false],
                    ['12 units', false],
                ],
                'solution' => "Step 1: 1200 ÷ 200 = 6 units.\nAnswer: 6 units",
            ],
            [
                'name' => '[Board S3] Q14. In Bumrah\'s 30-match wickets table (page 95), what is the total number of wickets he took across all 30 matches?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90 wickets', true],
                    ['28 wickets', false],
                    ['30 wickets', false],
                    ['70 wickets', false],
                ],
                'solution' => "Step 1: 0×2 + 1×4 + 2×6 + 3×8 + 4×3 + 5×5 + 6×1 + 7×1 = 90.\nAnswer: 90 wickets",
            ],
            [
                'name' => '[Board S3] Q15. In the free-time survey of 120 students (page 98), which activity was preferred by the FEWEST students (10 students)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Listening to music', true],
                    ['Painting', false],
                    ['Watching TV', false],
                    ['Reading story books', false],
                ],
                'solution' => "Step 1: Listening to music = 10, Painting = 15, Watching TV = 20, Reading = 30, Playing = 45.\nAnswer: Listening to music",
            ],
            [
                'name' => '[Board S3] Q16. In the July tree-saplings bar graph (page 99), what was the total number of saplings planted during the entire week?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['310 saplings', true],
                    ['70 saplings', false],
                    ['250 saplings', false],
                    ['400 saplings', false],
                ],
                'solution' => "Step 1: Solution [43] gives 310 saplings for the whole week.\nAnswer: 310 saplings",
            ],
            [
                'name' => '[Board S3] Q17. In the 7 continents\' tallest mountains table (page 101), which continent has the lowest "tallest mountain" (Kosciuszko, 2,228 m)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Australia', true],
                    ['Antarctica', false],
                    ['Europe', false],
                    ['Africa', false],
                ],
                'solution' => "Step 1: Australia's Kosciuszko is 2,228 m, the lowest of the seven.\nAnswer: Australia",
            ],
            [
                'name' => '[Board S3] Q18. Aspects like colours used, accompanying pictures, and horizontal vs vertical orientation correspond to which side of data presentation (page 106)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Artistic and aesthetic considerations', true],
                    ['Tally counting only', false],
                    ['Digit-sum arithmetic', false],
                    ['Protractor calibration', false],
                ],
                'solution' => "Step 1: Section 4.5 and Summary call these artistic and aesthetic considerations.\nAnswer: Artistic and aesthetic considerations",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): Organising raw data into a frequency table using tally marks makes it much easier to answer questions like 'which category is most popular?'.\nReason (R): A frequency table groups identical responses together and displays the exact count for each category.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Grouping and counting via tally marks immediately reveals frequencies.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): In a bar graph, the bars may have different widths as long as they look colourful.\nReason (R): Equal-width bars ensure that differences in length or height accurately represent differences in frequency.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Bars must have uniform width (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. What is a "frequency" in data handling? Give an example from Shri Nilesh\'s sweets table.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Frequency is the count of occurrences of a value/category; e.g., in Shri Nilesh\'s table, 6 is the frequency of Jalebi (and 9 for Gulab jamun)', true],
                    ['Frequency means the tallest bar in a mountain range', false],
                    ['Frequency means the scale of a pictograph', false],
                    ['Frequency is the name of the student', false],
                ],
                'solution' => "Step 1: Define frequency and cite 6 (Jalebi) or 9 (Gulab jamun) from page 77.\nAnswer: Frequency is the count of occurrences of a value/category; e.g., in Shri Nilesh's table, 6 is the frequency of Jalebi (and 9 for Gulab jamun)",
            ],
            [
                'name' => '[Board S3] Q22. In the "Modes of Travelling" pictograph (page 79, 1 smiley = 1 student: Car=4, Public bus=5, School bus=11, Cycle=3, Walking=7), how many students are shown in total?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['30 students (4 + 5 + 11 + 3 + 7)', true],
                    ['25 students', false],
                    ['35 students', false],
                    ['20 students', false],
                ],
                'solution' => "Step 1: 4 + 5 + 11 + 3 + 7 = 30 students.\nAnswer: 30 students (4 + 5 + 11 + 3 + 7)",
            ],
            [
                'name' => '[Board S3] Q23. In Smriti\'s 8-match bar graph (1 unit = 10 runs: 80, 50, 10, 100, 90, 0, 90, 50), what is the bar height for Match 1, Match 3, and Match 4?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Match 1: 8 units, Match 3: 1 unit, Match 4: 10 units', true],
                    ['Match 1: 80 units, Match 3: 10 units, Match 4: 100 units', false],
                    ['Match 1: 4 units, Match 3: 0.5 units, Match 4: 5 units', false],
                    ['Match 1: 10 units, Match 3: 5 units, Match 4: 8 units', false],
                ],
                'solution' => "Step 1: Divide by 10: 80/10=8, 10/10=1, 100/10=10.\nAnswer: Match 1: 8 units, Match 3: 1 unit, Match 4: 10 units",
            ],
            [
                'name' => '[Board S3] Q24. What is a "column graph", and when is it preferred over a horizontal bar graph?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A bar graph with vertical bars; it is preferred when representing heights or upward quantities (like mountains or students\' heights)', true],
                    ['A pictograph using smiley faces; preferred for rivers', false],
                    ['A frequency table without bars; preferred for large data', false],
                    ['A horizontal bar graph; preferred for heights', false],
                ],
                'solution' => "Step 1: Vertical bar graph = column graph, best for upward heights.\nAnswer: A bar graph with vertical bars; it is preferred when representing heights or upward quantities (like mountains or students' heights)",
            ],
            [
                'name' => '[Board S3] Q25. Give one reason why a school library might lend the maximum number of books on Saturday (page 84, Q1(c)).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because Sunday is a holiday, so students borrow books on Saturday to read over the weekend', true],
                    ['Because the library is closed on Saturday', false],
                    ['Because students only read books on Thursdays', false],
                    ['Because Saturday has 0 books borrowed', false],
                ],
                'solution' => "Step 1: Solution [36] notes Sunday being a holiday gives students time to read.\nAnswer: Because Sunday is a holiday, so students borrow books on Saturday to read over the weekend",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. Why did Jarina (1 smiley = 5 students) and Sangita (1 smiley = 10 students) NOT use Lakhanpal\'s scale of 1 smiley = 1 student for their present-students data (30, 35, 20, 25, ...)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because drawing 30 or 35 smileys per class would take too much time and space; using 1 smiley = 5 or 10 students saves time and space', true],
                    ['Because 1 smiley = 1 student only works for Class 1', false],
                    ['Because 30 is smaller than 5', false],
                    ['Because Lakhanpal forbade them from using 1 student per smiley', false],
                ],
                'solution' => "Step 1: Large counts become tedious and crowded at 1:1 scale, so scaling up to 5 or 10 per symbol saves time and space.\nAnswer: Because drawing 30 or 35 smileys per class would take too much time and space; using 1 smiley = 5 or 10 students saves time and space",
            ],
            [
                'name' => '[Board S3] Q27. In the Mudhol Hounds survey (A=18, B=36, C=12, D=48, E=18, F=24) with scale 1 symbol = 6 dogs: (a) how many symbols represent Village B and Village D? (b) Which village has the fewest dogs?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Village B: 6 symbols, Village D: 8 symbols; (b) Village C (12 dogs, 2 symbols)', true],
                    ['(a) Village B: 36 symbols, Village D: 48 symbols; (b) Village A', false],
                    ['(a) Village B: 3 symbols, Village D: 4 symbols; (b) Village F', false],
                    ['(a) Village B: 6 symbols, Village D: 6 symbols; (b) Village E', false],
                ],
                'solution' => "Step 1: B = 36÷6 = 6; D = 48÷6 = 8; C = 12 (smallest).\nAnswer: (a) Village B: 6 symbols, Village D: 8 symbols; (b) Village C (12 dogs, 2 symbols)",
            ],
            [
                'name' => '[Board S3] Q28. Using India\'s population bar graph (1951: 36, 1961: 44, 1971: 54, 1981: 68, 1991: 84, 2001: 102 crores), find the population increase in each of the five decades.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1951–61: 8 cr; 1961–71: 10 cr; 1971–81: 14 cr; 1981–91: 16 cr; 1991–2001: 18 cr', true],
                    ['8 cr, 8 cr, 8 cr, 8 cr, 8 cr', false],
                    ['10 cr, 12 cr, 14 cr, 16 cr, 20 cr', false],
                    ['36 cr, 44 cr, 54 cr, 68 cr, 84 cr', false],
                ],
                'solution' => "Step 1: 44−36=8, 54−44=10, 68−54=14, 84−68=16, 102−84=18 crores.\nAnswer: 1951–61: 8 cr; 1961–71: 10 cr; 1971–81: 14 cr; 1981–91: 16 cr; 1991–2001: 18 cr",
            ],
            [
                'name' => '[Board S3] Q29. In the Delhi traffic bar graph (page 87–88: 6–7=150, 7–8=1200, 8–9=1000, 9–10=800, 10–11=700, 11–12=600), explain why traffic is lightest during 6–7 a.m. and heaviest during 7–8 a.m.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6–7 a.m. is early morning before most schools and offices open; 7–8 a.m. is peak morning rush when students and office commuters travel', true],
                    ['6–7 a.m. has closed roads; 7–8 a.m. is midnight', false],
                    ['Traffic is heaviest at 11–12 noon', false],
                    ['All hours have the exact same traffic', false],
                ],
                'solution' => "Step 1: Commuting schedules explain the early-morning low and 7–8 a.m. peak.\nAnswer: 6–7 a.m. is early morning before most schools and offices open; 7–8 a.m. is peak morning rush when students and office commuters travel",
            ],
            [
                'name' => '[Board S3] Q30. What is an infographic, and what caution must we take when creating or reading infographics (pages 103–105)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['An infographic is a data visualisation beautified with artistic imagery; we must ensure fancy artwork does not distort proportions or mislead the audience about the facts', true],
                    ['An infographic is a tally table; no caution is ever needed', false],
                    ['An infographic is always inaccurate and should never be used', false],
                    ['An infographic must never use colours', false],
                ],
                'solution' => "Step 1: Infographics communicate visually, but artistic exaggeration (like wider triangles or skewed mountain peaks) can mislead.\nAnswer: An infographic is a data visualisation beautified with artistic imagery; we must ensure fancy artwork does not distort proportions or mislead the audience about the facts",
            ],
            [
                'name' => '[Board S3] Q31. In the July saplings bar graph (page 99), suggest two possible real-world reasons why more saplings were planted on Saturday (60) than on Wednesday (30).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['More students/volunteers may have been free on Saturday (weekend/half-day), or weather/rain may have limited planting on Wednesday', true],
                    ['Because Wednesday has fewer hours in a day', false],
                    ['Because trees cannot grow on Wednesdays', false],
                    ['Because the bar graph scale changed on Saturday', false],
                ],
                'solution' => "Step 1: Solution [43] suggests rainy weather or differences in student attendance/availability.\nAnswer: More students/volunteers may have been free on Saturday (weekend/half-day), or weather/rain may have limited planting on Wednesday",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. Using the 27 shoe-size observations (page 77: three 3s, nine 4s, ten 5s, four 6s, one 7), construct the frequency distribution and find: (a) most common shoe size, (b) least common shoe size, and (c) students wearing size 4 or less.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Frequencies: Size 3→3, Size 4→9, Size 5→10, Size 6→4, Size 7→1; (a) Most common: Size 5; (b) Least common: Size 7; (c) Size 4 or less: 3 + 9 = 12 students', true],
                    ['Size 4→10, Size 5→9; (a) Most common: Size 4; (c) 15 students', false],
                    ['Size 3→4, Size 4→8, Size 5→10; (c) 10 students', false],
                    ['All sizes have equal frequency', false],
                ],
                'solution' => "Step 1: Count from sorted list: 3(3), 4(9), 5(10), 6(4), 7(1); sum = 27.\nStep 2: Most common = 5; least common = 7; size ≤ 4 = 3 + 9 = 12.\nAnswer: Frequencies: Size 3→3, Size 4→9, Size 5→10, Size 6→4, Size 7→1; (a) Most common: Size 5; (b) Least common: Size 7; (c) Size 4 or less: 3 + 9 = 12 students",
            ],
            [
                'name' => '[Board S3] Q33. Outline the complete step-by-step method to draw a bar graph for a given frequency table (Section 4.4, pages 89–92).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1) Draw axes; 2) Space categories equally; 3) Pick scale from 0 on frequency axis; 4) Divide frequencies by scale for bar heights; 5) Draw uniform-width bars with equal gaps and label', true],
                    ['1) Draw bars of varying widths; 2) Start scale at the largest value; 3) Omit axis labels', false],
                    ['1) Draw smiley faces instead of bars; 2) Ignore the scale', false],
                    ['1) Join all bar tops with triangles', false],
                ],
                'solution' => "Step 1: Follow the exact procedure from pages 89–92.\nAnswer: 1) Draw perpendicular horizontal and vertical axes; 2) Mark categories equally spaced on one axis; 3) Choose a suitable scale starting at 0 on the frequency axis; 4) Divide each frequency by the scale to get bar lengths; 5) Draw uniform-width bars with equal gaps and add title/labels",
            ],
            [
                'name' => '[Board S3] Q34. For Imran\'s family expenditure (House rent ₹3000, Food ₹3400, Education ₹800, Electricity ₹400, Transport ₹600, Misc ₹1200): (a) find the total monthly expenditure, (b) find the bar heights for scale 1 unit = ₹200, and (c) find how much more is spent on Food than on House rent.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Total = ₹9,400; (b) Heights: 15, 17, 4, 2, 3, 6 units; (c) Food exceeds House rent by ₹400 (2 units)', true],
                    ['(a) Total = ₹8,400; (b) Heights: 15, 17, 4, 2, 3, 6; (c) ₹600', false],
                    ['(a) Total = ₹9,400; (b) Heights: 30, 34, 8, 4, 6, 12; (c) ₹400', false],
                    ['(a) Total = ₹9,000; (c) ₹200', false],
                ],
                'solution' => "Step 1: 3000+3400+800+400+600+1200 = ₹9,400.\nStep 2: Divide each by 200 → 15, 17, 4, 2, 3, 6 units.\nStep 3: 3400 − 3000 = ₹400.\nAnswer: (a) Total = ₹9,400; (b) Heights: 15, 17, 4, 2, 3, 6 units; (c) Food exceeds House rent by ₹400 (2 units)",
            ],
            [
                'name' => '[Board S3] Q35. Using the IUCN Red List stacked bar chart ("The Number of Endangered Species is Rising", page 85: 2007=7,851; 2010=9,618; 2013=11,212; 2016=12,630; 2019=14,234; 2022=16,900), describe the overall trend and calculate the increase from 2007 to 2022.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['The number of endangered species rose steadily every 3 years from 7,851 (2007) to 16,900 (2022), an increase of 9,049 species (more than doubling)', true],
                    ['The number decreased from 2007 to 2022 by 9,049', false],
                    ['It stayed constant at 10,000', false],
                    ['Increase = 7,049 species', false],
                ],
                'solution' => "Step 1: 16,900 − 7,851 = 9,049 species increase (7,851 × 2 = 15,702 < 16,900, so it more than doubled).\nAnswer: The number of endangered species rose steadily every 3 years from 7,851 (2007) to 16,900 (2022), an increase of 9,049 species (more than doubling)",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Lakhanpal's Absentee Bar Graph (Page 86):\nLakhanpal's bar graph (1 unit = 1 student) shows absentees in Classes 1 to 8: Class 1 (3), Class 2 (5), Class 3 (4), Class 4 (2), Class 5 (0), Class 6 (1), Class 7 (5), Class 8 (7).\n(i) Which two classes had the exact same number of absentees?\n(ii) How many total students were absent across all 8 classes that day?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Class 2 and Class 7 (5 absentees each); (ii) 27 students (3+5+4+2+0+1+5+7)', true],
                    ['(i) Class 1 and Class 3; (ii) 25 students', false],
                    ['(i) Class 5 and Class 6; (ii) 27 students', false],
                    ['(i) Class 2 and Class 7; (ii) 30 students', false],
                ],
                'solution' => "Step 1: Class 2 = 5 and Class 7 = 5.\nStep 2: 3+5+4+2+0+1+5+7 = 27.\nAnswer: (i) Class 2 and Class 7 (5 absentees each); (ii) 27 students (3+5+4+2+0+1+5+7)",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Ginnori Library Pictograph (Page 84):\nThe library pictograph (1 book = 1 book) shows borrowings: Mon (5), Tue (4), Wed (2), Thu (0), Fri (5), Sat (8).\n(i) On which two days were the same number of books borrowed?\n(ii) How many more books were borrowed on Saturday than on Wednesday?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Monday and Friday (5 books each); (ii) 6 more books (8 − 2)', true],
                    ['(i) Tuesday and Wednesday; (ii) 4 more books', false],
                    ['(i) Monday and Saturday; (ii) 3 more books', false],
                    ['(i) Monday and Friday; (ii) 8 more books', false],
                ],
                'solution' => "Step 1: Mon = 5, Fri = 5. Sat − Wed = 8 − 2 = 6.\nAnswer: (i) Monday and Friday (5 books each); (ii) 6 more books (8 − 2)",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Bhopal Railway Tickets (Pages 93–94):\nPooja's table shows tickets sold: Vidisha (24), Jabalpur (20), Seoni (16), Indore (28), Sagar (16), plotted with scale 1 unit = 4 tickets.\n(i) Which two cities had the same number of tickets sold, and what is their bar height?\n(ii) How many total tickets were sold across all 5 cities?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Seoni and Sagar (16 tickets each, 4 units high); (ii) 104 tickets (24+20+16+28+16)', true],
                    ['(i) Vidisha and Indore; (ii) 100 tickets', false],
                    ['(i) Seoni and Sagar (4 tickets each); (ii) 96 tickets', false],
                    ['(i) Jabalpur and Seoni; (ii) 104 tickets', false],
                ],
                'solution' => "Step 1: Seoni = 16, Sagar = 16 (16÷4 = 4 units).\nStep 2: 24 + 20 + 16 + 28 + 16 = 104 tickets.\nAnswer: (i) Seoni and Sagar (16 tickets each, 4 units high); (ii) 104 tickets (24+20+16+28+16)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Data Handling and Presentation, Board Set-3',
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
