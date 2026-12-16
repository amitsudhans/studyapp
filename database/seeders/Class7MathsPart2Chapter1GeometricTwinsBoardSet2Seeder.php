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

class Class7MathsPart2Chapter1GeometricTwinsBoardSet2Seeder extends Seeder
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
            ['name' => 'Class 7', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part II - Chapter 1: Geometric Twins', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S2] Q1. Which symbol is used to denote congruence between two triangles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['≅', true],
                    ['∥', false],
                    ['⊥', false],
                    ['≠', false],
                ],
                'solution' => "Step 1: Recall the standard geometric notation for congruence.\nStep 2: Two congruent triangles ΔABC and ΔXYZ are written as ΔABC ≅ ΔXYZ.\nAnswer: ≅",
            ],
            [
                'name' => '[Board S2] Q2. If ΔPQR ≅ ΔLMN, which side equals PR?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['LN', true],
                    ['LM', false],
                    ['MN', false],
                    ['QM', false],
                ],
                'solution' => "Step 1: From ΔPQR ≅ ΔLMN, vertex correspondence is P ↔ L, Q ↔ M, R ↔ N.\nStep 2: Side PR joins the 1st and 3rd vertices, so it corresponds to LN.\nAnswer: LN",
            ],
            [
                'name' => '[Board S2] Q3. Two squares are congruent if they have the same:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Side length', true],
                    ['Colour', false],
                    ['Orientation', false],
                    ['Name', false],
                ],
                'solution' => "Step 1: Every square has four 90° angles and four equal sides.\nStep 2: Therefore, its size and shape are fixed solely by its side length.\nAnswer: Side length",
            ],
            [
                'name' => '[Board S2] Q4. In ΔABC and ΔDEF, BC = EF = 5 cm, ∠B = ∠E = 50°, and ∠C = ∠F = 30°. Which condition guarantees ΔABC ≅ ΔDEF?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ASA', true],
                    ['SAS', false],
                    ['SSS', false],
                    ['RHS', false],
                ],
                'solution' => "Step 1: Two angles (∠B = ∠E and ∠C = ∠F) and the side included between them (BC = EF) are equal.\nStep 2: This is the ASA (Angle–Side–Angle) congruence condition.\nAnswer: ASA",
            ],
            [
                'name' => '[Board S2] Q5. If ΔDFE and ΔDGE have DF = DG, FE = GE, and common side DE, which congruence statement is correct?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['ΔDFE ≅ ΔDGE', true],
                    ['ΔDFE ≅ ΔGED', false],
                    ['ΔDFE ≅ ΔEDG', false],
                    ['ΔDEF ≅ ΔGED', false],
                ],
                'solution' => "Step 1: Match equal sides: DF = DG, FE = GE, and DE = DE.\nStep 2: Thus vertex D maps to D, F maps to G, and E maps to E.\nStep 3: The correct congruence is ΔDFE ≅ ΔDGE (not ΔGED).\nAnswer: ΔDFE ≅ ΔDGE",
            ],
            [
                'name' => '[Board S2] Q6. Which of the following conditions does NOT guarantee congruence of two triangles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SSA', true],
                    ['AAS', false],
                    ['ASA', false],
                    ['SAS', false],
                ],
                'solution' => "Step 1: AAS, ASA, SAS, SSS, and RHS all guarantee triangle congruence.\nStep 2: SSA (two sides and a non-included angle) can produce two non-congruent triangles.\nAnswer: SSA",
            ],
            [
                'name' => '[Board S2] Q7. In an isosceles triangle PQR with PQ = PR, if ∠Q = 65°, what is ∠P?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50°', true],
                    ['65°', false],
                    ['115°', false],
                    ['55°', false],
                ],
                'solution' => "Step 1: Since PQ = PR, the angles opposite to them are equal: ∠R = ∠Q = 65°.\nStep 2: By the angle sum property, ∠P + 65° + 65° = 180°.\nStep 3: ∠P = 180° − 130° = 50°.\nAnswer: 50°",
            ],
            [
                'name' => '[Board S2] Q8. A triangle has sides 7 cm, 7 cm, and 7 cm. What is the measure of each of its angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60°', true],
                    ['70°', false],
                    ['45°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: A triangle with all three sides equal is an equilateral triangle.\nStep 2: All three angles of an equilateral triangle are equal, each measuring 180° ÷ 3 = 60°.\nAnswer: 60°",
            ],
            [
                'name' => '[Board S2] Q9. If ΔABC ≅ ΔPQR, AB = 5 cm, BC = 7 cm, and ∠C = 40°, then which of the following is true?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['PQ = 5 cm, QR = 7 cm, ∠R = 40°', true],
                    ['PR = 5 cm, PQ = 7 cm, ∠Q = 40°', false],
                    ['QR = 5 cm, PQ = 7 cm, ∠P = 40°', false],
                    ['PQ = 7 cm, QR = 5 cm, ∠R = 40°', false],
                ],
                'solution' => "Step 1: From ΔABC ≅ ΔPQR, A ↔ P, B ↔ Q, C ↔ R.\nStep 2: Thus PQ = AB = 5 cm, QR = BC = 7 cm, and ∠R = ∠C = 40°.\nAnswer: PQ = 5 cm, QR = 7 cm, ∠R = 40°",
            ],
            [
                'name' => '[Board S2] Q10. When two lines intersect, vertically opposite angles are always:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equal', true],
                    ['Complementary', false],
                    ['Supplementary', false],
                    ['Right angles', false],
                ],
                'solution' => "Step 1: Vertically opposite angles formed by two intersecting lines are always equal in measure.\nAnswer: Equal",
            ],
            [
                'name' => '[Board S2] Q11. How many correct ways are there to write the congruence between two congruent scalene triangles ΔHEN and ΔBIG?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['2', false],
                    ['3', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Given the fixed correspondence H ↔ B, E ↔ I, N ↔ G, we can order the three vertices of ΔHEN in 3 × 2 × 1 = 6 ways.\nStep 2: Matching the corresponding vertices of ΔBIG in the same order gives 6 valid congruence statements.\nAnswer: 6",
            ],
            [
                'name' => '[Board S2] Q12. In ΔABC and ΔDEF, ∠A = ∠D = 90°, BC = EF = 10 cm, and AB = DE = 6 cm. Which side is the hypotenuse in ΔABC?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['BC', true],
                    ['AB', false],
                    ['AC', false],
                    ['DE', false],
                ],
                'solution' => "Step 1: The hypotenuse is the side opposite to the 90° angle.\nStep 2: Since ∠A = 90°, the side opposite to vertex A is BC.\nAnswer: BC",
            ],
            [
                'name' => '[Board S2] Q13. Two congruent triangles have:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Equal area and equal perimeter', true],
                    ['Equal area but different perimeters', false],
                    ['Different areas and equal perimeters', false],
                    ['Only equal angles', false],
                ],
                'solution' => "Step 1: Congruent triangles are exact copies with identical side lengths and shapes.\nStep 2: Hence their perimeters and areas are both equal.\nAnswer: Equal area and equal perimeter",
            ],
            [
                'name' => '[Board S2] Q14. In ΔXYZ, if ∠X = ∠Y = ∠Z, then ΔXYZ is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An equilateral triangle', true],
                    ['A right-angled triangle', false],
                    ['An obtuse-angled triangle', false],
                    ['A scalene triangle', false],
                ],
                'solution' => "Step 1: If all three angles are equal, each angle is 180° ÷ 3 = 60°.\nStep 2: Sides opposite equal angles are equal, so all three sides are equal, making it equilateral.\nAnswer: An equilateral triangle",
            ],
            [
                'name' => '[Board S2] Q15. To check if two Y-shaped figures are congruent, we must check:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['All corresponding segment lengths and all angles between the branches', true],
                    ['Only the length of the vertical stem', false],
                    ['Only the angle between the top two branches', false],
                    ['Only the total length of all three segments', false],
                ],
                'solution' => "Step 1: A Y-shaped figure consists of three segments meeting at a point.\nStep 2: Both the lengths of all three segments and the angles between them must match for two Y-shaped figures to be congruent.\nAnswer: All corresponding segment lengths and all angles between the branches",
            ],
            [
                'name' => '[Board S2] Q16. Which real-life structure in Kolkata is highlighted in the chapter for showcasing congruent triangles in its truss design?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rabindra Setu (Howrah Bridge)', true],
                    ['Victoria Memorial', false],
                    ['Qutub Minar', false],
                    ['India Gate', false],
                ],
                'solution' => "Step 1: The chapter shows real-life congruent triangles in the Louvre Museum, Pyramid of Giza, dome and rangoli designs, and Rabindra Setu (Howrah Bridge).\nAnswer: Rabindra Setu (Howrah Bridge)",
            ],
            [
                'name' => '[Board S2] Q17. If ΔABC ≅ ΔDEF by AAS with ∠A = ∠D, ∠B = ∠E, and BC = EF, why does AAS guarantee congruence?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because the third angles ∠C and ∠F are automatically equal by the 180° angle sum, reducing it to ASA', true],
                    ['Because all sides are automatically equal', false],
                    ['Because ∠A + ∠B is always 90°', false],
                    ['Because AAS is a special case of SSA', false],
                ],
                'solution' => "Step 1: Since ∠A = ∠D and ∠B = ∠E, the third angles ∠C = 180° − (∠A + ∠B) and ∠F = 180° − (∠D + ∠E) are also equal.\nStep 2: With ∠B = ∠E, BC = EF, and ∠C = ∠F, the ASA condition holds.\nAnswer: Because the third angles ∠C and ∠F are automatically equal by the 180° angle sum, reducing it to ASA",
            ],
            [
                'name' => '[Board S2] Q18. If a rectangle has length 8 cm and breadth 5 cm, which of the following rectangles is congruent to it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A rectangle with breadth 8 cm and length 5 cm (rotated)', true],
                    ['A rectangle with length 10 cm and breadth 4 cm', false],
                    ['A square with side 6.5 cm', false],
                    ['A rectangle with length 8 cm and breadth 6 cm', false],
                ],
                'solution' => "Step 1: Congruence allows rotation.\nStep 2: A 5 cm × 8 cm rectangle rotated by 90° matches an 8 cm × 5 cm rectangle exactly.\nAnswer: A rectangle with breadth 8 cm and length 5 cm (rotated)",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): Two triangles with angles 40°, 60°, and 80° must be congruent. Reason (R): Congruent triangles always have equal corresponding angles.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: Check Assertion (A): AAA does not guarantee congruence because triangles with the same angles can be scaled to different sizes. So A is false.\nStep 2: Check Reason (R): If two triangles are congruent, their corresponding angles are indeed equal. So R is true.\nAnswer: A is false, but R is true.",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): In an equilateral triangle, all angles measure 60°. Reason (R): Angles opposite to equal sides of a triangle are equal.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Check Reason (R): Angles opposite to equal sides are equal — this is true.\nStep 2: Check Assertion (A): Since all three sides are equal, by R all three angles are equal, and summing to 180° makes each 60°. Thus A is true and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S2] Q21. State how you would check whether two given circles and two given rectangles are congruent.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Circles: equal radii (or diameters); Rectangles: equal lengths and equal breadths', true],
                    ['Circles: equal circumferences only; Rectangles: equal areas only', false],
                    ['Circles: same centre; Rectangles: same diagonal only', false],
                    ['Circles: equal chords; Rectangles: equal perimeters only', false],
                ],
                'solution' => "Step 1: Two circles are congruent if and only if they have the same radius (or diameter).\nStep 2: Two rectangles are congruent if and only if the length and breadth of one equal the length and breadth of the other.\nAnswer: Circles: equal radii (or diameters); Rectangles: equal lengths and equal breadths",
            ],
            [
                'name' => '[Board S2] Q22. List all 6 correct ways of expressing the congruence ΔHEN ≅ ΔBIG.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['ΔHEN≅ΔBIG, ΔHNE≅ΔBGI, ΔEHN≅ΔIBG, ΔENH≅ΔIGB, ΔNHE≅ΔGBI, ΔNEH≅ΔGIB', true],
                    ['ΔHEN≅ΔBIG, ΔHEN≅ΔBGI, ΔHEN≅ΔIBG, ΔHEN≅ΔIGB, ΔHEN≅ΔGBI, ΔHEN≅ΔGIB', false],
                    ['Only ΔHEN≅ΔBIG and ΔNEH≅ΔGIB are valid', false],
                    ['ΔHEN≅ΔBIG, ΔHNE≅ΔIBG, ΔEHN≅ΔBGI, ΔENH≅ΔGIB, ΔNHE≅ΔIGB, ΔNEH≅ΔGBI', false],
                ],
                'solution' => "Step 1: Keep the vertex correspondence H ↔ B, E ↔ I, N ↔ G fixed.\nStep 2: Permute (H, E, N) and apply the exact same permutation to (B, I, G):\nStep 3: (1) ΔHEN≅ΔBIG, (2) ΔHNE≅ΔBGI, (3) ΔEHN≅ΔIBG, (4) ΔENH≅ΔIGB, (5) ΔNHE≅ΔGBI, (6) ΔNEH≅ΔGIB.\nAnswer: ΔHEN≅ΔBIG, ΔHNE≅ΔBGI, ΔEHN≅ΔIBG, ΔENH≅ΔIGB, ΔNHE≅ΔGBI, ΔNEH≅ΔGIB",
            ],
            [
                'name' => '[Board S2] Q23. In ΔABC, AB = AC and ∠B = 55°. Find ∠C and ∠A.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠C = 55° and ∠A = 70°', true],
                    ['∠C = 55° and ∠A = 55°', false],
                    ['∠C = 70° and ∠A = 55°', false],
                    ['∠C = 65° and ∠A = 60°', false],
                ],
                'solution' => "Step 1: Since AB = AC, angles opposite equal sides are equal: ∠C = ∠B = 55°.\nStep 2: By the angle sum property: ∠A + 55° + 55° = 180°.\nStep 3: ∠A = 180° − 110° = 70°.\nAnswer: ∠C = 55° and ∠A = 70°",
            ],
            [
                'name' => '[Board S2] Q24. Check if ΔABC and ΔXYZ with AB = 5 cm, BC = 6 cm, ∠B = 60° and XY = 5 cm, YZ = 6 cm, ∠Y = 60° are congruent. State the condition.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, ΔABC ≅ ΔXYZ by SAS', true],
                    ['Yes, ΔABC ≅ ΔXYZ by ASA', false],
                    ['Yes, ΔABC ≅ ΔXZY by SAS', false],
                    ['No, not congruent', false],
                ],
                'solution' => "Step 1: AB = XY = 5 cm, BC = YZ = 6 cm.\nStep 2: The included angles are equal: ∠B = ∠Y = 60°.\nStep 3: Hence ΔABC ≅ ΔXYZ by the SAS condition.\nAnswer: Yes, ΔABC ≅ ΔXYZ by SAS",
            ],
            [
                'name' => '[Board S2] Q25. Why are ΔDFE and ΔGED NOT necessarily congruent when DF = DG and FE = GE (with common side DE)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because the correct vertex correspondence is ΔDFE ≅ ΔDGE, not ΔDFE ≅ ΔGED', true],
                    ['Because SSS does not apply here', false],
                    ['Because DE is not equal to itself', false],
                    ['Because DF and GE must be equal too', false],
                ],
                'solution' => "Step 1: By SSS, ΔDFE and ΔDGE are congruent because DF = DG, FE = GE, and DE = DE.\nStep 2: However, in ΔDFE ≅ ΔGED, D would correspond to G and E to D, requiring DF = GE and FE = ED, which need not hold.\nAnswer: Because the correct vertex correspondence is ΔDFE ≅ ΔDGE, not ΔDFE ≅ ΔGED",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S2] Q26. In a figure with base BC, ∠ABD = ∠DCA and ∠ACB = ∠DBC. Identify the congruent triangles and list all equal corresponding parts.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔABC ≅ ΔDCB by ASA; equal parts: AB = DC, AC = DB, ∠A = ∠D', true],
                    ['ΔABC ≅ ΔDBC by ASA; equal parts: AB = DB, AC = DC, ∠A = ∠D', false],
                    ['ΔABD ≅ ΔDCA by SSS; equal parts: AB = DC, AD = DA', false],
                    ['Not enough information for congruence', false],
                ],
                'solution' => "Step 1: Notice that ∠ABC = ∠ABD + ∠DBC and ∠DCB = ∠DCA + ∠ACB.\nStep 2: Since ∠ABD = ∠DCA and ∠DBC = ∠ACB, adding them gives ∠ABC = ∠DCB.\nStep 3: Now in ΔABC and ΔDCB: ∠ABC = ∠DCB, BC = CB (common side), and ∠ACB = ∠DBC.\nStep 4: By ASA, ΔABC ≅ ΔDCB, giving AB = DC, AC = DB, and ∠A = ∠D.\nAnswer: ΔABC ≅ ΔDCB by ASA; equal parts: AB = DC, AC = DB, ∠A = ∠D",
            ],
            [
                'name' => '[Board S2] Q27. Construct a plan to draw ΔPQR where QR = 4 cm, ∠Q = 90°, and hypotenuse PR = 5 cm, and explain why no non-congruent triangle can be formed.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw QR = 4 cm, line l ⊥ QR at Q, arc of radius 5 cm from R cuts l at P; any arc below QR gives a congruent reflection (RHS)', true],
                    ['Draw QR = 4 cm and cut two arcs of 5 cm from Q and R; this is SSS', false],
                    ['Two non-congruent triangles are formed above and below QR', false],
                    ['No triangle can be formed because 4 + 5 > 90', false],
                ],
                'solution' => "Step 1: Draw base QR = 4 cm and a perpendicular line l at Q (∠Q = 90°).\nStep 2: From R, draw an arc of radius 5 cm cutting line l at P above QR (and P' below QR).\nStep 3: Both ΔPQR and ΔP'QR are mirror images across QR and are congruent by RHS.\nAnswer: Draw QR = 4 cm, line l ⊥ QR at Q, arc of radius 5 cm from R cuts l at P; any arc below QR gives a congruent reflection (RHS)",
            ],
            [
                'name' => '[Board S2] Q28. Two triangles ΔABC and ΔPQR have AB = PQ = 6 cm, AC = PR = 4 cm, and ∠B = ∠Q = 30°. Explain why they need not be congruent.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['∠B and ∠Q are non-included angles (SSA), and an arc of 4 cm from A/P can cut the 30° ray at two distinct points', true],
                    ['Because 6 cm and 4 cm cannot form a triangle', false],
                    ['Because 30° is an acute angle', false],
                    ['They must be congruent by SAS', false],
                ],
                'solution' => "Step 1: Here ∠B is opposite to AC, not included between AB and AC (this is SSA).\nStep 2: Drawing base 6 cm and a 30° ray from B, an arc of radius 4 cm from A intersects the ray at two points (say C₁ and C₂).\nStep 3: ΔABC₁ (obtuse at C₁) and ΔABC₂ (acute at C₂) both satisfy the measurements but are not congruent.\nAnswer: ∠B and ∠Q are non-included angles (SSA), and an arc of 4 cm from A/P can cut the 30° ray at two distinct points",
            ],
            [
                'name' => '[Board S2] Q29. In ΔABC, AD is the perpendicular bisector of BC (AD ⊥ BC and BD = DC). Prove that ΔABC is isosceles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔADB ≅ ΔADC by SAS (BD=DC, ∠ADB=∠ADC=90°, AD=AD), so AB = AC', true],
                    ['ΔADB ≅ ΔADC by RHS without knowing AB = AC', false],
                    ['ΔADB ≅ ΔADC by AAA, so AB = AC', false],
                    ['ΔABC must be equilateral', false],
                ],
                'solution' => "Step 1: In ΔADB and ΔADC, BD = DC (since AD bisects BC).\nStep 2: ∠ADB = ∠ADC = 90° (since AD ⊥ BC).\nStep 3: AD = AD (common side).\nStep 4: By SAS, ΔADB ≅ ΔADC, so AB = AC, proving ΔABC is isosceles.\nAnswer: ΔADB ≅ ΔADC by SAS (BD=DC, ∠ADB=∠ADC=90°, AD=AD), so AB = AC",
            ],
            [
                'name' => '[Board S2] Q30. In ΔPQR, PQ = QR = 5 cm and ∠Q = 90°. Find ∠P and ∠R.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['∠P = 45° and ∠R = 45°', true],
                    ['∠P = 60° and ∠R = 30°', false],
                    ['∠P = 50° and ∠R = 40°', false],
                    ['∠P = 90° and ∠R = 45°', false],
                ],
                'solution' => "Step 1: Since PQ = QR, the angles opposite to them are equal: ∠R = ∠P.\nStep 2: By the angle sum property: ∠P + ∠Q + ∠R = 180°.\nStep 3: Substitute ∠Q = 90° and ∠R = ∠P: 2∠P + 90° = 180° ⇒ 2∠P = 90° ⇒ ∠P = 45°.\nStep 4: Thus ∠P = 45° and ∠R = 45°.\nAnswer: ∠P = 45° and ∠R = 45°",
            ],
            [
                'name' => '[Board S2] Q31. List all 5 sufficient conditions for congruence of two triangles and give one condition that is NOT sufficient.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sufficient: SSS, SAS, ASA, AAS, RHS; Not sufficient: AAA (or SSA)', true],
                    ['Sufficient: SSS, SAS, ASA, AAA, RHS; Not sufficient: AAS', false],
                    ['Sufficient: SSS, SSA, ASA, AAS, RHS; Not sufficient: SAS', false],
                    ['Sufficient: SSS, SAS, AAA, AAS; Not sufficient: RHS', false],
                ],
                'solution' => "Step 1: The five sufficient conditions are SSS, SAS, ASA, AAS, and RHS.\nStep 2: AAA (only fixes shape, not size) and SSA (can yield two non-congruent triangles) are NOT sufficient.\nAnswer: Sufficient: SSS, SAS, ASA, AAS, RHS; Not sufficient: AAA (or SSA)",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S2] Q32. Using the figure from Q6 of Figure it Out (corner C = 90°, right triangle with 34° and 56° at A, and isosceles triangles marked with single, double, and triple ticks), explain how congruence and isosceles properties help find missing angles.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Equal tick marks indicate equal sides (isosceles triangles have equal base angles), and congruent triangles have equal corresponding angles; combined with 180° angle sum, all missing angles follow', true],
                    ['All triangles in the figure are equilateral with 60° angles', false],
                    ['Only 90° angles exist in the figure', false],
                    ['Tick marks indicate parallel lines, not equal sides', false],
                ],
                'solution' => "Step 1: Single, double, and triple tick marks denote equal-length segments.\nStep 2: Wherever two sides of a triangle have the same tick mark, that triangle is isosceles, so its opposite base angles are equal.\nStep 3: Triangles sharing three pairs of equal tick-marked sides are congruent by SSS, so their corresponding angles match.\nStep 4: Using the 180° triangle angle-sum and 90° corner angles, every missing angle is uniquely determined.\nAnswer: Equal tick marks indicate equal sides (isosceles triangles have equal base angles), and congruent triangles have equal corresponding angles; combined with 180° angle sum, all missing angles follow",
            ],
            [
                'name' => '[Board S2] Q33. Prove that if two triangles ΔABC and ΔDEF have ∠A = ∠D, ∠B = ∠E, and AC = DF (AAS), then ΔABC ≅ ΔDEF.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Use ∠C = 180° − ∠A − ∠B = 180° − ∠D − ∠E = ∠F, then apply ASA on ∠A=∠D, AC=DF, ∠C=∠F', true],
                    ['Use AB = DE directly without angle sum', false],
                    ['Apply SSS directly since two angles are equal', false],
                    ['Apply RHS because ∠C = 90°', false],
                ],
                'solution' => "Step 1: Given ∠A = ∠D, ∠B = ∠E, and AC = DF.\nStep 2: By angle sum property of ΔABC, ∠C = 180° − (∠A + ∠B).\nStep 3: By angle sum property of ΔDEF, ∠F = 180° − (∠D + ∠E).\nStep 4: Since ∠A = ∠D and ∠B = ∠E, we get ∠C = ∠F.\nStep 5: Now ∠A = ∠D, AC = DF, and ∠C = ∠F satisfy the ASA condition, proving ΔABC ≅ ΔDEF.\nAnswer: Use ∠C = 180° − ∠A − ∠B = 180° − ∠D − ∠E = ∠F, then apply ASA on ∠A=∠D, AC=DF, ∠C=∠F",
            ],
            [
                'name' => '[Board S2] Q34. In ΔABC, AB = AC = 10 cm and AD is the altitude from A to BC. If BD = 6 cm, find CD and prove ΔADB ≅ ΔADC. Also find the perimeter of ΔABC.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['CD = 6 cm; ΔADB ≅ ΔADC by RHS; perimeter = 32 cm', true],
                    ['CD = 10 cm; ΔADB ≅ ΔADC by SAS; perimeter = 36 cm', false],
                    ['CD = 6 cm; ΔADB ≅ ΔADC by ASA; perimeter = 26 cm', false],
                    ['CD = 8 cm; ΔADB ≅ ΔADC by RHS; perimeter = 34 cm', false],
                ],
                'solution' => "Step 1: In right triangles ΔADB and ΔADC, ∠ADB = ∠ADC = 90°, hypotenuse AB = AC = 10 cm, and AD = AD (common).\nStep 2: By RHS, ΔADB ≅ ΔADC.\nStep 3: Therefore, corresponding sides BD and CD are equal: CD = BD = 6 cm.\nStep 4: Total base BC = BD + CD = 6 + 6 = 12 cm.\nStep 5: Perimeter of ΔABC = AB + AC + BC = 10 + 10 + 12 = 32 cm.\nAnswer: CD = 6 cm; ΔADB ≅ ΔADC by RHS; perimeter = 32 cm",
            ],
            [
                'name' => '[Board S2] Q35. Explain why in a 5 × 5 grid with the centre square removed, the remaining 24 white squares can be partitioned into 6 congruent L-shaped tetrominoes, and verify why congruence holds.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['24 ÷ 6 = 4 squares each; 6 L-tetrominoes (each 4 squares) can be rotated/flipped to tile the 24 white squares identically', true],
                    ['Each part has 5 squares and is a 1 × 5 strip', false],
                    ['Only 4 congruent parts can ever be made from 24 squares', false],
                    ['Congruent parts cannot be rotated to fit', false],
                ],
                'solution' => "Step 1: Total white squares = 25 − 1 = 24.\nStep 2: Dividing 24 squares into 6 congruent regions means each region must have 24 ÷ 6 = 4 unit squares.\nStep 3: Each L-tetromino has 4 unit squares arranged in an identical L-shape (3 in a line + 1 at an end).\nStep 4: Since congruent figures may be rotated or flipped, 6 identical L-tetrominoes fit around the removed centre square to cover all 24 white squares.\nAnswer: 24 ÷ 6 = 4 squares each; 6 L-tetrominoes (each 4 squares) can be rotated/flipped to tile the 24 white squares identically",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S2] Q36. Case Study (Signboard Replication): A traffic worker needs to replicate an L/V-shaped signboard symbol XYZ where XY = 4 cm, YZ = 8 cm, and ∠XYZ = 80°. (a) Which congruence criterion ensures the new board matches the original? (b) If XY = 4 cm and YZ = 8 cm are kept same, what happens if ∠XYZ is changed to 100°?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) SAS; (b) The new figure is NOT congruent to the original', true],
                    ['(a) SSS; (b) It remains congruent because side lengths are unchanged', false],
                    ['(a) AAA; (b) Only the area changes, shape stays congruent', false],
                    ['(a) RHS; (b) It stays congruent after rotation', false],
                ],
                'solution' => "Step 1: (a) Two arm lengths (XY, YZ) and the included angle (∠XYZ) fix the figure uniquely, matching the SAS condition.\nStep 2: (b) Changing ∠XYZ from 80° to 100° changes the opening between the arms, so the figures cannot be superimposed and are NOT congruent.\nAnswer: (a) SAS; (b) The new figure is NOT congruent to the original",
            ],
            [
                'name' => '[Board S2] Q37. Case Study (Bridge Truss Engineering): The Howrah Bridge (Rabindra Setu) uses steel triangles in its truss. Suppose two adjacent triangular bays ΔABC and ΔDEF have AB = DE = 12 m, BC = EF = 10 m, and AC = DF = 8 m. (a) Which condition proves they are congruent? (b) If ∠A = 55° and ∠B = 45°, find ∠F.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) SSS; (b) ∠F = 80°', true],
                    ['(a) SAS; (b) ∠F = 55°', false],
                    ['(a) SSS; (b) ∠F = 45°', false],
                    ['(a) ASA; (b) ∠F = 80°', false],
                ],
                'solution' => "Step 1: (a) All three pairs of corresponding sides are equal, so ΔABC ≅ ΔDEF by SSS.\nStep 2: (b) In ΔABC, ∠C = 180° − (55° + 45°) = 80°.\nStep 3: Since ΔABC ≅ ΔDEF, corresponding angle ∠F = ∠C = 80°.\nAnswer: (a) SSS; (b) ∠F = 80°",
            ],
            [
                'name' => '[Board S2] Q38. Case Study (Park Gate Bracing): A rectangular park gate ABCD has a diagonal brace BD. If AB = 3 m, AD = 4 m, and BD = 5 m, (a) prove ΔABD ≅ ΔCDB, and (b) find the perimeter of ΔCDB.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) ΔABD ≅ ΔCDB by SSS (or RHS); (b) 12 m', true],
                    ['(a) ΔABD ≅ ΔCBD by SSS; (b) 12 m', false],
                    ['(a) ΔABD ≅ ΔCDB by AAA; (b) 14 m', false],
                    ['(a) ΔABD ≅ ΔCDB by SSS; (b) 10 m', false],
                ],
                'solution' => "Step 1: (a) In rectangle ABCD, CD = AB = 3 m, CB = AD = 4 m, and BD = DB = 5 m.\nStep 2: Thus ΔABD ≅ ΔCDB by SSS (and also by RHS since ∠A = ∠C = 90°).\nStep 3: (b) Perimeter of ΔCDB = CD + CB + BD = 3 + 4 + 5 = 12 m.\nAnswer: (a) ΔABD ≅ ΔCDB by SSS (or RHS); (b) 12 m",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Geometric Twins, Board Set-2',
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
