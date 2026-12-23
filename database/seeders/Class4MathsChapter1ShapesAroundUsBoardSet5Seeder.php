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

class Class4MathsChapter1ShapesAroundUsBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. Which shape is used at the very start of the chapter (page 3) by weaving paper strips together?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Activity 1 on page 3 asks students to make a sphere-like shape with paper strips.',
                'options' => [
                    ['Sphere-like shape', true],
                    ['Triangular prism', false],
                    ['Cube', false],
                    ['Square pyramid', false],
                ],
            ],
            [
                'name' => 'Q2. How many rectangular faces does a triangular prism have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangular prism has 3 rectangular side faces and 2 triangular opposite faces.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q3. How many triangular faces does a pentagonal pyramid have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A pentagonal pyramid has 1 pentagonal base and 5 triangular side faces.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q4. Which 3D shape has 8 straight edges?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square pyramid has 4 base edges and 4 slant edges, totalling 8 straight edges.',
                'options' => [
                    ['Square pyramid', true],
                    ['Triangular pyramid', false],
                    ['Triangular prism', false],
                    ['Cube', false],
                ],
            ],
            [
                'name' => 'Q5. Which 3D shape has 4 flat faces, 4 corners, and 6 edges?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangular pyramid has 4 triangular faces, 4 corners, and 6 edges.',
                'options' => [
                    ['Triangular pyramid', true],
                    ['Square pyramid', false],
                    ['Triangular prism', false],
                    ['Cuboid', false],
                ],
            ],
            [
                'name' => 'Q6. On a standard die, which face has NO common edge with face 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The opposite face (7 − 5 = 2) has no common edge with face 5.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q7. Which shape has 1 flat circular face and 1 curved face?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cone has 1 flat circular face and 1 curved face.',
                'options' => [
                    ['Cone', true],
                    ['Cylinder', false],
                    ['Sphere', false],
                    ['Cube', false],
                ],
            ],
            [
                'name' => 'Q8. Which of these 3D shapes has 12 straight edges?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both a cube and a cuboid have 12 straight edges.',
                'options' => [
                    ['Cube or Cuboid', true],
                    ['Triangular prism', false],
                    ['Square pyramid', false],
                    ['Pentagonal pyramid', false],
                ],
            ],
            [
                'name' => 'Q9. What is F + V − E for a cuboid (F = 6, V = 8, E = 12)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'F + V − E = 6 + 8 − 12 = 2.',
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['0', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q10. What kind of angle is formed at each corner of a square or rectangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Squares and rectangles have 4 right angles.',
                'options' => [
                    ['Right angle', true],
                    ['Acute angle', false],
                    ['Obtuse angle', false],
                    ['Curved angle', false],
                ],
            ],
            [
                'name' => 'Q11. Which angle is larger than a right angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'An obtuse angle is larger (more) than a right angle.',
                'options' => [
                    ['Obtuse angle', true],
                    ['Acute angle', false],
                    ['Right angle', false],
                    ['Half-right angle', false],
                ],
            ],
            [
                'name' => 'Q12. How many acute angles are inside the top triangle of the capital letter A?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The top triangle of letter A contains 3 acute angles.',
                'options' => [
                    ['3', true],
                    ['1', false],
                    ['2', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q13. Which straw shape does NOT change its shape when you push one side gently?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangle is rigid and does not change shape when pushed.',
                'options' => [
                    ['Triangle', true],
                    ['Square', false],
                    ['Rectangle', false],
                    ['Pentagon', false],
                ],
            ],
            [
                'name' => 'Q14. When you push a straw pentagon on one side, what happens to its angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Pushing a straw pentagon changes its shape and alters its angles.',
                'options' => [
                    ['Its angles change', true],
                    ['All angles become right angles', false],
                    ['Its angles never change', false],
                    ['It becomes a triangle', false],
                ],
            ],
            [
                'name' => 'Q15. In the straw circle picture (page 16), the lengths of all the straws from the centre are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All straws radiating from the centre of a circle must be equal in length.',
                'options' => [
                    ['Equal', true],
                    ['Unequal', false],
                    ['Zero', false],
                    ['Increasing one by one', false],
                ],
            ],
            [
                'name' => 'Q16. The radius of a circle is always _____ of its diameter.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Radius is half of the diameter (Diameter = 2 × Radius).',
                'options' => [
                    ['Half', true],
                    ['Double', false],
                    ['Equal to', false],
                    ['Four times', false],
                ],
            ],
            [
                'name' => 'Q17. If the diameter of a circular clock is 24 cm, what is its radius?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Radius = 24 ÷ 2 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['48 cm', false],
                    ['24 cm', false],
                    ['6 cm', false],
                ],
            ],
            [
                'name' => 'Q18. If a 2D shape has 8 sides, how many angles does it have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A polygon has the same number of sides and angles, so 8 sides means 8 angles.',
                'options' => [
                    ['8 angles', true],
                    ['4 angles', false],
                    ['6 angles', false],
                    ['10 angles', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Every square is a special case of a rectangle. Reason (R): A square has 4 right angles just like a rectangle, with all 4 sides equal.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains why a square is a special rectangle.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): A triangular pyramid has 4 faces, 4 corners, and 6 edges, so F + V − E = 2. Reason (R): All 4 faces of a triangular pyramid are triangles.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, though R describes the face shape rather than proving Euler\'s formula F + V − E = 2.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', true],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. State the number of faces, corners, and edges of a triangular prism, and calculate F + V − E.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A triangular prism has F = 5, V = 6, E = 9. F + V − E = 5 + 6 − 9 = 2.',
                'options' => [
                    ['F = 5, V = 6, E = 9; F + V − E = 2', true],
                    ['F = 5, V = 5, E = 8; F + V − E = 2', false],
                    ['F = 6, V = 8, E = 12; F + V − E = 2', false],
                    ['F = 4, V = 4, E = 6; F + V − E = 2', false],
                ],
            ],
            [
                'name' => 'Q22. Which solid has 1 flat face, 1 curved face, and 1 edge? Name one everyday object with this shape.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Cone. Everyday example: ice-cream cone or birthday party cap.',
                'options' => [
                    ['Cone (e.g., ice-cream cone / party cap)', true],
                    ['Cylinder (e.g., water bottle)', false],
                    ['Sphere (e.g., football)', false],
                    ['Cube (e.g., die)', false],
                ],
            ],
            [
                'name' => 'Q23. Name two everyday objects that have right angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Examples: book, window, door, blackboard.',
                'options' => [
                    ['Book and window', true],
                    ['Football and coin', false],
                    ['Ice-cream cone and orange', false],
                    ['Wheel and ring', false],
                ],
            ],
            [
                'name' => 'Q24. If the radius of a circle is 11 cm, what is its diameter?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Diameter = 2 × 11 cm = 22 cm.',
                'options' => [
                    ['22 cm', true],
                    ['5.5 cm', false],
                    ['11 cm', false],
                    ['33 cm', false],
                ],
            ],
            [
                'name' => 'Q25. How many triangles can be made using 5 matchsticks? Explain how.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 triangles can be made with 5 matchsticks by letting the two triangles share 1 common middle matchstick.',
                'options' => [
                    ['2 triangles, by sharing 1 common side', true],
                    ['3 triangles, without sharing any side', false],
                    ['1 triangle with 5 sides', false],
                    ['4 triangles, by breaking matchsticks', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. Write the difference between a cube and a cuboid, and state how many faces, edges, and corners each has.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A cube has 6 square faces of equal size, while a cuboid has 6 rectangular faces (opposite faces equal). Both have 6 faces, 12 edges, and 8 corners.',
                'options' => [
                    ['Cube has 6 equal square faces; Cuboid has 6 rectangular faces; both have 6 faces, 12 edges, 8 corners', true],
                    ['Cube has 4 faces and Cuboid has 8 faces', false],
                    ['Cube has curved edges and Cuboid has straight edges', false],
                    ['Cube is a pyramid and Cuboid is a cone', false],
                ],
            ],
            [
                'name' => 'Q27. Identify the shapes from these descriptions: (a) 6 faces, 12 edges, 8 corners; (b) 1 curved face, 0 edges, 0 corners; (c) 2 flat faces, 1 curved face, 2 edges, 0 corners.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Cube or Cuboid; (b) Sphere; (c) Cylinder.',
                'options' => [
                    ['(a) Cube/Cuboid, (b) Sphere, (c) Cylinder', true],
                    ['(a) Square pyramid, (b) Cone, (c) Sphere', false],
                    ['(a) Triangular prism, (b) Cylinder, (c) Cone', false],
                    ['(a) Cube, (b) Cuboid, (c) Pyramid', false],
                ],
            ],
            [
                'name' => 'Q28. Describe what happens to the angles of a straw rectangle when you push one of its vertical sides gently.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The rectangle tilts into a parallelogram: two opposite right angles become acute angles and the other two become obtuse angles.',
                'options' => [
                    ['It tilts into a parallelogram; 2 angles become acute and 2 become obtuse', true],
                    ['All 4 angles remain right angles', false],
                    ['All 4 angles become acute angles', false],
                    ['It breaks into two triangles', false],
                ],
            ],
            [
                'name' => 'Q29. Explain how to find the centre, radius, and diameter of a circular paper cutout without using a compass.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Fold the circle in half two different ways and crease well. The two creases are diameters, their intersection point is the centre, and the distance from the centre to the border is the radius.',
                'options' => [
                    ['Fold the circle in half in two different ways; creases are diameters, their intersection is the centre, and centre-to-border is the radius', true],
                    ['Fold the circle into a square; the corners are the centre', false],
                    ['Measure only the outer edge with a thread; that is the radius', false],
                    ['It cannot be found without a compass', false],
                ],
            ],
            [
                'name' => 'Q30. Look at the 2D shapes in Question 9 (page 23) and name a shape type that has: (a) 4 right angles, (b) 2 obtuse and 2 acute angles, (c) 2 right angles, 1 acute, and 1 obtuse angle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Rectangle or Square; (b) Parallelogram or Rhombus; (c) Right trapezium.',
                'options' => [
                    ['(a) Square/Rectangle, (b) Parallelogram/Rhombus, (c) Right trapezium', true],
                    ['(a) Triangle, (b) Circle, (c) Square', false],
                    ['(a) Pentagon, (b) Hexagon, (c) Rectangle', false],
                    ['(a) Rhombus, (b) Rectangle, (c) Triangle', false],
                ],
            ],
            [
                'name' => 'Q31. In the "Build with Cubes" activity (page 7), Model A is built from 2 layers: a bottom L-shape of 4 cubes (or 2×2=4) and a top row of 2 cubes on one side? Let us count Model A clearly: 2 columns of height 2 (4 cubes) + 1 column of height 2 (2 cubes)? Look at Fig. A: front-left 2 cubes high, front-right 1 cube high, back 2 cubes high: total 6 cubes (or 2×2×2 minus 2 = 6 cubes). If a student builds a 2×2×2 block (8 cubes) and removes 2 corner cubes, how many cubes remain?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '8 − 2 = 6 unit cubes remain.',
                'options' => [
                    ['6 cubes', true],
                    ['4 cubes', false],
                    ['8 cubes', false],
                    ['10 cubes', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Explain what a net is, name the shapes needed to build nets for (a) Cube, (b) Cuboid, (c) Triangular Prism, (d) Square Pyramid, and (e) Cylinder.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A net is a flat 2D pattern that folds into a 3D solid. (a) Cube: 6 squares; (b) Cuboid: 6 rectangles; (c) Triangular Prism: 3 rectangles + 2 triangles; (d) Square Pyramid: 1 square + 4 triangles; (e) Cylinder: 1 rectangle + 2 circles.',
                'options' => [
                    ['Net = flat foldable 2D layout; (a) 6 squares, (b) 6 rectangles, (c) 3 rectangles + 2 triangles, (d) 1 square + 4 triangles, (e) 1 rectangle + 2 circles', true],
                    ['Net = solid wooden block; (a) 4 squares, (b) 4 triangles, (c) 2 circles, (d) 6 squares, (e) 1 triangle', false],
                    ['(a) 6 triangles, (b) 6 circles, (c) 5 squares, (d) 4 circles, (e) 2 squares', false],
                    ['Only a cube has a net; other shapes do not', false],
                ],
            ],
            [
                'name' => 'Q33. Describe how to check whether a net can fold into a closed cube (e.g., Net A vs Net D on page 9) and why Nitesh\'s pieces (1 pentagon + 5 triangles) form a pentagonal pyramid.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A cube net must have 6 connected squares arranged so that when folded along edges, no two squares overlap on the same face (Net A folds cleanly into a cube). Nitesh\'s 1 pentagon forms the base and the 5 triangles fold up to meet at one point, forming a pentagonal pyramid.',
                'options' => [
                    ['A cube net needs 6 squares that fold without overlapping faces; 1 pentagon base + 5 triangles fold up to a single point to form a pentagonal pyramid', true],
                    ['Any 6 random squares always fold into a cube; 1 pentagon + 5 triangles make a cube', false],
                    ['A cube net needs 5 squares; Nitesh\'s pieces make a hexagonal prism', false],
                    ['Overlapping squares make a stronger cube', false],
                ],
            ],
            [
                'name' => 'Q34. Compare right angles, acute angles, and obtuse angles with examples from everyday objects and capital letters (such as L, V, A, Z).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Right angle: exact square corner (book corner, letter L). Acute angle: less than a right angle (open scissors, letter V, letter Z, top of letter A). Obtuse angle: more than a right angle (wide-open book/laptop, lower angles under crossbar of letter A).',
                'options' => [
                    ['Right: square corner (book, L); Acute: < right angle (scissors, V, Z, top of A); Obtuse: > right angle (wide-open laptop, under A crossbar)', true],
                    ['Right: letter V; Acute: book corner; Obtuse: letter L', false],
                    ['All letters L, V, A, Z have only right angles', false],
                    ['Acute is > right angle and obtuse is < right angle', false],
                ],
            ],
            [
                'name' => 'Q35. Explain why a triangle is the most rigid shape, how a square relates to a rectangle, and why a polygon\'s number of sides always equals its number of angles.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A triangle cannot change shape when pushed because its three side lengths lock its three angles. A square is a special rectangle with 4 right angles and all 4 sides equal. In any closed polygon, each pair of adjacent sides meets at one corner (angle), so the number of sides equals the number of angles.',
                'options' => [
                    ['Triangle is rigid because side lengths lock its angles; square is a special rectangle with 4 equal sides and 4 right angles; each adjacent pair of sides forms one angle so sides = angles', true],
                    ['Square is rigid and triangle tilts; rectangle has 3 right angles; sides = 2 × angles', false],
                    ['Triangle has 4 angles; square has no right angles', false],
                    ['Number of sides is always 1 more than number of angles', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Sports Ground Markings): A coach draws a circular running track with centre A using a rope of length 14 metres tied to a peg at A. Answer: (i) What does the 14 m rope represent? (ii) What is the full diameter across the circular track? (iii) If a shorter rope of 7 m is used instead, what will be the new diameter?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Radius (14 m). (ii) Diameter = 2 × 14 = 28 m. (iii) New diameter = 2 × 7 = 14 m.',
                'options' => [
                    ['(i) Radius, (ii) 28 m, (iii) 14 m', true],
                    ['(i) Diameter, (ii) 7 m, (iii) 3.5 m', false],
                    ['(i) Radius, (ii) 14 m, (iii) 28 m', false],
                    ['(i) Edge, (ii) 42 m, (iii) 21 m', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Classroom Shape Hunt): Students inspect a chalk box (cuboid), a globe (sphere), a party cap (cone), and a chalk stick (cylinder). Answer: (i) Which object has NO edges and NO corners? (ii) Which object has 6 flat rectangular faces? (iii) Which object has 2 flat circular faces and 1 curved face?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Globe (sphere). (ii) Chalk box (cuboid). (iii) Chalk stick (cylinder).',
                'options' => [
                    ['(i) Globe, (ii) Chalk box, (iii) Chalk stick', true],
                    ['(i) Party cap, (ii) Chalk stick, (iii) Globe', false],
                    ['(i) Chalk box, (ii) Globe, (iii) Party cap', false],
                    ['(i) Globe, (ii) Party cap, (iii) Chalk box', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Matchstick Triangles): Rohan makes 3 separate triangles using 9 matchsticks. He wants to rearrange matchsticks so fewer matchsticks are needed for 2 triangles, and also checks polygons. Answer: (i) How many matchsticks are needed for 2 triangles that share one side? (ii) How many angles does a 6-sided polygon have? (iii) Does a triangle change shape if pushed gently?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 5 matchsticks. (ii) 6 angles. (iii) No, a triangle is rigid.',
                'options' => [
                    ['(i) 5 matchsticks, (ii) 6 angles, (iii) No', true],
                    ['(i) 6 matchsticks, (ii) 5 angles, (iii) Yes', false],
                    ['(i) 4 matchsticks, (ii) 8 angles, (iii) Yes', false],
                    ['(i) 5 matchsticks, (ii) 4 angles, (iii) No', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Shapes Around Us, Board Set-5', $questions);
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
