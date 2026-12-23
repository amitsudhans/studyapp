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

class Class5MathsChapter3AnglesAsTurnsBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. In the "Statue" game, if a child turns halfway around to face the opposite direction, what turn has the child made?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Quarter turn', false],
                    ['Half turn', true],
                    ['Full turn', false],
                    ['1/8 turn', false],
                ],
                'solution' => "Step 1: Facing the opposite direction is a half (1/2) turn.\nAnswer: Half turn",
            ],
            [
                'name' => '[Board S4] Q2. A giant wheel cabin starts at E. After 4 quarter turns in the same direction, where is the cabin?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['At the bottom', false],
                    ['Halfway up on the left', false],
                    ['Back at the starting position E', true],
                    ['Halfway down on the right', false],
                ],
                'solution' => "Step 1: 4 quarter turns = 1 full turn, returning to E.\nAnswer: Back at the starting position E",
            ],
            [
                'name' => '[Board S4] Q3. Which of these is a RIGHT angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/8 turn', false],
                    ['1/4 turn', true],
                    ['1/2 turn', false],
                    ['3/4 turn', false],
                ],
                'solution' => "Step 1: A 1/4 turn forms a right angle.\nAnswer: 1/4 turn",
            ],
            [
                'name' => '[Board S4] Q4. Which of these is an OBTUSE angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/6 turn', false],
                    ['1/4 turn', false],
                    ['3/8 turn', true],
                    ['1/2 turn', false],
                ],
                'solution' => "Step 1: Between 1/4 and 1/2 turn is an obtuse angle.\nAnswer: 3/8 turn",
            ],
            [
                'name' => '[Board S4] Q5. How many 1/8 turns make a straight angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', false],
                    ['4', true],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 4/8 = 1/2 turn = straight angle.\nAnswer: 4",
            ],
            [
                'name' => '[Board S4] Q6. A circle is folded into 6 equal parts. How many 1/6 parts make a full circle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', false],
                    ['6', true],
                    ['8', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 6/6 = 1 full circle.\nAnswer: 6",
            ],
            [
                'name' => '[Board S4] Q7. Which turn is equal to 3/12 of a full turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2 turn', false],
                    ['1/4 turn (right angle)', true],
                    ['1/6 turn', false],
                    ['1/8 turn', false],
                ],
                'solution' => "Step 1: 3/12 = 1/4 turn.\nAnswer: 1/4 turn (right angle)",
            ],
            [
                'name' => '[Board S4] Q8. When the minute hand of a clock moves from 12 to 3 (15 minutes), what angle has it turned through?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Acute angle', false],
                    ['Right angle', true],
                    ['Obtuse angle', false],
                    ['Straight angle', false],
                ],
                'solution' => "Step 1: 15 minutes = 1/4 turn = right angle.\nAnswer: Right angle",
            ],
            [
                'name' => '[Board S4] Q9. When the minute hand moves from 12 to 6 (30 minutes), what angle has it turned through?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Right angle', false],
                    ['Obtuse angle', false],
                    ['Straight angle', true],
                    ['Full turn', false],
                ],
                'solution' => "Step 1: 30 minutes = 1/2 turn = straight angle.\nAnswer: Straight angle",
            ],
            [
                'name' => '[Board S4] Q10. How many minutes does the minute hand move when it turns by 1/12 of a full turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 minutes', true],
                    ['10 minutes', false],
                    ['12 minutes', false],
                    ['15 minutes', false],
                ],
                'solution' => "Step 1: 60 ÷ 12 = 5 minutes.\nAnswer: 5 minutes",
            ],
            [
                'name' => '[Board S4] Q11. On page 40, the snail starts facing right and after one quarter turn faces down. Which direction did it turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Clockwise', true],
                    ['Anti-clockwise', false],
                    ['Full turn', false],
                    ['Half turn', false],
                ],
                'solution' => "Step 1: Right (3 o’clock) to down (6 o’clock) is clockwise.\nAnswer: Clockwise",
            ],
            [
                'name' => '[Board S4] Q12. Loosening a nut with a spanner normally turns it:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Clockwise', false],
                    ['Anti-clockwise', true],
                    ['Straight ahead', false],
                    ['Only 1/2 turn', false],
                ],
                'solution' => "Step 1: Loosening a nut is an anti-clockwise turn.\nAnswer: Anti-clockwise",
            ],
            [
                'name' => '[Board S4] Q13. A child faces South and turns 2 right angles anti-clockwise. Which direction does the child face?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['North', true],
                    ['South', false],
                    ['East', false],
                    ['West', false],
                ],
                'solution' => "Step 1: 2 right angles = half turn. Opposite of South is North.\nAnswer: North",
            ],
            [
                'name' => '[Board S4] Q14. A child faces East and turns 1 right angle clockwise. Which direction does the child face?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['North', false],
                    ['South', true],
                    ['West', false],
                    ['East', false],
                ],
                'solution' => "Step 1: 1/4 turn clockwise from East faces South.\nAnswer: South",
            ],
            [
                'name' => '[Board S4] Q15. Which of the following everyday objects can open MORE than a 1/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Clothes clip', false],
                    ['Tongs', false],
                    ['Door with hinge', true],
                    ['Stapler', false],
                ],
                'solution' => "Step 1: A door with hinge opens more than 1/4 turn.\nAnswer: Door with hinge",
            ],
            [
                'name' => '[Board S4] Q16. In the quadrilateral G’F’GF on page 38(c), how many right angles are there?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['2', true],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: G’ and F’ are marked as right angles (2 right angles).\nAnswer: 2",
            ],
            [
                'name' => '[Board S4] Q17. What turn is 1/2 + 1/4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4 turn', false],
                    ['3/4 turn', true],
                    ['1/2 turn', false],
                    ['1 full turn', false],
                ],
                'solution' => "Step 1: 1/2 + 1/4 = 3/4 turn.\nAnswer: 3/4 turn",
            ],
            [
                'name' => '[Board S4] Q18. When making a paper fan (page 34), each fold is spaced by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 cm', false],
                    ['2 cm', true],
                    ['5 cm', false],
                    ['10 cm', false],
                ],
                'solution' => "Step 1: Page 34 instructs: 'fold every 2 cm as shown in the picture'.\nAnswer: 2 cm",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): Two half turns in the same direction bring a giant wheel cabin back to its starting point.\nReason (R): 1/2 + 1/2 = 1 full turn.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Two half turns equal one full turn.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): A 1/12 turn of the minute hand equals 5 minutes.\nReason (R): A full turn of the minute hand is 60 minutes, and 60 ÷ 12 = 5.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 1/12 of 60 minutes = 5 minutes.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Define an acute angle and an obtuse angle in terms of turns.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Acute: less than 1/4 turn; Obtuse: between 1/4 turn and 1/2 turn', true],
                    ['Acute: 1/4 turn; Obtuse: 1/2 turn', false],
                    ['Acute: more than 1/2 turn; Obtuse: less than 1/4 turn', false],
                    ['Acute: full turn; Obtuse: 3/4 turn', false],
                ],
                'solution' => "Step 1: Acute < 1/4 turn; Obtuse is between 1/4 and 1/2 turn.\nAnswer: Acute: less than 1/4 turn; Obtuse: between 1/4 turn and 1/2 turn",
            ],
            [
                'name' => '[Board S4] Q22. How many minutes does the minute hand move in: (a) 1/6 of a full turn; and (b) 1 full circle?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 10 minutes; (b) 60 minutes', true],
                    ['(a) 5 minutes; (b) 30 minutes', false],
                    ['(a) 15 minutes; (b) 60 minutes', false],
                    ['(a) 10 minutes; (b) 45 minutes', false],
                ],
                'solution' => "Step 1: 1/6 of 60 = 10 min; full circle = 60 min.\nAnswer: (a) 10 minutes; (b) 60 minutes",
            ],
            [
                'name' => '[Board S4] Q23. Starting from West, which direction do you face after 1 right angle clockwise?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['North', true],
                    ['South', false],
                    ['East', false],
                    ['West', false],
                ],
                'solution' => "Step 1: 1/4 turn clockwise from West faces North.\nAnswer: North",
            ],
            [
                'name' => '[Board S4] Q24. On an 8-part circle, what fraction of a turn is equal to 1/4 + 1/8?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3/8 turn', true],
                    ['2/8 turn', false],
                    ['5/8 turn', false],
                    ['1/2 turn', false],
                ],
                'solution' => "Step 1: 1/4 = 2/8, so 2/8 + 1/8 = 3/8 turn.\nAnswer: 3/8 turn",
            ],
            [
                'name' => '[Board S4] Q25. Give two examples of real-life actions that involve anti-clockwise turns.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Opening a tap and unscrewing a bottle lid (or loosening a nut)', true],
                    ['Movement of clock hands and tightening a lid', false],
                    ['Walking straight forward and jumping', false],
                    ['Closing a hinged door only', false],
                ],
                'solution' => "Step 1: Opening a tap, unscrewing a lid, and loosening a nut are anti-clockwise.\nAnswer: Opening a tap and unscrewing a bottle lid (or loosening a nut)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Classify each turn: (a) 1/8 turn; (b) 3/12 turn; (c) 2/4 turn.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Acute angle; (b) Right angle; (c) Straight angle', true],
                    ['(a) Right angle; (b) Acute angle; (c) Obtuse angle', false],
                    ['(a) Acute angle; (b) Obtuse angle; (c) Straight angle', false],
                    ['(a) Obtuse angle; (b) Right angle; (c) Full turn', false],
                ],
                'solution' => "Step 1: 1/8 < 1/4 (acute); 3/12 = 1/4 (right); 2/4 = 1/2 (straight).\nAnswer: (a) Acute angle; (b) Right angle; (c) Straight angle",
            ],
            [
                'name' => '[Board S4] Q27. Find the fraction of a full turn made by the minute hand in: (a) 15 minutes; (b) 20 minutes; and (c) 45 minutes.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1/4 turn; (b) 4/12 (or 1/3) turn; (c) 3/4 turn', true],
                    ['(a) 1/2 turn; (b) 1/4 turn; (c) 3/4 turn', false],
                    ['(a) 1/4 turn; (b) 1/6 turn; (c) 1/2 turn', false],
                    ['(a) 1/12 turn; (b) 1/3 turn; (c) 3/4 turn', false],
                ],
                'solution' => "Step 1: 15/60 = 1/4; 20/60 = 1/3 = 4/12; 45/60 = 3/4.\nAnswer: (a) 1/4 turn; (b) 4/12 (or 1/3) turn; (c) 3/4 turn",
            ],
            [
                'name' => '[Board S4] Q28. Explain how to get a 1/12 turn tool from a circular piece of tracing paper.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Fold the circle in half, then into 3 equal parts to get 1/6 sectors; cut out a 1/6 sector and fold it in half to get 1/12', true],
                    ['Fold the circle in half twice to get 1/12', false],
                    ['Fold the circle in half 3 times to get 1/12', false],
                    ['Fold into 10 equal parts', false],
                ],
                'solution' => "Step 1: 1/2 of 1/6 = 1/12.\nAnswer: Fold the circle in half, then into 3 equal parts to get 1/6 sectors; cut out a 1/6 sector and fold it in half to get 1/12",
            ],
            [
                'name' => '[Board S4] Q29. A child faces West, turns 1 right angle clockwise, then 2 right angles anti-clockwise. Which direction does the child face?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['South (West → North → South)', true],
                    ['North', false],
                    ['East', false],
                    ['West', false],
                ],
                'solution' => "Step 1: West + 1 right angle clockwise = North.\nStep 2: North + 2 right angles anti-clockwise = South.\nAnswer: South (West → North → South)",
            ],
            [
                'name' => '[Board S4] Q30. Identify the angles in the 2nd, 3rd, and 5th gymnast poses on page 36(d).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2nd: Right angle; 3rd: Obtuse angle; 5th: Straight angle', true],
                    ['2nd: Acute angle; 3rd: Right angle; 5th: Obtuse angle', false],
                    ['2nd: Right angle; 3rd: Acute angle; 5th: Full turn', false],
                    ['2nd: Obtuse angle; 3rd: Straight angle; 5th: Right angle', false],
                ],
                'solution' => "Step 1: 2nd = right (1/4 turn), 3rd = obtuse (between 1/4 and 1/2), 5th = straight (1/2 turn).\nAnswer: 2nd: Right angle; 3rd: Obtuse angle; 5th: Straight angle",
            ],
            [
                'name' => '[Board S4] Q31. Padma is facing the Toy Dukan. Name the places she faces if she makes: (a) 1 quarter turn clockwise; (b) 1 quarter turn anti-clockwise; and (c) 1 half turn clockwise.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Parking; (b) Bookstore; (c) Ice Cream cart', true],
                    ['(a) Bookstore; (b) Parking; (c) Ice Cream cart', false],
                    ['(a) Ice Cream cart; (b) Parking; (c) Bookstore', false],
                    ['(a) Parking; (b) Ice Cream cart; (c) Bookstore', false],
                ],
                'solution' => "Step 1: To Padma’s right (clockwise) is Parking; to her left (anti-clockwise) is Bookstore; behind her (half turn) is Ice Cream cart.\nAnswer: (a) Parking; (b) Bookstore; (c) Ice Cream cart",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. Using an 8-part circular angle tool, explain what angles or turns correspond to: 1/8, 2/8, 3/8, 4/8, 6/8, and 8/8.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1/8: acute (half right angle); 2/8: 1/4 turn (right); 3/8: obtuse; 4/8: 1/2 turn (straight); 6/8: 3/4 turn (> straight); 8/8: full turn', true],
                    ['1/8: right; 2/8: straight; 4/8: full turn; 8/8: acute', false],
                    ['All 6 fractions represent acute angles', false],
                    ['2/8: obtuse; 3/8: right; 4/8: acute; 6/8: full turn', false],
                ],
                'solution' => "Step 1: Compare each eighth-fraction to 2/8 (1/4), 4/8 (1/2), 6/8 (3/4), and 8/8 (1).\nAnswer: 1/8: acute (half right angle); 2/8: 1/4 turn (right); 3/8: obtuse; 4/8: 1/2 turn (straight); 6/8: 3/4 turn (> straight); 8/8: full turn",
            ],
            [
                'name' => '[Board S4] Q33. Answer all five clock questions (pages 39–40): (a) 15 min = ___ turn; (b) 30 min = ___ turn; (c) 45 min = ___ turn; (d) 1/12 turn = ___ min; (e) 4/12 turn = ___ min.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1/4; (b) 1/2; (c) 3/4; (d) 5 min; (e) 20 min', true],
                    ['(a) 1/4; (b) 1/2; (c) 3/4; (d) 10 min; (e) 25 min', false],
                    ['(a) 1/2; (b) 1/4; (c) 3/4; (d) 5 min; (e) 15 min', false],
                    ['(a) 1/4; (b) 1/2; (c) 1; (d) 5 min; (e) 20 min', false],
                ],
                'solution' => "Step 1: 15/60=1/4, 30/60=1/2, 45/60=3/4, 60/12=5, 4×5=20.\nAnswer: (a) 1/4; (b) 1/2; (c) 3/4; (d) 5 min; (e) 20 min",
            ],
            [
                'name' => '[Board S4] Q34. Explain how Ashutosh’s full turn, Sahana’s half turn, and Reema’s giant wheel turns (2 half turns, 2 quarter turns, 4 quarter turns) connect turns to fractions of a circle.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1 full turn = 1 complete circle; 1 half turn = 1/2 circle; 2 half turns = 1 full turn; 2 quarter turns = 1/2 turn; 4 quarter turns = 1 full turn', true],
                    ['1 half turn = 1 complete circle; 4 quarter turns = 1/2 circle', false],
                    ['2 quarter turns = 1 full turn; 2 half turns = 1/4 turn', false],
                    ['Turns cannot be expressed as fractions of a circle', false],
                ],
                'solution' => "Step 1: Fractions add up: 1/4 + 1/4 = 1/2; 1/2 + 1/2 = 1; 4 × 1/4 = 1.\nAnswer: 1 full turn = 1 complete circle; 1 half turn = 1/2 circle; 2 half turns = 1 full turn; 2 quarter turns = 1/2 turn; 4 quarter turns = 1 full turn",
            ],
            [
                'name' => '[Board S4] Q35. Compare the 5 everyday objects on page 33 (clothes clip, door with hinge, tongs, scissors, file cover): which make < 1/4 turn, which make > 1/4 turn, and which can make a half turn?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['< 1/4 turn: clothes clip, tongs, scissors; > 1/4 turn & half turn: door with hinge, file cover', true],
                    ['< 1/4 turn: door with hinge, file cover; > 1/4 turn: clothes clip, tongs, scissors', false],
                    ['All 5 objects make a full turn', false],
                    ['Only tongs make a half turn', false],
                ],
                'solution' => "Step 1: Hinged doors and file covers open beyond 1/4 turn and can reach a half turn (1/2 turn).\nAnswer: < 1/4 turn: clothes clip, tongs, scissors; > 1/4 turn & half turn: door with hinge, file cover",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Paper Fan Angles (Pages 34–35):\nA student makes a paper fan by folding paper every 2 cm and pasting ice cream sticks on both ends.\n(i) What angle is shown when one stick is turned 1/4 of a full turn from the other?\n(ii) What angle is shown when the fan is opened completely flat (1/2 turn)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Right angle; (ii) Straight angle', true],
                    ['(i) Acute angle; (ii) Obtuse angle', false],
                    ['(i) Obtuse angle; (ii) Right angle', false],
                    ['(i) Right angle; (ii) Full turn', false],
                ],
                'solution' => "Step 1: 1/4 turn = right angle; 1/2 turn = straight angle.\nAnswer: (i) Right angle; (ii) Straight angle",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Compass Turns Game (Page 41):\nStarting facing North, a student follows instructions.\n(i) Where does the student face after 2 right angles clockwise?\n(ii) Where does the student face after 5 right angles clockwise?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) South; (ii) East', true],
                    ['(i) East; (ii) South', false],
                    ['(i) South; (ii) West', false],
                    ['(i) North; (ii) West', false],
                ],
                'solution' => "Step 1: North + 2 right angles = South; North + 5 right angles = East.\nAnswer: (i) South; (ii) East",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Shape Angles (Page 38 Q3):\nA student inspects a rhombus DED’E’ and a quadrilateral G’F’GF.\n(i) How many acute and obtuse angles are in the rhombus DED’E’?\n(ii) How many right angles are in the quadrilateral G’F’GF?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 2 acute and 2 obtuse angles; (ii) 2 right angles', true],
                    ['(i) 4 right angles; (ii) 4 right angles', false],
                    ['(i) 1 acute and 3 obtuse angles; (ii) 1 right angle', false],
                    ['(i) 2 acute and 2 right angles; (ii) 3 right angles', false],
                ],
                'solution' => "Step 1: Rhombus DED’E’ has 2 acute (D, D’) and 2 obtuse (E, E’). Quadrilateral G’F’GF has 2 right angles (G’, F’).\nAnswer: (i) 2 acute and 2 obtuse angles; (ii) 2 right angles",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Angles as Turns, Board Set-4',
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
