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

class Class5MathsChapter7ShapesAndPatternsBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. In the paper mat weaving activity (page 92), how wide is the uncut gap left at the top and bottom?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 cm', false],
                    ['3 cm', true],
                    ['5 cm', false],
                    ['10 cm', false],
                ],
                'solution' => "Step 1: Page 92 specifies leaving a gap of 3 cm.\nAnswer: 3 cm",
            ],
            [
                'name' => '[Board S4] Q2. A regular 4-sided shape is a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rectangle (non-square)', false],
                    ['Square', true],
                    ['Kite', false],
                    ['Pentagon', false],
                ],
                'solution' => "Step 1: Page 94 calls a square a regular 4-sided shape.\nAnswer: Square",
            ],
            [
                'name' => '[Board S4] Q3. Which of these regular polygons CAN tessellate on its own?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Regular pentagon', false],
                    ['Regular octagon', false],
                    ['Equilateral triangle', true],
                    ['Regular heptagon', false],
                ],
                'solution' => "Step 1: Equilateral triangles (6 around a point) tessellate.\nAnswer: Equilateral triangle",
            ],
            [
                'name' => '[Board S4] Q4. In the tessellating pattern on page 96 (top grid), each marked vertex has:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 regular octagons and 1 square', true],
                    ['3 regular pentagons', false],
                    ['4 squares', false],
                    ['6 equilateral triangles', false],
                ],
                'solution' => "Step 1: 2 octagons and 1 small square meet at each marked point.\nAnswer: 2 regular octagons and 1 square",
            ],
            [
                'name' => '[Board S4] Q5. How many equal sides does an isosceles triangle have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', false],
                    ['2', true],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Isosceles triangles have 2 equal sides.\nAnswer: 2",
            ],
            [
                'name' => '[Board S4] Q6. Which triangle has NO equal sides?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equilateral triangle', false],
                    ['Isosceles triangle', false],
                    ['Scalene triangle', true],
                    ['Regular triangle', false],
                ],
                'solution' => "Step 1: Scalene triangles have all 3 sides unequal.\nAnswer: Scalene triangle",
            ],
            [
                'name' => '[Board S4] Q7. In a parallelogram, which sides are equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Opposite sides are equal', true],
                    ['Only adjacent sides are equal', false],
                    ['No sides are equal', false],
                    ['Only 1 pair of adjacent sides is equal', false],
                ],
                'solution' => "Step 1: Page 98: 'Quadrilaterals whose opposite sides are equal are called parallelograms.'\nAnswer: Opposite sides are equal",
            ],
            [
                'name' => '[Board S4] Q8. A parallelogram in which all angles are right angles is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Kite', false],
                    ['Rectangle', true],
                    ['Scalene quadrilateral', false],
                    ['Pentagon', false],
                ],
                'solution' => "Step 1: Page 98 defines a rectangle as a parallelogram with all right angles.\nAnswer: Rectangle",
            ],
            [
                'name' => '[Board S4] Q9. Which shape matches statement 2 on page 100: "All my sides are equal, but all my angles are not"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', false],
                    ['Rectangle', false],
                    ['Rhombus', true],
                    ['Parallelogram (non-rhombus)', false],
                ],
                'solution' => "Step 1: A rhombus has all 4 sides equal, without requiring all angles to be equal (90°).\nAnswer: Rhombus",
            ],
            [
                'name' => '[Board S4] Q10. When folding a square paper into a kite (page 100), what is the first crease made along?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A diagonal of the square', true],
                    ['A circle', false],
                    ['A random curve', false],
                    ['Parallel to one edge only', false],
                ],
                'solution' => "Step 1: Step (b) folds one corner to the opposite corner, creating a diagonal crease.\nAnswer: A diagonal of the square",
            ],
            [
                'name' => '[Board S4] Q11. What shape is formed by joining the 4 endpoints of two diameters of a circle (page 101)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A kite', false],
                    ['A rectangle', true],
                    ['A pentagon', false],
                    ['A triangle', false],
                ],
                'solution' => "Step 1: Two diameters of a circle always form the diagonals of a rectangle.\nAnswer: A rectangle",
            ],
            [
                'name' => '[Board S4] Q12. In Nisha’s 3×3×3 painted cube (27 cubes), how many cubes have NO faces painted red?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', false],
                    ['1', true],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Only the 1 centre cube inside has 0 painted faces.\nAnswer: 1",
            ],
            [
                'name' => '[Board S4] Q13. In Cube Connections Q2(b) (4×4×4 cube with 2×2 tunnels), how many small cubes remain?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20', false],
                    ['32', true],
                    ['44', false],
                    ['48', false],
                ],
                'solution' => "Step 1: 64 − 32 = 32 cubes remain.\nAnswer: 32",
            ],
            [
                'name' => '[Board S4] Q14. How many edges does an icosahedron have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', false],
                    ['20', false],
                    ['30', true],
                    ['60', false],
                ],
                'solution' => "Step 1: 20 triangles × 3 ÷ 2 = 30 edges.\nAnswer: 30",
            ],
            [
                'name' => '[Board S4] Q15. How many edges does a dodecahedron have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', false],
                    ['20', false],
                    ['30', true],
                    ['60', false],
                ],
                'solution' => "Step 1: 12 pentagons × 5 ÷ 2 = 30 edges.\nAnswer: 30",
            ],
            [
                'name' => '[Board S4] Q16. In Tanu’s 7-shape puzzle (page 102), which shape is at the 3rd position from the left?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Circle', false],
                    ['Square', false],
                    ['Rectangle', true],
                    ['Triangle', false],
                ],
                'solution' => "Step 1: Order is Circle (1), Square (2), Rectangle (3), Triangle (4), Square (5), Triangle (6), Hexagon (7).\nAnswer: Rectangle",
            ],
            [
                'name' => '[Board S4] Q17. Which of these is a 5-sided shape?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Quadrilateral', false],
                    ['Pentagon', true],
                    ['Hexagon', false],
                    ['Octagon', false],
                ],
                'solution' => "Step 1: Pentagon = 5-sided figure.\nAnswer: Pentagon",
            ],
            [
                'name' => '[Board S4] Q18. In the Circle Designs pattern (page 101), after joining 1→11→2→12, what is the next point joined from 12?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['13', false],
                    ['22', false],
                    ['1', false],
                ],
                'solution' => "Step 1: 1→11, 11→2, 2→12, 12→3, 3→13...\nAnswer: 3",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): Regular hexagons tessellate.\nReason (R): Three regular hexagons fit together around a point without any gaps or overlaps.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 3 regular hexagons fill the space around a point completely.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): In Nisha’s 3×3×3 painted cube, 8 small cubes have 3 faces painted red.\nReason (R): Only the 8 corner cubes of a 3×3×3 cube have 3 exposed outer faces.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Every cube has 8 corners, each exposing 3 faces.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Write the Row 1 and Row 2 weaving rules for the basic paper mat (page 92).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Row 1: 1 under, 1 over (repeat); Row 2: 1 over, 1 under (repeat)', true],
                    ['Row 1: 2 under, 1 over; Row 2: 2 over, 1 under', false],
                    ['Row 1: 3 over, 3 under; Row 2: 1 over, 1 under', false],
                    ['Both rows: 1 under, 1 over', false],
                ],
                'solution' => "Step 1: Alternating 1 under / 1 over and 1 over / 1 under.\nAnswer: Row 1: 1 under, 1 over (repeat); Row 2: 1 over, 1 under (repeat)",
            ],
            [
                'name' => '[Board S4] Q22. How many regular pentagons are placed around a point on page 94, and why can’t a 4th fit?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3 regular pentagons; the remaining gap is too small for a 4th pentagon', true],
                    ['4 regular pentagons; no gap is left', false],
                    ['5 regular pentagons; they overlap', false],
                    ['2 regular pentagons; too big', false],
                ],
                'solution' => "Step 1: Three pentagons leave a gap narrower than a pentagon’s corner.\nAnswer: 3 regular pentagons; the remaining gap is too small for a 4th pentagon",
            ],
            [
                'name' => '[Board S4] Q23. State the difference between an isosceles triangle and a scalene triangle.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Isosceles has 2 equal sides (and 2 equal angles); Scalene has no equal sides (and no equal angles)', true],
                    ['Isosceles has 3 equal sides; Scalene has 2 equal sides', false],
                    ['Isosceles has 0 equal sides; Scalene has 3 equal sides', false],
                    ['Both have 4 sides', false],
                ],
                'solution' => "Step 1: Compare equal sides and equal angles.\nAnswer: Isosceles has 2 equal sides (and 2 equal angles); Scalene has no equal sides (and no equal angles)",
            ],
            [
                'name' => '[Board S4] Q24. Name two shapes that have 4 equal sides.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Square and Rhombus', true],
                    ['Rectangle and Kite', false],
                    ['Parallelogram and Rectangle', false],
                    ['Triangle and Pentagon', false],
                ],
                'solution' => "Step 1: Both Square and Rhombus have all 4 sides equal.\nAnswer: Square and Rhombus",
            ],
            [
                'name' => '[Board S4] Q25. In Nisha’s 3×3×3 painted cube, how many cubes have 3 faces painted and how many have 0 faces painted?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8 cubes (3 faces) and 1 cube (0 faces)', true],
                    ['6 cubes (3 faces) and 1 cube (0 faces)', false],
                    ['12 cubes (3 faces) and 6 cubes (0 faces)', false],
                    ['8 cubes (3 faces) and 0 cubes (0 faces)', false],
                ],
                'solution' => "Step 1: 8 corner cubes and 1 centre cube.\nAnswer: 8 cubes (3 faces) and 1 cube (0 faces)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. State how many equilateral triangles, squares, and regular hexagons fit around a point without gaps or overlaps.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6 equilateral triangles, 4 squares, and 3 regular hexagons', true],
                    ['4 equilateral triangles, 6 squares, and 3 regular hexagons', false],
                    ['3 equilateral triangles, 4 squares, and 6 regular hexagons', false],
                    ['6 equilateral triangles, 5 squares, and 3 regular hexagons', false],
                ],
                'solution' => "Step 1: 6 triangles, 4 squares, 3 hexagons.\nAnswer: 6 equilateral triangles, 4 squares, and 3 regular hexagons",
            ],
            [
                'name' => '[Board S4] Q27. Explain why the triangles in the square-and-triangle tiling pattern on page 96 are equilateral triangles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each side of a triangle matches a side of a square, and all sides of the squares are equal, so all 3 sides of the triangle are equal', true],
                    ['Because triangles always have 3 equal sides', false],
                    ['Because they are scalene triangles', false],
                    ['Because they have 4 sides', false],
                ],
                'solution' => "Step 1: Shared edges with equal-sided squares force all 3 triangle edges to be equal.\nAnswer: Each side of a triangle matches a side of a square, and all sides of the squares are equal, so all 3 sides of the triangle are equal",
            ],
            [
                'name' => '[Board S4] Q28. Explain why a square is both a special rectangle and a special rhombus.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['It has 4 right angles (like a rectangle) and all 4 sides equal (like a rhombus)', true],
                    ['It has 5 sides and 5 angles', false],
                    ['It has unequal opposite sides', false],
                    ['It has no right angles', false],
                ],
                'solution' => "Step 1: Square = all right angles (rectangle) + all equal sides (rhombus).\nAnswer: It has 4 right angles (like a rectangle) and all 4 sides equal (like a rhombus)",
            ],
            [
                'name' => '[Board S4] Q29. What happens when you draw two diameters of a circle and join their 4 endpoints (page 101)? Check the sides and angles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Opposite sides are equal and all 4 angles are right angles, forming a rectangle (or square if diameters are perpendicular)', true],
                    ['All 4 sides are unequal', false],
                    ['It forms a regular pentagon', false],
                    ['No right angles are formed', false],
                ],
                'solution' => "Step 1: Equal bisecting diagonals always produce a rectangle.\nAnswer: Opposite sides are equal and all 4 angles are right angles, forming a rectangle (or square if diameters are perpendicular)",
            ],
            [
                'name' => '[Board S4] Q30. Solve Cube Connections Q2(a) and Q2(b) on page 102: how many small cubes are removed from the 3×3×3 frame and the 4×4×4 frame?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 7 cubes removed; (b) 32 cubes removed', true],
                    ['(a) 6 cubes removed; (b) 24 cubes removed', false],
                    ['(a) 7 cubes removed; (b) 16 cubes removed', false],
                    ['(a) 9 cubes removed; (b) 28 cubes removed', false],
                ],
                'solution' => "Step 1: (a) 6+1=7; (b) 24+8=32.\nAnswer: (a) 7 cubes removed; (b) 32 cubes removed",
            ],
            [
                'name' => '[Board S4] Q31. Compare an icosahedron and a dodecahedron by face shape, number of faces, and number of edges.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Icosahedron: 20 equilateral triangles, 30 edges; Dodecahedron: 12 regular pentagons, 30 edges', true],
                    ['Icosahedron: 12 pentagons, 20 edges; Dodecahedron: 20 triangles, 30 edges', false],
                    ['Both have 12 faces and 24 edges', false],
                    ['Icosahedron: 20 squares, 40 edges; Dodecahedron: 12 hexagons, 36 edges', false],
                ],
                'solution' => "Step 1: 20 triangles (30 edges) vs 12 pentagons (30 edges).\nAnswer: Icosahedron: 20 equilateral triangles, 30 edges; Dodecahedron: 12 regular pentagons, 30 edges",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Solve Tanu’s 7-shape line puzzle (page 102) step by step from clues (a)–(e) and list the exact order of all 7 shapes from left to right.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Circle, Square, Rectangle, Triangle, Square, Triangle, Hexagon', true],
                    ['Circle, Rectangle, Square, Triangle, Square, Triangle, Hexagon', false],
                    ['Hexagon, Triangle, Square, Triangle, Rectangle, Square, Circle', false],
                    ['Square, Circle, Rectangle, Triangle, Square, Triangle, Hexagon', false],
                ],
                'solution' => "Step 1: Circle left of Square, Square between Circle & Rectangle, Rectangle between Square & Triangle, two Triangles next to 2nd Square, Hexagon right of Triangle.\nAnswer: Circle, Square, Rectangle, Triangle, Square, Triangle, Hexagon",
            ],
            [
                'name' => '[Board S4] Q33. Nisha paints a 3×3×3 cube (27 small cubes) red on all outside faces (page 102 Q3). Give the counts and locations of cubes with 3, 2, 1, and 0 red faces.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['3 faces: 8 (corners); 2 faces: 12 (edges); 1 face: 6 (face-centres); 0 faces: 1 (centre core)', true],
                    ['3 faces: 6; 2 faces: 12; 1 face: 8; 0 faces: 1', false],
                    ['3 faces: 8; 2 faces: 8; 1 face: 6; 0 faces: 5', false],
                    ['3 faces: 12; 2 faces: 8; 1 face: 6; 0 faces: 1', false],
                ],
                'solution' => "Step 1: 8 + 12 + 6 + 1 = 27.\nAnswer: 3 faces: 8 (corners); 2 faces: 12 (edges); 1 face: 6 (face-centres); 0 faces: 1 (centre core)",
            ],
            [
                'name' => '[Board S4] Q34. Explain the 3 types of triangles (equilateral, isosceles, scalene) and how paper-folding/cutting an equilateral triangle in half demonstrates scalene triangles (page 97).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Equilateral: 3 equal sides & angles; Isosceles: 2 equal sides & angles; Scalene: 0 equal sides & angles; cutting an equilateral triangle in half gives a right-angled scalene triangle (sides: original, half, height)', true],
                    ['Cutting an equilateral triangle in half gives two smaller equilateral triangles', false],
                    ['Isosceles triangles have 3 equal sides', false],
                    ['Scalene triangles have 2 equal angles', false],
                ],
                'solution' => "Step 1: Half of an equilateral triangle has 3 unequal sides and 3 unequal angles (30°, 60°, 90°).\nAnswer: Equilateral: 3 equal sides & angles; Isosceles: 2 equal sides & angles; Scalene: 0 equal sides & angles; cutting an equilateral triangle in half gives a right-angled scalene triangle (sides: original, half, height)",
            ],
            [
                'name' => '[Board S4] Q35. Compare Kites, Parallelograms, Rectangles, Rhombuses, and Squares in terms of equal sides and right angles (pages 98–100).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Kite: 2 pairs adjacent sides equal; Parallelogram: opposite sides & angles equal; Rectangle: parallelogram with 4 right angles; Rhombus: parallelogram with 4 equal sides; Square: 4 equal sides & 4 right angles', true],
                    ['All five have 4 right angles', false],
                    ['Kite has opposite sides equal; Rectangle has all 4 sides equal always', false],
                    ['Rhombus has 4 right angles always; Square has unequal sides', false],
                ],
                'solution' => "Step 1: Summarize the quadrilateral hierarchy from pages 98–100.\nAnswer: Kite: 2 pairs adjacent sides equal; Parallelogram: opposite sides & angles equal; Rectangle: parallelogram with 4 right angles; Rhombus: parallelogram with 4 equal sides; Square: 4 equal sides & 4 right angles",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Weaving Mats (Pages 92–93):\nStudents weave a paper mat using a 30 cm × 20 cm sheet and 8 strips of 3 cm width.\n(i) In the basic weave, what is the pattern for Row 1 and Row 2?\n(ii) In Q2 on page 93, what is the pattern for Row 1 and Row 2?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Row 1: 1 under, 1 over; Row 2: 1 over, 1 under; (ii) Row 1: 2 over, 1 under; Row 2: 2 under, 1 over', true],
                    ['(i) Both rows 2 over, 1 under; (ii) Both rows 1 over, 1 under', false],
                    ['(i) Row 1: 3 over, 3 under; (ii) Row 2: 1 over, 1 under', false],
                    ['(i) Only over; (ii) Only under', false],
                ],
                'solution' => "Step 1: Compare page 92 (1 under/1 over) and page 93 Q2 (2 over/1 under).\nAnswer: (i) Row 1: 1 under, 1 over; Row 2: 1 over, 1 under; (ii) Row 1: 2 over, 1 under; Row 2: 2 under, 1 over",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Tessellations Around a Point (Pages 94–95):\nStudents test whether different regular polygons can tile around a single point.\n(i) How many equilateral triangles vs how many squares fit around a point?\n(ii) Can regular pentagons or regular octagons tessellate on their own?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 6 equilateral triangles and 4 squares; (ii) No, neither tessellates on its own', true],
                    ['(i) 4 triangles and 5 squares; (ii) Yes, both tessellate', false],
                    ['(i) 3 triangles and 4 squares; (ii) Only pentagons tessellate', false],
                    ['(i) 6 triangles and 6 squares; (ii) Only octagons tessellate', false],
                ],
                'solution' => "Step 1: 6 triangles and 4 squares fit around a point.\nStep 2: Pentagons and octagons leave gaps.\nAnswer: (i) 6 equilateral triangles and 4 squares; (ii) No, neither tessellates on its own",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Polyhedra Models (Page 103):\nStudents count faces, edges, and vertex meetings on icosahedron and dodecahedron models.\n(i) How many edges does each solid have?\n(ii) How many faces meet at each vertex of an icosahedron vs a dodecahedron?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 30 edges each; (ii) 5 faces (icosahedron) and 3 faces (dodecahedron)', true],
                    ['(i) 20 edges each; (ii) 3 faces and 5 faces', false],
                    ['(i) 30 edges and 20 edges; (ii) 4 faces and 4 faces', false],
                    ['(i) 12 edges and 20 edges; (ii) 6 faces and 3 faces', false],
                ],
                'solution' => "Step 1: Both have 30 edges.\nStep 2: Icosahedron has 5 per vertex; Dodecahedron has 3 per vertex.\nAnswer: (i) 30 edges each; (ii) 5 faces (icosahedron) and 3 faces (dodecahedron)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Shapes and Patterns, Board Set-4',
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
