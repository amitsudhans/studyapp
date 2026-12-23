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

class Class5MathsChapter7ShapesAndPatternsBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. In the weaving pattern on page 93 Q3, Row 1 repeats:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 under, 1 over', false],
                    ['2 over, 1 under', true],
                    ['3 over, 3 under', false],
                    ['2 under, 1 over', false],
                ],
                'solution' => "Step 1: Page 93 Q3 Row 1 is: '2 over, 1 under, 2 over, 1 under, ...'\nAnswer: 2 over, 1 under",
            ],
            [
                'name' => '[Board S5] Q2. How many sides does a regular pentagon have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', false],
                    ['5', true],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Pentagon = 5-sided figure.\nAnswer: 5",
            ],
            [
                'name' => '[Board S5] Q3. How many squares fit around a point without gaps or overlaps?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', false],
                    ['4', true],
                    ['5', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 4 squares fit around a point.\nAnswer: 4",
            ],
            [
                'name' => '[Board S5] Q4. Do regular octagons tessellate on their own (page 95)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes', false],
                    ['No, regular octagons do not tessellate on their own', true],
                    ['Only 2 fit around a point with no gap', false],
                    ['Only when folded', false],
                ],
                'solution' => "Step 1: Page 95 states: 'Regular octagons do not tessellate.'\nAnswer: No, regular octagons do not tessellate on their own",
            ],
            [
                'name' => '[Board S5] Q5. Which of these has 2 equal sides and 2 equal angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Scalene triangle', false],
                    ['Isosceles triangle', true],
                    ['Kite', false],
                    ['Rectangle', false],
                ],
                'solution' => "Step 1: Isosceles triangle has 2 equal sides and 2 equal angles.\nAnswer: Isosceles triangle",
            ],
            [
                'name' => '[Board S5] Q6. Which triangle has all 3 sides equal and all 3 angles equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Isosceles triangle', false],
                    ['Scalene triangle', false],
                    ['Equilateral triangle', true],
                    ['Right-angled triangle', false],
                ],
                'solution' => "Step 1: Equilateral triangle has 3 equal sides and 3 equal angles.\nAnswer: Equilateral triangle",
            ],
            [
                'name' => '[Board S5] Q7. In a kite, Side 1 = Side 2 and Side 3 = Side 4. What are such touching pairs of sides called (page 98)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Opposite sides', false],
                    ['Adjacent sides', true],
                    ['Parallel sides', false],
                    ['Diagonal sides', false],
                ],
                'solution' => "Step 1: Page 98: 'These sides are called adjacent sides.'\nAnswer: Adjacent sides",
            ],
            [
                'name' => '[Board S5] Q8. Which shape is a special type of parallelogram where all angles are right angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Kite', false],
                    ['Rectangle', true],
                    ['Pentagon', false],
                    ['Triangle', false],
                ],
                'solution' => "Step 1: Page 98: 'A rectangle is a special type of parallelogram.'\nAnswer: Rectangle",
            ],
            [
                'name' => '[Board S5] Q9. On page 100, which shape matches: "My opposite angles are equal and my sides make right angles"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square and Rectangle', true],
                    ['Rhombus and Kite', false],
                    ['Parallelogram (non-right-angled)', false],
                    ['Pentagon', false],
                ],
                'solution' => "Step 1: Both Square and Rectangle have right angles and equal opposite angles.\nAnswer: Square and Rectangle",
            ],
            [
                'name' => '[Board S5] Q10. When you join the 4 endpoints of any two diameters of a circle (page 101), which shape is ALWAYS formed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rectangle', true],
                    ['Triangle', false],
                    ['Pentagon', false],
                    ['Hexagon', false],
                ],
                'solution' => "Step 1: Joining endpoints of two diameters always produces a rectangle.\nAnswer: Rectangle",
            ],
            [
                'name' => '[Board S5] Q11. In Nisha’s 3×3×3 painted cube (27 small cubes), how many small cubes have ONE face painted red?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['6', true],
                    ['8', false],
                    ['12', false],
                ],
                'solution' => "Step 1: The 6 face-centre cubes have 1 face painted.\nAnswer: 6",
            ],
            [
                'name' => '[Board S5] Q12. In Nisha’s 3×3×3 painted cube (27 small cubes), how many small cubes have TWO faces painted red?',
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
                'name' => '[Board S5] Q13. In Cube Connections Q2(a) (3×3×3 cube with 1×1 tunnels), how many small cubes were removed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', false],
                    ['7', true],
                    ['9', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 6 face-centre cubes + 1 core cube = 7 removed.\nAnswer: 7",
            ],
            [
                'name' => '[Board S5] Q14. In Cube Connections Q2(c) (5×5×5 cube with 3×3 tunnels), how many small cubes REMAIN in the frame?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['44', true],
                    ['81', false],
                    ['27', false],
                    ['54', false],
                ],
                'solution' => "Step 1: 125 − 81 = 44 cubes remain.\nAnswer: 44",
            ],
            [
                'name' => '[Board S5] Q15. Which solid has 20 equilateral triangular faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Dodecahedron', false],
                    ['Icosahedron', true],
                    ['Cube', false],
                    ['Tetrahedron', false],
                ],
                'solution' => "Step 1: Icosahedron has 20 equilateral triangle faces.\nAnswer: Icosahedron",
            ],
            [
                'name' => '[Board S5] Q16. Which solid has 12 regular pentagonal faces?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Icosahedron', false],
                    ['Dodecahedron', true],
                    ['Cube', false],
                    ['Octahedron', false],
                ],
                'solution' => "Step 1: Dodecahedron has 12 regular pentagon faces.\nAnswer: Dodecahedron",
            ],
            [
                'name' => '[Board S5] Q17. In Tanu’s 7-shape puzzle (page 102), which shape is at the far left end?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Circle', true],
                    ['Square', false],
                    ['Rectangle', false],
                    ['Hexagon', false],
                ],
                'solution' => "Step 1: Circle is at position 1 (far left).\nAnswer: Circle",
            ],
            [
                'name' => '[Board S5] Q18. How many faces meet at each vertex of an icosahedron?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', false],
                    ['4', false],
                    ['5', true],
                    ['6', false],
                ],
                'solution' => "Step 1: 5 equilateral triangles meet at each vertex of an icosahedron.\nAnswer: 5",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): Regular pentagons do not tessellate.\nReason (R): Placing 3 regular pentagons around a point leaves an empty gap where a 4th pentagon cannot fit.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: A tessellation cannot have gaps.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): An icosahedron has 30 edges.\nReason (R): It has 20 triangular faces (20 × 3 = 60 face-edges), and every edge is shared by 2 faces (60 ÷ 2 = 30).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 20 × 3 ÷ 2 = 30 edges.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Name three regular polygons that tessellate on their own.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Equilateral triangle, Square, and Regular hexagon', true],
                    ['Regular pentagon, Regular octagon, and Circle', false],
                    ['Square, Regular pentagon, and Regular hexagon', false],
                    ['Equilateral triangle, Regular pentagon, and Regular octagon', false],
                ],
                'solution' => "Step 1: Only triangles (6), squares (4), and hexagons (3) tessellate among regular polygons.\nAnswer: Equilateral triangle, Square, and Regular hexagon",
            ],
            [
                'name' => '[Board S5] Q22. How many equal sides and equal angles does an equilateral triangle have?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3 equal sides and 3 equal angles', true],
                    ['2 equal sides and 2 equal angles', false],
                    ['3 equal sides and 0 equal angles', false],
                    ['0 equal sides and 0 equal angles', false],
                ],
                'solution' => "Step 1: Equilateral triangle = all 3 sides and all 3 angles equal.\nAnswer: 3 equal sides and 3 equal angles",
            ],
            [
                'name' => '[Board S5] Q23. What shape is formed by joining the 4 endpoints of two diameters of a circle, and when is it a square?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Always a rectangle; it is a square when the two diameters are perpendicular', true],
                    ['Always a kite; it is a square when diameters are parallel', false],
                    ['Always a pentagon', false],
                    ['Always a scalene quadrilateral', false],
                ],
                'solution' => "Step 1: Two diameters form a rectangle; perpendicular diameters form a square.\nAnswer: Always a rectangle; it is a square when the two diameters are perpendicular",
            ],
            [
                'name' => '[Board S5] Q24. In Nisha’s 3×3×3 painted cube, find the total number of cubes that have 3 faces painted and 2 faces painted.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8 + 12 = 20 cubes', true],
                    ['6 + 12 = 18 cubes', false],
                    ['8 + 6 = 14 cubes', false],
                    ['12 + 1 = 13 cubes', false],
                ],
                'solution' => "Step 1: 8 (3 faces) + 12 (2 faces) = 20 cubes.\nAnswer: 8 + 12 = 20 cubes",
            ],
            [
                'name' => '[Board S5] Q25. Write the face shape and number of faces of a dodecahedron.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['12 regular pentagons', true],
                    ['20 equilateral triangles', false],
                    ['6 squares', false],
                    ['8 equilateral triangles', false],
                ],
                'solution' => "Step 1: Dodecahedron has 12 regular pentagonal faces.\nAnswer: 12 regular pentagons",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Explain why 5 squares cannot fit together around a point without gaps or overlaps.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 squares already fill the complete space around a point (4 right angles), leaving no space for a 5th square without overlapping', true],
                    ['5 squares leave a large empty gap', false],
                    ['Squares have 3 corners only', false],
                    ['5 squares can fit if they are larger', false],
                ],
                'solution' => "Step 1: 4 right angles fill a full turn around a point.\nAnswer: 4 squares already fill the complete space around a point (4 right angles), leaving no space for a 5th square without overlapping",
            ],
            [
                'name' => '[Board S5] Q27. In the tiling patterns on page 95 and page 96, name the two pairs of shapes that tessellate together.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Page 95: Regular hexagons and equilateral triangles; Page 96: Regular octagons and squares (and squares with equilateral triangles)', true],
                    ['Page 95: Circles and pentagons; Page 96: Pentagons and octagons', false],
                    ['Page 95: Squares only; Page 96: Circles only', false],
                    ['Neither pattern tessellates', false],
                ],
                'solution' => "Step 1: Hexagons + triangles (p. 95); octagons + squares and squares + triangles (p. 96).\nAnswer: Page 95: Regular hexagons and equilateral triangles; Page 96: Regular octagons and squares (and squares with equilateral triangles)",
            ],
            [
                'name' => '[Board S5] Q28. Distinguish between a rhombus, a rectangle, and a square.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Rhombus: 4 equal sides; Rectangle: 4 right angles (opposite sides equal); Square: 4 equal sides AND 4 right angles', true],
                    ['Rhombus has 4 right angles always; Rectangle has 4 equal sides always', false],
                    ['Square has unequal sides', false],
                    ['All three have 5 sides', false],
                ],
                'solution' => "Step 1: Compare equal sides and right angles.\nAnswer: Rhombus: 4 equal sides; Rectangle: 4 right angles (opposite sides equal); Square: 4 equal sides AND 4 right angles",
            ],
            [
                'name' => '[Board S5] Q29. Describe the Circle Designs thread activity on page 101: how many points are on the circle and what is the joining sequence?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['24 points (1 to 24); join 1→11→2→12→3→13... until returning to 1', true],
                    ['12 points; join 1→2→3→4...', false],
                    ['24 points; join 1→13→2→14...', false],
                    ['10 points; join 1→5→2→6...', false],
                ],
                'solution' => "Step 1: 24 points joined by 1→11, 11→2, 2→12, etc.\nAnswer: 24 points (1 to 24); join 1→11→2→12→3→13... until returning to 1",
            ],
            [
                'name' => '[Board S5] Q30. In Cube Connections Q2(b) and Q2(c) (page 102), find how many small cubes are removed from the 4×4×4 cube (2×2 tunnels) and 5×5×5 cube (3×3 tunnels).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4×4×4: 32 cubes removed; 5×5×5: 81 cubes removed', true],
                    ['4×4×4: 24 cubes removed; 5×5×5: 54 cubes removed', false],
                    ['4×4×4: 16 cubes removed; 5×5×5: 27 cubes removed', false],
                    ['4×4×4: 32 cubes removed; 5×5×5: 44 cubes removed', false],
                ],
                'solution' => "Step 1: 4×4×4: 8 + 24 = 32 removed. 5×5×5: 27 + 54 = 81 removed.\nAnswer: 4×4×4: 32 cubes removed; 5×5×5: 81 cubes removed",
            ],
            [
                'name' => '[Board S5] Q31. In Tanu’s 7-shape puzzle (page 102), identify the shapes at positions 2, 4, 5, and 7 in the line from left to right.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Pos 2: Square; Pos 4: Triangle; Pos 5: Square; Pos 7: Hexagon', true],
                    ['Pos 2: Circle; Pos 4: Rectangle; Pos 5: Triangle; Pos 7: Square', false],
                    ['Pos 2: Rectangle; Pos 4: Square; Pos 5: Triangle; Pos 7: Hexagon', false],
                    ['Pos 2: Square; Pos 4: Square; Pos 5: Triangle; Pos 7: Circle', false],
                ],
                'solution' => "Step 1: Line = Circle(1), Square(2), Rectangle(3), Triangle(4), Square(5), Triangle(6), Hexagon(7).\nAnswer: Pos 2: Square; Pos 4: Triangle; Pos 5: Square; Pos 7: Hexagon",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Explain the weaving mat activity (page 92) and compare the Row 1–Row 2 patterns of the basic mat (page 92) with Q2 (page 93).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Basic mat uses 30×20 cm paper, 3 cm gap, 8 strips (3 cm wide) with Row 1: 1 under/1 over and Row 2: 1 over/1 under; Q2 uses Row 1: 2 over/1 under and Row 2: 2 under/1 over', true],
                    ['Both mats use 1 over, 1 under in every row', false],
                    ['Q2 uses 5 over, 5 under', false],
                    ['Basic mat uses 10 strips of 10 cm width', false],
                ],
                'solution' => "Step 1: Contrast 1-under/1-over alternating weave with 2-over/1-under weave.\nAnswer: Basic mat uses 30×20 cm paper, 3 cm gap, 8 strips (3 cm wide) with Row 1: 1 under/1 over and Row 2: 1 over/1 under; Q2 uses Row 1: 2 over/1 under and Row 2: 2 under/1 over",
            ],
            [
                'name' => '[Board S5] Q33. Nisha paints a 3×3×3 cube (27 small cubes) red on all outer faces (page 102 Q3). Show how to find the exact number of small cubes with 3, 2, 1, and 0 painted faces and verify their sum is 27.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['8 corners (3 faces) + 12 edge-middles (2 faces) + 6 face-centres (1 face) + 1 inner core (0 faces) = 27', true],
                    ['6 corners + 12 edges + 8 face-centres + 1 core = 27', false],
                    ['8 + 8 + 8 + 3 = 27', false],
                    ['12 + 8 + 6 + 1 = 27', false],
                ],
                'solution' => "Step 1: Count by position on the 3×3×3 cube: 8 + 12 + 6 + 1 = 27.\nAnswer: 8 corners (3 faces) + 12 edge-middles (2 faces) + 6 face-centres (1 face) + 1 inner core (0 faces) = 27",
            ],
            [
                'name' => '[Board S5] Q34. Complete the comparison of Icosahedron and Dodecahedron (page 103): face shape, number of faces, faces per vertex, and total edges.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Icosahedron: 20 equilateral triangles, 5 per vertex, 30 edges; Dodecahedron: 12 regular pentagons, 3 per vertex, 30 edges', true],
                    ['Icosahedron: 12 pentagons, 3 per vertex, 30 edges; Dodecahedron: 20 triangles, 5 per vertex, 30 edges', false],
                    ['Both have 20 faces and 20 edges', false],
                    ['Icosahedron: 20 triangles, 4 per vertex, 24 edges; Dodecahedron: 12 pentagons, 4 per vertex, 24 edges', false],
                ],
                'solution' => "Step 1: Icosahedron (20 triangles, 5/vertex, 30 edges); Dodecahedron (12 pentagons, 3/vertex, 30 edges).\nAnswer: Icosahedron: 20 equilateral triangles, 5 per vertex, 30 edges; Dodecahedron: 12 regular pentagons, 3 per vertex, 30 edges",
            ],
            [
                'name' => '[Board S5] Q35. Match all 7 statements from "Which Shape Am I?" (page 100) to Square, Rectangle, Rhombus, and Parallelogram, and explain why statements 3, 4, 6, and 7 each fit more than one shape.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1: Rectangle; 2: Rhombus; 3: Parallelogram & Rhombus; 4: Parallelogram & Rhombus; 5: Square; 6: Square & Rhombus; 7: Square & Rectangle (because Square is both a special Rectangle and special Rhombus)', true],
                    ['Each of the 7 statements fits only 1 shape', false],
                    ['Statement 5 fits Rectangle and Parallelogram', false],
                    ['Statement 1 fits Square only', false],
                ],
                'solution' => "Step 1: A square satisfies all properties of rectangles, rhombuses, and parallelograms; a rhombus satisfies all properties of parallelograms.\nAnswer: 1: Rectangle; 2: Rhombus; 3: Parallelogram & Rhombus; 4: Parallelogram & Rhombus; 5: Square; 6: Square & Rhombus; 7: Square & Rectangle (because Square is both a special Rectangle and special Rhombus)",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Cube Connections (Page 102 Q2):\nA 3×3×3 solid cube has 1×1 tunnels removed from each face centre, and a 5×5×5 solid cube has 3×3 tunnels removed from each face centre.\n(i) How many cubes remain in the 3×3×3 frame?\n(ii) How many cubes remain in the 5×5×5 frame?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 20 cubes remain; (ii) 44 cubes remain', true],
                    ['(i) 7 cubes remain; (ii) 81 cubes remain', false],
                    ['(i) 21 cubes remain; (ii) 44 cubes remain', false],
                    ['(i) 20 cubes remain; (ii) 54 cubes remain', false],
                ],
                'solution' => "Step 1: 27 − 7 = 20.\nStep 2: 125 − 81 = 44.\nAnswer: (i) 20 cubes remain; (ii) 44 cubes remain",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Quadrilaterals from Rhombus Pieces (Pages 97–98):\nStudents cut out 4 right-angled triangles from a rhombus and join pairs to make quadrilaterals.\n(i) What is a quadrilateral with 2 pairs of adjacent sides equal called?\n(ii) What is a quadrilateral with opposite sides equal and all angles right angles called?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Kite; (ii) Rectangle', true],
                    ['(i) Parallelogram; (ii) Kite', false],
                    ['(i) Rectangle; (ii) Rhombus', false],
                    ['(i) Scalene triangle; (ii) Square', false],
                ],
                'solution' => "Step 1: Adjacent equal pairs → Kite.\nStep 2: Opposite equal + right angles → Rectangle.\nAnswer: (i) Kite; (ii) Rectangle",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Tanu’s Shape Line (Page 102):\nTanu’s line of 7 shapes is: Circle, Square, Rectangle, Triangle, Square, Triangle, Hexagon.\n(i) Which shape is between the Rectangle and the second Square?\n(ii) Which shape is to the right of the second Triangle?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) First Triangle; (ii) Hexagon', true],
                    ['(i) Circle; (ii) Square', false],
                    ['(i) Hexagon; (ii) Rectangle', false],
                    ['(i) First Square; (ii) Circle', false],
                ],
                'solution' => "Step 1: Position 4 (between pos 3 Rectangle and pos 5 Square) is Triangle.\nStep 2: Position 7 (right of pos 6 Triangle) is Hexagon.\nAnswer: (i) First Triangle; (ii) Hexagon",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Shapes and Patterns, Board Set-5',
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
