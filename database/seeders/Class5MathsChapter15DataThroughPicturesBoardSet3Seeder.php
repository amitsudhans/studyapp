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

class Class5MathsChapter15DataThroughPicturesBoardSet3Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 15: Data Through Pictures', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1-Q18) & Assertion-Reason (Q19-Q20)
            [
                'name' => 'Q1. In the TV-watching survey (pp. 179–180), how many children watch TV for 2 hours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 children watch TV for 2 hours.',
                'options' => [
                    ['3', true],
                    ['7', false],
                    ['9', false],
                    ['13', false],
                ],
            ],
            [
                'name' => 'Q2. How many children watch TV for more than half an hour out of 35 friends (p. 180)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '35 − 9 = 26 children.',
                'options' => [
                    ['26', true],
                    ['29', false],
                    ['22', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q3. In Joseph Uncle’s shop pictograph (p. 181), 1 icon = 5 items. Which item has 9 icons (45 items)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Board games (9 icons = 45 board games).',
                'options' => [
                    ['Board games', true],
                    ['Toys', false],
                    ['Sports items', false],
                    ['Books', false],
                ],
            ],
            [
                'name' => 'Q4. How many total icons are shown in Joseph Uncle’s pictograph on p. 181 (8 toys, 9 board games, 11 sports items)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 + 9 + 11 = 28 icons.',
                'options' => [
                    ['28 icons', true],
                    ['24 icons', false],
                    ['30 icons', false],
                    ['140 icons', false],
                ],
            ],
            [
                'name' => 'Q5. In Deepti’s pictograph (p. 182), 1 icon = 3 two-wheelers. How many icons represent Friday’s 36 two-wheelers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '36 ÷ 3 = 12 icons.',
                'options' => [
                    ['12 icons', true],
                    ['8 icons', false],
                    ['4 icons', false],
                    ['9 icons', false],
                ],
            ],
            [
                'name' => 'Q6. In Deepti’s pictograph (p. 182), Wednesday had 12 two-wheelers and Friday had 36. How many times Wednesday’s count passed on Friday?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '36 ÷ 12 = 3 times.',
                'options' => [
                    ['3 times', true],
                    ['2 times', false],
                    ['4 times', false],
                    ['6 times', false],
                ],
            ],
            [
                'name' => 'Q7. In Raman’s daily routine table (p. 182), what is the scale of each blue square/circle icon?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 icon = 1 hour.',
                'options' => [
                    ['1 hour', true],
                    ['3 hours', false],
                    ['5 hours', false],
                    ['30 minutes', false],
                ],
            ],
            [
                'name' => 'Q8. In Sheela’s bar graph (p. 183), how many hours does she spend sleeping?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 hours.',
                'options' => [
                    ['8 hours', true],
                    ['7 hours', false],
                    ['6 hours', false],
                    ['4 hours', false],
                ],
            ],
            [
                'name' => 'Q9. Who spends more hours on Eating and Playing: Raman (6 hr) or Sheela (3 hr)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Raman spends 6 hours, which is 3 hours more than Sheela’s 3 hours.',
                'options' => [
                    ['Raman (by 3 hours)', true],
                    ['Sheela (by 3 hours)', false],
                    ['Both spend equal time', false],
                    ['Raman (by 1 hour)', false],
                ],
            ],
            [
                'name' => 'Q10. On p. 183, who spends more hours on Other activities: Raman (1 hr) or Sheela (2 hr)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sheela spends 2 hours, compared to Raman’s 1 hour.',
                'options' => [
                    ['Sheela (2 hours vs 1 hour)', true],
                    ['Raman (2 hours vs 1 hour)', false],
                    ['Both spend 2 hours', false],
                    ['Both spend 1 hour', false],
                ],
            ],
            [
                'name' => 'Q11. In the Food Wastage bar graph (p. 186), which food item was served on Thursday with 7 kg wastage?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Puri-Sabzi (Thursday, 7 kg).',
                'options' => [
                    ['Puri-Sabzi', true],
                    ['Khichdi', false],
                    ['Paratha', false],
                    ['Idli-Sambar', false],
                ],
            ],
            [
                'name' => 'Q12. In the Food Wastage bar graph (p. 186), what is the difference in wastage between Tuesday (6 kg) and Friday (4 kg)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 − 4 = 2 kg.',
                'options' => [
                    ['2 kg', true],
                    ['3 kg', false],
                    ['4 kg', false],
                    ['1 kg', false],
                ],
            ],
            [
                'name' => 'Q13. If 1 kg of food waste feeds 3 children, how many children could Thursday’s 7 kg of Puri-Sabzi waste feed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 × 3 = 21 children.',
                'options' => [
                    ['21 children', true],
                    ['18 children', false],
                    ['24 children', false],
                    ['15 children', false],
                ],
            ],
            [
                'name' => 'Q14. In the True/False picture (p. 187), "The number of boys wearing glasses is greater than the number of girls wearing glasses" is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'False (3 boys wear glasses vs 4 girls wearing glasses).',
                'options' => [
                    ['False (3 boys < 4 girls)', true],
                    ['True', false],
                    ['Equal numbers', false],
                    ['No girls wear glasses', false],
                ],
            ],
            [
                'name' => 'Q15. In the True/False picture (p. 187), how many children are wearing caps?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 children (5 in the back row and 3 in the front row) wear red caps.',
                'options' => [
                    ['8', true],
                    ['10', false],
                    ['17', false],
                    ['5', false],
                ],
            ],
            [
                'name' => 'Q16. On p. 185, yesterday’s 13 kg food wastage could have fed how many people?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 people.',
                'options' => [
                    ['25 people', true],
                    ['13 people', false],
                    ['39 people', false],
                    ['30 people', false],
                ],
            ],
            [
                'name' => 'Q17. Which scale would represent 72 two-wheelers using exactly 12 icons?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '72 ÷ 12 = 6 two-wheelers per icon.',
                'options' => [
                    ['1 icon = 6 two-wheelers', true],
                    ['1 icon = 3 two-wheelers', false],
                    ['1 icon = 4 two-wheelers', false],
                    ['1 icon = 12 two-wheelers', false],
                ],
            ],
            [
                'name' => 'Q18. In the TV-watching data (p. 180), how many children watch TV for 1 hour or less?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 (½ hr) + 13 (1 hr) = 22 children.',
                'options' => [
                    ['22', true],
                    ['26', false],
                    ['29', false],
                    ['13', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In Sheela’s bar graph (p. 183), the bar for Sleeping is the tallest. Reason (R): Sheela spends 8 hours sleeping, which is more than the hours she spends on any other activity.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): In the Food Wastage bar graph (p. 186), Friday had more food wastage than Monday. Reason (R): Friday had 4 kg of food wastage, while Monday had 5 kg.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Friday’s 4 kg is less than Monday’s 5 kg), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. In Joseph Uncle’s shop (p. 181), 1 icon = 5 items. How many toys and how many sports items does he have?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '40 toys (8 icons) and 55 sports items (11 icons).',
                'options' => [
                    ['40 toys and 55 sports items', true],
                    ['45 toys and 55 sports items', false],
                    ['40 toys and 45 sports items', false],
                    ['8 toys and 11 sports items', false],
                ],
            ],
            [
                'name' => 'Q22. On p. 182, how many two-wheelers passed Deepti’s house on Monday (8 icons) and Wednesday (4 icons) with 1 icon = 3?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Monday: 24; Wednesday: 12.',
                'options' => [
                    ['24 and 12', true],
                    ['16 and 8', false],
                    ['24 and 36', false],
                    ['8 and 4', false],
                ],
            ],
            [
                'name' => 'Q23. How many more hours does Sheela spend studying (4 hr) than Raman (2 hr) on p. 183?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 hours.',
                'options' => [
                    ['2 hours', true],
                    ['1 hour', false],
                    ['4 hours', false],
                    ['3 hours', false],
                ],
            ],
            [
                'name' => 'Q24. From p. 186, what was the total food wastage over Monday to Friday (5, 6, 8, 7, 4 kg)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '30 kg.',
                'options' => [
                    ['30 kg', true],
                    ['28 kg', false],
                    ['25 kg', false],
                    ['35 kg', false],
                ],
            ],
            [
                'name' => 'Q25. In the TV-watching data (p. 180), is "More children watch TV for 2 hours than half an hour" True or False?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'False (3 children watch for 2 hours, while 9 watch for half an hour).',
                'options' => [
                    ['False (3 < 9)', true],
                    ['True (9 > 3)', false],
                    ['True (3 > 2)', false],
                    ['Equal', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. In the TV-watching data (p. 180), find: (a) children watching for 1½ hr or more, (b) children watching for less than 1½ hr.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 7 (1½ hr) + 3 (2 hr) + 3 (>2 hr) = 13 children. (b) 9 (½ hr) + 13 (1 hr) = 22 children.',
                'options' => [
                    ['(a) 13 children, (b) 22 children', true],
                    ['(a) 6 children, (b) 29 children', false],
                    ['(a) 13 children, (b) 29 children', false],
                    ['(a) 10 children, (b) 25 children', false],
                ],
            ],
            [
                'name' => 'Q27. Why does a scale help in a pictograph (p. 181)? Give an example from Joseph Uncle’s shop.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A scale lets us represent large numbers using fewer pictures. For example, Dipesh used 1 icon = 5 items so 55 sports items needed only 11 icons instead of 55 drawings.',
                'options' => [
                    ['Represents large numbers with fewer icons; e.g., 55 sports items shown with 11 icons (1=5)', true],
                    ['Makes us draw 55 separate pictures', false],
                    ['Removes all numbers from the chart', false],
                    ['Only works for numbers under 5', false],
                ],
            ],
            [
                'name' => 'Q28. On p. 182, find the total two-wheelers in Deepti’s 3-day survey and how many icons each day would need if 1 icon = 6 two-wheelers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 72. With 1 icon = 6: Monday (24) = 4 icons, Wednesday (12) = 2 icons, Friday (36) = 6 icons.',
                'options' => [
                    ['Total 72; Icons at scale 6: Mon 4, Wed 2, Fri 6', true],
                    ['Total 72; Icons at scale 6: Mon 8, Wed 4, Fri 12', false],
                    ['Total 60; Icons at scale 6: Mon 4, Wed 2, Fri 4', false],
                    ['Total 72; Icons at scale 6: Mon 6, Wed 3, Fri 9', false],
                ],
            ],
            [
                'name' => 'Q29. Compare Raman’s routine (p. 182) and Sheela’s routine (p. 183) for all 5 activities.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sleep: 8 vs 8; School: 6 vs 7; Study: 2 vs 4; Eat/Play: 6 vs 3; Other: 1 vs 2.',
                'options' => [
                    ['Raman (8,6,2,6,1) vs Sheela (8,7,4,3,2)', true],
                    ['Raman (8,7,4,3,2) vs Sheela (8,6,2,6,1)', false],
                    ['Raman (8,6,4,3,2) vs Sheela (8,7,2,6,1)', false],
                    ['Both have (8,6,2,6,1)', false],
                ],
            ],
            [
                'name' => 'Q30. On p. 186, compare Wednesday (Khichdi, 8 kg) and Friday (Idli-Sambar, 4 kg), and find how many children the total 30 kg wasted food could feed (3 children per kg).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Wednesday wasted 4 kg more than Friday; 30 × 3 = 90 children could be fed.',
                'options' => [
                    ['4 kg more on Wednesday; 90 children fed', true],
                    ['4 kg more on Friday; 90 children fed', false],
                    ['2 kg more on Wednesday; 60 children fed', false],
                    ['4 kg more on Wednesday; 30 children fed', false],
                ],
            ],
            [
                'name' => 'Q31. Why is it important in "Whose Index Finger is Longer?" (p. 184) to paste all paper strips starting from the same baseline (0)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Starting every strip at 0 on the horizontal line ensures we can read each finger’s true length in cm directly from the vertical axis and compare them fairly.',
                'options' => [
                    ['So lengths start at 0 and can be read and compared accurately on the vertical axis', true],
                    ['So all fingers look the exact same length', false],
                    ['So the strips overlap each other', false],
                    ['Because the vertical axis starts at 10', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Complete the 35-friend TV survey table (pp. 179–180) and answer all 4 questions: (1) >½ hr, (2) <2 hr, (3) >2 hr, (4) "More watch 2 hr than ½ hr" (T/F).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Counts: 9, 13, 7, 3, 3. Answers: (1) 26, (2) 29, (3) 3, (4) False.',
                'options' => [
                    ['Counts 9,13,7,3,3; (1) 26, (2) 29, (3) 3, (4) False', true],
                    ['Counts 9,13,7,3,3; (1) 29, (2) 26, (3) 3, (4) True', false],
                    ['Counts 8,13,8,3,3; (1) 27, (2) 29, (3) 3, (4) False', false],
                    ['Counts 9,12,7,4,3; (1) 26, (2) 28, (3) 3, (4) True', false],
                ],
            ],
            [
                'name' => 'Q33. Answer all 4 questions on Deepti’s two-wheeler pictograph (p. 182, 1 icon = 3): (1) Day with most two-wheelers, (2) Total over 3 days, (3) Fewer on Wednesday than Monday, (4) More on Friday than Wednesday.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) Friday (36); (2) 72; (3) 12; (4) 24.',
                'options' => [
                    ['(1) Friday, (2) 72, (3) 12, (4) 24', true],
                    ['(1) Friday, (2) 72, (3) 24, (4) 12', false],
                    ['(1) Monday, (2) 60, (3) 12, (4) 24', false],
                    ['(1) Friday, (2) 24, (3) 4, (4) 8', false],
                ],
            ],
            [
                'name' => 'Q34. Compare Raman’s pictograph (p. 182) and Sheela’s bar graph (p. 183) across all 5 questions on p. 183.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1. Both sleep 8 hr; 2. Sheela spends more in school (7 vs 6); 3. Sheela studies 2 hr more (4 vs 2); 4. Sleeping (8 hr each); 5. Sheela’s routine is more balanced (24 hr accounted, 4 hr study, 3 hr play).',
                'options' => [
                    ['1. Both (8h); 2. Sheela (7h); 3. 2h more; 4. Sleeping; 5. Sheela (more balanced)', true],
                    ['1. Raman; 2. Raman; 3. 4h more; 4. Studying; 5. Raman', false],
                    ['1. Both (8h); 2. Sheela; 3. 1h more; 4. School; 5. Sheela', false],
                    ['1. Sheela; 2. Sheela; 3. 2h more; 4. None; 5. Raman', false],
                ],
            ],
            [
                'name' => 'Q35. Evaluate the 6 statements on p. 187 (True/False): (a) All girls wear glasses; (b) 10 children wear caps; (c) More boys hold books than girls; (d) More than half wear glasses; (e) More hold books than wear caps; (f) Some wear both glasses and caps.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) False, (b) False (8 caps), (c) False (6 boys < 7 girls), (d) False (7/17 < half), (e) True (13 > 8), (f) True.',
                'options' => [
                    ['(a) F, (b) F, (c) F, (d) F, (e) T, (f) T', true],
                    ['(a) T, (b) F, (c) F, (d) F, (e) T, (f) T', false],
                    ['(a) F, (b) T, (c) T, (d) F, (e) T, (f) F', false],
                    ['(a) F, (b) F, (c) F, (d) T, (e) F, (f) T', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Joseph Uncle’s Shop): Toys = 8 icons, Board games = 9 icons, Sports items = 11 icons (1 icon = 5 items, p. 181). Answer: (i) Count of Board games, (ii) Count of Sports items, (iii) Total play items.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 45; (ii) 55; (iii) 140.',
                'options' => [
                    ['(i) 45, (ii) 55, (iii) 140', true],
                    ['(i) 40, (ii) 55, (iii) 135', false],
                    ['(i) 45, (ii) 50, (iii) 135', false],
                    ['(i) 9, (ii) 11, (iii) 28', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Food Wastage Bar Graph): Mon 5 kg, Tue 6 kg, Wed 8 kg, Thu 7 kg, Fri 4 kg (p. 186). Answer: (i) Total wastage, (ii) Children fed if 1 kg feeds 3 children, (iii) If next week has the same pattern, which item is likely wasted the most?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 30 kg; (ii) 90 children; (iii) Khichdi.',
                'options' => [
                    ['(i) 30 kg, (ii) 90 children, (iii) Khichdi', true],
                    ['(i) 30 kg, (ii) 60 children, (iii) Khichdi', false],
                    ['(i) 28 kg, (ii) 84 children, (iii) Puri-Sabzi', false],
                    ['(i) 30 kg, (ii) 90 children, (iii) Idli-Sambar', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Daily Routine Comparison): Raman sleeps 8h, school 6h, study 2h. Sheela sleeps 8h, school 7h, study 4h (pp. 182–183). Answer: (i) Combined school hours of Raman & Sheela, (ii) Combined study hours of Raman & Sheela, (iii) Difference in their school hours.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6 + 7 = 13 hours; (ii) 2 + 4 = 6 hours; (iii) 7 − 6 = 1 hour.',
                'options' => [
                    ['(i) 13 hours, (ii) 6 hours, (iii) 1 hour', true],
                    ['(i) 13 hours, (ii) 6 hours, (iii) 2 hours', false],
                    ['(i) 12 hours, (ii) 8 hours, (iii) 1 hour', false],
                    ['(i) 14 hours, (ii) 6 hours, (iii) 1 hour', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Data Through Pictures, Board Set-3', $questions);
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
