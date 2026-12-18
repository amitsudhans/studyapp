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

class Class8MathsPart2Chapter7AreaBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. A rectangle has length 9 cm and width 6 cm. How many 1 cm × 1 cm unit squares fit inside it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['54', true],
                    ['30', false],
                    ['15', false],
                    ['27', false],
                ],
                'solution' => "Step 1: 9 × 6 = 54 unit squares.\nAnswer: 54",
            ],
            [
                'name' => '[Board S4] Q2. Two shapes have the exact same area of 25 cm². Must they have the same perimeter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, e.g. a 5 × 5 square (P = 20 cm) and a 1 × 25 rectangle (P = 52 cm)', true],
                    ['Yes, equal areas always have equal perimeters', false],
                    ['Yes, if both are rectangles', false],
                    ['Only triangles can have different perimeters', false],
                ],
                'solution' => "Step 1: A 5 × 5 square has area 25 and perimeter 20, while a 1 × 25 rectangle has area 25 and perimeter 52.\nAnswer: No, e.g. a 5 × 5 square (P = 20 cm) and a 1 × 25 rectangle (P = 52 cm)",
            ],
            [
                'name' => '[Board S4] Q3. Find the area of ∆ABC with base BC = 10 cm and height AX = 6 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 cm²', true],
                    ['60 cm²', false],
                    ['16 cm²', false],
                    ['20 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 10 × 6 = 30 cm².\nAnswer: 30 cm²",
            ],
            [
                'name' => '[Board S4] Q4. If the diagonals of a rectangle of area 64 cm² intersect at O, what is the area of each of the 4 triangles formed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16 cm²', true],
                    ['32 cm²', false],
                    ['8 cm²', false],
                    ['24 cm²', false],
                ],
                'solution' => "Step 1: All 4 triangles have equal area: 64 ÷ 4 = 16 cm².\nAnswer: 16 cm²",
            ],
            [
                'name' => '[Board S4] Q5. In ∆XYZ, M and N are midpoints of XY and XZ. If Area(∆XYZ) = 40 cm², what is Area(∆XMN)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 cm²', true],
                    ['20 cm²', false],
                    ['30 cm²', false],
                    ['5 cm²', false],
                ],
                'solution' => "Step 1: Area(∆XMN) = (1/4) × 40 = 10 cm².\nAnswer: 10 cm²",
            ],
            [
                'name' => '[Board S4] Q6. What is the area of a parallelogram with base 11 cm and height 7 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['77 cm²', true],
                    ['38.5 cm²', false],
                    ['36 cm²', false],
                    ['18 cm²', false],
                ],
                'solution' => "Step 1: Area = 11 × 7 = 77 cm².\nAnswer: 77 cm²",
            ],
            [
                'name' => '[Board S4] Q7. A parallelogram has area 48 cm² and height 6 cm. What is the length of its corresponding base?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 cm', true],
                    ['4 cm', false],
                    ['16 cm', false],
                    ['6 cm', false],
                ],
                'solution' => "Step 1: Base = 48 ÷ 6 = 8 cm.\nAnswer: 8 cm",
            ],
            [
                'name' => '[Board S4] Q8. A rhombus has diagonals 10 cm and 14 cm. What is its area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70 cm²', true],
                    ['140 cm²', false],
                    ['24 cm²', false],
                    ['35 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 10 × 14 = 70 cm².\nAnswer: 70 cm²",
            ],
            [
                'name' => '[Board S4] Q9. A rhombus is dissected using the Śulba-Sūtra method into a rectangle WXYZ of equal area. If the diagonals of the rhombus are AC and BD, what are the sides of rectangle WXYZ?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['AC and BD/2', true],
                    ['AC and BD', false],
                    ['AC/2 and BD/2', false],
                    ['2AC and BD', false],
                ],
                'solution' => "Step 1: XW = AC and WZ = BD/2, so Area(WXYZ) = AC × (BD/2) = (1/2)AC·BD.\nAnswer: AC and BD/2",
            ],
            [
                'name' => '[Board S4] Q10. Find the area of a trapezium with parallel sides 16 cm and 24 cm and height 9 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['180 cm²', true],
                    ['360 cm²', false],
                    ['90 cm²', false],
                    ['144 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 9 × (16 + 24) = (1/2) × 9 × 40 = 180 cm².\nAnswer: 180 cm²",
            ],
            [
                'name' => '[Board S4] Q11. A trapezium has area 90 cm², height 6 cm, and one parallel side 12 cm. What is the length of the other parallel side?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18 cm', true],
                    ['15 cm', false],
                    ['24 cm', false],
                    ['12 cm', false],
                ],
                'solution' => "Step 1: (1/2) × 6 × (12 + b) = 90 ⇒ 3(12 + b) = 90 ⇒ 12 + b = 30 ⇒ b = 18 cm.\nAnswer: 18 cm",
            ],
            [
                'name' => '[Board S4] Q12. A regular hexagon has area 60 cm². If it is divided into a trapezium, an equilateral triangle, and a rhombus (ratio 3 : 1 : 2), what is the area of the trapezium?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 cm²', true],
                    ['10 cm²', false],
                    ['20 cm²', false],
                    ['40 cm²', false],
                ],
                'solution' => "Step 1: Sum of ratio parts = 3 + 1 + 2 = 6. Trapezium = (3/6) × 60 = 30 cm².\nAnswer: 30 cm²",
            ],
            [
                'name' => '[Board S4] Q13. In trapezium ZYXW (ZY ∥ WX), A is the midpoint of XY, and ZA extended meets WX extended at B. Which triangle is congruent to ∆ZYA?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∆BXA', true],
                    ['∆ZWB', false],
                    ['∆WXY', false],
                    ['∆ZWX', false],
                ],
                'solution' => "Step 1: By ASA (alternate interior angles, YA = XA, vertically opposite angles), ∆ZYA ≅ ∆BXA.\nAnswer: ∆BXA",
            ],
            [
                'name' => '[Board S4] Q14. Convert 10 inches into centimetres (1 in = 2.54 cm):',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25.4 cm', true],
                    ['2.54 cm', false],
                    ['254 cm', false],
                    ['12.54 cm', false],
                ],
                'solution' => "Step 1: 10 × 2.54 = 25.4 cm.\nAnswer: 25.4 cm",
            ],
            [
                'name' => '[Board S4] Q15. How many cm² are in 5 in² (1 in² = 6.4516 cm²)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32.258 cm²', true],
                    ['12.7 cm²', false],
                    ['64.516 cm²', false],
                    ['16.129 cm²', false],
                ],
                'solution' => "Step 1: 5 × 6.4516 = 32.258 cm².\nAnswer: 32.258 cm²",
            ],
            [
                'name' => '[Board S4] Q16. A square classroom has area 100 m². How many cm² is this (1 m² = 10,000 cm²)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10,00,000 cm²', true],
                    ['10,000 cm²', false],
                    ['1,00,000 cm²', false],
                    ['1,000 cm²', false],
                ],
                'solution' => "Step 1: 100 × 10,000 = 10,00,000 cm².\nAnswer: 10,00,000 cm²",
            ],
            [
                'name' => '[Board S4] Q17. When converting a parallelogram into a rectangle by cutting ∆AXD and placing it as ∆BYC, which congruency criterion proves ∆BYC ≅ ∆AXD?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['RHS congruency', true],
                    ['AAA', false],
                    ['SSA', false],
                    ['None of these', false],
                ],
                'solution' => "Step 1: BY = AX, ∠BYC = ∠AXD = 90°, and hypotenuse BC = AD, so ∆BYC ≅ ∆AXD by RHS.\nAnswer: RHS congruency",
            ],
            [
                'name' => '[Board S4] Q18. What is the area of a right-angled triangle with legs 9 cm and 12 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['54 cm²', true],
                    ['108 cm²', false],
                    ['42 cm²', false],
                    ['21 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 9 × 12 = 54 cm².\nAnswer: 54 cm²",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): Joining the midpoint of one side of a triangle to the opposite vertex divides the triangle into two triangles of equal area.\nReason (R): The two resulting triangles have equal bases and share the same altitude from the opposite vertex.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Equal bases and equal heights imply equal areas (1/2 × base × height).\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): A rectangle of sides 5 cm and 4 cm has the same area as any parallelogram of sides 5 cm and 4 cm.\nReason (R): Area of a parallelogram depends on its base and perpendicular height, not on its slant side length.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because a tilted parallelogram with side 4 cm has perpendicular height < 4 cm, so its area is strictly less than 5 × 4 = 20 cm². R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Find the area of a triangle with base 14 cm and height 9 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['63 cm²', true],
                    ['126 cm²', false],
                    ['23 cm²', false],
                    ['54 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 14 × 9 = 63 cm².\nAnswer: 63 cm²",
            ],
            [
                'name' => '[Board S4] Q22. Find the area of a parallelogram with base 8.5 cm and height 4 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['34 cm²', true],
                    ['17 cm²', false],
                    ['25 cm²', false],
                    ['68 cm²', false],
                ],
                'solution' => "Step 1: Area = 8.5 × 4 = 34 cm².\nAnswer: 34 cm²",
            ],
            [
                'name' => '[Board S4] Q23. Find the area of a rhombus whose diagonals are 22 cm and 16 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['176 cm²', true],
                    ['352 cm²', false],
                    ['88 cm²', false],
                    ['38 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 22 × 16 = 11 × 16 = 176 cm².\nAnswer: 176 cm²",
            ],
            [
                'name' => '[Board S4] Q24. Find the area of a trapezium with parallel sides 11 m and 19 m and height 6 m.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['90 m²', true],
                    ['180 m²', false],
                    ['66 m²', false],
                    ['114 m²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 6 × (11 + 19) = 3 × 30 = 90 m².\nAnswer: 90 m²",
            ],
            [
                'name' => '[Board S4] Q25. Convert 20 in² to cm² (1 in² = 6.4516 cm²).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['129.032 cm²', true],
                    ['50.8 cm²', false],
                    ['64.516 cm²', false],
                    ['12.9032 cm²', false],
                ],
                'solution' => "Step 1: 20 × 6.4516 = 129.032 cm².\nAnswer: 129.032 cm²",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. In ∆ABC, base BC = 10 cm with altitude AX = 6 cm. If side AC = 12 cm, find the altitude BY from B to AC.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5 cm', true],
                    ['6 cm', false],
                    ['4 cm', false],
                    ['7.2 cm', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 10 × 6 = 30 cm².\nStep 2: (1/2) × 12 × BY = 30 ⇒ 6 × BY = 30 ⇒ BY = 5 cm.\nAnswer: 5 cm",
            ],
            [
                'name' => '[Board S4] Q27. Find the area of quadrilateral PQRS with diagonal PR = 18 cm, and perpendiculars QM = 5 cm and SN = 7 cm from Q and S to PR.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['108 cm²', true],
                    ['216 cm²', false],
                    ['54 cm²', false],
                    ['90 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 18 × (5 + 7) = 9 × 12 = 108 cm².\nAnswer: 108 cm²",
            ],
            [
                'name' => '[Board S4] Q28. A rectangular lawn 18 m × 12 m has a uniform 2 m path laid outside all around it. Find the area of the path.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['136 m²', true],
                    ['216 m²', false],
                    ['352 m²', false],
                    ['120 m²', false],
                ],
                'solution' => "Step 1: Outer dimensions = (18 + 4) × (12 + 4) = 22 × 16 = 352 m².\nStep 2: Inner lawn = 18 × 12 = 216 m².\nStep 3: Path area = 352 − 216 = 136 m².\nAnswer: 136 m²",
            ],
            [
                'name' => '[Board S4] Q29. A rhombus has side 13 cm and one diagonal 10 cm. Find its other diagonal and its area.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Other diagonal = 24 cm; Area = 120 cm²', true],
                    ['Other diagonal = 12 cm; Area = 60 cm²', false],
                    ['Other diagonal = 24 cm; Area = 240 cm²', false],
                    ['Other diagonal = 20 cm; Area = 100 cm²', false],
                ],
                'solution' => "Step 1: Half of given diagonal = 5 cm. Half of other diagonal = √(13² − 5²) = 12 cm ⇒ d₂ = 24 cm.\nStep 2: Area = (1/2) × 10 × 24 = 120 cm².\nAnswer: Other diagonal = 24 cm; Area = 120 cm²",
            ],
            [
                'name' => '[Board S4] Q30. Explain how to convert an isosceles trapezium into a rectangle of equal area using Śulba-Sūtra dissection.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Drop perpendiculars from the midpoints of the two slanted sides (or cut one right triangle from one end and flip/translate it to the other end) to form a rectangle of length (a + b)/2 and width h', true],
                    ['Cut along both diagonals and discard two triangles', false],
                    ['Double the shorter parallel side', false],
                    ['Halve the height and double both parallel sides', false],
                ],
                'solution' => "Step 1: Dropping perpendiculars through the midpoints of the two non-parallel sides splits off two small right triangles at the bottom corners; rotating them up fills the missing top corners to form a rectangle of length (a + b)/2 and height h.\nAnswer: Drop perpendiculars from the midpoints of the two slanted sides (or cut one right triangle from one end and flip/translate it to the other end) to form a rectangle of length (a + b)/2 and width h",
            ],
            [
                'name' => '[Board S4] Q31. A regular hexagon is divided into a trapezium, an equilateral triangle, and a rhombus (Fig. 7 p.170). If the equilateral triangle has area 12 cm², find the areas of the rhombus, trapezium, and whole hexagon.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Rhombus = 24 cm², Trapezium = 36 cm², Whole hexagon = 72 cm²', true],
                    ['Rhombus = 12 cm², Trapezium = 24 cm², Whole hexagon = 48 cm²', false],
                    ['Rhombus = 36 cm², Trapezium = 24 cm², Whole hexagon = 72 cm²', false],
                    ['Rhombus = 24 cm², Trapezium = 48 cm², Whole hexagon = 84 cm²', false],
                ],
                'solution' => "Step 1: Ratio Trapezium : Triangle : Rhombus = 3 : 1 : 2.\nStep 2: 1 part = 12 cm² ⇒ Rhombus = 24 cm², Trapezium = 36 cm², Total = 6 × 12 = 72 cm².\nAnswer: Rhombus = 24 cm², Trapezium = 36 cm², Whole hexagon = 72 cm²",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Using two congruent copies of trapezium ABCD (AB ∥ CD), prove that joining them after rotating one copy 180° forms a parallelogram, and derive Area(trapezium) = (1/2)h(a + b). Apply this to find the area of a trapezium with parallel sides 15 m, 25 m and height 12 m.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Co-interior angles sum to 180° forming straight lines ABD′ and A′CD and parallel sides AD ∥ D′A′, giving a parallelogram of base (a + b) and height h; Trapezium area = (1/2)h(a + b); For 15 m, 25 m, 12 m: Area = 240 m²', true],
                    ['Forms a triangle of area (1/2)h(a + b); For 15 m, 25 m, 12 m: Area = 480 m²', false],
                    ['Forms a rectangle of area h(a − b); For 15 m, 25 m, 12 m: Area = 120 m²', false],
                    ['Forms a parallelogram of area h(a + b); For 15 m, 25 m, 12 m: Area = 180 m²', false],
                ],
                'solution' => "Step 1: Rotating the second trapezium 180° and joining along BC aligns angles x + y = 180° (straight lines) and u + v = 180° (AD ∥ D′A′), forming a parallelogram of base (a + b) and height h.\nStep 2: Area(trapezium) = (1/2)h(a + b).\nStep 3: (1/2) × 12 × (15 + 25) = 6 × 40 = 240 m².\nAnswer: Co-interior angles sum to 180° forming straight lines ABD′ and A′CD and parallel sides AD ∥ D′A′, giving a parallelogram of base (a + b) and height h; Trapezium area = (1/2)h(a + b); For 15 m, 25 m, 12 m: Area = 240 m²",
            ],
            [
                'name' => '[Board S4] Q33. Prove that Area(rhombus ABCD) = (1/2) × AC × BD by splitting it into ∆ADB and ∆CDB along diagonal BD (given diagonals AC and BD intersect perpendicularly at O). Also find the area if AC = 16 cm and BD = 25 cm.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Area(∆ADB) = (1/2)AO·BD, Area(∆CDB) = (1/2)CO·BD ⇒ Sum = (1/2)(AO + CO)·BD = (1/2)AC·BD; For 16 cm, 25 cm: Area = 200 cm²', true],
                    ['Area = AO·BD + CO·BD = AC·BD; For 16 cm, 25 cm: Area = 400 cm²', false],
                    ['Area = (1/4)AC·BD; For 16 cm, 25 cm: Area = 100 cm²', false],
                    ['Area = (1/2)AC·BD; For 16 cm, 25 cm: Area = 250 cm²', false],
                ],
                'solution' => "Step 1: Since AC ⊥ BD at O, AO and CO are the altitudes of ∆ADB and ∆CDB on base BD.\nStep 2: Area(ABCD) = (1/2)AO·BD + (1/2)CO·BD = (1/2)(AO + CO)·BD = (1/2)AC·BD.\nStep 3: (1/2) × 16 × 25 = 200 cm².\nAnswer: Area(∆ADB) = (1/2)AO·BD, Area(∆CDB) = (1/2)CO·BD ⇒ Sum = (1/2)(AO + CO)·BD = (1/2)AC·BD; For 16 cm, 25 cm: Area = 200 cm²",
            ],
            [
                'name' => '[Board S4] Q34. Explain why the formula Area(∆ABC) = (1/2) × base × height holds even when the altitude falls outside the base BC, and calculate the area of ∆ABC with base BC = 9 cm and external altitude AD = 8 cm.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Area(∆ABC) = Area(∆ADC) − Area(∆ADB) = (1/2)h·DC − (1/2)h·DB = (1/2)h(DC − DB) = (1/2)h·BC; For BC = 9, h = 8: Area = 36 cm²', true],
                    ['Area(∆ABC) = Area(∆ADC) + Area(∆ADB); For BC = 9, h = 8: Area = 72 cm²', false],
                    ['Formula fails for obtuse triangles; Area = 45 cm²', false],
                    ['Area(∆ABC) = (1/2)h(DC − DB); For BC = 9, h = 8: Area = 18 cm²', false],
                ],
                'solution' => "Step 1: Enclose ∆ADC and ∆ADB in rectangles to get Area(∆ADC) = (1/2)h·DC and Area(∆ADB) = (1/2)h·DB.\nStep 2: Subtracting gives Area(∆ABC) = (1/2)h(DC − DB) = (1/2)h·BC.\nStep 3: (1/2) × 9 × 8 = 36 cm².\nAnswer: Area(∆ABC) = Area(∆ADC) − Area(∆ADB) = (1/2)h·DC − (1/2)h·DB = (1/2)h(DC − DB) = (1/2)h·BC; For BC = 9, h = 8: Area = 36 cm²",
            ],
            [
                'name' => '[Board S4] Q35. In a rectangle ABCD (20 cm × 12 cm), E is the midpoint of AB and F is the midpoint of BC. Find the areas of ∆ADE, ∆EBF, ∆FCD, and the remaining shaded triangle ∆DEF.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['∆ADE = 60 cm², ∆EBF = 30 cm², ∆FCD = 60 cm²; Shaded ∆DEF = 90 cm²', true],
                    ['∆ADE = 60 cm², ∆EBF = 60 cm², ∆FCD = 60 cm²; Shaded ∆DEF = 60 cm²', false],
                    ['∆ADE = 30 cm², ∆EBF = 30 cm², ∆FCD = 60 cm²; Shaded ∆DEF = 120 cm²', false],
                    ['∆ADE = 60 cm², ∆EBF = 30 cm², ∆FCD = 30 cm²; Shaded ∆DEF = 120 cm²', false],
                ],
                'solution' => "Step 1: Area(ABCD) = 20 × 12 = 240 cm².\nStep 2: AE = EB = 10 cm, BF = FC = 6 cm.\nStep 3: Area(∆ADE) = (1/2)×10×12 = 60 cm²; Area(∆EBF) = (1/2)×10×6 = 30 cm²; Area(∆FCD) = (1/2)×20×6 = 60 cm².\nStep 4: Area(∆DEF) = 240 − (60 + 30 + 60) = 90 cm².\nAnswer: ∆ADE = 60 cm², ∆EBF = 30 cm², ∆FCD = 60 cm²; Shaded ∆DEF = 90 cm²",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Dividing a Square into 4 Equal Parts:\nA teacher asks students to divide a 12 cm × 12 cm square into 4 parts of equal area using a standard 2 × 2 cross and then altering each part by compressing 2 cm along one edge and expanding 2 cm along another.\n(i) What is the area of each of the 4 parts?\n(ii) Why do the altered puzzle-like pieces still have equal area?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 36 cm² each; (ii) The area added on one edge equals the area removed from another edge, so net area is unchanged', true],
                    ['(i) 48 cm² each; (ii) Because perimeter stays constant', false],
                    ['(i) 36 cm² each; (ii) Altered pieces have different areas', false],
                    ['(i) 24 cm² each; (ii) Because all 4 pieces become squares', false],
                ],
                'solution' => "Step 1: Square area = 12 × 12 = 144 cm² ⇒ each of 4 equal parts = 144 ÷ 4 = 36 cm².\nStep 2: Equal-magnitude compression and expansion add and subtract the exact same area, preserving 36 cm² per piece.\nAnswer: (i) 36 cm² each; (ii) The area added on one edge equals the area removed from another edge, so net area is unchanged",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Parallelogram Dissection:\nA parallelogram ABCD has base DC = 15 cm and height AX = 8 cm. A student cuts off right triangle ∆AXD and slides it to the right to form rectangle ABYX.\n(i) What are the dimensions and area of rectangle ABYX?\n(ii) If the other side AD = 10 cm, what is the height CZ corresponding to base AD?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 15 cm × 8 cm, Area = 120 cm²; (ii) CZ = 12 cm', true],
                    ['(i) 15 cm × 10 cm, Area = 150 cm²; (ii) CZ = 8 cm', false],
                    ['(i) 15 cm × 8 cm, Area = 120 cm²; (ii) CZ = 10 cm', false],
                    ['(i) 10 cm × 8 cm, Area = 80 cm²; (ii) CZ = 12 cm', false],
                ],
                'solution' => "Step 1: Rectangle ABYX has length XY = DC = 15 cm and width AX = 8 cm ⇒ Area = 120 cm².\nStep 2: Using AD = 10 cm as base: 10 × CZ = 120 ⇒ CZ = 12 cm.\nAnswer: (i) 15 cm × 8 cm, Area = 120 cm²; (ii) CZ = 12 cm",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Comparing Areas in Real Life:\nA room floor measures 12 ft × 15 ft, and a tile measures 1 ft × 1 ft.\n(i) How many tiles are needed to cover the floor?\n(ii) Express the floor area in in² (1 ft² = 144 in²).",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 180 tiles (180 ft²); (ii) 25,920 in²', true],
                    ['(i) 54 tiles; (ii) 2,160 in²', false],
                    ['(i) 180 tiles; (ii) 2,160 in²', false],
                    ['(i) 150 tiles; (ii) 21,600 in²', false],
                ],
                'solution' => "Step 1: Floor area = 12 × 15 = 180 ft² ⇒ 180 tiles of 1 ft².\nStep 2: 180 × 144 = 25,920 in².\nAnswer: (i) 180 tiles (180 ft²); (ii) 25,920 in²",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Area, Board Set-4',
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
