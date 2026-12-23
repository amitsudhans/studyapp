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

class Class5MathsChapter14MapsAndLocationsBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. Which bird is mentioned on p. 171 as flying from Siberia to Bharatpur Bird Sanctuary in Rajasthan?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Siberian Crane.',
                'options' => [
                    ['Siberian Crane', true],
                    ['Flamingo', false],
                    ['Peacock', false],
                    ['Penguin', false],
                ],
            ],
            [
                'name' => 'Q2. If you face West, which direction is directly behind you?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'East is opposite to West.',
                'options' => [
                    ['East', true],
                    ['North', false],
                    ['South', false],
                    ['North-West', false],
                ],
            ],
            [
                'name' => 'Q3. In the Bird Watching camp (p. 172), what colour is the tent west of the road?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Blue.',
                'options' => [
                    ['Blue', true],
                    ['Green', false],
                    ['Purple', false],
                    ['Yellow', false],
                ],
            ],
            [
                'name' => 'Q4. In the Bird Watching camp (p. 172), the purple tent is _____ of the green tent.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'North ("The tent north of the green tent is purple").',
                'options' => [
                    ['North', true],
                    ['South', false],
                    ['East', false],
                    ['West', false],
                ],
            ],
            [
                'name' => 'Q5. In the Map of a Room (p. 172), in which direction is the Window from the girl?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'North.',
                'options' => [
                    ['North', true],
                    ['South', false],
                    ['East', false],
                    ['West', false],
                ],
            ],
            [
                'name' => 'Q6. On p. 174, in which direction does the bus drive along Hospital Road to reach Stop 1 (S1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'East.',
                'options' => [
                    ['East', true],
                    ['West', false],
                    ['North', false],
                    ['South', false],
                ],
            ],
            [
                'name' => 'Q7. On p. 174, in which direction does the bus drive along Park Road towards Stop 2 (S2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'South.',
                'options' => [
                    ['South', true],
                    ['North', false],
                    ['East', false],
                    ['West', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 174, in which direction is Prem’s House from Jaideep’s House?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'East (and slightly North-East across Park Road).',
                'options' => [
                    ['East (North-East)', true],
                    ['West', false],
                    ['South-West', false],
                    ['North-West', false],
                ],
            ],
            [
                'name' => 'Q9. On the Delhi Metro Map (p. 175), what is the destination station on the Blue Line for the Zoo?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Supreme Court.',
                'options' => [
                    ['Supreme Court', true],
                    ['Qutb Minar', false],
                    ['Mundka', false],
                    ['Janakpuri West', false],
                ],
            ],
            [
                'name' => 'Q10. On the Delhi Metro Map (p. 175), which interchange connects the Yellow Line to the Magenta Line?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Hauz Khas.',
                'options' => [
                    ['Hauz Khas', true],
                    ['Rajiv Chowk', false],
                    ['Kashmere Gate', false],
                    ['Saket', false],
                ],
            ],
            [
                'name' => 'Q11. On the School Map Key (p. 176), what is shown as a small square/rectangle divided into two panes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Building.',
                'options' => [
                    ['Building', true],
                    ['Tree', false],
                    ['Tank', false],
                    ['Hidden Objects', false],
                ],
            ],
            [
                'name' => 'Q12. In "Anthill in the Zoo" (p. 177), how far and in which direction is the Sugar from the ant?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 cm North.',
                'options' => [
                    ['3 cm North', true],
                    ['2 cm East', false],
                    ['3 cm West', false],
                    ['4 cm South', false],
                ],
            ],
            [
                'name' => 'Q13. In "Anthill in the Zoo" (p. 177), what is the shortest grid distance from the ant to the Apple?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 cm East + 2 cm South = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['9 cm', false],
                    ['7 cm', false],
                    ['4 cm', false],
                ],
            ],
            [
                'name' => 'Q14. On the Zoo Grid (p. 178), which animal is at (3, 3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Lion.',
                'options' => [
                    ['Lion', true],
                    ['Elephant', false],
                    ['Snake', false],
                    ['Panda', false],
                ],
            ],
            [
                'name' => 'Q15. On the Zoo Grid (p. 178), which animal is at (10, 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Crocodile.',
                'options' => [
                    ['Crocodile', true],
                    ['Tortoise', false],
                    ['Deer', false],
                    ['Monkey', false],
                ],
            ],
            [
                'name' => 'Q16. On the Zoo Grid (p. 178), what is the position of the Zebra?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(10, 9).',
                'options' => [
                    ['(10, 9)', true],
                    ['(9, 10)', false],
                    ['(8, 9)', false],
                    ['(10, 6)', false],
                ],
            ],
            [
                'name' => 'Q17. On the Zoo Grid (p. 178), what is the position of the Snake?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1, 4).',
                'options' => [
                    ['(1, 4)', true],
                    ['(4, 1)', false],
                    ['(1, 1)', false],
                    ['(6, 4)', false],
                ],
            ],
            [
                'name' => 'Q18. On the Zoo Grid (p. 178), which two animals are both in the 9th row (row = 9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Giraffe (8, 9) and Zebra (10, 9).',
                'options' => [
                    ['Giraffe (8, 9) and Zebra (10, 9)', true],
                    ['Flamingo (3, 10) and Deer (10, 6)', false],
                    ['Elephant (6, 4) and Monkey (11, 3)', false],
                    ['Panda (1, 1) and Tortoise (4, 1)', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): On p. 174, Stop 1 (S1) is closer to Golu’s House than Stop 2 (S2). Reason (R): Golu’s House is right on Hospital Road next to Stop 1 (S1).',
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
                'name' => 'Q20. Assertion (A): On p. 175, Qutb Minar and Supreme Court are on the same metro line. Reason (R): Qutb Minar is on the Yellow Line, while Supreme Court is on the Blue Line.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (they are on different lines, requiring an interchange), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. When Manu faces the rising Sun (East), what direction is to his right and what direction is behind him?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Right hand: South; Behind him: West.',
                'options' => [
                    ['South to his right, West behind him', true],
                    ['North to his right, West behind him', false],
                    ['South to his right, North behind him', false],
                    ['West to his right, South behind him', false],
                ],
            ],
            [
                'name' => 'Q22. On p. 174, name the three roads labelled on the street map.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Hospital Road, Park Road, and Market Road.',
                'options' => [
                    ['Hospital Road, Park Road, and Market Road', true],
                    ['School Road, Zoo Road, and Metro Road', false],
                    ['North Road, South Road, and East Road', false],
                    ['Main Road and Station Road only', false],
                ],
            ],
            [
                'name' => 'Q23. On p. 175, which interchange station directly connects the Yellow Line to the Blue Line?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Rajiv Chowk.',
                'options' => [
                    ['Rajiv Chowk', true],
                    ['Hauz Khas', false],
                    ['Qutb Minar', false],
                    ['Mundka', false],
                ],
            ],
            [
                'name' => 'Q24. On p. 177, state the distance and direction from the ant to the Bread.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3 cm West, then 2 cm South (5 cm total).',
                'options' => [
                    ['3 cm West, then 2 cm South', true],
                    ['2 cm East, then 3 cm North', false],
                    ['4 cm South, then 3 cm East', false],
                    ['3 cm North, then 2 cm West', false],
                ],
            ],
            [
                'name' => 'Q25. On the Zoo Grid (p. 178), write the positions of the Flamingo and the Giraffe.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Flamingo: (3, 10); Giraffe: (8, 9).',
                'options' => [
                    ['Flamingo (3, 10) and Giraffe (8, 9)', true],
                    ['Flamingo (10, 3) and Giraffe (9, 8)', false],
                    ['Flamingo (3, 10) and Giraffe (10, 9)', false],
                    ['Flamingo (6, 4) and Giraffe (8, 9)', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. On the Bird Watching map (p. 172), list the 4 tents and their colours, plus where the 5th tent should be drawn.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Blue (west of road), Green (closest to lake), Purple (north of green), Yellow (south of lake); 5th tent drawn east of the lake.',
                'options' => [
                    ['Blue (W of road), Green (near lake), Purple (N of green), Yellow (S of lake); 5th E of lake', true],
                    ['Green (W of road), Blue (near lake), Yellow (N of green), Purple (S of lake)', false],
                    ['Blue (E of road), Green (S of lake), Purple (W of road), Yellow (near lake)', false],
                    ['Only 3 tents are on the map', false],
                ],
            ],
            [
                'name' => 'Q27. On p. 174, answer: (a) Which houses are east of Jaideep’s House? (b) Which stop is closer to Lali’s House? (c) Which direction does Prem move to reach Stop 2?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Prem’s House and Raju’s House; (b) Stop 1 (S1); (c) South (then West).',
                'options' => [
                    ['(a) Prem’s & Raju’s Houses, (b) Stop 1 (S1), (c) South', true],
                    ['(a) Tinku’s & Golu’s Houses, (b) Stop 2 (S2), (c) North', false],
                    ['(a) Lali’s & Rohan’s Houses, (b) Stop 1 (S1), (c) East', false],
                    ['(a) Prem’s & Raju’s Houses, (b) Stop 2 (S2), (c) North', false],
                ],
            ],
            [
                'name' => 'Q28. On the Delhi Metro Map (p. 175), explain Lali’s route from Qutb Minar via Hauz Khas (Magenta Line) and state where they must change to reach Supreme Court.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Take Yellow Line from Qutb Minar to Hauz Khas, change to Magenta Line going east to Botanical Garden, then change to Blue Line to reach Supreme Court.',
                'options' => [
                    ['Yellow → Hauz Khas → Magenta Line → Botanical Garden → Blue Line to Supreme Court', true],
                    ['Yellow → Hauz Khas → Red Line → Supreme Court', false],
                    ['Magenta Line directly from Qutb Minar to Supreme Court', false],
                    ['Yellow → Kashmere Gate → Green Line → Supreme Court', false],
                ],
            ],
            [
                'name' => 'Q29. In "Anthill in the Zoo" (p. 177), find the total distance of the dotted path to the Apple and compare it with the shortest path to the Apple.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Dotted path = 4 + 3 + 2 = 9 cm; shortest grid path = 3 + 2 = 5 cm (4 cm shorter).',
                'options' => [
                    ['Dotted path = 9 cm; shortest path = 5 cm (4 cm shorter)', true],
                    ['Dotted path = 7 cm; shortest path = 5 cm (2 cm shorter)', false],
                    ['Dotted path = 9 cm; shortest path = 6 cm (3 cm shorter)', false],
                    ['Both paths are 5 cm', false],
                ],
            ],
            [
                'name' => 'Q30. On the Zoo Grid (p. 178), identify the animals at: (a) (1, 1), (b) (4, 1), (c) (1, 4), (d) (6, 4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Panda, Tortoise, Snake, Elephant.',
                'options' => [
                    ['Panda, Tortoise, Snake, Elephant', true],
                    ['Panda, Snake, Tortoise, Lion', false],
                    ['Tortoise, Panda, Elephant, Snake', false],
                    ['Lion, Tortoise, Snake, Zebra', false],
                ],
            ],
            [
                'name' => 'Q31. On the Zoo Grid (p. 178), how many steps East and North is the Monkey (11, 3) from the Panda (1, 1)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '11 − 1 = 10 steps East, and 3 − 1 = 2 steps North.',
                'options' => [
                    ['10 steps East and 2 steps North', true],
                    ['11 steps East and 3 steps North', false],
                    ['2 steps East and 10 steps North', false],
                    ['9 steps East and 3 steps North', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. On the Map of a Room (p. 172) and Bus Route (p. 174): (a) State directions of Window, Cupboard, and Bedside table from the girl; (b) Describe the bus route from Parking to Stop 1 and Stop 2.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Window: North; Cupboard: North-West; Bedside table: South-East. (b) Bus goes North from Parking, turns right onto Hospital Road (East) to S1, then right onto Park Road (South) to S2.',
                'options' => [
                    ['Window N, Cupboard NW, Table SE; Bus: N → Hospital Rd (E) S1 → Park Rd (S) S2', true],
                    ['Window S, Cupboard E, Table NW; Bus: S → Market Rd (W) S1', false],
                    ['Window E, Cupboard S, Table N; Bus goes West only', false],
                    ['Window N, Cupboard SE, Table NW; Bus: N → Park Rd S2', false],
                ],
            ],
            [
                'name' => 'Q33. On the Delhi Metro Map (pp. 175–176), compare the two routes from Qutb Minar to Supreme Court: (1) via Rajiv Chowk, and (2) via Hauz Khas (Lali’s route). State the lines and interchange stations for each, and identify which is better.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Route 1: Yellow Line to Rajiv Chowk, then Blue Line to Supreme Court (1 interchange, fewer stations). Route 2: Yellow Line to Hauz Khas, Magenta Line to Botanical Garden, then Blue Line to Supreme Court (2 interchanges, longer). Route 1 (via Rajiv Chowk) is better.',
                'options' => [
                    ['Via Rajiv Chowk (Yellow→Blue, 1 change) is shorter & better than via Hauz Khas & Botanical Garden (2 changes)', true],
                    ['Via Hauz Khas & Botanical Garden is shorter with fewer changes', false],
                    ['Both routes require 3 interchanges', false],
                    ['Direct Yellow Line reaches Supreme Court without changing', false],
                ],
            ],
            [
                'name' => 'Q34. In "Anthill in the Zoo" (p. 177), list the exact distance and direction instructions to Laddoos, Sugar, Bread, and Apple, and find the total distance of all four dotted paths.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Laddoos: 2 cm East (2 cm); Sugar: 3 cm North (3 cm); Bread: 3 cm West + 2 cm South (5 cm); Apple: 4 cm South + 3 cm East + 2 cm North (9 cm). Total dotted distance = 2 + 3 + 5 + 9 = 19 cm.',
                'options' => [
                    ['Laddoos 2cm, Sugar 3cm, Bread 5cm, Apple 9cm; Total = 19 cm', true],
                    ['Laddoos 2cm, Sugar 3cm, Bread 5cm, Apple 5cm; Total = 15 cm', false],
                    ['Laddoos 3cm, Sugar 2cm, Bread 4cm, Apple 9cm; Total = 18 cm', false],
                    ['Laddoos 2cm, Sugar 3cm, Bread 6cm, Apple 8cm; Total = 19 cm', false],
                ],
            ],
            [
                'name' => 'Q35. On the Zoo Grid (p. 178), write the coordinates of: (a) Panda, (b) Tortoise, (c) Snake, (d) Lion, (e) Elephant, (f) Flamingo, (g) Giraffe, (h) Zebra, (i) Deer, (j) Crocodile, and state the rule for reading coordinates.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Rule: First move horizontally East (column), then vertically North (row). Coordinates: Panda (1,1), Tortoise (4,1), Snake (1,4), Lion (3,3), Elephant (6,4), Flamingo (3,10), Giraffe (8,9), Zebra (10,9), Deer (10,6), Crocodile (10,1).',
                'options' => [
                    ['Horizontal first, vertical second: (1,1),(4,1),(1,4),(3,3),(6,4),(3,10),(8,9),(10,9),(10,6),(10,1)', true],
                    ['Vertical first, horizontal second: (1,1),(1,4),(4,1),(3,3),(4,6),(10,3),(9,8),(9,10),(6,10),(1,10)', false],
                    ['Horizontal first: (1,1),(4,1),(1,4),(3,3),(6,4),(3,10),(8,9),(10,6),(10,9),(11,3)', false],
                    ['Horizontal first: (0,0),(4,1),(1,4),(3,3),(6,4),(3,10),(8,9),(10,9),(10,6),(10,1)', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Finding Directions): Manu faces the rising Sun in the morning (p. 171). Answer: (i) Which direction is he facing? (ii) Which direction is to his left? (iii) If he turns right from East, which direction will he face?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) East; (ii) North; (iii) South.',
                'options' => [
                    ['(i) East, (ii) North, (iii) South', true],
                    ['(i) West, (ii) South, (iii) North', false],
                    ['(i) East, (ii) South, (iii) North', false],
                    ['(i) North, (ii) West, (iii) East', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Bus Route): On p. 174, Ravi lives at Ravi’s House and Golu at Golu’s House. Answer: (i) Which road is south of the Basketball Court? (ii) Which stop is closest to Golu’s House? (iii) In which direction does Ravi walk to reach Hospital Road?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Market Road; (ii) Stop 1 (S1); (iii) North.',
                'options' => [
                    ['(i) Market Road, (ii) Stop 1 (S1), (iii) North', true],
                    ['(i) Hospital Road, (ii) Stop 2 (S2), (iii) South', false],
                    ['(i) Park Road, (ii) Stop 1 (S1), (iii) East', false],
                    ['(i) Market Road, (ii) Stop 2 (S2), (iii) West', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Zoo Grid Coordinates): On p. 178, children find animals on the 12×12 zoo grid. Answer: (i) Which animal is at (10, 6)? (ii) Which animal is at (11, 3)? (iii) Which animal is at (6, 4)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Deer; (ii) Monkey; (iii) Elephant.',
                'options' => [
                    ['(i) Deer, (ii) Monkey, (iii) Elephant', true],
                    ['(i) Zebra, (ii) Crocodile, (iii) Lion', false],
                    ['(i) Deer, (ii) Flamingo, (iii) Tortoise', false],
                    ['(i) Giraffe, (ii) Monkey, (iii) Snake', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Maps And Locations, Board Set-5', $questions);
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
