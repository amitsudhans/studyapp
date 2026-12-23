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

class Class4MathsChapter14DataHandlingBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. In Anjali\'s survey on page 204, how many total children are in her grade?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 children.',
                'options' => [
                    ['45', true],
                    ['40', false],
                    ['35', false],
                    ['50', false],
                ],
            ],
            [
                'name' => 'Q2. Which letter code stands for "Arts" on page 204?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A stands for Arts.',
                'options' => [
                    ['A', true],
                    ['M', false],
                    ['L', false],
                    ['T', false],
                ],
            ],
            [
                'name' => 'Q3. How many children like Physical Education (11) or Mathematics (10) the most?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '11 + 10 = 21 children.',
                'options' => [
                    ['21', true],
                    ['19', false],
                    ['20', false],
                    ['22', false],
                ],
            ],
            [
                'name' => 'Q4. In "Colourful Golas" (page 206), how many Blue golas were eaten?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 Blue golas were eaten.',
                'options' => [
                    ['4', true],
                    ['6', false],
                    ['7', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q5. In "Colourful Golas", how many Yellow golas were eaten?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 Yellow golas were eaten.',
                'options' => [
                    ['9', true],
                    ['7', false],
                    ['6', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q6. In "Colourful Golas", which two colours together equal 13 golas?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Red (7) + Orange (6) = 13, and Yellow (9) + Blue (4) = 13.',
                'options' => [
                    ['Red + Orange (and Yellow + Blue)', true],
                    ['Red + Blue', false],
                    ['Orange + Blue', false],
                    ['Red + Yellow', false],
                ],
            ],
            [
                'name' => 'Q7. In the Bal Mela Pictograph (page 208), how many Fruit Chaats were sold on Day 1, Day 2, and Day 3 in total?',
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
                'name' => 'Q8. In the Bal Mela Pictograph, how many Sandwiches were sold on Day 1, Day 2, and Day 3 in total?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 + 14 + 12 = 36 Sandwiches.',
                'options' => [
                    ['36', true],
                    ['25', false],
                    ['34', false],
                    ['32', false],
                ],
            ],
            [
                'name' => 'Q9. On Day 2 of the Bal Mela, which item had the higher sale?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sandwiches sold 14 vs 10 Fruit Chaats.',
                'options' => [
                    ['Sandwiches (14)', true],
                    ['Fruit Chaats (10)', false],
                    ['Both sold equally', false],
                    ['None were sold', false],
                ],
            ],
            [
                'name' => 'Q10. What was the total number of items sold on Day 2 at the Bal Mela?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 + 14 = 24 items.',
                'options' => [
                    ['24', true],
                    ['17', false],
                    ['20', false],
                    ['25', false],
                ],
            ],
            [
                'name' => 'Q11. What is the difference between the highest daily sales (Day 2: 24) and the lowest daily sales (Day 1: 17) at the Bal Mela?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 − 17 = 7 items.',
                'options' => [
                    ['7', true],
                    ['4', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q12. In Example 1 on page 223, 343 children + 532 children = ?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '343 + 532 = 875 children.',
                'options' => [
                    ['875', true],
                    ['865', false],
                    ['775', false],
                    ['885', false],
                ],
            ],
            [
                'name' => 'Q13. In Example 2 on page 223, 445 + ? = 800. What is the missing number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '800 − 445 = 355.',
                'options' => [
                    ['355', true],
                    ['365', false],
                    ['455', false],
                    ['445', false],
                ],
            ],
            [
                'name' => 'Q14. In Example 3 on page 223, ? + 150 = 500. What is the missing number?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '500 − 150 = 350.',
                'options' => [
                    ['350', true],
                    ['650', false],
                    ['450', false],
                    ['250', false],
                ],
            ],
            [
                'name' => 'Q15. On page 219, which unit fraction is LARGER: 1/3 or 1/6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/3 is larger than 1/6 (dividing a whole into 3 parts gives bigger parts than dividing into 6 parts).',
                'options' => [
                    ['1/3', true],
                    ['1/6', false],
                    ['Both are equal', false],
                    ['Cannot be compared', false],
                ],
            ],
            [
                'name' => 'Q16. On page 221, what is the value of 1 green Number Token?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Green tokens are marked 1000.',
                'options' => [
                    ['1000', true],
                    ['100', false],
                    ['10', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Q17. On page 215, how many triangular faces does a Square Pyramid net have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square pyramid has 1 square base and 4 triangular faces.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q18. On page 215, how many triangular faces does a Pentagonal Pyramid net have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A pentagonal pyramid has 1 pentagon base and 5 triangular faces.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In the Bal Mela, Day 2 had the highest total sales. Reason (R): Day 2 had 24 items sold, which is greater than Day 1 (17) and Day 3 (20).',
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
                'name' => 'Q20. Assertion (A): In Anjali\'s survey of 45 students, Mathematics got the most votes. Reason (R): Physical Education got 11 votes while Mathematics got 10 votes.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Physical Education got the most votes with 11), while R is true.',
                'options' => [
                    ['A is false, but R is true', true],
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                ],
            ],

            // Section B: Very Short Answer (Q21–Q25)
            [
                'name' => 'Q21. In Anjali\'s survey (page 204), how many children chose: (a) Mathematics (M) and (b) The World Around Us (T)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 10; (b) 7.',
                'options' => [
                    ['(a) 10, (b) 7', true],
                    ['(a) 11, (b) 7', false],
                    ['(a) 10, (b) 8', false],
                    ['(a) 9, (b) 7', false],
                ],
            ],
            [
                'name' => 'Q22. In "Colourful Golas" (page 206), how many children ate: (a) Red + Blue golas and (b) Orange + Yellow golas?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 7 + 4 = 11; (b) 6 + 9 = 15.',
                'options' => [
                    ['(a) 11, (b) 15', true],
                    ['(a) 10, (b) 15', false],
                    ['(a) 11, (b) 13', false],
                    ['(a) 13, (b) 13', false],
                ],
            ],
            [
                'name' => 'Q23. In the Bal Mela Pictograph (page 208), how many items were sold on Day 3, and how many were Sandwiches?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '20 total items (8 Fruit Chaats + 12 Sandwiches); 12 were Sandwiches.',
                'options' => [
                    ['20 total items; 12 Sandwiches', true],
                    ['24 total items; 14 Sandwiches', false],
                    ['17 total items; 10 Sandwiches', false],
                    ['20 total items; 8 Sandwiches', false],
                ],
            ],
            [
                'name' => 'Q24. Solve using Box Diagrams (page 223): (a) 800 − 445 and (b) 500 − 150.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) 355; (b) 350.',
                'options' => [
                    ['(a) 355, (b) 350', true],
                    ['(a) 365, (b) 350', false],
                    ['(a) 355, (b) 250', false],
                    ['(a) 455, (b) 350', false],
                ],
            ],
            [
                'name' => 'Q25. What are the values of the four colours of Number Tokens on page 221?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Green = 1000, Orange = 100, Blue = 10, Pink = 1.',
                'options' => [
                    ['1000, 100, 10, and 1', true],
                    ['500, 100, 50, and 10', false],
                    ['100, 50, 20, and 5', false],
                    ['1000, 500, 100, and 10', false],
                ],
            ],

            // Section C: Short Answer (Q26–Q31)
            [
                'name' => 'Q26. Explain why Anjali\'s question on page 204 is better than Rohan\'s question on page 203 for finding the most liked subject.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Anjali asks for each student\'s single most liked subject (45 responses for 45 students), whereas Rohan asks which subjects they like, allowing multiple answers per student.',
                'options' => [
                    ['Anjali gets 1 favourite subject per student (45 responses), while Rohan gets multiple', true],
                    ['Rohan gets 45 responses and Anjali gets 90', false],
                    ['Anjali\'s question is longer', false],
                    ['Both questions give the same data', false],
                ],
            ],
            [
                'name' => 'Q27. From "Colourful Golas" (page 206): Red = 7, Blue = 4, Orange = 6, Yellow = 9. Find: (a) total golas eaten, (b) colour eaten the most, and (c) colour eaten the least.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 26; (b) Yellow (9); (c) Blue (4).',
                'options' => [
                    ['(a) 26, (b) Yellow (9), (c) Blue (4)', true],
                    ['(a) 24, (b) Yellow (9), (c) Blue (4)', false],
                    ['(a) 26, (b) Red (7), (c) Orange (6)', false],
                    ['(a) 26, (b) Yellow (9), (c) Orange (6)', false],
                ],
            ],
            [
                'name' => 'Q28. From the Bal Mela Pictograph (page 208), find: (a) total Fruit Chaats, (b) total Sandwiches, and (c) grand total items sold.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 25; (b) 36; (c) 61.',
                'options' => [
                    ['(a) 25, (b) 36, (c) 61', true],
                    ['(a) 25, (b) 36, (c) 51', false],
                    ['(a) 24, (b) 36, (c) 60', false],
                    ['(a) 25, (b) 34, (c) 59', false],
                ],
            ],
            [
                'name' => 'Q29. In Anjali\'s survey (M=10, L=8, T=7, P.E.=11, A=9), find: (a) total students, (b) difference between P.E. and T, and (c) sum of L and A.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 45; (b) 11 − 7 = 4; (c) 8 + 9 = 17.',
                'options' => [
                    ['(a) 45, (b) 4, (c) 17', true],
                    ['(a) 45, (b) 3, (c) 17', false],
                    ['(a) 45, (b) 4, (c) 18', false],
                    ['(a) 44, (b) 4, (c) 17', false],
                ],
            ],
            [
                'name' => 'Q30. Solve these Box Diagram problems (page 223): (a) 343 + 532, (b) 800 − 445, and (c) 8 − 6.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 875; (b) 355; (c) 2.',
                'options' => [
                    ['(a) 875, (b) 355, (c) 2', true],
                    ['(a) 865, (b) 355, (c) 2', false],
                    ['(a) 875, (b) 455, (c) 14', false],
                    ['(a) 875, (b) 365, (c) 2', false],
                ],
            ],
            [
                'name' => 'Q31. Using Arrow Cards (page 217), what 4-digit number is formed by 8000, 500, 60, and 4? Also write it in words.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '8564 (Eight thousand five hundred sixty-four).',
                'options' => [
                    ['8564 (Eight thousand five hundred sixty-four)', true],
                    ['8654 (Eight thousand six hundred fifty-four)', false],
                    ['5864 (Five thousand eight hundred sixty-four)', false],
                    ['8546 (Eight thousand five hundred forty-six)', false],
                ],
            ],

            // Section D: Long Answer (Q32–Q35)
            [
                'name' => 'Q32. Organise the 45 class responses (page 204) into a frequency table for M, L, T, P.E., and A. Answer: (a) Most liked subject? (b) Least liked subject? (c) How many more students like P.E. than Languages? (d) Why is Way 2 better than Way 1?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'M=10, L=8, T=7, P.E.=11, A=9. (a) P.E.; (b) T; (c) 11 − 8 = 3; (d) Way 2 (table) groups and totals responses for quick reading.',
                'options' => [
                    ['M:10, L:8, T:7, P.E.:11, A:9; (a) P.E., (b) T, (c) 3, (d) Table groups counts cleanly', true],
                    ['M:10, L:8, T:7, P.E.:11, A:9; (a) M, (b) T, (c) 2, (d) Raw list is faster', false],
                    ['M:11, L:8, T:7, P.E.:10, A:9; (a) M, (b) T, (c) 3, (d) Table groups counts cleanly', false],
                    ['M:10, L:8, T:7, P.E.:11, A:9; (a) P.E., (b) L, (c) 4, (d) Table groups counts cleanly', false],
                ],
            ],
            [
                'name' => 'Q33. From the Bal Mela Pictograph (page 208): (a) Find Day 1, Day 2, Day 3 totals. (b) Find which day had the highest total sales and which had the lowest. (c) Find how many more Sandwiches were sold than Fruit Chaats over all 3 days.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Day 1: 17, Day 2: 24, Day 3: 20. (b) Highest: Day 2 (24); Lowest: Day 1 (17). (c) 36 − 25 = 11 more Sandwiches.',
                'options' => [
                    ['(a) 17, 24, 20; (b) Highest Day 2, Lowest Day 1; (c) 11 more Sandwiches', true],
                    ['(a) 17, 24, 20; (b) Highest Day 3, Lowest Day 1; (c) 9 more Sandwiches', false],
                    ['(a) 15, 24, 20; (b) Highest Day 2, Lowest Day 1; (c) 11 more Sandwiches', false],
                    ['(a) 17, 22, 20; (b) Highest Day 2, Lowest Day 3; (c) 14 more Sandwiches', false],
                ],
            ],
            [
                'name' => 'Q34. In "Colourful Golas" (page 206): Red (5B, 2G), Blue (3B, 1G), Orange (3B, 3G), Yellow (6B, 3G). Answer: (a) Total of each colour? (b) Total boys and total girls? (c) Which colour did boys eat the most, and which did girls eat the most?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Red 7, Blue 4, Orange 6, Yellow 9. (b) 17 boys, 9 girls. (c) Boys: Yellow (6); Girls: Orange & Yellow (3 each).',
                'options' => [
                    ['(a) 7, 4, 6, 9; (b) 17B, 9G; (c) Boys: Yellow; Girls: Orange & Yellow', true],
                    ['(a) 7, 4, 6, 9; (b) 16B, 10G; (c) Boys: Red; Girls: Blue', false],
                    ['(a) 6, 4, 7, 9; (b) 17B, 9G; (c) Boys: Yellow; Girls: Red', false],
                    ['(a) 7, 4, 6, 9; (b) 17B, 9G; (c) Boys: Blue; Girls: Orange', false],
                ],
            ],
            [
                'name' => 'Q35. Solve all four Box Diagram problems (page 223): (a) 343 + 532 (Combine), (b) 800 − 445 (Change), (c) 500 − 150 (Change), (d) 8 − 6 (Compare).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 875, (b) 355, (c) 350, (d) 2.',
                'options' => [
                    ['(a) 875, (b) 355, (c) 350, (d) 2', true],
                    ['(a) 865, (b) 355, (c) 350, (d) 2', false],
                    ['(a) 875, (b) 365, (c) 650, (d) 14', false],
                    ['(a) 875, (b) 455, (c) 250, (d) 2', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Bal Mela Sales): On Day 1, 7 Fruit Chaats and 10 Sandwiches were sold. On Day 2, 10 Fruit Chaats and 14 Sandwiches were sold. On Day 3, 8 Fruit Chaats and 12 Sandwiches were sold. Answer: (i) Grand total items sold? (ii) How many more Sandwiches than Fruit Chaats were sold overall? (iii) Which day had 20 total items sold?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 25 + 36 = 61 items. (ii) 36 − 25 = 11 more Sandwiches. (iii) Day 3 (8 + 12 = 20).',
                'options' => [
                    ['(i) 61 items, (ii) 11 more Sandwiches, (iii) Day 3', true],
                    ['(i) 51 items, (ii) 11 more Sandwiches, (iii) Day 3', false],
                    ['(i) 61 items, (ii) 9 more Sandwiches, (iii) Day 1', false],
                    ['(i) 61 items, (ii) 11 more Sandwiches, (iii) Day 2', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Gola Survey): At Raju\'s Ice Gola stall (page 206), children ate 7 Red, 4 Blue, 6 Orange, and 9 Yellow golas. Answer: (i) Total golas eaten? (ii) Which colour was eaten the most? (iii) How many fewer Blue golas were eaten than Yellow golas?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 26 golas. (ii) Yellow. (iii) 9 − 4 = 5 fewer Blue golas.',
                'options' => [
                    ['(i) 26 golas, (ii) Yellow, (iii) 5 fewer', true],
                    ['(i) 24 golas, (ii) Yellow, (iii) 5 fewer', false],
                    ['(i) 26 golas, (ii) Red, (iii) 3 fewer', false],
                    ['(i) 26 golas, (ii) Yellow, (iii) 4 fewer', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Subject Survey): 45 children in Grade 4 voted for their favourite subject: M=10, L=8, T=7, P.E.=11, A=9. Answer: (i) Total votes for M, L, and T together? (ii) Total votes for P.E. and A together? (iii) Which representation (raw list vs table) makes checking this faster?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 10 + 8 + 7 = 25. (ii) 11 + 9 = 20. (iii) Table (Way 2).',
                'options' => [
                    ['(i) 25, (ii) 20, (iii) Table (Way 2)', true],
                    ['(i) 24, (ii) 21, (iii) Raw list (Way 1)', false],
                    ['(i) 25, (ii) 20, (iii) Raw list (Way 1)', false],
                    ['(i) 26, (ii) 19, (iii) Table (Way 2)', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Data Handling, Board Set-5', $questions);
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
