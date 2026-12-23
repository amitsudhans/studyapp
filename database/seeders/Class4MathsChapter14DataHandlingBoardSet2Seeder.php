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

class Class4MathsChapter14DataHandlingBoardSet2Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 4', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 14: Data Handling', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1–Q18) & Assertion–Reason (Q19–Q20)
            [
                'name' => 'Q1. On page 204, which letter code stands for "The World Around Us"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'T stands for The World Around Us.',
                'options' => [
                    ['T', true],
                    ['W', false],
                    ['A', false],
                    ['M', false],
                ],
            ],
            [
                'name' => 'Q2. How many children out of 45 like Arts (A) the most (page 204)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Counting all A entries gives 9 children.',
                'options' => [
                    ['9', true],
                    ['7', false],
                    ['8', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q3. How many children out of 45 like Languages (L) the most (page 204)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Counting all L entries gives 8 children.',
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['9', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q4. Which way of displaying the 45 responses (page 205) is easier to read: Way 1 (raw list) or Way 2 (table)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Way 2 (the table) is easier because counts are already organised.',
                'options' => [
                    ['Way 2 (the table)', true],
                    ['Way 1 (the raw list)', false],
                    ['Both are equally hard', false],
                    ['Neither shows the data', false],
                ],
            ],
            [
                'name' => 'Q5. In "Colourful Golas" (page 206), how many children ate Yellow golas?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 children ate Yellow golas.',
                'options' => [
                    ['9', true],
                    ['7', false],
                    ['6', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q6. In "Colourful Golas" (page 206), how many more Yellow golas were eaten than Orange golas?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 − 6 = 3 more Yellow golas.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q7. In Rohan\'s stick-figure chart (page 206), which colour gola did boys eat the most?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 boys ate Yellow golas, which is more than Red (5), Blue (3), and Orange (3).',
                'options' => [
                    ['Yellow (6 boys)', true],
                    ['Blue (3 boys)', false],
                    ['Orange (3 boys)', false],
                    ['Red (5 boys)', false],
                ],
            ],
            [
                'name' => 'Q8. In the Bal Mela Pictograph (page 208), how many Sandwiches were sold on Day 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 Sandwiches were sold on Day 1.',
                'options' => [
                    ['10', true],
                    ['7', false],
                    ['12', false],
                    ['14', false],
                ],
            ],
            [
                'name' => 'Q9. In the Bal Mela Pictograph, how many Fruit Chaats were sold on Day 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 Fruit Chaats were sold on Day 2.',
                'options' => [
                    ['10', true],
                    ['7', false],
                    ['8', false],
                    ['14', false],
                ],
            ],
            [
                'name' => 'Q10. On Day 1 of the Bal Mela, what was the total number of items sold (Fruit Chaats + Sandwiches)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 + 10 = 17 items.',
                'options' => [
                    ['17', true],
                    ['20', false],
                    ['24', false],
                    ['15', false],
                ],
            ],
            [
                'name' => 'Q11. On Day 3 of the Bal Mela, how many more Sandwiches were sold than Fruit Chaats?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 − 8 = 4 more Sandwiches.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['6', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q12. What is the name of the diagram type shown on page 223 to decode addition and subtraction word problems?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Box diagrams.',
                'options' => [
                    ['Box diagrams', true],
                    ['Pie charts', false],
                    ['Dot plots', false],
                    ['Line graphs', false],
                ],
            ],
            [
                'name' => 'Q13. In Example 2 on page 223 (piggy bank had 445 and grew to 800), which type of problem is it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 223 labels Example 2 as "Change".',
                'options' => [
                    ['Change', true],
                    ['Combine', false],
                    ['Compare', false],
                    ['Multiply', false],
                ],
            ],
            [
                'name' => 'Q14. In Example 4 on page 223 (Anu is 6 years older than Mini; Anu is 8), which type of problem is it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 223 labels Example 4 as "Compare".',
                'options' => [
                    ['Compare', true],
                    ['Combine', false],
                    ['Change', false],
                    ['Divide', false],
                ],
            ],
            [
                'name' => 'Q15. On page 219, how long is the Cm Scale?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Cm Scale is marked from 0 to 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['10 cm', false],
                    ['12 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => 'Q16. On page 215, which two pyramid nets are shown?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Square Pyramid and Pentagonal Pyramid.',
                'options' => [
                    ['Square Pyramid and Pentagonal Pyramid', true],
                    ['Triangular Prism and Cuboid', false],
                    ['Cylinder and Cone', false],
                    ['Cube and Sphere', false],
                ],
            ],
            [
                'name' => 'Q17. On page 217, Arrow Cards are shown for 1-digit, 2-digit, 3-digit, and:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4-digit numbers (1000 to 9000).',
                'options' => [
                    ['4-digit numbers (1000 to 9000)', true],
                    ['5-digit numbers', false],
                    ['Fractions', false],
                    ['Decimals', false],
                ],
            ],
            [
                'name' => 'Q18. In the Bal Mela Pictograph, what is the combined total of Fruit Chaats and Sandwiches sold on Day 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 + 14 = 24 items.',
                'options' => [
                    ['24', true],
                    ['20', false],
                    ['17', false],
                    ['26', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Anjali\'s question ("Which subject do you like the most?") is better than Rohan\'s ("Which subjects do you like?") for finding the single favourite subject of the class. Reason (R): Anjali\'s question gives one response per child, whereas Rohan\'s allows multiple subjects per child.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true and R is the correct explanation of A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): In "Colourful Golas", children ate Blue golas the most. Reason (R): Only 4 children ate Blue golas, while 9 ate Yellow golas.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Yellow was eaten the most, Blue the least), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. In Anjali\'s survey of 45 children (page 204), write the full subject names for the codes: (a) M, (b) L, (c) T, and (d) P.E.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'M = Mathematics, L = Languages, T = The World Around Us, P.E. = Physical Education.',
                'options' => [
                    ['M: Mathematics, L: Languages, T: The World Around Us, P.E.: Physical Education', true],
                    ['M: Music, L: Literature, T: Time, P.E.: Painting', false],
                    ['M: Mathematics, L: Logic, T: Tables, P.E.: Physics', false],
                    ['M: Maths, L: Languages, T: Transport, P.E.: Physical Education', false],
                ],
            ],
            [
                'name' => 'Q22. In "Colourful Golas" (page 206), how many children ate: (a) Red golas and (b) Blue golas?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Red: 7; (b) Blue: 4.',
                'options' => [
                    ['(a) 7, (b) 4', true],
                    ['(a) 6, (b) 4', false],
                    ['(a) 7, (b) 6', false],
                    ['(a) 9, (b) 4', false],
                ],
            ],
            [
                'name' => 'Q23. In the Bal Mela Pictograph (page 208), find the number of Sandwiches sold on: (a) Day 2 and (b) Day 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Day 2: 14; (b) Day 3: 12.',
                'options' => [
                    ['(a) 14, (b) 12', true],
                    ['(a) 10, (b) 12', false],
                    ['(a) 14, (b) 10', false],
                    ['(a) 12, (b) 14', false],
                ],
            ],
            [
                'name' => 'Q24. Name the three types of addition and subtraction word problems shown with Box Diagrams on page 223.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Combine, compare, and change.',
                'options' => [
                    ['Combine, compare, and change', true],
                    ['Add, multiply, and divide', false],
                    ['Pictograph, table, and tally', false],
                    ['Length, weight, and capacity', false],
                ],
            ],
            [
                'name' => 'Q25. On page 211 and 213, name any two 3D shapes whose nets are provided.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Triangular Prism, Rectangular Prism/Cuboid, Triangular Pyramid, Hexagonal Prism (any two).',
                'options' => [
                    ['Triangular Prism and Rectangular Prism/Cuboid (or Triangular Pyramid / Hexagonal Prism)', true],
                    ['Circle and Oval', false],
                    ['Square and Semicircle', false],
                    ['Sphere and Cone', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. From the 45 responses on page 204 (M=10, L=8, T=7, P.E.=11, A=9), find: (a) total children who like M or A, (b) how many more like P.E. than L, and (c) the least liked subject.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 10 + 9 = 19; (b) 11 − 8 = 3 more; (c) The World Around Us (7).',
                'options' => [
                    ['(a) 19, (b) 3 more, (c) The World Around Us (7)', true],
                    ['(a) 18, (b) 3 more, (c) Languages (8)', false],
                    ['(a) 19, (b) 4 more, (c) The World Around Us (7)', false],
                    ['(a) 21, (b) 3 more, (c) Arts (9)', false],
                ],
            ],
            [
                'name' => 'Q27. In "Colourful Golas" (page 206), find: (a) total golas eaten, (b) difference between most eaten and least eaten colour, and (c) which colour Anjali and Rohan bought.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 7 + 4 + 6 + 9 = 26; (b) 9 − 4 = 5; (c) Yellow.',
                'options' => [
                    ['(a) 26, (b) 5, (c) Yellow', true],
                    ['(a) 25, (b) 5, (c) Yellow', false],
                    ['(a) 26, (b) 3, (c) Red', false],
                    ['(a) 26, (b) 5, (c) Blue', false],
                ],
            ],
            [
                'name' => 'Q28. Look at the Bal Mela Pictograph (page 208): (a) How many Fruit Chaats were sold on Day 1, Day 2, and Day 3? (b) Which day had the highest total sales overall?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Day 1: 7, Day 2: 10, Day 3: 8; (b) Day 2 (24 total items).',
                'options' => [
                    ['(a) 7, 10, 8; (b) Day 2 (24 items)', true],
                    ['(a) 7, 10, 8; (b) Day 3 (20 items)', false],
                    ['(a) 10, 14, 12; (b) Day 2 (24 items)', false],
                    ['(a) 7, 12, 8; (b) Day 1 (17 items)', false],
                ],
            ],
            [
                'name' => 'Q29. Using Box Diagrams (page 223), solve: (a) 343 children in Preparatory Stage + 532 in Middle Stage; (b) Sohan bought 150 kg potatoes to reach 500 kg—find his initial stock.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 343 + 532 = 875 children; (b) 500 − 150 = 350 kg.',
                'options' => [
                    ['(a) 875 children, (b) 350 kg', true],
                    ['(a) 865 children, (b) 350 kg', false],
                    ['(a) 875 children, (b) 650 kg', false],
                    ['(a) 775 children, (b) 250 kg', false],
                ],
            ],
            [
                'name' => 'Q30. In "Activity — Chess or Cricket" (page 207), suppose in a class: Chess only = 4 girls, 6 boys; Cricket only = 3 girls, 8 boys; Both = 2 girls, 5 boys; Neither = 3 girls, 1 boy. Find: (a) total children who play Both, (b) who plays Cricket the most (Boys or Girls), and (c) total children in the class.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Both = 2 + 5 = 7 children; (b) Cricket players: Boys = 8 + 5 = 13, Girls = 3 + 2 = 5, so Boys; (c) Total = 10 + 11 + 7 + 4 = 32 children.',
                'options' => [
                    ['(a) 7 children, (b) Boys, (c) 32 children', true],
                    ['(a) 7 children, (b) Girls, (c) 32 children', false],
                    ['(a) 11 children, (b) Boys, (c) 30 children', false],
                    ['(a) 5 children, (b) Boys, (c) 28 children', false],
                ],
            ],
            [
                'name' => 'Q31. Look at the Number Tokens on page 221: if you pick 2 green tokens (1000 each), 5 orange tokens (100 each), 3 blue tokens (10 each), and 6 pink tokens (1 each), what 4-digit number do you form?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(2 × 1000) + (5 × 100) + (3 × 10) + (6 × 1) = 2000 + 500 + 30 + 6 = 2536.',
                'options' => [
                    ['2536', true],
                    ['2356', false],
                    ['5236', false],
                    ['2563', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Compare Way 1 (raw list) and Way 2 (frequency table) on page 205. Write the complete frequency table for M, L, T, P.E., and A, and explain two advantages of displaying data in a table.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Table: M = 10, L = 8, T = 7, P.E. = 11, A = 9 (Total = 45). Advantages: (1) Easy to read each category\'s count at a glance; (2) Easy to compare and find the most/least liked subject without recounting.',
                'options' => [
                    ['M:10, L:8, T:7, P.E.:11, A:9; Table gives instant counts and easy comparison', true],
                    ['M:9, L:8, T:7, P.E.:12, A:9; Raw list is easier than a table', false],
                    ['M:10, L:8, T:7, P.E.:11, A:9; Table hides the total count', false],
                    ['M:11, L:7, T:8, P.E.:10, A:9; Both ways take the same effort', false],
                ],
            ],
            [
                'name' => 'Q33. From the Bal Mela Pictograph (page 208), calculate: (a) Day 1 total sales, (b) Day 2 total sales, (c) Day 3 total sales, (d) Total Fruit Chaats, and (e) Total Sandwiches.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 17, (b) 24, (c) 20, (d) 25, (e) 36.',
                'options' => [
                    ['(a) 17, (b) 24, (c) 20, (d) 25, (e) 36', true],
                    ['(a) 15, (b) 24, (c) 20, (d) 25, (e) 36', false],
                    ['(a) 17, (b) 22, (c) 20, (d) 24, (e) 36', false],
                    ['(a) 17, (b) 24, (c) 18, (d) 25, (e) 34', false],
                ],
            ],
            [
                'name' => 'Q34. In "Colourful Golas" (page 206), boys and girls are recorded by Rohan: Red (5 boys, 2 girls), Blue (3 boys, 1 girl), Orange (3 boys, 3 girls), Yellow (6 boys, 3 girls). Find: (a) total boys who ate golas, (b) total girls who ate golas, and (c) total children.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Boys = 5 + 3 + 3 + 6 = 17; (b) Girls = 2 + 1 + 3 + 3 = 9; (c) Total = 17 + 9 = 26 children.',
                'options' => [
                    ['(a) 17 boys, (b) 9 girls, (c) 26 children', true],
                    ['(a) 16 boys, (b) 10 girls, (c) 26 children', false],
                    ['(a) 17 boys, (b) 8 girls, (c) 25 children', false],
                    ['(a) 15 boys, (b) 9 girls, (c) 24 children', false],
                ],
            ],
            [
                'name' => 'Q35. Solve these three Box Diagram problems (page 223): (a) Piggy bank increased from ₹445 to ₹800; find the increase. (b) Sohan bought 150 kg potatoes to reach 500 kg; find his starting amount. (c) Anu is 6 years older than Mini, and Anu is 8; find Mini\'s age.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 800 − 445 = ₹355; (b) 500 − 150 = 350 kg; (c) 8 − 6 = 2 years.',
                'options' => [
                    ['(a) ₹355, (b) 350 kg, (c) 2 years', true],
                    ['(a) ₹365, (b) 350 kg, (c) 2 years', false],
                    ['(a) ₹355, (b) 650 kg, (c) 14 years', false],
                    ['(a) ₹455, (b) 350 kg, (c) 2 years', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Gola Stall at School): At Raju\'s Ice Gola stall (page 206), 7 Red, 4 Blue, 6 Orange, and 9 Yellow golas are eaten. Answer: (i) How many total golas are eaten? (ii) Which colour is the most popular? (iii) If each gola costs ₹10, how much money did Raju earn from Yellow golas?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 7 + 4 + 6 + 9 = 26 golas. (ii) Yellow. (iii) 9 × ₹10 = ₹90.',
                'options' => [
                    ['(i) 26 golas, (ii) Yellow, (iii) ₹90', true],
                    ['(i) 24 golas, (ii) Yellow, (iii) ₹90', false],
                    ['(i) 26 golas, (ii) Red, (iii) ₹70', false],
                    ['(i) 26 golas, (ii) Yellow, (iii) ₹260', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Bal Mela Comparison): At the Bal Mela (page 208), 25 Fruit Chaats and 36 Sandwiches were sold over 3 days. Answer: (i) Which item sold more overall? (ii) How many total items were sold on Day 1 and Day 3 together? (iii) If a sandwich costs ₹20, how much money was collected from all 36 sandwiches?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Sandwiches (36 > 25). (ii) Day 1 (17) + Day 3 (20) = 37 items. (iii) 36 × ₹20 = ₹720.',
                'options' => [
                    ['(i) Sandwiches, (ii) 37 items, (iii) ₹720', true],
                    ['(i) Fruit Chaats, (ii) 37 items, (iii) ₹720', false],
                    ['(i) Sandwiches, (ii) 41 items, (iii) ₹720', false],
                    ['(i) Sandwiches, (ii) 37 items, (iii) ₹500', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Grade 4 Subject Survey): In a class of 45 students (page 204–205), the votes are: M = 10, L = 8, T = 7, P.E. = 11, A = 9. Answer: (i) What is the difference between the most liked and least liked subject? (ii) How many students like Arts (A) or Languages (L)? (iii) Verify the total number of students.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 11 − 7 = 4. (ii) 9 + 8 = 17. (iii) 10 + 8 + 7 + 11 + 9 = 45.',
                'options' => [
                    ['(i) 4, (ii) 17, (iii) 45', true],
                    ['(i) 3, (ii) 17, (iii) 45', false],
                    ['(i) 4, (ii) 18, (iii) 45', false],
                    ['(i) 4, (ii) 17, (iii) 44', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Data Handling, Board Set-2', $questions);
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
                ['name' => $examName, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                ['syllabus_id' => $syllabus->id, 'standard_id' => $standard->id, 'type' => 1, 'duration' => 180, 'status' => 1, 'created_by' => $admin->id, 'total_mark' => 80]
            );

            $questionSync = [];
            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    ['name' => $qData['name'], 'standard_id' => $standard->id, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                    ['description' => $qData['description'], 'type' => 1, 'marks' => $qData['marks'], 'status' => 1, 'created_by' => $admin->id, 'solution' => $qData['solution']]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create(['question_id' => $question->id, 'name' => $optText, 'is_correct' => $isCorrect ? 1 : 0, 'status' => 1]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
