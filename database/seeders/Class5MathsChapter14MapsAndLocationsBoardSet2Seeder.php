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

class Class5MathsChapter14MapsAndLocationsBoardSet2Seeder extends Seeder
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
            ['name' => 'Chapter 14: Maps And Locations', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. When Manu faces the rising Sun (East), which direction does his right hand point to?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When facing East, your right hand points South.',
                'options' => [
                    ['South', true],
                    ['North', false],
                    ['East', false],
                    ['West', false],
                ],
            ],
            [
                'name' => 'Q2. Which direction is directly opposite to East (behind Manu when he faces the rising Sun)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'West is opposite to East.',
                'options' => [
                    ['West', true],
                    ['North', false],
                    ['South', false],
                    ['North-East', false],
                ],
            ],
            [
                'name' => 'Q3. In the Bird Watching camp (p. 172), what colour is the tent north of the green tent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The clue states: "The tent north of the green tent is purple."',
                'options' => [
                    ['Purple', true],
                    ['Blue', false],
                    ['Yellow', false],
                    ['Green', false],
                ],
            ],
            [
                'name' => 'Q4. In the Bird Watching camp (p. 172), where should the 5th tent be drawn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The instruction says: "Now, draw a tent to the east of the lake."',
                'options' => [
                    ['To the east of the lake', true],
                    ['To the west of the road', false],
                    ['To the south of the road', false],
                    ['Inside the lake', false],
                ],
            ],
            [
                'name' => 'Q5. In the Map of a Room (p. 172), in which direction is the bedside table (with bottle and glass) from the girl?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The bedside table is in the bottom-right corner, which is South-East of the girl.',
                'options' => [
                    ['South-East', true],
                    ['North-West', false],
                    ['North', false],
                    ['West', false],
                ],
            ],
            [
                'name' => 'Q6. On the Bus Route map (p. 174), to go from Stop 1 (S1) to Stop 2 (S2), the bus turns right onto which road driving South?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It turns right onto Park Road driving South.',
                'options' => [
                    ['Park Road', true],
                    ['Hospital Road', false],
                    ['Market Road', false],
                    ['Ring Road', false],
                ],
            ],
            [
                'name' => 'Q7. On p. 174, which place is directly south of Jaideep’s House and north of the Shopping Centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Basketball Court lies between Jaideep’s House and Market Road / Shopping Centre.',
                'options' => [
                    ['Basketball Court', true],
                    ['Hospital', false],
                    ['Children’s Park', false],
                    ['Lali’s House', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 174, in which direction is the Children’s Park from the Hospital?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Children’s Park is in the top-right corner, to the East of the Hospital.',
                'options' => [
                    ['East', true],
                    ['West', false],
                    ['South', false],
                    ['South-West', false],
                ],
            ],
            [
                'name' => 'Q9. On the Delhi Metro Map (p. 175), what do the different coloured lines represent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Different coloured lines represent different metro routes (Red, Yellow, Blue, Green, Violet, Pink, Magenta, Airport Express).',
                'options' => [
                    ['Different metro routes', true],
                    ['Bus stops only', false],
                    ['Walking paths in a zoo', false],
                    ['Rivers in Delhi', false],
                ],
            ],
            [
                'name' => 'Q10. On the Delhi Metro Map (p. 175), which station connects the Yellow Line and the Blue Line directly?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rajiv Chowk is the interchange station between the Yellow Line and the Blue Line.',
                'options' => [
                    ['Rajiv Chowk', true],
                    ['Qutb Minar', false],
                    ['Mundka', false],
                    ['Badarpur', false],
                ],
            ],
            [
                'name' => 'Q11. In the School Map Key (p. 176), which symbol is shown with a zigzag/hatched bar and represents the school boundary?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Wall (and Fence has cross-ticks along a line).',
                'options' => [
                    ['Wall', true],
                    ['Road', false],
                    ['Tank', false],
                    ['Tree', false],
                ],
            ],
            [
                'name' => 'Q12. In "Anthill in the Zoo" (p. 177), how far and in which direction must the ant crawl to reach the laddoos?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 cm towards the East.',
                'options' => [
                    ['2 cm towards East', true],
                    ['3 cm towards North', false],
                    ['3 cm towards West', false],
                    ['4 cm towards South', false],
                ],
            ],
            [
                'name' => 'Q13. In "Anthill in the Zoo" (p. 177), what is the total distance of the dotted path from the ant to the apple (4 cm South, 3 cm East, 2 cm North)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 + 3 + 2 = 9 cm.',
                'options' => [
                    ['9 cm', true],
                    ['5 cm', false],
                    ['7 cm', false],
                    ['11 cm', false],
                ],
            ],
            [
                'name' => 'Q14. On the Zoo Grid (p. 178), what is the position of the Panda?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 step East, 1 step North → (1, 1).',
                'options' => [
                    ['(1, 1)', true],
                    ['(4, 1)', false],
                    ['(1, 4)', false],
                    ['(3, 3)', false],
                ],
            ],
            [
                'name' => 'Q15. On the Zoo Grid (p. 178), which animal is at (3, 10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Column 3, Row 10 has the Flamingo.',
                'options' => [
                    ['Flamingo', true],
                    ['Zebra', false],
                    ['Elephant', false],
                    ['Monkey', false],
                ],
            ],
            [
                'name' => 'Q16. On the Zoo Grid (p. 178), which animal is at (11, 3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Column 11, Row 3 has the Monkey.',
                'options' => [
                    ['Monkey', true],
                    ['Crocodile', false],
                    ['Deer', false],
                    ['Snake', false],
                ],
            ],
            [
                'name' => 'Q17. On the Zoo Grid (p. 178), what is the position of the Deer?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Column 10, Row 6 → (10, 6).',
                'options' => [
                    ['(10, 6)', true],
                    ['(6, 10)', false],
                    ['(10, 9)', false],
                    ['(10, 1)', false],
                ],
            ],
            [
                'name' => 'Q18. On the Zoo Grid (p. 178), what is the position of the Elephant?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Column 6, Row 4 → (6, 4).',
                'options' => [
                    ['(6, 4)', true],
                    ['(4, 6)', false],
                    ['(6, 8)', false],
                    ['(3, 3)', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): On the Zoo Grid (p. 178), (3, 10) and (10, 3) do not point to the same location. Reason (R): The first number is always the horizontal column (East) and the second is the vertical row (North).',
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
                'name' => 'Q20. Assertion (A): To reach the bread from the ant on p. 177, the ant crawls 2 cm East and 3 cm North. Reason (R): The bread is located to the South-West of the ant.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (it crawls 3 cm West and 2 cm South to reach the bread), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. In the poem "Four Little Chicks" (p. 171), which four directions are mentioned?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'East, West, North, and South.',
                'options' => [
                    ['East, West, North, and South', true],
                    ['Up and Down only', false],
                    ['Left and Right only', false],
                    ['North-East and South-West only', false],
                ],
            ],
            [
                'name' => 'Q22. On the Bird Watching map (p. 172), what colour is the tent south of the lake?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Yellow.',
                'options' => [
                    ['Yellow', true],
                    ['Blue', false],
                    ['Green', false],
                    ['Purple', false],
                ],
            ],
            [
                'name' => 'Q23. On p. 174, which road is north of the Basketball Court and which road is south of it?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Hospital Road is to the north (with houses between), and Market Road is immediately south of the Basketball Court.',
                'options' => [
                    ['Hospital Road (north) and Market Road (south)', true],
                    ['Park Road (north) and Hospital Road (south)', false],
                    ['Market Road (north) and Park Road (south)', false],
                    ['Only Park Road', false],
                ],
            ],
            [
                'name' => 'Q24. Name two lines on the Delhi Metro Map (p. 175) besides Yellow and Blue.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Any two of: Red Line, Airport Express Line, Green Line, Violet Line, Pink Line, Magenta Line.',
                'options' => [
                    ['Red Line and Magenta Line', true],
                    ['Orange Line and Brown Line', false],
                    ['Silver Line and Gold Line', false],
                    ['White Line and Black Line', false],
                ],
            ],
            [
                'name' => 'Q25. On the Zoo Grid (p. 178), write the positions of the Giraffe and the Zebra.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Giraffe: (8, 9); Zebra: (10, 9).',
                'options' => [
                    ['Giraffe (8, 9) and Zebra (10, 9)', true],
                    ['Giraffe (9, 8) and Zebra (9, 10)', false],
                    ['Giraffe (6, 8) and Zebra (10, 6)', false],
                    ['Giraffe (3, 10) and Zebra (11, 11)', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. How can you find all four directions if you know where the Sun rises in the morning?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Face the rising Sun — that is East. Behind you is West. Your left hand points North, and your right hand points South.',
                'options' => [
                    ['Face rising Sun = East, behind = West, left hand = North, right hand = South', true],
                    ['Face rising Sun = North, behind = South, left hand = East, right hand = West', false],
                    ['Face rising Sun = West, behind = East, left hand = South, right hand = North', false],
                    ['Face rising Sun = South, behind = North, left hand = West, right hand = East', false],
                ],
            ],
            [
                'name' => 'Q27. On the Map of a Room (p. 172), state the directions of the Window, Bedside table, and Cupboard in relation to the girl.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Window: North; Bedside table: South-East; Cupboard: North-West (or West).',
                'options' => [
                    ['Window: North; Bedside table: South-East; Cupboard: North-West', true],
                    ['Window: South; Bedside table: North-West; Cupboard: East', false],
                    ['Window: East; Bedside table: West; Cupboard: South', false],
                    ['Window: West; Bedside table: North; Cupboard: South-East', false],
                ],
            ],
            [
                'name' => 'Q28. Trace Golu’s shortest route from Golu’s House to the nearest bus stop on p. 174.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Golu’s House opens onto Hospital Road. Step out north onto Hospital Road and walk a short distance East to Stop 1 (S1).',
                'options' => [
                    ['Step north onto Hospital Road and walk East to Stop 1 (S1)', true],
                    ['Walk west past Lali’s House and south past Ravi’s House to Parking', false],
                    ['Walk south across the Basketball Court to Stop 2 (S2)', false],
                    ['Walk east into Children’s Park', false],
                ],
            ],
            [
                'name' => 'Q29. In "Anthill in the Zoo" (p. 177), find the ant’s dotted-line route to the Apple, and identify a shorter route to the Apple.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Dotted route: 4 cm South, 3 cm East, 2 cm North (9 cm). Shorter route: 3 cm East and 2 cm South (or 2 cm South and 3 cm East) = 5 cm.',
                'options' => [
                    ['Dotted: 4cm S, 3cm E, 2cm N (9 cm); Shorter: 3cm E, 2cm S (5 cm)', true],
                    ['Dotted: 2cm E, 4cm S (6 cm); Shorter: 9 cm', false],
                    ['Dotted: 3cm W, 2cm S (5 cm); Shorter: 3 cm', false],
                    ['Dotted: 4cm S, 2cm E, 2cm N (8 cm); Shorter: 4 cm', false],
                ],
            ],
            [
                'name' => 'Q30. On the Zoo Grid (p. 178), how do you reach the Tortoise at (4, 1) from 0? Write the steps.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Start from 0, move 4 steps horizontally East to reach the 4th column, then move 1 step vertically North to reach the 1st row.',
                'options' => [
                    ['Move 4 steps East to the 4th column, then 1 step North to the 1st row', true],
                    ['Move 1 step East to the 1st column, then 4 steps North to the 4th row', false],
                    ['Move 4 steps North, then 1 step West', false],
                    ['Move 4 steps South, then 1 step East', false],
                ],
            ],
            [
                'name' => 'Q31. On the Zoo Grid (p. 178), write the coordinates of: (a) Tortoise, (b) Lion, (c) Zebra, and (d) Crocodile.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Tortoise: (4, 1); Lion: (3, 3); Zebra: (10, 9); Crocodile: (10, 1).',
                'options' => [
                    ['Tortoise (4,1), Lion (3,3), Zebra (10,9), Crocodile (10,1)', true],
                    ['Tortoise (1,4), Lion (3,3), Zebra (9,10), Crocodile (1,10)', false],
                    ['Tortoise (4,1), Lion (4,3), Zebra (10,6), Crocodile (10,1)', false],
                    ['Tortoise (4,1), Lion (3,3), Zebra (8,9), Crocodile (11,3)', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. On the Bus Route street map (p. 174), answer: (a) Complete the bus route from PARKING to Stop 1 and Stop 2; (b) Whose houses are east of Jaideep’s house? (c) Which stop is closer to Lali’s house? (d) In which direction does Prem move to reach Stop 2?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) North → right onto Hospital Road (East) to S1 → right onto Park Road (South) to S2. (b) Prem’s House and Raju’s House. (c) Stop 1 (S1). (d) South (then West).',
                'options' => [
                    ['S1 on Hospital Rd (East), S2 via Park Rd (South); Prem & Raju; S1 closer to Lali; Prem goes South', true],
                    ['S1 on Market Rd (West), S2 via Hospital Rd; Lali & Rohan; S2 closer to Lali; Prem goes North', false],
                    ['S1 on Park Rd (North), S2 via Market Rd; Tinku & Golu; S1 closer to Lali; Prem goes East', false],
                    ['S1 on Hospital Rd (West), S2 via Park Rd (North); Prem & Raju; S2 closer to Lali', false],
                ],
            ],
            [
                'name' => 'Q33. On the Delhi Metro Map (pp. 175–176), explain: (a) Which line has Qutb Minar and which has Supreme Court? (b) Which route has the least stations between them? (c) If children follow Lali’s suggestion (Yellow → Hauz Khas → Magenta Line), where must they change again?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Qutb Minar is on Yellow Line; Supreme Court is on Blue Line. (b) Yellow Line from Qutb Minar to Rajiv Chowk, then Blue Line to Supreme Court (only 1 change). (c) On Magenta Line, change at Botanical Garden to Blue Line (or Kalkaji Mandir → Violet → Mandi House → Blue).',
                'options' => [
                    ['Qutb Minar: Yellow; Supreme Court: Blue; Least stations: via Rajiv Chowk; Lali’s route: change at Botanical Garden', true],
                    ['Qutb Minar: Blue; Supreme Court: Yellow; Least stations: via Mundka', false],
                    ['Both are on the Red Line, no change needed', false],
                    ['Least stations: via Airport Express Line', false],
                ],
            ],
            [
                'name' => 'Q34. In "Anthill in the Zoo" (p. 177), find the ant’s path to: (a) Laddoos, (b) Sugar, (c) Bread, (d) Apple, and explain why 3 cm East + 2 cm South is shorter than the dotted path to the Apple.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Laddoos: 2 cm East; Sugar: 3 cm North; Bread: 3 cm West + 2 cm South; Apple dotted path: 4 cm South + 3 cm East + 2 cm North = 9 cm. Direct grid path (3 cm East + 2 cm South) is 5 cm because it avoids going 2 cm extra South and back 2 cm North.',
                'options' => [
                    ['Laddoos 2E, Sugar 3N, Bread 3W+2S, Apple dotted 9cm vs direct 5cm (avoids 2cm S + 2cm N detour)', true],
                    ['Apple dotted path is 5 cm and direct path is 9 cm', false],
                    ['Sugar is 3 cm South and Bread is 3 cm East', false],
                    ['All four food items are 2 cm from the ant', false],
                ],
            ],
            [
                'name' => 'Q35. On the Zoo Grid (p. 178), locate the animals at (1, 1), (4, 1), (1, 4), (3, 3), (6, 4), (3, 10), (10, 9), (10, 6), (10, 1), and (11, 3).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1,1) Panda, (4,1) Tortoise, (1,4) Snake, (3,3) Lion, (6,4) Elephant, (3,10) Flamingo, (10,9) Zebra, (10,6) Deer, (10,1) Crocodile, (11,3) Monkey.',
                'options' => [
                    ['Panda, Tortoise, Snake, Lion, Elephant, Flamingo, Zebra, Deer, Crocodile, Monkey', true],
                    ['Tortoise, Panda, Lion, Snake, Elephant, Zebra, Flamingo, Crocodile, Deer, Monkey', false],
                    ['Panda, Tortoise, Snake, Elephant, Lion, Flamingo, Giraffe, Deer, Crocodile, Monkey', false],
                    ['All coordinates start with vertical row first', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Bird Watching Camp): At a camp (p. 172), tents are coloured using clues: west of road = blue; closest to lake = green; north of green = purple; south of lake = yellow. Answer: (i) How many tents are already on the map? (ii) Which tent is furthest north of the green tent? (iii) Where should the 5th tent be drawn?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 tents; (ii) Purple tent; (iii) East of the lake.',
                'options' => [
                    ['(i) 4 tents, (ii) Purple tent, (iii) East of the lake', true],
                    ['(i) 5 tents, (ii) Blue tent, (iii) West of the lake', false],
                    ['(i) 4 tents, (ii) Yellow tent, (iii) North of the road', false],
                    ['(i) 3 tents, (ii) Green tent, (iii) South of the lake', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Zoo Trip): On p. 173, children board the school bus at 8:00 a.m. to go to Qutb Minar, then take the metro to Supreme Court for the zoo. Answer: (i) Which monument do they visit first? (ii) Which metro station do they board? (iii) Which metro station do they get off at for the zoo?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Qutb Minar; (ii) Qutb Minar metro station (Yellow Line); (iii) Supreme Court metro station (Blue Line).',
                'options' => [
                    ['(i) Qutb Minar, (ii) Qutb Minar station, (iii) Supreme Court station', true],
                    ['(i) Supreme Court, (ii) Rajiv Chowk, (iii) Qutb Minar station', false],
                    ['(i) Zoo, (ii) Hauz Khas, (iii) Botanical Garden', false],
                    ['(i) Qutb Minar, (ii) Kalkaji Mandir, (iii) Mundka', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Zoo Grid Navigation): Starting from (0, 0) on p. 178, a visitor walks to the Elephant at (6, 4) and then to the Deer at (10, 6). Answer: (i) How many steps East and North from 0 to the Elephant? (ii) How many more steps East and North from Elephant (6, 4) to Deer (10, 6)? (iii) Which animal is directly south of the Deer at row 1?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6 steps East, 4 steps North; (ii) 10−6 = 4 steps East, 6−4 = 2 steps North; (iii) Crocodile at (10, 1).',
                'options' => [
                    ['(i) 6E, 4N; (ii) 4E, 2N; (iii) Crocodile at (10, 1)', true],
                    ['(i) 4E, 6N; (ii) 2E, 4N; (iii) Tortoise at (4, 1)', false],
                    ['(i) 6E, 4N; (ii) 6E, 4N; (iii) Monkey at (11, 3)', false],
                    ['(i) 6E, 4N; (ii) 4E, 2N; (iii) Zebra at (10, 9)', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Maps And Locations, Board Set-2', $questions);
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
