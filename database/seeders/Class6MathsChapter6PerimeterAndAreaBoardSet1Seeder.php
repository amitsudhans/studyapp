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

class Class6MathsChapter6PerimeterAndAreaBoardSet1Seeder extends Seeder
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
            ['name' => 'Chapter 6: Perimeter and Area', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S1] Q1. What is the perimeter of a rectangle of length 12 cm and breadth 8 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40 cm', true],
                    ['20 cm', false],
                    ['96 cm', false],
                    ['32 cm', false],
                ],
                'solution' => "Step 1: Perimeter = 2 × (12 + 8) = 2 × 20 = 40 cm.\nAnswer: 40 cm",
            ],
            [
                'name' => '[Board S1] Q2. Debojeet wants to put coloured tape around a square photo frame of side 1 m. What length of tape does he need?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 m', true],
                    ['1 m', false],
                    ['2 m', false],
                    ['8 m', false],
                ],
                'solution' => "Step 1: Perimeter of square = 4 × side = 4 × 1 m = 4 m.\nAnswer: 4 m",
            ],
            [
                'name' => '[Board S1] Q3. What is the perimeter of a triangle with sides 4 cm, 5 cm, and 7 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16 cm', true],
                    ['15 cm', false],
                    ['20 cm', false],
                    ['14 cm', false],
                ],
                'solution' => "Step 1: 4 + 5 + 7 = 16 cm.\nAnswer: 16 cm",
            ],
            [
                'name' => '[Board S1] Q4. Usha takes 3 rounds around a square park of side 75 m. What total distance does she travel?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['900 m', true],
                    ['300 m', false],
                    ['225 m', false],
                    ['600 m', false],
                ],
                'solution' => "Step 1: One round = 4 × 75 = 300 m. Three rounds = 3 × 300 = 900 m.\nAnswer: 900 m",
            ],
            [
                'name' => '[Board S1] Q5. If the perimeter of a square is 20 cm, what is the length of one side?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 cm', true],
                    ['4 cm', false],
                    ['10 cm', false],
                    ['25 cm', false],
                ],
                'solution' => "Step 1: Side = 20 ÷ 4 = 5 cm.\nAnswer: 5 cm",
            ],
            [
                'name' => '[Board S1] Q6. A wire rectangle of sides 5 cm and 3 cm is straightened and bent into a square. What is the side length of the square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 cm', true],
                    ['5 cm', false],
                    ['3 cm', false],
                    ['8 cm', false],
                ],
                'solution' => "Step 1: Wire length = 2 × (5 + 3) = 16 cm. Square side = 16 ÷ 4 = 4 cm.\nAnswer: 4 cm",
            ],
            [
                'name' => '[Board S1] Q7. A piece of string 36 cm long is used to form a regular hexagon. What is the length of each side?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 cm', true],
                    ['9 cm', false],
                    ['12 cm', false],
                    ['4 cm', false],
                ],
                'solution' => "Step 1: A hexagon has 6 equal sides: 36 ÷ 6 = 6 cm.\nAnswer: 6 cm",
            ],
            [
                'name' => '[Board S1] Q8. What is the general formula for the perimeter of a regular polygon?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Number of sides × Length of a side', true],
                    ['Length of a side × Length of a side', false],
                    ['2 × (Number of sides + Length)', false],
                    ['Number of sides ÷ Length of a side', false],
                ],
                'solution' => "Step 1: All sides of a regular polygon are equal, so P = Number of sides × Length of a side.\nAnswer: Number of sides × Length of a side",
            ],
            [
                'name' => '[Board S1] Q9. The amount of region enclosed by a closed plane figure is called its:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Area', true],
                    ['Perimeter', false],
                    ['Diagonal', false],
                    ['Boundary', false],
                ],
                'solution' => "Step 1: Area is the measure of the region enclosed by a closed figure.\nAnswer: Area",
            ],
            [
                'name' => '[Board S1] Q10. The area of a rectangular garden 25 m long is 300 sq m. What is its width?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 m', true],
                    ['15 m', false],
                    ['10 m', false],
                    ['25 m', false],
                ],
                'solution' => "Step 1: Width = 300 ÷ 25 = 12 m.\nAnswer: 12 m",
            ],
            [
                'name' => '[Board S1] Q11. A rectangular coconut grove is 100 m long and 50 m wide. If each tree requires 25 sq m, how many trees can be planted at most?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['200 trees', true],
                    ['150 trees', false],
                    ['250 trees', false],
                    ['5,000 trees', false],
                ],
                'solution' => "Step 1: Area = 100 × 50 = 5,000 sq m. Trees = 5,000 ÷ 25 = 200.\nAnswer: 200 trees",
            ],
            [
                'name' => '[Board S1] Q12. Why are squares (rather than circles) generally used to measure area (page 141)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Circles cannot be packed tightly without leaving gaps in between, whereas squares tile a plane completely without gaps or overlaps', true],
                    ['Circles have a larger area than squares of the same width', false],
                    ['Squares have curved boundaries', false],
                    ['Circles cannot be drawn on graph paper', false],
                ],
                'solution' => "Step 1: Unit squares fit edge-to-edge without gaps or overlaps, unlike circles.\nAnswer: Circles cannot be packed tightly without leaving gaps in between, whereas squares tile a plane completely without gaps or overlaps",
            ],
            [
                'name' => '[Board S1] Q13. Among all rectangles with whole-number sides and area 24 sq units, which rectangle has the GREATEST perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 unit × 24 units (perimeter = 50 units)', true],
                    ['4 units × 6 units (perimeter = 20 units)', false],
                    ['3 units × 8 units (perimeter = 22 units)', false],
                    ['2 units × 12 units (perimeter = 28 units)', false],
                ],
                'solution' => "Step 1: 1×24 has P = 2×(1+24) = 50 units, the largest.\nAnswer: 1 unit × 24 units (perimeter = 50 units)",
            ],
            [
                'name' => '[Board S1] Q14. When a rectangle is cut along one of its diagonals, the two resulting triangles each have an area equal to:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Half the area of the rectangle', true],
                    ['Twice the area of the rectangle', false],
                    ['One-fourth the area of the rectangle', false],
                    ['The full area of the rectangle', false],
                ],
                'solution' => "Step 1: The two triangles overlap exactly, so each has half the rectangle's area.\nAnswer: Half the area of the rectangle",
            ],
            [
                'name' => '[Board S1] Q15. Using 9 unit squares (area = 9 sq units) joined edge-to-edge with no holes, what is the SMALLEST possible perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 units (a 3 × 3 square)', true],
                    ['20 units (a 9 × 1 rectangle)', false],
                    ['18 units', false],
                    ['9 units', false],
                ],
                'solution' => "Step 1: A 3×3 square has perimeter 4 × 3 = 12 units.\nAnswer: 12 units (a 3 × 3 square)",
            ],
            [
                'name' => '[Board S1] Q16. Using 9 unit squares joined edge-to-edge with no holes, what is the LARGEST possible perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 units', true],
                    ['12 units', false],
                    ['18 units', false],
                    ['36 units', false],
                ],
                'solution' => "Step 1: A 9×1 strip (or C-shape) has perimeter 20 units.\nAnswer: 20 units",
            ],
            [
                'name' => '[Board S1] Q17. In Area Maze Puzzle (a) on page 148, four rectangles form a larger rectangle with areas 13 sq cm (top-left), 26 sq cm (top-right), 15 sq cm (bottom-left), and ? sq cm (bottom-right). What is the missing area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 sq cm', true],
                    ['28 sq cm', false],
                    ['26 sq cm', false],
                    ['39 sq cm', false],
                ],
                'solution' => "Step 1: Top-right (26) is twice top-left (13), so bottom-right is twice bottom-left (15): 2 × 15 = 30 sq cm.\nAnswer: 30 sq cm",
            ],
            [
                'name' => '[Board S1] Q18. A square piece of paper is folded in half and cut into two rectangles along the fold (page 149, Q8). Which statement is ALWAYS true?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The perimeters of both rectangles added together is always 1½ times the perimeter of the square', true],
                    ['The area of each rectangle is larger than the area of the square', false],
                    ['The perimeter of the square is greater than the sum of both rectangles\' perimeters', false],
                    ['The area of the square is three times the sum of both rectangles\' areas', false],
                ],
                'solution' => "Step 1: Square perimeter = 4s. Each half-rectangle has sides s and s/2, perimeter = 3s. Both together = 6s = 1.5 × 4s.\nAnswer: The perimeters of both rectangles added together is always 1½ times the perimeter of the square",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): Two closed figures can have the same area but different perimeters.\nReason (R): For example, Charan's house (35 ft × 30 ft) and Sharan's house (42 ft × 25 ft) both have area 1,050 sq ft, while their perimeters are 130 ft and 134 ft respectively.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Equal area does not imply equal perimeter, as shown by Charan's and Sharan's houses.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): On a dot grid (page 134), a triangle made of 6 straight unit segments and 3 diagonal unit segments has perimeter 9 units.\nReason (R): The diagonal of a unit square is longer than the side of that unit square, so the perimeter is 6s + 3d (> 9 units).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Since d > s, 6s + 3d > 9s (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. Find the missing terms: (a) Perimeter of rectangle = 14 cm, breadth = 2 cm, length = ?; (b) Perimeter of rectangle = 12 m, length = 3 m, breadth = ? (page 132, Q1).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) length = 5 cm; (b) breadth = 3 m', true],
                    ['(a) length = 6 cm; (b) breadth = 4 m', false],
                    ['(a) length = 12 cm; (b) breadth = 9 m', false],
                    ['(a) length = 3 cm; (b) breadth = 6 m', false],
                ],
                'solution' => "Step 1: (a) 14/2 − 2 = 5 cm; (b) 12/2 − 3 = 3 m.\nAnswer: (a) length = 5 cm; (b) breadth = 3 m",
            ],
            [
                'name' => '[Board S1] Q22. Find the third side of a triangle whose perimeter is 55 cm and whose two other sides measure 20 cm and 14 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['21 cm', true],
                    ['34 cm', false],
                    ['19 cm', false],
                    ['25 cm', false],
                ],
                'solution' => "Step 1: 55 − (20 + 14) = 55 − 34 = 21 cm.\nAnswer: 21 cm",
            ],
            [
                'name' => '[Board S1] Q23. A floor is 5 m long and 4 m wide. A square carpet of side 3 m is laid on it. Find the area of the floor that is NOT carpeted.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['11 sq m', true],
                    ['20 sq m', false],
                    ['9 sq m', false],
                    ['14 sq m', false],
                ],
                'solution' => "Step 1: Floor area = 5×4 = 20 sq m; Carpet area = 3×3 = 9 sq m; Remaining = 20 − 9 = 11 sq m.\nAnswer: 11 sq m",
            ],
            [
                'name' => '[Board S1] Q24. Find the cost of tiling a rectangular plot 500 m long and 200 m wide at the rate of ₹8 per 100 sq m (page 138, Q2).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹8,000', true],
                    ['₹80,000', false],
                    ['₹800', false],
                    ['₹1,00,000', false],
                ],
                'solution' => "Step 1: Area = 500 × 200 = 1,00,000 sq m = 1,000 hundreds. Cost = 1,000 × ₹8 = ₹8,000.\nAnswer: ₹8,000",
            ],
            [
                'name' => '[Board S1] Q25. Give the dimensions of a rectangle whose area equals the sum of the areas of two rectangles measuring 5 m × 10 m and 2 m × 7 m (page 149, Q1).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['16 m × 4 m (or 32 m × 2 m, or 8 m × 8 m) — total area 64 sq m', true],
                    ['7 m × 17 m', false],
                    ['10 m × 5 m', false],
                    ['12 m × 4 m', false],
                ],
                'solution' => "Step 1: Total area = 5×10 + 2×7 = 50 + 14 = 64 sq m.\nAnswer: 16 m × 4 m (or 32 m × 2 m, or 8 m × 8 m) — total area 64 sq m",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. What is the cost of fencing a rectangular park of length 150 m and breadth 120 m at ₹40 per metre (page 132, Q4)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹21,600 (Perimeter = 540 m; Cost = 540 × 40)', true],
                    ['₹10,800', false],
                    ['₹7,20,000', false],
                    ['₹24,000', false],
                ],
                'solution' => "Step 1: P = 2 × (150 + 120) = 540 m.\nStep 2: Cost = 540 × ₹40 = ₹21,600.\nAnswer: ₹21,600 (Perimeter = 540 m; Cost = 540 × 40)",
            ],
            [
                'name' => '[Board S1] Q27. A farmer has a rectangular field 230 m long and 160 m wide and wants to fence it with 3 rounds of rope (page 132, Q6). Find the total length of rope needed.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2,340 m (Perimeter = 780 m; 3 rounds = 3 × 780 m)', true],
                    ['780 m', false],
                    ['1,560 m', false],
                    ['3,120 m', false],
                ],
                'solution' => "Step 1: P = 2 × (230 + 160) = 780 m.\nStep 2: Total rope = 3 × 780 = 2,340 m.\nAnswer: 2,340 m (Perimeter = 780 m; 3 rounds = 3 × 780 m)",
            ],
            [
                'name' => '[Board S1] Q28. Four square flower beds of side 4 m are dug in the four corners of a land 12 m long and 10 m wide (page 137–138). Find the area of the remaining part of the land.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['56 sq m (120 sq m − 64 sq m)', true],
                    ['104 sq m', false],
                    ['64 sq m', false],
                    ['48 sq m', false],
                ],
                'solution' => "Step 1: Land = 12×10 = 120 sq m. Four beds = 4 × (4×4) = 64 sq m. Remaining = 120 − 64 = 56 sq m.\nAnswer: 56 sq m (120 sq m − 64 sq m)",
            ],
            [
                'name' => '[Board S1] Q29. Four flower beds measuring 2 m × 1 m are dug at the four corners of a garden 15 m × 12 m (page 149, Q4). How much area is left for laying a lawn?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['172 sq m (180 sq m − 8 sq m)', true],
                    ['178 sq m', false],
                    ['164 sq m', false],
                    ['180 sq m', false],
                ],
                'solution' => "Step 1: Garden = 15×12 = 180 sq m. Four beds = 4 × (2×1) = 8 sq m. Lawn = 180 − 8 = 172 sq m.\nAnswer: 172 sq m (180 sq m − 8 sq m)",
            ],
            [
                'name' => '[Board S1] Q30. Explain the four conventions for estimating the area of an irregular closed shape using squared graph paper (1 sq unit per grid square, page 140).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1) Full square = 1 sq unit; 2) Less than half a square = ignore (0); 3) More than half a square = count as 1 sq unit; 4) Exactly half a square = ½ sq unit', true],
                    ['Count every touched square as 2 sq units', false],
                    ['Ignore all half squares and count only full squares', false],
                    ['Use circles instead of squares', false],
                ],
                'solution' => "Step 1: State the four standard conventions from page 140.\nAnswer: 1) Full square = 1 sq unit; 2) Less than half a square = ignore (0); 3) More than half a square = count as 1 sq unit; 4) Exactly half a square = ½ sq unit",
            ],
            [
                'name' => '[Board S1] Q31. In the Area Maze Puzzles (b), (c), and (d) on page 148, state the missing values found in Solution [28].',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(b) 9 sq cm; (c) 16 sq cm; (d) 5 cm', true],
                    ['(b) 10 sq cm; (c) 15 sq cm; (d) 4 cm', false],
                    ['(b) 6 sq cm; (c) 18 sq cm; (d) 6 cm', false],
                    ['(b) 9 sq cm; (c) 12 sq cm; (d) 3 cm', false],
                ],
                'solution' => "Step 1: From Solution [28]: (b) 9 sq cm, (c) 16 sq cm, (d) 5 cm.\nAnswer: (b) 9 sq cm; (c) 16 sq cm; (d) 5 cm",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. Compare Charan\'s house (page 146: 35 ft × 30 ft) and Sharan\'s house (page 147: 42 ft × 25 ft): find the area and perimeter of each house and state what this comparison shows.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Charan: Area = 1,050 sq ft, Perimeter = 130 ft; Sharan: Area = 1,050 sq ft, Perimeter = 134 ft — both have equal area, but Sharan\'s perimeter is greater', true],
                    ['Charan: Area = 1,050 sq ft, Perimeter = 134 ft; Sharan: Area = 1,050 sq ft, Perimeter = 130 ft', false],
                    ['Charan: Area = 1,000 sq ft; Sharan: Area = 1,100 sq ft', false],
                    ['Both have the same area and the same perimeter (130 ft)', false],
                ],
                'solution' => "Step 1: Charan: 35×30 = 1050 sq ft, P = 2(35+30) = 130 ft.\nStep 2: Sharan: 42×25 = 1050 sq ft, P = 2(42+25) = 134 ft.\nAnswer: Charan: Area = 1,050 sq ft, Perimeter = 130 ft; Sharan: Area = 1,050 sq ft, Perimeter = 134 ft — both have equal area, but Sharan's perimeter is greater",
            ],
            [
                'name' => '[Board S1] Q33. In the 7-piece Tangram square (page 139: large triangles A, B; small triangles C, E; square D; parallelogram F; medium triangle G): (a) compare D, F, and G with C; (b) find the area of the whole 7-piece square in terms of Area(C); (c) if rearranged into a rectangle, does the area or perimeter change?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) D, F, and G each have twice the area of C (2C), and A=B=4C; (b) Whole square = 16 × Area(C); (c) Rectangle has the SAME area (16C), but a DIFFERENT perimeter', true],
                    ['(a) D = 4C; (b) Whole square = 8C; (c) Both area and perimeter stay identical', false],
                    ['(b) Whole square = 12C; (c) Area changes when rearranged', false],
                    ['(a) D > F > G', false],
                ],
                'solution' => "Step 1: C=E=1 unit, D=F=G=2 units, A=B=4 units → total = 1+1+2+2+2+4+4 = 16 units of Area(C).\nStep 2: Rearranging pieces preserves total area (16C) but changes boundary perimeter.\nAnswer: (a) D, F, and G each have twice the area of C (2C), and A=B=4C; (b) Whole square = 16 × Area(C); (c) Rectangle has the SAME area (16C), but a DIFFERENT perimeter",
            ],
            [
                'name' => '[Board S1] Q34. On page 143, rectangle ABCD has a diagonal BD (forming blue triangle BAD) and a triangle ABE with E on DC and altitude EF. Explain why both triangle BAD and triangle ABE have the exact same area (half of rectangle ABCD) even though they look different.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Triangle BAD is half of rectangle ABCD; Triangle ABE splits into AEF (half of rectangle AFED) + BEF (half of rectangle BFEC), so Area(ABE) = half of (AFED + BFEC) = half of ABCD', true],
                    ['Triangle ABE is actually twice as large as triangle BAD', false],
                    ['Triangle BAD is one-fourth of ABCD', false],
                    ['Only right-angled triangles have area equal to half of a rectangle', false],
                ],
                'solution' => "Step 1: Area(BAD) = 1/2 Area(ABCD). Area(ABE) = Area(AEF) + Area(BEF) = 1/2 Area(AFED) + 1/2 Area(BFEC) = 1/2 Area(ABCD).\nAnswer: Triangle BAD is half of rectangle ABCD; Triangle ABE splits into AEF (half of rectangle AFED) + BEF (half of rectangle BFEC), so Area(ABE) = half of (AFED + BFEC) = half of ABCD",
            ],
            [
                'name' => '[Board S1] Q35. On page 149 (Q5), Shape A has area 18 sq units and Shape B has area 20 sq units, yet Shape A has a LONGER perimeter than Shape B. Give possible rectangle dimensions for A and B that satisfy this condition, and explain why.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Shape A: 2 × 9 (P = 22) or 1 × 18 (P = 38); Shape B: 5 × 4 (P = 18) — thin/elongated rectangles have larger perimeters than square-like rectangles of similar or larger area', true],
                    ['Shape A: 6 × 3 (P = 18); Shape B: 10 × 2 (P = 24)', false],
                    ['No rectangle of area 18 can have a larger perimeter than one of area 20', false],
                    ['Shape A: 4 × 4; Shape B: 5 × 4', false],
                ],
                'solution' => "Step 1: For area 18, perimeters are 18 (6×3), 22 (2×9), 38 (1×18). For area 20, 5×4 has P=18. Thus P(A)=22 or 38 > P(B)=18.\nAnswer: Shape A: 2 × 9 (P = 22) or 1 × 18 (P = 38); Shape B: 5 × 4 (P = 18) — thin/elongated rectangles have larger perimeters than square-like rectangles of similar or larger area",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Akshi & Toshi's Running Tracks (Page 133):\nAkshi runs 5 rounds on the outer rectangular track (70 m × 40 m) and Toshi runs 7 rounds on the inner rectangular track (60 m × 30 m).\n(i) Find the perimeter of Akshi's track and Toshi's track.\n(ii) Who ran the longer total distance, and by how many metres?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Akshi: 220 m, Toshi: 180 m; (ii) Toshi ran longer (1,260 m vs 1,100 m) by 160 m', true],
                    ['(i) Akshi: 220 m, Toshi: 180 m; (ii) Akshi ran longer (1,100 m vs 900 m)', false],
                    ['(i) Akshi: 110 m, Toshi: 90 m; (ii) Toshi ran longer by 80 m', false],
                    ['(i) Akshi: 220 m, Toshi: 180 m; (ii) Both ran the exact same distance', false],
                ],
                'solution' => "Step 1: Akshi: 2(70+40)=220 m; 5×220 = 1,100 m. Toshi: 2(60+30)=180 m; 7×180 = 1,260 m.\nStep 2: 1260 − 1100 = 160 m.\nAnswer: (i) Akshi: 220 m, Toshi: 180 m; (ii) Toshi ran longer (1,260 m vs 1,100 m) by 160 m",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Deep Dive Square Race Tracks (Page 134):\nTwo square running tracks have side 100 m (inner) and side 150 m (outer). Both runners must finish a 350 m race at the common finishing flag in the middle of the bottom side.\n(i) What is the perimeter of the inner track and the outer track?\n(ii) Verify the starting distance along the sides from A (inner) and B (outer) to the finishing flag (Solution [24]).",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Inner: 400 m, Outer: 600 m; (ii) From A: 100+100+100+50 = 350 m; From B: 125+150+75 = 350 m', true],
                    ['(i) Inner: 100 m, Outer: 150 m; (ii) Both start at the same corner', false],
                    ['(i) Inner: 400 m, Outer: 600 m; (ii) From A: 350 m, From B: 450 m', false],
                    ['(i) Inner: 200 m, Outer: 300 m', false],
                ],
                'solution' => "Step 1: Inner P = 4×100 = 400 m; Outer P = 4×150 = 600 m.\nStep 2: Both paths sum to exactly 350 m to reach the common finishing line.\nAnswer: (i) Inner: 400 m, Outer: 600 m; (ii) From A: 100+100+100+50 = 350 m; From B: 125+150+75 = 350 m",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — String & Regular Polygons (Page 132, Q5):\nA 36 cm piece of string is bent completely to form different regular polygons.\n(i) Find the side length if it forms (a) a square and (b) an equilateral triangle.\n(ii) What is one key similarity between a square and an equilateral triangle (page 135)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Square side = 9 cm, Equilateral triangle side = 12 cm; (ii) Both are regular polygons (all sides equal and all angles equal)', true],
                    ['(i) Square side = 12 cm, Triangle side = 9 cm; (ii) Both have 4 sides', false],
                    ['(i) Square side = 6 cm, Triangle side = 12 cm; (ii) Both have 90° angles', false],
                    ['(i) Square side = 9 cm, Triangle side = 18 cm', false],
                ],
                'solution' => "Step 1: 36÷4 = 9 cm; 36÷3 = 12 cm.\nStep 2: Both are regular polygons (equal sides and equal angles).\nAnswer: (i) Square side = 9 cm, Equilateral triangle side = 12 cm; (ii) Both are regular polygons (all sides equal and all angles equal)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Perimeter and Area, Board Set-1',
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
