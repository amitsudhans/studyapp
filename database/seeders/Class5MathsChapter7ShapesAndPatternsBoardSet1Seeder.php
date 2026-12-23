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

class Class5MathsChapter7ShapesAndPatternsBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. In the paper mat weaving activity (page 92), what is the size of the coloured base paper?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 cm long and 10 cm wide', false],
                    ['30 cm long and 20 cm wide', true],
                    ['40 cm long and 30 cm wide', false],
                    ['15 cm long and 15 cm wide', false],
                ],
                'solution' => "Step 1: Page 92 specifies a coloured paper 30 cm long and 20 cm wide.\nAnswer: 30 cm long and 20 cm wide",
            ],
            [
                'name' => '[Board S1] Q2. Shapes that have all equal sides are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Irregular shapes', false],
                    ['Regular shapes', true],
                    ['Scalene shapes', false],
                    ['Curved shapes', false],
                ],
                'solution' => "Step 1: Page 94 defines shapes with equal sides as regular shapes.\nAnswer: Regular shapes",
            ],
            [
                'name' => '[Board S1] Q3. Why do regular pentagons NOT tessellate?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because they have 4 sides', false],
                    ['Because they cannot fill a region around a point without leaving gaps', true],
                    ['Because 6 pentagons fit around a point', false],
                    ['Because their sides are unequal', false],
                ],
                'solution' => "Step 1: Placing 3 regular pentagons around a point leaves an empty gap that cannot fit another pentagon.\nAnswer: Because they cannot fill a region around a point without leaving gaps",
            ],
            [
                'name' => '[Board S1] Q4. How many equilateral triangles fit together around a point without any gap or overlap?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', false],
                    ['4', false],
                    ['5', false],
                    ['6', true],
                ],
                'solution' => "Step 1: Six equilateral triangles fit around a point (as shown on page 94).\nAnswer: 6",
            ],
            [
                'name' => '[Board S1] Q5. How many squares fit around a point without any gap or overlap?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', false],
                    ['4', true],
                    ['5', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Four squares fit around a point (4 right angles).\nAnswer: 4",
            ],
            [
                'name' => '[Board S1] Q6. How many regular hexagons fit together around a point without any gaps or overlaps?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['3', true],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Three regular hexagons fit around a point.\nAnswer: 3",
            ],
            [
                'name' => '[Board S1] Q7. Which of these regular polygons does NOT tessellate on its own?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equilateral triangle', false],
                    ['Square', false],
                    ['Regular hexagon', false],
                    ['Regular octagon', true],
                ],
                'solution' => "Step 1: Regular octagons (8-sided) do not tessellate alone (page 95).\nAnswer: Regular octagon",
            ],
            [
                'name' => '[Board S1] Q8. A triangle with 2 equal sides is called an:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equilateral triangle', false],
                    ['Isosceles triangle', true],
                    ['Scalene triangle', false],
                    ['Right square', false],
                ],
                'solution' => "Step 1: An isosceles triangle has 2 equal sides (and 2 equal angles).\nAnswer: Isosceles triangle",
            ],
            [
                'name' => '[Board S1] Q9. Triangles that have NO equal sides are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equilateral triangles', false],
                    ['Isosceles triangles', false],
                    ['Scalene triangles', true],
                    ['Regular triangles', false],
                ],
                'solution' => "Step 1: Triangles with all three sides unequal are scalene triangles.\nAnswer: Scalene triangles",
            ],
            [
                'name' => '[Board S1] Q10. A quadrilateral whose opposite sides are equal is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Pentagon', false],
                    ['Parallelogram', true],
                    ['Triangle', false],
                    ['Octagon', false],
                ],
                'solution' => "Step 1: Opposite sides are equal in a parallelogram.\nAnswer: Parallelogram",
            ],
            [
                'name' => '[Board S1] Q11. In a kite, which pairs of sides are equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Only opposite sides', false],
                    ['Two pairs of adjacent sides (Side 1 = Side 2 and Side 3 = Side 4)', true],
                    ['No sides are equal', false],
                    ['All angles are right angles', false],
                ],
                'solution' => "Step 1: In a kite, adjacent sides are equal in pairs.\nAnswer: Two pairs of adjacent sides (Side 1 = Side 2 and Side 3 = Side 4)",
            ],
            [
                'name' => '[Board S1] Q12. Which shape matches: "All my angles are right angles, but all my sides are not equal"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', false],
                    ['Rectangle', true],
                    ['Rhombus', false],
                    ['Kite', false],
                ],
                'solution' => "Step 1: A rectangle has 4 right angles with opposite sides equal.\nAnswer: Rectangle",
            ],
            [
                'name' => '[Board S1] Q13. When you draw two diameters of a circle and join their four endpoints, what shape is ALWAYS formed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A triangle', false],
                    ['A rectangle (including a square if perpendicular)', true],
                    ['A pentagon', false],
                    ['A scalene quadrilateral', false],
                ],
                'solution' => "Step 1: Joining endpoints of two diameters of a circle always forms a rectangle.\nAnswer: A rectangle (including a square if perpendicular)",
            ],
            [
                'name' => '[Board S1] Q14. Nisha glued 27 small cubes into a 3×3×3 large cube and painted it red. How many small cubes have THREE faces painted red?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', false],
                    ['8', true],
                    ['12', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Only the 8 corner cubes have 3 faces painted.\nAnswer: 8",
            ],
            [
                'name' => '[Board S1] Q15. In Nisha’s 3×3×3 painted cube (27 small cubes), how many small cubes have NO faces painted red?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', false],
                    ['1', true],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Only the single innermost centre cube has 0 faces painted.\nAnswer: 1",
            ],
            [
                'name' => '[Board S1] Q16. What shape are all the faces of an icosahedron?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Squares', false],
                    ['Equilateral triangles', true],
                    ['Regular pentagons', false],
                    ['Hexagons', false],
                ],
                'solution' => "Step 1: An icosahedron has 20 triangular faces.\nAnswer: Equilateral triangles",
            ],
            [
                'name' => '[Board S1] Q17. What shape are all the faces of a dodecahedron?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Triangles', false],
                    ['Squares', false],
                    ['Regular pentagons', true],
                    ['Octagons', false],
                ],
                'solution' => "Step 1: A dodecahedron has 12 pentagonal faces.\nAnswer: Regular pentagons",
            ],
            [
                'name' => '[Board S1] Q18. How many edges does an icosahedron (or a dodecahedron) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', false],
                    ['20', false],
                    ['24', false],
                    ['30', true],
                ],
                'solution' => "Step 1: Both icosahedron (20×3÷2) and dodecahedron (12×5÷2) have 30 edges.\nAnswer: 30",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): A rectangle is a special type of parallelogram.\nReason (R): A rectangle has opposite sides equal (like every parallelogram) and all four angles are right angles.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Every rectangle satisfies the definition of a parallelogram with 90° angles.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): Five squares cannot fit together around a point without overlapping.\nReason (R): Four squares already fill the complete space around a point with no gap left.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 4 right angles fill a full turn around a point, so a 5th square would overlap.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Write the weaving pattern for Row 1 and Row 2 of the basic paper mat on page 92.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Row 1: 1 under, 1 over (repeat); Row 2: 1 over, 1 under (repeat)', true],
                    ['Row 1: 2 over, 2 under; Row 2: 2 over, 2 under', false],
                    ['Row 1: 3 over, 1 under; Row 2: 1 over, 3 under', false],
                    ['Both rows go all over without going under', false],
                ],
                'solution' => "Step 1: Alternating 1 under/1 over and 1 over/1 under.\nAnswer: Row 1: 1 under, 1 over (repeat); Row 2: 1 over, 1 under (repeat)",
            ],
            [
                'name' => '[Board S1] Q22. Which two shapes are used together in the tessellating pattern on page 95?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Regular hexagons and equilateral triangles', true],
                    ['Regular pentagons and circles', false],
                    ['Squares and pentagons', false],
                    ['Octagons and circles', false],
                ],
                'solution' => "Step 1: Page 95 shows yellow regular hexagons and blue equilateral triangles.\nAnswer: Regular hexagons and equilateral triangles",
            ],
            [
                'name' => '[Board S1] Q23. State one property of angles for: (a) an isosceles triangle; and (b) an equilateral triangle.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Has 2 equal angles; (b) All 3 angles are equal', true],
                    ['(a) No equal angles; (b) 2 equal angles', false],
                    ['(a) All 3 angles are equal; (b) No equal angles', false],
                    ['Both have 3 right angles', false],
                ],
                'solution' => "Step 1: Isosceles = 2 equal angles; Equilateral = all angles equal.\nAnswer: (a) Has 2 equal angles; (b) All 3 angles are equal",
            ],
            [
                'name' => '[Board S1] Q24. Name the shape that fits: "All my sides are equal, but all my angles are not right angles."',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Rhombus (non-square)', true],
                    ['Square', false],
                    ['Rectangle', false],
                    ['Kite', false],
                ],
                'solution' => "Step 1: A rhombus has all sides equal without requiring right angles.\nAnswer: Rhombus (non-square)",
            ],
            [
                'name' => '[Board S1] Q25. How many faces meet at each vertex of: (a) an icosahedron; and (b) a dodecahedron?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 5 faces; (b) 3 faces', true],
                    ['(a) 3 faces; (b) 5 faces', false],
                    ['(a) 4 faces; (b) 4 faces', false],
                    ['(a) 6 faces; (b) 3 faces', false],
                ],
                'solution' => "Step 1: 5 triangles meet at each vertex of an icosahedron; 3 pentagons meet at each vertex of a dodecahedron.\nAnswer: (a) 5 faces; (b) 3 faces",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. State how many of each regular shape fit around a point without gaps or overlaps: (a) equilateral triangles; (b) squares; and (c) regular hexagons.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 6 triangles; (b) 4 squares; (c) 3 hexagons', true],
                    ['(a) 4 triangles; (b) 5 squares; (c) 6 hexagons', false],
                    ['(a) 3 triangles; (b) 4 squares; (c) 6 hexagons', false],
                    ['(a) 6 triangles; (b) 3 squares; (c) 4 hexagons', false],
                ],
                'solution' => "Step 1: 6 equilateral triangles, 4 squares, 3 regular hexagons.\nAnswer: (a) 6 triangles; (b) 4 squares; (c) 3 hexagons",
            ],
            [
                'name' => '[Board S1] Q27. In the tiling pattern on page 96 made of squares and triangles, are the triangles equilateral? Explain why or why not.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yes, they are equilateral because each side of every triangle matches the equal sides of the surrounding squares', true],
                    ['No, they are scalene triangles', false],
                    ['No, they are obtuse triangles', false],
                    ['Yes, because squares have 3 sides', false],
                ],
                'solution' => "Step 1: All sides of the squares are equal, and each triangle shares its sides with the squares, so all 3 sides of the triangle are equal.\nAnswer: Yes, they are equilateral because each side of every triangle matches the equal sides of the surrounding squares",
            ],
            [
                'name' => '[Board S1] Q28. Distinguish between a kite, a parallelogram, and a rectangle in terms of their sides and angles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Kite: 2 pairs of adjacent sides equal; Parallelogram: opposite sides & opposite angles equal; Rectangle: parallelogram with all angles right angles', true],
                    ['Kite: opposite sides equal; Parallelogram: adjacent sides equal; Rectangle: all sides unequal', false],
                    ['All three have 4 equal sides and 4 right angles', false],
                    ['Kite has 5 sides; Parallelogram has 4; Rectangle has 3', false],
                ],
                'solution' => "Step 1: Adjacent equal pairs → kite; opposite equal → parallelogram; opposite equal + right angles → rectangle.\nAnswer: Kite: 2 pairs of adjacent sides equal; Parallelogram: opposite sides & opposite angles equal; Rectangle: parallelogram with all angles right angles",
            ],
            [
                'name' => '[Board S1] Q29. When you cut an equilateral triangle in half along its symmetry line (page 97 Try This), what type of triangle is each half, and are any of its two angles equal?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Scalene triangle (no equal sides, and no two angles are equal: 90°, 60°, 30°)', true],
                    ['Equilateral triangle (all 3 sides equal)', false],
                    ['Isosceles triangle (2 equal sides)', false],
                    ['Square', false],
                ],
                'solution' => "Step 1: Cutting an equilateral triangle in half gives a right-angled scalene triangle with 3 unequal sides and 3 unequal angles.\nAnswer: Scalene triangle (no equal sides, and no two angles are equal: 90°, 60°, 30°)",
            ],
            [
                'name' => '[Board S1] Q30. In Cube Connections Q2(a) on page 102, a 3×3×3 solid cube (27 small cubes) has a 1×1 tunnel removed along all three middle axes. How many small cubes were removed?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['7 small cubes (6 face-centres + 1 core cube)', true],
                    ['6 small cubes', false],
                    ['9 small cubes', false],
                    ['3 small cubes', false],
                ],
                'solution' => "Step 1: 6 centre cubes on the 6 faces + 1 innermost centre cube = 7 removed (leaving 20).\nAnswer: 7 small cubes (6 face-centres + 1 core cube)",
            ],
            [
                'name' => '[Board S1] Q31. Describe how to make a kite shape by folding a square piece of paper (page 100).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Fold the square along a diagonal to make a crease, open it, then fold both side corners inwards to align their edges with the centre diagonal crease', true],
                    ['Fold the square in half horizontally twice', false],
                    ['Cut off all 4 corners of the square', false],
                    ['Roll the square into a cylinder', false],
                ],
                'solution' => "Step 1: Diagonal crease + inward folds of corners A and B to the centre crease.\nAnswer: Fold the square along a diagonal to make a crease, open it, then fold both side corners inwards to align their edges with the centre diagonal crease",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Nisha glued 27 small cubes into a 3×3×3 large cube and painted all outside faces red (page 102 Q3). Find how many small cubes have: (a) 3 faces painted; (b) 2 faces painted; (c) 1 face painted; and (d) 0 faces painted.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 8; (b) 12; (c) 6; (d) 1 (Total = 27)', true],
                    ['(a) 6; (b) 12; (c) 8; (d) 1', false],
                    ['(a) 8; (b) 8; (c) 6; (d) 5', false],
                    ['(a) 4; (b) 12; (c) 6; (d) 5', false],
                ],
                'solution' => "Step 1: 8 corners (3 faces), 12 edge-middles (2 faces), 6 face-centres (1 face), 1 core (0 faces).\nAnswer: (a) 8; (b) 12; (c) 6; (d) 1 (Total = 27)",
            ],
            [
                'name' => '[Board S1] Q33. Solve Tanu’s 7-shape line puzzle (page 102): 2 squares, 2 triangles, 1 circle, 1 hexagon, 1 rectangle using: (a) square between circle & rectangle; (b) rectangle between square & triangle; (c) two triangles next to the square; (d) hexagon to the right of triangle; (e) circle to the left of square.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Circle, Square, Rectangle, Triangle, Square, Triangle, Hexagon', true],
                    ['Circle, Rectangle, Square, Triangle, Square, Triangle, Hexagon', false],
                    ['Hexagon, Triangle, Square, Triangle, Rectangle, Square, Circle', false],
                    ['Circle, Square, Triangle, Rectangle, Square, Triangle, Hexagon', false],
                ],
                'solution' => "Step 1: From (e) & (a): Circle, Square, Rectangle. From (b): + Triangle. From (c): + Square, Triangle. From (d): + Hexagon.\nAnswer: Circle, Square, Rectangle, Triangle, Square, Triangle, Hexagon",
            ],
            [
                'name' => '[Board S1] Q34. Match all 7 statements in "Which Shape Am I?" (page 100) to Square, Rectangle, Rhombus, or Parallelogram: (1) all right angles, sides not all equal; (2) all sides equal, angles not right; (5) all sides equal and right angles; (7) opposite angles equal and sides make right angles.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(1) Rectangle; (2) Rhombus; (5) Square; (7) Square and Rectangle', true],
                    ['(1) Square; (2) Parallelogram; (5) Rhombus; (7) Rhombus only', false],
                    ['(1) Rectangle; (2) Square; (5) Parallelogram; (7) Kite', false],
                    ['(1) Rhombus; (2) Rectangle; (5) Square; (7) Parallelogram', false],
                ],
                'solution' => "Step 1: Rectangles/squares have right angles; rhombuses/squares have all sides equal.\nAnswer: (1) Rectangle; (2) Rhombus; (5) Square; (7) Square and Rectangle",
            ],
            [
                'name' => '[Board S1] Q35. Compare an icosahedron and a dodecahedron (page 103) in terms of: (a) face shape; (b) number of faces; (c) faces meeting at each vertex; and (d) number of edges.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Icosahedron: 20 equilateral triangles, 5 per vertex, 30 edges; Dodecahedron: 12 regular pentagons, 3 per vertex, 30 edges', true],
                    ['Icosahedron: 12 pentagons, 3 per vertex, 20 edges; Dodecahedron: 20 triangles, 5 per vertex, 20 edges', false],
                    ['Both have 20 faces and 12 edges', false],
                    ['Icosahedron: 20 squares, 4 per vertex, 24 edges; Dodecahedron: 12 hexagons, 3 per vertex, 36 edges', false],
                ],
                'solution' => "Step 1: Icosahedron (20 triangles, 5 at vertex, 30 edges); Dodecahedron (12 pentagons, 3 at vertex, 30 edges).\nAnswer: Icosahedron: 20 equilateral triangles, 5 per vertex, 30 edges; Dodecahedron: 12 regular pentagons, 3 per vertex, 30 edges",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Cube Frames (Page 102 Q2):\nStudents remove small cubes from the centre of each face to make hollow cube frames: Frame (a) is 3×3×3 with 1×1 tunnels, and Frame (b) is 4×4×4 with 2×2 tunnels.\n(i) How many small cubes were removed from Frame (a)?\n(ii) How many small cubes were removed from Frame (b)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 7 cubes removed; (ii) 32 cubes removed', true],
                    ['(i) 6 cubes removed; (ii) 24 cubes removed', false],
                    ['(i) 7 cubes removed; (ii) 16 cubes removed', false],
                    ['(i) 9 cubes removed; (ii) 32 cubes removed', false],
                ],
                'solution' => "Step 1: (a) 6 + 1 = 7 removed.\nStep 2: (b) 2×2×2 core (8) + 6 face-squares of 4 (24) = 32 removed.\nAnswer: (i) 7 cubes removed; (ii) 32 cubes removed",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Rhombus Cutouts (Pages 96–99):\nA rhombus is divided into 4 congruent right-angled triangles.\n(i) Using 2 of these triangles, what 3-sided shape can you make that has 2 equal sides?\n(ii) Using 4 of these triangles, which 4-sided shape is formed on page 96?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Isosceles triangle; (ii) Rhombus', true],
                    ['(i) Scalene triangle; (ii) Pentagon', false],
                    ['(i) Equilateral triangle; (ii) Circle', false],
                    ['(i) Isosceles triangle; (ii) Octagon', false],
                ],
                'solution' => "Step 1: Joining 2 along a leg makes an isosceles triangle.\nStep 2: All 4 make the rhombus.\nAnswer: (i) Isosceles triangle; (ii) Rhombus",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Circle Diameters & Designs (Page 101):\nA student draws a circle with a compass, draws two diameters, and joins their 4 endpoints.\n(i) What quadrilateral is formed?\n(ii) If the two diameters are perpendicular to each other, what special rectangle is formed?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) A rectangle; (ii) A square', true],
                    ['(i) A kite; (ii) A scalene quadrilateral', false],
                    ['(i) A pentagon; (ii) A rhombus', false],
                    ['(i) A triangle; (ii) A hexagon', false],
                ],
                'solution' => "Step 1: Equal diagonals bisecting each other always form a rectangle.\nStep 2: If perpendicular, all 4 sides are equal → a square.\nAnswer: (i) A rectangle; (ii) A square",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Shapes and Patterns, Board Set-1',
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
