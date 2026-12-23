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

class Class5MathsChapter11GrandmothersQuiltBoardSet2Seeder extends Seeder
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
                'name' => 'Q1. What is the region covered by a flat shape called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The region covered by a shape is called its area.',
                'options' => [
                    ['Area', true],
                    ['Perimeter', false],
                    ['Border', false],
                    ['Edge', false],
                ],
            ],
            [
                'name' => 'Q2. How many rectangles cover Table 4 on p. 143?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Table 4 has 4 columns × 4 rows = 16 rectangles.',
                'options' => [
                    ['16 rectangles', true],
                    ['18 rectangles', false],
                    ['20 rectangles', false],
                    ['12 rectangles', false],
                ],
            ],
            [
                'name' => 'Q3. Which of these objects can cover a table top completely without gaps or overlaps?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rectangular Maths textbooks of the same size tile a table top without gaps.',
                'options' => [
                    ['Maths textbooks of the same size', true],
                    ['Circular plates', false],
                    ['Tennis balls', false],
                    ['Round coins', false],
                ],
            ],
            [
                'name' => 'Q4. On Preetha’s 54-unit-square desk (p. 144), how many green triangles (each half a unit square) cover the desk?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '54 × 2 = 108 green triangles.',
                'options' => [
                    ['108', true],
                    ['54', false],
                    ['27', false],
                    ['72', false],
                ],
            ],
            [
                'name' => 'Q5. On p. 145, what is the area of Rectangle C (2 units × 5 units)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 5 = 10 unit squares.',
                'options' => [
                    ['10 unit squares', true],
                    ['8 unit squares', false],
                    ['12 unit squares', false],
                    ['14 unit squares', false],
                ],
            ],
            [
                'name' => 'Q6. Why is a square chosen as the standard unit for measuring area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square has all sides of equal length and tiles without gaps or overlaps.',
                'options' => [
                    ['All its sides are equal and it tiles without gaps', true],
                    ['It has curved sides', false],
                    ['It is the only shape with 3 sides', false],
                    ['It cannot be placed in rows and columns', false],
                ],
            ],
            [
                'name' => 'Q7. What is the perimeter of a rectangle of length 5 cm and breadth 2 cm (p. 147 shape a)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(5 + 2) = 14 cm.',
                'options' => [
                    ['14 cm', true],
                    ['10 cm', false],
                    ['12 cm', false],
                    ['7 cm', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 148, shape (e) is 8 cm long and 1 cm wide. What is its perimeter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Perimeter = 2(8 + 1) = 18 cm.',
                'options' => [
                    ['18 cm', true],
                    ['8 cm', false],
                    ['16 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 148, shape (f) is 12 cm long and 1 cm wide. What are its area and perimeter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area = 12 × 1 = 12 sq cm; Perimeter = 2(12 + 1) = 26 cm.',
                'options' => [
                    ['Area = 12 sq cm, Perimeter = 26 cm', true],
                    ['Area = 26 sq cm, Perimeter = 12 cm', false],
                    ['Area = 12 sq cm, Perimeter = 13 cm', false],
                    ['Area = 12 sq cm, Perimeter = 24 cm', false],
                ],
            ],
            [
                'name' => 'Q10. On p. 149, shape (a) is 9 cm × 2 cm. What is its area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 × 2 = 18 sq cm.',
                'options' => [
                    ['18 sq cm', true],
                    ['22 sq cm', false],
                    ['11 sq cm', false],
                    ['9 sq cm', false],
                ],
            ],
            [
                'name' => 'Q11. What is the formula for the perimeter of a rectangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Perimeter = 2 × Length + 2 × Breadth.',
                'options' => [
                    ['2 × Length + 2 × Breadth', true],
                    ['Length × Breadth', false],
                    ['4 × Length', false],
                    ['Length × Length', false],
                ],
            ],
            [
                'name' => 'Q12. What is the formula for the perimeter of a square?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Perimeter of Square = 4 × Length.',
                'options' => [
                    ['4 × Length', true],
                    ['Length × Length', false],
                    ['2 × Length', false],
                    ['Length + 4', false],
                ],
            ],
            [
                'name' => 'Q13. Find the area of shape (b) on p. 152 measuring 4 cm by 6 cm.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 6 = 24 sq cm.',
                'options' => [
                    ['24 sq cm', true],
                    ['20 sq cm', false],
                    ['10 sq cm', false],
                    ['16 sq cm', false],
                ],
            ],
            [
                'name' => 'Q14. Find the perimeter of shape (c) on p. 152 measuring 12 cm by 3 cm.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(12 + 3) = 30 cm.',
                'options' => [
                    ['30 cm', true],
                    ['36 cm', false],
                    ['15 cm', false],
                    ['24 cm', false],
                ],
            ],
            [
                'name' => 'Q15. Find the area of shape (d) on p. 152 (a 3 cm × 3 cm square).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 3 = 9 sq cm.',
                'options' => [
                    ['9 sq cm', true],
                    ['12 sq cm', false],
                    ['6 sq cm', false],
                    ['18 sq cm', false],
                ],
            ],
            [
                'name' => 'Q16. Find the perimeter of a rectangular field of length 42 m and breadth 34 m.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(42 + 34) = 2 × 76 = 152 m.',
                'options' => [
                    ['152 m', true],
                    ['76 m', false],
                    ['1,428 m', false],
                    ['148 m', false],
                ],
            ],
            [
                'name' => 'Q17. On p. 153 Q6, a rectangle is 32 cm wide and 6 cm + 12 cm tall. What is its total area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Height = 6 + 12 = 18 cm; Area = 32 × 18 = 576 sq cm.',
                'options' => [
                    ['576 sq cm', true],
                    ['384 sq cm', false],
                    ['192 sq cm', false],
                    ['100 sq cm', false],
                ],
            ],
            [
                'name' => 'Q18. If a rectangle has length 6 cm and breadth 4 cm, its area is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 4 = 24 sq cm.',
                'options' => [
                    ['24 sq cm', true],
                    ['20 sq cm', false],
                    ['10 sq cm', false],
                    ['12 sq cm', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Circles cannot be used to measure area by tiling without gaps. Reason (R): When circles are placed side by side, empty curved spaces remain between them.',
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
                'name' => 'Q20. Assertion (A): On p. 150, the area of the 3 × 3 square (a) is less than the area of the triangle (b) of base 6 and height 3. Reason (R): Both shapes have an area of 9 unit squares.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (they are equal, not less), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Find the perimeter of a 5-sided equal figure of side 4 cm and a 6-sided equal figure of side 5 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '5 × 4 = 20 cm and 6 × 5 = 30 cm.',
                'options' => [
                    ['20 cm and 30 cm', true],
                    ['20 cm and 25 cm', false],
                    ['16 cm and 30 cm', false],
                    ['25 cm and 30 cm', false],
                ],
            ],
            [
                'name' => 'Q22. Name three shapes that tile a flat surface without gaps or overlaps.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Squares, rectangles, and triangles.',
                'options' => [
                    ['Squares, rectangles, and triangles', true],
                    ['Circles, ovals, and spheres', false],
                    ['Circles, squares, and cylinders', false],
                    ['Only circles', false],
                ],
            ],
            [
                'name' => 'Q23. Find the area and perimeter of a 5 cm × 5 cm square.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = 5 × 5 = 25 sq cm; Perimeter = 4 × 5 = 20 cm.',
                'options' => [
                    ['Area = 25 sq cm, Perimeter = 20 cm', true],
                    ['Area = 20 sq cm, Perimeter = 25 cm', false],
                    ['Area = 10 sq cm, Perimeter = 20 cm', false],
                    ['Area = 25 sq cm, Perimeter = 25 cm', false],
                ],
            ],
            [
                'name' => 'Q24. A rectangular garden has area 64 sq m and length 16 m. Find its breadth and perimeter.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Breadth = 64 ÷ 16 = 4 m; Perimeter = 2(16 + 4) = 40 m.',
                'options' => [
                    ['Breadth = 4 m, Perimeter = 40 m', true],
                    ['Breadth = 4 m, Perimeter = 20 m', false],
                    ['Breadth = 8 m, Perimeter = 48 m', false],
                    ['Breadth = 6 m, Perimeter = 44 m', false],
                ],
            ],
            [
                'name' => 'Q25. On p. 147, Trisha’s first rectangle is 2 × 3 and her second is 3 × 4. Find the area and perimeter of her second rectangle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = 3 × 4 = 12 sq units; Perimeter = 2(3 + 4) = 14 units.',
                'options' => [
                    ['Area = 12 sq units, Perimeter = 14 units', true],
                    ['Area = 6 sq units, Perimeter = 10 units', false],
                    ['Area = 12 sq units, Perimeter = 12 units', false],
                    ['Area = 14 sq units, Perimeter = 12 units', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Preetha’s desk is 9 × 6 = 54 unit squares. How many red triangles (base 3, height 3) are needed to cover the desk?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each red triangle covers 1/2 × 3 × 3 = 4.5 unit squares. Number of triangles = 54 ÷ 4.5 = 12.',
                'options' => [
                    ['12 red triangles', true],
                    ['9 red triangles', false],
                    ['18 red triangles', false],
                    ['6 red triangles', false],
                ],
            ],
            [
                'name' => 'Q27. Find the area and perimeter of shape (c) 3 cm × 4 cm and shape (f) 12 cm × 1 cm on p. 148. What do you notice?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Both have area 12 sq cm, but (c) has perimeter 14 cm while (f) has perimeter 26 cm. Shapes with equal area can have different perimeters.',
                'options' => [
                    ['Both area 12 sq cm; perimeters 14 cm and 26 cm (equal area, different perimeters)', true],
                    ['Areas 12 sq cm and 13 sq cm; both perimeters 14 cm', false],
                    ['Both area 14 sq cm; perimeters 12 cm and 26 cm', false],
                    ['Both area 12 sq cm; both perimeters 26 cm', false],
                ],
            ],
            [
                'name' => 'Q28. Find the area and perimeter of shape (a) 6 cm × 5 cm and shape (e) 6 cm × 4 cm on p. 152.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Area = 30 sq cm, Perimeter = 22 cm; (e) Area = 24 sq cm, Perimeter = 20 cm.',
                'options' => [
                    ['(a) 30 sq cm, 22 cm; (e) 24 sq cm, 20 cm', true],
                    ['(a) 30 sq cm, 20 cm; (e) 24 sq cm, 22 cm', false],
                    ['(a) 22 sq cm, 30 cm; (e) 20 sq cm, 24 cm', false],
                    ['(a) 30 sq cm, 22 cm; (e) 20 sq cm, 20 cm', false],
                ],
            ],
            [
                'name' => 'Q29. Find the area of a rectangular field of length 42 m and breadth 34 m, and find its perimeter.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Area = 42 × 34 = 1,428 sq m; Perimeter = 2(42 + 34) = 152 m.',
                'options' => [
                    ['Area = 1,428 sq m, Perimeter = 152 m', true],
                    ['Area = 1,428 sq m, Perimeter = 76 m', false],
                    ['Area = 1,328 sq m, Perimeter = 152 m', false],
                    ['Area = 1,528 sq m, Perimeter = 148 m', false],
                ],
            ],
            [
                'name' => 'Q30. Why does Grandmother’s 6 × 4 patchwork on p. 150 equal 24 patches without counting one by one?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'There are 6 rows of 4 patches each, so multiplying Length × Breadth (6 × 4 = 24) gives the total area in patches.',
                'options' => [
                    ['6 rows × 4 columns = 24 patches (Area = Length × Breadth)', true],
                    ['6 + 4 = 10 patches', false],
                    ['2 × (6 + 4) = 20 patches', false],
                    ['6 × 6 = 36 patches', false],
                ],
            ],
            [
                'name' => 'Q31. On p. 154, a player arranges 4 unit-square tiles in an L-shape (perimeter 10) and another adds 1 tile to make perimeter 12. How does adding 1 tile increase the perimeter by 2?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Attaching 1 square tile along 1 edge hides 1 unit edge and exposes 3 new unit edges, so the net change in perimeter is +3 − 1 = +2.',
                'options' => [
                    ['1 edge is hidden and 3 new edges are exposed, adding +2 to perimeter', true],
                    ['4 new edges are exposed with none hidden', false],
                    ['Perimeter always stays 10 when tiles are added', false],
                    ['Adding 1 tile decreases perimeter by 2', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Find the area and perimeter of all five shapes on p. 152: (a) 6 × 5, (b) 4 × 6, (c) 12 × 3, (d) 3 × 3, and (e) 6 × 4.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 30 sq cm, 22 cm; (b) 24 sq cm, 20 cm; (c) 36 sq cm, 30 cm; (d) 9 sq cm, 12 cm; (e) 24 sq cm, 20 cm.',
                'options' => [
                    ['(a) 30, 22; (b) 24, 20; (c) 36, 30; (d) 9, 12; (e) 24, 20', true],
                    ['(a) 22, 30; (b) 20, 24; (c) 30, 36; (d) 12, 9; (e) 20, 24', false],
                    ['(a) 30, 22; (b) 24, 20; (c) 36, 30; (d) 9, 9; (e) 24, 24', false],
                    ['(a) 30, 24; (b) 24, 20; (c) 32, 30; (d) 9, 12; (e) 24, 22', false],
                ],
            ],
            [
                'name' => 'Q33. Compare Table 1 (20 triangles), Table 2 (8 circles), Table 3 (18 squares), and Table 4 (16 rectangles) on p. 143. Explain which shapes measure area without gaps and how square grids make comparing shapes A (3×4), B (2×4), and C (2×5) easy.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Triangles, squares, and rectangles tile without gaps, whereas circles leave gaps. On a square grid, we count unit squares: A = 12, B = 8, C = 10, showing A is largest even though C is taller.',
                'options' => [
                    ['Triangles/squares/rectangles tile; circles leave gaps; Grid shows A=12 > C=10 > B=8', true],
                    ['Circles tile best; Grid shows C=12 > A=10 > B=8', false],
                    ['Only triangles tile; A, B, and C have equal area', false],
                    ['All four tables have equal area 18', false],
                ],
            ],
            [
                'name' => 'Q34. On p. 153 Q6, a rectangle is 32 cm long and divided vertically into 6 cm and 12 cm parts. Find: (a) Total height, (b) Total area, (c) Total perimeter, and (d) Area of the top 32 cm × 6 cm strip.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) Height = 6 + 12 = 18 cm. (b) Total area = 32 × 18 = 576 sq cm. (c) Perimeter = 2(32 + 18) = 100 cm. (d) Top strip area = 32 × 6 = 192 sq cm.',
                'options' => [
                    ['(a) 18 cm, (b) 576 sq cm, (c) 100 cm, (d) 192 sq cm', true],
                    ['(a) 18 cm, (b) 576 sq cm, (c) 50 cm, (d) 192 sq cm', false],
                    ['(a) 12 cm, (b) 384 sq cm, (c) 88 cm, (d) 192 sq cm', false],
                    ['(a) 18 cm, (b) 566 sq cm, (c) 100 cm, (d) 182 sq cm', false],
                ],
            ],
            [
                'name' => 'Q35. Draw two rectangles of perimeter 26 cm (e.g., 10×3 and 7×6) and two rectangles of perimeter 18 cm (e.g., 7×2 and 5×4). Calculate the area of each and state which rectangle gives the maximum area for each perimeter.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'For P = 26 cm: 10×3 has area 30 sq cm, 7×6 has area 42 sq cm (maximum among integer sides). For P = 18 cm: 7×2 has area 14 sq cm, 5×4 has area 20 sq cm (maximum among integer sides).',
                'options' => [
                    ['P=26: 10×3 (30 cm²), 7×6 (42 cm², max); P=18: 7×2 (14 cm²), 5×4 (20 cm², max)', true],
                    ['P=26: 10×3 (30 cm², max); P=18: 7×2 (14 cm², max)', false],
                    ['P=26: 12×1 (42 cm²); P=18: 8×1 (20 cm²)', false],
                    ['All rectangles of the same perimeter have the same area', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Preetha’s Desk Tiles): Preetha’s desk is 9 units long and 6 units wide. Answer: (i) Area of the desk in unit squares, (ii) Number of half-unit green triangles needed, (iii) Number of 4.5-unit red triangles needed.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 9 × 6 = 54 unit squares; (ii) 54 × 2 = 108 green triangles; (iii) 54 ÷ 4.5 = 12 red triangles.',
                'options' => [
                    ['(i) 54, (ii) 108, (iii) 12', true],
                    ['(i) 54, (ii) 54, (iii) 12', false],
                    ['(i) 48, (ii) 96, (iii) 16', false],
                    ['(i) 54, (ii) 108, (iii) 9', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (School Field & Garden): A school has a rectangular field (42 m × 34 m) and a rectangular garden (area 64 sq m, length 16 m). Answer: (i) Area of the field, (ii) Breadth of the garden, (iii) Perimeter of the garden.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 42 × 34 = 1,428 sq m; (ii) 64 ÷ 16 = 4 m; (iii) 2(16 + 4) = 40 m.',
                'options' => [
                    ['(i) 1,428 sq m, (ii) 4 m, (iii) 40 m', true],
                    ['(i) 1,428 sq m, (ii) 8 m, (iii) 48 m', false],
                    ['(i) 152 sq m, (ii) 4 m, (iii) 40 m', false],
                    ['(i) 1,428 sq m, (ii) 4 m, (iii) 20 m', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Same Area, Different Perimeters): On p. 148, shapes (c) 3×4, (d) 4×3, and (f) 12×1 all have area 12 sq cm. Answer: (i) Perimeter of (c), (ii) Perimeter of (f), (iii) Difference between their perimeters.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2(3 + 4) = 14 cm; (ii) 2(12 + 1) = 26 cm; (iii) 26 − 14 = 12 cm.',
                'options' => [
                    ['(i) 14 cm, (ii) 26 cm, (iii) 12 cm', true],
                    ['(i) 14 cm, (ii) 24 cm, (iii) 10 cm', false],
                    ['(i) 12 cm, (ii) 26 cm, (iii) 14 cm', false],
                    ['(i) 14 cm, (ii) 14 cm, (iii) 0 cm', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, "Grandmother's Quilt, Board Set-2", $questions);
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
