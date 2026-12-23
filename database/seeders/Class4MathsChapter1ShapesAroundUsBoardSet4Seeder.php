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

class Class4MathsChapter1ShapesAroundUsBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. Which 3D shape is best for modelling a pointed conical hut roof?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cone has a circular base and tapers to a point, matching a pointed hut roof.',
                'options' => [
                    ['Cone', true],
                    ['Cube', false],
                    ['Cuboid', false],
                    ['Cylinder', false],
                ],
            ],
            [
                'name' => 'Q2. How many hexagonal faces and rectangular faces does a hexagonal prism have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A hexagonal prism has 2 hexagonal faces and 6 rectangular faces.',
                'options' => [
                    ['2 hexagons and 6 rectangles', true],
                    ['6 hexagons and 2 rectangles', false],
                    ['1 hexagon and 6 triangles', false],
                    ['2 hexagons and 4 rectangles', false],
                ],
            ],
            [
                'name' => 'Q3. Which pyramid has 1 square face and 4 triangular faces?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square pyramid has 1 square base and 4 triangular side faces.',
                'options' => [
                    ['Square pyramid', true],
                    ['Triangular pyramid', false],
                    ['Pentagonal pyramid', false],
                    ['Square prism', false],
                ],
            ],
            [
                'name' => 'Q4. What is the number of corners (V) of a triangular pyramid?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangular pyramid has 4 corners (vertices).',
                'options' => [
                    ['4', true],
                    ['3', false],
                    ['5', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q5. Which of these shapes has 6 straight edges?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangular pyramid has 6 straight edges.',
                'options' => [
                    ['Triangular pyramid', true],
                    ['Square pyramid', false],
                    ['Triangular prism', false],
                    ['Cube', false],
                ],
            ],
            [
                'name' => 'Q6. On a standard die, which face has NO common edge with face 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The opposite face (7 − 2 = 5) has no common edge with face 2.',
                'options' => [
                    ['5', true],
                    ['1', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => 'Q7. Which 3D shape has NO corners and NO edges?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A sphere has 1 curved face, 0 edges, and 0 corners.',
                'options' => [
                    ['Sphere', true],
                    ['Cylinder', false],
                    ['Cone', false],
                    ['Cuboid', false],
                ],
            ],
            [
                'name' => 'Q8. How many edges does a cylinder have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cylinder has 2 curved circular edges.',
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['0', false],
                    ['4', false],
                ],
            ],
            [
                'name' => 'Q9. Which net is made of 3 rectangles and 2 triangles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A triangular prism has 3 rectangular faces and 2 triangular faces.',
                'options' => [
                    ['Triangular prism', true],
                    ['Triangular pyramid', false],
                    ['Square pyramid', false],
                    ['Cube', false],
                ],
            ],
            [
                'name' => 'Q10. How many right angles does a square have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All 4 corners of a square are right angles.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => 'Q11. Which of the following shows a right angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The corner of a rectangular book or window forms a right angle.',
                'options' => [
                    ['Corner of a book', true],
                    ['Tip of a slice of pizza', false],
                    ['Wide-open fan', false],
                    ['Corner of an equilateral triangle', false],
                ],
            ],
            [
                'name' => 'Q12. How many angles are inside the capital letter Z (top corner and bottom corner)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Capital letter Z has 2 acute angles.',
                'options' => [
                    ['2 acute angles', true],
                    ['2 right angles', false],
                    ['2 obtuse angles', false],
                    ['4 right angles', false],
                ],
            ],
            [
                'name' => 'Q13. When you push one side of a straw square gently, its four right angles become:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Pushing a straw square turns it into a rhombus with 2 acute and 2 obtuse angles.',
                'options' => [
                    ['2 acute and 2 obtuse angles', true],
                    ['4 right angles', false],
                    ['4 obtuse angles', false],
                    ['3 acute angles', false],
                ],
            ],
            [
                'name' => 'Q14. Which shape in the chapter is described as having 5 equal sides?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A pentagon with all sides equal is shown on page 16.',
                'options' => [
                    ['Pentagon', true],
                    ['Square', false],
                    ['Triangle', false],
                    ['Rectangle', false],
                ],
            ],
            [
                'name' => 'Q15. What do you get when you mark a point A and connect many points that are all at an equal distance from A?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'All points equidistant from a fixed centre A form a circle.',
                'options' => [
                    ['A circle', true],
                    ['A square', false],
                    ['A triangle', false],
                    ['A pentagon', false],
                ],
            ],
            [
                'name' => 'Q16. If a circle has a radius of 9 cm, what is its diameter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Diameter = 2 × Radius = 2 × 9 cm = 18 cm.',
                'options' => [
                    ['18 cm', true],
                    ['4.5 cm', false],
                    ['9 cm', false],
                    ['27 cm', false],
                ],
            ],
            [
                'name' => 'Q17. If the diameter of a circular ring is 30 cm, what is its radius?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Radius = Diameter ÷ 2 = 30 ÷ 2 = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['60 cm', false],
                    ['30 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => 'Q18. A 2D shape has 7 angles. How many sides does it have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In any polygon, the number of sides equals the number of angles (7 sides).',
                'options' => [
                    ['7 sides', true],
                    ['6 sides', false],
                    ['8 sides', false],
                    ['5 sides', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): A cylinder has 2 flat faces, 1 curved face, and 2 edges. Reason (R): Its two flat faces are circles and it has no sharp corners.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R correctly explains the faces and lack of corners in a cylinder.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', true],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): A circle can be made using straws of unequal lengths radiating from the centre. Reason (R): All points on a circle must be at an equal distance from the centre.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Assertion A is false (unequal straws cannot make a circle), while Reason R is true.',
                'options' => [
                    ['(A) Both A and R are true and R is the correct explanation of A', false],
                    ['(B) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(C) A is true, but R is false', false],
                    ['(D) A is false, but R is true', true],
                ],
            ],

            // Section B: VSA (Q21–Q25)
            [
                'name' => 'Q21. State the values of F, V, and E for a cuboid, and check F + V − E.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'For a cuboid, F = 6, V = 8, E = 12. F + V − E = 6 + 8 − 12 = 2.',
                'options' => [
                    ['F = 6, V = 8, E = 12; F + V − E = 2', true],
                    ['F = 5, V = 6, E = 9; F + V − E = 2', false],
                    ['F = 4, V = 4, E = 6; F + V − E = 2', false],
                    ['F = 6, V = 8, E = 10; F + V − E = 4', false],
                ],
            ],
            [
                'name' => 'Q22. Which 3D shape is formed by 15 straws (edges) and 10 clay balls (corners)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A pentagonal prism has 15 edges and 10 corners (2 pentagons + 5 rectangles).',
                'options' => [
                    ['Pentagonal prism', true],
                    ['Pentagonal pyramid', false],
                    ['Hexagonal prism', false],
                    ['Triangular prism', false],
                ],
            ],
            [
                'name' => 'Q23. Name two objects in daily life that look like (a) a cylinder and (b) a sphere.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(a) Cylinder: water bottle, tin can. (b) Sphere: football, globe.',
                'options' => [
                    ['(a) Water bottle / tin can; (b) Football / globe', true],
                    ['(a) Ice-cream cone; (b) Brick', false],
                    ['(a) Eraser; (b) Matchbox', false],
                    ['(a) Dice; (b) Pyramid', false],
                ],
            ],
            [
                'name' => 'Q24. What is the difference between a right angle and an acute angle?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A right angle is an exact square L-corner (90°), whereas an acute angle is smaller than a right angle.',
                'options' => [
                    ['A right angle is a square L-corner; an acute angle is smaller than a right angle', true],
                    ['An acute angle is bigger than a right angle', false],
                    ['Both are bigger than an obtuse angle', false],
                    ['Right angle has curved lines; acute angle has straight lines', false],
                ],
            ],
            [
                'name' => 'Q25. A circular wheel has radius 25 cm. Find its diameter.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Diameter = 2 × 25 cm = 50 cm.',
                'options' => [
                    ['50 cm', true],
                    ['12.5 cm', false],
                    ['25 cm', false],
                    ['75 cm', false],
                ],
            ],

            // Section C: SA (Q26–Q31)
            [
                'name' => 'Q26. How many faces, corners, and edges do these shapes have: (a) Square Pyramid, (b) Triangular Prism, (c) Triangular Pyramid?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Square Pyramid: F=5, V=5, E=8. (b) Triangular Prism: F=5, V=6, E=9. (c) Triangular Pyramid: F=4, V=4, E=6.',
                'options' => [
                    ['(a) F=5, V=5, E=8; (b) F=5, V=6, E=9; (c) F=4, V=4, E=6', true],
                    ['(a) F=6, V=8, E=12; (b) F=5, V=5, E=8; (c) F=4, V=4, E=6', false],
                    ['(a) F=5, V=6, E=9; (b) F=5, V=5, E=8; (c) F=3, V=4, E=6', false],
                    ['(a) F=4, V=4, E=6; (b) F=6, V=8, E=12; (c) F=5, V=5, E=8', false],
                ],
            ],
            [
                'name' => 'Q27. Write which shapes along the border of page 5 have: (a) a rectangular face, (b) a triangular face, (c) a curved face with no corner.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Eraser, gift box, die/cube (square is special rectangle); (b) Cheese wedge, triangular prism; (c) Ball/sphere, bottle/cylinder.',
                'options' => [
                    ['(a) Eraser/gift box/cube; (b) Cheese wedge/triangular prism; (c) Ball/bottle', true],
                    ['(a) Ball only; (b) Eraser only; (c) Gift box only', false],
                    ['(a) Cone; (b) Sphere; (c) Cube', false],
                    ['All border shapes have triangular faces', false],
                ],
            ],
            [
                'name' => 'Q28. Explain how to draw a right angle, an acute angle, and an obtuse angle on a square dot grid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Right angle: draw one horizontal line and one vertical line meeting at a dot. Acute angle: make the opening narrower than the L-corner. Obtuse angle: make the opening wider than the L-corner.',
                'options' => [
                    ['Right angle: horizontal + vertical lines meeting at a dot; Acute: narrower opening; Obtuse: wider opening', true],
                    ['Draw three circles of different sizes', false],
                    ['Right angle: wider than L-corner; Obtuse: narrower than L-corner', false],
                    ['All three angles look identical on a dot grid', false],
                ],
            ],
            [
                'name' => 'Q29. Explain why a triangle is used to make gates and bridges strong, while a rectangle made of 4 straws tilts when pushed.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A triangle is rigid because its side lengths fix all three angles, so it does not deform when pushed. A rectangle can tilt at its corners, changing right angles into acute and obtuse angles.',
                'options' => [
                    ['A triangle is rigid and keeps its angles fixed when pushed, whereas a rectangle tilts and changes its angles', true],
                    ['A rectangle is rigid while a triangle tilts easily', false],
                    ['Gates use circles instead of triangles', false],
                    ['Both triangle and rectangle are equally rigid', false],
                ],
            ],
            [
                'name' => 'Q30. Look at the four shapes on page 15 (rectangle, square, green trapezium, pink parallelogram, orange rhombus). How are the rectangle and square different from the other three shapes?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'The rectangle and square have all 4 angles as right angles, while the green trapezium, pink parallelogram, and orange rhombus have acute and obtuse angles.',
                'options' => [
                    ['Rectangle and square have 4 right angles; the other three shapes have acute and obtuse angles', true],
                    ['Rectangle and square have 3 sides; the others have 4 sides', false],
                    ['The other three shapes have 4 right angles while square does not', false],
                    ['Rectangle and square have curved sides', false],
                ],
            ],
            [
                'name' => 'Q31. Show how to cut (A) an elongated hexagon (rectangle with two triangular ends) into 1 rectangle and 2 triangles, and (B) a triangle into 1 smaller hexagon/trapezium and 3 small triangles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(A) Draw two vertical cuts where the triangular ends meet the central rectangle. (C) Cut off the 3 corners of the large triangle to get 3 small triangles and a 6-sided shape.',
                'options' => [
                    ['(A) Two vertical cuts separating the two triangular ends from the middle rectangle; (C) Cut off the 3 corners of the triangle', true],
                    ['(A) One horizontal cut through the middle; (C) Cut the triangle in half once', false],
                    ['(A) Cut into 4 squares; (C) Cut into 2 circles', false],
                    ['Neither shape can be cut into smaller polygons', false],
                ],
            ],

            // Section D: LA (Q32–Q35)
            [
                'name' => 'Q32. Compare Prisms and Pyramids by answering: (1) Common face in all prisms, (2) Other faces in triangular, square, and hexagonal prisms, (3) Common face in all pyramids, (4) Where triangular faces meet in a pyramid, (5) Base shapes in triangular, square, and pentagonal pyramids.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(1) Rectangle (or square). (2) 2 triangles, 2 squares, 2 hexagons. (3) Triangle. (4) One common point (apex). (5) Triangle, square, pentagon.',
                'options' => [
                    ['(1) Rectangle, (2) 2 triangles / 2 squares / 2 hexagons, (3) Triangle, (4) One common point, (5) Triangle, square, pentagon', true],
                    ['(1) Triangle, (2) 1 circle each, (3) Rectangle, (4) Along a line, (5) Circle, oval, square', false],
                    ['(1) Circle, (2) 3 triangles, (3) Square, (4) Two points, (5) Hexagon only', false],
                    ['(1) Pentagon, (2) 4 squares, (3) Circle, (4) Never meet, (5) Triangle only', false],
                ],
            ],
            [
                'name' => 'Q33. Describe the "Amazing Circles" paper-folding activity: how you fold a circular paper three times, what the creases are called, what you observe about their lengths and meeting point, and how radius relates to diameter.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Fold a circular paper in half three different ways and measure each crease. All creases have equal length, are called diameters, and pass through one centre point. Half of a diameter (from centre to border) is the radius, so diameter = 2 × radius.',
                'options' => [
                    ['Folding in half different ways makes equal creases called diameters passing through the centre; centre to border is radius, and diameter = 2 × radius', true],
                    ['Creases have unequal lengths and never cross each other', false],
                    ['Creases are called sides and diameter = half of radius', false],
                    ['Only one crease can be folded on a circular paper', false],
                ],
            ],
            [
                'name' => 'Q34. Draw and describe a 2D shape with: (a) less than 5 angles (give name and angle count), (b) more than 5 angles (give name and angle count), and (c) 4 angles consisting of 2 right angles, 1 acute angle, and 1 obtuse angle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Triangle (3 angles) or Square/Rectangle (4 angles). (b) Hexagon (6 angles) or Octagon (8 angles). (c) A right trapezium has 2 right angles, 1 acute angle, and 1 obtuse angle.',
                'options' => [
                    ['(a) Triangle (3 angles) or Square (4 angles); (b) Hexagon (6 angles); (c) Right trapezium', true],
                    ['(a) Pentagon (5 angles); (b) Triangle (3 angles); (c) Square', false],
                    ['(a) Hexagon (6 angles); (b) Square (4 angles); (c) Equilateral triangle', false],
                    ['(a) Circle (0 angles); (b) Cube (8 angles); (c) Rhombus', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to test 3D shapes with a Venn diagram for Circle A = "All faces look the same" and Circle B = "All faces do not look the same", and also explain what happens when you compare Cube, Cuboid, Cone, Cylinder, and Triangular Prism.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Cube goes in Circle A (all 6 faces are identical squares). Cuboid, Cone (1 flat circle + 1 curved face), Cylinder (2 flat circles + 1 curved face), and Triangular Prism (2 triangles + 3 rectangles) go in Circle B because their faces are not all identical.',
                'options' => [
                    ['Circle A: Cube; Circle B: Cuboid, Cone, Cylinder, Triangular Prism', true],
                    ['Circle A: Cuboid, Cylinder; Circle B: Cube, Cone', false],
                    ['Circle A: Cone, Cube; Circle B: Sphere', false],
                    ['All five shapes go in Circle A', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36–Q38)
            [
                'name' => 'Q36. Case Study 1 (Stick-Figure Angles): On page 13, students mark angles on stick figures in red (acute), green (right), and blue (obtuse). A stick figure has arms stretched straight out horizontally from a vertical body, and legs spread apart below. Answer: (i) What angles do horizontal arms make with the vertical body? (ii) What angle is between the two spread-out legs? (iii) If one arm is raised up closer to the neck, what angle does it make with the upper body?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Right angles (green). (ii) Acute angle (red). (iii) Acute angle (red).',
                'options' => [
                    ['(i) Right angles, (ii) Acute angle, (iii) Acute angle', true],
                    ['(i) Obtuse angles, (ii) Right angle, (iii) Obtuse angle', false],
                    ['(i) Acute angles, (ii) Obtuse angle, (iii) Right angle', false],
                    ['(i) Right angles, (ii) Right angle, (iii) Right angle', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Dice Puzzle): Aarav holds a standard die where opposite faces add to 7. Face 1 is on top. Answer: (i) Which number is at the bottom? (ii) Which four numbers are on the side faces sharing edges with 1? (iii) If face 3 is in front, which number is at the back?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6. (ii) 2, 3, 4, 5. (iii) 7 − 3 = 4.',
                'options' => [
                    ['(i) 6, (ii) 2, 3, 4, 5, (iii) 4', true],
                    ['(i) 5, (ii) 1, 2, 3, 4, (iii) 6', false],
                    ['(i) 6, (ii) 2, 4, 6, (iii) 2', false],
                    ['(i) 4, (ii) 2, 3, 5, 6, (iii) 1', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Building Models): Diksha uses wooden blocks to model a hut (cuboid base + cone/pyramid roof) and a tower (cylinders stacked). Answer: (i) Which 3D shape models a flat-walled room? (ii) How many flat faces does a cuboid have? (iii) How many curved faces does a cylinder have?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Cuboid. (ii) 6 flat faces. (iii) 1 curved face.',
                'options' => [
                    ['(i) Cuboid, (ii) 6, (iii) 1', true],
                    ['(i) Sphere, (ii) 4, (iii) 2', false],
                    ['(i) Cone, (ii) 8, (iii) 0', false],
                    ['(i) Cuboid, (ii) 5, (iii) 2', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, 'Shapes Around Us, Board Set-4', $questions);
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
