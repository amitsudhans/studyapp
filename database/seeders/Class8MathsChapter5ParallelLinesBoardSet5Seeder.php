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

class Class8MathsChapter5ParallelLinesBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 5: Parallel and Intersecting Lines.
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
                'name' => '[Board S5] Two lines intersect at a point forming four angles a, b, c, d in order. If ∠a = 40°, what is ∠b?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠a and ∠b form a linear pair.\nStep 2: ∠b = 180° − 40° = 140°.\nAnswer: 140°.",
                'options' => [
                    ['140°', true],
                    ['40°', false],
                    ['50°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S5] Two lines intersect forming angles a, b, c, d. If ∠b = 135°, what is ∠d?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠b and ∠d are vertically opposite angles.\nStep 2: Vertically opposite angles are equal, so ∠d = 135°.\nAnswer: 135°.",
                'options' => [
                    ['135°', true],
                    ['45°', false],
                    ['90°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S5] If two lines are perpendicular, what is the sum of any two adjacent angles formed at their intersection?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Each angle is 90°, so 90° + 90° = 180°.\nAnswer: 180°.",
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['360°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.14, transversal t cuts lines l and m. Which angle forms a linear pair with ∠5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Along line m, ∠5 and ∠6 lie on the same straight line and share a vertex, so they form a linear pair (also ∠5 and ∠8).\nAnswer: ∠6.",
                'options' => [
                    ['∠6', true],
                    ['∠7', false],
                    ['∠1', false],
                    ['∠3', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.25, transversal t cuts parallel lines l and m. Which angle is the alternate angle of ∠f?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠d is the alternate interior angle of ∠f.\nAnswer: ∠d.",
                'options' => [
                    ['∠d', true],
                    ['∠c', false],
                    ['∠e', false],
                    ['∠g', false],
                ],
            ],
            [
                'name' => '[Board S5] Parallel lines l and m are cut by a transversal t. If ∠3 = 82°, what is its co-interior angle ∠6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Co-interior angles sum to 180°.\nStep 2: ∠6 = 180° − 82° = 98°.\nAnswer: 98°.",
                'options' => [
                    ['98°', true],
                    ['82°', false],
                    ['8°', false],
                    ['108°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.30, what is the value of a° (alternate to 48° on parallel lines)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Alternate angles on parallel lines are equal, so a = 48°.\nAnswer: 48°.",
                'options' => [
                    ['48°', true],
                    ['132°', false],
                    ['42°', false],
                    ['96°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.30, what is the value of b° (corresponding to 52° on parallel lines)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Corresponding angles on parallel lines are equal, so b = 52°.\nAnswer: 52°.",
                'options' => [
                    ['52°', true],
                    ['128°', false],
                    ['38°', false],
                    ['104°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.30, what is the value of g° if its linear pair angle is 58°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: g = 180° − 58° = 122°.\nAnswer: 122°.",
                'options' => [
                    ['122°', true],
                    ['58°', false],
                    ['32°', false],
                    ['112°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.30, what is the value of i° (alternate to 54° on parallel lines)?',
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
                'name' => '[Board S5] In Fig. 5.30, what is the value of j° (corresponding to 97° on parallel lines)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Corresponding angles on parallel lines are equal, so j = 97°.\nAnswer: 97°.",
                'options' => [
                    ['97°', true],
                    ['27°', false],
                    ['124°', false],
                    ['83°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.31(i), what is the value of a°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: a = 180° − 42° = 138°.\nAnswer: 138°.",
                'options' => [
                    ['138°', true],
                    ['100°', false],
                    ['42°', false],
                    ['80°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.31(iii), what is the value of a°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (180° − 110°) + 35° = 70° + 35° = 105°.\nAnswer: 105°.",
                'options' => [
                    ['105°', true],
                    ['110°', false],
                    ['75°', false],
                    ['35°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.33, given ∠ABC = 45° and ∠IKJ = 78°, what is ∠GEH?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠GEH = ∠ABC = 45°.\nAnswer: 45°.",
                'options' => [
                    ['45°', true],
                    ['78°', false],
                    ['57°', false],
                    ['135°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.33, given ∠ABC = 45° and ∠IKJ = 78°, what is ∠FED?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠FED = ∠IKJ = 78°.\nAnswer: 78°.",
                'options' => [
                    ['78°', true],
                    ['45°', false],
                    ['57°', false],
                    ['102°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.35, if LM ∥ PQ, ∠LMN = 40°, ∠MNO = 96°, and ∠OPQ = 52°, what is ∠NOP?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: ∠NOP = (96° − 40°) + 52° = 56° + 52° = 108°.\nAnswer: 108°.",
                'options' => [
                    ['108°', true],
                    ['96°', false],
                    ['92°', false],
                    ['104°', false],
                ],
            ],
            [
                'name' => '[Board S5] If a square sheet of paper is folded horizontally 3 times, how many parallel horizontal lines are formed (including edges)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 2^3 + 1 = 8 + 1 = 9.\nAnswer: 9.",
                'options' => [
                    ['9', true],
                    ['7', false],
                    ['8', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.29, AB ∥ CD and AD ∥ BC. If ∠DAC = 65° and ∠ADC = 60°, what is ∠ABC?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Opposite angles of a parallelogram (or co-interior twice) are equal, so ∠ABC = ∠ADC = 60°.\nAnswer: 60°.",
                'options' => [
                    ['60°', true],
                    ['120°', false],
                    ['55°', false],
                    ['65°', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): When two parallel lines are cut by a perpendicular transversal, all 8 angles equal 90°. Reason (R): Corresponding angles, vertically opposite angles, and linear pairs of 90° are all equal to 90°.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): A perpendicular transversal creates 90° angles, and all 8 angles equal 90°. Thus A is true.\nStep 2: Check Reason (R): Linear pair of 90° is 180° − 90° = 90°, and corresponding/vertically opposite angles also equal 90°. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): If a transversal intersects two lines and the interior angles on the same side sum to 170°, the two lines are parallel. Reason (R): Interior angles on the same side of a transversal intersecting parallel lines always add up to 180°.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Since 170° ≠ 180°, the lines are NOT parallel. Thus A is false.\nStep 2: Check Reason (R): Co-interior angles between parallel lines always sum to 180°. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Two straight lines intersect forming four angles. If one angle is 53°, find the other three angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Vertically opposite angle = 53°.\nStep 2: Linear pair angles = 180° − 53° = 127° each.\nAnswer: 127°, 53°, and 127°.",
                'options' => [
                    ['127°, 53°, and 127°', true],
                    ['37°, 53°, and 37°', false],
                    ['127°, 127°, and 53°', false],
                    ['137°, 53°, and 137°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.25, transversal t cuts parallel lines l and m. Name both pairs of alternate interior angles.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: The two pairs of alternate interior angles are (∠d, ∠f) and (∠c, ∠e).\nAnswer: (∠d, ∠f) and (∠c, ∠e).",
                'options' => [
                    ['(∠d, ∠f) and (∠c, ∠e)', true],
                    ['(∠a, ∠e) and (∠b, ∠f)', false],
                    ['(∠d, ∠e) and (∠c, ∠f)', false],
                    ['(∠a, ∠c) and (∠b, ∠d)', false],
                ],
            ],
            [
                'name' => '[Board S5] Find x° and y° in Fig. 5.32(i) and x° in Fig. 5.32(ii).',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: In (i), x = 25° and y = 155°.\nStep 2: In (ii), x = 25°.\nAnswer: (i) x = 25°, y = 155°; (ii) x = 25°.",
                'options' => [
                    ['(i) x = 25°, y = 155°; (ii) x = 25°', true],
                    ['(i) x = 65°, y = 115°; (ii) x = 53°', false],
                    ['(i) x = 25°, y = 155°; (ii) x = 78°', false],
                    ['(i) x = 35°, y = 145°; (ii) x = 25°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.34, AB ∥ CD ∥ EF and ∠BEF = 55°. Find x and y.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: y = 180° − 55° = 125°.\nStep 2: x = y = 125° (corresponding angles).\nAnswer: x = 125° and y = 125°.",
                'options' => [
                    ['x = 125° and y = 125°', true],
                    ['x = 55° and y = 125°', false],
                    ['x = 125° and y = 55°', false],
                    ['x = 35° and y = 35°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.30, find h° and i°.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: h = 75° (corresponding angles).\nStep 2: i = 54° (alternate angles).\nAnswer: h = 75° and i = 54°.",
                'options' => [
                    ['h = 75° and i = 54°', true],
                    ['h = 120° and i = 70°', false],
                    ['h = 75° and i = 56°', false],
                    ['h = 105° and i = 54°', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] In Fig. 5.26, parallel lines l and m are cut by transversal t, and ∠6 = 135°. Find ∠1, ∠2, ∠3, ∠4, ∠5, ∠7, and ∠8.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: ∠2 = ∠4 = ∠6 = ∠8 = 135°.\nStep 2: ∠5 = 180° − 135° = 45°, so ∠1 = ∠3 = ∠5 = ∠7 = 45°.\nAnswer: ∠2, ∠4, ∠8 = 135°; ∠1, ∠3, ∠5, ∠7 = 45°.",
                'options' => [
                    ['∠2, ∠4, ∠8 = 135°; ∠1, ∠3, ∠5, ∠7 = 45°', true],
                    ['∠2, ∠4, ∠8 = 45°; ∠1, ∠3, ∠5, ∠7 = 135°', false],
                    ['∠1, ∠2, ∠3, ∠4 = 135°; ∠5, ∠7, ∠8 = 45°', false],
                    ['∠2, ∠4, ∠8 = 125°; ∠1, ∠3, ∠5, ∠7 = 55°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.33, ∠ABC = 45° and ∠IKJ = 78°. Find ∠GEH, ∠HEF, and ∠FED.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: ∠GEH = 45°.\nStep 2: ∠FED = 78°.\nStep 3: ∠HEF = 180° − (45° + 78°) = 57°.\nAnswer: ∠GEH = 45°, ∠HEF = 57°, ∠FED = 78°.",
                'options' => [
                    ['∠GEH = 45°, ∠HEF = 57°, ∠FED = 78°', true],
                    ['∠GEH = 78°, ∠HEF = 57°, ∠FED = 45°', false],
                    ['∠GEH = 45°, ∠HEF = 67°, ∠FED = 78°', false],
                    ['∠GEH = 45°, ∠HEF = 47°, ∠FED = 88°', false],
                ],
            ],
            [
                'name' => '[Board S5] A transversal cuts two lines l and m. If ∠a = 120° and ∠f = 70° (where ∠b is the linear pair of ∠a and corresponding to ∠f), check if l and m are parallel.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: ∠b = 180° − 120° = 60°.\nStep 2: Compare corresponding angles ∠b (60°) and ∠f (70°).\nStep 3: Since 60° ≠ 70°, l and m are not parallel.\nAnswer: Not parallel because 60° ≠ 70°.",
                'options' => [
                    ['Not parallel because 60° ≠ 70°', true],
                    ['Parallel because 120° + 60° = 180°', false],
                    ['Parallel because 70° + 110° = 180°', false],
                    ['Perpendicular', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.29, AB ∥ CD and AD ∥ BC. If ∠DAC = 65° and ∠ADC = 60°, find ∠CAB, ∠ABC, and ∠BCD.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: ∠DAB = 180° − 60° = 120°, so ∠CAB = 120° − 65° = 55°.\nStep 2: ∠BCD = 180° − 60° = 120°.\nStep 3: ∠ABC = 180° − 120° = 60°.\nAnswer: ∠CAB = 55°, ∠ABC = 60°, ∠BCD = 120°.",
                'options' => [
                    ['∠CAB = 55°, ∠ABC = 60°, ∠BCD = 120°', true],
                    ['∠CAB = 65°, ∠ABC = 60°, ∠BCD = 120°', false],
                    ['∠CAB = 55°, ∠ABC = 120°, ∠BCD = 60°', false],
                    ['∠CAB = 60°, ∠ABC = 55°, ∠BCD = 120°', false],
                ],
            ],
            [
                'name' => '[Board S5] Find c°, d°, e°, and f° in Fig. 5.30.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: c = 180° − 99° = 81°.\nStep 2: d = 99°.\nStep 3: e = 69°.\nStep 4: f = 180° − 132° = 48°.\nAnswer: c = 81°, d = 99°, e = 69°, f = 48°.",
                'options' => [
                    ['c = 81°, d = 99°, e = 69°, f = 48°', true],
                    ['c = 99°, d = 81°, e = 69°, f = 48°', false],
                    ['c = 81°, d = 99°, e = 83°, f = 132°', false],
                    ['c = 81°, d = 99°, e = 69°, f = 132°', false],
                ],
            ],
            [
                'name' => '[Board S5] Using a ruler and set square, explain why sliding a set square along a ruler draws parallel lines.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: The ruler acts as a fixed transversal.\nStep 2: Sliding the set square without rotating keeps the angle with the ruler constant (e.g., 90°).\nStep 3: Equal corresponding angles guarantee the drawn lines are parallel.\nAnswer: The corresponding angles made with the ruler edge remain equal, ensuring parallelism.",
                'options' => [
                    ['The corresponding angles made with the ruler edge remain equal, ensuring parallelism', true],
                    ['The ruler always measures 10 cm', false],
                    ['The set square changes its angle as it slides', false],
                    ['Because parallel lines always intersect the ruler at 180°', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Find all four values of a° in Fig. 5.31: (i) 100° and 42°, (ii) 62°, (iii) 110° and 35°, and (iv) 67° and 90°.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (i) a = 180° − 42° = 138°.\nStep 2: (ii) a = 180° − 62° = 118°.\nStep 3: (iii) a = (180° − 110°) + 35° = 105°.\nStep 4: (iv) a = 90° − 67° = 23°.\nAnswer: (i) 138°, (ii) 118°, (iii) 105°, (iv) 23°.",
                'options' => [
                    ['(i) 138°, (ii) 118°, (iii) 105°, (iv) 23°', true],
                    ['(i) 42°, (ii) 62°, (iii) 70°, (iv) 67°', false],
                    ['(i) 138°, (ii) 118°, (iii) 75°, (iv) 23°', false],
                    ['(i) 138°, (ii) 128°, (iii) 105°, (iv) 33°', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 5.35, LM ∥ PQ, ∠LMN = 40°, ∠MNO = 96°, and ∠OPQ = 52°. Find ∠NOP and also find the reflex angle ∠NOP.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Drawing parallels through N and O splits ∠MNO = 96° into 40° and 56°.\nStep 2: ∠NOP = 56° + 52° = 108°.\nStep 3: Reflex ∠NOP = 360° − 108° = 252°.\nAnswer: ∠NOP = 108°; reflex ∠NOP = 252°.",
                'options' => [
                    ['∠NOP = 108°; reflex ∠NOP = 252°', true],
                    ['∠NOP = 108°; reflex ∠NOP = 72°', false],
                    ['∠NOP = 92°; reflex ∠NOP = 268°', false],
                    ['∠NOP = 104°; reflex ∠NOP = 256°', false],
                ],
            ],
            [
                'name' => '[Board S5] Two lines l and m are intersected by transversal t, forming 8 angles. If ∠4 = (3x − 15)° and its vertically opposite angle ∠2 = (2x + 25)°, find x, ∠2, and if l ∥ m, find the corresponding angle ∠6 and co-interior angle ∠5.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Vertically opposite angles are equal: 3x − 15 = 2x + 25 ⇒ x = 40.\nStep 2: ∠2 = 2(40) + 25 = 105° (so ∠4 = 105°).\nStep 3: Corresponding angle ∠6 = ∠2 = 105°.\nStep 4: Co-interior/linear pair ∠5 = 180° − 105° = 75°.\nAnswer: x = 40, ∠2 = 105°, ∠6 = 105°, ∠5 = 75°.",
                'options' => [
                    ['x = 40, ∠2 = 105°, ∠6 = 105°, ∠5 = 75°', true],
                    ['x = 40, ∠2 = 105°, ∠6 = 75°, ∠5 = 105°', false],
                    ['x = 30, ∠2 = 85°, ∠6 = 85°, ∠5 = 95°', false],
                    ['x = 40, ∠2 = 75°, ∠6 = 75°, ∠5 = 105°', false],
                ],
            ],
            [
                'name' => '[Board S5] Prove that alternate angles ∠f and ∠d formed by a transversal on two parallel lines are equal, and also find ∠d if ∠f = 128°.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Let ∠b be the corresponding angle to ∠f on the other parallel line. Since the lines are parallel, ∠f = ∠b.\nStep 2: Let ∠d be vertically opposite to ∠b, so ∠b = ∠d.\nStep 3: Therefore, ∠f = ∠d.\nStep 4: If ∠f = 128°, then ∠d = 128°.\nAnswer: ∠f = ∠b = ∠d; when ∠f = 128°, ∠d = 128°.",
                'options' => [
                    ['∠f = ∠b = ∠d; when ∠f = 128°, ∠d = 128°', true],
                    ['∠f + ∠d = 180°; when ∠f = 128°, ∠d = 52°', false],
                    ['∠f = ∠b = ∠d; when ∠f = 128°, ∠d = 64°', false],
                    ['∠f and ∠d are only equal when ∠f = 90°', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Paper Folding Parallel Lines): A student folds a square sheet once horizontally (3 lines), twice (5 lines), thrice (9 lines). Write the formula for n folds and find the number of parallel lines for n = 4.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Formula = 2^n + 1.\nStep 2: For n = 4: 2^4 + 1 = 16 + 1 = 17 parallel lines.\nAnswer: Formula = 2^n + 1; for n = 4, 17 lines.",
                'options' => [
                    ['Formula = 2^n + 1; for n = 4, 17 lines', true],
                    ['Formula = 2n + 1; for n = 4, 9 lines', false],
                    ['Formula = 2^n; for n = 4, 16 lines', false],
                    ['Formula = 2^n − 1; for n = 4, 15 lines', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Road Intersection Angles): Two straight roads intersect at a point forming four angles a, b, c, d. If ∠a = 118°, find ∠b, ∠c, and ∠d.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: ∠c = ∠a = 118° (vertically opposite).\nStep 2: ∠b = 180° − 118° = 62° (linear pair).\nStep 3: ∠d = ∠b = 62° (vertically opposite).\nAnswer: ∠b = 62°, ∠c = 118°, ∠d = 62°.",
                'options' => [
                    ['∠b = 62°, ∠c = 118°, ∠d = 62°', true],
                    ['∠b = 118°, ∠c = 62°, ∠d = 118°', false],
                    ['∠b = 72°, ∠c = 118°, ∠d = 72°', false],
                    ['∠b = 62°, ∠c = 62°, ∠d = 118°', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Parallel Tracks & Cross-Brace, Fig. 5.34): Three parallel steel beams AB, CD, and EF are joined by a perpendicular beam EA (EA ⊥ AB) and a diagonal brace BE making ∠BEF = 55°. Find ∠x, ∠y, and ∠AED (the angle between EA and EF).',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: y = 180° − 55° = 125°.\nStep 2: x = y = 125°.\nStep 3: Since EA ⊥ AB and AB ∥ EF, EA ⊥ EF, so ∠AEF = 90°.\nAnswer: x = 125°, y = 125°, ∠AEF = 90°.",
                'options' => [
                    ['x = 125°, y = 125°, ∠AEF = 90°', true],
                    ['x = 55°, y = 125°, ∠AEF = 90°', false],
                    ['x = 125°, y = 125°, ∠AEF = 55°', false],
                    ['x = 125°, y = 55°, ∠AEF = 90°', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Parallel and Intersecting Lines, Board Set-5', $questionsData);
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
