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

class Class5MathsChapter3AnglesAsTurnsBoardSet3Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);
        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 5', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 3: Angles as Turns', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questions = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 mark each)
            [
                'name' => '[Board S3] Q1. When does the minute hand of a clock make a full turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['After 15 minutes', false],
                    ['After 30 minutes', false],
                    ['When it comes back to its initial position (60 minutes)', true],
                    ['After 45 minutes', false],
                ],
                'solution' => "Step 1: Coming back to the starting position completes a full turn.\nAnswer: When it comes back to its initial position (60 minutes)",
            ],
            [
                'name' => '[Board S3] Q2. Two quarter turns in the same direction equal:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['One half turn', true],
                    ['One full turn', false],
                    ['One eighth turn', false],
                    ['Three quarter turns', false],
                ],
                'solution' => "Step 1: 1/4 + 1/4 = 1/2 turn.\nAnswer: One half turn",
            ],
            [
                'name' => '[Board S3] Q3. Which angle is formed when a paper fan is opened by a 1/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Acute angle', false],
                    ['Right angle', true],
                    ['Obtuse angle', false],
                    ['Straight angle', false],
                ],
                'solution' => "Step 1: 1/4 turn = right angle.\nAnswer: Right angle",
            ],
            [
                'name' => '[Board S3] Q4. Which angle is formed when a paper fan is opened flat (1/2 turn)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Acute angle', false],
                    ['Right angle', false],
                    ['Obtuse angle', false],
                    ['Straight angle', true],
                ],
                'solution' => "Step 1: 1/2 turn = straight angle.\nAnswer: Straight angle",
            ],
            [
                'name' => '[Board S3] Q5. Which of these is an obtuse angle in terms of turns?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/8 turn', false],
                    ['1/4 turn', false],
                    ['3/8 turn', true],
                    ['1/2 turn', false],
                ],
                'solution' => "Step 1: 3/8 lies between 1/4 (2/8) and 1/2 (4/8).\nAnswer: 3/8 turn",
            ],
            [
                'name' => '[Board S3] Q6. On an 8-part circular tool, which turn is equal to 1/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/8 turn', false],
                    ['2/8 turn', true],
                    ['3/8 turn', false],
                    ['4/8 turn', false],
                ],
                'solution' => "Step 1: 2/8 = 1/4.\nAnswer: 2/8 turn",
            ],
            [
                'name' => '[Board S3] Q7. On an 8-part circular tool, which turn is equal to a full turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4/8 turn', false],
                    ['6/8 turn', false],
                    ['8/8 turn', true],
                    ['2/8 turn', false],
                ],
                'solution' => "Step 1: 8/8 = 1 full turn.\nAnswer: 8/8 turn",
            ],
            [
                'name' => '[Board S3] Q8. A 1/12 turn is half of which turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4 turn', false],
                    ['1/6 turn', true],
                    ['1/8 turn', false],
                    ['1/2 turn', false],
                ],
                'solution' => "Step 1: Half of 1/6 is 1/12.\nAnswer: 1/6 turn",
            ],
            [
                'name' => '[Board S3] Q9. When the minute hand of a clock moves by 45 minutes, what turn has it made?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4 turn', false],
                    ['1/2 turn', false],
                    ['3/4 turn', true],
                    ['Full turn', false],
                ],
                'solution' => "Step 1: 45/60 = 3/4 turn.\nAnswer: 3/4 turn",
            ],
            [
                'name' => '[Board S3] Q10. When the minute hand has turned by 4/12 of a full turn, how many minutes has it moved?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 minutes', false],
                    ['15 minutes', false],
                    ['20 minutes', true],
                    ['25 minutes', false],
                ],
                'solution' => "Step 1: 4/12 of 60 = 20 minutes.\nAnswer: 20 minutes",
            ],
            [
                'name' => '[Board S3] Q11. Opening a water tap normally involves turning it:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Clockwise', false],
                    ['Anti-clockwise', true],
                    ['Without turning', false],
                    ['Only 1/12 turn', false],
                ],
                'solution' => "Step 1: Opening a tap is an anti-clockwise turn.\nAnswer: Anti-clockwise",
            ],
            [
                'name' => '[Board S3] Q12. Padma is facing the Toy Dukan. If she takes a half turn clockwise, she faces the Ice Cream cart. What if she takes a half turn anti-clockwise instead?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['She faces the Bookstore', false],
                    ['She faces the Parking', false],
                    ['She still faces the Ice Cream cart', true],
                    ['She faces the Toy Dukan', false],
                ],
                'solution' => "Step 1: Half turn clockwise and half turn anti-clockwise end at the exact opposite direction.\nAnswer: She still faces the Ice Cream cart",
            ],
            [
                'name' => '[Board S3] Q13. A child faces South and turns 3 right angles clockwise, plus two 1/2 right angles clockwise. Which direction does the child face?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['North', false],
                    ['South', true],
                    ['East', false],
                    ['West', false],
                ],
                'solution' => "Step 1: 3 + 1/2 + 1/2 = 4 right angles clockwise = full turn back to South.\nAnswer: South",
            ],
            [
                'name' => '[Board S3] Q14. Which of these turns is an ACUTE angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/6 turn', true],
                    ['1/4 turn', false],
                    ['2/4 turn', false],
                    ['4/6 turn', false],
                ],
                'solution' => "Step 1: 1/6 < 1/4, so 1/6 turn is an acute angle.\nAnswer: 1/6 turn",
            ],
            [
                'name' => '[Board S3] Q15. Which of these turns is a RIGHT angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/8 turn', false],
                    ['3/12 turn', true],
                    ['4/6 turn', false],
                    ['1/2 turn', false],
                ],
                'solution' => "Step 1: 3/12 = 1/4 turn = right angle.\nAnswer: 3/12 turn",
            ],
            [
                'name' => '[Board S3] Q16. On page 38(b), what kind of angles are D and D’ in the rhombus DED’E’?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Right angles', false],
                    ['Acute angles', true],
                    ['Obtuse angles', false],
                    ['Straight angles', false],
                ],
                'solution' => "Step 1: D and D’ are narrower than a right angle (acute).\nAnswer: Acute angles",
            ],
            [
                'name' => '[Board S3] Q17. On page 38(b), what kind of angles are E and E’ in the rhombus DED’E’?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Acute angles', false],
                    ['Right angles', false],
                    ['Obtuse angles', true],
                    ['Straight angles', false],
                ],
                'solution' => "Step 1: E and E’ are wider than a right angle and less than a straight angle (obtuse).\nAnswer: Obtuse angles",
            ],
            [
                'name' => '[Board S3] Q18. A 1/8 turn of a circle is how many degrees/fraction of a right angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Half of a right angle', true],
                    ['Double a right angle', false],
                    ['Equal to a right angle', false],
                    ['Four times a right angle', false],
                ],
                'solution' => "Step 1: 1/8 is half of 1/4 (right angle).\nAnswer: Half of a right angle",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): A 2/4 turn forms a straight angle.\nReason (R): 2/4 simplifies to 1/2, and a half turn forms a straight angle.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 2/4 = 1/2 turn = straight angle.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): Tongs and clothes clips open by less than a 1/4 turn.\nReason (R): Their arms only open slightly, forming an acute angle.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Tongs and clothes clips open to an acute angle (< 1/4 turn).\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. State the turn equal to: (a) 2 half turns in the same direction; and (b) 2 quarter turns in the same direction.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Full turn; (b) Half turn', true],
                    ['(a) Half turn; (b) Full turn', false],
                    ['(a) Quarter turn; (b) Half turn', false],
                    ['(a) Full turn; (b) Quarter turn', false],
                ],
                'solution' => "Step 1: 2 × 1/2 = 1 (full); 2 × 1/4 = 1/2 (half).\nAnswer: (a) Full turn; (b) Half turn",
            ],
            [
                'name' => '[Board S3] Q22. Classify these turns as acute, right, or obtuse: (a) 1/6 turn; (b) 3/8 turn.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Acute angle; (b) Obtuse angle', true],
                    ['(a) Right angle; (b) Acute angle', false],
                    ['(a) Obtuse angle; (b) Right angle', false],
                    ['(a) Acute angle; (b) Right angle', false],
                ],
                'solution' => "Step 1: 1/6 < 1/4 (acute); 1/4 < 3/8 < 1/2 (obtuse).\nAnswer: (a) Acute angle; (b) Obtuse angle",
            ],
            [
                'name' => '[Board S3] Q23. If the minute hand starts at 12 and moves 20 minutes, what fraction of a full turn has it made?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4/12 (or 1/3) of a full turn', true],
                    ['1/4 of a full turn', false],
                    ['1/6 of a full turn', false],
                    ['1/2 of a full turn', false],
                ],
                'solution' => "Step 1: 20/60 = 1/3 = 4/12.\nAnswer: 4/12 (or 1/3) of a full turn",
            ],
            [
                'name' => '[Board S3] Q24. Which direction will a child face if starting East and turning 4 right angles anti-clockwise?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['East', true],
                    ['West', false],
                    ['North', false],
                    ['South', false],
                ],
                'solution' => "Step 1: 4 right angles = 1 full turn, returning to East.\nAnswer: East",
            ],
            [
                'name' => '[Board S3] Q25. Name the angle between the legs of the 1st (top) and 5th (bottom) gymnasts on page 36(d).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1st: Acute angle; 5th: Straight angle', true],
                    ['1st: Right angle; 5th: Obtuse angle', false],
                    ['1st: Obtuse angle; 5th: Straight angle', false],
                    ['1st: Acute angle; 5th: Right angle', false],
                ],
                'solution' => "Step 1: Top gymnast legs form an acute angle; bottom gymnast does a full split (straight angle).\nAnswer: 1st: Acute angle; 5th: Straight angle",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Classify these three turns from page 39 Q5: (a) 1/2 turn; (b) 1/4 turn; (c) 1/2 + 1/4 turn.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Straight angle; (b) Right angle; (c) 3/4 turn (more than a straight angle)', true],
                    ['(a) Right angle; (b) Acute angle; (c) Straight angle', false],
                    ['(a) Straight angle; (b) Obtuse angle; (c) Full turn', false],
                    ['(a) Full turn; (b) Right angle; (c) Obtuse angle', false],
                ],
                'solution' => "Step 1: 1/2 = straight; 1/4 = right; 3/4 = more than a straight angle.\nAnswer: (a) Straight angle; (b) Right angle; (c) 3/4 turn (more than a straight angle)",
            ],
            [
                'name' => '[Board S3] Q27. On an 8-part circle (page 36), what turn is made by: (a) 2/8 turn; (b) 4/8 turn; and (c) 6/8 turn?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1/4 turn (right angle); (b) 1/2 turn (straight angle); (c) 3/4 turn', true],
                    ['(a) 1/2 turn; (b) 1/4 turn; (c) Full turn', false],
                    ['(a) 1/8 turn; (b) 1/4 turn; (c) 1/2 turn', false],
                    ['(a) 1/4 turn; (b) 3/4 turn; (c) Full turn', false],
                ],
                'solution' => "Step 1: Simplify each fraction: 2/8=1/4, 4/8=1/2, 6/8=3/4.\nAnswer: (a) 1/4 turn (right angle); (b) 1/2 turn (straight angle); (c) 3/4 turn",
            ],
            [
                'name' => '[Board S3] Q28. Find the clock hand positions: starting at 12, where does the minute hand point after (a) 15 minutes; (b) 30 minutes; and (c) 45 minutes?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) At 3; (b) At 6; (c) At 9', true],
                    ['(a) At 6; (b) At 9; (c) At 12', false],
                    ['(a) At 3; (b) At 9; (c) At 6', false],
                    ['(a) At 1; (b) At 2; (c) At 3', false],
                ],
                'solution' => "Step 1: 15 min → 3; 30 min → 6; 45 min → 9.\nAnswer: (a) At 3; (b) At 6; (c) At 9",
            ],
            [
                'name' => '[Board S3] Q29. A child faces North, turns 2 right angles clockwise, then 1 right angle anti-clockwise. Which direction is the child facing now?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['East (North → South → East)', true],
                    ['West', false],
                    ['South', false],
                    ['North', false],
                ],
                'solution' => "Step 1: 2 right angles clockwise from North = South.\nStep 2: 1 right angle anti-clockwise from South = East.\nAnswer: East (North → South → East)",
            ],
            [
                'name' => '[Board S3] Q30. Explain the difference between clockwise and anti-clockwise movement with one example of each.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Clockwise moves in the direction of clock hands (e.g., tightening a lid); anti-clockwise moves in the opposite direction (e.g., opening a tap)', true],
                    ['Clockwise moves opposite to clock hands; anti-clockwise moves with clock hands', false],
                    ['Both mean moving in a straight line without turning', false],
                    ['Clockwise is only for 1/4 turns; anti-clockwise is only for 1/2 turns', false],
                ],
                'solution' => "Step 1: Clockwise = direction of clock hands; anti-clockwise = opposite direction.\nAnswer: Clockwise moves in the direction of clock hands (e.g., tightening a lid); anti-clockwise moves in the opposite direction (e.g., opening a tap)",
            ],
            [
                'name' => '[Board S3] Q31. Compare 1/8 turn, 1/6 turn, 1/4 turn, and 1/2 turn in ascending order of angle size.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1/8 turn < 1/6 turn < 1/4 turn < 1/2 turn', true],
                    ['1/2 turn < 1/4 turn < 1/6 turn < 1/8 turn', false],
                    ['1/6 turn < 1/8 turn < 1/4 turn < 1/2 turn', false],
                    ['1/8 turn < 1/4 turn < 1/6 turn < 1/2 turn', false],
                ],
                'solution' => "Step 1: Larger denominator with numerator 1 gives smaller turn: 1/8 < 1/6 < 1/4 < 1/2.\nAnswer: 1/8 turn < 1/6 turn < 1/4 turn < 1/2 turn",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Using the clock face (pages 39–40), find the number of minutes moved for: (a) 1/12 turn; (b) 1/6 turn; (c) 1/4 turn; (d) 4/12 turn; and (e) 1/2 turn.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 5 min; (b) 10 min; (c) 15 min; (d) 20 min; (e) 30 min', true],
                    ['(a) 5 min; (b) 12 min; (c) 15 min; (d) 24 min; (e) 30 min', false],
                    ['(a) 10 min; (b) 15 min; (c) 20 min; (d) 30 min; (e) 60 min', false],
                    ['(a) 1 min; (b) 6 min; (c) 4 min; (d) 12 min; (e) 2 min', false],
                ],
                'solution' => "Step 1: Multiply each fraction by 60 minutes.\nAnswer: (a) 5 min; (b) 10 min; (c) 15 min; (d) 20 min; (e) 30 min",
            ],
            [
                'name' => '[Board S3] Q33. In the Statue game (page 32) and circle-turning activities (pages 32–33), explain what a full turn, half turn, and quarter turn mean, and how 2 quarter turns and 4 quarter turns relate to them.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Full turn: complete rotation back to start; Half turn: facing opposite direction (1/2); Quarter turn: 1/4 rotation (right angle); 2 quarter turns = 1 half turn; 4 quarter turns = 1 full turn', true],
                    ['Full turn: 1/2 rotation; Half turn: 1/4 rotation; 2 quarter turns = 1 full turn', false],
                    ['Quarter turn = 1 full rotation; 4 quarter turns = 4 full rotations', false],
                    ['Half turn and full turn are identical', false],
                ],
                'solution' => "Step 1: 1/4 + 1/4 = 1/2; 4 × 1/4 = 1 full turn.\nAnswer: Full turn: complete rotation back to start; Half turn: facing opposite direction (1/2); Quarter turn: 1/4 rotation (right angle); 2 quarter turns = 1 half turn; 4 quarter turns = 1 full turn",
            ],
            [
                'name' => '[Board S3] Q34. Look at the angles in the three shapes on page 38 Q3: (a) triangle/crossing lines; (b) rhombus DED’E’; and (c) quadrilateral G’F’GF. Describe the types of angles present in (b) and (c).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Shape (b) has 2 acute angles (D, D’) and 2 obtuse angles (E, E’); Shape (c) has 2 right angles (G’, F’), 1 obtuse angle (G), and 1 acute angle (F)', true],
                    ['Shape (b) has 4 right angles; Shape (c) has 4 acute angles', false],
                    ['Shape (b) has 4 obtuse angles; Shape (c) has 4 right angles', false],
                    ['Both shapes have only acute angles', false],
                ],
                'solution' => "Step 1: Rhombus DED’E’ has 2 acute + 2 obtuse angles; quadrilateral G’F’GF has 2 right + 1 obtuse + 1 acute angle.\nAnswer: Shape (b) has 2 acute angles (D, D’) and 2 obtuse angles (E, E’); Shape (c) has 2 right angles (G’, F’), 1 obtuse angle (G), and 1 acute angle (F)",
            ],
            [
                'name' => '[Board S3] Q35. Explain how to construct BOTH angle measuring tools from tracing paper circles (8-part tool on page 36 and 6-part/12-part tool on page 37), and how they are used to measure angles.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['8-part: fold circle in half 3 times for 1/8 sectors; 6-part/12-part: fold in half then into 3 equal parts for 1/6, fold 1/6 in half for 1/12; place centre on vertex and align starting arm to measure turns', true],
                    ['Cut circle into random strips and glue them flat without folding', false],
                    ['Fold square paper 5 times and measure only straight angles', false],
                    ['Use only a ruler without folding circles', false],
                ],
                'solution' => "Step 1: Folding creates exact 1/8, 1/6, and 1/12 wedges that can be combined to measure any angle as a fraction of a turn.\nAnswer: 8-part: fold circle in half 3 times for 1/8 sectors; 6-part/12-part: fold in half then into 3 equal parts for 1/6, fold 1/6 in half for 1/12; place centre on vertex and align starting arm to measure turns",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Pragya’s Straws (Page 33):\nPragya joins a green straw and a yellow straw with paper clips. She holds the green straw steady and turns the yellow straw.\n(i) What angle is formed when she turns the yellow straw by 1/4 of a full turn?\n(ii) What angle is formed when she turns it more than 1/4 turn but less than 1/2 turn?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Right angle; (ii) Obtuse angle', true],
                    ['(i) Acute angle; (ii) Straight angle', false],
                    ['(i) Right angle; (ii) Acute angle', false],
                    ['(i) Straight angle; (ii) Obtuse angle', false],
                ],
                'solution' => "Step 1: 1/4 turn = right angle; between 1/4 and 1/2 turn = obtuse angle.\nAnswer: (i) Right angle; (ii) Obtuse angle",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Giant Wheel Ride (Page 33):\nA giant wheel starts with cabin E at the top.\n(i) How many quarter turns bring cabin E back to the top?\n(ii) How many half turns bring cabin E back to the top?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 4 quarter turns; (ii) 2 half turns', true],
                    ['(i) 2 quarter turns; (ii) 4 half turns', false],
                    ['(i) 1 quarter turn; (ii) 1 half turn', false],
                    ['(i) 3 quarter turns; (ii) 2 half turns', false],
                ],
                'solution' => "Step 1: 4 quarter turns = 1 full turn; 2 half turns = 1 full turn.\nAnswer: (i) 4 quarter turns; (ii) 2 half turns",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Clock & Direction (Pages 39–41):\nA watchmaker checks a clock and a compass.\n(i) In which direction do the hands of the clock move?\n(ii) If the minute hand moves from 12 to 6, what turn has it made?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Clockwise; (ii) 1/2 turn (straight angle)', true],
                    ['(i) Anti-clockwise; (ii) 1/4 turn', false],
                    ['(i) Clockwise; (ii) 3/4 turn', false],
                    ['(i) Anti-clockwise; (ii) Full turn', false],
                ],
                'solution' => "Step 1: Clock hands move clockwise.\nStep 2: 12 to 6 is 30 minutes = 1/2 turn.\nAnswer: (i) Clockwise; (ii) 1/2 turn (straight angle)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Angles as Turns, Board Set-3',
            $questions
        );
    }

    private function seedExam(
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        User $admin,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($syllabus, $standard, $subject, $chapter, $admin, $examName, $questionsData): void {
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
