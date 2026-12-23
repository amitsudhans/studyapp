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

class Class5MathsChapter7ShapesAndPatternsBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. In the paper mat activity (page 92), how many paper strips of 2 colours are cut?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', false],
                    ['6', false],
                    ['8', true],
                    ['12', false],
                ],
                'solution' => "Step 1: Page 92 specifies 8 paper strips in 2 colours.\nAnswer: 8",
            ],
            [
                'name' => '[Board S3] Q2. On page 94, when 3 regular pentagons are placed around a point, can a 4th pentagon fit into the empty space?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, cleanly', false],
                    ['No, there is a gap too small for a 4th pentagon (pentagons do not tessellate)', true],
                    ['Yes, 5 pentagons fit', false],
                    ['Only if they are curved', false],
                ],
                'solution' => "Step 1: Regular pentagons cannot fill a region without leaving gaps.\nAnswer: No, there is a gap too small for a 4th pentagon (pentagons do not tessellate)",
            ],
            [
                'name' => '[Board S3] Q3. Which of these is a 6-sided regular shape that tessellates (3 around a point)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Regular pentagon', false],
                    ['Regular hexagon', true],
                    ['Regular octagon', false],
                    ['Square', false],
                ],
                'solution' => "Step 1: Regular hexagon = 6 equal sides, 3 fit around a point.\nAnswer: Regular hexagon",
            ],
            [
                'name' => '[Board S3] Q4. On page 95, which two shapes form the yellow-and-blue tessellating pattern?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Regular hexagons and equilateral triangles', true],
                    ['Squares and pentagons', false],
                    ['Octagons and hexagons', false],
                    ['Circles and squares', false],
                ],
                'solution' => "Step 1: Regular hexagons and equilateral triangles.\nAnswer: Regular hexagons and equilateral triangles",
            ],
            [
                'name' => '[Board S3] Q5. How many triangles is the rhombus on page 96 divided into?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', false],
                    ['4', true],
                    ['6', false],
                ],
                'solution' => "Step 1: The rhombus is divided into 4 triangles.\nAnswer: 4",
            ],
            [
                'name' => '[Board S3] Q6. Which triangle has ALL three angles equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Scalene triangle', false],
                    ['Isosceles triangle', false],
                    ['Equilateral triangle', true],
                    ['Right-angled scalene triangle', false],
                ],
                'solution' => "Step 1: Page 97 states: 'Equilateral triangles have equal angles.'\nAnswer: Equilateral triangle",
            ],
            [
                'name' => '[Board S3] Q7. In a scalene triangle, how many angles are equal to each other?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['None (all 3 angles are different)', true],
                    ['2 angles', false],
                    ['3 angles', false],
                    ['4 angles', false],
                ],
                'solution' => "Step 1: No equal sides means no equal angles.\nAnswer: None (all 3 angles are different)",
            ],
            [
                'name' => '[Board S3] Q8. A 4-sided shape is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Triangle', false],
                    ['Quadrilateral', true],
                    ['Pentagon', false],
                    ['Hexagon', false],
                ],
                'solution' => "Step 1: Page 98 refers to 4-sided shapes as quadrilaterals.\nAnswer: Quadrilateral",
            ],
            [
                'name' => '[Board S3] Q9. Which shape has opposite sides equal AND all four angles as right angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Kite', false],
                    ['Rectangle', true],
                    ['Scalene triangle', false],
                    ['Pentagon', false],
                ],
                'solution' => "Step 1: A parallelogram with all angles right angles is a rectangle.\nAnswer: Rectangle",
            ],
            [
                'name' => '[Board S3] Q10. On page 100, which shape matches: "My opposite angles are equal, but my sides do not make a right angle"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', false],
                    ['Rectangle', false],
                    ['Parallelogram (and non-square Rhombus)', true],
                    ['Circle', false],
                ],
                'solution' => "Step 1: Both parallelogram and non-square rhombus have equal opposite angles without right angles.\nAnswer: Parallelogram (and non-square Rhombus)",
            ],
            [
                'name' => '[Board S3] Q11. If you draw two perpendicular diameters of a circle and join their 4 endpoints (page 101), you get a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', true],
                    ['Pentagon', false],
                    ['Triangle', false],
                    ['Scalene quadrilateral', false],
                ],
                'solution' => "Step 1: Perpendicular equal diameters bisecting each other form a square.\nAnswer: Square",
            ],
            [
                'name' => '[Board S3] Q12. In Nisha’s 3×3×3 painted cube (27 small cubes), what is the sum of cubes with 3, 2, 1, and 0 faces painted?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 + 12 + 6 + 1 = 27', true],
                    ['6 + 12 + 8 + 1 = 27', false],
                    ['8 + 8 + 8 + 3 = 27', false],
                    ['4 + 12 + 10 + 1 = 27', false],
                ],
                'solution' => "Step 1: 8 corners + 12 edges + 6 face-centres + 1 core = 27.\nAnswer: 8 + 12 + 6 + 1 = 27",
            ],
            [
                'name' => '[Board S3] Q13. In Cube Connections Q2(a) (3×3×3 cube), how many small cubes REMAIN after removing the 7 tunnel cubes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18', false],
                    ['20', true],
                    ['21', false],
                    ['24', false],
                ],
                'solution' => "Step 1: 27 − 7 = 20 cubes remain.\nAnswer: 20",
            ],
            [
                'name' => '[Board S3] Q14. How many vertices meet 5 triangular faces in an icosahedron?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 faces meet at each vertex', false],
                    ['5 faces meet at each vertex', true],
                    ['4 faces meet at each vertex', false],
                    ['6 faces meet at each vertex', false],
                ],
                'solution' => "Step 1: In an icosahedron, 5 equilateral triangles meet at each vertex.\nAnswer: 5 faces meet at each vertex",
            ],
            [
                'name' => '[Board S3] Q15. How many pentagonal faces meet at each vertex of a dodecahedron?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', true],
                    ['4', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 3 regular pentagons meet at each vertex of a dodecahedron.\nAnswer: 3",
            ],
            [
                'name' => '[Board S3] Q16. In Tanu’s 7-shape puzzle (page 102), which shape is between the circle and the rectangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Triangle', false],
                    ['Square', true],
                    ['Hexagon', false],
                    ['Another circle', false],
                ],
                'solution' => "Step 1: Clue (a): 'The square is between the circle and the rectangle.'\nAnswer: Square",
            ],
            [
                'name' => '[Board S3] Q17. In the Circle Designs thread activity (page 101), after joining 1 to 11, which point is joined next from 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['12', false],
                    ['21', false],
                    ['24', false],
                ],
                'solution' => "Step 1: Page 101 says: 'Join points 1 to 11, 11 to 2, 2 to 12...'\nAnswer: 2",
            ],
            [
                'name' => '[Board S3] Q18. How many pieces are in a standard tangram set (page 99)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', false],
                    ['6', false],
                    ['7', true],
                    ['8', false],
                ],
                'solution' => "Step 1: The tangram square on page 99 has 7 pieces (5 triangles, 1 square, 1 parallelogram).\nAnswer: 7",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): An equilateral triangle cut in half along its line of symmetry forms two scalene triangles.\nReason (R): Each half has three sides of different lengths (original side, half side, and height).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: None of the 3 sides in the half-triangle are equal.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): A dodecahedron has 30 edges.\nReason (R): It has 12 pentagonal faces (12 × 5 = 60 face-edges), and every edge is shared by 2 faces (60 ÷ 2 = 30).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 12 × 5 ÷ 2 = 30 edges.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. What are regular shapes? Give two examples that tessellate.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Shapes with all equal sides; e.g., equilateral triangle and square (or regular hexagon)', true],
                    ['Shapes with unequal sides; e.g., pentagon and octagon', false],
                    ['Only circles and ovals', false],
                    ['Shapes with 10 sides', false],
                ],
                'solution' => "Step 1: Regular = equal sides; equilateral triangles, squares, and regular hexagons tessellate.\nAnswer: Shapes with all equal sides; e.g., equilateral triangle and square (or regular hexagon)",
            ],
            [
                'name' => '[Board S3] Q22. How many equilateral triangles and how many regular hexagons fit around a point without gaps?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6 equilateral triangles; 3 regular hexagons', true],
                    ['3 equilateral triangles; 6 regular hexagons', false],
                    ['4 equilateral triangles; 4 regular hexagons', false],
                    ['5 equilateral triangles; 3 regular hexagons', false],
                ],
                'solution' => "Step 1: 6 triangles and 3 hexagons.\nAnswer: 6 equilateral triangles; 3 regular hexagons",
            ],
            [
                'name' => '[Board S3] Q23. State the side property of: (a) a kite; and (b) a parallelogram.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Two pairs of adjacent sides equal; (b) Opposite sides equal', true],
                    ['(a) Opposite sides equal; (b) Adjacent sides equal', false],
                    ['(a) All sides equal; (b) No sides equal', false],
                    ['Both have 3 equal sides', false],
                ],
                'solution' => "Step 1: Kite = adjacent pairs equal; Parallelogram = opposite sides equal.\nAnswer: (a) Two pairs of adjacent sides equal; (b) Opposite sides equal",
            ],
            [
                'name' => '[Board S3] Q24. In Nisha’s 3×3×3 painted cube (27 small cubes), how many cubes have 2 faces painted and how many have 1 face painted?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['12 cubes (2 faces) and 6 cubes (1 face)', true],
                    ['8 cubes (2 faces) and 12 cubes (1 face)', false],
                    ['6 cubes (2 faces) and 1 cube (1 face)', false],
                    ['12 cubes (2 faces) and 8 cubes (1 face)', false],
                ],
                'solution' => "Step 1: 12 edge-middle cubes and 6 face-centre cubes.\nAnswer: 12 cubes (2 faces) and 6 cubes (1 face)",
            ],
            [
                'name' => '[Board S3] Q25. Write the number of faces and edges of an icosahedron.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['20 faces and 30 edges', true],
                    ['12 faces and 30 edges', false],
                    ['20 faces and 20 edges', false],
                    ['12 faces and 24 edges', false],
                ],
                'solution' => "Step 1: Icosahedron has 20 triangular faces and 30 edges.\nAnswer: 20 faces and 30 edges",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Describe the weaving instructions for the paper mat on page 92 (base paper size, slit gap, strip width, and Row 1 / Row 2 pattern).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['30 cm × 20 cm base paper, 3 cm gap at top/bottom, 8 strips of 3 cm width, Row 1: 1 under/1 over, Row 2: 1 over/1 under', true],
                    ['10 cm × 10 cm base, 1 cm strips, no slits', false],
                    ['30 cm × 20 cm base, 5 strips of 10 cm width', false],
                    ['Weave all rows 3 under and 3 over', false],
                ],
                'solution' => "Step 1: Summarize steps (a)–(h) from page 92.\nAnswer: 30 cm × 20 cm base paper, 3 cm gap at top/bottom, 8 strips of 3 cm width, Row 1: 1 under/1 over, Row 2: 1 over/1 under",
            ],
            [
                'name' => '[Board S3] Q27. Explain why regular pentagons do not tessellate while regular hexagons do.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3 regular pentagons around a point leave an empty gap too small for a 4th, whereas 3 regular hexagons meet with no gap and no overlap', true],
                    ['Pentagons have 6 sides and hexagons have 5 sides', false],
                    ['Pentagons tessellate only with 2 around a point', false],
                    ['Hexagons leave gaps around a point', false],
                ],
                'solution' => "Step 1: Three hexagons fill the space around a point completely; three pentagons leave a gap.\nAnswer: 3 regular pentagons around a point leave an empty gap too small for a 4th, whereas 3 regular hexagons meet with no gap and no overlap",
            ],
            [
                'name' => '[Board S3] Q28. Name the 7 shapes in a tangram set (page 99) and describe what is same or different about their angles/sides.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5 right-angled isosceles triangles (2 large, 1 medium, 2 small), 1 square, and 1 parallelogram; all have straight sides and share 45°/90°/135° angles', true],
                    ['7 identical squares', false],
                    ['5 circles and 2 pentagons', false],
                    ['7 equilateral triangles', false],
                ],
                'solution' => "Step 1: Tangram consists of 5 triangles, 1 square, and 1 parallelogram.\nAnswer: 5 right-angled isosceles triangles (2 large, 1 medium, 2 small), 1 square, and 1 parallelogram; all have straight sides and share 45°/90°/135° angles",
            ],
            [
                'name' => '[Board S3] Q29. If you join the endpoints of two diameters of a circle (page 101), can you ever get a 4-sided shape that is NOT a rectangle? Explain.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['No; any two diameters are equal in length and bisect each other at the centre, so the 4 endpoints always form a rectangle (or square)', true],
                    ['Yes, you can get a kite with unequal diagonals', false],
                    ['Yes, you can get a trapezium with only 1 pair of parallel sides', false],
                    ['Yes, you always get a scalene quadrilateral', false],
                ],
                'solution' => "Step 1: Equal diagonals bisecting each other uniquely characterize a rectangle.\nAnswer: No; any two diameters are equal in length and bisect each other at the centre, so the 4 endpoints always form a rectangle (or square)",
            ],
            [
                'name' => '[Board S3] Q30. In Tanu’s 7-shape puzzle (page 102), verify why "Circle, Square, Rectangle, Triangle, Square, Triangle, Hexagon" satisfies clues (a), (b), and (c).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1st Square is between Circle & Rectangle; (b) Rectangle is between Square & 1st Triangle; (c) Both Triangles are adjacent to 2nd Square', true],
                    ['The two triangles are at the two ends of the line', false],
                    ['The hexagon is between the circle and square', false],
                    ['The rectangle is at the far left', false],
                ],
                'solution' => "Step 1: Check positions 1..7 against clues (a)–(e).\nAnswer: (a) 1st Square is between Circle & Rectangle; (b) Rectangle is between Square & 1st Triangle; (c) Both Triangles are adjacent to 2nd Square",
            ],
            [
                'name' => '[Board S3] Q31. How can you count the edges of an icosahedron (20 triangles) and a dodecahedron (12 pentagons) without missing any or counting any twice (page 103)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Multiply faces by sides per face, then divide by 2 since each edge is shared by 2 faces: 20×3÷2 = 30 and 12×5÷2 = 30', true],
                    ['Add faces and vertices together', false],
                    ['Multiply faces by 2: 40 and 24', false],
                    ['Count only the top face edges', false],
                ],
                'solution' => "Step 1: Every edge belongs to 2 faces, so dividing total face-edges by 2 avoids double-counting.\nAnswer: Multiply faces by sides per face, then divide by 2 since each edge is shared by 2 faces: 20×3÷2 = 30 and 12×5÷2 = 30",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Using the 3×3×3 painted cube (27 small cubes, page 102 Q3), explain where each group of cubes is located and give their exact counts (3 faces, 2 faces, 1 face, 0 faces painted).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['3 faces: 8 (corners); 2 faces: 12 (edge-middles); 1 face: 6 (face-centres); 0 faces: 1 (inner core)', true],
                    ['3 faces: 6; 2 faces: 12; 1 face: 8; 0 faces: 1', false],
                    ['3 faces: 8; 2 faces: 8; 1 face: 8; 0 faces: 3', false],
                    ['3 faces: 12; 2 faces: 8; 1 face: 6; 0 faces: 1', false],
                ],
                'solution' => "Step 1: Corners have 3 exposed faces; edges have 2; face-centres have 1; core has 0.\nAnswer: 3 faces: 8 (corners); 2 faces: 12 (edge-middles); 1 face: 6 (face-centres); 0 faces: 1 (inner core)",
            ],
            [
                'name' => '[Board S3] Q33. Match all 7 statements from "Which Shape Am I?" (page 100) to Square, Rectangle, Rhombus, and Parallelogram.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1: Rectangle; 2: Rhombus; 3: Parallelogram & Rhombus; 4: Parallelogram & Rhombus; 5: Square; 6: Square & Rhombus; 7: Square & Rectangle', true],
                    ['1: Square; 2: Rectangle; 3: Kite; 4: Circle; 5: Rhombus; 6: Parallelogram; 7: Triangle', false],
                    ['1: Rectangle; 2: Square; 3: Rhombus; 4: Rectangle; 5: Square; 6: Parallelogram; 7: Rhombus', false],
                    ['All 7 match Square only', false],
                ],
                'solution' => "Step 1: Check right angles vs equal sides vs opposite angles for each statement.\nAnswer: 1: Rectangle; 2: Rhombus; 3: Parallelogram & Rhombus; 4: Parallelogram & Rhombus; 5: Square; 6: Square & Rhombus; 7: Square & Rectangle",
            ],
            [
                'name' => '[Board S3] Q34. Explain what tessellation means and test all 5 regular polygons from pages 94–95 (equilateral triangle, square, regular pentagon, regular hexagon, regular octagon): which tessellate and how many meet at a point?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Tessellation fills a region with no gaps or overlaps: Equilateral triangle (6), Square (4), and Regular hexagon (3) tessellate; Regular pentagon and Regular octagon do not', true],
                    ['All 5 regular polygons tessellate', false],
                    ['Only square and pentagon tessellate', false],
                    ['Regular octagon (4) and pentagon (3) tessellate', false],
                ],
                'solution' => "Step 1: Triangles (6), squares (4), hexagons (3) tessellate; pentagons and octagons leave gaps.\nAnswer: Tessellation fills a region with no gaps or overlaps: Equilateral triangle (6), Square (4), and Regular hexagon (3) tessellate; Regular pentagon and Regular octagon do not",
            ],
            [
                'name' => '[Board S3] Q35. Using 3 triangles from the rhombus (page 99 Q7), explain how you can form: (a) a 3-sided shape; (b) a 4-sided shape; and (c) a 5-sided shape.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Aligning congruent edges forms a larger triangle (3-sided) or trapezium/quadrilateral (4-sided), while offsetting/staggering one triangle creates a 5-sided pentagon', true],
                    ['3 triangles can only ever form a triangle', false],
                    ['3 triangles always form a hexagon', false],
                    ['3 triangles form a circle', false],
                ],
                'solution' => "Step 1: Different edge-to-edge alignments change the number of outer boundary sides (3, 4, or 5).\nAnswer: Aligning congruent edges forms a larger triangle (3-sided) or trapezium/quadrilateral (4-sided), while offsetting/staggering one triangle creates a 5-sided pentagon",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Cube Frame Cutouts (Page 102 Q2):\nA 5×5×5 solid cube has 125 small cubes. A 3×3 tunnel is removed through all three axes.\n(i) How many small cubes were removed?\n(ii) How many small cubes remain in the frame?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 81 cubes removed; (ii) 44 cubes remain', true],
                    ['(i) 54 cubes removed; (ii) 71 cubes remain', false],
                    ['(i) 27 cubes removed; (ii) 98 cubes remain', false],
                    ['(i) 81 cubes removed; (ii) 54 cubes remain', false],
                ],
                'solution' => "Step 1: 3×3×3 core (27) + 6×9 face-layers (54) = 81 removed.\nStep 2: 125 − 81 = 44 remain.\nAnswer: (i) 81 cubes removed; (ii) 44 cubes remain",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Triangle Paper Folding (Page 97):\nA student cuts out an isosceles triangle and an equilateral triangle, and folds each in half.\n(i) How many equal angles does an isosceles triangle have?\n(ii) When an equilateral triangle is cut in half, what type of triangle is formed?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 2 equal angles; (ii) Scalene triangle', true],
                    ['(i) 3 equal angles; (ii) Isosceles triangle', false],
                    ['(i) 0 equal angles; (ii) Equilateral triangle', false],
                    ['(i) 2 equal angles; (ii) Square', false],
                ],
                'solution' => "Step 1: Isosceles has 2 equal angles.\nStep 2: Half of an equilateral triangle has 3 unequal sides → scalene.\nAnswer: (i) 2 equal angles; (ii) Scalene triangle",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Icosahedron & Dodecahedron Models (Page 103):\nStudents build models of an icosahedron and a dodecahedron from nets.\n(i) Which model has 20 triangular faces?\n(ii) How many faces meet at each vertex of a dodecahedron?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Icosahedron; (ii) 3 faces', true],
                    ['(i) Dodecahedron; (ii) 5 faces', false],
                    ['(i) Icosahedron; (ii) 5 faces', false],
                    ['(i) Cube; (ii) 4 faces', false],
                ],
                'solution' => "Step 1: Icosahedron has 20 triangles; Dodecahedron has 3 pentagons at each vertex.\nAnswer: (i) Icosahedron; (ii) 3 faces",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Shapes and Patterns, Board Set-3',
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
