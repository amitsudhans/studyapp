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

class Class6MathsChapter6PerimeterAndAreaBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. The perimeter of a triangle with sides 4 cm, 5 cm, and 7 cm is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16 cm', true],
                    ['14 cm', false],
                    ['15 cm', false],
                    ['18 cm', false],
                ],
                'solution' => "Step 1: Perimeter of a triangle = sum of all three sides.\nStep 2: 4 + 5 + 7 = 16 cm.\nAnswer: 16 cm",
            ],
            [
                'name' => '[Board S3] Q2. A rectangular tablecloth measures 3 m by 2 m. How much lace is needed to border it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 m', true],
                    ['6 m', false],
                    ['5 m', false],
                    ['12 m', false],
                ],
                'solution' => "Step 1: Lace needed = Perimeter = 2 × (l + b).\nStep 2: 2 × (3 + 2) = 10 m.\nAnswer: 10 m",
            ],
            [
                'name' => '[Board S3] Q3. Usha runs 3 rounds around a square park of side 75 m. What total distance does she cover?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['900 m', true],
                    ['300 m', false],
                    ['600 m', false],
                    ['225 m', false],
                ],
                'solution' => "Step 1: 1 round = 4 × 75 = 300 m.\nStep 2: 3 rounds = 3 × 300 = 900 m.\nAnswer: 900 m",
            ],
            [
                'name' => '[Board S3] Q4. If the perimeter of a rectangle is 14 cm and its breadth is 2 cm, what is its length?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 cm', true],
                    ['7 cm', false],
                    ['12 cm', false],
                    ['4 cm', false],
                ],
                'solution' => "Step 1: 2 × (l + 2) = 14 ⇒ l + 2 = 7.\nStep 2: l = 7 − 2 = 5 cm.\nAnswer: 5 cm",
            ],
            [
                'name' => '[Board S3] Q5. A piece of wire forms a rectangle of sides 5 cm and 3 cm. If bent into a square, what is the side of the square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 cm', true],
                    ['8 cm', false],
                    ['16 cm', false],
                    ['3.5 cm', false],
                ],
                'solution' => "Step 1: Perimeter = 2 × (5 + 3) = 16 cm.\nStep 2: Square side = 16 ÷ 4 = 4 cm.\nAnswer: 4 cm",
            ],
            [
                'name' => '[Board S3] Q6. A triangle has perimeter 55 cm. Two of its sides are 20 cm and 14 cm. What is the third side?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21 cm', true],
                    ['34 cm', false],
                    ['19 cm', false],
                    ['25 cm', false],
                ],
                'solution' => "Step 1: Third side = 55 − (20 + 14) = 55 − 34 = 21 cm.\nAnswer: 21 cm",
            ],
            [
                'name' => '[Board S3] Q7. What is the cost of fencing a rectangular park of length 150 m and breadth 120 m at ₹40 per metre?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹21,600', true],
                    ['₹10,800', false],
                    ['₹20,600', false],
                    ['₹18,000', false],
                ],
                'solution' => "Step 1: Perimeter = 2 × (150 + 120) = 540 m.\nStep 2: Cost = 540 × 40 = ₹21,600.\nAnswer: ₹21,600",
            ],
            [
                'name' => '[Board S3] Q8. A 36 cm string is used to make a regular hexagon. What is the length of each side?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 cm', true],
                    ['9 cm', false],
                    ['12 cm', false],
                    ['4 cm', false],
                ],
                'solution' => "Step 1: A regular hexagon has 6 equal sides.\nStep 2: Side = 36 ÷ 6 = 6 cm.\nAnswer: 6 cm",
            ],
            [
                'name' => '[Board S3] Q9. The area of a rectangular garden 25 m long is 300 sq m. What is its width?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 m', true],
                    ['15 m', false],
                    ['10 m', false],
                    ['25 m', false],
                ],
                'solution' => "Step 1: Width = Area ÷ Length = 300 ÷ 25 = 12 m.\nAnswer: 12 m",
            ],
            [
                'name' => '[Board S3] Q10. How many square flower beds of side 4 m can be dug on a 12 m × 10 m plot, and how much area remains if 4 such beds are dug?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['56 sq m remains', true],
                    ['64 sq m remains', false],
                    ['104 sq m remains', false],
                    ['40 sq m remains', false],
                ],
                'solution' => "Step 1: Plot area = 12 × 10 = 120 sq m.\nStep 2: 4 beds area = 4 × (4 × 4) = 64 sq m.\nStep 3: Remaining = 120 − 64 = 56 sq m.\nAnswer: 56 sq m remains",
            ],
            [
                'name' => '[Board S3] Q11. What is the cost of tiling a rectangular plot 500 m long and 200 m wide at ₹8 per 100 sq m?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹8,000', true],
                    ['₹80,000', false],
                    ['₹800', false],
                    ['₹10,000', false],
                ],
                'solution' => "Step 1: Area = 500 × 200 = 1,00,000 sq m.\nStep 2: Cost = (1,00,000 ÷ 100) × 8 = 1,000 × 8 = ₹8,000.\nAnswer: ₹8,000",
            ],
            [
                'name' => '[Board S3] Q12. A rectangular piece of land 100 m × 50 m is planted with trees, each needing 25 sq m. How many trees can be planted?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['200 trees', true],
                    ['150 trees', false],
                    ['250 trees', false],
                    ['400 trees', false],
                ],
                'solution' => "Step 1: Total area = 100 × 50 = 5,000 sq m.\nStep 2: Number of trees = 5,000 ÷ 25 = 200.\nAnswer: 200 trees",
            ],
            [
                'name' => '[Board S3] Q13. In the 7-piece tangram puzzle, if the smallest triangle C has area 1 unit, what is the total area of the entire tangram?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16 units', true],
                    ['12 units', false],
                    ['8 units', false],
                    ['32 units', false],
                ],
                'solution' => "Step 1: A=4, B=4, C=1, D=2, E=1, F=2, G=2.\nStep 2: Total = 4+4+1+2+1+2+2 = 16 units.\nAnswer: 16 units",
            ],
            [
                'name' => '[Board S3] Q14. When estimating the area of a curved shape on squared grid paper, a square that is less than half-filled is counted as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0 (ignored)', true],
                    ['1 full unit', false],
                    ['1/2 unit', false],
                    ['2 units', false],
                ],
                'solution' => "Step 1: By squared-paper convention, squares less than half-filled are ignored (counted as 0).\nAnswer: 0 (ignored)",
            ],
            [
                'name' => '[Board S3] Q15. Among all rectangles with integer sides having an area of 24 sq units, which dimensions give the MINIMUM perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 × 6 (Perimeter = 20 units)', true],
                    ['1 × 24 (Perimeter = 50 units)', false],
                    ['2 × 12 (Perimeter = 28 units)', false],
                    ['3 × 8 (Perimeter = 22 units)', false],
                ],
                'solution' => "Step 1: 1×24 → P=50; 2×12 → P=28; 3×8 → P=22; 4×6 → P=20.\nAnswer: 4 × 6 (Perimeter = 20 units)",
            ],
            [
                'name' => '[Board S3] Q16. A diagonal of a rectangle divides it into two congruent triangles. The area of each triangle is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Half the area of the rectangle', true],
                    ['Equal to the area of the rectangle', false],
                    ['One-fourth the area of the rectangle', false],
                    ['Double the area of the rectangle', false],
                ],
                'solution' => "Step 1: Both triangles are identical in size and together make the rectangle, so each has half the rectangle's area.\nAnswer: Half the area of the rectangle",
            ],
            [
                'name' => '[Board S3] Q17. Nine unit squares are arranged edge-to-edge to form different shapes. What is the smallest possible perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 units (a 3 × 3 square)', true],
                    ['9 units', false],
                    ['20 units', false],
                    ['18 units', false],
                ],
                'solution' => "Step 1: A compact 3 × 3 square of 9 unit squares has perimeter 4 × 3 = 12 units.\nAnswer: 12 units (a 3 × 3 square)",
            ],
            [
                'name' => '[Board S3] Q18. A 12 × 8 rectangular grid contains a shaded triangle whose base is the full length 12 and opposite vertex touches the opposite side. Its area is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['48 sq units', true],
                    ['96 sq units', false],
                    ['24 sq units', false],
                    ['36 sq units', false],
                ],
                'solution' => "Step 1: Area of rectangle = 12 × 8 = 96 sq units.\nStep 2: Triangle area = 1/2 × 96 = 48 sq units.\nAnswer: 48 sq units",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): Squares are better than circles as the standard unit for measuring area.\nReason (R): Squares tile a flat region completely without leaving gaps or overlaps, whereas circles leave gaps.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Standard area units must cover a surface with no gaps or overlaps.\nStep 2: Squares pack tightly together without gaps, unlike circles.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): Two shapes with the same area always have the same perimeter.\nReason (R): Rearranging 7 tangram pieces from a square into a rectangle keeps the area equal to the sum of the pieces.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: Shapes with equal area can have different perimeters (e.g., 4×6 has P=20 while 1×24 has P=50), so A is false.\nStep 2: Rearranging tangram pieces preserves total area, so R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. A rectangular floor is 5 m long and 4 m wide. A square carpet of side 3 m is laid on it. Find the area of the floor that is not carpeted.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['11 sq m', true],
                    ['9 sq m', false],
                    ['20 sq m', false],
                    ['14 sq m', false],
                ],
                'solution' => "Step 1: Floor area = 5 × 4 = 20 sq m.\nStep 2: Carpet area = 3 × 3 = 9 sq m.\nStep 3: Uncarpeted area = 20 − 9 = 11 sq m.\nAnswer: 11 sq m",
            ],
            [
                'name' => '[Board S3] Q22. A rectangular park has length 230 m and breadth 160 m. Find the total distance covered by a jogger who takes 3 rounds around it.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2,340 m', true],
                    ['780 m', false],
                    ['1,560 m', false],
                    ['3,120 m', false],
                ],
                'solution' => "Step 1: Perimeter = 2 × (230 + 160) = 2 × 390 = 780 m.\nStep 2: 3 rounds = 3 × 780 = 2,340 m.\nAnswer: 2,340 m",
            ],
            [
                'name' => '[Board S3] Q23. The perimeter of a square is 20 cm. Find the length of its side and its area.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Side = 5 cm, Area = 25 sq cm', true],
                    ['Side = 4 cm, Area = 16 sq cm', false],
                    ['Side = 5 cm, Area = 20 sq cm', false],
                    ['Side = 10 cm, Area = 100 sq cm', false],
                ],
                'solution' => "Step 1: Side = 20 ÷ 4 = 5 cm.\nStep 2: Area = 5 × 5 = 25 sq cm.\nAnswer: Side = 5 cm, Area = 25 sq cm",
            ],
            [
                'name' => '[Board S3] Q24. Find the missing length in a rectangle whose area is 1,000 sq m and length is 50 m.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['20 m', true],
                    ['25 m', false],
                    ['40 m', false],
                    ['50 m', false],
                ],
                'solution' => "Step 1: Breadth = Area ÷ Length = 1,000 ÷ 50 = 20 m.\nAnswer: 20 m",
            ],
            [
                'name' => '[Board S3] Q25. A rectangle of area 32 sq cm has integer side lengths. Write the pair of dimensions that gives the maximum perimeter and the pair that gives the minimum perimeter.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Max perimeter: 1 × 32 (P = 66 cm); Min perimeter: 4 × 8 (P = 24 cm)', true],
                    ['Max perimeter: 4 × 8 (P = 24 cm); Min perimeter: 1 × 32 (P = 66 cm)', false],
                    ['Max perimeter: 2 × 16 (P = 36 cm); Min perimeter: 4 × 8 (P = 24 cm)', false],
                    ['Max perimeter: 1 × 32 (P = 64 cm); Min perimeter: 2 × 16 (P = 36 cm)', false],
                ],
                'solution' => "Step 1: Factor pairs of 32: 1×32 (P=66), 2×16 (P=36), 4×8 (P=24).\nAnswer: Max perimeter: 1 × 32 (P = 66 cm); Min perimeter: 4 × 8 (P = 24 cm)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Akshi runs 5 rounds around a 70 m × 40 m rectangular track, while Toshi runs 7 rounds around a 60 m × 30 m track. How many full rounds does each complete when covering 1,000 m, and how much extra distance remains?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Akshi: 4 full rounds (+120 m); Toshi: 5 full rounds (+100 m)', true],
                    ['Akshi: 5 full rounds (+100 m); Toshi: 4 full rounds (+120 m)', false],
                    ['Akshi: 4 full rounds (+80 m); Toshi: 6 full rounds (+40 m)', false],
                    ['Both complete 5 full rounds exactly', false],
                ],
                'solution' => "Step 1: Akshi 1 round = 2(70+40) = 220 m. 4 × 220 = 880 m, remainder = 120 m.\nStep 2: Toshi 1 round = 2(60+30) = 180 m. 5 × 180 = 900 m, remainder = 100 m.\nAnswer: Akshi: 4 full rounds (+120 m); Toshi: 5 full rounds (+100 m)",
            ],
            [
                'name' => '[Board S3] Q27. A rectangle of dimensions 6 cm × 4 cm is cut along its length into two equal strips of 6 cm × 2 cm and rejoined end-to-end as a 12 cm × 2 cm strip. Find the change in perimeter and area.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Perimeter increases from 20 cm to 28 cm (+8 cm); Area stays 24 sq cm', true],
                    ['Perimeter stays 20 cm; Area increases to 28 sq cm', false],
                    ['Perimeter increases from 20 cm to 24 cm; Area stays 24 sq cm', false],
                    ['Both perimeter and area double', false],
                ],
                'solution' => "Step 1: Original P = 2(6+4) = 20 cm, Area = 24 sq cm.\nStep 2: New P = 2(12+2) = 28 cm, Area = 12 × 2 = 24 sq cm.\nAnswer: Perimeter increases from 20 cm to 28 cm (+8 cm); Area stays 24 sq cm",
            ],
            [
                'name' => '[Board S3] Q28. Split the L-shaped region with dimensions 4 m × 3 m (left) and 4 m × 4 m (right) into two rectangles and find its total area (page 138, Q4a).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['28 sq m', true],
                    ['24 sq m', false],
                    ['32 sq m', false],
                    ['20 sq m', false],
                ],
                'solution' => "Step 1: Rectangle 1 = 4 × 3 = 12 sq m.\nStep 2: Rectangle 2 = 4 × 4 = 16 sq m.\nStep 3: Total area = 12 + 16 = 28 sq m.\nAnswer: 28 sq m",
            ],
            [
                'name' => '[Board S3] Q29. A square sheet of paper is cut in half along a line parallel to one side to make two identical rectangles. How does the sum of the perimeters of the two rectangles compare with the perimeter of the original square?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['The sum of perimeters is 1.5 times (1½ times) the original square perimeter', true],
                    ['The sum of perimeters equals the original square perimeter', false],
                    ['The sum of perimeters is 2 times the original square perimeter', false],
                    ['The sum of perimeters is half the original square perimeter', false],
                ],
                'solution' => "Step 1: Let square side = s, so P(square) = 4s.\nStep 2: Each half is s × (s/2), so P(each) = 2(s + s/2) = 3s. Sum = 3s + 3s = 6s = 1.5 × 4s.\nAnswer: The sum of perimeters is 1.5 times (1½ times) the original square perimeter",
            ],
            [
                'name' => '[Board S3] Q30. In a 15 m × 12 m courtyard, four rectangular flower beds each measuring 2 m × 1 m are laid. Find the remaining paved area of the courtyard.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['172 sq m', true],
                    ['180 sq m', false],
                    ['164 sq m', false],
                    ['178 sq m', false],
                ],
                'solution' => "Step 1: Courtyard area = 15 × 12 = 180 sq m.\nStep 2: 4 flower beds = 4 × (2 × 1) = 8 sq m.\nStep 3: Remaining area = 180 − 8 = 172 sq m.\nAnswer: 172 sq m",
            ],
            [
                'name' => '[Board S3] Q31. On a dot grid where horizontal/vertical step = s and diagonal step = d, four shapes have perimeters 8s+2d, 4s+6d, 12s+6d, and 18s+6d. If s = 1 unit and d ≈ 1.4 units, which shape has the largest perimeter?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['18s + 6d (≈ 26.4 units)', true],
                    ['12s + 6d (≈ 20.4 units)', false],
                    ['8s + 2d (≈ 10.8 units)', false],
                    ['4s + 6d (≈ 12.4 units)', false],
                ],
                'solution' => "Step 1: 8(1)+2(1.4)=10.8; 4+8.4=12.4; 12+8.4=20.4; 18+8.4=26.4.\nAnswer: 18s + 6d (≈ 26.4 units)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. In a house floor plan (Charan vs Sharan, page 146), Charan’s 35 ft × 30 ft house has Small Bed (15×12), Utility (15×3), Hall (20×12), Parking (15×3), and Garden (20×3), while Sharan’s 42 ft × 25 ft house has the same total area. Find the total area and compare their outer perimeters.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Both have area 1,050 sq ft; Charan P = 130 ft, Sharan P = 134 ft (Sharan has larger perimeter)', true],
                    ['Both have area 1,050 sq ft; Both have perimeter 130 ft', false],
                    ['Charan area = 1,050 sq ft, Sharan area = 1,000 sq ft', false],
                    ['Charan P = 134 ft, Sharan P = 130 ft', false],
                ],
                'solution' => "Step 1: Charan area = 35 × 30 = 1,050 sq ft; P = 2(35+30) = 130 ft.\nStep 2: Sharan area = 42 × 25 = 1,050 sq ft; P = 2(42+25) = 134 ft.\nAnswer: Both have area 1,050 sq ft; Charan P = 130 ft, Sharan P = 134 ft (Sharan has larger perimeter)",
            ],
            [
                'name' => '[Board S3] Q33. Given an Area Maze with three adjacent rectangles: top-left 15 sq cm, bottom-left 12 sq cm, and bottom-right 24 sq cm (sharing aligned edges), find the area of the top-right rectangle (page 148, a).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['30 sq cm', true],
                    ['20 sq cm', false],
                    ['36 sq cm', false],
                    ['27 sq cm', false],
                ],
                'solution' => "Step 1: Bottom-right (24) is twice bottom-left (12) with the same height, so its width is twice the left column's width.\nStep 2: Top-right shares the same height as top-left (15) and has twice the width, so Area = 2 × 15 = 30 sq cm.\nAnswer: 30 sq cm",
            ],
            [
                'name' => '[Board S3] Q34. A shape is made of 20 unit squares arranged as a cross with perimeter 24 units. If one extra unit square is attached inside one of the inner corners, what happens to the area and the perimeter?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Area increases to 21 sq units; Perimeter remains 24 units (+2 − 2 = 0)', true],
                    ['Area increases to 21 sq units; Perimeter increases to 28 units', false],
                    ['Area increases to 21 sq units; Perimeter decreases to 20 units', false],
                    ['Both area and perimeter remain unchanged', false],
                ],
                'solution' => "Step 1: Adding 1 unit square increases area by 1 (20 + 1 = 21 sq units).\nStep 2: Filling an inner corner covers 2 existing boundary edges (−2) and exposes 2 new edges (+2), so perimeter stays 24 units.\nAnswer: Area increases to 21 sq units; Perimeter remains 24 units (+2 − 2 = 0)",
            ],
            [
                'name' => '[Board S3] Q35. An L-shaped hall consists of two rectangular parts measuring 5 m × 10 m and 2 m × 7 m (page 149, Q1). Find its total area and list three possible dimensions of a single rectangle having the exact same area.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Total area = 64 sq m; Possible rectangles: 16×4 m, 32×2 m, 8×8 m (or 64×1 m)', true],
                    ['Total area = 50 sq m; Possible rectangles: 10×5 m, 25×2 m, 50×1 m', false],
                    ['Total area = 64 sq m; Only 8×8 m is possible', false],
                    ['Total area = 74 sq m; Possible rectangles: 37×2 m, 74×1 m', false],
                ],
                'solution' => "Step 1: Area = (5 × 10) + (2 × 7) = 50 + 14 = 64 sq m.\nStep 2: Factor pairs of 64: 16×4, 32×2, 8×8, 64×1.\nAnswer: Total area = 64 sq m; Possible rectangles: 16×4 m, 32×2 m, 8×8 m (or 64×1 m)",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Tangram Area & Perimeter (Page 139):\nA standard 7-piece tangram square has pieces A, B (two large triangles), C, E (two small triangles), D (square), F (medium triangle), and G (parallelogram).\n(i) If C has area 1 sq unit, what are the areas of A and D?\n(ii) If all 7 pieces are rearranged without overlap into a single rectangle, what happens to the total area and perimeter?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) A = 4 sq units, D = 2 sq units; (ii) Total area stays 16 sq units, while perimeter changes', true],
                    ['(i) A = 2 sq units, D = 4 sq units; (ii) Both area and perimeter stay identical', false],
                    ['(i) A = 4 sq units, D = 1 sq unit; (ii) Area doubles to 32 sq units', false],
                    ['(i) A = 8 sq units, D = 2 sq units; (ii) Perimeter stays fixed', false],
                ],
                'solution' => "Step 1: A = 4C = 4 sq units; D = 2C = 2 sq units.\nStep 2: Rearranging pieces without overlap keeps area at 16 sq units, while boundary length (perimeter) changes.\nAnswer: (i) A = 4 sq units, D = 2 sq units; (ii) Total area stays 16 sq units, while perimeter changes",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Triangles Inside a Rectangle (Page 142–143):\nIn rectangle ABCD, point E lies on side CD, and triangles BAD and ABE are drawn.\n(i) How does the area of triangle BAD compare with the area of rectangle ABCD?\n(ii) How does the area of triangle ABE compare with the area of triangle BAD?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Area(BAD) = 1/2 × Area(ABCD); (ii) Both triangles have the same area (1/2 × Area(ABCD))', true],
                    ['(i) Area(BAD) = 1/4 × Area(ABCD); (ii) Area(ABE) is larger than Area(BAD)', false],
                    ['(i) Area(BAD) = Area(ABCD); (ii) Area(ABE) = 1/2 × Area(BAD)', false],
                    ['(i) Area(BAD) = 1/2 × Area(ABCD); (ii) Area(ABE) is smaller than Area(BAD)', false],
                ],
                'solution' => "Step 1: Diagonal BD splits ABCD into two equal triangles, so Area(BAD) = 1/2 × Area(ABCD).\nStep 2: Splitting ABE with an altitude from E shows it also equals 1/2 × Area(ABCD).\nAnswer: (i) Area(BAD) = 1/2 × Area(ABCD); (ii) Both triangles have the same area (1/2 × Area(ABCD))",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Comparing Two Fields (Page 149, Q5):\nField A is a rectangle of 2 m × 9 m and Field B is a rectangle of 5 m × 4 m.\n(i) Which field has the larger area and by how much?\n(ii) Which field requires more fencing (larger perimeter) and by how much?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Field B has larger area (20 vs 18 sq m) by 2 sq m; (ii) Field A has larger perimeter (22 vs 18 m) by 4 m', true],
                    ['(i) Field A has larger area (22 vs 18 sq m); (ii) Field B has larger perimeter', false],
                    ['(i) Both have equal area; (ii) Both have equal perimeter', false],
                    ['(i) Field B has larger area by 4 sq m; (ii) Field A has larger perimeter by 2 m', false],
                ],
                'solution' => "Step 1: Field A: Area = 2×9 = 18 sq m, P = 2(2+9) = 22 m.\nStep 2: Field B: Area = 5×4 = 20 sq m, P = 2(5+4) = 18 m.\nAnswer: (i) Field B has larger area (20 vs 18 sq m) by 2 sq m; (ii) Field A has larger perimeter (22 vs 18 m) by 4 m",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Perimeter and Area, Board Set-3',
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
