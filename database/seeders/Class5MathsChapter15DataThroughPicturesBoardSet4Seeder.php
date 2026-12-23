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

class Class5MathsChapter15DataThroughPicturesBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. In the TV-watching survey (pp. 179–180), how many children watch TV for 1 hour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 children watch TV for 1 hour.',
                'options' => [
                    ['13', true],
                    ['9', false],
                    ['7', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q2. How many children watch TV for 1½ hours or more (1½, 2, >2 hr) on p. 180?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7 + 3 + 3 = 13 children.',
                'options' => [
                    ['13', true],
                    ['10', false],
                    ['6', false],
                    ['22', false],
                ],
            ],
            [
                'name' => 'Q3. In Joseph Uncle’s shop pictograph (p. 181), 1 icon = 5 items. How many board-game icons represent 45 board games?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 ÷ 5 = 9 icons.',
                'options' => [
                    ['9 icons', true],
                    ['8 icons', false],
                    ['11 icons', false],
                    ['5 icons', false],
                ],
            ],
            [
                'name' => 'Q4. What is the difference between the number of Board games (45) and Toys (40) in Joseph Uncle’s shop?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '45 − 40 = 5.',
                'options' => [
                    ['5', true],
                    ['10', false],
                    ['15', false],
                    ['40', false],
                ],
            ],
            [
                'name' => 'Q5. In Deepti’s pictograph (p. 182), if 1 icon = 3 two-wheelers, how many icons represent Monday’s 24 two-wheelers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 ÷ 3 = 8 icons.',
                'options' => [
                    ['8 icons', true],
                    ['4 icons', false],
                    ['12 icons', false],
                    ['6 icons', false],
                ],
            ],
            [
                'name' => 'Q6. On p. 182, how many two-wheelers passed Deepti’s house on Wednesday and Friday combined (12 + 36)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 + 36 = 48 two-wheelers.',
                'options' => [
                    ['48', true],
                    ['36', false],
                    ['60', false],
                    ['72', false],
                ],
            ],
            [
                'name' => 'Q7. In Raman’s daily routine table (p. 182), how many hours does Raman spend on "Other activities"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 circle = 1 hour.',
                'options' => [
                    ['1 hour', true],
                    ['2 hours', false],
                    ['6 hours', false],
                    ['8 hours', false],
                ],
            ],
            [
                'name' => 'Q8. In Sheela’s bar graph (p. 183), how many hours does Sheela spend on Eating and Playing?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 hours.',
                'options' => [
                    ['3 hours', true],
                    ['6 hours', false],
                    ['4 hours', false],
                    ['2 hours', false],
                ],
            ],
            [
                'name' => 'Q9. Whose daily routine on pp. 182–183 accounts for all 24 hours of a day?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sheela’s bar graph: 8 + 7 + 4 + 3 + 2 = 24 hours.',
                'options' => [
                    ['Sheela’s routine (8+7+4+3+2 = 24 hr)', true],
                    ['Raman’s routine only', false],
                    ['Neither routine', false],
                    ['Both total 20 hours', false],
                ],
            ],
            [
                'name' => 'Q10. On p. 185, what was the total food wasted "yesterday" on the canteen notice board?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '13 kg.',
                'options' => [
                    ['13 kg', true],
                    ['25 kg', false],
                    ['30 kg', false],
                    ['8 kg', false],
                ],
            ],
            [
                'name' => 'Q11. In the Food Wastage bar graph (p. 186), which food item was served on Monday (5 kg)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sandwich (Monday, 5 kg).',
                'options' => [
                    ['Sandwich', true],
                    ['Paratha', false],
                    ['Khichdi', false],
                    ['Puri-Sabzi', false],
                ],
            ],
            [
                'name' => 'Q12. On p. 186, what is the combined food wastage of Wednesday (8 kg) and Thursday (7 kg)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 + 7 = 15 kg.',
                'options' => [
                    ['15 kg', true],
                    ['13 kg', false],
                    ['11 kg', false],
                    ['30 kg', false],
                ],
            ],
            [
                'name' => 'Q13. If 1 kg of food waste feeds 3 children, how many children could Tuesday’s 6 kg of Paratha waste feed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 3 = 18 children.',
                'options' => [
                    ['18 children', true],
                    ['15 children', false],
                    ['21 children', false],
                    ['12 children', false],
                ],
            ],
            [
                'name' => 'Q14. In the True/False picture (p. 187), "Some children are wearing both glasses and caps" is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'True (4 children wear both glasses and red caps).',
                'options' => [
                    ['True', true],
                    ['False', false],
                    ['No child wears a cap', false],
                    ['No child wears glasses', false],
                ],
            ],
            [
                'name' => 'Q15. In the True/False picture (p. 187), how many boys wear glasses?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 boys in the back row wear glasses.',
                'options' => [
                    ['3', true],
                    ['4', false],
                    ['7', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q16. In a pictograph, if 1 icon = 10 items, how many icons represent 55 items?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '55 ÷ 10 = 5½ icons (5 full icons and 1 half icon).',
                'options' => [
                    ['5½ icons', true],
                    ['11 icons', false],
                    ['5 icons', false],
                    ['6 icons', false],
                ],
            ],
            [
                'name' => 'Q17. On p. 184, students measure their index fingers using paper strips and paste them to form a bar graph. What is measured along the vertical axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Length in centimetres (cm), from 1 cm to 10 cm.',
                'options' => [
                    ['Length in centimetres (cm)', true],
                    ['Number of hours', false],
                    ['Weight in kilograms', false],
                    ['Number of two-wheelers', false],
                ],
            ],
            [
                'name' => 'Q18. In Deepti’s pictograph (p. 182), how many total scooter icons are drawn across Monday (8), Wednesday (4), and Friday (12)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 + 4 + 12 = 24 icons.',
                'options' => [
                    ['24 icons', true],
                    ['72 icons', false],
                    ['12 icons', false],
                    ['20 icons', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In the TV-watching survey (p. 180), 29 children watch TV for less than 2 hours. Reason (R): 9 children watch for ½ hr, 13 for 1 hr, and 7 for 1½ hr, and 9 + 13 + 7 = 29.',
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
                'name' => 'Q20. Assertion (A): In Sheela’s bar graph (p. 183), the vertical axis shows the names of activities. Reason (R): The horizontal base shows different activities, while the vertical line shows the number of hours.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (the vertical axis shows the number of hours), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. In the TV-watching data (p. 180), how many children watch TV for 1½ hours and how many for more than 2 hours?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '7 children for 1½ hours and 3 children for more than 2 hours.',
                'options' => [
                    ['7 and 3', true],
                    ['9 and 3', false],
                    ['13 and 3', false],
                    ['7 and 7', false],
                ],
            ],
            [
                'name' => 'Q22. On p. 181, how many total play items does Joseph Uncle have?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '40 + 45 + 55 = 140 play items.',
                'options' => [
                    ['140', true],
                    ['130', false],
                    ['120', false],
                    ['28', false],
                ],
            ],
            [
                'name' => 'Q23. On p. 182, how many fewer two-wheelers were seen on Wednesday (12) than on Monday (24)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '24 − 12 = 12.',
                'options' => [
                    ['12', true],
                    ['24', false],
                    ['4', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q24. From p. 183, on which activity do Raman and Sheela spend the exact same number of hours?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sleeping (8 hours each).',
                'options' => [
                    ['Sleeping (8 hours)', true],
                    ['Studying (4 hours)', false],
                    ['Time in school (7 hours)', false],
                    ['Other activities (2 hours)', false],
                ],
            ],
            [
                'name' => 'Q25. On p. 186, how many children could Friday’s 4 kg of Idli-Sambar waste feed at 3 children per kg?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 × 3 = 12 children.',
                'options' => [
                    ['12 children', true],
                    ['15 children', false],
                    ['24 children', false],
                    ['9 children', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. From the TV-watching table (p. 180): ½ hr (9), 1 hr (13), 1½ hr (7), 2 hr (3), >2 hr (3). Find the difference between the most common duration count and the least common duration counts.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Most common = 1 hr (13 children); Least common = 2 hr and >2 hr (3 children each). Difference = 13 − 3 = 10 children.',
                'options' => [
                    ['13 − 3 = 10 children', true],
                    ['9 − 3 = 6 children', false],
                    ['13 − 7 = 6 children', false],
                    ['13 − 9 = 4 children', false],
                ],
            ],
            [
                'name' => 'Q27. On p. 181, Joseph Uncle has 40 toys, 45 board games, and 55 sports items. If 1 icon = 5 items, how many icons are drawn for each, and how many total icons?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Toys: 8, Board games: 9, Sports items: 11; Total = 28 icons.',
                'options' => [
                    ['8, 9, 11 icons; Total = 28 icons', true],
                    ['40, 45, 55 icons; Total = 140 icons', false],
                    ['8, 9, 10 icons; Total = 27 icons', false],
                    ['4, 5, 6 icons; Total = 15 icons', false],
                ],
            ],
            [
                'name' => 'Q28. In Deepti’s pictograph (p. 182), Monday = 24, Wednesday = 12, Friday = 36. Find: (a) total two-wheelers, (b) Friday minus Monday, (c) Friday minus Wednesday.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 72; (b) 36 − 24 = 12; (c) 36 − 12 = 24.',
                'options' => [
                    ['(a) 72, (b) 12, (c) 24', true],
                    ['(a) 72, (b) 24, (c) 12', false],
                    ['(a) 60, (b) 12, (c) 24', false],
                    ['(a) 72, (b) 12, (c) 12', false],
                ],
            ],
            [
                'name' => 'Q29. On pp. 182–183, find the difference in hours between Raman and Sheela for: (a) Time in school, (b) Studying, (c) Eating and playing.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 7 − 6 = 1 hr; (b) 4 − 2 = 2 hr; (c) 6 − 3 = 3 hr.',
                'options' => [
                    ['(a) 1 hr, (b) 2 hr, (c) 3 hr', true],
                    ['(a) 2 hr, (b) 2 hr, (c) 3 hr', false],
                    ['(a) 1 hr, (b) 3 hr, (c) 2 hr', false],
                    ['(a) 0 hr, (b) 2 hr, (c) 3 hr', false],
                ],
            ],
            [
                'name' => 'Q30. From p. 186, compare the food wastage of Monday + Tuesday (Sandwich + Paratha) with Wednesday + Thursday (Khichdi + Puri-Sabzi).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Mon + Tue = 5 + 6 = 11 kg; Wed + Thu = 8 + 7 = 15 kg. Wed + Thu had 15 − 11 = 4 kg more wastage.',
                'options' => [
                    ['Mon+Tue = 11 kg; Wed+Thu = 15 kg (4 kg more)', true],
                    ['Mon+Tue = 12 kg; Wed+Thu = 15 kg (3 kg more)', false],
                    ['Mon+Tue = 11 kg; Wed+Thu = 14 kg (3 kg more)', false],
                    ['Both pairs equal 15 kg', false],
                ],
            ],
            [
                'name' => 'Q31. In the True/False picture (p. 187), state whether each is True or False: (i) "All girls are wearing glasses", (ii) "More boys are holding books than girls", (iii) "The number of children holding books is greater than the number of children wearing caps".',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) False, (ii) False (6 boys < 7 girls), (iii) True (13 books > 8 caps).',
                'options' => [
                    ['(i) False, (ii) False, (iii) True', true],
                    ['(i) True, (ii) False, (iii) True', false],
                    ['(i) False, (ii) True, (iii) True', false],
                    ['(i) False, (ii) False, (iii) False', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Present the complete TV-watching frequency table for all 35 friends (pp. 179–180) and answer: (a) how many watch >½ hr, (b) how many watch <2 hr, (c) how many watch 1 hr or ½ hr.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '½ hr: 9, 1 hr: 13, 1½ hr: 7, 2 hr: 3, >2 hr: 3. (a) 26; (b) 29; (c) 9 + 13 = 22.',
                'options' => [
                    ['9,13,7,3,3; (a) 26, (b) 29, (c) 22', true],
                    ['9,13,7,3,3; (a) 29, (b) 26, (c) 22', false],
                    ['8,13,8,3,3; (a) 27, (b) 29, (c) 21', false],
                    ['9,13,7,3,3; (a) 26, (b) 29, (c) 13', false],
                ],
            ],
            [
                'name' => 'Q33. For Joseph Uncle’s shop (p. 181: 40 toys, 45 board games, 55 sports items) and Deepti’s two-wheelers (p. 182: 24 Mon, 12 Wed, 36 Fri), explain why both pictographs use a scale and state the scale used in each.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A scale lets large counts be shown with fewer icons. Joseph Uncle’s shop uses 1 icon = 5 items (8, 9, 11 icons for 40, 45, 55). Deepti’s survey uses 1 icon = 3 two-wheelers (8, 4, 12 icons for 24, 12, 36).',
                'options' => [
                    ['Scale reduces icons needed: Shop uses 1=5 (40,45,55); Two-wheelers uses 1=3 (24,12,36)', true],
                    ['Shop uses 1=3 and Two-wheelers uses 1=5', false],
                    ['Neither pictograph uses a scale', false],
                    ['Both use 1 icon = 1 item', false],
                ],
            ],
            [
                'name' => 'Q34. Compare Raman’s pictograph (p. 182) and Sheela’s bar graph (p. 183) across all 5 activities, and answer: (a) Who sleeps more? (b) Who spends more time in school? (c) How many more hours does Sheela study? (d) Whose routine is more balanced?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Both sleep 8 hr; (b) Sheela (7 vs 6); (c) 2 hr more (4 vs 2); (d) Sheela’s routine is more balanced across 24 hours.',
                'options' => [
                    ['(a) Same (8h), (b) Sheela, (c) 2 hr, (d) Sheela (balanced 24h)', true],
                    ['(a) Raman, (b) Raman, (c) 2 hr, (d) Raman', false],
                    ['(a) Same (8h), (b) Sheela, (c) 4 hr, (d) Raman', false],
                    ['(a) Sheela, (b) Raman, (c) 1 hr, (d) Sheela', false],
                ],
            ],
            [
                'name' => 'Q35. On p. 186, Food Wastage is Mon 5 kg, Tue 6 kg, Wed 8 kg, Thu 7 kg, Fri 4 kg. Find: (a) Highest wastage item, (b) Least wastage item, (c) Total wastage, (d) Total children fed at 3 children/kg, and (e) Suggest two ways to reduce wastage.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Khichdi (8 kg), (b) Idli-Sambar (4 kg), (c) 30 kg, (d) 90 children, (e) Serve smaller portions first and share/reuse safe leftovers.',
                'options' => [
                    ['Khichdi (8kg), Idli-Sambar (4kg), Total 30kg, 90 children; take smaller portions', true],
                    ['Puri-Sabzi (7kg), Sandwich (5kg), Total 30kg, 60 children', false],
                    ['Khichdi (8kg), Idli-Sambar (4kg), Total 28kg, 84 children', false],
                    ['Paratha (6kg), Idli-Sambar (4kg), Total 30kg, 90 children', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (TV Survey): Out of 35 friends (p. 180), 9 watch ½ hr, 13 watch 1 hr, 7 watch 1½ hr, 3 watch 2 hr, and 3 watch >2 hr. Answer: (i) How many watch 1 hr or less? (ii) How many watch >½ hr? (iii) Which category has the fewest children?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 9 + 13 = 22; (ii) 35 − 9 = 26; (iii) 2 hours and More than 2 hours (3 children each).',
                'options' => [
                    ['(i) 22, (ii) 26, (iii) 2 hr & >2 hr (3 each)', true],
                    ['(i) 13, (ii) 29, (iii) 1½ hr', false],
                    ['(i) 22, (ii) 29, (iii) ½ hr', false],
                    ['(i) 9, (ii) 26, (iii) 1 hr', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Road Traffic Pictograph): Deepti records two-wheelers for 1 hour on Monday (24), Wednesday (12), and Friday (36) using 1 icon = 3 two-wheelers (p. 182). Answer: (i) Total two-wheelers recorded, (ii) Difference between Friday and Monday, (iii) Difference between Friday and Wednesday.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 72; (ii) 36 − 24 = 12; (iii) 36 − 12 = 24.',
                'options' => [
                    ['(i) 72, (ii) 12, (iii) 24', true],
                    ['(i) 72, (ii) 24, (iii) 12', false],
                    ['(i) 60, (ii) 12, (iii) 24', false],
                    ['(i) 24, (ii) 4, (iii) 8', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Canteen Food Wastage): Over 5 weekdays (p. 186), wastage is Mon 5 kg, Tue 6 kg, Wed 8 kg, Thu 7 kg, Fri 4 kg. Answer: (i) Total wastage in kg, (ii) Children fed by Monday’s 5 kg at 3 children/kg, (iii) Children fed by all 30 kg at 3 children/kg.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 30 kg; (ii) 15 children; (iii) 90 children.',
                'options' => [
                    ['(i) 30 kg, (ii) 15 children, (iii) 90 children', true],
                    ['(i) 30 kg, (ii) 12 children, (iii) 60 children', false],
                    ['(i) 28 kg, (ii) 15 children, (iii) 84 children', false],
                    ['(i) 30 kg, (ii) 18 children, (iii) 90 children', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Data Through Pictures, Board Set-4', $questions);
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
