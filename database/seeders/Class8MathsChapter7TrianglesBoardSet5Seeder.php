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

class Class8MathsChapter7TrianglesBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 7: A Tale of Three Intersecting Lines.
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
                'name' => '[Board S5] Which of the following is the most symmetric type of triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: An equilateral triangle has all three sides equal and all three angles equal to 60°, making it the most symmetric triangle.\nAnswer: Equilateral triangle.",
                'options' => [
                    ['Equilateral triangle', true],
                    ['Scalene triangle', false],
                    ['Right-angled triangle', false],
                    ['Obtuse-angled triangle', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following sets of side lengths CANNOT form a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Check 2, 4, 8: 2 + 4 = 6 < 8, so it fails the triangle inequality.\nAnswer: 2, 4, 8.",
                'options' => [
                    ['2, 4, 8', true],
                    ['3, 4, 6', false],
                    ['5, 5, 8', false],
                    ['10, 20, 25', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following sets of side lengths CAN form a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Check 10, 20, 25: 10 + 20 = 30 > 25, so it satisfies the triangle inequality.\nAnswer: 10, 20, 25.",
                'options' => [
                    ['10, 20, 25', true],
                    ['10, 20, 35', false],
                    ['3, 6, 9', false],
                    ['1, 1, 5', false],
                ],
            ],
            [
                'name' => '[Board S5] If AB = 8 cm is the base and circles of radii 4 cm (at A) and 5 cm (at B) are drawn, at how many points do the two circles intersect?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Since 4 + 5 = 9 > 8, the two circles intersect internally at 2 points.\nAnswer: 2 points.",
                'options' => [
                    ['2 points', true],
                    ['1 point', false],
                    ['0 points', false],
                    ['3 points', false],
                ],
            ],
            [
                'name' => '[Board S5] If two sides of a triangle are 3 cm and 7 cm, which of the following CAN be the third side length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Third side x must satisfy 4 < x < 10.\nStep 2: 6.4 cm lies strictly between 4 cm and 10 cm.\nAnswer: 6.4 cm.",
                'options' => [
                    ['6.4 cm', true],
                    ['3 cm', false],
                    ['4 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If two angles of a triangle are 70° and 30°, what is the third angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 180° − (70° + 30°) = 80°.\nAnswer: 80°.",
                'options' => [
                    ['80°', true],
                    ['100°', false],
                    ['70°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S5] If two angles of a triangle are 90° and 85°, what is the third angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 180° − (90° + 85°) = 180° − 175° = 5°.\nAnswer: 5°.",
                'options' => [
                    ['5°', true],
                    ['15°', false],
                    ['10°', false],
                    ['25°', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the sum of the two acute angles in ANY right-angled triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: One angle is 90°, and total sum is 180°.\nStep 2: Sum of the other two angles = 180° − 90° = 90°.\nAnswer: 90°.",
                'options' => [
                    ['90°', true],
                    ['180°', false],
                    ['45°', false],
                    ['100°', false],
                ],
            ],
            [
                'name' => '[Board S5] In ∆ABC, if ∠A = 60°, ∠B = 60°, and ∠C = 60°, what is the exterior angle at C?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Exterior angle = ∠A + ∠B = 60° + 60° = 120° (or 180° − 60° = 120°).\nAnswer: 120°.",
                'options' => [
                    ['120°', true],
                    ['60°', false],
                    ['180°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following angle combinations CANNOT form a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 144° + 36° = 180°, which leaves 0° for the third angle, so no triangle exists.\nAnswer: 144° and 36°.",
                'options' => [
                    ['144° and 36°', true],
                    ['144° and 20°', false],
                    ['144° and 35°', false],
                    ['30° and 90°', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the included side when given ∠A = 40°, ∠B = 50°, and AB = 5 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Side AB lies between vertex A and vertex B, so AB = 5 cm is the included side.\nAnswer: AB (5 cm).",
                'options' => [
                    ['AB (5 cm)', true],
                    ['BC', false],
                    ['AC', false],
                    ['Altitude', false],
                ],
            ],
            [
                'name' => '[Board S5] A triangle has sides 4 cm, 4 cm, and 6 cm. How is it classified by its sides?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Two sides are equal (4 cm and 4 cm), so it is an isosceles triangle.\nAnswer: Isosceles triangle.",
                'options' => [
                    ['Isosceles triangle', true],
                    ['Equilateral triangle', false],
                    ['Scalene triangle', false],
                    ['Right-angled triangle', false],
                ],
            ],
            [
                'name' => '[Board S5] If an altitude of ∆ABC from A meets BC at D, what is ∠ADB?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: An altitude is drawn perpendicular to the base BC, so ∠ADB = 90°.\nAnswer: 90°.",
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['45°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S5] Can a triangle have two obtuse angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each obtuse angle is > 90°, so the sum of two obtuse angles is > 180°, which violates the Angle Sum Property.\nAnswer: No.",
                'options' => [
                    ['No', true],
                    ['Yes, in an isosceles triangle', false],
                    ['Yes, in a scalene triangle', false],
                    ['Only if one side is 10 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the maximum number of right angles a triangle can have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Two right angles already sum to 180°, leaving 0° for the third angle.\nStep 2: Thus a triangle can have at most 1 right angle.\nAnswer: 1.",
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['3', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] If two sides of a triangle are 6 cm and 3 cm with included angle 25°, does a triangle exist?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Any two positive side lengths with an included angle strictly between 0° and 180° (here 25°) form a unique triangle.\nAnswer: Yes.",
                'options' => [
                    ['Yes', true],
                    ['No, because 3 + 25 < 60', false],
                    ['No, because 25° is too small', false],
                    ['Only if the third side is 9 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In ∆ABC, ∠A = 30° and ∠B = 70°. What is the exterior angle at C?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Exterior angle at C = ∠A + ∠B = 30° + 70° = 100°.\nAnswer: 100°.",
                'options' => [
                    ['100°', true],
                    ['80°', false],
                    ['40°', false],
                    ['110°', false],
                ],
            ],
            [
                'name' => '[Board S5] Who is the author/compiler of '."'The Elements'".' (c. 300 BCE) that proved the Angle Sum Property using parallel lines?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Euclid (c. 300 BCE) is credited with 'The Elements'.\nAnswer: Euclid.",
                'options' => [
                    ['Euclid', true],
                    ['Virahāṅka', false],
                    ['Fibonacci', false],
                    ['Al-Uqlīdisī', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): A triangle cannot have two obtuse angles. Reason (R): The sum of two obtuse angles is greater than 180°, leaving no positive angle measure for the third angle.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): A triangle can have at most one obtuse angle. Thus A is true.\nStep 2: Check Reason (R): Two angles > 90° sum to > 180°, contradicting the 180° angle sum. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): Side lengths 10 cm, 10 cm, and 25 cm can form an isosceles triangle. Reason (R): 10 + 10 = 20, which is less than 25.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 10 + 10 = 20 < 25, so no triangle can be formed. Thus A is false.\nStep 2: Check Reason (R): 10 + 10 = 20 < 25 is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Check whether a triangle exists for: (a) 12 cm, 20 cm, 40 cm, and (b) 24, 26, 28.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 12 + 20 = 32 < 40 → Does NOT exist.\nStep 2: (b) 24 + 26 = 50 > 28 → Exists.\nAnswer: (a) Does not exist, (b) Exists.",
                'options' => [
                    ['(a) Does not exist, (b) Exists', true],
                    ['(a) Exists, (b) Does not exist', false],
                    ['Both exist', false],
                    ['Neither exists', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the third angle of a triangle when two angles are: (a) 36°, 72°, and (b) 75°, 45°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 180° − (36° + 72°) = 72°.\nStep 2: (b) 180° − (75° + 45°) = 60°.\nAnswer: 72° and 60°.",
                'options' => [
                    ['72° and 60°', true],
                    ['62° and 60°', false],
                    ['72° and 50°', false],
                    ['82° and 60°', false],
                ],
            ],
            [
                'name' => '[Board S5] In ∆ABC, ∠A = 70° and ∠B = ∠C. Find ∠B and ∠C.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 70° + 2∠B = 180° ⇒ 2∠B = 110° ⇒ ∠B = 55°.\nStep 2: Thus ∠B = ∠C = 55°.\nAnswer: 55° and 55°.",
                'options' => [
                    ['55° and 55°', true],
                    ['65° and 65°', false],
                    ['50° and 60°', false],
                    ['70° and 40°', false],
                ],
            ],
            [
                'name' => '[Board S5] What are the three cases of circle intersection when testing if sides a ≤ b ≤ c form a triangle?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Case 1: a + b = c (circles touch at one point, no triangle).\nStep 2: Case 2: a + b < c (circles do not intersect internally, no triangle).\nStep 3: Case 3: a + b > c (circles intersect internally at two points, triangle exists).\nAnswer: a + b = c (touch), a + b < c (no intersection), a + b > c (intersect internally → triangle exists).",
                'options' => [
                    ['a + b = c (touch), a + b < c (no intersection), a + b > c (intersect internally → triangle exists)', true],
                    ['a + b = c gives a right triangle', false],
                    ['a + b < c gives an obtuse triangle', false],
                    ['Only a = b = c gives a triangle', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the exterior angle at C of ∆ABC if ∠A = 62° and ∠B = 48°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Exterior angle = ∠A + ∠B = 62° + 48° = 110°.\nAnswer: 110°.",
                'options' => [
                    ['110°', true],
                    ['70°', false],
                    ['120°', false],
                    ['100°', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Check whether a triangle exists for: (a) 2, 2, 5; (b) 3, 4, 6; (c) 5, 5, 8.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 2 + 2 = 4 < 5 → No.\nStep 2: (b) 3 + 4 = 7 > 6 → Yes.\nStep 3: (c) 5 + 5 = 10 > 8 → Yes.\nAnswer: (a) No, (b) Yes, (c) Yes.",
                'options' => [
                    ['(a) No, (b) Yes, (c) Yes', true],
                    ['(a) Yes, (b) Yes, (c) Yes', false],
                    ['(a) No, (b) No, (c) Yes', false],
                    ['(a) No, (b) Yes, (c) No', false],
                ],
            ],
            [
                'name' => '[Board S5] State the rule for two angles A and B to form a triangle, and test: (a) 70°, 30°; (b) 90°, 85°; (c) 35°, 150°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Rule: 0° < A + B < 180°.\nStep 2: (a) 70° + 30° = 100° < 180° → Yes.\nStep 3: (b) 90° + 85° = 175° < 180° → Yes.\nStep 4: (c) 35° + 150° = 185° ≥ 180° → No.\nAnswer: 0° < A + B < 180°; (a) Yes, (b) Yes, (c) No.",
                'options' => [
                    ['0° < A + B < 180°; (a) Yes, (b) Yes, (c) No', true],
                    ['A + B ≤ 180°; (a) Yes, (b) Yes, (c) No', false],
                    ['0° < A + B < 180°; (a) Yes, (b) No, (c) No', false],
                    ['0° < A + B < 180°; (a) Yes, (b) Yes, (c) Yes', false],
                ],
            ],
            [
                'name' => '[Board S5] Explain using parallel lines why, if ∠A = 40° on base AB, no triangle exists when ∠B ≥ 140°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Draw ray l from A at 40° to AB.\nStep 2: Draw ray m from B parallel to l; by co-interior angles, ∠B = 180° − 40° = 140°.\nStep 3: For ∠B = 140° the rays are parallel, and for ∠B > 140° they diverge, so they never meet.\nAnswer: Co-interior angle for parallel ray is 140°, so for ∠B ≥ 140° the rays never intersect.",
                'options' => [
                    ['Co-interior angle for parallel ray is 140°, so for ∠B ≥ 140° the rays never intersect', true],
                    ['Co-interior angle is 40°, so for ∠B ≥ 40° they never intersect', false],
                    ['Because 40° + 140° = 180° makes a right angle', false],
                    ['Only if AB > 10 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Prove that an exterior angle of a triangle equals the sum of the two opposite interior angles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: By Angle Sum Property, ∠A + ∠B + ∠ACB = 180°.\nStep 2: By linear pair on straight line BCD, ∠ACD + ∠ACB = 180°.\nStep 3: Subtracting ∠ACB from both equations gives ∠ACD = ∠A + ∠B.\nAnswer: ∠A + ∠B + ∠ACB = 180° = ∠ACD + ∠ACB ⇒ ∠ACD = ∠A + ∠B.",
                'options' => [
                    ['∠A + ∠B + ∠ACB = 180° = ∠ACD + ∠ACB ⇒ ∠ACD = ∠A + ∠B', true],
                    ['∠ACD = 180° − ∠A', false],
                    ['∠ACD = ∠A − ∠B', false],
                    ['∠ACD = ∠ACB', false],
                ],
            ],
            [
                'name' => '[Board S5] Classify the following triangles: (a) 3.5 cm, 3.5 cm, 3.5 cm; (b) 1 cm, 5 cm, 5 cm; (c) 4 cm, 6 cm, 8 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) All 3 sides equal → Equilateral.\nStep 2: (b) 2 sides equal (5 cm, 5 cm) → Isosceles.\nStep 3: (c) All 3 sides unequal → Scalene.\nAnswer: (a) Equilateral, (b) Isosceles, (c) Scalene.",
                'options' => [
                    ['(a) Equilateral, (b) Isosceles, (c) Scalene', true],
                    ['(a) Isosceles, (b) Equilateral, (c) Scalene', false],
                    ['(a) Equilateral, (b) Scalene, (c) Isosceles', false],
                    ['(a) Scalene, (b) Isosceles, (c) Equilateral', false],
                ],
            ],
            [
                'name' => '[Board S5] In ∆ABC, ∠A = 50° and ∠B = 70°. Using a line XY ∥ BC through A, find ∠XAB, ∠YAC, and ∠C.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: ∠C = 180° − (50° + 70°) = 60°.\nStep 2: By alternate angles on XY ∥ BC, ∠XAB = ∠B = 70° and ∠YAC = ∠C = 60°.\nAnswer: ∠XAB = 70°, ∠YAC = 60°, ∠C = 60°.",
                'options' => [
                    ['∠XAB = 70°, ∠YAC = 60°, ∠C = 60°', true],
                    ['∠XAB = 60°, ∠YAC = 70°, ∠C = 60°', false],
                    ['∠XAB = 50°, ∠YAC = 70°, ∠C = 60°', false],
                    ['∠XAB = 70°, ∠YAC = 50°, ∠C = 60°', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Prove the Angle Sum Property of a triangle using Euclid’s parallel-line method, and find the measure of each angle of an equilateral triangle from it.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Draw XY ∥ BC through vertex A of ∆ABC.\nStep 2: ∠XAB = ∠B and ∠YAC = ∠C (alternate interior angles).\nStep 3: ∠XAB + ∠BAC + ∠YAC = 180° (straight line XY) ⇒ ∠A + ∠B + ∠C = 180°.\nStep 4: In an equilateral triangle, all 3 angles are equal: 3x = 180° ⇒ x = 60°.\nAnswer: ∠A + ∠B + ∠C = 180°; each angle of an equilateral triangle = 60°.",
                'options' => [
                    ['∠A + ∠B + ∠C = 180°; each angle of an equilateral triangle = 60°', true],
                    ['∠A + ∠B + ∠C = 180°; each angle of an equilateral triangle = 70°', false],
                    ['∠A + ∠B + ∠C = 360°; each angle = 120°', false],
                    ['∠A + ∠B + ∠C = 180°; each angle = 45°', false],
                ],
            ],
            [
                'name' => '[Board S5] Write the 4 steps to construct ∆ABC with AB = 4 cm, AC = 5 cm, and BC = 6 cm, and explain why the intersection of the two arcs gives the exact third vertex C.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Draw base AB = 4 cm.\nStep 2: With A as centre and radius 5 cm, draw an arc.\nStep 3: With B as centre and radius 6 cm, draw an arc cutting the first arc at C.\nStep 4: Join AC and BC.\nStep 5: Every point on the first arc is 5 cm from A and every point on the second arc is 6 cm from B, so their intersection C satisfies AC = 5 cm and BC = 6 cm simultaneously.\nAnswer: C lies on both circles/arcs, so AC = 5 cm and BC = 6 cm.",
                'options' => [
                    ['C lies on both circles/arcs, so AC = 5 cm and BC = 6 cm', true],
                    ['C is the midpoint of AB', false],
                    ['C is found by drawing perpendiculars from A and B', false],
                    ['C lies 4 cm from both A and B', false],
                ],
            ],
            [
                'name' => '[Board S5] Test all four sets of lengths for triangle existence and classify each valid triangle: (a) 3, 4, 5; (b) 1, 5, 5; (c) 3, 6, 9; (d) 4, 6, 8.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 3 + 4 = 7 > 5 → Exists (Scalene, Right-angled).\nStep 2: (b) 1 + 5 = 6 > 5 → Exists (Isosceles).\nStep 3: (c) 3 + 6 = 9 (not > 9) → Does NOT exist.\nStep 4: (d) 4 + 6 = 10 > 8 → Exists (Scalene).\nAnswer: (a) Exists (Scalene), (b) Exists (Isosceles), (c) Does not exist, (d) Exists (Scalene).",
                'options' => [
                    ['(a) Exists (Scalene), (b) Exists (Isosceles), (c) Does not exist, (d) Exists (Scalene)', true],
                    ['(a) Exists (Isosceles), (b) Exists (Isosceles), (c) Exists, (d) Exists (Scalene)', false],
                    ['(a) Exists (Scalene), (b) Does not exist, (c) Does not exist, (d) Exists (Scalene)', false],
                    ['(a) Exists (Equilateral), (b) Exists (Isosceles), (c) Does not exist, (d) Exists (Scalene)', false],
                ],
            ],
            [
                'name' => '[Board S5] In ∆ABC, side BC is extended to D. Given ∠ACD = 112° and ∠A = ∠B, find ∠A, ∠B, and ∠ACB.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: ∠ACB = 180° − 112° = 68° (linear pair).\nStep 2: Since exterior angle ∠ACD = ∠A + ∠B and ∠A = ∠B, we have 2∠A = 112° ⇒ ∠A = 56°.\nStep 3: Thus ∠B = 56° and ∠ACB = 68°.\nAnswer: ∠A = 56°, ∠B = 56°, ∠ACB = 68°.",
                'options' => [
                    ['∠A = 56°, ∠B = 56°, ∠ACB = 68°', true],
                    ['∠A = 68°, ∠B = 68°, ∠ACB = 44°', false],
                    ['∠A = 56°, ∠B = 68°, ∠ACB = 56°', false],
                    ['∠A = 62°, ∠B = 62°, ∠ACB = 56°', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Range of Third Side, p.159–160): A carpenter has two wooden strips of lengths 5 m and 5 m to build a triangular frame. What are all possible lengths x for the third strip, and can he use a 10 m strip?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: By triangle inequality, 5 − 5 < x < 5 + 5 ⇒ 0 < x < 10.\nStep 2: A 10 m strip equals 5 + 5 = 10, so it is NOT strictly less than 10 and cannot form a triangle.\nAnswer: 0 < x < 10 m; no, 10 m cannot be used.",
                'options' => [
                    ['0 < x < 10 m; no, 10 m cannot be used', true],
                    ['0 ≤ x ≤ 10 m; yes, 10 m can be used', false],
                    ['5 < x < 10 m; no, 10 m cannot be used', false],
                    ['0 < x < 5 m; no, 10 m cannot be used', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Angle Sum & Types of Triangles): A designer creates a triangular tile with angles 75°, 75°, and 30°. Classify the tile by both its angles and its sides, and find the exterior angle adjacent to 30°.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: All three angles (75°, 75°, 30°) are < 90°, so it is acute-angled.\nStep 2: Two angles are equal (75° = 75°), so two sides are equal → isosceles.\nStep 3: Exterior angle adjacent to 30° = 180° − 30° = 150°.\nAnswer: Acute-angled isosceles; exterior angle = 150°.",
                'options' => [
                    ['Acute-angled isosceles; exterior angle = 150°', true],
                    ['Obtuse-angled isosceles; exterior angle = 150°', false],
                    ['Acute-angled scalene; exterior angle = 105°', false],
                    ['Right-angled isosceles; exterior angle = 150°', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Set Square Altitude Construction, p.169): A student aligns a ruler along base BC of ∆ABC, places a set square on the ruler, and slides it to vertex A to draw AD ⊥ BC. If AB = 6 cm, AC = 8 cm, and BC = 10 cm (∠A = 90°), where does D lie relative to B and C?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Since ∠B and ∠C are both acute in a right triangle with ∠A = 90°, the perpendicular from A to hypotenuse BC falls strictly between B and C.\nAnswer: Strictly between B and C on segment BC.",
                'options' => [
                    ['Strictly between B and C on segment BC', true],
                    ['Outside segment BC beyond B', false],
                    ['At vertex B itself', false],
                    ['At vertex C itself', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'A Tale of Three Intersecting Lines, Board Set-5', $questionsData);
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
