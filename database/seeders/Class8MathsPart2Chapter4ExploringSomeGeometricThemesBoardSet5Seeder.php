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

class Class8MathsPart2Chapter4ExploringSomeGeometricThemesBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. Which of the following is NOT listed as a natural fractal in Section 4.1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equilateral triangle cutout', true],
                    ['Fern', false],
                    ['Lightning', false],
                    ['Coastline', false],
                ],
                'solution' => "Step 1: Ferns, lightning, and coastlines are natural fractals, whereas an equilateral triangle cutout is a simple man-made geometric shape.\nAnswer: Equilateral triangle cutout",
            ],
            [
                'name' => '[Board S5] Q2. In the Sierpinski Carpet, what is H₄?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['585', true],
                    ['73', false],
                    ['512', false],
                    ['4096', false],
                ],
                'solution' => "Step 1: H₃ = 73 and R₃ = 512 ⇒ H₄ = H₃ + R₃ = 73 + 512 = 585.\nAnswer: 585",
            ],
            [
                'name' => '[Board S5] Q3. In the Sierpinski Gasket, how many remaining equilateral triangles are there at Step 3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['27', true],
                    ['9', false],
                    ['12', false],
                    ['64', false],
                ],
                'solution' => "Step 1: Remaining triangles at Step n = 3ⁿ ⇒ Step 3 has 3³ = 27 triangles.\nAnswer: 27",
            ],
            [
                'name' => '[Board S5] Q4. A triangular pyramid has how many faces, edges, and vertices respectively?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4, 6, 4', true],
                    ['3, 6, 4', false],
                    ['4, 4, 6', false],
                    ['5, 8, 5', false],
                ],
                'solution' => "Step 1: For a triangular pyramid (n = 3): F = 4, E = 6, V = 4.\nAnswer: 4, 6, 4",
            ],
            [
                'name' => '[Board S5] Q5. A prism whose opposite congruent faces are heptagons (7-sided) has how many edges?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21', true],
                    ['7', false],
                    ['14', false],
                    ['28', false],
                ],
                'solution' => "Step 1: For a heptagonal prism (n = 7), Edges = 3n = 3 × 7 = 21.\nAnswer: 21",
            ],
            [
                'name' => '[Board S5] Q6. A pyramid whose base is a heptagon (7-sided) has how many faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['14', false],
                    ['15', false],
                ],
                'solution' => "Step 1: For a heptagonal pyramid (n = 7), Faces = n + 1 = 7 + 1 = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S5] Q7. How many nets does a regular tetrahedron have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['6', false],
                    ['11', false],
                ],
                'solution' => "Step 1: A regular tetrahedron has 2 distinct nets.\nAnswer: 2",
            ],
            [
                'name' => '[Board S5] Q8. How many nets does an octahedron have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11', true],
                    ['2', false],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: A regular octahedron has 11 distinct nets.\nAnswer: 11",
            ],
            [
                'name' => '[Board S5] Q9. Which of the following is a solid whose faces are all pentagons?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Dodecahedron', true],
                    ['Cube', false],
                    ['Tetrahedron', false],
                    ['Triangular prism', false],
                ],
                'solution' => "Step 1: A regular dodecahedron has 12 pentagonal faces.\nAnswer: Dodecahedron",
            ],
            [
                'name' => '[Board S5] Q10. When a cone is slit open along a line from its apex O to its circular base and unrolled, the net forms a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Portion of a circle with centre O', true],
                    ['Full circle', false],
                    ['Rectangle', false],
                    ['Square', false],
                ],
                'solution' => "Step 1: Unrolling the curved surface of a cone forms a sector (portion of a circle) centred at the apex O.\nAnswer: Portion of a circle with centre O",
            ],
            [
                'name' => '[Board S5] Q11. If point O is the projection of point P on plane M, the segment OP meets plane M at an angle of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['30°', false],
                    ['45°', false],
                    ['60°', false],
                ],
                'solution' => "Step 1: By definition, the projection ray OP is perpendicular (90°) to plane M.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S5] Q12. When a line segment of length l is parallel to a plane, what is the length p of its projection on that plane?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['p = l', true],
                    ['p = 0', false],
                    ['p < l', false],
                    ['p > l', false],
                ],
                'solution' => "Step 1: A segment parallel to the plane projects to a congruent parallel segment of equal length, so p = l.\nAnswer: p = l",
            ],
            [
                'name' => '[Board S5] Q13. Which of the following solids has a rectangular profile from one viewpoint and a triangular profile from another?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A triangular prism or wedge/roof-like solid (depending on view)', true],
                    ['A sphere', false],
                    ['A cube only', false],
                    ['A regular hexagon', false],
                ],
                'solution' => "Step 1: A triangular prism (or wedge) shows a triangle from its base view and a rectangle from its lateral side view.\nAnswer: A triangular prism or wedge/roof-like solid (depending on view)",
            ],
            [
                'name' => '[Board S5] Q14. In the Koch Snowflake, how many sides are formed at Step 3 starting from an equilateral triangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['192', true],
                    ['48', false],
                    ['64', false],
                    ['144', false],
                ],
                'solution' => "Step 1: Number of sides at Step n = 3 × 4ⁿ ⇒ Step 3 has 3 × 4³ = 3 × 64 = 192 sides.\nAnswer: 192",
            ],
            [
                'name' => '[Board S5] Q15. In the Koch Snowflake, if the starting equilateral triangle has perimeter 3 units (side 1 unit), what is its perimeter at Step 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 units', true],
                    ['3 units', false],
                    ['9 units', false],
                    ['12 units', false],
                ],
                'solution' => "Step 1: Step 1 has 12 sides each of length 1/3 unit, so Perimeter = 12 × (1/3) = 4 units.\nAnswer: 4 units",
            ],
            [
                'name' => '[Board S5] Q16. On an isometric grid, which edge direction corresponds to the depth axis?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Slanted up-right / down-left (/)', true],
                    ['Vertical (|)', false],
                    ['Slanted down-right / up-left (\\)', false],
                    ['Horizontal (—)', false],
                ],
                'solution' => "Step 1: On an isometric grid, | is the height axis, \\ is the length axis, and / is the depth axis.\nAnswer: Slanted up-right / down-left (/)",
            ],
            [
                'name' => '[Board S5] Q17. In the chapter’s matching table, which object has a top view showing three blades radiating from a central hub?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Ceiling fan', true],
                    ['Mug', false],
                    ['Chair', false],
                    ['Hammer', false],
                ],
                'solution' => "Step 1: Looking directly down (top view) at a ceiling fan shows its three blades radiating from the central motor hub.\nAnswer: Ceiling fan",
            ],
            [
                'name' => '[Board S5] Q18. Which part of the chapter asks students to imagine reversing the letters of a name by sight rather than sound?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Build it in Your Imagination', true],
                    ['Fractals in Art', false],
                    ['Shadows', false],
                    ['Isometric Projections', false],
                ],
                'solution' => "Step 1: The ‘Build it in Your Imagination’ section opens with visualizing a name’s letters in reverse mentally.\nAnswer: Build it in Your Imagination",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): In a Koch Snowflake, each step replaces the middle third of each side with an outward “bump” of two segments of equal length.\nReason (R): Dividing a side into 3 equal parts and raising an equilateral triangle on the middle part replaces 1 segment of length s with 4 segments of length s/3.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R accurately describes the exact geometric rule that creates each outward equilateral bump.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): An isometric projection of a cube has all projected edge lengths equal.\nReason (R): Balancing a cube on one corner vertex makes its three axes equally inclined to the projection plane.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Because the three axes of the cube are equally inclined to the projection plane, all 12 edges foreshorten by the exact same factor and have equal projected lengths.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. What does “self-similar” mean in the study of fractals?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A smaller portion of the shape looks like a scaled-down copy of the whole shape, repeating the same pattern at smaller scales', true],
                    ['All faces of a solid are congruent squares', false],
                    ['Two different solids have the exact same volume', false],
                    ['A shape has only one line of symmetry', false],
                ],
                'solution' => "Step 1: Self-similar means that zooming in on a smaller part of a fractal reveals the same (or similar) pattern as the entire figure.\nAnswer: A smaller portion of the shape looks like a scaled-down copy of the whole shape, repeating the same pattern at smaller scales",
            ],
            [
                'name' => '[Board S5] Q22. Write the formula for the number of holes Hₙ at the nth step of the Sierpinski Carpet as a sum of powers of 8.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Hₙ = 1 + 8 + 8² + ... + 8ⁿ⁻¹ (with H₀ = 0)', true],
                    ['Hₙ = 8 + 8² + ... + 8ⁿ', false],
                    ['Hₙ = 8ⁿ', false],
                    ['Hₙ = 1 + 9 + 9² + ... + 9ⁿ⁻¹', false],
                ],
                'solution' => "Step 1: Since H₀ = 0 and Hₙ₊₁ = Hₙ + 8ⁿ, we get Hₙ = 1 + 8 + 8² + ... + 8ⁿ⁻¹ for n ≥ 1.\nAnswer: Hₙ = 1 + 8 + 8² + ... + 8ⁿ⁻¹ (with H₀ = 0)",
            ],
            [
                'name' => '[Board S5] Q23. State the number of faces, edges, and vertices of a cube.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6 faces, 12 edges, 8 vertices', true],
                    ['6 faces, 8 edges, 12 vertices', false],
                    ['8 faces, 12 edges, 6 vertices', false],
                    ['4 faces, 6 edges, 4 vertices', false],
                ],
                'solution' => "Step 1: A cube has 6 faces, 12 edges, and 8 vertices.\nAnswer: 6 faces, 12 edges, 8 vertices",
            ],
            [
                'name' => '[Board S5] Q24. Name any three hollow solids that can be made by folding flat materials like paper or cardboard.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Cube, cuboid, and cylinder (or prism, pyramid, cone)', true],
                    ['Sphere, ellipsoid, and torus', false],
                    ['Only a sphere and a solid ball', false],
                    ['Circle, triangle, and square', false],
                ],
                'solution' => "Step 1: Hollow 3D solids with flat nets such as a cube, cuboid, cylinder, cone, prism, or pyramid can be crafted from flat paper or cardboard.\nAnswer: Cube, cuboid, and cylinder (or prism, pyramid, cone)",
            ],
            [
                'name' => '[Board S5] Q25. What is the difference between a profile from a viewpoint and a projection on a plane?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A profile is the 2D outline seen by an observer looking from a specific direction, whereas a projection is the geometric image formed by dropping perpendiculars from every point of the solid onto a plane', true],
                    ['A profile is always 3D while a projection is always 1D', false],
                    ['A profile only exists for spheres while projections only exist for cubes', false],
                    ['There is no difference; both terms mean a 3D net', false],
                ],
                'solution' => "Step 1: A profile is the silhouette/outline seen from a viewpoint, whereas an orthogonal projection is formed by dropping perpendiculars from all points of the object onto a chosen plane.\nAnswer: A profile is the 2D outline seen by an observer looking from a specific direction, whereas a projection is the geometric image formed by dropping perpendiculars from every point of the solid onto a plane",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. A prism has 6 faces. How many sides does each of its congruent polygonal faces have? Find its number of edges and vertices.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 sides (quadrilateral/square); 12 edges and 8 vertices', true],
                    ['4 sides; 8 edges and 12 vertices', false],
                    ['6 sides; 18 edges and 12 vertices', false],
                    ['3 sides; 9 edges and 6 vertices', false],
                ],
                'solution' => "Step 1: For a prism, Faces = n + 2 = 6 ⇒ n = 4 sides.\nStep 2: Edges = 3n = 12; Vertices = 2n = 8.\nAnswer: 4 sides (quadrilateral/square); 12 edges and 8 vertices",
            ],
            [
                'name' => '[Board S5] Q27. A pyramid has 6 faces. How many sides does its base have? Find its number of edges and vertices.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5 sides (pentagon); 10 edges and 6 vertices', true],
                    ['5 sides; 15 edges and 10 vertices', false],
                    ['6 sides; 12 edges and 7 vertices', false],
                    ['4 sides; 8 edges and 5 vertices', false],
                ],
                'solution' => "Step 1: For a pyramid, Faces = n + 1 = 6 ⇒ n = 5 sides (pentagonal base).\nStep 2: Edges = 2n = 10; Vertices = n + 1 = 6.\nAnswer: 5 sides (pentagon); 10 edges and 6 vertices",
            ],
            [
                'name' => '[Board S5] Q28. Explain why two different arrangements of lines or cuboids can produce the same projection on a plane.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Orthogonal projection collapses the third dimension perpendicular to the plane, so lines or cuboids that differ only in depth/tilt along the projection rays cast the identical projection', true],
                    ['Because projections always turn every line into a single point', false],
                    ['Because all cuboids have identical dimensions', false],
                    ['Because parallel lines become perpendicular when projected', false],
                ],
                'solution' => "Step 1: Dropping perpendiculars onto a plane ignores how far points are from the plane.\nStep 2: Thus two segments of different lengths tilted at different angles, or two cuboids of different depths, can have the exact same shadow/projection on that plane.\nAnswer: Orthogonal projection collapses the third dimension perpendicular to the plane, so lines or cuboids that differ only in depth/tilt along the projection rays cast the identical projection",
            ],
            [
                'name' => '[Board S5] Q29. Suppose you cut off each corner of an equilateral triangle at marks located one-third of the way along each side. What shape do you obtain?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A regular hexagon (all 6 sides equal to s/3 and all interior angles 120°)', true],
                    ['A square', false],
                    ['A regular pentagon', false],
                    ['A smaller equilateral triangle', false],
                ],
                'solution' => "Step 1: Each cut removes an equilateral triangle of side s/3 from each corner, leaving a middle segment of length s/3 on each original side and creating 3 new cut edges of length s/3.\nStep 2: All 6 sides have length s/3 and each interior angle is 180° − 60° = 120°, forming a regular hexagon.\nAnswer: A regular hexagon (all 6 sides equal to s/3 and all interior angles 120°)",
            ],
            [
                'name' => '[Board S5] Q30. Explain why an ant walking along the surface of a cuboid can be analysed by unfolding the cuboid into a net.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Unfolding the faces into a flat 2D net preserves all surface distances without stretching, turning a bent 3D path across faces into a straight line segment whose length can be computed on the plane', true],
                    ['Because an ant can fly through the interior of the cuboid', false],
                    ['Because unfolding reduces the surface area of the cuboid', false],
                    ['Because a cuboid’s net is always a single square', false],
                ],
                'solution' => "Step 1: Unfolding along edges lays the cuboid’s faces flat without changing any lengths or angles within the faces.\nStep 2: On the flat net, the shortest path between two points is a straight line segment, making it easy to measure using the Baudhāyana-Pythagoras Theorem.\nAnswer: Unfolding the faces into a flat 2D net preserves all surface distances without stretching, turning a bent 3D path across faces into a straight line segment whose length can be computed on the plane",
            ],
            [
                'name' => '[Board S5] Q31. Why is an isometric grid useful for measuring lengths along length, depth, and height?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['All three axes on an isometric grid use the exact same unit spacing (‘equal measure’), so lengths along length, depth, and height can be measured directly by counting grid units', true],
                    ['Because an isometric grid only shows 2D squares', false],
                    ['Because the depth axis is scaled to one-third of the height axis', false],
                    ['Because isometric grids curve to match spheres', false],
                ],
                'solution' => "Step 1: In an isometric drawing, the three principal axes (length, depth, height) are equally inclined and share an identical unit scale.\nStep 2: Therefore, edge lengths in all three dimensions can be read directly from the grid.\nAnswer: All three axes on an isometric grid use the exact same unit spacing (‘equal measure’), so lengths along length, depth, and height can be measured directly by counting grid units",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Construct a table showing Step number (0, 1, 2, 3), remaining squares Rₙ, holes Hₙ, and remaining area (with starting square area = 1 sq. unit) for the Sierpinski Carpet.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Step 0: R=1, H=0, Area=1; Step 1: R=8, H=1, Area=8/9; Step 2: R=64, H=9, Area=64/81; Step 3: R=512, H=73, Area=512/729', true],
                    ['Step 0: R=1, H=0, Area=1; Step 1: R=8, H=1, Area=1/9; Step 2: R=64, H=9, Area=1/81; Step 3: R=512, H=73, Area=1/729', false],
                    ['Step 0: R=1, H=0, Area=1; Step 1: R=9, H=1, Area=8/9; Step 2: R=81, H=10, Area=64/81; Step 3: R=729, H=91, Area=512/729', false],
                    ['Step 0: R=1, H=0, Area=1; Step 1: R=8, H=1, Area=8/9; Step 2: R=64, H=8, Area=64/81; Step 3: R=512, H=64, Area=512/729', false],
                ],
                'solution' => "Step 1: Step 0: R₀ = 1, H₀ = 0, Remaining Area = 1 sq. unit.\nStep 2: Step 1: R₁ = 8, H₁ = 1, Remaining Area = 8/9 sq. unit.\nStep 3: Step 2: R₂ = 64, H₂ = 9, Remaining Area = (8/9)² = 64/81 sq. unit.\nStep 4: Step 3: R₃ = 512, H₃ = 73, Remaining Area = (8/9)³ = 512/729 sq. unit.\nAnswer: Step 0: R=1, H=0, Area=1; Step 1: R=8, H=1, Area=8/9; Step 2: R=64, H=9, Area=64/81; Step 3: R=512, H=73, Area=512/729",
            ],
            [
                'name' => '[Board S5] Q33. Explain how to construct a net for a cube and a net for a regular tetrahedron, and note how many distinct nets each has.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Cube: arrange 6 congruent squares edge-to-edge (e.g. a cross/T-shape) that fold into a closed cube (11 distinct nets); Regular tetrahedron: arrange 4 congruent equilateral triangles edge-to-edge into a larger triangle or strip (2 distinct nets)', true],
                    ['Cube: 6 triangles (6 nets); Regular tetrahedron: 4 squares (4 nets)', false],
                    ['Cube: 6 congruent squares (6 distinct nets); Regular tetrahedron: 4 equilateral triangles (1 distinct net)', false],
                    ['Cube: 4 squares and 2 triangles (11 nets); Regular tetrahedron: 3 triangles and 1 square (2 nets)', false],
                ],
                'solution' => "Step 1: Cube net: draw 6 congruent squares joined edge-to-edge (such as 4 squares in a row with 1 square attached on each side) so none overlap when folded at 90°; a cube has 11 distinct nets.\nStep 2: Regular tetrahedron net: join 4 congruent equilateral triangles edge-to-edge either as 3 triangles around 1 central triangle (forming a larger triangle) or as a 4-triangle strip; a regular tetrahedron has 2 distinct nets.\nAnswer: Cube: arrange 6 congruent squares edge-to-edge (e.g. a cross/T-shape) that fold into a closed cube (11 distinct nets); Regular tetrahedron: arrange 4 congruent equilateral triangles edge-to-edge into a larger triangle or strip (2 distinct nets)",
            ],
            [
                'name' => '[Board S5] Q34. Explain the relationship between shadows cast on a wall and projections on a plane when using a torch versus sunlight.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Sunlight has parallel rays so its perpendicular shadow matches the true projection; a nearby torch has diverging rays that enlarge the shadow until moved far away', true],
                    ['A nearby torch produces parallel rays and exact projections, whereas sunlight distorts shadows', false],
                    ['Both sunlight and a nearby torch always produce shadows smaller than the object', false],
                    ['Shadows and projections are completely unrelated', false],
                ],
                'solution' => "Step 1: A nearby torch acts as a point source whose diverging rays make the shadow on the wall larger than the object’s true projection.\nStep 2: As the torch moves farther away, the rays become nearly parallel, so the shadow shrinks toward the true projection.\nStep 3: Sunlight reaches Earth with practically parallel rays; when perpendicular to a wall, the shadow is indistinguishable from the orthogonal projection.\nAnswer: Sunlight comes from an extremely distant source so its rays are parallel, casting a shadow equal to the true orthogonal projection when perpendicular to the wall; a nearby torch emits diverging rays that enlarge the shadow, which approaches the true projection as the torch moves farther away",
            ],
            [
                'name' => '[Board S5] Q35. Describe how to draw different tetris shapes (arrangements of 4 unit cubes) on an isometric grid and explain how changing orientation affects the drawing.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw 4 connected unit cubes along the length (\\), depth (/), and height (|) axes, erasing hidden interior edges; rotating or standing a tetris shape upright changes which axes the cubes follow and which faces are visible', true],
                    ['Draw 4 flat squares in a row on square graph paper; orientation never changes the drawing', false],
                    ['Use only vertical lines for all 4 cubes', false],
                    ['Tetris shapes cannot be drawn on isometric grids because they have 4 cubes', false],
                ],
                'solution' => "Step 1: On an isometric grid, build each unit cube using 1-unit segments along | (height), \\ (length), and / (depth), joining 4 cubes face-to-face and erasing hidden edges where faces meet.\nStep 2: Changing the orientation (e.g., lying flat on the length-depth plane vs. standing upright along height) changes the 2D silhouette and which faces are visible from the front-top-side isometric viewpoint.\nAnswer: Draw 4 connected unit cubes along the length (\\), depth (/), and height (|) axes, erasing hidden interior edges; rotating or standing a tetris shape upright changes which axes the cubes follow and which faces are visible",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Sierpinski Triangle:\nAn equilateral triangle of area 1 sq. unit is subdivided repeatedly by joining midpoints and removing the central triangle.\n(i) How many triangles remain at Step 1 and Step 2?\n(ii) How many holes exist at Step 1 and Step 2?\n(iii) Find the remaining area at Step 2.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Step 1: 3, Step 2: 9; (ii) Step 1: 1, Step 2: 4; (iii) 9/16 sq. units', true],
                    ['(i) Step 1: 4, Step 2: 16; (ii) Step 1: 1, Step 2: 3; (iii) 1/16 sq. units', false],
                    ['(i) Step 1: 3, Step 2: 6; (ii) Step 1: 1, Step 2: 3; (iii) 3/4 sq. units', false],
                    ['(i) Step 1: 3, Step 2: 9; (ii) Step 1: 1, Step 2: 9; (iii) 7/16 sq. units', false],
                ],
                'solution' => "Step 1: Remaining triangles: Step 1 = 3, Step 2 = 3² = 9.\nStep 2: Holes: Step 1 = 1, Step 2 = 1 + 3 = 4.\nStep 3: Remaining area at Step 2 = (3/4)² = 9/16 sq. units.\nAnswer: (i) Step 1: 3, Step 2: 9; (ii) Step 1: 1, Step 2: 4; (iii) 9/16 sq. units",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Cuboid Net Distance:\nOn an unfolded cuboid net in the chapter, a right triangle formed by horizontal and vertical net distances measures 24 cm and 32 cm.\n(i) Find 24² + 32².\n(ii) Find the straight-line distance d on that net.\n(iii) Why must you compare different unfoldings when finding the shortest path on a solid?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1600; (ii) d = 40 cm; (iii) Different unfoldings place the two points at different 2D distances, so comparing all valid unfoldings ensures finding the true minimum path', true],
                    ['(i) 1500; (ii) d = 56 cm; (iii) All unfoldings give the same distance', false],
                    ['(i) 1600; (ii) d = 40 cm; (iii) Only one unfolding exists for a cuboid', false],
                    ['(i) 1024; (ii) d = 32 cm; (iii) Comparing unfoldings changes the cuboid’s volume', false],
                ],
                'solution' => "Step 1: 24² + 32² = 576 + 1024 = 1600.\nStep 2: d = √1600 = 40 cm.\nStep 3: Different unfoldings across different edges of the cuboid yield different straight-line distances, so all valid unfoldings must be checked to find the shortest surface path.\nAnswer: (i) 1600; (ii) d = 40 cm; (iii) Different unfoldings place the two points at different 2D distances, so comparing all valid unfoldings ensures finding the true minimum path",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Visualizing Solids in Class:\nDuring a geometry activity, students examine profiles and views of solids such as cubes, cylinders, cones, and pyramids.\n(i) Which view is projected onto the vertical plane?\n(ii) Which view is projected onto the horizontal plane?\n(iii) Which view is projected onto the side plane?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Front view; (ii) Top view; (iii) Side view', true],
                    ['(i) Top view; (ii) Front view; (iii) Side view', false],
                    ['(i) Side view; (ii) Top view; (iii) Front view', false],
                    ['(i) Front view; (ii) Side view; (iii) Top view', false],
                ],
                'solution' => "Step 1: Vertical plane → Front view; Horizontal plane → Top view; Side plane → Side view.\nAnswer: (i) Front view; (ii) Top view; (iii) Side view",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Exploring Some Geometric Themes, Board Set-5',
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
