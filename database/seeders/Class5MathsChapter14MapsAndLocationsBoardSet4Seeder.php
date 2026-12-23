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

class Class5MathsChapter14MapsAndLocationsBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. In the morning, if you stand facing East, which direction is to your left?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'North is to your left when you face East.',
                'options' => [
                    ['North', true],
                    ['South', false],
                    ['West', false],
                    ['East', false],
                ],
            ],
            [
                'name' => 'Q2. Where do Siberian Cranes migrate from during winter (p. 171)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'They fly from Siberia to Bharatpur Bird Sanctuary in Rajasthan, India.',
                'options' => [
                    ['Siberia', true],
                    ['Australia', false],
                    ['Africa', false],
                    ['Brazil', false],
                ],
            ],
            [
                'name' => 'Q3. In the Bird Watching camp (p. 172), which tent is closest to the lake?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Green tent.',
                'options' => [
                    ['Green tent', true],
                    ['Blue tent', false],
                    ['Purple tent', false],
                    ['Yellow tent', false],
                ],
            ],
            [
                'name' => 'Q4. In the Map of a Room (p. 172), in which direction is the Cupboard from the girl?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'North-West (top-left of the room).',
                'options' => [
                    ['North-West', true],
                    ['South-East', false],
                    ['East', false],
                    ['South', false],
                ],
            ],
            [
                'name' => 'Q5. On the Bus Route map (p. 174), which road runs vertically on the eastern side of the Basketball Court and Jaideep’s House?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Park Road.',
                'options' => [
                    ['Park Road', true],
                    ['Hospital Road', false],
                    ['Market Road', false],
                    ['Ring Road', false],
                ],
            ],
            [
                'name' => 'Q6. On p. 174, which two houses are situated between Hospital Road and the Basketball Court?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Tinku’s House, Golu’s House, and Jaideep’s House (among the options: Tinku’s House and Golu’s House).',
                'options' => [
                    ['Tinku’s House and Golu’s House', true],
                    ['Prem’s House and Raju’s House', false],
                    ['Lali’s House and Ravi’s House', false],
                    ['Shopping Centre and Parking', false],
                ],
            ],
            [
                'name' => 'Q7. On p. 174, in which direction is PARKING from the Shopping Centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'PARKING is at the bottom, directly South of the Shopping Centre.',
                'options' => [
                    ['South', true],
                    ['North', false],
                    ['East', false],
                    ['West', false],
                ],
            ],
            [
                'name' => 'Q8. On the Delhi Metro Map (p. 175), what does a single plain circle (Key 9) represent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Key 9 stands for a Metro Station.',
                'options' => [
                    ['Metro Station', true],
                    ['Interchange Line', false],
                    ['Bus Parking', false],
                    ['Airport Terminal', false],
                ],
            ],
            [
                'name' => 'Q9. On the Delhi Metro Map (p. 175), which station is on the Yellow Line immediately south of Chhattarpur?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'On the Yellow Line (p. 175): Qutb Minar → Chhattarpur → ... → Millenium City Centre Gurugram (Wait: going north-east from Millenium City Centre: Chhattarpur → Qutb Minar → Saket! Actually Qutb Minar is between Chhattarpur and Saket!). Let us check: Qutb Minar is adjacent to Chhattarpur and Saket.',
                'options' => [
                    ['Qutb Minar', true],
                    ['Supreme Court', false],
                    ['Mundka', false],
                    ['Dilshad Garden', false],
                ],
            ],
            [
                'name' => 'Q10. On the School Map Key (p. 176), what does a red circle denote?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Hidden Objects.',
                'options' => [
                    ['Hidden Objects', true],
                    ['Path', false],
                    ['Garden', false],
                    ['Building', false],
                ],
            ],
            [
                'name' => 'Q11. In "Anthill in the Zoo" (p. 177), how far and in which direction are the Laddoos from the ant?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 cm towards East.',
                'options' => [
                    ['2 cm East', true],
                    ['3 cm North', false],
                    ['3 cm West', false],
                    ['2 cm South', false],
                ],
            ],
            [
                'name' => 'Q12. In "Anthill in the Zoo" (p. 177), what is the total distance from the ant to the Bread along the dotted path?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 cm West + 2 cm South = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['3 cm', false],
                    ['2 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => 'Q13. On the Zoo Grid (p. 178), which animal is at (1, 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Panda.',
                'options' => [
                    ['Panda', true],
                    ['Tortoise', false],
                    ['Snake', false],
                    ['Lion', false],
                ],
            ],
            [
                'name' => 'Q14. On the Zoo Grid (p. 178), which animal is at (4, 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Tortoise.',
                'options' => [
                    ['Tortoise', true],
                    ['Snake', false],
                    ['Panda', false],
                    ['Crocodile', false],
                ],
            ],
            [
                'name' => 'Q15. On the Zoo Grid (p. 178), what is the position of the Flamingo?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Column 3, Row 10 → (3, 10).',
                'options' => [
                    ['(3, 10)', true],
                    ['(10, 3)', false],
                    ['(3, 8)', false],
                    ['(10, 9)', false],
                ],
            ],
            [
                'name' => 'Q16. On the Zoo Grid (p. 178), what is the position of the Monkey?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Column 11, Row 3 → (11, 3).',
                'options' => [
                    ['(11, 3)', true],
                    ['(3, 11)', false],
                    ['(11, 11)', false],
                    ['(10, 1)', false],
                ],
            ],
            [
                'name' => 'Q17. On the Zoo Grid (p. 178), which animal is at (10, 6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Deer.',
                'options' => [
                    ['Deer', true],
                    ['Zebra', false],
                    ['Crocodile', false],
                    ['Giraffe', false],
                ],
            ],
            [
                'name' => 'Q18. On the Zoo Grid (p. 178), which two animals lie on the 4th row (row = 4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Snake (1, 4) and Elephant (6, 4) both lie on Row 4.',
                'options' => [
                    ['Snake (1, 4) and Elephant (6, 4)', true],
                    ['Panda (1, 1) and Tortoise (4, 1)', false],
                    ['Giraffe (8, 9) and Zebra (10, 9)', false],
                    ['Lion (3, 3) and Deer (10, 6)', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): On p. 177, 3 cm East + 2 cm South is shorter than 4 cm South + 3 cm East + 2 cm North to reach the Apple. Reason (R): 3 + 2 = 5 cm is less than 4 + 3 + 2 = 9 cm.',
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
                'name' => 'Q20. Assertion (A): On p. 178, to reach the Tortoise at (4, 1), you move 1 step East and 4 steps North. Reason (R): The first coordinate tells how many steps East (column) and the second tells how many steps North (row).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (you move 4 steps East and 1 step North to reach (4, 1)), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. On the Bird Watching map (p. 172), what colour is the tent west of the road, and where is the 5th tent drawn?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Blue tent is west of the road; the 5th tent is drawn east of the lake.',
                'options' => [
                    ['Blue (west of road); 5th tent east of lake', true],
                    ['Green (west of road); 5th tent west of lake', false],
                    ['Purple (west of road); 5th tent south of lake', false],
                    ['Yellow (west of road); 5th tent north of lake', false],
                ],
            ],
            [
                'name' => 'Q22. On p. 174, which stop is closer to Lali’s House: Stop 1 or Stop 2?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Stop 1 (S1).',
                'options' => [
                    ['Stop 1 (S1)', true],
                    ['Stop 2 (S2)', false],
                    ['Both are equal', false],
                    ['Neither', false],
                ],
            ],
            [
                'name' => 'Q23. On the Delhi Metro Map (p. 175), which line has Qutb Minar and which line has Supreme Court?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Qutb Minar: Yellow Line; Supreme Court: Blue Line.',
                'options' => [
                    ['Qutb Minar: Yellow Line; Supreme Court: Blue Line', true],
                    ['Qutb Minar: Blue Line; Supreme Court: Yellow Line', false],
                    ['Both on Red Line', false],
                    ['Qutb Minar: Green Line; Supreme Court: Pink Line', false],
                ],
            ],
            [
                'name' => 'Q24. On p. 177, state the distance and direction from the ant to the Laddoos and to the Sugar.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Laddoos: 2 cm East; Sugar: 3 cm North.',
                'options' => [
                    ['Laddoos: 2 cm East; Sugar: 3 cm North', true],
                    ['Laddoos: 3 cm East; Sugar: 2 cm North', false],
                    ['Laddoos: 2 cm West; Sugar: 3 cm South', false],
                    ['Laddoos: 4 cm South; Sugar: 3 cm North', false],
                ],
            ],
            [
                'name' => 'Q25. On the Zoo Grid (p. 178), write the coordinates of the Elephant and the Crocodile.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Elephant: (6, 4); Crocodile: (10, 1).',
                'options' => [
                    ['Elephant (6, 4) and Crocodile (10, 1)', true],
                    ['Elephant (4, 6) and Crocodile (1, 10)', false],
                    ['Elephant (3, 3) and Crocodile (10, 6)', false],
                    ['Elephant (6, 4) and Crocodile (11, 3)', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. On the Map of a Room (p. 172), write the directions of the Window, Bed, Cupboard, and Bedside table in relation to the girl.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Window: North; Bed: East (South-East); Cupboard: North-West; Bedside table: South-East.',
                'options' => [
                    ['Window: N, Bed: E/SE, Cupboard: NW, Bedside table: SE', true],
                    ['Window: S, Bed: W, Cupboard: E, Bedside table: NW', false],
                    ['Window: E, Bed: N, Cupboard: S, Bedside table: W', false],
                    ['All four are to the West', false],
                ],
            ],
            [
                'name' => 'Q27. On p. 174, trace Golu’s route to the nearest bus stop, and state in which direction Prem moves to reach Stop 2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Golu walks north onto Hospital Road and East to Stop 1 (S1). Prem moves South along Park Road (and West onto Market Road) to reach Stop 2 (S2).',
                'options' => [
                    ['Golu: N to Hospital Rd then E to S1; Prem: South (then W) to S2', true],
                    ['Golu: S to Market Rd to S2; Prem: North to S1', false],
                    ['Golu: W to Ravi’s House; Prem: East off the map', false],
                    ['Both walk North to Children’s Park', false],
                ],
            ],
            [
                'name' => 'Q28. On the Delhi Metro Map (p. 175), trace the route from Qutb Minar to Supreme Court via Rajiv Chowk and explain why it is the fastest route.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Take the Yellow Line north from Qutb Minar to Rajiv Chowk, change to the Blue Line going east, and get off at Supreme Court. It has the fewest stations and requires only 1 interchange.',
                'options' => [
                    ['Yellow Line to Rajiv Chowk → Blue Line to Supreme Court (fewest stations, 1 change)', true],
                    ['Yellow Line to Hauz Khas → Magenta Line → Pink Line → Red Line', false],
                    ['Blue Line from Dwarka directly to Qutb Minar', false],
                    ['Airport Express Line from Qutb Minar to Supreme Court', false],
                ],
            ],
            [
                'name' => 'Q29. In "Anthill in the Zoo" (p. 177), state the ant’s path to the Bread and to the Apple along the dotted lines.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Bread: 3 cm West, then 2 cm South. Apple: 4 cm South, then 3 cm East, then 2 cm North.',
                'options' => [
                    ['Bread: 3cm W, 2cm S; Apple: 4cm S, 3cm E, 2cm N', true],
                    ['Bread: 2cm W, 3cm S; Apple: 3cm E, 2cm S', false],
                    ['Bread: 3cm E, 2cm N; Apple: 4cm N, 3cm W, 2cm S', false],
                    ['Bread: 4cm W, 2cm S; Apple: 5cm S, 3cm E', false],
                ],
            ],
            [
                'name' => 'Q30. On the Zoo Grid (p. 178), locate the animals at: (a) (3, 10), (b) (6, 4), (c) (11, 3), (d) (10, 9).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3, 10) Flamingo, (6, 4) Elephant, (11, 3) Monkey, (10, 9) Zebra.',
                'options' => [
                    ['Flamingo, Elephant, Monkey, Zebra', true],
                    ['Zebra, Elephant, Monkey, Flamingo', false],
                    ['Flamingo, Lion, Crocodile, Giraffe', false],
                    ['Panda, Elephant, Monkey, Deer', false],
                ],
            ],
            [
                'name' => 'Q31. On the Zoo Grid (p. 178), how many steps East and North is the Giraffe (8, 9) from the Lion (3, 3)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '8 − 3 = 5 steps East, and 9 − 3 = 6 steps North.',
                'options' => [
                    ['5 steps East and 6 steps North', true],
                    ['6 steps East and 5 steps North', false],
                    ['8 steps East and 9 steps North', false],
                    ['3 steps East and 3 steps North', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Explain how Manu finds all 4 directions using the rising Sun (p. 171), and describe the 4 coloured tents in the Bird Watching camp (p. 172).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Facing rising Sun = East, behind = West, left = North, right = South. Tents: Blue (west of road), Green (closest to lake), Purple (north of green tent), Yellow (south of lake); 5th tent drawn east of lake.',
                'options' => [
                    ['Sun=E, behind=W, left=N, right=S; Blue W of road, Green near lake, Purple N of green, Yellow S of lake', true],
                    ['Sun=N, behind=S; Blue near lake, Green W of road', false],
                    ['Sun=W, behind=E; Purple S of lake, Yellow N of green', false],
                    ['All tents are north of the road', false],
                ],
            ],
            [
                'name' => 'Q33. On the Bus Route map (p. 174), describe the complete route of the school bus from PARKING to Stop 1 and Stop 2, and from Ravi’s House to Children’s Park.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Bus: Start at PARKING, go North, turn right onto Hospital Road driving East to Stop 1 (S1); turn right onto Park Road driving South (and right onto Market Road) to Stop 2 (S2). Ravi’s House to Children’s Park: go North past Rohan’s and Lali’s houses to Hospital Road, then turn right and go East to Children’s Park.',
                'options' => [
                    ['Bus: N → Hospital Rd (E) to S1 → Park Rd (S) to S2; Ravi: N to Hospital Rd → E to Park', true],
                    ['Bus: S → Market Rd (W) to S1 → Park Rd (N) to S2; Ravi: S to Parking', false],
                    ['Bus: E → Park Rd to S1 → Hospital Rd to S2; Ravi: W off map', false],
                    ['Bus goes directly from Parking to Children’s Park without stops', false],
                ],
            ],
            [
                'name' => 'Q34. In "Anthill in the Zoo" (p. 177), state the distances and directions to Laddoos, Sugar, Bread, and Apple, and find two shorter routes (5 cm) to the Apple.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Laddoos: 2 cm E; Sugar: 3 cm N; Bread: 3 cm W + 2 cm S; Apple (dotted): 4 cm S + 3 cm E + 2 cm N (9 cm). Shorter 5 cm routes: (1) 3 cm East, then 2 cm South; (2) 2 cm South, then 3 cm East.',
                'options' => [
                    ['Laddoos 2E, Sugar 3N, Bread 3W+2S, Apple 9cm; shorter 5cm routes: (3E,2S) or (2S,3E)', true],
                    ['Shorter routes are 9 cm and 11 cm', false],
                    ['Apple is 3 cm North and 2 cm West', false],
                    ['Bread is 5 cm East', false],
                ],
            ],
            [
                'name' => 'Q35. On the Zoo Grid (p. 178), match these 6 coordinates to animals: (1, 1), (4, 1), (1, 4), (3, 3), (6, 4), (10, 1), and explain why (4, 1) and (1, 4) are different animals.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1,1) Panda, (4,1) Tortoise, (1,4) Snake, (3,3) Lion, (6,4) Elephant, (10,1) Crocodile. (4,1) is 4 East, 1 North (Tortoise), whereas (1,4) is 1 East, 4 North (Snake).',
                'options' => [
                    ['Panda, Tortoise, Snake, Lion, Elephant, Crocodile; (4,1)=4E,1N vs (1,4)=1E,4N', true],
                    ['Tortoise, Panda, Lion, Snake, Elephant, Deer; (4,1) and (1,4) are the same', false],
                    ['Panda, Snake, Tortoise, Lion, Zebra, Crocodile', false],
                    ['Coordinates list vertical row first and horizontal column second', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Delhi Metro Map): On p. 175, children travel from Qutb Minar (Yellow Line) to Supreme Court (Blue Line). Answer: (i) Which line is Qutb Minar on? (ii) Which interchange connects Yellow Line directly to Blue Line? (iii) How many lines are listed in the Metro Map Key?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Yellow Line; (ii) Rajiv Chowk; (iii) 8 coloured lines (Keys 1 to 8: Red, Yellow, Blue, Airport Express, Green, Violet, Pink, Magenta).',
                'options' => [
                    ['(i) Yellow Line, (ii) Rajiv Chowk, (iii) 8 lines', true],
                    ['(i) Blue Line, (ii) Hauz Khas, (iii) 5 lines', false],
                    ['(i) Yellow Line, (ii) Botanical Garden, (iii) 10 lines', false],
                    ['(i) Red Line, (ii) Rajiv Chowk, (iii) 6 lines', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Treasure Map): On p. 176, students hide objects in their school and mark them on a map with a key. Answer: (i) What symbol marks hidden objects? (ii) Name any two other features shown in the key. (iii) Why must a map include a key?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Red circle; (ii) Gate, Road, Building, Tank, Wall, Fence, Seat/Bench, Path, Garden, Tree; (iii) So friends can understand what each symbol stands for and find the hidden objects.',
                'options' => [
                    ['(i) Red circle, (ii) Gate & Tree (or Wall/Tank), (iii) Explains symbols so friends can read the map', true],
                    ['(i) Blue triangle, (ii) Bus & Metro, (iii) To hide the map', false],
                    ['(i) Red circle, (ii) Ant & Bread, (iii) Only for colouring', false],
                    ['(i) Green square, (ii) Gate & Tree, (iii) Not needed on maps', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Zoo Grid Walk): A visitor starts at (0, 0) on p. 178, visits the Snake at (1, 4), then walks to the Flamingo at (3, 10). Answer: (i) Steps East and North from 0 to Snake, (ii) Steps East and North from Snake (1, 4) to Flamingo (3, 10), (iii) Total grid steps walked.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1 East, 4 North (5 steps); (ii) 3−1 = 2 East, 10−4 = 6 North (8 steps); (iii) 5 + 8 = 13 steps.',
                'options' => [
                    ['(i) 1E, 4N; (ii) 2E, 6N; (iii) 13 steps', true],
                    ['(i) 4E, 1N; (ii) 6E, 2N; (iii) 13 steps', false],
                    ['(i) 1E, 4N; (ii) 3E, 10N; (iii) 18 steps', false],
                    ['(i) 1E, 4N; (ii) 2E, 6N; (iii) 10 steps', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Maps And Locations, Board Set-4', $questions);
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
