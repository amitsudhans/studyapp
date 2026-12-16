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

class Class8MathsChapter5ParallelLinesBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 5: Parallel and Intersecting Lines.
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
                'name' => 'Chapter 5: Parallel and Intersecting Lines',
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
                'name' => '[Board S2] Adjacent angles formed by two intersecting lines that together form a straight line are called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Two adjacent angles formed by intersecting lines whose non-common arms form a straight line are called a linear pair.\nAnswer: Linear pair.",
                'options' => [
                    ['Linear pair', true],
                    ['Vertically opposite angles', false],
                    ['Corresponding angles', false],
                    ['Alternate angles', false],
                ],
            ],
            [
                'name' => '[Board S2] If two lines intersect and one of the angles is 75°, what is the vertically opposite angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Vertically opposite angles are always equal.\nStep 2: Therefore, the vertically opposite angle is 75°.\nAnswer: 75°.",
                'options' => [
                    ['75°', true],
                    ['105°', false],
                    ['15°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S2] How are adjacent edges of a plain square sheet of paper related to each other?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Adjacent edges of a square meet at a right angle (90°).\nStep 2: Lines that intersect at 90° are perpendicular to each other.\nAnswer: Perpendicular.",
                'options' => [
                    ['Perpendicular', true],
                    ['Parallel', false],
                    ['Non-intersecting', false],
                    ['Obtuse', false],
                ],
            ],
            [
                'name' => '[Board S2] Which symbol is used on geometry diagrams to show that two lines are parallel?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: An arrow mark (>) on both lines indicates they are parallel.\nStep 2: A second set of parallel lines uses double arrows (>>).\nAnswer: Arrow mark (>).",
                'options' => [
                    ['Arrow mark (>)', true],
                    ['Square symbol', false],
                    ['Degree symbol (°)', false],
                    ['Plus sign (+)', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.14, transversal t cuts lines l and m, forming angles 1, 2, 3, 4 at l and 5, 6, 7, 8 at m. Which angle is the corresponding angle to ∠1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠1 is in the top-left position at line l.\nStep 2: ∠5 is in the top-left position at line m, so ∠1 and ∠5 are corresponding angles.\nAnswer: ∠5.",
                'options' => [
                    ['∠5', true],
                    ['∠6', false],
                    ['∠7', false],
                    ['∠3', false],
                ],
            ],
            [
                'name' => '[Board S2] If a line drawn on a table and a line drawn on a classroom blackboard never meet, are they necessarily parallel?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Parallel lines must lie on the same plane.\nStep 2: A line on a table and a line on a blackboard lie in different planes, so they are not parallel.\nAnswer: No, because they do not lie on the same plane.",
                'options' => [
                    ['No, because they do not lie on the same plane', true],
                    ['Yes, any two lines that never meet are parallel', false],
                    ['Yes, if they have equal lengths', false],
                    ['Only if they are both horizontal', false],
                ],
            ],
            [
                'name' => '[Board S2] If two lines are NOT parallel, can the corresponding angles formed by a transversal ever be equal?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Equality of corresponding angles is both necessary and sufficient for lines to be parallel.\nStep 2: Therefore, if two lines are not parallel, corresponding angles can never be equal.\nAnswer: No, never.",
                'options' => [
                    ['No, never', true],
                    ['Yes, sometimes', false],
                    ['Yes, if the transversal is perpendicular to one line', false],
                    ['Always', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.25, ∠d and ∠f are alternate angles on parallel lines l and m. If ∠f = 120°, what is ∠d?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Alternate angles formed by a transversal on parallel lines are equal.\nStep 2: Thus ∠d = ∠f = 120°.\nAnswer: 120°.",
                'options' => [
                    ['120°', true],
                    ['60°', false],
                    ['90°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the sum of two interior angles on the same side of a transversal intersecting a pair of parallel lines?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Co-interior (interior angles on the same side of the transversal) angles between parallel lines always add up to 180°.\nAnswer: 180°.",
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['360°', false],
                    ['100°', false],
                ],
            ],
            [
                'name' => '[Board S2] Two parallel lines are cut by a transversal. If one interior angle on the same side is 72°, what is the other interior angle on that side?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Sum of interior angles on the same side = 180°.\nStep 2: Other angle = 180° − 72° = 108°.\nAnswer: 108°.",
                'options' => [
                    ['108°', true],
                    ['72°', false],
                    ['18°', false],
                    ['118°', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.30, angle g° is vertically opposite to 122° (or forms a linear pair with 58°). What is g?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Linear pair with 58° gives g = 180° − 58° = 122°.\nAnswer: 122°.",
                'options' => [
                    ['122°', true],
                    ['58°', false],
                    ['62°', false],
                    ['132°', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.30, angle j° corresponds to 97° on parallel lines. What is j?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Corresponding angles on parallel lines are equal, so j = 97°.\nAnswer: 97°.",
                'options' => [
                    ['97°', true],
                    ['83°', false],
                    ['27°', false],
                    ['124°', false],
                ],
            ],
            [
                'name' => '[Board S2] If line segment FG and line segment FH meet at endpoint F at an angle of 115.3°, what kind of angle is ∠GFH?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 115.3° is greater than 90° and less than 180°.\nStep 2: Therefore, it is an obtuse angle.\nAnswer: Obtuse angle.",
                'options' => [
                    ['Obtuse angle', true],
                    ['Acute angle', false],
                    ['Right angle', false],
                    ['Straight angle', false],
                ],
            ],
            [
                'name' => '[Board S2] In a square sheet folded horizontally n times, what is the number of parallel horizontal lines when n = 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Formula = 2^n + 1.\nStep 2: For n = 4: 2^4 + 1 = 16 + 1 = 17.\nAnswer: 17.",
                'options' => [
                    ['17', true],
                    ['9', false],
                    ['16', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S2] If line l is perpendicular to line t, and line m is also perpendicular to line t (all in one plane), how are lines l and m related?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Both l and m make 90° corresponding angles with t.\nStep 2: Therefore, l and m are parallel.\nAnswer: Parallel to each other.",
                'options' => [
                    ['Parallel to each other', true],
                    ['Perpendicular to each other', false],
                    ['Intersecting at 45°', false],
                    ['Coincident', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.30, angle i° is alternate to 54° on parallel lines. What is i?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Alternate angles on parallel lines are equal, so i = 54°.\nAnswer: 54°.",
                'options' => [
                    ['54°', true],
                    ['56°', false],
                    ['70°', false],
                    ['126°', false],
                ],
            ],
            [
                'name' => '[Board S2] When a vertical fold is made across horizontal parallel creases in a square sheet, the vertical line is ______ to the horizontal lines.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Vertical and horizontal creases meet at 90°.\nStep 2: Therefore, the vertical line is perpendicular to the horizontal lines.\nAnswer: Perpendicular.",
                'options' => [
                    ['Perpendicular', true],
                    ['Parallel', false],
                    ['Equal', false],
                    ['Collinear', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.30, angle h° is equal to 75° by corresponding angles on parallel lines. What is the supplement of h°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Supplement of 75° = 180° − 75° = 105°.\nAnswer: 105°.",
                'options' => [
                    ['105°', true],
                    ['75°', false],
                    ['15°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): If a transversal intersects two parallel lines, the interior angles on the same side of the transversal add up to 180°. Reason (R): One interior angle equals the corresponding exterior angle, which forms a linear pair with the other interior angle.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Co-interior angles between parallel lines sum to 180°. Thus A is true.\nStep 2: Check Reason (R): Using linear pair + corresponding angles proves ∠3 + ∠6 = 180°. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): Two lines that never meet in 3D space are always parallel. Reason (R): Parallel lines must lie on the same plane and never meet.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Lines in different planes (e.g., on a table and on a blackboard) may never meet without being parallel. Thus A is false.\nStep 2: Check Reason (R): By definition, parallel lines lie on the same plane and never meet. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Two straight lines intersect at a point. One of the four angles is 110°. Find the measures of the remaining three angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: The vertically opposite angle is equal to 110°.\nStep 2: Each adjacent angle forms a linear pair with 110°, so each is 180° − 110° = 70°.\nAnswer: 70°, 110°, and 70°.",
                'options' => [
                    ['70°, 110°, and 70°', true],
                    ['110°, 110°, and 70°', false],
                    ['80°, 110°, and 80°', false],
                    ['70°, 70°, and 70°', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.14, transversal t cuts lines l and m. List all four pairs of corresponding angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Top-left pair: ∠1 and ∠5.\nStep 2: Top-right pair: ∠2 and ∠6.\nStep 3: Bottom-right pair: ∠3 and ∠7.\nStep 4: Bottom-left pair: ∠4 and ∠8.\nAnswer: (∠1, ∠5), (∠2, ∠6), (∠3, ∠7), (∠4, ∠8).",
                'options' => [
                    ['(∠1, ∠5), (∠2, ∠6), (∠3, ∠7), (∠4, ∠8)', true],
                    ['(∠1, ∠3), (∠2, ∠4), (∠5, ∠7), (∠6, ∠8)', false],
                    ['(∠1, ∠7), (∠2, ∠8), (∠3, ∠5), (∠4, ∠6)', false],
                    ['(∠1, ∠6), (∠2, ∠5), (∠3, ∠8), (∠4, ∠7)', false],
                ],
            ],
            [
                'name' => '[Board S2] How do you spot perpendicular lines and parallel lines on square grid paper (Fig. 5.11)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Perpendicular lines meet at a 90° right angle (such as vertical and horizontal grid lines).\nStep 2: Parallel lines always remain the same distance apart and never intersect.\nAnswer: Perpendicular lines meet at 90°; parallel lines stay equidistant.",
                'options' => [
                    ['Perpendicular lines meet at 90°; parallel lines stay equidistant', true],
                    ['Perpendicular lines stay equidistant; parallel lines meet at 90°', false],
                    ['Both meet at 45°', false],
                    ['Parallel lines always have equal lengths', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.31(i), two horizontal parallel lines are cut by two transversals, with an interior angle of 100° on one and an exterior angle of 42° on the other. Find angle a°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: The angle corresponding to 42° on the lower parallel line is 42°.\nStep 2: Angle a° and 42° form a linear pair on the upper parallel line.\nStep 3: a = 180° − 42° = 138°.\nAnswer: 138°.",
                'options' => [
                    ['138°', true],
                    ['100°', false],
                    ['80°', false],
                    ['42°', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.31(iv), two parallel lines are cut by a perpendicular line and a slanted line making 67° with the base. Find angle a°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Because the base and vertical form a 90° right angle and the two slanted lines are parallel, the angle at the base of the right triangle is 67°.\nStep 2: In the right triangle, a + 67° + 90° = 180° ⇒ a = 90° − 67° = 23°.\nAnswer: 23°.",
                'options' => [
                    ['23°', true],
                    ['67°', false],
                    ['33°', false],
                    ['113°', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Describe the step-by-step method to draw a line parallel to a given line l passing through an external point A using a ruler and a set square.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Place one edge of the set square along the given line l.\nStep 2: Hold the ruler firmly against another edge of the set square.\nStep 3: Slide the set square along the fixed ruler until its first edge reaches point A.\nStep 4: Draw a line along that edge through point A; this line is parallel to l.\nAnswer: Align set square to l, anchor ruler against it, slide to A, and draw.",
                'options' => [
                    ['Align set square to l, anchor ruler against it, slide to A, and draw', true],
                    ['Draw two random lines through A and measure with a compass', false],
                    ['Place ruler on A and rotate until it looks parallel', false],
                    ['Fold the paper along l and cut at A', false],
                ],
            ],
            [
                'name' => '[Board S2] Parallel lines l and m are intersected by transversal t. If ∠3 = 50°, prove without measuring that its co-interior angle ∠6 = 130°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: ∠2 and ∠3 form a linear pair on line l, so ∠2 = 180° − 50° = 130°.\nStep 2: Since l ∥ m, corresponding angles ∠2 and ∠6 are equal.\nStep 3: Therefore, ∠6 = 130°.\nAnswer: ∠2 = 180° − 50° = 130°, and ∠6 = ∠2 = 130° (corresponding angles).",
                'options' => [
                    ['∠2 = 180° − 50° = 130°, and ∠6 = ∠2 = 130° (corresponding angles)', true],
                    ['∠6 = 50° because they are vertically opposite', false],
                    ['∠6 = 90° − 50° = 40°', false],
                    ['∠6 = 180° − 130° = 50°', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the marked angles in Fig. 5.30: (a) a° (alternate to 48°), (b) c° (linear pair with 99°), and (c) f° (linear pair with 132°).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: a° is alternate to 48° on parallel lines, so a = 48°.\nStep 2: c° + 99° = 180°, so c = 81°.\nStep 3: f° + 132° = 180°, so f = 48°.\nAnswer: a = 48°, c = 81°, f = 48°.",
                'options' => [
                    ['a = 48°, c = 81°, f = 48°', true],
                    ['a = 132°, c = 81°, f = 48°', false],
                    ['a = 48°, c = 99°, f = 132°', false],
                    ['a = 48°, c = 81°, f = 132°', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.31(ii) and (iii), find a°: in (ii) double-arrow parallel lines have 62°; in (iii) three horizontal parallel lines have 110° at top and 35° in middle.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: In (ii), a° and 62° are co-interior supplements on parallel lines: a = 180° − 62° = 118°.\nStep 2: In (iii), the angle below the top parallel line on the same side as 110° is 180° − 110° = 70°.\nStep 3: Adding 35° gives 70° + 35° = 105°, so by alternate/corresponding angles a = 105°.\nAnswer: (ii) 118° and (iii) 105°.",
                'options' => [
                    ['(ii) 118° and (iii) 105°', true],
                    ['(ii) 62° and (iii) 110°', false],
                    ['(ii) 118° and (iii) 75°', false],
                    ['(ii) 128° and (iii) 105°', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.14, explain why it is impossible for five angles (say 6, 5, 4, 3, and 2) formed by a transversal intersecting two lines to all have different measurements.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Angles ∠2 and ∠4 are vertically opposite angles at line l.\nStep 2: Vertically opposite angles are always equal, so ∠2 = ∠4.\nStep 3: Hence, angles 6, 5, 4, 3, and 2 cannot all be distinct.\nAnswer: No, because ∠2 = ∠4 (vertically opposite angles).",
                'options' => [
                    ['No, because ∠2 = ∠4 (vertically opposite angles)', true],
                    ['Yes, because there are 8 angles in total', false],
                    ['No, because ∠5 = ∠6', false],
                    ['Only if the lines are parallel', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.13, line segment a is drawn on dot paper along with b and c. How do we decide whether b or c is parallel to a?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Parallel lines always remain at the exact same perpendicular distance apart.\nStep 2: Observing the grid/dot spacing, line b tilts toward a while line c stays equidistant from a.\nStep 3: Therefore, line c is parallel to line a.\nAnswer: Line c is parallel to line a because they remain equidistant.",
                'options' => [
                    ['Line c is parallel to line a because they remain equidistant', true],
                    ['Line b is parallel to line a because it is longer', false],
                    ['Both b and c are parallel to a', false],
                    ['Neither b nor c is parallel to a', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] In Fig. 5.26, parallel lines l and m are intersected by transversal t, and ∠6 = 135°. Find the measures of all remaining seven angles (∠1, ∠2, ∠3, ∠4, ∠5, ∠7, ∠8) with proper geometric reasons.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: ∠2 = ∠6 = 135° (corresponding angles).\nStep 2: ∠8 = ∠6 = 135° (vertically opposite angles).\nStep 3: ∠4 = ∠8 = 135° (corresponding angles).\nStep 4: ∠5 + ∠6 = 180° (linear pair) ⇒ ∠5 = 180° − 135° = 45°.\nStep 5: ∠1 = ∠5 = 45° (corresponding), ∠7 = ∠5 = 45° (vertically opposite), ∠3 = ∠7 = 45° (corresponding).\nAnswer: ∠2, ∠4, ∠8 = 135°; ∠1, ∠3, ∠5, ∠7 = 45°.",
                'options' => [
                    ['∠2, ∠4, ∠8 = 135°; ∠1, ∠3, ∠5, ∠7 = 45°', true],
                    ['∠2, ∠4, ∠8 = 45°; ∠1, ∠3, ∠5, ∠7 = 135°', false],
                    ['∠1, ∠2, ∠3, ∠4 = 135°; ∠5, ∠7, ∠8 = 45°', false],
                    ['∠2, ∠5, ∠8 = 135°; ∠1, ∠3, ∠4, ∠7 = 45°', false],
                ],
            ],
            [
                'name' => '[Board S2] Find all ten marked angles a through j in Fig. 5.30: (a=48°, b=52°, c=81°, d=99°, e=69°, f=48°, g=122°, h=75°, i=54°, j=97°). State the values of e, f, g, h, i, and j.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: e = 69° (corresponding angle to 69° on parallel lines).\nStep 2: f = 180° − 132° = 48° (linear pair with corresponding 132°).\nStep 3: g = 180° − 58° = 122° (linear pair / vertically opposite to 122°).\nStep 4: h = 75° (corresponding angle to 75°); i = 54° (alternate angle to 54°); j = 97° (corresponding angle to 97°).\nAnswer: e = 69°, f = 48°, g = 122°, h = 75°, i = 54°, j = 97°.",
                'options' => [
                    ['e = 69°, f = 48°, g = 122°, h = 75°, i = 54°, j = 97°', true],
                    ['e = 83°, f = 132°, g = 58°, h = 120°, i = 70°, j = 27°', false],
                    ['e = 69°, f = 48°, g = 122°, h = 120°, i = 56°, j = 97°', false],
                    ['e = 97°, f = 48°, g = 122°, h = 75°, i = 54°, j = 124°', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 5.33, ∠ABC = 45° and ∠IKJ = 78°. Find ∠GEH, ∠HEF, and ∠FED, and verify that their sum is 180°.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Since the horizontal lines are parallel, ∠GEH = ∠ABC = 45°.\nStep 2: ∠FED = ∠IKJ = 78° (corresponding/vertically opposite via parallel lines).\nStep 3: Angles ∠GEH, ∠HEF, and ∠FED lie on straight line GD at point E, so their sum is 180°.\nStep 4: ∠HEF = 180° − (45° + 78°) = 180° − 123° = 57°.\nStep 5: Check sum: 45° + 57° + 78° = 180°.\nAnswer: ∠GEH = 45°, ∠HEF = 57°, ∠FED = 78°; sum = 180°.",
                'options' => [
                    ['∠GEH = 45°, ∠HEF = 57°, ∠FED = 78°; sum = 180°', true],
                    ['∠GEH = 45°, ∠HEF = 67°, ∠FED = 78°; sum = 190°', false],
                    ['∠GEH = 78°, ∠HEF = 57°, ∠FED = 45°; sum = 180°', false],
                    ['∠GEH = 45°, ∠HEF = 47°, ∠FED = 88°; sum = 180°', false],
                ],
            ],
            [
                'name' => '[Board S2] Prove geometrically (without measuring) that when two lines intersect, both pairs of vertically opposite angles are equal, and explain what a "proof" means in mathematics.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Let two lines intersect forming angles a, b, c, d in cyclic order.\nStep 2: Since a + b = 180° (linear pair) and a + d = 180° (linear pair), we get a + b = a + d ⇒ b = d.\nStep 3: Similarly, b + a = 180° and b + c = 180° ⇒ a = c.\nStep 4: A mathematical justification using logical reasoning that holds for all cases without measurement is called a proof.\nAnswer: a = c and b = d by linear pairs; a logical justification for all cases is a proof.",
                'options' => [
                    ['a = c and b = d by linear pairs; a logical justification for all cases is a proof', true],
                    ['a = c by measuring with a protractor; a measurement table is a proof', false],
                    ['a + c = 180° and b + d = 180°; guessing is a proof', false],
                    ['Only b = d holds when the lines are perpendicular', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Everyday Parallel Lines): Piano keys, wooden bench slats, and railway tracks all illustrate parallel lines in daily life. What two geometric conditions must any pair of lines satisfy to be called parallel?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Condition 1: The two lines must lie on the same plane surface.\nStep 2: Condition 2: They must never intersect, no matter how far they are extended at both ends.\nAnswer: Lie on the same plane and never meet when extended indefinitely.",
                'options' => [
                    ['Lie on the same plane and never meet when extended indefinitely', true],
                    ['Lie in different planes and have equal lengths', false],
                    ['Meet at a 90° angle and lie on the same plane', false],
                    ['Have the same thickness and colour', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Activity 3: Two Distinct Angles): A student draws line l and transversal t meeting at X with ∠a = 60°. Then she marks point Y on t and draws line m through Y making a 60° corresponding angle with t. What are the two distinct angle measures formed in the entire figure, and how are l and m related?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Since ∠a = 60°, its linear pair angle is 180° − 60° = 120°.\nStep 2: Because the corresponding angle at Y is also 60°, all 8 angles are either 60° or 120°.\nStep 3: Because corresponding angles are equal, lines l and m are parallel.\nAnswer: 60° and 120°; lines l and m are parallel.",
                'options' => [
                    ['60° and 120°; lines l and m are parallel', true],
                    ['60° and 90°; lines l and m are perpendicular', false],
                    ['60° and 30°; lines l and m intersect', false],
                    ['120° and 120°; lines l and m are parallel', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Zigzag Parallel Rays, Fig. 5.35): In a metal railing design, vertical posts LM and PQ are parallel. A bar goes from M to N at ∠LMN = 40°, turns to O with ∠MNO = 96°, and goes to P with ∠OPQ = 52°. Find ∠NOP.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Drawing parallels to LM and PQ through N and O splits ∠MNO = 96° into 40° (alternate to ∠LMN) and 56°.\nStep 2: At O, ∠NOP = 56° (alternate to 56°) + 52° (alternate to ∠OPQ) = 108°.\nAnswer: 108°.",
                'options' => [
                    ['108°', true],
                    ['92°', false],
                    ['104°', false],
                    ['96°', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Parallel and Intersecting Lines, Board Set-2', $questionsData);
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
