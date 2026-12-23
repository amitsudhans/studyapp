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

class Class5MathsChapter11GrandmothersQuiltBoardSet4Seeder extends Seeder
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
                'name' => 'Q1. Which of the following is measured in square units (like sq cm or sq m)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area is measured in square units (sq cm, sq m), whereas perimeter is measured in linear units (cm, m).',
                'options' => [
                    ['Area', true],
                    ['Perimeter', false],
                    ['Length of lace', false],
                    ['Border length', false],
                ],
            ],
            [
                'name' => 'Q2. A 6-sided shape has all sides equal to 5 cm (p. 142). What is its perimeter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 5 = 30 cm.',
                'options' => [
                    ['30 cm', true],
                    ['25 cm', false],
                    ['20 cm', false],
                    ['11 cm', false],
                ],
            ],
            [
                'name' => 'Q3. Which rectangle has a perimeter of 26 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(10 + 3) = 26 cm.',
                'options' => [
                    ['10 cm × 3 cm', true],
                    ['10 cm × 5 cm', false],
                    ['8 cm × 4 cm', false],
                    ['9 cm × 3 cm', false],
                ],
            ],
            [
                'name' => 'Q4. Do circles tile a flat region without leaving gaps?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'No, circles leave gaps when placed side by side.',
                'options' => [
                    ['No', true],
                    ['Yes', false],
                    ['Only small circles', false],
                    ['Only large circles', false],
                ],
            ],
            [
                'name' => 'Q5. On p. 143, Table 1 is covered by how many triangles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 triangles.',
                'options' => [
                    ['20', true],
                    ['16', false],
                    ['18', false],
                    ['10', false],
                ],
            ],
            [
                'name' => 'Q6. On p. 145, which of the three rectangles A (3×4), B (2×4), C (2×5) has area 10 unit squares?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Rectangle C is 2 × 5 = 10 unit squares.',
                'options' => [
                    ['Rectangle C', true],
                    ['Rectangle A', false],
                    ['Rectangle B', false],
                    ['None of them', false],
                ],
            ],
            [
                'name' => 'Q7. On p. 145, what is the difference between the areas of Garden A (2 cm × 4 cm) and Garden B (4 cm × 2 cm)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both have area 8 sq cm, so the difference is 0 sq cm.',
                'options' => [
                    ['0 sq cm (equal areas)', true],
                    ['2 sq cm', false],
                    ['4 sq cm', false],
                    ['8 sq cm', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 147, what is the perimeter of Trisha’s first rectangle (2 units × 3 units)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(2 + 3) = 10 units.',
                'options' => [
                    ['10 units', true],
                    ['6 units', false],
                    ['12 units', false],
                    ['14 units', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 148, what is the area of shape (c) measuring 3 cm by 4 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 4 = 12 sq cm.',
                'options' => [
                    ['12 sq cm', true],
                    ['14 sq cm', false],
                    ['7 sq cm', false],
                    ['16 sq cm', false],
                ],
            ],
            [
                'name' => 'Q10. On p. 148, what is the area of shape (e) measuring 8 cm by 1 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8 × 1 = 8 sq cm.',
                'options' => [
                    ['8 sq cm', true],
                    ['18 sq cm', false],
                    ['9 sq cm', false],
                    ['16 sq cm', false],
                ],
            ],
            [
                'name' => 'Q11. On p. 150, Grandmother’s patchwork has 6 rows of 4 patches (1 cm each). What is its perimeter?',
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
                'name' => 'Q12. What is the formula for the area of a square?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area of Square = Length × Length.',
                'options' => [
                    ['Length × Length', true],
                    ['4 × Length', false],
                    ['2 × Length', false],
                    ['Length + Length', false],
                ],
            ],
            [
                'name' => 'Q13. Find the perimeter of shape (a) on p. 152 measuring 6 cm by 5 cm.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(6 + 5) = 22 cm.',
                'options' => [
                    ['22 cm', true],
                    ['30 cm', false],
                    ['11 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => 'Q14. Find the area of shape (c) on p. 152 measuring 12 cm by 3 cm.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 × 3 = 36 sq cm.',
                'options' => [
                    ['36 sq cm', true],
                    ['30 sq cm', false],
                    ['15 sq cm', false],
                    ['24 sq cm', false],
                ],
            ],
            [
                'name' => 'Q15. Find the perimeter of shape (b) on p. 152 measuring 4 cm by 6 cm.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(4 + 6) = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['24 cm', false],
                    ['10 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => 'Q16. If a rectangular garden has area 64 sq m and length 16 m, what is its breadth?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '64 ÷ 16 = 4 m.',
                'options' => [
                    ['4 m', true],
                    ['8 m', false],
                    ['12 m', false],
                    ['16 m', false],
                ],
            ],
            [
                'name' => 'Q17. On p. 153 Q6, the lower rectangular section is 32 cm wide and 12 cm tall. What is its area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '32 × 12 = 384 sq cm.',
                'options' => [
                    ['384 sq cm', true],
                    ['192 sq cm', false],
                    ['576 sq cm', false],
                    ['88 sq cm', false],
                ],
            ],
            [
                'name' => 'Q18. On p. 154, 4 unit-square tiles arranged in an L-shape have a perimeter of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'As shown on p. 154, the 4-tile L-shape has perimeter 10.',
                'options' => [
                    ['10', true],
                    ['16', false],
                    ['12', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): The area of a 6 cm × 4 cm rectangle is 24 sq cm. Reason (R): Area of a rectangle equals Length × Breadth, and 6 × 4 = 24.',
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
                'name' => 'Q20. Assertion (A): A rectangle of perimeter 18 cm must have length 9 cm and breadth 9 cm. Reason (R): The perimeter of a rectangle is 2 × (Length + Breadth), so Length + Breadth = 9 cm.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (9 + 9 = 18 gives perimeter 36 cm, not 18 cm), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Preetha and Adrit’s grandmother has Red lace (40 units), Green lace (50 units), and Blue lace (25 units). Which lace is longest, and which is shortest?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Green lace (50 units) is longest; Blue lace (25 units) is shortest.',
                'options' => [
                    ['Green lace longest (50), Blue lace shortest (25)', true],
                    ['Red lace longest (40), Blue lace shortest (25)', false],
                    ['Green lace longest (50), Red lace shortest (40)', false],
                    ['Blue lace longest (25), Green lace shortest (50)', false],
                ],
            ],
            [
                'name' => 'Q22. On p. 143, how many squares cover Table 3, and why is Table 2 (circles) not suitable for measuring area?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '18 squares cover Table 3; circles leave gaps between them.',
                'options' => [
                    ['18 squares; circles leave gaps', true],
                    ['16 squares; circles overlap', false],
                    ['20 squares; circles have corners', false],
                    ['18 squares; circles cover completely', false],
                ],
            ],
            [
                'name' => 'Q23. Find the area and perimeter of a 9 cm × 2 cm rectangle (p. 149 shape a).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = 18 sq cm; Perimeter = 22 cm.',
                'options' => [
                    ['Area = 18 sq cm, Perimeter = 22 cm', true],
                    ['Area = 22 sq cm, Perimeter = 18 cm', false],
                    ['Area = 18 sq cm, Perimeter = 11 cm', false],
                    ['Area = 20 sq cm, Perimeter = 22 cm', false],
                ],
            ],
            [
                'name' => 'Q24. Find the area and perimeter of a square of side 5 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = 25 sq cm; Perimeter = 20 cm.',
                'options' => [
                    ['Area = 25 sq cm, Perimeter = 20 cm', true],
                    ['Area = 20 sq cm, Perimeter = 25 cm', false],
                    ['Area = 25 sq cm, Perimeter = 25 cm', false],
                    ['Area = 10 sq cm, Perimeter = 20 cm', false],
                ],
            ],
            [
                'name' => 'Q25. Find the breadth of a rectangular garden of area 64 sq m and length 16 m.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '64 ÷ 16 = 4 m.',
                'options' => [
                    ['4 m', true],
                    ['8 m', false],
                    ['16 m', false],
                    ['32 m', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. On p. 145, find the areas of rectangles A (3×4), B (2×4), and C (2×5). Which one is largest and by how much compared to the smallest?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A = 12, B = 8, C = 10 unit squares. A is largest, and 12 − 8 = 4 unit squares larger than B.',
                'options' => [
                    ['A=12, B=8, C=10; A is largest by 4 unit squares over B', true],
                    ['A=12, B=10, C=8; A is largest by 2 unit squares', false],
                    ['A=10, B=8, C=12; C is largest by 4 unit squares', false],
                    ['A=12, B=8, C=10; C is largest by 2 unit squares', false],
                ],
            ],
            [
                'name' => 'Q27. On p. 147, Trisha’s rectangles are 2×3 and 3×4. Find the area and perimeter of both rectangles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'First: Area = 6 sq units, Perimeter = 10 units. Second: Area = 12 sq units, Perimeter = 14 units.',
                'options' => [
                    ['First: 6 sq units, P=10; Second: 12 sq units, P=14', true],
                    ['First: 10 sq units, P=6; Second: 14 sq units, P=12', false],
                    ['First: 6 sq units, P=12; Second: 12 sq units, P=16', false],
                    ['First: 5 sq units, P=10; Second: 7 sq units, P=14', false],
                ],
            ],
            [
                'name' => 'Q28. Find the area and perimeter of shapes (a) 5×2 and (b) 2×5 on p. 147.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Both have area 10 sq cm and perimeter 14 cm.',
                'options' => [
                    ['Both have Area = 10 sq cm and Perimeter = 14 cm', true],
                    ['(a) has Area 10, (b) has Area 12', false],
                    ['Both have Area = 14 sq cm and Perimeter = 10 cm', false],
                    ['(a) has Perimeter 12 cm, (b) has Perimeter 14 cm', false],
                ],
            ],
            [
                'name' => 'Q29. Find the area and perimeter of shape (d) 3 cm × 3 cm and shape (e) 6 cm × 4 cm on p. 152.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(d) Area = 9 sq cm, Perimeter = 12 cm; (e) Area = 24 sq cm, Perimeter = 20 cm.',
                'options' => [
                    ['(d) 9 sq cm, 12 cm; (e) 24 sq cm, 20 cm', true],
                    ['(d) 12 sq cm, 9 cm; (e) 20 sq cm, 24 cm', false],
                    ['(d) 9 sq cm, 9 cm; (e) 24 sq cm, 24 cm', false],
                    ['(d) 6 sq cm, 12 cm; (e) 24 sq cm, 20 cm', false],
                ],
            ],
            [
                'name' => 'Q30. A rectangular field is 42 m long and 34 m wide. Find its area and perimeter.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Area = 42 × 34 = 1,428 sq m; Perimeter = 2(42 + 34) = 152 m.',
                'options' => [
                    ['Area = 1,428 sq m, Perimeter = 152 m', true],
                    ['Area = 1,428 sq m, Perimeter = 76 m', false],
                    ['Area = 1,328 sq m, Perimeter = 152 m', false],
                    ['Area = 1,408 sq m, Perimeter = 148 m', false],
                ],
            ],
            [
                'name' => 'Q31. On p. 150, shape (a) is a 3×3 square and shape (b) is a triangle with base 6 and height 3. Show why their areas are equal.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Square (a): 3 × 3 = 9 unit squares. Triangle (b): 1/2 × 6 × 3 = 9 unit squares (or by counting 6 full/half-square pieces that combine to 9). Both equal 9 unit squares.',
                'options' => [
                    ['Square = 3×3 = 9; Triangle = 1/2×6×3 = 9 (both 9 unit squares)', true],
                    ['Square = 12; Triangle = 9', false],
                    ['Square = 9; Triangle = 18', false],
                    ['Square = 6; Triangle = 6', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Explain why square units are used to measure area (p. 145) and how Preetha’s 9×6 desk (p. 144) can be measured in blue 1×1 squares (54), half-unit green triangles (108), and 4.5-unit red triangles (12).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A unit square has equal sides and tiles cleanly without gaps or overlaps, making area measurement uniform like length. On a 9×6 = 54 sq unit desk, it takes 54 blue squares, 108 half-unit green triangles, or 12 red triangles (54 ÷ 4.5 = 12).',
                'options' => [
                    ['Unit square has equal sides & tiles cleanly; desk takes 54 blue, 108 green, or 12 red tiles', true],
                    ['Circles are the standard unit; desk takes 54 green and 108 red tiles', false],
                    ['Desk area is 48 sq units; takes 48 blue, 96 green, 16 red tiles', false],
                    ['Desk area is 54 sq units; takes 27 blue and 27 green tiles', false],
                ],
            ],
            [
                'name' => 'Q33. Find two different rectangles of perimeter 26 cm and two different rectangles of perimeter 18 cm. Compute the area of all four rectangles.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Perimeter 26 cm (L+B=13): e.g., 11×2 (area 22 sq cm) and 9×4 (area 36 sq cm). Perimeter 18 cm (L+B=9): e.g., 8×1 (area 8 sq cm) and 6×3 (area 18 sq cm).',
                'options' => [
                    ['P=26: 11×2 (22 cm²), 9×4 (36 cm²); P=18: 8×1 (8 cm²), 6×3 (18 cm²)', true],
                    ['P=26: 13×1 (13 cm²), 12×1 (12 cm²); P=18: 9×1 (9 cm²), 8×1 (8 cm²)', false],
                    ['P=26: 10×4 (40 cm²), 9×4 (36 cm²); P=18: 6×3 (18 cm²), 5×5 (25 cm²)', false],
                    ['All rectangles with P=26 have area 36 cm²', false],
                ],
            ],
            [
                'name' => 'Q34. On pp. 147–148, shapes (c) 3×4, (d) 4×3, and (f) 12×1 all have area 12 sq cm. Find their perimeters, and also give a counterexample showing that increasing area does not always increase perimeter.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Perimeter of (c) = 14 cm, (d) = 14 cm, (f) = 26 cm. Counterexample: 1×8 has area 8 sq cm and perimeter 18 cm, while 3×3 has larger area 9 sq cm and smaller perimeter 12 cm.',
                'options' => [
                    ['Perimeters: (c) 14 cm, (d) 14 cm, (f) 26 cm; Counterexample: 1×8 (A=8, P=18) vs 3×3 (A=9, P=12)', true],
                    ['Perimeters: (c) 12 cm, (d) 12 cm, (f) 24 cm; Increasing area always increases perimeter', false],
                    ['Perimeters: all 14 cm; Counterexample: 2×4 vs 3×3', false],
                    ['Perimeters: (c) 14 cm, (d) 14 cm, (f) 14 cm', false],
                ],
            ],
            [
                'name' => 'Q35. A classroom floor is 8 m long and 6 m broad, while a composite figure (p. 153 Q6) is 32 cm wide with upper height 6 cm and lower height 12 cm. Find the area and perimeter of both.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Classroom (8 m × 6 m): Area = 48 sq m, Perimeter = 28 m. Composite figure (32 cm × 18 cm): Area = 576 sq cm, Perimeter = 100 cm.',
                'options' => [
                    ['Classroom: 48 sq m, 28 m; Figure: 576 sq cm, 100 cm', true],
                    ['Classroom: 28 sq m, 48 m; Figure: 384 sq cm, 88 cm', false],
                    ['Classroom: 48 sq m, 14 m; Figure: 576 sq cm, 50 cm', false],
                    ['Classroom: 54 sq m, 28 m; Figure: 576 sq cm, 100 cm', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Shape Comparison on Grid): On p. 152, five orange rectangles/squares are drawn: (a) 6×5, (b) 4×6, (c) 12×3, (d) 3×3, (e) 6×4. Answer: (i) Which shape is a square? (ii) Which two shapes have equal area and equal perimeter? (iii) Which shape has the smallest area?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Shape (d) (3×3); (ii) Shapes (b) and (e) (24 sq cm, 20 cm); (iii) Shape (d) (9 sq cm).',
                'options' => [
                    ['(i) Shape (d), (ii) Shapes (b) & (e), (iii) Shape (d)', true],
                    ['(i) Shape (a), (ii) Shapes (a) & (c), (iii) Shape (b)', false],
                    ['(i) Shape (d), (ii) Shapes (c) & (d), (iii) Shape (e)', false],
                    ['(i) Shape (e), (ii) Shapes (b) & (e), (iii) Shape (a)', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Grandmother’s Patchwork): Grandmother arranges 6 rows of 4 square patches (1 cm × 1 cm each) on p. 150. Answer: (i) Area of the patchwork, (ii) Perimeter of the patchwork, (iii) If she adds 1 more row of 4 patches (making 7 × 4), what is the new area?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 6 × 4 = 24 sq cm; (ii) 2(6 + 4) = 20 cm; (iii) 7 × 4 = 28 sq cm.',
                'options' => [
                    ['(i) 24 sq cm, (ii) 20 cm, (iii) 28 sq cm', true],
                    ['(i) 24 sq cm, (ii) 24 cm, (iii) 28 sq cm', false],
                    ['(i) 20 sq cm, (ii) 24 cm, (iii) 24 sq cm', false],
                    ['(i) 24 sq cm, (ii) 20 cm, (iii) 30 sq cm', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (Tile & Die Perimeter Game): On p. 154, players roll a die and add unit-square tiles without moving old tiles until perimeter reaches 24. Answer: (i) What is the perimeter of 4 tiles in an L-shape? (ii) What is the perimeter after adding 1 tile to make 5 tiles? (iii) How many unit edges does a single 1×1 tile have?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 10; (ii) 12; (iii) 4 unit edges.',
                'options' => [
                    ['(i) 10, (ii) 12, (iii) 4', true],
                    ['(i) 12, (ii) 10, (iii) 4', false],
                    ['(i) 16, (ii) 20, (iii) 4', false],
                    ['(i) 10, (ii) 14, (iii) 2', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, "Grandmother's Quilt, Board Set-4", $questions);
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
