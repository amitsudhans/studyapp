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

class Class4MathsChapter1ShapesAroundUsBoardSet1Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 4', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 1: Shapes Around Us', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1–Q18) & Assertion–Reason (Q19–Q20)
            [
                'name' => 'Q1. How many storeys and stairs does the Qutub Minar have, as mentioned in the chapter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The Qutub Minar has 5 storeys and 379 stairs.',
                'options' => [
                    ['5 storeys and 379 stairs', true],
                    ['4 storeys and 279 stairs', false],
                    ['6 storeys and 350 stairs', false],
                    ['5 storeys and 179 stairs', false],
                ],
            ],
            [
                'name' => 'Q2. What is common to clay bricks, stone blocks, concrete blocks, and hollow blocks used in buildings?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All these bricks and blocks have a cuboid shape with 6 flat rectangular faces.',
                'options' => [
                    ['They are all cuboid-shaped with flat rectangular faces', true],
                    ['They are all spheres with curved faces', false],
                    ['They all have circular bases', false],
                    ['They all have only 3 faces', false],
                ],
            ],
            [
                'name' => 'Q3. When Diksha folds open and flattens a box, what is the flat shape called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A flattened open 3D box that folds back into the solid is called its net.',
                'options' => [
                    ['Net', true],
                    ['Radius', false],
                    ['Diameter', false],
                    ['Angle', false],
                ],
            ],
            [
                'name' => 'Q4. What shape of face is common to all prisms (such as triangular, square, and hexagonal prisms)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All prisms have rectangular side faces (or squares in a cube).',
                'options' => [
                    ['Rectangle', true],
                    ['Circle', false],
                    ['Pentagon', false],
                    ['Oval', false],
                ],
            ],
            [
                'name' => 'Q5. What shape of face is common to all pyramids (triangular, square, and pentagonal pyramids)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All pyramids have triangular side faces meeting at a single point.',
                'options' => [
                    ['Triangle', true],
                    ['Rectangle', false],
                    ['Circle', false],
                    ['Hexagon', false],
                ],
            ],
            [
                'name' => 'Q6. How many faces (F), corners (V), and edges (E) does a cube have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cube has 6 faces, 8 corners (vertices), and 12 edges.',
                'options' => [
                    ['F = 6, V = 8, E = 12', true],
                    ['F = 6, V = 6, E = 12', false],
                    ['F = 8, V = 6, E = 12', false],
                    ['F = 5, V = 5, E = 8', false],
                ],
            ],
            [
                'name' => 'Q7. On a standard die, the face numbered 6 is opposite to 1. Which face is opposite to the face numbered 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Opposite faces on a standard die add up to 7, so 7 − 2 = 5.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q8. Which 3D shape has 1 curved face and NO edges or corners?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A sphere has 1 curved face, 0 edges, and 0 corners.',
                'options' => [
                    ['Sphere', true],
                    ['Cone', false],
                    ['Cylinder', false],
                    ['Cube', false],
                ],
            ],
            [
                'name' => 'Q9. Which 3D shape has 2 flat faces, 1 curved face, and 2 edges, with no corners?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cylinder has 2 circular flat faces, 1 curved face, 2 circular edges, and 0 corners.',
                'options' => [
                    ['Cylinder', true],
                    ['Cone', false],
                    ['Square Pyramid', false],
                    ['Triangular Prism', false],
                ],
            ],
            [
                'name' => 'Q10. Nitesh cuts up a net into 1 pentagon and 5 triangles. Which solid does this net make?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A base of 1 pentagon and 5 triangular faces form a pentagonal pyramid.',
                'options' => [
                    ['Pentagonal pyramid', true],
                    ['Triangular pyramid', false],
                    ['Square pyramid', false],
                    ['Hexagonal prism', false],
                ],
            ],
            [
                'name' => 'Q11. When two lines meet at a point, what do they create?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When two lines meet at a point, they create an angle.',
                'options' => [
                    ['An angle', true],
                    ['A sphere', false],
                    ['A net', false],
                    ['A diameter', false],
                ],
            ],
            [
                'name' => 'Q12. An angle that is smaller (less) than a right angle is called an:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Angles less than a right angle are called acute angles.',
                'options' => [
                    ['Acute angle', true],
                    ['Obtuse angle', false],
                    ['Right angle', false],
                    ['Straight angle', false],
                ],
            ],
            [
                'name' => 'Q13. Which straw-and-clay shape is the most rigid and does NOT change its shape when pushed gently?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangle is the most rigid shape because it does not change shape when pushed.',
                'options' => [
                    ['Triangle', true],
                    ['Rectangle', false],
                    ['Square', false],
                    ['Pentagon', false],
                ],
            ],
            [
                'name' => 'Q14. When you push one side of a straw rectangle gently, its right angles change into:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Pushing a straw rectangle tilts it, turning its right angles into acute and obtuse angles.',
                'options' => [
                    ['Acute and obtuse angles', true],
                    ['Only right angles', false],
                    ['Circles', false],
                    ['No angles', false],
                ],
            ],
            [
                'name' => 'Q15. The line segment from the centre of a circle to its border is called the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The distance from the centre to the border of a circle is its radius.',
                'options' => [
                    ['Radius', true],
                    ['Diameter', false],
                    ['Angle', false],
                    ['Edge', false],
                ],
            ],
            [
                'name' => 'Q16. If the radius of a circle is 6 cm, what is the length of its diameter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The diameter is double the radius: 2 × 6 cm = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['3 cm', false],
                    ['6 cm', false],
                    ['18 cm', false],
                ],
            ],
            [
                'name' => 'Q17. What is the minimum number of matchsticks needed to make 2 triangles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By sharing one common side, 5 matchsticks can form 2 triangles.',
                'options' => [
                    ['5 matchsticks', true],
                    ['3 matchsticks', false],
                    ['4 matchsticks', false],
                    ['8 matchsticks', false],
                ],
            ],
            [
                'name' => 'Q18. In any closed 2D polygon (like a triangle, square, or pentagon), how is the number of sides related to the number of angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The number of sides is always equal to the number of angles.',
                'options' => [
                    ['Number of sides equals number of angles', true],
                    ['Number of sides is always double the angles', false],
                    ['Number of sides is 1 less than angles', false],
                    ['There is no relation', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A cube is also called a square prism. Reason (R): A cube has two opposite square faces and four square/rectangular side faces.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains why a cube is a square prism.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): All diameters of a circle have the same length. Reason (R): Every diameter passes through the centre and connects two opposite points on the border.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R is the correct explanation of A.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Define the net of a 3D box.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A net is a flat 2D pattern obtained by folding open and flattening a 3D box; folding it along the creases forms the box again.',
                'options' => [
                    ['A flat 2D shape formed by opening and flattening a 3D box that folds back into the box', true],
                    ['A 3D ball with no flat faces', false],
                    ['A line connecting two corners of a square', false],
                    ['A tool used to draw circles', false],
                ],
            ],
            [
                'name' => 'Q22. Write the number of faces (F), corners (V), and edges (E) of a triangular pyramid, and calculate F + V − E.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A triangular pyramid has F = 4, V = 4, E = 6. Therefore, F + V − E = 4 + 4 − 6 = 2.',
                'options' => [
                    ['F = 4, V = 4, E = 6; F + V − E = 2', true],
                    ['F = 5, V = 5, E = 8; F + V − E = 2', false],
                    ['F = 4, V = 6, E = 6; F + V − E = 4', false],
                    ['F = 5, V = 6, E = 9; F + V − E = 2', false],
                ],
            ],
            [
                'name' => 'Q23. On a standard die (1 opposite 6, 2 opposite 5, 3 opposite 4), which faces share a common edge with face 1, and which face has no common edge with face 1?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Faces 2, 3, 4, and 5 share common edges with face 1; face 6 (the opposite face) has no common edge with face 1.',
                'options' => [
                    ['Common edge: faces 2, 3, 4, 5; No common edge: face 6', true],
                    ['Common edge: face 6 only; No common edge: faces 2, 3, 4, 5', false],
                    ['Common edge: faces 2, 4, 6; No common edge: face 5', false],
                    ['Common edge: faces 1, 2, 3; No common edge: face 4', false],
                ],
            ],
            [
                'name' => 'Q24. Identify the types of angles seen in the capital letter V and capital letter Z.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Letter V has 1 acute angle at the bottom vertex, and letter Z has 2 acute angles at its two corners.',
                'options' => [
                    ['Letter V has 1 acute angle; Letter Z has 2 acute angles', true],
                    ['Letter V has 1 right angle; Letter Z has 2 obtuse angles', false],
                    ['Letter V has 2 obtuse angles; Letter Z has 1 right angle', false],
                    ['Both letters have only right angles', false],
                ],
            ],
            [
                'name' => 'Q25. What is the relationship between the diameter and the radius of a circle?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'The diameter of a circle is double (2 times) the length of its radius (Diameter = 2 × Radius).',
                'options' => [
                    ['Diameter is double (2 times) the radius', true],
                    ['Diameter is half the radius', false],
                    ['Diameter is equal to the radius', false],
                    ['Diameter is three times the radius', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Distinguish between a prism and a pyramid with one example of each.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A prism has two identical opposite base faces and rectangular side faces (e.g., triangular prism). A pyramid has one base and triangular side faces meeting at a single point (e.g., square pyramid).',
                'options' => [
                    ['Prism: 2 identical bases + rectangular sides (e.g., triangular prism); Pyramid: 1 base + triangular sides meeting at a point (e.g., square pyramid)', true],
                    ['Prism: 1 base + triangular sides; Pyramid: 2 identical bases + circular sides', false],
                    ['Both have only curved faces and no flat faces', false],
                    ['Prism has no edges; Pyramid has 12 edges always', false],
                ],
            ],
            [
                'name' => 'Q27. Calculate F + V − E for (i) a cuboid and (ii) a square pyramid. What pattern do you notice?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) Cuboid: F=6, V=8, E=12 → 6+8−12 = 2. (ii) Square pyramid: F=5, V=5, E=8 → 5+5−8 = 2. In both cases, F + V − E equals 2.',
                'options' => [
                    ['(i) 6 + 8 − 12 = 2, (ii) 5 + 5 − 8 = 2; F + V − E is always 2', true],
                    ['(i) 6 + 8 − 12 = 4, (ii) 5 + 5 − 8 = 3; values differ', false],
                    ['(i) 6 + 6 − 12 = 0, (ii) 5 + 4 − 8 = 1; values increase', false],
                    ['(i) 8 + 12 − 6 = 14, (ii) 5 + 8 − 5 = 8', false],
                ],
            ],
            [
                'name' => 'Q28. Identify the 3D shapes from these descriptions: (a) 5 faces, 5 corners, 8 edges (1 square + 4 triangles); (b) 1 flat face, 1 curved face, 1 edge; (c) 5 faces, 6 corners, 9 edges (2 triangles).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Square pyramid, (b) Cone, (c) Triangular prism.',
                'options' => [
                    ['(a) Square pyramid, (b) Cone, (c) Triangular prism', true],
                    ['(a) Triangular pyramid, (b) Cylinder, (c) Cube', false],
                    ['(a) Cube, (b) Sphere, (c) Square pyramid', false],
                    ['(a) Pentagonal pyramid, (b) Cone, (c) Cuboid', false],
                ],
            ],
            [
                'name' => 'Q29. Explain how you can make a right-angle checker using a piece of paper and name two classroom objects that have right angles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Fold a piece of paper once to get a straight edge, then fold it a second time so the straight edge aligns with itself; the corner formed is a right angle. Examples: book, window.',
                'options' => [
                    ['Fold paper in half and fold again aligning the straight edge to form a 90° corner; examples: book, window', true],
                    ['Roll paper into a tube; examples: ball, globe', false],
                    ['Cut paper into a circle; examples: wheel, coin', false],
                    ['Fold paper three times randomly; examples: cone, cylinder', false],
                ],
            ],
            [
                'name' => 'Q30. Why are triangles used in structures like bridges or towers instead of rectangles? Explain using the straw-and-clay activity.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'When pushed, a straw rectangle tilts and changes its angles, whereas a straw triangle does not change shape. Thus triangles provide rigidity and strength.',
                'options' => [
                    ['A triangle is rigid and does not change shape when pushed, whereas a rectangle tilts and changes angles', true],
                    ['A rectangle is more rigid than a triangle', false],
                    ['Triangles have right angles only while rectangles have no angles', false],
                    ['Triangles have curved edges that bend easily', false],
                ],
            ],
            [
                'name' => 'Q31. In the straw circle activity, why must all straws from the centre have equal length? What happens if unequal straws are used?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Every point on a circle is at an equal distance (the radius) from the centre. Using unequal straws produces an irregular wavy shape, not a circle.',
                'options' => [
                    ['Equal straws keep every border point equidistant from the centre; unequal straws form an uneven/non-circular shape', true],
                    ['Equal straws form a square; unequal straws form a perfect circle', false],
                    ['Equal straws make a triangle; unequal straws make a cube', false],
                    ['Length of straws does not affect the circle shape', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Complete the properties for all five solids: (1) Cube, (2) Cuboid, (3) Triangular Pyramid, (4) Square Pyramid, (5) Triangular Prism — giving (F, V, E) and verifying F + V − E for each.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Cube (6,8,12)→2; Cuboid (6,8,12)→2; Triangular Pyramid (4,4,6)→2; Square Pyramid (5,5,8)→2; Triangular Prism (5,6,9)→2.',
                'options' => [
                    ['Cube (6,8,12), Cuboid (6,8,12), Tri. Pyramid (4,4,6), Sq. Pyramid (5,5,8), Tri. Prism (5,6,9); all give F+V−E = 2', true],
                    ['Cube (6,8,12), Cuboid (6,8,12), Tri. Pyramid (3,4,6), Sq. Pyramid (5,4,8), Tri. Prism (5,6,8); F+V−E varies', false],
                    ['Cube (6,6,12), Cuboid (6,6,12), Tri. Pyramid (4,4,4), Sq. Pyramid (4,5,8), Tri. Prism (6,6,9); all give 0', false],
                    ['Cube (8,6,12), Cuboid (8,6,12), Tri. Pyramid (4,4,6), Sq. Pyramid (5,5,8), Tri. Prism (6,5,9); all give 2', false],
                ],
            ],
            [
                'name' => 'Q33. Sort the following 3D shapes into a Venn diagram with Circle A = "Shapes with rectangular faces" and Circle B = "Shapes with triangular faces": Cube, Cuboid, Triangular Prism, Triangular Pyramid, Square Pyramid.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Only A (rectangular faces): Cube (square/special rectangle), Cuboid. Only B (triangular faces): Triangular Pyramid. Both A and B (intersection): Triangular Prism (3 rectangles + 2 triangles). Note: Square Pyramid has 1 square + 4 triangles (if square is treated as special rectangle, it sits in Both; otherwise only B).',
                'options' => [
                    ['Only A: Cube, Cuboid; Only B: Triangular Pyramid; Both A & B: Triangular Prism (and Square Pyramid if square is counted as rectangle)', true],
                    ['Only A: Triangular Pyramid; Only B: Cube, Cuboid; Both A & B: Sphere', false],
                    ['Only A: Cone, Cylinder; Only B: Cube; Both A & B: Cuboid', false],
                    ['All five shapes belong only in Circle A', false],
                ],
            ],
            [
                'name' => 'Q34. Describe how to draw a circle using a ruler (scale) and a point A, and also explain how folding a circular paper twice helps you find its centre, diameter, and radius.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Mark point A (centre) and plot many points at the same distance from A using a scale, then join them smoothly to get a circle. Folding a circular paper in half gives a diameter; folding it in half again creates two intersecting diameters whose meeting point is the centre, and half of a diameter is the radius.',
                'options' => [
                    ['Plot points equidistant from A and join them; folding circular paper twice creates intersecting diameters meeting at the centre, with half a diameter equal to the radius', true],
                    ['Plot points at random distances from A; folding paper once gives the radius only', false],
                    ['Draw four straight equal sides around A; folding gives a square', false],
                    ['Join only three points around A; the longest side is the radius', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to classify 4-sided shapes based on their angles by giving examples of shapes that have: (a) 4 right angles, (b) 2 obtuse and 2 acute angles, (c) 2 right, 1 acute, and 1 obtuse angle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Square and rectangle have 4 right angles. (b) Parallelogram or rhombus (tilted rectangle/square) has 2 obtuse and 2 acute angles. (c) A right trapezium has 2 right angles, 1 acute angle, and 1 obtuse angle.',
                'options' => [
                    ['(a) Square/Rectangle; (b) Parallelogram/Rhombus; (c) Right trapezium', true],
                    ['(a) Triangle; (b) Circle; (c) Cube', false],
                    ['(a) Pentagon; (b) Square; (c) Equilateral triangle', false],
                    ['(a) Rhombus; (b) Rectangle; (c) Sphere', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Model Making with Straws): Riya builds polyhedron models using straws (edges) and clay balls (corners). She has kits with: Kit X (12 straws, 8 clay balls), Kit Y (9 straws, 6 clay balls), Kit Z (15 straws, 10 clay balls). Identify the 3D shapes she can make with (i) Kit X, (ii) Kit Y, and (iii) Kit Z.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12 edges, 8 corners = Cube or Cuboid. (ii) 9 edges, 6 corners = Triangular Prism. (iii) 15 edges, 10 corners = Pentagonal Prism.',
                'options' => [
                    ['(i) Cube/Cuboid, (ii) Triangular Prism, (iii) Pentagonal Prism', true],
                    ['(i) Square Pyramid, (ii) Triangular Pyramid, (iii) Cube', false],
                    ['(i) Triangular Prism, (ii) Cube, (iii) Square Pyramid', false],
                    ['(i) Sphere, (ii) Cone, (iii) Cylinder', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Wheel Comparison): A bicycle shop displays four circular wheels A, B, C, and D. Wheel C has the largest circle (diameter 70 cm) and Wheel D has the smallest circle (diameter 36 cm). Answer: (i) What shape do all wheels look like? (ii) What is the radius of Wheel C? (iii) Which wheel has the shortest radius?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Circle. (ii) Radius = 70 ÷ 2 = 35 cm. (iii) Wheel D has the shortest diameter (36 cm), so it has the shortest radius (18 cm).',
                'options' => [
                    ['(i) Circle, (ii) 35 cm, (iii) Wheel D', true],
                    ['(i) Square, (ii) 140 cm, (iii) Wheel C', false],
                    ['(i) Circle, (ii) 70 cm, (iii) Wheel C', false],
                    ['(i) Oval, (ii) 35 cm, (iii) Wheel A', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Angles in a House Drawing): Diksha draws a simple house with a square base (4 corners) and a triangular roof on top (3 corners). In the drawing, there are 7 marked angles. Answer: (i) What kind of angles are at the bottom corners of the square wall? (ii) What kind of angle is at the top peak of an equilateral/acute roof? (iii) If the roof is pushed like a straw triangle, does it change shape easily?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Right angles. (ii) Acute angle. (iii) No, a triangle is rigid and does not change shape easily when pushed.',
                'options' => [
                    ['(i) Right angles, (ii) Acute angle, (iii) No, triangles are rigid', true],
                    ['(i) Obtuse angles, (ii) Right angle, (iii) Yes, triangles bend easily', false],
                    ['(i) Acute angles, (ii) Obtuse angle, (iii) Yes, like a square', false],
                    ['(i) Right angles, (ii) Right angle, (iii) Yes, always', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Shapes Around Us, Board Set-1', $questions);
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
                ['name' => $examName, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                ['syllabus_id' => $syllabus->id, 'standard_id' => $standard->id, 'type' => 1, 'duration' => 180, 'status' => 1, 'created_by' => $admin->id, 'total_mark' => 80]
            );

            $questionSync = [];
            foreach ($questionsData as $qData) {
                $question = Question::updateOrCreate(
                    ['name' => $qData['name'], 'standard_id' => $standard->id, 'subject_id' => $subject->id, 'chapter_id' => $chapter->id],
                    ['description' => $qData['description'], 'type' => 1, 'marks' => $qData['marks'], 'status' => 1, 'created_by' => $admin->id, 'solution' => $qData['solution']]
                );

                $options = $qData['options'];
                if (empty($qData['preserve_order'])) {
                    shuffle($options);
                }

                $question->answers()->delete();
                foreach ($options as [$optText, $isCorrect]) {
                    Answer::create(['question_id' => $question->id, 'name' => $optText, 'is_correct' => $isCorrect ? 1 : 0, 'status' => 1]);
                }

                $questionSync[$question->id] = ['status' => 1];
            }

            $exam->questions()->sync($questionSync);
            $exam->standards()->sync([$standard->id => ['status' => 1]]);
            $exam->recalculateTotalMarks();
        });
    }
}
