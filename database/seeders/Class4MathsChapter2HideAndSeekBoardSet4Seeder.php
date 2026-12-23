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

class Class4MathsChapter2HideAndSeekBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. In "Hide and Seek" (Scene 3), where is Bholu hiding?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Bholu is crouching near a potted plant beside the hut.',
                'options' => [
                    ['Near a potted plant beside the hut', true],
                    ['On top of the roof', false],
                    ['High up in the tree', false],
                    ['Inside the classroom', false],
                ],
            ],
            [
                'name' => 'Q2. If you look at a brick from the side (end face), what shape do you see?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The side view of a brick shows a small rectangle (as drawn by Rani).',
                'options' => [
                    ['A small rectangle', true],
                    ['A circle', false],
                    ['A triangle', false],
                    ['A pentagon', false],
                ],
            ],
            [
                'name' => 'Q3. Which view of a television set is shown on page 26?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The television screen and stand are facing forward in the front view.',
                'options' => [
                    ['Front view', true],
                    ['Top view', false],
                    ['Side view', false],
                    ['Back view', false],
                ],
            ],
            [
                'name' => 'Q4. Which of these objects on page 26 is shown from the SIDE view?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The red helmet is shown from the side view.',
                'options' => [
                    ['Helmet', true],
                    ['Slipper', false],
                    ['Cup and saucer', false],
                    ['School bus', false],
                ],
            ],
            [
                'name' => 'Q5. Which of these objects on page 26 is shown from the TOP view?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The frying pan, cup & saucer, slipper, and pencil are shown from the top view.',
                'options' => [
                    ['Frying pan', true],
                    ['School bus', false],
                    ['Sofa', false],
                    ['Television', false],
                ],
            ],
            [
                'name' => 'Q6. On page 27, which 3D shape has a square as its Front View and a square as its Side View?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cube looks like a square from front, side, and top views.',
                'options' => [
                    ['Cube', true],
                    ['Triangular prism', false],
                    ['Square pyramid', false],
                    ['Cone', false],
                ],
            ],
            [
                'name' => 'Q7. On page 27, how do Jagat and Mini make "Boxy Buildings"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'They stack empty matchboxes to create buildings and draw their front, back, and top views.',
                'options' => [
                    ['Using empty matchboxes', true],
                    ['Using round marbles', false],
                    ['Using paper circles', false],
                    ['Using rubber bands only', false],
                ],
            ],
            [
                'name' => 'Q8. On page 28 ("Cat Finds Jagat"), which row and desk has the blue bag?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The blue bag is on the third desk in the first row (with Jagat).',
                'options' => [
                    ['Third desk in the first row', true],
                    ['First desk in the second row', false],
                    ['Middle desk in the second row', false],
                    ['First desk in the third row', false],
                ],
            ],
            [
                'name' => 'Q9. On page 28, students are asked to draw an apple on which desk?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Question 5 asks: "Draw an apple on the third desk of the second row."',
                'options' => [
                    ['Third desk of the second row', true],
                    ['First desk of the first row', false],
                    ['Middle desk of the third row', false],
                    ['Second desk of the first row', false],
                ],
            ],
            [
                'name' => 'Q10. In Bholu\'s 3×3 Grid Game, what is the position of the Ball?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The ball is in the first row and first column (bottom left corner).',
                'options' => [
                    ['First row, first column', true],
                    ['Third row, third column', false],
                    ['Second row, second column', false],
                    ['Third row, first column', false],
                ],
            ],
            [
                'name' => 'Q11. In Bholu\'s 3×3 Grid Game, which object is in the third row and second column?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rani\'s clue states: "A water bottle in the third row and second column."',
                'options' => [
                    ['Water bottle', true],
                    ['Apple', false],
                    ['Pencil', false],
                    ['Eraser', false],
                ],
            ],
            [
                'name' => 'Q12. In the 4×4 Treasure Hunt Grid (page 31), how many steps are required to move from the Car at (1, 4) to the Flower at (4, 4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Moving along Row 4 from Column 1 to Column 4 takes 3 steps right.',
                'options' => [
                    ['3 steps', true],
                    ['4 steps', false],
                    ['2 steps', false],
                    ['6 steps', false],
                ],
            ],
            [
                'name' => 'Q13. From the Mango at (Col 3, Row 3) to the Flower at (Col 4, Row 4), how many grid steps (no diagonals) are needed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 step right + 1 step up = 2 steps.',
                'options' => [
                    ['2 steps', true],
                    ['1 step', false],
                    ['3 steps', false],
                    ['4 steps', false],
                ],
            ],
            [
                'name' => 'Q14. From the Cat at (Col 2, Row 2) to the Orange at (Col 4, Row 1), how many grid steps (no diagonals) are needed?',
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
                'name' => 'Q15. Who drew the sight map of the school on page 32?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Preet\'s elder sister made the sight map of the school.',
                'options' => [
                    ['Preet\'s elder sister', true],
                    ['Jagat\'s pet cat', false],
                    ['Bholu\'s brother', false],
                    ['The water delivery man', false],
                ],
            ],
            [
                'name' => 'Q16. On Preet\'s sister\'s school sight map, where is the Principal Office located?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Principal Office is near the Entrance and Stage/Hall on the left-middle side.',
                'options' => [
                    ['Near the Entrance and Stage/Hall', true],
                    ['Behind the MDM Kitchen', false],
                    ['Inside the Sports Room', false],
                    ['On the Main Road outside', false],
                ],
            ],
            [
                'name' => 'Q17. On the school sight map, which wing is labelled "Middle Wing"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The horizontal row of classrooms in the centre-top (above the Park) is labelled Middle Wing.',
                'options' => [
                    ['The central row of classrooms above the Park', true],
                    ['The parking lot for students', false],
                    ['The MDM Kitchen', false],
                    ['The Main Road', false],
                ],
            ],
            [
                'name' => 'Q18. Which view of a school does Gyan\'s flying drone show?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A flying drone shows an aerial / top view of the school.',
                'options' => [
                    ['Aerial / Top view', true],
                    ['Underground view', false],
                    ['Inside-classroom desk view', false],
                    ['Back-only view', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): In the Treasure Hunt grid, the Orange at (4,1) is closer to START (left of 1,1) than the Flower at (4,4). Reason (R): Orange takes 4 steps from START, whereas Flower takes 7 steps.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains why the Orange is closer than the Flower.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): A triangular prism looks like a rectangle from its front view. Reason (R): The side faces of a triangular prism are rectangles.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains why the front view is a rectangle.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Write the name and view of: (a) the school bus on page 26, and (b) the cup & saucer on page 26.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) School bus — Front view. (b) Cup and saucer — Top view.',
                'options' => [
                    ['(a) School bus: Front view; (b) Cup & saucer: Top view', true],
                    ['(a) School bus: Top view; (b) Cup & saucer: Side view', false],
                    ['(a) School bus: Side view; (b) Cup & saucer: Front view', false],
                    ['Both are shown from the back view', false],
                ],
            ],
            [
                'name' => 'Q22. On page 25, what does Bholu see when he looks at a tree from the top?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Bholu sees a round green crown of leaves (the trunk is hidden underneath).',
                'options' => [
                    ['A round green crown of leaves', true],
                    ['Only the brown trunk', false],
                    ['A rectangular brick', false],
                    ['Only roots', false],
                ],
            ],
            [
                'name' => 'Q23. In "Cat Finds Jagat" (page 28), which desk has the notebook and which desk has Jagat?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Notebook: first desk in the second row. Jagat: third desk in the first row.',
                'options' => [
                    ['Notebook: 1st desk of 2nd row; Jagat: 3rd desk of 1st row', true],
                    ['Notebook: 3rd desk of 1st row; Jagat: 1st desk of 2nd row', false],
                    ['Notebook: 2nd desk of 2nd row; Jagat: 2nd desk of 3rd row', false],
                    ['Both are on the 1st desk of 1st row', false],
                ],
            ],
            [
                'name' => 'Q24. In Bholu\'s 3×3 Grid Game, name the objects in Row 3 from Column 1 to Column 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Column 1: Pencil; Column 2: Water bottle; Column 3: Eraser.',
                'options' => [
                    ['Pencil, Water bottle, Eraser', true],
                    ['Ball, Apple, Eraser', false],
                    ['Eraser, Ball, Pencil', false],
                    ['Apple, Pencil, Ball', false],
                ],
            ],
            [
                'name' => 'Q25. On the 4×4 Treasure Hunt grid, find the number of steps (no diagonals) from the Mango (3, 3) to the Orange (4, 1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1 step right + 2 steps down = 3 steps.',
                'options' => [
                    ['3 steps', true],
                    ['2 steps', false],
                    ['4 steps', false],
                    ['5 steps', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. How does a square pyramid look different from a cube when viewed from (a) the front and (b) the top?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Front view: Square pyramid looks like a triangle, while a cube looks like a square. Top view: Square pyramid looks like a square divided into 4 triangles meeting at the centre, while a cube looks like a plain square.',
                'options' => [
                    ['Front: pyramid is a triangle, cube is a square; Top: pyramid is a square with 4 triangles, cube is a plain square', true],
                    ['Both look like circles from front and top', false],
                    ['Pyramid looks like a square from front and triangle from top', false],
                    ['Cube looks like a triangle from the top', false],
                ],
            ],
            [
                'name' => 'Q27. Describe what you would see if you drew the Top, Front, and Side views of a rectangular eraser.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Top view: large rectangle; Front view: long thin rectangle; Side view: small end rectangle.',
                'options' => [
                    ['Top: large rectangle; Front: long thin rectangle; Side: small end rectangle', true],
                    ['Top: circle; Front: triangle; Side: pentagon', false],
                    ['All three views are identical circles', false],
                    ['Side view is larger than top view', false],
                ],
            ],
            [
                'name' => 'Q28. In the 4×4 Treasure Hunt grid (page 31), trace two different 7-step paths from START (left of 1,1) to the Flower at (4,4) using up/down/left/right directions.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Path A: 4 steps right to (4,1), then 3 steps up to (4,4). Path B: 1 step right to (1,1), 3 steps up to (1,4), then 3 steps right to (4,4).',
                'options' => [
                    ['Path A: 4 right, 3 up; Path B: 1 right, 3 up, 3 right (both 7 steps)', true],
                    ['Path A: 3 steps; Path B: 4 steps', false],
                    ['Path A: 7 steps up only; Path B: 7 steps right only', false],
                    ['Diagonal shortcuts of 3 steps', false],
                ],
            ],
            [
                'name' => 'Q29. Look at Bholu\'s 3×3 Grid (page 29). If you start at the Ball (Row 1, Col 1) and move 1 step right and 1 step up, which object do you reach? If you then move 1 step up again, which object do you reach?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'From (R1,C1), 1 right + 1 up reaches (R2,C2) = Apple. Moving 1 more step up reaches (R3,C2) = Water bottle.',
                'options' => [
                    ['First: Apple at (R2,C2); Second: Water bottle at (R3,C2)', true],
                    ['First: Pencil; Second: Eraser', false],
                    ['First: Eraser; Second: Ball', false],
                    ['First: Water bottle; Second: Apple', false],
                ],
            ],
            [
                'name' => 'Q30. On Preet\'s sister\'s school sight map (page 32), which places are located around the Playground?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Around the Playground are Staff Parking and IT room (left), Stage and Hall (bottom-left), Middle Wing classrooms (bottom-right), and Sports room / Medical room (right).',
                'options' => [
                    ['Parking (staff), IT room, Stage, Hall, Middle Wing Classrooms, Sports room, Medical room', true],
                    ['Main Road and Student Parking only', false],
                    ['Only Grade IV and Service Lane', false],
                    ['There are no rooms near the Playground', false],
                ],
            ],
            [
                'name' => 'Q31. In the school sight map, why would Bholu\'s walk from the Playground to the IT room differ from Rani\'s walk from the Playground to the Sports room?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The Sports room is right at the top-right edge of the playground (very short walk), while the IT room is on the left side below Staff Parking (longer walk past the Stage/exit).',
                'options' => [
                    ['Sports room is right at the top-right of the playground, while the IT room is farther away on the left side below Staff Parking', true],
                    ['IT room is inside the playground itself', false],
                    ['Sports room is outside on Main Road', false],
                    ['Both rooms are at the exact same spot', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Match all 9 objects on page 26 with their correct View (Front view, Top view, or Side view): TV, Sofa, Slipper, Cup & Saucer, School Bus, Chair, Pencil, Frying Pan, Helmet.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Front view: TV, Sofa, School Bus, Chair. Top view: Slipper, Cup & Saucer, Pencil, Frying Pan. Side view: Helmet.',
                'options' => [
                    ['Front: TV, Sofa, Bus, Chair; Top: Slipper, Cup & Saucer, Pencil, Frying Pan; Side: Helmet', true],
                    ['Front: Slipper, Pencil; Top: TV, Sofa, Bus; Side: Chair, Frying Pan', false],
                    ['All 9 are Top view', false],
                    ['Front: Helmet, Frying Pan; Top: Bus, Sofa; Side: TV', false],
                ],
            ],
            [
                'name' => 'Q33. Describe the "Cat Finds Jagat" classroom activity (page 28) completely: where the cat sits, how rows and desks are arranged, and the exact positions of Jagat, the blue bag, the red water bottle, and the notebook.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Jagat\'s pet cat sits on the classroom window looking at 3 rows of 3 desks. Jagat sits on the 3rd desk of the 1st row with his blue bag. The red water bottle is on the middle (2nd) desk of the 2nd row, and the notebook is on the 1st desk of the 2nd row.',
                'options' => [
                    ['Cat sits on window; 3×3 desks; Jagat & blue bag on 3rd desk of 1st row; red bottle on 2nd desk of 2nd row; notebook on 1st desk of 2nd row', true],
                    ['Cat sits on teacher\'s chair; 2×2 desks; Jagat on 1st desk of 3rd row', false],
                    ['Notebook is on 3rd desk of 1st row and blue bag is on window', false],
                    ['There are 5 rows of 5 desks', false],
                ],
            ],
            [
                'name' => 'Q34. Explain how to build a Boxy Building with 5 matchboxes (3 at bottom, 1 in middle, 1 on top) and describe how to challenge a friend to match your Front, Side, and Top view drawings to the right building.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Arrange 3 matchboxes in a row and stack 2 more on the middle box. Draw the Front view (inverted T of 5 boxes), Side view (1 column of 3 boxes), and Top view (3 boxes in a row). A friend uses these three views together to rebuild or identify the exact 3D arrangement.',
                'options' => [
                    ['Place 3 boxes in a row with 2 stacked on the middle; Front shows inverted-T, Side shows 3-high column, Top shows 3 in a row; friend matches all 3 views to identify the building', true],
                    ['Draw only 1 circle and ask friend to guess the boxes', false],
                    ['Top view alone shows how tall the middle stack is', false],
                    ['Side view shows 5 boxes in a horizontal line', false],
                ],
            ],
            [
                'name' => 'Q35. Write a complete guide for the 4×4 Treasure Hunt Grid Game (page 30–31), explaining coordinates (Column, Row), allowed moves, and how to compare distances from START to Car (1,4), Cat (2,2), Mango (3,3), Orange (4,1), and Flower (4,4).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Each square has a Column (1–4) and Row (1–4). Players move up, down, left, or right (no diagonals). From START (left of 1,1): Cat = 3 steps, Car = 4 steps, Orange = 4 steps, Mango = 5 steps, Flower = 7 steps.',
                'options' => [
                    ['Use (Column, Row) with up/down/left/right moves (no diagonals); steps from START: Cat=3, Car=4, Orange=4, Mango=5, Flower=7', true],
                    ['Use diagonal jumps only; Flower=2 steps, Cat=6 steps', false],
                    ['Grid has 3 columns and 5 rows', false],
                    ['Steps from START are identical for all objects', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Grid Clues): Bholu draws a 3×3 grid with Row 1 at the bottom and Col 1 on the left. He places: Ball at (R1,C1), Apple at (R2,C2), Pencil at (R3,C1), Water Bottle at (R3,C2), Eraser at (R3,C3). Answer: (i) Which objects are in Column 1? (ii) Which objects are in Column 2? (iii) Which object is alone in Column 3?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Column 1: Ball and Pencil. (ii) Column 2: Apple and Water Bottle. (iii) Column 3: Eraser.',
                'options' => [
                    ['(i) Ball & Pencil, (ii) Apple & Water Bottle, (iii) Eraser', true],
                    ['(i) Apple & Eraser, (ii) Ball & Pencil, (iii) Water Bottle', false],
                    ['(i) Water Bottle & Eraser, (ii) Ball, (iii) Pencil', false],
                    ['(i) Ball only, (ii) Pencil only, (iii) Apple', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Map Directions): On page 32, Rajat is in the Library and needs to reach the Medical Room. Answer: (i) Which two rooms/areas does Rajat pass right after leaving the Library toward the centre? (ii) In which corner of the school map is the Medical Room? (iii) Which room is right next to the Medical Room at the top?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Stage and Hall (or Principal Office). (ii) Top-right area. (iii) Sports Room (and MDM Kitchen to its right).',
                'options' => [
                    ['(i) Stage & Hall, (ii) Top-right area, (iii) Sports Room', true],
                    ['(i) Student Parking, (ii) Bottom-left corner, (iii) IT Room', false],
                    ['(i) Grade IV, (ii) Bottom-right corner, (iii) Library', false],
                    ['(i) Main Road, (ii) Centre, (iii) Entrance', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Hide and Seek Viewpoints): In Scene 1 (page 24), Rani stands near the front of the hut, Jagat is in the tree, Mini is on the roof, and Bholu is beside the hut. Answer: (i) Who has the best top view of the yard? (ii) If Rani faces the hut, can she see Mini on the back roof? (iii) Why can we see all four children in Scene 1?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Mini (on the roof). (ii) No, the roof slope/hut blocks her view. (iii) Because Scene 1 is drawn from a high aerial viewpoint showing the whole yard.',
                'options' => [
                    ['(i) Mini, (ii) No, (iii) Scene 1 is shown from a high aerial viewpoint', true],
                    ['(i) Bholu, (ii) Yes, (iii) Scene 1 is drawn from underground', false],
                    ['(i) Rani, (ii) Yes, (iii) The hut is invisible', false],
                    ['(i) Jagat, (ii) Yes, (iii) Scene 1 is a close-up of the door', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Hide and Seek, Board Set-4', $questions);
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
