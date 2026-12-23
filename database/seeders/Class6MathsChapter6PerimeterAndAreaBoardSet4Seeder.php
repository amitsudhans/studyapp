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

class Class6MathsChapter6PerimeterAndAreaBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. The perimeter of a rectangle of length 12 cm and breadth 8 cm is:',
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
                'name' => '[Board S4] Q2. What is the perimeter of a square of side 1 m?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 m', true],
                    ['1 m', false],
                    ['2 m', false],
                    ['8 m', false],
                ],
                'solution' => "Step 1: Perimeter of square = 4 × side = 4 × 1 = 4 m.\nAnswer: 4 m",
            ],
            [
                'name' => '[Board S4] Q3. A rectangle has perimeter 12 m and length 3 m. What is its breadth?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 m', true],
                    ['6 m', false],
                    ['9 m', false],
                    ['4 m', false],
                ],
                'solution' => "Step 1: 2 × (3 + b) = 12 ⇒ 3 + b = 6 ⇒ b = 3 m.\nAnswer: 3 m",
            ],
            [
                'name' => '[Board S4] Q4. A 36 cm string is bent into an equilateral triangle. What is the length of each side?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 cm', true],
                    ['9 cm', false],
                    ['6 cm', false],
                    ['18 cm', false],
                ],
                'solution' => "Step 1: Equilateral triangle has 3 equal sides.\nStep 2: Side = 36 ÷ 3 = 12 cm.\nAnswer: 12 cm",
            ],
            [
                'name' => '[Board S4] Q5. Which formula gives the perimeter of a regular polygon with n sides of length s?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['n × s', true],
                    ['n + s', false],
                    ['2 × (n + s)', false],
                    ['s × s', false],
                ],
                'solution' => "Step 1: All n sides of a regular polygon have equal length s, so Perimeter = n × s.\nAnswer: n × s",
            ],
            [
                'name' => '[Board S4] Q6. On a dot grid, a triangle drawn with two sides along grid lines and one diagonal side has perimeter 6s + 3d. If s = 1 unit and d > 1 unit, this perimeter is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Greater than 9 units', true],
                    ['Equal to 9 units', false],
                    ['Less than 9 units', false],
                    ['Equal to 6 units', false],
                ],
                'solution' => "Step 1: Since d > 1, 6s + 3d > 6(1) + 3(1) = 9 units.\nAnswer: Greater than 9 units",
            ],
            [
                'name' => '[Board S4] Q7. Two square running tracks have side 100 m (inner) and side 150 m (outer). What is the difference in their perimeters?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['200 m', true],
                    ['50 m', false],
                    ['100 m', false],
                    ['400 m', false],
                ],
                'solution' => "Step 1: Inner P = 4×100 = 400 m; Outer P = 4×150 = 600 m.\nStep 2: Difference = 600 − 400 = 200 m.\nAnswer: 200 m",
            ],
            [
                'name' => '[Board S4] Q8. What is the area of a rectangle whose length is 15 cm and breadth is 8 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120 sq cm', true],
                    ['46 sq cm', false],
                    ['23 sq cm', false],
                    ['60 sq cm', false],
                ],
                'solution' => "Step 1: Area = l × b = 15 × 8 = 120 sq cm.\nAnswer: 120 sq cm",
            ],
            [
                'name' => '[Board S4] Q9. A split figure is made of three 1 m × 3 m bars or three parts totalling 9 unit squares (page 138, Q4b). What is its area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 sq m', true],
                    ['12 sq m', false],
                    ['6 sq m', false],
                    ['18 sq m', false],
                ],
                'solution' => "Step 1: Counting the three 3×1 rectangular strips gives 3 + 3 + 3 = 9 sq m.\nAnswer: 9 sq m",
            ],
            [
                'name' => '[Board S4] Q10. Why do 42 circles inside a region leave space uncovered compared to 44 circles or squares?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Circles always leave gaps between them when packed', true],
                    ['Circles have zero area', false],
                    ['Circles overlap to form squares', false],
                    ['Circles have infinite perimeter', false],
                ],
                'solution' => "Step 1: Circular discs cannot tile a plane without leaving triangular/curved gaps between them.\nAnswer: Circles always leave gaps between them when packed",
            ],
            [
                'name' => '[Board S4] Q11. On squared grid paper, a square that is MORE than half-filled by a leaf is counted as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 full sq unit', true],
                    ['0 sq units', false],
                    ['1/2 sq unit', false],
                    ['2 sq units', false],
                ],
                'solution' => "Step 1: By squared-paper estimation rules, more than half-filled squares count as 1 full unit.\nAnswer: 1 full sq unit",
            ],
            [
                'name' => '[Board S4] Q12. On a dot grid, four polygons have areas 4, 9, 10, and 11 sq units (Solution page 27). Which one has the largest area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11 sq units', true],
                    ['10 sq units', false],
                    ['9 sq units', false],
                    ['4 sq units', false],
                ],
                'solution' => "Step 1: Comparing 4, 9, 10, and 11 sq units, the largest is 11 sq units.\nAnswer: 11 sq units",
            ],
            [
                'name' => '[Board S4] Q13. In the 7-piece tangram, if small triangle C = 1 unit, what is the area of the medium triangle F?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 units', true],
                    ['1 unit', false],
                    ['4 units', false],
                    ['8 units', false],
                ],
                'solution' => "Step 1: Medium triangle F equals two small triangles C, so F = 2 units.\nAnswer: 2 units",
            ],
            [
                'name' => '[Board S4] Q14. Among all rectangles with integer sides of area 24 sq units, which one has the MAXIMUM perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 × 24 (Perimeter = 50 units)', true],
                    ['4 × 6 (Perimeter = 20 units)', false],
                    ['3 × 8 (Perimeter = 22 units)', false],
                    ['2 × 12 (Perimeter = 28 units)', false],
                ],
                'solution' => "Step 1: 1 × 24 gives P = 2 × (1 + 24) = 50 units, which is the largest.\nAnswer: 1 × 24 (Perimeter = 50 units)",
            ],
            [
                'name' => '[Board S4] Q15. On page 144, grid figure (a) is a shaded triangle inside a 6 × 8 rectangle (half of 48). What is its area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24 sq units', true],
                    ['48 sq units', false],
                    ['12 sq units', false],
                    ['30 sq units', false],
                ],
                'solution' => "Step 1: Half of the 6 × 8 (= 48) rectangle is 24 sq units.\nAnswer: 24 sq units",
            ],
            [
                'name' => '[Board S4] Q16. On page 144, grid figure (c) has area 48 sq units while figure (e) has area 12 sq units. How many times larger is (c) than (e)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['3 times', false],
                    ['6 times', false],
                ],
                'solution' => "Step 1: 48 ÷ 12 = 4.\nAnswer: 4 times",
            ],
            [
                'name' => '[Board S4] Q17. Using 9 unit squares, what is the MAXIMUM perimeter achievable (such as a 9 × 1 strip or C-shape)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 units', true],
                    ['12 units', false],
                    ['18 units', false],
                    ['36 units', false],
                ],
                'solution' => "Step 1: A 9 × 1 strip has perimeter 2 × (9 + 1) = 20 units.\nAnswer: 20 units",
            ],
            [
                'name' => '[Board S4] Q18. In Area Maze (d) on page 148, a rectangle has area 35 sq cm and one side 7 cm (aligned with an adjacent rectangle of area 25 sq cm). What is the missing length?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 cm', true],
                    ['7 cm', false],
                    ['10 cm', false],
                    ['4 cm', false],
                ],
                'solution' => "Step 1: Missing side = 35 ÷ 7 = 5 cm (or 25 ÷ 5 = 5 cm).\nAnswer: 5 cm",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): The perimeter of a square of side 9 cm is 36 cm.\nReason (R): A square has 4 equal sides, so its perimeter is 4 × side.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: P = 4 × 9 = 36 cm, directly from P = 4 × side.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): Removing a corner unit square from a rectangle always decreases its perimeter.\nReason (R): Removing a corner square removes 2 outer edges and exposes 2 new inner edges of equal length.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: Removing a corner unit square keeps the perimeter unchanged (−2 + 2 = 0), so A is false.\nStep 2: R accurately explains why −2 + 2 = 0, so R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Find the perimeter of a regular pentagon with each side measuring 8 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['40 cm', true],
                    ['32 cm', false],
                    ['48 cm', false],
                    ['25 cm', false],
                ],
                'solution' => "Step 1: A pentagon has 5 equal sides.\nStep 2: Perimeter = 5 × 8 = 40 cm.\nAnswer: 40 cm",
            ],
            [
                'name' => '[Board S4] Q22. A rectangular room is 6 m long and 5 m wide. Find its area and perimeter.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Area = 30 sq m, Perimeter = 22 m', true],
                    ['Area = 22 sq m, Perimeter = 30 m', false],
                    ['Area = 30 sq m, Perimeter = 11 m', false],
                    ['Area = 25 sq m, Perimeter = 20 m', false],
                ],
                'solution' => "Step 1: Area = 6 × 5 = 30 sq m.\nStep 2: Perimeter = 2 × (6 + 5) = 22 m.\nAnswer: Area = 30 sq m, Perimeter = 22 m",
            ],
            [
                'name' => '[Board S4] Q23. A square garden has an area of 64 sq m. Find the length of one side and its perimeter.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Side = 8 m, Perimeter = 32 m', true],
                    ['Side = 16 m, Perimeter = 64 m', false],
                    ['Side = 8 m, Perimeter = 16 m', false],
                    ['Side = 4 m, Perimeter = 16 m', false],
                ],
                'solution' => "Step 1: 8 × 8 = 64, so Side = 8 m.\nStep 2: Perimeter = 4 × 8 = 32 m.\nAnswer: Side = 8 m, Perimeter = 32 m",
            ],
            [
                'name' => '[Board S4] Q24. On squared paper, a leaf covers 12 full squares, 5 more-than-half squares, 4 exact half squares, and 6 less-than-half squares. Estimate its area.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['19 sq units', true],
                    ['21 sq units', false],
                    ['25 sq units', false],
                    ['17 sq units', false],
                ],
                'solution' => "Step 1: 12(1) + 5(1) + 4(1/2) + 6(0) = 12 + 5 + 2 + 0 = 19 sq units.\nAnswer: 19 sq units",
            ],
            [
                'name' => '[Board S4] Q25. A rectangle has area 24 sq cm. If its length is 8 cm, find its breadth and perimeter.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Breadth = 3 cm, Perimeter = 22 cm', true],
                    ['Breadth = 4 cm, Perimeter = 24 cm', false],
                    ['Breadth = 3 cm, Perimeter = 11 cm', false],
                    ['Breadth = 6 cm, Perimeter = 28 cm', false],
                ],
                'solution' => "Step 1: Breadth = 24 ÷ 8 = 3 cm.\nStep 2: Perimeter = 2 × (8 + 3) = 22 cm.\nAnswer: Breadth = 3 cm, Perimeter = 22 cm",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. A 36 cm wire is used to make (i) a square, (ii) an equilateral triangle, and (iii) a regular hexagon one after another. Find the side length in each case.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 9 cm, (ii) 12 cm, (iii) 6 cm', true],
                    ['(i) 12 cm, (ii) 9 cm, (iii) 6 cm', false],
                    ['(i) 9 cm, (ii) 9 cm, (iii) 6 cm', false],
                    ['(i) 6 cm, (ii) 12 cm, (iii) 9 cm', false],
                ],
                'solution' => "Step 1: Square = 36 ÷ 4 = 9 cm.\nStep 2: Triangle = 36 ÷ 3 = 12 cm.\nStep 3: Hexagon = 36 ÷ 6 = 6 cm.\nAnswer: (i) 9 cm, (ii) 12 cm, (iii) 6 cm",
            ],
            [
                'name' => '[Board S4] Q27. In Area Maze (b) on page 148, two columns of rectangles share horizontal lines: left column has top area 12 sq cm and bottom area 18 sq cm; right column has top area 6 sq cm. Find the bottom-right area.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['9 sq cm', true],
                    ['12 sq cm', false],
                    ['6 sq cm', false],
                    ['15 sq cm', false],
                ],
                'solution' => "Step 1: Top-left (12) is twice top-right (6) with the same height, so right column width is half the left column width.\nStep 2: Bottom-right = 1/2 × Bottom-left = 1/2 × 18 = 9 sq cm.\nAnswer: 9 sq cm",
            ],
            [
                'name' => '[Board S4] Q28. In Area Maze (c) on page 148, left column has areas 10 sq cm (top) and 8 sq cm (bottom), while right column has 20 sq cm (top). Find the bottom-right area.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['16 sq cm', true],
                    ['18 sq cm', false],
                    ['12 sq cm', false],
                    ['20 sq cm', false],
                ],
                'solution' => "Step 1: Top-right (20) is twice top-left (10), so right column width is twice left column width.\nStep 2: Bottom-right = 2 × 8 = 16 sq cm.\nAnswer: 16 sq cm",
            ],
            [
                'name' => '[Board S4] Q29. A rectangular courtyard 15 m × 12 m is paved with square tiles of side 1 m, except for four rectangular beds of 2 m × 1 m. Find the number of 1 m × 1 m tiles needed.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['172 tiles', true],
                    ['180 tiles', false],
                    ['160 tiles', false],
                    ['176 tiles', false],
                ],
                'solution' => "Step 1: Area to tile = (15 × 12) − 4 × (2 × 1) = 180 − 8 = 172 sq m.\nStep 2: Each tile is 1 sq m, so 172 tiles are needed.\nAnswer: 172 tiles",
            ],
            [
                'name' => '[Board S4] Q30. Explain how to find the area of triangle ABE inside rectangle ABCD (page 142–143) when E lies on CD, by dropping a perpendicular from E to AB.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['The perpendicular splits ABCD into two smaller rectangles; each half of ABE is half of its rectangle, so Area(ABE) = 1/2 × Area(ABCD)', true],
                    ['The perpendicular splits ABE into two squares of equal area', false],
                    ['Area(ABE) equals 1/3 × Area(ABCD)', false],
                    ['Area(ABE) depends on where E is placed on CD', false],
                ],
                'solution' => "Step 1: Dropping EF ⊥ AB splits ABCD into AFED and FBCE.\nStep 2: AE is diagonal of AFED and BE is diagonal of FBCE, so Area(ABE) = 1/2 Area(AFED) + 1/2 Area(FBCE) = 1/2 Area(ABCD).\nAnswer: The perpendicular splits ABCD into two smaller rectangles; each half of ABE is half of its rectangle, so Area(ABE) = 1/2 × Area(ABCD)",
            ],
            [
                'name' => '[Board S4] Q31. On page 144, five triangles/shapes on unit grids have areas: (a) 24, (b) 30, (c) 48, (d) 16, (e) 12 sq units. Find the sum of the areas of (a), (b), and (d).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['70 sq units', true],
                    ['60 sq units', false],
                    ['84 sq units', false],
                    ['72 sq units', false],
                ],
                'solution' => "Step 1: Sum = 24 + 30 + 16 = 70 sq units.\nAnswer: 70 sq units",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. A farmer has a rectangular field 230 m long and 160 m wide. He wants to fence it with 3 rounds of barbed wire. Find the total length of wire needed and the cost at ₹40 per metre.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Wire = 2,340 m; Cost = ₹93,600', true],
                    ['Wire = 780 m; Cost = ₹31,200', false],
                    ['Wire = 1,560 m; Cost = ₹62,400', false],
                    ['Wire = 2,340 m; Cost = ₹46,800', false],
                ],
                'solution' => "Step 1: Perimeter = 2 × (230 + 160) = 780 m.\nStep 2: 3 rounds = 3 × 780 = 2,340 m.\nStep 3: Cost = 2,340 × 40 = ₹93,600.\nAnswer: Wire = 2,340 m; Cost = ₹93,600",
            ],
            [
                'name' => '[Board S4] Q33. A 12 m × 10 m rectangular plot has four square flower beds of side 4 m dug in it. Find (i) the area of one bed, (ii) total area of 4 beds, (iii) remaining area of the plot, and (iv) cost of levelling the remaining area at ₹15 per sq m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 16 sq m, (ii) 64 sq m, (iii) 56 sq m, (iv) ₹840', true],
                    ['(i) 16 sq m, (ii) 64 sq m, (iii) 66 sq m, (iv) ₹990', false],
                    ['(i) 8 sq m, (ii) 32 sq m, (iii) 88 sq m, (iv) ₹1,320', false],
                    ['(i) 16 sq m, (ii) 48 sq m, (iii) 72 sq m, (iv) ₹1,080', false],
                ],
                'solution' => "Step 1: One bed = 4×4 = 16 sq m; 4 beds = 64 sq m.\nStep 2: Remaining = 120 − 64 = 56 sq m.\nStep 3: Cost = 56 × 15 = ₹840.\nAnswer: (i) 16 sq m, (ii) 64 sq m, (iii) 56 sq m, (iv) ₹840",
            ],
            [
                'name' => '[Board S4] Q34. Using 9 unit squares, design arrangements to achieve: (i) minimum perimeter, (ii) maximum perimeter, and (iii) an intermediate perimeter of 16 units. State the configuration for each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 12 units (3×3 square); (ii) 20 units (9×1 strip); (iii) 16 units (e.g., 5-in-a-row with 4 attached below without inner-corner gaps)', true],
                    ['(i) 9 units; (ii) 36 units; (iii) 18 units', false],
                    ['(i) 12 units (9×1 strip); (ii) 20 units (3×3 square); (iii) 16 units', false],
                    ['All arrangements of 9 unit squares have perimeter 12 units', false],
                ],
                'solution' => "Step 1: Compact 3×3 gives min P = 4×3 = 12 units.\nStep 2: Linear 9×1 strip gives max P = 2(9+1) = 20 units.\nStep 3: A 2×4 block (P=12) + 1 square attached on an end (+2) or stepped shape gives P = 16 units.\nAnswer: (i) 12 units (3×3 square); (ii) 20 units (9×1 strip); (iii) 16 units (e.g., 5-in-a-row with 4 attached below without inner-corner gaps)",
            ],
            [
                'name' => '[Board S4] Q35. Compare two rectangles of equal area 32 sq cm: Rectangle X (4 cm × 8 cm) and Rectangle Y (2 cm × 16 cm). Calculate their perimeters, and also check a 1 cm × 32 cm rectangle Z. What pattern do you observe as the rectangle becomes narrower?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['P(X) = 24 cm, P(Y) = 36 cm, P(Z) = 66 cm; narrower rectangles with the same area have larger perimeters', true],
                    ['P(X) = 24 cm, P(Y) = 36 cm, P(Z) = 66 cm; narrower rectangles have smaller perimeters', false],
                    ['P(X) = 32 cm, P(Y) = 32 cm, P(Z) = 32 cm; perimeter stays constant', false],
                    ['P(X) = 12 cm, P(Y) = 18 cm, P(Z) = 33 cm', false],
                ],
                'solution' => "Step 1: P(X)=2(4+8)=24 cm; P(Y)=2(2+16)=36 cm; P(Z)=2(1+32)=66 cm.\nStep 2: As length increases and breadth shrinks for fixed area, perimeter increases.\nAnswer: P(X) = 24 cm, P(Y) = 36 cm, P(Z) = 66 cm; narrower rectangles with the same area have larger perimeters",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — House Plan Analysis (Page 146):\nCharan’s house plan (35 ft × 30 ft) includes: Hall (20×12), Small Bed (15×12), Utility (15×3), Parking (15×3), and Garden (20×3), plus the remaining Master Bed/Toilet space.\n(i) Find the combined area of Hall and Small Bed.\n(ii) Find the combined area of Utility, Parking, and Garden.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 420 sq ft (240 + 180); (ii) 150 sq ft (45 + 45 + 60)', true],
                    ['(i) 360 sq ft; (ii) 120 sq ft', false],
                    ['(i) 420 sq ft; (ii) 90 sq ft', false],
                    ['(i) 300 sq ft; (ii) 150 sq ft', false],
                ],
                'solution' => "Step 1: Hall = 20×12 = 240 sq ft; Small Bed = 15×12 = 180 sq ft; Sum = 420 sq ft.\nStep 2: Utility = 15×3 = 45; Parking = 15×3 = 45; Garden = 20×3 = 60; Sum = 150 sq ft.\nAnswer: (i) 420 sq ft (240 + 180); (ii) 150 sq ft (45 + 45 + 60)",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Fencing & Tiling a Plot:\nA rectangular plot measures 500 m × 200 m.\n(i) Find its area in sq m.\n(ii) If tiling costs ₹8 per 100 sq m, find the total tiling cost.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1,00,000 sq m; (ii) ₹8,000', true],
                    ['(i) 10,000 sq m; (ii) ₹800', false],
                    ['(i) 1,00,000 sq m; (ii) ₹80,000', false],
                    ['(i) 1,400 sq m; (ii) ₹112', false],
                ],
                'solution' => "Step 1: Area = 500 × 200 = 1,00,000 sq m.\nStep 2: Cost = (1,00,000 ÷ 100) × 8 = ₹8,000.\nAnswer: (i) 1,00,000 sq m; (ii) ₹8,000",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Deep Dive Race Track (Page 134):\nTwo square tracks have sides 100 m (inner) and 150 m (outer). Runner A starts on the inner track and covers 100+100+100+50 m to reach the finish flag.\n(i) How far does Runner A run in total?\n(ii) Why do A and B start at different points to run the same 350 m race?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 350 m; (ii) Because the outer square has longer sides (150 m vs 100 m), so B starts closer to the finish along the sides', true],
                    ['(i) 400 m; (ii) Both start at the same corner', false],
                    ['(i) 350 m; (ii) Because B runs faster than A', false],
                    ['(i) 300 m; (ii) Because inner track has larger perimeter', false],
                ],
                'solution' => "Step 1: 100 + 100 + 100 + 50 = 350 m.\nStep 2: Outer track side is 150 m (125+150+75 = 350 m), so B starts fewer sides away.\nAnswer: (i) 350 m; (ii) Because the outer square has longer sides (150 m vs 100 m), so B starts closer to the finish along the sides",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Perimeter and Area, Board Set-4',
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
