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

class Class8MathsChapter7TrianglesBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 7: A Tale of Three Intersecting Lines.
     */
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
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 7: A Tale of Three Intersecting Lines',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 Mark each = 20 Marks)
            [
                'name' => '[Board S1] How many vertices and sides does a triangle have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A triangle is a closed shape formed by 3 line segments.\nStep 2: It has 3 corner points (vertices) and 3 line segments (sides).\nAnswer: 3 vertices and 3 sides.",
                'options' => [
                    ['3 vertices and 3 sides', true],
                    ['4 vertices and 3 sides', false],
                    ['3 vertices and 4 sides', false],
                    ['2 vertices and 3 sides', false],
                ],
            ],
            [
                'name' => '[Board S1] Which type of triangle has all three sides of equal length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A triangle in which all three sides are equal in length is called an equilateral triangle.\nAnswer: Equilateral triangle.",
                'options' => [
                    ['Equilateral triangle', true],
                    ['Isosceles triangle', false],
                    ['Scalene triangle', false],
                    ['Right-angled triangle', false],
                ],
            ],
            [
                'name' => '[Board S1] Which geometry tool makes constructing a triangle with given side lengths 4 cm, 5 cm, and 6 cm much more efficient than trial-and-error with a ruler?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: After drawing the base 4 cm, a compass is used to draw arcs of radii 5 cm and 6 cm.\nStep 2: Their intersection immediately locates the third vertex.\nAnswer: Compass.",
                'options' => [
                    ['Compass', true],
                    ['Protractor only', false],
                    ['Divider only', false],
                    ['Set square only', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following sets of lengths CANNOT form a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Check the triangle inequality (sum of two smaller sides > longest side).\nStep 2: For (10, 15, 30): 10 + 15 = 25 < 30, so it fails.\nAnswer: 10 cm, 15 cm, 30 cm.",
                'options' => [
                    ['10 cm, 15 cm, 30 cm', true],
                    ['3 cm, 4 cm, 5 cm', false],
                    ['4 cm, 5 cm, 8 cm', false],
                    ['5 cm, 5 cm, 8 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Can a triangle be constructed with side lengths 3 cm, 6 cm, and 9 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Sum of the two smaller sides = 3 + 6 = 9 cm.\nStep 2: Since 9 is equal to (not greater than) the third side 9 cm, the circles only touch on the line and no triangle is formed.\nAnswer: No, because 3 + 6 = 9 (not greater than 9).",
                'options' => [
                    ['No, because 3 + 6 = 9 (not greater than 9)', true],
                    ['Yes, it is a scalene triangle', false],
                    ['Yes, it is a right-angled triangle', false],
                    ['Yes, because 9 > 6', false],
                ],
            ],
            [
                'name' => '[Board S1] When constructing a triangle with longest side AB and two smaller sides as radii of circles centred at A and B, in which case does a triangle exist?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A triangle exists only when the two circles intersect internally at two points.\nStep 2: This happens when sum of the two radii > AB.\nAnswer: Circles intersect internally (sum of two radii > AB).",
                'options' => [
                    ['Circles intersect internally (sum of two radii > AB)', true],
                    ['Circles touch at one point (sum of two radii = AB)', false],
                    ['Circles do not intersect (sum of two radii < AB)', false],
                    ['Circles have the same centre', false],
                ],
            ],
            [
                'name' => '[Board S1] Does an equilateral triangle exist with side lengths 50 cm, 50 cm, 50 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Check triangle inequality: 50 < 50 + 50 = 100.\nStep 2: Since every side is smaller than the sum of the other two, an equilateral triangle exists for any positive side length.\nAnswer: Yes.",
                'options' => [
                    ['Yes', true],
                    ['No, 50 is too large', false],
                    ['Only if angles are 90°', false],
                    ['No, because all sides are equal', false],
                ],
            ],
            [
                'name' => '[Board S1] If two sides of a triangle are 1 cm and 100 cm, which of the following can be the third side length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Let the third side be x. By triangle inequality, x + 1 > 100 ⇒ x > 99, and 1 + 100 > x ⇒ x < 101.\nStep 2: Thus 99 < x < 101, so 100 cm is a valid third side.\nAnswer: 100 cm.",
                'options' => [
                    ['100 cm', true],
                    ['99 cm', false],
                    ['101 cm', false],
                    ['50 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Which pair of angles CANNOT be two angles of a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The sum of any two angles of a triangle must be strictly less than 180°.\nStep 2: For 35° and 150°, 35° + 150° = 185° ≥ 180°, so no triangle is possible.\nAnswer: 35° and 150°.",
                'options' => [
                    ['35° and 150°', true],
                    ['70° and 30°', false],
                    ['90° and 85°', false],
                    ['36° and 72°', false],
                ],
            ],
            [
                'name' => '[Board S1] In a triangle with base AB and ∠A = 40°, for what values of ∠B does a triangle NOT exist?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: For a triangle to exist, ∠A + ∠B < 180° ⇒ 40° + ∠B < 180° ⇒ ∠B < 140°.\nStep 2: Thus a triangle does not exist when ∠B ≥ 140°.\nAnswer: ∠B ≥ 140°.",
                'options' => [
                    ['∠B ≥ 140°', true],
                    ['∠B < 140°', false],
                    ['∠B = 40°', false],
                    ['∠B < 90°', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the sum of the three interior angles of ANY triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: By the Angle Sum Property of triangles, ∠A + ∠B + ∠C = 180°.\nAnswer: 180°.",
                'options' => [
                    ['180°', true],
                    ['360°', false],
                    ['90°', false],
                    ['270°', false],
                ],
            ],
            [
                'name' => '[Board S1] Two angles of a triangle are 50° and 70°. What is the measure of the third angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Third angle = 180° − (50° + 70°) = 180° − 120° = 60°.\nAnswer: 60°.",
                'options' => [
                    ['60°', true],
                    ['50°', false],
                    ['70°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S1] If all three angles of a triangle are equal, what is the measure of each angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 3 × angle = 180°.\nStep 2: Each angle = 180° ÷ 3 = 60°.\nAnswer: 60°.",
                'options' => [
                    ['60°', true],
                    ['70°', false],
                    ['90°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S1] In ∆ABC, side BC is extended to D to form exterior angle ∠ACD. If ∠A = 50° and ∠B = 60°, what is ∠ACD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠ACB = 180° − (50° + 60°) = 70°.\nStep 2: ∠ACD = 180° − 70° = 110° (which also equals ∠A + ∠B = 50° + 60°).\nAnswer: 110°.",
                'options' => [
                    ['110°', true],
                    ['70°', false],
                    ['120°', false],
                    ['130°', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the perpendicular line segment drawn from a vertex of a triangle to its opposite side called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The perpendicular segment from a vertex to the opposite side (or its extension) is called an altitude of the triangle.\nAnswer: Altitude.",
                'options' => [
                    ['Altitude', true],
                    ['Diagonal', false],
                    ['Hypotenuse', false],
                    ['Transversal', false],
                ],
            ],
            [
                'name' => '[Board S1] In which type of triangle is a side of the triangle also one of its altitudes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: In a right-angled triangle, the two legs meet at 90°, so each leg is perpendicular to the other and acts as an altitude.\nAnswer: Right-angled triangle.",
                'options' => [
                    ['Right-angled triangle', true],
                    ['Equilateral triangle', false],
                    ['Obtuse-angled triangle', false],
                    ['Acute-angled triangle', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following is the correct definition of an acute-angled triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Every triangle has at least two acute angles, so having 'one acute angle' does not define it.\nStep 2: An acute-angled triangle has ALL THREE angles acute (less than 90°).\nAnswer: A triangle in which all three angles are acute.",
                'options' => [
                    ['A triangle in which all three angles are acute', true],
                    ['A triangle with at least one acute angle', false],
                    ['A triangle with one 90° angle', false],
                    ['A triangle with one obtuse angle', false],
                ],
            ],
            [
                'name' => '[Board S1] Which influential ancient Greek book (c. 300 BCE) contains the parallel-line proof of the angle sum property of a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The Elements, attributed to Euclid (c. 300 BCE), contains this parallel-line proof.\nAnswer: The Elements by Euclid.",
                'options' => [
                    ['The Elements by Euclid', true],
                    ['Kitāb al-Fuṣūl by al-Uqlīdisī', false],
                    ['Chautīsā Yantra', false],
                    ['Ganita Prakash', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): A triangle with side lengths 3 cm, 4 cm, and 8 cm cannot be constructed. Reason (R): The sum of the two smaller sides (3 + 4 = 7 cm) is less than the longest side (8 cm), violating the triangle inequality.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 3, 4, 8 cannot form a triangle. Thus A is true.\nStep 2: Check Reason (R): 3 + 4 = 7 < 8 directly violates the triangle inequality. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): It is possible to construct a triangle whose all three angles are 70°. Reason (R): The sum of the three angles in any triangle must always be 180°.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 70° + 70° + 70° = 210° ≠ 180°, so such a triangle is impossible. Thus A is false.\nStep 2: Check Reason (R): Angle sum of any triangle is 180°. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Check whether a triangle exists for each set of lengths: (a) 2, 2, 5; (b) 3, 4, 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a) 2, 2, 5: 2 + 2 = 4 < 5, so a triangle does NOT exist.\nStep 2: For (b) 3, 4, 6: 3 + 4 = 7 > 6, so the triangle inequality holds and a triangle EXISTS.\nAnswer: (a) Does not exist, (b) Exists.",
                'options' => [
                    ['(a) Does not exist, (b) Exists', true],
                    ['(a) Exists, (b) Does not exist', false],
                    ['Both exist', false],
                    ['Neither exists', false],
                ],
            ],
            [
                'name' => '[Board S1] In ∆ABC, ∠B = ∠C and ∠A = 50°. Find ∠B and ∠C.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: By angle sum property, ∠A + ∠B + ∠C = 180°.\nStep 2: 50° + 2∠B = 180° ⇒ 2∠B = 130° ⇒ ∠B = 65°.\nStep 3: Since ∠B = ∠C, both equal 65°.\nAnswer: ∠B = 65° and ∠C = 65°.",
                'options' => [
                    ['∠B = 65° and ∠C = 65°', true],
                    ['∠B = 50° and ∠C = 80°', false],
                    ['∠B = 75° and ∠C = 75°', false],
                    ['∠B = 60° and ∠C = 60°', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the third angle of a triangle when two of the angles are: (a) 36°, 72° and (b) 150°, 15°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 180° − (36° + 72°) = 180° − 108° = 72°.\nStep 2: (b) 180° − (150° + 15°) = 180° − 165° = 15°.\nAnswer: 72° and 15°.",
                'options' => [
                    ['72° and 15°', true],
                    ['62° and 15°', false],
                    ['72° and 25°', false],
                    ['82° and 15°', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the possible range of values for the third side x of a triangle whose other two sides are 3 cm and 7 cm?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: By triangle inequality, x + 3 > 7 ⇒ x > 4, and 3 + 7 > x ⇒ x < 10.\nStep 2: Therefore, x must be strictly between 4 cm and 10 cm (4 < x < 10).\nAnswer: Strictly between 4 cm and 10 cm.",
                'options' => [
                    ['Strictly between 4 cm and 10 cm', true],
                    ['Between 3 cm and 7 cm', false],
                    ['Greater than 10 cm', false],
                    ['Less than 4 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] When two sides and the included angle are given, for what included angle values is a triangle NOT possible?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: In a triangle, every interior angle must be strictly between 0° and 180°.\nStep 2: If the included angle is 0° or ≥ 180° (for example, 180° or 210°), the three vertices become collinear or do not form a triangle.\nAnswer: Included angle ≥ 180° (or 0°).",
                'options' => [
                    ['Included angle ≥ 180° (or 0°)', true],
                    ['Included angle = 90°', false],
                    ['Included angle = 120°', false],
                    ['Included angle = 45°', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Write the 4 steps to construct a triangle ABC with side lengths AB = 4 cm, AC = 5 cm, and BC = 6 cm using a ruler and compass.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Draw the base AB = 4 cm with a ruler.\nStep 2: With A as centre and radius 5 cm, draw an arc.\nStep 3: With B as centre and radius 6 cm, draw another arc intersecting the first arc at C.\nStep 4: Join AC and BC to obtain ∆ABC.\nAnswer: Draw AB = 4 cm, draw 5 cm arc from A and 6 cm arc from B to meet at C, join AC and BC.",
                'options' => [
                    ['Draw AB = 4 cm, draw 5 cm arc from A and 6 cm arc from B to meet at C, join AC and BC', true],
                    ['Draw AB = 4 cm and measure 5 cm and 6 cm with a protractor', false],
                    ['Draw three parallel lines of lengths 4, 5, and 6 cm', false],
                    ['Draw AB = 5 cm and draw two 4 cm arcs from A and B', false],
                ],
            ],
            [
                'name' => '[Board S1] Check whether a triangle exists for each set of lengths: (a) 10, 20, 25; (b) 10, 20, 35; (c) 24, 26, 28.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 10 + 20 = 30 > 25 → Exists.\nStep 2: (b) 10 + 20 = 30 < 35 → Does NOT exist.\nStep 3: (c) 24 + 26 = 50 > 28 → Exists.\nAnswer: (a) Exists, (b) Does not exist, (c) Exists.",
                'options' => [
                    ['(a) Exists, (b) Does not exist, (c) Exists', true],
                    ['(a) Exists, (b) Exists, (c) Exists', false],
                    ['(a) Does not exist, (b) Does not exist, (c) Exists', false],
                    ['(a) Exists, (b) Does not exist, (c) Does not exist', false],
                ],
            ],
            [
                'name' => '[Board S1] Determine which of the following angle pairs can be angles of a triangle: (a) 70°, 30°; (b) 90°, 85°; (c) 50°, 150°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 70° + 30° = 100° < 180° → Can form a triangle (3rd angle = 80°).\nStep 2: (b) 90° + 85° = 175° < 180° → Can form a triangle (3rd angle = 5°).\nStep 3: (c) 50° + 150° = 200° ≥ 180° → Cannot form a triangle.\nAnswer: (a) Yes, (b) Yes, (c) No.",
                'options' => [
                    ['(a) Yes, (b) Yes, (c) No', true],
                    ['(a) Yes, (b) No, (c) No', false],
                    ['(a) No, (b) Yes, (c) No', false],
                    ['(a) Yes, (b) Yes, (c) Yes', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the third angle in each case: (a) 90°, 30°; (b) 75°, 45°; (c) two angles are 70° each.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 180° − (90° + 30°) = 60°.\nStep 2: (b) 180° − (75° + 45°) = 60°.\nStep 3: (c) 180° − (70° + 70°) = 40°.\nAnswer: (a) 60°, (b) 60°, (c) 40°.",
                'options' => [
                    ['(a) 60°, (b) 60°, (c) 40°', true],
                    ['(a) 60°, (b) 50°, (c) 40°', false],
                    ['(a) 50°, (b) 60°, (c) 70°', false],
                    ['(a) 60°, (b) 60°, (c) 30°', false],
                ],
            ],
            [
                'name' => '[Board S1] Explain whether it is possible to construct: (a) a right-angled equilateral triangle, (b) an obtuse-angled equilateral triangle, and (c) a right-angled isosceles triangle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Every equilateral triangle has all three angles equal to 60°, so it CANNOT be right-angled (90°) or obtuse-angled (> 90°).\nStep 2: A right-angled isosceles triangle IS possible (angles 90°, 45°, 45°).\nAnswer: (a) Not possible, (b) Not possible, (c) Possible.",
                'options' => [
                    ['(a) Not possible, (b) Not possible, (c) Possible', true],
                    ['(a) Possible, (b) Not possible, (c) Possible', false],
                    ['(a) Not possible, (b) Not possible, (c) Not possible', false],
                    ['(a) Possible, (b) Possible, (c) Possible', false],
                ],
            ],
            [
                'name' => '[Board S1] Describe how to construct the altitude from vertex A to base BC of an arbitrary ∆ABC using a ruler and a set square.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Align the ruler along the base BC (extending BC if necessary).\nStep 2: Place one edge of the right angle of the set square on the ruler.\nStep 3: Slide the set square along the ruler until the perpendicular edge touches vertex A, then draw the line segment from A to BC.\nAnswer: Align ruler on BC, slide set square along ruler to touch A, and draw the perpendicular to BC.",
                'options' => [
                    ['Align ruler on BC, slide set square along ruler to touch A, and draw the perpendicular to BC', true],
                    ['Measure BC with a ruler and join A to the midpoint of BC', false],
                    ['Draw an arc from A cutting BC at two points and pick one', false],
                    ['Place the set square at A without a ruler', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Prove the Angle Sum Property of a triangle (∠A + ∠B + ∠C = 180°) by drawing a line XY parallel to BC through vertex A.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Draw line XY through vertex A parallel to base BC.\nStep 2: Since XY ∥ BC and AB is a transversal, ∠XAB = ∠B (alternate interior angles).\nStep 3: Since XY ∥ BC and AC is a transversal, ∠YAC = ∠C (alternate interior angles).\nStep 4: Angles ∠XAB, ∠BAC, and ∠YAC form a straight line on XY, so ∠XAB + ∠BAC + ∠YAC = 180°.\nStep 5: Substituting ∠B and ∠C gives ∠B + ∠A + ∠C = 180°.\nAnswer: Proved ∠A + ∠B + ∠C = 180° using alternate angles on XY ∥ BC.",
                'options' => [
                    ['Proved ∠A + ∠B + ∠C = 180° using alternate angles on XY ∥ BC', true],
                    ['Proved ∠A + ∠B + ∠C = 360° using corresponding angles', false],
                    ['Proved only for equilateral triangles', false],
                    ['Proved by measuring with a protractor', false],
                ],
            ],
            [
                'name' => '[Board S1] Suppose a triangle has side lengths 10 cm, 15 cm, and 30 cm. Using the direct path vs. roundabout path argument between vertices A, B, and C (with BC = 10, AB = 15, AC = 30), show why this triangle cannot exist.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Path between B and C: direct = 10 cm < roundabout via A = 15 + 30 = 45 cm.\nStep 2: Path between A and B: direct = 15 cm < roundabout via C = 30 + 10 = 40 cm.\nStep 3: Path between C and A: direct = 30 cm, while roundabout via B = 10 + 15 = 25 cm.\nStep 4: Here the direct path (30 cm) is LONGER than the roundabout path (25 cm), which is impossible.\nAnswer: Direct path CA (30 cm) > roundabout path CB + BA (25 cm), so the triangle cannot exist.",
                'options' => [
                    ['Direct path CA (30 cm) > roundabout path CB + BA (25 cm), so the triangle cannot exist', true],
                    ['All three direct paths are shorter than roundabout paths, so it exists', false],
                    ['Direct path BC (10 cm) > roundabout path (45 cm)', false],
                    ['Rearranging the side lengths makes the triangle exist', false],
                ],
            ],
            [
                'name' => '[Board S1] Prove that any exterior angle ∠ACD of ∆ABC is equal to the sum of the two opposite interior angles (∠A + ∠B), and find ∠ACD when ∠A = 65° and ∠B = 45°.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: By Angle Sum Property, ∠A + ∠B + ∠ACB = 180°.\nStep 2: Since ∠ACB and ∠ACD form a linear pair on straight line BCD, ∠ACD + ∠ACB = 180°.\nStep 3: Equating both: ∠A + ∠B + ∠ACB = ∠ACD + ∠ACB ⇒ ∠ACD = ∠A + ∠B.\nStep 4: When ∠A = 65° and ∠B = 45°, ∠ACD = 65° + 45° = 110°.\nAnswer: ∠ACD = ∠A + ∠B; for 65° and 45°, ∠ACD = 110°.",
                'options' => [
                    ['∠ACD = ∠A + ∠B; for 65° and 45°, ∠ACD = 110°', true],
                    ['∠ACD = ∠A − ∠B; for 65° and 45°, ∠ACD = 20°', false],
                    ['∠ACD = 180° − ∠A; for 65° and 45°, ∠ACD = 115°', false],
                    ['∠ACD = ∠A + ∠B; for 65° and 45°, ∠ACD = 70°', false],
                ],
            ],
            [
                'name' => '[Board S1] Check whether a triangle exists for each set of lengths: (a) 1, 100, 100; (b) 3, 6, 9; (c) 1, 1, 5; (d) 5, 10, 12.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 1 + 100 = 101 > 100 → Exists.\nStep 2: (b) 3 + 6 = 9 (not > 9) → Does NOT exist.\nStep 3: (c) 1 + 1 = 2 < 5 → Does NOT exist.\nStep 4: (d) 5 + 10 = 15 > 12 → Exists.\nAnswer: (a) Exists, (b) Does not exist, (c) Does not exist, (d) Exists.",
                'options' => [
                    ['(a) Exists, (b) Does not exist, (c) Does not exist, (d) Exists', true],
                    ['(a) Exists, (b) Exists, (c) Does not exist, (d) Exists', false],
                    ['(a) Does not exist, (b) Does not exist, (c) Does not exist, (d) Exists', false],
                    ['(a) Exists, (b) Does not exist, (c) Exists, (d) Exists', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Visualising Circle Intersections, Fig. 7.5): To test if a triangle with sides 4 cm, 5 cm, and 8 cm exists, we draw base AB = 8 cm, a circle of radius 4 cm centred at A (cutting AB at X), and a circle of radius 5 cm centred at B. What is the length BX, and why do the two circles intersect?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Since AB = 8 cm and AX = 4 cm, BX = 8 − 4 = 4 cm.\nStep 2: The circle centred at B has radius 5 cm, which is greater than BX = 4 cm.\nStep 3: Therefore, the circle centred at B passes inside the circle centred at A and intersects it at two points, confirming a triangle exists.\nAnswer: BX = 4 cm; since radius 5 cm > 4 cm, the circles intersect at two points.",
                'options' => [
                    ['BX = 4 cm; since radius 5 cm > 4 cm, the circles intersect at two points', true],
                    ['BX = 5 cm; the circles do not intersect', false],
                    ['BX = 4 cm; the circles touch at only one point', false],
                    ['BX = 3 cm; the circles intersect at one point', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Right-Angled Triangle Exploration): A student is asked to construct a right-angled triangle ∆ABC with ∠B = 90° and hypotenuse AC = 5 cm. How many different triangles exist with these measurements, and what must ∠A + ∠C equal?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: By angle sum property, ∠A + 90° + ∠C = 180° ⇒ ∠A + ∠C = 90°.\nStep 2: Any pair of acute angles (∠A, ∠C) summing to 90° (such as 30° & 60°, 45° & 45°, 20° & 70°, ...) produces a valid triangle.\nStep 3: Thus, infinitely many different triangles exist.\nAnswer: Infinitely many triangles; ∠A + ∠C = 90°.",
                'options' => [
                    ['Infinitely many triangles; ∠A + ∠C = 90°', true],
                    ['Only 1 unique triangle; ∠A + ∠C = 90°', false],
                    ['No triangle exists; ∠A + ∠C = 180°', false],
                    ['Exactly 2 triangles; ∠A + ∠C = 90°', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Circles of Equal Size, p.151): Two circles of the same radius have centres A and B, and each circle passes through the other’s centre. They intersect at C and D. What types of triangles are ∆ABC and ∆ADB?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Since both circles have the same radius r = AB, we have AC = AB (on circle A) and BC = AB (on circle B).\nStep 2: Thus AB = BC = CA, so ∆ABC is an equilateral triangle.\nStep 3: Similarly, AD = BD = AB, so ∆ADB is also an equilateral triangle.\nAnswer: Both ∆ABC and ∆ADB are equilateral triangles.",
                'options' => [
                    ['Both ∆ABC and ∆ADB are equilateral triangles', true],
                    ['Both are scalene triangles', false],
                    ['∆ABC is equilateral and ∆ADB is right-angled', false],
                    ['Both are obtuse-angled triangles', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'A Tale of Three Intersecting Lines, Board Set-1', $questionsData);
    }

    /**
     * Persist exam, questions, answers, and pivots atomically.
     */
    private function seedExam(
        User $admin,
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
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
