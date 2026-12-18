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

class Class8MathsPart2Chapter7AreaBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. If a square is divided into 4 equal-area parts and each part is compressed along one edge and expanded by the same amount along another, their areas:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Remain equal', true],
                    ['Become unequal', false],
                    ['Double', false],
                    ['Halve', false],
                ],
                'solution' => "Step 1: Equal compression and expansion preserve the area of each of the 4 parts.\nAnswer: Remain equal",
            ],
            [
                'name' => '[Board S2] Q2. What is the area of a rectangle with length 12 cm and width 5 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60 cm²', true],
                    ['34 cm²', false],
                    ['17 cm²', false],
                    ['30 cm²', false],
                ],
                'solution' => "Step 1: Area = 12 × 5 = 60 cm².\nAnswer: 60 cm²",
            ],
            [
                'name' => '[Board S2] Q3. Which of the following pairs of rectangles shows that a larger perimeter does NOT imply a larger area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 cm × 10 cm (P = 22, A = 10) vs. 4 cm × 4 cm (P = 16, A = 16)', true],
                    ['2 cm × 3 cm vs. 4 cm × 6 cm', false],
                    ['5 cm × 5 cm vs. 6 cm × 6 cm', false],
                    ['1 cm × 2 cm vs. 2 cm × 4 cm', false],
                ],
                'solution' => "Step 1: 1 × 10 has larger perimeter (22 > 16) but smaller area (10 < 16) than 4 × 4.\nAnswer: 1 cm × 10 cm (P = 22, A = 10) vs. 4 cm × 4 cm (P = 16, A = 16)",
            ],
            [
                'name' => '[Board S2] Q4. Identical rectangles ABCD have bases DC. Compare Area(∆XDC) and Area(∆YDC) when X and Y lie on AB:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both have equal area (half of rectangle ABCD)', true],
                    ['∆XDC has greater area', false],
                    ['∆YDC has greater area', false],
                    ['Cannot be determined', false],
                ],
                'solution' => "Step 1: Both triangles share base DC and have the same height equal to AD, so both have area (1/2) Area(ABCD).\nAnswer: Both have equal area (half of rectangle ABCD)",
            ],
            [
                'name' => '[Board S2] Q5. What is the area of a right-angled triangle ∆NAT with perpendicular sides NA = 4 cm and AT = 3 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 cm²', true],
                    ['12 cm²', false],
                    ['7 cm²', false],
                    ['24 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 3 × 4 = 6 cm².\nAnswer: 6 cm²",
            ],
            [
                'name' => '[Board S2] Q6. Which ancient Indian geometric texts contain area-preserving shape transformations for altar construction?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Śulba-Sūtras', true],
                    ['Līlāvatī only', false],
                    ['Arthaśāstra', false],
                    ['Sūrya Siddhānta', false],
                ],
                'solution' => "Step 1: The Śulba-Sūtras describe geometric constructions and shape transformations preserving exact altar areas.\nAnswer: Śulba-Sūtras",
            ],
            [
                'name' => '[Board S2] Q7. Can any polygon be divided into triangles to find its area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, by drawing diagonals from vertices', true],
                    ['No, only quadrilaterals can', false],
                    ['Only regular polygons can', false],
                    ['Only convex hexagons can', false],
                ],
                'solution' => "Step 1: Every polygon can be triangulated into non-overlapping triangles, and summing their areas gives the polygon’s area.\nAnswer: Yes, by drawing diagonals from vertices",
            ],
            [
                'name' => '[Board S2] Q8. To find the area of a regular hexagon directly using its equilateral-triangle decomposition, what measurement is sufficient?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Its side length (or side length and apothem/height)', true],
                    ['Only its number of sides', false],
                    ['Only its exterior angle', false],
                    ['No measurement is needed', false],
                ],
                'solution' => "Step 1: Knowing the side length s determines each of the 6 congruent equilateral triangles (area = 6 × (√3/4)s²).\nAnswer: Its side length (or side length and apothem/height)",
            ],
            [
                'name' => '[Board S2] Q9. In Fig. 4 (p. 160), two blue triangles meet inside a rectangle with vertices at the four corners of the rectangle and a shared point inside. What fraction of the rectangle’s area is the blue region?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2', true],
                    ['1/3', false],
                    ['1/4', false],
                    ['2/3', false],
                ],
                'solution' => "Step 1: The two opposite triangles have the same base (width w) and heights h₁ + h₂ = length l, so total blue area = (1/2)w(h₁ + h₂) = (1/2)wl.\nAnswer: 1/2",
            ],
            [
                'name' => '[Board S2] Q10. Find the area of a parallelogram with base 5 cm and corresponding height 3 cm.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15 cm²', true],
                    ['7.5 cm²', false],
                    ['16 cm²', false],
                    ['8 cm²', false],
                ],
                'solution' => "Step 1: Area = 5 × 3 = 15 cm².\nAnswer: 15 cm²",
            ],
            [
                'name' => '[Board S2] Q11. Between an equilateral triangle and a square of the same side length s, which has greater area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The square', true],
                    ['The equilateral triangle', false],
                    ['Both have equal area', false],
                    ['Depends on s', false],
                ],
                'solution' => "Step 1: Square area = s², while equilateral triangle area = (√3/4)s² ≈ 0.433s² < s².\nAnswer: The square",
            ],
            [
                'name' => '[Board S2] Q12. Between two identical equilateral triangles together and a square of the same side length s, which has greater area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The square', true],
                    ['Two equilateral triangles together', false],
                    ['Both have equal area', false],
                    ['Cannot be compared', false],
                ],
                'solution' => "Step 1: Two equilateral triangles have combined area (√3/2)s² ≈ 0.866s² < s² (or they form a rhombus of side s whose height is < s).\nAnswer: The square",
            ],
            [
                'name' => '[Board S2] Q13. A rhombus has diagonals 16 cm and 12 cm. What is its area?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['96 cm²', true],
                    ['192 cm²', false],
                    ['48 cm²', false],
                    ['28 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 16 × 12 = 96 cm².\nAnswer: 96 cm²",
            ],
            [
                'name' => '[Board S2] Q14. Find the area of a trapezium with parallel sides 12 ft and 18 ft and height 8 ft.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120 ft²', true],
                    ['240 ft²', false],
                    ['96 ft²', false],
                    ['144 ft²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 8 × (12 + 18) = 4 × 30 = 120 ft².\nAnswer: 120 ft²",
            ],
            [
                'name' => '[Board S2] Q15. How many square centimetres are in 10 in² (given 1 in² = 6.4516 cm²)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64.516 cm²', true],
                    ['6.4516 cm²', false],
                    ['25.4 cm²', false],
                    ['645.16 cm²', false],
                ],
                'solution' => "Step 1: 10 × 6.4516 = 64.516 cm².\nAnswer: 64.516 cm²",
            ],
            [
                'name' => '[Board S2] Q16. How many square feet are in 1 acre?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['43,560 ft²', true],
                    ['10,000 ft²', false],
                    ['1,000 ft²', false],
                    ['4,356 ft²', false],
                ],
                'solution' => "Step 1: 1 acre = 43,560 ft².\nAnswer: 43,560 ft²",
            ],
            [
                'name' => '[Board S2] Q17. Which of the following is a traditional Indian unit of land area mentioned in the chapter?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bigha (or gaj, katha, dhur, cent, ankanam)', true],
                    ['Newton', false],
                    ['Litre', false],
                    ['Kilogram', false],
                ],
                'solution' => "Step 1: Local Indian area units include bigha, gaj, katha, dhur, cent, and ankanam.\nAnswer: Bigha (or gaj, katha, dhur, cent, ankanam)",
            ],
            [
                'name' => '[Board S2] Q18. A trapezium has parallel sides 10 ft and 16 ft and height 7 ft. Its area is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['91 ft²', true],
                    ['182 ft²', false],
                    ['112 ft²', false],
                    ['70 ft²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 7 × (10 + 16) = (1/2) × 7 × 26 = 91 ft².\nAnswer: 91 ft²",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): The area of any triangle is (1/2) × base × height, even if the altitude falls outside the base (obtuse triangle).\nReason (R): For an obtuse triangle ∆ABC with altitude AD outside BC, Area(∆ABC) = Area(∆ADC) − Area(∆ADB) = (1/2)h(DC − DB) = (1/2)h·BC.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R proves the formula holds for obtuse triangles as well.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): Two equilateral triangles of side s placed together have a greater area than a square of side s.\nReason (R): Two equilateral triangles of side s form a rhombus of side s whose perpendicular height is strictly less than s.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because a rhombus of side s has height h < s, so its area s·h < s² (the square’s area).\nStep 2: R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Identify the missing lengths in Fig. 1(ii) p.150: A 4 m-tall top row is split into two rectangles of areas 29 m² and 11 m², and the whole outer rectangle has total area 50 m². Find the total width and the height of the bottom rectangle.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Top widths: 29/4 = 7.25 m and 11/4 = 2.75 m (total width = 10 m); Bottom height = 1 m', true],
                    ['Total width = 12 m; Bottom height = 2 m', false],
                    ['Total width = 10 m; Bottom height = 2 m', false],
                    ['Total width = 8 m; Bottom height = 1.25 m', false],
                ],
                'solution' => "Step 1: Total area of top row = 29 + 11 = 40 m². With height 4 m, total width = 40 ÷ 4 = 10 m (parts 7.25 m and 2.75 m).\nStep 2: Bottom rectangle area = 50 − 40 = 10 m² ⇒ height = 10 ÷ 10 = 1 m.\nAnswer: Top widths: 29/4 = 7.25 m and 11/4 = 2.75 m (total width = 10 m); Bottom height = 1 m",
            ],
            [
                'name' => '[Board S2] Q22. Find the area of a rhombus whose diagonals are 24 cm and 15 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['180 cm²', true],
                    ['360 cm²', false],
                    ['90 cm²', false],
                    ['39 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 24 × 15 = 12 × 15 = 180 cm².\nAnswer: 180 cm²",
            ],
            [
                'name' => '[Board S2] Q23. A parallelogram has base 9 cm and height 6 cm. If another side is 10 cm, find its corresponding height.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5.4 cm', true],
                    ['6.7 cm', false],
                    ['15 cm', false],
                    ['4.5 cm', false],
                ],
                'solution' => "Step 1: Area = 9 × 6 = 54 cm².\nStep 2: Height corresponding to 10 cm = 54 ÷ 10 = 5.4 cm.\nAnswer: 5.4 cm",
            ],
            [
                'name' => '[Board S2] Q24. Find the area of a trapezium with parallel sides 15 cm and 25 cm and height 8 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['160 cm²', true],
                    ['320 cm²', false],
                    ['80 cm²', false],
                    ['200 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 8 × (15 + 25) = 4 × 40 = 160 cm².\nAnswer: 160 cm²",
            ],
            [
                'name' => '[Board S2] Q25. Express 8 in in cm, and express 15.24 cm in inches (1 in = 2.54 cm).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['20.32 cm and 6 in', true],
                    ['20 cm and 5 in', false],
                    ['16.32 cm and 6 in', false],
                    ['20.32 cm and 7 in', false],
                ],
                'solution' => "Step 1: 8 × 2.54 = 20.32 cm.\nStep 2: 15.24 ÷ 2.54 = 6 in.\nAnswer: 20.32 cm and 6 in",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Identify the missing width in Fig. 1(i) p.150: Five rectangles are arranged so top-left has area 28 in² (height 4 in), left-overlap has 3 in overhang, bottom-left has area 35 in², top-right has area 21 in² (width 7 in), and bottom-right has area 14 in² with 2 in overhang. Find the missing bottom-right width.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2 in', true],
                    ['3 in', false],
                    ['4 in', false],
                    ['7 in', false],
                ],
                'solution' => "Step 1: Top-right height = 21 ÷ 7 = 3 in. Bottom-left width = 3 + 4 = 7 in? Using 35 ÷ 7 = 5 in height, bottom-right height = 5 + 2 = 7 in, so missing width = 14 ÷ 7 = 2 in.\nAnswer: 2 in",
            ],
            [
                'name' => '[Board S2] Q27. A plot has sides 14 m and 12 m with a crosspath of uniform width 2 m running parallel to both sides. Find the area of the crosspath.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['48 m²', true],
                    ['52 m²', false],
                    ['44 m²', false],
                    ['56 m²', false],
                ],
                'solution' => "Step 1: Area of horizontal strip = 14 × 2 = 28 m²; vertical strip = 12 × 2 = 24 m².\nStep 2: Subtract the overlapping 2 × 2 = 4 m² centre square: 28 + 24 − 4 = 48 m².\nAnswer: 48 m²",
            ],
            [
                'name' => '[Board S2] Q28. In a square, if the side length is doubled, what happens to the areas of regions 1, 2, and 3 (Fig. 5 p.152)? Give reasons.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Each region’s area increases to 4 times its original area (increases by 3 times), because doubling all linear dimensions multiplies every area by 2² = 4', true],
                    ['Each region’s area doubles (2 times)', false],
                    ['Each region’s area increases by 8 times', false],
                    ['Only region 3 quadruples while regions 1 and 2 double', false],
                ],
                'solution' => "Step 1: Doubling the side length of the square scales both base and height of every triangle/region inside it by 2.\nStep 2: Hence every region’s area multiplies by 2 × 2 = 4 (an increase of 3 times the original area).\nAnswer: Each region’s area increases to 4 times its original area (increases by 3 times), because doubling all linear dimensions multiplies every area by 2² = 4",
            ],
            [
                'name' => '[Board S2] Q29. Give a Śulba-Sūtra dissection method to transform an isosceles triangle ∆ABC (AB = AC, altitude AD ⊥ BC) into a rectangle of equal area.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Cut along altitude AD to get two congruent right triangles ∆ADB and ∆ADC; rotate one 180° and place its hypotenuse along the other’s hypotenuse to form a rectangle of sides AD and BD (= BC/2)', true],
                    ['Cut parallel to the base at 1/3 height', false],
                    ['Double the base and double the height', false],
                    ['Join two copies of ∆ABC to make a square', false],
                ],
                'solution' => "Step 1: Altitude AD splits isosceles ∆ABC into two congruent right triangles ∆ADB and ∆ADC.\nStep 2: Rotating ∆ADC by 180° and matching hypotenuse AC to AB forms a rectangle of length AD (height) and width BD (half-base).\nAnswer: Cut along altitude AD to get two congruent right triangles ∆ADB and ∆ADC; rotate one 180° and place its hypotenuse along the other’s hypotenuse to form a rectangle of sides AD and BD (= BC/2)",
            ],
            [
                'name' => '[Board S2] Q30. Explain how to convert a rectangle ABCD into a rhombus of equal area using dissection (Fig. 2 p.169).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mark midpoints or cut two right triangles from opposite corners along parallel slanted cuts of equal length equal to the remaining side, and rearrange them into a rhombus', true],
                    ['Cut the rectangle along one diagonal only', false],
                    ['Cut the rectangle into 4 squares', false],
                    ['Fold the corners inward to make a circle', false],
                ],
                'solution' => "Step 1: In a rectangle, cutting congruent right triangles from two ends (or dissecting along midpoints/diagonals) and reattaching them creates a parallelogram with all four sides equal (a rhombus) of the same area.\nAnswer: Mark midpoints or cut two right triangles from opposite corners along parallel slanted cuts of equal length equal to the remaining side, and rearrange them into a rhombus",
            ],
            [
                'name' => '[Board S2] Q31. A trapezium ABCD (AB ∥ CD) is converted into rectangle EFGH by rotating ∆AHI to ∆DGI and ∆BEJ to ∆CFJ, where I and J are midpoints of AD and BC. Why do the trapezium and rectangle have equal areas?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because ∆AHI ≅ ∆DGI and ∆BEJ ≅ ∆CFJ (ASA), so the parts cut off outside the rectangle are congruent to the parts added inside', true],
                    ['Because AB = CD always', false],
                    ['Because the perimeter of EFGH equals the perimeter of ABCD', false],
                    ['Because EFGH has double the height of ABCD', false],
                ],
                'solution' => "Step 1: Since I is the midpoint of AD and AH ∥ DG, ∆AHI ≅ ∆DGI by ASA. Similarly, ∆BEJ ≅ ∆CFJ.\nStep 2: Moving the two protruding triangles into the two missing triangular corners preserves the exact area.\nAnswer: Because ∆AHI ≅ ∆DGI and ∆BEJ ≅ ∆CFJ (ASA), so the parts cut off outside the rectangle are congruent to the parts added inside",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Derive the area of a triangle = (1/2) × base × height by enclosing an acute triangle ∆ABC in rectangle BCDE (with l ∥ BC through A), and also prove it for an obtuse triangle where the altitude falls outside the base.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['In rectangle BCDE, altitude AX splits it into two rectangles each halved by AB and AC ⇒ Area(∆ABC) = (1/2)·BC·AX; For obtuse ∆ABC, Area = Area(∆ADC) − Area(∆ADB) = (1/2)h(DC − DB) = (1/2)h·BC', true],
                    ['Area(∆ABC) = BC × AX for acute triangles and (1/2)BC × AX for obtuse triangles', false],
                    ['Enclosing in a square gives Area = base + height', false],
                    ['For obtuse triangles, Area = (1/2)h(DC + DB)', false],
                ],
                'solution' => "Step 1: Construct rectangle BCDE around ∆ABC with E, D on line l ∥ BC through A. Altitude AX splits ∆ABC into halves of rectangles BXAE and XCAD, so Area(∆ABC) = (1/2) × base × height.\nStep 2: If altitude AD falls outside BC, ∆ABC = ∆ADC − ∆ADB, so Area = (1/2)h·DC − (1/2)h·DB = (1/2)h(DC − DB) = (1/2)h·BC.\nAnswer: In rectangle BCDE, altitude AX splits it into two rectangles each halved by AB and AC ⇒ Area(∆ABC) = (1/2)·BC·AX; For obtuse ∆ABC, Area = Area(∆ADC) − Area(∆ADB) = (1/2)h(DC − DB) = (1/2)h·BC",
            ],
            [
                'name' => '[Board S2] Q33. Derive the area of a trapezium WXYZ (WX = a, ZY = b, WX ∥ ZY, height h) by dropping perpendiculars WM ⊥ ZY and XN ⊥ ZY to split it into ∆WMZ, rectangle WXNM, and ∆XNY.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Let MZ = x, NY = y, so x + y = b − a; Area = (1/2)hx + ha + (1/2)hy = (1/2)h(x + y + 2a) = (1/2)h(b − a + 2a) = (1/2)h(a + b)', true],
                    ['Area = hx + ha + hy = h(a + b)', false],
                    ['Let x + y = b + a; Area = (1/2)h(b − a)', false],
                    ['Area = (1/2)ha + hb = h(a + b)/2 without using x + y', false],
                ],
                'solution' => "Step 1: Since WX ∥ ZY and WM, XN ⊥ ZY, WXNM is a rectangle of area h·a.\nStep 2: Area(WXYZ) = (1/2)hx + ha + (1/2)hy = (1/2)h(x + y + 2a).\nStep 3: Since b = x + a + y, we have x + y = b − a ⇒ Area = (1/2)h(b − a + 2a) = (1/2)h(a + b).\nAnswer: Let MZ = x, NY = y, so x + y = b − a; Area = (1/2)hx + ha + (1/2)hy = (1/2)h(x + y + 2a) = (1/2)h(b − a + 2a) = (1/2)h(a + b)",
            ],
            [
                'name' => '[Board S2] Q34. Observe the 7 parallelograms on a unit grid in Fig. 1 p.162 (all sharing the same horizontal base of 4 units and vertical height of 3 units). What can you say about their areas, and which has the minimum perimeter?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['All 7 parallelograms have the exact same area (4 × 3 = 12 sq. units); the rectangle (perpendicular sides) has the minimum perimeter while the most slanted parallelogram has the maximum perimeter', true],
                    ['All 7 have different areas; the rectangle has the maximum perimeter', false],
                    ['All 7 have the same area and the same perimeter', false],
                    ['The most slanted parallelogram has the largest area and smallest perimeter', false],
                ],
                'solution' => "Step 1: Since every parallelogram has base = 4 units and height = 3 units, all 7 have the same area = 12 sq. units.\nStep 2: The slanted side length is the hypotenuse of a right triangle with vertical leg 3, so it is shortest (equal to 3) when there is no slant (the rectangle) and longest when slanted farthest.\nAnswer: All 7 parallelograms have the exact same area (4 × 3 = 12 sq. units); the rectangle (perpendicular sides) has the minimum perimeter while the most slanted parallelogram has the maximum perimeter",
            ],
            [
                'name' => '[Board S2] Q35. Give a method to obtain a quadrilateral whose area is half that of a given quadrilateral ABCD, and also give a method to obtain a rectangle whose area is twice that of a given triangle.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Half quadrilateral: join the midpoints of all 4 adjacent sides of ABCD (Varignon parallelogram has half area); Double-area rectangle: draw a rectangle with the same base and height as the triangle', true],
                    ['Half quadrilateral: erase one diagonal; Double-area rectangle: use half the base and half the height', false],
                    ['Half quadrilateral: divide every side by 2 (gives 1/4 area); Double-area rectangle: double both base and height', false],
                    ['Half quadrilateral: join opposite vertices; Double-area rectangle: use (1/2) base × height', false],
                ],
                'solution' => "Step 1: Joining the midpoints of the 4 sides of any quadrilateral ABCD cuts off 4 corner triangles whose combined area is (1/4 + 1/4) = 1/2 of ABCD, leaving a quadrilateral of area (1/2)Area(ABCD).\nStep 2: A rectangle with the same base and height as a triangle has area b·h = 2 × [(1/2)b·h], which is twice the triangle’s area.\nAnswer: Half quadrilateral: join the midpoints of all 4 adjacent sides of ABCD (Varignon parallelogram has half area); Double-area rectangle: draw a rectangle with the same base and height as the triangle",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Gopal’s Shortest Path to the River:\nGopal needs to carry water from his house H to a straight river l and then to his water tank T on the same side of the river.\n(i) How can Gopal locate the point P on the river l that makes the total path H → P → T as short as possible?\n(ii) Why does this reflection method guarantee the shortest path?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Reflect T across river l to T′, draw straight line HT′, and mark its intersection P with l; (ii) Because PT = PT′ by congruence, so HP + PT = HP + PT′ is minimised when H, P, T′ are collinear', true],
                    ['(i) Drop a perpendicular from H to l; (ii) Perpendicular distance is always shortest for any two points', false],
                    ['(i) Pick the midpoint directly below H and T; (ii) Isosceles triangles always have minimum area', false],
                    ['(i) Walk parallel to the river first; (ii) Parallel lines are shortest', false],
                ],
                'solution' => "Step 1: Reflect T across the river line l to T′. Join H to T′ with a straight line; its intersection P with l is the optimal point.\nStep 2: For any point P on l, PT = PT′, so HP + PT = HP + PT′, which is shortest when H, P, T′ lie on a straight line.\nAnswer: (i) Reflect T across river l to T′, draw straight line HT′, and mark its intersection P with l; (ii) Because PT = PT′ by congruence, so HP + PT = HP + PT′ is minimised when H, P, T′ are collinear",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Dissecting a Square with Two Perpendicular Lines:\nA student divides a square into 4 parts by drawing two perpendicular lines inside the square (as in Fig. 6 p.152) and rearranges the 4 pieces to form a larger square with a square hole inside.\n(i) If the original square has side 10 cm, what is the total area of the 4 pieces?\n(ii) If the rearranged outer square has area 136 cm², what is the area of the inner hole?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 100 cm²; (ii) 36 cm² (side 6 cm)', true],
                    ['(i) 100 cm²; (ii) 136 cm²', false],
                    ['(i) 40 cm²; (ii) 96 cm²', false],
                    ['(i) 100 cm²; (ii) 64 cm²', false],
                ],
                'solution' => "Step 1: Dissection preserves area, so the 4 pieces still have total area 10² = 100 cm².\nStep 2: Hole area = Outer square area − Area of 4 pieces = 136 − 100 = 36 cm².\nAnswer: (i) 100 cm²; (ii) 36 cm² (side 6 cm)",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Classroom & Land Area Units:\nA school classroom measures 20 ft × 25 ft, and the school campus covers 2 acres.\n(i) What is the area of the classroom in ft² and in in² (1 ft² = 144 in²)?\n(ii) What is the area of the 2-acre school campus in ft² (1 acre = 43,560 ft²)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 500 ft² and 72,000 in²; (ii) 87,120 ft²', true],
                    ['(i) 500 ft² and 6,000 in²; (ii) 87,120 ft²', false],
                    ['(i) 450 ft² and 64,800 in²; (ii) 43,560 ft²', false],
                    ['(i) 500 ft² and 72,000 in²; (ii) 21,780 ft²', false],
                ],
                'solution' => "Step 1: Classroom area = 20 × 25 = 500 ft² = 500 × 144 = 72,000 in².\nStep 2: Campus area = 2 × 43,560 = 87,120 ft².\nAnswer: (i) 500 ft² and 72,000 in²; (ii) 87,120 ft²",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Area, Board Set-2',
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
