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

class Class8MathsPart2Chapter4ExploringSomeGeometricThemesBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. A fractal is best described as a shape that is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Self-similar across scales', true],
                    ['Only made of circles', false],
                    ['Always a cube', false],
                    ['Having zero edges', false],
                ],
                'solution' => "Step 1: A fractal exhibits self-similarity, repeating the same or similar pattern across smaller and smaller scales.\nAnswer: Self-similar across scales",
            ],
            [
                'name' => '[Board S4] Q2. In the Sierpinski Carpet, what is R₄?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4096', true],
                    ['64', false],
                    ['512', false],
                    ['1024', false],
                ],
                'solution' => "Step 1: Rₙ = 8ⁿ ⇒ R₄ = 8⁴ = 4096.\nAnswer: 4096",
            ],
            [
                'name' => '[Board S4] Q3. In the Sierpinski Carpet, how many new holes are added when going from Step 2 to Step 3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64', true],
                    ['8', false],
                    ['9', false],
                    ['73', false],
                ],
                'solution' => "Step 1: Each remaining square at Step 2 (R₂ = 64) creates 1 new hole at Step 3, so 64 new holes are added.\nAnswer: 64",
            ],
            [
                'name' => '[Board S4] Q4. A square prism (cuboid with square base) has how many faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['5', false],
                    ['8', false],
                ],
                'solution' => "Step 1: For a square prism (n = 4), Faces = n + 2 = 4 + 2 = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S4] Q5. How many edges does a pentagonal pyramid have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['5', false],
                    ['6', false],
                    ['15', false],
                ],
                'solution' => "Step 1: For a pentagonal pyramid (n = 5), Edges = 2n = 2 × 5 = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S4] Q6. How many vertices does a pentagonal pyramid have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['10', false],
                    ['15', false],
                ],
                'solution' => "Step 1: For a pentagonal pyramid (n = 5), Vertices = n + 1 = 5 + 1 = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S4] Q7. An octahedron is made by joining two:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square pyramids at their square bases', true],
                    ['Triangular prisms', false],
                    ['Cones', false],
                    ['Cubes', false],
                ],
                'solution' => "Step 1: Joining two square pyramids along their square bases forms an octahedron with 8 triangular faces.\nAnswer: Square pyramids at their square bases",
            ],
            [
                'name' => '[Board S4] Q8. Which of the following solids has a square base and four triangular faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square pyramid', true],
                    ['Triangular prism', false],
                    ['Tetrahedron', false],
                    ['Octahedron', false],
                ],
                'solution' => "Step 1: A square pyramid has 1 square base and 4 triangular lateral faces.\nAnswer: Square pyramid",
            ],
            [
                'name' => '[Board S4] Q9. A net is obtained by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Unfolding a solid onto a flat plane', true],
                    ['Cutting a solid into spheres', false],
                    ['Projecting a shadow on a wall', false],
                    ['Rotating a solid about an axis', false],
                ],
                'solution' => "Step 1: A net is a 2D pattern obtained by unfolding a 3D solid’s faces onto a flat plane.\nAnswer: Unfolding a solid onto a flat plane",
            ],
            [
                'name' => '[Board S4] Q10. When a cylinder of height h and base radius r is unfolded into a rectangle, the length of the rectangle equal to the base perimeter is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2πr', true],
                    ['πr²', false],
                    ['πr', false],
                    ['2h', false],
                ],
                'solution' => "Step 1: The circumference (perimeter) of the circular base of radius r is 2πr.\nAnswer: 2πr",
            ],
            [
                'name' => '[Board S4] Q11. If point O is the projection of point P on plane M, then for any line OX on plane M:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠POX = 90°', true],
                    ['∠POX = 45°', false],
                    ['∠POX = 180°', false],
                    ['∠POX = 0°', false],
                ],
                'solution' => "Step 1: Since PO is perpendicular to plane M, it is perpendicular to every line OX lying in plane M, so ∠POX = 90°.\nAnswer: ∠POX = 90°",
            ],
            [
                'name' => '[Board S4] Q12. For a segment of length l and projection length p, when is p < l?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['When the segment is tilted (neither parallel nor perpendicular) to the plane', true],
                    ['When the segment is parallel to the plane', false],
                    ['When the segment lies inside the plane', false],
                    ['Never', false],
                ],
                'solution' => "Step 1: If a segment is parallel to (or inside) the plane, p = l. Whenever it is tilted (or perpendicular), p < l.\nAnswer: When the segment is tilted (neither parallel nor perpendicular) to the plane",
            ],
            [
                'name' => '[Board S4] Q13. Which solid can give a pentagonal profile from one viewpoint and a rectangular profile from another?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Pentagonal prism', true],
                    ['Sphere', false],
                    ['Tetrahedron', false],
                    ['Cube alone', false],
                ],
                'solution' => "Step 1: A pentagonal prism has a pentagonal top/bottom view and rectangular front/side views.\nAnswer: Pentagonal prism",
            ],
            [
                'name' => '[Board S4] Q14. In the Koch Snowflake, starting from side length 1 unit, what is the length of each side after Step 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', true],
                    ['1/2', false],
                    ['1/4', false],
                    ['1/9', false],
                ],
                'solution' => "Step 1: Each side of length 1 is divided into 3 equal parts, so each new segment has length 1/3.\nAnswer: 1/3",
            ],
            [
                'name' => '[Board S4] Q15. In the Koch Snowflake, starting from side length 1 unit, what is the length of each side after Step 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/9', true],
                    ['1/3', false],
                    ['1/6', false],
                    ['1/27', false],
                ],
                'solution' => "Step 1: At Step 2, each segment of length 1/3 is divided into 3 equal parts: (1/3) ÷ 3 = 1/9.\nAnswer: 1/9",
            ],
            [
                'name' => '[Board S4] Q16. An isometric grid is formed by tiling a plane with:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Regular hexagons (and equilateral triangles)', true],
                    ['Squares', false],
                    ['Circles', false],
                    ['Right trapeziums', false],
                ],
                'solution' => "Step 1: An isometric grid is composed of equilateral triangles (which group into regular hexagons) with 60°/120° angles.\nAnswer: Regular hexagons (and equilateral triangles)",
            ],
            [
                'name' => '[Board S4] Q17. In the chapter’s matching exercise, which solid’s top view is a circle with a dot/centre?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Funnel', true],
                    ['Mug', false],
                    ['Hammer', false],
                    ['Chair', false],
                ],
                'solution' => "Step 1: Looking at an upright/inverted funnel from above shows a circular rim with the central spout/apex point.\nAnswer: Funnel",
            ],
            [
                'name' => '[Board S4] Q18. Which illusion in the chapter shows a continuous loop of cubes forming a triangle that cannot exist in real 3D space?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Impossible triangle (Penrose-style triangle)', true],
                    ['Sierpinski Gasket', false],
                    ['Koch Snowflake', false],
                    ['Cube net', false],
                ],
                'solution' => "Step 1: The impossible triangle (Penrose-style triangle) uses isometric drawing tricks to show a 3D loop that cannot exist physically.\nAnswer: Impossible triangle (Penrose-style triangle)",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): A pyramid with an n-sided base has n + 1 faces.\nReason (R): It has 1 polygonal base and n triangular faces meeting at a common vertex.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 1 base + n triangular lateral faces = n + 1 total faces.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): A sphere has a well-defined net made of flat polygons.\nReason (R): Any 3D shape can be unfolded onto a flat plane without distortion.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['Both A and R are false', true],
                ],
                'solution' => "Step 1: A is false because a sphere is curved in all directions and has no flat polygonal net.\nStep 2: R is also false because doubly-curved surfaces like spheres cannot be flattened without stretching, tearing, or distortion.\nAnswer: Both A and R are false",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. How are fractals seen in a tree?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A tree trunk splits into smaller branches, which repeatedly split into smaller twigs in a self-similar pattern across scales', true],
                    ['A tree always grows in the shape of a cube', false],
                    ['Leaves of a tree are all flat squares', false],
                    ['A tree has zero symmetry at any scale', false],
                ],
                'solution' => "Step 1: In a tree, the trunk divides into branches, which divide into smaller branches and twigs, repeating the same branching structure at smaller scales.\nAnswer: A tree trunk splits into smaller branches, which repeatedly split into smaller twigs in a self-similar pattern across scales",
            ],
            [
                'name' => '[Board S4] Q22. Write the number of remaining squares Rₙ and holes Hₙ at Step 1 and Step 2 of the Sierpinski Carpet.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Step 1: R₁ = 8, H₁ = 1; Step 2: R₂ = 64, H₂ = 9', true],
                    ['Step 1: R₁ = 9, H₁ = 1; Step 2: R₂ = 81, H₂ = 9', false],
                    ['Step 1: R₁ = 8, H₁ = 1; Step 2: R₂ = 64, H₂ = 8', false],
                    ['Step 1: R₁ = 4, H₁ = 1; Step 2: R₂ = 16, H₂ = 5', false],
                ],
                'solution' => "Step 1: Step 1: R₁ = 8, H₁ = 1.\nStep 2: Step 2: R₂ = 8 × 8 = 64, H₂ = 1 + 8 = 9.\nAnswer: Step 1: R₁ = 8, H₁ = 1; Step 2: R₂ = 64, H₂ = 9",
            ],
            [
                'name' => '[Board S4] Q23. State the number of faces, edges, and vertices of a tetrahedron (triangular pyramid).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4 faces, 6 edges, 4 vertices', true],
                    ['5 faces, 8 edges, 5 vertices', false],
                    ['4 faces, 8 edges, 6 vertices', false],
                    ['6 faces, 12 edges, 8 vertices', false],
                ],
                'solution' => "Step 1: For a triangular pyramid (n = 3): F = 3 + 1 = 4, E = 2 × 3 = 6, V = 3 + 1 = 4.\nAnswer: 4 faces, 6 edges, 4 vertices",
            ],
            [
                'name' => '[Board S4] Q24. What happens to the size of a shadow on a wall as you move a torch closer to or farther from an object?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Moving the torch closer makes the shadow larger; moving it farther makes the shadow smaller and closer to the object’s true projection size', true],
                    ['Moving the torch closer makes the shadow smaller; moving it farther makes it larger', false],
                    ['The shadow size never changes with distance', false],
                    ['The shadow disappears when the torch moves farther away', false],
                ],
                'solution' => "Step 1: A nearby torch emits diverging rays, enlarging the shadow; moving it farther makes the rays more parallel, shrinking the shadow toward the true orthogonal projection.\nAnswer: Moving the torch closer makes the shadow larger; moving it farther makes the shadow smaller and closer to the object’s true projection size",
            ],
            [
                'name' => '[Board S4] Q25. Name the three views used to represent a solid on mutually perpendicular planes.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Front view, Top view, and Side view', true],
                    ['Length view, Area view, and Volume view', false],
                    ['Diagonal view, Net view, and Curved view', false],
                    ['Left view, Right view, and Bottom view only', false],
                ],
                'solution' => "Step 1: The three standard orthogonal views are Front view (vertical plane), Top view (horizontal plane), and Side view (side plane).\nAnswer: Front view, Top view, and Side view",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. A prism has 8 vertices. How many sides does each of its congruent polygonal faces have? Find its number of faces and edges.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 sides (quadrilateral/square); 6 faces and 12 edges', true],
                    ['4 sides; 5 faces and 8 edges', false],
                    ['6 sides; 8 faces and 18 edges', false],
                    ['3 sides; 5 faces and 9 edges', false],
                ],
                'solution' => "Step 1: For a prism, Vertices = 2n = 8 ⇒ n = 4 sides.\nStep 2: Faces = n + 2 = 6; Edges = 3n = 12.\nAnswer: 4 sides (quadrilateral/square); 6 faces and 12 edges",
            ],
            [
                'name' => '[Board S4] Q27. A pyramid has 7 vertices. How many sides does its base have? Find its number of faces and edges.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6 sides (hexagon); 7 faces and 12 edges', true],
                    ['6 sides; 8 faces and 18 edges', false],
                    ['7 sides; 8 faces and 14 edges', false],
                    ['5 sides; 6 faces and 10 edges', false],
                ],
                'solution' => "Step 1: For a pyramid, Vertices = n + 1 = 7 ⇒ n = 6 sides (hexagonal base).\nStep 2: Faces = n + 1 = 7; Edges = 2n = 12.\nAnswer: 6 sides (hexagon); 7 faces and 12 edges",
            ],
            [
                'name' => '[Board S4] Q28. Explain why a single projection of a cube or cone does not uniquely identify the solid.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A single projection flattens 3D depth onto a 2D plane, so different solids (e.g., a cube vs. a cuboid, or a cone vs. a cylinder from the top) can produce the exact same 2D shape', true],
                    ['Because projections always distort circles into squares', false],
                    ['Because a cube and a cone have the same number of faces', false],
                    ['Because light cannot pass through opaque solids', false],
                ],
                'solution' => "Step 1: An orthogonal projection eliminates the dimension perpendicular to the projection plane.\nStep 2: Thus a cube and a square prism can both project as a square, and a cone and a cylinder can both project as a circle from the top.\nAnswer: A single projection flattens 3D depth onto a 2D plane, so different solids (e.g., a cube vs. a cuboid, or a cone vs. a cylinder from the top) can produce the exact same 2D shape",
            ],
            [
                'name' => '[Board S4] Q29. Suppose you divide each side of a square into thirds and cut off each of its four corners up to the marks. Describe the resulting shape.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['An octagon (8-sided polygon) with four sides of length s/3 and four diagonal sides of length (s√2)/3', true],
                    ['A regular hexagon (6-sided polygon)', false],
                    ['A smaller square of side s/3', false],
                    ['A circle', false],
                ],
                'solution' => "Step 1: Removing 4 right-angled corners leaves the middle third of each original side (4 sides of length s/3) plus 4 new diagonal cut edges of length √((s/3)² + (s/3)²) = (s√2)/3.\nStep 2: Together, these 4 + 4 = 8 edges form an octagon.\nAnswer: An octagon (8-sided polygon) with four sides of length s/3 and four diagonal sides of length (s√2)/3",
            ],
            [
                'name' => '[Board S4] Q30. Explain why a straight line segment on one unfolding of a cuboid might fall outside the net boundary.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A net has empty gaps between faces that are not attached in that unfolding, so a straight line between two points may cross an empty gap outside the solid’s surface', true],
                    ['Because cuboids have curved faces that cannot lie flat', false],
                    ['Because straight lines are always longer than the net’s perimeter', false],
                    ['Because a net only contains 4 faces of a cuboid', false],
                ],
                'solution' => "Step 1: In a flat 2D net, some faces are separated by cut edges leaving empty space between them.\nStep 2: A straight line connecting two points might pass through that empty space rather than staying on the surface faces, making it invalid for that unfolding.\nAnswer: A net has empty gaps between faces that are not attached in that unfolding, so a straight line between two points may cross an empty gap outside the solid’s surface",
            ],
            [
                'name' => '[Board S4] Q31. How does sunlight perpendicular to a plane compare with a nearby torch when observing shadows?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sunlight comes from a very distant source so its rays are nearly parallel and cast a shadow matching the true orthogonal projection, whereas a nearby torch has diverging rays that enlarge and distort the shadow', true],
                    ['A nearby torch produces parallel rays while sunlight produces diverging rays', false],
                    ['Both produce shadows of the exact same size', false],
                    ['Sunlight casts a smaller shadow than the object’s projection', false],
                ],
                'solution' => "Step 1: Because the Sun is extremely far away, its rays reach Earth practically parallel; when perpendicular to a plane, the shadow matches the true projection.\nStep 2: A nearby torch acts as a point source with diverging rays, making the shadow larger than the object.\nAnswer: Sunlight comes from a very distant source so its rays are nearly parallel and cast a shadow matching the true orthogonal projection, whereas a nearby torch has diverging rays that enlarge and distort the shadow",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Explain the recursive rules Rₙ₊₁ = 8Rₙ and Hₙ₊₁ = Hₙ + Rₙ for the Sierpinski Carpet and compute values up to Step 3.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Each remaining square splits into 8 smaller squares and 1 new hole, giving Step 0: (1,0), Step 1: (8,1), Step 2: (64,9), Step 3: (512,73)', true],
                    ['Each square splits into 9 squares and 1 hole, giving Step 0: (1,0), Step 1: (9,1), Step 2: (81,10), Step 3: (729,91)', false],
                    ['Step 0: (1,0), Step 1: (8,1), Step 2: (64,8), Step 3: (512,64)', false],
                    ['Step 0: (1,1), Step 1: (8,9), Step 2: (64,73), Step 3: (512,585)', false],
                ],
                'solution' => "Step 1: In each step, every remaining square is divided into 3 × 3 = 9 sub-squares and the central one is removed, leaving 8 remaining squares per square (Rₙ₊₁ = 8Rₙ) and adding 1 new hole per remaining square (Hₙ₊₁ = Hₙ + Rₙ).\nStep 2: Step 0: R₀ = 1, H₀ = 0.\nStep 3: Step 1: R₁ = 8, H₁ = 0 + 1 = 1.\nStep 4: Step 2: R₂ = 64, H₂ = 1 + 8 = 9.\nStep 5: Step 3: R₃ = 512, H₃ = 9 + 64 = 73.\nAnswer: Each remaining square splits into 8 smaller squares and 1 new hole, giving Step 0: (1,0), Step 1: (8,1), Step 2: (64,9), Step 3: (512,73)",
            ],
            [
                'name' => '[Board S4] Q33. Explain how to find the shortest path between two points on the surface of a cuboid using nets, including cases where the target lies on an edge or another face.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Unfold the cuboid along edges connecting the start and target faces into a flat 2D net; draw a straight segment (using Baudhāyana-Pythagoras Theorem if needed); check all valid unfoldings that keep the segment inside the net and take the minimum length', true],
                    ['Always walk along the edges of the cuboid because surface paths cannot cross faces', false],
                    ['Take the average of the length, width, and height of the cuboid', false],
                    ['Unfold only once and draw a curved arc between the two points', false],
                ],
                'solution' => "Step 1: Unfold the faces of the cuboid onto a flat plane so that the starting point and target point (whether on an adjacent face, opposite face, or an edge) lie on the connected net.\nStep 2: Since a straight line is the shortest path on a flat plane, join the two points with a straight segment and calculate its length using a² + b² = c².\nStep 3: Verify the segment lies entirely inside the net, and compare all valid unfoldings to choose the shortest distance.\nAnswer: Unfold the cuboid along edges connecting the start and target faces into a flat 2D net; draw a straight segment (using Baudhāyana-Pythagoras Theorem if needed); check all valid unfoldings that keep the segment inside the net and take the minimum length",
            ],
            [
                'name' => '[Board S4] Q34. Describe the three views (Front view, Top view, Side view) of a cube, a cylinder, and a cone placed in standard upright orientation.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Cube: Front=Square, Top=Square, Side=Square; Cylinder: Front=Rectangle, Top=Circle, Side=Rectangle; Cone: Front=Triangle, Top=Circle (with centre dot), Side=Triangle', true],
                    ['Cube: all Circles; Cylinder: all Triangles; Cone: all Squares', false],
                    ['Cube: Square, Square, Square; Cylinder: Circle, Rectangle, Circle; Cone: Circle, Triangle, Triangle', false],
                    ['Cube: Hexagon, Square, Square; Cylinder: Circle, Circle, Rectangle; Cone: Triangle, Triangle, Circle', false],
                ],
                'solution' => "Step 1: Upright Cube — Front: Square, Top: Square, Side: Square.\nStep 2: Upright Cylinder — Front: Rectangle, Top: Circle, Side: Rectangle.\nStep 3: Upright Cone — Front: Isosceles Triangle, Top: Circle with apex dot at centre, Side: Isosceles Triangle.\nAnswer: Cube: Front=Square, Top=Square, Side=Square; Cylinder: Front=Rectangle, Top=Circle, Side=Rectangle; Cone: Front=Triangle, Top=Circle (with centre dot), Side=Triangle",
            ],
            [
                'name' => '[Board S4] Q35. Explain how isometric paper helps engineers and students draw 3D solids and measure dimensions along length, depth, and height.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Isometric paper provides three evenly spaced grid directions (vertical height, and length/depth at 30° to horizontal) with equal unit lengths along all three axes, allowing 3D shapes to be drawn accurately to scale', true],
                    ['Isometric paper uses curved grids to draw spheres without distortion', false],
                    ['Isometric paper shrinks depth measurements by half', false],
                    ['Isometric paper only allows drawing 2D top views', false],
                ],
                'solution' => "Step 1: Isometric paper has grid lines aligned with the three principal axes at 120° to each other (vertical height, and 30° slanted length and depth).\nStep 2: Because the unit distance is identical along all three axes (‘equal measure’), engineers and students can directly count grid units along length, depth, and height without perspective foreshortening.\nAnswer: Isometric paper provides three evenly spaced grid directions (vertical height, and length/depth at 30° to horizontal) with equal unit lengths along all three axes, allowing 3D shapes to be drawn accurately to scale",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Fractal Repetition:\nA square sheet of area 1 sq. unit undergoes Sierpinski Carpet removal for 3 steps.\n(i) Find R₀, R₁, and R₂.\n(ii) Find H₀, H₁, and H₂.\n(iii) Find the remaining area after Step 2.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) R₀ = 1, R₁ = 8, R₂ = 64; (ii) H₀ = 0, H₁ = 1, H₂ = 9; (iii) 64/81 sq. units', true],
                    ['(i) R₀ = 1, R₁ = 8, R₂ = 64; (ii) H₀ = 0, H₁ = 1, H₂ = 8; (iii) 8/9 sq. units', false],
                    ['(i) R₀ = 1, R₁ = 9, R₂ = 81; (ii) H₀ = 0, H₁ = 1, H₂ = 10; (iii) 64/81 sq. units', false],
                    ['(i) R₀ = 1, R₁ = 8, R₂ = 64; (ii) H₀ = 0, H₁ = 1, H₂ = 9; (iii) 17/81 sq. units', false],
                ],
                'solution' => "Step 1: R₀ = 1, R₁ = 8, R₂ = 64.\nStep 2: H₀ = 0, H₁ = 1, H₂ = 9.\nStep 3: Each step retains 8/9 of the area, so after Step 2, remaining area = (8/9)² = 64/81 sq. units.\nAnswer: (i) R₀ = 1, R₁ = 8, R₂ = 64; (ii) H₀ = 0, H₁ = 1, H₂ = 9; (iii) 64/81 sq. units",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Koch Snowflake Growth:\nAn equilateral triangle of side 1 unit is transformed into a Koch Snowflake.\n(i) Find the number of sides at Step 0 and Step 2.\n(ii) Find the side length of each small segment at Step 2.\n(iii) Compute the perimeter at Step 2.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Step 0: 3, Step 2: 48; (ii) 1/9 unit; (iii) 16/3 units', true],
                    ['(i) Step 0: 3, Step 2: 12; (ii) 1/3 unit; (iii) 4 units', false],
                    ['(i) Step 0: 3, Step 2: 48; (ii) 1/3 unit; (iii) 16 units', false],
                    ['(i) Step 0: 3, Step 2: 24; (ii) 1/9 unit; (iii) 8/3 units', false],
                ],
                'solution' => "Step 1: Number of sides: Step 0 = 3, Step 1 = 12, Step 2 = 48.\nStep 2: Side length at Step 2 = (1/3)² = 1/9 unit.\nStep 3: Perimeter at Step 2 = 48 × (1/9) = 16/3 units.\nAnswer: (i) Step 0: 3, Step 2: 48; (ii) 1/9 unit; (iii) 16/3 units",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Stacking Cubes:\nStudents glue identical unit cubes face-to-face to build tetris-like shapes and view them from different directions.\n(i) How many unit cubes make a tetris shape?\n(ii) Which axis on isometric paper corresponds to moving up/down (height)?\n(iii) Why is drawing faint/edge-by-edge lines helpful when combining cubes on isometric paper?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 4 unit cubes; (ii) Vertical axis (|); (iii) It helps align shared cube edges accurately and erase hidden/overlapping edges cleanly', true],
                    ['(i) 5 unit cubes; (ii) Slanted axis (/); (iii) It makes the cubes look like spheres', false],
                    ['(i) 4 unit cubes; (ii) Horizontal axis; (iii) It doubles the height of each cube', false],
                    ['(i) 3 unit cubes; (ii) Vertical axis (|); (iii) It removes the need for a grid', false],
                ],
                'solution' => "Step 1: Each basic tetris shape (tetromino/tetracube) is made of 4 unit cubes.\nStep 2: The vertical axis (|) represents height.\nStep 3: Drawing faint edge-by-edge guidelines helps position each cube correctly along the grid axes before erasing hidden interior lines.\nAnswer: (i) 4 unit cubes; (ii) Vertical axis (|); (iii) It helps align shared cube edges accurately and erase hidden/overlapping edges cleanly",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Exploring Some Geometric Themes, Board Set-4',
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
