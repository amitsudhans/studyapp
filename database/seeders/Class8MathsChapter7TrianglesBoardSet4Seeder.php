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

class Class8MathsChapter7TrianglesBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 7: A Tale of Three Intersecting Lines.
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
                'name' => '[Board S4] In ∆ABC, the three angles ∠CAB, ∠ABC, and ∠BCA can simply be denoted as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each angle is named by its middle vertex: ∠CAB is ∠A, ∠ABC is ∠B, and ∠BCA is ∠C.\nAnswer: ∠A, ∠B, and ∠C.",
                'options' => [
                    ['∠A, ∠B, and ∠C', true],
                    ['∠AB, ∠BC, and ∠CA', false],
                    ['∠X, ∠Y, and ∠Z', false],
                    ['∠1, ∠2, and ∠4', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following side lengths form a scalene triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A scalene triangle has three unequal sides that satisfy the triangle inequality.\nStep 2: 4 cm, 5 cm, 6 cm has three unequal sides and 4 + 5 > 6.\nAnswer: 4 cm, 5 cm, 6 cm.",
                'options' => [
                    ['4 cm, 5 cm, 6 cm', true],
                    ['4 cm, 4 cm, 6 cm', false],
                    ['3.5 cm, 3.5 cm, 3.5 cm', false],
                    ['3 cm, 4 cm, 8 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Can a triangle be constructed with side lengths 2 cm, 3 cm, and 6 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 2 + 3 = 5 < 6.\nStep 2: Since the sum of the two smaller sides is less than 6 cm, no triangle exists.\nAnswer: No.",
                'options' => [
                    ['No', true],
                    ['Yes, scalene', false],
                    ['Yes, obtuse', false],
                    ['Yes, right-angled', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following sets of lengths satisfies the triangle inequality?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: For (1, 100, 100): 1 + 100 = 101 > 100.\nStep 2: All other sets fail (1+1<5, 3+6=9, 10+10<25).\nAnswer: 1, 100, 100.",
                'options' => [
                    ['1, 100, 100', true],
                    ['1, 1, 5', false],
                    ['3, 6, 9', false],
                    ['10, 10, 25', false],
                ],
            ],
            [
                'name' => '[Board S4] If two sides of a triangle are 5 cm and 5 cm, which of the following CAN be the third side length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Third side must satisfy 0 < x < 10.\nStep 2: 4.9 cm lies strictly between 0 and 10.\nAnswer: 4.9 cm.",
                'options' => [
                    ['4.9 cm', true],
                    ['10 cm', false],
                    ['12 cm', false],
                    ['0 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] If two sides of a triangle are 3 cm and 7 cm, which of the following CANNOT be the third side length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Third side must satisfy 4 < x < 10.\nStep 2: 10 cm is not strictly less than 10 (3 + 7 = 10), so 10 cm fails.\nAnswer: 10 cm.",
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['7 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following pairs of angles CANNOT form a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Sum of two angles must be < 180°.\nStep 2: 50° + 150° = 200° ≥ 180°, so it cannot form a triangle.\nAnswer: 50° and 150°.",
                'options' => [
                    ['50° and 150°', true],
                    ['70° and 30°', false],
                    ['90° and 85°', false],
                    ['75° and 45°', false],
                ],
            ],
            [
                'name' => '[Board S4] Two angles of a triangle are 25° and 60°. What is the third angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 180° − (25° + 60°) = 180° − 85° = 95°.\nAnswer: 95°.",
                'options' => [
                    ['95°', true],
                    ['85°', false],
                    ['105°', false],
                    ['75°', false],
                ],
            ],
            [
                'name' => '[Board S4] In ∆ABC, ∠A = 90° and ∠B = 45°. What is ∠C?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠C = 180° − (90° + 45°) = 45°.\nAnswer: 45°.",
                'options' => [
                    ['45°', true],
                    ['90°', false],
                    ['60°', false],
                    ['35°', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the exterior angle at vertex C of ∆ABC if ∠A = 35° and ∠B = 75°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Exterior angle = ∠A + ∠B = 35° + 75° = 110°.\nAnswer: 110°.",
                'options' => [
                    ['110°', true],
                    ['70°', false],
                    ['40°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S4] If an exterior angle of a triangle is 95° and one opposite interior angle is 40°, what is the other opposite interior angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 95° − 40° = 55°.\nAnswer: 55°.",
                'options' => [
                    ['55°', true],
                    ['85°', false],
                    ['45°', false],
                    ['135°', false],
                ],
            ],
            [
                'name' => '[Board S4] In Case 1 of circle construction (circles touch at one point), what happens when we try to form a triangle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: When the two circles touch at one point on AB, that point lies on AB itself (collinear with A and B).\nStep 2: Therefore, no triangle is formed.\nAnswer: No triangle is formed because the point lies on AB.",
                'options' => [
                    ['No triangle is formed because the point lies on AB', true],
                    ['An equilateral triangle is formed', false],
                    ['A right-angled triangle is formed', false],
                    ['Two triangles are formed', false],
                ],
            ],
            [
                'name' => '[Board S4] A triangle has angles 100°, 40°, and 40°. How is it classified by its angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: One angle is 100° (> 90°), so it is an obtuse-angled triangle.\nAnswer: Obtuse-angled triangle.",
                'options' => [
                    ['Obtuse-angled triangle', true],
                    ['Acute-angled triangle', false],
                    ['Right-angled triangle', false],
                    ['Equilateral triangle', false],
                ],
            ],
            [
                'name' => '[Board S4] A triangle has sides 3 cm, 180°, 7 cm (two sides and included angle). Can this triangle be constructed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: An included angle of 180° forms a straight line, not a triangle.\nAnswer: No.",
                'options' => [
                    ['No', true],
                    ['Yes, an obtuse triangle', false],
                    ['Yes, a scalene triangle', false],
                    ['Yes, a right triangle', false],
                ],
            ],
            [
                'name' => '[Board S4] If one angle of a triangle is 30°, what must the second angle be less than for a triangle to exist?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Sum of two angles < 180° ⇒ 30° + B < 180° ⇒ B < 150°.\nAnswer: 150°.",
                'options' => [
                    ['150°', true],
                    ['180°', false],
                    ['90°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S4] If one angle of a triangle is 54°, which of the following CANNOT be the second angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Second angle must be < 180° − 54° = 126°.\nStep 2: 134° ≥ 126°, so 134° cannot be the second angle.\nAnswer: 134°.",
                'options' => [
                    ['134°', true],
                    ['90°', false],
                    ['64°', false],
                    ['100°', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the length of the altitude from A to BC in ∆ABC if BC = 5 cm, AB = 6 cm, CA = 5 cm (where AD ⊥ BC)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The altitude from A to BC is the perpendicular distance from A to BC, which is shorter than AB = 6 cm and CA = 5 cm (in fact, AD < 5 cm).\nAnswer: Less than 5 cm.",
                'options' => [
                    ['Less than 5 cm', true],
                    ['6 cm', false],
                    ['11 cm', false],
                    ['Greater than 6 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] When two angles A and B of a triangle are given along with the included side, which angle sum guarantees a triangle exists?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A triangle exists whenever 0° < A + B < 180°.\nAnswer: A + B < 180° (and > 0°).",
                'options' => [
                    ['A + B < 180° (and > 0°)', true],
                    ['A + B = 180°', false],
                    ['A + B > 180°', false],
                    ['A + B = 360°', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): A right-angled triangle has two sides that are also its altitudes. Reason (R): The two sides forming the 90° angle are perpendicular to each other.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): In a right-angled triangle, the two legs are altitudes. Thus A is true.\nStep 2: Check Reason (R): Because they meet at 90°, each leg is perpendicular to the other. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): Changing the included side length from 5 cm to 7 cm between two fixed angles 60° and 70° changes the third angle. Reason (R): The third angle of any triangle is always 180° minus the sum of the other two angles.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Changing the included side length does NOT change the third angle (it stays 50°). Thus A is false.\nStep 2: Check Reason (R): Third angle = 180° − (sum of the other two angles) is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Check whether a triangle exists for: (a) 3, 4, 8; (b) 4, 5, 8.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 3 + 4 = 7 < 8 → Does NOT exist.\nStep 2: (b) 4 + 5 = 9 > 8 → Exists.\nAnswer: (a) Does not exist, (b) Exists.",
                'options' => [
                    ['(a) Does not exist, (b) Exists', true],
                    ['(a) Exists, (b) Does not exist', false],
                    ['Both exist', false],
                    ['Neither exists', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the third angle of ∆ABC if ∠A = 45° and ∠B = 80°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: ∠C = 180° − (45° + 80°) = 180° − 125° = 55°.\nAnswer: 55°.",
                'options' => [
                    ['55°', true],
                    ['65°', false],
                    ['45°', false],
                    ['35°', false],
                ],
            ],
            [
                'name' => '[Board S4] In ∆ABC, ∠B = ∠C and ∠A = 40°. Find ∠B and ∠C.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 40° + 2∠B = 180° ⇒ 2∠B = 140° ⇒ ∠B = 70°.\nStep 2: Thus ∠B = ∠C = 70°.\nAnswer: 70° and 70°.",
                'options' => [
                    ['70° and 70°', true],
                    ['60° and 80°', false],
                    ['65° and 65°', false],
                    ['50° and 90°', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the possible range for the third side x of a triangle with two sides 1 cm and 100 cm? Give 2 decimal examples.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 100 − 1 < x < 100 + 1 ⇒ 99 < x < 101.\nStep 2: Two decimal examples: 99.5 cm and 100.7 cm.\nAnswer: 99 < x < 101 (e.g., 99.5 cm, 100.7 cm).",
                'options' => [
                    ['99 < x < 101 (e.g., 99.5 cm, 100.7 cm)', true],
                    ['1 < x < 100 (e.g., 50.5 cm, 99.5 cm)', false],
                    ['99 ≤ x ≤ 101 (e.g., 99 cm, 101 cm)', false],
                    ['100 < x < 101 (e.g., 100.5 cm, 100.7 cm)', false],
                ],
            ],
            [
                'name' => '[Board S4] An exterior angle of a triangle is 115° and one opposite interior angle is 45°. Find the other two interior angles of the triangle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Adjacent interior angle = 180° − 115° = 65°.\nStep 2: Other opposite interior angle = 115° − 45° = 70°.\nAnswer: 70° and 65°.",
                'options' => [
                    ['70° and 65°', true],
                    ['60° and 75°', false],
                    ['55° and 80°', false],
                    ['70° and 45°', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Check whether a triangle exists for: (a) 1, 1, 5; (b) 5, 10, 12; (c) 50, 50, 50.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 1 + 1 = 2 < 5 → Does NOT exist.\nStep 2: (b) 5 + 10 = 15 > 12 → Exists.\nStep 3: (c) 50 + 50 = 100 > 50 → Exists (equilateral).\nAnswer: (a) Does not exist, (b) Exists, (c) Exists.",
                'options' => [
                    ['(a) Does not exist, (b) Exists, (c) Exists', true],
                    ['(a) Exists, (b) Exists, (c) Exists', false],
                    ['(a) Does not exist, (b) Does not exist, (c) Exists', false],
                    ['(a) Does not exist, (b) Exists, (c) Does not exist', false],
                ],
            ],
            [
                'name' => '[Board S4] Explain why we only need to check if (sum of the two smaller sides > longest side) to verify the triangle inequality for all three sides.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Let a ≤ b ≤ c be the three lengths, so c is the longest.\nStep 2: Since c ≥ a and c ≥ b, we automatically have a < b + c and b < a + c.\nStep 3: Therefore, only the third inequality c < a + b needs to be checked.\nAnswer: Because the two smaller sides are already less than the longest side + another side; only longest < sum of smaller two must be checked.",
                'options' => [
                    ['Because the two smaller sides are already less than the longest side + another side; only longest < sum of smaller two must be checked', true],
                    ['Because all three sides are always equal', false],
                    ['Because the longest side is always equal to the sum of the other two', false],
                    ['Because the smallest side is always 1', false],
                ],
            ],
            [
                'name' => '[Board S4] Using the parallel-line method, find the third angle of a triangle when two angles are: (a) 150°, 15° and (b) 90°, 30°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 180° − (150° + 15°) = 15°.\nStep 2: (b) 180° − (90° + 30°) = 60°.\nAnswer: (a) 15°, (b) 60°.",
                'options' => [
                    ['(a) 15°, (b) 60°', true],
                    ['(a) 25°, (b) 60°', false],
                    ['(a) 15°, (b) 50°', false],
                    ['(a) 30°, (b) 60°', false],
                ],
            ],
            [
                'name' => '[Board S4] Classify triangles based on: (a) equality of sides (3 types), and (b) angle measures (3 types).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: By sides: Equilateral (3 equal sides), Isosceles (2 equal sides), Scalene (3 different sides).\nStep 2: By angles: Acute-angled (all 3 angles < 90°), Right-angled (one 90° angle), Obtuse-angled (one angle > 90°).\nAnswer: Sides: Equilateral, Isosceles, Scalene; Angles: Acute-angled, Right-angled, Obtuse-angled.",
                'options' => [
                    ['Sides: Equilateral, Isosceles, Scalene; Angles: Acute-angled, Right-angled, Obtuse-angled', true],
                    ['Sides: Acute, Right, Obtuse; Angles: Equilateral, Isosceles, Scalene', false],
                    ['Sides: Equilateral, Scalene only; Angles: Right, Obtuse only', false],
                    ['Sides: Regular, Irregular; Angles: Linear, Vertical', false],
                ],
            ],
            [
                'name' => '[Board S4] In ∆ABC, ∠A = 50° and ∠B = 60°. Extend BC to D to form exterior angle ∠ACD. Find ∠ACB and ∠ACD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: ∠ACB = 180° − (50° + 60°) = 70°.\nStep 2: ∠ACD = 180° − 70° = 110°.\nAnswer: ∠ACB = 70° and ∠ACD = 110°.",
                'options' => [
                    ['∠ACB = 70° and ∠ACD = 110°', true],
                    ['∠ACB = 110° and ∠ACD = 70°', false],
                    ['∠ACB = 60° and ∠ACD = 120°', false],
                    ['∠ACB = 70° and ∠ACD = 120°', false],
                ],
            ],
            [
                'name' => '[Board S4] Construct/describe ∆ABC with BC = 5 cm, AB = 6 cm, CA = 5 cm. What kind of triangle is ∆ABC, and which vertex is opposite the unequal side?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Since BC = CA = 5 cm (two equal sides) and AB = 6 cm, ∆ABC is an isosceles triangle.\nStep 2: The unequal side is AB = 6 cm, and the vertex opposite AB is C.\nAnswer: Isosceles triangle; vertex C is opposite the unequal side AB.",
                'options' => [
                    ['Isosceles triangle; vertex C is opposite the unequal side AB', true],
                    ['Equilateral triangle; vertex A is opposite AB', false],
                    ['Scalene triangle; vertex B is opposite AB', false],
                    ['Isosceles triangle; vertex A is opposite the unequal side AB', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Prove the Angle Sum Property of ∆ABC using a line XY parallel to BC through A, and use it to find the angles of ∆ABC if ∠A : ∠B : ∠C = 1 : 2 : 3.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Draw XY ∥ BC through A. Then ∠XAB = ∠B and ∠YAC = ∠C (alternate angles), and ∠XAB + ∠BAC + ∠YAC = 180° ⇒ ∠A + ∠B + ∠C = 180°.\nStep 2: Let the angles be x, 2x, 3x.\nStep 3: x + 2x + 3x = 180° ⇒ 6x = 180° ⇒ x = 30°.\nStep 4: Angles are 30°, 60°, and 90° (a right-angled scalene triangle).\nAnswer: Angles are 30°, 60°, and 90°.",
                'options' => [
                    ['Angles are 30°, 60°, and 90°', true],
                    ['Angles are 20°, 40°, and 120°', false],
                    ['Angles are 45°, 45°, and 90°', false],
                    ['Angles are 30°, 75°, and 75°', false],
                ],
            ],
            [
                'name' => '[Board S4] For a triangle with two sides 10 cm and 15 cm, test whether a third side of (a) 30 cm, (b) 25 cm, (c) 20 cm, and (d) 5 cm can form a triangle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Third side x must satisfy 15 − 10 < x < 15 + 10, i.e., 5 < x < 25.\nStep 2: (a) 30 cm > 25 → No.\nStep 3: (b) 25 cm = 25 (not < 25) → No.\nStep 4: (c) 20 cm lies in (5, 25) → Yes.\nStep 5: (d) 5 cm = 5 (not > 5) → No.\nAnswer: (a) No, (b) No, (c) Yes, (d) No.",
                'options' => [
                    ['(a) No, (b) No, (c) Yes, (d) No', true],
                    ['(a) No, (b) Yes, (c) Yes, (d) Yes', false],
                    ['(a) Yes, (b) No, (c) Yes, (d) No', false],
                    ['(a) No, (b) No, (c) No, (d) No', false],
                ],
            ],
            [
                'name' => '[Board S4] Write the steps to construct ∆ABC with AB = 5 cm, AC = 4 cm, and ∠A = 45° (SAS), and ∆PQR with PQ = 5 cm, ∠P = 45°, and ∠Q = 80° (ASA).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: For SAS (∆ABC): Draw AB = 5 cm, construct ∠A = 45°, mark AC = 4 cm on the arm, and join BC.\nStep 2: For ASA (∆PQR): Draw PQ = 5 cm, construct ∠P = 45° at P and ∠Q = 80° at Q, and mark their intersection as R.\nAnswer: SAS: draw base, angle, mark second side, join; ASA: draw base, two angles at endpoints, mark intersection.",
                'options' => [
                    ['SAS: draw base, angle, mark second side, join; ASA: draw base, two angles at endpoints, mark intersection', true],
                    ['Both use three arcs without a protractor', false],
                    ['SAS uses two angles and ASA uses three sides', false],
                    ['Neither can be constructed with a ruler and protractor', false],
                ],
            ],
            [
                'name' => '[Board S4] In ∆ABC, ∠A = 70°, ∠B = 50°. Find ∠C, the exterior angle at C, the exterior angle at A, and the exterior angle at B. Find the sum of all three exterior angles.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: ∠C = 180° − (70° + 50°) = 60°.\nStep 2: Exterior at C = 180° − 60° = 120°.\nStep 3: Exterior at A = 180° − 70° = 110°.\nStep 4: Exterior at B = 180° − 50° = 130°.\nStep 5: Sum of exterior angles = 120° + 110° + 130° = 360°.\nAnswer: ∠C = 60°; exteriors: 120°, 110°, 130°; sum = 360°.",
                'options' => [
                    ['∠C = 60°; exteriors: 120°, 110°, 130°; sum = 360°', true],
                    ['∠C = 60°; exteriors: 120°, 110°, 130°; sum = 180°', false],
                    ['∠C = 50°; exteriors: 130°, 110°, 130°; sum = 370°', false],
                    ['∠C = 60°; exteriors: 110°, 120°, 140°; sum = 370°', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Circle & Isosceles Triangles, p.150): A circle has centre O and radius 6 cm. Points P and Q are marked on the circle (not diametrically opposite) and joined to O and to each other. What type of triangle is ∆OPQ, and if ∠POQ = 50°, what are ∠OPQ and ∠OQP?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: OP = OQ = 6 cm (radii of the same circle), so ∆OPQ is isosceles.\nStep 2: Since OP = OQ, ∠OPQ = ∠OQP.\nStep 3: ∠OPQ = ∠OQP = (180° − 50°) ÷ 2 = 65°.\nAnswer: Isosceles triangle; ∠OPQ = ∠OQP = 65°.",
                'options' => [
                    ['Isosceles triangle; ∠OPQ = ∠OQP = 65°', true],
                    ['Equilateral triangle; ∠OPQ = ∠OQP = 60°', false],
                    ['Scalene triangle; ∠OPQ = 60°, ∠OQP = 70°', false],
                    ['Isosceles triangle; ∠OPQ = ∠OQP = 50°', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Angle Existence Check, p.163): A surveyor measures two angles from the ends of a 50 m baseline AB: ∠A = 54° and ∠B = 134°. Can the two sighting lines meet to form a triangle?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Sum of the two angles = 54° + 134° = 188°.\nStep 2: Since 188° ≥ 180°, the two sighting lines diverge and never meet to form a triangle.\nAnswer: No, because 54° + 134° = 188° ≥ 180°.",
                'options' => [
                    ['No, because 54° + 134° = 188° ≥ 180°', true],
                    ['Yes, with third angle 8°', false],
                    ['Yes, because 50 m is long enough', false],
                    ['No, because 54° is acute', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Equilateral vs. Isosceles Exploration, p.171): A student tries to build: (i) an obtuse-angled equilateral triangle, and (ii) an obtuse-angled isosceles triangle with angles 120°, 30°, 30°. Which one succeeds?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: An equilateral triangle always has angles 60°, 60°, 60°, so it can never be obtuse-angled.\nStep 2: 120° + 30° + 30° = 180° has two equal angles (30°, 30°) and one obtuse angle (120°), so an obtuse-angled isosceles triangle succeeds.\nAnswer: Only (ii) the obtuse-angled isosceles triangle succeeds.",
                'options' => [
                    ['Only (ii) the obtuse-angled isosceles triangle succeeds', true],
                    ['Only (i) succeeds', false],
                    ['Both (i) and (ii) succeed', false],
                    ['Neither succeeds', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'A Tale of Three Intersecting Lines, Board Set-4', $questionsData);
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
