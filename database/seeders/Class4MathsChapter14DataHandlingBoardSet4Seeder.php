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

class Class4MathsChapter14DataHandlingBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. In Anjali\'s survey of 45 children (page 204), what does "P.E." stand for?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'P.E. stands for Physical Education.',
                'options' => [
                    ['Physical Education', true],
                    ['Primary English', false],
                    ['Practical Exam', false],
                    ['Public Event', false],
                ],
            ],
            [
                'name' => 'Q2. How many children chose Arts (A) or The World Around Us (T) together in Anjali\'s survey (A=9, T=7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 + 7 = 16 children.',
                'options' => [
                    ['16', true],
                    ['15', false],
                    ['17', false],
                    ['18', false],
                ],
            ],
            [
                'name' => 'Q3. How many children chose Mathematics (10) or Languages (8) together?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 + 8 = 18 children.',
                'options' => [
                    ['18', true],
                    ['17', false],
                    ['19', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q4. In "Colourful Golas" (page 206), how many total golas were eaten by all children?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 + 4 + 6 + 9 = 26 golas.',
                'options' => [
                    ['26', true],
                    ['24', false],
                    ['25', false],
                    ['28', false],
                ],
            ],
            [
                'name' => 'Q5. In "Colourful Golas", how many more Yellow golas (9) were eaten than Red golas (7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 − 7 = 2 more Yellow golas.',
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['5', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Q6. In "Colourful Golas", how many children ate Red or Blue golas together?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 + 4 = 11 children.',
                'options' => [
                    ['11', true],
                    ['10', false],
                    ['13', false],
                    ['15', false],
                ],
            ],
            [
                'name' => 'Q7. In the Bal Mela Pictograph (page 208), how many Sandwiches were sold on Day 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 Sandwiches were sold on Day 3.',
                'options' => [
                    ['12', true],
                    ['10', false],
                    ['14', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q8. On Day 3 of the Bal Mela, what was the total number of items sold (Fruit Chaats + Sandwiches)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 + 12 = 20 items.',
                'options' => [
                    ['20', true],
                    ['17', false],
                    ['24', false],
                    ['22', false],
                ],
            ],
            [
                'name' => 'Q9. On Day 1 of the Bal Mela, how many more Sandwiches (10) were sold than Fruit Chaats (7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 − 7 = 3 more Sandwiches.',
                'options' => [
                    ['3', true],
                    ['4', false],
                    ['2', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q10. On Day 2 of the Bal Mela, how many more Sandwiches (14) were sold than Fruit Chaats (10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 − 10 = 4 more Sandwiches.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q11. How many total items were sold on Day 1 and Day 2 together at the Bal Mela?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '17 + 24 = 41 items.',
                'options' => [
                    ['41', true],
                    ['37', false],
                    ['44', false],
                    ['39', false],
                ],
            ],
            [
                'name' => 'Q12. In Example 2 on page 223, I had ₹445 in my piggy bank and ended up with ₹800. How much did it increase?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '800 − 445 = ₹355.',
                'options' => [
                    ['₹355', true],
                    ['₹365', false],
                    ['₹455', false],
                    ['₹255', false],
                ],
            ],
            [
                'name' => 'Q13. In Example 4 on page 223, Anu is 8 years old and is 6 years older than Mini. How old is Mini?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 − 6 = 2 years old.',
                'options' => [
                    ['2 years', true],
                    ['14 years', false],
                    ['6 years', false],
                    ['4 years', false],
                ],
            ],
            [
                'name' => 'Q14. On page 219, what is the smallest unit fraction shown in the Fraction Kit?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The fractions shown are 1/2, 1/3, 1/4, 1/5, 1/6, 1/7, 1/8, and 1/9; 1/9 is the smallest.',
                'options' => [
                    ['1/9', true],
                    ['1/2', false],
                    ['1/4', false],
                    ['1/5', false],
                ],
            ],
            [
                'name' => 'Q15. On page 211, what instruction is given for the dotted lines and dark lines on the 3D nets?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 211 states: "Note: Cut along the dotted lines and fold along the dark lines."',
                'options' => [
                    ['Cut along dotted lines and fold along dark lines', true],
                    ['Fold along dotted lines and cut along dark lines', false],
                    ['Cut along both dotted and dark lines', false],
                    ['Colour only the dotted lines', false],
                ],
            ],
            [
                'name' => 'Q16. In Rohan\'s stick-figure chart on page 206, how many boys ate Red golas?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 boys ate Red golas (and 2 girls).',
                'options' => [
                    ['5', true],
                    ['2', false],
                    ['7', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q17. On page 206, which colour gola was eaten by an EQUAL number of boys and girls (3 boys and 3 girls)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Orange (3 boys and 3 girls = 6 total).',
                'options' => [
                    ['Orange', true],
                    ['Red', false],
                    ['Blue', false],
                    ['Yellow', false],
                ],
            ],
            [
                'name' => 'Q18. On page 205, why is Way 2 (the table) better than Way 1 (the raw list)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Because the table organises and totals each subject, making it easy to read and compare.',
                'options' => [
                    ['It organises and totals each category for easy reading', true],
                    ['It hides the least liked subject', false],
                    ['It uses fewer subjects', false],
                    ['It changes the number of students', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In the Bal Mela, Sandwiches were more popular than Fruit Chaats on all three days. Reason (R): Sandwiches sold 10, 14, and 12 on Days 1, 2, 3, while Fruit Chaats sold 7, 10, and 8.',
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
                'name' => 'Q20. Assertion (A): Rohan\'s question ("Which subjects do you like?") gives exactly 45 responses for 45 students. Reason (R): Students who like multiple subjects name more than one subject.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Rohan\'s question gives more than 45 subject mentions because students name multiple subjects), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. In Anjali\'s survey (page 204), how many children like: (a) Languages (L) and (b) Arts (A)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Languages: 8; (b) Arts: 9.',
                'options' => [
                    ['(a) 8, (b) 9', true],
                    ['(a) 9, (b) 8', false],
                    ['(a) 7, (b) 9', false],
                    ['(a) 10, (b) 8', false],
                ],
            ],
            [
                'name' => 'Q22. In "Colourful Golas" (page 206), which colour was eaten the most and which was eaten the least?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Most: Yellow (9); Least: Blue (4).',
                'options' => [
                    ['Most: Yellow (9); Least: Blue (4)', true],
                    ['Most: Red (7); Least: Blue (4)', false],
                    ['Most: Yellow (9); Least: Orange (6)', false],
                    ['Most: Orange (6); Least: Blue (4)', false],
                ],
            ],
            [
                'name' => 'Q23. In the Bal Mela Pictograph (page 208), how many Fruit Chaats were sold on Day 2 and Day 3 together?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '10 + 8 = 18 Fruit Chaats.',
                'options' => [
                    ['18', true],
                    ['17', false],
                    ['25', false],
                    ['26', false],
                ],
            ],
            [
                'name' => 'Q24. Using Example 1 on page 223, find the total children in Preparatory Stage (343) and Middle Stage (532).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '343 + 532 = 875 children.',
                'options' => [
                    ['875', true],
                    ['865', false],
                    ['775', false],
                    ['189', false],
                ],
            ],
            [
                'name' => 'Q25. On the Cm Scale (page 219), how many centimetres long is the ruler? Name the largest unit fraction in the Fraction Kit.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '15 cm long; largest unit fraction in the kit is 1/2.',
                'options' => [
                    ['15 cm; largest unit fraction is 1/2', true],
                    ['15 cm; largest unit fraction is 1/9', false],
                    ['10 cm; largest unit fraction is 1/2', false],
                    ['30 cm; largest unit fraction is 1/3', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. In Anjali\'s survey of 45 children (M=10, L=8, T=7, P.E.=11, A=9), find: (a) how many more like P.E. than T, (b) how many like M or T, and (c) check the total.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 11 − 7 = 4; (b) 10 + 7 = 17; (c) 10 + 8 + 7 + 11 + 9 = 45.',
                'options' => [
                    ['(a) 4, (b) 17, (c) 45', true],
                    ['(a) 3, (b) 17, (c) 45', false],
                    ['(a) 4, (b) 18, (c) 45', false],
                    ['(a) 4, (b) 17, (c) 44', false],
                ],
            ],
            [
                'name' => 'Q27. From "Colourful Golas" (page 206): Red = 7, Blue = 4, Orange = 6, Yellow = 9. Find: (a) total Red and Yellow golas, (b) total Blue and Orange golas, and (c) difference between the two totals.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 7 + 9 = 16; (b) 4 + 6 = 10; (c) 16 − 10 = 6.',
                'options' => [
                    ['(a) 16, (b) 10, (c) 6', true],
                    ['(a) 15, (b) 10, (c) 5', false],
                    ['(a) 16, (b) 11, (c) 5', false],
                    ['(a) 13, (b) 13, (c) 0', false],
                ],
            ],
            [
                'name' => 'Q28. From the Bal Mela Pictograph (page 208), find the difference between Sandwiches and Fruit Chaats sold on: (a) Day 1, (b) Day 2, and (c) Day 3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Day 1: 10 − 7 = 3; (b) Day 2: 14 − 10 = 4; (c) Day 3: 12 − 8 = 4.',
                'options' => [
                    ['(a) 3, (b) 4, (c) 4', true],
                    ['(a) 3, (b) 4, (c) 2', false],
                    ['(a) 2, (b) 4, (c) 4', false],
                    ['(a) 4, (b) 4, (c) 3', false],
                ],
            ],
            [
                'name' => 'Q29. Solve these Box Diagram problems (page 223): (a) ? + 150 = 500; (b) 445 + ? = 800; (c) 8 = ? + 6.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 350; (b) 355; (c) 2.',
                'options' => [
                    ['(a) 350, (b) 355, (c) 2', true],
                    ['(a) 650, (b) 355, (c) 14', false],
                    ['(a) 350, (b) 455, (c) 2', false],
                    ['(a) 250, (b) 355, (c) 2', false],
                ],
            ],
            [
                'name' => 'Q30. In "Activity — Chess or Cricket" (page 207), suppose 10 children play only Chess, 12 play only Cricket, 6 play Both, and 4 play Neither. (a) How many play Chess in total? (b) How many play Cricket in total? (c) How many total children are in the survey?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Chess = 10 + 6 = 16; (b) Cricket = 12 + 6 = 18; (c) Total = 10 + 12 + 6 + 4 = 32.',
                'options' => [
                    ['(a) 16, (b) 18, (c) 32', true],
                    ['(a) 10, (b) 12, (c) 32', false],
                    ['(a) 16, (b) 18, (c) 28', false],
                    ['(a) 16, (b) 12, (c) 30', false],
                ],
            ],
            [
                'name' => 'Q31. Explain how to use the 3D nets on pages 211–215: what do the dotted lines and dark lines mean?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Cut along the outer dotted lines and fold along the dark solid lines to form the 3D solid.',
                'options' => [
                    ['Cut along the dotted lines and fold along the dark lines', true],
                    ['Fold along the dotted lines and cut along the dark lines', false],
                    ['Discard the flaps and cut the dark lines', false],
                    ['Only colour the dotted lines', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Complete the full survey analysis (pages 203–205): (a) Why did Anjali ask "Which subject do you like the most?" instead of Rohan\'s question? (b) Write the counts for M, L, T, P.E., A. (c) State the most and least liked subjects.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Anjali\'s question collects one top choice per student. (b) M=10, L=8, T=7, P.E.=11, A=9. (c) Most liked: P.E. (11); Least liked: T (7).',
                'options' => [
                    ['(a) Gives 1 top choice per student; (b) M:10, L:8, T:7, P.E.:11, A:9; (c) Most P.E., Least T', true],
                    ['(a) Gives multiple choices; (b) M:11, L:8, T:7, P.E.:10, A:9; (c) Most M, Least T', false],
                    ['(a) Gives 1 top choice; (b) M:10, L:7, T:8, P.E.:11, A:9; (c) Most P.E., Least L', false],
                    ['(a) Gives 1 top choice; (b) M:9, L:8, T:7, P.E.:12, A:9; (c) Most P.E., Least T', false],
                ],
            ],
            [
                'name' => 'Q33. Analyse the Bal Mela Pictograph (page 208): (a) Fruit Chaats on Days 1, 2, 3 and total; (b) Sandwiches on Days 1, 2, 3 and total; (c) Total items sold each day and the highest sales day.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Fruit Chaats: 7, 10, 8 (Total 25). (b) Sandwiches: 10, 14, 12 (Total 36). (c) Day 1: 17, Day 2: 24 (highest), Day 3: 20.',
                'options' => [
                    ['(a) 7,10,8 (25); (b) 10,14,12 (36); (c) Days: 17, 24, 20; Highest: Day 2', true],
                    ['(a) 7,10,8 (25); (b) 10,14,12 (36); (c) Days: 15, 24, 20; Highest: Day 2', false],
                    ['(a) 8,10,7 (25); (b) 12,14,10 (36); (c) Days: 20, 24, 17; Highest: Day 2', false],
                    ['(a) 7,12,8 (27); (b) 10,14,12 (36); (c) Days: 17, 26, 20; Highest: Day 2', false],
                ],
            ],
            [
                'name' => 'Q34. In "Colourful Golas" (page 206), count boys and girls for each colour: Red (5B, 2G), Blue (3B, 1G), Orange (3B, 3G), Yellow (6B, 3G). Find: (a) total of each colour, (b) total boys vs total girls, and (c) which colour Anjali and Rohan bought and why.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Red: 7, Blue: 4, Orange: 6, Yellow: 9. (b) Boys: 17, Girls: 9 (Total: 26). (c) Yellow, because it was eaten the most (9 times).',
                'options' => [
                    ['(a) 7, 4, 6, 9; (b) 17 boys, 9 girls; (c) Yellow (most eaten: 9)', true],
                    ['(a) 7, 4, 6, 9; (b) 16 boys, 10 girls; (c) Red (7)', false],
                    ['(a) 6, 4, 7, 9; (b) 17 boys, 9 girls; (c) Blue (4)', false],
                    ['(a) 7, 4, 6, 9; (b) 18 boys, 8 girls; (c) Yellow (9)', false],
                ],
            ],
            [
                'name' => 'Q35. Using Arrow Cards (page 217) and Number Tokens (page 221): (a) Form the 4-digit number from Arrow Cards 7000, 400, 20, 9. (b) Form the 4-digit number from 6 tokens of 1000, 3 tokens of 100, 8 tokens of 10, and 5 tokens of 1. (c) Find the sum of both numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 7429; (b) 6385; (c) 7429 + 6385 = 13,814.',
                'options' => [
                    ['(a) 7429, (b) 6385, (c) 13,814', true],
                    ['(a) 7429, (b) 6385, (c) 13,714', false],
                    ['(a) 7249, (b) 6835, (c) 14,084', false],
                    ['(a) 7429, (b) 6358, (c) 13,787', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Box Diagrams): A school has 343 children in Preparatory Stage and 532 in Middle Stage. Meanwhile, Sohan bought 150 kg potatoes to reach 500 kg (page 223). Answer: (i) Total children in both stages? (ii) Initial potatoes in Sohan\'s shop? (iii) Which problem types are these two (Combine / Change / Compare)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 343 + 532 = 875. (ii) 500 − 150 = 350 kg. (iii) First is Combine, second is Change.',
                'options' => [
                    ['(i) 875, (ii) 350 kg, (iii) Combine and Change', true],
                    ['(i) 875, (ii) 650 kg, (iii) Compare and Change', false],
                    ['(i) 865, (ii) 350 kg, (iii) Combine and Compare', false],
                    ['(i) 875, (ii) 350 kg, (iii) Both are Compare', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Bal Mela Sales): In the Bal Mela (page 208), Fruit Chaats sold 7, 10, 8 and Sandwiches sold 10, 14, 12 over Days 1, 2, 3. Answer: (i) Total Fruit Chaats sold? (ii) Total Sandwiches sold? (iii) Difference between Day 2 total sales (24) and Day 1 total sales (17)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 25. (ii) 36. (iii) 24 − 17 = 7 items.',
                'options' => [
                    ['(i) 25, (ii) 36, (iii) 7 items', true],
                    ['(i) 25, (ii) 36, (iii) 4 items', false],
                    ['(i) 24, (ii) 36, (iii) 7 items', false],
                    ['(i) 25, (ii) 34, (iii) 9 items', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Grade 4 Subject Choices): In a class of 45 students (page 204–205), votes are M=10, L=8, T=7, P.E.=11, A=9. Answer: (i) Which subject got the most votes? (ii) Which subject got the fewest votes? (iii) How many students chose either P.E. or Arts?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) P.E. (11). (ii) The World Around Us (7). (iii) 11 + 9 = 20 students.',
                'options' => [
                    ['(i) P.E., (ii) The World Around Us, (iii) 20 students', true],
                    ['(i) Mathematics, (ii) Languages, (iii) 20 students', false],
                    ['(i) P.E., (ii) The World Around Us, (iii) 18 students', false],
                    ['(i) Arts, (ii) The World Around Us, (iii) 21 students', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Data Handling, Board Set-4', $questions);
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
