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

class Class4MathsChapter2HideAndSeekBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. In Scene 1 of "Hide and Seek", where is Jagat hiding?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Jagat climbs and hides in the tree.',
                'options' => [
                    ['Up in a tree', true],
                    ['Inside the school bus', false],
                    ['Under a table', false],
                    ['Behind the television', false],
                ],
            ],
            [
                'name' => 'Q2. Who clicked the picture of a tree from the front on page 25?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Jagat clicked a picture of a tree from the front.',
                'options' => [
                    ['Jagat', true],
                    ['Bholu', false],
                    ['Mini', false],
                    ['Rani', false],
                ],
            ],
            [
                'name' => 'Q3. Who drew the long plain rectangle (front view) of the brick on page 25?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mini\'s drawing shows the long plain rectangular front view of the brick.',
                'options' => [
                    ['Mini', true],
                    ['Bholu', false],
                    ['Rani', false],
                    ['Jagat', false],
                ],
            ],
            [
                'name' => 'Q4. Which view of a frying pan / tawa with a long handle is shown on page 26?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Looking down from above shows the round pan and handle in the top view.',
                'options' => [
                    ['Top view', true],
                    ['Front view', false],
                    ['Side view', false],
                    ['Bottom view', false],
                ],
            ],
            [
                'name' => 'Q5. Which view of a helmet is shown on page 26?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The helmet is shown from the side (side view), displaying the visor on the right.',
                'options' => [
                    ['Side view', true],
                    ['Top view', false],
                    ['Front view', false],
                    ['Back view', false],
                ],
            ],
            [
                'name' => 'Q6. Which view of a chair is shown on page 26?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The chair is shown from the front (front view).',
                'options' => [
                    ['Front view', true],
                    ['Top view', false],
                    ['Bottom view', false],
                    ['Aerial view', false],
                ],
            ],
            [
                'name' => 'Q7. Which 3D shape on page 27 has a triangle as its front view and a square divided into 4 triangles as its top view?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square pyramid has a triangular front view and a square top view with 4 triangles meeting at the apex.',
                'options' => [
                    ['Square pyramid', true],
                    ['Cube', false],
                    ['Triangular prism', false],
                    ['Cylinder', false],
                ],
            ],
            [
                'name' => 'Q8. In "Boxy Buildings" (page 27), what is the Top View of the 5-matchbox structure (3 across bottom, 2 stacked on the middle)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From the top view, you see 3 matchboxes side by side in a single row.',
                'options' => [
                    ['3 matchboxes side by side in a row', true],
                    ['5 separate matchboxes in a circle', false],
                    ['1 matchbox only', false],
                    ['4 matchboxes in a square', false],
                ],
            ],
            [
                'name' => 'Q9. On page 28 ("Cat Finds Jagat"), what is on the third desk in the first row?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Jagat is sitting on the third desk in the first row (with his blue bag).',
                'options' => [
                    ['Jagat and a blue bag', true],
                    ['A red water bottle', false],
                    ['A notebook', false],
                    ['An apple', false],
                ],
            ],
            [
                'name' => 'Q10. On page 28, which desk has the red water bottle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The middle desk of the second row has the red water bottle.',
                'options' => [
                    ['Middle desk of the second row', true],
                    ['First desk of the first row', false],
                    ['Third desk of the third row', false],
                    ['First desk of the second row', false],
                ],
            ],
            [
                'name' => 'Q11. In Bholu\'s 3×3 Grid Game (page 29), which corner has the Eraser?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The eraser is in the top right corner (Row 3, Column 3).',
                'options' => [
                    ['Top right corner', true],
                    ['Top left corner', false],
                    ['Bottom left corner', false],
                    ['Bottom right corner', false],
                ],
            ],
            [
                'name' => 'Q12. In Bholu\'s 3×3 Grid Game, how many total cells are in the grid?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 3×3 grid has 3 × 3 = 9 cells.',
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['12', false],
                    ['16', false],
                ],
            ],
            [
                'name' => 'Q13. In the 4×4 Treasure Hunt Grid (page 31), which object is at (Column 2, Row 2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The cat is at Column 2, Row 2.',
                'options' => [
                    ['Cat', true],
                    ['Car', false],
                    ['Mango', false],
                    ['Orange', false],
                ],
            ],
            [
                'name' => 'Q14. In the 4×4 Treasure Hunt Grid, which object is at (Column 4, Row 4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The flower is in the top-right corner at Column 4, Row 4.',
                'options' => [
                    ['Flower', true],
                    ['Mango', false],
                    ['Orange', false],
                    ['Car', false],
                ],
            ],
            [
                'name' => 'Q15. How many grid steps (no diagonals) are needed to go from the Cat at (2, 2) to the Car at (1, 4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 step left + 2 steps up = 3 steps.',
                'options' => [
                    ['3 steps', true],
                    ['2 steps', false],
                    ['4 steps', false],
                    ['5 steps', false],
                ],
            ],
            [
                'name' => 'Q16. How many grid steps (no diagonals) are needed to go from the Orange at (4, 1) to the Flower at (4, 4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'From (4,1) to (4,4) is 3 steps straight up.',
                'options' => [
                    ['3 steps', true],
                    ['4 steps', false],
                    ['2 steps', false],
                    ['5 steps', false],
                ],
            ],
            [
                'name' => 'Q17. On Preet\'s sister\'s school sight map (page 32), which road runs right outside the Entrance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Main Road runs along the bottom outside the Entrance.',
                'options' => [
                    ['Main Road', true],
                    ['Service Lane', false],
                    ['Playground', false],
                    ['Primary Wing', false],
                ],
            ],
            [
                'name' => 'Q18. On the school sight map, which two areas are labelled "Park"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Two green park areas lie between the Middle Wing/Principal Office and the Service Lane.',
                'options' => [
                    ['Two green areas inside the campus near Service Lane and Middle Wing', true],
                    ['Outside on Main Road', false],
                    ['Inside the Library', false],
                    ['Next to Staff Parking', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A drone flying above a school helps us draw a sight map easily. Reason (R): A drone captures a top-down aerial view showing all buildings, lawns, and paths.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains why a drone helps in drawing a sight map.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): In Bholu\'s 3×3 Grid, Row 1 is at the top and Row 3 is at the bottom. Reason (R): In Bholu\'s grid diagram, Row 1 is at the bottom and Row 3 is at the top.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (Row 1 is at the bottom and Row 3 is at the top in Bholu\'s grid), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. In Scene 4 of "Hide and Seek", why can Mini see the children playing better than someone hiding behind a bush?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Because Mini is looking from a higher vantage point, so she has a wider view over obstacles.',
                'options' => [
                    ['She is looking from a higher position, giving a wider view over obstacles', true],
                    ['She is hiding under a desk', false],
                    ['She is looking with her eyes shut', false],
                    ['Because the bush is taller than the building', false],
                ],
            ],
            [
                'name' => 'Q22. Name two objects from page 26 whose Top View is shown.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Slipper, Cup & Saucer, Hexagonal Pencil, Frying Pan (any two).',
                'options' => [
                    ['Slipper and Cup & Saucer (or Pencil / Frying pan)', true],
                    ['Television and School Bus', false],
                    ['Sofa and Chair', false],
                    ['Helmet and School Bus', false],
                ],
            ],
            [
                'name' => 'Q23. If you look at a triangular prism from the front, it looks like a rectangle. What does it look like from the top?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Its top view is a triangle.',
                'options' => [
                    ['A triangle', true],
                    ['A circle', false],
                    ['A pentagon', false],
                    ['A square', false],
                ],
            ],
            [
                'name' => 'Q24. In Bholu\'s 3×3 Grid Game, write the positions of the Pencil and the Eraser.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Pencil: Row 3, Column 1 (top left). Eraser: Row 3, Column 3 (top right).',
                'options' => [
                    ['Pencil: Row 3, Col 1; Eraser: Row 3, Col 3', true],
                    ['Pencil: Row 1, Col 1; Eraser: Row 2, Col 2', false],
                    ['Pencil: Row 3, Col 3; Eraser: Row 3, Col 1', false],
                    ['Pencil: Row 2, Col 1; Eraser: Row 1, Col 3', false],
                ],
            ],
            [
                'name' => 'Q25. On the 4×4 Treasure Hunt grid, how many steps are needed from START (left of Col 1, Row 1) to reach the Cat at (Col 2, Row 2)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 steps right (to Col 2, Row 1) + 1 step up (to Col 2, Row 2) = 3 steps.',
                'options' => [
                    ['3 steps (2 right, 1 up)', true],
                    ['2 steps', false],
                    ['5 steps', false],
                    ['1 step', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Explain why a single object (like a brick or a cup) has different Top, Front, and Side views.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A 3D object has length, width, and height. Looking from above (top view) shows length and width; looking from the front shows length and height; looking from the side shows width and height.',
                'options' => [
                    ['Looking from top, front, and side shows different faces and dimensions of the same 3D object', true],
                    ['Because the object shrinks when viewed from the side', false],
                    ['Only 2D shapes have different views', false],
                    ['Top view and side view are always identical for every object', false],
                ],
            ],
            [
                'name' => 'Q27. Describe the Top View and Front View of: (a) a Pencil (upright), (b) a Birthday Cap (cone), and (c) a Water Bottle (cylinder).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Pencil: Top view = hexagon/circle with tip dot; Front view = long rectangle with pointed tip. (b) Birthday cap: Top view = circle with centre dot; Front view = triangle. (c) Water bottle: Top view = circle; Front view = rectangle with cap.',
                'options' => [
                    ['(a) Top: hexagon/dot, Front: rectangle+tip; (b) Top: circle+dot, Front: triangle; (c) Top: circle, Front: rectangle', true],
                    ['(a) Top: triangle, Front: circle; (b) Top: square, Front: rectangle; (c) Top: triangle, Front: circle', false],
                    ['All three have square top views and circular front views', false],
                    ['None of these objects can be drawn from the top', false],
                ],
            ],
            [
                'name' => 'Q28. Look at the 3×3 classroom seating picture on page 28. Write what is on: (a) 3rd desk of 1st row, (b) 2nd desk of 2nd row, and (c) 1st desk of 2nd row.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Jagat with his blue bag; (b) Red water bottle; (c) Notebook.',
                'options' => [
                    ['(a) Jagat & blue bag, (b) Red water bottle, (c) Notebook', true],
                    ['(a) Notebook, (b) Blue bag, (c) Red water bottle', false],
                    ['(a) Apple, (b) Notebook, (c) Blue bag', false],
                    ['All three desks are completely empty', false],
                ],
            ],
            [
                'name' => 'Q29. In the 4×4 Treasure Hunt grid (page 31), write two different step-by-step paths from START (just left of Col 1, Row 1) to reach the Mango at (Col 3, Row 3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Path 1: Move 3 steps right to (3,1), then 2 steps up to (3,3) (total 5 steps). Path 2: Move 1 step right to (1,1), 2 steps up to (1,3), then 2 steps right to (3,3) (total 5 steps).',
                'options' => [
                    ['Path 1: 3 right, 2 up (5 steps); Path 2: 1 right, 2 up, 2 right (5 steps)', true],
                    ['Path 1: 2 steps; Path 2: 3 steps', false],
                    ['Path 1: 3 diagonal steps; Path 2: 4 diagonal steps', false],
                    ['Only 1 path exists to reach the Mango', false],
                ],
            ],
            [
                'name' => 'Q30. Look at the school sight map (page 32). Name the rooms along the left edge (top to bottom) and the rooms along the right edge (top to bottom).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Left edge (top to bottom): Parking (staff), IT room, Library, Parking (Students). Right edge (top to bottom): MDM kitchen / Sports room, Medical room, Classrooms, Grade IV.',
                'options' => [
                    ['Left edge: Parking (staff), IT room, Library, Parking (Students); Right edge: MDM kitchen/Sports room, Medical room, Classrooms, Grade IV', true],
                    ['Left edge: Grade IV, MDM kitchen; Right edge: Library, IT room', false],
                    ['Left edge: Main Road; Right edge: Playground', false],
                    ['All rooms are in the middle only', false],
                ],
            ],
            [
                'name' => 'Q31. Why is it important to use landmarks (like Stage, Park, Principal Office) when giving directions on a sight map?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Landmarks act as clear reference points so a visitor knows where to turn left, turn right, or go straight without getting lost.',
                'options' => [
                    ['Landmarks act as clear reference points showing where to turn or continue straight', true],
                    ['Landmarks make the map harder to read', false],
                    ['Landmarks are only for decoration', false],
                    ['Without landmarks, buildings move around', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Compare the three 3D shapes on page 27 (Cube, Triangular Prism, Square Pyramid) by describing their Top View, Front View, and Side View.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Cube: Top = square, Front = square, Side = square. Triangular Prism: Top = triangle, Front = rectangle, Side = rectangle. Square Pyramid: Top = square divided into 4 triangles, Front = triangle, Side = triangle.',
                'options' => [
                    ['Cube: square/square/square; Triangular Prism: triangle top, rectangle front & side; Square Pyramid: square+4 triangles top, triangle front & side', true],
                    ['All three shapes have circular top views', false],
                    ['Cube has a triangle front view; Square Pyramid has a rectangle top view', false],
                    ['Triangular Prism has a square top view and circular side view', false],
                ],
            ],
            [
                'name' => 'Q33. Draw/describe a 3×3 grid like Bholu\'s Grid (Row 1 at bottom to Row 3 at top; Col 1 at left to Col 3 at right) and place 5 objects at these clues: Ball at (R1,C1), Apple at (R2,C2), Pencil at (R3,C1), Water Bottle at (R3,C2), Eraser at (R3,C3). Also list the 4 empty cells.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Occupied: (R1,C1) Ball, (R2,C2) Apple, (R3,C1) Pencil, (R3,C2) Water Bottle, (R3,C3) Eraser. Empty cells: (R1,C2), (R1,C3), (R2,C1), (R2,C3).',
                'options' => [
                    ['Occupied: (1,1) Ball, (2,2) Apple, (3,1) Pencil, (3,2) Bottle, (3,3) Eraser; Empty: (1,2), (1,3), (2,1), (2,3)', true],
                    ['Empty cells: (3,1), (3,2), (3,3), (2,2)', false],
                    ['Occupied: (1,3) Ball, (2,1) Apple; Empty: 7 cells', false],
                    ['No empty cells remain in the 3×3 grid', false],
                ],
            ],
            [
                'name' => 'Q34. On the 4×4 Treasure Hunt grid (page 31), find the shortest number of steps (no diagonals) from START (left of Col 1, Row 1) to each object: (a) Orange (4,1), (b) Cat (2,2), (c) Mango (3,3), (d) Car (1,4), (e) Flower (4,4).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'From START (0,1): (a) Orange (4,1) = 4 steps; (b) Cat (2,2) = 3 steps; (c) Mango (3,3) = 5 steps; (d) Car (1,4) = 4 steps; (e) Flower (4,4) = 7 steps.',
                'options' => [
                    ['(a) Orange: 4, (b) Cat: 3, (c) Mango: 5, (d) Car: 4, (e) Flower: 7', true],
                    ['(a) Orange: 3, (b) Cat: 4, (c) Mango: 6, (d) Car: 5, (e) Flower: 8', false],
                    ['(a) Orange: 1, (b) Cat: 2, (c) Mango: 3, (d) Car: 4, (e) Flower: 5', false],
                    ['All five objects are 4 steps away from START', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to draw a sight map of your school from the entrance to your classroom, naming at least 4 steps and 4 landmarks you would include.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Step 1: Draw the entrance and main road at the bottom as a top view. Step 2: Mark main landmarks (e.g., Principal Office, Park, Playground, Library). Step 3: Draw corridors/paths connecting them. Step 4: Mark your classroom and trace the route from the entrance.',
                'options' => [
                    ['Draw top-view entrance/road, mark landmarks (Principal Office, Park, Playground, Library), draw paths/corridors, and mark classroom with route', true],
                    ['Draw only a side view of one desk', false],
                    ['Write a story without any map or landmarks', false],
                    ['Draw random circles with no paths', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Boxy Building): Jagat and Mini build a structure with 5 matchboxes (3 boxes in the bottom row, 1 on the middle box, and 1 on top). Answer: (i) How many boxes high is the tallest column in the middle? (ii) How many boxes are visible in the Front View? (iii) How many boxes are visible in the Top View?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 3 boxes high. (ii) All 5 boxes are visible in the Front View. (iii) 3 boxes in a row are visible in the Top View.',
                'options' => [
                    ['(i) 3 boxes high, (ii) 5 boxes, (iii) 3 boxes', true],
                    ['(i) 2 boxes high, (ii) 3 boxes, (iii) 5 boxes', false],
                    ['(i) 5 boxes high, (ii) 5 boxes, (iii) 1 box', false],
                    ['(i) 3 boxes high, (ii) 3 boxes, (iii) 2 boxes', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Sight Map): Look at Preet\'s sister\'s map (page 32). A new student enters from the Main Road through the Entrance to go to Grade IV in the Primary Wing. Answer: (i) Which lane is just inside the Entrance? (ii) Should the student go left or right along Service Lane to reach Primary Wing faster? (iii) Which room is right next to the Hall on its left?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Service Lane. (ii) Right along Service Lane, then left into Primary Wing. (iii) Stage (and Principal Office is below Stage/Hall).',
                'options' => [
                    ['(i) Service Lane, (ii) Right, (iii) Stage', true],
                    ['(i) Main Road, (ii) Left, (iii) MDM Kitchen', false],
                    ['(i) Middle Wing, (ii) Left, (iii) Sports Room', false],
                    ['(i) Service Lane, (ii) Left, (iii) Medical Room', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Tree Photography): Bholu looks at a tree from directly above (top view), while Jagat takes a photo of the same tree from the front. Answer: (i) Whose view shows the tree trunk clearly? (ii) Whose view shows a round green crown? (iii) Why do the two pictures look different?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Jagat\'s front view. (ii) Bholu\'s top view. (iii) Because they viewed the same tree from two different positions (front vs top).',
                'options' => [
                    ['(i) Jagat, (ii) Bholu, (iii) Different viewpoints (front vs top)', true],
                    ['(i) Bholu, (ii) Jagat, (iii) Different trees', false],
                    ['(i) Jagat, (ii) Jagat, (iii) Camera error', false],
                    ['(i) Bholu, (ii) Bholu, (iii) Different seasons', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Hide and Seek, Board Set-3', $questions);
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
