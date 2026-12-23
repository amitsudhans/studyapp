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

class Class6MathsChapter6PerimeterAndAreaBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. Akshi wants to put lace all around a rectangular tablecloth that is 3 m long and 2 m wide. How much lace is required?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 m', true],
                    ['6 m', false],
                    ['5 m', false],
                    ['12 m', false],
                ],
                'solution' => "Step 1: Perimeter = 2 × (3 + 2) = 10 m.\nAnswer: 10 m",
            ],
            [
                'name' => '[Board S2] Q2. The perimeter of a rectangle is 14 cm and its breadth is 2 cm. What is its length?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 cm', true],
                    ['7 cm', false],
                    ['12 cm', false],
                    ['6 cm', false],
                ],
                'solution' => "Step 1: 14 ÷ 2 = 7; 7 − 2 = 5 cm.\nAnswer: 5 cm",
            ],
            [
                'name' => '[Board S2] Q3. A 36 cm string is used to make a square. What is the length of each side?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 cm', true],
                    ['12 cm', false],
                    ['6 cm', false],
                    ['18 cm', false],
                ],
                'solution' => "Step 1: 36 ÷ 4 = 9 cm.\nAnswer: 9 cm",
            ],
            [
                'name' => '[Board S2] Q4. What is the perimeter of an equilateral triangle whose side is 12 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36 cm', true],
                    ['24 cm', false],
                    ['48 cm', false],
                    ['144 cm', false],
                ],
                'solution' => "Step 1: 3 × 12 = 36 cm.\nAnswer: 36 cm",
            ],
            [
                'name' => '[Board S2] Q5. A square park has a perimeter of 300 m. What is the length of each side of the park?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['75 m', true],
                    ['150 m', false],
                    ['60 m', false],
                    ['100 m', false],
                ],
                'solution' => "Step 1: 300 ÷ 4 = 75 m.\nAnswer: 75 m",
            ],
            [
                'name' => '[Board S2] Q6. On page 136 ("Split and Rejoin"), a 6 cm × 4 cm rectangular paper chit is cut into two 6 cm × 2 cm pieces and placed end-to-end (arrangement a). What is its perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['28 cm', true],
                    ['24 cm', false],
                    ['20 cm', false],
                    ['32 cm', false],
                ],
                'solution' => "Step 1: Long strip is 12 cm × 2 cm → P = 2×(12+2) = 28 cm.\nAnswer: 28 cm",
            ],
            [
                'name' => '[Board S2] Q7. What is the area of a rectangular garden 50 m long if its width is 20 m?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,000 sq m', true],
                    ['140 sq m', false],
                    ['70 sq m', false],
                    ['500 sq m', false],
                ],
                'solution' => "Step 1: Area = 50 × 20 = 1,000 sq m.\nAnswer: 1,000 sq m",
            ],
            [
                'name' => '[Board S2] Q8. In the split-rectangle figures on page 138 (Q4), what are the areas of figure (a) and figure (b)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(a) 28 sq m and (b) 9 sq m', true],
                    ['(a) 24 sq m and (b) 15 sq m', false],
                    ['(a) 16 sq m and (b) 9 sq m', false],
                    ['(a) 28 sq m and (b) 12 sq m', false],
                ],
                'solution' => "Step 1: Solution [25] gives (a) 28 sq m and (b) 9 sq m.\nAnswer: (a) 28 sq m and (b) 9 sq m",
            ],
            [
                'name' => '[Board S2] Q9. In the 7-piece Tangram (page 139), how many times bigger is Shape D (square) compared to Shape C (small triangle)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 times (twice as big)', true],
                    ['4 times', false],
                    ['Equal in area', false],
                    ['8 times', false],
                ],
                'solution' => "Step 1: Shape D is covered exactly by C and E, and C = E, so D = 2 × C.\nAnswer: 2 times (twice as big)",
            ],
            [
                'name' => '[Board S2] Q10. In the 7-piece Tangram, how does the area of large triangle A compare to medium triangle G?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Shape A is twice as big as Shape G', true],
                    ['Shape A is four times as big as Shape G', false],
                    ['Shape A and Shape G have the same area', false],
                    ['Shape G is twice as big as Shape A', false],
                ],
                'solution' => "Step 1: A = 4C and G = 2C, so A = 2 × G.\nAnswer: Shape A is twice as big as Shape G",
            ],
            [
                'name' => '[Board S2] Q11. Among all rectangles with whole-number sides and area 24 sq units (page 141), which rectangle has the LEAST perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 units × 6 units (perimeter = 20 units)', true],
                    ['1 unit × 24 units (perimeter = 50 units)', false],
                    ['2 units × 12 units (perimeter = 28 units)', false],
                    ['3 units × 8 units (perimeter = 22 units)', false],
                ],
                'solution' => "Step 1: 4×6 has P = 2×(4+6) = 20 units, the smallest.\nAnswer: 4 units × 6 units (perimeter = 20 units)",
            ],
            [
                'name' => '[Board S2] Q12. For a rectangle of area 32 sq cm with whole-number sides (page 142), what are the greatest and least possible perimeters?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Greatest: 66 cm (1×32); Least: 24 cm (4×8)', true],
                    ['Greatest: 36 cm (2×16); Least: 24 cm (4×8)', false],
                    ['Greatest: 66 cm; Least: 16 cm', false],
                    ['Greatest: 32 cm; Least: 12 cm', false],
                ],
                'solution' => "Step 1: 1×32 → P = 66 cm; 4×8 → P = 24 cm.\nAnswer: Greatest: 66 cm (1×32); Least: 24 cm (4×8)",
            ],
            [
                'name' => '[Board S2] Q13. In Area Maze Puzzle (b) on page 148, two 10 sq cm rectangles and a ? sq cm rectangle share 2 cm and 3 cm dimensions. What is the missing area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 sq cm', true],
                    ['10 sq cm', false],
                    ['6 sq cm', false],
                    ['12 sq cm', false],
                ],
                'solution' => "Step 1: Bottom 10 sq cm has height 2 cm → width 5 cm. Middle 10 sq cm has width 5 − 3 = 2 cm → height 5 cm. Top-right ? has height 5 − 2 = 3 cm and width 3 cm → 3×3 = 9 sq cm.\nAnswer: 9 sq cm",
            ],
            [
                'name' => '[Board S2] Q14. What is the area of Charan\'s rectangular house (page 146) measuring 35 ft × 30 ft?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,050 sq ft', true],
                    ['130 sq ft', false],
                    ['1,000 sq ft', false],
                    ['950 sq ft', false],
                ],
                'solution' => "Step 1: 35 × 30 = 1,050 sq ft.\nAnswer: 1,050 sq ft",
            ],
            [
                'name' => '[Board S2] Q15. On page 149 (Q7), a rectangle of size 12 units × 8 units has a smaller rectangle inside occupying exactly HALF its area. What is the area of the inner rectangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['48 sq units', true],
                    ['96 sq units', false],
                    ['24 sq units', false],
                    ['40 sq units', false],
                ],
                'solution' => "Step 1: Outer = 12×8 = 96 sq units; half = 96 ÷ 2 = 48 sq units.\nAnswer: 48 sq units",
            ],
            [
                'name' => '[Board S2] Q16. On page 145, a cross-like figure has perimeter 24 units. If a new unit square is attached to a corner touching along two inner sides (as shown on the right of p. 145), what happens to the perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The perimeter stays the same (24 units)', true],
                    ['The perimeter increases by 4 units', false],
                    ['The perimeter decreases by 4 units', false],
                    ['The perimeter doubles to 48 units', false],
                ],
                'solution' => "Step 1: Attaching in an inner corner hides 2 old edges and adds 2 new edges, so net change = 0 (perimeter stays 24).\nAnswer: The perimeter stays the same (24 units)",
            ],
            [
                'name' => '[Board S2] Q17. In the dot-grid area figures on page 140 (Sol [25]), what are the areas of the four shapes F, O, U, N-style?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4, 9, 10, and 11 sq units', true],
                    ['6, 8, 10, and 12 sq units', false],
                    ['4, 8, 9, and 10 sq units', false],
                    ['5, 9, 11, and 12 sq units', false],
                ],
                'solution' => "Step 1: Solution [25] lists 4 sq units, 9 sq units, 10 sq units, 11 sq units.\nAnswer: 4, 9, 10, and 11 sq units",
            ],
            [
                'name' => '[Board S2] Q18. What is the perimeter of Sharan\'s house (42 ft × 25 ft, page 147)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['134 ft', true],
                    ['130 ft', false],
                    ['67 ft', false],
                    ['1,050 ft', false],
                ],
                'solution' => "Step 1: 2 × (42 + 25) = 2 × 67 = 134 ft.\nAnswer: 134 ft",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): The area of a 3×3 square made of 9 unit squares is 9 sq units and its perimeter is 12 units.\nReason (R): Area counts the 9 unit squares inside, while perimeter is 4 × 3 = 12 units along the outer boundary.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: 3×3 square has area 9 sq units and perimeter 12 units.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): Two figures with the same perimeter must always have the same area.\nReason (R): For example, a 1×24 rectangle (area 24) and a 4×6 rectangle (area 24) have different perimeters (50 vs 20), and shapes with perimeter 20 can have areas like 9 (9×1) or 25 (5×5).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Same perimeter does NOT guarantee same area (e.g., 9×1 has P=20, A=9; 5×5 has P=20, A=25).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. Write the formulas for: (a) Perimeter of a rectangle, (b) Perimeter of a square, (c) Area of a rectangle, and (d) Area of a square.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['P(rect) = 2×(l+b); P(square) = 4×s; A(rect) = l×b; A(square) = s×s', true],
                    ['P(rect) = l×b; A(rect) = 2×(l+b); P(square) = s×s; A(square) = 4×s', false],
                    ['P(rect) = l+b; P(square) = 2×s; A(rect) = l+b; A(square) = 2×s', false],
                    ['All four formulas equal 4×s', false],
                ],
                'solution' => "Step 1: State the four standard perimeter and area formulas from pages 130, 137, 150.\nAnswer: P(rect) = 2×(l+b); P(square) = 4×s; A(rect) = l×b; A(square) = s×s",
            ],
            [
                'name' => '[Board S2] Q22. Write the perimeters of the four dot-grid figures on page 135 (Sol [25]) in terms of straight units (s) and diagonal units (d).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8s + 2d, 4s + 6d, 12s + 6d, and 18s + 6d', true],
                    ['6s + 3d, 8s + 2d, 10s + 4d, and 12s + 6d', false],
                    ['10s, 10s, 18s, and 24s', false],
                    ['4s + 2d, 4s + 6d, 12s + 4d, and 18s + 2d', false],
                ],
                'solution' => "Step 1: From Solution [25] (page 135): 8s + 2d, 4s + 6d, 12s + 6d, 18s + 6d.\nAnswer: 8s + 2d, 4s + 6d, 12s + 6d, and 18s + 6d",
            ],
            [
                'name' => '[Board S2] Q23. Akshi and Toshi run on rectangular tracks of 70 m × 40 m and 60 m × 30 m respectively. How many FULL rounds has Akshi finished when she has run 1,000 m (page 133, Q3(c))?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4 full rounds (4 × 220 m = 880 m, plus 120 m of the 5th round)', true],
                    ['5 full rounds', false],
                    ['3 full rounds', false],
                    ['6 full rounds', false],
                ],
                'solution' => "Step 1: 1,000 ÷ 220 = 4 remainder 120 m, so 4 full rounds.\nAnswer: 4 full rounds (4 × 220 m = 880 m, plus 120 m of the 5th round)",
            ],
            [
                'name' => '[Board S2] Q24. Using 9 unit squares, what are the smallest and largest possible perimeters, and what shapes achieve them (page 145)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Smallest: 12 units (3×3 square); Largest: 20 units (9×1 rectangle or C-shape)', true],
                    ['Smallest: 9 units; Largest: 36 units', false],
                    ['Smallest: 12 units; Largest: 18 units', false],
                    ['Smallest: 16 units; Largest: 24 units', false],
                ],
                'solution' => "Step 1: 3×3 square gives 12; 9×1 strip (or C-shape) gives 20.\nAnswer: Smallest: 12 units (3×3 square); Largest: 20 units (9×1 rectangle or C-shape)",
            ],
            [
                'name' => '[Board S2] Q25. In Area Maze Puzzle (d) on page 148, a left rectangle has area 38 sq cm, a right rectangle has area 18 sq cm with width 5 cm and step-down 4 cm. Verify how the top width ? cm is 5 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['18 sq cm ÷ 5 cm = 3.6 cm? Wait: 4 cm is the upper step height, and if left height is 4 + h_right = 7.6 cm, 38 ÷ 7.6 = 5 cm! (Sol [28]: 5 cm)', true],
                    ['38 − 18 = 20 ÷ 2 = 10 cm', false],
                    ['5 + 4 = 9 cm', false],
                    ['18 ÷ 4 = 4.5 cm', false],
                ],
                'solution' => "Step 1: Solution [28] gives ? = 5 cm.\nAnswer: 18 sq cm ÷ 5 cm = 3.6 cm? Wait: 4 cm is the upper step height, and if left height is 4 + h_right = 7.6 cm, 38 ÷ 7.6 = 5 cm! (Sol [28]: 5 cm)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. A piece of string is 36 cm long. Find the length of each side if it is bent into: (a) a square, (b) an equilateral triangle, and (c) a regular hexagon (page 132, Q5).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Square: 9 cm; (b) Equilateral triangle: 12 cm; (c) Regular hexagon: 6 cm', true],
                    ['(a) 6 cm; (b) 9 cm; (c) 12 cm', false],
                    ['(a) 9 cm; (b) 18 cm; (c) 6 cm', false],
                    ['(a) 8 cm; (b) 12 cm; (c) 6 cm', false],
                ],
                'solution' => "Step 1: 36÷4=9 cm; 36÷3=12 cm; 36÷6=6 cm.\nAnswer: (a) Square: 9 cm; (b) Equilateral triangle: 12 cm; (c) Regular hexagon: 6 cm",
            ],
            [
                'name' => '[Board S2] Q27. In Toshi\'s track (60 m × 30 m, perimeter 180 m), how many FULL rounds has she completed when she has run 1,000 m, and how many metres into the next round is she (page 134, Q3(f))?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5 full rounds (5 × 180 m = 900 m) and 100 m into the 6th round', true],
                    ['4 full rounds and 280 m into the 5th round', false],
                    ['6 full rounds exact', false],
                    ['5 full rounds and 50 m into the 6th round', false],
                ],
                'solution' => "Step 1: 1,000 ÷ 180 = 5 remainder 100 m.\nAnswer: 5 full rounds (5 × 180 m = 900 m) and 100 m into the 6th round",
            ],
            [
                'name' => '[Board S2] Q28. Using the grid figures on page 144 (Q1), state the areas of all five figures (a), (b), (c), (d), and (e) (Solution [26]).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 24, (b) 30, (c) 48, (d) 16, and (e) 12 sq units', true],
                    ['(a) 20, (b) 30, (c) 40, (d) 16, and (e) 12 sq units', false],
                    ['(a) 24, (b) 28, (c) 48, (d) 18, and (e) 10 sq units', false],
                    ['(a) 12, (b) 15, (c) 24, (d) 8, and (e) 6 sq units', false],
                ],
                'solution' => "Step 1: Solution [26]: 24, 30, 48, 16, 12 sq units.\nAnswer: (a) 24, (b) 30, (c) 48, (d) 16, and (e) 12 sq units",
            ],
            [
                'name' => '[Board S2] Q29. In Charan\'s house plan (page 146, total 35 ft × 30 ft), find the missing areas of: (a) Small Bedroom (15 ft × 12 ft), (b) Hall (20 ft × 12 ft), and (c) Garden (20 ft × 3 ft) (Solution [27]).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 180 sq ft, (b) 240 sq ft, and (c) 60 sq ft', true],
                    ['(a) 180 sq ft, (b) 200 sq ft, and (c) 45 sq ft', false],
                    ['(a) 150 sq ft, (b) 240 sq ft, and (c) 60 sq ft', false],
                    ['(a) 225 sq ft, (b) 180 sq ft, and (c) 45 sq ft', false],
                ],
                'solution' => "Step 1: 15×12 = 180; 20×12 = 240; 20×3 = 60 sq ft.\nAnswer: (a) 180 sq ft, (b) 240 sq ft, and (c) 60 sq ft",
            ],
            [
                'name' => '[Board S2] Q30. On page 145–146, when attaching one new unit square to a 24-unit-perimeter cross figure, explain how placing it in different spots can make the perimeter (a) increase, (b) stay the same, or (c) decrease (with a C-shape pocket).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Touching 1 side adds 3 new edges & hides 1 (+2 perimeter); (b) Touching 2 sides adds 2 & hides 2 (no change); (c) Filling a 3-sided pocket adds 1 & hides 3 (−2 perimeter)', true],
                    ['Attaching a square always increases perimeter by 4', false],
                    ['Attaching a square always decreases perimeter by 2', false],
                    ['Perimeter can never stay the same when a square is added', false],
                ],
                'solution' => "Step 1: Count exposed edges added vs hidden edges: +3−1=+2, +2−2=0, +1−3=−2.\nAnswer: (a) Touching 1 side adds 3 new edges & hides 1 (+2 perimeter); (b) Touching 2 sides adds 2 & hides 2 (no change); (c) Filling a 3-sided pocket adds 1 & hides 3 (−2 perimeter)",
            ],
            [
                'name' => '[Board S2] Q31. Prove why cutting a square of side s in half into two rectangles makes the sum of their perimeters equal to 1½ times the original square\'s perimeter (page 149, Q8).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Original square perimeter = 4s; cutting along the middle adds two cut edges of length s each, so total perimeter = 4s + 2s = 6s = 1½ × 4s', true],
                    ['Cutting adds 4s, giving 8s = 2 × 4s', false],
                    ['Cutting removes 2s, giving 2s = ½ × 4s', false],
                    ['Total perimeter remains 4s', false],
                ],
                'solution' => "Step 1: The cut creates two new boundary segments of length s (one on each half), adding 2s to 4s → 6s = 1.5 × 4s.\nAnswer: Original square perimeter = 4s; cutting along the middle adds two cut edges of length s each, so total perimeter = 4s + 2s = 6s = 1½ × 4s",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. List all rectangles with whole-number sides having area 24 sq units (page 141), find the perimeter of each, and explain the pattern for greatest vs least perimeter.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1×24 (P=50), 2×12 (P=28), 3×8 (P=22), 4×6 (P=20); Greatest perimeter occurs for the longest/thinnest rectangle (1×24) and least perimeter when sides are closest to a square (4×6)', true],
                    ['1×24 (P=25), 2×12 (P=14), 3×8 (P=11), 4×6 (P=10)', false],
                    ['4×6 has the greatest perimeter (50) and 1×24 has the least (20)', false],
                    ['Only two rectangles have area 24', false],
                ],
                'solution' => "Step 1: Factor pairs of 24: (1,24)→50, (2,12)→28, (3,8)→22, (4,6)→20.\nStep 2: Thinner shapes pack less area per boundary unit; square-like shapes minimize perimeter.\nAnswer: 1×24 (P=50), 2×12 (P=28), 3×8 (P=22), 4×6 (P=20); Greatest perimeter occurs for the longest/thinnest rectangle (1×24) and least perimeter when sides are closest to a square (4×6)",
            ],
            [
                'name' => '[Board S2] Q33. Find all missing room dimensions and areas in Sharan\'s house plan (page 147, total 42 ft × 25 ft, Sol [27–28]): Utility, Hall, Entrance, Small Bedroom, and Toilet, plus the total area.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Utility: 7×10 = 70 sq ft; Hall: 23×15 = 345 sq ft; Entrance: 7×15 = 105 sq ft; Small Bedroom: 12×10 = 120 sq ft; Toilet: 5×10 = 50 sq ft; Total = 1,050 sq ft', true],
                    ['Hall: 23×10 = 230 sq ft; Toilet: 5×15 = 75 sq ft; Total = 1,000 sq ft', false],
                    ['Entrance: 10×15 = 150 sq ft; Total = 1,100 sq ft', false],
                    ['Utility: 7×15 = 105 sq ft; Total = 1,050 sq ft', false],
                ],
                'solution' => "Step 1: Verify from Solution [27–28]: Master (180) + Kitchen (180) + Utility (70) + Hall (345) + Entrance (105) + Small Bed (120) + Toilet (50) = 1,050 sq ft.\nAnswer: Utility: 7×10 = 70 sq ft; Hall: 23×15 = 345 sq ft; Entrance: 7×15 = 105 sq ft; Small Bedroom: 12×10 = 120 sq ft; Toilet: 5×10 = 50 sq ft; Total = 1,050 sq ft",
            ],
            [
                'name' => '[Board S2] Q34. Explain why a square is the best unit shape for measuring area compared to circles, triangles, or non-square rectangles (page 141).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1) Squares pack edge-to-edge without gaps or overlaps (unlike circles); 2) All sides and angles are equal (90°), matching grid paper and rectangular rooms easily; 3) Area of an l×w rectangle is simply l×w unit squares', true],
                    ['Circles pack without gaps, so circles are actually better', false],
                    ['Squares cannot tile a rectangle without gaps', false],
                    ['Triangles have 90° corners at all three vertices', false],
                ],
                'solution' => "Step 1: Contrast gap-free tiling, 90° symmetry, and grid alignment of squares against circles and other shapes.\nAnswer: 1) Squares pack edge-to-edge without gaps or overlaps (unlike circles); 2) All sides and angles are equal (90°), matching grid paper and rectangular rooms easily; 3) Area of an l×w rectangle is simply l×w unit squares",
            ],
            [
                'name' => '[Board S2] Q35. On page 148, solve Area Maze Puzzle (c) (total height 15 cm, bottom width ?, bottom area 60 sq cm, middle height 6 cm, middle area 42 sq cm, top width 3 cm) step-by-step to find the top-left missing area (? sq cm).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Middle width = 42 ÷ 6 = 7 cm; Bottom width = 7 + 5 = 12 cm; Bottom height = 60 ÷ 12 = 5 cm; Top height = 15 − 5 − 6 = 4 cm; Top width = 7 − 3 = 4 cm; Top area = 4 × 4 = 16 sq cm', true],
                    ['Top height = 5 cm; Top width = 4 cm; Top area = 20 sq cm', false],
                    ['Bottom height = 6 cm; Top area = 12 sq cm', false],
                    ['Top area = 24 sq cm', false],
                ],
                'solution' => "Step 1: Middle width = 42/6 = 7 cm.\nStep 2: Bottom width = 7+5 = 12 cm → bottom height = 60/12 = 5 cm.\nStep 3: Top height = 15−5−6 = 4 cm; Top width = 7−3 = 4 cm → Area = 4×4 = 16 sq cm.\nAnswer: Middle width = 42 ÷ 6 = 7 cm; Bottom width = 7 + 5 = 12 cm; Bottom height = 60 ÷ 12 = 5 cm; Top height = 15 − 5 − 6 = 4 cm; Top width = 7 − 3 = 4 cm; Top area = 4 × 4 = 16 sq cm",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Tiling & Fencing Costs (Pages 132, 138):\nA rectangular plot is 500 m long and 200 m wide. Another rectangular park is 150 m long and 120 m wide.\n(i) Find the cost of tiling the 500 m × 200 m plot at ₹8 per 100 sq m.\n(ii) Find the cost of fencing the 150 m × 120 m park at ₹40 per metre.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ₹8,000; (ii) ₹21,600', true],
                    ['(i) ₹80,000; (ii) ₹10,800', false],
                    ['(i) ₹8,000; (ii) ₹10,800', false],
                    ['(i) ₹1,000; (ii) ₹21,600', false],
                ],
                'solution' => "Step 1: Tiling: (500×200)/100 × 8 = 1000 × 8 = ₹8,000.\nStep 2: Fencing: 2(150+120) × 40 = 540 × 40 = ₹21,600.\nAnswer: (i) ₹8,000; (ii) ₹21,600",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Tangram Area Relations (Page 139):\nA 7-piece Tangram square has two large triangles (A, B), one medium triangle (G), one square (D), one parallelogram (F), and two small triangles (C, E).\n(i) Which pieces have the exact same area as Shape D?\n(ii) If Shape C has area 5 sq cm, what is the area of the whole 7-piece Tangram square?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Shapes F and G (each = 2C); (ii) 80 sq cm (16 × 5)', true],
                    ['(i) Shapes A and B; (ii) 40 sq cm', false],
                    ['(i) Shapes C and E; (ii) 60 sq cm', false],
                    ['(i) Shapes F and G; (ii) 35 sq cm', false],
                ],
                'solution' => "Step 1: D = F = G = 2C.\nStep 2: Whole square = 16C = 16 × 5 = 80 sq cm.\nAnswer: (i) Shapes F and G (each = 2C); (ii) 80 sq cm (16 × 5)",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Area vs Perimeter of Rectangles (Page 142):\nA student draws all whole-number-sided rectangles with area 32 sq cm.\n(i) List the three possible pairs of length and breadth.\n(ii) Which pair gives the greatest perimeter and which gives the least perimeter?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1×32, 2×16, and 4×8; (ii) Greatest: 1×32 (66 cm), Least: 4×8 (24 cm)', true],
                    ['(i) 1×32 and 4×8 only; (ii) Greatest: 4×8, Least: 1×32', false],
                    ['(i) 1×32, 2×16, 4×8; (ii) Greatest: 2×16 (36 cm)', false],
                    ['(i) 3×10, 4×8, 1×32', false],
                ],
                'solution' => "Step 1: Factor pairs of 32: 1×32 (P=66), 2×16 (P=36), 4×8 (P=24).\nAnswer: (i) 1×32, 2×16, and 4×8; (ii) Greatest: 1×32 (66 cm), Least: 4×8 (24 cm)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Perimeter and Area, Board Set-2',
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
