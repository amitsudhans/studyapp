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

class Class8MathsPart2Chapter4ExploringSomeGeometricThemesBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. Shapes that exhibit the same or similar pattern over and over again at smaller and smaller scales are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Fractals', true],
                    ['Polyhedra', false],
                    ['Nets', false],
                    ['Projections', false],
                ],
                'solution' => "Step 1: Self-similar shapes that repeat the same or similar pattern at smaller and smaller scales are called fractals.\nAnswer: Fractals",
            ],
            [
                'name' => '[Board S1] Q2. In the Sierpinski Carpet starting from one square (R₀ = 1), how many smaller squares remain at Step 1 (R₁)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['6', false],
                    ['9', false],
                ],
                'solution' => "Step 1: A square is divided into 9 smaller squares (3 × 3) and the central square is removed, leaving 9 − 1 = 8 squares.\nAnswer: 8",
            ],
            [
                'name' => '[Board S1] Q3. In the Sierpinski Carpet, what is the recurrence relation for the number of remaining squares Rₙ₊₁ in terms of Rₙ?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rₙ₊₁ = 8Rₙ', true],
                    ['Rₙ₊₁ = 9Rₙ', false],
                    ['Rₙ₊₁ = Rₙ + 8', false],
                    ['Rₙ₊₁ = 4Rₙ', false],
                ],
                'solution' => "Step 1: Each remaining square at Step n is replaced by 8 smaller squares at Step n + 1, so Rₙ₊₁ = 8Rₙ.\nAnswer: Rₙ₊₁ = 8Rₙ",
            ],
            [
                'name' => '[Board S1] Q4. A cube has how many faces, edges, and vertices respectively?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 faces, 12 edges, 8 vertices', true],
                    ['6 faces, 8 edges, 12 vertices', false],
                    ['8 faces, 12 edges, 6 vertices', false],
                    ['12 faces, 6 edges, 8 vertices', false],
                ],
                'solution' => "Step 1: A cube has 6 square faces, 12 edges, and 8 vertices.\nAnswer: 6 faces, 12 edges, 8 vertices",
            ],
            [
                'name' => '[Board S1] Q5. A triangular pyramid is also known as a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Tetrahedron', true],
                    ['Cuboid', false],
                    ['Octahedron', false],
                    ['Dodecahedron', false],
                ],
                'solution' => "Step 1: A triangular pyramid has 4 triangular faces and is called a tetrahedron.\nAnswer: Tetrahedron",
            ],
            [
                'name' => '[Board S1] Q6. A solid obtained by joining two square pyramids at their square bases is called a/an:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Octahedron', true],
                    ['Hexagonal prism', false],
                    ['Pentagonal pyramid', false],
                    ['Parallelepiped', false],
                ],
                'solution' => "Step 1: Joining two square pyramids at their bases gives a solid with 4 + 4 = 8 triangular faces, called an octahedron.\nAnswer: Octahedron",
            ],
            [
                'name' => '[Board S1] Q7. How many distinct net structures does a cube have (up to rotation or reflection)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11', true],
                    ['6', false],
                    ['8', false],
                    ['12', false],
                ],
                'solution' => "Step 1: Up to rotation and reflection, a cube has 11 distinct nets.\nAnswer: 11",
            ],
            [
                'name' => '[Board S1] Q8. The projection of an object on a vertical plane is called the:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Front view', true],
                    ['Top view', false],
                    ['Side view', false],
                    ['Isometric net', false],
                ],
                'solution' => "Step 1: The projection on a vertical plane is called the front view.\nAnswer: Front view",
            ],
            [
                'name' => '[Board S1] Q9. The projection of an object on a horizontal plane is called the:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Top view', true],
                    ['Front view', false],
                    ['Side view', false],
                    ['Lateral view', false],
                ],
                'solution' => "Step 1: The projection on a horizontal plane is called the top view.\nAnswer: Top view",
            ],
            [
                'name' => '[Board S1] Q10. What does the Greek word isometric mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equal measure', true],
                    ['Equal angles', false],
                    ['Equal area', false],
                    ['Equal volume', false],
                ],
                'solution' => "Step 1: ‘Iso’ means equal and ‘metric’ means measure, so isometric means equal measure.\nAnswer: Equal measure",
            ],
            [
                'name' => '[Board S1] Q11. What is the isometric projection of a cube when balanced on one corner vertex and projected onto a plane?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A regular hexagon', true],
                    ['A square', false],
                    ['An equilateral triangle', false],
                    ['A rectangle', false],
                ],
                'solution' => "Step 1: When a cube is balanced on one vertex and projected isometrically, its outer boundary forms a regular hexagon.\nAnswer: A regular hexagon",
            ],
            [
                'name' => '[Board S1] Q12. Which of the following natural objects exhibits self-similar fractal structure?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A fern leaf', true],
                    ['A billiard ball', false],
                    ['A single ruler', false],
                    ['A plain brick', false],
                ],
                'solution' => "Step 1: A fern leaf exhibits self-similar branching patterns at smaller and smaller scales.\nAnswer: A fern leaf",
            ],
            [
                'name' => '[Board S1] Q13. In the Sierpinski Carpet, how many holes are present at Step 2 (H₂), starting with H₀ = 0 and H₁ = 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['8', false],
                    ['16', false],
                    ['64', false],
                ],
                'solution' => "Step 1: H₂ = H₁ + R₁ = 1 + 8 = 9 holes.\nAnswer: 9",
            ],
            [
                'name' => '[Board S1] Q14. Which solid is formed by two congruent polygonal opposite faces with parallelogram side faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Prism', true],
                    ['Pyramid', false],
                    ['Cone', false],
                    ['Sphere', false],
                ],
                'solution' => "Step 1: A prism has two congruent parallel polygonal bases joined by parallelogram lateral faces.\nAnswer: Prism",
            ],
            [
                'name' => '[Board S1] Q15. In the Koch Snowflake construction, each side of an equilateral triangle is divided into how many equal parts per step?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Each side is divided into 3 equal parts, and the middle part is replaced by two sides of an equilateral triangle.\nAnswer: 3",
            ],
            [
                'name' => '[Board S1] Q16. The projection of a pair of parallel lines on a plane will always remain:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Parallel', true],
                    ['Perpendicular', false],
                    ['Equal in length', false],
                    ['Intersecting', false],
                ],
                'solution' => "Step 1: Parallel projection preserves parallelism, so parallel lines project to parallel lines (or coincident lines).\nAnswer: Parallel",
            ],
            [
                'name' => '[Board S1] Q17. On an isometric grid, which axis is associated with the vertical direction?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Height axis', true],
                    ['Depth axis', false],
                    ['Length axis', false],
                    ['Diagonal axis', false],
                ],
                'solution' => "Step 1: On an isometric grid, the vertical direction represents the height axis.\nAnswer: Height axis",
            ],
            [
                'name' => '[Board S1] Q18. How many nets does a dodecahedron have, as mentioned in the chapter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['43,380', true],
                    ['11', false],
                    ['2', false],
                    ['1,024', false],
                ],
                'solution' => "Step 1: A regular dodecahedron has 43,380 distinct nets.\nAnswer: 43,380",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): In a Sierpinski Carpet, Hₙ₊₁ = Hₙ + Rₙ.\nReason (R): Every square remaining at Step n creates one new hole in Step n + 1, while all previous holes stay intact.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why each of the Rₙ remaining squares adds 1 new hole to the existing Hₙ holes.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): A single projection of a solid uniquely determines the 3D object.\nReason (R): Different solids or orientations can produce the same projection on a plane.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because a single 2D projection loses depth information, so different 3D solids (e.g., a cylinder and a prism/cube from certain views) can cast the same projection.\nStep 2: R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Name two Indian temples mentioned in the chapter that display fractal-like architectural patterns.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Kandariya Mahadeva Temple (Khajuraho) and Rajarani Temple (Bhubaneswar)', true],
                    ['Taj Mahal (Agra) and Qutub Minar (Delhi)', false],
                    ['Lotus Temple (Delhi) and Victoria Memorial (Kolkata)', false],
                    ['Red Fort (Delhi) and Hawa Mahal (Jaipur)', false],
                ],
                'solution' => "Step 1: The Kandariya Mahadeva Temple at Khajuraho and the Rajarani Temple at Bhubaneswar display self-similar fractal-like shikhara patterns.\nAnswer: Kandariya Mahadeva Temple (Khajuraho) and Rajarani Temple (Bhubaneswar)",
            ],
            [
                'name' => '[Board S1] Q22. Define faces, edges, and vertices of a solid bounded by plane surfaces.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Faces: flat polygonal surfaces; Edges: line segments where two faces meet; Vertices: corner points where edges meet', true],
                    ['Faces: curved lines; Edges: corner points; Vertices: flat surfaces', false],
                    ['Faces: inner volume; Edges: outer surface area; Vertices: diagonals', false],
                    ['Faces: base only; Edges: height only; Vertices: apex only', false],
                ],
                'solution' => "Step 1: Faces are the flat polygonal surfaces bounding the solid.\nStep 2: Edges are the line segments where two faces meet.\nStep 3: Vertices are the corner points where edges meet.\nAnswer: Faces: flat polygonal surfaces; Edges: line segments where two faces meet; Vertices: corner points where edges meet",
            ],
            [
                'name' => '[Board S1] Q23. State the general formula for the number of remaining squares Rₙ at the nth step of the Sierpinski Carpet.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Rₙ = 8ⁿ', true],
                    ['Rₙ = 9ⁿ', false],
                    ['Rₙ = 8n', false],
                    ['Rₙ = 4ⁿ', false],
                ],
                'solution' => "Step 1: Since R₀ = 1 and Rₙ₊₁ = 8Rₙ, at the nth step Rₙ = 8ⁿ.\nAnswer: Rₙ = 8ⁿ",
            ],
            [
                'name' => '[Board S1] Q24. How many nets does a regular tetrahedron have, and how many does an octahedron have?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Regular tetrahedron: 2 nets; Octahedron: 11 nets', true],
                    ['Regular tetrahedron: 4 nets; Octahedron: 8 nets', false],
                    ['Regular tetrahedron: 1 net; Octahedron: 6 nets', false],
                    ['Regular tetrahedron: 11 nets; Octahedron: 2 nets', false],
                ],
                'solution' => "Step 1: A regular tetrahedron has 2 distinct nets, and a regular octahedron has 11 distinct nets.\nAnswer: Regular tetrahedron: 2 nets; Octahedron: 11 nets",
            ],
            [
                'name' => '[Board S1] Q25. When does the shadow of an object cast by a distant light source perpendicular to a wall become indistinguishable from its projection on that wall?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['When the light source is very far away so the rays are parallel and perpendicular to the wall', true],
                    ['When the light source is placed right next to the object', false],
                    ['When the object is transparent', false],
                    ['When the light source is at a 45° angle to the wall', false],
                ],
                'solution' => "Step 1: A very distant light source produces parallel rays; when those rays are perpendicular to the wall, the shadow matches the orthogonal projection of the object on the wall.\nAnswer: When the light source is very far away so the rays are parallel and perpendicular to the wall",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Explain how the Sierpinski Carpet is constructed from Step 0 to Step 2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Step 0: 1 solid square (R₀=1, H₀=0); Step 1: divide into 3×3 grid and remove centre (R₁=8, H₁=1); Step 2: repeat on each of the 8 squares (R₂=64, H₂=9)', true],
                    ['Step 0: 1 square; Step 1: divide into 2×2 grid and remove 1 (R₁=3); Step 2: R₂=9', false],
                    ['Step 0: 1 square; Step 1: divide into 3×3 grid and remove 2 (R₁=7); Step 2: R₂=49', false],
                    ['Step 0: 1 triangle; Step 1: remove middle triangle (R₁=3); Step 2: R₂=9', false],
                ],
                'solution' => "Step 1: Step 0 starts with 1 filled square (R₀ = 1, H₀ = 0).\nStep 2: Step 1 divides it into a 3 × 3 grid of 9 equal squares and removes the central square (R₁ = 8, H₁ = 1).\nStep 3: Step 2 applies the same process to each of the 8 remaining squares, leaving R₂ = 8 × 8 = 64 squares and H₂ = 1 + 8 = 9 holes.\nAnswer: Step 0: 1 solid square (R₀=1, H₀=0); Step 1: divide into 3×3 grid and remove centre (R₁=8, H₁=1); Step 2: repeat on each of the 8 squares (R₂=64, H₂=9)",
            ],
            [
                'name' => '[Board S1] Q27. Find the number of faces, edges, and vertices of a prism whose congruent opposite polygons each have 10 sides.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['12 faces, 30 edges, 20 vertices', true],
                    ['11 faces, 20 edges, 11 vertices', false],
                    ['10 faces, 30 edges, 20 vertices', false],
                    ['12 faces, 20 edges, 30 vertices', false],
                ],
                'solution' => "Step 1: For an n-gonal prism (n = 10): Faces = n + 2 = 12.\nStep 2: Edges = 3n = 30.\nStep 3: Vertices = 2n = 20.\nAnswer: 12 faces, 30 edges, 20 vertices",
            ],
            [
                'name' => '[Board S1] Q28. Find the number of faces, edges, and vertices of a pyramid whose base is a 10-sided polygon.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['11 faces, 20 edges, 11 vertices', true],
                    ['12 faces, 30 edges, 20 vertices', false],
                    ['10 faces, 20 edges, 10 vertices', false],
                    ['11 faces, 21 edges, 10 vertices', false],
                ],
                'solution' => "Step 1: For an n-gonal pyramid (n = 10): Faces = n + 1 = 11.\nStep 2: Edges = 2n = 20.\nStep 3: Vertices = n + 1 = 11.\nAnswer: 11 faces, 20 edges, 11 vertices",
            ],
            [
                'name' => '[Board S1] Q29. Describe how a cylinder unfolds into a net and state the dimensions of its rectangular side face.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Unfolds into two congruent circles of radius r and one rectangle of length 2πr and width h', true],
                    ['Unfolds into two circles of radius r and one rectangle of length πr² and width h', false],
                    ['Unfolds into one circle of radius r and one triangle of base 2πr and height h', false],
                    ['Unfolds into two squares and four rectangles', false],
                ],
                'solution' => "Step 1: A cylinder’s two circular ends unfold into two congruent circles of radius r.\nStep 2: Its curved surface unrolls along its height h into a rectangle whose length equals the circumference 2πr and whose width equals the height h.\nAnswer: Unfolds into two congruent circles of radius r and one rectangle of length 2πr and width h",
            ],
            [
                'name' => '[Board S1] Q30. Explain why a net of a solid does not include supporting flaps used when crafting a physical model from chart paper.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A mathematical net shows only the exact 2D faces of the solid without overlaps; flaps are extra tabs added only for gluing paper models', true],
                    ['Flaps change the number of faces of the solid', false],
                    ['Flaps are always folded outward and remain visible', false],
                    ['A net only includes the base of the solid', false],
                ],
                'solution' => "Step 1: A geometric net is an exact 2D unfolding of the solid’s faces edge-to-edge.\nStep 2: Supporting flaps are extra material needed only to glue and hold a physical paper model together, not part of the solid’s surface.\nAnswer: A mathematical net shows only the exact 2D faces of the solid without overlaps; flaps are extra tabs added only for gluing paper models",
            ],
            [
                'name' => '[Board S1] Q31. How is a path on the surface of a cuboid related to a path on its net when finding the shortest surface path between two points?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Unfolding onto a flat net preserves surface distances, so the shortest surface path becomes a straight line segment on the net', true],
                    ['Unfolding stretches the faces, so the shortest path becomes a curved arc', false],
                    ['The shortest surface path always passes through a vertex of the cuboid', false],
                    ['The path on the net is always longer than the path on the 3D cuboid', false],
                ],
                'solution' => "Step 1: Unfolding a cuboid into a 2D net does not stretch or shrink any face, so path lengths along the surface are preserved.\nStep 2: Therefore, the shortest path between two points on the surface corresponds to a straight line segment on an appropriate net.\nAnswer: Unfolding onto a flat net preserves surface distances, so the shortest surface path becomes a straight line segment on the net",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Derive the expressions for Rₙ (remaining squares) and Hₙ (holes) at the nth step of the Sierpinski Carpet, and calculate R₃ and H₃.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Rₙ = 8ⁿ, Hₙ = 1 + 8 + 8² + ... + 8ⁿ⁻¹ = (8ⁿ − 1)/7; R₃ = 512, H₃ = 73', true],
                    ['Rₙ = 8ⁿ, Hₙ = 8ⁿ − 1; R₃ = 512, H₃ = 511', false],
                    ['Rₙ = 9ⁿ, Hₙ = (9ⁿ − 1)/8; R₃ = 729, H₃ = 91', false],
                    ['Rₙ = 8ⁿ, Hₙ = 8n; R₃ = 512, H₃ = 24', false],
                ],
                'solution' => "Step 1: R₀ = 1 and Rₙ₊₁ = 8Rₙ ⇒ Rₙ = 8ⁿ.\nStep 2: H₀ = 0 and Hₙ₊₁ = Hₙ + Rₙ = Hₙ + 8ⁿ ⇒ Hₙ = 1 + 8 + 8² + ... + 8ⁿ⁻¹ = (8ⁿ − 1)/7.\nStep 3: R₃ = 8³ = 512, and H₃ = 1 + 8 + 64 = 73.\nAnswer: Rₙ = 8ⁿ, Hₙ = 1 + 8 + 8² + ... + 8ⁿ⁻¹ = (8ⁿ − 1)/7; R₃ = 512, H₃ = 73",
            ],
            [
                'name' => '[Board S1] Q33. Describe the step-by-step construction of the Koch Snowflake starting from an equilateral triangle of side length 1 unit, and explain how the number of sides and perimeter change at each step.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Divide each side into 3 equal parts and replace the middle third with 2 sides of an equilateral triangle; sides multiply by 4 (3 × 4ⁿ) and perimeter multiplies by 4/3 (3 × (4/3)ⁿ)', true],
                    ['Divide each side into 2 equal parts; sides multiply by 2 (3 × 2ⁿ) and perimeter stays 3', false],
                    ['Divide each side into 3 equal parts; sides multiply by 3 (3 × 3ⁿ) and perimeter decreases by 1/3', false],
                    ['Divide each side into 4 equal parts; sides multiply by 4 and perimeter multiplies by 2', false],
                ],
                'solution' => "Step 1: Start at Step 0 with an equilateral triangle of side 1 (3 sides, perimeter = 3).\nStep 2: At each step, divide every segment into 3 equal parts and replace the middle part with two segments of an outward equilateral triangle of the same length.\nStep 3: Each segment becomes 4 segments of 1/3 the length, so number of sides at Step n is 3 × 4ⁿ and perimeter is 3 × (4/3)ⁿ.\nAnswer: Divide each side into 3 equal parts and replace the middle third with 2 sides of an equilateral triangle; sides multiply by 4 (3 × 4ⁿ) and perimeter multiplies by 4/3 (3 × (4/3)ⁿ)",
            ],
            [
                'name' => '[Board S1] Q34. Compare prisms and pyramids in terms of their bases, side faces, and general formulas for faces, edges, and vertices for an n-sided polygon.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Prism: 2 congruent bases, n parallelogram faces, F=n+2, E=3n, V=2n; Pyramid: 1 base, n triangular faces meeting at apex, F=n+1, E=2n, V=n+1', true],
                    ['Prism: 1 base, n triangular faces, F=n+1, E=2n, V=n+1; Pyramid: 2 bases, n parallelogram faces, F=n+2, E=3n, V=2n', false],
                    ['Prism: F=n+2, E=2n, V=n+1; Pyramid: F=n+1, E=3n, V=2n', false],
                    ['Both have 2 bases and F=n+2, E=3n, V=2n', false],
                ],
                'solution' => "Step 1: Prism — 2 congruent parallel n-gon bases, n parallelogram lateral faces; F = n + 2, E = 3n, V = 2n.\nStep 2: Pyramid — 1 n-gon base, n triangular lateral faces meeting at a single apex; F = n + 1, E = 2n, V = n + 1.\nAnswer: Prism: 2 congruent bases, n parallelogram faces, F=n+2, E=3n, V=2n; Pyramid: 1 base, n triangular faces meeting at apex, F=n+1, E=2n, V=n+1",
            ],
            [
                'name' => '[Board S1] Q35. Explain how an isometric grid works using its three principal axes (length, depth, height) and why drawing a row of four cubes along different axes changes its appearance on isometric paper.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Three axes at 120° to each other (vertical height, and length/depth at 30° to horizontal) with equal unit scale; aligning cubes along length, depth, or height changes the 2D orientation and which faces are visible', true],
                    ['Two perpendicular axes only; cubes look identical regardless of axis', false],
                    ['Three axes at 90° to each other; depth axis is compressed to half scale', false],
                    ['Isometric grids only show top views, so height cannot be drawn', false],
                ],
                'solution' => "Step 1: An isometric grid has three principal axes spaced 120° apart: a vertical height axis, and length and depth axes inclined at 30° to the horizontal, all using equal unit lengths.\nStep 2: Drawing a row of four cubes along the height axis stacks them vertically, whereas drawing along the length or depth axis extends them diagonally left or right, changing which faces are visible and the overall silhouette.\nAnswer: Three axes at 120° to each other (vertical height, and length/depth at 30° to horizontal) with equal unit scale; aligning cubes along length, depth, or height changes the 2D orientation and which faces are visible",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Sierpinski Gasket Design:\nAn art club creates a Sierpinski Gasket starting from an equilateral triangle of area 1 sq. unit (Step 0). In each step, joining midpoints divides each remaining equilateral triangle into 4 smaller congruent equilateral triangles and removes the central one.\n(i) How many equilateral triangles remain after Step 1?\n(ii) How many triangular holes exist after Step 2?\n(iii) Write the area of the remaining region at the nth step.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3 triangles; (ii) 4 holes; (iii) (3/4)ⁿ sq. units', true],
                    ['(i) 4 triangles; (ii) 3 holes; (iii) (1/4)ⁿ sq. units', false],
                    ['(i) 3 triangles; (ii) 3 holes; (iii) (3/4)n sq. units', false],
                    ['(i) 8 triangles; (ii) 9 holes; (iii) (8/9)ⁿ sq. units', false],
                ],
                'solution' => "Step 1: At Step 1, 1 central triangle is removed from 4, leaving 3 triangles.\nStep 2: Holes: H₁ = 1, and each of the 3 remaining triangles gets 1 hole in Step 2 ⇒ H₂ = 1 + 3 = 4 holes.\nStep 3: Each step retains 3/4 of the previous area, so at Step n, area = (3/4)ⁿ sq. units.\nAnswer: (i) 3 triangles; (ii) 4 holes; (iii) (3/4)ⁿ sq. units",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Shortest Surface Path on a Box:\nA cubical gift box of side 12 cm has a sticker at one point and a ribbon end at another point across adjacent faces. Using a net unfolding, a student obtains a right-angled triangle on the flat net with perpendicular legs 24 cm and 32 cm.\n(i) State the theorem used to find the straight-line distance on the net.\n(ii) Calculate the straight-line distance d on that unfolding.\n(iii) Explain why checking different unfoldings is necessary before concluding the shortest path.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Baudhāyana-Pythagoras Theorem; (ii) d = 40 cm; (iii) Different unfoldings give different straight-line distances, so all valid unfoldings must be compared to find the minimum', true],
                    ['(i) Euler’s Formula; (ii) d = 56 cm; (iii) All unfoldings give the exact same distance', false],
                    ['(i) Baudhāyana-Pythagoras Theorem; (ii) d = 40 cm; (iii) Only one unfolding exists for any cuboid', false],
                    ['(i) Thales’ Theorem; (ii) d = √56 cm; (iii) Different unfoldings change the surface area', false],
                ],
                'solution' => "Step 1: Use the Baudhāyana-Pythagoras Theorem: d² = 24² + 32².\nStep 2: d² = 576 + 1024 = 1600 ⇒ d = 40 cm.\nStep 3: Because a cuboid can be unfolded in multiple ways across different edges, the two points can end up at different 2D distances, so all valid unfoldings must be checked.\nAnswer: (i) Baudhāyana-Pythagoras Theorem; (ii) d = 40 cm; (iii) Different unfoldings give different straight-line distances, so all valid unfoldings must be compared to find the minimum",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Engineering Projections:\nA mechanical trainee inspects a solid block placed inside three mutually perpendicular planes: a vertical plane in front, a horizontal plane below, and a side plane to the right.\n(i) Name the projection formed on the vertical plane.\n(ii) Name the projection formed on the horizontal plane.\n(iii) Why do engineers use three perpendicular views instead of a single projection?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Front view; (ii) Top view; (iii) A single projection loses depth and cannot uniquely determine a 3D object, whereas three mutually perpendicular views capture all dimensions', true],
                    ['(i) Top view; (ii) Front view; (iii) A single projection is always sufficient', false],
                    ['(i) Side view; (ii) Front view; (iii) Three views are used only to show colour', false],
                    ['(i) Front view; (ii) Side view; (iii) Engineers use three views to measure volume directly', false],
                ],
                'solution' => "Step 1: Vertical plane → Front view; Horizontal plane → Top view.\nStep 2: A single 2D projection cannot capture all three dimensions uniquely, so front, top, and side views are combined to specify the complete 3D geometry.\nAnswer: (i) Front view; (ii) Top view; (iii) A single projection loses depth and cannot uniquely determine a 3D object, whereas three mutually perpendicular views capture all dimensions",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Exploring Some Geometric Themes, Board Set-1',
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
