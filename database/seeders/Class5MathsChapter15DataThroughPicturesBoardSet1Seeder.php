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

class Class5MathsChapter15DataThroughPicturesBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. Samaira and Kabir collected daily TV-watching data from how many friends (p. 179)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'They collected data from 35 friends.',
                'options' => [
                    ['35 friends', true],
                    ['25 friends', false],
                    ['30 friends', false],
                    ['40 friends', false],
                ],
            ],
            [
                'name' => 'Q2. In the TV-watching data (pp. 179–180), how many children watch TV for more than 2 hours (2½ hours)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 children reported 2½ hours.',
                'options' => [
                    ['3', true],
                    ['7', false],
                    ['9', false],
                    ['13', false],
                ],
            ],
            [
                'name' => 'Q3. In Joseph Uncle’s shop pictograph (p. 181), 1 icon represents 5 items. If there are 8 toy icons, how many toys does Joseph Uncle have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 × 5 = 40 toys.',
                'options' => [
                    ['40 toys', true],
                    ['8 toys', false],
                    ['45 toys', false],
                    ['55 toys', false],
                ],
            ],
            [
                'name' => 'Q4. In Joseph Uncle’s shop pictograph (p. 181), there are 9 board-game icons (1 icon = 5 items). How many board games does he have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 × 5 = 45 board games.',
                'options' => [
                    ['45', true],
                    ['40', false],
                    ['55', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q5. What is the total number of play items in Joseph Uncle’s shop (40 toys, 45 board games, 55 sports items)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '40 + 45 + 55 = 140 play items.',
                'options' => [
                    ['140', true],
                    ['120', false],
                    ['130', false],
                    ['150', false],
                ],
            ],
            [
                'name' => 'Q6. Why did Dipesh use a scale (1 icon = 5 items) in the pictograph on p. 181?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A scale helps record a large number of things using fewer icons.',
                'options' => [
                    ['To record a large number of things using fewer icons', true],
                    ['To hide the actual count of items', false],
                    ['Because he did not know how to count', false],
                    ['To make the pictograph a bar graph', false],
                ],
            ],
            [
                'name' => 'Q7. In Deepti’s two-wheeler pictograph (p. 182), 1 scooter icon = 3 two-wheelers. On which day did the most two-wheelers pass her house?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Friday has 12 icons (36 two-wheelers), more than Monday (24) and Wednesday (12).',
                'options' => [
                    ['Friday', true],
                    ['Monday', false],
                    ['Wednesday', false],
                    ['Monday and Wednesday tied', false],
                ],
            ],
            [
                'name' => 'Q8. How many total two-wheelers did Deepti record over Monday (8 icons), Wednesday (4 icons), and Friday (12 icons) if 1 icon = 3 two-wheelers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(8 + 4 + 12) × 3 = 24 × 3 = 72 two-wheelers.',
                'options' => [
                    ['72', true],
                    ['24', false],
                    ['60', false],
                    ['84', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 182, how many fewer two-wheelers were seen on Wednesday (12) than on Monday (24)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '24 − 12 = 12 fewer two-wheelers.',
                'options' => [
                    ['12', true],
                    ['4', false],
                    ['24', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q10. In Sheela’s bar graph (p. 183), what does the vertical line (vertical axis) show?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The vertical line shows the number of hours.',
                'options' => [
                    ['Number of hours', true],
                    ['Names of activities', false],
                    ['Number of students', false],
                    ['Days of the week', false],
                ],
            ],
            [
                'name' => 'Q11. Comparing Raman’s table (p. 182) and Sheela’s bar graph (p. 183), on which activity do they spend the exact same amount of time?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both Raman and Sheela spend 8 hours sleeping.',
                'options' => [
                    ['Sleeping (8 hours each)', true],
                    ['Time in school', false],
                    ['Studying', false],
                    ['Eating and playing', false],
                ],
            ],
            [
                'name' => 'Q12. How many more hours does Sheela spend studying (4 hours) compared to Raman (2 hours)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 − 2 = 2 hours.',
                'options' => [
                    ['2 hours', true],
                    ['1 hour', false],
                    ['3 hours', false],
                    ['4 hours', false],
                ],
            ],
            [
                'name' => 'Q13. On the School Canteen Notice Board (p. 185), yesterday’s food wastage was 13 kg, which could have fed how many people?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The notice board states: "Yesterday’s food wastage was 13 kg, which could have fed 25 people."',
                'options' => [
                    ['25 people', true],
                    ['13 people', false],
                    ['39 people', false],
                    ['30 people', false],
                ],
            ],
            [
                'name' => 'Q14. In the Food Wastage bar graph (p. 186), which food item had the highest amount of wastage?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Khichdi (Wednesday) had 8 kg of wastage, the highest among all 5 days.',
                'options' => [
                    ['Khichdi (Wednesday, 8 kg)', true],
                    ['Paratha (Tuesday, 6 kg)', false],
                    ['Puri-Sabzi (Thursday, 7 kg)', false],
                    ['Idli-Sambar (Friday, 4 kg)', false],
                ],
            ],
            [
                'name' => 'Q15. In the Food Wastage bar graph (p. 186), which food item had the least amount of wastage?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Idli-Sambar (Friday) had 4 kg of wastage, the least.',
                'options' => [
                    ['Idli-Sambar (Friday, 4 kg)', true],
                    ['Sandwich (Monday, 5 kg)', false],
                    ['Paratha (Tuesday, 6 kg)', false],
                    ['Khichdi (Wednesday, 8 kg)', false],
                ],
            ],
            [
                'name' => 'Q16. What was the total food wastage recorded over all 5 weekdays on p. 186 (5, 6, 8, 7, and 4 kg)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 + 6 + 8 + 7 + 4 = 30 kg.',
                'options' => [
                    ['30 kg', true],
                    ['25 kg', false],
                    ['35 kg', false],
                    ['28 kg', false],
                ],
            ],
            [
                'name' => 'Q17. If 1 kg of food waste can feed 3 children, how many children could have been fed with the total 30 kg wasted (p. 186)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 × 3 = 90 children.',
                'options' => [
                    ['90 children', true],
                    ['60 children', false],
                    ['30 children', false],
                    ['100 children', false],
                ],
            ],
            [
                'name' => 'Q18. In the True/False picture on p. 187, which statement is TRUE?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Some children are wearing both glasses and caps (True), whereas "All girls are wearing glasses" is False.',
                'options' => [
                    ['Some children are wearing both glasses and caps', true],
                    ['All girls are wearing glasses', false],
                    ['No child has glasses', false],
                    ['All boys are wearing caps', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In Joseph Uncle’s shop pictograph (p. 181), 11 sports-item icons represent 55 sports items. Reason (R): The pictograph uses a scale of 1 icon = 5 items, and 11 × 5 = 55.',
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
                'name' => 'Q20. Assertion (A): In the TV-watching data (p. 180), more children watch TV for 2 hours than for half an hour. Reason (R): 9 children watch TV for half an hour, whereas only 3 children watch TV for 2 hours.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (3 < 9), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. In the TV-watching table (p. 180), how many children watch TV for ½ hour, and how many for 1 hour?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '½ hour: 9 children; 1 hour: 13 children.',
                'options' => [
                    ['9 and 13', true],
                    ['7 and 13', false],
                    ['9 and 10', false],
                    ['3 and 9', false],
                ],
            ],
            [
                'name' => 'Q22. On p. 182, how many more two-wheelers were seen on Friday (36) than on Wednesday (12)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '36 − 12 = 24 more two-wheelers.',
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['8', false],
                    ['36', false],
                ],
            ],
            [
                'name' => 'Q23. From p. 183, who spends more hours in school: Raman (6 hr) or Sheela (7 hr), and by how many hours?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sheela spends 1 hour more in school (7 − 6 = 1).',
                'options' => [
                    ['Sheela by 1 hour', true],
                    ['Raman by 1 hour', false],
                    ['Sheela by 2 hours', false],
                    ['Both spend 6 hours', false],
                ],
            ],
            [
                'name' => 'Q24. From the Food Wastage bar graph (p. 186), how much food was wasted on Tuesday (Paratha) and Thursday (Puri-Sabzi)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Tuesday: 6 kg; Thursday: 7 kg.',
                'options' => [
                    ['6 kg and 7 kg', true],
                    ['5 kg and 8 kg', false],
                    ['6 kg and 4 kg', false],
                    ['7 kg and 8 kg', false],
                ],
            ],
            [
                'name' => 'Q25. In a bar graph (p. 183), what is shown on the horizontal base (axis) and what do the vertical bars show?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Horizontal base shows different activities; vertical bars show how much time is spent on each activity.',
                'options' => [
                    ['Horizontal base: activities; Bars: time spent on each activity', true],
                    ['Horizontal base: hours; Bars: names of students', false],
                    ['Horizontal base: days; Bars: number of icons', false],
                    ['Both axes show hours', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. From the 35 friends’ TV-watching data (pp. 179–180): ½ hr (9), 1 hr (13), 1½ hr (7), 2 hr (3), >2 hr (3). Find: (a) children watching for more than ½ hour, (b) children watching for less than 2 hours.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) More than ½ hour = 13 + 7 + 3 + 3 = 26 children. (b) Less than 2 hours = 9 + 13 + 7 = 29 children.',
                'options' => [
                    ['(a) 26 children, (b) 29 children', true],
                    ['(a) 22 children, (b) 29 children', false],
                    ['(a) 26 children, (b) 22 children', false],
                    ['(a) 32 children, (b) 26 children', false],
                ],
            ],
            [
                'name' => 'Q27. In Joseph Uncle’s shop pictograph (p. 181, 1 icon = 5 items), find the number of Toys (8 icons), Board games (9 icons), and Sports items (11 icons), and their total.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Toys = 40, Board games = 45, Sports items = 55; Total = 140.',
                'options' => [
                    ['40 toys, 45 board games, 55 sports items; Total = 140', true],
                    ['40 toys, 40 board games, 50 sports items; Total = 130', false],
                    ['35 toys, 45 board games, 55 sports items; Total = 135', false],
                    ['8 toys, 9 board games, 11 sports items; Total = 28', false],
                ],
            ],
            [
                'name' => 'Q28. In Deepti’s two-wheeler pictograph (p. 182, 1 icon = 3 two-wheelers), find the count for Monday (8 icons), Wednesday (4 icons), and Friday (12 icons).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Monday = 24, Wednesday = 12, Friday = 36.',
                'options' => [
                    ['Monday 24, Wednesday 12, Friday 36', true],
                    ['Monday 24, Wednesday 15, Friday 36', false],
                    ['Monday 16, Wednesday 12, Friday 24', false],
                    ['Monday 8, Wednesday 4, Friday 12', false],
                ],
            ],
            [
                'name' => 'Q29. Compare Raman’s routine (p. 182) and Sheela’s routine (p. 183) for Sleeping, Studying, and Eating & Playing.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sleeping: both 8 hr; Studying: Raman 2 hr, Sheela 4 hr; Eating & Playing: Raman 6 hr, Sheela 3 hr.',
                'options' => [
                    ['Sleep: both 8h; Study: Raman 2h, Sheela 4h; Eat/Play: Raman 6h, Sheela 3h', true],
                    ['Sleep: Raman 8h, Sheela 7h; Study: both 4h; Eat/Play: Raman 3h, Sheela 6h', false],
                    ['Sleep: both 6h; Study: Raman 4h, Sheela 2h; Eat/Play: both 3h', false],
                    ['Raman and Sheela have identical hours in all activities', false],
                ],
            ],
            [
                'name' => 'Q30. On p. 186, if the same food items are repeated next week, which item is likely to be wasted the most, and name two ways to reduce food wastage.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Khichdi (8 kg) is likely to be wasted the most. We can reduce wastage by taking only as much food as we can eat, serving smaller portions first, and sharing/reusing safe leftover food.',
                'options' => [
                    ['Khichdi; take smaller portions and serve only what you can eat', true],
                    ['Idli-Sambar; throw away all leftover food', false],
                    ['Sandwich; take double portions', false],
                    ['Paratha; never eat school lunch', false],
                ],
            ],
            [
                'name' => 'Q31. In the True/False picture on p. 187 (17 children), check: (a) "All girls are wearing glasses", (b) "The number of children holding books is greater than the number of children wearing caps", (c) "Some children are wearing both glasses and caps".',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) False, (b) True (13 books > 8 caps), (c) True.',
                'options' => [
                    ['(a) False, (b) True, (c) True', true],
                    ['(a) True, (b) True, (c) True', false],
                    ['(a) False, (b) False, (c) True', false],
                    ['(a) False, (b) True, (c) False', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Complete the TV-watching frequency table for all 35 friends (pp. 179–180) and verify the total, then answer: (a) how many watch for more than ½ hour, (b) how many watch for less than 2 hours.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '½ hr: 9, 1 hr: 13, 1½ hr: 7, 2 hr: 3, >2 hr: 3 (Total = 9+13+7+3+3 = 35). (a) More than ½ hour = 26; (b) Less than 2 hours = 29.',
                'options' => [
                    ['9, 13, 7, 3, 3 (Total 35); (a) 26, (b) 29', true],
                    ['8, 13, 8, 3, 3 (Total 35); (a) 27, (b) 29', false],
                    ['9, 12, 7, 4, 3 (Total 35); (a) 26, (b) 28', false],
                    ['10, 12, 7, 3, 3 (Total 35); (a) 25, (b) 29', false],
                ],
            ],
            [
                'name' => 'Q33. Compare Deepti’s two-wheeler pictograph (p. 182) across Monday (24), Wednesday (12), and Friday (36): find (a) total two-wheelers, (b) difference between Monday and Wednesday, (c) difference between Friday and Wednesday, (d) how many icons would Friday need if the scale were 1 icon = 6 two-wheelers?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 72; (b) 12; (c) 24; (d) 36 ÷ 6 = 6 icons.',
                'options' => [
                    ['(a) 72, (b) 12, (c) 24, (d) 6 icons', true],
                    ['(a) 72, (b) 12, (c) 24, (d) 12 icons', false],
                    ['(a) 60, (b) 12, (c) 18, (d) 6 icons', false],
                    ['(a) 72, (b) 24, (c) 12, (d) 9 icons', false],
                ],
            ],
            [
                'name' => 'Q34. Compare Raman’s pictograph (p. 182) and Sheela’s bar graph (p. 183): list all 5 activities and hours for both, explain how a bar graph differs from a pictograph, and state whose routine is more balanced.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Raman: Sleep 8, School 6, Study 2, Eat/Play 6, Other 1. Sheela: Sleep 8, School 7, Study 4, Eat/Play 3, Other 2. A bar graph uses continuous vertical bars against a numbered axis instead of discrete icons. Sheela’s routine is more balanced because she studies 4 hr, sleeps 8 hr, and accounts for all 24 hours.',
                'options' => [
                    ['Raman (8,6,2,6,1) vs Sheela (8,7,4,3,2); bar graph uses bars & numbered axis; Sheela is more balanced', true],
                    ['Raman (8,7,4,3,2) vs Sheela (8,6,2,6,1); Raman is more balanced', false],
                    ['Both have identical hours; bar graph uses icons instead of bars', false],
                    ['Sheela sleeps 10 hours and studies 1 hour', false],
                ],
            ],
            [
                'name' => 'Q35. From the Food Wastage bar graph (p. 186): Monday 5 kg, Tuesday 6 kg, Wednesday 8 kg, Thursday 7 kg, Friday 4 kg. Find: (a) highest wastage item, (b) least wastage item, (c) total wastage, (d) children fed if 1 kg feeds 3 children.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Khichdi (8 kg); (b) Idli-Sambar (4 kg); (c) 30 kg; (d) 30 × 3 = 90 children.',
                'options' => [
                    ['(a) Khichdi (8 kg), (b) Idli-Sambar (4 kg), (c) 30 kg, (d) 90 children', true],
                    ['(a) Puri-Sabzi (7 kg), (b) Sandwich (5 kg), (c) 30 kg, (d) 60 children', false],
                    ['(a) Khichdi (8 kg), (b) Idli-Sambar (4 kg), (c) 28 kg, (d) 84 children', false],
                    ['(a) Paratha (6 kg), (b) Idli-Sambar (4 kg), (c) 30 kg, (d) 90 children', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Joseph Uncle’s Toy Shop): Dipesh records Toys (8 icons), Board games (9 icons), and Sports items (11 icons) with 1 icon = 5 items (p. 181). Answer: (i) Number of toys, (ii) Difference between sports items and toys, (iii) How many icons would represent 40 toys if 1 icon = 10 items?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 40 toys; (ii) 55 − 40 = 15 items; (iii) 40 ÷ 10 = 4 icons.',
                'options' => [
                    ['(i) 40 toys, (ii) 15 items, (iii) 4 icons', true],
                    ['(i) 45 toys, (ii) 10 items, (iii) 8 icons', false],
                    ['(i) 40 toys, (ii) 15 items, (iii) 8 icons', false],
                    ['(i) 35 toys, (ii) 20 items, (iii) 4 icons', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Two-wheelers on the Road): Deepti counts two-wheelers for 1 hour on Monday (24), Wednesday (12), and Friday (36) using 1 icon = 3 two-wheelers (p. 182). Answer: (i) Which day had the least traffic? (ii) Total two-wheelers on Monday and Friday combined, (iii) How many times as many two-wheelers passed on Friday as on Wednesday?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Wednesday (12); (ii) 24 + 36 = 60; (iii) 36 ÷ 12 = 3 times.',
                'options' => [
                    ['(i) Wednesday, (ii) 60, (iii) 3 times', true],
                    ['(i) Monday, (ii) 36, (iii) 2 times', false],
                    ['(i) Wednesday, (ii) 72, (iii) 4 times', false],
                    ['(i) Wednesday, (ii) 60, (iii) 2 times', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (School Canteen Wastage): On p. 185, the notice board says yesterday’s food wastage was 13 kg (feeding 25 people). On p. 186, Friday’s Idli-Sambar wastage was 4 kg and Wednesday’s Khichdi wastage was 8 kg. Answer: (i) How much less was wasted on Friday than Wednesday? (ii) How many children could 8 kg feed if 1 kg feeds 3 children? (iii) How many children could 4 kg feed?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8 − 4 = 4 kg; (ii) 8 × 3 = 24 children; (iii) 4 × 3 = 12 children.',
                'options' => [
                    ['(i) 4 kg, (ii) 24 children, (iii) 12 children', true],
                    ['(i) 4 kg, (ii) 16 children, (iii) 8 children', false],
                    ['(i) 2 kg, (ii) 24 children, (iii) 12 children', false],
                    ['(i) 4 kg, (ii) 30 children, (iii) 15 children', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Data Through Pictures, Board Set-1', $questions);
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
