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

class Class8MathsPart2Chapter4ExploringSomeGeometricThemesBoardSet2Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part-II Chapter 4: Exploring Some Geometric Themes', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S2] Q1. Who is the modern fractal artist mentioned in the chapter for works like Smaller and Smaller?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['M. C. Escher', true],
                    ['Von Koch', false],
                    ['Sierpinski', false],
                    ['Nikola Tesla', false],
                ],
                'solution' => "Step 1: M. C. Escher is the famous artist known for self-similar, fractal-like artworks such as ‘Smaller and Smaller’.\nAnswer: M. C. Escher",
            ],
            [
                'name' => '[Board S2] Q2. In the Sierpinski Carpet, what is H₀ (number of holes at Step 0)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['8', false],
                    ['9', false],
                ],
                'solution' => "Step 1: At Step 0, we start with 1 solid square and no holes, so H₀ = 0.\nAnswer: 0",
            ],
            [
                'name' => '[Board S2] Q3. In the Sierpinski Gasket, a starting equilateral triangle is divided into how many smaller congruent equilateral triangles in Step 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Joining the midpoints of the three sides divides the equilateral triangle into 4 smaller congruent equilateral triangles.\nAnswer: 4",
            ],
            [
                'name' => '[Board S2] Q4. After removing the central triangle in Step 1 of the Sierpinski Gasket, how many triangles remain?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['1', false],
                    ['2', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Out of 4 congruent triangles, 1 central triangle is removed, leaving 3 triangles.\nAnswer: 3",
            ],
            [
                'name' => '[Board S2] Q5. Which mathematician first described the Koch Snowflake in 1904?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Von Koch', true],
                    ['Sierpinski', false],
                    ['M. C. Escher', false],
                    ['Gauss', false],
                ],
                'solution' => "Step 1: Swedish mathematician Helge von Koch first described the Koch Snowflake in 1904.\nAnswer: Von Koch",
            ],
            [
                'name' => '[Board S2] Q6. A square pyramid has how many triangular faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['5', false],
                ],
                'solution' => "Step 1: A square pyramid has 1 square base and 4 triangular lateral faces.\nAnswer: 4",
            ],
            [
                'name' => '[Board S2] Q7. A pentagonal prism has how many total faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['5', false],
                    ['6', false],
                    ['10', false],
                ],
                'solution' => "Step 1: For an n-gonal prism (n = 5), Faces = n + 2 = 5 + 2 = 7.\nAnswer: 7",
            ],
            [
                'name' => '[Board S2] Q8. A pentagonal pyramid has how many edges?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['5', false],
                    ['6', false],
                    ['15', false],
                ],
                'solution' => "Step 1: For an n-gonal pyramid (n = 5), Edges = 2n = 2 × 5 = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S2] Q9. A hexagonal prism has how many vertices?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['6', false],
                    ['8', false],
                    ['18', false],
                ],
                'solution' => "Step 1: For an n-gonal prism (n = 6), Vertices = 2n = 2 × 6 = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S2] Q10. When a cone is slit open along a slant generator line and unrolled flat, the boundary of the net forms a portion of a circle centred at the:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Cone apex (O)', true],
                    ['Base centre', false],
                    ['Midpoint of the base', false],
                    ['Circumference', false],
                ],
                'solution' => "Step 1: Unrolling a cone’s curved surface forms a circular sector whose centre is the cone’s apex (O) and whose radius equals the slant height.\nAnswer: Cone apex (O)",
            ],
            [
                'name' => '[Board S2] Q11. For a line segment of actual length l and projection length p on a plane, when is p = l?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['When the line is parallel to the plane', true],
                    ['When the line is perpendicular to the plane', false],
                    ['Never', false],
                    ['Only if l = 1', false],
                ],
                'solution' => "Step 1: When a line segment is parallel to the projection plane, its orthogonal projection has the exact same length l.\nAnswer: When the line is parallel to the plane",
            ],
            [
                'name' => '[Board S2] Q12. When a line segment is perpendicular to a plane, what is the length of its projection p?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['p = 0 (a single point)', true],
                    ['p = l', false],
                    ['p = 2l', false],
                    ['p = l/2', false],
                ],
                'solution' => "Step 1: All points on a segment perpendicular to the plane drop to the same foot point, so its projection is a single point of length p = 0.\nAnswer: p = 0 (a single point)",
            ],
            [
                'name' => '[Board S2] Q13. Which traditional African item is cited in the chapter for fractal diamond patterns?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Nigerian Fulani wedding blanket', true],
                    ['Kente cloth', false],
                    ['Maasai shield', false],
                    ['Zulu basket', false],
                ],
                'solution' => "Step 1: The Nigerian Fulani wedding blanket is cited in the chapter for its self-similar fractal diamond patterns.\nAnswer: Nigerian Fulani wedding blanket",
            ],
            [
                'name' => '[Board S2] Q14. In the Sierpinski Carpet, what is R₂?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64', true],
                    ['16', false],
                    ['24', false],
                    ['81', false],
                ],
                'solution' => "Step 1: R₂ = 8² = 64 remaining squares.\nAnswer: 64",
            ],
            [
                'name' => '[Board S2] Q15. In the Sierpinski Carpet, what is H₃?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['73', true],
                    ['64', false],
                    ['72', false],
                    ['81', false],
                ],
                'solution' => "Step 1: H₀ = 0, H₁ = 1, H₂ = 1 + 8 = 9, H₃ = 9 + 64 = 73.\nAnswer: 73",
            ],
            [
                'name' => '[Board S2] Q16. Which of the following is NOT a solid bounded only by flat faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Cone', true],
                    ['Cube', false],
                    ['Triangular pyramid', false],
                    ['Octahedron', false],
                ],
                'solution' => "Step 1: A cone has a curved lateral surface, whereas cubes, triangular pyramids, and octahedra are polyhedra bounded only by flat faces.\nAnswer: Cone",
            ],
            [
                'name' => '[Board S2] Q17. On an isometric grid, the two slanted axes represent:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Length and depth', true],
                    ['Height and area', false],
                    ['Width and perimeter', false],
                    ['Radius and diameter', false],
                ],
                'solution' => "Step 1: On an isometric grid, the vertical axis represents height and the two slanted axes (at 30° to the horizontal) represent length and depth.\nAnswer: Length and depth",
            ],
            [
                'name' => '[Board S2] Q18. How many squares form each of the five basic Tetris shapes in Fig. 4.8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Each basic Tetris piece (tetromino) is made of 4 unit squares.\nAnswer: 4",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): A cube has 12 edges and 8 vertices.\nReason (R): Each of its 6 square faces has 4 edges, and edges are shared between adjacent faces.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 6 faces × 4 edges = 24 face-edges; since each edge is shared by 2 faces, there are 24/2 = 12 edges (and 8 vertices).\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): Increasing the distance of a torch shining perpendicular to a wall makes the shadow closer in shape to the true projection.\nReason (R): Light rays from a very distant source act nearly parallel and perpendicular to the plane, matching projection rays.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why a distant torch produces nearly parallel rays perpendicular to the wall, matching orthogonal projection.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Name two natural examples of fractals mentioned in Section 4.1 besides ferns.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Snowflakes and coastlines (or clouds / trees / lightning)', true],
                    ['Bricks and rulers', false],
                    ['Billiard balls and dice', false],
                    ['Squares and circles', false],
                ],
                'solution' => "Step 1: Natural fractal examples besides ferns include snowflakes, coastlines, clouds, lightning bolts, and branching trees.\nAnswer: Snowflakes and coastlines (or clouds / trees / lightning)",
            ],
            [
                'name' => '[Board S2] Q22. What is meant by saying point O is the projection of point P on plane M?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['O is the foot of the perpendicular dropped from point P onto plane M', true],
                    ['O is the point farthest from P on plane M', false],
                    ['O is the midpoint of plane M', false],
                    ['O is the reflection of P across plane M', false],
                ],
                'solution' => "Step 1: Point O is the projection of P on plane M if the line segment PO is perpendicular to plane M and O lies on M.\nAnswer: O is the foot of the perpendicular dropped from point P onto plane M",
            ],
            [
                'name' => '[Board S2] Q23. State the number of faces, edges, and vertices of a square pyramid.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5 faces, 8 edges, 5 vertices', true],
                    ['6 faces, 12 edges, 8 vertices', false],
                    ['4 faces, 6 edges, 4 vertices', false],
                    ['5 faces, 10 edges, 6 vertices', false],
                ],
                'solution' => "Step 1: For a square pyramid (n = 4): F = 4 + 1 = 5, E = 2 × 4 = 8, V = 4 + 1 = 5.\nAnswer: 5 faces, 8 edges, 5 vertices",
            ],
            [
                'name' => '[Board S2] Q24. Why does a sphere not have a flat net that wraps around it without wrinkles, gaps, or overlaps?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because a sphere is curved in all directions and cannot be flattened onto a plane without stretching, wrinkling, or tearing', true],
                    ['Because a sphere has too many edges and vertices', false],
                    ['Because a sphere has only one flat face', false],
                    ['Because a sphere is hollow inside', false],
                ],
                'solution' => "Step 1: Unlike cylinders or cones (which are curved in only one direction), a sphere curves in all directions, so no flat 2D sheet can wrap it without distortion, gaps, or overlaps.\nAnswer: Because a sphere is curved in all directions and cannot be flattened onto a plane without stretching, wrinkling, or tearing",
            ],
            [
                'name' => '[Board S2] Q25. Name the three principal directions shown on an isometric grid.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Length, depth, and height', true],
                    ['Top, front, and back', false],
                    ['Radius, diameter, and chord', false],
                    ['Perimeter, area, and volume', false],
                ],
                'solution' => "Step 1: The three principal axes on an isometric grid are length, depth, and height.\nAnswer: Length, depth, and height",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Show why joining the midpoints of an equilateral triangle divides it into 4 congruent equilateral triangles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each midline segment joins midpoints of two sides, so it is half the length of the third side (s/2) and parallel to it, giving 4 equilateral triangles all with side s/2 (congruent by SSS)', true],
                    ['Each midline segment has length s, giving 4 triangles of side s', false],
                    ['The midpoints create 4 right-angled triangles of different sizes', false],
                    ['Only the central triangle is equilateral while the 3 corner triangles are scalene', false],
                ],
                'solution' => "Step 1: Let the original equilateral triangle have side s. Joining the midpoints splits each outer side into two segments of length s/2.\nStep 2: By the midpoint theorem, each segment joining two midpoints is half the opposite side, i.e., s/2.\nStep 3: Thus all 4 smaller triangles have sides s/2, s/2, s/2, so they are all equilateral and congruent by SSS.\nAnswer: Each midline segment joins midpoints of two sides, so it is half the length of the third side (s/2) and parallel to it, giving 4 equilateral triangles all with side s/2 (congruent by SSS)",
            ],
            [
                'name' => '[Board S2] Q27. Find the number of faces, edges, and vertices of a hexagonal prism.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['8 faces, 18 edges, 12 vertices', true],
                    ['7 faces, 12 edges, 7 vertices', false],
                    ['6 faces, 18 edges, 12 vertices', false],
                    ['8 faces, 12 edges, 18 vertices', false],
                ],
                'solution' => "Step 1: For a hexagonal prism (n = 6): Faces = 6 + 2 = 8.\nStep 2: Edges = 3 × 6 = 18.\nStep 3: Vertices = 2 × 6 = 12.\nAnswer: 8 faces, 18 edges, 12 vertices",
            ],
            [
                'name' => '[Board S2] Q28. Find the number of faces, edges, and vertices of a hexagonal pyramid.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['7 faces, 12 edges, 7 vertices', true],
                    ['8 faces, 18 edges, 12 vertices', false],
                    ['6 faces, 12 edges, 6 vertices', false],
                    ['7 faces, 14 edges, 8 vertices', false],
                ],
                'solution' => "Step 1: For a hexagonal pyramid (n = 6): Faces = 6 + 1 = 7.\nStep 2: Edges = 2 × 6 = 12.\nStep 3: Vertices = 6 + 1 = 7.\nAnswer: 7 faces, 12 edges, 7 vertices",
            ],
            [
                'name' => '[Board S2] Q29. Give two examples of solids that can have a rectangular profile from one viewpoint and a circular profile from another viewpoint.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A cylinder (e.g., tin can / pipe) and a cylindrical coin or drum', true],
                    ['A cube and a square pyramid', false],
                    ['A sphere and a tetrahedron', false],
                    ['A triangular prism and an octahedron', false],
                ],
                'solution' => "Step 1: A cylinder (such as a tin can, pipe, or cylindrical drum/coin) looks like a circle from the top/bottom view and a rectangle from the front/side view.\nAnswer: A cylinder (e.g., tin can / pipe) and a cylindrical coin or drum",
            ],
            [
                'name' => '[Board S2] Q30. Explain why a path bent across a net can be longer than a straight line drawn between the same two points on that net.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['On a flat 2D plane (the net), the shortest distance between two points is always the straight line segment; any bent path has total length strictly greater by the triangle inequality', true],
                    ['Because a bent path always crosses fewer faces', false],
                    ['Because straight lines on a net are actually curved on the 3D solid', false],
                    ['Because the net shrinks straight lines', false],
                ],
                'solution' => "Step 1: A net lies flat on a 2D plane, and on a plane the straight line segment is the unique shortest path between two points.\nStep 2: Any bent path forms two or more sides of a triangle/polygon whose sum exceeds the straight segment.\nAnswer: On a flat 2D plane (the net), the shortest distance between two points is always the straight line segment; any bent path has total length strictly greater by the triangle inequality",
            ],
            [
                'name' => '[Board S2] Q31. What happens to the projection of a parallelogram on a plane under different orientations?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Parallel sides remain parallel, so it projects as a parallelogram (or rectangle/square), or collapses into a single line segment when held perpendicular to the plane', true],
                    ['It always projects as a circle', false],
                    ['Its projection is always congruent to the original parallelogram', false],
                    ['It always projects as a triangle', false],
                ],
                'solution' => "Step 1: Because orthogonal projection preserves parallel lines, opposite parallel sides stay parallel, so a tilted parallelogram projects as a parallelogram (with changed side lengths/angles).\nStep 2: When the parallelogram is perpendicular to the plane, its projection collapses into a single line segment.\nAnswer: Parallel sides remain parallel, so it projects as a parallelogram (or rectangle/square), or collapses into a single line segment when held perpendicular to the plane",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. For the Sierpinski Gasket starting with an equilateral triangle of area 1 sq. unit, find the number of remaining triangles, number of holes, and remaining area at Step 0, Step 1, Step 2, and Step n.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Step 0: 1, 0, 1; Step 1: 3, 1, 3/4; Step 2: 9, 4, 9/16; Step n: 3ⁿ triangles, (3ⁿ − 1)/2 holes, (3/4)ⁿ area', true],
                    ['Step 0: 1, 0, 1; Step 1: 4, 1, 1/4; Step 2: 16, 4, 1/16; Step n: 4ⁿ, 4ⁿ−1, (1/4)ⁿ', false],
                    ['Step 0: 1, 0, 1; Step 1: 3, 1, 3/4; Step 2: 6, 3, 1/2; Step n: 3n, n, 1/n', false],
                    ['Step 0: 1, 0, 1; Step 1: 3, 1, 3/4; Step 2: 9, 3, 9/16; Step n: 3ⁿ, 3ⁿ, (3/4)ⁿ', false],
                ],
                'solution' => "Step 1: Step 0: 1 triangle, 0 holes, area 1.\nStep 2: Step 1: 3 triangles, 1 hole, area 3/4.\nStep 3: Step 2: 9 triangles, 1 + 3 = 4 holes, area (3/4)² = 9/16.\nStep 4: Step n: 3ⁿ triangles, 1 + 3 + ... + 3ⁿ⁻¹ = (3ⁿ − 1)/2 holes, area (3/4)ⁿ sq. units.\nAnswer: Step 0: 1, 0, 1; Step 1: 3, 1, 3/4; Step 2: 9, 4, 9/16; Step n: 3ⁿ triangles, (3ⁿ − 1)/2 holes, (3/4)ⁿ area",
            ],
            [
                'name' => '[Board S2] Q33. Explain how a cube’s projection changes under different orientations, including when it is balanced on a corner vertex to produce an isometric projection.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Face-on gives a square; edge-on/tilted gives a rectangle; balanced on a corner vertex (isometric projection) gives a regular hexagon divided into 3 congruent rhombuses', true],
                    ['A cube always projects as a square regardless of orientation', false],
                    ['Balanced on a corner vertex, a cube projects as an equilateral triangle', false],
                    ['Face-on gives a hexagon and corner-on gives a circle', false],
                ],
                'solution' => "Step 1: When one face is parallel to the plane, the projection is a square.\nStep 2: When tilted about an edge, it projects as a rectangle.\nStep 3: When balanced on one corner vertex with its main diagonal perpendicular to the plane, its isometric projection is a regular hexagon showing three congruent rhombus faces meeting at the centre.\nAnswer: Face-on gives a square; edge-on/tilted gives a rectangle; balanced on a corner vertex (isometric projection) gives a regular hexagon divided into 3 congruent rhombuses",
            ],
            [
                'name' => '[Board S2] Q34. Describe how to draw a 2 × 2 × 2 cube on isometric grid paper using the length, depth, and height axes.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Start at a front bottom vertex; draw 2 units along the vertical height axis, 2 units along the left-slanted length axis, and 2 units along the right-slanted depth axis; complete the three visible 2 × 2 rhombus faces', true],
                    ['Draw a 2 × 2 square on rectangular graph paper and shift it horizontally', false],
                    ['Draw 2 units along height, 4 units along depth, and 1 unit along length', false],
                    ['Draw a circle of radius 2 and divide it into 6 equal sectors', false],
                ],
                'solution' => "Step 1: Pick a starting grid dot for the front-most bottom corner.\nStep 2: Draw a vertical segment 2 units up (height), and two slanted segments 2 units up-left (length) and 2 units up-right (depth).\nStep 3: Complete the parallel edges of length 2 units along each axis to form the three visible 2 × 2 rhombus faces of the cube.\nAnswer: Start at a front bottom vertex; draw 2 units along the vertical height axis, 2 units along the left-slanted length axis, and 2 units along the right-slanted depth axis; complete the three visible 2 × 2 rhombus faces",
            ],
            [
                'name' => '[Board S2] Q35. Discuss “impossible figures” (such as the impossible triangle/staircase in the chapter): why do they look convincing on a flat drawing, and why cannot a physical model be built from real cubes?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Locally each corner or step obeys isometric 3D drawing rules so the brain perceives depth, but globally the heights/connections contradict each other and cannot close in 3D space', true],
                    ['They use curved lines that cannot be cut from wood', false],
                    ['They require more than 100 cubes to build', false],
                    ['They are impossible only because isometric paper has no horizontal lines', false],
                ],
                'solution' => "Step 1: Every local junction in an impossible triangle or Penrose staircase is drawn consistently using isometric rules, tricking the brain into interpreting 3D depth.\nStep 2: Globally, following the loop forces a continuous climb or twist that returns to the same height, which is physically impossible in 3D space.\nAnswer: Locally each corner or step obeys isometric 3D drawing rules so the brain perceives depth, but globally the heights/connections contradict each other and cannot close in 3D space",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Carpet Pattern Growth:\nA designer repeats the Sierpinski Carpet rule on a square tile for 4 steps.\n(i) Find R₁ and R₂.\n(ii) Find H₂.\n(iii) Find the total number of squares (remaining squares plus holes) after Step 1 and Step 2.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) R₁ = 8, R₂ = 64; (ii) H₂ = 9; (iii) After Step 1: 9, After Step 2: 73', true],
                    ['(i) R₁ = 9, R₂ = 81; (ii) H₂ = 8; (iii) After Step 1: 9, After Step 2: 81', false],
                    ['(i) R₁ = 8, R₂ = 64; (ii) H₂ = 8; (iii) After Step 1: 9, After Step 2: 72', false],
                    ['(i) R₁ = 8, R₂ = 16; (ii) H₂ = 9; (iii) After Step 1: 9, After Step 2: 25', false],
                ],
                'solution' => "Step 1: R₁ = 8, R₂ = 8² = 64.\nStep 2: H₂ = H₁ + R₁ = 1 + 8 = 9.\nStep 3: Total (R + H): Step 1 = 8 + 1 = 9; Step 2 = 64 + 9 = 73.\nAnswer: (i) R₁ = 8, R₂ = 64; (ii) H₂ = 9; (iii) After Step 1: 9, After Step 2: 73",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Koch Perimeter:\nAn equilateral triangle of perimeter 3 units (each side = 1 unit) is modified into a Koch Snowflake.\n(i) How many sides does the shape have at Step 0 and Step 1?\n(ii) What is the length of each new side created in Step 1?\n(iii) Find the perimeter at Step 1 and Step 2.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Step 0: 3, Step 1: 12; (ii) 1/3 unit; (iii) Step 1: 4 units, Step 2: 16/3 units', true],
                    ['(i) Step 0: 3, Step 1: 9; (ii) 1/3 unit; (iii) Step 1: 3 units, Step 2: 4 units', false],
                    ['(i) Step 0: 3, Step 1: 12; (ii) 1/4 unit; (iii) Step 1: 3 units, Step 2: 12 units', false],
                    ['(i) Step 0: 3, Step 1: 12; (ii) 1/3 unit; (iii) Step 1: 4 units, Step 2: 5 units', false],
                ],
                'solution' => "Step 1: Step 0 has 3 sides; Step 1 replaces each side with 4 segments, giving 3 × 4 = 12 sides.\nStep 2: Each new side has length 1/3 unit.\nStep 3: Perimeter at Step 1 = 12 × (1/3) = 4 units; at Step 2 = 4 × (4/3) = 16/3 units.\nAnswer: (i) Step 0: 3, Step 1: 12; (ii) 1/3 unit; (iii) Step 1: 4 units, Step 2: 16/3 units",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Everyday Objects & Views:\nA student compares Front, Top, and Side views of everyday objects such as a mug, chair, funnel, and ceiling fan.\n(i) Which view corresponds to looking directly from above?\n(ii) Which view corresponds to looking directly from the front?\n(iii) Why can two different everyday objects look identical from one chosen view?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Top view; (ii) Front view; (iii) A single 2D view hides depth, so different 3D objects with the same outline from that direction produce identical projections', true],
                    ['(i) Front view; (ii) Top view; (iii) All everyday objects have the same volume', false],
                    ['(i) Side view; (ii) Top view; (iii) Only spheres look identical from every view', false],
                    ['(i) Top view; (ii) Side view; (iii) Because shadows are always larger than objects', false],
                ],
                'solution' => "Step 1: Looking directly from above gives the Top view; looking from the front gives the Front view.\nStep 2: Because a single projection flattens depth, two different 3D objects (e.g., a funnel and a cylinder/cone from the top) can cast the exact same 2D circular outline.\nAnswer: (i) Top view; (ii) Front view; (iii) A single 2D view hides depth, so different 3D objects with the same outline from that direction produce identical projections",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Exploring Some Geometric Themes, Board Set-2',
            $questionsData
        );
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
                [
                    'name' => $examName,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
                    'type' => 1,
                    'duration' => 180,
                    'status' => 1,
                    'created_by' => $admin->id,
                    'total_mark' => 80,
                ]
            );

            $questionSync = [];

            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    [
                        'name' => $qData['name'],
                        'standard_id' => $standard->id,
                        'subject_id' => $subject->id,
                        'chapter_id' => $chapter->id,
                    ],
                    [
                        'description' => $qData['description'],
                        'type' => 1,
                        'marks' => $qData['marks'],
                        'status' => 1,
                        'created_by' => $admin->id,
                        'solution' => $qData['solution'],
                    ]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create([
                        'question_id' => $question->id,
                        'name' => $optText,
                        'is_correct' => $isCorrect ? 1 : 0,
                        'status' => 1,
                    ]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
