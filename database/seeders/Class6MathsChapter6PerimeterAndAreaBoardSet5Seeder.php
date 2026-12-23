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

class Class6MathsChapter6PerimeterAndAreaBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. The distance covered along the boundary of a closed figure in one full round is called its:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Perimeter', true],
                    ['Area', false],
                    ['Volume', false],
                    ['Diagonal', false],
                ],
                'solution' => "Step 1: Perimeter is the total length of the boundary of a closed figure.\nAnswer: Perimeter",
            ],
            [
                'name' => '[Board S5] Q2. A square park has side 75 m. What is the distance covered in 1 round around its boundary?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['300 m', true],
                    ['150 m', false],
                    ['225 m', false],
                    ['375 m', false],
                ],
                'solution' => "Step 1: Perimeter = 4 × 75 = 300 m.\nAnswer: 300 m",
            ],
            [
                'name' => '[Board S5] Q3. A rectangle has perimeter 22 cm and length 7 cm. What is its breadth?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 cm', true],
                    ['15 cm', false],
                    ['8 cm', false],
                    ['5 cm', false],
                ],
                'solution' => "Step 1: 2 × (7 + b) = 22 ⇒ 7 + b = 11 ⇒ b = 4 cm.\nAnswer: 4 cm",
            ],
            [
                'name' => '[Board S5] Q4. Akshi’s rectangular track is 70 m × 40 m. What is the length of 1 round?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['220 m', true],
                    ['110 m', false],
                    ['2,800 m', false],
                    ['180 m', false],
                ],
                'solution' => "Step 1: Perimeter = 2 × (70 + 40) = 220 m.\nAnswer: 220 m",
            ],
            [
                'name' => '[Board S5] Q5. Toshi’s rectangular track is 60 m × 30 m. What total distance does Toshi cover in 7 rounds?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,260 m', true],
                    ['180 m', false],
                    ['900 m', false],
                    ['1,100 m', false],
                ],
                'solution' => "Step 1: 1 round = 2 × (60 + 30) = 180 m.\nStep 2: 7 rounds = 7 × 180 = 1,260 m.\nAnswer: 1,260 m",
            ],
            [
                'name' => '[Board S5] Q6. A regular octagon has side length 5 cm. What is its perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40 cm', true],
                    ['30 cm', false],
                    ['35 cm', false],
                    ['45 cm', false],
                ],
                'solution' => "Step 1: An octagon has 8 equal sides.\nStep 2: Perimeter = 8 × 5 = 40 cm.\nAnswer: 40 cm",
            ],
            [
                'name' => '[Board S5] Q7. The amount of flat surface enclosed by a closed figure is called its:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Area', true],
                    ['Perimeter', false],
                    ['Edge', false],
                    ['Boundary', false],
                ],
                'solution' => "Step 1: Area measures the region enclosed inside a closed figure.\nAnswer: Area",
            ],
            [
                'name' => '[Board S5] Q8. A square carpet of side 3 m is laid on a 5 m × 4 m floor. What fraction of the floor area is carpeted?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9/20', true],
                    ['11/20', false],
                    ['3/5', false],
                    ['3/4', false],
                ],
                'solution' => "Step 1: Carpet area = 3 × 3 = 9 sq m; Floor area = 5 × 4 = 20 sq m.\nStep 2: Fraction = 9/20.\nAnswer: 9/20",
            ],
            [
                'name' => '[Board S5] Q9. If a square has side 12 cm, its area is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['144 sq cm', true],
                    ['48 sq cm', false],
                    ['24 sq cm', false],
                    ['120 sq cm', false],
                ],
                'solution' => "Step 1: Area = 12 × 12 = 144 sq cm.\nAnswer: 144 sq cm",
            ],
            [
                'name' => '[Board S5] Q10. In a 7-piece tangram where small triangle C has area 1 unit, which pieces have area 2 units each?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square D, medium triangle F, and parallelogram G', true],
                    ['Large triangles A and B only', false],
                    ['Small triangles C and E only', false],
                    ['All 7 pieces have area 2 units', false],
                ],
                'solution' => "Step 1: D = F = G = 2C = 2 units each.\nAnswer: Square D, medium triangle F, and parallelogram G",
            ],
            [
                'name' => '[Board S5] Q11. When estimating area on squared paper, a square that is EXACTLY half-filled is counted as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2 sq unit', true],
                    ['1 sq unit', false],
                    ['0 sq unit', false],
                    ['2 sq units', false],
                ],
                'solution' => "Step 1: Exactly half-filled squares are counted as 1/2 sq unit.\nAnswer: 1/2 sq unit",
            ],
            [
                'name' => '[Board S5] Q12. A rectangle has area 24 sq units and integer sides. Which of the following CANNOT be its perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18 units', true],
                    ['20 units', false],
                    ['22 units', false],
                    ['28 units', false],
                ],
                'solution' => "Step 1: Possible perimeters for area 24: 4×6 (20), 3×8 (22), 2×12 (28), 1×24 (50). 18 units is impossible.\nAnswer: 18 units",
            ],
            [
                'name' => '[Board S5] Q13. In rectangle ABCD, triangle BAD is formed by diagonal BD. If Area(ABCD) = 36 sq cm, what is Area(BAD)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18 sq cm', true],
                    ['36 sq cm', false],
                    ['9 sq cm', false],
                    ['12 sq cm', false],
                ],
                'solution' => "Step 1: Diagonal BD divides the rectangle into two equal triangles, so Area(BAD) = 36 ÷ 2 = 18 sq cm.\nAnswer: 18 sq cm",
            ],
            [
                'name' => '[Board S5] Q14. On page 144, grid figure (b) has an area of 30 sq units and figure (d) has an area of 16 sq units. What is the difference in their areas?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14 sq units', true],
                    ['46 sq units', false],
                    ['16 sq units', false],
                    ['12 sq units', false],
                ],
                'solution' => "Step 1: 30 − 16 = 14 sq units.\nAnswer: 14 sq units",
            ],
            [
                'name' => '[Board S5] Q15. Charan’s rectangular house plan is 35 ft × 30 ft. What is its outer perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['130 ft', true],
                    ['134 ft', false],
                    ['1,050 ft', false],
                    ['65 ft', false],
                ],
                'solution' => "Step 1: Perimeter = 2 × (35 + 30) = 2 × 65 = 130 ft.\nAnswer: 130 ft",
            ],
            [
                'name' => '[Board S5] Q16. Sharan’s rectangular house plan is 42 ft × 25 ft. What is its total floor area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1,050 sq ft', true],
                    ['134 sq ft', false],
                    ['1,000 sq ft', false],
                    ['1,100 sq ft', false],
                ],
                'solution' => "Step 1: Area = 42 × 25 = 1,050 sq ft.\nAnswer: 1,050 sq ft",
            ],
            [
                'name' => '[Board S5] Q17. Two fields have areas 18 sq m (2 m × 9 m) and 20 sq m (5 m × 4 m). Which has the smaller perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 m × 4 m (Perimeter = 18 m)', true],
                    ['2 m × 9 m (Perimeter = 22 m)', false],
                    ['Both have the same perimeter', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: P(2×9) = 2(11) = 22 m; P(5×4) = 2(9) = 18 m.\nAnswer: 5 m × 4 m (Perimeter = 18 m)",
            ],
            [
                'name' => '[Board S5] Q18. A 100 m × 50 m rectangular plot is used to plant trees, each requiring 25 sq m. If each sapling costs ₹15, what is the total cost of saplings?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹3,000', true],
                    ['₹200', false],
                    ['₹1,500', false],
                    ['₹5,000', false],
                ],
                'solution' => "Step 1: Number of trees = (100 × 50) ÷ 25 = 200.\nStep 2: Cost = 200 × 15 = ₹3,000.\nAnswer: ₹3,000",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): A 6 cm × 4 cm rectangle cut into two 6 cm × 2 cm strips and joined end-to-end into a 12 cm × 2 cm rectangle has a larger perimeter.\nReason (R): Cutting exposes new boundary edges and joining along the shorter 2 cm side leaves more outer length exposed.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Original P = 20 cm, New P = 28 cm (larger).\nStep 2: Rejoining along the 2 cm edges hides only 2+2=4 cm while exposing two 6 cm edges.\nAnswer: Both A and R are true, and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): In Charan's and Sharan's house plans (35×30 ft and 42×25 ft), both houses have the exact same floor area of 1,050 sq ft.\nReason (R): Since both have the same area, their outer boundary perimeters must also be equal.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', true],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 35×30 = 1,050 and 42×25 = 1,050, so A is true.\nStep 2: Charan P = 130 ft while Sharan P = 134 ft, so R is false.\nAnswer: A is true, but R is false",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Find the perimeter of a triangle with sides 12 cm, 15 cm, and 18 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['45 cm', true],
                    ['35 cm', false],
                    ['40 cm', false],
                    ['50 cm', false],
                ],
                'solution' => "Step 1: Perimeter = 12 + 15 + 18 = 45 cm.\nAnswer: 45 cm",
            ],
            [
                'name' => '[Board S5] Q22. Find the area of a square whose perimeter is 36 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['81 sq cm', true],
                    ['36 sq cm', false],
                    ['144 sq cm', false],
                    ['64 sq cm', false],
                ],
                'solution' => "Step 1: Side = 36 ÷ 4 = 9 cm.\nStep 2: Area = 9 × 9 = 81 sq cm.\nAnswer: 81 sq cm",
            ],
            [
                'name' => '[Board S5] Q23. A rectangular tablecloth of 3 m × 2 m needs lace along its border. If lace costs ₹25 per metre, find the cost of the lace.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹250', true],
                    ['₹150', false],
                    ['₹200', false],
                    ['₹300', false],
                ],
                'solution' => "Step 1: Perimeter = 2 × (3 + 2) = 10 m.\nStep 2: Cost = 10 × 25 = ₹250.\nAnswer: ₹250",
            ],
            [
                'name' => '[Board S5] Q24. A triangle has two sides 20 cm and 14 cm, and its perimeter is 55 cm. Find the third side.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['21 cm', true],
                    ['19 cm', false],
                    ['24 cm', false],
                    ['34 cm', false],
                ],
                'solution' => "Step 1: Third side = 55 − (20 + 14) = 21 cm.\nAnswer: 21 cm",
            ],
            [
                'name' => '[Board S5] Q25. Find the area of a shaded triangle inside a 12 × 8 rectangle when its base is 12 units and its opposite vertex lies on the opposite side.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['48 sq units', true],
                    ['96 sq units', false],
                    ['24 sq units', false],
                    ['40 sq units', false],
                ],
                'solution' => "Step 1: Area = 1/2 × (12 × 8) = 48 sq units.\nAnswer: 48 sq units",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. A rectangular wire frame measures 5 cm by 3 cm. It is straightened and rebent into a square. Compare the areas of the rectangle and the square.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Rectangle area = 15 sq cm; Square area = 16 sq cm (Square is larger by 1 sq cm)', true],
                    ['Rectangle area = 16 sq cm; Square area = 15 sq cm', false],
                    ['Both have area 16 sq cm', false],
                    ['Rectangle area = 15 sq cm; Square area = 25 sq cm', false],
                ],
                'solution' => "Step 1: Wire length = 2(5+3) = 16 cm ⇒ Square side = 4 cm.\nStep 2: Area(rect) = 5×3 = 15 sq cm; Area(square) = 4×4 = 16 sq cm.\nAnswer: Rectangle area = 15 sq cm; Square area = 16 sq cm (Square is larger by 1 sq cm)",
            ],
            [
                'name' => '[Board S5] Q27. In Sharan’s house plan (42 ft × 25 ft, page 146), the rooms include Utility (7×10), Hall (23×15), Entrance (7×15), Small Bed (12×10), and Toilet (5×10). Find the sum of the areas of Hall, Small Bed, and Toilet.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['515 sq ft (345 + 120 + 50)', true],
                    ['465 sq ft', false],
                    ['565 sq ft', false],
                    ['495 sq ft', false],
                ],
                'solution' => "Step 1: Hall = 23×15 = 345 sq ft; Small Bed = 12×10 = 120 sq ft; Toilet = 5×10 = 50 sq ft.\nStep 2: Sum = 345 + 120 + 50 = 515 sq ft.\nAnswer: 515 sq ft (345 + 120 + 50)",
            ],
            [
                'name' => '[Board S5] Q28. A rectangular plot is 150 m long and 120 m wide. Find the cost of fencing it at ₹40 per metre.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹21,600', true],
                    ['₹18,000', false],
                    ['₹10,800', false],
                    ['₹27,000', false],
                ],
                'solution' => "Step 1: Perimeter = 2 × (150 + 120) = 540 m.\nStep 2: Cost = 540 × 40 = ₹21,600.\nAnswer: ₹21,600",
            ],
            [
                'name' => '[Board S5] Q29. Four shapes drawn on a dot grid have areas 4, 9, 10, and 11 sq units (page 140). What is their combined area, and how many squares of side 1 unit would be needed to cover all four together?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['34 sq units; 34 unit squares', true],
                    ['30 sq units; 30 unit squares', false],
                    ['36 sq units; 36 unit squares', false],
                    ['24 sq units; 24 unit squares', false],
                ],
                'solution' => "Step 1: Combined area = 4 + 9 + 10 + 11 = 34 sq units.\nStep 2: Number of unit squares = 34.\nAnswer: 34 sq units; 34 unit squares",
            ],
            [
                'name' => '[Board S5] Q30. Explain why a cross made of 20 unit squares has perimeter 24 units, and why adding a unit square inside an inner corner does not change the perimeter.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each inner corner has 2 unit edges; filling it removes those 2 edges and adds 2 new outer edges (+2 − 2 = 0)', true],
                    ['Because unit squares have zero perimeter when glued', false],
                    ['Because the area stays 20 sq units', false],
                    ['Because each outer edge doubles in length', false],
                ],
                'solution' => "Step 1: A square placed in an inner corner touches 2 existing boundary edges (hiding 2) and exposes 2 new boundary edges (adding 2).\nStep 2: Net change = −2 + 2 = 0, so perimeter stays 24 units.\nAnswer: Each inner corner has 2 unit edges; filling it removes those 2 edges and adds 2 new outer edges (+2 − 2 = 0)",
            ],
            [
                'name' => '[Board S5] Q31. On page 144, five figures on grid paper have areas 24, 30, 48, 16, and 12 sq units. Find the average area of these five figures.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['26 sq units', true],
                    ['24 sq units', false],
                    ['28 sq units', false],
                    ['30 sq units', false],
                ],
                'solution' => "Step 1: Sum = 24 + 30 + 48 + 16 + 12 = 130 sq units.\nStep 2: Average = 130 ÷ 5 = 26 sq units.\nAnswer: 26 sq units",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. A rectangular floor 15 m × 12 m has four rectangular flower beds of 2 m × 1 m laid on it. (i) Find the total area of the floor, (ii) total area of the 4 beds, (iii) remaining floor area, and (iv) cost of polishing the remaining floor at ₹25 per sq m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 180 sq m, (ii) 8 sq m, (iii) 172 sq m, (iv) ₹4,300', true],
                    ['(i) 180 sq m, (ii) 4 sq m, (iii) 176 sq m, (iv) ₹4,400', false],
                    ['(i) 180 sq m, (ii) 12 sq m, (iii) 168 sq m, (iv) ₹4,200', false],
                    ['(i) 172 sq m, (ii) 8 sq m, (iii) 164 sq m, (iv) ₹4,100', false],
                ],
                'solution' => "Step 1: Floor = 15×12 = 180 sq m; 4 beds = 4×(2×1) = 8 sq m.\nStep 2: Remaining = 180 − 8 = 172 sq m.\nStep 3: Cost = 172 × 25 = ₹4,300.\nAnswer: (i) 180 sq m, (ii) 8 sq m, (iii) 172 sq m, (iv) ₹4,300",
            ],
            [
                'name' => '[Board S5] Q33. Solve all four Area Maze puzzles (page 148): (a) top-left 15, bottom-left 12, bottom-right 24; (b) top-left 12, bottom-left 18, top-right 6; (c) top-left 10, bottom-left 8, top-right 20; (d) side 7 cm with area 35 sq cm. State all four answers.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 30 sq cm, (b) 9 sq cm, (c) 16 sq cm, (d) 5 cm', true],
                    ['(a) 24 sq cm, (b) 12 sq cm, (c) 16 sq cm, (d) 5 cm', false],
                    ['(a) 30 sq cm, (b) 9 sq cm, (c) 18 sq cm, (d) 7 cm', false],
                    ['(a) 20 sq cm, (b) 9 sq cm, (c) 16 sq cm, (d) 6 cm', false],
                ],
                'solution' => "Step 1: (a) 24/12 = 2 ⇒ 2×15 = 30 sq cm.\nStep 2: (b) 6/12 = 1/2 ⇒ 1/2 × 18 = 9 sq cm.\nStep 3: (c) 20/10 = 2 ⇒ 2×8 = 16 sq cm.\nStep 4: (d) 35 ÷ 7 = 5 cm.\nAnswer: (a) 30 sq cm, (b) 9 sq cm, (c) 16 sq cm, (d) 5 cm",
            ],
            [
                'name' => '[Board S5] Q34. Two runners Akshi (70 m × 40 m track, 5 rounds) and Toshi (60 m × 30 m track, 7 rounds) run on rectangular tracks. Find (i) each track’s perimeter, (ii) total distance run by each, and (iii) who runs farther and by how many metres.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) Akshi 220 m, Toshi 180 m; (ii) Akshi 1,100 m, Toshi 1,260 m; (iii) Toshi by 160 m', true],
                    ['(i) Akshi 220 m, Toshi 180 m; (ii) Akshi 1,260 m, Toshi 1,100 m; (iii) Akshi by 160 m', false],
                    ['(i) Akshi 110 m, Toshi 90 m; (ii) Akshi 550 m, Toshi 630 m; (iii) Toshi by 80 m', false],
                    ['(i) Both 200 m; (ii) Both 1,200 m; (iii) Tie', false],
                ],
                'solution' => "Step 1: P(Akshi) = 2(70+40) = 220 m; 5 rounds = 1,100 m.\nStep 2: P(Toshi) = 2(60+30) = 180 m; 7 rounds = 1,260 m.\nStep 3: Toshi runs 1,260 − 1,100 = 160 m farther.\nAnswer: (i) Akshi 220 m, Toshi 180 m; (ii) Akshi 1,100 m, Toshi 1,260 m; (iii) Toshi by 160 m",
            ],
            [
                'name' => '[Board S5] Q35. Explain the squared-paper method for estimating the area of an irregular shape (like a leaf or palm). State all four rules for full, more-than-half, exact-half, and less-than-half squares, and apply it to 15 full, 4 more-than-half, 6 exact-half, and 8 less-than-half squares.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Rules: full=1, >half=1, half=1/2, <half=0; Estimated area = 15 + 4 + 3 + 0 = 22 sq units', true],
                    ['Rules: full=1, >half=1/2, half=1/2, <half=0; Estimated area = 20 sq units', false],
                    ['Rules: all partial squares = 1; Estimated area = 33 sq units', false],
                    ['Rules: full=1, >half=1, half=0, <half=0; Estimated area = 19 sq units', false],
                ],
                'solution' => "Step 1: Full = 15×1 = 15; >half = 4×1 = 4; exact half = 6×(1/2) = 3; <half = 8×0 = 0.\nStep 2: Total = 15 + 4 + 3 + 0 = 22 sq units.\nAnswer: Rules: full=1, >half=1, half=1/2, <half=0; Estimated area = 15 + 4 + 3 + 0 = 22 sq units",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Planting Trees on a Plot (Page 138, Q3):\nA rectangular piece of land measures 100 m by 50 m. Each tree requires 25 sq m of land to grow.\n(i) Find the total area of the land.\n(ii) Find the maximum number of trees that can be planted.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 5,000 sq m; (ii) 200 trees', true],
                    ['(i) 5,000 sq m; (ii) 250 trees', false],
                    ['(i) 500 sq m; (ii) 20 trees', false],
                    ['(i) 5,000 sq m; (ii) 125 trees', false],
                ],
                'solution' => "Step 1: Area = 100 × 50 = 5,000 sq m.\nStep 2: Trees = 5,000 ÷ 25 = 200 trees.\nAnswer: (i) 5,000 sq m; (ii) 200 trees",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Halving a Square Sheet (Page 149, Q8):\nA square sheet of paper of side 10 cm is cut in half along a line parallel to one side to make two identical 10 cm × 5 cm rectangles.\n(i) What is the perimeter of the original square?\n(ii) What is the sum of the perimeters of the two smaller rectangles, and what fraction of the original perimeter is this sum?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 40 cm; (ii) 60 cm, which is 1.5 times (1½ times) the original square perimeter', true],
                    ['(i) 40 cm; (ii) 40 cm, which is equal to the original perimeter', false],
                    ['(i) 40 cm; (ii) 80 cm, which is 2 times the original perimeter', false],
                    ['(i) 20 cm; (ii) 30 cm, which is 1.5 times the original perimeter', false],
                ],
                'solution' => "Step 1: P(square) = 4 × 10 = 40 cm.\nStep 2: Each rectangle P = 2(10+5) = 30 cm; Sum = 60 cm = 1.5 × 40 cm.\nAnswer: (i) 40 cm; (ii) 60 cm, which is 1.5 times (1½ times) the original square perimeter",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Exploring Rectangles of Area 24 sq units (Page 141):\nA student lists all rectangles with integer sides having area 24 sq units: 1×24, 2×12, 3×8, and 4×6.\n(i) Which rectangle has the smallest perimeter and what is its value?\n(ii) Which rectangle has the largest perimeter and what is its value?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 4 × 6 with perimeter 20 units; (ii) 1 × 24 with perimeter 50 units', true],
                    ['(i) 3 × 8 with perimeter 22 units; (ii) 2 × 12 with perimeter 28 units', false],
                    ['(i) 1 × 24 with perimeter 50 units; (ii) 4 × 6 with perimeter 20 units', false],
                    ['(i) 4 × 6 with perimeter 24 units; (ii) 1 × 24 with perimeter 48 units', false],
                ],
                'solution' => "Step 1: 4 × 6 gives P = 2(4+6) = 20 units (minimum).\nStep 2: 1 × 24 gives P = 2(1+24) = 50 units (maximum).\nAnswer: (i) 4 × 6 with perimeter 20 units; (ii) 1 × 24 with perimeter 50 units",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Perimeter and Area, Board Set-5',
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
