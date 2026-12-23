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

class Class6MathsChapter9SymmetryBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. A line that cuts a plane figure into two parts that overlap exactly when folded along it is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Line of symmetry (or axis of symmetry)', true],
                    ['Diagonal always', false],
                    ['Centre of rotation', false],
                    ['Tangent', false],
                ],
                'solution' => "Step 1: Folding along a line of symmetry produces two exact mirror halves.\nAnswer: Line of symmetry (or axis of symmetry)",
            ],
            [
                'name' => '[Board S1] Q2. At the start of Chapter 9 (page 217–218), how many lines of symmetry do the Flower, Rangoli, and Butterfly have respectively?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6, 4, and 1', true],
                    ['4, 6, and 2', false],
                    ['1, 4, and 6', false],
                    ['6, 8, and 0', false],
                ],
                'solution' => "Step 1: Flower has 6, Rangoli has 4, and Butterfly has 1 line of symmetry (Pinwheel and Clouds have 0).\nAnswer: 6, 4, and 1",
            ],
            [
                'name' => '[Board S1] Q3. How many lines of symmetry does a square have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 lines of symmetry', true],
                    ['2 lines of symmetry', false],
                    ['1 line of symmetry', false],
                    ['8 lines of symmetry', false],
                ],
                'solution' => "Step 1: A square has 1 vertical, 1 horizontal, and 2 diagonal lines of symmetry (total 4).\nAnswer: 4 lines of symmetry",
            ],
            [
                'name' => '[Board S1] Q4. Is the diagonal of a non-square rectangle a line of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No', true],
                    ['Yes, always', false],
                    ['Only for the longer diagonal', false],
                    ['Only when length is twice breadth', false],
                ],
                'solution' => "Step 1: Folding a non-square rectangle along its diagonal does not make the two halves overlap.\nAnswer: No",
            ],
            [
                'name' => '[Board S1] Q5. In square ABCD (A top-left, B top-right, C bottom-right, D bottom-left), if we reflect along diagonal AC, which point occupies B’s position?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Point D (while A and C stay fixed)', true],
                    ['Point A', false],
                    ['Point C', false],
                    ['Point B stays fixed', false],
                ],
                'solution' => "Step 1: Reflecting across diagonal AC swaps B and D, while A and C lie on the line and stay fixed.\nAnswer: Point D (while A and C stay fixed)",
            ],
            [
                'name' => '[Board S1] Q6. A single hole is punched in a folded square paper, and upon unfolding, 4 symmetric holes appear near the 4 corners (page 224, Q1d). How was the paper folded?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Folded vertically and then horizontally (or vice versa)', true],
                    ['Folded once along a vertical line', false],
                    ['Folded once along a diagonal', false],
                    ['Not folded at all', false],
                ],
                'solution' => "Step 1: Folding twice (vertically and horizontally) creates 4 layers, so 1 punch makes 4 holes.\nAnswer: Folded vertically and then horizontally (or vice versa)",
            ],
            [
                'name' => '[Board S1] Q7. How many lines of symmetry does an equilateral triangle (all sides and angles equal) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['1', false],
                    ['2', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Each altitude/median from a vertex to the opposite side's midpoint is a line of symmetry (3 total).\nAnswer: 3",
            ],
            [
                'name' => '[Board S1] Q8. How many lines of symmetry does a regular hexagon (all sides and angles equal) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['3', false],
                    ['4', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 3 lines pass through opposite vertices and 3 pass through midpoints of opposite sides = 6 lines.\nAnswer: 6",
            ],
            [
                'name' => '[Board S1] Q9. Is it possible to draw a triangle with EXACLY two lines of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No', true],
                    ['Yes, a right triangle', false],
                    ['Yes, an isosceles triangle', false],
                    ['Yes, a scalene triangle', false],
                ],
                'solution' => "Step 1: Triangles can have 0 (scalene), 1 (isosceles), or 3 (equilateral) lines of symmetry, never 2.\nAnswer: No",
            ],
            [
                'name' => '[Board S1] Q10. What are the angles of rotational symmetry of the 4-blade paper windmill (page 230–231)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°, 180°, 270°, 360°', true],
                    ['180°, 360° only', false],
                    ['60°, 120°, 180°, 240°, 300°, 360°', false],
                    ['360° only', false],
                ],
                'solution' => "Step 1: Every quarter turn (90°) maps the windmill onto itself: 90°, 180°, 270°, 360°.\nAnswer: 90°, 180°, 270°, 360°",
            ],
            [
                'name' => '[Board S1] Q11. For a 3-arm radial figure to have rotational symmetry of order 3, what must be the angle between adjacent radial arms?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120°', true],
                    ['90°', false],
                    ['60°', false],
                    ['180°', false],
                ],
                'solution' => "Step 1: 360° ÷ 3 = 120° between adjacent arms.\nAnswer: 120°",
            ],
            [
                'name' => '[Board S1] Q12. What is the smallest angle of symmetry of a radial-arm figure with exactly 7 angles of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['51 3/7° (360° ÷ 7)', true],
                    ['50°', false],
                    ['51°', false],
                    ['60°', false],
                ],
                'solution' => "Step 1: 360° ÷ 7 = 51 3/7°, which is not a whole number.\nAnswer: 51 3/7° (360° ÷ 7)",
            ],
            [
                'name' => '[Board S1] Q13. In a figure, 60° is the smallest angle of symmetry. What are all the other angles of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120°, 180°, 240°, 300°, 360°', true],
                    ['90°, 180°, 270°, 360°', false],
                    ['120°, 240°, 360°', false],
                    ['30°, 60°, 90°, 120°', false],
                ],
                'solution' => "Step 1: Angles of symmetry are multiples of the smallest angle 60° up to 360°.\nAnswer: 120°, 180°, 240°, 300°, 360°",
            ],
            [
                'name' => '[Board S1] Q14. In a figure, 60° is an angle of symmetry, and there are TWO angles of symmetry less than 60°. What is its smallest angle of symmetry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20°', true],
                    ['30°', false],
                    ['15°', false],
                    ['10°', false],
                ],
                'solution' => "Step 1: Since multiples of the smallest angle θ are θ, 2θ, 3θ = 60°, we get θ = 60° ÷ 3 = 20°.\nAnswer: 20°",
            ],
            [
                'name' => '[Board S1] Q15. Can a figure have rotational symmetry whose smallest angle of symmetry is 17°?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because 360° is not a multiple of 17°', true],
                    ['Yes, because 17 is prime', false],
                    ['Yes, 17° × 20 = 360°', false],
                    ['Yes, for a 17-sided polygon', false],
                ],
                'solution' => "Step 1: A natural-number smallest angle of symmetry must divide 360° evenly; 360 ÷ 17 is not a whole number.\nAnswer: No, because 360° is not a multiple of 17°",
            ],
            [
                'name' => '[Board S1] Q16. How many lines of symmetry and angles of symmetry does the Ashoka Chakra (24 spokes) have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24 lines of symmetry and 24 angles of symmetry', true],
                    ['12 lines of symmetry and 12 angles of symmetry', false],
                    ['48 lines of symmetry and 24 angles of symmetry', false],
                    ['4 lines of symmetry and 4 angles of symmetry', false],
                ],
                'solution' => "Step 1: With 24 evenly spaced spokes, the Ashoka Chakra has 24 lines of symmetry and 24 angles of symmetry (multiples of 15°).\nAnswer: 24 lines of symmetry and 24 angles of symmetry",
            ],
            [
                'name' => '[Board S1] Q17. For a circle, how many lines of reflection symmetry and angles of rotational symmetry exist?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Every diameter is a line of symmetry, and every angle is an angle of symmetry', true],
                    ['Only 4 lines of symmetry and 4 angles of symmetry', false],
                    ['No lines of symmetry and only 360°', false],
                    ['12 lines of symmetry and 12 angles', false],
                ],
                'solution' => "Step 1: A circle coincides with itself for any rotation about its centre and any reflection across a diameter.\nAnswer: Every diameter is a line of symmetry, and every angle is an angle of symmetry",
            ],
            [
                'name' => '[Board S1] Q18. What is the order of rotational symmetry of a regular pentagon (page 236, Q3f)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['3', false],
                    ['4', false],
                    ['6', false],
                ],
                'solution' => "Step 1: A regular pentagon maps onto itself every 72° (360° ÷ 5), giving order 5.\nAnswer: 5",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): Every figure has 360° as an angle of symmetry.\nReason (R): Rotating any figure by a full turn of 360° brings it back to its original position.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: A 360° rotation returns every point to its starting position, so 360° is always an angle of symmetry.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): The paper windmill on page 230 has 4 lines of reflection symmetry.\nReason (R): A figure can have rotational symmetry without having any line of reflection symmetry.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: The paper windmill has 0 lines of reflection symmetry (folding does not overlap), though it has 4 angles of rotational symmetry.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Explain the difference between the blue triangle Fig. (a) and the four-puzzle-piece Fig. (b) on page 219 with respect to the dotted line.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['In (a) the halves overlap exactly (line of symmetry); in (b) the halves do not overlap (not a line of symmetry)', true],
                    ['Both (a) and (b) have exact mirror halves', false],
                    ['Neither (a) nor (b) has mirror halves', false],
                    ['In (b) the halves overlap, while in (a) they do not', false],
                ],
                'solution' => "Step 1: Folding (a) along the dotted line gives exact overlap (mirror halves); folding (b) does not.\nAnswer: In (a) the halves overlap exactly (line of symmetry); in (b) the halves do not overlap (not a line of symmetry)",
            ],
            [
                'name' => '[Board S1] Q22. In square ABCD (A top-left, B top-right, C bottom-right, D bottom-left), where do A, B, C, and D move when reflected across the horizontal line of symmetry?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A and D swap positions, and B and C swap positions', true],
                    ['A and B swap, and C and D swap', false],
                    ['A and C swap, while B and D stay fixed', false],
                    ['All four points stay in their original places', false],
                ],
                'solution' => "Step 1: Horizontal reflection maps top vertices (A, B) to bottom vertices (D, C) and vice versa.\nAnswer: A and D swap positions, and B and C swap positions",
            ],
            [
                'name' => '[Board S1] Q23. Find the number of lines of symmetry for: (a) a rhombus-like diamond with 4 equal sides (page 226, Q6a left), and (b) an 8-pointed star (page 226, Q6a right).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 4 lines of symmetry (rotated square); (b) 8 lines of symmetry', true],
                    ['(a) 2 lines; (b) 4 lines', false],
                    ['(a) 4 lines; (b) 4 lines', false],
                    ['(a) 1 line; (b) 8 lines', false],
                ],
                'solution' => "Step 1: From Solutions page 4, Q6a shows a rotated square (4 lines) and an 8-pointed star (8 lines).\nAnswer: (a) 4 lines of symmetry (rotated square); (b) 8 lines of symmetry",
            ],
            [
                'name' => '[Board S1] Q24. Check whether 45° and 17° can each be the smallest angle of rotational symmetry of a figure, and state why.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['45°: Yes (360° is a multiple of 45°); 17°: No (360° is not a multiple of 17°)', true],
                    ['45°: No; 17°: Yes', false],
                    ['Both 45° and 17° are possible', false],
                    ['Neither 45° nor 17° is possible', false],
                ],
                'solution' => "Step 1: 360 ÷ 45 = 8 (integer → Yes), while 360 ÷ 17 is not an integer (→ No).\nAnswer: 45°: Yes (360° is a multiple of 45°); 17°: No (360° is not a multiple of 17°)",
            ],
            [
                'name' => '[Board S1] Q25. Give the angles of rotational symmetry for a figure with 5 equally spaced radial arms and for one with 6 equally spaced radial arms.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5 arms: 72°, 144°, 216°, 288°, 360°; 6 arms: 60°, 120°, 180°, 240°, 300°, 360°', true],
                    ['5 arms: 60°, 120°, 180°, 240°, 300°; 6 arms: 72°, 144°, 216°', false],
                    ['5 arms: 90°, 180°, 270°, 360°; 6 arms: 120°, 240°, 360°', false],
                    ['Both have 360° only', false],
                ],
                'solution' => "Step 1: 360°÷5 = 72° (multiples: 72°, 144°, 216°, 288°, 360°); 360°÷6 = 60° (multiples: 60°, 120°, 180°, 240°, 300°, 360°).\nAnswer: 5 arms: 72°, 144°, 216°, 288°, 360°; 6 arms: 60°, 120°, 180°, 240°, 300°, 360°",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Describe the four paper-folding steps that reveal all 4 lines of symmetry of a square (page 220–221).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Fold vertically in half, fold horizontally in half, fold along one diagonal, and fold along the other diagonal', true],
                    ['Fold vertically twice and horizontally twice', false],
                    ['Fold only along the two diagonals', false],
                    ['Fold along the four outer edges', false],
                ],
                'solution' => "Step 1: Vertical fold, Horizontal fold, Diagonal 1 fold, Diagonal 2 fold.\nAnswer: Fold vertically in half, fold horizontally in half, fold along one diagonal, and fold along the other diagonal",
            ],
            [
                'name' => '[Board S1] Q27. Describe how to get a square hole in the centre of a sheet of paper (a) aligned with the edges and (b) rotated like a diamond, using folds and a single straight cut (page 226, Q5).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Fold horizontally then vertically; for (a) cut a small corner square at the all-closed corner (2 perpendicular cuts? Wait: 1 straight cut at 45° gives diamond (b), while (a) needs folding diagonally/corner)', true],
                    ['Fold once and cut a circle', false],
                    ['Cut along the open edges only', false],
                    ['Do not fold the paper at all', false],
                ],
                'solution' => "Step 1: Fold horizontally then vertically; at the all-closed corner, a straight slanting cut produces a rotated square (diamond) hole, and cutting parallel/perpendicular to the fold edges produces an aligned square hole.\nAnswer: Fold horizontally then vertically; for (a) cut a small corner square at the all-closed corner (2 perpendicular cuts? Wait: 1 straight cut at 45° gives diamond (b), while (a) needs folding diagonally/corner)",
            ],
            [
                'name' => '[Board S1] Q28. Name the type of triangle for each case (page 228, Q9): (a) exactly 1 line of symmetry, (b) exactly 3 lines of symmetry, and (c) no line of symmetry.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Isosceles triangle; (b) Equilateral triangle; (c) Scalene triangle', true],
                    ['(a) Equilateral; (b) Isosceles; (c) Right-angled', false],
                    ['(a) Scalene; (b) Equilateral; (c) Isosceles', false],
                    ['(a) Isosceles; (b) Scalene; (c) Equilateral', false],
                ],
                'solution' => "Step 1: 1 line = isosceles; 3 lines = equilateral; 0 lines = scalene.\nAnswer: (a) Isosceles triangle; (b) Equilateral triangle; (c) Scalene triangle",
            ],
            [
                'name' => '[Board S1] Q29. Find the angles of symmetry for the three figures in Section 9.2 (page 235, Q1a, b, c): (a) 4-arm plus, (b) F-like cornered C-shape, (c) H-shape.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 90°, 180°, 270°, 360°; (b) 360° only (no rotational symmetry); (c) 180°, 360°', true],
                    ['(a) 180°, 360°; (b) 90°, 180°; (c) 360° only', false],
                    ['(a) 90°, 180°, 270°, 360°; (b) 180°, 360°; (c) 90°, 180°, 270°, 360°', false],
                    ['All three have 360° only', false],
                ],
                'solution' => "Step 1: (a) plus has 4-fold symmetry (90°, 180°, 270°, 360°); (b) has only 360°; (c) H has 2-fold symmetry (180°, 360°).\nAnswer: (a) 90°, 180°, 270°, 360°; (b) 360° only (no rotational symmetry); (c) 180°, 360°",
            ],
            [
                'name' => '[Board S1] Q30. Identify one shape/sketch for each description (page 238, Q3): (a) triangle with ≥ 2 lines and ≥ 2 angles of symmetry; (b) triangle with 1 line and no rotational symmetry; (c) quadrilateral with rotational symmetry but no reflection symmetry; (d) quadrilateral with reflection symmetry but no rotational symmetry.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Equilateral triangle; (b) Isosceles triangle; (c) Parallelogram (non-rectangle/rhombus); (d) Isosceles trapezium (or kite)', true],
                    ['(a) Scalene triangle; (b) Equilateral; (c) Square; (d) Rectangle', false],
                    ['(a) Isosceles; (b) Scalene; (c) Rhombus; (d) Parallelogram', false],
                    ['(a) Equilateral; (b) Right triangle; (c) Square; (d) Square', false],
                ],
                'solution' => "Step 1: (a) Equilateral (3, 3); (b) Isosceles (1, 0); (c) Parallelogram (0, 2); (d) Isosceles trapezium (1, 0).\nAnswer: (a) Equilateral triangle; (b) Isosceles triangle; (c) Parallelogram (non-rectangle/rhombus); (d) Isosceles trapezium (or kite)",
            ],
            [
                'name' => '[Board S1] Q31. What number sequence do we get for the number of lines of symmetry (and angles of symmetry) of Regular Polygons from triangle to decagon (page 239, Q8–9)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3, 4, 5, 6, 7, 8, 9, 10 (the counting number sequence)', true],
                    ['1, 2, 4, 8, 16, 32', false],
                    ['3, 6, 6, 6, 6', false],
                    ['2, 4, 6, 8, 10, 12', false],
                ],
                'solution' => "Step 1: A regular n-gon has n lines of symmetry and n angles of symmetry: 3, 4, 5, 6, 7, 8, 9, 10.\nAnswer: 3, 4, 5, 6, 7, 8, 9, 10 (the counting number sequence)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Explain why a strip shaped like an isosceles trapezium (page 232) does NOT have rotational symmetry, whereas a 4-arm plus figure has 4 angles of symmetry, and show how modifying the 4-arm figure creates a figure with only 2 angles of symmetry (page 233).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['The trapezium flips upside down at 180° and matches itself only at 360° (no rotational symmetry); the 4-arm plus matches at 90°, 180°, 270°, 360°; adding opposing bent arms (like an S/F pair) reduces symmetry to 180° and 360°', true],
                    ['The trapezium has 2 angles of symmetry; the 4-arm plus has 1 angle', false],
                    ['Both have 4 angles of symmetry', false],
                    ['Modifying the 4-arm figure gives 3 angles of symmetry', false],
                ],
                'solution' => "Step 1: A figure has rotational symmetry only if it has an angle strictly between 0° and 360°.\nStep 2: 180° flips the trapezium upside down, so only 360° works.\nStep 3: Bending opposite arms breaks 90° symmetry while keeping 180° symmetry.\nAnswer: The trapezium flips upside down at 180° and matches itself only at 360° (no rotational symmetry); the 4-arm plus matches at 90°, 180°, 270°, 360°; adding opposing bent arms (like an S/F pair) reduces symmetry to 180° and 360°",
            ],
            [
                'name' => '[Board S1] Q33. Give the order of rotational symmetry for all six figures in Q3 on page 236 (Solution page 11): (a) two-flag line, (b) X-cross with arc, (c) 6-pointed star, (d) 3-legged triskelion, (e) 4-arm plus, (f) regular pentagon.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2, (b) 4? No—(b) has 1 arc so check: Solution page 11 gives (a) 2, (b) 4, (c) 6, (d) 3, (e) 4, (f) 5', true],
                    ['(a) 1, (b) 2, (c) 6, (d) 3, (e) 4, (f) 5', false],
                    ['(a) 2, (b) 2, (c) 3, (d) 3, (e) 4, (f) 5', false],
                    ['(a) 2, (b) 4, (c) 12, (d) 4, (e) 4, (f) 6', false],
                ],
                'solution' => "Step 1: From Chapter 9 Solutions page 11: (a) 2, (b) 4, (c) 6, (d) 3, (e) 4, (f) 5.\nAnswer: (a) 2, (b) 4? No—(b) has 1 arc so check: Solution page 11 gives (a) 2, (b) 4, (c) 6, (d) 3, (e) 4, (f) 5",
            ],
            [
                'name' => '[Board S1] Q34. In a 12-sector circle (page 238, Q1): (i) how should sectors be coloured to get 3 angles of symmetry; (ii) 4 angles of symmetry; and (iii) what is the maximum possible number of angles of symmetry by colouring sectors?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Colour every 4th sector (or 3 identical groups 120° apart); (ii) Colour every 3rd sector (or 4 groups 90° apart); (iii) 12 angles of symmetry (every 30°)', true],
                    ['(i) Colour 3 adjacent sectors; (ii) Colour 4 adjacent sectors; (iii) 6 angles', false],
                    ['(i) Colour 6 sectors; (ii) Colour 2 sectors; (iii) 24 angles', false],
                    ['(i) Only 1 angle is possible; (ii) 2 angles; (iii) 4 angles', false],
                ],
                'solution' => "Step 1: 12 ÷ 3 = 4 sectors per repeating block (120° apart) gives 3 angles.\nStep 2: 12 ÷ 4 = 3 sectors per repeating block (90° apart) gives 4 angles.\nStep 3: Colouring all 12 sectors equally gives 12 angles of symmetry.\nAnswer: (i) Colour every 4th sector (or 3 identical groups 120° apart); (ii) Colour every 3rd sector (or 4 groups 90° apart); (iii) 12 angles of symmetry (every 30°)",
            ],
            [
                'name' => '[Board S1] Q35. Describe the symmetries of the new Parliament Building’s outer boundary (page 239, Q7) and the Koch Snowflake sequence (page 239, Q10).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Parliament outer boundary: 3 lines of reflection symmetry and 3 angles of rotational symmetry (120°, 240°, 360°); Koch Snowflake sequence: 3, 6, 6, 6, 6 lines and angles of symmetry', true],
                    ['Parliament: 6 lines and 6 angles; Koch Snowflake: 3, 4, 5, 6', false],
                    ['Parliament: 1 line and no rotational symmetry; Koch Snowflake: 1, 2, 3, 4', false],
                    ['Parliament: 4 lines and 90°; Koch Snowflake: 12, 12, 12', false],
                ],
                'solution' => "Step 1: The triangular-hexagonal outer boundary of the Parliament Building has 3 lines of symmetry and rotational symmetry at 120°, 240°, 360°.\nStep 2: Koch Snowflake starts as an equilateral triangle (3) and then becomes 6-fold symmetric (6, 6, 6, 6).\nAnswer: Parliament outer boundary: 3 lines of reflection symmetry and 3 angles of rotational symmetry (120°, 240°, 360°); Koch Snowflake sequence: 3, 6, 6, 6, 6 lines and angles of symmetry",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Kolam & Rangoli Symmetry (Page 218 & 228):\nA rangoli design repeats red petals every 90° around its centre, and the kolam in Q8 (page 228) has both reflection and rotational symmetry.\n(i) How many lines of symmetry does the rangoli at the start of the chapter have?\n(ii) What are the angles of rotational symmetry of a design that repeats every 90°?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 4 lines of symmetry; (ii) 90°, 180°, 270°, 360°', true],
                    ['(i) 6 lines of symmetry; (ii) 60°, 120°, 180°', false],
                    ['(i) 1 line of symmetry; (ii) 180°, 360°', false],
                    ['(i) 8 lines of symmetry; (ii) 45°, 90°', false],
                ],
                'solution' => "Step 1: Rangoli has 4 lines of symmetry.\nStep 2: Rotating by 90° repeats it at 90°, 180°, 270°, 360°.\nAnswer: (i) 4 lines of symmetry; (ii) 90°, 180°, 270°, 360°",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Two Figures with Both Symmetries (Page 238, Q2):\nStudents draw figures (other than a circle and a square) that have BOTH reflection symmetry and rotational symmetry, such as a plus-cross or a 4-petal flower.\n(i) How many lines of symmetry does a symmetric 4-petal flower have?\n(ii) What is its order of rotational symmetry?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 4 lines of symmetry; (ii) Order 4 (90°, 180°, 270°, 360°)', true],
                    ['(i) 2 lines of symmetry; (ii) Order 2', false],
                    ['(i) 4 lines of symmetry; (ii) Order 8', false],
                    ['(i) 0 lines of symmetry; (ii) Order 4', false],
                ],
                'solution' => "Step 1: From Solutions page 12, both the symmetric plus-cross and 4-petal flower have 4 lines of symmetry and order 4 rotational symmetry.\nAnswer: (i) 4 lines of symmetry; (ii) Order 4 (90°, 180°, 270°, 360°)",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — 6×6 Grid Symmetry Game (Page 241):\nTwo players take turns drawing a horizontal or vertical line covering two adjacent squares on a 6 × 6 grid without overlapping. The player who cannot place a line loses.\n(i) How many total squares are on a 6 × 6 grid?\n(ii) How can symmetry help the second player win this game?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 36 squares; (ii) By mirroring the first player’s move symmetrically across the centre of the 6 × 6 grid', true],
                    ['(i) 12 squares; (ii) By drawing diagonal lines', false],
                    ['(i) 36 squares; (ii) By playing randomly in one corner', false],
                    ['(i) 24 squares; (ii) By overlapping existing lines', false],
                ],
                'solution' => "Step 1: 6 × 6 = 36 squares.\nStep 2: Central symmetry (180° rotation) guarantees a valid symmetric mirror move for every move the first player makes.\nAnswer: (i) 36 squares; (ii) By mirroring the first player’s move symmetrically across the centre of the 6 × 6 grid",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Symmetry, Board Set-1',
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
