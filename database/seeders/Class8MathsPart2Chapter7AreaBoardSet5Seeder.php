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

class Class8MathsPart2Chapter7AreaBoardSet5Seeder extends Seeder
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
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part-II Chapter 7: Area', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S5] Q1. A rectangle has length 8 cm and width 3 cm. Its area is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24 cm²', true],
                    ['22 cm²', false],
                    ['11 cm²', false],
                    ['12 cm²', false],
                ],
                'solution' => "Step 1: Area = 8 × 3 = 24 cm².\nAnswer: 24 cm²",
            ],
            [
                'name' => '[Board S5] Q2. A rectangle has area 42 cm² and length 7 cm. What is its perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['26 cm', true],
                    ['13 cm', false],
                    ['49 cm', false],
                    ['24 cm', false],
                ],
                'solution' => "Step 1: Width = 42 ÷ 7 = 6 cm.\nStep 2: Perimeter = 2(7 + 6) = 26 cm.\nAnswer: 26 cm",
            ],
            [
                'name' => '[Board S5] Q3. Which of the following triangles has the same area as ∆XDC inside rectangle ABCD (X on AB)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∆YBC (where Y lies on AD), because both equal half of rectangle ABCD', true],
                    ['Only ∆XDC has half the area of ABCD', false],
                    ['A triangle with area equal to ABCD', false],
                    ['None of these', false],
                ],
                'solution' => "Step 1: Both ∆XDC (base DC, height AD) and ∆YBC (base BC, height AB) have area (1/2)Area(ABCD).\nAnswer: ∆YBC (where Y lies on AD), because both equal half of rectangle ABCD",
            ],
            [
                'name' => '[Board S5] Q4. What is the area of a triangle with base 9 cm and height 6 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['27 cm²', true],
                    ['54 cm²', false],
                    ['15 cm²', false],
                    ['18 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 9 × 6 = 27 cm².\nAnswer: 27 cm²",
            ],
            [
                'name' => '[Board S5] Q5. In ∆ABC, D is the midpoint of BC and E is the midpoint of AD. If Area(∆ABC) = 48 cm², what is Area(∆ABE)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 cm²', true],
                    ['24 cm²', false],
                    ['16 cm²', false],
                    ['8 cm²', false],
                ],
                'solution' => "Step 1: Area(∆ABD) = 48 ÷ 2 = 24 cm².\nStep 2: BE is a median of ∆ABD, so Area(∆ABE) = 24 ÷ 2 = 12 cm².\nAnswer: 12 cm²",
            ],
            [
                'name' => '[Board S5] Q6. A parallelogram has base 14 cm and corresponding height 5 cm. What is its area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70 cm²', true],
                    ['35 cm²', false],
                    ['38 cm²', false],
                    ['19 cm²', false],
                ],
                'solution' => "Step 1: Area = 14 × 5 = 70 cm².\nAnswer: 70 cm²",
            ],
            [
                'name' => '[Board S5] Q7. A parallelogram has area 96 cm² and base 12 cm. What is its height?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 cm', true],
                    ['4 cm', false],
                    ['16 cm', false],
                    ['12 cm', false],
                ],
                'solution' => "Step 1: Height = 96 ÷ 12 = 8 cm.\nAnswer: 8 cm",
            ],
            [
                'name' => '[Board S5] Q8. A rhombus has diagonals 14 cm and 18 cm. What is its area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['126 cm²', true],
                    ['252 cm²', false],
                    ['63 cm²', false],
                    ['32 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 14 × 18 = 126 cm².\nAnswer: 126 cm²",
            ],
            [
                'name' => '[Board S5] Q9. A rhombus has area 84 cm² and one diagonal 12 cm. What is its other diagonal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14 cm', true],
                    ['7 cm', false],
                    ['28 cm', false],
                    ['10 cm', false],
                ],
                'solution' => "Step 1: (1/2) × 12 × d₂ = 84 ⇒ 6d₂ = 84 ⇒ d₂ = 14 cm.\nAnswer: 14 cm",
            ],
            [
                'name' => '[Board S5] Q10. Find the area of a trapezium with parallel sides 8 cm and 14 cm and height 5 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['55 cm²', true],
                    ['110 cm²', false],
                    ['40 cm²', false],
                    ['70 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 5 × (8 + 14) = 2.5 × 22 = 55 cm².\nAnswer: 55 cm²",
            ],
            [
                'name' => '[Board S5] Q11. A trapezium has area 120 cm², parallel sides 10 cm and 20 cm. What is its height?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 cm', true],
                    ['4 cm', false],
                    ['12 cm', false],
                    ['6 cm', false],
                ],
                'solution' => "Step 1: (1/2) × h × (10 + 20) = 120 ⇒ 15h = 120 ⇒ h = 8 cm.\nAnswer: 8 cm",
            ],
            [
                'name' => '[Board S5] Q12. In a regular hexagon divided into a trapezium, an equilateral triangle, and a rhombus (Fig. 7 p.170), what is the ratio of their areas?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 : 1 : 2', true],
                    ['2 : 1 : 3', false],
                    ['1 : 1 : 1', false],
                    ['4 : 1 : 2', false],
                ],
                'solution' => "Step 1: Out of 6 equilateral triangles, the trapezium has 3, the triangle has 1, and the rhombus has 2 ⇒ 3 : 1 : 2.\nAnswer: 3 : 1 : 2",
            ],
            [
                'name' => '[Board S5] Q13. Convert 12 inches (1 ft) into centimetres (1 in = 2.54 cm):',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30.48 cm', true],
                    ['25.4 cm', false],
                    ['14.54 cm', false],
                    ['36.48 cm', false],
                ],
                'solution' => "Step 1: 12 × 2.54 = 30.48 cm.\nAnswer: 30.48 cm",
            ],
            [
                'name' => '[Board S5] Q14. How many cm² are in 1 ft² (given 1 ft = 30.48 cm)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['929.0304 cm²', true],
                    ['30.48 cm²', false],
                    ['144 cm²', false],
                    ['60.96 cm²', false],
                ],
                'solution' => "Step 1: 30.48² = 929.0304 cm² (also 144 × 6.4516 = 929.0304 cm²).\nAnswer: 929.0304 cm²",
            ],
            [
                'name' => '[Board S5] Q15. Which of the following is equal to 1 hectare (100 m × 100 m)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,000 m²', true],
                    ['1,000 m²', false],
                    ['1,00,000 m²', false],
                    ['100 m²', false],
                ],
                'solution' => "Step 1: 100 m × 100 m = 10,000 m².\nAnswer: 10,000 m²",
            ],
            [
                'name' => '[Board S5] Q16. A polygon is divided into non-overlapping triangles of areas 12 cm², 18 cm², and 15 cm². What is the area of the polygon?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45 cm²', true],
                    ['15 cm²', false],
                    ['30 cm²', false],
                    ['90 cm²', false],
                ],
                'solution' => "Step 1: Area = 12 + 18 + 15 = 45 cm².\nAnswer: 45 cm²",
            ],
            [
                'name' => '[Board S5] Q17. In ∆ABC, line l ∥ BC passes through A. If A moves along l, what happens to Area(∆ABC)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['It stays constant', true],
                    ['It increases without bound', false],
                    ['It is maximum when AB = AC', false],
                    ['It becomes zero', false],
                ],
                'solution' => "Step 1: Base BC and perpendicular distance (height) between parallel lines remain constant, so Area(∆ABC) stays constant.\nAnswer: It stays constant",
            ],
            [
                'name' => '[Board S5] Q18. A spiral tube of uniform width 1 unit is formed by 9 straight segments of outer lengths 20, 20, 20, 15, 15, 10, 10, 5, 5. Its area is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['111 sq. units', true],
                    ['120 sq. units', false],
                    ['100 sq. units', false],
                    ['115 sq. units', false],
                ],
                'solution' => "Step 1: Total = (20+20+20+15+15+10+10+5+5) − 9 corners = 120 − 9 = 111 sq. units.\nAnswer: 111 sq. units",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): A rectangle of area 24 cm² can have a different perimeter from another rectangle of area 24 cm².\nReason (R): 6 cm × 4 cm has perimeter 20 cm, whereas 12 cm × 2 cm has perimeter 28 cm.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and the example 6×4 vs. 12×2 proves equal area does not force equal perimeter.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): Dissecting a figure and rearranging its pieces into a new shape changes its total area.\nReason (R): Rearranging non-overlapping pieces without stretching or overlapping preserves total area.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because dissection preserves area. R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Find the area of a right triangle with hypotenuse 13 cm and one leg 5 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['30 cm²', true],
                    ['60 cm²', false],
                    ['32.5 cm²', false],
                    ['65 cm²', false],
                ],
                'solution' => "Step 1: Other leg = √(13² − 5²) = 12 cm.\nStep 2: Area = (1/2) × 5 × 12 = 30 cm².\nAnswer: 30 cm²",
            ],
            [
                'name' => '[Board S5] Q22. Find the area of a parallelogram with base 12.5 cm and height 4 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['50 cm²', true],
                    ['25 cm²', false],
                    ['33 cm²', false],
                    ['100 cm²', false],
                ],
                'solution' => "Step 1: Area = 12.5 × 4 = 50 cm².\nAnswer: 50 cm²",
            ],
            [
                'name' => '[Board S5] Q23. Find the area of a rhombus whose diagonals are 16 cm and 19 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['152 cm²', true],
                    ['304 cm²', false],
                    ['76 cm²', false],
                    ['35 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 16 × 19 = 8 × 19 = 152 cm².\nAnswer: 152 cm²",
            ],
            [
                'name' => '[Board S5] Q24. Find the area of a trapezium with parallel sides 9 m and 17 m and height 6 m.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['78 m²', true],
                    ['156 m²', false],
                    ['54 m²', false],
                    ['102 m²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 6 × (9 + 17) = 3 × 26 = 78 m².\nAnswer: 78 m²",
            ],
            [
                'name' => '[Board S5] Q25. Convert 6 in into cm, and 25.4 cm into inches (1 in = 2.54 cm).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['15.24 cm and 10 in', true],
                    ['12.7 cm and 10 in', false],
                    ['15.24 cm and 8 in', false],
                    ['18.24 cm and 12 in', false],
                ],
                'solution' => "Step 1: 6 × 2.54 = 15.24 cm.\nStep 2: 25.4 ÷ 2.54 = 10 in.\nAnswer: 15.24 cm and 10 in",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. A quadrilateral ABCD has diagonal BD = 20 cm, and perpendiculars AM = 4.5 cm and CN = 5.5 cm from A and C to BD. Find Area(ABCD).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['100 cm²', true],
                    ['200 cm²', false],
                    ['50 cm²', false],
                    ['110 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 20 × (4.5 + 5.5) = 10 × 10 = 100 cm².\nAnswer: 100 cm²",
            ],
            [
                'name' => '[Board S5] Q27. In ∆ABC, base BC = 15 cm and altitude AX = 8 cm. If side AC = 10 cm, find the altitude BY from B to AC.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['12 cm', true],
                    ['6 cm', false],
                    ['10 cm', false],
                    ['15 cm', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 15 × 8 = 60 cm².\nStep 2: (1/2) × 10 × BY = 60 ⇒ 5 × BY = 60 ⇒ BY = 12 cm.\nAnswer: 12 cm",
            ],
            [
                'name' => '[Board S5] Q28. A rectangular park 25 m × 15 m has a uniform 2.5 m path outside all around it. Find the area of the path.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['225 m²', true],
                    ['375 m²', false],
                    ['600 m²', false],
                    ['200 m²', false],
                ],
                'solution' => "Step 1: Outer dimensions = (25 + 5) × (15 + 5) = 30 × 20 = 600 m².\nStep 2: Park area = 25 × 15 = 375 m².\nStep 3: Path area = 600 − 375 = 225 m².\nAnswer: 225 m²",
            ],
            [
                'name' => '[Board S5] Q29. A rhombus has side 17 cm and one diagonal 16 cm. Find the other diagonal and the area of the rhombus.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Other diagonal = 30 cm; Area = 240 cm²', true],
                    ['Other diagonal = 15 cm; Area = 120 cm²', false],
                    ['Other diagonal = 30 cm; Area = 480 cm²', false],
                    ['Other diagonal = 24 cm; Area = 192 cm²', false],
                ],
                'solution' => "Step 1: Half of given diagonal = 8 cm. Half of other diagonal = √(17² − 8²) = 15 cm ⇒ d₂ = 30 cm.\nStep 2: Area = (1/2) × 16 × 30 = 240 cm².\nAnswer: Other diagonal = 30 cm; Area = 240 cm²",
            ],
            [
                'name' => '[Board S5] Q30. In ∆XYZ, M and N are midpoints of XY and XZ. If Area(∆XMN) = 9 cm², find Area(∆XYZ) and Area(trapezium MYZN).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Area(∆XYZ) = 36 cm²; Area(MYZN) = 27 cm²', true],
                    ['Area(∆XYZ) = 18 cm²; Area(MYZN) = 9 cm²', false],
                    ['Area(∆XYZ) = 27 cm²; Area(MYZN) = 18 cm²', false],
                    ['Area(∆XYZ) = 36 cm²; Area(MYZN) = 18 cm²', false],
                ],
                'solution' => "Step 1: Area(∆XMN) = (1/4)Area(∆XYZ) ⇒ Area(∆XYZ) = 4 × 9 = 36 cm².\nStep 2: Area(MYZN) = 36 − 9 = 27 cm².\nAnswer: Area(∆XYZ) = 36 cm²; Area(MYZN) = 27 cm²",
            ],
            [
                'name' => '[Board S5] Q31. A regular hexagon is divided into a trapezium, an equilateral triangle, and a rhombus (Fig. 7 p.170). If the total area of the hexagon is 90 cm², find the area of each of the three parts.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Trapezium = 45 cm², Triangle = 15 cm², Rhombus = 30 cm²', true],
                    ['Trapezium = 30 cm², Triangle = 30 cm², Rhombus = 30 cm²', false],
                    ['Trapezium = 45 cm², Triangle = 30 cm², Rhombus = 15 cm²', false],
                    ['Trapezium = 50 cm², Triangle = 10 cm², Rhombus = 30 cm²', false],
                ],
                'solution' => "Step 1: Ratio = 3 : 1 : 2 (sum = 6).\nStep 2: 90 ÷ 6 = 15 cm² per part ⇒ Trapezium = 45 cm², Triangle = 15 cm², Rhombus = 30 cm².\nAnswer: Trapezium = 45 cm², Triangle = 15 cm², Rhombus = 30 cm²",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Derive the area formula of a parallelogram (base × height) by dissecting ∆AXD from parallelogram ABCD and proving ∆BYC ≅ ∆AXD. Apply it to find the area and the second height of a parallelogram with sides 12 cm and 8 cm and height 6 cm corresponding to the 12 cm base.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['∆BYC ≅ ∆AXD by RHS giving rectangle ABYX of area base × height; Area = 72 cm²; Height on 8 cm side = 9 cm', true],
                    ['∆BYC ≅ ∆AXD by SSS; Area = 36 cm²; Height = 4.5 cm', false],
                    ['Area = 96 cm²; Height = 12 cm', false],
                    ['Area = 72 cm²; Height on 8 cm side = 6 cm', false],
                ],
                'solution' => "Step 1: Dissecting ∆AXD and placing it as ∆BYC (RHS congruence: BY = AX, ∠BYC = ∠AXD = 90°, BC = AD) forms rectangle ABYX of area base × height.\nStep 2: Area = 12 × 6 = 72 cm².\nStep 3: Height on 8 cm side = 72 ÷ 8 = 9 cm.\nAnswer: ∆BYC ≅ ∆AXD by RHS giving rectangle ABYX of area base × height; Area = 72 cm²; Height on 8 cm side = 9 cm",
            ],
            [
                'name' => '[Board S5] Q33. Derive the area of a trapezium = (1/2)h(a + b) using Approach 1 (splitting ABCD into rectangle/parallelogram ABED and ∆BEC, where ABED = ABEF − ∆AFD). Apply it to a trapezium with parallel sides 18 cm, 26 cm and height 10 cm.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Area(ABCD) = Area(ABEF) − Area(∆AFD) + Area(∆BEC) = a·h + (1/2)(b − a)h = (1/2)h(a + b); For 18, 26, 10: Area = 220 cm²', true],
                    ['Area = 440 cm²', false],
                    ['Area = 180 cm²', false],
                    ['Area = 260 cm²', false],
                ],
                'solution' => "Step 1: In Approach 1 (p.167), subtracting ∆AFD from rectangle ABEF and adding ∆BEC leaves base difference (EC − FD) = b − a, giving Area = ah + (1/2)(b − a)h = (1/2)h(a + b).\nStep 2: (1/2) × 10 × (18 + 26) = 5 × 44 = 220 cm².\nAnswer: Area(ABCD) = Area(ABEF) − Area(∆AFD) + Area(∆BEC) = a·h + (1/2)(b − a)h = (1/2)h(a + b); For 18, 26, 10: Area = 220 cm²",
            ],
            [
                'name' => '[Board S5] Q34. In trapezium ZYXW (ZY ∥ WX), A is the midpoint of XY, and ZA extended meets WX extended at B. Prove that Area(ZYXW) = Area(∆ZWB). If ZY = 8 cm, WX = 14 cm, and height h = 6 cm, verify both areas numerically.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['∆ZYA ≅ ∆BXA (ASA) so ZY = XB = 8 cm and WB = 14 + 8 = 22 cm; Area(ZYXW) = (1/2)(6)(8+14) = 66 cm² = Area(∆ZWB) = (1/2)(22)(6)', true],
                    ['∆ZYA ≅ ∆BXA (SSS); Area = 132 cm²', false],
                    ['WB = 6 cm; Area = 18 cm²', false],
                    ['Area(ZYXW) = 66 cm² while Area(∆ZWB) = 42 cm²', false],
                ],
                'solution' => "Step 1: Since ZY ∥ WB and A is the midpoint of XY, ∆ZYA ≅ ∆BXA by ASA, giving BX = ZY = 8 cm and Area(∆ZYA) = Area(∆BXA).\nStep 2: Hence Area(ZYXW) = Area(∆ZWB).\nStep 3: Numerically, Area(ZYXW) = (1/2)×6×(8 + 14) = 66 cm², and Area(∆ZWB) = (1/2)×(14 + 8)×6 = 66 cm².\nAnswer: ∆ZYA ≅ ∆BXA (ASA) so ZY = XB = 8 cm and WB = 14 + 8 = 22 cm; Area(ZYXW) = (1/2)(6)(8+14) = 66 cm² = Area(∆ZWB) = (1/2)(22)(6)",
            ],
            [
                'name' => '[Board S5] Q35. A plot with sides 14 m and 12 m has a crosspath of width 2 m running parallel to both sides. Find the area of the crosspath and the remaining area of the plot. Also explain what happens to the crosspath area if the two strips are shifted toward the edges without changing their widths.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Crosspath = 48 m²; Remaining area = 120 m²; Shifting the strips toward the edges does not change the crosspath area (overlap remains 2×2 = 4 m²)', true],
                    ['Crosspath = 52 m²; Remaining area = 116 m²; Shifting changes the area', false],
                    ['Crosspath = 44 m²; Remaining area = 124 m²; Shifting doubles the area', false],
                    ['Crosspath = 48 m²; Remaining area = 120 m²; Shifting reduces overlap to 0', false],
                ],
                'solution' => "Step 1: Crosspath = 14×2 + 12×2 − 2×2 = 28 + 24 − 4 = 48 m².\nStep 2: Plot area = 14 × 12 = 168 m² ⇒ Remaining = 168 − 48 = 120 m².\nStep 3: Shifting either strip parallel to itself keeps the 14×2, 12×2, and 2×2 overlap unchanged, so the area stays 48 m².\nAnswer: Crosspath = 48 m²; Remaining area = 120 m²; Shifting the strips toward the edges does not change the crosspath area (overlap remains 2×2 = 4 m²)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Rectangle with Inscribed Blue Triangles:\nIn a rectangle of length 16 cm and width 10 cm (as in Fig. 4 p.160), two blue triangles have their bases along the left and right vertical edges (10 cm each) and meet at an interior point P.\n(i) What fraction of the rectangle’s area is covered by the blue region?\n(ii) Calculate the exact area of the blue region and the unshaded white region.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1/2 of the rectangle; (ii) Blue = 80 cm², White = 80 cm²', true],
                    ['(i) 1/4 of the rectangle; (ii) Blue = 40 cm², White = 120 cm²', false],
                    ['(i) 1/3 of the rectangle; (ii) Blue = 53.3 cm², White = 106.7 cm²', false],
                    ['(i) 2/3 of the rectangle; (ii) Blue = 106.7 cm², White = 53.3 cm²', false],
                ],
                'solution' => "Step 1: Sum of heights of the two blue triangles = 16 cm, and each has base 10 cm.\nStep 2: Blue area = (1/2) × 10 × 16 = 80 cm², which is 1/2 of 160 cm².\nStep 3: White area = 160 − 80 = 80 cm².\nAnswer: (i) 1/2 of the rectangle; (ii) Blue = 80 cm², White = 80 cm²",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Śulba-Sūtra Rhombus Dissection:\nA rhombus ABCD has diagonals AC = 18 cm and BD = 12 cm. Using the Śulba-Sūtra dissection, it is transformed into a rectangle WXYZ of equal area.\n(i) What are the side lengths of rectangle WXYZ?\n(ii) What is the area of rectangle WXYZ (and rhombus ABCD)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 18 cm and 6 cm (AC and BD/2); (ii) 108 cm²', true],
                    ['(i) 18 cm and 12 cm; (ii) 216 cm²', false],
                    ['(i) 9 cm and 6 cm; (ii) 54 cm²', false],
                    ['(i) 18 cm and 9 cm; (ii) 162 cm²', false],
                ],
                'solution' => "Step 1: Sides of rectangle WXYZ are XW = AC = 18 cm and WZ = BD/2 = 6 cm.\nStep 2: Area = 18 × 6 = 108 cm².\nAnswer: (i) 18 cm and 6 cm (AC and BD/2); (ii) 108 cm²",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Converting Land & Classroom Units:\nA farmer’s field has area 5 acres, and a classroom table measures 30 in × 20 in.\n(i) Find the area of the tabletop in in² and in cm² (1 in² = 6.4516 cm²).\n(ii) Find the area of the 5-acre field in ft² (1 acre = 43,560 ft²).",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 600 in² and 3,870.96 cm²; (ii) 2,17,800 ft²', true],
                    ['(i) 600 in² and 1,524 cm²; (ii) 2,17,800 ft²', false],
                    ['(i) 100 in² and 645.16 cm²; (ii) 43,560 ft²', false],
                    ['(i) 600 in² and 3,870.96 cm²; (ii) 1,08,900 ft²', false],
                ],
                'solution' => "Step 1: Tabletop = 30 × 20 = 600 in² = 600 × 6.4516 = 3,870.96 cm².\nStep 2: Field = 5 × 43,560 = 2,17,800 ft².\nAnswer: (i) 600 in² and 3,870.96 cm²; (ii) 2,17,800 ft²",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Area, Board Set-5',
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
