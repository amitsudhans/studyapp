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

class Class5MathsChapter14MapsAndLocationsBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. Which instrument is mentioned in the Teacher’s Note (p. 171) for finding directions?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A compass is used for finding directions.',
                'options' => [
                    ['Compass', true],
                    ['Thermometer', false],
                    ['Weighing scale', false],
                    ['Stopwatch', false],
                ],
            ],
            [
                'name' => 'Q2. If North is at the top of a map, which direction is at the bottom?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'South is opposite to North, at the bottom of the map.',
                'options' => [
                    ['South', true],
                    ['East', false],
                    ['West', false],
                    ['North-East', false],
                ],
            ],
            [
                'name' => 'Q3. In the Bird Watching camp (p. 172), what colour is the tent south of the lake?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The clue states: "The tent south of the lake is yellow."',
                'options' => [
                    ['Yellow', true],
                    ['Blue', false],
                    ['Green', false],
                    ['Purple', false],
                ],
            ],
            [
                'name' => 'Q4. In the Map of a Room (p. 172), in which direction is the bed from the girl?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The bed is to the right (East / South-East) of the girl.',
                'options' => [
                    ['East (South-East)', true],
                    ['West', false],
                    ['North-West', false],
                    ['North', false],
                ],
            ],
            [
                'name' => 'Q5. On the Bus Route map (p. 174), which building is right next to Stop 1 (S1) on the north side of Hospital Road?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Hospital is on the north side of Hospital Road.',
                'options' => [
                    ['HOSPITAL', true],
                    ['Shopping Centre', false],
                    ['PARKING', false],
                    ['Ravi’s House', false],
                ],
            ],
            [
                'name' => 'Q6. On p. 174, which road is directly in front of the Shopping Centre and Stop 2 (S2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Market Road.',
                'options' => [
                    ['Market Road', true],
                    ['Hospital Road', false],
                    ['Park Road', false],
                    ['Station Road', false],
                ],
            ],
            [
                'name' => 'Q7. On p. 174, in which direction is Ravi’s House from Rohan’s House?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Ravi’s House is directly below (South of) Rohan’s House.',
                'options' => [
                    ['South', true],
                    ['North', false],
                    ['East', false],
                    ['West', false],
                ],
            ],
            [
                'name' => 'Q8. On the Delhi Metro Map (p. 175), which two lines meet at Hauz Khas?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Yellow Line and the Magenta Line intersect at Hauz Khas.',
                'options' => [
                    ['Yellow Line and Magenta Line', true],
                    ['Red Line and Green Line', false],
                    ['Blue Line and Green Line', false],
                    ['Airport Express and Red Line', false],
                ],
            ],
            [
                'name' => 'Q9. On the Delhi Metro Map (p. 175), which line connects Dwarka Sec 21 to Noida City Centre / Vaishali through Supreme Court?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Blue Line (Key 3).',
                'options' => [
                    ['Blue Line', true],
                    ['Yellow Line', false],
                    ['Violet Line', false],
                    ['Red Line', false],
                ],
            ],
            [
                'name' => 'Q10. On the School Map Key (p. 176), what does a small tree-cloud icon represent?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Tree.',
                'options' => [
                    ['Tree', true],
                    ['Tank', false],
                    ['Seat/Bench', false],
                    ['Gate', false],
                ],
            ],
            [
                'name' => 'Q11. In "Anthill in the Zoo" (p. 177), each side of one small grid square represents:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The scale at the top-right of p. 177 shows 1 cm × 1 cm.',
                'options' => [
                    ['1 cm', true],
                    ['5 cm', false],
                    ['10 cm', false],
                    ['1 m', false],
                ],
            ],
            [
                'name' => 'Q12. In "Anthill in the Zoo" (p. 177), what is the shortest grid distance from the ant to the apple?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 cm East + 2 cm South = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['9 cm', false],
                    ['7 cm', false],
                    ['3 cm', false],
                ],
            ],
            [
                'name' => 'Q13. On the Zoo Grid (p. 178), what is the position of the Tortoise?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(4, 1) — 4 steps East, 1 step North.',
                'options' => [
                    ['(4, 1)', true],
                    ['(1, 4)', false],
                    ['(1, 1)', false],
                    ['(6, 4)', false],
                ],
            ],
            [
                'name' => 'Q14. On the Zoo Grid (p. 178), which animal is at (10, 9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Zebra.',
                'options' => [
                    ['Zebra', true],
                    ['Giraffe', false],
                    ['Deer', false],
                    ['Flamingo', false],
                ],
            ],
            [
                'name' => 'Q15. On the Zoo Grid (p. 178), which animal is at (8, 9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Column 8, Row 9 has the Giraffe.',
                'options' => [
                    ['Giraffe', true],
                    ['Zebra', false],
                    ['Hippo', false],
                    ['Elephant', false],
                ],
            ],
            [
                'name' => 'Q16. On the Zoo Grid (p. 178), which two animals are in the 1st row (row = 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Panda (1, 1), Tortoise (4, 1), and Crocodile (10, 1) are all in Row 1.',
                'options' => [
                    ['Panda (1, 1) and Tortoise (4, 1)', true],
                    ['Snake (1, 4) and Elephant (6, 4)', false],
                    ['Lion (3, 3) and Monkey (11, 3)', false],
                    ['Flamingo (3, 10) and Zebra (10, 9)', false],
                ],
            ],
            [
                'name' => 'Q17. On the Zoo Grid (p. 178), which three animals are in the 10th column (column = 10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Crocodile (10, 1), Deer (10, 6), and Zebra (10, 9) are all in Column 10.',
                'options' => [
                    ['Crocodile, Deer, and Zebra', true],
                    ['Panda, Tortoise, and Snake', false],
                    ['Lion, Elephant, and Hippo', false],
                    ['Flamingo, Giraffe, and Monkey', false],
                ],
            ],
            [
                'name' => 'Q18. In "Anthill in the Zoo" (p. 177), to reach the bread, the ant crawls:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 cm West, then 2 cm South.',
                'options' => [
                    ['3 cm West, then 2 cm South', true],
                    ['2 cm East, then 3 cm South', false],
                    ['3 cm North, then 2 cm West', false],
                    ['4 cm South, then 3 cm East', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): On p. 178, the Panda is at (1, 1) and the Snake is at (1, 4). Reason (R): Both animals lie on the 1st vertical column, with the Snake 3 steps north of the Panda.',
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
                'name' => 'Q20. Assertion (A): On p. 174, Lali’s House is closer to Stop 2 (S2) than to Stop 1 (S1). Reason (R): Stop 1 (S1) is on Hospital Road in the northern part of the map, near Lali’s House.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (Lali’s House is closer to Stop 1), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. If Manu faces the rising Sun, which direction is behind him and which is to his left?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Behind him is West; to his left is North.',
                'options' => [
                    ['West behind him, North to his left', true],
                    ['North behind him, West to his left', false],
                    ['South behind him, North to his left', false],
                    ['West behind him, South to his left', false],
                ],
            ],
            [
                'name' => 'Q22. Name the two houses to the east of Jaideep’s house on p. 174.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Prem’s House and Raju’s House.',
                'options' => [
                    ['Prem’s House and Raju’s House', true],
                    ['Tinku’s House and Golu’s House', false],
                    ['Lali’s House and Rohan’s House', false],
                    ['Ravi’s House and Golu’s House', false],
                ],
            ],
            [
                'name' => 'Q23. Which two metro lines do the children use on the shortest route from Qutb Minar to Supreme Court (p. 175)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Yellow Line and Blue Line (changing at Rajiv Chowk).',
                'options' => [
                    ['Yellow Line and Blue Line', true],
                    ['Red Line and Green Line', false],
                    ['Pink Line and Magenta Line', false],
                    ['Violet Line and Airport Express Line', false],
                ],
            ],
            [
                'name' => 'Q24. On p. 177, how far and in which direction is the Sugar from the ant?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3 cm towards North.',
                'options' => [
                    ['3 cm towards North', true],
                    ['2 cm towards East', false],
                    ['3 cm towards West', false],
                    ['4 cm towards South', false],
                ],
            ],
            [
                'name' => 'Q25. On the Zoo Grid (p. 178), which animals are at (1, 4) and (6, 4)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1, 4) is Snake; (6, 4) is Elephant.',
                'options' => [
                    ['Snake and Elephant', true],
                    ['Tortoise and Lion', false],
                    ['Panda and Elephant', false],
                    ['Flamingo and Zebra', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. In the Bird Watching camp (p. 172), state the locations of the Blue, Green, Purple, and Yellow tents.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Blue: west of road; Green: closest to lake; Purple: north of green tent; Yellow: south of lake.',
                'options' => [
                    ['Blue: W of road; Green: near lake; Purple: N of green; Yellow: S of lake', true],
                    ['Blue: E of road; Green: S of lake; Purple: W of road; Yellow: near lake', false],
                    ['Green: W of road; Blue: near lake; Purple: S of lake; Yellow: N of green', false],
                    ['All 4 tents are west of the road', false],
                ],
            ],
            [
                'name' => 'Q27. On p. 174, trace a route from Ravi’s House to Children’s Park.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Go North past Rohan’s House and Lali’s House to Hospital Road, then turn right and go East along Hospital Road all the way to Children’s Park.',
                'options' => [
                    ['Go North to Hospital Road, then turn right (East) to Children’s Park', true],
                    ['Go South to Parking, then go West', false],
                    ['Go West off the map', false],
                    ['Go South to Market Road, then stay at Shopping Centre', false],
                ],
            ],
            [
                'name' => 'Q28. On the Delhi Metro Map (p. 175), name the interchange stations along the Yellow Line between Hauz Khas and Kashmere Gate.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Hauz Khas (Magenta), INA (Pink), Central Secretariat (Violet), Rajiv Chowk (Blue), New Delhi Stn. (Airport Express), Kashmere Gate (Red & Violet).',
                'options' => [
                    ['Hauz Khas, INA, Central Secretariat, Rajiv Chowk, New Delhi Stn., Kashmere Gate', true],
                    ['Mundka, Ashok Park, Janakpuri West', false],
                    ['Dwarka Sec 21, Airport, Noida City Centre', false],
                    ['Saket and Chhattarpur only', false],
                ],
            ],
            [
                'name' => 'Q29. On p. 177, compare the ant’s dotted path to the Apple (4 cm S, 3 cm E, 2 cm N) with the shortest grid path (3 cm E, 2 cm S). How much distance is saved?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Dotted path = 4 + 3 + 2 = 9 cm. Shortest path = 3 + 2 = 5 cm. Distance saved = 9 − 5 = 4 cm.',
                'options' => [
                    ['Dotted 9 cm vs Shortest 5 cm; 4 cm saved', true],
                    ['Dotted 7 cm vs Shortest 5 cm; 2 cm saved', false],
                    ['Dotted 9 cm vs Shortest 6 cm; 3 cm saved', false],
                    ['Both paths are 9 cm', false],
                ],
            ],
            [
                'name' => 'Q30. On the Zoo Grid (p. 178), find the coordinates of: (a) Lion, (b) Elephant, (c) Deer, (d) Monkey.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Lion (3, 3), Elephant (6, 4), Deer (10, 6), Monkey (11, 3).',
                'options' => [
                    ['Lion (3,3), Elephant (6,4), Deer (10,6), Monkey (11,3)', true],
                    ['Lion (3,3), Elephant (4,6), Deer (6,10), Monkey (3,11)', false],
                    ['Lion (4,1), Elephant (6,4), Deer (10,9), Monkey (11,3)', false],
                    ['Lion (3,3), Elephant (6,4), Deer (10,1), Monkey (11,11)', false],
                ],
            ],
            [
                'name' => 'Q31. On the Zoo Grid (p. 178), how far (in grid steps East and North) is the Zebra (10, 9) from the Panda (1, 1)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '10 − 1 = 9 steps East, and 9 − 1 = 8 steps North.',
                'options' => [
                    ['9 steps East and 8 steps North', true],
                    ['10 steps East and 9 steps North', false],
                    ['8 steps East and 9 steps North', false],
                    ['11 steps East and 10 steps North', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Explain how to find all four cardinal directions using the rising Sun (p. 171), and apply the compass rose to describe the positions of the Window, Cupboard, Bed, and Bedside table in the Room Map (p. 172).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Facing the rising Sun is East; behind is West; left hand is North; right hand is South. In the Room Map: Window is North, Cupboard is North-West, Bed is East/South-East, and Bedside table is South-East.',
                'options' => [
                    ['Rising Sun=East, behind=West, left=North, right=South; Window N, Cupboard NW, Bed E/SE, Table SE', true],
                    ['Rising Sun=West, behind=East; Window S, Cupboard E, Bed W', false],
                    ['Rising Sun=North; Window W, Cupboard N, Bed S', false],
                    ['All objects in the room are to the South', false],
                ],
            ],
            [
                'name' => 'Q33. On the Bus Route street map (p. 174), answer all 5 parts: (a) Bus route from Parking to S1 and S2; (b) Houses east of Jaideep’s house; (c) Route from Ravi’s house to Children’s Park; (d) Stop closer to Lali’s house; (e) Direction Prem moves to reach S2.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) North → right onto Hospital Rd (East) to S1 → right onto Park Rd (South) to S2. (b) Prem’s & Raju’s houses. (c) North to Hospital Rd, then East. (d) Stop 1 (S1). (e) South (then West).',
                'options' => [
                    ['S1 Hospital Rd (E), S2 Park Rd (S); Prem & Raju; N then E; S1; South', true],
                    ['S1 Market Rd (W), S2 Hospital Rd; Lali & Rohan; S then W; S2; North', false],
                    ['S1 Park Rd, S2 Market Rd; Tinku & Golu; E only; S1; East', false],
                    ['S1 Hospital Rd (W), S2 Park Rd (N); Prem & Raju; S2; North', false],
                ],
            ],
            [
                'name' => 'Q34. In "Anthill in the Zoo" (p. 177), state the distances and directions from the ant to all 4 food items (Laddoos, Sugar, Bread, Apple), and find the total distance if the ant visits Laddoos, returns to start, and then visits Sugar.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Laddoos: 2 cm East; Sugar: 3 cm North; Bread: 3 cm West + 2 cm South; Apple: 4 cm South + 3 cm East + 2 cm North (or 5 cm shortest). Laddoos + return + Sugar = 2 + 2 + 3 = 7 cm.',
                'options' => [
                    ['Laddoos 2E, Sugar 3N, Bread 3W+2S, Apple 4S+3E+2N; Laddoos+return+Sugar = 7 cm', true],
                    ['Laddoos 2W, Sugar 3S, Bread 3E+2N; Laddoos+return+Sugar = 5 cm', false],
                    ['Laddoos 3E, Sugar 2N, Bread 2W+3S; total = 10 cm', false],
                    ['Laddoos 2E, Sugar 3N, Bread 3W+2S; total = 4 cm', false],
                ],
            ],
            [
                'name' => 'Q35. On the Zoo Grid (p. 178), write the grid positions of Panda, Tortoise, Snake, Lion, Elephant, Flamingo, Giraffe, Zebra, Deer, and Crocodile.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Panda (1,1), Tortoise (4,1), Snake (1,4), Lion (3,3), Elephant (6,4), Flamingo (3,10), Giraffe (8,9), Zebra (10,9), Deer (10,6), Crocodile (10,1).',
                'options' => [
                    ['(1,1),(4,1),(1,4),(3,3),(6,4),(3,10),(8,9),(10,9),(10,6),(10,1)', true],
                    ['(1,1),(1,4),(4,1),(3,3),(4,6),(10,3),(9,8),(9,10),(6,10),(1,10)', false],
                    ['(1,1),(4,1),(1,4),(3,3),(6,4),(3,10),(8,9),(10,6),(10,9),(11,3)', false],
                    ['(0,0),(4,1),(1,4),(3,3),(6,4),(3,10),(8,9),(10,9),(10,6),(10,1)', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Delhi Metro Journey): Children travel from Qutb Minar (Yellow Line) to Supreme Court (Blue Line) on p. 175. Answer: (i) Which interchange connects Yellow Line directly to Blue Line? (ii) What does a double-circle symbol mean in the key? (iii) If they change at Hauz Khas to Magenta Line, which Blue Line interchange do they reach to the east?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Rajiv Chowk; (ii) Interchange Line station; (iii) Botanical Garden.',
                'options' => [
                    ['(i) Rajiv Chowk, (ii) Interchange station, (iii) Botanical Garden', true],
                    ['(i) Central Secretariat, (ii) Metro Station, (iii) Dwarka Sec 21', false],
                    ['(i) Kashmere Gate, (ii) Bus Stop, (iii) Mundka', false],
                    ['(i) Rajiv Chowk, (ii) Airport Line, (iii) Ashok Park', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Map Symbols): A school map (p. 176) uses symbols for Gate, Road, Building, Tank, Hidden Objects, Wall, Fence, Seat/Bench, Path, Garden, and Tree. Answer: (i) Which symbol marks hidden objects? (ii) Why are symbols used instead of full drawings? (iii) How is a Fence drawn differently from a Wall in the key?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Red circle; (ii) Symbols are simple, clear, and save space on a map; (iii) Fence is a line with cross-ticks, while Wall is a hatched/shaded strip.',
                'options' => [
                    ['(i) Red circle, (ii) Simple & saves space, (iii) Fence has cross-ticks vs hatched Wall', true],
                    ['(i) Blue square, (ii) To confuse readers, (iii) Both are identical', false],
                    ['(i) Green tree, (ii) Symbols take more space, (iii) Fence is a circle', false],
                    ['(i) Red circle, (ii) Only for decoration, (iii) Wall has no lines', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Zoo Walk): Starting at Panda (1, 1) on p. 178, a child walks to Tortoise (4, 1) and then to Elephant (6, 4). Answer: (i) Steps East from Panda to Tortoise, (ii) Steps East and North from Tortoise to Elephant, (iii) Total grid steps walked.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3 steps East; (ii) 2 steps East and 3 steps North; (iii) 3 + 2 + 3 = 8 steps.',
                'options' => [
                    ['(i) 3 East; (ii) 2 East, 3 North; (iii) 8 steps', true],
                    ['(i) 4 East; (ii) 6 East, 4 North; (iii) 14 steps', false],
                    ['(i) 3 East; (ii) 3 East, 2 North; (iii) 8 steps', false],
                    ['(i) 2 East; (ii) 2 East, 3 North; (iii) 7 steps', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Maps And Locations, Board Set-3', $questions);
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
