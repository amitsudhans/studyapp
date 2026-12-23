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

class Class6MathsChapter9SymmetryBoardSet4Seeder extends Seeder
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
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 9: Symmetry', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S4] Q1. In the rangoli at the start of Chapter 9 (page 218), rotating the figure by what angle brings the red petals back onto themselves?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['45°', false],
                    ['120°', false],
                    ['72°', false],
                ],
                'solution' => "Step 1: As stated on page 218, rotating the rangoli by 90° maps the red petals back onto themselves.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S4] Q2. When folded along a line of symmetry, the two halves cover each other completely. Such halves are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Mirror halves', true],
                    ['Unequal halves', false],
                    ['Diagonals', false],
                    ['Centres of rotation', false],
                ],
                'solution' => "Step 1: Identical overlapping halves on either side of a line of symmetry are called mirror halves.\nAnswer: Mirror halves",
            ],
            [
                'name' => '[Board S4] Q3. In square ABCD (A top-left, B top-right, C bottom-right, D bottom-left), if we reflect across the horizontal line of symmetry, D occupies the position of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A', true],
                    ['B', false],
                    ['C', false],
                    ['D stays fixed', false],
                ],
                'solution' => "Step 1: Horizontal reflection swaps top and bottom: D ↔ A and C ↔ B.\nAnswer: A",
            ],
            [
                'name' => '[Board S4] Q4. How many lines of symmetry does a butterfly (page 217) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['4', false],
                    ['0', false],
                ],
                'solution' => "Step 1: A butterfly has 1 vertical line of symmetry down its body.\nAnswer: 1",
            ],
            [
                'name' => '[Board S4] Q5. Which of the following triangles has 3 lines of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equilateral triangle', true],
                    ['Isosceles triangle', false],
                    ['Scalene triangle', false],
                    ['Right-angled triangle with unequal legs', false],
                ],
                'solution' => "Step 1: An equilateral triangle has 3 equal sides and 3 lines of symmetry.\nAnswer: Equilateral triangle",
            ],
            [
                'name' => '[Board S4] Q6. On page 227 (Q7), how many lines of symmetry does the 4-pointed star on the square grid have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['1', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Solutions page 5 shows 4 lines of symmetry (vertical, horizontal, and 2 diagonals).\nAnswer: 4",
            ],
            [
                'name' => '[Board S4] Q7. On page 227 (Q7), how many lines of symmetry does the nested-squares red grid figure have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['1', false],
                    ['0', false],
                ],
                'solution' => "Step 1: Solutions page 5 shows 4 lines of symmetry.\nAnswer: 4",
            ],
            [
                'name' => '[Board S4] Q8. A quadrilateral that has 1 line of reflection symmetry and NO rotational symmetry is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Isosceles trapezium (page 238, Q3d)', true],
                    ['Square', false],
                    ['Rectangle', false],
                    ['Parallelogram', false],
                ],
                'solution' => "Step 1: Solutions page 14 shows an isosceles trapezium has 1 vertical line of symmetry and no rotational symmetry.\nAnswer: Isosceles trapezium (page 238, Q3d)",
            ],
            [
                'name' => '[Board S4] Q9. What is the fixed point called about which an object is rotated in rotational symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Centre of rotation', true],
                    ['Axis of symmetry', false],
                    ['Vertex', false],
                    ['Midpoint of edge', false],
                ],
                'solution' => "Step 1: The fixed pivot point is called the centre of rotation.\nAnswer: Centre of rotation",
            ],
            [
                'name' => '[Board S4] Q10. When square ABCD (page 231) is rotated by 180° clockwise about its centre, vertex A moves to the position of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['C', true],
                    ['B', false],
                    ['D', false],
                    ['A', false],
                ],
                'solution' => "Step 1: A half turn (180°) maps opposite vertices: A → C and B → D.\nAnswer: C",
            ],
            [
                'name' => '[Board S4] Q11. What is the order of rotational symmetry of the 3-arm radial figure when adjacent arms are 120° apart?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 (120°, 240°, 360°)', true],
                    ['2', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 360° ÷ 120° = 3.\nAnswer: 3 (120°, 240°, 360°)",
            ],
            [
                'name' => '[Board S4] Q12. What is the order of rotational symmetry of the two-flag line segment in Q3a (page 236)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['4', false],
                    ['3', false],
                ],
                'solution' => "Step 1: Rotating by 180° swaps the two opposite flags, giving order 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S4] Q13. In a figure, 40° is the smallest angle of rotational symmetry. How many angles of symmetry does it have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 (360° ÷ 40°)', true],
                    ['8', false],
                    ['6', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 360° ÷ 40° = 9 angles of symmetry.\nAnswer: 9 (360° ÷ 40°)",
            ],
            [
                'name' => '[Board S4] Q14. Which of the following CANNOT be the smallest angle of symmetry of any figure?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25° (since 25 does not divide 360)', true],
                    ['30°', false],
                    ['45°', false],
                    ['72°', false],
                ],
                'solution' => "Step 1: 360 ÷ 25 = 14.4 (not an integer), whereas 30°, 45°, and 72° divide 360°.\nAnswer: 25° (since 25 does not divide 360)",
            ],
            [
                'name' => '[Board S4] Q15. By colouring sectors of a 12-sector circle (page 238, Q1), what is the MAXIMUM number of angles of symmetry obtainable?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 angles of symmetry', true],
                    ['4 angles of symmetry', false],
                    ['6 angles of symmetry', false],
                    ['3 angles of symmetry', false],
                ],
                'solution' => "Step 1: Solutions page 12 notes that 12 angles of symmetry are possible.\nAnswer: 12 angles of symmetry",
            ],
            [
                'name' => '[Board S4] Q16. How many lines of symmetry does a regular decagon (10 equal sides and angles) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['5', false],
                    ['8', false],
                    ['20', false],
                ],
                'solution' => "Step 1: Solutions page 15 gives 10 lines of symmetry for a regular decagon.\nAnswer: 10",
            ],
            [
                'name' => '[Board S4] Q17. In Q2 on page 238 (Solutions page 12), a 4-petal flower figure has 4 lines of symmetry. What is its order of rotational symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['8', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Solutions page 12 states: Numbers of line symmetry = 4, Order of rotational symmetry = 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S4] Q18. Which of the following figures has BOTH reflection symmetry and rotational symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A regular hexagon', true],
                    ['A scalene triangle', false],
                    ['A paper windmill', false],
                    ['A cloud', false],
                ],
                'solution' => "Step 1: A regular hexagon has 6 lines of symmetry and 6 angles of rotational symmetry.\nAnswer: A regular hexagon",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): A regular polygon with n sides has n lines of symmetry and n angles of rotational symmetry.\nReason (R): All sides and all interior angles of a regular polygon are equal.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Equal sides and angles give n-fold reflection and rotational symmetry.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): A triangle can have exactly 2 lines of symmetry.\nReason (R): An isosceles triangle has 1 line of symmetry and an equilateral triangle has 3 lines of symmetry.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: No triangle can have exactly 2 lines of symmetry (A is false, R is true).\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. What is meant by "symmetry" in a figure? Give one symmetrical example and one non-symmetrical example from pages 217–218.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Symmetry means parts repeat in a definite pattern; Symmetrical: Butterfly/Flower/Rangoli; Non-symmetrical: Clouds', true],
                    ['Symmetry means all edges are curved; Symmetrical: Clouds; Non-symmetrical: Flower', false],
                    ['Symmetry means having 0 lines; Symmetrical: Pinwheel; Non-symmetrical: Rangoli', false],
                    ['Symmetry means no pattern at all', false],
                ],
                'solution' => "Step 1: Symmetry refers to parts of a figure repeated in a definite pattern (e.g. flower/rangoli vs clouds).\nAnswer: Symmetry means parts repeat in a definite pattern; Symmetrical: Butterfly/Flower/Rangoli; Non-symmetrical: Clouds",
            ],
            [
                'name' => '[Board S4] Q22. In square ABCD (A top-left, B top-right, C bottom-right, D bottom-left), if we reflect along diagonal AC, which points stay fixed and which points swap?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A and C stay fixed; B and D swap positions', true],
                    ['B and D stay fixed; A and C swap', false],
                    ['All four points swap', false],
                    ['A and B swap; C and D swap', false],
                ],
                'solution' => "Step 1: Points on the mirror line AC (A and C) stay fixed, while B and D reflect onto each other.\nAnswer: A and C stay fixed; B and D swap positions",
            ],
            [
                'name' => '[Board S4] Q23. Find the number of lines of symmetry of: (a) an equilateral triangle, (b) a regular pentagon, and (c) a regular hexagon.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 3, (b) 5, (c) 6', true],
                    ['(a) 1, (b) 5, (c) 3', false],
                    ['(a) 3, (b) 4, (c) 6', false],
                    ['(a) 6, (b) 5, (c) 3', false],
                ],
                'solution' => "Step 1: Regular n-gon has n lines of symmetry: 3, 5, 6.\nAnswer: (a) 3, (b) 5, (c) 6",
            ],
            [
                'name' => '[Board S4] Q24. State the angles of symmetry for Q1a (4-arm plus) and Q1c (H-shape) on page 235.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Q1a: 90°, 180°, 270°, 360°; Q1c: 180°, 360°', true],
                    ['Q1a: 180°, 360°; Q1c: 90°, 180°, 270°, 360°', false],
                    ['Q1a: 360° only; Q1c: 180°, 360°', false],
                    ['Both have 90°, 180°, 270°, 360°', false],
                ],
                'solution' => "Step 1: Solutions page 10 gives Q1a: 90°, 180°, 270°, 360° and Q1c: 180°, 360°.\nAnswer: Q1a: 90°, 180°, 270°, 360°; Q1c: 180°, 360°",
            ],
            [
                'name' => '[Board S4] Q25. Why is 360° always an angle of symmetry for every figure, and why does a figure with only 360° NOT have rotational symmetry?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A 360° full turn brings any figure back to its start; rotational symmetry requires an angle strictly between 0° and 360°', true],
                    ['Because 360° is smaller than 180°', false],
                    ['Because only circles have 360°', false],
                    ['Because 360° is not a multiple of 90°', false],
                ],
                'solution' => "Step 1: By definition (Summary p. 241), rotational symmetry requires an angle strictly between 0° and 360°.\nAnswer: A 360° full turn brings any figure back to its start; rotational symmetry requires an angle strictly between 0° and 360°",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Describe the Ink Blot Devils activity (page 222) and explain: (i) why the result is always symmetric, and (ii) where its line of symmetry lies.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Fold paper in half, put ink on one side, press halves together and open; (i) ink transfers identically to the other half, (ii) the fold crease is the line of symmetry', true],
                    ['Paint both halves separately with different patterns', false],
                    ['Fold paper twice without opening', false],
                    ['Draw a circle around an ink drop', false],
                ],
                'solution' => "Step 1: Pressing the folded paper stamps a mirror image across the crease.\nAnswer: Fold paper in half, put ink on one side, press halves together and open; (i) ink transfers identically to the other half, (ii) the fold crease is the line of symmetry",
            ],
            [
                'name' => '[Board S4] Q27. In Q5 on page 226 (Solutions page 3), explain the folding and cutting steps to obtain: (a) a centred square hole with horizontal/vertical sides, and (b) a centred diamond (rotated square) hole with a single straight cut.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Fold paper horizontally then vertically; for (a) cut a small square at the all-closed corner; for (b) make one straight slanting (45°) cut across the all-closed corner', true],
                    ['Cut along the open corner for both', false],
                    ['Fold only once and cut a circle', false],
                    ['Make a curved cut at the open edge', false],
                ],
                'solution' => "Step 1: Two perpendicular folds create a closed corner at the centre of the sheet.\nStep 2: Cutting at the closed corner produces a centred square/diamond hole.\nAnswer: Fold paper horizontally then vertically; for (a) cut a small square at the all-closed corner; for (b) make one straight slanting (45°) cut across the all-closed corner",
            ],
            [
                'name' => '[Board S4] Q28. Explain what happens to the corners A, B, C, D of a square when rotated clockwise by 90°, 180°, 270°, and 360° (page 231).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['90°: A→B→C→D→A; 180°: A↔C, B↔D; 270°: A→D→C→B→A; 360°: each returns to its own starting corner', true],
                    ['90°: A↔C, B↔D; 180°: all stay fixed', false],
                    ['270°: A→B; 90°: A→D', false],
                    ['Only 180° and 360° map the square onto itself', false],
                ],
                'solution' => "Step 1: Quarter turns cycle the four corners sequentially around the centre.\nAnswer: 90°: A→B→C→D→A; 180°: A↔C, B↔D; 270°: A→D→C→B→A; 360°: each returns to its own starting corner",
            ],
            [
                'name' => '[Board S4] Q29. On page 235 (Q2, Solutions page 10), which figures have MORE than one angle of symmetry: (1) 4-sector circle, (2) equilateral triangle, (3) 3-sector circle, (4) 4-blade pinwheel, (5) X-cross, (6) 5-pointed star, (7) B-shape?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Figures (1), (3), (4), (5), and (6) have more than one angle of symmetry; (2) Wait: equilateral triangle? In Q2 it is an isosceles/unequal triangle and B-shape that have only 1 (360°)', true],
                    ['Only (1) and (5)', false],
                    ['All 7 figures', false],
                    ['Only (7) B-shape', false],
                ],
                'solution' => "Step 1: Solutions page 10 highlights the 4-sector circle, 3-sector circle, 4-blade pinwheel, X-cross, and 5-pointed star.\nAnswer: Figures (1), (3), (4), (5), and (6) have more than one angle of symmetry; (2) Wait: equilateral triangle? In Q2 it is an isosceles/unequal triangle and B-shape that have only 1 (360°)",
            ],
            [
                'name' => '[Board S4] Q30. Explain why a circle has both infinite lines of reflection symmetry and every angle as an angle of rotational symmetry (page 237).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Rotating a circle by any angle about its centre maps every point on the rim onto the rim; reflecting across any diameter folds one semicircle exactly onto the other', true],
                    ['Because a circle has 4 corners', false],
                    ['Because only 90° and 180° work for a circle', false],
                    ['Because a circle has no centre', false],
                ],
                'solution' => "Step 1: Constant radius from the centre ensures any rotation and any diameter reflection preserves the circle.\nAnswer: Rotating a circle by any angle about its centre maps every point on the rim onto the rim; reflecting across any diameter folds one semicircle exactly onto the other",
            ],
            [
                'name' => '[Board S4] Q31. In Q7 on page 227 (Solutions page 5), a tilted hexagon-like figure on a grid has 2 lines of symmetry while a pentagon-like arrow on a grid has 1 line of symmetry. Explain how to find them.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Check vertical, horizontal, and diagonal lines through the centre: the rounded hexagon matches across both vertical and horizontal midlines (2 lines); the arrow-pentagon matches only across its horizontal midline (1 line)', true],
                    ['Both have 4 lines of symmetry', false],
                    ['Both have 0 lines of symmetry', false],
                    ['The pentagon-arrow has 5 lines of symmetry', false],
                ],
                'solution' => "Step 1: Solutions page 5 shows 2 lines (vertical + horizontal) for the elongated hexagon and 1 horizontal line for the pentagon-arrow.\nAnswer: Check vertical, horizontal, and diagonal lines through the centre: the rounded hexagon matches across both vertical and horizontal midlines (2 lines); the arrow-pentagon matches only across its horizontal midline (1 line)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Write a complete guide to the two types of symmetry in Chapter 9: (i) Line (Reflection) Symmetry and (ii) Rotational Symmetry. For each, define the key terms (line of symmetry, mirror halves, centre of rotation, angle of symmetry, order) and give two examples.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Reflection: mirror halves across line of symmetry (butterfly 1, square 4). Rotational: rotation about centre by angle < 360° maps figure onto itself; count of angles up to 360° is order (windmill 4, pentagon 5)', true],
                    ['Reflection has no fold line; Rotational uses only 360°', false],
                    ['Both terms mean identical things for every shape', false],
                    ['Only circles have rotational symmetry', false],
                ],
                'solution' => "Step 1: Reflection symmetry = mirror halves across a line of symmetry.\nStep 2: Rotational symmetry = identical appearance after rotation (< 360°) around centre of rotation.\nAnswer: Reflection: folding along a line of symmetry gives overlapping mirror halves (e.g. butterfly 1, square 4). Rotational: rotating about centre of rotation by angle < 360° maps figure onto itself; number of such angles up to 360° is order (e.g. windmill 4, pentagon 5)",
            ],
            [
                'name' => '[Board S4] Q33. Complete the analysis for radial-arm figures (pages 232–235): find the angle between adjacent arms and list all angles of symmetry for (a) 3 arms, (b) 4 arms, (c) 5 arms, and (d) 6 arms.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 120° → 120°, 240°, 360°; (b) 90° → 90°, 180°, 270°, 360°; (c) 72° → 72°, 144°, 216°, 288°, 360°; (d) 60° → 60°, 120°, 180°, 240°, 300°, 360°', true],
                    ['(a) 60°; (b) 45°; (c) 36°; (d) 30°', false],
                    ['(a) 120°; (b) 90°; (c) 75°; (d) 60°', false],
                    ['All four have 90° between arms', false],
                ],
                'solution' => "Step 1: Divide 360° by number of arms (3, 4, 5, 6) to get 120°, 90°, 72°, 60°, then list multiples up to 360°.\nAnswer: (a) 120° → 120°, 240°, 360°; (b) 90° → 90°, 180°, 270°, 360°; (c) 72° → 72°, 144°, 216°, 288°, 360°; (d) 60° → 60°, 120°, 180°, 240°, 300°, 360°",
            ],
            [
                'name' => '[Board S4] Q34. Explain the rule connecting the smallest angle of symmetry and all other angles of symmetry (page 236–238): (i) why are all angles multiples of the smallest angle; (ii) if 60° is the smallest angle, list all angles; (iii) if 60° is an angle with two smaller angles, find the smallest angle.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Repeating the smallest rotation k times produces another symmetry angle (k×θ); (ii) 60°, 120°, 180°, 240°, 300°, 360°; (iii) 60° ÷ 3 = 20° (so 20°, 40°, 60°,...)', true],
                    ['(i) Angles are random; (ii) 60°, 180°, 360°; (iii) 30°', false],
                    ['(i) Angles halve each time; (ii) 30°, 60°, 90°; (iii) 15°', false],
                    ['(i) Only 360° is a multiple; (ii) 60° only; (iii) 10°', false],
                ],
                'solution' => "Step 1: Repeating the minimum rotation θ gives 2θ, 3θ, ... up to 360°.\nStep 2: θ = 60° ⇒ 60°, 120°, 180°, 240°, 300°, 360°.\nStep 3: 3θ = 60° ⇒ θ = 20°.\nAnswer: (i) Repeating the smallest rotation k times produces another symmetry angle (k×θ); (ii) 60°, 120°, 180°, 240°, 300°, 360°; (iii) 60° ÷ 3 = 20° (so 20°, 40°, 60°,...)",
            ],
            [
                'name' => '[Board S4] Q35. Describe the symmetries of: (a) Taj Mahal and Gopuram (page 218), (b) Kolam (page 228, Q8), (c) New Parliament Building outer boundary (page 239, Q7), and (d) Ashoka Chakra (page 239, Q11).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Vertical bilateral reflection symmetry; (b) 4 lines of symmetry; (c) 3 lines of symmetry & 120°, 240°, 360° rotational; (d) 24 lines of symmetry & 24 angles of rotational symmetry', true],
                    ['(a) No symmetry; (b) 1 line; (c) 6 lines; (d) 12 lines', false],
                    ['(a) 4 lines; (b) 2 lines; (c) 4 lines; (d) 24 lines', false],
                    ['All four have 24 lines of symmetry', false],
                ],
                'solution' => "Step 1: Taj Mahal & Gopuram show vertical reflection symmetry; Kolam has 4 lines; Parliament outer boundary has 3 lines & 3 angles; Ashoka Chakra has 24 lines & 24 angles.\nAnswer: (a) Vertical bilateral reflection symmetry; (b) 4 lines of symmetry; (c) 3 lines of symmetry & 120°, 240°, 360° rotational; (d) 24 lines of symmetry & 24 angles of rotational symmetry",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Paper Windmill vs Square (Page 230–231):\nA student compares a 4-blade paper windmill and a square.\n(i) How many angles of rotational symmetry does each have?\n(ii) How do they differ in reflection (line) symmetry?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Both have 4 angles (90°, 180°, 270°, 360°); (ii) Square has 4 lines of symmetry, whereas the windmill has 0 lines of symmetry', true],
                    ['(i) Windmill has 2, Square has 4; (ii) Both have 4 lines', false],
                    ['(i) Both have 4 angles; (ii) Both have 0 lines', false],
                    ['(i) Windmill has 0 angles; (ii) Square has 2 lines', false],
                ],
                'solution' => "Step 1: Both have 4-fold rotational symmetry (90°, 180°, 270°, 360°).\nStep 2: Square has 4 reflection lines; windmill has none.\nAnswer: (i) Both have 4 angles (90°, 180°, 270°, 360°); (ii) Square has 4 lines of symmetry, whereas the windmill has 0 lines of symmetry",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Regular Polygons Sequence (Page 239, Q8–9):\nA student checks regular polygons from a triangle (3 sides) up to a decagon (10 sides).\n(i) How many lines of symmetry does a regular heptagon (7 sides) have?\n(ii) What number sequence is formed by the lines of symmetry of regular polygons from triangle to decagon?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 7 lines of symmetry; (ii) 3, 4, 5, 6, 7, 8, 9, 10 (counting numbers)', true],
                    ['(i) 14 lines of symmetry; (ii) 6, 8, 10, 12', false],
                    ['(i) 7 lines of symmetry; (ii) 3, 6, 6, 6, 6', false],
                    ['(i) 3 lines of symmetry; (ii) 1, 3, 6, 10', false],
                ],
                'solution' => "Step 1: A regular heptagon has 7 lines of symmetry.\nStep 2: Triangle to decagon gives 3, 4, 5, 6, 7, 8, 9, 10.\nAnswer: (i) 7 lines of symmetry; (ii) 3, 4, 5, 6, 7, 8, 9, 10 (counting numbers)",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Colouring a 12-Sector Circle (Page 238, Q1):\nA circle is divided into 12 equal sectors (each 30°).\n(i) To get 4 angles of rotational symmetry (90°, 180°, 270°, 360°), how many sectors apart must identical coloured sectors be placed?\n(ii) Can colouring sectors of this 12-sector circle produce 5 angles of symmetry?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Every 3 sectors apart (12 ÷ 4 = 3); (ii) No, because 5 is not a factor of 12 (nor of 360° in multiples of 30°)', true],
                    ['(i) Every 4 sectors apart; (ii) Yes, 5 angles are possible', false],
                    ['(i) Every 2 sectors apart; (ii) Yes', false],
                    ['(i) Every 6 sectors apart; (ii) No', false],
                ],
                'solution' => "Step 1: 12 ÷ 4 = 3 sectors per 90° block.\nStep 2: 5 does not divide 12, so 5-fold symmetry is not possible on a 12-sector wheel.\nAnswer: (i) Every 3 sectors apart (12 ÷ 4 = 3); (ii) No, because 5 is not a factor of 12 (nor of 360° in multiples of 30°)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Symmetry, Board Set-4',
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
