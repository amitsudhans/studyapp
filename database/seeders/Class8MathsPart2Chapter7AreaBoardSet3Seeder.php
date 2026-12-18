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

class Class8MathsPart2Chapter7AreaBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Area of a rectangle is measured by counting the number of non-overlapping:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Unit squares that can be packed into it', true],
                    ['Boundary segments around it', false],
                    ['Diagonals inside it', false],
                    ['Vertices on its corners', false],
                ],
                'solution' => "Step 1: Area is measured by the number of non-overlapping unit squares (including fractional parts) that cover the region.\nAnswer: Unit squares that can be packed into it",
            ],
            [
                'name' => '[Board S3] Q2. A rectangle has area 28 cm² and width 4 cm. What is its length?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 cm', true],
                    ['14 cm', false],
                    ['24 cm', false],
                    ['10 cm', false],
                ],
                'solution' => "Step 1: Length = Area ÷ Width = 28 ÷ 4 = 7 cm.\nAnswer: 7 cm",
            ],
            [
                'name' => '[Board S3] Q3. If Region 1 has perimeter 20 cm and Region 2 has perimeter 16 cm, then:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Region 1 could still have a smaller, equal, or larger area than Region 2', true],
                    ['Region 1 must have a larger area than Region 2', false],
                    ['Region 1 must have a smaller area than Region 2', false],
                    ['Both regions must have the same area', false],
                ],
                'solution' => "Step 1: Perimeter does not determine area; Region 1 (e.g., 1 × 9, A = 9) can have smaller area than Region 2 (e.g., 4 × 4, A = 16).\nAnswer: Region 1 could still have a smaller, equal, or larger area than Region 2",
            ],
            [
                'name' => '[Board S3] Q4. What is the area of ∆XDC inside rectangle ABCD (base DC = 5 units, height AD = 4 units) when X lies on AB?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 sq. units', true],
                    ['20 sq. units', false],
                    ['9 sq. units', false],
                    ['15 sq. units', false],
                ],
                'solution' => "Step 1: Area(∆XDC) = (1/2) × 5 × 4 = 10 sq. units.\nAnswer: 10 sq. units",
            ],
            [
                'name' => '[Board S3] Q5. A triangle has area 24 cm² and base 8 cm. What is its height?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 cm', true],
                    ['3 cm', false],
                    ['12 cm', false],
                    ['4 cm', false],
                ],
                'solution' => "Step 1: (1/2) × 8 × h = 24 ⇒ 4h = 24 ⇒ h = 6 cm.\nAnswer: 6 cm",
            ],
            [
                'name' => '[Board S3] Q6. A median AD of ∆ABC joins vertex A to the midpoint D of BC. If Area(∆ABC) = 36 cm², what is Area(∆ABD)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18 cm²', true],
                    ['9 cm²', false],
                    ['12 cm²', false],
                    ['24 cm²', false],
                ],
                'solution' => "Step 1: A median divides a triangle into two triangles of equal area: 36 ÷ 2 = 18 cm².\nAnswer: 18 cm²",
            ],
            [
                'name' => '[Board S3] Q7. What is the area of a parallelogram with base 4.8 cm and corresponding height 5 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24 cm²', true],
                    ['12 cm²', false],
                    ['19.6 cm²', false],
                    ['48 cm²', false],
                ],
                'solution' => "Step 1: Area = 4.8 × 5 = 24 cm².\nAnswer: 24 cm²",
            ],
            [
                'name' => '[Board S3] Q8. Can any side of a parallelogram be chosen as the base to find its area, provided we use its corresponding perpendicular height?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, any side and its corresponding height give the same area', true],
                    ['No, only the longer side can be the base', false],
                    ['No, only the horizontal side can be the base', false],
                    ['Only for rectangles, not general parallelograms', false],
                ],
                'solution' => "Step 1: Dissecting along a perpendicular to either pair of parallel sides gives Area = base × corresponding height.\nAnswer: Yes, any side and its corresponding height give the same area",
            ],
            [
                'name' => '[Board S3] Q9. A rhombus has area 150 cm² and one diagonal 20 cm. What is the length of the other diagonal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15 cm', true],
                    ['7.5 cm', false],
                    ['30 cm', false],
                    ['10 cm', false],
                ],
                'solution' => "Step 1: (1/2) × 20 × d₂ = 150 ⇒ 10d₂ = 150 ⇒ d₂ = 15 cm.\nAnswer: 15 cm",
            ],
            [
                'name' => '[Board S3] Q10. A trapezium has parallel sides 24 m and 36 m, and area 420 m². What is its height?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14 m', true],
                    ['7 m', false],
                    ['28 m', false],
                    ['12 m', false],
                ],
                'solution' => "Step 1: (1/2) × h × (24 + 36) = 420 ⇒ 30h = 420 ⇒ h = 14 m.\nAnswer: 14 m",
            ],
            [
                'name' => '[Board S3] Q11. When two congruent copies of a trapezium (parallel sides a, b and height h) are joined by rotating one copy 180°, the resulting quadrilateral is a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Parallelogram with base (a + b) and height h', true],
                    ['Triangle with base (a + b) and height h', false],
                    ['Hexagon', false],
                    ['Rhombus always', false],
                ],
                'solution' => "Step 1: Co-interior angles sum to 180°, forming a parallelogram of base (a + b) and height h.\nAnswer: Parallelogram with base (a + b) and height h",
            ],
            [
                'name' => '[Board S3] Q12. A quadrilateral ABCD has diagonal BD = 16 cm, and perpendiculars from A and C to BD are 5 cm and 7 cm. Find Area(ABCD).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['96 cm²', true],
                    ['192 cm²', false],
                    ['48 cm²', false],
                    ['80 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 16 × (5 + 7) = 8 × 12 = 96 cm².\nAnswer: 96 cm²",
            ],
            [
                'name' => '[Board S3] Q13. In a regular hexagon divided into a trapezium, an equilateral triangle, and a rhombus (Fig. 7 p.170), what fraction of the hexagon is the rhombus?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3 (2 out of 6 equilateral triangles)', true],
                    ['1/2', false],
                    ['1/6', false],
                    ['2/3', false],
                ],
                'solution' => "Step 1: The rhombus is made of 2 of the 6 congruent equilateral triangles, so 2/6 = 1/3.\nAnswer: 1/3 (2 out of 6 equilateral triangles)",
            ],
            [
                'name' => '[Board S3] Q14. Convert 7.4 inches into centimetres (1 in = 2.54 cm):',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18.796 cm', true],
                    ['18.5 cm', false],
                    ['14.8 cm', false],
                    ['2.91 cm', false],
                ],
                'solution' => "Step 1: 7.4 × 2.54 = 18.796 cm.\nAnswer: 18.796 cm",
            ],
            [
                'name' => '[Board S3] Q15. Convert 5.08 cm into inches (1 in = 2.54 cm):',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 in', true],
                    ['2.5 in', false],
                    ['1.5 in', false],
                    ['12.9 cm', false],
                ],
                'solution' => "Step 1: 5.08 ÷ 2.54 = 2 in.\nAnswer: 2 in",
            ],
            [
                'name' => '[Board S3] Q16. How many in² is 161.29 cm² (given 1 in² = 6.4516 cm²)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25 in²', true],
                    ['16 in²', false],
                    ['20 in²', false],
                    ['30 in²', false],
                ],
                'solution' => "Step 1: 161.29 ÷ 6.4516 = 25 in².\nAnswer: 25 in²",
            ],
            [
                'name' => '[Board S3] Q17. Which of the following is NOT a standard area formula from Chapter 7?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Area of trapezium = height × product of parallel sides', true],
                    ['Area of triangle = (1/2) × base × height', false],
                    ['Area of parallelogram = base × height', false],
                    ['Area of rhombus = (1/2) × product of diagonals', false],
                ],
                'solution' => "Step 1: Area of a trapezium is (1/2) × height × SUM of parallel sides, not product.\nAnswer: Area of trapezium = height × product of parallel sides",
            ],
            [
                'name' => '[Board S3] Q18. A 5 × 5 L-shaped bent tube of uniform width 1 unit has the same area as a straight tube of width 1 unit and length:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 units', true],
                    ['10 units', false],
                    ['5 units', false],
                    ['25 units', false],
                ],
                'solution' => "Step 1: 5 + 5 − 1 = 9 sq. units ⇒ straight tube length = 9 units.\nAnswer: 9 units",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): Every rhombus is a parallelogram, so its area can be found using base × height as well as (1/2) × d₁ × d₂.\nReason (R): A rhombus has opposite sides parallel and diagonals bisecting each other at 90°.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and the properties of a rhombus justify both formulas.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): 1 in² is equal to 2.54 cm².\nReason (R): 1 in = 2.54 cm, so 1 in² = (2.54 cm) × (2.54 cm) = 6.4516 cm².",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because 1 in² = 2.54² = 6.4516 cm² (not 2.54 cm²). R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Find the area of a triangle with base 12 cm and height 7.5 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['45 cm²', true],
                    ['90 cm²', false],
                    ['19.5 cm²', false],
                    ['37.5 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 12 × 7.5 = 6 × 7.5 = 45 cm².\nAnswer: 45 cm²",
            ],
            [
                'name' => '[Board S3] Q22. Find the area of a parallelogram with base 4.4 cm and height 2 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8.8 cm²', true],
                    ['4.4 cm²', false],
                    ['12.8 cm²', false],
                    ['6.4 cm²', false],
                ],
                'solution' => "Step 1: Area = 4.4 × 2 = 8.8 cm².\nAnswer: 8.8 cm²",
            ],
            [
                'name' => '[Board S3] Q23. Find the area of a rhombus whose diagonals are 18 cm and 14 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['126 cm²', true],
                    ['252 cm²', false],
                    ['63 cm²', false],
                    ['32 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 18 × 14 = 9 × 14 = 126 cm².\nAnswer: 126 cm²",
            ],
            [
                'name' => '[Board S3] Q24. Find the area of a trapezium with parallel sides 10 cm and 16 cm and height 5 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['65 cm²', true],
                    ['130 cm²', false],
                    ['80 cm²', false],
                    ['50 cm²', false],
                ],
                'solution' => "Step 1: Area = (1/2) × 5 × (10 + 16) = 2.5 × 26 = 65 cm².\nAnswer: 65 cm²",
            ],
            [
                'name' => '[Board S3] Q25. Convert 2 ft² into in² (1 ft = 12 in).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['288 in²', true],
                    ['24 in²', false],
                    ['144 in²', false],
                    ['72 in²', false],
                ],
                'solution' => "Step 1: 1 ft² = 144 in² ⇒ 2 ft² = 2 × 144 = 288 in².\nAnswer: 288 in²",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Give a method from the Śulba-Sūtras to transform a rectangle ABCD (length l, width w) into a triangle of equal area.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Keep the same base l and double the height to 2w (or keep height w and double the base to 2l), so Area = (1/2) × l × 2w = l × w', true],
                    ['Halve both the base and the height', false],
                    ['Draw one diagonal and discard half the rectangle', false],
                    ['Make a triangle with base l and height w', false],
                ],
                'solution' => "Step 1: A triangle with base l and height 2w (constructed by doubling the width or joining two copies along width) has Area = (1/2) × l × (2w) = l × w.\nAnswer: Keep the same base l and double the height to 2w (or keep height w and double the base to 2l), so Area = (1/2) × l × 2w = l × w",
            ],
            [
                'name' => '[Board S3] Q27. Give a method from the Śulba-Sūtras to transform a given triangle ∆ABC (base b, height h) into a rectangle of equal area.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Construct a rectangle on base b with height h/2 (by cutting the top half parallel to BC at midpoints and folding/rearranging the parts), giving Area = b × (h/2) = (1/2)bh', true],
                    ['Construct a rectangle with base b and height h', false],
                    ['Construct a rectangle with base 2b and height h', false],
                    ['Construct a square of side b', false],
                ],
                'solution' => "Step 1: Drawing a line through the midpoints of AB and AC (at height h/2) and folding/rotating the upper corner triangles down into the rectangle of base b and height h/2 preserves the exact area (1/2)bh.\nAnswer: Construct a rectangle on base b with height h/2 (by cutting the top half parallel to BC at midpoints and folding/rearranging the parts), giving Area = b × (h/2) = (1/2)bh",
            ],
            [
                'name' => '[Board S3] Q28. A rectangular park 30 m × 20 m has a 3 m-wide path running inside along all four edges. Find the area of the path.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['264 m²', true],
                    ['336 m²', false],
                    ['600 m²', false],
                    ['150 m²', false],
                ],
                'solution' => "Step 1: Outer area = 30 × 20 = 600 m².\nStep 2: Inner dimensions = (30 − 6) × (20 − 6) = 24 × 14 = 336 m².\nStep 3: Path area = 600 − 336 = 264 m².\nAnswer: 264 m²",
            ],
            [
                'name' => '[Board S3] Q29. A quadrilateral ABCD has diagonal AC = 24 cm, and perpendiculars BM = 6 cm and DN = 8 cm from B and D to AC. Find Area(ABCD).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['168 cm²', true],
                    ['336 cm²', false],
                    ['84 cm²', false],
                    ['144 cm²', false],
                ],
                'solution' => "Step 1: Area(ABCD) = (1/2) × 24 × (6 + 8) = 12 × 14 = 168 cm².\nAnswer: 168 cm²",
            ],
            [
                'name' => '[Board S3] Q30. Explain how to convert a rectangle of length l and width w into an isosceles triangle of equal area by dissection.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mark midpoint M of top edge AB, cut ∆MAD and ∆MBC, and rotate them upward to form an isosceles triangle of base l and height 2w', true],
                    ['Cut the rectangle into 4 equal squares', false],
                    ['Cut off only one corner triangle', false],
                    ['It is impossible to convert a rectangle into an isosceles triangle', false],
                ],
                'solution' => "Step 1: Mark the midpoint M of the top side AB of rectangle ABCD and join M to D and C.\nStep 2: Rotate the two outer right triangles ∆MAD and ∆MBC outward around A and B? Actually, rotating ∆MAD and ∆MBC up to meet above M forms an isosceles triangle on base CD = l with height 2w (area = (1/2)·l·2w = lw).\nAnswer: Mark the midpoint M of the top edge AB, cut ∆MAD and ∆MBC, and rotate them upward to join along their vertical legs, forming an isosceles triangle of base l and height 2w",
            ],
            [
                'name' => '[Board S3] Q31. Using the idea of converting a trapezium into a rectangle of equal area, give the dimensions of a trapezium of area 144 cm² with height 12 cm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Any pair of parallel sides summing to 24 cm, e.g., a = 10 cm and b = 14 cm (since (1/2) × 12 × 24 = 144 cm²)', true],
                    ['Parallel sides 6 cm and 6 cm', false],
                    ['Parallel sides 12 cm and 24 cm', false],
                    ['Parallel sides 8 cm and 10 cm', false],
                ],
                'solution' => "Step 1: (1/2) × 12 × (a + b) = 144 ⇒ 6(a + b) = 144 ⇒ a + b = 24 cm.\nStep 2: For example, parallel sides 10 cm and 14 cm with height 12 cm give Area = 144 cm².\nAnswer: Any pair of parallel sides summing to 24 cm, e.g., a = 10 cm and b = 14 cm (since (1/2) × 12 × 24 = 144 cm²)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Explain why perimeter cannot be used as a measure of area, giving two explicit examples: (i) two rectangles with the same perimeter but different areas, and (ii) two rectangles where Region 1 has a larger perimeter than Region 2 but a smaller area.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) 5×5 (P=20, A=25) vs. 8×2 (P=20, A=16); (ii) 1×10 (P=22, A=10) has P > 20 but A < 25 compared to 5×5 (P=20, A=25)', true],
                    ['(i) 4×4 and 4×4; (ii) Larger perimeter always gives larger area', false],
                    ['(i) 2×3 and 4×6; (ii) 4×6 has both larger perimeter and larger area', false],
                    ['Perimeter and area are always proportional', false],
                ],
                'solution' => "Step 1: Same perimeter, different area: 5 × 5 square (P = 20, A = 25) vs. 8 × 2 rectangle (P = 20, A = 16).\nStep 2: Larger perimeter, smaller area: 1 × 10 rectangle (P = 22, A = 10) vs. 5 × 5 square (P = 20, A = 25).\nAnswer: (i) 5×5 (P=20, A=25) vs. 8×2 (P=20, A=16); (ii) 1×10 (P=22, A=10) has P > 20 but A < 25 compared to 5×5 (P=20, A=25)",
            ],
            [
                'name' => '[Board S3] Q33. Prove that the 4 triangles formed by the diagonals of a rectangle ABCD (intersecting at O) all have equal areas, and state the general midpoint-area property of triangles.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Diagonals bisect (BO=OD) and adjacent triangles share an altitude, so all 4 have equal area (1/4 Area(ABCD)); General rule: a median divides a triangle into 2 equal-area triangles', true],
                    ['All 4 triangles are congruent by SSS, so they have equal areas', false],
                    ['Only opposite triangles have equal areas, not adjacent ones', false],
                    ['A median divides a triangle in the ratio 1 : 2', false],
                ],
                'solution' => "Step 1: Diagonals of a rectangle bisect each other at O, so BO = DO and AO = CO.\nStep 2: ∆AOB and ∆AOD share the same perpendicular height from A onto BD and have equal bases BO = DO, so Area(∆AOB) = Area(∆AOD).\nStep 3: Repeating this around O shows all 4 triangles have equal area.\nStep 4: General statement: In any triangle, the line joining a vertex to the midpoint of the opposite side divides the triangle into two triangles of equal area.\nAnswer: Diagonals bisect each other so AO=OC and BO=OD; ∆AOB and ∆AOD share altitude from A to BD and have equal bases BO=OD, so Area(∆AOB)=Area(∆AOD); similarly all 4 triangles equal (1/4)Area(ABCD). General rule: a median divides a triangle into 2 equal-area triangles",
            ],
            [
                'name' => '[Board S3] Q34. For trapezium ABCD (AB = a, CD = b, AB ∥ CD, height h) where ∠D is obtuse and the top side overhangs, verify Area = (1/2)h(a + b) using Approach 2 (drawing BG ∥ AD to split ABCD into parallelogram ABGD and triangle ∆BCG).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['BG ∥ AD makes ABGD a parallelogram of base a and height h (Area = a·h) and leaves ∆BCG with base GC = b − a and height h (Area = (1/2)(b − a)h); Total = ah + (1/2)bh − (1/2)ah = (1/2)h(a + b)', true],
                    ['Area = ah + bh = h(a + b)', false],
                    ['∆BCG has base b + a and height h', false],
                    ['Approach 2 only works for right-angled trapeziums', false],
                ],
                'solution' => "Step 1: Draw BG ∥ AD meeting DC (or DC extended) at G. Then ABGD is a parallelogram with base DG = AB = a and height h, so Area(ABGD) = a·h.\nStep 2: The remaining triangle ∆BCG has base GC = b − a and height h, so Area(∆BCG) = (1/2)(b − a)h.\nStep 3: Total Area = ah + (1/2)bh − (1/2)ah = (1/2)h(a + b).\nAnswer: BG ∥ AD makes ABGD a parallelogram of base a and height h (Area = a·h) and leaves ∆BCG with base GC = b − a and height h (Area = (1/2)(b − a)h); Total = ah + (1/2)bh − (1/2)ah = (1/2)h(a + b)",
            ],
            [
                'name' => '[Board S3] Q35. An equilateral triangle, two identical equilateral triangles, and a square all have side length s = 10 cm. Compare their areas using √3 ≈ 1.732 and explain why the square has the greatest area.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1 triangle ≈ 43.3 cm²; 2 triangles ≈ 86.6 cm²; Square = 100 cm²; Square has the greatest area because height of an equilateral triangle (5√3 ≈ 8.66 cm) is less than side 10 cm', true],
                    ['1 triangle = 50 cm²; 2 triangles = 100 cm²; Square = 100 cm²', false],
                    ['2 triangles ≈ 173.2 cm² > Square 100 cm²', false],
                    ['1 triangle ≈ 86.6 cm²; Square = 100 cm²', false],
                ],
                'solution' => "Step 1: Height of equilateral triangle = (√3/2) × 10 ≈ 8.66 cm.\nStep 2: Area of 1 triangle = (1/2) × 10 × 8.66 = 43.3 cm².\nStep 3: Area of 2 triangles = 2 × 43.3 = 86.6 cm².\nStep 4: Area of square = 10 × 10 = 100 cm² > 86.6 cm² because the altitude 8.66 cm < 10 cm.\nAnswer: 1 triangle ≈ 43.3 cm²; 2 triangles ≈ 86.6 cm²; Square = 100 cm²; Square has the greatest area because height of an equilateral triangle (5√3 ≈ 8.66 cm) is less than side 10 cm",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Minimum Perimeter Triangle Between Parallel Lines:\nLine l is parallel to base BC (BC = 8 cm), and vertex A can move anywhere along line l at height 6 cm above BC.\n(i) What happens to the area of ∆ABC as A moves along l?\n(ii) Where must A be placed on l to minimise the perimeter of ∆ABC?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Area stays constant at 24 cm²; (ii) On the perpendicular bisector of BC (making AB = AC)', true],
                    ['(i) Area increases as A moves right; (ii) Directly above B', false],
                    ['(i) Area is minimum when A is above the midpoint; (ii) Directly above C', false],
                    ['(i) Area stays constant at 48 cm²; (ii) Anywhere on l gives the same perimeter', false],
                ],
                'solution' => "Step 1: Base BC = 8 cm and height h = 6 cm remain fixed for all A on l, so Area = (1/2) × 8 × 6 = 24 cm² stays constant.\nStep 2: Reflecting C across l to C′ shows AB + AC = AB + AC′ is shortest when A lies on BC′, which places A on the perpendicular bisector of BC.\nAnswer: (i) Area stays constant at 24 cm²; (ii) On the perpendicular bisector of BC (making AB = AC)",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Crosspath in a Rectangular Plot:\nA rectangular garden plot measures 14 m × 12 m and has two perpendicular crosspaths, each of width 1.5 m, running parallel to its sides through the middle.\n(i) Find the area of each strip separately and the area of their overlap.\n(ii) Find the total area of the crosspath and the remaining lawn area.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 21 m², 18 m², overlap = 2.25 m²; (ii) Crosspath = 36.75 m², Remaining lawn = 131.25 m²', true],
                    ['(i) 21 m², 18 m², overlap = 2.25 m²; (ii) Crosspath = 39 m², Remaining lawn = 129 m²', false],
                    ['(i) 14 m², 12 m², overlap = 1.5 m²; (ii) Crosspath = 24.5 m², Remaining lawn = 143.5 m²', false],
                    ['(i) 21 m², 18 m², overlap = 4.5 m²; (ii) Crosspath = 34.5 m², Remaining lawn = 133.5 m²', false],
                ],
                'solution' => "Step 1: Horizontal strip = 14 × 1.5 = 21 m²; Vertical strip = 12 × 1.5 = 18 m²; Overlap = 1.5 × 1.5 = 2.25 m².\nStep 2: Crosspath area = 21 + 18 − 2.25 = 36.75 m².\nStep 3: Plot area = 14 × 12 = 168 m² ⇒ Remaining lawn = 168 − 36.75 = 131.25 m².\nAnswer: (i) 21 m², 18 m², overlap = 2.25 m²; (ii) Crosspath = 36.75 m², Remaining lawn = 131.25 m²",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — A4 Sheet & Tabletop Estimation:\nAn A4 sheet measures 21 cm × 29.7 cm. A student covers a rectangular study table completely using 8 non-overlapping A4 sheets.\n(i) What is the area of 1 A4 sheet (in cm²)?\n(ii) What is the area of the tabletop (in cm² and in m²)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 623.7 cm²; (ii) 4,989.6 cm² (0.49896 m²)', true],
                    ['(i) 623.7 cm²; (ii) 49.896 m²', false],
                    ['(i) 50.7 cm²; (ii) 405.6 cm²', false],
                    ['(i) 623.7 cm²; (ii) 4,989.6 m²', false],
                ],
                'solution' => "Step 1: 1 A4 sheet = 21 × 29.7 = 623.7 cm².\nStep 2: 8 sheets = 8 × 623.7 = 4,989.6 cm².\nStep 3: Since 1 m² = 10,000 cm², 4,989.6 ÷ 10,000 = 0.49896 m².\nAnswer: (i) 623.7 cm²; (ii) 4,989.6 cm² (0.49896 m²)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Area, Board Set-3',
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
