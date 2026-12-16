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

class Class8MathsChapter7TrianglesBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 7: A Tale of Three Intersecting Lines.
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
                'name' => '[Board S3] When naming a triangle with vertices A, B, and C, in how many orders can the vertices be written?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: While naming a triangle, the three vertices can come in any order (e.g., ∆ABC, ∆BCA, ∆CAB, etc.).\nAnswer: Any order.",
                'options' => [
                    ['Any order', true],
                    ['Only alphabetical order', false],
                    ['Only clockwise order', false],
                    ['Only starting with the top vertex', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following side lengths form an isosceles triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: An isosceles triangle has two equal sides.\nStep 2: 1 cm, 5 cm, 5 cm has two equal sides (5 cm, 5 cm) and satisfies 1 + 5 > 5.\nAnswer: 1 cm, 5 cm, 5 cm.",
                'options' => [
                    ['1 cm, 5 cm, 5 cm', true],
                    ['3 cm, 4 cm, 5 cm', false],
                    ['4 cm, 6 cm, 8 cm', false],
                    ['3.5 cm, 3.5 cm, 3.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Can a triangle exist with side lengths 3 cm, 3 cm, and 7 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 3 + 3 = 6 < 7.\nStep 2: Since the sum of the two smaller sides is less than the third side, no triangle exists.\nAnswer: No.",
                'options' => [
                    ['No', true],
                    ['Yes, an isosceles triangle', false],
                    ['Yes, a scalene triangle', false],
                    ['Yes, a right triangle', false],
                ],
            ],
            [
                'name' => '[Board S3] In Case 2 of circle construction (circles do not intersect internally), what is the relation between the two radii and the longest side AB?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: If the circles do not intersect internally, there is a gap between them, so sum of the two radii < AB.\nAnswer: Sum of the two radii < AB.",
                'options' => [
                    ['Sum of the two radii < AB', true],
                    ['Sum of the two radii > AB', false],
                    ['Sum of the two radii = AB', false],
                    ['One radius = AB', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following sets of side lengths satisfies the triangle inequality?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Check 5, 10, 12: 5 + 10 = 15 > 12 (satisfied).\nStep 2: All others fail (2+2<5, 10+20<35, 3+6=9).\nAnswer: 5, 10, 12.",
                'options' => [
                    ['5, 10, 12', true],
                    ['2, 2, 5', false],
                    ['10, 20, 35', false],
                    ['3, 6, 9', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following CANNOT be the third side of a triangle whose other two sides are 3 cm and 7 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Third side must satisfy 4 < x < 10.\nStep 2: 4 cm is not strictly greater than 4, so 4 cm cannot form a triangle (3 + 4 = 7).\nAnswer: 4 cm.",
                'options' => [
                    ['4 cm', true],
                    ['5 cm', false],
                    ['6.4 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Which pair of angles CAN be two angles of a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Sum of two angles must be < 180°.\nStep 2: 90° + 85° = 175° < 180° (third angle = 5°).\nAnswer: 90° and 85°.",
                'options' => [
                    ['90° and 85°', true],
                    ['35° and 150°', false],
                    ['50° and 150°', false],
                    ['100° and 80°', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the third angle of a triangle whose other two angles are 75° and 45°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 180° − (75° + 45°) = 180° − 120° = 60°.\nAnswer: 60°.",
                'options' => [
                    ['60°', true],
                    ['50°', false],
                    ['70°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S3] In ∆ABC, ∠B = ∠C = 65°. What is ∠A?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠A = 180° − (65° + 65°) = 180° − 130° = 50°.\nAnswer: 50°.",
                'options' => [
                    ['50°', true],
                    ['65°', false],
                    ['55°', false],
                    ['40°', false],
                ],
            ],
            [
                'name' => '[Board S3] If two angles of a triangle are 70° and 70°, what is the third angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 180° − (70° + 70°) = 40°.\nAnswer: 40°.",
                'options' => [
                    ['40°', true],
                    ['70°', false],
                    ['50°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S3] An exterior angle of a triangle is 130°, and one of the opposite interior angles is 50°. What is the other opposite interior angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Exterior angle = sum of two opposite interior angles.\nStep 2: 130° = 50° + other angle ⇒ other angle = 80°.\nAnswer: 80°.",
                'options' => [
                    ['80°', true],
                    ['50°', false],
                    ['130°', false],
                    ['70°', false],
                ],
            ],
            [
                'name' => '[Board S3] Which pair of tools is recommended for constructing an accurate altitude (90°) of a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A ruler and a set square are used together to draw an accurate 90° altitude.\nAnswer: Ruler and set square.",
                'options' => [
                    ['Ruler and set square', true],
                    ['Divider and eraser', false],
                    ['Compass only without ruler', false],
                    ['Ruler only', false],
                ],
            ],
            [
                'name' => '[Board S3] A triangle has angles 40°, 60°, and 80°. How is it classified by its angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: All three angles (40°, 60°, 80°) are less than 90°.\nStep 2: Therefore, it is an acute-angled triangle.\nAnswer: Acute-angled triangle.",
                'options' => [
                    ['Acute-angled triangle', true],
                    ['Right-angled triangle', false],
                    ['Obtuse-angled triangle', false],
                    ['Equilateral triangle', false],
                ],
            ],
            [
                'name' => '[Board S3] A triangle has sides 3 cm, 4 cm, and 5 cm (with angles 37°, 53°, 90° approx.). How is it classified by sides and by angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: All three sides (3, 4, 5) are different → Scalene.\nStep 2: One angle is 90° → Right-angled.\nAnswer: Scalene and right-angled.",
                'options' => [
                    ['Scalene and right-angled', true],
                    ['Isosceles and right-angled', false],
                    ['Scalene and acute-angled', false],
                    ['Equilateral and right-angled', false],
                ],
            ],
            [
                'name' => '[Board S3] If we join the centre of a circle to any two distinct points on the circle (not forming a diameter), what kind of triangle is formed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Both segments from the centre to the circle are radii, so they have equal length.\nStep 2: Having two equal sides makes the triangle isosceles.\nAnswer: Isosceles triangle.",
                'options' => [
                    ['Isosceles triangle', true],
                    ['Scalene triangle', false],
                    ['Right-angled triangle always', false],
                    ['Obtuse-angled triangle always', false],
                ],
            ],
            [
                'name' => '[Board S3] Does a triangle exist with side lengths 24, 26, and 28?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 24 + 26 = 50 > 28, so the triangle inequality holds.\nAnswer: Yes.",
                'options' => [
                    ['Yes', true],
                    ['No', false],
                    ['Only if angles are 60°', false],
                    ['Only if one angle is 90°', false],
                ],
            ],
            [
                'name' => '[Board S3] If two angles of a triangle are 120° and 30° with included side 6 cm, what is the third angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 180° − (120° + 30°) = 30°.\nAnswer: 30°.",
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['45°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S3] Can an isosceles triangle be obtuse-angled?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Yes! For example, a triangle with angles 140°, 20°, 20° has two equal angles/sides and one obtuse angle.\nAnswer: Yes.",
                'options' => [
                    ['Yes', true],
                    ['No, never', false],
                    ['Only if all angles are 60°', false],
                    ['Only if it is equilateral', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): An exterior angle of a triangle is equal to the sum of the two opposite interior angles. Reason (R): Both the exterior angle + adjacent interior angle and the sum of all three interior angles equal 180°.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): ∠ACD = ∠A + ∠B is true.\nStep 2: Check Reason (R): ∠ACD + ∠ACB = 180° and ∠A + ∠B + ∠ACB = 180° directly prove ∠ACD = ∠A + ∠B. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): A triangle can be constructed with side lengths 10, 20, and 35. Reason (R): 10 + 20 = 30, which is less than 35.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Since 10 + 20 < 35, no triangle can be constructed. Thus A is false.\nStep 2: Check Reason (R): 10 + 20 = 30 < 35 is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Check whether a triangle exists for: (a) 1, 100, 100, and (b) 3, 6, 9.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 1 + 100 = 101 > 100 → Exists.\nStep 2: (b) 3 + 6 = 9 (not > 9) → Does NOT exist.\nAnswer: (a) Exists, (b) Does not exist.",
                'options' => [
                    ['(a) Exists, (b) Does not exist', true],
                    ['(a) Does not exist, (b) Exists', false],
                    ['Both exist', false],
                    ['Neither exists', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the third angle of a triangle if two angles are: (a) 25° and 60°, and (b) 120° and 30°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 180° − (25° + 60°) = 180° − 85° = 95°.\nStep 2: (b) 180° − (120° + 30°) = 180° − 150° = 30°.\nAnswer: 95° and 30°.",
                'options' => [
                    ['95° and 30°', true],
                    ['85° and 30°', false],
                    ['95° and 40°', false],
                    ['105° and 30°', false],
                ],
            ],
            [
                'name' => '[Board S3] For a triangle with base angle 70°, find: (a) an angle for which a triangle is possible, and (b) an angle for which a triangle is not possible.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 180° − 70° = 110°.\nStep 2: Possible: < 110° (e.g., 60° or 80°).\nStep 3: Not possible: ≥ 110° (e.g., 120° or 140°).\nAnswer: Possible: < 110° (e.g., 60°); Not possible: ≥ 110° (e.g., 120°).",
                'options' => [
                    ['Possible: < 110° (e.g., 60°); Not possible: ≥ 110° (e.g., 120°)', true],
                    ['Possible: ≥ 110° (e.g., 120°); Not possible: < 110° (e.g., 60°)', false],
                    ['Possible: < 90°; Not possible: ≥ 90°', false],
                    ['Possible: < 70°; Not possible: ≥ 70°', false],
                ],
            ],
            [
                'name' => '[Board S3] Why does the length of the included side NOT affect the measure of the third angle when two angles are fixed?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: By the Angle Sum Property, the third angle equals 180° − (sum of the two given angles).\nStep 2: Since this depends only on the two angles, the included side length has no effect on the third angle.\nAnswer: Because the third angle is fixed at 180° minus the sum of the two given angles.",
                'options' => [
                    ['Because the third angle is fixed at 180° minus the sum of the two given angles', true],
                    ['Because all triangles have equal side lengths', false],
                    ['Because the third angle is always 60°', false],
                    ['Because side lengths only affect obtuse triangles', false],
                ],
            ],
            [
                'name' => '[Board S3] In ∆ABC, ∠A = 80° and ∠B = 45°. Find the exterior angle at C.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Exterior angle at C = ∠A + ∠B = 80° + 45° = 125°.\nAnswer: 125°.",
                'options' => [
                    ['125°', true],
                    ['55°', false],
                    ['135°', false],
                    ['115°', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Write the steps to construct an equilateral triangle of side 4 cm using a ruler and compass, and justify why all sides equal 4 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Draw base AB = 4 cm with a ruler.\nStep 2: With A as centre and radius 4 cm, draw an arc.\nStep 3: With B as centre and radius 4 cm, draw another arc intersecting the first arc at C.\nStep 4: Join AC and BC. Since C lies on both circles of radius 4 cm, AC = 4 cm and BC = 4 cm.\nAnswer: Draw AB = 4 cm, intersect 4 cm arcs from A and B at C, join AC and BC.",
                'options' => [
                    ['Draw AB = 4 cm, intersect 4 cm arcs from A and B at C, join AC and BC', true],
                    ['Draw AB = 4 cm and guess C using a ruler', false],
                    ['Draw AB = 4 cm and draw 60° angles only', false],
                    ['Draw AB = 4 cm and draw 8 cm arcs from A and B', false],
                ],
            ],
            [
                'name' => '[Board S3] Give 3 possible values for the third side in each case: (a) 1, 100; (b) 5, 5; (c) 3, 7.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (1, 100), range is (99, 101) → e.g., 99.5, 100, 100.5.\nStep 2: For (5, 5), range is (0, 10) → e.g., 3, 4, 5.\nStep 3: For (3, 7), range is (4, 10) → e.g., 5, 6, 8.\nAnswer: (a) 99.5, 100, 100.5; (b) 3, 4, 5; (c) 5, 6, 8.",
                'options' => [
                    ['(a) 99.5, 100, 100.5; (b) 3, 4, 5; (c) 5, 6, 8', true],
                    ['(a) 98, 99, 101; (b) 3, 4, 10; (c) 4, 6, 10', false],
                    ['(a) 50, 99.5, 100; (b) 3, 4, 5; (c) 2, 6, 8', false],
                    ['(a) 99.5, 100, 100.5; (b) 10, 11, 12; (c) 5, 6, 8', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the third angle of a triangle using the parallel-line method when two angles are 36° and 72°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Draw line XY ∥ BC through vertex A of ∆ABC (with ∠B = 36°, ∠C = 72°).\nStep 2: By alternate angles, ∠XAB = 36° and ∠YAC = 72°.\nStep 3: On line XY, 36° + ∠BAC + 72° = 180° ⇒ ∠BAC = 180° − 108° = 72°.\nAnswer: 72°.",
                'options' => [
                    ['72°', true],
                    ['36°', false],
                    ['62°', false],
                    ['108°', false],
                ],
            ],
            [
                'name' => '[Board S3] Explain how to construct an altitude of a paper triangle using paper folding, and why the resulting crease is perpendicular to the base.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Fix one side BC as the base.\nStep 2: Fold the paper so that the base BC folds onto itself AND the crease passes through the opposite vertex A.\nStep 3: Because the two halves of the straight angle along BC coincide cleanly, both angles at the crease are equal and sum to 180°, so each is 90°.\nAnswer: Fold BC onto itself through vertex A; equal linear-pair angles give 90°.",
                'options' => [
                    ['Fold BC onto itself through vertex A; equal linear-pair angles give 90°', true],
                    ['Fold vertex B onto vertex C without touching A', false],
                    ['Fold vertex A onto vertex B', false],
                    ['Cut the triangle in half randomly', false],
                ],
            ],
            [
                'name' => '[Board S3] Classify the following triangles by their angles: (a) 60°, 60°, 60°; (b) 90°, 45°, 45°; (c) 140°, 20°, 20°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) All angles < 90° → Acute-angled.\nStep 2: (b) One angle is 90° → Right-angled.\nStep 3: (c) One angle is 140° > 90° → Obtuse-angled.\nAnswer: (a) Acute-angled, (b) Right-angled, (c) Obtuse-angled.",
                'options' => [
                    ['(a) Acute-angled, (b) Right-angled, (c) Obtuse-angled', true],
                    ['(a) Equilateral, (b) Acute-angled, (c) Right-angled', false],
                    ['(a) Acute-angled, (b) Obtuse-angled, (c) Right-angled', false],
                    ['(a) Right-angled, (b) Acute-angled, (c) Obtuse-angled', false],
                ],
            ],
            [
                'name' => '[Board S3] Determine which of the following pairs can be angles of a triangle: (a) 35°, 150°; (b) 70°, 30°; (c) 50°, 150°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 35° + 150° = 185° ≥ 180° → Cannot.\nStep 2: (b) 70° + 30° = 100° < 180° → Can.\nStep 3: (c) 50° + 150° = 200° ≥ 180° → Cannot.\nAnswer: (a) No, (b) Yes, (c) No.",
                'options' => [
                    ['(a) No, (b) Yes, (c) No', true],
                    ['(a) Yes, (b) Yes, (c) No', false],
                    ['(a) No, (b) No, (c) No', false],
                    ['(a) No, (b) Yes, (c) Yes', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Frame a complete procedure to check whether a triangle exists for any three given side lengths a, b, c, and test it on: (i) 2, 2, 5; (ii) 5, 5, 8; (iii) 10, 20, 35; (iv) 24, 26, 28.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Procedure: Find the longest side among a, b, c and check if the sum of the two smaller sides is strictly greater than the longest side.\nStep 2: (i) 2 + 2 = 4 < 5 → No.\nStep 3: (ii) 5 + 5 = 10 > 8 → Yes.\nStep 4: (iii) 10 + 20 = 30 < 35 → No.\nStep 5: (iv) 24 + 26 = 50 > 28 → Yes.\nAnswer: (i) No, (ii) Yes, (iii) No, (iv) Yes.",
                'options' => [
                    ['(i) No, (ii) Yes, (iii) No, (iv) Yes', true],
                    ['(i) Yes, (ii) Yes, (iii) No, (iv) Yes', false],
                    ['(i) No, (ii) Yes, (iii) Yes, (iv) Yes', false],
                    ['(i) No, (ii) No, (iii) No, (iv) Yes', false],
                ],
            ],
            [
                'name' => '[Board S3] In ∆ABC, ∠A = 2x, ∠B = 3x, and ∠C = 4x. Find x, all three interior angles, and the exterior angle at C.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: By Angle Sum Property, 2x + 3x + 4x = 180° ⇒ 9x = 180° ⇒ x = 20°.\nStep 2: ∠A = 40°, ∠B = 60°, ∠C = 80°.\nStep 3: Exterior angle at C = 180° − 80° = 100° (or ∠A + ∠B = 40° + 60° = 100°).\nAnswer: x = 20°; angles: 40°, 60°, 80°; exterior angle at C = 100°.",
                'options' => [
                    ['x = 20°; angles: 40°, 60°, 80°; exterior angle at C = 100°', true],
                    ['x = 20°; angles: 40°, 60°, 80°; exterior angle at C = 80°', false],
                    ['x = 18°; angles: 36°, 54°, 72°; exterior angle at C = 108°', false],
                    ['x = 20°; angles: 20°, 60°, 100°; exterior angle at C = 80°', false],
                ],
            ],
            [
                'name' => '[Board S3] For each given angle, find two angles for which a triangle is possible and two for which it is not possible: (a) 30°, and (b) 144°. Also find the third angle for your valid choices.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 30°: valid angles < 150°, e.g., 50° (3rd = 100°) and 90° (3rd = 60°); invalid angles ≥ 150°, e.g., 150° and 170°.\nStep 2: (b) 144°: valid angles < 36°, e.g., 20° (3rd = 16°) and 35° (3rd = 1°); invalid angles ≥ 36°, e.g., 36° and 90°.\nAnswer: (a) Valid: 50°(100°), 90°(60°); Invalid: 150°, 170°. (b) Valid: 20°(16°), 35°(1°); Invalid: 36°, 90°.",
                'options' => [
                    ['(a) Valid: 50°(100°), 90°(60°); Invalid: 150°, 170°. (b) Valid: 20°(16°), 35°(1°); Invalid: 36°, 90°', true],
                    ['(a) Valid: 150°, 170°; Invalid: 50°, 90°. (b) Valid: 36°, 90°; Invalid: 20°, 35°', false],
                    ['(a) Valid: 50°(110°), 90°(60°); Invalid: 140°, 170°. (b) Valid: 20°(16°), 35°(1°); Invalid: 36°, 90°', false],
                    ['(a) Valid: 50°(100°), 90°(60°); Invalid: 150°, 170°. (b) Valid: 20°(26°), 35°(1°); Invalid: 36°, 90°', false],
                ],
            ],
            [
                'name' => '[Board S3] Explain why two circles of radii r1 and r2 centred at A and B (with AB = longest side) prove that a triangle ALWAYS exists whenever the triangle inequality holds.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Draw the longest side AB as the base.\nStep 2: Draw circles of radii r1 (from A) and r2 (from B), where r1, r2 ≤ AB.\nStep 3: Since the triangle inequality holds, r1 + r2 > AB, which means the circle from B extends past the point where circle A cuts AB.\nStep 4: Therefore, the two circles must intersect internally at two points (Case 3), and either intersection point C forms the required triangle ∆ABC.\nAnswer: r1 + r2 > AB guarantees internal intersection of the two circles at C, forming ∆ABC.",
                'options' => [
                    ['r1 + r2 > AB guarantees internal intersection of the two circles at C, forming ∆ABC', true],
                    ['r1 + r2 = AB guarantees internal intersection', false],
                    ['r1 + r2 < AB guarantees two intersection points', false],
                    ['The circles always intersect regardless of r1 and r2', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Three Intersecting Circles, p.151): Three circles of the same radius have centres A, B, and C, each passing through the other two centres as shown on p.151. What kind of triangle is ∆ABC?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Since all three circles have the same radius r and each passes through the other centres, AB = BC = CA = r.\nStep 2: All three sides are equal, so ∆ABC is an equilateral triangle.\nAnswer: Equilateral triangle.",
                'options' => [
                    ['Equilateral triangle', true],
                    ['Scalene triangle', false],
                    ['Right-angled triangle', false],
                    ['Obtuse-angled triangle', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Shortest Path in a Box, p.172): A spider is in one corner of a cardboard box and wants to reach the farthest opposite corner by walking along the surfaces of the box. How can it find the shortest path?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Unfold the adjacent faces of the cardboard box flat onto a plane (creating a 2D net).\nStep 2: Draw the straight line connecting the starting corner to the opposite corner on the unfolded flat net, because a straight line is the shortest path between two points on a plane.\nAnswer: Unfold the box faces flat and take the straight-line path between the two corners.",
                'options' => [
                    ['Unfold the box faces flat and take the straight-line path between the two corners', true],
                    ['Walk along three perpendicular edges', false],
                    ['Walk in a zigzag across all six faces', false],
                    ['Walk around the perimeter of the base first', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Altitudes of a Right Triangle, p.169): In right-angled ∆ABC with ∠B = 90°, AB = 6 cm, BC = 8 cm, and AC = 10 cm. What is the altitude from A to BC, and what is the altitude from C to AB?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Since ∠B = 90°, AB is perpendicular to BC, so the altitude from A to BC is AB = 6 cm.\nStep 2: Similarly, BC is perpendicular to AB, so the altitude from C to AB is BC = 8 cm.\nAnswer: Altitude from A to BC = 6 cm; from C to AB = 8 cm.",
                'options' => [
                    ['Altitude from A to BC = 6 cm; from C to AB = 8 cm', true],
                    ['Altitude from A to BC = 10 cm; from C to AB = 8 cm', false],
                    ['Altitude from A to BC = 8 cm; from C to AB = 6 cm', false],
                    ['Altitudes lie outside ∆ABC', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'A Tale of Three Intersecting Lines, Board Set-3', $questionsData);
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
