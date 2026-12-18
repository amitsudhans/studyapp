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

class Class8MathsChapter4QuadrilateralsBoardSet2Seeder extends Seeder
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
            ['name' => 'Chapter 4: Quadrilaterals', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S2] Q1. Which of the following figures is NOT a quadrilateral?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A 4-sided closed figure with one curved edge', true],
                    ['A square', false],
                    ['A concave four-sided polygon with straight edges', false],
                    ['A trapezium', false],
                ],
                'solution' => "Step 1: A quadrilateral must be a closed figure bounded by four straight line segments.\nStep 2: Figures with curved edges are not quadrilaterals.\nAnswer: A 4-sided closed figure with one curved edge",
            ],
            [
                'name' => '[Board S2] Q2. What does "bisecting" a line segment or angle mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Dividing it into two equal parts', true],
                    ['Doubling its length', false],
                    ['Making it perpendicular to another line', false],
                    ['Dividing it into three equal parts', false],
                ],
                'solution' => "Step 1: Bisecting a quantity means dividing it into two equal parts.\nAnswer: Dividing it into two equal parts",
            ],
            [
                'name' => '[Board S2] Q3. In Deduction 1, which congruence rule proves that the diagonals AC and BD of rectangle ABCD are equal?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SAS (ΔADC ≅ ΔDAB)', true],
                    ['SSS (ΔADC ≅ ΔDAB)', false],
                    ['AAS (ΔAOB ≅ ΔCOD)', false],
                    ['ASA (ΔAOE ≅ ΔYOS)', false],
                ],
                'solution' => "Step 1: AB = CD, ∠BAD = ∠CDA = 90°, and AD is common.\nStep 2: By SAS congruence, ΔADC ≅ ΔDAB, so AC = BD.\nAnswer: SAS (ΔADC ≅ ΔDAB)",
            ],
            [
                'name' => '[Board S2] Q4. What is a "conjecture" in geometry?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A statement we are confident about from observation, but have not yet proved for all cases', true],
                    ['A proven theorem', false],
                    ['A false statement', false],
                    ['A measurement error', false],
                ],
                'solution' => "Step 1: Observing examples gives a conjecture — a statement we believe is true, which still requires a deductive proof to hold for all cases.\nAnswer: A statement we are confident about from observation, but have not yet proved for all cases",
            ],
            [
                'name' => '[Board S2] Q5. If a quadrilateral has all four angles equal, what must each angle measure and what shape is it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90° each; Rectangle', true],
                    ['60° each; Rhombus', false],
                    ['90° each; Trapezium (non-parallelogram)', false],
                    ['120° each; Parallelogram', false],
                ],
                'solution' => "Step 1: Sum of angles = 360°; 360° ÷ 4 = 90°.\nStep 2: A quadrilateral with all angles 90° is a rectangle.\nAnswer: 90° each; Rectangle",
            ],
            [
                'name' => '[Board S2] Q6. Which congruence rule is used in Deduction 5 to prove that the diagonals of a square bisect each other at 90° (ΔBOA ≅ ΔBOC)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['SSS', true],
                    ['AAS', false],
                    ['ASA', false],
                    ['RHS', false],
                ],
                'solution' => "Step 1: BA = BC (sides of square), OA = OC (diagonals bisect), and BO is common.\nStep 2: By SSS congruence, ΔBOA ≅ ΔBOC, so ∠BOA = ∠BOC = 90°.\nAnswer: SSS",
            ],
            [
                'name' => '[Board S2] Q7. In rectangle PQRS with diagonals meeting at O, if ∠QOR = 110°, what is ∠ORS?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['55°', true],
                    ['35°', false],
                    ['70°', false],
                    ['110°', false],
                ],
                'solution' => "Step 1: ∠ROS = 180° − 110° = 70°.\nStep 2: In isosceles ΔROS (OR = OS), ∠ORS = (180° − 70°)/2 = 55°.\nAnswer: 55°",
            ],
            [
                'name' => '[Board S2] Q8. Two equal sticks AB and CD are joined at their midpoints O, and a thread goes from A to C to B. What is ∠ACB?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['45°', false],
                    ['120°', false],
                ],
                'solution' => "Step 1: Since AB and CD are equal and bisect each other at O, ACBD is a rectangle.\nStep 2: Every corner of a rectangle is 90°, so ∠ACB = 90°.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S2] Q9. In parallelogram PQRS, if ∠P = 110°, find ∠Q and ∠R.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠Q = 70°, ∠R = 110°', true],
                    ['∠Q = 110°, ∠R = 70°', false],
                    ['∠Q = 70°, ∠R = 70°', false],
                    ['∠Q = 80°, ∠R = 100°', false],
                ],
                'solution' => "Step 1: Adjacent angles add to 180°: ∠Q = 180° − 110° = 70°.\nStep 2: Opposite angles are equal: ∠R = ∠P = 110°.\nAnswer: ∠Q = 70°, ∠R = 110°",
            ],
            [
                'name' => '[Board S2] Q10. Are the diagonals of a parallelogram always equal in length?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, they bisect each other but need not be equal', true],
                    ['Yes, always equal', false],
                    ['No, and they never bisect each other', false],
                    ['Yes, and they always meet at 90°', false],
                ],
                'solution' => "Step 1: Diagonals of a parallelogram always bisect each other, but they are equal only when the parallelogram is a rectangle.\nAnswer: No, they bisect each other but need not be equal",
            ],
            [
                'name' => '[Board S2] Q11. In rhombus GAME, diagonal AE forms four angles a, b, c, d with the four sides. Which relation is true?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a = b = c = d', true],
                    ['a + b = 90° always', false],
                    ['a = 2b', false],
                    ['a ≠ d', false],
                ],
                'solution' => "Step 1: In isosceles ΔGAE and ΔMAE, ΔGAE ≅ ΔMAE (SSS), so a = b = c = d.\nAnswer: a = b = c = d",
            ],
            [
                'name' => '[Board S2] Q12. In rhombus AEIO, diagonal OE makes ∠AEO = 20° with side AE. Find ∠A and ∠I.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠A = 140°, ∠I = 140°', true],
                    ['∠A = 40°, ∠I = 40°', false],
                    ['∠A = 160°, ∠I = 160°', false],
                    ['∠A = 120°, ∠I = 120°', false],
                ],
                'solution' => "Step 1: Diagonal OE bisects ∠AEI, so ∠AEI = 20° + 20° = 40°.\nStep 2: Adjacent angles add to 180°, so ∠A = 180° − 40° = 140°, and ∠I = ∠A = 140°.\nAnswer: ∠A = 140°, ∠I = 140°",
            ],
            [
                'name' => '[Board S2] Q13. On a geoboard, two rubber bands of equal length are placed perpendicular to each other at their midpoints and their ends are joined. What quadrilateral is formed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square', true],
                    ['Non-square rhombus', false],
                    ['Non-square rectangle', false],
                    ['Kite (non-rhombus)', false],
                ],
                'solution' => "Step 1: Equal diagonals bisecting each other at 90° always form a square.\nAnswer: Square",
            ],
            [
                'name' => '[Board S2] Q14. Joining two identical equilateral triangles of side 8 cm along a side produces a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Rhombus', true],
                    ['Square', false],
                    ['Rectangle', false],
                    ['Trapezium (non-parallelogram)', false],
                ],
                'solution' => "Step 1: All four outer edges are 8 cm each, so the quadrilateral is a rhombus.\nAnswer: Rhombus",
            ],
            [
                'name' => '[Board S2] Q15. Joining two scalene triangles of sides 6 cm, 9 cm, and 12 cm along their 12 cm side with equal sides adjacent (6 next to 6, 9 next to 9) produces a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Kite', true],
                    ['Rhombus', false],
                    ['Rectangle', false],
                    ['Square', false],
                ],
                'solution' => "Step 1: Adjacent pairs of sides are equal (6 cm = 6 cm and 9 cm = 9 cm), which defines a kite.\nAnswer: Kite",
            ],
            [
                'name' => '[Board S2] Q16. A quadrilateral with at least one pair of parallel opposite sides is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Trapezium', true],
                    ['Kite', false],
                    ['Rhombus', false],
                    ['Square', false],
                ],
                'solution' => "Step 1: By definition, a trapezium has at least one pair of parallel opposite sides.\nAnswer: Trapezium",
            ],
            [
                'name' => '[Board S2] Q17. Which statement correctly describes the relationship between kites and rhombuses?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Every rhombus is a kite, whereas a kite need not be a rhombus', true],
                    ['Every kite is a rhombus, whereas a rhombus need not be a kite', false],
                    ['Kites and rhombuses have nothing in common', false],
                    ['Every kite is a square', false],
                ],
                'solution' => "Step 1: A rhombus has all four sides equal, so both adjacent pairs are equal (it is a kite).\nStep 2: A kite can have 6, 6, 9, 9 sides, so it need not be a rhombus.\nAnswer: Every rhombus is a kite, whereas a kite need not be a rhombus",
            ],
            [
                'name' => '[Board S2] Q18. What is the relationship between a square and a kite?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Every square is a kite', true],
                    ['Every kite is a square', false],
                    ['No square is a kite', false],
                    ['Only rectangles are kites', false],
                ],
                'solution' => "Step 1: A square has all four sides equal, so it is a rhombus and therefore also a kite.\nAnswer: Every square is a kite",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): Every rectangle is a trapezium. Reason (R): A trapezium is a quadrilateral with at least one pair of parallel opposite sides, and a rectangle has two pairs of parallel opposite sides.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', true],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', false],
                ],
                'solution' => "Step 1: A trapezium requires at least one pair of parallel opposite sides.\nStep 2: A rectangle has two pairs of parallel opposite sides, so it satisfies the definition of a trapezium.\nAnswer: Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): Every isosceles trapezium is a parallelogram. Reason (R): In an isosceles trapezium, the non-parallel sides have equal lengths.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both Assertion (A) and Reason (R) are true and Reason (R) is the correct explanation of Assertion (A).', false],
                    ['Both Assertion (A) and Reason (R) are true but Reason (R) is not the correct explanation of Assertion (A).', false],
                    ['Assertion (A) is true but Reason (R) is false.', false],
                    ['Assertion (A) is false but Reason (R) is true.', true],
                ],
                'solution' => "Step 1: In an isosceles trapezium, the two equal sides are non-parallel, so it is NOT a parallelogram (Assertion A is false).\nStep 2: Reason (R) correctly defines an isosceles trapezium (true).\nAnswer: Assertion (A) is false but Reason (R) is true.",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. In rectangle ABCD, if ∠CAB = 30°, find ∠BDC and ∠ADB.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠BDC = 30° and ∠ADB = 60°', true],
                    ['∠BDC = 60° and ∠ADB = 30°', false],
                    ['∠BDC = 30° and ∠ADB = 30°', false],
                    ['∠BDC = 45° and ∠ADB = 45°', false],
                ],
                'solution' => "Step 1: Since AB || DC, alternate angle ∠ACD = ∠CAB = 30°.\nStep 2: In isosceles ΔDOC (OD = OC), ∠BDC = ∠ACD = 30°.\nStep 3: Since ∠ADC = 90°, ∠ADB = 90° − 30° = 60°.\nAnswer: ∠BDC = 30° and ∠ADB = 60°",
            ],
            [
                'name' => '[Board S2] Q22. In parallelogram PQRS, ∠P = 110°. Find ∠Q, ∠R, and ∠S.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠Q = 70°, ∠R = 110°, ∠S = 70°', true],
                    ['∠Q = 110°, ∠R = 70°, ∠S = 70°', false],
                    ['∠Q = 70°, ∠R = 70°, ∠S = 110°', false],
                    ['∠Q = 80°, ∠R = 110°, ∠S = 80°', false],
                ],
                'solution' => "Step 1: ∠Q = 180° − 110° = 70° (adjacent angles).\nStep 2: ∠R = ∠P = 110° and ∠S = ∠Q = 70° (opposite angles).\nAnswer: ∠Q = 70°, ∠R = 110°, ∠S = 70°",
            ],
            [
                'name' => '[Board S2] Q23. Find all the sides and angles of the quadrilateral formed by joining two equilateral triangles of side 4 cm.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['All 4 sides = 4 cm; angles = 60°, 120°, 60°, 120°', true],
                    ['All 4 sides = 4 cm; angles = 90°, 90°, 90°, 90°', false],
                    ['Sides = 4 cm, 8 cm, 4 cm, 8 cm; angles = 60°, 120°, 60°, 120°', false],
                    ['All 4 sides = 8 cm; angles = 60°, 120°, 60°, 120°', false],
                ],
                'solution' => "Step 1: Each outer side equals 4 cm (rhombus).\nStep 2: Two opposite angles are 60°, and the other two are 60° + 60° = 120°.\nAnswer: All 4 sides = 4 cm; angles = 60°, 120°, 60°, 120°",
            ],
            [
                'name' => '[Board S2] Q24. Why is it wrong to write ΔABD ≅ ΔCBD in Deduction 7 for parallelogram ABCD?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because vertex A corresponds to C, B corresponds to D, and D corresponds to B — so the correct order is ΔABD ≅ ΔCDB.', true],
                    ['Because ΔABD and ΔCBD are not congruent at all.', false],
                    ['Because AB = CB in every parallelogram.', false],
                    ['Because BD is not a common side.', false],
                ],
                'solution' => "Step 1: In congruence notation, corresponding vertices must match in order.\nStep 2: Here ∠A = ∠C, ∠ABD = ∠CDB (alternate angles), and ∠ADB = ∠CBD, so ΔABD ≅ ΔCDB (not ΔCBD).\nAnswer: Because vertex A corresponds to C, B corresponds to D, and D corresponds to B — so the correct order is ΔABD ≅ ΔCDB.",
            ],
            [
                'name' => '[Board S2] Q25. In trapezium PQRS with PQ || SR, ∠P = 135° and ∠Q = 105°. Find ∠R and ∠S.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠R = 75° and ∠S = 45°', true],
                    ['∠R = 45° and ∠S = 75°', false],
                    ['∠R = 105° and ∠S = 135°', false],
                    ['∠R = 85° and ∠S = 55°', false],
                ],
                'solution' => "Step 1: ∠R = 180° − 105° = 75°.\nStep 2: ∠S = 180° − 135° = 45°.\nAnswer: ∠R = 75° and ∠S = 45°",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. Describe the steps to construct a square with a diagonal of length 6 cm without using a protractor.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw AB = 6 cm, construct its perpendicular bisector using a compass at midpoint O, mark OC = OD = 3 cm on it, and join AC, BC, BD, AD.', true],
                    ['Draw AB = 6 cm and mark OC = OD = 6 cm at any angle.', false],
                    ['Draw AB = 6 cm and measure 90° with a protractor.', false],
                    ['Draw AB = 3 cm and mark OC = OD = 6 cm.', false],
                ],
                'solution' => "Step 1: Draw line segment AB = 6 cm.\nStep 2: Construct the perpendicular bisector of AB using a compass to find midpoint O and a 90° line.\nStep 3: Cut arcs OC = OD = 3 cm on both sides of O along the perpendicular bisector.\nStep 4: Join AC, BC, BD, and AD to get square ACBD.\nAnswer: Draw AB = 6 cm, construct its perpendicular bisector using a compass at midpoint O, mark OC = OD = 3 cm on it, and join AC, BC, BD, AD.",
            ],
            [
                'name' => '[Board S2] Q27. Describe how to construct a kite whose diagonals have lengths 6 cm and 8 cm.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw PQ = 6 cm, draw its perpendicular bisector cutting PQ at T, mark R and S on the bisector with RS = 8 cm (e.g. RT ≠ TS), and join PR, RQ, QS, PS.', true],
                    ['Draw PQ = 6 cm and RS = 8 cm bisecting each other at 60°.', false],
                    ['Draw PQ = 6 cm and RS = 8 cm parallel to each other.', false],
                    ['Both diagonals of a kite must bisect each other equally (4 cm and 4 cm).', false],
                ],
                'solution' => "Step 1: Draw one diagonal PQ = 6 cm.\nStep 2: Construct its perpendicular bisector, meeting PQ at midpoint T.\nStep 3: On the perpendicular bisector, choose R and S so that RS = 8 cm (with RT ≠ TS for a non-rhombus kite).\nStep 4: Join PR, RQ, QS, and PS to form kite PRQS.\nAnswer: Draw PQ = 6 cm, draw its perpendicular bisector cutting PQ at T, mark R and S on the bisector with RS = 8 cm (e.g. RT ≠ TS), and join PR, RQ, QS, PS.",
            ],
            [
                'name' => '[Board S2] Q28. In rhombus ABCD, ∠A = 50°. Using Deduction 9 (diagonal BD), find the angles of ΔADB and all four angles of rhombus ABCD.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔADB has angles 50°, 65°, 65°; rhombus angles are 50°, 130°, 50°, 130°', true],
                    ['ΔADB has angles 50°, 50°, 80°; rhombus angles are 50°, 130°, 50°, 130°', false],
                    ['ΔADB has angles 60°, 60°, 60°; rhombus angles are 60°, 120°, 60°, 120°', false],
                    ['ΔADB has angles 50°, 65°, 65°; rhombus angles are 65°, 115°, 65°, 115°', false],
                ],
                'solution' => "Step 1: Since AB = AD, ΔADB is isosceles with base angles a: a + a + 50° = 180° -> 2a = 130° -> a = 65°.\nStep 2: Diagonal BD bisects ∠B and ∠D, so ∠B = ∠D = 65° + 65° = 130°.\nStep 3: Opposite angle ∠C = ∠A = 50°.\nAnswer: ΔADB has angles 50°, 65°, 65°; rhombus angles are 50°, 130°, 50°, 130°",
            ],
            [
                'name' => '[Board S2] Q29. Prove Deduction 10: the diagonals of rhombus GAME intersect at 90°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['ΔGEO ≅ ΔMEO by SSS (GE=ME, GO=MO, EO common) -> ∠GOE = ∠MOE = 180°/2 = 90°.', true],
                    ['ΔGEO ≅ ΔMEO by AAS because ∠G = 90°.', false],
                    ['Diagonals of a rhombus are equal, so they meet at 90°.', false],
                    ['By linear pair, ∠GOE + ∠MOE = 90°.', false],
                ],
                'solution' => "Step 1: Since GAME is a rhombus (hence a parallelogram), diagonals bisect each other: GO = MO.\nStep 2: Also GE = ME (equal sides of rhombus) and EO is common.\nStep 3: By SSS, ΔGEO ≅ ΔMEO, so ∠GOE = ∠MOE.\nStep 4: Since they form a linear pair (180°), each is 90°.\nAnswer: ΔGEO ≅ ΔMEO by SSS (GE=ME, GO=MO, EO common) -> ∠GOE = ∠MOE = 180°/2 = 90°.",
            ],
            [
                'name' => '[Board S2] Q30. In overlapping rectangles PAIR and RODS (PR = 5 cm, RS = 5 cm, ∠IRO = 30°), find ∠IOD.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: In rectangle PAIR, ∠AIR = 90° and ∠PRI = 90°.\nStep 2: In right ΔROI, ∠ROI = 90° − 30° = 60°.\nStep 3: In rectangle RODS, ∠ROD = 90°, so ∠IOD = ∠ROD − ∠ROI = 90° − 60° = 30°.\nAnswer: 30°",
            ],
            [
                'name' => '[Board S2] Q31. List four properties of a rectangle and the one extra property that distinguishes a square from a general rectangle.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Rectangle: all angles 90°, opposite sides equal, opposite sides parallel, diagonals equal & bisect; Square also has all sides equal (diagonals perpendicular & bisect vertex angles).', true],
                    ['Rectangle: diagonals perpendicular; Square: diagonals unequal.', false],
                    ['Rectangle: all sides equal; Square: opposite sides unequal.', false],
                    ['Rectangle has 3 right angles; Square has 4.', false],
                ],
                'solution' => "Step 1: Rectangle properties: (1) all angles 90°, (2) opposite sides equal, (3) opposite sides parallel, (4) diagonals equal and bisect each other.\nStep 2: A square additionally has all four sides equal (which also makes its diagonals intersect at 90° and bisect its 90° angles).\nAnswer: Rectangle: all angles 90°, opposite sides equal, opposite sides parallel, diagonals equal & bisect; Square also has all sides equal (diagonals perpendicular & bisect vertex angles).",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. Using Deduction 1 and Deduction 2, prove both properties of the diagonals of rectangle ABCD: (i) AC = BD, and (ii) OA = OC and OB = OD.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) ΔADC ≅ ΔDAB (SAS) gives AC = BD; (ii) ∠1 = ∠2 = 90° − ∠3 gives ΔAOB ≅ ΔCOD (AAS) -> OA = OC, OB = OD.', true],
                    ['(i) ΔADC ≅ ΔDAB (SSS); (ii) ΔAOB ≅ ΔCOD (SSS).', false],
                    ['(i) AC = BD because opposite sides are parallel; (ii) diagonals meet at 90°.', false],
                    ['(i) ΔADC ≅ ΔBCD (SAS); (ii) ΔAOB ≅ ΔAOD (SAS).', false],
                ],
                'solution' => "Step 1: In ΔADC and ΔDAB: AB = CD, ∠BAD = ∠CDA = 90°, AD is common -> ΔADC ≅ ΔDAB (SAS), so AC = BD.\nStep 2: For intersection O: ∠3 + ∠1 = 90° (at ∠B) and ∠3 + ∠2 = 90° (in ΔBCD), so ∠1 = ∠2.\nStep 3: With ∠AOB = ∠COD (vertically opposite), ∠1 = ∠2, and AB = CD -> ΔAOB ≅ ΔCOD (AAS).\nStep 4: Hence OA = OC and OB = OD.\nAnswer: (i) ΔADC ≅ ΔDAB (SAS) gives AC = BD; (ii) ∠1 = ∠2 = 90° − ∠3 gives ΔAOB ≅ ΔCOD (AAS) -> OA = OC, OB = OD.",
            ],
            [
                'name' => '[Board S2] Q33. Prove Deduction 6 and Deduction 7 for parallelogram ABCD: (i) adjacent angles sum to 180° and opposite angles are equal; (ii) opposite sides are equal.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) AB || CD & AD || BC -> same-side interior angles sum to 180°, forcing opposite angles equal (x, 180°−x, x, 180°−x); (ii) ΔABD ≅ ΔCDB (AAS) -> AD = CB, AB = CD.', true],
                    ['(i) Opposite angles are 90° each; (ii) ΔABD ≅ ΔCBD (SSS).', false],
                    ['(i) Adjacent angles are equal; (ii) diagonals are equal.', false],
                    ['(i) Opposite angles sum to 180°; (ii) ΔABD ≅ ΔCDB (RHS).', false],
                ],
                'solution' => "Step 1: Since AB || CD and AD is a transversal, ∠A + ∠D = 180°. Similarly ∠A + ∠B = 180°, ∠C + ∠D = 180°, ∠B + ∠C = 180°.\nStep 2: If ∠P = x, then ∠R = 180° − x and ∠A = 180° − (180° − x) = x, proving opposite angles are equal.\nStep 3: Join diagonal BD. In ΔABD and ΔCDB: opposite angles ∠A = ∠C, alternate angles ∠ADB = ∠CBD, and BD is common -> ΔABD ≅ ΔCDB (AAS).\nStep 4: Therefore AD = CB and AB = CD.\nAnswer: (i) AB || CD & AD || BC -> same-side interior angles sum to 180°, forcing opposite angles equal (x, 180°−x, x, 180°−x); (ii) ΔABD ≅ ΔCDB (AAS) -> AD = CB, AB = CD.",
            ],
            [
                'name' => '[Board S2] Q34. In Figure it Out (p. 94, Q1), find all 6 remaining angles in rectangle ABCD (∠CAB = 30°) and all 9 remaining angles in rectangle PQRS (∠QOR = 110°).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['ABCD: ∠ABD=∠BDC=∠ACD=30°, ∠CAD=∠ADB=∠ACB=60°; PQRS: ∠POS=110°, ∠QOP=∠ROS=70°, ∠OQR=∠ORQ=35°, ∠OQP=∠OPQ=∠ORS=∠OSR=55°.', true],
                    ['ABCD: all 45°; PQRS: ∠POS=70°, ∠OQR=55°.', false],
                    ['ABCD: ∠ABD=60°, ∠CAD=30°; PQRS: ∠POS=110°, ∠OQR=45°.', false],
                    ['ABCD: ∠BDC=60°, ∠ACB=30°; PQRS: ∠QOP=110°, ∠OQP=35°.', false],
                ],
                'solution' => "Step 1: In ABCD: ∠ABD = ∠CAB = 30°; ∠CAD = 90° − 30° = 60°; ∠ADB = ∠CAD = 60°; ∠BDC = 90° − 60° = 30°; ∠ACD = 30°; ∠ACB = 60°.\nStep 2: In PQRS: ∠POS = 110°; ∠QOP = ∠ROS = 70°; ∠OQR = ∠ORQ = (180°−110°)/2 = 35°; ∠OQP = ∠OPQ = ∠ORS = ∠OSR = 90° − 35° = 55°.\nAnswer: ABCD: ∠ABD=∠BDC=∠ACD=30°, ∠CAD=∠ADB=∠ACB=60°; PQRS: ∠POS=110°, ∠QOP=∠ROS=70°, ∠OQR=∠ORQ=35°, ∠OQP=∠OPQ=∠ORS=∠OSR=55°.",
            ],
            [
                'name' => '[Board S2] Q35. State all six properties of a rhombus and explain how a rhombus differs from (a) a general parallelogram and (b) a square.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Rhombus: 4 equal sides, opposite sides parallel, adj angles=180°, opp angles equal, diagonals bisect each other at 90° & bisect angles; differs from parallelogram by equal sides/perpendicular diagonals, and from square by not requiring 90° vertex angles.', true],
                    ['Rhombus has 90° vertex angles and unequal diagonals.', false],
                    ['Rhombus has unequal sides and equal diagonals.', false],
                    ['Rhombus is not a parallelogram.', false],
                ],
                'solution' => "Step 1: Six properties of a rhombus: (1) all sides equal, (2) opposite sides parallel, (3) adjacent angles sum to 180° and opposite angles equal, (4) diagonals bisect each other, (5) diagonals bisect vertex angles, (6) diagonals intersect at 90°.\nStep 2: Unlike a general parallelogram, all sides are equal and diagonals meet at 90° and bisect angles.\nStep 3: Unlike a square, its vertex angles need not be 90° (and its diagonals need not be equal).\nAnswer: Rhombus: 4 equal sides, opposite sides parallel, adj angles=180°, opp angles equal, diagonals bisect each other at 90° & bisect angles; differs from parallelogram by equal sides/perpendicular diagonals, and from square by not requiring 90° vertex angles.",
            ],

            // Section E: 3 Case Study Questions (4 marks each)
            [
                'name' => '[Board S2] Q36. Case Study — Constructing a Parallelogram by Diagonals: A student draws a 7 cm line segment AB, marks midpoint O, draws a line through O at 140° to AB, marks OC = OD = 2.5 cm, and joins AC, AD, BD, BC. What quadrilateral is ADBC and why?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['A parallelogram (not a rectangle or rhombus), because diagonals 7 cm and 5 cm are unequal, bisect each other at O, and meet at 140° (≠ 90°).', true],
                    ['A rectangle, because diagonals bisect each other.', false],
                    ['A rhombus, because diagonals bisect each other.', false],
                    ['A square, because 7 cm > 5 cm.', false],
                ],
                'solution' => "Step 1: Diagonals AB = 7 cm and CD = 2.5 + 2.5 = 5 cm bisect each other at O.\nStep 2: Bisecting diagonals guarantee a parallelogram.\nStep 3: Since 7 cm ≠ 5 cm (not a rectangle) and 140° ≠ 90° (not a rhombus), ADBC is a general parallelogram.\nAnswer: A parallelogram (not a rectangle or rhombus), because diagonals 7 cm and 5 cm are unequal, bisect each other at O, and meet at 140° (≠ 90°).",
            ],
            [
                'name' => '[Board S2] Q37. Case Study — Designing a Trapezium Roof: A roof truss is shaped as an isosceles trapezium UVWX with UV || XW and UX = VW. If ∠U = 72°, find the remaining three angles ∠V, ∠W, and ∠X.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['∠V = 72°, ∠W = 108°, ∠X = 108°', true],
                    ['∠V = 108°, ∠W = 72°, ∠X = 108°', false],
                    ['∠V = 72°, ∠W = 72°, ∠X = 108°', false],
                    ['∠V = 108°, ∠W = 108°, ∠X = 72°', false],
                ],
                'solution' => "Step 1: In an isosceles trapezium, base angles opposite the equal sides are equal: ∠V = ∠U = 72°.\nStep 2: Since UV || XW, ∠X = 180° − 72° = 108° and ∠W = 180° − 72° = 108°.\nAnswer: ∠V = 72°, ∠W = 108°, ∠X = 108°",
            ],
            [
                'name' => '[Board S2] Q38. Case Study — Folding a Rhombus Puzzle: In Puzzle Time "Which Quad?", a student folds a paper sheet into quarters and makes a triangular crease at the folded centre corner. When unfolded, the diagonal creases measure 12 cm and 16 cm. What is the shape and what is the length of each side of the unfolded quadrilateral?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Rhombus; each side = 10 cm (since half-diagonals are 6 cm and 8 cm at 90°)', true],
                    ['Rectangle; sides are 12 cm and 16 cm', false],
                    ['Square; each side = 14 cm', false],
                    ['Rhombus; each side = 14 cm', false],
                ],
                'solution' => "Step 1: The unfolded creases form a rhombus with diagonals 12 cm and 16 cm bisecting at 90°.\nStep 2: Half-diagonals are 6 cm and 8 cm.\nStep 3: By Pythagoras' theorem, side = √(6^2 + 8^2) = √(36 + 64) = √100 = 10 cm.\nAnswer: Rhombus; each side = 10 cm (since half-diagonals are 6 cm and 8 cm at 90°)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Quadrilaterals, Board Set-2',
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
