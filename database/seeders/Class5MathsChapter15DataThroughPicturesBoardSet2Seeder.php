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

class Class5MathsChapter15DataThroughPicturesBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. In the TV-watching table (p. 180), which duration has the highest number of children (13)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 hour has 13 children, the highest among all groups.',
                'options' => [
                    ['1 hour', true],
                    ['½ hour', false],
                    ['1½ hours', false],
                    ['2 hours', false],
                ],
            ],
            [
                'name' => 'Q2. How many children watch TV for ½ hour in Samaira and Kabir’s notebook (pp. 179–180)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 children watch TV for ½ hour.',
                'options' => [
                    ['9', true],
                    ['7', false],
                    ['13', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q3. In Joseph Uncle’s shop (p. 181), 1 icon = 5 items. If he has 40 toys, how many toy icons are shown?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '40 ÷ 5 = 8 icons.',
                'options' => [
                    ['8 icons', true],
                    ['9 icons', false],
                    ['11 icons', false],
                    ['5 icons', false],
                ],
            ],
            [
                'name' => 'Q4. How many more sports items (55) than board games (45) does Joseph Uncle have (p. 181)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '55 − 45 = 10 more sports items.',
                'options' => [
                    ['10', true],
                    ['15', false],
                    ['5', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q5. In Deepti’s pictograph (p. 182), each scooter icon stands for how many two-wheelers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 icon = 3 two-wheelers.',
                'options' => [
                    ['3 two-wheelers', true],
                    ['5 two-wheelers', false],
                    ['1 two-wheeler', false],
                    ['10 two-wheelers', false],
                ],
            ],
            [
                'name' => 'Q6. On p. 182, how many two-wheelers passed on Monday (24) and Friday (36) together?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 + 36 = 60 two-wheelers.',
                'options' => [
                    ['60', true],
                    ['72', false],
                    ['36', false],
                    ['48', false],
                ],
            ],
            [
                'name' => 'Q7. In Raman’s table (p. 182), 1 circle = 1 hour. How many hours does Raman spend studying?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 circles = 2 hours.',
                'options' => [
                    ['2 hours', true],
                    ['4 hours', false],
                    ['6 hours', false],
                    ['1 hour', false],
                ],
            ],
            [
                'name' => 'Q8. In Sheela’s bar graph (p. 183), how many hours does Sheela spend in school?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The bar for Time in school reaches 7 hours.',
                'options' => [
                    ['7 hours', true],
                    ['6 hours', false],
                    ['8 hours', false],
                    ['4 hours', false],
                ],
            ],
            [
                'name' => 'Q9. In Sheela’s bar graph (p. 183), what does the horizontal base show?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Different activities.',
                'options' => [
                    ['Different activities', true],
                    ['Number of hours', false],
                    ['Days of the week', false],
                    ['Number of children', false],
                ],
            ],
            [
                'name' => 'Q10. On p. 185, yesterday’s food wastage in Rani’s school dining hall was:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 kg, which could have fed 25 people.',
                'options' => [
                    ['13 kg (could feed 25 people)', true],
                    ['30 kg (could feed 90 people)', false],
                    ['8 kg (could feed 24 people)', false],
                    ['4 kg (could feed 12 people)', false],
                ],
            ],
            [
                'name' => 'Q11. In the Food Wastage bar graph (p. 186), how many kilograms of Sandwich were wasted on Monday?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Monday (Sandwich) = 5 kg.',
                'options' => [
                    ['5 kg', true],
                    ['6 kg', false],
                    ['8 kg', false],
                    ['4 kg', false],
                ],
            ],
            [
                'name' => 'Q12. In the Food Wastage bar graph (p. 186), how many kilograms of Khichdi were wasted on Wednesday?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Wednesday (Khichdi) = 8 kg.',
                'options' => [
                    ['8 kg', true],
                    ['7 kg', false],
                    ['6 kg', false],
                    ['5 kg', false],
                ],
            ],
            [
                'name' => 'Q13. In the Food Wastage bar graph (p. 186), which day had 4 kg of food wastage?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Friday (Idli-Sambar) had 4 kg of wastage.',
                'options' => [
                    ['Friday (Idli-Sambar)', true],
                    ['Monday (Sandwich)', false],
                    ['Tuesday (Paratha)', false],
                    ['Thursday (Puri-Sabzi)', false],
                ],
            ],
            [
                'name' => 'Q14. If 1 kg of food waste feeds 3 children, how many children could Wednesday’s 8 kg of Khichdi waste feed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 × 3 = 24 children.',
                'options' => [
                    ['24 children', true],
                    ['18 children', false],
                    ['12 children', false],
                    ['90 children', false],
                ],
            ],
            [
                'name' => 'Q15. In the True/False picture (p. 187), "10 children are wearing caps on their heads" is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'False, because only 8 children are wearing caps.',
                'options' => [
                    ['False (only 8 wear caps)', true],
                    ['True', false],
                    ['All 17 wear caps', false],
                    ['12 wear caps', false],
                ],
            ],
            [
                'name' => 'Q16. In the True/False picture (p. 187), "More than half of the children are wearing glasses" is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'False (7 out of 17 children wear glasses, which is less than half).',
                'options' => [
                    ['False', true],
                    ['True', false],
                    ['All children wear glasses', false],
                    ['Zero children wear glasses', false],
                ],
            ],
            [
                'name' => 'Q17. On p. 184, students paste paper strips of equal width for their index finger lengths. Why must all strips have the same width?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Equal width makes the bars uniform so only the heights/lengths are compared fairly.',
                'options' => [
                    ['So the bars are uniform and only their lengths are compared fairly', true],
                    ['So the strips fold into a circle', false],
                    ['Because index fingers all have the same length', false],
                    ['To hide the longest finger', false],
                ],
            ],
            [
                'name' => 'Q18. Which representation uses rectangular bars of equal width whose heights show the values?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A bar graph.',
                'options' => [
                    ['Bar graph', true],
                    ['Pictograph', false],
                    ['Word riddle', false],
                    ['Compass rose', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In the Food Wastage bar graph (p. 186), 30 kg of total wasted food could feed 90 children. Reason (R): 1 kg of food waste can feed 3 children, and 30 × 3 = 90.',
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
                'name' => 'Q20. Assertion (A): In Joseph Uncle’s shop (p. 181), 9 board-game icons represent 9 board games. Reason (R): Each icon in the pictograph represents 5 items.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (9 × 5 = 45 board games, not 9), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. In the TV-watching data (p. 180), how many children watch TV for 2 hours and how many for more than 2 hours?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3 children for 2 hours and 3 children for more than 2 hours (6 total).',
                'options' => [
                    ['3 and 3', true],
                    ['7 and 3', false],
                    ['9 and 3', false],
                    ['3 and 7', false],
                ],
            ],
            [
                'name' => 'Q22. On p. 181, how many icons represent 55 sports items when 1 icon = 5 items?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '55 ÷ 5 = 11 icons.',
                'options' => [
                    ['11 icons', true],
                    ['9 icons', false],
                    ['8 icons', false],
                    ['5 icons', false],
                ],
            ],
            [
                'name' => 'Q23. On p. 182, how many two-wheelers were recorded on Friday (12 icons, 1 icon = 3)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '12 × 3 = 36 two-wheelers.',
                'options' => [
                    ['36', true],
                    ['24', false],
                    ['12', false],
                    ['48', false],
                ],
            ],
            [
                'name' => 'Q24. From Raman’s table (p. 182), how many hours does he spend in school and how many hours sleeping?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6 hours in school and 8 hours sleeping.',
                'options' => [
                    ['6 hours in school and 8 hours sleeping', true],
                    ['7 hours in school and 8 hours sleeping', false],
                    ['6 hours in school and 6 hours sleeping', false],
                    ['2 hours in school and 8 hours sleeping', false],
                ],
            ],
            [
                'name' => 'Q25. On p. 186, if 1 kg of food waste feeds 3 children, how many children could Monday’s 5 kg of Sandwich waste feed?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5 × 3 = 15 children.',
                'options' => [
                    ['15 children', true],
                    ['18 children', false],
                    ['12 children', false],
                    ['24 children', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. From the TV-watching data (p. 180): 9 (½ hr), 13 (1 hr), 7 (1½ hr), 3 (2 hr), 3 (>2 hr). Find: (a) how many watch less than 2 hours, (b) why watching TV for a long time can be harmful.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 9 + 13 + 7 = 29 children. (b) Watching TV for a long time can strain the eyes and reduce physical activity.',
                'options' => [
                    ['29 children; long TV watching can strain the eyes', true],
                    ['26 children; long TV watching is always good for eyes', false],
                    ['22 children; it helps eyes rest', false],
                    ['35 children; no effect on eyes', false],
                ],
            ],
            [
                'name' => 'Q27. In Joseph Uncle’s shop (p. 181), find the difference between Sports items (55) and Toys (40), and between Board games (45) and Toys (40).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '55 − 40 = 15; 45 − 40 = 5.',
                'options' => [
                    ['15 and 5', true],
                    ['10 and 5', false],
                    ['15 and 10', false],
                    ['20 and 5', false],
                ],
            ],
            [
                'name' => 'Q28. In Deepti’s pictograph (p. 182), find the total two-wheelers over all 3 days (Mon 24, Wed 12, Fri 36) and how many fewer were seen on Wednesday than Monday.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 72; fewer on Wednesday than Monday = 24 − 12 = 12.',
                'options' => [
                    ['Total = 72; 12 fewer on Wednesday', true],
                    ['Total = 60; 12 fewer on Wednesday', false],
                    ['Total = 72; 24 fewer on Wednesday', false],
                    ['Total = 72; 8 fewer on Wednesday', false],
                ],
            ],
            [
                'name' => 'Q29. Compare Raman’s routine (p. 182) and Sheela’s routine (p. 183): how many hours does each spend in school, studying, and eating & playing?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Raman: School 6, Study 2, Eat/Play 6. Sheela: School 7, Study 4, Eat/Play 3.',
                'options' => [
                    ['Raman: 6, 2, 6 hr; Sheela: 7, 4, 3 hr', true],
                    ['Raman: 7, 4, 3 hr; Sheela: 6, 2, 6 hr', false],
                    ['Raman: 8, 2, 6 hr; Sheela: 8, 4, 3 hr', false],
                    ['Both: 6, 4, 3 hr', false],
                ],
            ],
            [
                'name' => 'Q30. From p. 186, compare the food wasted on Wednesday (Khichdi, 8 kg) with Friday (Idli-Sambar, 4 kg), and find how many children the difference in food could feed (3 children per kg).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Difference = 8 − 4 = 4 kg; 4 × 3 = 12 children.',
                'options' => [
                    ['4 kg difference; could feed 12 children', true],
                    ['4 kg difference; could feed 8 children', false],
                    ['3 kg difference; could feed 9 children', false],
                    ['2 kg difference; could feed 6 children', false],
                ],
            ],
            [
                'name' => 'Q31. In the True/False picture (p. 187), state whether each is True or False: (a) "More boys are holding books than girls", (b) "10 children are wearing caps on their heads", (c) "Some children are wearing both glasses and caps".',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) False (6 boys < 7 girls); (b) False (8 caps, not 10); (c) True.',
                'options' => [
                    ['(a) False, (b) False, (c) True', true],
                    ['(a) True, (b) False, (c) True', false],
                    ['(a) False, (b) True, (c) False', false],
                    ['(a) True, (b) True, (c) True', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Using the TV-watching frequency table of 35 friends (pp. 179–180), list all 5 counts, find the number of children watching for more than ½ hour, less than 2 hours, and more than 2 hours.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '½ hr: 9, 1 hr: 13, 1½ hr: 7, 2 hr: 3, >2 hr: 3 (Total 35). More than ½ hr = 26; Less than 2 hr = 29; More than 2 hr = 3.',
                'options' => [
                    ['9, 13, 7, 3, 3; >½h: 26, <2h: 29, >2h: 3', true],
                    ['9, 13, 7, 3, 3; >½h: 29, <2h: 26, >2h: 3', false],
                    ['8, 13, 8, 3, 3; >½h: 27, <2h: 29, >2h: 3', false],
                    ['9, 12, 7, 4, 3; >½h: 26, <2h: 28, >2h: 3', false],
                ],
            ],
            [
                'name' => 'Q33. Compare Joseph Uncle’s pictograph (p. 181: 40 toys, 45 board games, 55 sports items) and Deepti’s pictograph (p. 182: 24 Mon, 12 Wed, 36 Fri). Find the grand total of items in Joseph Uncle’s shop and the grand total of two-wheelers in Deepti’s survey.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Joseph Uncle’s total = 40 + 45 + 55 = 140 play items. Deepti’s total = 24 + 12 + 36 = 72 two-wheelers.',
                'options' => [
                    ['Joseph Uncle: 140 play items; Deepti: 72 two-wheelers', true],
                    ['Joseph Uncle: 130 play items; Deepti: 60 two-wheelers', false],
                    ['Joseph Uncle: 28 play items; Deepti: 24 two-wheelers', false],
                    ['Joseph Uncle: 140 play items; Deepti: 64 two-wheelers', false],
                ],
            ],
            [
                'name' => 'Q34. Explain the parts of a bar graph using Sheela’s routine (p. 183): vertical axis, horizontal axis, and vertical bars. Then state whose routine (Raman’s or Sheela’s) is more balanced and why.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Vertical axis shows number of hours (0–10); horizontal base shows activities (Sleeping, Time in school, Studying, Eating & playing, Other); vertical bars show hours spent per activity. Sheela’s routine is more balanced because she balances 8h sleep, 7h school, 4h study, 3h play/eat, and 2h other across 24 hours.',
                'options' => [
                    ['Vertical: hours; Horizontal: activities; Bars: time spent; Sheela is more balanced (4h study vs 2h)', true],
                    ['Vertical: activities; Horizontal: hours; Raman is more balanced', false],
                    ['Bars show only total hours; both routines are identical', false],
                    ['Sheela spends 0 hours studying', false],
                ],
            ],
            [
                'name' => 'Q35. On p. 186, Food Wastage is Mon 5 kg, Tue 6 kg, Wed 8 kg, Thu 7 kg, Fri 4 kg. Find the total wastage, total children that could be fed (at 3 children/kg), and how many children could be fed by each day’s wasted food (Mon to Fri).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total = 30 kg → 90 children. Daily children fed: Mon 15, Tue 18, Wed 24, Thu 21, Fri 12.',
                'options' => [
                    ['Total 30 kg (90 children); Daily: Mon 15, Tue 18, Wed 24, Thu 21, Fri 12', true],
                    ['Total 30 kg (90 children); Daily: Mon 10, Tue 12, Wed 16, Thu 14, Fri 8', false],
                    ['Total 28 kg (84 children); Daily: Mon 15, Tue 18, Wed 24, Thu 21, Fri 6', false],
                    ['Total 30 kg (60 children); Daily: Mon 15, Tue 18, Wed 24, Thu 21, Fri 12', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (TV Watching Habits): Samaira and Kabir survey 35 friends (p. 180): ½ hr (9), 1 hr (13), 1½ hr (7), 2 hr (3), >2 hr (3). Answer: (i) Most common TV watching duration, (ii) Total watching 1 hr or less, (iii) Total watching 2 hr or more.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1 hour (13 children); (ii) 9 + 13 = 22 children; (iii) 3 + 3 = 6 children.',
                'options' => [
                    ['(i) 1 hour, (ii) 22 children, (iii) 6 children', true],
                    ['(i) ½ hour, (ii) 9 children, (iii) 3 children', false],
                    ['(i) 1 hour, (ii) 29 children, (iii) 6 children', false],
                    ['(i) 1½ hours, (ii) 22 children, (iii) 10 children', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Shop Inventory): Joseph Uncle’s shop has 40 toys, 45 board games, and 55 sports items (1 icon = 5 items, p. 181). Answer: (i) Total number of icons drawn, (ii) Total play items, (iii) If 5 more toys arrive, how many toy icons are needed?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8 + 9 + 11 = 28 icons; (ii) 140 play items; (iii) 45 ÷ 5 = 9 toy icons.',
                'options' => [
                    ['(i) 28 icons, (ii) 140 items, (iii) 9 toy icons', true],
                    ['(i) 26 icons, (ii) 140 items, (iii) 9 toy icons', false],
                    ['(i) 28 icons, (ii) 130 items, (iii) 10 toy icons', false],
                    ['(i) 28 icons, (ii) 140 items, (iii) 8 toy icons', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (School Canteen Notice): Yesterday’s wastage was 13 kg, which could feed 25 people (p. 185). Over the week (p. 186), wastage was 5, 6, 8, 7, 4 kg. Answer: (i) Highest wastage food item, (ii) Least wastage food item, (iii) Difference in kg between highest and least.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Khichdi (8 kg); (ii) Idli-Sambar (4 kg); (iii) 8 − 4 = 4 kg.',
                'options' => [
                    ['(i) Khichdi, (ii) Idli-Sambar, (iii) 4 kg', true],
                    ['(i) Puri-Sabzi, (ii) Sandwich, (iii) 2 kg', false],
                    ['(i) Khichdi, (ii) Paratha, (iii) 2 kg', false],
                    ['(i) Sandwich, (ii) Idli-Sambar, (iii) 1 kg', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Data Through Pictures, Board Set-2', $questions);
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
