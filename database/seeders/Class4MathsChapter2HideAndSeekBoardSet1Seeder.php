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

class Class4MathsChapter2HideAndSeekBoardSet1Seeder extends Seeder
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
                'name' => 'Q1. In the "Where Are You Hiding?" picture, which game are Rani, Jagat, Mini, and Bholu playing?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The children are playing Hide and Seek.',
                'options' => [
                    ['Hide and Seek', true],
                    ['Hopscotch', false],
                    ['Ludo', false],
                    ['Tug of War', false],
                ],
            ],
            [
                'name' => 'Q2. In Scene 1 of "Hide and Seek", who is looking down from the top of the hut?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mini is sitting on the roof of the hut and looking from the top.',
                'options' => [
                    ['Mini', true],
                    ['Rani', false],
                    ['Bholu', false],
                    ['Jagat', false],
                ],
            ],
            [
                'name' => 'Q3. When Jagat clicks a picture of a tree from the front, what parts of the tree can he see clearly?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From the front view, Jagat sees the trunk, branches, and leafy crown of the tree.',
                'options' => [
                    ['The trunk, branches, and leaves', true],
                    ['Only a round green circle of leaves', false],
                    ['Only the roots underground', false],
                    ['Nothing at all', false],
                ],
            ],
            [
                'name' => 'Q4. How does a tree look when Bholu views it from directly above (top view)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From the top view, a tree looks like a round green leafy crown, hiding the trunk below.',
                'options' => [
                    ['Like a round green crown of leaves', true],
                    ['Like a tall straight brown stick', false],
                    ['Like a square box', false],
                    ['Like a triangle', false],
                ],
            ],
            [
                'name' => 'Q5. Mini, Bholu, and Rani draw the same brick, yet their drawings look different. Why?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'They are looking at the brick from different viewpoints (top view, front view, and side view).',
                'options' => [
                    ['Because they are looking at it from different views (top, front, side)', true],
                    ['Because each child has a different-shaped brick', false],
                    ['Because bricks change shape every minute', false],
                    ['Because they used different colours', false],
                ],
            ],
            [
                'name' => 'Q6. Which view of a brick shows the "7777" stamp clearly in Bholu\'s drawing?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Bholu\'s drawing shows the top view (or stamped face) of the brick.',
                'options' => [
                    ['Top view', true],
                    ['Side view', false],
                    ['Bottom view', false],
                    ['Corner-only view', false],
                ],
            ],
            [
                'name' => 'Q7. On page 26, which view of a cup and saucer is shown as two concentric circles with a small handle on the side?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Looking straight down from above (top view) shows the circular rim of the cup inside the circular saucer.',
                'options' => [
                    ['Top view', true],
                    ['Front view', false],
                    ['Side view', false],
                    ['Bottom view', false],
                ],
            ],
            [
                'name' => 'Q8. Which view of a school bus shows the "SCHOOL BUS" sign, windshield, headlights, and front bumper?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Looking at the bus from the front shows the windshield, headlights, and SCHOOL BUS board.',
                'options' => [
                    ['Front view', true],
                    ['Top view', false],
                    ['Side view', false],
                    ['Back view', false],
                ],
            ],
            [
                'name' => 'Q9. Which 3D shape has a triangle as its top view and a rectangle as its front view (page 27)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An upright triangular prism has a triangular top view and a rectangular front view.',
                'options' => [
                    ['Triangular prism', true],
                    ['Cube', false],
                    ['Square pyramid', false],
                    ['Sphere', false],
                ],
            ],
            [
                'name' => 'Q10. In the "Cat Finds Jagat" classroom picture, where is Jagat sitting?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Jagat\'s cat sees him sitting on the third desk in the first row.',
                'options' => [
                    ['Third desk in the first row', true],
                    ['First desk in the second row', false],
                    ['Middle desk in the third row', false],
                    ['Last desk in the third row', false],
                ],
            ],
            [
                'name' => 'Q11. In the classroom picture (page 28), what is kept on the middle desk of the second row?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A red water bottle is kept on the middle desk of the second row.',
                'options' => [
                    ['A red water bottle', true],
                    ['A blue bag', false],
                    ['A notebook', false],
                    ['An apple', false],
                ],
            ],
            [
                'name' => 'Q12. In Bholu\'s 3×3 Grid Game (page 29), where is the ball drawn?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The ball is at the bottom left corner, which is Row 1, Column 1.',
                'options' => [
                    ['Row 1, Column 1 (bottom left corner)', true],
                    ['Row 3, Column 3 (top right corner)', false],
                    ['Row 2, Column 2 (middle)', false],
                    ['Row 3, Column 1 (top left corner)', false],
                ],
            ],
            [
                'name' => 'Q13. In Bholu\'s 3×3 Grid Game, where is the eraser placed according to Rani\'s clue?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rani says: "An eraser at the top right corner" (Row 3, Column 3).',
                'options' => [
                    ['Top right corner (Row 3, Column 3)', true],
                    ['Top left corner (Row 3, Column 1)', false],
                    ['Bottom right corner (Row 1, Column 3)', false],
                    ['Middle (Row 2, Column 2)', false],
                ],
            ],
            [
                'name' => 'Q14. In the 4×4 Treasure Hunt Grid Game (page 30), which movements are allowed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Players can move up, down, left, or right; no diagonal movements are allowed.',
                'options' => [
                    ['Up, down, left, or right only (no diagonal moves)', true],
                    ['Only diagonal moves', false],
                    ['Jumping over squares in circles', false],
                    ['Moving only to the right', false],
                ],
            ],
            [
                'name' => 'Q15. On the Treasure Hunt grid (page 30), Mini starts at START (left of Row 1, Col 1) and takes 4 steps to the right. Which object does she reach?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 steps to the right from START lands on Column 4, Row 1, where the orange is.',
                'options' => [
                    ['Orange', true],
                    ['Mango', false],
                    ['Car', false],
                    ['Flower', false],
                ],
            ],
            [
                'name' => 'Q16. From the orange at (Col 4, Row 1), Mini takes 2 steps left and 1 step upwards. Which object does she reach?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 steps left from Col 4 is Col 2, and 1 step up from Row 1 is Row 2; at (Col 2, Row 2) is the cat.',
                'options' => [
                    ['Cat', true],
                    ['Mango', false],
                    ['Car', false],
                    ['Flower', false],
                ],
            ],
            [
                'name' => 'Q17. What kind of device does Gyan use to take aerial pictures of her school from the sky?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Gyan uses a flying drone to take pictures of the school from above.',
                'options' => [
                    ['A drone', true],
                    ['A submarine', false],
                    ['A bicycle', false],
                    ['A microscope', false],
                ],
            ],
            [
                'name' => 'Q18. On Preet\'s sister\'s school sight map (page 32), which wing is Grade IV located in?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Grade IV is located in the Primary Wing on the right side of the sight map.',
                'options' => [
                    ['Primary Wing', true],
                    ['Middle Wing', false],
                    ['Parking (Staff)', false],
                    ['IT room', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): The same brick can look like a long rectangle from one side and a smaller rectangle/square from another side. Reason (R): A 3D object looks different depending on the direction from which it is viewed.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains why the same brick produces different drawings.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): In the Treasure Hunt Grid Game, players can move diagonally to reach an object faster. Reason (R): Only horizontal (left/right) and vertical (up/down) steps are permitted along the grid.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (diagonal moves are NOT allowed), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. In Scene 1 of "Hide and Seek", if Rani faces towards the hut, why can she NOT see everyone hiding near the hut?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'The hut blocks her line of sight, so she cannot see Mini on the back slope/roof or Bholu hidden on the far side behind the pot.',
                'options' => [
                    ['The hut blocks her view of children hiding behind or on top of it', true],
                    ['Because she has her eyes closed forever', false],
                    ['Because nobody is hiding near the hut', false],
                    ['Because the hut is transparent', false],
                ],
            ],
            [
                'name' => 'Q22. Name the view shown for each object on page 26: (a) Television, (b) Helmet, (c) Frying pan.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Television: Front view; (b) Helmet: Side view; (c) Frying pan: Top view.',
                'options' => [
                    ['(a) Front view, (b) Side view, (c) Top view', true],
                    ['(a) Top view, (b) Front view, (c) Side view', false],
                    ['(a) Side view, (b) Top view, (c) Front view', false],
                    ['All three are bottom views', false],
                ],
            ],
            [
                'name' => 'Q23. In "Cat Finds Jagat" (page 28), describe the position of (a) the blue bag and (b) the notebook.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) The blue bag is on the third desk in the first row (with Jagat). (b) The notebook is on the first desk in the second row.',
                'options' => [
                    ['(a) Third desk in the first row; (b) First desk in the second row', true],
                    ['(a) First desk in the third row; (b) Middle desk in the third row', false],
                    ['(a) Second desk in the second row; (b) Third desk in the third row', false],
                    ['(a) On the teacher\'s table; (b) On the window sill', false],
                ],
            ],
            [
                'name' => 'Q24. In Bholu\'s 3×3 Grid Game, write the row and column for: (a) the apple and (b) the water bottle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Apple: Row 2, Column 2. (b) Water bottle: Row 3, Column 2.',
                'options' => [
                    ['(a) Row 2, Column 2; (b) Row 3, Column 2', true],
                    ['(a) Row 1, Column 1; (b) Row 2, Column 3', false],
                    ['(a) Row 3, Column 1; (b) Row 1, Column 3', false],
                    ['(a) Row 2, Column 3; (b) Row 3, Column 1', false],
                ],
            ],
            [
                'name' => 'Q25. On the Treasure Hunt grid (page 31), from START (left of Col 1, Row 1), which object is reached in fewer steps: the mango at (Col 3, Row 3) or the orange at (Col 4, Row 1)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Orange takes 4 steps right from START, whereas Mango takes 3 steps right + 2 steps up = 5 steps. So the orange is reached in fewer steps.',
                'options' => [
                    ['The orange (4 steps vs 5 steps for the mango)', true],
                    ['The mango (3 steps vs 6 steps for the orange)', false],
                    ['Both take the exact same number of steps (4 steps)', false],
                    ['Neither can be reached without diagonal moves', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Explain why a tree looks different when viewed from the front (Jagat\'s photo) versus from the top (Bholu\'s view).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'From the front, you see the height of the tree, its trunk, branches, and leaves. From the top, the leafy crown covers the trunk below, so it looks like a round green patch.',
                'options' => [
                    ['Front view shows height, trunk, branches, and leaves; top view shows only the round leafy crown covering the trunk', true],
                    ['Top view shows the trunk and roots clearly while front view shows only a circle', false],
                    ['Both views look completely identical', false],
                    ['Front view makes the tree look like a flat square', false],
                ],
            ],
            [
                'name' => 'Q27. Match the three objects on page 27 (Square Pyramid, Cube, Triangular Prism) with their pairs of views: (i) Side view & Front view both look like squares; (ii) Top view is a triangle & Front view is a rectangle; (iii) Front view is a triangle & Top view is a square divided into 4 triangles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) Cube; (ii) Triangular prism; (iii) Square pyramid.',
                'options' => [
                    ['(i) Cube, (ii) Triangular prism, (iii) Square pyramid', true],
                    ['(i) Square pyramid, (ii) Cube, (iii) Triangular prism', false],
                    ['(i) Triangular prism, (ii) Square pyramid, (iii) Cube', false],
                    ['(i) Cylinder, (ii) Cone, (iii) Sphere', false],
                ],
            ],
            [
                'name' => 'Q28. Fill in the complete positions of all 5 objects in Bholu\'s 3×3 Grid (Row 1–3, Column 1–3): Ball, Pencil, Water Bottle, Eraser, Apple.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Ball: (Row 1, Col 1); Apple: (Row 2, Col 2); Pencil: (Row 3, Col 1); Water Bottle: (Row 3, Col 2); Eraser: (Row 3, Col 3).',
                'options' => [
                    ['Ball (R1,C1), Apple (R2,C2), Pencil (R3,C1), Water Bottle (R3,C2), Eraser (R3,C3)', true],
                    ['Ball (R3,C3), Apple (R1,C1), Pencil (R2,C2), Water Bottle (R1,C2), Eraser (R3,C1)', false],
                    ['Ball (R1,C3), Apple (R2,C1), Pencil (R3,C3), Water Bottle (R2,C2), Eraser (R1,C1)', false],
                    ['All five objects are placed in Row 1', false],
                ],
            ],
            [
                'name' => 'Q29. In the Treasure Hunt Grid Game (page 30), explain step by step how we know Jagat thought of the MANGO.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'At the orange (Col 4, Row 1), Jagat says "You are 3 steps away." At the cat (Col 2, Row 2), Jagat says "Now you are still 2 steps away." Only the Mango at (Col 3, Row 3) is 3 steps from the orange (1 left + 2 up) and 2 steps from the cat (1 right + 1 up).',
                'options' => [
                    ['Mango at (3,3) is 3 steps from the orange (4,1) and 2 steps from the cat (2,2)', true],
                    ['Car at (1,4) is 2 steps from the cat and 3 steps from the orange', false],
                    ['Flower at (4,4) is 2 steps from the cat', false],
                    ['Orange is the only fruit on the grid', false],
                ],
            ],
            [
                'name' => 'Q30. Trace two different paths (no diagonals) from START (left of Col 1, Row 1) to reach the Flower at (Col 4, Row 4), and state how many steps each path takes.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Path 1: Take 4 steps right to (4,1), then 3 steps up to (4,4) → 7 steps. Path 2: Take 1 step right to (1,1), 3 steps up to (1,4), then 3 steps right to (4,4) → 7 steps.',
                'options' => [
                    ['Path 1: 4 right, then 3 up (7 steps); Path 2: 1 right, 3 up, then 3 right (7 steps)', true],
                    ['Path 1: 3 steps; Path 2: 4 steps', false],
                    ['Path 1: 2 steps diagonally; Path 2: 5 steps', false],
                    ['Every path takes 10 steps', false],
                ],
            ],
            [
                'name' => 'Q31. Look at the Boxy Building made of matchboxes on page 27 (3 boxes across the bottom, 1 box on the middle box, and 1 box on top of that). How many matchboxes are used, and what does its Top View show?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total 5 matchboxes (3 in the bottom row + 1 in middle + 1 on top). Its Top View shows 3 rectangles in a row (the left box, the stacked middle column, and the right box).',
                'options' => [
                    ['5 matchboxes; Top view shows 3 boxes side by side in a row', true],
                    ['3 matchboxes; Top view shows 1 circle', false],
                    ['9 matchboxes; Top view shows a 3×3 square', false],
                    ['6 matchboxes; Top view shows 5 separate boxes', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Look at the 9 objects on page 26 and identify both the Object Name and the View shown for at least 6 of them: (1) TV, (2) Sofa, (3) Slipper, (4) Cup & Saucer, (5) School Bus, (6) Helmet.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) Television — Front view; (2) Sofa — Front view; (3) Slipper — Top view; (4) Cup & Saucer — Top view; (5) School Bus — Front view; (6) Helmet — Side view.',
                'options' => [
                    ['(1) TV: Front, (2) Sofa: Front, (3) Slipper: Top, (4) Cup & Saucer: Top, (5) School Bus: Front, (6) Helmet: Side', true],
                    ['(1) TV: Top, (2) Sofa: Side, (3) Slipper: Front, (4) Cup & Saucer: Side, (5) Bus: Top, (6) Helmet: Top', false],
                    ['(1) TV: Side, (2) Sofa: Top, (3) Slipper: Bottom, (4) Cup & Saucer: Front, (5) Bus: Back, (6) Helmet: Front', false],
                    ['All six objects are shown from the top view', false],
                ],
            ],
            [
                'name' => 'Q33. Using Preet\'s sister\'s school sight map (page 32), give clear directions for: (a) reaching Grade IV from the Main Entrance, and (b) helping the water delivery man reach the MDM Kitchen from the Entrance.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Enter from Main Road through Entrance, turn right along Service Lane past the Park, then turn left into Primary Wing to reach Grade IV. (b) From Entrance, turn left past Principal Office/Hall, go along the corridor past Playground and Sports Room to the MDM Kitchen (or go right along Service Lane, turn left past Primary Wing/Classrooms straight to MDM Kitchen).',
                'options' => [
                    ['(a) Enter, go right along Service Lane past Park, turn left at Primary Wing to Grade IV; (b) Turn left from Entrance past Principal Office & Playground/Sports Room (or right along Service Lane past Primary Wing) to MDM Kitchen', true],
                    ['(a) Turn left from Entrance into Staff Parking; (b) Go straight out to Main Road', false],
                    ['Grade IV is next to the IT room on the far left', false],
                    ['MDM Kitchen is outside the school boundary on Main Road', false],
                ],
            ],
            [
                'name' => 'Q34. On Preet\'s sister\'s school sight map (page 32), Rajat is not feeling well and is in the Library. Describe the shortest route to take him to the Medical Room. Also compare Bholu\'s path (Playground to IT room) and Rani\'s path (Playground to Sports room) — which is longer?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'From Library, walk right past the Stage/Hall and Middle Wing corridor directly to the Medical Room in the top-right area (shortest path across the upper corridor). From the Playground, the Sports Room is right next to the top-right corner of the playground, whereas the IT room is further down on the far left past Staff Parking/Stage, so Bholu\'s path to the IT room is longer (Wait: from the centre of the Playground, both are near the corners — actually Sports Room is on the top-right edge and IT room is on the middle-left edge below Staff Parking, so Bholu\'s path from the Playground to the IT room is longer or requires exiting around the left wall).',
                'options' => [
                    ['Library → past Stage/Hall & upper corridor → Medical Room; from Playground, Bholu\'s path to IT room is longer than Rani\'s path to Sports room', true],
                    ['Library → Main Road → Primary Wing → Medical Room; Rani\'s path is longer', false],
                    ['Medical Room is inside the Library', false],
                    ['Both Bholu and Rani walk outside the school to reach their rooms', false],
                ],
            ],
            [
                'name' => 'Q35. Explain what a sight map is, how Gyan\'s drone photo helps in drawing a sight map of a school, and list 5 important places shown on Preet\'s sister\'s school map.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A sight map is a top-view layout showing where buildings, rooms, paths, and landmarks are located. A drone photo shows the whole school from above, making it easy to see the positions and shapes of buildings and paths. Five places: Playground, Library, Principal Office, Medical Room, Grade IV (also Stage, Hall, IT Room, Sports Room, MDM Kitchen, Park).',
                'options' => [
                    ['A sight map is a top-view layout of places and paths; a drone photo shows the school from above; places include Playground, Library, Principal Office, Medical Room, Grade IV', true],
                    ['A sight map is a list of student marks; a drone takes underwater photos', false],
                    ['A sight map shows only one classroom from the side', false],
                    ['There are no paths or rooms on a sight map', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Classroom Seating): Jagat\'s pet cat looks through the classroom window. There are 3 rows of desks (3 desks in each row). Jagat sits on the 3rd desk of Row 1 with a blue bag. A red bottle is on the 2nd desk of Row 2, and a notebook is on the 1st desk of Row 2. Answer: (i) How many desks are there in total in the 3×3 arrangement? (ii) Where is the red water bottle? (iii) Where is the notebook?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3 × 3 = 9 desks. (ii) Middle (2nd) desk of the second row. (iii) First desk of the second row.',
                'options' => [
                    ['(i) 9 desks, (ii) Middle desk of second row, (iii) First desk of second row', true],
                    ['(i) 6 desks, (ii) First desk of first row, (iii) Third desk of third row', false],
                    ['(i) 12 desks, (ii) Third desk of second row, (iii) Middle desk of third row', false],
                    ['(i) 9 desks, (ii) First desk of third row, (iii) Second desk of first row', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (3×3 Grid Game): Rani gives clues to Bholu for a 3×3 grid: Ball at (Row 1, Col 1), Apple at (Row 2, Col 2), Pencil at (Row 3, Col 1), Water Bottle at (Row 3, Col 2), Eraser at (Row 3, Col 3). Answer: (i) Which row has three objects? (ii) Which object is in the exact centre of the grid? (iii) How many empty cells remain in the grid?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Row 3 (Pencil, Water Bottle, Eraser). (ii) Apple at (Row 2, Col 2). (iii) 9 − 5 = 4 empty cells.',
                'options' => [
                    ['(i) Row 3, (ii) Apple, (iii) 4 empty cells', true],
                    ['(i) Row 1, (ii) Ball, (iii) 5 empty cells', false],
                    ['(i) Row 2, (ii) Water bottle, (iii) 3 empty cells', false],
                    ['(i) Row 3, (ii) Eraser, (iii) 2 empty cells', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Brick Drawings): Mini, Bholu, and Rani sit around a brick and draw it. Mini draws a long plain rectangle, Bholu draws a rectangle showing "7777", and Rani draws a small rectangle. Answer: (i) Whose drawing shows the top view? (ii) Whose drawing shows the side view? (iii) Why do all three drawings look different?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Bholu\'s drawing (shows 7777). (ii) Rani\'s drawing (small end face). (iii) Because they are viewing the same brick from three different positions/directions.',
                'options' => [
                    ['(i) Bholu, (ii) Rani, (iii) Different viewpoints of the same brick', true],
                    ['(i) Mini, (ii) Bholu, (iii) Three different bricks', false],
                    ['(i) Rani, (ii) Mini, (iii) The brick changed shape', false],
                    ['(i) Bholu, (ii) Mini, (iii) Different colours only', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Hide and Seek, Board Set-1', $questions);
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
