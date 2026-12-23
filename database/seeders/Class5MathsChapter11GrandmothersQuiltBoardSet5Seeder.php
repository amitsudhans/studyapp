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

class Class5MathsChapter11GrandmothersQuiltBoardSet5Seeder extends Seeder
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
                'name' => 'Q1. Which of the following is the perimeter of a 5-sided regular figure with each side 4 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 4 = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['16 cm', false],
                    ['24 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => 'Q2. Which rectangle has a perimeter of 18 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(7 + 2) = 18 cm.',
                'options' => [
                    ['7 cm × 2 cm', true],
                    ['7 cm × 3 cm', false],
                    ['9 cm × 2 cm', false],
                    ['6 cm × 4 cm', false],
                ],
            ],
            [
                'name' => 'Q3. Which of these shapes tiles a flat surface without leaving any gaps?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Triangles (as well as squares and rectangles) tile without gaps.',
                'options' => [
                    ['Triangles', true],
                    ['Circles', false],
                    ['Spheres', false],
                    ['Cones', false],
                ],
            ],
            [
                'name' => 'Q4. On p. 143, Table 4 is covered by how many rectangles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 rectangles (4 × 4).',
                'options' => [
                    ['16', true],
                    ['18', false],
                    ['20', false],
                    ['8', false],
                ],
            ],
            [
                'name' => 'Q5. On Preetha’s 9 × 6 desk (p. 144), what is the total area in unit squares?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '9 × 6 = 54 unit squares.',
                'options' => [
                    ['54 unit squares', true],
                    ['45 unit squares', false],
                    ['60 unit squares', false],
                    ['30 unit squares', false],
                ],
            ],
            [
                'name' => 'Q6. On p. 145, what is the area of Rectangle A (3 units × 4 units)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 4 = 12 unit squares.',
                'options' => [
                    ['12 unit squares', true],
                    ['8 unit squares', false],
                    ['10 unit squares', false],
                    ['14 unit squares', false],
                ],
            ],
            [
                'name' => 'Q7. On p. 145, Garden A is 2 cm × 4 cm and Garden B is 4 cm × 2 cm. Their areas are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both have area 8 sq cm.',
                'options' => [
                    ['Equal (8 sq cm each)', true],
                    ['Garden A is larger', false],
                    ['Garden B is larger', false],
                    ['16 sq cm each', false],
                ],
            ],
            [
                'name' => 'Q8. On p. 147, what is the area of Trisha’s second rectangle (3 units × 4 units)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 4 = 12 sq units.',
                'options' => [
                    ['12 sq units', true],
                    ['6 sq units', false],
                    ['14 sq units', false],
                    ['10 sq units', false],
                ],
            ],
            [
                'name' => 'Q9. On p. 148, what is the perimeter of shape (d) measuring 4 cm by 3 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(4 + 3) = 14 cm.',
                'options' => [
                    ['14 cm', true],
                    ['12 cm', false],
                    ['7 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => 'Q10. On p. 149, shape (a) is 9 cm × 2 cm. What is its perimeter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(9 + 2) = 22 cm.',
                'options' => [
                    ['22 cm', true],
                    ['18 cm', false],
                    ['11 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => 'Q11. What is the perimeter of a square of side 5 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 5 = 20 cm.',
                'options' => [
                    ['20 cm', true],
                    ['25 cm', false],
                    ['10 cm', false],
                    ['15 cm', false],
                ],
            ],
            [
                'name' => 'Q12. What is the area of a square of side 5 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 × 5 = 25 sq cm.',
                'options' => [
                    ['25 sq cm', true],
                    ['20 sq cm', false],
                    ['10 sq cm', false],
                    ['15 sq cm', false],
                ],
            ],
            [
                'name' => 'Q13. Find the area of shape (e) on p. 152 measuring 6 cm by 4 cm.',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 4 = 24 sq cm.',
                'options' => [
                    ['24 sq cm', true],
                    ['20 sq cm', false],
                    ['10 sq cm', false],
                    ['30 sq cm', false],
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
                'name' => 'Q15. What is the area of a rectangular field of length 42 m and breadth 34 m?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '42 × 34 = 1,428 sq m.',
                'options' => [
                    ['1,428 sq m', true],
                    ['1,328 sq m', false],
                    ['152 sq m', false],
                    ['1,408 sq m', false],
                ],
            ],
            [
                'name' => 'Q16. If a rectangular garden has area 64 sq m and length 16 m, its perimeter is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Breadth = 4 m; Perimeter = 2(16 + 4) = 40 m.',
                'options' => [
                    ['40 m', true],
                    ['20 m', false],
                    ['32 m', false],
                    ['64 m', false],
                ],
            ],
            [
                'name' => 'Q17. On p. 153 Q6, the total height of the 32 cm wide rectangle (with 6 cm and 12 cm parts) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 + 12 = 18 cm.',
                'options' => [
                    ['18 cm', true],
                    ['12 cm', false],
                    ['6 cm', false],
                    ['32 cm', false],
                ],
            ],
            [
                'name' => 'Q18. In the game on p. 154, what is the perimeter of the 5-tile shape?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'As shown on p. 154, adding the 5th tile gives perimeter 12.',
                'options' => [
                    ['12', true],
                    ['10', false],
                    ['24', false],
                    ['20', false],
                ],
            ],
            [
                'name' => 'Q19. Assertion (A): On p. 152, shape (b) (4 cm × 6 cm) and shape (e) (6 cm × 4 cm) have the same area and the same perimeter. Reason (R): Both have length and breadth 6 cm and 4 cm, giving area 24 sq cm and perimeter 20 cm.',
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
                'name' => 'Q20. Assertion (A): The perimeter of a square of side 5 cm is 25 cm. Reason (R): Perimeter of a square is 4 × Length.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'A is false (4 × 5 = 20 cm, whereas 25 sq cm is the area), and R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
            ],

            // Section B: Very Short Answer (VSA) (Q21-Q25)
            [
                'name' => 'Q21. Find the perimeter of a 6-sided equal figure with each side 5 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6 × 5 = 30 cm.',
                'options' => [
                    ['30 cm', true],
                    ['25 cm', false],
                    ['20 cm', false],
                    ['35 cm', false],
                ],
            ],
            [
                'name' => 'Q22. Which classroom objects from Notebooks, Lunch boxes, Pencil boxes, and Maths textbooks cover a table top without gaps?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Rectangular objects of the same size: Notebooks, Pencil boxes, and Maths textbooks.',
                'options' => [
                    ['Notebooks, Pencil boxes, and Maths textbooks', true],
                    ['Only round lunch boxes', false],
                    ['Only circular plates', false],
                    ['None of them', false],
                ],
            ],
            [
                'name' => 'Q23. Find the area and perimeter of a 6 cm × 4 cm rectangle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = 24 sq cm; Perimeter = 20 cm.',
                'options' => [
                    ['Area = 24 sq cm, Perimeter = 20 cm', true],
                    ['Area = 20 sq cm, Perimeter = 24 cm', false],
                    ['Area = 24 sq cm, Perimeter = 10 cm', false],
                    ['Area = 10 sq cm, Perimeter = 20 cm', false],
                ],
            ],
            [
                'name' => 'Q24. Find the area and perimeter of shape (d) on p. 152 (3 cm × 3 cm square).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = 9 sq cm; Perimeter = 12 cm.',
                'options' => [
                    ['Area = 9 sq cm, Perimeter = 12 cm', true],
                    ['Area = 12 sq cm, Perimeter = 9 cm', false],
                    ['Area = 6 sq cm, Perimeter = 12 cm', false],
                    ['Area = 9 sq cm, Perimeter = 9 cm', false],
                ],
            ],
            [
                'name' => 'Q25. On p. 153 Q6, find the area of the 32 cm × 18 cm rectangle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '32 × 18 = 576 sq cm.',
                'options' => [
                    ['576 sq cm', true],
                    ['384 sq cm', false],
                    ['192 sq cm', false],
                    ['100 sq cm', false],
                ],
            ],

            // Section C: Short Answer (SA) (Q26-Q31)
            [
                'name' => 'Q26. On p. 143, state the number of tiles covering Table 1 (triangles), Table 3 (squares), and Table 4 (rectangles).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Table 1 = 20 triangles; Table 3 = 18 squares; Table 4 = 16 rectangles.',
                'options' => [
                    ['20 triangles, 18 squares, 16 rectangles', true],
                    ['10 triangles, 18 squares, 16 rectangles', false],
                    ['20 triangles, 16 squares, 18 rectangles', false],
                    ['18 triangles, 20 squares, 16 rectangles', false],
                ],
            ],
            [
                'name' => 'Q27. On p. 144, Preetha’s desk is 9 × 6 unit squares. How many 1×1 blue squares and how many half-unit green triangles cover it?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '54 blue squares and 108 green triangles.',
                'options' => [
                    ['54 blue squares and 108 green triangles', true],
                    ['54 blue squares and 54 green triangles', false],
                    ['48 blue squares and 96 green triangles', false],
                    ['54 blue squares and 27 green triangles', false],
                ],
            ],
            [
                'name' => 'Q28. Find the area and perimeter of shapes (c) 3×4, (e) 8×1, and (f) 12×1 on p. 148.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(c) 12 sq cm, 14 cm; (e) 8 sq cm, 18 cm; (f) 12 sq cm, 26 cm.',
                'options' => [
                    ['(c) 12, 14; (e) 8, 18; (f) 12, 26', true],
                    ['(c) 14, 12; (e) 18, 8; (f) 26, 12', false],
                    ['(c) 12, 14; (e) 8, 16; (f) 12, 24', false],
                    ['(c) 12, 12; (e) 8, 18; (f) 12, 26', false],
                ],
            ],
            [
                'name' => 'Q29. Find the area and perimeter of shape (a) 6 cm × 5 cm and shape (c) 12 cm × 3 cm on p. 152.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(a) Area = 30 sq cm, Perimeter = 22 cm; (c) Area = 36 sq cm, Perimeter = 30 cm.',
                'options' => [
                    ['(a) 30 sq cm, 22 cm; (c) 36 sq cm, 30 cm', true],
                    ['(a) 22 sq cm, 30 cm; (c) 30 sq cm, 36 cm', false],
                    ['(a) 30 sq cm, 20 cm; (c) 36 sq cm, 30 cm', false],
                    ['(a) 30 sq cm, 22 cm; (c) 32 sq cm, 28 cm', false],
                ],
            ],
            [
                'name' => 'Q30. A rectangular field is 42 m × 34 m. A rectangular garden has area 64 sq m and length 16 m. Find the area of the field and the breadth of the garden.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Field area = 42 × 34 = 1,428 sq m; Garden breadth = 64 ÷ 16 = 4 m.',
                'options' => [
                    ['Field area = 1,428 sq m; Garden breadth = 4 m', true],
                    ['Field area = 1,328 sq m; Garden breadth = 4 m', false],
                    ['Field area = 1,428 sq m; Garden breadth = 8 m', false],
                    ['Field area = 152 sq m; Garden breadth = 4 m', false],
                ],
            ],
            [
                'name' => 'Q31. Explain why Grandmother’s 6 × 4 patchwork (p. 150) and a 5 cm × 5 cm square (p. 151) have different areas even though both have perimeter 20 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '6×4 rectangle has perimeter 2(6+4) = 20 cm and area 6×4 = 24 sq cm. 5×5 square has perimeter 4×5 = 20 cm and area 5×5 = 25 sq cm. Shapes with the same perimeter can enclose different areas.',
                'options' => [
                    ['6×4 has area 24 sq cm; 5×5 has area 25 sq cm (same perimeter, different areas)', true],
                    ['Both have area 25 sq cm', false],
                    ['Both have area 24 sq cm', false],
                    ['6×4 has perimeter 24 cm and 5×5 has perimeter 25 cm', false],
                ],
            ],

            // Section D: Long Answer (LA) (Q32-Q35)
            [
                'name' => 'Q32. Explain the difference between Perimeter and Area using examples from Chapter 11, and write the formulas for Area and Perimeter of a Rectangle and a Square.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Perimeter is the border length (linear units, e.g., cm); Area is the surface region covered (square units, e.g., sq cm). Rectangle: Area = L × B, Perimeter = 2L + 2B. Square: Area = L × L, Perimeter = 4 × L.',
                'options' => [
                    ['Rect: A=L×B, P=2L+2B; Square: A=L×L, P=4×L', true],
                    ['Rect: A=2L+2B, P=L×B; Square: A=4×L, P=L×L', false],
                    ['Rect: A=L+B, P=4×L; Square: A=2×L, P=L×L', false],
                    ['Both perimeter and area are measured in cm', false],
                ],
            ],
            [
                'name' => 'Q33. On p. 142, draw/list two rectangles with perimeter 26 cm and two rectangles with perimeter 18 cm, and find the area of each.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Perimeter 26 cm (L+B=13): e.g., 12×1 (12 sq cm) and 7×6 (42 sq cm). Perimeter 18 cm (L+B=9): e.g., 8×1 (8 sq cm) and 5×4 (20 sq cm).',
                'options' => [
                    ['P=26: 12×1 (12 cm²), 7×6 (42 cm²); P=18: 8×1 (8 cm²), 5×4 (20 cm²)', true],
                    ['P=26: 13×2 (26 cm²); P=18: 9×2 (18 cm²)', false],
                    ['P=26: 10×5 (50 cm²); P=18: 6×4 (24 cm²)', false],
                    ['All rectangles with P=26 have area 26 cm²', false],
                ],
            ],
            [
                'name' => 'Q34. On p. 152, find the area and perimeter of all five shapes: (a) 6×5, (b) 4×6, (c) 12×3, (d) 3×3, (e) 6×4, and compute the sum of all five areas.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Areas: 30 + 24 + 36 + 9 + 24 = 123 sq cm. Perimeters: 22, 20, 30, 12, 20 cm.',
                'options' => [
                    ['Total area = 123 sq cm; Perimeters: 22, 20, 30, 12, 20 cm', true],
                    ['Total area = 113 sq cm; Perimeters: 22, 20, 30, 12, 20 cm', false],
                    ['Total area = 123 sq cm; Perimeters: 20, 20, 30, 12, 20 cm', false],
                    ['Total area = 104 sq cm; Perimeters: 22, 24, 30, 12, 20 cm', false],
                ],
            ],
            [
                'name' => 'Q35. On p. 153 Q6, a 32 cm wide rectangular cloth has an upper section 6 cm high and a lower section 12 cm high. Find: (a) Upper area, (b) Lower area, (c) Total area, (d) Total perimeter.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a) 32 × 6 = 192 sq cm; (b) 32 × 12 = 384 sq cm; (c) 192 + 384 = 576 sq cm; (d) 2(32 + 18) = 100 cm.',
                'options' => [
                    ['(a) 192 sq cm, (b) 384 sq cm, (c) 576 sq cm, (d) 100 cm', true],
                    ['(a) 192 sq cm, (b) 384 sq cm, (c) 576 sq cm, (d) 50 cm', false],
                    ['(a) 182 sq cm, (b) 384 sq cm, (c) 566 sq cm, (d) 100 cm', false],
                    ['(a) 192 sq cm, (b) 284 sq cm, (c) 476 sq cm, (d) 88 cm', false],
                ],
            ],

            // Section E: Case Study-Based Questions (Q36-Q38)
            [
                'name' => 'Q36. Case Study 1 (Desks & Tiles): Preetha’s desk is 9 × 6 = 54 unit squares. She tests 1×1 blue squares, 0.5-unit green triangles, and 4.5-unit red triangles. Answer: (i) How many blue squares cover it? (ii) How many green triangles cover it? (iii) How many red triangles cover it?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 54; (ii) 108; (iii) 12.',
                'options' => [
                    ['(i) 54, (ii) 108, (iii) 12', true],
                    ['(i) 54, (ii) 54, (iii) 12', false],
                    ['(i) 48, (ii) 96, (iii) 16', false],
                    ['(i) 54, (ii) 108, (iii) 18', false],
                ],
            ],
            [
                'name' => 'Q37. Case Study 2 (Area & Perimeter Paradox): Trisha sees 2×3 (area 6, P=10) and 3×4 (area 12, P=14) and thinks larger area always means larger perimeter. Answer: (i) Find area & perimeter of 1×8. (ii) Find area & perimeter of 3×3. (iii) Explain why Trisha is wrong.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1×8: area 8, perimeter 18; (ii) 3×3: area 9, perimeter 12; (iii) Area increased from 8 to 9 while perimeter decreased from 18 to 12.',
                'options' => [
                    ['(i) A=8, P=18; (ii) A=9, P=12; (iii) Area increased while perimeter decreased', true],
                    ['(i) A=8, P=16; (ii) A=9, P=12; (iii) Trisha is always right', false],
                    ['(i) A=8, P=18; (ii) A=9, P=18; (iii) Perimeters are equal', false],
                    ['(i) A=9, P=18; (ii) A=8, P=12; (iii) Area decreased', false],
                ],
            ],
            [
                'name' => 'Q38. Case Study 3 (School Field & Garden): A school has a 42 m × 34 m field and a 64 sq m garden of length 16 m. Answer: (i) Area of field, (ii) Perimeter of field, (iii) Breadth and perimeter of garden.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 1,428 sq m; (ii) 152 m; (iii) Breadth = 4 m, Perimeter = 40 m.',
                'options' => [
                    ['(i) 1,428 sq m, (ii) 152 m, (iii) 4 m and 40 m', true],
                    ['(i) 1,428 sq m, (ii) 76 m, (iii) 4 m and 20 m', false],
                    ['(i) 1,328 sq m, (ii) 152 m, (iii) 8 m and 48 m', false],
                    ['(i) 1,428 sq m, (ii) 152 m, (iii) 4 m and 32 m', false],
                ],
            ],
        ];

        $this->seedExam($syllabus, $standard, $subject, $chapter, $admin, "Grandmother's Quilt, Board Set-5", $questions);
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
