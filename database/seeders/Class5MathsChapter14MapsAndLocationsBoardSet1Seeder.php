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

class Class5MathsChapter14MapsAndLocationsBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. Manu is facing the rising Sun. Which direction is he facing?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Sun rises in the East, so Manu is facing East.',
                'options' => [
                    ['East', true],
                    ['West', false],
                    ['North', false],
                    ['South', false],
                ],
            ],
            [
                'name' => 'Q2. While Manu faces the rising Sun (East), which direction does his left hand point to?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When facing East, your left hand points North and your right hand points South.',
                'options' => [
                    ['North', true],
                    ['South', false],
                    ['West', false],
                    ['East', false],
                ],
            ],
            [
                'name' => 'Q3. Siberian Cranes migrate from Siberia to which bird sanctuary in Rajasthan mentioned on p. 171?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Bharatpur Bird Sanctuary in Rajasthan.',
                'options' => [
                    ['Bharatpur Bird Sanctuary', true],
                    ['Jim Corbett Park', false],
                    ['Kaziranga Sanctuary', false],
                    ['Sundarbans Park', false],
                ],
            ],
            [
                'name' => 'Q4. In the Bird Watching camp (p. 172), what colour is the tent to the west of the road?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The clue states: "The tent to the west of the road is blue."',
                'options' => [
                    ['Blue', true],
                    ['Green', false],
                    ['Purple', false],
                    ['Yellow', false],
                ],
            ],
            [
                'name' => 'Q5. In the Bird Watching camp (p. 172), which tent is closest to the lake?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The clue states: "The tent closest to the lake is green."',
                'options' => [
                    ['Green tent', true],
                    ['Blue tent', false],
                    ['Purple tent', false],
                    ['Yellow tent', false],
                ],
            ],
            [
                'name' => 'Q6. In the Map of a Room (p. 172), in which direction is the window from the girl?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Using the compass rose (N up), the window is on the North wall behind the desk.',
                'options' => [
                    ['North', true],
                    ['South', false],
                    ['East', false],
                    ['West', false],
                ],
            ],
            [
                'name' => 'Q7. On the Bus Route map (p. 174), the bus starts from the parking area, goes north, and turns right onto which road?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The bus turns right onto Hospital Road driving East towards Stop 1 (S1).',
                'options' => [
                    ['Hospital Road', true],
                    ['Park Road', false],
                    ['Market Road', false],
                    ['Metro Road', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 174, whose houses are situated to the east of Jaideep’s house?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Prem’s House and Raju’s House are to the east of Jaideep’s House across Park Road.',
                'options' => [
                    ['Prem’s House and Raju’s House', true],
                    ['Lali’s House and Rohan’s House', false],
                    ['Tinku’s House and Golu’s House', false],
                    ['Ravi’s House and Rohan’s House', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 174, which bus stop is closer to Lali’s house?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Stop 1 (S1) on Hospital Road is much closer to Lali’s house than Stop 2 (S2).',
                'options' => [
                    ['Stop 1 (S1)', true],
                    ['Stop 2 (S2)', false],
                    ['Both are at the same distance', false],
                    ['Neither stop is on the map', false],
                ],
            ],
            [
                'name' => 'Q10. On the Delhi Metro Map (p. 175), Qutb Minar station is on which line?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Qutb Minar metro station is on the Yellow Line.',
                'options' => [
                    ['Yellow Line', true],
                    ['Blue Line', false],
                    ['Red Line', false],
                    ['Magenta Line', false],
                ],
            ],
            [
                'name' => 'Q11. On the Delhi Metro Map (p. 175), Supreme Court metro station (for the zoo) is on which line?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Supreme Court metro station is on the Blue Line.',
                'options' => [
                    ['Blue Line', true],
                    ['Yellow Line', false],
                    ['Green Line', false],
                    ['Pink Line', false],
                ],
            ],
            [
                'name' => 'Q12. On the Delhi Metro Map (p. 175), which symbol represents an Interchange station?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Key 10 shows a double/paired coloured circle for an Interchange Line station.',
                'options' => [
                    ['Double/paired coloured circle (Key 10)', true],
                    ['Single plain circle (Key 9)', false],
                    ['Red triangle', false],
                    ['Black square', false],
                ],
            ],
            [
                'name' => 'Q13. In "Anthill in the Zoo" (p. 177), how far and in which direction must the ant crawl to reach the sugar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Counting 3 squares up from the ant: 3 cm towards North.',
                'options' => [
                    ['3 cm towards North', true],
                    ['2 cm towards East', false],
                    ['3 cm towards West', false],
                    ['4 cm towards South', false],
                ],
            ],
            [
                'name' => 'Q14. In "Locating the Animals in the Zoo" (p. 178), what is the rule for writing a grid position?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'First move horizontally (East / column) from 0, and then vertically (North / row).',
                'options' => [
                    ['First horizontally from 0, then vertically', true],
                    ['First vertically from 0, then horizontally', false],
                    ['Always start from the top-right corner', false],
                    ['Count only diagonal steps', false],
                ],
            ],
            [
                'name' => 'Q15. On the Zoo Grid (p. 178), which animal is located at (1, 4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Column 1, Row 4 has the Snake.',
                'options' => [
                    ['Snake', true],
                    ['Panda', false],
                    ['Tortoise', false],
                    ['Elephant', false],
                ],
            ],
            [
                'name' => 'Q16. On the Zoo Grid (p. 178), which animal is at (6, 4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Column 6, Row 4 has the Elephant.',
                'options' => [
                    ['Elephant', true],
                    ['Lion', false],
                    ['Flamingo', false],
                    ['Zebra', false],
                ],
            ],
            [
                'name' => 'Q17. On the Zoo Grid (p. 178), what is the position of the Lion?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Lion is at column 3, row 3 → (3, 3).',
                'options' => [
                    ['(3, 3)', true],
                    ['(4, 1)', false],
                    ['(6, 4)', false],
                    ['(1, 1)', false],
                ],
            ],
            [
                'name' => 'Q18. On the Zoo Grid (p. 178), what is the position of the Crocodile?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Crocodile is at column 10, row 1 → (10, 1).',
                'options' => [
                    ['(10, 1)', true],
                    ['(1, 10)', false],
                    ['(10, 6)', false],
                    ['(11, 3)', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): On the Zoo Grid (p. 178), the Tortoise is at (4, 1) and NOT at (1, 4). Reason (R): We write the horizontal (column) number first and the vertical (row) number second.',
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
                'name' => 'Q20. Assertion (A): When Manu faces the rising Sun (East), West is to his right. Reason (R): West is the direction opposite to East, directly behind Manu.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (South is to his right, while West is behind him), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Name the four cardinal directions shown on the compass rose on p. 171.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'North (N), South (S), East (E), and West (W).',
                'options' => [
                    ['North, South, East, and West', true],
                    ['Up, Down, Left, and Right', false],
                    ['Front, Back, Side, and Top', false],
                    ['North and South only', false],
                ],
            ],
            [
                'name' => 'Q22. In the Bird Watching camp (p. 172), what colour are the tent north of the green tent and the tent south of the lake?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Purple (north of green tent) and Yellow (south of the lake).',
                'options' => [
                    ['Purple and Yellow', true],
                    ['Blue and Green', false],
                    ['Green and Purple', false],
                    ['Blue and Yellow', false],
                ],
            ],
            [
                'name' => 'Q23. On the Bus Route (p. 174), in which direction must Prem move from Prem’s House to reach Stop 2?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Prem moves South along Park Road (and then West onto Market Road) to reach Stop 2.',
                'options' => [
                    ['South (then West on Market Road)', true],
                    ['North (then East on Hospital Road)', false],
                    ['East only', false],
                    ['North-East', false],
                ],
            ],
            [
                'name' => 'Q24. On the Zoo Grid (p. 178), which animals are at (3, 10) and (10, 9)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(3, 10) is Flamingo; (10, 9) is Zebra.',
                'options' => [
                    ['Flamingo and Zebra', true],
                    ['Elephant and Deer', false],
                    ['Lion and Crocodile', false],
                    ['Panda and Tortoise', false],
                ],
            ],
            [
                'name' => 'Q25. On the School Map Key (p. 176), what does a red circle represent?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Hidden Objects.',
                'options' => [
                    ['Hidden Objects', true],
                    ['Tree', false],
                    ['Gate', false],
                    ['Water Tank', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Manu faces the rising Sun in the morning. Complete the four directions relative to him: facing _____, left hand _____, right hand _____, behind him _____.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Facing: East; Left hand: North; Right hand: South; Behind him: West.',
                'options' => [
                    ['Facing East, Left North, Right South, Behind West', true],
                    ['Facing West, Left South, Right North, Behind East', false],
                    ['Facing North, Left West, Right East, Behind South', false],
                    ['Facing East, Left South, Right North, Behind West', false],
                ],
            ],
            [
                'name' => 'Q27. Describe the bus route from PARKING to Stop 1 (S1) and then to Stop 2 (S2) on p. 174.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Start from Parking, go North, turn right onto Hospital Road driving East to reach Stop 1 (S1). Then turn right onto Park Road driving South (and right onto Market Road) to reach Stop 2 (S2).',
                'options' => [
                    ['North → right onto Hospital Rd (East) to S1 → right onto Park Rd (South) to S2', true],
                    ['South → left onto Market Rd (West) to S1 → left onto Hospital Rd to S2', false],
                    ['East → left onto Park Rd (North) to S1 → straight to S2', false],
                    ['North → left onto Hospital Rd (West) to S1 → right to S2', false],
                ],
            ],
            [
                'name' => 'Q28. On the Delhi Metro Map (p. 175), trace the shortest route (with fewest stations and only 1 interchange) from Qutb Minar to Supreme Court.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Take the Yellow Line north from Qutb Minar to Rajiv Chowk, interchange to the Blue Line going east/south-east, and get off at Supreme Court.',
                'options' => [
                    ['Yellow Line from Qutb Minar to Rajiv Chowk, then Blue Line to Supreme Court', true],
                    ['Red Line from Qutb Minar to Dilshad Garden, then Green Line', false],
                    ['Blue Line directly from Qutb Minar to Supreme Court', false],
                    ['Green Line from Mundka to Ashok Park', false],
                ],
            ],
            [
                'name' => 'Q29. In "Anthill in the Zoo" (p. 177), state the ant’s path and total distance to reach the bread.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Crawl 3 cm in the West direction, then 2 cm in the South direction (total = 5 cm).',
                'options' => [
                    ['3 cm West, then 2 cm South (total 5 cm)', true],
                    ['2 cm East, then 3 cm North (total 5 cm)', false],
                    ['4 cm South, then 3 cm East (total 7 cm)', false],
                    ['2 cm West, then 3 cm South (total 5 cm)', false],
                ],
            ],
            [
                'name' => 'Q30. Write the grid positions (p. 178) of: (a) Panda, (b) Tortoise, (c) Elephant, and (d) Monkey.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Panda: (1, 1); Tortoise: (4, 1); Elephant: (6, 4); Monkey: (11, 3).',
                'options' => [
                    ['Panda (1,1), Tortoise (4,1), Elephant (6,4), Monkey (11,3)', true],
                    ['Panda (1,1), Tortoise (1,4), Elephant (4,6), Monkey (3,11)', false],
                    ['Panda (2,2), Tortoise (4,1), Elephant (6,4), Monkey (10,3)', false],
                    ['Panda (1,1), Tortoise (4,1), Elephant (6,6), Monkey (11,3)', false],
                ],
            ],
            [
                'name' => 'Q31. Why is a map key (legend) important on a school map (p. 176) and on the Delhi Metro map (p. 175)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A key explains what each symbol, colour, or line represents (e.g., Gate, Tree, Hidden Objects, or Yellow/Blue Metro Lines and Interchange stations), so anyone can read the map accurately.',
                'options' => [
                    ['It explains what each symbol, colour, and line represents so readers can navigate accurately', true],
                    ['It is only for decorating the border', false],
                    ['It hides the names of all places', false],
                    ['It replaces all directions (N, S, E, W)', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. In "Anthill in the Zoo" (p. 177), give the exact dotted-line distance and direction instructions from the ant to: (a) Laddoos, (b) Sugar, (c) Bread, and (d) Apple, and state the shortest possible distance to the Apple.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Laddoos: 2 cm East. (b) Sugar: 3 cm North. (c) Bread: 3 cm West, then 2 cm South. (d) Apple: 4 cm South, 3 cm East, 2 cm North (9 cm). Shortest grid route to Apple (3 cm E, 2 cm S) = 5 cm.',
                'options' => [
                    ['Laddoos: 2cm E; Sugar: 3cm N; Bread: 3cm W, 2cm S; Apple: 4cm S, 3cm E, 2cm N (shortest 5 cm)', true],
                    ['Laddoos: 3cm E; Sugar: 2cm N; Bread: 2cm W, 3cm S; Apple: 5cm S (shortest 3 cm)', false],
                    ['Laddoos: 2cm W; Sugar: 3cm S; Bread: 3cm E, 2cm N; Apple: 9 cm (shortest 9 cm)', false],
                    ['Laddoos: 2cm E; Sugar: 4cm N; Bread: 3cm W, 2cm S; Apple: 4cm S, 3cm E, 2cm N', false],
                ],
            ],
            [
                'name' => 'Q33. On the Zoo Grid (p. 178), locate the animals at: (a) (11, 3), (b) (6, 4), (c) (3, 10), (d) (10, 9), and write the coordinates of: (e) Lion, (f) Deer, (g) Panda, (h) Crocodile.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Monkey, (b) Elephant, (c) Flamingo, (d) Zebra; (e) Lion (3,3), (f) Deer (10,6), (g) Panda (1,1), (h) Crocodile (10,1).',
                'options' => [
                    ['Monkey, Elephant, Flamingo, Zebra; Lion (3,3), Deer (10,6), Panda (1,1), Crocodile (10,1)', true],
                    ['Zebra, Elephant, Flamingo, Monkey; Lion (3,3), Deer (6,10), Panda (1,1), Crocodile (1,10)', false],
                    ['Monkey, Lion, Flamingo, Giraffe; Lion (4,3), Deer (10,6), Panda (1,1), Crocodile (10,1)', false],
                    ['Elephant, Monkey, Zebra, Flamingo; Lion (3,3), Deer (10,6), Panda (4,1), Crocodile (10,1)', false],
                ],
            ],
            [
                'name' => 'Q34. Study the Delhi Metro Map (pp. 175–176): Lali suggests taking the Yellow Line from Qutb Minar and changing at Hauz Khas to the Magenta Line. Where must the children change again to reach Supreme Court on the Blue Line? Compare this with the direct Yellow-to-Blue route via Rajiv Chowk.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'From Hauz Khas on the Magenta Line, going east reaches Botanical Garden (interchange to Blue Line towards Supreme Court) — or via Kalkaji Mandir (Violet Line) to Mandi House (Blue Line). However, staying on the Yellow Line to Rajiv Chowk and switching once to the Blue Line has fewer stations and only 1 interchange.',
                'options' => [
                    ['Change at Botanical Garden (to Blue Line); Rajiv Chowk route has fewer stations & only 1 change', true],
                    ['Change at Mundka (to Green Line); Magenta route is shorter', false],
                    ['No change is needed from Magenta Line to Supreme Court', false],
                    ['Change at Dwarka Sec 21; both routes have equal stations', false],
                ],
            ],
            [
                'name' => 'Q35. Using the Bird Watching camp clues (p. 172), match all 4 tents to their colours (Blue, Green, Purple, Yellow) and describe where the 5th tent should be drawn.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'West of the road: Blue; Closest to the lake: Green; North of the green tent: Purple; South of the lake: Yellow. Draw the 5th tent to the East (right) of the lake.',
                'options' => [
                    ['West of road: Blue; Closest to lake: Green; North of green: Purple; South of lake: Yellow; 5th East of lake', true],
                    ['West of road: Green; Closest to lake: Blue; North of green: Yellow; South of lake: Purple', false],
                    ['West of road: Blue; Closest to lake: Purple; North of green: Green; South of lake: Yellow', false],
                    ['West of road: Yellow; Closest to lake: Green; North of green: Purple; 5th West of lake', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (School Bus & Street Map): On p. 174, the school bus leaves PARKING at 8:00 a.m. to pick up students at Stop 1 (S1) and Stop 2 (S2). Answer: (i) Which road is Stop 1 on? (ii) Whose houses are east of Jaideep’s house? (iii) If Golu is at Golu’s House, which stop is closest to him?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Hospital Road; (ii) Prem’s House and Raju’s House; (iii) Stop 1 (S1), right near Golu’s House on Hospital Road.',
                'options' => [
                    ['(i) Hospital Road, (ii) Prem’s & Raju’s Houses, (iii) Stop 1 (S1)', true],
                    ['(i) Market Road, (ii) Lali’s & Rohan’s Houses, (iii) Stop 2 (S2)', false],
                    ['(i) Park Road, (ii) Prem’s & Raju’s Houses, (iii) Stop 2 (S2)', false],
                    ['(i) Hospital Road, (ii) Tinku’s & Ravi’s Houses, (iii) Stop 1 (S1)', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Ant’s Food Grid): On p. 177, an ant collects Laddoos (2 cm East), Sugar (3 cm North), Bread (3 cm West, 2 cm South), and Apple (dotted path: 4 cm South, 3 cm East, 2 cm North). Answer: (i) Total distance along the dotted path to the Apple, (ii) Shortest grid distance to the Apple, (iii) How much distance is saved by the shortest route?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 + 3 + 2 = 9 cm; (ii) 3 cm East + 2 cm South = 5 cm; (iii) 9 − 5 = 4 cm saved.',
                'options' => [
                    ['(i) 9 cm, (ii) 5 cm, (iii) 4 cm saved', true],
                    ['(i) 9 cm, (ii) 7 cm, (iii) 2 cm saved', false],
                    ['(i) 7 cm, (ii) 5 cm, (iii) 2 cm saved', false],
                    ['(i) 9 cm, (ii) 6 cm, (iii) 3 cm saved', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Zoo Grid Coordinates): On p. 178, children locate animals using (column, row). Answer: (i) Coordinates of Panda and Tortoise, (ii) Animal at (6, 4), (iii) Animal at (1, 4).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Panda (1, 1) and Tortoise (4, 1); (ii) Elephant; (iii) Snake.',
                'options' => [
                    ['(i) (1, 1) & (4, 1), (ii) Elephant, (iii) Snake', true],
                    ['(i) (1, 1) & (1, 4), (ii) Lion, (iii) Tortoise', false],
                    ['(i) (4, 1) & (1, 1), (ii) Elephant, (iii) Flamingo', false],
                    ['(i) (1, 1) & (4, 1), (ii) Zebra, (iii) Snake', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Maps And Locations, Board Set-1', $questions);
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
