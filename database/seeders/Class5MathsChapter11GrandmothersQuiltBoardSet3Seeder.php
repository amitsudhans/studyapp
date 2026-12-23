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

class Class5MathsChapter11GrandmothersQuiltBoardSet3Seeder extends Seeder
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
                'name' => 'Q1. What is the perimeter of a 5-sided shape with equal sides of 4 cm each?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 4 = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['16 cm', false],
                    ['25 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => 'Q2. Which of the following rectangles has a perimeter of 26 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(8 + 5) = 26 cm.',
                'options' => [
                    ['8 cm × 5 cm', true],
                    ['10 cm × 4 cm', false],
                    ['7 cm × 5 cm', false],
                    ['6 cm × 6 cm', false],
                ],
            ],
            [
                'name' => 'Q3. Which of the following rectangles has a perimeter of 18 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(5 + 4) = 18 cm.',
                'options' => [
                    ['5 cm × 4 cm', true],
                    ['6 cm × 4 cm', false],
                    ['5 cm × 5 cm', false],
                    ['8 cm × 2 cm', false],
                ],
            ],
            [
                'name' => 'Q4. Which of these shapes can tile a table top without leaving gaps?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rectangles (as well as squares and triangles) tile without gaps.',
                'options' => [
                    ['Rectangles', true],
                    ['Circles', false],
                    ['Ovals', false],
                    ['Spheres', false],
                ],
            ],
            [
                'name' => 'Q5. On p. 143, the area of Table 3 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 3 = 18 square units.',
                'options' => [
                    ['18 square units', true],
                    ['16 square units', false],
                    ['20 square units', false],
                    ['12 square units', false],
                ],
            ],
            [
                'name' => 'Q6. On p. 144, how many red triangles (each 4.5 unit squares) cover Preetha’s 54-unit-square desk?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '54 ÷ 4.5 = 12 red triangles.',
                'options' => [
                    ['12', true],
                    ['18', false],
                    ['24', false],
                    ['9', false],
                ],
            ],
            [
                'name' => 'Q7. On p. 145, which rectangle among A (3×4), B (2×4), and C (2×5) has the smallest area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area of B = 8 unit squares, which is smaller than C (10) and A (12).',
                'options' => [
                    ['Rectangle B (8 unit squares)', true],
                    ['Rectangle A (12 unit squares)', false],
                    ['Rectangle C (10 unit squares)', false],
                    ['All have equal area', false],
                ],
            ],
            [
                'name' => 'Q8. What is the area of a square with sides of 1 unit?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 × 1 = 1 unit square.',
                'options' => [
                    ['1 unit square', true],
                    ['4 unit squares', false],
                    ['2 unit squares', false],
                    ['0 unit squares', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 147, shape (b) is 2 cm wide and 5 cm tall. What is its area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 5 = 10 sq cm.',
                'options' => [
                    ['10 sq cm', true],
                    ['14 sq cm', false],
                    ['7 sq cm', false],
                    ['12 sq cm', false],
                ],
            ],
            [
                'name' => 'Q10. On p. 148, shape (d) is 4 cm wide and 3 cm tall. What are its area and perimeter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area = 4 × 3 = 12 sq cm; Perimeter = 2(4 + 3) = 14 cm.',
                'options' => [
                    ['Area = 12 sq cm, Perimeter = 14 cm', true],
                    ['Area = 14 sq cm, Perimeter = 12 cm', false],
                    ['Area = 12 sq cm, Perimeter = 12 cm', false],
                    ['Area = 7 sq cm, Perimeter = 14 cm', false],
                ],
            ],
            [
                'name' => 'Q11. On p. 150, shape (b) is a triangle of base 6 units and height 3 units. What is its area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/2 × 6 × 3 = 9 unit squares.',
                'options' => [
                    ['9 unit squares', true],
                    ['18 unit squares', false],
                    ['6 unit squares', false],
                    ['12 unit squares', false],
                ],
            ],
            [
                'name' => 'Q12. What is the area of a rectangle with length 6 cm and breadth 4 cm?',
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
                'name' => 'Q13. Find the area of shape (a) on p. 152 measuring 6 cm by 5 cm.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 5 = 30 sq cm.',
                'options' => [
                    ['30 sq cm', true],
                    ['22 sq cm', false],
                    ['11 sq cm', false],
                    ['25 sq cm', false],
                ],
            ],
            [
                'name' => 'Q14. Find the perimeter of shape (e) on p. 152 measuring 6 cm by 4 cm.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(6 + 4) = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['24 cm', false],
                    ['10 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => 'Q15. Find the perimeter of shape (d) on p. 152 (a 3 cm × 3 cm square).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 3 = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['9 cm', false],
                    ['6 cm', false],
                    ['15 cm', false],
                ],
            ],
            [
                'name' => 'Q16. Which two shapes on p. 152 have the exact same area (24 sq cm) and same perimeter (20 cm)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Shape (b) (4 × 6) and shape (e) (6 × 4) both have area 24 sq cm and perimeter 20 cm.',
                'options' => [
                    ['Shape (b) and Shape (e)', true],
                    ['Shape (a) and Shape (c)', false],
                    ['Shape (c) and Shape (d)', false],
                    ['Shape (a) and Shape (d)', false],
                ],
            ],
            [
                'name' => 'Q17. A rectangular garden has area 64 sq m and length 16 m. What is its perimeter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Breadth = 64 ÷ 16 = 4 m; Perimeter = 2(16 + 4) = 40 m.',
                'options' => [
                    ['40 m', true],
                    ['20 m', false],
                    ['32 m', false],
                    ['64 m', false],
                ],
            ],
            [
                'name' => 'Q18. If a rectangle has length 32 cm and breadth 6 cm (top strip of p. 153 Q6), what is its area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '32 × 6 = 192 sq cm.',
                'options' => [
                    ['192 sq cm', true],
                    ['76 sq cm', false],
                    ['384 sq cm', false],
                    ['576 sq cm', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): Garden A (2 cm × 4 cm) and Garden B (4 cm × 2 cm) have equal areas. Reason (R): Both gardens cover 8 unit squares of 1 cm × 1 cm each.',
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
                'name' => 'Q20. Assertion (A): Two rectangles with the same area always have the same perimeter. Reason (R): A 3 × 4 rectangle has perimeter 14 cm, while a 12 × 1 rectangle has perimeter 26 cm, though both have area 12 sq cm.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false, and R is true as a counterexample.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Define perimeter and area in one sentence each.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Perimeter is the length of the border of a shape; Area is the region covered by the shape.',
                'options' => [
                    ['Perimeter: length of border; Area: region covered by shape', true],
                    ['Perimeter: region inside; Area: length of border', false],
                    ['Both mean the length of one side only', false],
                    ['Perimeter is measured in sq cm; Area in cm', false],
                ],
            ],
            [
                'name' => 'Q22. On p. 143, how many triangles cover Table 1, and how many rectangles cover Table 4?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '20 triangles cover Table 1; 16 rectangles cover Table 4.',
                'options' => [
                    ['20 triangles and 16 rectangles', true],
                    ['10 triangles and 16 rectangles', false],
                    ['20 triangles and 18 rectangles', false],
                    ['18 triangles and 16 rectangles', false],
                ],
            ],
            [
                'name' => 'Q23. Find the area of a rectangular field 42 m long and 34 m broad.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '42 × 34 = 1,428 sq m.',
                'options' => [
                    ['1,428 sq m', true],
                    ['1,328 sq m', false],
                    ['152 sq m', false],
                    ['1,408 sq m', false],
                ],
            ],
            [
                'name' => 'Q24. Find the area and perimeter of shape (c) on p. 152 (12 cm × 3 cm).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = 12 × 3 = 36 sq cm; Perimeter = 2(12 + 3) = 30 cm.',
                'options' => [
                    ['Area = 36 sq cm, Perimeter = 30 cm', true],
                    ['Area = 30 sq cm, Perimeter = 36 cm', false],
                    ['Area = 36 sq cm, Perimeter = 15 cm', false],
                    ['Area = 24 sq cm, Perimeter = 30 cm', false],
                ],
            ],
            [
                'name' => 'Q25. On p. 149, shape (a) has area 18 sq cm (9 cm × 2 cm). Give another rectangle with the same area 18 sq cm and state its perimeter.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6 cm × 3 cm has area 18 sq cm and perimeter 2(6 + 3) = 18 cm (or 18 cm × 1 cm with perimeter 38 cm).',
                'options' => [
                    ['6 cm × 3 cm, Perimeter = 18 cm', true],
                    ['6 cm × 3 cm, Perimeter = 9 cm', false],
                    ['4 cm × 5 cm, Perimeter = 18 cm', false],
                    ['9 cm × 3 cm, Perimeter = 24 cm', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. Find the perimeter of both shapes in Let Us Do Q1 (p. 142): (i) 5-sided equal shape of side 4 cm, (ii) 6-sided equal hourglass shape of side 5 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(i) 5 × 4 = 20 cm; (ii) 6 × 5 = 30 cm.',
                'options' => [
                    ['(i) 20 cm, (ii) 30 cm', true],
                    ['(i) 16 cm, (ii) 25 cm', false],
                    ['(i) 20 cm, (ii) 25 cm', false],
                    ['(i) 24 cm, (ii) 30 cm', false],
                ],
            ],
            [
                'name' => 'Q27. On p. 148, find the area and perimeter of shape (e) 8 cm × 1 cm and shape (f) 12 cm × 1 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(e) Area = 8 sq cm, Perimeter = 18 cm; (f) Area = 12 sq cm, Perimeter = 26 cm.',
                'options' => [
                    ['(e) 8 sq cm, 18 cm; (f) 12 sq cm, 26 cm', true],
                    ['(e) 8 sq cm, 16 cm; (f) 12 sq cm, 24 cm', false],
                    ['(e) 9 sq cm, 18 cm; (f) 13 sq cm, 26 cm', false],
                    ['(e) 8 sq cm, 18 cm; (f) 12 sq cm, 14 cm', false],
                ],
            ],
            [
                'name' => 'Q28. Compare the areas of shape (a) (3×3 square) and shape (b) (triangle of base 6, height 3) on p. 150.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Area of (a) = 3 × 3 = 9 unit squares. Area of (b) = 1/2 × 6 × 3 = 9 unit squares. So both have equal area (9 unit squares).',
                'options' => [
                    ['Both have equal area of 9 unit squares', true],
                    ['Shape (a) has area 9 and shape (b) has area 18', false],
                    ['Shape (a) has area 6 and shape (b) has area 9', false],
                    ['Shape (a) has area 9 and shape (b) has area 6', false],
                ],
            ],
            [
                'name' => 'Q29. Find the area and perimeter of a 6 cm × 4 cm rectangle and a 5 cm × 5 cm square (p. 151).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Rectangle: Area = 24 sq cm, Perimeter = 20 cm. Square: Area = 25 sq cm, Perimeter = 20 cm.',
                'options' => [
                    ['Rectangle: 24 sq cm, 20 cm; Square: 25 sq cm, 20 cm', true],
                    ['Rectangle: 20 sq cm, 24 cm; Square: 20 sq cm, 25 cm', false],
                    ['Rectangle: 24 sq cm, 20 cm; Square: 20 sq cm, 20 cm', false],
                    ['Rectangle: 24 sq cm, 10 cm; Square: 25 sq cm, 20 cm', false],
                ],
            ],
            [
                'name' => 'Q30. A rectangular garden has area 64 sq m and length 16 m. Find its breadth and perimeter.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Breadth = 64 ÷ 16 = 4 m; Perimeter = 2(16 + 4) = 40 m.',
                'options' => [
                    ['Breadth = 4 m, Perimeter = 40 m', true],
                    ['Breadth = 8 m, Perimeter = 48 m', false],
                    ['Breadth = 4 m, Perimeter = 20 m', false],
                    ['Breadth = 16 m, Perimeter = 64 m', false],
                ],
            ],
            [
                'name' => 'Q31. On p. 153 Q6, the large rectangle is 32 cm wide, with upper height 6 cm and lower height 12 cm. Find the area of the upper part, the lower part, and the whole rectangle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Upper area = 32 × 6 = 192 sq cm; Lower area = 32 × 12 = 384 sq cm; Total area = 192 + 384 = 576 sq cm.',
                'options' => [
                    ['Upper 192 sq cm, Lower 384 sq cm, Total 576 sq cm', true],
                    ['Upper 192 sq cm, Lower 284 sq cm, Total 476 sq cm', false],
                    ['Upper 182 sq cm, Lower 384 sq cm, Total 566 sq cm', false],
                    ['Upper 192 sq cm, Lower 384 sq cm, Total 586 sq cm', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Preetha’s desk (p. 144) is 9 units × 6 units. Find: (a) Area of the desk in unit squares, (b) Number of 1×1 blue squares needed, (c) Number of half-unit green triangles needed, (d) Number of red triangles (area 4.5 sq units each) needed.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 54 sq units; (b) 54 blue squares; (c) 108 green triangles; (d) 54 ÷ 4.5 = 12 red triangles.',
                'options' => [
                    ['(a) 54 sq units, (b) 54 blue, (c) 108 green, (d) 12 red', true],
                    ['(a) 54 sq units, (b) 54 blue, (c) 54 green, (d) 9 red', false],
                    ['(a) 48 sq units, (b) 48 blue, (c) 96 green, (d) 12 red', false],
                    ['(a) 54 sq units, (b) 27 blue, (c) 108 green, (d) 18 red', false],
                ],
            ],
            [
                'name' => 'Q33. On p. 149, shape (a) is a 9 cm × 2 cm rectangle (area 18 sq cm, perimeter 22 cm). Find two other rectangles with area 18 sq cm (using whole-number sides) and calculate their perimeters. Which has the largest perimeter?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Rectangles with area 18 sq cm: 9×2 (P = 22 cm), 6×3 (P = 18 cm), and 18×1 (P = 38 cm). The 18 cm × 1 cm rectangle has the largest perimeter (38 cm).',
                'options' => [
                    ['6×3 (P=18 cm) and 18×1 (P=38 cm, largest perimeter)', true],
                    ['6×3 (P=18 cm) and 9×2 (P=22 cm, largest perimeter)', false],
                    ['4×4 (P=16 cm) and 6×3 (P=18 cm)', false],
                    ['All rectangles of area 18 sq cm have perimeter 22 cm', false],
                ],
            ],
            [
                'name' => 'Q34. Calculate the area and perimeter of shapes (a) 6×5, (b) 4×6, (c) 12×3, (d) 3×3, and (e) 6×4 on p. 152, and identify which shape has the largest area and which has the largest perimeter.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 30, 22; (b) 24, 20; (c) 36, 30; (d) 9, 12; (e) 24, 20. Shape (c) has both the largest area (36 sq cm) and largest perimeter (30 cm).',
                'options' => [
                    ['Shape (c) has largest area (36 sq cm) and largest perimeter (30 cm)', true],
                    ['Shape (a) has largest area (30 sq cm) and largest perimeter (22 cm)', false],
                    ['Shape (b) and (e) have largest area (24 sq cm)', false],
                    ['Shape (d) has largest area (9 sq cm)', false],
                ],
            ],
            [
                'name' => 'Q35. Explain how to play the Tile & Die perimeter game on p. 154, and verify why the 4-tile L-shape has perimeter 10, the 5-tile shape has perimeter 12, and how a player wins.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Players roll a die, take that many unit-square tiles, and form/extend a connected figure without moving existing tiles until the perimeter reaches 24. A 4-tile L-shape has 10 outer unit edges; adding 1 tile along 1 edge adds 2 to the perimeter (12). The player who makes the perimeter 24 wins.',
                'options' => [
                    ['Roll die, add tiles without moving old ones; 4-tile L has P=10, +1 tile gives P=12; P=24 wins', true],
                    ['Move tiles freely each turn; P=12 wins', false],
                    ['4-tile L has P=16; P=30 wins', false],
                    ['Count only inner edges; P=24 loses', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Tiling the Classroom Table): Preetha and Adrit cover four identical tables (p. 143): Table 1 with triangles (20), Table 2 with circles (8), Table 3 with squares (18), Table 4 with rectangles (16). Answer: (i) Which table leaves gaps? (ii) How many squares cover Table 3? (iii) Why can’t we compare Table 1 and Table 3 directly using 20 > 18?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Table 2 (circles); (ii) 18 squares; (iii) Because triangle units and square units are different sizes.',
                'options' => [
                    ['(i) Table 2 (circles), (ii) 18 squares, (iii) Triangle and square units have different sizes', true],
                    ['(i) Table 1, (ii) 20 squares, (iii) 20 is always larger area', false],
                    ['(i) Table 4, (ii) 16 squares, (iii) Units do not matter', false],
                    ['(i) Table 3, (ii) 18 squares, (iii) Circles cover more area', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Rectangle vs Square): A student compares a 6 cm × 4 cm rectangle and a 5 cm × 5 cm square (p. 151). Answer: (i) Perimeter of each shape, (ii) Area of each shape, (iii) Which shape encloses more area with the same perimeter?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Both have perimeter 20 cm; (ii) Rectangle = 24 sq cm, Square = 25 sq cm; (iii) The square encloses more area (25 > 24).',
                'options' => [
                    ['(i) Both 20 cm, (ii) 24 sq cm & 25 sq cm, (iii) Square (25 sq cm)', true],
                    ['(i) 24 cm & 25 cm, (ii) Both 20 sq cm, (iii) Rectangle', false],
                    ['(i) Both 20 cm, (ii) Both 25 sq cm, (iii) Equal', false],
                    ['(i) 10 cm & 20 cm, (ii) 24 sq cm & 25 sq cm, (iii) Rectangle', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Composite Quilt Design): On p. 153 Q6, a 32 cm wide cloth is divided into an upper strip of height 6 cm and a lower section of height 12 cm. Answer: (i) Area of upper strip, (ii) Area of lower section, (iii) Total perimeter of the whole cloth.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 32 × 6 = 192 sq cm; (ii) 32 × 12 = 384 sq cm; (iii) Total height = 18 cm, so Perimeter = 2(32 + 18) = 100 cm.',
                'options' => [
                    ['(i) 192 sq cm, (ii) 384 sq cm, (iii) 100 cm', true],
                    ['(i) 192 sq cm, (ii) 384 sq cm, (iii) 50 cm', false],
                    ['(i) 182 sq cm, (ii) 384 sq cm, (iii) 100 cm', false],
                    ['(i) 192 sq cm, (ii) 284 sq cm, (iii) 88 cm', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, "Grandmother's Quilt, Board Set-3", $questions);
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
