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

class Class5MathsChapter7ShapesAndPatternsBoardSet2Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);
        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 7: Shapes and Patterns', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 mark each)
            [
                'name' => '[Board S2] Q1. In the paper mat activity (page 92), how wide is each of the 8 paper strips?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 cm', false],
                    ['3 cm', true],
                    ['5 cm', false],
                    ['10 cm', false],
                ],
                'solution' => "Step 1: Page 92 specifies 8 paper strips of 3 cm width.\nAnswer: 3 cm",
            ],
            [
                'name' => '[Board S2] Q2. Which of these is a regular 5-sided polygon?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', false],
                    ['Regular pentagon', true],
                    ['Regular hexagon', false],
                    ['Regular octagon', false],
                ],
                'solution' => "Step 1: A 5-sided figure with equal sides is a regular pentagon.\nAnswer: Regular pentagon",
            ],
            [
                'name' => '[Board S2] Q3. Triangles with all three sides equal are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Isosceles triangles', false],
                    ['Scalene triangles', false],
                    ['Equilateral triangles', true],
                    ['Kites', false],
                ],
                'solution' => "Step 1: All three sides equal = equilateral triangle.\nAnswer: Equilateral triangles",
            ],
            [
                'name' => '[Board S2] Q4. Which of these regular shapes DOES tessellate?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Regular pentagon', false],
                    ['Regular hexagon', true],
                    ['Regular octagon', false],
                    ['Circle', false],
                ],
                'solution' => "Step 1: 3 regular hexagons fit around a point with no gaps or overlaps.\nAnswer: Regular hexagon",
            ],
            [
                'name' => '[Board S2] Q5. What two shapes are combined in the tiling pattern on page 96 (top grid)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Octagons and squares', true],
                    ['Pentagons and hexagons', false],
                    ['Circles and triangles', false],
                    ['Kites and triangles', false],
                ],
                'solution' => "Step 1: Page 96 top grid shows green octagons with small blue squares between them.\nAnswer: Octagons and squares",
            ],
            [
                'name' => '[Board S2] Q6. A rhombus is a quadrilateral with:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Only two equal sides', false],
                    ['All four sides equal', true],
                    ['No equal sides', false],
                    ['Five equal sides', false],
                ],
                'solution' => "Step 1: Page 96 states: 'A rhombus is a shape with all equal sides.'\nAnswer: All four sides equal",
            ],
            [
                'name' => '[Board S2] Q7. How many equal angles does an isosceles triangle have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', false],
                    ['2', true],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Page 97 states: 'Each isosceles triangle has 2 equal angles.'\nAnswer: 2",
            ],
            [
                'name' => '[Board S2] Q8. What shape is formed when an equilateral triangle is cut in half along its symmetry line (page 97)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An equilateral triangle', false],
                    ['An isosceles triangle', false],
                    ['A scalene triangle', true],
                    ['A square', false],
                ],
                'solution' => "Step 1: The two halves have no equal sides, so they are scalene triangles.\nAnswer: A scalene triangle",
            ],
            [
                'name' => '[Board S2] Q9. In parallelogram A (page 98), which angles are equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Opposite angles are equal', true],
                    ['Adjacent angles are always equal', false],
                    ['No angles are equal', false],
                    ['All angles are 90°', false],
                ],
                'solution' => "Step 1: In a parallelogram, opposite angles are equal.\nAnswer: Opposite angles are equal",
            ],
            [
                'name' => '[Board S2] Q10. Which shape matches: "All my sides make right angles with each other and are equal"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rectangle', false],
                    ['Rhombus', false],
                    ['Square', true],
                    ['Parallelogram', false],
                ],
                'solution' => "Step 1: Equal sides + right angles = Square.\nAnswer: Square",
            ],
            [
                'name' => '[Board S2] Q11. On page 101 (Circle Designs), how many numbered points are marked around the circle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', false],
                    ['18', false],
                    ['24', true],
                    ['36', false],
                ],
                'solution' => "Step 1: The circle is marked with points 1 to 24.\nAnswer: 24",
            ],
            [
                'name' => '[Board S2] Q12. In Nisha’s 3×3×3 painted cube (27 small cubes), how many small cubes have TWO faces painted red?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', false],
                    ['8', false],
                    ['12', true],
                    ['1', false],
                ],
                'solution' => "Step 1: The 12 edge-middle cubes have 2 faces painted.\nAnswer: 12",
            ],
            [
                'name' => '[Board S2] Q13. In Nisha’s 3×3×3 painted cube (27 small cubes), how many small cubes have ONE face painted red?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['8', false],
                    ['12', false],
                    ['1', false],
                ],
                'solution' => "Step 1: The 6 face-centre cubes have 1 face painted.\nAnswer: 6",
            ],
            [
                'name' => '[Board S2] Q14. In Cube Connections Q2(c) (page 102), a 5×5×5 cube (125 small cubes) has 3×3 tunnels removed through all 3 axes. How many small cubes were removed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['27', false],
                    ['54', false],
                    ['81', true],
                    ['44', false],
                ],
                'solution' => "Step 1: 3×3×3 core (27) + 6 face-layers of 9 (54) = 81 removed (leaving 44).\nAnswer: 81",
            ],
            [
                'name' => '[Board S2] Q15. How many faces does an icosahedron have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', false],
                    ['20', true],
                    ['24', false],
                    ['30', false],
                ],
                'solution' => "Step 1: An icosahedron has 20 triangular faces.\nAnswer: 20",
            ],
            [
                'name' => '[Board S2] Q16. How many faces does a dodecahedron have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', false],
                    ['10', false],
                    ['12', true],
                    ['20', false],
                ],
                'solution' => "Step 1: A dodecahedron has 12 pentagonal faces.\nAnswer: 12",
            ],
            [
                'name' => '[Board S2] Q17. In Tanu’s 7-shape line puzzle (page 102), which shape is at the far right end?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Circle', false],
                    ['Rectangle', false],
                    ['Hexagon', true],
                    ['Square', false],
                ],
                'solution' => "Step 1: Order is Circle, Square, Rectangle, Triangle, Square, Triangle, Hexagon.\nAnswer: Hexagon",
            ],
            [
                'name' => '[Board S2] Q18. A regular octagon has how many equal sides?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', false],
                    ['6', false],
                    ['7', false],
                    ['8', true],
                ],
                'solution' => "Step 1: Page 95 states: 'A regular octagon means a shape with eight equal sides.'\nAnswer: 8",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): Equilateral triangles tessellate.\nReason (R): Six equilateral triangles fit together around a point with no gaps and no overlaps.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Fitting without gaps or overlaps around a point means they tessellate.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): Joining the endpoints of any two diameters of a circle always forms a rectangle.\nReason (R): Both diameters have equal length and bisect each other at the centre of the circle.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Equal diagonals bisecting each other always form a rectangle.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Write the weaving pattern for Row 1 and Row 2 of the mat on page 93 Q2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Row 1: 2 over, 1 under (repeat); Row 2: 2 under, 1 over (repeat)', true],
                    ['Row 1: 1 over, 1 under; Row 2: 1 under, 1 over', false],
                    ['Row 1: 3 over, 3 under; Row 2: 3 under, 3 over', false],
                    ['Both rows: 2 over, 2 under', false],
                ],
                'solution' => "Step 1: From page 93 Q2: Row 1 is 2 over, 1 under; Row 2 is 2 under, 1 over.\nAnswer: Row 1: 2 over, 1 under (repeat); Row 2: 2 under, 1 over (repeat)",
            ],
            [
                'name' => '[Board S2] Q22. Do regular pentagons and regular octagons tessellate on their own?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No, neither regular pentagons nor regular octagons tessellate on their own', true],
                    ['Yes, both tessellate on their own', false],
                    ['Only regular pentagons tessellate', false],
                    ['Only regular octagons tessellate', false],
                ],
                'solution' => "Step 1: Both leave gaps when placed around a point.\nAnswer: No, neither regular pentagons nor regular octagons tessellate on their own",
            ],
            [
                'name' => '[Board S2] Q23. Define an equilateral triangle and a scalene triangle.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Equilateral: all 3 sides equal; Scalene: no equal sides', true],
                    ['Equilateral: 2 sides equal; Scalene: all 3 sides equal', false],
                    ['Equilateral: no equal sides; Scalene: 2 sides equal', false],
                    ['Both have 4 equal sides', false],
                ],
                'solution' => "Step 1: 3 equal sides = equilateral; 0 equal sides = scalene.\nAnswer: Equilateral: all 3 sides equal; Scalene: no equal sides",
            ],
            [
                'name' => '[Board S2] Q24. Name two quadrilaterals that fit: "My opposite angles are equal and my sides make right angles" (page 100).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Square and Rectangle', true],
                    ['Rhombus and Kite', false],
                    ['Parallelogram and Kite', false],
                    ['Triangle and Pentagon', false],
                ],
                'solution' => "Step 1: Both Square and Rectangle have right angles and equal opposite angles.\nAnswer: Square and Rectangle",
            ],
            [
                'name' => '[Board S2] Q25. How many faces and edges does a dodecahedron have?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['12 faces and 30 edges', true],
                    ['20 faces and 30 edges', false],
                    ['12 faces and 20 edges', false],
                    ['10 faces and 24 edges', false],
                ],
                'solution' => "Step 1: Dodecahedron has 12 pentagonal faces and 30 edges.\nAnswer: 12 faces and 30 edges",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Explain why 4 squares fit around a point without gaps or overlaps, whereas 5 squares cannot.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 square corners fill the complete space around a point (4 right angles), so a 5th square would overlap', true],
                    ['5 squares leave a big gap', false],
                    ['Squares have 3 sides so only 3 fit', false],
                    ['5 squares can fit without overlap if they are small', false],
                ],
                'solution' => "Step 1: 4 right angles fill a full turn around a point.\nAnswer: 4 square corners fill the complete space around a point (4 right angles), so a 5th square would overlap",
            ],
            [
                'name' => '[Board S2] Q27. In the tiling pattern on page 96 (top grid), what two shapes come together at the marked points, and does the same set of shapes meet at those points?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2 regular octagons and 1 square meet at each marked point; yes, the same set meets at each point', true],
                    ['3 regular pentagons meet at each point', false],
                    ['1 hexagon and 2 triangles meet at each point', false],
                    ['Different shapes meet at every point', false],
                ],
                'solution' => "Step 1: Look at page 96 top grid: 2 octagons and 1 small square meet at each red dot.\nAnswer: 2 regular octagons and 1 square meet at each marked point; yes, the same set meets at each point",
            ],
            [
                'name' => '[Board S2] Q28. Using the 4 triangles of a rhombus (page 99 Q8), which of [Square, Rectangle, Triangle, Pentagon, Hexagon, Octagon] can be formed?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Rectangle (and Triangle/Parallelogram/Pentagon/Hexagon depending on arrangement, whereas a Square is not possible unless angles are 45°)', true],
                    ['Only an octagon can be made', false],
                    ['No shapes can be made with 4 pieces', false],
                    ['Only a circle can be made', false],
                ],
                'solution' => "Step 1: 4 right-angled triangles of a non-square rhombus form rectangles, triangles, pentagons, and hexagons.\nAnswer: Rectangle (and Triangle/Parallelogram/Pentagon/Hexagon depending on arrangement, whereas a Square is not possible unless angles are 45°)",
            ],
            [
                'name' => '[Board S2] Q29. Explain the Circle Designs thread pattern on page 101: points 1 to 24 are joined as 1→11→2→12→3→13... What is the rule?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Alternate +10 and −9 around the 24-point circle until returning to 1', true],
                    ['Always add 1 to the point number', false],
                    ['Join only even numbers', false],
                    ['Always add 12 to get diameters', false],
                ],
                'solution' => "Step 1: 1+10=11, 11−9=2, 2+10=12, 12−9=3...\nAnswer: Alternate +10 and −9 around the 24-point circle until returning to 1",
            ],
            [
                'name' => '[Board S2] Q30. In Cube Connections Q2(b) (page 102), a 4×4×4 solid cube (64 small cubes) has 2×2 tunnels removed along all three axes. How many small cubes were removed, and how many remain?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['32 cubes removed; 32 cubes remain', true],
                    ['24 cubes removed; 40 cubes remain', false],
                    ['16 cubes removed; 48 cubes remain', false],
                    ['36 cubes removed; 28 cubes remain', false],
                ],
                'solution' => "Step 1: 2×2×2 core (8) + 6 face-squares of 4 (24) = 32 removed; 64 − 32 = 32 remain.\nAnswer: 32 cubes removed; 32 cubes remain",
            ],
            [
                'name' => '[Board S2] Q31. Name two other 3-D solid shapes (besides icosahedron and dodecahedron) whose faces all look the same and have the same number of faces meeting at each vertex.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Cube and regular tetrahedron (or octahedron)', true],
                    ['Cuboid and cylinder', false],
                    ['Cone and sphere', false],
                    ['Triangular prism and square pyramid', false],
                ],
                'solution' => "Step 1: Cube (6 squares, 3 per vertex), Tetrahedron (4 triangles, 3 per vertex), Octahedron (8 triangles, 4 per vertex).\nAnswer: Cube and regular tetrahedron (or octahedron)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Describe the 3 types of triangles based on sides (equilateral, isosceles, scalene) and state how their angles behave (page 97).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Equilateral: 3 equal sides & 3 equal angles; Isosceles: 2 equal sides & 2 equal angles; Scalene: 0 equal sides & 0 equal angles', true],
                    ['Equilateral: 2 equal sides; Isosceles: 3 equal sides; Scalene: 2 equal angles', false],
                    ['All three types have 3 equal angles', false],
                    ['Scalene has 2 equal sides and 1 right angle always', false],
                ],
                'solution' => "Step 1: Equal sides correspond to equal opposite angles.\nAnswer: Equilateral: 3 equal sides & 3 equal angles; Isosceles: 2 equal sides & 2 equal angles; Scalene: 0 equal sides & 0 equal angles",
            ],
            [
                'name' => '[Board S2] Q33. Solve all 3 cube frame problems on page 102 Q2: find the number of small cubes removed from (a) 3×3×3 with 1×1 tunnels; (b) 4×4×4 with 2×2 tunnels; and (c) 5×5×5 with 3×3 tunnels.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 7 removed (20 left); (b) 32 removed (32 left); (c) 81 removed (44 left)', true],
                    ['(a) 6 removed; (b) 24 removed; (c) 54 removed', false],
                    ['(a) 7 removed; (b) 28 removed; (c) 75 removed', false],
                    ['(a) 9 removed; (b) 32 removed; (c) 81 removed', false],
                ],
                'solution' => "Step 1: (a) 6+1=7; (b) 24+8=32; (c) 54+27=81.\nAnswer: (a) 7 removed (20 left); (b) 32 removed (32 left); (c) 81 removed (44 left)",
            ],
            [
                'name' => '[Board S2] Q34. Explain the rules for weaving a 4-row repeating mat on page 93 Q3 (Row 1 to Row 4).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Row 1: 2 over, 1 under (repeat); Row 2: 1 under (once), then 3 over, 3 under (repeat); Row 3: 2 under, 1 over (repeat); Row 4: 1 over (once), then 3 under, 3 over (repeat)', true],
                    ['All 4 rows: 1 over, 1 under (repeat)', false],
                    ['Row 1: 3 over, 3 under; Row 2: 2 over, 1 under', false],
                    ['Row 1 and Row 2 are identical', false],
                ],
                'solution' => "Step 1: Page 93 Q3 specifies the 4-row repeating sequence.\nAnswer: Row 1: 2 over, 1 under (repeat); Row 2: 1 under (once), then 3 over, 3 under (repeat); Row 3: 2 under, 1 over (repeat); Row 4: 1 over (once), then 3 under, 3 over (repeat)",
            ],
            [
                'name' => '[Board S2] Q35. Explain how to check whether any two shapes in "Which Shape Am I?" (page 100) share properties, using statements (3), (4), (6), and (7).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(3) Parallelogram & Rhombus; (4) Parallelogram & Rhombus; (6) Square & Rhombus (all sides equal, opposite angles equal); (7) Square & Rectangle', true],
                    ['Each statement matches only 1 unique shape', false],
                    ['(3) Square only; (4) Rectangle only; (6) Kite only; (7) Rhombus only', false],
                    ['All 7 statements describe a circle', false],
                ],
                'solution' => "Step 1: Many statements describe more than one shape (e.g., Square is a special Rectangle and special Rhombus).\nAnswer: (3) Parallelogram & Rhombus; (4) Parallelogram & Rhombus; (6) Square & Rhombus (all sides equal, opposite angles equal); (7) Square & Rectangle",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Nisha’s Painted Cube (Page 102 Q3):\nNisha glues 27 small cubes into a 3×3×3 cube and paints all 6 outer faces red.\n(i) How many small cubes have 3 faces painted vs 0 faces painted?\n(ii) How many small cubes have 2 faces painted vs 1 face painted?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 8 cubes (3 faces) and 1 cube (0 faces); (ii) 12 cubes (2 faces) and 6 cubes (1 face)', true],
                    ['(i) 6 cubes and 1 cube; (ii) 8 cubes and 12 cubes', false],
                    ['(i) 8 cubes and 0 cubes; (ii) 12 cubes and 7 cubes', false],
                    ['(i) 12 cubes and 1 cube; (ii) 8 cubes and 6 cubes', false],
                ],
                'solution' => "Step 1: Corners=8, Core=1, Edges=12, Face-centres=6.\nAnswer: (i) 8 cubes (3 faces) and 1 cube (0 faces); (ii) 12 cubes (2 faces) and 6 cubes (1 face)",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Tessellation Lab (Pages 94–96):\nStudents test cutouts of equilateral triangles, squares, regular pentagons, regular hexagons, and regular octagons.\n(i) Which three regular shapes tessellate on their own?\n(ii) Which regular polygon tessellates when paired with small squares on page 96?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Equilateral triangles, squares, regular hexagons; (ii) Regular octagons', true],
                    ['(i) Pentagons, octagons, circles; (ii) Triangles', false],
                    ['(i) Equilateral triangles, pentagons, hexagons; (ii) Octagons', false],
                    ['(i) Squares, octagons, pentagons; (ii) Hexagons', false],
                ],
                'solution' => "Step 1: Triangles (6), squares (4), hexagons (3) tessellate alone.\nStep 2: Octagons + squares tessellate together.\nAnswer: (i) Equilateral triangles, squares, regular hexagons; (ii) Regular octagons",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Tanu’s Shape Line (Page 102):\nTanu arranges 2 squares, 2 triangles, 1 circle, 1 hexagon, and 1 rectangle in a line.\n(i) Which shape is immediately to the left of the first square?\n(ii) Which two shapes are next to the second square?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Circle; (ii) The two triangles', true],
                    ['(i) Hexagon; (ii) Circle and Rectangle', false],
                    ['(i) Rectangle; (ii) Hexagon and Circle', false],
                    ['(i) Triangle; (ii) Rectangle and Hexagon', false],
                ],
                'solution' => "Step 1: Circle, Square, Rectangle, Triangle, Square, Triangle, Hexagon.\nAnswer: (i) Circle; (ii) The two triangles",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Shapes and Patterns, Board Set-2',
            $questions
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
