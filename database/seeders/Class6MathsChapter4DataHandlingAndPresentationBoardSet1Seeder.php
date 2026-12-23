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

class Class6MathsChapter4DataHandlingAndPresentationBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. Any collection of facts, numbers, measures, observations, or descriptions that convey information is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Data', true],
                    ['Scale', false],
                    ['Pictograph', false],
                    ['Tally mark', false],
                ],
                'solution' => "Step 1: By definition in Section 4.1 & Summary, such a collection is called data.\nAnswer: Data",
            ],
            [
                'name' => '[Board S1] Q2. In Naresh and Navya\'s class survey (page 75), which game was the most popular?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Hockey (frequency 8)', true],
                    ['Cricket (frequency 6)', false],
                    ['Kabaddi (frequency 6)', false],
                    ['Badminton (frequency 2)', false],
                ],
                'solution' => "Step 1: Counting occurrences in the list shows Hockey has the highest frequency (8).\nAnswer: Hockey (frequency 8)",
            ],
            [
                'name' => '[Board S1] Q3. For which of the following questions does Pari NOT need to carry out data collection?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['What is the capital of India?', true],
                    ['What is the most popular TV show among her classmates?', false],
                    ['How much water is getting wasted in her locality?', false],
                    ['What is the favourite sweet of her classmates?', false],
                ],
                'solution' => "Step 1: The capital of India is a fixed fact, not a survey/measurement requiring data collection.\nAnswer: What is the capital of India?",
            ],
            [
                'name' => '[Board S1] Q4. In Shri Nilesh\'s sweet-preference tally table (page 76), how many students chose Gujiya (marked as |||| |||| |||)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13', true],
                    ['9', false],
                    ['7', false],
                    ['12', false],
                ],
                'solution' => "Step 1: Two groups of 5 (10) plus 3 = 13 students.\nAnswer: 13",
            ],
            [
                'name' => '[Board S1] Q5. The count of occurrences of a value, measure, or preference in a table is called its:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Frequency', true],
                    ['Infographic', false],
                    ['Axis', false],
                    ['Column', false],
                ],
                'solution' => "Step 1: The number of times an item occurs is its frequency.\nAnswer: Frequency",
            ],
            [
                'name' => '[Board S1] Q6. In Sushri Sandhya\'s class shoe-size data (page 77), how many students wear shoe size 5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['9', false],
                    ['15', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Counting 5s in the sorted list gives 10 students.\nAnswer: 10",
            ],
            [
                'name' => '[Board S1] Q7. In the "Modes of Travelling" pictograph (page 79, 1 smiley = 1 student), which mode is used by the MOST students?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['School bus (11 students)', true],
                    ['Walking (7 students)', false],
                    ['Public bus (5 students)', false],
                    ['Private car (4 students)', false],
                ],
                'solution' => "Step 1: School bus has 11 symbols, more than any other mode.\nAnswer: School bus (11 students)",
            ],
            [
                'name' => '[Board S1] Q8. In Nand Kishor\'s sleep pictograph (page 80), 1 triangle = 10 children. If "Sometimes" shows 2 full triangles and 1 half triangle, how many children is that?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25 children', true],
                    ['20 children', false],
                    ['30 children', false],
                    ['15 children', false],
                ],
                'solution' => "Step 1: (2 × 10) + (1/2 × 10) = 20 + 5 = 25 children.\nAnswer: 25 children",
            ],
            [
                'name' => '[Board S1] Q9. In the Ginnori school library pictograph (page 84, 1 book = 1 book), on which day were the MINIMUM number of books borrowed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Thursday (0 books)', true],
                    ['Wednesday (2 books)', false],
                    ['Tuesday (4 books)', false],
                    ['Saturday (8 books)', false],
                ],
                'solution' => "Step 1: Thursday has 0 book symbols, which is the minimum.\nAnswer: Thursday (0 books)",
            ],
            [
                'name' => '[Board S1] Q10. In Magan Bhai\'s kite pictograph (1 kite symbol = 100 kites, page 85), how many symbols represent Rani\'s 300 kites?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 symbols', true],
                    ['30 symbols', false],
                    ['300 symbols', false],
                    ['2.5 symbols', false],
                ],
                'solution' => "Step 1: 300 ÷ 100 = 3 kite symbols.\nAnswer: 3 symbols",
            ],
            [
                'name' => '[Board S1] Q11. In Lakhanpal\'s absentee bar graph (page 86), which class had FULL attendance (0 absentees)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Class 5', true],
                    ['Class 6', false],
                    ['Class 8', false],
                    ['Class 1', false],
                ],
                'solution' => "Step 1: Class 5 has a bar height of 0, meaning 0 absentees (full attendance).\nAnswer: Class 5",
            ],
            [
                'name' => '[Board S1] Q12. In the Delhi road-crossing traffic bar graph (page 87, 1 unit = 100 vehicles), how many total cars passed between 6 a.m. and 12 noon?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4,450 cars', true],
                    ['1,800 cars', false],
                    ['1,200 cars', false],
                    ['3,600 cars', false],
                ],
                'solution' => "Step 1: 150 + 1200 + 1000 + 800 + 700 + 600 = 4,450 cars.\nAnswer: 4,450 cars",
            ],
            [
                'name' => '[Board S1] Q13. In Imran\'s family expenditure bar graph (page 91–92, 1 unit = ₹200), on which item does the family spend the MOST?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Food (₹3,400)', true],
                    ['House rent (₹3,000)', false],
                    ['Miscellaneous (₹1,200)', false],
                    ['Education (₹800)', false],
                ],
                'solution' => "Step 1: Food has the tallest bar (17 units = ₹3,400).\nAnswer: Food (₹3,400)",
            ],
            [
                'name' => '[Board S1] Q14. In Pooja\'s Bhopal railway tickets bar graph (page 93–94), Vidisha (24 tickets) has a bar of 6 unit lengths and Jabalpur (20 tickets) has 5 unit lengths. What is the scale?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 unit length = 4 tickets', true],
                    ['1 unit length = 5 tickets', false],
                    ['1 unit length = 2 tickets', false],
                    ['1 unit length = 6 tickets', false],
                ],
                'solution' => "Step 1: 24 ÷ 6 = 4 tickets per unit length (and 20 ÷ 5 = 4).\nAnswer: 1 unit length = 4 tickets",
            ],
            [
                'name' => '[Board S1] Q15. In the pictograph of girl students (page 97, 1 symbol = 4 girls), how many girls are in Class 7 (3 full symbols)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 girls', true],
                    ['3 girls', false],
                    ['16 girls', false],
                    ['6 girls', false],
                ],
                'solution' => "Step 1: 3 × 4 = 12 girls.\nAnswer: 12 girls",
            ],
            [
                'name' => '[Board S1] Q16. What is a bar graph with vertical bars (growing upward like pillars) also called?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Column graph', true],
                    ['Pictograph', false],
                    ['Tally chart', false],
                    ['Line segment', false],
                ],
                'solution' => "Step 1: As stated on page 102, a bar graph with vertical bars is also called a column graph.\nAnswer: Column graph",
            ],
            [
                'name' => '[Board S1] Q17. To visually compare the lengths of the longest rivers on each continent, which type of bar graph is preferred (page 103)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Horizontal bar graph', true],
                    ['Vertical column graph', false],
                    ['Tally marks only', false],
                    ['3D triangle infographic', false],
                ],
                'solution' => "Step 1: Lengths parallel to the ground (like rivers) are intuitively shown with horizontal bars.\nAnswer: Horizontal bar graph",
            ],
            [
                'name' => '[Board S1] Q18. When data visualisations such as bar graphs are further beautified with extensive artistic and visual imagery, they are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Infographics', true],
                    ['Frequency tables', false],
                    ['Tally marks', false],
                    ['Number lines', false],
                ],
                'solution' => "Step 1: Page 103 defines information graphics (infographics).\nAnswer: Infographics",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): In a bar graph, all bars must have uniform width and equal spacing between them, with the scale starting at 0.\nReason (R): Equal width ensures that only the length or height of each bar represents the frequency fairly without misleading the reader.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Uniform bar width and zero-based scale prevent visual distortion of frequencies.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): In Mayank's method (page 96), adding 0 + 1 + 2 + 3 + 4 + 5 + 6 + 7 gives the total wickets taken by Jaspreet Bumrah in 30 matches.\nReason (R): Each wicket count in the frequency table must be multiplied by its corresponding number of matches before adding.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Adding 0..7 ignores how many matches each wicket count occurred in (total is 90, not 28).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. Write the frequencies for all five sweets in Shri Nilesh\'s table (page 76): Jalebi, Gulab jamun, Gujiya, Barfi, Rasgulla.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Jalebi: 6, Gulab jamun: 9, Gujiya: 13, Barfi: 3, Rasgulla: 7', true],
                    ['Jalebi: 5, Gulab jamun: 8, Gujiya: 12, Barfi: 3, Rasgulla: 7', false],
                    ['Jalebi: 6, Gulab jamun: 9, Gujiya: 10, Barfi: 4, Rasgulla: 6', false],
                    ['Jalebi: 7, Gulab jamun: 9, Gujiya: 13, Barfi: 3, Rasgulla: 6', false],
                ],
                'solution' => "Step 1: Read the tally marks in groups of 5 + remainder.\nAnswer: Jalebi: 6, Gulab jamun: 9, Gujiya: 13, Barfi: 3, Rasgulla: 7",
            ],
            [
                'name' => '[Board S1] Q22. Is Shri Nilesh\'s frequency table sufficient to distribute each sweet to the exact student who asked for it? Why or why not?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No, because it only shows the total count for each sweet, not which specific student chose which sweet', true],
                    ['Yes, because knowing the total count tells him every student\'s name', false],
                    ['Yes, because every student chose the same sweet', false],
                    ['No, because tally marks cannot count up to 13', false],
                ],
                'solution' => "Step 1: A frequency table aggregates counts and drops individual names.\nAnswer: No, because it only shows the total count for each sweet, not which specific student chose which sweet",
            ],
            [
                'name' => '[Board S1] Q23. From Sushri Sandhya\'s sorted shoe-size data (page 77), find: (a) the largest shoe size, (b) the smallest shoe size, and (c) how many students wear shoe sizes larger than 4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 7; (b) 3; (c) 15 students', true],
                    ['(a) 7; (b) 3; (c) 10 students', false],
                    ['(a) 6; (b) 3; (c) 12 students', false],
                    ['(a) 7; (b) 4; (c) 15 students', false],
                ],
                'solution' => "Step 1: Largest = 7, Smallest = 3. Sizes > 4 are ten 5s + four 6s + one 7 = 15.\nAnswer: (a) 7; (b) 3; (c) 15 students",
            ],
            [
                'name' => '[Board S1] Q24. In the Ginnori library pictograph (page 84), find the total number of books borrowed during the week and the day with the maximum borrowings.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Total = 24 books; Maximum on Saturday (8 books)', true],
                    ['Total = 20 books; Maximum on Monday (5 books)', false],
                    ['Total = 24 books; Maximum on Friday (5 books)', false],
                    ['Total = 16 books; Maximum on Saturday (8 books)', false],
                ],
                'solution' => "Step 1: 5 + 4 + 2 + 0 + 5 + 8 = 24 books; Saturday has 8 books.\nAnswer: Total = 24 books; Maximum on Saturday (8 books)",
            ],
            [
                'name' => '[Board S1] Q25. In Imran\'s family expenditure (page 91–92), check whether: (a) Electricity (₹400) is half of Education (₹800), and (b) Education (₹800) is less than one-fourth of Food (₹3,400).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Yes (400 = 800/2); (b) Yes (one-fourth of 3,400 is 850, and 800 < 850)', true],
                    ['(a) No; (b) No', false],
                    ['(a) Yes; (b) No (800 > 850)', false],
                    ['(a) No; (b) Yes', false],
                ],
                'solution' => "Step 1: 400 is half of 800. Step 2: 3400 ÷ 4 = 850, and 800 < 850.\nAnswer: (a) Yes (400 = 800/2); (b) Yes (one-fourth of 3,400 is 850, and 800 < 850)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. Explain why Sangita (using 1 smiley = 10 students) faced a problem representing 33 or 27 students present in a class (page 83).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['She could show 5 students with a half-smiley, but dividing a 10-student symbol accurately to show 3 or 7 students (like 33 or 27) is very difficult', true],
                    ['Because 33 and 27 are odd numbers and pictographs only show even numbers', false],
                    ['Because 10 is smaller than 5', false],
                    ['There is no problem; 33 and 27 are exact multiples of 10', false],
                ],
                'solution' => "Step 1: Half of 10 is 5, which handles 25 or 35, but 3/10 or 7/10 of a face cannot be drawn/read accurately.\nAnswer: She could show 5 students with a half-smiley, but dividing a 10-student symbol accurately to show 3 or 7 students (like 33 or 27) is very difficult",
            ],
            [
                'name' => '[Board S1] Q27. In the village tractors pictograph (page 96, 1 symbol = 1 tractor: A=6, B=5, C=8, D=3, E=6): (a) Which village has the most tractors? (b) How many more tractors does Village C have than Village B? (c) Is Komal right that Village D has half as many tractors as Village E?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Village C (8); (b) 3 more tractors (8 − 5); (c) Yes, Village D has 3 and Village E has 6 (half of 6 is 3)', true],
                    ['(a) Village A; (b) 2 more; (c) No', false],
                    ['(a) Village C; (b) 5 more; (c) No', false],
                    ['(a) Village E; (b) 3 more; (c) Yes', false],
                ],
                'solution' => "Step 1: C = 8 (most), D = 3 (smallest). C − B = 8 − 5 = 3. D = 3 = 6/2 = half of E.\nAnswer: (a) Village C (8); (b) 3 more tractors (8 − 5); (c) Yes, Village D has 3 and Village E has 6 (half of 6 is 3)",
            ],
            [
                'name' => '[Board S1] Q28. In the Bhopal railway tickets problem (page 93–94: Vidisha 24, Jabalpur 20, Seoni 16, Indore 28, Sagar 16; scale 1 unit = 4 tickets), check whether the drawn bars for Seoni (4 units) and Indore (6 units) are correct.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Seoni is correct (16 ÷ 4 = 4 units); Indore is incorrect because 28 ÷ 4 = 7 units, not 6 units', true],
                    ['Both Seoni and Indore are correct', false],
                    ['Seoni is incorrect and Indore is correct', false],
                    ['Both Seoni and Indore are incorrect', false],
                ],
                'solution' => "Step 1: Seoni = 16/4 = 4 units (matches). Indore = 28/4 = 7 units (graph showed 6 units, so incorrect).\nAnswer: Seoni is correct (16 ÷ 4 = 4 units); Indore is incorrect because 28 ÷ 4 = 7 units, not 6 units",
            ],
            [
                'name' => '[Board S1] Q29. In Faiz\'s frequency table of Jaspreet Bumrah\'s wickets in 30 matches (0:2, 1:4, 2:6, 3:8, 4:3, 5:5, 6:1, 7:1), calculate the correct total number of wickets taken.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['90 wickets (0×2 + 1×4 + 2×6 + 3×8 + 4×3 + 5×5 + 6×1 + 7×1)', true],
                    ['28 wickets (0 + 1 + 2 + 3 + 4 + 5 + 6 + 7)', false],
                    ['30 wickets (2 + 4 + 6 + 8 + 3 + 5 + 1 + 1)', false],
                    ['100 wickets', false],
                ],
                'solution' => "Step 1: Multiply wickets × matches: 0 + 4 + 12 + 24 + 12 + 25 + 6 + 7 = 90 wickets.\nAnswer: 90 wickets (0×2 + 1×4 + 2×6 + 3×8 + 4×3 + 5×5 + 6×1 + 7×1)",
            ],
            [
                'name' => '[Board S1] Q30. In the tree-saplings bar graph (page 99: Mon 50, Tue 40, Wed 30, Thu 40, Fri 50, Sat 60, Sun 40): (a) find saplings planted on Wednesday + Thursday, (b) total saplings in the week, and (c) days with greatest and least saplings.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 70 (30+40); (b) 310; (c) Greatest on Saturday (60), least on Wednesday (30)', true],
                    ['(a) 80; (b) 300; (c) Greatest on Monday, least on Sunday', false],
                    ['(a) 70; (b) 250; (c) Greatest on Saturday, least on Thursday', false],
                    ['(a) 90; (b) 310; (c) Greatest on Friday, least on Tuesday', false],
                ],
                'solution' => "Step 1: Wed+Thu = 30+40 = 70. Week total = 50+40+30+40+50+60+40 = 310.\nAnswer: (a) 70 (30+40); (b) 310; (c) Greatest on Saturday (60), least on Wednesday (30)",
            ],
            [
                'name' => '[Board S1] Q31. Explain why the triangle-shaped mountain infographic (page 104) can mislead the viewer compared to a rectangular column graph.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['In the triangle infographic, taller triangles are also wider, implying taller mountains are always wider; equal-width columns compare heights fairly without extra misleading claims', true],
                    ['Because triangles cannot be coloured', false],
                    ['Because Mount Everest is shorter than Mount Elbrus', false],
                    ['Because rectangular column graphs have no scale', false],
                ],
                'solution' => "Step 1: Varying width along with height adds an unverified visual claim about mountain width.\nAnswer: In the triangle infographic, taller triangles are also wider, implying taller mountains are always wider; equal-width columns compare heights fairly without extra misleading claims",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. Write the five steps to draw a bar graph for Imran\'s monthly family expenditure (House rent ₹3000, Food ₹3400, Education ₹800, Electricity ₹400, Transport ₹600, Misc ₹1200) using the scale 1 unit = ₹200.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw horizontal (items) and vertical (expenditure) axes; choose 1 unit = ₹200 starting at 0; compute bar heights: Rent 15, Food 17, Education 4, Electricity 2, Transport 3, Misc 6 units; draw equal-width bars with uniform gaps', true],
                    ['Use 1 unit = ₹1 and draw 3400 units high', false],
                    ['Draw bars of different widths without spacing', false],
                    ['Start the vertical scale at ₹500 instead of 0', false],
                ],
                'solution' => "Step 1: Divide each amount by 200 to get bar heights: 15, 17, 4, 2, 3, 6 units.\nAnswer: Draw horizontal (items) and vertical (expenditure) axes; choose 1 unit = ₹200 starting at 0; compute bar heights: Rent 15, Food 17, Education 4, Electricity 2, Transport 3, Misc 6 units; draw equal-width bars with uniform gaps",
            ],
            [
                'name' => '[Board S1] Q33. In Chinu\'s 1-hour road transport survey (page 94–95, Solution [40]), state the frequency distribution for all 7 vehicles and identify which means of transport was used the most and the least.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Bike: 13 (most), Scooter: 9, Bicycle: 8, Auto Rickshaw: 8, Car: 6, Bus: 4, Bullock Cart: 2 (least)', true],
                    ['Bike: 10, Scooter: 9, Bicycle: 8, Auto Rickshaw: 6, Car: 8, Bus: 4, Bullock Cart: 2', false],
                    ['Car: 13 (most), Bike: 6, Bullock Cart: 2 (least)', false],
                    ['Scooter: 13 (most), Bike: 9, Bus: 2 (least)', false],
                ],
                'solution' => "Step 1: Frequencies from Solution [40]: Bike 13, Car 6, Bicycle 8, Auto Rickshaw 8, Scooter 9, Bus 4, Bullock Cart 2.\nAnswer: Bike: 13 (most), Scooter: 9, Bicycle: 8, Auto Rickshaw: 8, Car: 6, Bus: 4, Bullock Cart: 2 (least)",
            ],
            [
                'name' => '[Board S1] Q34. In the Mudhol Hounds survey (page 98: A=18, B=36, C=12, D=48, E=18, F=24): (a) choose an appropriate pictograph scale, (b) find the number of symbols for all 6 villages, and (c) verify Kamini\'s claim that B + D > A + C + E + F.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Scale: 1 symbol = 6 dogs; (b) A=3, B=6, C=2, D=8, E=3, F=4 symbols; (c) Yes, B+D = 36+48 = 84 > A+C+E+F = 18+12+18+24 = 72', true],
                    ['(a) Scale: 1 symbol = 10 dogs; (b) B = 3.6 symbols; (c) No, 84 < 72', false],
                    ['(a) Scale: 1 symbol = 6 dogs; (b) B = 8 symbols; (c) Equal (72 = 72)', false],
                    ['(a) Scale: 1 symbol = 5 dogs; (b) B = 6 symbols', false],
                ],
                'solution' => "Step 1: All counts are multiples of 6, so 1 symbol = 6 dogs.\nStep 2: 84 > 72, so Kamini is right.\nAnswer: (a) Scale: 1 symbol = 6 dogs; (b) A=3, B=6, C=2, D=8, E=3, F=4 symbols; (c) Yes, B+D = 36+48 = 84 > A+C+E+F = 18+12+18+24 = 72",
            ],
            [
                'name' => '[Board S1] Q35. Explain five key rules/guidelines for constructing an accurate and visually appealing bar graph (from pages 100 and 106).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1) Bars must have uniform width; 2) Uniform spacing between bars; 3) Choose a suitable scale covering min to max; 4) Scale markings must start from 0; 5) Label axes and specify the scale clearly', true],
                    ['1) Make larger bars wider; 2) Start scale at 1000; 3) Remove spacing between bars', false],
                    ['1) Use random bar widths; 2) Omit the scale', false],
                    ['1) Only horizontal bars are valid; 2) Never use a title', false],
                ],
                'solution' => "Step 1: Summarize the bullet points from pages 100 and 106.\nAnswer: 1) Bars must have uniform width; 2) Uniform spacing between bars; 3) Choose a suitable scale covering min to max; 4) Scale markings must start from 0; 5) Label axes and specify the scale clearly",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Girl Students Pictograph (Page 97):\nA school depicts the number of girl students per class using 1 face symbol = 4 girls. Class 5 has 2.5 symbols, Class 6 has 4 symbols, Class 7 has 3 symbols, Class 8 has 1.5 symbols, and Class 2 has 4.5 symbols.\n(i) Which class has the least number of girls, and what is the difference between Classes 5 and 6?\n(ii) If 2 more girls are admitted in Class 2, how does the pictograph change?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Class 8 has the least (6 girls); difference between Class 5 (10) and Class 6 (16) is 6 girls; (ii) The last half symbol (2 girls) becomes a full symbol (4 girls)', true],
                    ['(i) Class 7 has the least; difference is 4 girls; (ii) Add one more half symbol', false],
                    ['(i) Class 8 has the least; difference is 8 girls; (ii) Two new full symbols are added', false],
                    ['(i) Class 5 has the least; difference is 6 girls', false],
                ],
                'solution' => "Step 1: Class 8 = 1.5×4 = 6 (least). Class 6 − Class 5 = 16 − 10 = 6.\nStep 2: Half symbol = 2 girls; +2 girls completes it to a full symbol.\nAnswer: (i) Class 8 has the least (6 girls); difference between Class 5 (10) and Class 6 (16) is 6 girls; (ii) The last half symbol (2 girls) becomes a full symbol (4 girls)",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Free-Time Survey of 120 Students (Page 98):\n120 students chose their favourite free-time activity: Playing (45), Reading story books (30), Watching TV (20), Listening to music (10), Painting (15). A bar graph is drawn with 1 unit = 5 students.\n(i) What will be the bar heights (in units) for Playing and Watching TV?\n(ii) Which activity is preferred by most students other than playing?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Playing = 9 units, Watching TV = 4 units; (ii) Reading story books (30 students)', true],
                    ['(i) Playing = 45 units, Watching TV = 20 units; (ii) Painting', false],
                    ['(i) Playing = 8 units, Watching TV = 5 units; (ii) Watching TV', false],
                    ['(i) Playing = 9 units, Watching TV = 3 units; (ii) Listening to music', false],
                ],
                'solution' => "Step 1: 45 ÷ 5 = 9 units; 20 ÷ 5 = 4 units.\nStep 2: Second highest after Playing (45) is Reading story books (30).\nAnswer: (i) Playing = 9 units, Watching TV = 4 units; (ii) Reading story books (30 students)",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Tallest Mountains & India's Population:\nOn page 88, India's population grew from 36 crores (1951) to 102 crores (2001). On page 101–105, Mount Everest is 8848 m and Mount Elbrus is 5642 m.\n(i) By how many crores did India's population increase over the 50 years (1951–2001)?\n(ii) On page 104, an imaginary mountain range makes Everest appear twice as tall as Elbrus. What is 5642 × 2, and is Everest really twice as tall?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 66 crores (102 − 36); (ii) 5642 × 2 = 11,284 m, so no, Everest (8,848 m) is not twice as tall—the artwork is misleading', true],
                    ['(i) 138 crores; (ii) 11,284 m, and Everest is twice as tall', false],
                    ['(i) 66 crores; (ii) 10,284 m', false],
                    ['(i) 50 crores; (ii) 11,284 m', false],
                ],
                'solution' => "Step 1: 102 − 36 = 66 crores.\nStep 2: 5642 × 2 = 11,284 m > 8,848 m, proving the infographic visually exaggerates the ratio.\nAnswer: (i) 66 crores (102 − 36); (ii) 5642 × 2 = 11,284 m, so no, Everest (8,848 m) is not twice as tall—the artwork is misleading",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Data Handling and Presentation, Board Set-1',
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
