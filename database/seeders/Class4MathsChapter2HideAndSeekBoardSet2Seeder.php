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

class Class4MathsChapter2HideAndSeekBoardSet2Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 4', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 2: Hide and Seek', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1–Q18) & Assertion–Reason (Q19–Q20)
            [
                'name' => 'Q1. In Scene 1 of "Hide and Seek", who says "Jagat, all of you go and hide. I will find you."?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rani is the seeker in the Hide and Seek game.',
                'options' => [
                    ['Rani', true],
                    ['Mini', false],
                    ['Bholu', false],
                    ['Jagat', false],
                ],
            ],
            [
                'name' => 'Q2. Which of the following is NOT one of the three main views discussed in the chapter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The three main views discussed are top view, front view, and side view (not "corner-only view").',
                'options' => [
                    ['Diagonal view', true],
                    ['Top view', false],
                    ['Front view', false],
                    ['Side view', false],
                ],
            ],
            [
                'name' => 'Q3. Who drew the side view (small rectangle) of the brick on page 25?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rani\'s drawing shows the side view (smaller end rectangle) of the brick.',
                'options' => [
                    ['Rani', true],
                    ['Bholu', false],
                    ['Mini', false],
                    ['Jagat', false],
                ],
            ],
            [
                'name' => 'Q4. Which view of a pair of slippers (chappals) is shown on page 26?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Looking straight down at a slipper shows its sole and Y-strap from the top view.',
                'options' => [
                    ['Top view', true],
                    ['Front view', false],
                    ['Side view', false],
                    ['Back view', false],
                ],
            ],
            [
                'name' => 'Q5. Which view of a sofa is shown on page 26?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The sofa is drawn facing forward, showing its cushions and armrests in the front view.',
                'options' => [
                    ['Front view', true],
                    ['Top view', false],
                    ['Bottom view', false],
                    ['Side view', false],
                ],
            ],
            [
                'name' => 'Q6. Which view of a hexagonal pencil is shown on page 26 as a hexagon with a circle and dot in the middle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Looking straight down at the sharpened tip of a hexagonal pencil shows the top view.',
                'options' => [
                    ['Top view', true],
                    ['Side view', false],
                    ['Front view', false],
                    ['Back view', false],
                ],
            ],
            [
                'name' => 'Q7. On page 27, which 3D shape has a square as its front view and a square as its side view?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cube looks like a square from the front view, side view, and top view.',
                'options' => [
                    ['Cube', true],
                    ['Triangular prism', false],
                    ['Square pyramid', false],
                    ['Cone', false],
                ],
            ],
            [
                'name' => 'Q8. On page 27, how many matchboxes are used in the Boxy Building shown by Jagat and Mini?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 boxes in the bottom row + 1 in the middle + 1 on top = 5 matchboxes.',
                'options' => [
                    ['5', true],
                    ['3', false],
                    ['4', false],
                    ['7', false],
                ],
            ],
            [
                'name' => 'Q9. In "Cat Finds Jagat" (page 28), which pet animal sits on the window to look for Jagat?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Jagat\'s pet cat sits on the window.',
                'options' => [
                    ['Cat', true],
                    ['Dog', false],
                    ['Parrot', false],
                    ['Rabbit', false],
                ],
            ],
            [
                'name' => 'Q10. On page 28, where is the notebook kept in the classroom?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The notebook is kept on the first desk in the second row.',
                'options' => [
                    ['First desk in the second row', true],
                    ['Middle desk in the third row', false],
                    ['Third desk in the first row', false],
                    ['Second desk in the first row', false],
                ],
            ],
            [
                'name' => 'Q11. In Bholu\'s 3×3 Grid Game (page 29), which object is placed in the top left corner (Row 3, Column 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rani\'s clue says: "A pencil in the top left corner."',
                'options' => [
                    ['Pencil', true],
                    ['Eraser', false],
                    ['Apple', false],
                    ['Ball', false],
                ],
            ],
            [
                'name' => 'Q12. In Bholu\'s 3×3 Grid Game, which object is in the exact middle (Row 2, Column 2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rani\'s clue says: "An apple in the middle of the second row and second column."',
                'options' => [
                    ['Apple', true],
                    ['Water bottle', false],
                    ['Ball', false],
                    ['Pencil', false],
                ],
            ],
            [
                'name' => 'Q13. What is the size of the Treasure Hunt grid on page 30?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Treasure Hunt grid has 4 rows and 4 columns (a 4×4 grid).',
                'options' => [
                    ['4 × 4', true],
                    ['3 × 3', false],
                    ['2 × 2', false],
                    ['5 × 5', false],
                ],
            ],
            [
                'name' => 'Q14. On the 4×4 Treasure Hunt grid (page 31), what are the coordinates (Column, Row) of the car?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The car is in Column 1, Row 4.',
                'options' => [
                    ['Column 1, Row 4', true],
                    ['Column 4, Row 1', false],
                    ['Column 3, Row 3', false],
                    ['Column 2, Row 2', false],
                ],
            ],
            [
                'name' => 'Q15. On the 4×4 Treasure Hunt grid, which object did Jagat actually think of?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Jagat thought of the mango at (Col 3, Row 3), which is 3 steps from the orange and 2 steps from the cat.',
                'options' => [
                    ['Mango', true],
                    ['Orange', false],
                    ['Cat', false],
                    ['Car', false],
                ],
            ],
            [
                'name' => 'Q16. On the 4×4 Treasure Hunt grid, how many grid steps (moving only up/down/left/right) are needed to go from START (just left of Col 1, Row 1) to the Car at (Col 1, Row 4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 step right into (1,1) + 3 steps up to (1,4) = 4 steps.',
                'options' => [
                    ['4 steps', true],
                    ['2 steps', false],
                    ['6 steps', false],
                    ['8 steps', false],
                ],
            ],
            [
                'name' => 'Q17. On Preet\'s sister\'s school sight map (page 32), which room is right next to the Sports Room in the top-right corner?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Medical Room and MDM Kitchen are right next to the Sports Room.',
                'options' => [
                    ['Medical Room', true],
                    ['IT Room', false],
                    ['Library', false],
                    ['Parking (Students)', false],
                ],
            ],
            [
                'name' => 'Q18. On the school sight map, which room is located between Parking (Staff) and the Library on the left side?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The IT room is between Parking (Staff) and the Library.',
                'options' => [
                    ['IT room', true],
                    ['Grade IV', false],
                    ['MDM kitchen', false],
                    ['Medical room', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): From the top view, a tree looks like a round green patch and its trunk is hidden. Reason (R): The wide leafy crown at the top blocks the view of the trunk below.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains why the trunk is hidden in the top view.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): A cube looks like a triangle from its front view. Reason (R): Every face of a cube is a square.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (a cube looks like a square from the front view), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Name the three views of an object that we commonly draw to understand its 3D shape.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Top view, Front view, and Side view.',
                'options' => [
                    ['Top view, Front view, and Side view', true],
                    ['Circle view, Triangle view, Square view', false],
                    ['Left view, Diagonal view, Inside view', false],
                    ['Only Top view and Bottom view', false],
                ],
            ],
            [
                'name' => 'Q22. On page 25, match the brick views (Top view, Front view, Side view) to the three children: Mini, Bholu, and Rani.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Top view: Bholu; Front view: Mini; Side view: Rani.',
                'options' => [
                    ['Top view: Bholu; Front view: Mini; Side view: Rani', true],
                    ['Top view: Mini; Front view: Rani; Side view: Bholu', false],
                    ['Top view: Rani; Front view: Bholu; Side view: Mini', false],
                    ['All three drew the top view', false],
                ],
            ],
            [
                'name' => 'Q23. Name two objects from page 26 whose Front view is shown.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Television, Sofa, School Bus, Chair (any two).',
                'options' => [
                    ['Television and School Bus (or Sofa / Chair)', true],
                    ['Slipper and Cup & Saucer', false],
                    ['Frying pan and Helmet', false],
                    ['Pencil tip and Frying pan', false],
                ],
            ],
            [
                'name' => 'Q24. In Bholu\'s 3×3 Grid Game, which object is in Row 3, Column 2, and which corner is the Ball in?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Water bottle is in Row 3, Column 2; the Ball is in the bottom left corner (Row 1, Column 1).',
                'options' => [
                    ['Water bottle in Row 3, Col 2; Ball in bottom left corner (Row 1, Col 1)', true],
                    ['Eraser in Row 3, Col 2; Ball in top right corner', false],
                    ['Apple in Row 3, Col 2; Ball in middle', false],
                    ['Pencil in Row 3, Col 2; Ball in bottom right corner', false],
                ],
            ],
            [
                'name' => 'Q25. On the 4×4 Treasure Hunt grid (page 31), write the Column and Row of (a) the Mango and (b) the Flower.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Mango: Column 3, Row 3. (b) Flower: Column 4, Row 4.',
                'options' => [
                    ['(a) Col 3, Row 3; (b) Col 4, Row 4', true],
                    ['(a) Col 2, Row 2; (b) Col 1, Row 4', false],
                    ['(a) Col 4, Row 1; (b) Col 3, Row 3', false],
                    ['(a) Col 1, Row 1; (b) Col 4, Row 2', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Why does Mini sitting on the roof of the hut see more of the hiding spots than Rani standing on the ground?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'From a higher viewpoint (top view), obstacles like the hut walls, bushes, and pots do not block the view of the ground around them.',
                'options' => [
                    ['From high above, walls and bushes do not block the view of children hiding beside or behind them', true],
                    ['Because Mini has binoculars', false],
                    ['Because Rani is standing too close to a tree', false],
                    ['From above, everything disappears', false],
                ],
            ],
            [
                'name' => 'Q27. Draw/describe the Top View, Front View, and Side View of a simple rectangular wooden brick.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Top view: large rectangle (showing the top face/stamp). Front view: long narrow rectangle. Side view: smaller rectangle/square end face.',
                'options' => [
                    ['Top view: large rectangle; Front view: long narrow rectangle; Side view: smaller end rectangle', true],
                    ['All three views are circles', false],
                    ['Top view is a triangle; Front view is a circle', false],
                    ['Side view is bigger than the top view', false],
                ],
            ],
            [
                'name' => 'Q28. Look at the Square Pyramid (green) on page 27. Describe its Front View and its Top View.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Its Front View is a triangle, and its Top View is a square with four lines meeting at the centre (forming 4 triangles).',
                'options' => [
                    ['Front view: triangle; Top view: square divided into 4 triangles meeting at the centre', true],
                    ['Front view: square; Top view: circle', false],
                    ['Front view: rectangle; Top view: triangle', false],
                    ['Both front and top views are circles', false],
                ],
            ],
            [
                'name' => 'Q29. In "Cat Finds Jagat" (page 28), explain how to locate: (a) Jagat, (b) the red water bottle, and (c) the notebook using row and desk numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Jagat: Row 1, Desk 3. (b) Red water bottle: Row 2, Desk 2 (middle desk). (c) Notebook: Row 2, Desk 1 (first desk).',
                'options' => [
                    ['(a) Row 1, Desk 3; (b) Row 2, Desk 2; (c) Row 2, Desk 1', true],
                    ['(a) Row 3, Desk 1; (b) Row 1, Desk 2; (c) Row 3, Desk 3', false],
                    ['(a) Row 2, Desk 3; (b) Row 3, Desk 2; (c) Row 1, Desk 1', false],
                    ['All three are on Row 1, Desk 1', false],
                ],
            ],
            [
                'name' => 'Q30. On the 4×4 Treasure Hunt grid (page 31), how many steps (no diagonals) does it take to travel from the Cat at (Col 2, Row 2) to: (a) the Mango at (Col 3, Row 3), and (b) the Flower at (Col 4, Row 4)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Cat (2,2) to Mango (3,3): 1 right + 1 up = 2 steps. (b) Cat (2,2) to Flower (4,4): 2 right + 2 up = 4 steps.',
                'options' => [
                    ['(a) 2 steps; (b) 4 steps', true],
                    ['(a) 1 step; (b) 2 steps', false],
                    ['(a) 3 steps; (b) 5 steps', false],
                    ['(a) 4 steps; (b) 6 steps', false],
                ],
            ],
            [
                'name' => 'Q31. In the school sight map (page 32), list two different routes from Grade IV (Primary Wing) to the Stage, and state how to tell which is shorter.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Route 1 (shorter): Exit Grade IV, walk along the corridor past Middle Wing classrooms and Hall directly to the Stage. Route 2: Go out via Service Lane past the Park and Principal Office to the Stage. The direct upper corridor route is shorter because it covers less distance with fewer turns.',
                'options' => [
                    ['Route 1: straight via Middle Wing corridor & Hall to Stage (shorter); Route 2: via Service Lane & Principal Office; shorter route has less distance', true],
                    ['Route 1: via Staff Parking; Route 2: via Main Road; both are equal', false],
                    ['There is only 1 route possible on the map', false],
                    ['You have to jump over the Park walls', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Explain how Mini, Bholu, and Rani\'s drawings of the same brick teach us about Top View, Front View, and Side View, and give one example of an everyday object whose top view looks like a circle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A single 3D object presents different flat shapes depending on the viewer\'s position: Bholu drew the top view (showing 7777), Mini drew the front view (long rectangle), and Rani drew the side view (smaller rectangle). Everyday object with circular top view: cup & saucer (or bottle cap / drum).',
                'options' => [
                    ['Viewpoint changes the seen shape: Bholu drew top view, Mini drew front view, Rani drew side view; example with circular top view: cup and saucer', true],
                    ['Viewpoint never changes the shape; a brick always looks like a circle', false],
                    ['Mini drew the top view and Bholu drew the bottom view', false],
                    ['A cup and saucer looks like a triangle from the top', false],
                ],
            ],
            [
                'name' => 'Q33. Describe how to play the 4×4 Treasure Hunt Grid Game (page 30), including the movement rule, how distance clues ("steps away") work, and how Mini found the Mango.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'One player thinks of an object on the 4×4 grid. The second player moves up, down, left, or right (no diagonals) and gets clues about how many steps away the target is. From START, Mini moved 4 right to the Orange (3 steps away), then 2 left and 1 up to the Cat (2 steps away), which uniquely points to the Mango at (Col 3, Row 3).',
                'options' => [
                    ['Move up/down/left/right (no diagonals) using step-distance clues; 4 right to Orange (3 away), then 2 left & 1 up to Cat (2 away) identifies Mango at (3,3)', true],
                    ['Players move diagonally in 1 jump to any corner without clues', false],
                    ['Mini reached the Car and found the Flower', false],
                    ['The grid has 9 rows and 9 columns', false],
                ],
            ],
            [
                'name' => 'Q34. Describe the Boxy Building made of 5 matchboxes on page 27, explaining what you see in its Front View, Back View, and Top View.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'The building has 3 matchboxes in the bottom row, 1 matchbox on top of the middle box, and 1 matchbox on top of that (5 total). Front View shows the front pictures in an inverted-T (3 bottom, 1 middle, 1 top). Back View shows the back labels ("Avg. 50 sticks MRP ₹2") in the same inverted-T shape. Top View shows 3 boxes side by side in a line.',
                'options' => [
                    ['5 matchboxes (3 bottom + 1 middle + 1 top); Front & Back views show an inverted-T of 5 boxes; Top view shows 3 boxes in a row', true],
                    ['6 matchboxes in a 2×3 rectangle; Top view shows 6 boxes', false],
                    ['3 matchboxes stacked vertically; Front view shows 1 box', false],
                    ['Front view and Top view are identical', false],
                ],
            ],
            [
                'name' => 'Q35. On Preet\'s sister\'s school sight map (page 32), trace the routes for: (a) Water delivery man from Entrance to MDM Kitchen, (b) Rajat from Library to Medical Room, and (c) Bholu from Playground to IT Room.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) From Entrance, go right along Service Lane past the Park, turn left at Primary Wing and walk straight past Classrooms & Grade IV to MDM Kitchen (or turn left from Entrance, go past Principal Office/Hall/Playground to top-right MDM Kitchen). (b) From Library, walk right past Stage/Hall and Middle Wing corridor to Medical Room. (c) From Playground, exit left past Stage/Staff Parking to IT Room.',
                'options' => [
                    ['(a) Entrance → Service Lane → left at Primary Wing → MDM Kitchen; (b) Library → past Stage/Hall & Middle Wing → Medical Room; (c) Playground → left past Stage → IT Room', true],
                    ['(a) Entrance → IT room; (b) Library → Parking; (c) Playground → Main Road', false],
                    ['All three routes end at the Entrance', false],
                    ['Library and Medical Room are the same room', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Drone Photo of School): Gyan flies a drone over her school and shows her friends the aerial picture. They see red brick buildings, green lawns/parks, a playground, and parked cars. Answer: (i) Which view of the school does a flying drone capture? (ii) What colour are the school walls? (iii) Why is a drone view useful for making a school sight map?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Top / aerial view. (ii) Red bricks. (iii) It shows the layout of all buildings, rooms, parks, and paths from above at once.',
                'options' => [
                    ['(i) Top/aerial view, (ii) Red bricks, (iii) Shows layout of all buildings and paths from above', true],
                    ['(i) Bottom view, (ii) Blue glass, (iii) Shows only one door', false],
                    ['(i) Side view, (ii) Yellow wood, (iii) Cannot show buildings', false],
                    ['(i) Front view, (ii) Green, (iii) Shows underground pipes', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Treasure Hunt): On the 4×4 grid (page 31), START is just left of (Col 1, Row 1). Car is at (1,4), Cat at (2,2), Mango at (3,3), Orange at (4,1), Flower at (4,4). Answer: (i) How many steps from START to the Orange? (ii) How many steps from START to the Mango? (iii) Which object is closer to START: Mango or Orange?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 steps right. (ii) 3 right + 2 up = 5 steps. (iii) Orange (4 steps < 5 steps).',
                'options' => [
                    ['(i) 4 steps, (ii) 5 steps, (iii) Orange', true],
                    ['(i) 5 steps, (ii) 4 steps, (iii) Mango', false],
                    ['(i) 3 steps, (ii) 3 steps, (iii) Both equal', false],
                    ['(i) 6 steps, (ii) 7 steps, (iii) Mango', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Object Views): A student looks at three everyday items: a Chair from the front, a Helmet from the side, and a Cup & Saucer from the top. Answer: (i) Which item looks like two circles with a small handle? (ii) Which item shows the visor and ear-guard profile? (iii) Which item shows four legs/two front legs and a backrest?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Cup & Saucer (top view). (ii) Helmet (side view). (iii) Chair (front view).',
                'options' => [
                    ['(i) Cup & Saucer, (ii) Helmet, (iii) Chair', true],
                    ['(i) Helmet, (ii) Chair, (iii) Cup & Saucer', false],
                    ['(i) Chair, (ii) Cup & Saucer, (iii) Helmet', false],
                    ['(i) Cup & Saucer, (ii) Chair, (iii) Helmet', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Hide and Seek, Board Set-2', $questions);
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
