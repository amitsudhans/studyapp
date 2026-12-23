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

class Class4MathsChapter1ShapesAroundUsBoardSet2Seeder extends Seeder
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
            ['name' => 'Chapter 1: Shapes Around Us', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => 'Q1. Which Delhi monument is noted in the chapter as a World Heritage site and the tallest building made of bricks?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Qutub Minar is a World Heritage site and the tallest building made up of bricks.',
                'options' => [
                    ['Qutub Minar', true],
                    ['India Gate', false],
                    ['Jantar Mantar', false],
                    ['Sansad Bhawan', false],
                ],
            ],
            [
                'name' => 'Q2. How many rectangular faces does a rectangular prism (cuboid) have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cuboid (rectangular prism) has 6 flat rectangular faces.',
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['5', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q3. In any pyramid, all the triangular side faces meet at:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All triangular side faces of a pyramid meet at one common point (the apex).',
                'options' => [
                    ['One common point', true],
                    ['Two parallel circles', false],
                    ['Four separate squares', false],
                    ['A curved edge', false],
                ],
            ],
            [
                'name' => 'Q4. How many edges and corners does a square pyramid have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square pyramid has 5 faces, 5 corners (V), and 8 edges (E).',
                'options' => [
                    ['8 edges and 5 corners', true],
                    ['6 edges and 4 corners', false],
                    ['9 edges and 6 corners', false],
                    ['12 edges and 8 corners', false],
                ],
            ],
            [
                'name' => 'Q5. What is the value of F + V − E for a triangular prism (F = 5, V = 6, E = 9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'F + V − E = 5 + 6 − 9 = 2.',
                'options' => [
                    ['2', true],
                    ['0', false],
                    ['4', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Q6. Can you construct a closed 3D polyhedron using only 3 flat faces?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No, the minimum number of flat faces needed to close a 3D polyhedron is 4 (a triangular pyramid).',
                'options' => [
                    ['No, at least 4 flat faces are needed', true],
                    ['Yes, a cube has 3 flat faces', false],
                    ['Yes, a square pyramid has 3 flat faces', false],
                    ['Yes, any prism has 3 flat faces', false],
                ],
            ],
            [
                'name' => 'Q7. On a standard die, which face is opposite to the face numbered 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Opposite faces on a standard die sum to 7, so 7 − 3 = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['5', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q8. Which 3D shape has 1 flat face, 1 curved face, and 1 edge?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cone has 1 flat circular face, 1 curved face, and 1 circular edge.',
                'options' => [
                    ['Cone', true],
                    ['Cylinder', false],
                    ['Sphere', false],
                    ['Cuboid', false],
                ],
            ],
            [
                'name' => 'Q9. Which 3D shape has 5 faces, 6 corners, and 9 edges, with 2 triangular faces?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangular prism has 2 triangular faces and 3 rectangular faces (total 5 faces), 6 corners, and 9 edges.',
                'options' => [
                    ['Triangular prism', true],
                    ['Square pyramid', false],
                    ['Triangular pyramid', false],
                    ['Hexagonal prism', false],
                ],
            ],
            [
                'name' => 'Q10. Which net folds to make a cylinder?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cylinder net consists of 1 rectangle and 2 circles on opposite sides.',
                'options' => [
                    ['1 rectangle and 2 circles', true],
                    ['6 squares', false],
                    ['4 triangles', false],
                    ['1 pentagon and 5 triangles', false],
                ],
            ],
            [
                'name' => 'Q11. How many right angles are formed when you fold a piece of paper once in half and then once more across the crease?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Folding a paper into quarters creates 4 right angles around the centre point.',
                'options' => [
                    ['4 right angles', true],
                    ['1 right angle', false],
                    ['2 right angles', false],
                    ['6 right angles', false],
                ],
            ],
            [
                'name' => 'Q12. An angle that is MORE than a right angle (and less than a straight line) is called an:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An angle larger than a right angle is called an obtuse angle.',
                'options' => [
                    ['Obtuse angle', true],
                    ['Acute angle', false],
                    ['Right angle', false],
                    ['Zero angle', false],
                ],
            ],
            [
                'name' => 'Q13. How many right angles does a rectangle have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A rectangle has all 4 angles as right angles.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['1', false],
                ],
            ],
            [
                'name' => 'Q14. Why is a square considered a special case of a rectangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square has 4 right angles like every rectangle, plus all 4 sides are equal.',
                'options' => [
                    ['It has 4 right angles and all 4 sides equal', true],
                    ['It has 3 sides and 3 angles', false],
                    ['It has no right angles', false],
                    ['It has curved edges', false],
                ],
            ],
            [
                'name' => 'Q15. A 5-sided shape with all sides equal is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 5-sided polygon is called a pentagon.',
                'options' => [
                    ['Pentagon', true],
                    ['Hexagon', false],
                    ['Triangle', false],
                    ['Square', false],
                ],
            ],
            [
                'name' => 'Q16. All diameters of a circle pass through which point?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every diameter of a circle passes through the centre of the circle.',
                'options' => [
                    ['The centre of the circle', true],
                    ['Only the outer edge', false],
                    ['A corner outside the circle', false],
                    ['None of the points inside', false],
                ],
            ],
            [
                'name' => 'Q17. If the diameter of a circular plate is 20 cm, what is its radius?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Radius is half of the diameter: 20 ÷ 2 = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['40 cm', false],
                    ['20 cm', false],
                    ['5 cm', false],
                ],
            ],
            [
                'name' => 'Q18. Which instrument in the geometry box is used to draw neat circles of a chosen radius?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A compass is used to draw circles easily.',
                'options' => [
                    ['Compass', true],
                    ['Eraser', false],
                    ['Scissors', false],
                    ['Protractor only', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A straw square changes into a tilted diamond/rhombus shape when pushed gently. Reason (R): Four-sided straw shapes are not rigid unless supported diagonally.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R explains why a straw square changes shape when pushed.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): A sphere has no flat faces and no straight edges. Reason (R): A sphere has only one continuous curved surface.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R is the correct explanation of A.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Name the 3D shapes with (a) 1 flat face and (b) 2 flat faces.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Cone has 1 flat circular face. (b) Cylinder has 2 flat circular faces.',
                'options' => [
                    ['(a) Cone, (b) Cylinder', true],
                    ['(a) Sphere, (b) Cube', false],
                    ['(a) Cube, (b) Triangular prism', false],
                    ['(a) Cylinder, (b) Cone', false],
                ],
            ],
            [
                'name' => 'Q22. Write the number of faces, corners, and edges of a pentagonal pyramid (10 straws and 6 clay balls).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A pentagonal pyramid has 6 faces (1 pentagon + 5 triangles), 6 corners (clay balls), and 10 edges (straws).',
                'options' => [
                    ['Faces = 6, Corners = 6, Edges = 10', true],
                    ['Faces = 7, Corners = 10, Edges = 15', false],
                    ['Faces = 5, Corners = 5, Edges = 8', false],
                    ['Faces = 6, Corners = 8, Edges = 12', false],
                ],
            ],
            [
                'name' => 'Q23. Name two objects in your classroom that have (a) an acute angle and (b) an obtuse angle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Acute angle: open scissors, tip of a sharpened pencil/divider. (b) Obtuse angle: partially opened laptop screen or open book spread wide.',
                'options' => [
                    ['(a) Open scissors / pencil tip; (b) Open laptop lid / wide-open book', true],
                    ['(a) Square blackboard corner; (b) Rectangular door corner', false],
                    ['(a) Round clock; (b) Globe', false],
                    ['(a) Rectangular ruler corner; (b) Window corner', false],
                ],
            ],
            [
                'name' => 'Q24. What is the difference between the radius and the diameter of a circle?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A radius joins the centre to the border, while a diameter passes through the centre joining two opposite points on the border (and is twice the radius).',
                'options' => [
                    ['Radius joins centre to border; Diameter passes through centre from border to border and equals 2 × radius', true],
                    ['Radius is outside the circle; Diameter is always smaller than radius', false],
                    ['Both are equal in length', false],
                    ['Radius is a 3D shape; Diameter is a 2D shape', false],
                ],
            ],
            [
                'name' => 'Q25. How many sides and angles does a hexagon have? State the rule connecting sides and angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A hexagon has 6 sides and 6 angles. In any polygon, the number of sides equals the number of angles.',
                'options' => [
                    ['6 sides and 6 angles; number of sides = number of angles', true],
                    ['5 sides and 6 angles; angles are always 1 more than sides', false],
                    ['6 sides and 4 angles; no fixed rule', false],
                    ['8 sides and 8 angles', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Sort these 3D shapes into "All faces look the same" and "All faces do not look the same": Cube, Cuboid, Square Pyramid, Cylinder, Cone.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'All faces look the same: Cube (all 6 are identical squares). All faces do not look the same: Cuboid, Square Pyramid, Cylinder, Cone.',
                'options' => [
                    ['All faces same: Cube; Not all same: Cuboid, Square Pyramid, Cylinder, Cone', true],
                    ['All faces same: Cube, Cuboid; Not all same: Cylinder, Cone, Square Pyramid', false],
                    ['All faces same: Square Pyramid; Not all same: Cube, Cuboid', false],
                    ['All five shapes have all faces looking the same', false],
                ],
            ],
            [
                'name' => 'Q27. Sort these 3D shapes into "Shapes with curved edges" and "Shapes with straight edges": Cylinder, Cone, Cube, Triangular Prism, Square Pyramid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Curved edges: Cylinder, Cone. Straight edges: Cube, Triangular Prism, Square Pyramid.',
                'options' => [
                    ['Curved edges: Cylinder, Cone; Straight edges: Cube, Triangular Prism, Square Pyramid', true],
                    ['Curved edges: Cube, Cone; Straight edges: Cylinder, Triangular Prism', false],
                    ['Curved edges: Square Pyramid; Straight edges: Cylinder, Cone', false],
                    ['All five shapes have curved edges', false],
                ],
            ],
            [
                'name' => 'Q28. Identify all angles inside the capital letter A (formed by two slanted sides and a horizontal crossbar).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Inside the top triangle of A there are 3 acute angles; below the horizontal crossbar on the two legs there are 2 obtuse angles.',
                'options' => [
                    ['3 acute angles inside the top triangle and 2 obtuse angles below the crossbar', true],
                    ['5 right angles only', false],
                    ['2 acute angles and 3 right angles', false],
                    ['Only 1 acute angle and no other angles', false],
                ],
            ],
            [
                'name' => 'Q29. Explain what happens when you push one side of (a) a straw triangle, (b) a straw square, and (c) a straw pentagon.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) The triangle stays rigid and keeps its shape. (b) The square tilts into a rhombus with acute and obtuse angles. (c) The pentagon also changes shape and its angles change.',
                'options' => [
                    ['(a) Triangle stays rigid; (b) Square tilts into acute/obtuse angles; (c) Pentagon changes shape and angles', true],
                    ['All three shapes stay completely rigid', false],
                    ['Triangle tilts, while square and pentagon stay rigid', false],
                    ['All three turn into circles', false],
                ],
            ],
            [
                'name' => 'Q30. How many matchsticks must be removed from a 6-triangle matchstick figure (made of 12 matchsticks) to leave only 3 triangles, or how can 2 triangles be made with 5 matchsticks?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Two triangles sharing one common side use 3 + 3 − 1 = 5 matchsticks. Removing 4 outer/shared matchsticks carefully from the given pattern leaves 3 separate triangles.',
                'options' => [
                    ['Two triangles sharing 1 common matchstick need 5 matchsticks; removing 4 specific matchsticks leaves 3 triangles', true],
                    ['Two triangles need 2 matchsticks; removing 1 leaves 3 triangles', false],
                    ['Two triangles need 8 matchsticks; removing 6 leaves 3 triangles', false],
                    ['Matchsticks cannot share sides', false],
                ],
            ],
            [
                'name' => 'Q31. Write the number of right angles in: (a) a rectangle, (b) a square, (c) a right-angled triangle, and (d) an equilateral triangle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Rectangle: 4 right angles; (b) Square: 4 right angles; (c) Right-angled triangle: 1 right angle; (d) Equilateral triangle: 0 right angles.',
                'options' => [
                    ['(a) 4, (b) 4, (c) 1, (d) 0', true],
                    ['(a) 4, (b) 2, (c) 2, (d) 3', false],
                    ['(a) 2, (b) 4, (c) 1, (d) 1', false],
                    ['(a) 4, (b) 4, (c) 0, (d) 3', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Look at three views of the same coloured cube: View 1 shows Top=Green, Front=Orange, Right=Yellow; View 2 shows Top=Purple, Front=Orange, Right=Green; View 3 shows Top=Red, Front=Blue, Right=Yellow. Find the colours opposite to: (a) Red, (b) Yellow, and (c) Orange.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'In Views 1 & 2, Orange is adjacent to Green, Yellow, and Purple; rotating Green from Top to Right around Orange puts Purple on Top, so Purple is opposite Yellow? Let us check: View 1→View 2 rotates 90° clockwise around Front(Orange), so Top(Green)→Right(Green), Left→Top(Purple). Thus Purple is opposite Yellow! View 3 has Right=Yellow, Top=Red, Front=Blue; since Purple is opposite Yellow, looking at Yellow on Right with Orange in Front has Green on Top; rotating Yellow to Right with Red on Top & Blue in Front means Red is opposite Green and Blue is opposite Orange! Therefore: Red is opposite Green, Yellow is opposite Purple, and Orange is opposite Blue.',
                'options' => [
                    ['(a) Red is opposite Green, (b) Yellow is opposite Purple, (c) Orange is opposite Blue', true],
                    ['(a) Red is opposite Yellow, (b) Yellow is opposite Green, (c) Orange is opposite Purple', false],
                    ['(a) Red is opposite Blue, (b) Yellow is opposite Orange, (c) Orange is opposite Green', false],
                    ['(a) Red is opposite Purple, (b) Yellow is opposite Red, (c) Orange is opposite Yellow', false],
                ],
            ],
            [
                'name' => 'Q33. Describe how to draw a 6-petal flower design inside a circle using a compass (Steps 1, 2, and 3 from the chapter) and how to mark its centre, radius, and diameter.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Step 1: Draw a central circle with a compass. Step 2: Keeping the same radius, place the compass needle on the circle border to draw overlapping circles around it. Step 3: Colour the overlapping petals to form the flower design. Mark the needle point as centre, a line from centre to border as radius, and a full line through the centre as diameter.',
                'options' => [
                    ['Draw a circle, then draw overlapping circles of the same radius centred on its border to form petals; mark centre, radius (centre to border), and diameter (border to border through centre)', true],
                    ['Draw 6 separate squares around a triangle and shade them', false],
                    ['Change the compass radius for every petal so none overlap', false],
                    ['Draw only straight lines without using a compass', false],
                ],
            ],
            [
                'name' => 'Q34. Sort 3D shapes into a Venn diagram with Circle A = "Shapes with curved faces" and Circle B = "Shapes with flat faces": Sphere, Cone, Cylinder, Cube, Cuboid, Square Pyramid.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Only A (curved face only): Sphere. Only B (flat faces only): Cube, Cuboid, Square Pyramid. Both A and B (both curved and flat faces): Cone, Cylinder.',
                'options' => [
                    ['Only A: Sphere; Only B: Cube, Cuboid, Square Pyramid; Both A & B: Cone, Cylinder', true],
                    ['Only A: Cone, Cylinder; Only B: Sphere; Both A & B: Cube', false],
                    ['Only A: Cube, Cuboid; Only B: Sphere; Both A & B: Square Pyramid', false],
                    ['All shapes belong in Both A & B', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to divide (a) a right triangle on a dot grid into 1 square and 2 triangles using 2 lines, and (b) a square on a dot grid into 3 triangles using 2 lines.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) From the midpoint of the hypotenuse (slanted side) of the right triangle, draw one horizontal line and one vertical line to the two perpendicular sides: this creates 1 square in the corner and 2 smaller triangles. (b) In a square, draw one diagonal from a corner to the opposite corner (2 triangles), then draw a second line from one corner to a point on an opposite/adjacent side (or midpoint) to split one triangle into 2, giving 3 triangles total.',
                'options' => [
                    ['(a) Draw a horizontal and vertical line from the slanted side midpoint to form 1 square + 2 triangles; (b) Draw a diagonal and a line from a corner to an edge to form 3 triangles', true],
                    ['(a) Draw two parallel slanted lines; (b) Draw two horizontal lines', false],
                    ['(a) Draw a circle inside; (b) Draw 4 intersecting diagonals', false],
                    ['It is impossible to divide a square into 3 triangles with 2 lines', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Cube Towers): Students build stepped cube towers from the Jaadui Pitara Kit. Tower D has 4 layers: bottom layer 4×4? Let us count the pyramid-like tower in Fig. C/D: Layer 1 (top) = 1 cube, Layer 2 = 4 cubes (2×2), Layer 3 = 9 cubes (3×3), Layer 4 (bottom) = 16 cubes (4×4). Answer: (i) How many cubes are in the top 2 layers together? (ii) How many cubes are in the 3rd layer? (iii) Find the total number of cubes in all 4 layers.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1 + 4 = 5 cubes. (ii) 9 cubes. (iii) 1 + 4 + 9 + 16 = 30 cubes.',
                'options' => [
                    ['(i) 5 cubes, (ii) 9 cubes, (iii) 30 cubes', true],
                    ['(i) 4 cubes, (ii) 6 cubes, (iii) 20 cubes', false],
                    ['(i) 5 cubes, (ii) 8 cubes, (iii) 28 cubes', false],
                    ['(i) 3 cubes, (ii) 9 cubes, (iii) 24 cubes', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Squiggly & Wiggly Spiders): Squiggly makes a triangular web and checks if she can walk along every wall once and return to A. Her brother Wiggly makes a rectangular grid web. Answer: (i) If a spider web uses 5 matchsticks to form 2 triangles, how many sides are shared? (ii) In a rectangle, what kind of angles do the walls make at each corner? (iii) Can a rectangle change shape if pushed at a corner?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1 shared side. (ii) Right angles. (iii) Yes, a rectangle tilts when pushed.',
                'options' => [
                    ['(i) 1 shared side, (ii) Right angles, (iii) Yes, it tilts', true],
                    ['(i) 2 shared sides, (ii) Acute angles, (iii) No, it is rigid', false],
                    ['(i) 0 shared sides, (ii) Obtuse angles, (iii) Yes, it becomes a circle', false],
                    ['(i) 1 shared side, (ii) Obtuse angles, (iii) No, it stays square', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Carpet Circle Design): A weaver creates a circular carpet with a 6-petal flower in the middle. The distance from the centre dot to the outer edge of the circle is 45 cm. Answer: (i) What is the 45 cm distance called? (ii) What is the diameter of the circular carpet? (iii) Do all diameters of this carpet pass through the centre dot?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Radius. (ii) Diameter = 2 × 45 = 90 cm. (iii) Yes, all diameters pass through the centre.',
                'options' => [
                    ['(i) Radius, (ii) 90 cm, (iii) Yes', true],
                    ['(i) Diameter, (ii) 22.5 cm, (iii) No', false],
                    ['(i) Radius, (ii) 45 cm, (iii) Only two diameters', false],
                    ['(i) Edge, (ii) 135 cm, (iii) Yes', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Shapes Around Us, Board Set-2', $questions);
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
