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

class Class4MathsChapter14DataHandlingBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. To find the "most liked subject" in class, whose question is more appropriate: Rohan ("Which subjects do you like?") or Anjali ("Which subject do you like the most?")?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Anjali\'s question asks each student for their single most liked subject, giving clear data for the most liked subject.',
                'options' => [
                    ['Anjali\'s question', true],
                    ['Rohan\'s question', false],
                    ['Neither question', false],
                    ['Both give identical counts', false],
                ],
            ],
            [
                'name' => 'Q2. How many total children\'s responses did Anjali and Rohan record in their grade (page 204)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 204 states: "I have recorded 45 children\'s responses."',
                'options' => [
                    ['45', true],
                    ['35', false],
                    ['40', false],
                    ['50', false],
                ],
            ],
            [
                'name' => 'Q3. From the 45 responses on page 204 (M=10, L=8, T=7, P.E.=11, A=9), how many children like Mathematics (M) the most?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Counting all M entries in the 45 responses gives 10 children.',
                'options' => [
                    ['10', true],
                    ['8', false],
                    ['9', false],
                    ['11', false],
                ],
            ],
            [
                'name' => 'Q4. Which subject is the MOST common favourite subject among the 45 children (page 205)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Physical Education (P.E.) has 11 children, which is the highest count.',
                'options' => [
                    ['Physical Education (P.E.)', true],
                    ['Mathematics (M)', false],
                    ['Arts (A)', false],
                    ['The World Around Us (T)', false],
                ],
            ],
            [
                'name' => 'Q5. Which subject is the LEAST common favourite subject among the 45 children?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The World Around Us (T) has 7 children, which is the lowest count.',
                'options' => [
                    ['The World Around Us (T)', true],
                    ['Languages (L)', false],
                    ['Arts (A)', false],
                    ['Mathematics (M)', false],
                ],
            ],
            [
                'name' => 'Q6. In "Colourful Golas" (page 206), how many red, blue, orange, and yellow golas were eaten respectively?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Red = 7, Blue = 4, Orange = 6, Yellow = 9.',
                'options' => [
                    ['7, 4, 6, 9', true],
                    ['6, 4, 7, 9', false],
                    ['7, 5, 6, 8', false],
                    ['9, 6, 4, 7', false],
                ],
            ],
            [
                'name' => 'Q7. Which colour ice gola did the children eat the MOST (page 206)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Yellow golas were eaten by 9 children, the highest among all four colours.',
                'options' => [
                    ['Yellow', true],
                    ['Red', false],
                    ['Orange', false],
                    ['Blue', false],
                ],
            ],
            [
                'name' => 'Q8. Which colour ice gola did the children eat the LEAST?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Blue golas were eaten by only 4 children, the least.',
                'options' => [
                    ['Blue', true],
                    ['Red', false],
                    ['Orange', false],
                    ['Yellow', false],
                ],
            ],
            [
                'name' => 'Q9. Which colour gola would Anjali and Rohan have bought (since they wanted the one most eaten by others)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Yellow (eaten by 9 children).',
                'options' => [
                    ['Yellow', true],
                    ['Blue', false],
                    ['Red', false],
                    ['Orange', false],
                ],
            ],
            [
                'name' => 'Q10. In the Bal Mela Pictograph (page 208), how many Fruit Chaats did Anjali record on Day 1, Day 2, and Day 3 respectively?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Day 1 = 7, Day 2 = 10, Day 3 = 8.',
                'options' => [
                    ['7, 10, 8', true],
                    ['8, 10, 7', false],
                    ['7, 12, 8', false],
                    ['10, 14, 12', false],
                ],
            ],
            [
                'name' => 'Q11. How many total Fruit Chaats were sold across all three days in the Bal Mela?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 + 10 + 8 = 25 Fruit Chaats.',
                'options' => [
                    ['25', true],
                    ['24', false],
                    ['36', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q12. In the Bal Mela Pictograph (page 208), how many total Sandwiches were sold across all three days?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Day 1 (10) + Day 2 (14) + Day 3 (12) = 36 Sandwiches.',
                'options' => [
                    ['36', true],
                    ['25', false],
                    ['34', false],
                    ['32', false],
                ],
            ],
            [
                'name' => 'Q13. On which day were the most sandwiches sold at the Bal Mela?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Day 2 had 14 sandwiches, which is more than Day 1 (10) and Day 3 (12).',
                'options' => [
                    ['Day 2', true],
                    ['Day 1', false],
                    ['Day 3', false],
                    ['All days had equal sales', false],
                ],
            ],
            [
                'name' => 'Q14. Which day had the highest total sales (Fruit Chaats + Sandwiches) at the Bal Mela?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Day 1 = 17, Day 2 = 24, Day 3 = 20. Day 2 had the highest total sales (24).',
                'options' => [
                    ['Day 2 (24 items)', true],
                    ['Day 1 (17 items)', false],
                    ['Day 3 (20 items)', false],
                    ['Day 1 (24 items)', false],
                ],
            ],
            [
                'name' => 'Q15. In the "Chess or Cricket" table (page 207), what are the four categories of students?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Chess but not Cricket, Cricket but not Chess, Both, and Neither.',
                'options' => [
                    ['Chess but not Cricket, Cricket but not Chess, Both, Neither', true],
                    ['Only Chess and Only Cricket', false],
                    ['Boys and Girls only', false],
                    ['Morning and Evening', false],
                ],
            ],
            [
                'name' => 'Q16. In the Box Diagrams note (page 223), what are the three types of addition and subtraction word problems?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Combine, compare, and change.',
                'options' => [
                    ['Combine, compare, and change', true],
                    ['Multiply, divide, and measure', false],
                    ['Weigh, pour, and fold', false],
                    ['Square, triangle, and circle', false],
                ],
            ],
            [
                'name' => 'Q17. Using Example 1 on page 223 (343 children in Preparatory Stage and 532 in Middle Stage), how many total children are in these two stages?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '343 + 532 = 875 children.',
                'options' => [
                    ['875', true],
                    ['865', false],
                    ['775', false],
                    ['189', false],
                ],
            ],
            [
                'name' => 'Q18. Using Example 3 on page 223, Sohan bought 150 kg more potatoes and now has 500 kg. How many kg of potatoes did he have initially?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 − 150 = 350 kg.',
                'options' => [
                    ['350 kg', true],
                    ['650 kg', false],
                    ['450 kg', false],
                    ['250 kg', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Displaying survey data in an organised table (Way 2 on page 205) is easier to understand than a raw list of letters (Way 1). Reason (R): A table groups and totals each category clearly so we can compare counts immediately.',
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
                'name' => 'Q20. Assertion (A): On Day 2 of the Bal Mela, Fruit Chaats had higher sales than Sandwiches. Reason (R): On Day 2, 10 Fruit Chaats and 14 Sandwiches were sold.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Sandwiches had higher sales: 14 vs 10), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. In Anjali\'s survey of 45 children (page 204), how many children like: (a) Mathematics (M) and (b) Physical Education (P.E.) the most?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Mathematics: 10; (b) Physical Education: 11.',
                'options' => [
                    ['(a) 10, (b) 11', true],
                    ['(a) 9, (b) 10', false],
                    ['(a) 8, (b) 11', false],
                    ['(a) 11, (b) 10', false],
                ],
            ],
            [
                'name' => 'Q22. In "Colourful Golas" (page 206), how many total golas were eaten by all children, and which colour was eaten the most?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Total = 7 + 4 + 6 + 9 = 26 golas; Yellow was eaten the most (9).',
                'options' => [
                    ['26 golas; Yellow (9)', true],
                    ['24 golas; Red (7)', false],
                    ['26 golas; Blue (4)', false],
                    ['28 golas; Yellow (9)', false],
                ],
            ],
            [
                'name' => 'Q23. From the Bal Mela Pictograph (page 208), find the total number of: (a) Fruit Chaats sold and (b) Sandwiches sold.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Fruit Chaats = 25; (b) Sandwiches = 36.',
                'options' => [
                    ['(a) 25, (b) 36', true],
                    ['(a) 24, (b) 36', false],
                    ['(a) 25, (b) 34', false],
                    ['(a) 36, (b) 25', false],
                ],
            ],
            [
                'name' => 'Q24. Using Example 2 on page 223, I had ₹445 in my piggy bank and after three months ended up with ₹800. How much did the amount increase?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '800 − 445 = ₹355.',
                'options' => [
                    ['₹355', true],
                    ['₹365', false],
                    ['₹445', false],
                    ['₹1245', false],
                ],
            ],
            [
                'name' => 'Q25. Using Example 4 on page 223, Anu is 6 years older than her sister Mini, and Anu is 8 years old now. How old is Mini?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8 − 6 = 2 years old.',
                'options' => [
                    ['2 years old', true],
                    ['14 years old', false],
                    ['6 years old', false],
                    ['4 years old', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Complete the table for the 45 children\'s favourite subjects (page 205): (a) Languages (L), (b) The World Around Us (T), and (c) Arts (A).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Languages: 8; (b) The World Around Us: 7; (c) Arts: 9.',
                'options' => [
                    ['(a) 8, (b) 7, (c) 9', true],
                    ['(a) 9, (b) 7, (c) 8', false],
                    ['(a) 8, (b) 8, (c) 9', false],
                    ['(a) 10, (b) 7, (c) 9', false],
                ],
            ],
            [
                'name' => 'Q27. Why is Anjali\'s question ("Which subject do you like the most?") better than Rohan\'s question ("Which subjects do you like?") for finding the class\'s most liked subject?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Rohan\'s question allows each child to name 2, 3, or 4 subjects, which mixes multiple choices together. Anjali\'s question gets exactly one top choice per child, so the total responses equal the 45 children in the class.',
                'options' => [
                    ['Anjali gets 1 top choice per child (45 total), whereas Rohan gets multiple subjects per child', true],
                    ['Rohan\'s question is better because it gives more answers', false],
                    ['Anjali\'s question ignores Mathematics', false],
                    ['Both questions give the exact same table', false],
                ],
            ],
            [
                'name' => 'Q28. Look at Rohan\'s "Colourful Golas" chart on page 206 (showing boys and girls). (a) Which colour golas did boys eat the most? (b) Which colour(s) did girls eat the most? (c) How many boys ate red golas?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Boys ate Yellow the most (6 boys). (b) Girls ate Orange (3) and Yellow (3) the most. (c) 5 boys ate red golas.',
                'options' => [
                    ['(a) Yellow, (b) Orange and Yellow, (c) 5 boys', true],
                    ['(a) Red, (b) Blue, (c) 7 boys', false],
                    ['(a) Blue, (b) Red, (c) 2 boys', false],
                    ['(a) Orange, (b) Red, (c) 4 boys', false],
                ],
            ],
            [
                'name' => 'Q29. Complete the Bal Mela Day-wise Total Sales table (page 208): (a) Day 1 total, (b) Day 2 total, and (c) Day 3 total.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Day 1: 7 + 10 = 17; Day 2: 10 + 14 = 24; Day 3: 8 + 12 = 20.',
                'options' => [
                    ['(a) 17, (b) 24, (c) 20', true],
                    ['(a) 15, (b) 24, (c) 20', false],
                    ['(a) 17, (b) 22, (c) 18', false],
                    ['(a) 18, (b) 24, (c) 21', false],
                ],
            ],
            [
                'name' => 'Q30. Solve these Box Diagram problems (page 223): (a) 343 + 532 = ? (Combine); (b) 445 + ? = 800 (Change); (c) ? + 150 = 500 (Change).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 875; (b) 800 − 445 = 355; (c) 500 − 150 = 350.',
                'options' => [
                    ['(a) 875, (b) 355, (c) 350', true],
                    ['(a) 875, (b) 455, (c) 350', false],
                    ['(a) 865, (b) 355, (c) 650', false],
                    ['(a) 875, (b) 355, (c) 250', false],
                ],
            ],
            [
                'name' => 'Q31. Compare Anjali\'s pictograph and Rohan\'s stick-figure chart on page 206. Which representation is better for finding: (a) total golas of each colour quickly, and (b) whether boys or girls ate more of a colour?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Anjali\'s gola pictograph clearly shows the total of each colour; (b) Rohan\'s stick-figure chart separates boys and girls.',
                'options' => [
                    ['(a) Anjali\'s pictograph for totals; (b) Rohan\'s chart for boys vs girls', true],
                    ['(a) Rohan\'s chart for totals; (b) Anjali\'s pictograph for boys vs girls', false],
                    ['Neither chart shows totals', false],
                    ['Both charts show only girls', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Organise the 45 children\'s responses from page 204 into a frequency table for all 5 subjects (M, L, T, P.E., A) and verify that the total equals 45. State the most and least liked subjects.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'M = 10, L = 8, T = 7, P.E. = 11, A = 9. Total = 10 + 8 + 7 + 11 + 9 = 45. Most liked: P.E. (11); Least liked: T (7).',
                'options' => [
                    ['M:10, L:8, T:7, P.E.:11, A:9 (Total 45); Most: P.E., Least: T', true],
                    ['M:11, L:8, T:7, P.E.:10, A:9 (Total 45); Most: M, Least: T', false],
                    ['M:10, L:7, T:8, P.E.:11, A:9 (Total 45); Most: P.E., Least: L', false],
                    ['M:9, L:8, T:7, P.E.:12, A:9 (Total 45); Most: P.E., Least: T', false],
                ],
            ],
            [
                'name' => 'Q33. Analyse the Bal Mela Pictograph (page 208) completely: (a) List Fruit Chaats on Day 1, 2, 3 and their total. (b) List Sandwiches on Day 1, 2, 3 and their total. (c) Find the combined grand total of both items across all 3 days.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Fruit Chaats: 7, 10, 8 (Total = 25). (b) Sandwiches: 10, 14, 12 (Total = 36). (c) Grand total = 25 + 36 = 61 items.',
                'options' => [
                    ['(a) 7, 10, 8 (25); (b) 10, 14, 12 (36); (c) Grand total = 61', true],
                    ['(a) 7, 10, 8 (25); (b) 10, 14, 12 (36); (c) Grand total = 51', false],
                    ['(a) 8, 10, 7 (25); (b) 12, 14, 10 (36); (c) Grand total = 60', false],
                    ['(a) 7, 12, 8 (27); (b) 10, 14, 12 (36); (c) Grand total = 63', false],
                ],
            ],
            [
                'name' => 'Q34. In "Colourful Golas" (page 206), count the exact number of golas for each colour (Red, Blue, Orange, Yellow). Find: (a) total golas eaten, (b) how many more Yellow golas were eaten than Blue golas, and (c) how many total Red and Orange golas were eaten together.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Red = 7, Blue = 4, Orange = 6, Yellow = 9. (a) Total = 26; (b) 9 − 4 = 5 more Yellow than Blue; (c) 7 + 6 = 13.',
                'options' => [
                    ['Red: 7, Blue: 4, Orange: 6, Yellow: 9; (a) 26, (b) 5, (c) 13', true],
                    ['Red: 7, Blue: 4, Orange: 6, Yellow: 9; (a) 26, (b) 4, (c) 11', false],
                    ['Red: 6, Blue: 4, Orange: 7, Yellow: 9; (a) 26, (b) 5, (c) 13', false],
                    ['Red: 7, Blue: 5, Orange: 6, Yellow: 8; (a) 26, (b) 3, (c) 13', false],
                ],
            ],
            [
                'name' => 'Q35. Solve all four Box Diagram examples from page 223: (a) 343 + 532, (b) 800 − 445, (c) 500 − 150, and (d) 8 − 6. Also name the problem type (Combine, Change, or Compare) for each.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 875 (Combine); (b) 355 (Change); (c) 350 (Change); (d) 2 (Compare).',
                'options' => [
                    ['(a) 875 Combine, (b) 355 Change, (c) 350 Change, (d) 2 Compare', true],
                    ['(a) 875 Compare, (b) 355 Combine, (c) 350 Change, (d) 2 Change', false],
                    ['(a) 865 Combine, (b) 355 Change, (c) 450 Change, (d) 2 Compare', false],
                    ['(a) 875 Change, (b) 445 Change, (c) 350 Compare, (d) 14 Combine', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Class Subject Survey): A class of 45 students votes for their single favourite subject: M = 10, L = 8, T = 7, P.E. = 11, A = 9. Answer: (i) Which two subjects have a combined total of 21 students? (ii) How many more students like P.E. than T? (iii) How many students did NOT choose M?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) M (10) + P.E. (11) = 21. (ii) 11 − 7 = 4 more. (iii) 45 − 10 = 35 students.',
                'options' => [
                    ['(i) M and P.E., (ii) 4 more, (iii) 35 students', true],
                    ['(i) L and A, (ii) 4 more, (iii) 35 students', false],
                    ['(i) M and P.E., (ii) 3 more, (iii) 34 students', false],
                    ['(i) T and P.E., (ii) 4 more, (iii) 35 students', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Bal Mela Food Stalls): Over 3 days, Anjali\'s Fruit Chaat stall sells 7, 10, and 8 plates, while Rohan\'s Sandwich stall sells 10, 14, and 12 sandwiches. Answer: (i) On which day did both stalls sell the most? (ii) How many more sandwiches were sold than fruit chaats in total? (iii) What was the total sale on Day 3?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Day 2 (10 chaats, 14 sandwiches). (ii) 36 − 25 = 11 more sandwiches. (iii) 8 + 12 = 20 items.',
                'options' => [
                    ['(i) Day 2, (ii) 11 more sandwiches, (iii) 20 items', true],
                    ['(i) Day 3, (ii) 11 more sandwiches, (iii) 20 items', false],
                    ['(i) Day 2, (ii) 9 more sandwiches, (iii) 17 items', false],
                    ['(i) Day 2, (ii) 11 more sandwiches, (iii) 24 items', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (School Kit & Manipulatives): At the end of the textbook (pages 209–221), students find nets of 3D shapes, a Fraction Kit, a Cm Scale (0 to 15 cm), and Number Tokens (1000, 100, 10, 1). Answer: (i) How long is the Cm Scale on page 219? (ii) Which unit fractions are shown in the Fraction Kit from 1/2 to 1/9? (iii) What is the value of 3 tokens of 1000, 4 tokens of 100, 2 tokens of 10, and 5 tokens of 1?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 15 cm. (ii) 1/2, 1/3, 1/4, 1/5, 1/6, 1/7, 1/8, 1/9 (8 unit fractions). (iii) 3000 + 400 + 20 + 5 = 3425.',
                'options' => [
                    ['(i) 15 cm, (ii) 1/2 to 1/9 (8 fractions), (iii) 3425', true],
                    ['(i) 10 cm, (ii) 1/2 to 1/5, (iii) 3425', false],
                    ['(i) 15 cm, (ii) 1/2 to 1/9, (iii) 3245', false],
                    ['(i) 30 cm, (ii) 1/2 to 1/9, (iii) 3452', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Data Handling, Board Set-1', $questions);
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
