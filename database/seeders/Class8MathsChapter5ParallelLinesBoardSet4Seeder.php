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

class Class8MathsChapter5ParallelLinesBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 5: Parallel and Intersecting Lines.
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
                'name' => '[Board S4] Two intersecting lines form angles a, b, c, d in order. If ∠a = 65°, what is ∠c?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠a and ∠c are vertically opposite angles.\nStep 2: Vertically opposite angles are equal, so ∠c = 65°.\nAnswer: 65°.",
                'options' => [
                    ['65°', true],
                    ['115°', false],
                    ['25°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S4] Two intersecting lines form angles a, b, c, d in order. If ∠d = 132°, what is ∠a?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠d and ∠a form a linear pair.\nStep 2: ∠a = 180° − 132° = 48°.\nAnswer: 48°.",
                'options' => [
                    ['48°', true],
                    ['132°', false],
                    ['42°', false],
                    ['58°', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following is an example of a plane surface mentioned in the chapter?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: A table top, sheet of paper, blackboard, and bulletin board are plane surfaces.\nStep 2: A sphere or football is curved, not a plane surface.\nAnswer: Table top.",
                'options' => [
                    ['Table top', true],
                    ['Football', false],
                    ['Cricket ball', false],
                    ['Cone surface', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.14, transversal t cuts lines l and m. Which angle is the corresponding angle to ∠2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠2 is in the top-right position at line l.\nStep 2: ∠6 is in the top-right position at line m, so ∠6 corresponds to ∠2.\nAnswer: ∠6.",
                'options' => [
                    ['∠6', true],
                    ['∠5', false],
                    ['∠7', false],
                    ['∠8', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.14, which angle is the corresponding angle to ∠4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠4 is in the bottom-left position at line l.\nStep 2: ∠8 is in the bottom-left position at line m, so ∠8 corresponds to ∠4.\nAnswer: ∠8.",
                'options' => [
                    ['∠8', true],
                    ['∠6', false],
                    ['∠7', false],
                    ['∠5', false],
                ],
            ],
            [
                'name' => '[Board S4] If a transversal intersects two parallel lines and one angle is 110°, how many of the 8 angles measure 70°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The supplementary angle to 110° is 180° − 110° = 70°.\nStep 2: Four angles equal 110° and four angles equal 70°.\nAnswer: 4.",
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S4] Two parallel lines are cut by a transversal. If one of the alternate interior angles is 63°, what is the other alternate interior angle?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Alternate angles on parallel lines are equal.\nStep 2: Thus the other alternate angle is 63°.\nAnswer: 63°.",
                'options' => [
                    ['63°', true],
                    ['117°', false],
                    ['27°', false],
                    ['126°', false],
                ],
            ],
            [
                'name' => '[Board S4] Two parallel lines are cut by a transversal. If one interior angle on the right side is 95°, what is the other interior angle on the right side?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Interior angles on the same side of a transversal sum to 180°.\nStep 2: 180° − 95° = 85°.\nAnswer: 85°.",
                'options' => [
                    ['85°', true],
                    ['95°', false],
                    ['5°', false],
                    ['105°', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.30, angle f° is adjacent to 132° via corresponding angles on parallel lines. What is f°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: f = 180° − 132° = 48°.\nAnswer: 48°.",
                'options' => [
                    ['48°', true],
                    ['132°', false],
                    ['42°', false],
                    ['58°', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.31(iv), a right triangle has one acute angle 67° and the other acute angle a°. What is a°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: a = 90° − 67° = 23°.\nAnswer: 23°.",
                'options' => [
                    ['23°', true],
                    ['67°', false],
                    ['113°', false],
                    ['33°', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.32(ii), two parallel lines are cut by two transversals with angles 53° and 78°. What is x°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Using corresponding angles on the parallel lines, the exterior angle 78° equals the sum of 53° and x° (or linear pairs in the triangle: 180° − 78° = 102°, 180° − 102° − 53° = 25°).\nStep 2: Thus x = 25°.\nAnswer: 25°.",
                'options' => [
                    ['25°', true],
                    ['53°', false],
                    ['78°', false],
                    ['131°', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.34, AB ∥ CD ∥ EF and ∠BEF = 55°. What is the value of x°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: y = 180° − 55° = 125° (co-interior angles).\nStep 2: x = y = 125° (corresponding angles).\nAnswer: 125°.",
                'options' => [
                    ['125°', true],
                    ['55°', false],
                    ['35°', false],
                    ['145°', false],
                ],
            ],
            [
                'name' => '[Board S4] If two lines are cut by a transversal and a pair of alternate interior angles are 72° and 75°, are the lines parallel?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: For parallel lines, alternate interior angles must be equal.\nStep 2: Since 72° ≠ 75°, the lines are NOT parallel.\nAnswer: No.",
                'options' => [
                    ['No', true],
                    ['Yes', false],
                    ['Only if extended', false],
                    ['They are perpendicular', false],
                ],
            ],
            [
                'name' => '[Board S4] A square sheet is folded horizontally once, and then a vertical fold is made. How many right angles are formed at the intersection of the horizontal fold and vertical fold?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The horizontal and vertical folds are perpendicular.\nStep 2: Perpendicular lines form 4 right angles at their intersection.\nAnswer: 4.",
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['1', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S4] Can you find a fold on a square sheet of paper that creates a line parallel to a diagonal fold?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Yes, folding a corner over toward the diagonal (or folding perpendicular to the other diagonal) creates a crease parallel to the diagonal.\nAnswer: Yes.",
                'options' => [
                    ['Yes', true],
                    ['No, never', false],
                    ['Only on circular paper', false],
                    ['Only if the sheet is a triangle', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.29, AB ∥ CD and AD ∥ BC. If ∠ADC = 60°, what is ∠BCD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Since AD ∥ BC and CD is a transversal, ∠ADC + ∠BCD = 180°.\nStep 2: ∠BCD = 180° − 60° = 120°.\nAnswer: 120°.",
                'options' => [
                    ['120°', true],
                    ['60°', false],
                    ['130°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the measure of each angle when two perpendicular lines intersect?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Perpendicular lines intersect at 90°, so all four angles measure 90°.\nAnswer: 90°.",
                'options' => [
                    ['90°', true],
                    ['45°', false],
                    ['180°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.30, if an interior angle on one side of a transversal is 122°, what is the interior angle on the same side between the parallel lines?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Co-interior angles sum to 180°.\nStep 2: 180° − 122° = 58°.\nAnswer: 58°.",
                'options' => [
                    ['58°', true],
                    ['122°', false],
                    ['68°', false],
                    ['32°', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): If a transversal cuts two lines and a pair of alternate angles are equal, then the two lines are parallel. Reason (R): Equal alternate angles imply equal corresponding angles via vertically opposite angles.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Equal alternate angles imply parallel lines. Thus A is true.\nStep 2: Check Reason (R): Using vertically opposite angles converts equal alternate angles into equal corresponding angles, proving parallelism. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): Two intersecting lines can form four angles of 100°, 80°, 100°, and 90°. Reason (R): The sum of the four angles around a point of intersection must be 360°, and vertically opposite angles must be equal.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 100 + 80 + 100 + 90 = 370° ≠ 360°, and 80° ≠ 90°. Thus A is false.\nStep 2: Check Reason (R): Around a point the sum is 360° and vertically opposite angles must be equal. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Two lines intersect at a point such that one angle is 3x and its linear pair angle is 2x + 30°. Find x and both angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: 3x + (2x + 30°) = 180° ⇒ 5x + 30° = 180°.\nStep 2: 5x = 150° ⇒ x = 30°.\nStep 3: Angles are 3(30°) = 90° and 2(30°) + 30° = 90°.\nAnswer: x = 30°; both angles are 90°.",
                'options' => [
                    ['x = 30°; both angles are 90°', true],
                    ['x = 20°; angles are 60° and 70°', false],
                    ['x = 30°; angles are 60° and 120°', false],
                    ['x = 25°; angles are 75° and 105°', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.14, if ∠1 = 105° and lines l and m are parallel, find ∠5 and ∠7.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: ∠5 is corresponding to ∠1, so ∠5 = 105°.\nStep 2: ∠7 is vertically opposite to ∠5, so ∠7 = 105°.\nAnswer: ∠5 = 105° and ∠7 = 105°.",
                'options' => [
                    ['∠5 = 105° and ∠7 = 105°', true],
                    ['∠5 = 75° and ∠7 = 105°', false],
                    ['∠5 = 105° and ∠7 = 75°', false],
                    ['∠5 = 75° and ∠7 = 75°', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the values of c° and d° in Fig. 5.30 if c° forms a linear pair with 99°, and d° is vertically opposite to 99°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: c = 180° − 99° = 81°.\nStep 2: d = 99°.\nAnswer: c = 81° and d = 99°.",
                'options' => [
                    ['c = 81° and d = 99°', true],
                    ['c = 99° and d = 81°', false],
                    ['c = 81° and d = 81°', false],
                    ['c = 99° and d = 99°', false],
                ],
            ],
            [
                'name' => '[Board S4] How many parallel horizontal lines are formed when a square sheet is folded horizontally in half 5 times? Use the pattern 2^n + 1.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Substitute n = 5 into 2^n + 1.\nStep 2: 2^5 + 1 = 32 + 1 = 33.\nAnswer: 33.",
                'options' => [
                    ['33', true],
                    ['32', false],
                    ['11', false],
                    ['17', false],
                ],
            ],
            [
                'name' => '[Board S4] If a transversal intersects two parallel lines and one interior angle is twice the other interior angle on the same side, find both interior angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Let the smaller angle be x; then the other is 2x.\nStep 2: Co-interior angles sum to 180°: x + 2x = 180° ⇒ 3x = 180° ⇒ x = 60°.\nStep 3: The two angles are 60° and 120°.\nAnswer: 60° and 120°.",
                'options' => [
                    ['60° and 120°', true],
                    ['45° and 90°', false],
                    ['30° and 60°', false],
                    ['50° and 130°', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] In Fig. 5.29, AB ∥ CD and AD ∥ BC. If ∠DAC = 55° and ∠ADC = 75°, find ∠DAB, ∠CAB, and ∠ABC.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Since AB ∥ CD, ∠ADC + ∠DAB = 180° ⇒ ∠DAB = 180° − 75° = 105°.\nStep 2: ∠CAB = ∠DAB − ∠DAC = 105° − 55° = 50°.\nStep 3: Since AD ∥ BC, ∠BCD = 105°, and since AB ∥ CD, ∠ABC = 180° − 105° = 75°.\nAnswer: ∠DAB = 105°, ∠CAB = 50°, ∠ABC = 75°.",
                'options' => [
                    ['∠DAB = 105°, ∠CAB = 50°, ∠ABC = 75°', true],
                    ['∠DAB = 75°, ∠CAB = 20°, ∠ABC = 105°', false],
                    ['∠DAB = 105°, ∠CAB = 55°, ∠ABC = 75°', false],
                    ['∠DAB = 115°, ∠CAB = 60°, ∠ABC = 75°', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.30, find the values of a°, b°, e°, and f°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: a = 48° (alternate angles).\nStep 2: b = 52° (corresponding angles).\nStep 3: e = 69° (corresponding angles); f = 180° − 132° = 48°.\nAnswer: a = 48°, b = 52°, e = 69°, f = 48°.",
                'options' => [
                    ['a = 48°, b = 52°, e = 69°, f = 48°', true],
                    ['a = 48°, b = 128°, e = 83°, f = 132°', false],
                    ['a = 132°, b = 52°, e = 69°, f = 48°', false],
                    ['a = 48°, b = 52°, e = 97°, f = 48°', false],
                ],
            ],
            [
                'name' => '[Board S4] Two parallel lines l and m are cut by transversal t. One pair of co-interior angles are (2x + 15)° and (3x − 10)°. Find x and both angles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Co-interior angles sum to 180°: (2x + 15) + (3x − 10) = 180.\nStep 2: 5x + 5 = 180 ⇒ 5x = 175 ⇒ x = 35.\nStep 3: Angles are 2(35) + 15 = 85° and 3(35) − 10 = 95°.\nAnswer: x = 35; angles are 85° and 95°.",
                'options' => [
                    ['x = 35; angles are 85° and 95°', true],
                    ['x = 25; angles are 65° and 115°', false],
                    ['x = 35; angles are 70° and 110°', false],
                    ['x = 37; angles are 89° and 91°', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.32(ii), two parallel lines are intersected by two transversals forming angles 53° and 78°. Explain step-by-step how to find x°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: At the upper parallel line, the corresponding angle to 53° is 53°.\nStep 2: The corresponding angle to 78° is 78°, whose linear pair inside the triangle is 180° − 78° = 102°.\nStep 3: In the triangle, the third angle (vertically opposite to x°) is 180° − (53° + 102°) = 25°, so x = 25°.\nAnswer: x = 25°.",
                'options' => [
                    ['x = 25°', true],
                    ['x = 53°', false],
                    ['x = 78°', false],
                    ['x = 102°', false],
                ],
            ],
            [
                'name' => '[Board S4] Explain why two lines that are perpendicular to the same line in a plane must be parallel to each other.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Let lines l and m both be perpendicular to line t.\nStep 2: Then both l and m make 90° angles with t.\nStep 3: Treating t as a transversal, the corresponding angles are both 90°, hence equal.\nStep 4: Since corresponding angles are equal, l ∥ m.\nAnswer: Both form equal 90° corresponding angles with transversal t, so they are parallel.",
                'options' => [
                    ['Both form equal 90° corresponding angles with transversal t, so they are parallel', true],
                    ['Because 90° + 90° = 180° means they intersect', false],
                    ['Because perpendicular lines are always equal in length', false],
                    ['Because they share a common endpoint', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.33, ∠ABC = 45° and ∠IKJ = 78°. Find ∠HEF if ∠GEH = 45° and ∠FED = 78°.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Points G, E, D lie on a straight line, so angles on one side of GD at E sum to 180°.\nStep 2: ∠GEH + ∠HEF + ∠FED = 180°.\nStep 3: 45° + ∠HEF + 78° = 180° ⇒ ∠HEF = 180° − 123° = 57°.\nAnswer: 57°.",
                'options' => [
                    ['57°', true],
                    ['45°', false],
                    ['78°', false],
                    ['67°', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] In Fig. 5.35, ray LM ∥ ray PQ. If ∠LMN = 40°, ∠MNO = 96°, and ∠OPQ = 52°, find ∠NOP by drawing parallel lines through N and O, and justify each step.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Draw ray NR ∥ LM and ray OS ∥ LM.\nStep 2: Since NR ∥ LM, ∠MNR = ∠LMN = 40° (alternate angles).\nStep 3: ∠RNO = ∠MNO − ∠MNR = 96° − 40° = 56°.\nStep 4: Since OS ∥ NR, ∠NOS = ∠RNO = 56° (alternate angles).\nStep 5: Since OS ∥ PQ, ∠SOP = ∠OPQ = 52° (alternate angles), so ∠NOP = 56° + 52° = 108°.\nAnswer: ∠NOP = 108°.",
                'options' => [
                    ['∠NOP = 108°', true],
                    ['∠NOP = 92°', false],
                    ['∠NOP = 96°', false],
                    ['∠NOP = 112°', false],
                ],
            ],
            [
                'name' => '[Board S4] A transversal t intersects two parallel lines l and m forming 8 angles (1, 2, 3, 4 on l and 5, 6, 7, 8 on m). If ∠1 = 70°, find all remaining seven angles with reasons.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: ∠3 = ∠1 = 70° (vertically opposite).\nStep 2: ∠5 = ∠1 = 70° (corresponding), and ∠7 = ∠5 = 70° (vertically opposite).\nStep 3: ∠2 = 180° − 70° = 110° (linear pair with ∠1).\nStep 4: ∠4 = ∠2 = 110° (vertically opposite), ∠6 = ∠2 = 110° (corresponding), ∠8 = ∠6 = 110° (vertically opposite).\nAnswer: ∠3, ∠5, ∠7 = 70°; ∠2, ∠4, ∠6, ∠8 = 110°.",
                'options' => [
                    ['∠3, ∠5, ∠7 = 70°; ∠2, ∠4, ∠6, ∠8 = 110°', true],
                    ['∠2, ∠4, ∠6, ∠8 = 70°; ∠3, ∠5, ∠7 = 110°', false],
                    ['∠3, ∠5, ∠7 = 110°; ∠2, ∠4, ∠6, ∠8 = 70°', false],
                    ['All seven angles equal 70°', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 5.34, AB ∥ CD ∥ EF and EA ⊥ AB. If ∠BEF = 65°, find x, y, and ∠ABE.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Since CD ∥ EF, y + 65° = 180° ⇒ y = 115°.\nStep 2: Since AB ∥ CD, x = y = 115° (corresponding angles).\nStep 3: ∠ABE = 180° − 115° = 65° (linear pair with x° / alternate to ∠BEF).\nAnswer: x = 115°, y = 115°, ∠ABE = 65°.",
                'options' => [
                    ['x = 115°, y = 115°, ∠ABE = 65°', true],
                    ['x = 125°, y = 125°, ∠ABE = 55°', false],
                    ['x = 65°, y = 115°, ∠ABE = 115°', false],
                    ['x = 115°, y = 65°, ∠ABE = 65°', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the values of g°, h°, i°, and j° in Fig. 5.30, and state which geometric property (linear pair, corresponding, alternate, or vertically opposite) gives each angle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: g = 180° − 58° = 122° (linear pair with 58° / vertically opposite to 122°).\nStep 2: h = 75° (corresponding angle to 75° on parallel lines).\nStep 3: i = 54° (alternate angle to 54° on parallel lines).\nStep 4: j = 97° (corresponding angle to 97° on parallel lines).\nAnswer: g = 122°, h = 75°, i = 54°, j = 97°.",
                'options' => [
                    ['g = 122°, h = 75°, i = 54°, j = 97°', true],
                    ['g = 58°, h = 120°, i = 56°, j = 124°', false],
                    ['g = 122°, h = 75°, i = 70°, j = 27°', false],
                    ['g = 122°, h = 105°, i = 54°, j = 97°', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Paper Folding Activity 2): A student takes a square sheet, folds it horizontally 1 time, then 2 times, then 3 times, getting 3, 5, and 9 parallel lines. How many parallel lines will appear after 6 horizontal folds?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Use the pattern 2^n + 1 where n is the number of folds.\nStep 2: For n = 6: 2^6 + 1 = 64 + 1 = 65.\nAnswer: 65 parallel lines.",
                'options' => [
                    ['65 parallel lines', true],
                    ['64 parallel lines', false],
                    ['13 parallel lines', false],
                    ['33 parallel lines', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Checking Parallelism with a Transversal): A carpenter checks whether two wooden beams l and m are parallel by placing a straight rod t across them and measuring ∠a = 112° and its corresponding angle ∠b = 112°. Are the beams parallel, and what is the co-interior angle on the same side?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Since corresponding angles ∠a and ∠b are both 112° (equal), the beams l and m are parallel.\nStep 2: Co-interior angle = 180° − 112° = 68°.\nAnswer: Yes, parallel; co-interior angle = 68°.",
                'options' => [
                    ['Yes, parallel; co-interior angle = 68°', true],
                    ['No, not parallel; co-interior angle = 68°', false],
                    ['Yes, parallel; co-interior angle = 112°', false],
                    ['No, not parallel; co-interior angle = 22°', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Parallelogram Window Frame, Fig. 5.29): A window frame ABCD has AB ∥ CD and AD ∥ BC. If ∠DAB = 120° and diagonal AC divides ∠DAB into ∠DAC = 65° and ∠CAB, find ∠CAB and ∠BCD.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: ∠CAB = ∠DAB − ∠DAC = 120° − 65° = 55°.\nStep 2: Since AB ∥ CD, ∠ADC = 180° − 120° = 60°; since AD ∥ BC, ∠BCD = 180° − 60° = 120°.\nAnswer: ∠CAB = 55° and ∠BCD = 120°.",
                'options' => [
                    ['∠CAB = 55° and ∠BCD = 120°', true],
                    ['∠CAB = 65° and ∠BCD = 60°', false],
                    ['∠CAB = 55° and ∠BCD = 60°', false],
                    ['∠CAB = 60° and ∠BCD = 120°', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Parallel and Intersecting Lines, Board Set-4', $questionsData);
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
