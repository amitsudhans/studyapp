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

class Class8MathsChapter7TrianglesBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 7: A Tale of Three Intersecting Lines.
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
                'name' => '[Board S2] What happens when three points (vertices) lie on a straight line?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Three collinear points lie on a single straight line and cannot enclose any area.\nStep 2: Therefore, no triangle can be formed.\nAnswer: No triangle is formed.",
                'options' => [
                    ['No triangle is formed', true],
                    ['An equilateral triangle is formed', false],
                    ['A right-angled triangle is formed', false],
                    ['An isosceles triangle is formed', false],
                ],
            ],
            [
                'name' => '[Board S2] What is a triangle having exactly two sides of equal length called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A triangle with two equal sides is called an isosceles triangle.\nAnswer: Isosceles triangle.",
                'options' => [
                    ['Isosceles triangle', true],
                    ['Equilateral triangle', false],
                    ['Scalene triangle', false],
                    ['Obtuse triangle', false],
                ],
            ],
            [
                'name' => '[Board S2] What is a triangle having all three sides of different lengths called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A triangle with three unequal sides is called a scalene triangle.\nAnswer: Scalene triangle.",
                'options' => [
                    ['Scalene triangle', true],
                    ['Isosceles triangle', false],
                    ['Equilateral triangle', false],
                    ['Symmetric triangle', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following sets of lengths CAN form a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Check triangle inequality for (4, 6, 8): 4 + 6 = 10 > 8.\nStep 2: All other options fail (3+4<8, 2+3<6, 1+1<5).\nAnswer: 4 cm, 6 cm, 8 cm.",
                'options' => [
                    ['4 cm, 6 cm, 8 cm', true],
                    ['3 cm, 4 cm, 8 cm', false],
                    ['2 cm, 3 cm, 6 cm', false],
                    ['1 cm, 1 cm, 5 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] If two circles centred at A and B (with AB = longest side) touch each other at a single point on AB, what is the relation between the two radii and AB?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: When the two circles touch at one point on AB, the sum of the two radii equals AB.\nAnswer: Sum of the two radii = AB.",
                'options' => [
                    ['Sum of the two radii = AB', true],
                    ['Sum of the two radii > AB', false],
                    ['Sum of the two radii < AB', false],
                    ['Difference of the two radii = AB', false],
                ],
            ],
            [
                'name' => '[Board S2] If two sides of a triangle are 5 cm and 5 cm, which of the following CANNOT be the third side length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: By triangle inequality, the third side must be less than 5 + 5 = 10 cm.\nStep 2: 10 cm is equal to 5 + 5, so 10 cm cannot form a triangle.\nAnswer: 10 cm.",
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['4.9 cm', false],
                    ['1 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the rule for two angles A and B of a triangle so that a triangle can exist?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The sum of two angles of a triangle must be strictly between 0° and 180°: 0° < A + B < 180°.\nAnswer: 0° < A + B < 180°.",
                'options' => [
                    ['0° < A + B < 180°', true],
                    ['A + B = 180°', false],
                    ['A + B > 180°', false],
                    ['A + B ≤ 90°', false],
                ],
            ],
            [
                'name' => '[Board S2] Two angles of a triangle are 60° and 70°, with included side 5 cm. If the included side is changed to 7 cm, what happens to the third angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The third angle depends only on the first two angles: 180° − (60° + 70°) = 50°.\nStep 2: Changing the side length from 5 cm to 7 cm has no effect on the third angle.\nAnswer: It remains 50° (unchanged).",
                'options' => [
                    ['It remains 50° (unchanged)', true],
                    ['It increases to 70°', false],
                    ['It decreases to 35°', false],
                    ['It doubles', false],
                ],
            ],
            [
                'name' => '[Board S2] Two angles of a triangle are 36° and 72°. What is the third angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 180° − (36° + 72°) = 180° − 108° = 72°.\nAnswer: 72°.",
                'options' => [
                    ['72°', true],
                    ['36°', false],
                    ['62°', false],
                    ['82°', false],
                ],
            ],
            [
                'name' => '[Board S2] Two angles of a triangle are 150° and 15°. What is the third angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 180° − (150° + 15°) = 180° − 165° = 15°.\nAnswer: 15°.",
                'options' => [
                    ['15°', true],
                    ['30°', false],
                    ['25°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S2] If one angle of a triangle is 90° and another is 30°, what is the third angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 180° − (90° + 30°) = 60°.\nAnswer: 60°.",
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['90°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S2] How many altitudes does a triangle have in total?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A triangle has 3 vertices, and from each vertex a perpendicular (altitude) can be drawn to the opposite side.\nStep 2: Thus a triangle has 3 altitudes.\nAnswer: 3.",
                'options' => [
                    ['3', true],
                    ['1', false],
                    ['2', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S2] Where does the altitude from an acute-angled vertex to the opposite side lie in an obtuse-angled triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: In an obtuse-angled triangle, we must extend the opposite side beyond the triangle to drop a perpendicular from the acute vertex.\nStep 2: Thus the altitude lies outside the triangle.\nAnswer: Outside the triangle.",
                'options' => [
                    ['Outside the triangle', true],
                    ['Strictly inside the triangle', false],
                    ['It does not exist', false],
                    ['Along the hypotenuse', false],
                ],
            ],
            [
                'name' => '[Board S2] What is a triangle with one obtuse angle called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A triangle with one angle greater than 90° (obtuse) is called an obtuse-angled triangle.\nAnswer: Obtuse-angled triangle.",
                'options' => [
                    ['Obtuse-angled triangle', true],
                    ['Acute-angled triangle', false],
                    ['Right-angled triangle', false],
                    ['Equilateral triangle', false],
                ],
            ],
            [
                'name' => '[Board S2] Can a triangle have two right angles (90° and 90°)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 90° + 90° = 180°, leaving 0° for the third angle, so the lines are parallel and never meet.\nAnswer: No.",
                'options' => [
                    ['No', true],
                    ['Yes, in an isosceles triangle', false],
                    ['Yes, in an equilateral triangle', false],
                    ['Yes, if the base is 5 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] In ∆ABC, if ∠A = 45° and ∠B = 55°, what is the exterior angle at vertex C?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Exterior angle at C = ∠A + ∠B = 45° + 55° = 100°.\nAnswer: 100°.",
                'options' => [
                    ['100°', true],
                    ['80°', false],
                    ['90°', false],
                    ['110°', false],
                ],
            ],
            [
                'name' => '[Board S2] Which of the following side-angle combinations (SAS) CANNOT form a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: If the included angle is ≥ 180°, no triangle can be formed.\nStep 2: 4 cm, 210°, 6 cm has included angle 210° ≥ 180°.\nAnswer: 4 cm, 210°, 6 cm.",
                'options' => [
                    ['4 cm, 210°, 6 cm', true],
                    ['3 cm, 75°, 7 cm', false],
                    ['6 cm, 25°, 3 cm', false],
                    ['3 cm, 120°, 8 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] If one angle of a triangle is 144°, which of the following can be a second angle of the triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Second angle must be less than 180° − 144° = 36°.\nStep 2: Among the options, only 20° is less than 36°.\nAnswer: 20°.",
                'options' => [
                    ['20°', true],
                    ['36°', false],
                    ['40°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): An equilateral triangle can never be right-angled or obtuse-angled. Reason (R): All three angles of an equilateral triangle are equal to 60°, which is acute.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Equilateral triangles cannot have a 90° or >90° angle. Thus A is true.\nStep 2: Check Reason (R): Every angle in an equilateral triangle is 60° (acute). Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): An acute-angled triangle can be defined as a triangle with at least one acute angle. Reason (R): Every triangle (even right-angled and obtuse-angled triangles) has at least two acute angles.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Having one acute angle does not make a triangle acute-angled; all three angles must be acute. Thus A is false.\nStep 2: Check Reason (R): Every triangle has at least two acute angles (since sum is 180°). Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Check whether a triangle exists for: (a) 10 km, 10 km, 25 km, and (b) 5 mm, 10 mm, 20 mm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 10 + 10 = 20 < 25 → Does NOT exist.\nStep 2: (b) 5 + 10 = 15 < 20 → Does NOT exist.\nAnswer: Neither set can form a triangle.",
                'options' => [
                    ['Neither set can form a triangle', true],
                    ['Only (a) can form a triangle', false],
                    ['Only (b) can form a triangle', false],
                    ['Both sets can form triangles', false],
                ],
            ],
            [
                'name' => '[Board S2] For an angle of 54° in a triangle, find: (a) an angle for which a triangle is possible, and (b) an angle for which a triangle is NOT possible.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 180° − 54° = 126°.\nStep 2: For a triangle to be possible, the second angle must be < 126° (e.g., 64° or 90°).\nStep 3: For a triangle to be NOT possible, the second angle must be ≥ 126° (e.g., 134° or 154°).\nAnswer: Possible: < 126° (e.g., 64°); Not possible: ≥ 126° (e.g., 134°).",
                'options' => [
                    ['Possible: < 126° (e.g., 64°); Not possible: ≥ 126° (e.g., 134°)', true],
                    ['Possible: ≥ 126° (e.g., 134°); Not possible: < 126° (e.g., 64°)', false],
                    ['Possible: < 54° only; Not possible: > 54°', false],
                    ['Possible: < 90°; Not possible: > 90°', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the third angle of a triangle when two of its angles are: (a) 75°, 45°, and (b) 55°, 65°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 180° − (75° + 45°) = 180° − 120° = 60°.\nStep 2: (b) 180° − (55° + 65°) = 180° − 120° = 60°.\nAnswer: 60° and 60°.",
                'options' => [
                    ['60° and 60°', true],
                    ['50° and 60°', false],
                    ['60° and 70°', false],
                    ['45° and 60°', false],
                ],
            ],
            [
                'name' => '[Board S2] Classify the following triangles by their sides and angles: (a) sides 4 cm, 4 cm, 6 cm; (b) sides 3.5 cm, 3.5 cm, 3.5 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) Two sides are equal (4 cm, 4 cm), so it is an isosceles triangle.\nStep 2: (b) All three sides are equal (3.5 cm), so it is an equilateral triangle (and acute-angled).\nAnswer: (a) Isosceles triangle, (b) Equilateral triangle.",
                'options' => [
                    ['(a) Isosceles triangle, (b) Equilateral triangle', true],
                    ['(a) Scalene triangle, (b) Isosceles triangle', false],
                    ['(a) Equilateral triangle, (b) Scalene triangle', false],
                    ['(a) Isosceles triangle, (b) Right-angled triangle', false],
                ],
            ],
            [
                'name' => '[Board S2] In ∆ABC, exterior angle ∠ACD = 125° and ∠A = 75°. Find ∠B and ∠ACB.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: ∠ACB = 180° − 125° = 55° (linear pair).\nStep 2: ∠B = ∠ACD − ∠A = 125° − 75° = 50°.\nAnswer: ∠B = 50° and ∠ACB = 55°.",
                'options' => [
                    ['∠B = 50° and ∠ACB = 55°', true],
                    ['∠B = 55° and ∠ACB = 50°', false],
                    ['∠B = 65° and ∠ACB = 40°', false],
                    ['∠B = 50° and ∠ACB = 75°', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Check whether a triangle exists for each set of lengths: (a) 2, 4, 8; (b) 5, 5, 8; (c) 12 cm, 20 cm, 40 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 2 + 4 = 6 < 8 → Does NOT exist.\nStep 2: (b) 5 + 5 = 10 > 8 → Exists.\nStep 3: (c) 12 + 20 = 32 < 40 → Does NOT exist.\nAnswer: (a) Does not exist, (b) Exists, (c) Does not exist.",
                'options' => [
                    ['(a) Does not exist, (b) Exists, (c) Does not exist', true],
                    ['(a) Exists, (b) Exists, (c) Does not exist', false],
                    ['(a) Does not exist, (b) Does not exist, (c) Does not exist', false],
                    ['(a) Does not exist, (b) Exists, (c) Exists', false],
                ],
            ],
            [
                'name' => '[Board S2] Write the steps to construct ∆ABC with AB = 5 cm, AC = 4 cm, and ∠A = 45° (SAS construction).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Draw base AB = 5 cm.\nStep 2: At A, construct ∠A = 45° using a protractor.\nStep 3: Mark point C on the second arm such that AC = 4 cm.\nStep 4: Join BC to complete ∆ABC.\nAnswer: Draw AB = 5 cm, construct ∠A = 45°, mark AC = 4 cm, join BC.",
                'options' => [
                    ['Draw AB = 5 cm, construct ∠A = 45°, mark AC = 4 cm, join BC', true],
                    ['Draw AB = 4 cm, construct ∠A = 90°, mark AC = 5 cm, join BC', false],
                    ['Draw arcs of 5 cm and 4 cm from A and B without measuring any angle', false],
                    ['Draw AB = 5 cm, construct ∠B = 45°, mark AC = 4 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Write the steps to construct ∆ABC where AB = 5 cm, ∠A = 45°, and ∠B = 80° (ASA construction), and find ∠C.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Draw base AB = 5 cm.\nStep 2: Draw ∠A = 45° at A and ∠B = 80° at B.\nStep 3: The intersection of the two rays is vertex C.\nStep 4: ∠C = 180° − (45° + 80°) = 55°.\nAnswer: Draw AB = 5 cm, draw 45° at A and 80° at B to meet at C; ∠C = 55°.",
                'options' => [
                    ['Draw AB = 5 cm, draw 45° at A and 80° at B to meet at C; ∠C = 55°', true],
                    ['Draw AB = 5 cm, draw 45° at A and 80° at B to meet at C; ∠C = 65°', false],
                    ['Draw AB = 5 cm, draw arcs of 45° and 80°; ∠C = 55°', false],
                    ['Draw AB = 5 cm, draw 45° at A and 80° at B; ∠C = 45°', false],
                ],
            ],
            [
                'name' => '[Board S2] For a triangle with two given sides 1 cm and 100 cm, and another with 5 cm and 5 cm, find the exact range of possible third side lengths for both.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (1, 100): third side x must satisfy 100 − 1 < x < 100 + 1, i.e., 99 < x < 101.\nStep 2: For (5, 5): third side x must satisfy 5 − 5 < x < 5 + 5, i.e., 0 < x < 10.\nAnswer: (a) 99 < x < 101; (b) 0 < x < 10.",
                'options' => [
                    ['(a) 99 < x < 101; (b) 0 < x < 10', true],
                    ['(a) 1 < x < 100; (b) 0 < x < 5', false],
                    ['(a) 99 ≤ x ≤ 101; (b) 0 ≤ x ≤ 10', false],
                    ['(a) 100 < x < 101; (b) 5 < x < 10', false],
                ],
            ],
            [
                'name' => '[Board S2] A student cuts out a paper triangle and folds its three vertices inward so they meet at a single point on the base (p.166). What property does this activity verify, and how?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Folding the three corners together places ∠A, ∠B, and ∠C side by side at one point on the straight base.\nStep 2: Together they form a straight angle of 180°.\nStep 3: This verifies the Angle Sum Property (∠A + ∠B + ∠C = 180°).\nAnswer: Verifies the Angle Sum Property (180°) because the three angles form a straight line.",
                'options' => [
                    ['Verifies the Angle Sum Property (180°) because the three angles form a straight line', true],
                    ['Verifies the Triangle Inequality', false],
                    ['Verifies that all triangles are equilateral', false],
                    ['Verifies that altitudes are perpendicular', false],
                ],
            ],
            [
                'name' => '[Board S2] Explain why an equilateral triangle exists for ANY positive side length s > 0.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Let all three sides have length s > 0.\nStep 2: The sum of any two sides is s + s = 2s.\nStep 3: Since s > 0, we always have s < 2s, so the triangle inequality is always satisfied.\nAnswer: Because s < s + s = 2s for every positive s > 0.",
                'options' => [
                    ['Because s < s + s = 2s for every positive s > 0', true],
                    ['Because s = 2s for every s', false],
                    ['Because all angles are 90°', false],
                    ['Only when s is an even number', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Explain the three circle-intersection cases (Case 1, Case 2, Case 3) when longest side AB is drawn as the base and circles of radii r1 and r2 (the two smaller lengths) are drawn at A and B. Give one numerical example of each case.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Case 1 (Circles touch at one point): r1 + r2 = AB, e.g., (3, 6, 9) → no triangle.\nStep 2: Case 2 (Circles do not intersect internally): r1 + r2 < AB, e.g., (2, 3, 6) → no triangle.\nStep 3: Case 3 (Circles intersect internally at 2 points): r1 + r2 > AB, e.g., (4, 5, 8) → triangle exists.\nAnswer: Case 1: r1+r2=AB (3,6,9); Case 2: r1+r2<AB (2,3,6); Case 3: r1+r2>AB (4,5,8).",
                'options' => [
                    ['Case 1: r1+r2=AB (3,6,9); Case 2: r1+r2<AB (2,3,6); Case 3: r1+r2>AB (4,5,8)', true],
                    ['Case 1: r1+r2>AB; Case 2: r1+r2=AB; Case 3: r1+r2<AB', false],
                    ['Triangle exists in Case 1 and Case 3', false],
                    ['Triangle exists in all three cases', false],
                ],
            ],
            [
                'name' => '[Board S2] For each given angle, state the condition on a second angle so that a triangle is (i) possible and (ii) not possible, and give one example for each: (a) 30°, (b) 70°, (c) 54°, (d) 144°.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 30°: possible < 150° (e.g. 50°); not possible ≥ 150° (e.g. 150°).\nStep 2: (b) 70°: possible < 110° (e.g. 60°); not possible ≥ 110° (e.g. 120°).\nStep 3: (c) 54°: possible < 126° (e.g. 64°); not possible ≥ 126° (e.g. 134°).\nStep 4: (d) 144°: possible < 36° (e.g. 20°); not possible ≥ 36° (e.g. 36°).\nAnswer: (a) <150° / ≥150°; (b) <110° / ≥110°; (c) <126° / ≥126°; (d) <36° / ≥36°.",
                'options' => [
                    ['(a) <150° / ≥150°; (b) <110° / ≥110°; (c) <126° / ≥126°; (d) <36° / ≥36°', true],
                    ['(a) <180° / ≥180°; (b) <180° / ≥180°; (c) <180° / ≥180°; (d) <180° / ≥180°', false],
                    ['(a) <120° / ≥120°; (b) <100° / ≥100°; (c) <126° / ≥126°; (d) <46° / ≥46°', false],
                    ['(a) <150° / ≥150°; (b) <110° / ≥110°; (c) <136° / ≥136°; (d) <36° / ≥36°', false],
                ],
            ],
            [
                'name' => '[Board S2] In ∆ABC, ∠A = 40° and base AB is drawn. By drawing a ray at B making ∠B, explain using parallel lines why a triangle does not exist when ∠B ≥ 140°.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Draw ray l from A at 40° to AB.\nStep 2: Draw ray m from B parallel to l (on the same side of AB). By co-interior angles on parallel lines, ∠B = 180° − 40° = 140°.\nStep 3: At ∠B = 140°, ray m is parallel to l and never meets l.\nStep 4: For ∠B > 140°, the ray bends even further to the right and diverges away from l.\nAnswer: At ∠B = 140° the ray is parallel to l (co-interior 40° + 140° = 180°), and for ∠B ≥ 140° the rays never meet.",
                'options' => [
                    ['At ∠B = 140° the ray is parallel to l (co-interior 40° + 140° = 180°), and for ∠B ≥ 140° the rays never meet', true],
                    ['At ∠B = 140° the rays meet at 90°', false],
                    ['At ∠B = 40° the rays are parallel', false],
                    ['Whether they meet depends on the length AB', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the missing angles: (a) In ∆ABC, ∠A = 50° and ∠B = ∠C; find ∠B and ∠C. (b) In ∆PQR, ∠P = 70° and ∠Q = 70°; find ∠R. (c) In ∆XYZ, ∠X = 36° and ∠Y = 72°; find ∠Z and classify ∆XYZ.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) ∠B = ∠C = (180° − 50°) ÷ 2 = 65°.\nStep 2: (b) ∠R = 180° − (70° + 70°) = 40°.\nStep 3: (c) ∠Z = 180° − (36° + 72°) = 72°; since all three angles (36°, 72°, 72°) are < 90°, ∆XYZ is acute-angled (and isosceles).\nAnswer: (a) 65°, 65°; (b) 40°; (c) 72° (acute-angled isosceles).",
                'options' => [
                    ['(a) 65°, 65°; (b) 40°; (c) 72° (acute-angled isosceles)', true],
                    ['(a) 65°, 65°; (b) 50°; (c) 72° (obtuse-angled)', false],
                    ['(a) 60°, 60°; (b) 40°; (c) 62° (acute-angled)', false],
                    ['(a) 65°, 65°; (b) 40°; (c) 72° (right-angled)', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Tent, Tree, and Pole Path, p.151–152): A camper at a tent wants to reach a tree. The straight path from tent to tree is 30 m, from tent to pole is 15 m, and from pole to tree is 10 m. Why is this layout impossible on a flat ground?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: The direct straight-line path between two points is always shorter than any roundabout path via a third point.\nStep 2: Here direct path = 30 m, while roundabout path = 15 + 10 = 25 m < 30 m, which is impossible.\nAnswer: Because the direct path (30 m) cannot be longer than the roundabout path (25 m).",
                'options' => [
                    ['Because the direct path (30 m) cannot be longer than the roundabout path (25 m)', true],
                    ['Because 30 is an even number', false],
                    ['Because 15 + 30 = 45 > 10', false],
                    ['Because a pole cannot be between a tent and a tree', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Finding Unknown Angle via Parallel Line, Fig. 7.6): In ∆ABC, ∠B = 50° and ∠C = 70°. A student draws line XY ∥ BC through vertex A. Find ∠XAB, ∠YAC, and ∠BAC.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Since XY ∥ BC, alternate angles give ∠XAB = ∠B = 50° and ∠YAC = ∠C = 70°.\nStep 2: On straight line XY, ∠XAB + ∠BAC + ∠YAC = 180° ⇒ 50° + ∠BAC + 70° = 180° ⇒ ∠BAC = 60°.\nAnswer: ∠XAB = 50°, ∠YAC = 70°, ∠BAC = 60°.",
                'options' => [
                    ['∠XAB = 50°, ∠YAC = 70°, ∠BAC = 60°', true],
                    ['∠XAB = 70°, ∠YAC = 50°, ∠BAC = 60°', false],
                    ['∠XAB = 50°, ∠YAC = 70°, ∠BAC = 50°', false],
                    ['∠XAB = 60°, ∠YAC = 60°, ∠BAC = 60°', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Obtuse Triangle Altitude, p.168–170): A student constructs ∆TRY with RY = 4 cm, TR = 7 cm, and ∠R = 140°. Where will the altitude from vertex T to side RY fall, and what type of triangle is ∆TRY?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Since ∠R = 140° > 90°, ∆TRY is an obtuse-angled triangle.\nStep 2: To drop a perpendicular from T to RY, we must extend RY past R, so the altitude falls OUTSIDE ∆TRY.\nAnswer: Outside ∆TRY; obtuse-angled triangle.",
                'options' => [
                    ['Outside ∆TRY; obtuse-angled triangle', true],
                    ['Inside ∆TRY; acute-angled triangle', false],
                    ['Along side TR; right-angled triangle', false],
                    ['At the midpoint of RY; equilateral triangle', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'A Tale of Three Intersecting Lines, Board Set-2', $questionsData);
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
