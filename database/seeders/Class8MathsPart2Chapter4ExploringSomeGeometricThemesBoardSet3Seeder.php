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

class Class8MathsPart2Chapter4ExploringSomeGeometricThemesBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. In the Sierpinski Carpet, what is R₃?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['512', true],
                    ['24', false],
                    ['64', false],
                    ['256', false],
                ],
                'solution' => "Step 1: Rₙ = 8ⁿ ⇒ R₃ = 8³ = 512.\nAnswer: 512",
            ],
            [
                'name' => '[Board S3] Q2. In the Sierpinski Gasket, how many holes are formed at Step 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: At Step 1, 1 central equilateral triangle is removed, forming 1 hole.\nAnswer: 1",
            ],
            [
                'name' => '[Board S3] Q3. In the Sierpinski Gasket, how many smaller equilateral triangles remain at Step 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['3', false],
                    ['4', false],
                    ['12', false],
                ],
                'solution' => "Step 1: Remaining triangles at Step n = 3ⁿ ⇒ Step 2 has 3² = 9 triangles.\nAnswer: 9",
            ],
            [
                'name' => '[Board S3] Q4. A triangular prism has how many faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['3', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: For a triangular prism (n = 3), Faces = n + 2 = 3 + 2 = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S3] Q5. A triangular prism has how many edges?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['12', false],
                    ['15', false],
                ],
                'solution' => "Step 1: For a triangular prism (n = 3), Edges = 3n = 3 × 3 = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S3] Q6. A triangular prism has how many vertices?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['3', false],
                    ['4', false],
                    ['8', false],
                ],
                'solution' => "Step 1: For a triangular prism (n = 3), Vertices = 2n = 2 × 3 = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S3] Q7. What is the shape of the base of a square pyramid?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', true],
                    ['Triangle', false],
                    ['Pentagon', false],
                    ['Hexagon', false],
                ],
                'solution' => "Step 1: A square pyramid is named after its square base.\nAnswer: Square",
            ],
            [
                'name' => '[Board S3] Q8. Which of the following solids has all triangular faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Regular tetrahedron', true],
                    ['Cube', false],
                    ['Dodecahedron', false],
                    ['Cuboid', false],
                ],
                'solution' => "Step 1: A regular tetrahedron has 4 equilateral triangular faces.\nAnswer: Regular tetrahedron",
            ],
            [
                'name' => '[Board S3] Q9. Which of the following solids has all pentagonal faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Dodecahedron', true],
                    ['Tetrahedron', false],
                    ['Octahedron', false],
                    ['Hexagonal prism', false],
                ],
                'solution' => "Step 1: A regular dodecahedron has 12 regular pentagonal faces.\nAnswer: Dodecahedron",
            ],
            [
                'name' => '[Board S3] Q10. When a cylinder is unfolded along its height, the unfolded curved surface becomes a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rectangle', true],
                    ['Circle', false],
                    ['Triangle', false],
                    ['Pentagon', false],
                ],
                'solution' => "Step 1: Unrolling the curved surface of a cylinder produces a rectangle of length 2πr and width h.\nAnswer: Rectangle",
            ],
            [
                'name' => '[Board S3] Q11. If a line segment of length l is inclined to a plane, its projected length p satisfies:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['p ≤ l', true],
                    ['p > l', false],
                    ['p ≥ l', false],
                    ['p = 2l', false],
                ],
                'solution' => "Step 1: An orthogonal projection can never be longer than the segment itself, so p ≤ l.\nAnswer: p ≤ l",
            ],
            [
                'name' => '[Board S3] Q12. Which of the following can have a circular profile from one viewpoint and a triangular profile from another viewpoint?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Cone', true],
                    ['Cube', false],
                    ['Rectangular brick', false],
                    ['Pentagonal prism', false],
                ],
                'solution' => "Step 1: A cone appears circular from the top/bottom view and triangular from the front/side view.\nAnswer: Cone",
            ],
            [
                'name' => '[Board S3] Q13. In the Koch Snowflake, how many sides are there at Step 1 starting from an equilateral triangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['4', false],
                    ['9', false],
                    ['16', false],
                ],
                'solution' => "Step 1: Each of the 3 sides is replaced by 4 segments, giving 3 × 4 = 12 sides.\nAnswer: 12",
            ],
            [
                'name' => '[Board S3] Q14. In the Koch Snowflake, how many sides are there at Step 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['48', true],
                    ['16', false],
                    ['24', false],
                    ['36', false],
                ],
                'solution' => "Step 1: At Step 2, 12 × 4 = 48 sides (or 3 × 4² = 48).\nAnswer: 48",
            ],
            [
                'name' => '[Board S3] Q15. The word isometric comes from which language?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Greek', true],
                    ['Latin', false],
                    ['Sanskrit', false],
                    ['Arabic', false],
                ],
                'solution' => "Step 1: Isometric comes from Greek roots ‘isos’ (equal) and ‘metron’ (measure).\nAnswer: Greek",
            ],
            [
                'name' => '[Board S3] Q16. On an isometric grid, a line segment drawn along / represents movement along the:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Depth axis', true],
                    ['Height axis', false],
                    ['Length axis', false],
                    ['Vertical axis', false],
                ],
                'solution' => "Step 1: On an isometric grid, the vertical line is the height axis, while the two slanted directions (/ and \\) represent the depth and length axes.\nAnswer: Depth axis",
            ],
            [
                'name' => '[Board S3] Q17. On an isometric grid, a line segment drawn along \\ represents movement along the:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Length axis', true],
                    ['Depth axis', false],
                    ['Height axis', false],
                    ['Horizontal cross-axis', false],
                ],
                'solution' => "Step 1: On an isometric grid, the \\ direction represents movement along the length axis (while / represents depth and | represents height).\nAnswer: Length axis",
            ],
            [
                'name' => '[Board S3] Q18. Which engineer/inventor is quoted in Section 4.2 for building and operating designs first in his imagination?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Nikola Tesla', true],
                    ['M. C. Escher', false],
                    ['Sierpinski', false],
                    ['Von Koch', false],
                ],
                'solution' => "Step 1: Nikola Tesla (Nikolas Tesla) is quoted in Section 4.2 for mentally constructing and running his inventions in his imagination before building them.\nAnswer: Nikola Tesla",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): A prism with an n-sided polygon as its congruent opposite face has 3n edges.\nReason (R): Each of the two n-sided bases has n edges, and n lateral edges connect corresponding vertices.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Total edges = n (top base) + n (bottom base) + n (lateral edges) = 3n.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): Every path on a cuboid corresponds to a path of equal length on a suitable net.\nReason (R): Unfolding along edges preserves surface distances within each face and across shared edges.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why unfolding without stretching preserves path lengths across faces.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. What is a fractal in geometry?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A geometric shape that repeats the same or similar pattern over and over again at smaller and smaller scales (self-similarity)', true],
                    ['Any 3D solid bounded only by flat polygonal faces', false],
                    ['A 2D unfolding of a 3D solid', false],
                    ['A shadow cast by a distant light source', false],
                ],
                'solution' => "Step 1: A fractal is a geometric figure that exhibits self-similar patterns repeating at progressively smaller scales.\nAnswer: A geometric shape that repeats the same or similar pattern over and over again at smaller and smaller scales (self-similarity)",
            ],
            [
                'name' => '[Board S3] Q22. State the formula for the number of holes Hₙ₊₁ in terms of Hₙ and Rₙ for the Sierpinski Carpet.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Hₙ₊₁ = Hₙ + Rₙ', true],
                    ['Hₙ₊₁ = 8Hₙ', false],
                    ['Hₙ₊₁ = Hₙ + 1', false],
                    ['Hₙ₊₁ = 9Rₙ', false],
                ],
                'solution' => "Step 1: Each of the Rₙ remaining squares at Step n produces 1 new hole at Step n + 1 while all Hₙ previous holes remain, so Hₙ₊₁ = Hₙ + Rₙ.\nAnswer: Hₙ₊₁ = Hₙ + Rₙ",
            ],
            [
                'name' => '[Board S3] Q23. Give one solid that can have a trapezium-shaped profile from one viewpoint and a circular profile from another.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A frustum of a cone (e.g., a bucket or tapered cup)', true],
                    ['A cube', false],
                    ['A sphere', false],
                    ['A triangular prism', false],
                ],
                'solution' => "Step 1: A frustum of a cone (such as a bucket) looks circular from the top/bottom view and trapezium-shaped from the front/side view.\nAnswer: A frustum of a cone (e.g., a bucket or tapered cup)",
            ],
            [
                'name' => '[Board S3] Q24. Why can two different cuboids give the same hole/projection when passed perpendicularly through a plane?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because an orthogonal projection ignores depth perpendicular to the plane, so cuboids with identical cross-sectional faces but different depths produce the same projection', true],
                    ['Because all cuboids have the same volume', false],
                    ['Because projections always double the size of a cuboid', false],
                    ['Because cuboids have curved faces', false],
                ],
                'solution' => "Step 1: Two cuboids with the same length and width (e.g., 4 × 6 × 2 and 4 × 6 × 10) have the exact same 4 × 6 cross-section, so passing perpendicularly through a plane gives the same 4 × 6 projection.\nAnswer: Because an orthogonal projection ignores depth perpendicular to the plane, so cuboids with identical cross-sectional faces but different depths produce the same projection",
            ],
            [
                'name' => '[Board S3] Q25. Which two views in the chapter’s matching table have identical silhouettes for a funnel?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Front view and Side view', true],
                    ['Top view and Front view', false],
                    ['Top view and Side view', false],
                    ['All three views are identical', false],
                ],
                'solution' => "Step 1: A funnel is symmetric around its vertical axis, so its Front view and Side view have identical silhouettes (while the Top view is circular).\nAnswer: Front view and Side view",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. A prism has 15 edges. How many sides does each of its congruent polygonal faces have? Also find its number of faces and vertices.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5 sides (pentagon); 7 faces and 10 vertices', true],
                    ['5 sides; 6 faces and 6 vertices', false],
                    ['3 sides; 5 faces and 6 vertices', false],
                    ['6 sides; 8 faces and 12 vertices', false],
                ],
                'solution' => "Step 1: For a prism, Edges = 3n = 15 ⇒ n = 5 sides (pentagonal prism).\nStep 2: Faces = n + 2 = 7; Vertices = 2n = 10.\nAnswer: 5 sides (pentagon); 7 faces and 10 vertices",
            ],
            [
                'name' => '[Board S3] Q27. A pyramid has 16 edges. How many sides does its base have? Also find its number of faces and vertices.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['8 sides (octagon); 9 faces and 9 vertices', true],
                    ['8 sides; 10 faces and 16 vertices', false],
                    ['4 sides; 5 faces and 5 vertices', false],
                    ['6 sides; 7 faces and 7 vertices', false],
                ],
                'solution' => "Step 1: For a pyramid, Edges = 2n = 16 ⇒ n = 8 sides (octagonal pyramid).\nStep 2: Faces = n + 1 = 9; Vertices = n + 1 = 9.\nAnswer: 8 sides (octagon); 9 faces and 9 vertices",
            ],
            [
                'name' => '[Board S3] Q28. Explain the difference between a prism and a pyramid.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A prism has two congruent parallel polygonal bases joined by parallelogram lateral faces, whereas a pyramid has one polygonal base and triangular lateral faces meeting at a single apex', true],
                    ['A prism has triangular lateral faces, whereas a pyramid has rectangular lateral faces', false],
                    ['A prism has 1 base and a pyramid has 2 bases', false],
                    ['A prism has curved faces while a pyramid has flat faces', false],
                ],
                'solution' => "Step 1: A prism has two congruent opposite polygonal bases and parallelogram side faces (F = n+2, E = 3n, V = 2n).\nStep 2: A pyramid has one polygonal base and triangular side faces meeting at an apex (F = n+1, E = 2n, V = n+1).\nAnswer: A prism has two congruent parallel polygonal bases joined by parallelogram lateral faces, whereas a pyramid has one polygonal base and triangular lateral faces meeting at a single apex",
            ],
            [
                'name' => '[Board S3] Q29. Suppose you cut off the four corners of a square along lines connecting midpoints of adjacent edges. What shape remains, and how can the four cut corners form a square?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A tilted smaller square remains (with half the original area); joining the 4 congruent right-angled isosceles corner triangles at their right angles forms an identical square', true],
                    ['A regular octagon remains; the 4 corners form a triangle', false],
                    ['A rectangle remains; the 4 corners form a circle', false],
                    ['A pentagon remains; the 4 corners cannot form a square', false],
                ],
                'solution' => "Step 1: Connecting the midpoints of adjacent sides of a square leaves a tilted inner square whose area is half of the original square.\nStep 2: The 4 cut-off pieces are congruent isosceles right triangles; placing their right-angled vertices together at a common centre forms a square of the exact same size.\nAnswer: A tilted smaller square remains (with half the original area); joining the 4 congruent right-angled isosceles corner triangles at their right angles forms an identical square",
            ],
            [
                'name' => '[Board S3] Q30. Explain why a straight segment drawn between two points on a net might go outside the net or fail to give the shortest surface path.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A straight line on a net may cross empty space outside the net’s boundary (not on the solid’s surface), and a different unfolding may place the two points closer together', true],
                    ['Because straight lines on a net always have length zero', false],
                    ['Because a cuboid has only one possible net', false],
                    ['Because unfolding changes the area of every face', false],
                ],
                'solution' => "Step 1: If the straight segment leaves the net’s boundary, it does not lie on the solid’s surface.\nStep 2: Even if it stays inside one net, another unfolding across different edges can yield a shorter straight-line distance.\nAnswer: A straight line on a net may cross empty space outside the net’s boundary (not on the solid’s surface), and a different unfolding may place the two points closer together",
            ],
            [
                'name' => '[Board S3] Q31. How does a net help solve shortest-path problems on the surface of a cuboid?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Unfolding the faces flat preserves distances and turns a bent 3D surface path into a straight 2D line segment, whose length can be found using the Baudhāyana-Pythagoras Theorem', true],
                    ['A net converts the 3D surface into a circle so circumference can be measured', false],
                    ['A net eliminates the need to measure side lengths', false],
                    ['A net makes every surface path pass through the centre of the cuboid', false],
                ],
                'solution' => "Step 1: Unfolding the cuboid onto a flat 2D plane keeps all surface distances unchanged.\nStep 2: The shortest path between two points on the net is a straight line, which forms the hypotenuse of a right triangle and can be computed using a² + b² = c².\nAnswer: Unfolding the faces flat preserves distances and turns a bent 3D surface path into a straight 2D line segment, whose length can be found using the Baudhāyana-Pythagoras Theorem",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. For the Sierpinski Carpet, compute Rₙ and Hₙ for n = 0, 1, 2, 3, 4, and explain the pattern observed in Hₙ.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['R: 1, 8, 64, 512, 4096; H: 0, 1, 9, 73, 585; Hₙ is the sum of powers of 8: 1 + 8 + 8² + ... + 8ⁿ⁻¹ = (8ⁿ − 1)/7', true],
                    ['R: 1, 8, 64, 512, 4096; H: 0, 1, 8, 64, 512; Hₙ = 8ⁿ⁻¹', false],
                    ['R: 1, 9, 81, 729, 6561; H: 0, 1, 10, 91, 820; Hₙ = (9ⁿ − 1)/8', false],
                    ['R: 1, 4, 16, 64, 256; H: 0, 1, 5, 21, 85; Hₙ = (4ⁿ − 1)/3', false],
                ],
                'solution' => "Step 1: R₀ = 1, R₁ = 8, R₂ = 64, R₃ = 512, R₄ = 4096 (Rₙ = 8ⁿ).\nStep 2: H₀ = 0, H₁ = 1, H₂ = 1 + 8 = 9, H₃ = 9 + 64 = 73, H₄ = 73 + 512 = 585.\nStep 3: Pattern: Hₙ = 1 + 8 + 8² + ... + 8ⁿ⁻¹ = (8ⁿ − 1)/7.\nAnswer: R: 1, 8, 64, 512, 4096; H: 0, 1, 9, 73, 585; Hₙ is the sum of powers of 8: 1 + 8 + 8² + ... + 8ⁿ⁻¹ = (8ⁿ − 1)/7",
            ],
            [
                'name' => '[Board S3] Q33. Explain what projections are in 3D geometry, define the vertical, horizontal, and side planes, and state which view each plane produces.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Projection drops perpendiculars from every point of a 3D object onto a 2D plane: Vertical plane (in front) → Front view; Horizontal plane (below) → Top view; Side plane (to the side) → Side view', true],
                    ['Vertical plane → Top view; Horizontal plane → Front view; Side plane → Back view', false],
                    ['Projection is tracing an object’s net; all three planes produce identical views', false],
                    ['Vertical plane → Side view; Horizontal plane → Bottom view only; Side plane → Top view', false],
                ],
                'solution' => "Step 1: An orthogonal projection of a 3D object onto a plane is formed by dropping perpendiculars from each point of the object onto the plane.\nStep 2: Vertical plane (in front of the object) produces the Front view; Horizontal plane (below the object) produces the Top view; Side plane (perpendicular to both) produces the Side view.\nAnswer: Projection drops perpendiculars from every point of a 3D object onto a 2D plane: Vertical plane (in front) → Front view; Horizontal plane (below) → Top view; Side plane (to the side) → Side view",
            ],
            [
                'name' => '[Board S3] Q34. A cuboid has dimensions 12 cm along one direction and points placed on faces as in the chapter’s net problems (such as a 24 cm by 32 cm right triangle on a net). Show how to find the straight-line length on that net and explain why multiple unfoldings must be checked.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Use Baudhāyana-Pythagoras Theorem: d = √(24² + 32²) = √1600 = 40 cm; multiple unfoldings must be checked because unfolding across different edges changes the relative 2D positions and straight-line distances', true],
                    ['d = 24 + 32 = 56 cm; only one unfolding needs to be checked', false],
                    ['d = √(32² − 24²) = √448 cm; all unfoldings give the same distance', false],
                    ['d = 12 + 24 + 32 = 68 cm; multiple unfoldings are checked only for spheres', false],
                ],
                'solution' => "Step 1: On the flat net, the two legs (24 cm and 32 cm) and the straight line d form a right triangle.\nStep 2: d² = 24² + 32² = 576 + 1024 = 1600 ⇒ d = 40 cm.\nStep 3: Different unfoldings across different edges of the cuboid place the two points in different relative positions, so the shortest surface path is the minimum among all valid unfoldings.\nAnswer: Use Baudhāyana-Pythagoras Theorem: d = √(24² + 32²) = √1600 = 40 cm; multiple unfoldings must be checked because unfolding across different edges changes the relative 2D positions and straight-line distances",
            ],
            [
                'name' => '[Board S3] Q35. Describe how to draw a row of four unit cubes on isometric paper oriented along (a) depth, (b) length, and (c) height.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Depth: extend 4 units along the / axis (1 unit height, 1 unit length); (b) Length: extend 4 units along the \\ axis (1 unit height, 1 unit depth); (c) Height: stack 4 units vertically along the | axis (1 unit length, 1 unit depth)', true],
                    ['All three orientations produce the exact same drawing on isometric paper', false],
                    ['Draw 4 squares side by side horizontally for all three cases', false],
                    ['(a) Depth uses vertical lines; (b) Length uses horizontal lines; (c) Height uses 45° lines', false],
                ],
                'solution' => "Step 1: (a) Along depth: draw a 1 × 1 × 4 prism extending 4 units along the / (depth) axis.\nStep 2: (b) Along length: draw a 4 × 1 × 1 prism extending 4 units along the \\ (length) axis.\nStep 3: (c) Along height: draw a 1 × 1 × 4 tower extending 4 units vertically along the | (height) axis, marking unit cube divisions along the visible edges.\nAnswer: (a) Depth: extend 4 units along the / axis (1 unit height, 1 unit length); (b) Length: extend 4 units along the \\ axis (1 unit height, 1 unit depth); (c) Height: stack 4 units vertically along the | axis (1 unit length, 1 unit depth)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Tetrahedral Fractal:\nA student builds a Sierpinski Gasket sequence starting with a single equilateral triangle of area 1 sq. unit.\n(i) How many triangles remain at Step 0 and Step 1?\n(ii) How many holes are created by Step 2?\n(iii) What is the remaining area after Step 3?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Step 0: 1, Step 1: 3; (ii) 4 holes; (iii) 27/64 sq. units', true],
                    ['(i) Step 0: 1, Step 1: 4; (ii) 3 holes; (iii) 1/64 sq. units', false],
                    ['(i) Step 0: 1, Step 1: 3; (ii) 3 holes; (iii) 9/16 sq. units', false],
                    ['(i) Step 0: 3, Step 1: 9; (ii) 9 holes; (iii) 27/64 sq. units', false],
                ],
                'solution' => "Step 1: Remaining triangles: Step 0 = 1, Step 1 = 3.\nStep 2: Holes: Step 1 = 1, Step 2 = 1 + 3 = 4 holes.\nStep 3: Remaining area after Step 3 = (3/4)³ = 27/64 sq. units.\nAnswer: (i) Step 0: 1, Step 1: 3; (ii) 4 holes; (iii) 27/64 sq. units",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Packaging Net:\nA packaging designer cuts a cardboard box net with side lengths 4 cm and 8 cm on its rectangular faces.\n(i) What is the flat unfolded layout of a solid called?\n(ii) Why might cardboard use tape while chart paper uses extra flaps?\n(iii) Why are extra flaps not part of the mathematical net?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) A net; (ii) Cardboard edges can be taped externally, whereas chart paper models need flaps for gluing; (iii) Flaps are assembly tabs, not part of the solid’s actual surface faces', true],
                    ['(i) A projection; (ii) Cardboard cannot be folded; (iii) Flaps are counted as extra faces', false],
                    ['(i) A fractal; (ii) Tape makes the box smaller; (iii) Flaps are always triangular', false],
                    ['(i) A net; (ii) Chart paper cannot be glued; (iii) Flaps double the volume', false],
                ],
                'solution' => "Step 1: The flat unfolded layout is called a net.\nStep 2: Thick cardboard edges are easily joined with external tape, while thin chart paper models use overlapping flaps for glue.\nStep 3: Mathematically, a net consists strictly of the solid’s faces with no overlapping material.\nAnswer: (i) A net; (ii) Cardboard edges can be taped externally, whereas chart paper models need flaps for gluing; (iii) Flaps are assembly tabs, not part of the solid’s actual surface faces",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Isometric Grid Drawing:\nAn architect draws a step/block model on an isometric grid where vertical lines show height.\n(i) Which direction on the grid represents height?\n(ii) Which directions on the grid represent length and depth?\n(iii) Why do parallel edges on the solid stay parallel on the isometric grid?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Vertical direction (|); (ii) The two 30° slanted directions (\\ and /); (iii) Isometric projection is a parallel projection, which preserves parallelism', true],
                    ['(i) Horizontal direction; (ii) Vertical direction; (iii) Parallel edges converge to a vanishing point', false],
                    ['(i) Vertical direction (|); (ii) Curved arcs; (iii) Isometric drawings stretch parallel lines', false],
                    ['(i) 45° diagonal; (ii) Vertical direction; (iii) Only perpendicular edges stay parallel', false],
                ],
                'solution' => "Step 1: Height is represented vertically (|), while length and depth are represented along the two 30° slanted grid directions (\\ and /).\nStep 2: Because isometric projection projects along parallel rays, parallel edges in 3D always remain parallel in the 2D drawing.\nAnswer: (i) Vertical direction (|); (ii) The two 30° slanted directions (\\ and /); (iii) Isometric projection is a parallel projection, which preserves parallelism",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Exploring Some Geometric Themes, Board Set-3',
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
