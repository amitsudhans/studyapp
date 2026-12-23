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

class Class5MathsChapter15DataThroughPicturesBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. In Samaira and Kabir’s TV-watching survey (p. 179), what is the total number of friends interviewed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '35 friends.',
                'options' => [
                    ['35', true],
                    ['30', false],
                    ['25', false],
                    ['40', false],
                ],
            ],
            [
                'name' => 'Q2. How many children watch TV for ½ hour in the survey on pp. 179–180?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 children.',
                'options' => [
                    ['9', true],
                    ['13', false],
                    ['7', false],
                    ['3', false],
                ],
            ],
            [
                'name' => 'Q3. In Joseph Uncle’s shop (p. 181), 1 icon = 5 items. If there are 11 sports-item icons, how many sports items are there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '11 × 5 = 55 sports items.',
                'options' => [
                    ['55', true],
                    ['45', false],
                    ['40', false],
                    ['11', false],
                ],
            ],
            [
                'name' => 'Q4. In Joseph Uncle’s shop (p. 181), which item has the fewest items (40)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Toys (40) < Board games (45) < Sports items (55).',
                'options' => [
                    ['Toys (40)', true],
                    ['Board games (45)', false],
                    ['Sports items (55)', false],
                    ['All are equal', false],
                ],
            ],
            [
                'name' => 'Q5. In Deepti’s pictograph (p. 182), 1 icon = 3 two-wheelers. How many two-wheelers passed on Friday (12 icons)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 × 3 = 36 two-wheelers.',
                'options' => [
                    ['36', true],
                    ['24', false],
                    ['12', false],
                    ['48', false],
                ],
            ],
            [
                'name' => 'Q6. On p. 182, how many two-wheelers passed on Monday (24) and Wednesday (12) together?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 + 12 = 36.',
                'options' => [
                    ['36', true],
                    ['48', false],
                    ['60', false],
                    ['72', false],
                ],
            ],
            [
                'name' => 'Q7. In Raman’s table (p. 182), how many hours does Raman spend in school?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 circles = 6 hours.',
                'options' => [
                    ['6 hours', true],
                    ['7 hours', false],
                    ['8 hours', false],
                    ['2 hours', false],
                ],
            ],
            [
                'name' => 'Q8. In Sheela’s bar graph (p. 183), how many hours does she spend on Other activities?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 hours.',
                'options' => [
                    ['2 hours', true],
                    ['1 hour', false],
                    ['3 hours', false],
                    ['4 hours', false],
                ],
            ],
            [
                'name' => 'Q9. How many hours do Raman and Sheela spend sleeping each day (pp. 182–183)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both spend 8 hours sleeping.',
                'options' => [
                    ['8 hours each', true],
                    ['7 hours each', false],
                    ['6 hours each', false],
                    ['9 hours each', false],
                ],
            ],
            [
                'name' => 'Q10. In the Food Wastage bar graph (p. 186), how many kilograms of Khichdi were wasted on Wednesday?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 kg.',
                'options' => [
                    ['8 kg', true],
                    ['7 kg', false],
                    ['6 kg', false],
                    ['5 kg', false],
                ],
            ],
            [
                'name' => 'Q11. In the Food Wastage bar graph (p. 186), which day had 6 kg of food wastage?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Tuesday (Paratha, 6 kg).',
                'options' => [
                    ['Tuesday (Paratha)', true],
                    ['Monday (Sandwich)', false],
                    ['Wednesday (Khichdi)', false],
                    ['Friday (Idli-Sambar)', false],
                ],
            ],
            [
                'name' => 'Q12. What is the difference between the highest wastage (8 kg on Wednesday) and the least wastage (4 kg on Friday) on p. 186?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 − 4 = 4 kg.',
                'options' => [
                    ['4 kg', true],
                    ['2 kg', false],
                    ['3 kg', false],
                    ['5 kg', false],
                ],
            ],
            [
                'name' => 'Q13. If 1 kg of food waste feeds 3 children, how many children could Monday’s 5 kg of Sandwich waste feed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 3 = 15 children.',
                'options' => [
                    ['15 children', true],
                    ['18 children', false],
                    ['12 children', false],
                    ['21 children', false],
                ],
            ],
            [
                'name' => 'Q14. On p. 185, yesterday’s 13 kg food wastage could have fed:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 people.',
                'options' => [
                    ['25 people', true],
                    ['13 people', false],
                    ['30 people', false],
                    ['90 people', false],
                ],
            ],
            [
                'name' => 'Q15. In the True/False picture (p. 187), "The number of children holding books is greater than the number of children wearing caps" is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'True (13 children hold books vs 8 wearing caps).',
                'options' => [
                    ['True', true],
                    ['False', false],
                    ['Equal numbers', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => 'Q16. In the True/False picture (p. 187), "All girls are wearing glasses" is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'False.',
                'options' => [
                    ['False', true],
                    ['True', false],
                    ['True for front row only', false],
                    ['Only 1 girl is in the picture', false],
                ],
            ],
            [
                'name' => 'Q17. Which chart uses pictures or icons with a key/scale to represent data?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A pictograph.',
                'options' => [
                    ['Pictograph', true],
                    ['Bar graph', false],
                    ['Compass rose', false],
                    ['Grid coordinates', false],
                ],
            ],
            [
                'name' => 'Q18. On p. 180, how many children watch TV for 2 hours or more (2 hr + >2 hr)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 + 3 = 6 children.',
                'options' => [
                    ['6', true],
                    ['3', false],
                    ['13', false],
                    ['29', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In Deepti’s pictograph (p. 182), 24 fewer two-wheelers passed on Wednesday than on Friday. Reason (R): Friday had 36 two-wheelers and Wednesday had 12, and 36 − 12 = 24.',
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
                'name' => 'Q20. Assertion (A): In the Food Wastage bar graph (p. 186), Idli-Sambar had the highest wastage. Reason (R): Idli-Sambar (Friday) had 4 kg of wastage, which is the lowest bar among all 5 weekdays.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Idli-Sambar had the LEAST wastage, while Khichdi had the highest), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. In the TV-watching data (p. 180), how many children watch TV for 1 hour and how many for 1½ hours?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '13 children for 1 hour and 7 children for 1½ hours.',
                'options' => [
                    ['13 and 7', true],
                    ['9 and 13', false],
                    ['7 and 3', false],
                    ['13 and 3', false],
                ],
            ],
            [
                'name' => 'Q22. On p. 181, how many board games and sports items combined does Joseph Uncle have?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '45 + 55 = 100 items.',
                'options' => [
                    ['100 items', true],
                    ['85 items', false],
                    ['95 items', false],
                    ['140 items', false],
                ],
            ],
            [
                'name' => 'Q23. On p. 182, how many two-wheelers did Deepti record in total over Monday, Wednesday, and Friday?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '24 + 12 + 36 = 72.',
                'options' => [
                    ['72', true],
                    ['60', false],
                    ['24', false],
                    ['48', false],
                ],
            ],
            [
                'name' => 'Q24. From Sheela’s bar graph (p. 183), how many hours does she spend in school and how many hours studying?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '7 hours in school and 4 hours studying.',
                'options' => [
                    ['7 hours and 4 hours', true],
                    ['6 hours and 2 hours', false],
                    ['8 hours and 4 hours', false],
                    ['7 hours and 3 hours', false],
                ],
            ],
            [
                'name' => 'Q25. On p. 186, if 1 kg of food waste feeds 3 children, how many children could Thursday’s 7 kg of Puri-Sabzi waste feed?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '7 × 3 = 21 children.',
                'options' => [
                    ['21 children', true],
                    ['18 children', false],
                    ['24 children', false],
                    ['15 children', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. From the TV-watching data (p. 180): 9 (½ hr), 13 (1 hr), 7 (1½ hr), 3 (2 hr), 3 (>2 hr). Find: (a) children watching >½ hr, (b) children watching <2 hr.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) 26 children; (b) 29 children.',
                'options' => [
                    ['(a) 26, (b) 29', true],
                    ['(a) 29, (b) 26', false],
                    ['(a) 22, (b) 29', false],
                    ['(a) 26, (b) 22', false],
                ],
            ],
            [
                'name' => 'Q27. Joseph Uncle’s shop has 40 toys, 45 board games, and 55 sports items (p. 181). How many icons would he need for each if he changed the scale to 1 icon = 5 vs 1 icon = 10 for toys?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'At scale 1=5: 8 toys, 9 board games, 11 sports items. For 40 toys at scale 1=10: 4 icons.',
                'options' => [
                    ['Scale 5: 8, 9, 11 icons; Toys at scale 10: 4 icons', true],
                    ['Scale 5: 4, 5, 6 icons; Toys at scale 10: 8 icons', false],
                    ['Scale 5: 8, 9, 11 icons; Toys at scale 10: 8 icons', false],
                    ['Scale 5: 40, 45, 55 icons', false],
                ],
            ],
            [
                'name' => 'Q28. In Deepti’s pictograph (p. 182), Monday = 24, Wednesday = 12, Friday = 36. How many fewer were seen on Wednesday than Monday, and how many more on Friday than Wednesday?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '12 fewer on Wednesday than Monday; 24 more on Friday than Wednesday.',
                'options' => [
                    ['12 fewer and 24 more', true],
                    ['24 fewer and 12 more', false],
                    ['12 fewer and 12 more', false],
                    ['8 fewer and 16 more', false],
                ],
            ],
            [
                'name' => 'Q29. Compare Raman’s routine (8, 6, 2, 6, 1 hr) and Sheela’s routine (8, 7, 4, 3, 2 hr) on pp. 182–183: state which activity has equal hours and which has the largest difference.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Equal hours: Sleeping (8 hr each). Largest difference: Eating & playing (Raman 6 hr vs Sheela 3 hr, difference = 3 hr).',
                'options' => [
                    ['Equal: Sleeping (8h); Largest difference: Eating & playing (3h)', true],
                    ['Equal: Studying (4h); Largest difference: Sleeping (2h)', false],
                    ['Equal: School (6h); Largest difference: Other (1h)', false],
                    ['Equal: Sleeping (8h); Largest difference: School (1h)', false],
                ],
            ],
            [
                'name' => 'Q30. From p. 186, find the total food wasted on Monday–Friday (5, 6, 8, 7, 4 kg) and how many children could be fed if 1 kg feeds 3 children.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total = 30 kg; 30 × 3 = 90 children.',
                'options' => [
                    ['30 kg and 90 children', true],
                    ['28 kg and 84 children', false],
                    ['30 kg and 60 children', false],
                    ['25 kg and 75 children', false],
                ],
            ],
            [
                'name' => 'Q31. Explain how students make a bar graph of their index finger lengths on pp. 184–185.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Cut paper strips of equal width, place each strip along the index finger and tear off the extra length, then paste all strips starting from 0 along the horizontal line to read lengths on the vertical cm axis.',
                'options' => [
                    ['Cut equal-width strips to finger length, paste from 0 along horizontal line, read cm on vertical axis', true],
                    ['Draw circles for each finger', false],
                    ['Measure finger width in kg', false],
                    ['Paste strips at random heights above 5 cm', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Complete the 35-friend TV survey table (pp. 179–180) and answer: (a) how many watch >½ hr, (b) how many watch <2 hr, (c) how many watch 2 hr or >2 hr, (d) Is "More children watch TV for 2 hours than ½ hour" True or False?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Counts: 9, 13, 7, 3, 3 (Total 35). (a) 26; (b) 29; (c) 6; (d) False.',
                'options' => [
                    ['9,13,7,3,3; (a) 26, (b) 29, (c) 6, (d) False', true],
                    ['9,13,7,3,3; (a) 29, (b) 26, (c) 3, (d) True', false],
                    ['8,13,8,3,3; (a) 27, (b) 29, (c) 6, (d) False', false],
                    ['9,12,7,4,3; (a) 26, (b) 28, (c) 7, (d) True', false],
                ],
            ],
            [
                'name' => 'Q33. From Deepti’s pictograph (p. 182, 1 icon = 3 two-wheelers), compute Monday (8 icons), Wednesday (4 icons), Friday (12 icons), total two-wheelers, and how many icons each day would need if 1 icon = 4 two-wheelers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Counts: Mon 24, Wed 12, Fri 36; Total = 72. At scale 1=4: Mon 6 icons, Wed 3 icons, Fri 9 icons.',
                'options' => [
                    ['Mon 24, Wed 12, Fri 36 (Total 72); at scale 4: 6, 3, 9 icons', true],
                    ['Mon 24, Wed 12, Fri 36 (Total 72); at scale 4: 8, 4, 12 icons', false],
                    ['Mon 16, Wed 12, Fri 24 (Total 52); at scale 4: 4, 3, 6 icons', false],
                    ['Mon 24, Wed 12, Fri 36 (Total 72); at scale 4: 4, 2, 6 icons', false],
                ],
            ],
            [
                'name' => 'Q34. Compare Raman’s pictograph (p. 182) and Sheela’s bar graph (p. 183) across all 5 activities, explain the difference between a pictograph and a bar graph, and state whose routine is more balanced.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Raman: 8, 6, 2, 6, 1 hr; Sheela: 8, 7, 4, 3, 2 hr. Pictograph uses icons/pictures with a scale; bar graph uses rectangular bars of equal width against a numbered axis. Sheela’s routine is more balanced (covers 24 hr, studies 4 hr).',
                'options' => [
                    ['Raman (8,6,2,6,1) vs Sheela (8,7,4,3,2); pictograph uses icons, bar graph uses bars; Sheela is more balanced', true],
                    ['Raman (8,7,4,3,2) vs Sheela (8,6,2,6,1); Raman is more balanced', false],
                    ['Bar graph uses icons and pictograph uses bars', false],
                    ['Both routines have 20 hours total', false],
                ],
            ],
            [
                'name' => 'Q35. On p. 186, Food Wastage is Mon 5 kg, Tue 6 kg, Wed 8 kg, Thu 7 kg, Fri 4 kg. Find: (a) Highest wastage item, (b) Least wastage item, (c) Total wastage, (d) Total children fed at 3 children/kg, (e) Difference between Wed and Fri wastage.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Khichdi (8 kg), (b) Idli-Sambar (4 kg), (c) 30 kg, (d) 90 children, (e) 8 − 4 = 4 kg.',
                'options' => [
                    ['(a) Khichdi, (b) Idli-Sambar, (c) 30 kg, (d) 90 children, (e) 4 kg', true],
                    ['(a) Puri-Sabzi, (b) Sandwich, (c) 30 kg, (d) 60 children, (e) 2 kg', false],
                    ['(a) Khichdi, (b) Idli-Sambar, (c) 28 kg, (d) 84 children, (e) 4 kg', false],
                    ['(a) Khichdi, (b) Paratha, (c) 30 kg, (d) 90 children, (e) 2 kg', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Joseph Uncle’s Store): Dipesh records 40 toys, 45 board games, and 55 sports items using 1 icon = 5 items (p. 181). Answer: (i) Icons for Sports items, (ii) Total items, (iii) How many more Sports items than Board games?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 11 icons; (ii) 140 items; (iii) 55 − 45 = 10 items.',
                'options' => [
                    ['(i) 11 icons, (ii) 140 items, (iii) 10 more', true],
                    ['(i) 9 icons, (ii) 140 items, (iii) 15 more', false],
                    ['(i) 11 icons, (ii) 130 items, (iii) 5 more', false],
                    ['(i) 8 icons, (ii) 140 items, (iii) 10 more', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Canteen Notice & Wastage): Yesterday’s wastage was 13 kg feeding 25 people (p. 185). Over the week (p. 186), wastage was Mon 5, Tue 6, Wed 8, Thu 7, Fri 4 kg. Answer: (i) Wastage on Thursday, (ii) Combined wastage on Mon+Tue+Fri, (iii) Children fed by Mon+Tue+Fri at 3 children/kg.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 7 kg; (ii) 5 + 6 + 4 = 15 kg; (iii) 15 × 3 = 45 children.',
                'options' => [
                    ['(i) 7 kg, (ii) 15 kg, (iii) 45 children', true],
                    ['(i) 8 kg, (ii) 15 kg, (iii) 45 children', false],
                    ['(i) 7 kg, (ii) 17 kg, (iii) 51 children', false],
                    ['(i) 7 kg, (ii) 15 kg, (iii) 30 children', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Picture Observation): In the True/False picture on p. 187 (17 children): Answer: (i) Are all girls wearing glasses? (ii) How many children are wearing caps? (iii) Is the number of children holding books greater than the number wearing caps?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) No (False); (ii) 8 children; (iii) Yes (True, 13 books > 8 caps).',
                'options' => [
                    ['(i) No (False), (ii) 8 children, (iii) Yes (True)', true],
                    ['(i) Yes (True), (ii) 10 children, (iii) No (False)', false],
                    ['(i) No (False), (ii) 10 children, (iii) Yes (True)', false],
                    ['(i) No (False), (ii) 8 children, (iii) No (False)', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Data Through Pictures, Board Set-5', $questions);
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
