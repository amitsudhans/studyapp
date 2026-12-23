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

class Class4MathsChapter14DataHandlingBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. In Anjali\'s survey on page 204, which subject had 11 votes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Physical Education (P.E.) had 11 votes.',
                'options' => [
                    ['Physical Education (P.E.)', true],
                    ['Mathematics (M)', false],
                    ['Arts (A)', false],
                    ['Languages (L)', false],
                ],
            ],
            [
                'name' => 'Q2. Which subject had 7 votes in Anjali\'s survey (page 204)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The World Around Us (T) had 7 votes.',
                'options' => [
                    ['The World Around Us (T)', true],
                    ['Languages (L)', false],
                    ['Arts (A)', false],
                    ['Mathematics (M)', false],
                ],
            ],
            [
                'name' => 'Q3. How many more children chose Mathematics (10) than The World Around Us (7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 − 7 = 3 more children.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Q4. In "Colourful Golas" (page 206), how many Orange golas were eaten?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 Orange golas were eaten.',
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['7', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q5. In "Colourful Golas", how many Red golas were eaten?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 Red golas were eaten.',
                'options' => [
                    ['7', true],
                    ['6', false],
                    ['4', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q6. What is the total number of Blue and Yellow golas eaten together (page 206)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 + 9 = 13 golas.',
                'options' => [
                    ['13', true],
                    ['11', false],
                    ['15', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q7. In the Bal Mela Pictograph (page 208), how many Fruit Chaats were sold on Day 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 Fruit Chaats were sold on Day 1.',
                'options' => [
                    ['7', true],
                    ['8', false],
                    ['10', false],
                    ['14', false],
                ],
            ],
            [
                'name' => 'Q8. In the Bal Mela Pictograph, how many Fruit Chaats were sold on Day 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 Fruit Chaats were sold on Day 3.',
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['10', false],
                    ['12', false],
                ],
            ],
            [
                'name' => 'Q9. In the Bal Mela Pictograph, how many Sandwiches were sold on Day 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 Sandwiches were sold on Day 2.',
                'options' => [
                    ['14', true],
                    ['10', false],
                    ['12', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q10. On which day were the FEWEST total items sold at the Bal Mela?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Day 1 = 17, Day 2 = 24, Day 3 = 20. Day 1 had the fewest (17).',
                'options' => [
                    ['Day 1 (17 items)', true],
                    ['Day 2 (24 items)', false],
                    ['Day 3 (20 items)', false],
                    ['Day 1 (20 items)', false],
                ],
            ],
            [
                'name' => 'Q11. What is the grand total of all Fruit Chaats and Sandwiches sold over all 3 days at the Bal Mela?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 + 36 = 61 items (or 17 + 24 + 20 = 61).',
                'options' => [
                    ['61', true],
                    ['51', false],
                    ['60', false],
                    ['65', false],
                ],
            ],
            [
                'name' => 'Q12. In Example 1 on page 223 (343 children in Preparatory Stage + 532 in Middle Stage), which Box Diagram type is it?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 223 labels Example 1 as "Combine".',
                'options' => [
                    ['Combine', true],
                    ['Change', false],
                    ['Compare', false],
                    ['Subtract', false],
                ],
            ],
            [
                'name' => 'Q13. In Example 3 on page 223 (? + 150 = 500), which operation finds the missing initial amount?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 − 150 = 350 (Subtraction).',
                'options' => [
                    ['500 − 150 = 350', true],
                    ['500 + 150 = 650', false],
                    ['500 ÷ 150', false],
                    ['150 − 500', false],
                ],
            ],
            [
                'name' => 'Q14. Which 3D shape nets are shown on page 211?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Triangular Prism and Rectangular Prism / Cuboid.',
                'options' => [
                    ['Triangular Prism and Rectangular Prism / Cuboid', true],
                    ['Square Pyramid and Pentagonal Pyramid', false],
                    ['Triangular Pyramid and Hexagonal Prism', false],
                    ['Sphere and Cylinder', false],
                ],
            ],
            [
                'name' => 'Q15. Which 3D shape nets are shown on page 213?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Triangular Pyramid and Hexagonal Prism.',
                'options' => [
                    ['Triangular Pyramid and Hexagonal Prism', true],
                    ['Square Pyramid and Pentagonal Pyramid', false],
                    ['Triangular Prism and Cuboid', false],
                    ['Cone and Cylinder', false],
                ],
            ],
            [
                'name' => 'Q16. In the Fraction Kit (page 219), how many equal parts is the circle divided into for 1/8?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/8 represents 1 out of 8 equal parts.',
                'options' => [
                    ['8 equal parts', true],
                    ['4 equal parts', false],
                    ['6 equal parts', false],
                    ['9 equal parts', false],
                ],
            ],
            [
                'name' => 'Q17. Which of these is a pictorial representation of data using pictures/icons of items (as on page 208)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A Pictograph.',
                'options' => [
                    ['Pictograph', true],
                    ['Raw list of letters', false],
                    ['Multiplication matrix', false],
                    ['Calendar', false],
                ],
            ],
            [
                'name' => 'Q18. On page 206, how many total girls ate golas across all 4 colours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Red (2) + Blue (1) + Orange (3) + Yellow (3) = 9 girls.',
                'options' => [
                    ['9 girls', true],
                    ['17 girls', false],
                    ['6 girls', false],
                    ['12 girls', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A Pictograph helps us compare data quickly without reading long lists. Reason (R): Pictures or icons in rows show the count of each category visually.',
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
                'name' => 'Q20. Assertion (A): In Example 4 on page 223, Mini is 14 years old. Reason (R): Anu is 8 years old and is 6 years older than Mini, so Mini\'s age is 8 − 6 = 2 years.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Mini is 2 years old, not 14), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. In Anjali\'s survey (page 204), which subject is the most liked and which is the least liked?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Most liked: Physical Education (11); Least liked: The World Around Us (7).',
                'options' => [
                    ['Most liked: Physical Education (11); Least liked: The World Around Us (7)', true],
                    ['Most liked: Mathematics (10); Least liked: Languages (8)', false],
                    ['Most liked: Arts (9); Least liked: The World Around Us (7)', false],
                    ['Most liked: Physical Education (11); Least liked: Arts (9)', false],
                ],
            ],
            [
                'name' => 'Q22. In "Colourful Golas" (page 206), how many children ate: (a) Orange golas and (b) Yellow golas?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Orange: 6; (b) Yellow: 9.',
                'options' => [
                    ['(a) 6, (b) 9', true],
                    ['(a) 7, (b) 9', false],
                    ['(a) 4, (b) 6', false],
                    ['(a) 9, (b) 6', false],
                ],
            ],
            [
                'name' => 'Q23. In the Bal Mela Pictograph (page 208), find the total items sold on: (a) Day 1 and (b) Day 2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Day 1: 7 + 10 = 17; (b) Day 2: 10 + 14 = 24.',
                'options' => [
                    ['(a) 17, (b) 24', true],
                    ['(a) 17, (b) 20', false],
                    ['(a) 20, (b) 24', false],
                    ['(a) 15, (b) 24', false],
                ],
            ],
            [
                'name' => 'Q24. Using Number Tokens (page 221), what number is made by 4 tokens of 1000, 1 token of 100, 6 tokens of 10, and 3 tokens of 1?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4000 + 100 + 60 + 3 = 4163.',
                'options' => [
                    ['4163', true],
                    ['4613', false],
                    ['1463', false],
                    ['4136', false],
                ],
            ],
            [
                'name' => 'Q25. Name the two 2D shapes in the top row of page 209 besides the square.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Oval and quarter circle.',
                'options' => [
                    ['Oval and quarter circle', true],
                    ['Hexagon and pentagon', false],
                    ['Cube and prism', false],
                    ['Diamond and star', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. From the 45 responses on page 204 (M=10, L=8, T=7, P.E.=11, A=9), arrange the subjects from highest to lowest number of votes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'P.E. (11), Mathematics (10), Arts (9), Languages (8), The World Around Us (7).',
                'options' => [
                    ['P.E. (11), Mathematics (10), Arts (9), Languages (8), The World Around Us (7)', true],
                    ['Mathematics (10), P.E. (11), Arts (9), Languages (8), T (7)', false],
                    ['P.E. (11), Arts (9), Mathematics (10), Languages (8), T (7)', false],
                    ['T (7), Languages (8), Arts (9), Mathematics (10), P.E. (11)', false],
                ],
            ],
            [
                'name' => 'Q27. On page 208 (Bal Mela), compare Fruit Chaats and Sandwiches: (a) On which day were the most Sandwiches sold? (b) Which item had the highest sale on Day 2? (c) How many more Sandwiches than Fruit Chaats were sold in all?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Day 2 (14); (b) Sandwiches (14 vs 10); (c) 36 − 25 = 11 more Sandwiches.',
                'options' => [
                    ['(a) Day 2, (b) Sandwiches, (c) 11 more', true],
                    ['(a) Day 3, (b) Sandwiches, (c) 11 more', false],
                    ['(a) Day 2, (b) Fruit Chaats, (c) 9 more', false],
                    ['(a) Day 2, (b) Sandwiches, (c) 14 more', false],
                ],
            ],
            [
                'name' => 'Q28. In "Colourful Golas" (page 206), boys ate 5 Red, 3 Blue, 3 Orange, and 6 Yellow golas. Girls ate 2 Red, 1 Blue, 3 Orange, and 3 Yellow golas. Find: (a) total boys, (b) total girls, and (c) how many more boys than girls ate golas.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 17 boys; (b) 9 girls; (c) 17 − 9 = 8 more boys.',
                'options' => [
                    ['(a) 17 boys, (b) 9 girls, (c) 8 more boys', true],
                    ['(a) 17 boys, (b) 9 girls, (c) 6 more boys', false],
                    ['(a) 16 boys, (b) 10 girls, (c) 6 more boys', false],
                    ['(a) 18 boys, (b) 8 girls, (c) 10 more boys', false],
                ],
            ],
            [
                'name' => 'Q29. Using Box Diagrams (page 223), write the equation and answer for: (a) Combining 343 and 532; (b) Finding how much ₹445 increased to reach ₹800.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 343 + 532 = 875; (b) 800 − 445 = ₹355.',
                'options' => [
                    ['(a) 343 + 532 = 875; (b) 800 − 445 = ₹355', true],
                    ['(a) 532 − 343 = 189; (b) 800 − 445 = ₹355', false],
                    ['(a) 343 + 532 = 875; (b) 800 + 445 = ₹1245', false],
                    ['(a) 343 + 532 = 865; (b) 800 − 445 = ₹365', false],
                ],
            ],
            [
                'name' => 'Q30. Look at the Dienes Blocks on page 209: 1 large cube = 1000, 1 flat = 100, 1 rod = 10, 1 small unit = 1. What number is shown by 1 cube, 4 flats, 10 rods, and 16 unit blocks?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1000 + 400 + 100 + 16 = 1516.',
                'options' => [
                    ['1516', true],
                    ['1416', false],
                    ['1410', false],
                    ['1506', false],
                ],
            ],
            [
                'name' => 'Q31. Why is it important to word a survey question carefully (as shown by Rohan and Anjali on pages 203–204)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Clear wording ensures each person gives the exact type of answer needed (e.g., one favourite subject instead of many), making the collected data accurate and easy to analyse.',
                'options' => [
                    ['Clear wording ensures accurate, unambiguous responses that answer the exact goal', true],
                    ['It makes the list of letters longer', false],
                    ['So students can give 5 different answers each', false],
                    ['Wording does not affect data collection', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Using the 45 responses on page 204, complete the subject table (M=10, L=8, T=7, P.E.=11, A=9) and answer: (a) Which subject has the highest count? (b) Which has the lowest? (c) How many students chose either Mathematics or Arts? (d) Why is the table better than the raw list?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) P.E. (11); (b) T (7); (c) 10 + 9 = 19; (d) The table organises counts cleanly so we can compare them immediately without counting 45 letters.',
                'options' => [
                    ['(a) P.E., (b) T, (c) 19, (d) Table organises counts for instant comparison', true],
                    ['(a) M, (b) T, (c) 17, (d) Raw list is faster to read', false],
                    ['(a) P.E., (b) L, (c) 19, (d) Table removes some students', false],
                    ['(a) P.E., (b) T, (c) 21, (d) Table organises counts for instant comparison', false],
                ],
            ],
            [
                'name' => 'Q33. Complete both tables on page 208 (Bal Mela): (a) Items table (Fruit Chaats, Sandwiches); (b) Day-wise Total Sales table (Day 1, Day 2, Day 3); (c) State which day had the highest total sales and by how much it exceeded Day 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Fruit Chaats: 25, Sandwiches: 36. (b) Day 1: 17, Day 2: 24, Day 3: 20. (c) Day 2 had the highest sales (24), exceeding Day 1 (17) by 7 items.',
                'options' => [
                    ['(a) 25, 36; (b) 17, 24, 20; (c) Day 2 by 7 items', true],
                    ['(a) 25, 36; (b) 17, 24, 20; (c) Day 2 by 4 items', false],
                    ['(a) 24, 36; (b) 17, 22, 20; (c) Day 2 by 5 items', false],
                    ['(a) 25, 34; (b) 15, 24, 20; (c) Day 3 by 5 items', false],
                ],
            ],
            [
                'name' => 'Q34. In "Colourful Golas" (page 206): Red = 7, Blue = 4, Orange = 6, Yellow = 9. Answer: (a) Total golas eaten? (b) Which colour is most eaten and which is least eaten? (c) How many more Yellow golas were eaten than Blue? (d) What is the difference between Red + Orange and Yellow + Blue?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 26; (b) Most: Yellow, Least: Blue; (c) 9 − 4 = 5; (d) Red + Orange = 7 + 6 = 13, Yellow + Blue = 9 + 4 = 13, difference = 0 (equal!).',
                'options' => [
                    ['(a) 26, (b) Most: Yellow, Least: Blue, (c) 5, (d) 0 (both equal 13)', true],
                    ['(a) 26, (b) Most: Red, Least: Blue, (c) 5, (d) 2', false],
                    ['(a) 24, (b) Most: Yellow, Least: Orange, (c) 3, (d) 0', false],
                    ['(a) 26, (b) Most: Yellow, Least: Blue, (c) 4, (d) 1', false],
                ],
            ],
            [
                'name' => 'Q35. Solve and classify these word problems (page 223): (a) Sohan had some potatoes, bought 150 kg more, and now has 500 kg. Find initial potatoes. (b) Anu is 6 years older than Mini and Anu is 8. Find Mini\'s age. (c) 343 children in Preparatory + 532 in Middle. Find total.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 350 kg (Change); (b) 2 years (Compare); (c) 875 children (Combine).',
                'options' => [
                    ['(a) 350 kg (Change), (b) 2 yrs (Compare), (c) 875 (Combine)', true],
                    ['(a) 650 kg (Combine), (b) 14 yrs (Compare), (c) 875 (Change)', false],
                    ['(a) 350 kg (Compare), (b) 2 yrs (Change), (c) 875 (Combine)', false],
                    ['(a) 350 kg (Change), (b) 2 yrs (Combine), (c) 865 (Compare)', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Bal Mela Pictograph): Anjali\'s Fruit Chaat stall sells 7, 10, 8 plates on Days 1, 2, 3. Rohan\'s Sandwich stall sells 10, 14, 12 sandwiches on Days 1, 2, 3 (page 208). Answer: (i) Total items sold on Day 1? (ii) Total items sold on Day 2? (iii) Total items sold across all 3 days?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 7 + 10 = 17. (ii) 10 + 14 = 24. (iii) 17 + 24 + 20 = 61.',
                'options' => [
                    ['(i) 17, (ii) 24, (iii) 61', true],
                    ['(i) 17, (ii) 24, (iii) 51', false],
                    ['(i) 15, (ii) 22, (iii) 57', false],
                    ['(i) 17, (ii) 20, (iii) 61', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Gola Survey): Rohan records boys and girls eating golas: Red (5B, 2G), Blue (3B, 1G), Orange (3B, 3G), Yellow (6B, 3G). Answer: (i) How many boys ate golas in total? (ii) How many girls ate golas in total? (iii) Which colour did boys eat the most?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 5 + 3 + 3 + 6 = 17 boys. (ii) 2 + 1 + 3 + 3 = 9 girls. (iii) Yellow (6 boys).',
                'options' => [
                    ['(i) 17 boys, (ii) 9 girls, (iii) Yellow', true],
                    ['(i) 16 boys, (ii) 10 girls, (iii) Red', false],
                    ['(i) 17 boys, (ii) 9 girls, (iii) Red', false],
                    ['(i) 15 boys, (ii) 9 girls, (iii) Yellow', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (3D Nets & Arrow Cards): In the back pages (211–217), students cut and fold nets and build numbers with Arrow Cards. Answer: (i) Name two prism nets shown on pages 211 and 213. (ii) Name two pyramid nets shown on pages 213 and 215. (iii) What 4-digit number is made by Arrow Cards 5000, 300, 40, and 8?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Triangular Prism, Rectangular Prism/Cuboid, Hexagonal Prism (any two). (ii) Triangular Pyramid, Square Pyramid, Pentagonal Pyramid (any two). (iii) 5348.',
                'options' => [
                    ['(i) Triangular Prism & Cuboid, (ii) Square & Pentagonal Pyramid, (iii) 5348', true],
                    ['(i) Square Pyramid & Cube, (ii) Hexagonal Prism & Cuboid, (iii) 5348', false],
                    ['(i) Triangular Prism & Cuboid, (ii) Square & Pentagonal Pyramid, (iii) 5438', false],
                    ['(i) Circle & Oval, (ii) Triangle & Square, (iii) 5384', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Data Handling, Board Set-3', $questions);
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
