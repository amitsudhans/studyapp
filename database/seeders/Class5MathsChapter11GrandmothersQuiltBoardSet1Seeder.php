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

class Class5MathsChapter11GrandmothersQuiltBoardSet1Seeder extends Seeder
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
            ['name' => "Chapter 11: Grandmother's Quilt", 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: MCQs (Q1-Q18) & Assertion-Reason (Q19-Q20)
            [
                'name' => 'Q1. What is the length of the border of a shape called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The length of the border (boundary) of a shape is called its perimeter.',
                'options' => [
                    ['Perimeter', true],
                    ['Area', false],
                    ['Volume', false],
                    ['Diagonal', false],
                ],
            ],
            [
                'name' => 'Q2. Find the perimeter of a regular pentagon whose each side measures 4 cm.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A pentagon has 5 equal sides of 4 cm each, so Perimeter = 5 × 4 = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['16 cm', false],
                    ['24 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => 'Q3. An hourglass-like shape (p. 142) is made of 6 equal sides of 5 cm each. What is its perimeter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Perimeter = 6 × 5 cm = 30 cm.',
                'options' => [
                    ['30 cm', true],
                    ['25 cm', false],
                    ['20 cm', false],
                    ['35 cm', false],
                ],
            ],
            [
                'name' => 'Q4. Which of the following shapes leaves gaps when used to cover a rectangular table top?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Circles do not tile a surface without gaps, whereas triangles, squares, and rectangles do.',
                'options' => [
                    ['Circles', true],
                    ['Squares', false],
                    ['Rectangles', false],
                    ['Triangles', false],
                ],
            ],
            [
                'name' => 'Q5. How many triangles cover Table 1 on p. 143?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Table 1 has 5 × 2 = 10 squares, each split into 2 triangles, giving 20 triangles.',
                'options' => [
                    ['20 triangles', true],
                    ['10 triangles', false],
                    ['16 triangles', false],
                    ['18 triangles', false],
                ],
            ],
            [
                'name' => 'Q6. How many squares cover Table 3 on p. 143?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Table 3 has 6 columns and 3 rows of squares: 6 × 3 = 18 squares.',
                'options' => [
                    ['18 squares', true],
                    ['16 squares', false],
                    ['20 squares', false],
                    ['12 squares', false],
                ],
            ],
            [
                'name' => 'Q7. On Preetha’s 9 × 6 unit-square desk (p. 144), how many 1 × 1 blue squares are needed to cover the whole desk?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 × 6 = 54 blue unit squares.',
                'options' => [
                    ['54', true],
                    ['48', false],
                    ['60', false],
                    ['36', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 145, rectangle A is 3 × 4 units, B is 2 × 4 units, and C is 2 × 5 units. Which rectangle has the largest area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area of A = 12, B = 8, C = 10 unit squares. So A has the largest area.',
                'options' => [
                    ['Rectangle A (12 unit squares)', true],
                    ['Rectangle B (8 unit squares)', false],
                    ['Rectangle C (10 unit squares)', false],
                    ['All have equal area', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 145, Garden A is 2 cm × 4 cm and Garden B is 4 cm × 2 cm. What is the area of each garden?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both Garden A and Garden B have area 8 sq cm.',
                'options' => [
                    ['8 sq cm each', true],
                    ['6 sq cm each', false],
                    ['10 sq cm each', false],
                    ['Garden A is 8 sq cm, Garden B is 12 sq cm', false],
                ],
            ],
            [
                'name' => 'Q10. What is the formula for the area of a rectangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area of Rectangle = Length × Breadth.',
                'options' => [
                    ['Length × Breadth', true],
                    ['2 × (Length + Breadth)', false],
                    ['Length + Breadth', false],
                    ['4 × Length', false],
                ],
            ],
            [
                'name' => 'Q11. Grandmother arranges 6 rows of 4 square patches each. How many patches does she need?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 4 = 24 patches.',
                'options' => [
                    ['24 patches', true],
                    ['10 patches', false],
                    ['20 patches', false],
                    ['28 patches', false],
                ],
            ],
            [
                'name' => 'Q12. What is the area of a square whose side is 5 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area of Square = Length × Length = 5 × 5 = 25 sq cm.',
                'options' => [
                    ['25 sq cm', true],
                    ['20 sq cm', false],
                    ['10 sq cm', false],
                    ['15 sq cm', false],
                ],
            ],
            [
                'name' => 'Q13. What is the perimeter of a square whose side is 5 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Perimeter of Square = 4 × Length = 4 × 5 = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['25 cm', false],
                    ['10 cm', false],
                    ['15 cm', false],
                ],
            ],
            [
                'name' => 'Q14. What is the perimeter of a rectangle with length 6 cm and breadth 4 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Perimeter = 2 × 6 + 2 × 4 = 12 + 8 = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['24 cm', false],
                    ['10 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => 'Q15. On p. 150, square (a) is 3 × 3 units and triangle (b) has base 6 units and height 3 units. How do their areas compare?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area of (a) = 3 × 3 = 9 unit squares. Area of (b) = 1/2 × 6 × 3 = 9 unit squares. Their areas are equal.',
                'options' => [
                    ['Both have equal area (9 unit squares)', true],
                    ['Shape (a) has smaller area', false],
                    ['Shape (b) has smaller area', false],
                    ['Shape (b) is twice shape (a)', false],
                ],
            ],
            [
                'name' => 'Q16. Find the area of a rectangular field whose length is 42 m and breadth is 34 m.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area = 42 × 34 = 1,428 sq m.',
                'options' => [
                    ['1,428 sq m', true],
                    ['152 sq m', false],
                    ['1,408 sq m', false],
                    ['1,328 sq m', false],
                ],
            ],
            [
                'name' => 'Q17. The area of a rectangular garden is 64 sq m and its length is 16 m. What is its breadth?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Breadth = Area ÷ Length = 64 ÷ 16 = 4 m.',
                'options' => [
                    ['4 m', true],
                    ['8 m', false],
                    ['16 m', false],
                    ['32 m', false],
                ],
            ],
            [
                'name' => 'Q18. In the tile-and-die game on p. 154, the player who makes the perimeter equal to _____ wins the game.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The game rule states: "The one who makes the perimeter 24 wins the game."',
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['10', false],
                    ['18', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): We choose a square as the standard unit for measuring area. Reason (R): A square has all sides of equal length and tiles a region without gaps or overlaps.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
            ],
            [
                'name' => 'Q20. Assertion (A): Whenever the area of a rectangle increases, its perimeter must also increase. Reason (R): Two shapes with the same area can have different perimeters.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (e.g., 1×8 has area 8 and perimeter 18, while 3×3 has larger area 9 and smaller perimeter 12), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. State the area of Table 1 (in triangle units), Table 3 (in square units), and Table 4 (in rectangle units) on p. 143.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Table 1 = 20 triangle units; Table 3 = 18 square units; Table 4 = 16 rectangle units.',
                'options' => [
                    ['20 triangle units, 18 square units, 16 rectangle units', true],
                    ['10 triangle units, 18 square units, 12 rectangle units', false],
                    ['20 triangle units, 16 square units, 18 rectangle units', false],
                    ['16 triangle units, 18 square units, 20 rectangle units', false],
                ],
            ],
            [
                'name' => 'Q22. Give two possible pairs of (Length, Breadth) for rectangles with perimeter 26 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Perimeter = 2(L + B) = 26 → L + B = 13 cm. Examples: 8 cm × 5 cm and 9 cm × 4 cm.',
                'options' => [
                    ['8 cm × 5 cm and 9 cm × 4 cm', true],
                    ['10 cm × 5 cm and 8 cm × 8 cm', false],
                    ['13 cm × 13 cm and 6 cm × 7 cm', false],
                    ['7 cm × 5 cm and 6 cm × 4 cm', false],
                ],
            ],
            [
                'name' => 'Q23. Give two possible pairs of (Length, Breadth) for rectangles with perimeter 18 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Perimeter = 2(L + B) = 18 → L + B = 9 cm. Examples: 6 cm × 3 cm and 5 cm × 4 cm.',
                'options' => [
                    ['6 cm × 3 cm and 5 cm × 4 cm', true],
                    ['9 cm × 9 cm and 5 cm × 4 cm', false],
                    ['7 cm × 3 cm and 6 cm × 4 cm', false],
                    ['8 cm × 2 cm and 5 cm × 3 cm', false],
                ],
            ],
            [
                'name' => 'Q24. Find the area and perimeter of shape (d) on p. 152 (a 3 cm × 3 cm square).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = 3 × 3 = 9 sq cm; Perimeter = 4 × 3 = 12 cm.',
                'options' => [
                    ['Area = 9 sq cm, Perimeter = 12 cm', true],
                    ['Area = 12 sq cm, Perimeter = 9 cm', false],
                    ['Area = 6 sq cm, Perimeter = 12 cm', false],
                    ['Area = 9 sq cm, Perimeter = 9 cm', false],
                ],
            ],
            [
                'name' => 'Q25. On p. 149, shape (a) is 9 cm long and 2 cm wide. Find its area and perimeter.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = 9 × 2 = 18 sq cm; Perimeter = 2(9 + 2) = 22 cm.',
                'options' => [
                    ['Area = 18 sq cm, Perimeter = 22 cm', true],
                    ['Area = 22 sq cm, Perimeter = 18 cm', false],
                    ['Area = 18 sq cm, Perimeter = 11 cm', false],
                    ['Area = 16 sq cm, Perimeter = 20 cm', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Preetha’s desk is 9 × 6 unit squares (54 unit squares). Each green triangle is half a unit square, and each red triangle has base 3 and height 3. How many green triangles and how many red triangles cover the desk?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Green triangles: 54 × 2 = 108. Red triangle area = 1/2 × 3 × 3 = 4.5 sq units → 54 ÷ 4.5 = 12 red triangles.',
                'options' => [
                    ['108 green triangles and 12 red triangles', true],
                    ['54 green triangles and 12 red triangles', false],
                    ['108 green triangles and 18 red triangles', false],
                    ['27 green triangles and 9 red triangles', false],
                ],
            ],
            [
                'name' => 'Q27. Compare the areas of rectangles A (3 × 4), B (2 × 4), and C (2 × 5) on p. 145, and order them from largest to smallest.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Area of A = 12 sq units, B = 8 sq units, C = 10 sq units. Descending order: A > C > B.',
                'options' => [
                    ['A (12) > C (10) > B (8)', true],
                    ['C (10) > A (12) > B (8)', false],
                    ['A (12) > B (8) > C (10)', false],
                    ['B (8) > C (10) > A (12)', false],
                ],
            ],
            [
                'name' => 'Q28. Find the area and perimeter of shape (a) 6 cm × 5 cm and shape (b) 4 cm × 6 cm on p. 152.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Shape (a): Area = 30 sq cm, Perimeter = 22 cm. Shape (b): Area = 24 sq cm, Perimeter = 20 cm.',
                'options' => [
                    ['(a) 30 sq cm, 22 cm; (b) 24 sq cm, 20 cm', true],
                    ['(a) 22 sq cm, 30 cm; (b) 20 sq cm, 24 cm', false],
                    ['(a) 30 sq cm, 11 cm; (b) 24 sq cm, 10 cm', false],
                    ['(a) 36 sq cm, 24 cm; (b) 24 sq cm, 20 cm', false],
                ],
            ],
            [
                'name' => 'Q29. Find the area and perimeter of shape (c) 12 cm × 3 cm and shape (e) 6 cm × 4 cm on p. 152.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Shape (c): Area = 36 sq cm, Perimeter = 30 cm. Shape (e): Area = 24 sq cm, Perimeter = 20 cm.',
                'options' => [
                    ['(c) 36 sq cm, 30 cm; (e) 24 sq cm, 20 cm', true],
                    ['(c) 30 sq cm, 36 cm; (e) 24 sq cm, 20 cm', false],
                    ['(c) 36 sq cm, 15 cm; (e) 24 sq cm, 10 cm', false],
                    ['(c) 32 sq cm, 30 cm; (e) 20 sq cm, 20 cm', false],
                ],
            ],
            [
                'name' => 'Q30. A rectangular figure on p. 153 has total width 32 cm, top-left section height 6 cm, and bottom-left section height 12 cm. Find the total area of the rectangle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Total height = 6 cm + 12 cm = 18 cm. Total area = 32 cm × 18 cm = 576 sq cm.',
                'options' => [
                    ['576 sq cm', true],
                    ['384 sq cm', false],
                    ['192 sq cm', false],
                    ['512 sq cm', false],
                ],
            ],
            [
                'name' => 'Q31. Trisha compares a 2 × 3 rectangle (area 6, perimeter 10) and a 3 × 4 rectangle (area 12, perimeter 14) and claims increasing area ALWAYS increases perimeter. Give a counterexample using rectangles of area 8 and area 9.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A 1 × 8 rectangle has area 8 and perimeter 18, whereas a 3 × 3 square/rectangle has larger area 9 but smaller perimeter 12. So Trisha’s claim is not always true.',
                'options' => [
                    ['1 × 8 (area 8, perimeter 18) vs 3 × 3 (area 9, perimeter 12)', true],
                    ['2 × 4 (area 8, perimeter 12) vs 1 × 9 (area 9, perimeter 20)', false],
                    ['2 × 3 (area 6, perimeter 10) vs 3 × 4 (area 12, perimeter 14)', false],
                    ['1 × 4 (area 4, perimeter 10) vs 2 × 4 (area 8, perimeter 12)', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. On pp. 147–148, six shapes are drawn on a 1 cm grid: (a) 5×2, (b) 2×5, (c) 3×4, (d) 4×3, (e) 8×1, (f) 12×1. Find the area and perimeter of each, and explain what you notice about shapes (c), (d), and (f).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) & (b): area 10 sq cm, perimeter 14 cm. (c) & (d): area 12 sq cm, perimeter 14 cm. (e): area 8 sq cm, perimeter 18 cm. (f): area 12 sq cm, perimeter 26 cm. Shapes (c), (d), and (f) all have the same area (12 sq cm), yet (f) has a much larger perimeter (26 cm) than (c) and (d) (14 cm).',
                'options' => [
                    ['(a),(b): 10 cm², 14 cm; (c),(d): 12 cm², 14 cm; (e): 8 cm², 18 cm; (f): 12 cm², 26 cm', true],
                    ['All six shapes have area 12 cm² and perimeter 14 cm', false],
                    ['(c),(d),(f) have area 12 cm² and identical perimeter 14 cm', false],
                    ['(a),(b): 12 cm², 14 cm; (e): 10 cm², 18 cm; (f): 12 cm², 24 cm', false],
                ],
            ],
            [
                'name' => 'Q33. Explain why triangles, squares, and rectangles can be used to find the area of a table top (p. 143) while circles cannot. Also state which classroom objects (Notebooks, Lunch boxes, Pencil boxes, Maths textbooks) tile cleanly.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Triangles, squares, and rectangles tile completely without leaving gaps or overlaps. Circles leave gaps between them, so they cannot measure area accurately. Rectangular objects like Notebooks, Pencil boxes, and Maths textbooks cover a table completely without gaps.',
                'options' => [
                    ['Triangles/squares/rectangles tile without gaps; circles leave gaps; Notebooks/Pencil boxes/Textbooks tile', true],
                    ['Circles tile without gaps; squares leave gaps', false],
                    ['Only circles can measure area accurately', false],
                    ['None of the classroom objects can cover a table', false],
                ],
            ],
            [
                'name' => 'Q34. A rectangular field has length 42 m and breadth 34 m. A rectangular garden has area 64 sq m and length 16 m. Find: (a) Area and perimeter of the field, (b) Breadth and perimeter of the garden.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Field: Area = 42 × 34 = 1,428 sq m; Perimeter = 2(42 + 34) = 152 m. Garden: Breadth = 64 ÷ 16 = 4 m; Perimeter = 2(16 + 4) = 40 m.',
                'options' => [
                    ['Field: 1,428 sq m, 152 m; Garden: breadth 4 m, perimeter 40 m', true],
                    ['Field: 1,428 sq m, 76 m; Garden: breadth 4 m, perimeter 20 m', false],
                    ['Field: 1,328 sq m, 152 m; Garden: breadth 8 m, perimeter 48 m', false],
                    ['Field: 1,428 sq m, 152 m; Garden: breadth 16 m, perimeter 64 m', false],
                ],
            ],
            [
                'name' => 'Q35. Draw/describe two different rectangles having perimeter 26 cm and find their areas, and two different rectangles having perimeter 18 cm and find their areas. Do rectangles with the same perimeter always have the same area?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'For perimeter 26 cm (L+B=13): e.g., 10×3 (area 30 sq cm) and 8×5 (area 40 sq cm). For perimeter 18 cm (L+B=9): e.g., 7×2 (area 14 sq cm) and 5×4 (area 20 sq cm). No, rectangles with the same perimeter can have different areas.',
                'options' => [
                    ['No; e.g., P=26: 10×3 (30 cm²) & 8×5 (40 cm²); P=18: 7×2 (14 cm²) & 5×4 (20 cm²)', true],
                    ['Yes; rectangles with the same perimeter always have the same area', false],
                    ['P=26 gives area 26 cm² always; P=18 gives area 18 cm² always', false],
                    ['No; P=26: 13×1 (13 cm²) & 12×2 (24 cm²) only', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Grandmother’s Quilt & Patchwork): Grandmother makes a patchwork of 6 rows of 4 square patches (each 1 cm × 1 cm). Answer: (i) Total number of patches, (ii) Area of the patchwork, (iii) Perimeter of the patchwork.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6 × 4 = 24 patches; (ii) 6 × 4 = 24 sq cm; (iii) 2(6 + 4) = 20 cm.',
                'options' => [
                    ['(i) 24 patches, (ii) 24 sq cm, (iii) 20 cm', true],
                    ['(i) 24 patches, (ii) 24 sq cm, (iii) 24 cm', false],
                    ['(i) 10 patches, (ii) 20 sq cm, (iii) 24 cm', false],
                    ['(i) 24 patches, (ii) 20 sq cm, (iii) 10 cm', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Two Gardens on Grid): On p. 145, Garden A measures 2 cm × 4 cm and Garden B measures 4 cm × 2 cm. Answer: (i) Area of Garden A, (ii) Area of Garden B, (iii) Total area of both gardens together.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8 sq cm; (ii) 8 sq cm; (iii) 8 + 8 = 16 sq cm.',
                'options' => [
                    ['(i) 8 sq cm, (ii) 8 sq cm, (iii) 16 sq cm', true],
                    ['(i) 6 sq cm, (ii) 8 sq cm, (iii) 14 sq cm', false],
                    ['(i) 8 sq cm, (ii) 12 sq cm, (iii) 20 sq cm', false],
                    ['(i) 12 sq cm, (ii) 12 sq cm, (iii) 24 sq cm', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Tile & Die Game): On p. 154, Player 1 rolls 4 and arranges 4 unit-square tiles into an L-shape with perimeter 10. Player 2 rolls 1, adds 1 tile, and gets perimeter 12. They continue until perimeter reaches 24. Answer: (i) Area of Player 1’s 4-tile shape, (ii) Area after Player 2 adds 1 tile, (iii) Target perimeter to win.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 4 sq units; (ii) 5 sq units; (iii) 24 units.',
                'options' => [
                    ['(i) 4 sq units, (ii) 5 sq units, (iii) 24 units', true],
                    ['(i) 10 sq units, (ii) 12 sq units, (iii) 24 units', false],
                    ['(i) 4 sq units, (ii) 5 sq units, (iii) 12 units', false],
                    ['(i) 8 sq units, (ii) 10 sq units, (iii) 24 units', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, "Grandmother's Quilt, Board Set-1", $questions);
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
