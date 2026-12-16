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

class Class8MathsChapter5ParallelLinesBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 5: Parallel and Intersecting Lines.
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
                'name' => '[Board S1] How many angles are formed when two straight lines intersect each other at a point?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Two intersecting straight lines meet at one point and divide the region around the point into 4 angles.\nAnswer: 4.",
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S1] Can two distinct straight lines on a plane intersect at more than one point?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Two distinct straight lines can either be parallel (0 points of intersection) or intersect at exactly 1 point.\nStep 2: They can never intersect at more than one point.\nAnswer: No.",
                'options' => [
                    ['No', true],
                    ['Yes, at two points', false],
                    ['Yes, at infinitely many points', false],
                    ['Only if they are perpendicular', false],
                ],
            ],
            [
                'name' => '[Board S1] Two lines intersect to form four angles a, b, c, d in order. If ∠a = 120°, what is ∠b?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠a and ∠b form a linear pair on a straight line.\nStep 2: Linear pairs add up to 180°, so ∠b = 180° − 120° = 60°.\nAnswer: 60°.",
                'options' => [
                    ['60°', true],
                    ['120°', false],
                    ['90°', false],
                    ['30°', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the sum of any linear pair of angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A linear pair of adjacent angles forms a straight angle.\nStep 2: A straight angle measures 180°.\nAnswer: 180°.",
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['360°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S1] If two intersecting lines form four equal angles, what is the measure of each angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The four angles around the intersection point sum to 360°.\nStep 2: If all four are equal, each angle = 360° ÷ 4 = 90° (and the lines are perpendicular).\nAnswer: 90°.",
                'options' => [
                    ['90°', true],
                    ['45°', false],
                    ['180°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S1] What are two lines on the same plane that never intersect, however far they are extended, called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Lines lying on the same plane that never meet are defined as parallel lines.\nAnswer: Parallel lines.",
                'options' => [
                    ['Parallel lines', true],
                    ['Perpendicular lines', false],
                    ['Intersecting lines', false],
                    ['Transversal lines', false],
                ],
            ],
            [
                'name' => '[Board S1] How are opposite edges of a plain square sheet of paper related to each other?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Opposite edges of a square sheet lie in the same plane and stay at a constant distance apart.\nStep 2: Therefore, they are parallel to each other.\nAnswer: Parallel.",
                'options' => [
                    ['Parallel', true],
                    ['Perpendicular', false],
                    ['Intersecting at 45°', false],
                    ['Skew', false],
                ],
            ],
            [
                'name' => '[Board S1] Which symbol is used on diagrams to mark a pair of perpendicular lines?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Perpendicular lines meet at 90° and are marked with a small square symbol at the angle.\nStep 2: Parallel lines are marked with arrow marks (>).\nAnswer: A square symbol at the angle.",
                'options' => [
                    ['A square symbol at the angle', true],
                    ['A single arrow mark', false],
                    ['A double arrow mark', false],
                    ['A circle', false],
                ],
            ],
            [
                'name' => '[Board S1] What is a line that intersects two or more given lines at distinct points called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A line intersecting a pair of lines is called a transversal.\nAnswer: A transversal.",
                'options' => [
                    ['A transversal', true],
                    ['A parallel line', false],
                    ['A bisector', false],
                    ['A ray', false],
                ],
            ],
            [
                'name' => '[Board S1] When a transversal intersects two lines, how many total angles are formed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The transversal creates 4 angles at the first intersection and 4 angles at the second intersection.\nStep 2: Total angles formed = 4 + 4 = 8.\nAnswer: 8.",
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['6', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S1] When a transversal intersects two parallel lines and one angle is 60°, how many distinct angle measures appear among the 8 angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Four of the angles equal 60° (via corresponding and vertically opposite angles).\nStep 2: The other four angles form linear pairs with 60°, so each is 180° − 60° = 120°.\nStep 3: Thus, there are only 2 distinct angle measures: 60° and 120°.\nAnswer: 2.",
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['8', false],
                    ['1', false],
                ],
            ],
            [
                'name' => '[Board S1] If a transversal intersects two parallel lines, what is the relation between corresponding angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Corresponding angles formed by a transversal on two parallel lines are always equal.\nAnswer: They are equal.",
                'options' => [
                    ['They are equal', true],
                    ['They sum to 90°', false],
                    ['They sum to 360°', false],
                    ['One is double the other', false],
                ],
            ],
            [
                'name' => '[Board S1] Two parallel lines l and m are cut by a transversal t. If one angle is 135°, what is its corresponding angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Since l and m are parallel, corresponding angles are equal.\nStep 2: Therefore, the corresponding angle also measures 135°.\nAnswer: 135°.",
                'options' => [
                    ['135°', true],
                    ['45°', false],
                    ['90°', false],
                    ['55°', false],
                ],
            ],
            [
                'name' => '[Board S1] Parallel lines l and m are cut by a transversal t. If an interior angle on one side of t is 50°, what is the other interior angle on the same side of t?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Interior angles on the same side of a transversal intersecting parallel lines add up to 180°.\nStep 2: Missing angle = 180° − 50° = 130°.\nAnswer: 130°.",
                'options' => [
                    ['130°', true],
                    ['50°', false],
                    ['40°', false],
                    ['140°', false],
                ],
            ],
            [
                'name' => '[Board S1] If alternate interior angles formed by a transversal on two parallel lines are compared, and one is 120°, what is the other?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Alternate angles formed by a transversal intersecting parallel lines are always equal.\nStep 2: Therefore, the alternate angle is also 120°.\nAnswer: 120°.",
                'options' => [
                    ['120°', true],
                    ['60°', false],
                    ['30°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S1] If a transversal cuts two lines l and m such that a pair of corresponding angles are 60° and 70°, what can we say about l and m?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: For two lines to be parallel, corresponding angles must be equal.\nStep 2: Since 60° ≠ 70°, lines l and m are NOT parallel.\nAnswer: They are not parallel.",
                'options' => [
                    ['They are not parallel', true],
                    ['They are parallel', false],
                    ['They are perpendicular', false],
                    ['They coincide', false],
                ],
            ],
            [
                'name' => '[Board S1] Two parallel lines are cut by a transversal, and one of the alternate angles is 48°. Find the measure of the other alternate angle a°.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Since the lines are parallel, alternate angles are equal.\nStep 2: Hence a = 48°.\nAnswer: 48°.",
                'options' => [
                    ['48°', true],
                    ['132°', false],
                    ['42°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S1] In a square sheet folded horizontally in half once, how many parallel lines (including the top and bottom edges) are visible?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Initially there are 2 parallel horizontal edges.\nStep 2: Folding horizontally once creates 1 parallel crease in the middle, giving 2 + 1 = 3 parallel lines.\nAnswer: 3.",
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): Vertically opposite angles formed by two intersecting lines are always equal. Reason (R): Both vertically opposite angles form linear pairs with the same adjacent angle and thus each equals 180° minus that adjacent angle.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Vertically opposite angles are always equal. Thus A is true.\nStep 2: Check Reason (R): If ∠a + ∠b = 180° and ∠c + ∠b = 180°, then ∠a = ∠c. Thus R is true and is the exact proof of A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): When a transversal intersects two lines, all eight angles can have eight different measurements. Reason (R): Four pairs of vertically opposite angles are formed at the two intersections, reducing the maximum number of distinct angle measures to four.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Because vertically opposite angles are equal, all 8 angles cannot be distinct. Thus A is false.\nStep 2: Check Reason (R): There are 4 pairs of vertically opposite angles, so at most 4 distinct angle measures can exist. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Two lines l and m intersect forming four angles a, b, c, d in cyclic order. List all four linear pairs and both pairs of vertically opposite angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Adjacent angles on a straight line form linear pairs: (∠a, ∠b), (∠b, ∠c), (∠c, ∠d), and (∠d, ∠a).\nStep 2: Opposite angles form vertically opposite pairs: (∠a, ∠c) and (∠b, ∠d).\nAnswer: Linear pairs: (a,b), (b,c), (c,d), (d,a); Vertically opposite: (a,c), (b,d).",
                'options' => [
                    ['Linear pairs: (a,b), (b,c), (c,d), (d,a); Vertically opposite: (a,c), (b,d)', true],
                    ['Linear pairs: (a,c), (b,d); Vertically opposite: (a,b), (c,d)', false],
                    ['Linear pairs: (a,b), (c,d) only; Vertically opposite: (a,c), (b,d)', false],
                    ['Linear pairs: (a,b), (b,c); Vertically opposite: (a,d), (b,c)', false],
                ],
            ],
            [
                'name' => '[Board S1] Why do measured linear pairs sometimes not add up to exactly 180° when measured with a protractor?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Measurement errors can occur due to improper alignment or reading of the protractor.\nStep 2: Drawn lines have physical thickness, unlike ideal geometric lines which have zero thickness.\nAnswer: Improper use of the protractor and thickness of drawn lines.",
                'options' => [
                    ['Improper use of the protractor and thickness of drawn lines', true],
                    ['Linear pairs only add up to 180° for perpendicular lines', false],
                    ['Straight angles are only 180° in triangles', false],
                    ['Vertically opposite angles are never equal', false],
                ],
            ],
            [
                'name' => '[Board S1] A square sheet of paper is folded horizontally in half once, then folded horizontally a second time, and then a third time. How many parallel horizontal lines (edges + creases) appear after 2 folds and after 3 folds? State the pattern for n folds.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 1 fold gives 2^1 + 1 = 3 parallel lines.\nStep 2: 2 folds give 2^2 + 1 = 5 parallel lines.\nStep 3: 3 folds give 2^3 + 1 = 9 parallel lines.\nStep 4: General pattern for n folds = 2^n + 1.\nAnswer: 5 lines after 2 folds, 9 lines after 3 folds; pattern = 2^n + 1.",
                'options' => [
                    ['5 lines after 2 folds, 9 lines after 3 folds; pattern = 2^n + 1', true],
                    ['4 lines after 2 folds, 6 lines after 3 folds; pattern = 2n', false],
                    ['5 lines after 2 folds, 7 lines after 3 folds; pattern = 2n + 1', false],
                    ['4 lines after 2 folds, 8 lines after 3 folds; pattern = 2^n', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 5.27, lines l and m are cut by transversal t, with ∠a = 120° and its corresponding-related angle ∠f = 70° (where ∠b is adjacent to ∠a and corresponding to ∠f). Determine whether l and m are parallel.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: ∠a and ∠b form a linear pair, so ∠b = 180° − 120° = 60°.\nStep 2: ∠b and ∠f are corresponding angles.\nStep 3: Since ∠b = 60° ≠ 70° = ∠f, lines l and m are not parallel.\nAnswer: Not parallel (corresponding angles 60° and 70° are unequal).",
                'options' => [
                    ['Not parallel (corresponding angles 60° and 70° are unequal)', true],
                    ['Parallel (since 120° + 60° = 180°)', false],
                    ['Parallel (since 70° is acute)', false],
                    ['Perpendicular', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the angles b and c if b is the corresponding angle to 52° on parallel lines, and c is adjacent (linear pair) to 99° on intersecting lines.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Since corresponding angles on parallel lines are equal, b = 52°.\nStep 2: Since c and 99° form a linear pair, c = 180° − 99° = 81°.\nAnswer: b = 52° and c = 81°.",
                'options' => [
                    ['b = 52° and c = 81°', true],
                    ['b = 128° and c = 81°', false],
                    ['b = 52° and c = 99°', false],
                    ['b = 38° and c = 81°', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Using paper folding, first fold a crease t perpendicular to line l passing through point A, and then fold a crease m perpendicular to t passing through A. Explain why lines l and m are parallel.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Line t is perpendicular to l, so the angle between l and t is 90°.\nStep 2: Line m is perpendicular to t, so the angle between m and t is 90°.\nStep 3: Treating t as a transversal to l and m, the corresponding angles both equal 90°.\nStep 4: Since corresponding angles are equal, l and m are parallel.\nAnswer: Both l and m make 90° corresponding angles with transversal t, so l ∥ m.",
                'options' => [
                    ['Both l and m make 90° corresponding angles with transversal t, so l ∥ m', true],
                    ['Both l and m pass through A, so they are parallel', false],
                    ['l and m intersect at 90°, so they are parallel', false],
                    ['t is parallel to both l and m', false],
                ],
            ],
            [
                'name' => '[Board S1] Justify without measuring why alternate angles ∠f and ∠d formed by a transversal intersecting two parallel lines are always equal.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Let ∠b be the corresponding angle to ∠f. Since the lines are parallel, ∠f = ∠b.\nStep 2: Let ∠d be the vertically opposite angle to ∠b. Vertically opposite angles are equal, so ∠b = ∠d.\nStep 3: Combining both equalities gives ∠f = ∠d.\nAnswer: ∠f = ∠b (corresponding) and ∠b = ∠d (vertically opposite), hence ∠f = ∠d.",
                'options' => [
                    ['∠f = ∠b (corresponding) and ∠b = ∠d (vertically opposite), hence ∠f = ∠d', true],
                    ['∠f + ∠d = 180° because they are linear pairs', false],
                    ['∠f = ∠d because all 8 angles are equal', false],
                    ['∠f and ∠d are equal only when ∠f = 90°', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 5.29, AB ∥ CD and AD ∥ BC. If ∠DAC = 65° and ∠ADC = 60°, find ∠CAB, ∠ABC, and ∠BCD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Since AB ∥ CD with transversal AD, interior angles sum to 180°: ∠ADC + ∠DAB = 180° ⇒ ∠DAB = 180° − 60° = 120°.\nStep 2: ∠CAB = ∠DAB − ∠DAC = 120° − 65° = 55°.\nStep 3: Since AD ∥ BC with transversal CD, ∠ADC + ∠BCD = 180° ⇒ ∠BCD = 180° − 60° = 120°.\nStep 4: Similarly, ∠ABC = 180° − 120° = 60°.\nAnswer: ∠CAB = 55°, ∠ABC = 60°, ∠BCD = 120°.",
                'options' => [
                    ['∠CAB = 55°, ∠ABC = 60°, ∠BCD = 120°', true],
                    ['∠CAB = 65°, ∠ABC = 60°, ∠BCD = 120°', false],
                    ['∠CAB = 55°, ∠ABC = 120°, ∠BCD = 60°', false],
                    ['∠CAB = 60°, ∠ABC = 55°, ∠BCD = 120°', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the angles d, e, and f: d is vertically opposite to 99°; e is corresponding to 69° on parallel lines; f is the alternate interior supplement where the adjacent exterior angle is 132° on parallel lines (f = 180° − 132°).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Vertically opposite to 99° gives d = 99°.\nStep 2: Corresponding to 69° on parallel lines gives e = 69°.\nStep 3: Linear pair with 132° gives f = 180° − 132° = 48°.\nAnswer: d = 99°, e = 69°, f = 48°.",
                'options' => [
                    ['d = 99°, e = 69°, f = 48°', true],
                    ['d = 81°, e = 69°, f = 48°', false],
                    ['d = 99°, e = 83°, f = 132°', false],
                    ['d = 99°, e = 69°, f = 132°', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 5.33, two horizontal parallel lines are intersected by two transversals. Given ∠ABC = 45° and ∠IKJ = 78°, find ∠GEH, ∠HEF, and ∠FED.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: ∠GEH is corresponding/vertically-related to ∠ABC on the parallel lines, so ∠GEH = 45°.\nStep 2: ∠FED corresponds to ∠IKJ on the parallel lines, so ∠FED = 78°.\nStep 3: Since G-E-D is a straight line (angles on line GD through E sum to 180°): ∠GEH + ∠HEF + ∠FED = 180° ⇒ 45° + ∠HEF + 78° = 180° ⇒ ∠HEF = 180° − 123° = 57°.\nAnswer: ∠GEH = 45°, ∠HEF = 57°, ∠FED = 78°.",
                'options' => [
                    ['∠GEH = 45°, ∠HEF = 57°, ∠FED = 78°', true],
                    ['∠GEH = 78°, ∠HEF = 57°, ∠FED = 45°', false],
                    ['∠GEH = 45°, ∠HEF = 67°, ∠FED = 78°', false],
                    ['∠GEH = 45°, ∠HEF = 123°, ∠FED = 78°', false],
                ],
            ],
            [
                'name' => '[Board S1] A transversal intersects two parallel lines l and m, forming angles 1, 2, 3, 4 on l and 5, 6, 7, 8 on m. If ∠6 = 135°, find ∠2, ∠8, ∠5, and ∠1.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: ∠2 is corresponding to ∠6, so ∠2 = 135°.\nStep 2: ∠8 is vertically opposite to ∠6, so ∠8 = 135°.\nStep 3: ∠5 and ∠6 form a linear pair, so ∠5 = 180° − 135° = 45°.\nStep 4: ∠1 is corresponding to ∠5, so ∠1 = 45°.\nAnswer: ∠2 = 135°, ∠8 = 135°, ∠5 = 45°, ∠1 = 45°.",
                'options' => [
                    ['∠2 = 135°, ∠8 = 135°, ∠5 = 45°, ∠1 = 45°', true],
                    ['∠2 = 45°, ∠8 = 135°, ∠5 = 45°, ∠1 = 135°', false],
                    ['∠2 = 135°, ∠8 = 45°, ∠5 = 45°, ∠1 = 135°', false],
                    ['∠2 = 135°, ∠8 = 135°, ∠5 = 135°, ∠1 = 45°', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] In Fig. 5.34, AB ∥ CD ∥ EF and EA ⊥ AB. If ∠BEF = 55°, find the values of x and y (where x° and y° are the interior/corresponding angles with EF along transversal BE).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Since EA ⊥ AB and AB ∥ EF, EA ⊥ EF, so ∠AEF = 90°.\nStep 2: Actually, ∠y and 55° lie on the straight line/interior same-side of parallel lines CD ∥ EF with transversal DE/BE: ∠y + 55° = 180° ⇒ y = 180° − 55° = 125°.\nStep 3: Since AB ∥ CD, x° and y° are corresponding angles, so x = y = 125°.\nAnswer: x = 125° and y = 125°.",
                'options' => [
                    ['x = 125° and y = 125°', true],
                    ['x = 55° and y = 55°', false],
                    ['x = 125° and y = 55°', false],
                    ['x = 35° and y = 125°', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 5.35, ray LM ∥ ray PQ (both pointing upwards), ∠LMN = 40°, ∠MNO = 96°, and ∠OPQ = 52°. By drawing lines parallel to LM and PQ through N and O, find the measure of ∠NOP.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Draw a line through N parallel to LM (pointing downwards/upwards). The alternate angle to ∠LMN = 40° at N is 40°.\nStep 2: Since ∠MNO = 96°, the remaining part of ∠MNO toward O is 96° − 40° = 56°.\nStep 3: Draw a line through O parallel to LM and PQ. The alternate angle to 56° at O is 56°.\nStep 4: Similarly, since PQ ∥ the line through O, the alternate angle to ∠OPQ = 52° at O is 52°.\nStep 5: Therefore, ∠NOP = 56° + 52° = 108°.\nAnswer: ∠NOP = 108°.",
                'options' => [
                    ['∠NOP = 108°', true],
                    ['∠NOP = 92°', false],
                    ['∠NOP = 96°', false],
                    ['∠NOP = 104°', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the angle represented by a in each of the four figures of Fig. 5.31: (i) parallel lines with 100° and 42° giving a = 180° − 42°, (ii) parallel lines with 62° giving alternate/co-interior a, (iii) three parallel lines with 110° and 35°, and (iv) parallel lines with 67° and a right angle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: In (i), a° and 42° form a linear pair via corresponding angles on the parallel lines: a = 180° − 42° = 138°.\nStep 2: In (ii), a° and 62° are co-interior angles (or linear pair with corresponding 62°): a = 180° − 62° = 118°.\nStep 3: In (iii), the angle between the transversal and middle line is 180° − 110° = 70° + 35° = 105° → a = 105°.\nStep 4: In (iv), a = 90° − 67° = 23°.\nAnswer: (i) 138°, (ii) 118°, (iii) 105°, (iv) 23°.",
                'options' => [
                    ['(i) 138°, (ii) 118°, (iii) 105°, (iv) 23°', true],
                    ['(i) 100°, (ii) 62°, (iii) 110°, (iv) 67°', false],
                    ['(i) 138°, (ii) 118°, (iii) 75°, (iv) 23°', false],
                    ['(i) 42°, (ii) 118°, (iii) 105°, (iv) 33°', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the angles x and y in Fig. 5.32: (i) horizontal parallel lines with a perpendicular line and a transversal making 65°, where x° is below the bottom line and y° is obtuse/interior; and (ii) parallel lines with 53° and 78° giving x°.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: In (i), the triangle has angles 90°, 65°, and x° (vertically opposite to the third angle): x = 90° − 65° = 25°.\nStep 2: Since y° and 25° form a linear pair along the parallel line, y = 180° − 25° = 155°.\nStep 3: In (ii), by corresponding angles and triangle angle sum (or linear pair with 78° + 53°): 78° − 53° = 25° ⇒ x = 25°.\nAnswer: (i) x = 25°, y = 155°; (ii) x = 25°.",
                'options' => [
                    ['(i) x = 25°, y = 155°; (ii) x = 25°', true],
                    ['(i) x = 65°, y = 115°; (ii) x = 53°', false],
                    ['(i) x = 25°, y = 155°; (ii) x = 78°', false],
                    ['(i) x = 35°, y = 145°; (ii) x = 25°', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Drawing Parallel Lines with a Set Square): A student draws a line l with a ruler, places a set square against the ruler, and draws two lines perpendicular to l by sliding the set square along the ruler. Why are these two lines guaranteed to be parallel?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Each line drawn using the set square makes a 90° angle with line l.\nStep 2: Treating line l as a transversal to the two new lines, the corresponding angles both measure 90°.\nStep 3: Since corresponding angles are equal, the two lines are parallel.\nAnswer: Both lines form equal 90° corresponding angles with transversal l, so they are parallel.",
                'options' => [
                    ['Both lines form equal 90° corresponding angles with transversal l, so they are parallel', true],
                    ['Both lines are the same length, so they are parallel', false],
                    ['Both lines intersect at 90°, so they are parallel', false],
                    ['Because a ruler always draws parallel lines without a set square', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Dot Grid Parallel Lines): On a rectangular dot grid (Fig. 5.6), vertical segments a, i, h; horizontal segments c, g; and slanted segments d, f and e, b are drawn. Which pairs/groups of segments are parallel?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Vertical segments a, i, and h stay equidistant and never meet, so a ∥ i ∥ h.\nStep 2: Horizontal segments c and g are parallel (c ∥ g).\nStep 3: Slanted segments d and f have the same slope (45° downward), and e and b have the same slope (45° upward), so d ∥ f and e ∥ b.\nAnswer: (a, i, h), (c, g), (d, f), and (e, b).",
                'options' => [
                    ['(a, i, h), (c, g), (d, f), and (e, b)', true],
                    ['(a, c), (d, e), and (i, g)', false],
                    ['(a, i), (c, f), and (d, b)', false],
                    ['Only (a, i, h) and (c, g)', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Parallel Lines in Paper Folding): A student takes a square sheet, folds it in half vertically and unfolds, folds the left and right edges to the centre line and unfolds, and folds the top-right and bottom-left corners onto the creases to form triangles with edges a, b, c (top-right) and p, q, r (bottom-left). Are a, b, c parallel to p, q, r respectively?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Segments a and p lie on the top and bottom horizontal parallel edges of the square, so a ∥ p.\nStep 2: Segments b and q lie on vertical parallel edges perpendicular to the top/bottom edges, so b ∥ q.\nStep 3: Segments c and r are formed by symmetric 45° triangular folds parallel to the same diagonal, so c ∥ r.\nAnswer: Yes, a ∥ p, b ∥ q, and c ∥ r.",
                'options' => [
                    ['Yes, a ∥ p, b ∥ q, and c ∥ r', true],
                    ['Only a ∥ p and b ∥ q, not c ∥ r', false],
                    ['Only c ∥ r', false],
                    ['None of them are parallel', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Parallel and Intersecting Lines, Board Set-1', $questionsData);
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
