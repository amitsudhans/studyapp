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

class Class8MathsChapter5ParallelLinesBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 5: Parallel and Intersecting Lines.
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
                'name' => '[Board S3] When a pair of lines meet each other at a point on a plane surface, we say the lines:',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Lines that meet at a point on a plane are called intersecting lines (they intersect each other).\nAnswer: Intersect each other.",
                'options' => [
                    ['Intersect each other', true],
                    ['Are parallel', false],
                    ['Are skew', false],
                    ['Never meet', false],
                ],
            ],
            [
                'name' => '[Board S3] Two lines intersect forming angles a, b, c, d in order. If ∠b = 60°, what is ∠d?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠b and ∠d are vertically opposite angles.\nStep 2: Vertically opposite angles are equal, so ∠d = 60°.\nAnswer: 60°.",
                'options' => [
                    ['60°', true],
                    ['120°', false],
                    ['30°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S3] A pair of lines that intersect each other at right angles (90°) are called:',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Lines intersecting at 90° are called perpendicular lines.\nAnswer: Perpendicular lines.",
                'options' => [
                    ['Perpendicular lines', true],
                    ['Parallel lines', false],
                    ['Coincident lines', false],
                    ['Oblique lines', false],
                ],
            ],
            [
                'name' => '[Board S3] If there are two different sets of parallel lines in the same diagram, how is the second set marked?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The first set of parallel lines is marked with single arrows (>), and the second set is marked with double arrows (>>).\nAnswer: Double arrow marks (>>).",
                'options' => [
                    ['Double arrow marks (>>)', true],
                    ['A square symbol', false],
                    ['No marks', false],
                    ['Dotted lines', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.14, transversal t cuts lines l and m. Which angle is the corresponding angle to ∠3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠3 is in the bottom-right position at line l.\nStep 2: ∠7 is in the bottom-right position at line m, so ∠7 corresponds to ∠3.\nAnswer: ∠7.",
                'options' => [
                    ['∠7', true],
                    ['∠5', false],
                    ['∠6', false],
                    ['∠8', false],
                ],
            ],
            [
                'name' => '[Board S3] When a transversal intersects two lines, what is the maximum number of distinct angle measures that can be formed among the 8 angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: There are 4 pairs of vertically opposite angles.\nStep 2: Since each pair has two equal angles, there can be at most 4 distinct angle measures.\nAnswer: 4.",
                'options' => [
                    ['4', true],
                    ['8', false],
                    ['2', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.25, transversal t cuts parallel lines l and m. Which angle is the alternate angle of ∠e?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The corresponding angle to ∠e is ∠a, and its vertically opposite angle is ∠c.\nStep 2: Thus ∠c is the alternate angle of ∠e.\nAnswer: ∠c.",
                'options' => [
                    ['∠c', true],
                    ['∠d', false],
                    ['∠b', false],
                    ['∠h', false],
                ],
            ],
            [
                'name' => '[Board S3] If a transversal intersects two parallel lines and one of the interior angles on the left side is 115°, what is the other interior angle on the left side?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Co-interior angles sum to 180°.\nStep 2: 180° − 115° = 65°.\nAnswer: 65°.",
                'options' => [
                    ['65°', true],
                    ['115°', false],
                    ['25°', false],
                    ['75°', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.30, angle b° is equal to 52° because it is ______ to 52° on parallel lines.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Both angles occupy the same relative position at the two parallel lines, so they are corresponding angles.\nAnswer: Corresponding.",
                'options' => [
                    ['Corresponding', true],
                    ['Linear pair', false],
                    ['Complementary', false],
                    ['Obtuse', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.30, angle d° and 81° form a linear pair. What is d°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: d° + 81° = 180° ⇒ d = 180° − 81° = 99°.\nAnswer: 99°.",
                'options' => [
                    ['99°', true],
                    ['81°', false],
                    ['9°', false],
                    ['109°', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.31(ii), double-arrow parallel lines have an angle of 62° and co-interior angle a°. What is a°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Co-interior angles on parallel lines add up to 180°.\nStep 2: a = 180° − 62° = 118°.\nAnswer: 118°.",
                'options' => [
                    ['118°', true],
                    ['62°', false],
                    ['28°', false],
                    ['128°', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following is NOT a reason for a small measurement discrepancy when measuring angles on paper?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Improper use of a protractor and line thickness cause small discrepancies.\nStep 2: Geometric theorems like linear pairs summing to 180° are exact, not a source of error.\nAnswer: Linear pairs not summing to 180° in ideal geometry.",
                'options' => [
                    ['Linear pairs not summing to 180° in ideal geometry', true],
                    ['Improper alignment of the protractor', false],
                    ['Thickness of the drawn pencil lines', false],
                    ['Reading error on the protractor scale', false],
                ],
            ],
            [
                'name' => '[Board S3] A square sheet is folded horizontally 2 times. How many parallel horizontal lines (including edges) are visible?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Using 2^n + 1 with n = 2: 2^2 + 1 = 4 + 1 = 5.\nAnswer: 5.",
                'options' => [
                    ['5', true],
                    ['3', false],
                    ['4', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S3] Which geometry box tools are used together to slide and draw a line parallel to a given line l through point A?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A ruler (scale) and a set square are used together by sliding the set square along the fixed ruler.\nAnswer: Ruler and set square.",
                'options' => [
                    ['Ruler and set square', true],
                    ['Divider and protractor only', false],
                    ['Only a compass', false],
                    ['Only an eraser', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.30, angle e° is corresponding to 69° on parallel lines. What is e°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Corresponding angles on parallel lines are equal, so e = 69°.\nAnswer: 69°.",
                'options' => [
                    ['69°', true],
                    ['83°', false],
                    ['97°', false],
                    ['111°', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.30, angle h° is corresponding to 75° on parallel lines. What is h°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Corresponding angles on parallel lines are equal, so h = 75°.\nAnswer: 75°.",
                'options' => [
                    ['75°', true],
                    ['120°', false],
                    ['105°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S3] If two parallel lines are cut by a transversal and one angle is 90°, what is the measure of every other angle among the 8 angles?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Linear pair with 90° is 180° − 90° = 90°.\nStep 2: Corresponding and vertically opposite angles are also 90°, so all 8 angles are 90°.\nAnswer: 90°.",
                'options' => [
                    ['90°', true],
                    ['45°', false],
                    ['180°', false],
                    ['0°', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.34, AB ∥ CD ∥ EF and ∠BEF = 55°. What is the value of y°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: y° and 55° are co-interior angles between parallel lines CD and EF.\nStep 2: y = 180° − 55° = 125°.\nAnswer: 125°.",
                'options' => [
                    ['125°', true],
                    ['55°', false],
                    ['35°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): If corresponding angles formed by a transversal on two lines are equal, then the two lines are parallel. Reason (R): Equality of corresponding angles is a sufficient condition for two lines in a plane to be parallel.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Equal corresponding angles imply parallel lines. Thus A is true.\nStep 2: Check Reason (R): Equality of corresponding angles is both necessary and sufficient for parallelism. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): In Fig. 5.27, if ∠a = 120° and ∠f = 70°, then lines l and m are parallel. Reason (R): ∠b = 60° (linear pair with ∠a), and ∠b is not equal to its corresponding angle ∠f.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Since corresponding angles 60° and 70° are unequal, l and m are NOT parallel. Thus A is false.\nStep 2: Check Reason (R): ∠b = 60° ≠ 70° = ∠f is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] In Fig. 5.30, find the values of a°, b°, c°, and d°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: a = 48° (alternate angles).\nStep 2: b = 52° (corresponding angles).\nStep 3: c = 180° − 99° = 81° (linear pair); d = 99° (vertically opposite).\nAnswer: a = 48°, b = 52°, c = 81°, d = 99°.",
                'options' => [
                    ['a = 48°, b = 52°, c = 81°, d = 99°', true],
                    ['a = 132°, b = 52°, c = 81°, d = 99°', false],
                    ['a = 48°, b = 128°, c = 99°, d = 81°', false],
                    ['a = 48°, b = 52°, c = 99°, d = 81°', false],
                ],
            ],
            [
                'name' => '[Board S3] Two parallel lines are cut by a transversal. If one of the alternate angles is 85°, find its alternate angle and its linear pair angle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Alternate angles on parallel lines are equal, so alternate angle = 85°.\nStep 2: Linear pair angle = 180° − 85° = 95°.\nAnswer: 85° and 95°.",
                'options' => [
                    ['85° and 95°', true],
                    ['95° and 85°', false],
                    ['85° and 85°', false],
                    ['95° and 95°', false],
                ],
            ],
            [
                'name' => '[Board S3] In a 4-angle intersection where ∠1 = 4x and ∠2 = 5x form a linear pair, find x and both angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Linear pairs add to 180°: 4x + 5x = 180° ⇒ 9x = 180° ⇒ x = 20°.\nStep 2: ∠1 = 4(20°) = 80° and ∠2 = 5(20°) = 100°.\nAnswer: x = 20°; angles are 80° and 100°.",
                'options' => [
                    ['x = 20°; angles are 80° and 100°', true],
                    ['x = 10°; angles are 40° and 50°', false],
                    ['x = 20°; angles are 60° and 120°', false],
                    ['x = 18°; angles are 72° and 90°', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the difference between an ideal geometric line and a pencil line drawn on paper?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: An ideal geometric line has zero thickness and extends infinitely in both directions.\nStep 2: A pencil line drawn on paper has physical thickness and finite drawn length.\nAnswer: An ideal line has zero thickness, whereas a drawn line has thickness.",
                'options' => [
                    ['An ideal line has zero thickness, whereas a drawn line has thickness', true],
                    ['An ideal line is always curved, whereas a drawn line is straight', false],
                    ['A drawn line has zero thickness', false],
                    ['There is no difference', false],
                ],
            ],
            [
                'name' => '[Board S3] If two lines are parallel and a third line is perpendicular to the first line, what is the angle between the third line and the second line?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: The third line acts as a transversal to the two parallel lines.\nStep 2: Since it meets the first line at 90°, the corresponding angle at the second line is also 90°.\nAnswer: 90° (perpendicular).",
                'options' => [
                    ['90° (perpendicular)', true],
                    ['45°', false],
                    ['180°', false],
                    ['0° (parallel)', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] In Fig. 5.29, AB ∥ CD and AD ∥ BC. If ∠ADC = 70° and ∠DAC = 50°, find ∠DAB, ∠CAB, and ∠BCD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Since AB ∥ CD with transversal AD, ∠ADC + ∠DAB = 180° ⇒ ∠DAB = 180° − 70° = 110°.\nStep 2: ∠CAB = ∠DAB − ∠DAC = 110° − 50° = 60°.\nStep 3: Since AD ∥ BC with transversal CD, ∠ADC + ∠BCD = 180° ⇒ ∠BCD = 180° − 70° = 110°.\nAnswer: ∠DAB = 110°, ∠CAB = 60°, ∠BCD = 110°.",
                'options' => [
                    ['∠DAB = 110°, ∠CAB = 60°, ∠BCD = 110°', true],
                    ['∠DAB = 70°, ∠CAB = 20°, ∠BCD = 110°', false],
                    ['∠DAB = 110°, ∠CAB = 50°, ∠BCD = 70°', false],
                    ['∠DAB = 120°, ∠CAB = 70°, ∠BCD = 110°', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.30, find g°, h°, i°, and j°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: g = 180° − 58° = 122°.\nStep 2: h = 75° (corresponding angles).\nStep 3: i = 54° (alternate angles).\nStep 4: j = 97° (corresponding angles).\nAnswer: g = 122°, h = 75°, i = 54°, j = 97°.",
                'options' => [
                    ['g = 122°, h = 75°, i = 54°, j = 97°', true],
                    ['g = 58°, h = 75°, i = 54°, j = 97°', false],
                    ['g = 122°, h = 120°, i = 70°, j = 27°', false],
                    ['g = 122°, h = 75°, i = 56°, j = 124°', false],
                ],
            ],
            [
                'name' => '[Board S3] Explain how to find the alternate angle of ∠f in Fig. 5.25 using corresponding and vertically opposite angles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Start with ∠f at the lower parallel line m.\nStep 2: Find its corresponding angle at the upper parallel line l, which is ∠b.\nStep 3: Find the vertically opposite angle to ∠b, which is ∠d. Thus ∠d is the alternate angle of ∠f.\nAnswer: Corresponding angle of ∠f is ∠b, and vertically opposite angle of ∠b is ∠d.",
                'options' => [
                    ['Corresponding angle of ∠f is ∠b, and vertically opposite angle of ∠b is ∠d', true],
                    ['Linear pair of ∠f is ∠e, and corresponding angle of ∠e is ∠a', false],
                    ['Vertically opposite angle of ∠f is ∠h, which is alternate to ∠f', false],
                    ['Corresponding angle of ∠f is ∠c', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.32(i), two horizontal parallel lines are intersected by a vertical line and a slanted line making 65° with the vertical. Find x° and y°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: The vertical line makes 90° with the horizontal parallel lines.\nStep 2: In the right triangle formed, the acute angle opposite 65° is 90° − 65° = 25°.\nStep 3: By vertically opposite angles, x = 25°.\nStep 4: y° and 25° form a linear pair along the upper parallel line, so y = 180° − 25° = 155°.\nAnswer: x = 25° and y = 155°.",
                'options' => [
                    ['x = 25° and y = 155°', true],
                    ['x = 65° and y = 115°', false],
                    ['x = 25° and y = 125°', false],
                    ['x = 35° and y = 145°', false],
                ],
            ],
            [
                'name' => '[Board S3] A square sheet is folded horizontally 3 times, then a vertical fold is made, and finally a diagonal fold is made. Answer: (a) how many parallel horizontal lines appear after 3 horizontal folds, and (b) how is the vertical fold related to the horizontal lines?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: After 3 horizontal folds, number of parallel horizontal lines = 2^3 + 1 = 9.\nStep 2: The vertical fold meets each horizontal line at 90°, so it is perpendicular to all the horizontal lines.\nAnswer: (a) 9 parallel horizontal lines; (b) perpendicular.",
                'options' => [
                    ['(a) 9 parallel horizontal lines; (b) perpendicular', true],
                    ['(a) 7 parallel horizontal lines; (b) perpendicular', false],
                    ['(a) 9 parallel horizontal lines; (b) parallel', false],
                    ['(a) 8 parallel horizontal lines; (b) perpendicular', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.31(iii), three horizontal parallel lines are cut by two transversals with angles 110° (top) and 35° (middle). Find a°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: On the top parallel line, the linear pair to 110° is 180° − 110° = 70°.\nStep 2: At the middle parallel line, the co-interior/corresponding angle combines with 35° to give 70° + 35° = 105°.\nStep 3: By corresponding angles with the bottom parallel line, a = 105°.\nAnswer: 105°.",
                'options' => [
                    ['105°', true],
                    ['75°', false],
                    ['110°', false],
                    ['145°', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] In Fig. 5.34, AB ∥ CD ∥ EF and EA ⊥ AB. Given ∠BEF = 55°, find x, y, and ∠ABE (interior angle at B with AB).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Since CD ∥ EF and BE is a transversal, y + 55° = 180° ⇒ y = 125°.\nStep 2: Since AB ∥ CD, x and y are corresponding angles, so x = y = 125°.\nStep 3: ∠ABE and x° form a linear pair along line AB? Wait: ∠ABE = 180° − 125° = 55° (or alternate interior to ∠BEF = 55° since AB ∥ EF).\nAnswer: x = 125°, y = 125°, ∠ABE = 55°.",
                'options' => [
                    ['x = 125°, y = 125°, ∠ABE = 55°', true],
                    ['x = 55°, y = 125°, ∠ABE = 125°', false],
                    ['x = 125°, y = 55°, ∠ABE = 55°', false],
                    ['x = 125°, y = 125°, ∠ABE = 35°', false],
                ],
            ],
            [
                'name' => '[Board S3] Prove that the sum of interior angles on the same side of a transversal intersecting two parallel lines l and m is always 180°, using linear pairs and corresponding angles.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Let ∠3 and ∠6 be the two interior angles on the same side of transversal t, and let ∠2 be the linear pair to ∠3 on line l.\nStep 2: Since ∠2 and ∠3 form a linear pair, ∠2 + ∠3 = 180°.\nStep 3: Since l ∥ m, corresponding angles ∠2 and ∠6 are equal: ∠2 = ∠6.\nStep 4: Substitute ∠6 for ∠2 in the linear pair equation: ∠6 + ∠3 = 180°.\nAnswer: ∠3 + ∠6 = 180° because ∠2 + ∠3 = 180° (linear pair) and ∠2 = ∠6 (corresponding angles).",
                'options' => [
                    ['∠3 + ∠6 = 180° because ∠2 + ∠3 = 180° (linear pair) and ∠2 = ∠6 (corresponding angles)', true],
                    ['∠3 + ∠6 = 180° because all interior angles are 90°', false],
                    ['∠3 + ∠6 = 180° because ∠3 = ∠6', false],
                    ['∠3 + ∠6 = 360° because they are vertically opposite', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 5.35, ray LM ∥ ray PQ. If ∠LMN = 45°, ∠MNO = 100°, and ∠OPQ = 50°, find ∠NOP by drawing parallel lines through N and O.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Draw a line through N parallel to LM. The alternate angle to ∠LMN = 45° is 45°.\nStep 2: Remaining angle of ∠MNO = 100° − 45° = 55°.\nStep 3: Draw a line through O parallel to LM and PQ. The alternate angle to 55° is 55°.\nStep 4: The alternate angle to ∠OPQ = 50° is 50°.\nStep 5: ∠NOP = 55° + 50° = 105°.\nAnswer: 105°.",
                'options' => [
                    ['105°', true],
                    ['95°', false],
                    ['100°', false],
                    ['110°', false],
                ],
            ],
            [
                'name' => '[Board S3] Find all four unknown angles in Fig. 5.31: (i) a° with 42°, (ii) a° with 62°, (iii) a° with 110° and 35°, and (iv) a° with 67° and 90°.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (i) a = 180° − 42° = 138°.\nStep 2: (ii) a = 180° − 62° = 118°.\nStep 3: (iii) a = (180° − 110°) + 35° = 70° + 35° = 105°.\nStep 4: (iv) a = 90° − 67° = 23°.\nAnswer: (i) 138°, (ii) 118°, (iii) 105°, (iv) 23°.",
                'options' => [
                    ['(i) 138°, (ii) 118°, (iii) 105°, (iv) 23°', true],
                    ['(i) 138°, (ii) 62°, (iii) 105°, (iv) 23°', false],
                    ['(i) 42°, (ii) 118°, (iii) 145°, (iv) 23°', false],
                    ['(i) 138°, (ii) 118°, (iii) 75°, (iv) 67°', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Art & Parallel Illusions): In optical illusions (Section 5.9), a set of parallel lines appears slanted or curved because short tilted ticks or radiating rays cross them. Are the underlying lines actually parallel, and how can we verify this geometrically?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Yes, the underlying lines are actually parallel; the crossing ticks create a visual illusion.\nStep 2: Geometrically, we can verify by drawing a transversal and checking that corresponding angles are equal (or measuring constant perpendicular distance).\nAnswer: Yes, they are parallel; verify by checking equal corresponding angles with a transversal.",
                'options' => [
                    ['Yes, they are parallel; verify by checking equal corresponding angles with a transversal', true],
                    ['No, they are curved lines', false],
                    ['Yes, verify by checking that they meet at 90°', false],
                    ['No, parallel lines can never look slanted', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Line Segment Descriptions, Fig. 5.5): Line segments ST and UV look close to parallel, while OP and QR move closer toward P and R. If extended infinitely, which pair is likely to meet?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Lines that converge (move closer together) in one direction will eventually intersect when extended.\nStep 2: OP and QR converge toward P and R, so they will meet if extended.\nAnswer: OP and QR.",
                'options' => [
                    ['OP and QR', true],
                    ['ST and UV only', false],
                    ['Neither pair can ever meet', false],
                    ['Both pairs are perpendicular', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Set Square Sliding Verification): A student draws two lines perpendicular to a vertical line l using the long side of a set square (Fig. 5.22). If the angle at line l is 45° instead of 90° (using the 45° corner of the set square), are the two drawn lines still parallel?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Both lines make the same 45° angle with line l.\nStep 2: Treating l as a transversal, the corresponding angles are equal (both 45°).\nStep 3: Since corresponding angles are equal, the two lines are still parallel.\nAnswer: Yes, because both make equal 45° corresponding angles with l.",
                'options' => [
                    ['Yes, because both make equal 45° corresponding angles with l', true],
                    ['No, only 90° angles produce parallel lines', false],
                    ['No, they will meet at 45°', false],
                    ['Only if the lines are horizontal', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Parallel and Intersecting Lines, Board Set-3', $questionsData);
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
