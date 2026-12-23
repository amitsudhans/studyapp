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

class Class4MathsChapter1ShapesAroundUsBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. Which 3D shape would best model a tall cylindrical pillar or the main tower of the Qutub Minar?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cylinder models a round pillar or the tapering cylindrical storeys of the Qutub Minar.',
                'options' => [
                    ['Cylinder', true],
                    ['Sphere', false],
                    ['Triangular pyramid', false],
                    ['Flat circle', false],
                ],
            ],
            [
                'name' => 'Q2. How many faces does a hexagonal prism have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A hexagonal prism has 2 hexagonal faces and 6 rectangular side faces, making 8 faces in total.',
                'options' => [
                    ['8', true],
                    ['6', false],
                    ['7', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q3. How many faces does a triangular pyramid have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangular pyramid has 4 triangular faces.',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q4. Which solid has 6 flat faces, 12 straight edges, and 8 corners?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both a cube and a cuboid have 6 faces, 12 edges, and 8 corners.',
                'options' => [
                    ['Cube or Cuboid', true],
                    ['Triangular prism', false],
                    ['Square pyramid', false],
                    ['Pentagonal pyramid', false],
                ],
            ],
            [
                'name' => 'Q5. Which of these 3D shapes has 9 straight edges?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangular prism has 9 straight edges.',
                'options' => [
                    ['Triangular prism', true],
                    ['Square pyramid', false],
                    ['Triangular pyramid', false],
                    ['Cube', false],
                ],
            ],
            [
                'name' => 'Q6. On a standard die, the opposite faces add up to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'On a standard die, 1+6 = 7, 2+5 = 7, and 3+4 = 7.',
                'options' => [
                    ['7', true],
                    ['6', false],
                    ['8', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q7. Which net consisting of 4 triangles folds to form a triangular pyramid?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangular pyramid has 4 triangular faces, so its net is made of 4 triangles.',
                'options' => [
                    ['A net with 4 triangles', true],
                    ['A net with 6 squares', false],
                    ['A net with 1 square and 4 triangles', false],
                    ['A net with 1 rectangle and 2 circles', false],
                ],
            ],
            [
                'name' => 'Q8. Which shape has BOTH rectangular faces and triangular faces?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangular prism has 3 rectangular faces and 2 triangular faces.',
                'options' => [
                    ['Triangular prism', true],
                    ['Cube', false],
                    ['Triangular pyramid', false],
                    ['Cylinder', false],
                ],
            ],
            [
                'name' => 'Q9. What is the value of F + V − E for a square pyramid (F = 5, V = 5, E = 8)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'F + V − E = 5 + 5 − 8 = 2.',
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['1', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q10. How many angles are marked in the simple house drawing (square base with triangular roof) in the chapter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The chapter states there are 7 angles in the house drawing (4 in the square base + 3 in the triangular roof).',
                'options' => [
                    ['7 angles', true],
                    ['4 angles', false],
                    ['3 angles', false],
                    ['5 angles', false],
                ],
            ],
            [
                'name' => 'Q11. Which of the following shows an acute angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A partially opened pair of scissors (less than a right angle) shows an acute angle.',
                'options' => [
                    ['A slightly opened pair of scissors', true],
                    ['The corner of a notebook', false],
                    ['The corner of a classroom window', false],
                    ['A flat straight line', false],
                ],
            ],
            [
                'name' => 'Q12. How many acute angles are inside a capital letter V?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The two arms of V meet at 1 acute angle.',
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['3', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q13. If you push gently on one side of a triangle made with straws and clay, its shape:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangle is rigid and does not change shape when pushed.',
                'options' => [
                    ['Does not change', true],
                    ['Turns into a circle', false],
                    ['Turns into a square', false],
                    ['Becomes an obtuse-angled square', false],
                ],
            ],
            [
                'name' => 'Q14. Which 4-sided shape has 4 equal sides and 4 right angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square has 4 equal sides and 4 right angles.',
                'options' => [
                    ['Square', true],
                    ['Rhombus without right angles', false],
                    ['Trapezium', false],
                    ['Triangle', false],
                ],
            ],
            [
                'name' => 'Q15. What happens if we arrange straws of unequal lengths radiating from a centre point?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Unequal straws do not place the outer ends at equal distance from the centre, so they do not form a circle.',
                'options' => [
                    ['They do not form a circle', true],
                    ['They form a perfect circle', false],
                    ['They form a square', false],
                    ['They form a cube', false],
                ],
            ],
            [
                'name' => 'Q16. The longest line segment that passes through the centre of a circle from one edge to the other is the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The diameter passes through the centre and joins two opposite points on the border.',
                'options' => [
                    ['Diameter', true],
                    ['Radius', false],
                    ['Corner', false],
                    ['Side', false],
                ],
            ],
            [
                'name' => 'Q17. If the radius of a wheel is 14 cm, what is its diameter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Diameter = 2 × Radius = 2 × 14 cm = 28 cm.',
                'options' => [
                    ['28 cm', true],
                    ['7 cm', false],
                    ['14 cm', false],
                    ['21 cm', false],
                ],
            ],
            [
                'name' => 'Q18. A 2D polygon has 5 angles. How many sides does it have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The number of sides equals the number of angles, so it has 5 sides (a pentagon).',
                'options' => [
                    ['5 sides', true],
                    ['4 sides', false],
                    ['6 sides', false],
                    ['3 sides', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A triangular prism has 5 faces, 6 corners, and 9 edges. Reason (R): It has 2 triangular bases and 3 rectangular side faces.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains the face count of a triangular prism.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): A rectangle and a square always keep right angles when pushed if made of straws. Reason (R): Pushing a straw rectangle changes its right angles into acute and obtuse angles.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (straw rectangles/squares tilt and lose right angles when pushed), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. Name any four monuments in Delhi that Diksha visited, as mentioned in the chapter.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'India Gate, Qutub Minar, Safdarjung Tomb, Akshardham (also National Museum, Jantar Mantar, Sansad Bhawan).',
                'options' => [
                    ['India Gate, Qutub Minar, Safdarjung Tomb, Akshardham', true],
                    ['Taj Mahal, Charminar, Gateway of India, Hawa Mahal', false],
                    ['Eiffel Tower, Big Ben, India Gate, Charminar', false],
                    ['Red Fort, Victoria Memorial, Konark Temple, Sanchi Stupa', false],
                ],
            ],
            [
                'name' => 'Q22. Write the number of faces, corners, and edges of a cube, and verify F + V − E.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A cube has F = 6, V = 8, E = 12. F + V − E = 6 + 8 − 12 = 2.',
                'options' => [
                    ['F = 6, V = 8, E = 12; F + V − E = 2', true],
                    ['F = 6, V = 6, E = 12; F + V − E = 0', false],
                    ['F = 5, V = 5, E = 8; F + V − E = 2', false],
                    ['F = 8, V = 6, E = 12; F + V − E = 2', false],
                ],
            ],
            [
                'name' => 'Q23. On a standard die, what is the face opposite to 4, and what is the face opposite to 6?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Opposite to 4 is 3 (4 + 3 = 7), and opposite to 6 is 1 (6 + 1 = 7).',
                'options' => [
                    ['Opposite to 4 is 3; Opposite to 6 is 1', true],
                    ['Opposite to 4 is 5; Opposite to 6 is 2', false],
                    ['Opposite to 4 is 2; Opposite to 6 is 3', false],
                    ['Opposite to 4 is 1; Opposite to 6 is 5', false],
                ],
            ],
            [
                'name' => 'Q24. Define an acute angle and an obtuse angle in simple words.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'An acute angle is less than a right angle; an obtuse angle is more than a right angle.',
                'options' => [
                    ['Acute angle: less than a right angle; Obtuse angle: more than a right angle', true],
                    ['Acute angle: more than a right angle; Obtuse angle: less than a right angle', false],
                    ['Both are equal to a right angle', false],
                    ['Acute angle has 4 sides; Obtuse angle has 3 sides', false],
                ],
            ],
            [
                'name' => 'Q25. If a circle has a diameter of 16 cm, find its radius.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Radius = Diameter ÷ 2 = 16 ÷ 2 = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['32 cm', false],
                    ['16 cm', false],
                    ['4 cm', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Match these solids to their nets: (a) Cube, (b) Cylinder, (c) Triangular Prism, (d) Triangular Pyramid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Cube: 6 squares; (b) Cylinder: 1 rectangle + 2 circles; (c) Triangular Prism: 3 rectangles + 2 triangles; (d) Triangular Pyramid: 4 triangles.',
                'options' => [
                    ['(a) 6 squares, (b) 1 rectangle + 2 circles, (c) 3 rectangles + 2 triangles, (d) 4 triangles', true],
                    ['(a) 4 triangles, (b) 6 squares, (c) 1 rectangle + 2 circles, (d) 3 rectangles + 2 triangles', false],
                    ['(a) 1 pentagon + 5 triangles, (b) 6 squares, (c) 4 triangles, (d) 2 circles', false],
                    ['(a) 6 rectangles, (b) 4 triangles, (c) 1 square + 4 triangles, (d) 2 circles', false],
                ],
            ],
            [
                'name' => 'Q27. Identify the solid model that can be made with: (a) 12 straws and 8 clay balls, (b) 9 straws and 6 clay balls, (c) 10 straws and 6 clay balls.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Cube or Cuboid; (b) Triangular Prism; (c) Pentagonal Pyramid.',
                'options' => [
                    ['(a) Cube/Cuboid, (b) Triangular Prism, (c) Pentagonal Pyramid', true],
                    ['(a) Square Pyramid, (b) Cube, (c) Triangular Prism', false],
                    ['(a) Triangular Pyramid, (b) Pentagonal Prism, (c) Cube', false],
                    ['(a) Cone, (b) Cylinder, (c) Sphere', false],
                ],
            ],
            [
                'name' => 'Q28. Give one example of each 4-sided shape: (a) all 4 right angles, (b) 2 right angles, 1 acute angle, and 1 obtuse angle, (c) 2 acute and 2 obtuse angles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Square or Rectangle; (b) Right trapezium; (c) Parallelogram or Rhombus.',
                'options' => [
                    ['(a) Rectangle/Square, (b) Right trapezium, (c) Parallelogram/Rhombus', true],
                    ['(a) Triangle, (b) Square, (c) Pentagon', false],
                    ['(a) Parallelogram, (b) Rectangle, (c) Circle', false],
                    ['(a) Rhombus, (b) Triangle, (c) Square', false],
                ],
            ],
            [
                'name' => 'Q29. Explain how a circular piece of paper folded twice helps prove that all diameters pass through the centre and that diameter = 2 × radius.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Folding a circular paper in half in different ways produces equal creases (diameters) that all cross at one centre point. Folding a half-circle in half again shows the radius is half the diameter, so diameter = 2 × radius.',
                'options' => [
                    ['Different half-folds create equal diameter creases intersecting at the centre; folding a half again shows radius is half the diameter', true],
                    ['Folding creates a square whose side is the diameter', false],
                    ['Folding once gives a radius longer than the diameter', false],
                    ['Creases never intersect at the centre', false],
                ],
            ],
            [
                'name' => 'Q30. Look at the boat drawing in the chapter (two right-angled sail triangles above a trapezium hull). Identify the types of angles seen in the sails and the hull.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each sail triangle has 1 right angle and 2 acute angles; the slanted trapezium hull has 2 obtuse angles at the top and 2 acute angles at the bottom (or vice versa depending on orientation — specifically 2 obtuse and 2 acute angles).',
                'options' => [
                    ['Sails have right and acute angles; the trapezium hull has obtuse and acute angles', true],
                    ['Sails have only obtuse angles; the hull has 4 right angles', false],
                    ['Both sails and hull have only right angles', false],
                    ['There are no angles in the boat drawing', false],
                ],
            ],
            [
                'name' => 'Q31. Why are a square and a rectangle different from a rhombus (diamond) and a parallelogram shown on page 15?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A square and a rectangle always have 4 right angles, whereas a tilted parallelogram or rhombus has 2 acute and 2 obtuse angles.',
                'options' => [
                    ['Square and rectangle have 4 right angles, while the tilted parallelogram and rhombus have acute and obtuse angles', true],
                    ['Square and rectangle have 3 sides, while parallelogram has 5 sides', false],
                    ['Parallelogram and rhombus have 4 right angles while square does not', false],
                    ['They have curved edges', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Sort the following 3D shapes by (1) Number of flat faces (1, 2, 4, 5, 6, 8) and (2) Number of straight edges (6, 8, 9, 12): Cone, Cylinder, Triangular Pyramid, Square Pyramid, Triangular Prism, Cube, Cuboid, Hexagonal Prism.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'By flat faces: 1=Cone, 2=Cylinder, 4=Triangular Pyramid, 5=Square Pyramid & Triangular Prism, 6=Cube & Cuboid, 8=Hexagonal Prism. By straight edges: 6=Triangular Pyramid, 8=Square Pyramid, 9=Triangular Prism, 12=Cube & Cuboid.',
                'options' => [
                    ['Flat faces: 1(Cone), 2(Cylinder), 4(Tri. Pyramid), 5(Sq. Pyramid, Tri. Prism), 6(Cube, Cuboid), 8(Hex. Prism); Straight edges: 6(Tri. Pyramid), 8(Sq. Pyramid), 9(Tri. Prism), 12(Cube, Cuboid)', true],
                    ['Flat faces: 1(Sphere), 2(Cube), 4(Cone), 5(Cylinder); Straight edges: 6(Cube), 8(Tri. Prism)', false],
                    ['Flat faces: 4(Cube), 6(Tri. Pyramid); Straight edges: 12(Tri. Pyramid), 6(Cube)', false],
                    ['None of the shapes can be sorted by flat faces or straight edges', false],
                ],
            ],
            [
                'name' => 'Q33. Explain how to complete a cube on triangular dot paper starting from its front-top rhombus and vertical edge, and state how many visible faces, edges, and corners are drawn.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'From the top rhombus (diamond) on triangular dot paper, draw three parallel vertical segments downward of equal length, then connect their bottom endpoints parallel to the bottom edges of the top rhombus. A standard isometric cube drawing shows 3 visible faces, 9 visible edges, and 7 visible corners (12 edges and 8 corners in full 3D).',
                'options' => [
                    ['Draw equal vertical edges downward from the corners of the top rhombus and connect their bottoms parallel to the top edges; 3 faces, 9 edges, 7 corners are visible (6, 12, 8 in full 3D)', true],
                    ['Draw a circle around the dots and shade it; 1 face is visible', false],
                    ['Connect only 2 dots to make a line', false],
                    ['Draw 6 separate squares side by side on the dot paper', false],
                ],
            ],
            [
                'name' => 'Q34. Classify the 7 shapes in Question 6 (page 22) by their number of angles (3 angles, 4 angles, 5 angles): (a) square, (b) equilateral triangle, (c) parallelogram, (d) right triangle, (e) pentagon, (f) thin triangle, (g) rectangle. State the relationship between sides and angles.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '3 angles: (b), (d), (f). 4 angles: (a), (c), (g). 5 angles: (e). Relationship: the number of sides in each polygon equals its number of angles.',
                'options' => [
                    ['3 angles: b, d, f; 4 angles: a, c, g; 5 angles: e; Number of sides = Number of angles', true],
                    ['3 angles: a, b, c; 4 angles: d, e; 5 angles: f, g; Angles > Sides', false],
                    ['3 angles: b, d; 4 angles: a, c, e, g; 5 angles: f; Sides > Angles', false],
                    ['All shapes have 4 angles', false],
                ],
            ],
            [
                'name' => 'Q35. Describe two ways to draw a circle: (1) using a ruler (scale) and freehand dots from point A, and (2) using a compass. Explain what the centre and radius mean in both methods.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Method 1: Mark point A (centre) and use a scale to plot many dots at a fixed distance (radius) from A, then connect them smoothly. Method 2: Place the compass needle at A (centre), open the arms to the desired radius, and rotate the pencil arm completely around A. In both methods, A is the centre and the fixed distance is the radius.',
                'options' => [
                    ['Plot equidistant dots from centre A with a scale and join them, or rotate a compass needle at A with fixed opening (radius); A is centre and fixed distance is radius', true],
                    ['Draw random dots around A and connect with straight ruler lines', false],
                    ['A is on the border and radius is double the diameter', false],
                    ['Compass draws only triangles while scale draws only squares', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Net Cutting): Nitesh unfolds a cardboard gift box to study its net, and also cuts another net into 1 square and 4 triangles. Answer: (i) Which solid does 1 square and 4 triangles form? (ii) How many edges does this solid have? (iii) How many corners does this solid have?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Square pyramid. (ii) 8 edges. (iii) 5 corners.',
                'options' => [
                    ['(i) Square pyramid, (ii) 8 edges, (iii) 5 corners', true],
                    ['(i) Cube, (ii) 12 edges, (iii) 8 corners', false],
                    ['(i) Triangular prism, (ii) 9 edges, (iii) 6 corners', false],
                    ['(i) Pentagonal pyramid, (ii) 10 edges, (iii) 6 corners', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Straw Shapes Rigidity): In class, students make a triangle, a rectangle, and a pentagon using straws and clay balls. Answer: (i) Which shape stays rigid when pushed gently? (ii) What happens to the right angles of the rectangle when pushed? (iii) Does the pentagon change shape when pushed?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Triangle. (ii) They change into acute and obtuse angles. (iii) Yes, the pentagon changes shape and its angles change.',
                'options' => [
                    ['(i) Triangle, (ii) Change to acute and obtuse angles, (iii) Yes', true],
                    ['(i) Rectangle, (ii) Stay right angles, (iii) No', false],
                    ['(i) Pentagon, (ii) Become curved, (iii) No', false],
                    ['(i) Triangle, (ii) Stay right angles, (iii) No', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Cube Tower): A student builds a symmetrical cube tower shaped like an X or stepped cross (each of the 4 arms has steps of height 1, 2, 3, 4? Let us use a simpler clear case: a 3-layer tower with 1 cube on top, 2×2=4 cubes in the middle, and 3×3=9 cubes at the bottom). Answer: (i) How many cubes are in the middle layer? (ii) How many cubes are in the bottom layer? (iii) How many cubes are in the whole 3-layer tower?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 cubes. (ii) 9 cubes. (iii) 1 + 4 + 9 = 14 cubes.',
                'options' => [
                    ['(i) 4 cubes, (ii) 9 cubes, (iii) 14 cubes', true],
                    ['(i) 2 cubes, (ii) 3 cubes, (iii) 6 cubes', false],
                    ['(i) 4 cubes, (ii) 8 cubes, (iii) 13 cubes', false],
                    ['(i) 3 cubes, (ii) 9 cubes, (iii) 15 cubes', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Shapes Around Us, Board Set-3', $questions);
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
