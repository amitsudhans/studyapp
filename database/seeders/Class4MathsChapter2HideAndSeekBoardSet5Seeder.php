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

class Class4MathsChapter2HideAndSeekBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. In Scene 1 of "Hide and Seek", who is standing near the front of the hut looking for the others?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rani is the seeker looking for Jagat, Mini, and Bholu.',
                'options' => [
                    ['Rani', true],
                    ['Mini', false],
                    ['Jagat', false],
                    ['Bholu', false],
                ],
            ],
            [
                'name' => 'Q2. Which view shows how an object looks when you look straight down at it from above?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Looking straight down from above gives the top view.',
                'options' => [
                    ['Top view', true],
                    ['Front view', false],
                    ['Side view', false],
                    ['Bottom view', false],
                ],
            ],
            [
                'name' => 'Q3. In the brick drawing activity (page 25), what is written on the top face of the brick?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The brick has "7777" stamped on it.',
                'options' => [
                    ['7777', true],
                    ['8888', false],
                    ['1234', false],
                    ['5555', false],
                ],
            ],
            [
                'name' => 'Q4. Which object on page 26 is shown from its TOP view as an oval/footprint shape with a Y-shaped strap?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The slipper (chappal) is shown from its top view.',
                'options' => [
                    ['Slipper', true],
                    ['Sofa', false],
                    ['Television', false],
                    ['Helmet', false],
                ],
            ],
            [
                'name' => 'Q5. Which object on page 26 shows "STOP CHILDREN ON BOARD" in its Front View?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The School Bus shows "STOP CHILDREN ON BOARD" in its front view.',
                'options' => [
                    ['School Bus', true],
                    ['Chair', false],
                    ['Sofa', false],
                    ['Cup and saucer', false],
                ],
            ],
            [
                'name' => 'Q6. On page 27, which 3D shape has a square top view with 4 triangles meeting at the centre and a triangle front view?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square pyramid has a square top view divided into 4 triangles and a triangular front view.',
                'options' => [
                    ['Square pyramid', true],
                    ['Cube', false],
                    ['Triangular prism', false],
                    ['Cylinder', false],
                ],
            ],
            [
                'name' => 'Q7. On page 27, what is printed on the back view of each matchbox in the Boxy Building?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The back view of each matchbox says "Avg. 50 sticks MRP ₹2".',
                'options' => [
                    ['Avg. 50 sticks MRP ₹2', true],
                    ['100 pencils', false],
                    ['School Bus', false],
                    ['7777', false],
                ],
            ],
            [
                'name' => 'Q8. On page 28 ("Cat Finds Jagat"), how many rows of desks are visible in the classroom?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'There are 3 rows of desks (with 3 desks in each row).',
                'options' => [
                    ['3 rows', true],
                    ['2 rows', false],
                    ['4 rows', false],
                    ['5 rows', false],
                ],
            ],
            [
                'name' => 'Q9. On page 28, where is the notebook located?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The notebook is on the first desk in the second row.',
                'options' => [
                    ['First desk in the second row', true],
                    ['Middle desk in the third row', false],
                    ['Third desk in the first row', false],
                    ['Second desk in the first row', false],
                ],
            ],
            [
                'name' => 'Q10. In Bholu\'s 3×3 Grid Game (page 29), what is at Row 2, Column 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The apple is in the middle of the second row and second column.',
                'options' => [
                    ['Apple', true],
                    ['Ball', false],
                    ['Pencil', false],
                    ['Eraser', false],
                ],
            ],
            [
                'name' => 'Q11. In Bholu\'s 3×3 Grid Game, which row has the Ball?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The ball is in Row 1, Column 1 (bottom left corner).',
                'options' => [
                    ['Row 1', true],
                    ['Row 2', false],
                    ['Row 3', false],
                    ['Row 4', false],
                ],
            ],
            [
                'name' => 'Q12. In the 4×4 Treasure Hunt Grid (page 31), which object is at (Column 3, Row 3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The mango is at Column 3, Row 3.',
                'options' => [
                    ['Mango', true],
                    ['Cat', false],
                    ['Car', false],
                    ['Orange', false],
                ],
            ],
            [
                'name' => 'Q13. On the 4×4 Treasure Hunt Grid, how many steps (no diagonals) are needed to go from the Car at (1, 4) to the Mango at (3, 3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 steps right + 1 step down = 3 steps.',
                'options' => [
                    ['3 steps', true],
                    ['2 steps', false],
                    ['4 steps', false],
                    ['5 steps', false],
                ],
            ],
            [
                'name' => 'Q14. On the 4×4 Treasure Hunt Grid, which object is at (Column 4, Row 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The orange is at Column 4, Row 1.',
                'options' => [
                    ['Orange', true],
                    ['Flower', false],
                    ['Cat', false],
                    ['Car', false],
                ],
            ],
            [
                'name' => 'Q15. On Preet\'s sister\'s school sight map (page 32), which parking area is at the bottom-left near the Entrance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Parking (Students) is at the bottom-left near the Library and Entrance.',
                'options' => [
                    ['Parking (Students)', true],
                    ['Parking (Staff)', false],
                    ['MDM Kitchen', false],
                    ['Sports Room', false],
                ],
            ],
            [
                'name' => 'Q16. On the school sight map, which wing has the Grade IV classroom?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Grade IV is in the Primary Wing.',
                'options' => [
                    ['Primary Wing', true],
                    ['Middle Wing', false],
                    ['Staff Parking', false],
                    ['Stage', false],
                ],
            ],
            [
                'name' => 'Q17. On the school sight map, which lane runs parallel to Main Road just inside the school Entrance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Service Lane runs just inside the Entrance past the trees and Parks.',
                'options' => [
                    ['Service Lane', true],
                    ['Primary Wing', false],
                    ['IT Room', false],
                    ['Stage', false],
                ],
            ],
            [
                'name' => 'Q18. Why does a sight map help visitors in a large school?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'It shows where all rooms, wings, and paths are located so visitors can easily find their way.',
                'options' => [
                    ['It shows the layout of rooms and paths so visitors can find places easily', true],
                    ['It hides all the classrooms', false],
                    ['It only lists student roll numbers', false],
                    ['It shows only one wall of a room', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A cube looks like a square from the front, side, and top views. Reason (R): All six faces of a cube are identical squares.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains why all three views of a cube are squares.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): On the 4×4 Treasure Hunt grid, the Mango at (3,3) is closer to START than the Orange at (4,1). Reason (R): Mango is 5 steps from START while Orange is 4 steps from START.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (Orange at 4 steps is closer than Mango at 5 steps), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Write the name and view of: (a) the Sofa and (b) the Helmet on page 26.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Sofa — Front view. (b) Helmet — Side view.',
                'options' => [
                    ['(a) Sofa: Front view; (b) Helmet: Side view', true],
                    ['(a) Sofa: Top view; (b) Helmet: Top view', false],
                    ['(a) Sofa: Side view; (b) Helmet: Front view', false],
                    ['(a) Sofa: Back view; (b) Helmet: Bottom view', false],
                ],
            ],
            [
                'name' => 'Q22. Why do Mini, Bholu, and Rani draw different shapes for the same brick?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Because they are looking at the brick from three different viewpoints: front, top, and side.',
                'options' => [
                    ['Because they are viewing the brick from different sides/positions (front, top, side)', true],
                    ['Because they are drawing different objects', false],
                    ['Because the brick changes size', false],
                    ['Because they used different pencils', false],
                ],
            ],
            [
                'name' => 'Q23. In Bholu\'s 3×3 Grid Game, which object is in Row 1, Column 1, and which object is in Row 3, Column 1?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Row 1, Column 1: Ball. Row 3, Column 1: Pencil.',
                'options' => [
                    ['Row 1, Col 1: Ball; Row 3, Col 1: Pencil', true],
                    ['Row 1, Col 1: Pencil; Row 3, Col 1: Ball', false],
                    ['Row 1, Col 1: Apple; Row 3, Col 1: Eraser', false],
                    ['Row 1, Col 1: Water bottle; Row 3, Col 1: Apple', false],
                ],
            ],
            [
                'name' => 'Q24. On the 4×4 Treasure Hunt grid, how many steps (no diagonals) does it take to move from the Orange (4,1) to the Mango (3,3)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1 step left + 2 steps up = 3 steps.',
                'options' => [
                    ['3 steps', true],
                    ['2 steps', false],
                    ['4 steps', false],
                    ['5 steps', false],
                ],
            ],
            [
                'name' => 'Q25. Name any four places shown on Preet\'s sister\'s school sight map (page 32).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Playground, Library, Principal Office, Grade IV (or Medical Room, Sports Room, MDM Kitchen, IT Room, Stage, Hall).',
                'options' => [
                    ['Playground, Library, Principal Office, Grade IV', true],
                    ['Airport, Railway Station, Zoo, Mall', false],
                    ['Hospital, Cinema, Factory, Port', false],
                    ['Beach, Mountain, River, Forest', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Explain how a tree\'s appearance changes between Jagat\'s front-view photo and Bholu\'s top-view observation.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'In Jagat\'s front-view photo, the trunk, branches, and height of the tree are clearly visible. In Bholu\'s top view, only the circular green leafy crown is visible because it hides the trunk below.',
                'options' => [
                    ['Front view shows trunk, branches, and height; top view shows only the round green leafy crown', true],
                    ['Top view shows the trunk and roots; front view shows a circle', false],
                    ['Both views look like a rectangle', false],
                    ['Top view makes the tree look taller', false],
                ],
            ],
            [
                'name' => 'Q27. Match these three 3D shapes with their views: (a) Cube, (b) Triangular Prism, (c) Square Pyramid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Cube: Front and Side are squares; (b) Triangular Prism: Top is triangle, Front is rectangle; (c) Square Pyramid: Front is triangle, Top is square divided into 4 triangles.',
                'options' => [
                    ['(a) Cube: square front & side; (b) Tri. Prism: triangle top, rectangle front; (c) Sq. Pyramid: triangle front, square+4 triangles top', true],
                    ['(a) Cube: circle top; (b) Tri. Prism: square top; (c) Sq. Pyramid: circle front', false],
                    ['All three have triangular front views', false],
                    ['All three have rectangular top views', false],
                ],
            ],
            [
                'name' => 'Q28. In "Cat Finds Jagat" (page 28), explain how the cat finds Jagat and name the items on Row 2 Desk 1 and Row 2 Desk 2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The cat sits on the window and sees Jagat on the 3rd desk in the 1st row. On Row 2 Desk 1 is a notebook, and on Row 2 Desk 2 is a red water bottle.',
                'options' => [
                    ['Cat sees Jagat on Row 1 Desk 3; Row 2 Desk 1 has a notebook; Row 2 Desk 2 has a red water bottle', true],
                    ['Cat sees Jagat on Row 3 Desk 1; Row 2 Desk 1 has a blue bag', false],
                    ['Row 2 Desk 2 has a notebook and Row 2 Desk 1 has an apple', false],
                    ['The cat walks into Row 3 and sits on a desk', false],
                ],
            ],
            [
                'name' => 'Q29. In the 4×4 Treasure Hunt grid (page 31), explain how to move from the Car at (1, 4) to the Orange at (4, 1) without using diagonal moves, and state the total number of steps.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Move 3 steps right from Col 1 to Col 4, and 3 steps down from Row 4 to Row 1 (total 3 + 3 = 6 steps).',
                'options' => [
                    ['3 steps right and 3 steps down = 6 steps total', true],
                    ['4 steps right and 4 steps down = 8 steps', false],
                    ['3 diagonal steps', false],
                    ['2 steps right and 2 steps down = 4 steps', false],
                ],
            ],
            [
                'name' => 'Q30. Using the school sight map (page 32), give clear directions for the water delivery man who turns left from the Entrance to reach the MDM Kitchen.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Turn left from the Entrance, walk past the Principal Office and Stage/Hall, continue along the upper corridor past the Playground and Sports Room to reach the MDM Kitchen at the top-right.',
                'options' => [
                    ['Turn left from Entrance, walk past Principal Office & Stage/Hall, continue along the upper corridor past Playground & Sports Room to MDM Kitchen', true],
                    ['Turn left into Student Parking and stop', false],
                    ['Walk out to Main Road and turn right', false],
                    ['Enter the Library and stay there', false],
                ],
            ],
            [
                'name' => 'Q31. What is a "Boxy Building" and how can two different students check if they built the exact same matchbox building using views?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A Boxy Building is a 3D structure made by stacking empty matchboxes. Students can check if their buildings match by comparing all three views: Front view, Side view, and Top view.',
                'options' => [
                    ['A 3D model made of matchboxes; compare Front, Side, and Top views to verify they match', true],
                    ['A flat drawing of a circle; compare only colours', false],
                    ['A building made of clay spheres; compare only weight', false],
                    ['Comparing only the Top view is always enough for any stack', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Explain what Front View, Top View, and Side View mean with examples from the chapter (Brick, Tree, and Objects on page 26).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Front View is what you see from directly in front (e.g., TV, School Bus, Tree trunk & leaves, Mini\'s long brick rectangle). Top View is what you see from straight above (e.g., Cup & Saucer, Slipper, Tree\'s round leafy crown, Bholu\'s brick view). Side View is what you see from the side (e.g., Helmet, Rani\'s small brick rectangle).',
                'options' => [
                    ['Front: seen from front (Bus, Tree trunk+leaves, Mini\'s brick); Top: seen from above (Cup & Saucer, Tree crown, Bholu\'s brick); Side: seen from side (Helmet, Rani\'s brick)', true],
                    ['Front, Top, and Side views always show the exact same picture', false],
                    ['Top view is seen from underneath the ground', false],
                    ['Side view shows only the top of a tree', false],
                ],
            ],
            [
                'name' => 'Q33. Describe Bholu\'s 3×3 Grid Game (page 29) completely: how rows and columns are numbered, where all 5 objects are placed, and how a 3×3 grid helps locate objects accurately.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Rows are numbered 1 to 3 from bottom to top; Columns are numbered 1 to 3 from left to right. Ball is at (R1,C1), Apple at (R2,C2), Pencil at (R3,C1), Water Bottle at (R3,C2), Eraser at (R3,C3). Naming the row and column gives every object an exact address.',
                'options' => [
                    ['Rows 1–3 (bottom to top), Cols 1–3 (left to right); Ball(1,1), Apple(2,2), Pencil(3,1), Bottle(3,2), Eraser(3,3); row+column gives an exact address', true],
                    ['Rows are numbered top to bottom; Ball is at (3,3)', false],
                    ['Grid has 4 rows and 4 columns with 16 objects', false],
                    ['Objects are placed randomly without rows or columns', false],
                ],
            ],
            [
                'name' => 'Q34. In the 4×4 Treasure Hunt Grid Game (page 30–31), explain how Mini\'s two moves led to identifying the Mango, and trace two different paths from START to the Flower (4,4).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Mini moved 4 right to the Orange (3 steps from target), then 2 left and 1 up to the Cat (2 steps from target). Only the Mango at (3,3) is 3 steps from Orange and 2 steps from Cat. To reach Flower (4,4) from START: Path 1 = 4 right, 3 up (7 steps); Path 2 = 1 right, 3 up, 3 right (7 steps).',
                'options' => [
                    ['4 right to Orange (3 away) + 2 left, 1 up to Cat (2 away) → Mango at (3,3); Flower paths: 4 right + 3 up (7 steps) or 1 right + 3 up + 3 right (7 steps)', true],
                    ['Mini reached the Car and guessed the Flower in 2 steps', false],
                    ['Flower is 3 steps away from START', false],
                    ['Diagonal moves are used to reach the Mango', false],
                ],
            ],
            [
                'name' => 'Q35. Look at Preet\'s sister\'s school sight map (page 32). Describe the locations of the three wings/areas (Primary Wing, Middle Wing, Playground) and trace the shortest routes: (a) Grade IV to Stage, and (b) Library to Medical Room.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Primary Wing (with Grade IV) is on the right side, Middle Wing classrooms are in the upper-middle above the Park, and Playground is in the top-centre. (a) Grade IV to Stage: walk up/left along the Middle Wing corridor past Hall directly to Stage. (b) Library to Medical Room: walk right past Stage/Hall and along the upper corridor to Medical Room.',
                'options' => [
                    ['Primary Wing on right, Middle Wing in centre, Playground at top; (a) Grade IV → Middle Wing corridor & Hall → Stage; (b) Library → Stage/Hall & upper corridor → Medical Room', true],
                    ['Primary Wing is on Main Road; Stage is in MDM Kitchen', false],
                    ['Both routes require walking outside the campus', false],
                    ['Library and Grade IV are next to each other', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Classroom Window View): Jagat\'s pet cat sits on the window and looks at the 3×3 classroom desks. Jagat is on Row 1 Desk 3 with a blue bag. A red bottle is on Row 2 Desk 2. A notebook is on Row 2 Desk 1. Answer: (i) If a student places an apple on Row 2 Desk 3, which row has 2 items? Wait: Row 2 already has 2 items (notebook & red bottle), so adding an apple puts how many items in Row 2? (ii) Who sits on Row 1 Desk 3? (iii) Where is the red bottle?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3 items (notebook on Desk 1, red bottle on Desk 2, apple on Desk 3). (ii) Jagat. (iii) Row 2 Desk 2 (middle desk of the second row).',
                'options' => [
                    ['(i) 3 items, (ii) Jagat, (iii) Middle desk of second row', true],
                    ['(i) 1 item, (ii) Bholu, (iii) First desk of first row', false],
                    ['(i) 2 items, (ii) Mini, (iii) Third desk of third row', false],
                    ['(i) 4 items, (ii) Rani, (iii) First desk of second row', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Drone & Sight Map): Gyan\'s drone flies over the school and takes an aerial picture showing red-brick buildings and green parks. Preet\'s sister draws a sight map from this idea. Answer: (i) What view does the drone capture? (ii) Which wing on the sight map has Grade IV? (iii) Which road is outside the Entrance?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Top / aerial view. (ii) Primary Wing. (iii) Main Road.',
                'options' => [
                    ['(i) Top/aerial view, (ii) Primary Wing, (iii) Main Road', true],
                    ['(i) Side view, (ii) Middle Wing, (iii) Service Lane', false],
                    ['(i) Front view, (ii) Staff Parking, (iii) Playground', false],
                    ['(i) Bottom view, (ii) IT Room, (iii) Park', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Treasure Hunt Paths): On the 4×4 grid (page 31), START is just left of (1,1). Cat is at (2,2), Mango at (3,3), Orange at (4,1), Car at (1,4), Flower at (4,4). Answer: (i) How many steps from START to the Cat? (ii) How many steps from Cat to the Flower? (iii) Are diagonal moves allowed in this game?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2 right + 1 up = 3 steps. (ii) 2 right + 2 up = 4 steps. (iii) No, only up, down, left, and right moves are allowed.',
                'options' => [
                    ['(i) 3 steps, (ii) 4 steps, (iii) No', true],
                    ['(i) 2 steps, (ii) 2 steps, (iii) Yes', false],
                    ['(i) 4 steps, (ii) 5 steps, (iii) Yes', false],
                    ['(i) 5 steps, (ii) 3 steps, (iii) No', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Hide and Seek, Board Set-5', $questions);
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
