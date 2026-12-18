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

class Class8MathsPart2Chapter7AreaBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. How many different ways can a square be divided into 4 parts of equal area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Infinitely many ways', true],
                    ['Only 1 way', false],
                    ['Only 2 ways', false],
                    ['Only 4 ways', false],
                ],
                'solution' => "Step 1: By compressing one edge and expanding another by the same magnitude, a square can be divided into 4 equal-area parts in infinitely many ways.\nAnswer: Infinitely many ways",
            ],
            [
                'name' => '[Board S1] Q2. Which rectangle requires more rangoli powder when coloured evenly: 7 cm × 4 cm or 8 cm × 3 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 cm × 4 cm (area 28 cm²)', true],
                    ['8 cm × 3 cm (area 24 cm²)', false],
                    ['Both require the exact same amount', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: 7 × 4 = 28 cm² > 8 × 3 = 24 cm².\nAnswer: 7 cm × 4 cm (area 28 cm²)",
            ],
            [
                'name' => '[Board S1] Q3. A rectangle has length 7 cm and width 4 cm. What is the area of each triangle formed by drawing one of its diagonals?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14 cm²', true],
                    ['28 cm²', false],
                    ['11 cm²', false],
                    ['7 cm²', false],
                ],
                'solution' => "Step 1: Diagonal divides a rectangle into two congruent triangles, each with area (1/2) × 7 × 4 = 14 cm².\nAnswer: 14 cm²",
            ],
            [
                'name' => '[Board S1] Q4. Which statement about perimeter and area of two regions is TRUE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A region with a larger perimeter can have a smaller area', true],
                    ['Equal perimeters always imply equal areas', false],
                    ['A larger perimeter always implies a larger area', false],
                    ['Perimeter and area are always equal numerically', false],
                ],
                'solution' => "Step 1: Perimeter is not a measure of area; for instance, a 1 × 10 rectangle (P = 22, A = 10) has larger perimeter but smaller area than a 5 × 5 square (P = 20, A = 25).\nAnswer: A region with a larger perimeter can have a smaller area",
            ],
            [
                'name' => '[Board S1] Q5. What is the area of a triangle with base 5 units and height 4 units?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 sq. units', true],
                    ['20 sq. units', false],
                    ['9 sq. units', false],
                    ['18 sq. units', false],
                ],
                'solution' => "Step 1: Area = (1/2) × base × height = (1/2) × 5 × 4 = 10 sq. units.\nAnswer: 10 sq. units",
            ],
            [
                'name' => '[Board S1] Q6. In a triangle, the line joining a vertex to the midpoint of its opposite side divides the triangle into two triangles of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equal areas', true],
                    ['Unequal areas', false],
                    ['Right angles always', false],
                    ['Area ratio 1 : 2', false],
                ],
                'solution' => "Step 1: The two smaller triangles share the same altitude and have equal bases, so their areas are equal.\nAnswer: Equal areas",
            ],
            [
                'name' => '[Board S1] Q7. Line l is parallel to BC. Among all triangles with base BC and third vertex A on line l, which triangle has the minimum perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The isosceles triangle with A on the perpendicular bisector of BC', true],
                    ['A right-angled triangle at B', false],
                    ['An obtuse triangle far to the right', false],
                    ['All triangles have the exact same perimeter', false],
                ],
                'solution' => "Step 1: Reflecting C across l to C′ shows that AB + AC = AB + AC′ is minimised when A lies on straight line BC′, which puts A on the perpendicular bisector of BC.\nAnswer: The isosceles triangle with A on the perpendicular bisector of BC",
            ],
            [
                'name' => '[Board S1] Q8. A quadrilateral ABCD has diagonal AC = 22 cm, and perpendiculars BM = 3 cm and DN = 3 cm from B and D to AC. What is the area of ABCD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['66 cm²', true],
                    ['33 cm²', false],
                    ['132 cm²', false],
                    ['28 cm²', false],
                ],
                'solution' => "Step 1: Area(ABCD) = (1/2)×22×3 + (1/2)×22×3 = 33 + 33 = 66 cm².\nAnswer: 66 cm²",
            ],
            [
                'name' => '[Board S1] Q9. The process of cutting a figure into pieces and rearranging them to get a different figure of equal area is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Dissection', true],
                    ['Projection', false],
                    ['Bisection', false],
                    ['Reflection', false],
                ],
                'solution' => "Step 1: Cutting a figure into pieces and rearranging them into another figure of equal area is called dissection.\nAnswer: Dissection",
            ],
            [
                'name' => '[Board S1] Q10. What is the area of a parallelogram with base 7 cm and corresponding height 4 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['28 cm²', true],
                    ['14 cm²', false],
                    ['22 cm²', false],
                    ['11 cm²', false],
                ],
                'solution' => "Step 1: Area of parallelogram = base × height = 7 × 4 = 28 cm².\nAnswer: 28 cm²",
            ],
            [
                'name' => '[Board S1] Q11. Consider a rectangle and a parallelogram with the same side lengths 5 cm and 4 cm. Which has the greater area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The rectangle (unless the parallelogram is also a rectangle)', true],
                    ['The parallelogram always', false],
                    ['Both always have the exact same area', false],
                    ['Cannot be compared', false],
                ],
                'solution' => "Step 1: On the same base 5 cm, the rectangle’s height is 4 cm whereas a tilted parallelogram’s perpendicular height is strictly less than 4 cm, so the rectangle has greater area.\nAnswer: The rectangle (unless the parallelogram is also a rectangle)",
            ],
            [
                'name' => '[Board S1] Q12. What is the area of a rhombus whose diagonals are 20 cm and 15 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['150 cm²', true],
                    ['300 cm²', false],
                    ['35 cm²', false],
                    ['75 cm²', false],
                ],
                'solution' => "Step 1: Area of rhombus = (1/2) × d₁ × d₂ = (1/2) × 20 × 15 = 150 cm².\nAnswer: 150 cm²",
            ],
            [
                'name' => '[Board S1] Q13. What is the formula for the area of a trapezium with parallel sides a, b and height h?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(1/2) × h × (a + b)', true],
                    ['h × (a + b)', false],
                    ['(1/2) × h × (a × b)', false],
                    ['(1/2) × (a − b) × h', false],
                ],
                'solution' => "Step 1: Area of trapezium = (1/2) × height × sum of parallel sides = (1/2)h(a + b).\nAnswer: (1/2) × h × (a + b)",
            ],
            [
                'name' => '[Board S1] Q14. Find the area of a trapezium with parallel sides 24 m and 36 m and height 14 m.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['420 m²', true],
                    ['840 m²', false],
                    ['336 m²', false],
                    ['504 m²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 14 × (24 + 36) = 7 × 60 = 420 m².\nAnswer: 420 m²",
            ],
            [
                'name' => '[Board S1] Q15. What is the area of a standard A4 sheet of dimensions 21 cm × 29.7 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['623.7 cm²', true],
                    ['50.7 cm²', false],
                    ['101.4 cm²', false],
                    ['600 cm²', false],
                ],
                'solution' => "Step 1: Area = 21 × 29.7 = 623.7 cm².\nAnswer: 623.7 cm²",
            ],
            [
                'name' => '[Board S1] Q16. Since 1 in = 2.54 cm, how many cm² is 1 in²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6.4516 cm²', true],
                    ['2.54 cm²', false],
                    ['5.08 cm²', false],
                    ['12.9032 cm²', false],
                ],
                'solution' => "Step 1: 1 in² = (2.54)² cm² = 6.4516 cm².\nAnswer: 6.4516 cm²",
            ],
            [
                'name' => '[Board S1] Q17. How many square inches (in²) are in 1 square foot (1 ft²), given 1 ft = 12 in?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['144 in²', true],
                    ['12 in²', false],
                    ['24 in²', false],
                    ['48 in²', false],
                ],
                'solution' => "Step 1: 1 ft² = 12 in × 12 in = 144 in².\nAnswer: 144 in²",
            ],
            [
                'name' => '[Board S1] Q18. How many square metres (m²) are in 1 km²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,00,000 m² (10⁶ m²)', true],
                    ['1,000 m²', false],
                    ['10,000 m²', false],
                    ['1,00,000 m²', false],
                ],
                'solution' => "Step 1: 1 km = 1000 m ⇒ 1 km² = 1000 m × 1000 m = 10,00,000 m².\nAnswer: 10,00,000 m² (10⁶ m²)",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): The 4 triangles formed by drawing the two diagonals of a rectangle have equal areas.\nReason (R): The diagonals of a rectangle bisect each other, so adjacent triangles share an altitude and have equal bases.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why adjacent triangles (1 & 2, 2 & 3, 3 & 4) all have equal area.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): If two regions have the same perimeter, they must have the same area.\nReason (R): Perimeter measures boundary length, whereas area measures the number of unit squares enclosed inside.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false (e.g., 4×4 square has P=16, A=16; 6×2 rectangle has P=16, A=12). R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Find the areas of the following triangles: (i) base = 4 cm, height = 3 cm; (ii) base = 5 cm, height = 3.2 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 6 cm²; (ii) 8 cm²', true],
                    ['(i) 12 cm²; (ii) 16 cm²', false],
                    ['(i) 7 cm²; (ii) 8.2 cm²', false],
                    ['(i) 6 cm²; (ii) 6.4 cm²', false],
                ],
                'solution' => "Step 1: (i) (1/2) × 4 × 3 = 6 cm².\nStep 2: (ii) (1/2) × 5 × 3.2 = 8 cm².\nAnswer: (i) 6 cm²; (ii) 8 cm²",
            ],
            [
                'name' => '[Board S1] Q22. In ∆ABC, base BC = 5 units with altitude AX = 3 units, and side AC = 4 units with altitude BY. Find BY.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3.75 units (15/4 units)', true],
                    ['7.5 units', false],
                    ['3 units', false],
                    ['4.5 units', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 5 × 3 = 15/2.\nStep 2: (1/2) × 4 × BY = 15/2 ⇒ 2 × BY = 7.5 ⇒ BY = 3.75 units.\nAnswer: 3.75 units (15/4 units)",
            ],
            [
                'name' => '[Board S1] Q23. ∆SUB is an isosceles triangle with SE perpendicular to UB. If the area of ∆SEB is 24 sq. units, find the area of ∆SUB.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['48 sq. units', true],
                    ['24 sq. units', false],
                    ['36 sq. units', false],
                    ['12 sq. units', false],
                ],
                'solution' => "Step 1: In isosceles ∆SUB, altitude SE bisects base UB at E, so ∆SUE and ∆SEB have equal areas: 24 + 24 = 48 sq. units.\nAnswer: 48 sq. units",
            ],
            [
                'name' => '[Board S1] Q24. Find the areas of parallelograms with: (i) base = 4.8 cm, height = 5 cm; (ii) base = 4.4 cm, height = 2 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 24 cm²; (ii) 8.8 cm²', true],
                    ['(i) 12 cm²; (ii) 4.4 cm²', false],
                    ['(i) 20 cm²; (ii) 8.8 cm²', false],
                    ['(i) 24 cm²; (ii) 6.4 cm²', false],
                ],
                'solution' => "Step 1: (i) 4.8 × 5 = 24 cm².\nStep 2: (ii) 4.4 × 2 = 8.8 cm².\nAnswer: (i) 24 cm²; (ii) 8.8 cm²",
            ],
            [
                'name' => '[Board S1] Q25. Express 5 in and 7.4 in in centimetres (1 in = 2.54 cm).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['12.7 cm and 18.796 cm', true],
                    ['12.5 cm and 18.5 cm', false],
                    ['10.16 cm and 15.24 cm', false],
                    ['12.7 cm and 17.796 cm', false],
                ],
                'solution' => "Step 1: 5 × 2.54 = 12.7 cm.\nStep 2: 7.4 × 2.54 = 18.796 cm.\nAnswer: 12.7 cm and 18.796 cm",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. In ∆ABC, base BC = 6 units with altitude AX = 4 units, and side AC = 8 units with altitude BY. Find the length of altitude BY.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3 units', true],
                    ['4 units', false],
                    ['6 units', false],
                    ['2.5 units', false],
                ],
                'solution' => "Step 1: Area(∆ABC) = (1/2) × 6 × 4 = 12 sq. units.\nStep 2: (1/2) × 8 × BY = 12 ⇒ 4 × BY = 12 ⇒ BY = 3 units.\nAnswer: 3 units",
            ],
            [
                'name' => '[Board S1] Q27. Find the area of the shaded region EFDC inside rectangle ABCD (18 cm × 10 cm), where E is on AB (AE = 10 cm, EB = 8 cm) and F is on AD (AF = 6 cm, FD = 4 cm), and the unshaded parts are ∆AEF and ∆EBC.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['110 cm² (180 − 30 − 40)', true],
                    ['70 cm²', false],
                    ['90 cm²', false],
                    ['120 cm²', false],
                ],
                'solution' => "Step 1: Area(ABCD) = 18 × 10 = 180 cm².\nStep 2: Unshaded right triangles: Area(∆AEF) = (1/2)×10×6 = 30 cm²; Area(∆EBC) = (1/2)×8×10 = 40 cm².\nStep 3: Shaded area = 180 − (30 + 40) = 110 cm².\nAnswer: 110 cm² (180 − 30 − 40)",
            ],
            [
                'name' => '[Board S1] Q28. In parallelogram PQRS, base SR = 12 cm with corresponding height QM = 6 cm, and side PS = 7.6 cm with corresponding height QN. Find QN.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['180/19 ≈ 9.47 cm', true],
                    ['7.6 cm', false],
                    ['12 cm', false],
                    ['8.5 cm', false],
                ],
                'solution' => "Step 1: Area(PQRS) = 12 × 6 = 72 cm².\nStep 2: 7.6 × QN = 72 ⇒ QN = 72 / 7.6 = 180/19 ≈ 9.47 cm.\nAnswer: 180/19 ≈ 9.47 cm",
            ],
            [
                'name' => '[Board S1] Q29. M and N are the midpoints of sides XY and XZ of ∆XYZ. What fraction of the area of ∆XYZ is the area of ∆XMN?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1/4', true],
                    ['1/2', false],
                    ['1/3', false],
                    ['3/4', false],
                ],
                'solution' => "Step 1: Join NY. In ∆XNY, M is the midpoint of XY, so Area(∆XMN) = (1/2) Area(∆XNY).\nStep 2: In ∆XYZ, N is the midpoint of XZ, so Area(∆XNY) = (1/2) Area(∆XYZ).\nStep 3: Therefore, Area(∆XMN) = (1/4) Area(∆XYZ).\nAnswer: 1/4",
            ],
            [
                'name' => '[Board S1] Q30. Find the areas of these trapeziums: (i) parallel sides 12 ft and 18 ft, height 8 ft; (ii) parallel sides 14 in and 6 in, height 10 in.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 120 ft²; (ii) 100 in²', true],
                    ['(i) 240 ft²; (ii) 200 in²', false],
                    ['(i) 144 ft²; (ii) 84 in²', false],
                    ['(i) 96 ft²; (ii) 100 in²', false],
                ],
                'solution' => "Step 1: (i) (1/2) × 8 × (12 + 18) = 4 × 30 = 120 ft².\nStep 2: (ii) (1/2) × 10 × (14 + 6) = 5 × 20 = 100 in².\nAnswer: (i) 120 ft²; (ii) 100 in²",
            ],
            [
                'name' => '[Board S1] Q31. Convert 161.29 cm² into in² (given 1 in² = 6.4516 cm²), and convert 5.08 cm and 11.43 cm into inches.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['161.29 cm² = 25 in²; 5.08 cm = 2 in; 11.43 cm = 4.5 in', true],
                    ['161.29 cm² = 20 in²; 5.08 cm = 2 in; 11.43 cm = 4 in', false],
                    ['161.29 cm² = 25 in²; 5.08 cm = 2.5 in; 11.43 cm = 5 in', false],
                    ['161.29 cm² = 16 in²; 5.08 cm = 2 in; 11.43 cm = 4.5 in', false],
                ],
                'solution' => "Step 1: 161.29 ÷ 6.4516 = 25 in².\nStep 2: 5.08 ÷ 2.54 = 2 in; 11.43 ÷ 2.54 = 4.5 in.\nAnswer: 161.29 cm² = 25 in²; 5.08 cm = 2 in; 11.43 cm = 4.5 in",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Derive the area formula for a parallelogram (base × height) by dissecting ∆AXD from one end and proving ∆BYC ≅ ∆AXD to form rectangle ABYX.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['AX ⊥ CD; extend DC to Y with BY ⊥ DY; BY = AX, ∠BYC = ∠AXD = 90°, BC = AD ⇒ ∆BYC ≅ ∆AXD (RHS); Area(ABCD) = Area(ABYX) = AX × XY = base × height', true],
                    ['Cut along the diagonal AC and use SAS congruence to get Area = (1/2) × base × height', false],
                    ['Use SSS congruence to prove ∆BYC ≅ ∆AXD and get Area = 2 × base × height', false],
                    ['Area(ABCD) equals the perimeter of rectangle ABYX', false],
                ],
                'solution' => "Step 1: Drop perpendicular AX ⊥ DC and extend DC to Y so BY ⊥ DY, forming rectangle ABYX.\nStep 2: In right triangles ∆BYC and ∆AXD: BY = AX, ∠BYC = ∠AXD = 90°, and BC = AD (opposite sides of parallelogram), so ∆BYC ≅ ∆AXD by RHS.\nStep 3: Since DX = CY, XY = DC = base, giving Area(ABCD) = Area(ABYX) = base × height.\nAnswer: AX ⊥ CD; extend DC to Y with BY ⊥ DY; BY = AX, ∠BYC = ∠AXD = 90°, BC = AD ⇒ ∆BYC ≅ ∆AXD (RHS); Area(ABCD) = Area(ABYX) = AX × XY = base × height",
            ],
            [
                'name' => '[Board S1] Q33. Derive the area formula of a rhombus = (1/2) × AC × BD using the Śulba-Sūtra dissection of ∆ABD and ∆CBD into rectangle WXYZ, and also verify it by adding Area(∆ADB) + Area(∆CDB).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Diagonals are perpendicular bisectors; dissecting ∆ABD and ∆CBD forms rectangle WXYZ of sides AC and BD/2 ⇒ Area = AC × (BD/2) = (1/2)AC·BD; Also (1/2)AO·BD + (1/2)CO·BD = (1/2)AC·BD', true],
                    ['Rectangle WXYZ has sides AC and BD, giving Area = AC × BD', false],
                    ['Rectangle WXYZ has sides AC/2 and BD/2, giving Area = (1/4)AC × BD', false],
                    ['Area(∆ADB) + Area(∆CDB) = AC + BD', false],
                ],
                'solution' => "Step 1: Dissecting isosceles triangles ∆ABD and ∆CBD along AO and CO forms two rectangles that join into rectangle WXYZ with XW = AC and WZ = BD/2.\nStep 2: Area(WXYZ) = AC × (BD/2) = (1/2) × AC × BD.\nStep 3: Directly, Area(∆ADB) + Area(∆CDB) = (1/2)AO·BD + (1/2)CO·BD = (1/2)(AO + CO)·BD = (1/2)AC·BD.\nAnswer: Diagonals are perpendicular bisectors; dissecting ∆ABD and ∆CBD forms rectangle WXYZ of sides AC and BD/2 ⇒ Area = AC × (BD/2) = (1/2)AC·BD; Also (1/2)AO·BD + (1/2)CO·BD = (1/2)AC·BD",
            ],
            [
                'name' => '[Board S1] Q34. Derive the area of a trapezium = (1/2)h(a + b) by joining two congruent copies of trapezium ABCD (AB ∥ CD) along BC (rotating the second copy 180°) and proving the combined shape is a parallelogram.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Since AB ∥ CD, co-interior angles x + y = 180°, so ABD′ and A′CD are straight lines; u + v = 180° gives AD ∥ D′A′, forming a parallelogram of base (a + b) and height h; Trapezium area = (1/2)h(a + b)', true],
                    ['Joining two trapeziums forms a 6-sided figure of area h(a + b)', false],
                    ['Joining two trapeziums forms a triangle of base (a + b) and height h', false],
                    ['Area of the parallelogram is (1/2)h(a + b), so trapezium area is (1/4)h(a + b)', false],
                ],
                'solution' => "Step 1: Rotating the second copy 180° and joining along BC pairs co-interior angles x + y = 180°, making ABD′ and A′CD straight lines.\nStep 2: Opposite angles u + v = 180° ensure AD ∥ D′A′, so AD′A′D is a parallelogram with base (a + b) and height h.\nStep 3: Area(trapezium) = (1/2) × Area(parallelogram) = (1/2)h(a + b).\nAnswer: Since AB ∥ CD, co-interior angles x + y = 180°, so ABD′ and A′CD are straight lines; u + v = 180° gives AD ∥ D′A′, forming a parallelogram of base (a + b) and height h; Trapezium area = (1/2)h(a + b)",
            ],
            [
                'name' => '[Board S1] Q35. Find the area of the spiral tube of uniform width 1 unit whose outer segments have lengths 20, 20, 20, 15, 15, 10, 10, 5, 5 (as in Chapter 7 Fig. 4). Also state what length of a straight tube of width 1 unit has the same area as a 5 × 5 L-shaped bent tube of width 1 unit.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Spiral tube area = 111 sq. units; Straight tube equivalent to 5 × 5 L-bend has length 9 units', true],
                    ['Spiral tube area = 120 sq. units; Straight tube length = 10 units', false],
                    ['Spiral tube area = 100 sq. units; Straight tube length = 8 units', false],
                    ['Spiral tube area = 115 sq. units; Straight tube length = 9 units', false],
                ],
                'solution' => "Step 1: For the 5 × 5 L-shaped bent tube of width 1: Area = 5×1 + 4×1 = 9 sq. units ⇒ straight tube length = 9 units.\nStep 2: Breaking the spiral tube into non-overlapping 1-unit-wide strips: 20 + 19 + 19 + 14 + 14 + 9 + 9 + 4 + 3 = 111 sq. units (or summing outer lengths minus 1 at each of the 9 corners: (20+20+20+15+15+10+10+5+5) − 9 = 120 − 9 = 111 sq. units).\nAnswer: Spiral tube area = 111 sq. units; Straight tube equivalent to 5 × 5 L-bend has length 9 units",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Three Identical Squares (ABCD, BCEF, BFGH):\nThree identical squares are arranged in an L-shape: ABCD and BCEF side-by-side at the bottom, and BFGH directly above BCEF. Line DH cuts across AB at its midpoint, forming a blue right triangle on the left and a red right triangle ∆DCH.\n(i) If the area of the red region is 49 sq. units, what is the area of the blue region?\n(ii) In another version, if the total area enclosed by the blue and red regions is 180 sq. units, what is the area of each square?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Blue area = 12.25 sq. units (49/4); (ii) 144 sq. units per square', true],
                    ['(i) Blue area = 49 sq. units; (ii) 90 sq. units per square', false],
                    ['(i) Blue area = 24.5 sq. units; (ii) 60 sq. units per square', false],
                    ['(i) Blue area = 16.33 sq. units; (ii) 120 sq. units per square', false],
                ],
                'solution' => "Step 1: Let each square have side s (area s²). Since B is the midpoint of CH, the line DH crosses AB at its midpoint M, so MB = s/2 and AM = s/2.\nStep 2: Wait: in Fig. 6, A is top-left of ABCD, D is bottom-left, C is bottom-right of ABCD, B is top-right of ABCD, and H is top-left of BFGH (above B). So line DH goes from D(0,0) to H(s, 2s), passing through M(s/2, s) on AB! Thus blue triangle ∆DAM has base AM = s/2 and height AD = s ⇒ Blue area = (1/2)(s/2)(s) = s²/4.\nStep 3: Red region is ∆DCH = (1/2)(s)(2s) = s²! So if Red = 49, then s² = 49 and Blue = 49/4 = 12.25 sq. units.\nStep 4: Total Blue + Red = s²/4 + s² = (5/4)s² = 180 ⇒ s² = 180 × 4/5 = 144 sq. units.",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Rectangular Park Path:\nA rectangular park EFGH of dimensions 20 m × 12 m is surrounded by a uniform path of width 2 m, forming outer rectangle ABCD.\n(i) Find the dimensions and area of the outer rectangle ABCD.\n(ii) Find the area of the path. Does the area of the path change if EFGH is shifted inside ABCD without touching the boundary?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 24 m × 16 m, Area = 384 m²; (ii) Path area = 144 m²; No, it does not change', true],
                    ['(i) 22 m × 14 m, Area = 308 m²; (ii) Path area = 68 m²; Yes, it changes', false],
                    ['(i) 24 m × 16 m, Area = 384 m²; (ii) Path area = 144 m²; Yes, it changes', false],
                    ['(i) 24 m × 14 m, Area = 336 m²; (ii) Path area = 96 m²; No', false],
                ],
                'solution' => "Step 1: Outer dimensions = (20 + 2×2) × (12 + 2×2) = 24 m × 16 m = 384 m².\nStep 2: Park area = 20 × 12 = 240 m² ⇒ Path area = 384 − 240 = 144 m².\nStep 3: Shifting EFGH inside ABCD leaves both areas unchanged, so Area(ABCD) − Area(EFGH) stays 144 m².\nAnswer: (i) 24 m × 16 m, Area = 384 m²; (ii) Path area = 144 m²; No, it does not change",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Trapezium ZYXW & Regular Hexagon Dissection:\n(i) In trapezium ZYXW (ZY ∥ WX), A is the midpoint of XY. Line ZA extended meets WX extended at B. Why is Area(ZYXW) = Area(∆ZWB)?\n(ii) A regular hexagon is divided into a trapezium, an equilateral triangle, and a rhombus (as in Chapter 7 Fig. 7). What is the ratio of their areas (Trapezium : Triangle : Rhombus)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ∆ZYA ≅ ∆BXA (ASA), so replacing ∆ZYA with ∆BXA gives Area(ZYXW) = Area(∆ZWB); (ii) 3 : 1 : 2', true],
                    ['(i) ∆ZYA ≅ ∆BXA (SSS); (ii) 2 : 1 : 3', false],
                    ['(i) ∆ZYA ≅ ∆BXA (ASA); (ii) 1 : 2 : 3', false],
                    ['(i) ∆ZYA and ∆BXA have equal perimeters only; (ii) 4 : 1 : 2', false],
                ],
                'solution' => "Step 1: Since ZY ∥ WB and A is the midpoint of XY, ∠ZYA = ∠BXA, YA = XA, and ∠ZAY = ∠BAX (vertically opposite), so ∆ZYA ≅ ∆BXA by ASA. Thus Area(ZYXW) = Area(ZAXW) + Area(∆ZYA) = Area(ZAXW) + Area(∆BXA) = Area(∆ZWB).\nStep 2: A regular hexagon consists of 6 congruent equilateral triangles: the trapezium has 3 triangles, the equilateral triangle has 1, and the rhombus has 2 ⇒ Ratio = 3 : 1 : 2.\nAnswer: (i) ∆ZYA ≅ ∆BXA (ASA), so replacing ∆ZYA with ∆BXA gives Area(ZYXW) = Area(∆ZWB); (ii) 3 : 1 : 2",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Area, Board Set-1',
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
