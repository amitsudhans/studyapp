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

class Class5MathsChapter3AnglesAsTurnsBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. If Sahana keeps one foot fixed and makes a half-moon shape on the ground, she has made a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Full turn', false],
                    ['Half turn', true],
                    ['Quarter turn', false],
                    ['1/8 turn', false],
                ],
                'solution' => "Step 1: Half-moon shape = half turn.\nAnswer: Half turn",
            ],
            [
                'name' => '[Board S5] Q2. Two quarter turns in the same direction make:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A quarter turn', false],
                    ['A half turn', true],
                    ['A full turn', false],
                    ['A 3/4 turn', false],
                ],
                'solution' => "Step 1: 1/4 + 1/4 = 1/2 turn.\nAnswer: A half turn",
            ],
            [
                'name' => '[Board S5] Q3. Which turn forms a straight angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4 turn', false],
                    ['1/2 turn', true],
                    ['1/8 turn', false],
                    ['3/8 turn', false],
                ],
                'solution' => "Step 1: A 1/2 turn forms a straight angle.\nAnswer: 1/2 turn",
            ],
            [
                'name' => '[Board S5] Q4. Which turn forms an acute angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/8 turn', true],
                    ['1/4 turn', false],
                    ['3/8 turn', false],
                    ['1/2 turn', false],
                ],
                'solution' => "Step 1: 1/8 < 1/4, so 1/8 turn is acute.\nAnswer: 1/8 turn",
            ],
            [
                'name' => '[Board S5] Q5. Which turn is MORE than a straight angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4 turn', false],
                    ['1/2 turn', false],
                    ['3/4 turn', true],
                    ['3/8 turn', false],
                ],
                'solution' => "Step 1: 3/4 > 1/2 (straight angle).\nAnswer: 3/4 turn",
            ],
            [
                'name' => '[Board S5] Q6. On an 8-part circle tool, how many 1/8 turns make a 3/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', false],
                    ['4', false],
                    ['6', true],
                    ['8', false],
                ],
                'solution' => "Step 1: 6/8 = 3/4.\nAnswer: 6",
            ],
            [
                'name' => '[Board S5] Q7. If a 1/6 circle piece is folded in half, the resulting angle piece represents:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3 turn', false],
                    ['1/8 turn', false],
                    ['1/12 turn', true],
                    ['1/2 turn', false],
                ],
                'solution' => "Step 1: Half of 1/6 = 1/12.\nAnswer: 1/12 turn",
            ],
            [
                'name' => '[Board S5] Q8. How many minutes does the minute hand move in a 1/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 minutes', false],
                    ['10 minutes', false],
                    ['15 minutes', true],
                    ['30 minutes', false],
                ],
                'solution' => "Step 1: 1/4 of 60 = 15 minutes.\nAnswer: 15 minutes",
            ],
            [
                'name' => '[Board S5] Q9. How many minutes does the minute hand move in a 3/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15 minutes', false],
                    ['30 minutes', false],
                    ['45 minutes', true],
                    ['60 minutes', false],
                ],
                'solution' => "Step 1: 3/4 of 60 = 45 minutes.\nAnswer: 45 minutes",
            ],
            [
                'name' => '[Board S5] Q10. When the minute hand moves by 10 minutes, what turn has it made?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/12 turn', false],
                    ['1/6 turn', true],
                    ['1/4 turn', false],
                    ['1/2 turn', false],
                ],
                'solution' => "Step 1: 10/60 = 1/6 turn.\nAnswer: 1/6 turn",
            ],
            [
                'name' => '[Board S5] Q11. On page 40, the bee starts facing left and after one quarter turn faces up. Which direction did it turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Clockwise', true],
                    ['Anti-clockwise', false],
                    ['No turn', false],
                    ['Full turn', false],
                ],
                'solution' => "Step 1: Left (9 o’clock) to up (12 o’clock) is clockwise.\nAnswer: Clockwise",
            ],
            [
                'name' => '[Board S5] Q12. On page 40, the ant starts facing up and after one quarter turn faces right. Which direction did it turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Clockwise', true],
                    ['Anti-clockwise', false],
                    ['Half turn', false],
                    ['Full turn', false],
                ],
                'solution' => "Step 1: Up (12 o’clock) to right (3 o’clock) is clockwise.\nAnswer: Clockwise",
            ],
            [
                'name' => '[Board S5] Q13. A child faces North and turns 5 right angles clockwise. Which direction does the child face?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['North', false],
                    ['South', false],
                    ['East', true],
                    ['West', false],
                ],
                'solution' => "Step 1: 4 right angles = full turn (North), +1 right angle clockwise = East.\nAnswer: East",
            ],
            [
                'name' => '[Board S5] Q14. Padma is facing the Toy Dukan. What is directly behind her (a half turn away)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Bookstore', false],
                    ['Parking', false],
                    ['Ice Cream cart', true],
                    ['School', false],
                ],
                'solution' => "Step 1: Directly behind Padma is the Ice Cream cart.\nAnswer: Ice Cream cart",
            ],
            [
                'name' => '[Board S5] Q15. Which everyday object opens by LESS than a 1/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Door with hinge', false],
                    ['File cover', false],
                    ['Tongs', true],
                    ['Giant wheel', false],
                ],
                'solution' => "Step 1: Tongs open less than 1/4 turn.\nAnswer: Tongs",
            ],
            [
                'name' => '[Board S5] Q16. A 4/6 turn of a circle is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Less than a right angle', false],
                    ['Equal to a right angle', false],
                    ['Equal to a straight angle', false],
                    ['Greater than a straight angle (since 4/6 > 1/2)', true],
                ],
                'solution' => "Step 1: 4/6 > 3/6 = 1/2 (straight angle).\nAnswer: Greater than a straight angle (since 4/6 > 1/2)",
            ],
            [
                'name' => '[Board S5] Q17. What is 1/8 + 1/6 of a full turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/14 turn', false],
                    ['7/24 turn', true],
                    ['1/2 turn', false],
                    ['3/8 turn', false],
                ],
                'solution' => "Step 1: 1/8 + 1/6 = 3/24 + 4/24 = 7/24 turn.\nAnswer: 7/24 turn",
            ],
            [
                'name' => '[Board S5] Q18. On page 36(d), which gymnast shows a straight angle between their legs?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1st (top) gymnast', false],
                    ['2nd gymnast', false],
                    ['3rd gymnast', false],
                    ['5th (bottom) gymnast', true],
                ],
                'solution' => "Step 1: The bottom gymnast’s legs form a straight line (straight angle).\nAnswer: 5th (bottom) gymnast",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): Opening a tap and unscrewing a lid are anti-clockwise movements.\nReason (R): They turn in the direction opposite to the movement of the hands of a clock.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Opposite to clock hands is defined as anti-clockwise.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): Two acute turns together always make an obtuse angle.\nReason (R): Any two angles smaller than 1/4 turn add up to more than 1/4 turn.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['Both A and R are false (e.g., 1/12 + 1/12 = 1/6 < 1/4, which is still acute)', true],
                ],
                'solution' => "Step 1: Two small acute turns like 1/12 + 1/12 = 1/6 remain acute (< 1/4).\nAnswer: Both A and R are false (e.g., 1/12 + 1/12 = 1/6 < 1/4, which is still acute)",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. State the turn equal to: (a) 4 quarter turns in the same direction; and (b) 2 quarter turns in the same direction.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Full turn; (b) Half turn', true],
                    ['(a) Half turn; (b) Quarter turn', false],
                    ['(a) 3/4 turn; (b) Full turn', false],
                    ['(a) Full turn; (b) Quarter turn', false],
                ],
                'solution' => "Step 1: 4 × 1/4 = 1 full turn; 2 × 1/4 = 1/2 turn.\nAnswer: (a) Full turn; (b) Half turn",
            ],
            [
                'name' => '[Board S5] Q22. How many 1/12 turns make: (a) 1/6 turn; and (b) 1/4 turn?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2 turns; (b) 3 turns', true],
                    ['(a) 3 turns; (b) 4 turns', false],
                    ['(a) 1 turn; (b) 2 turns', false],
                    ['(a) 2 turns; (b) 6 turns', false],
                ],
                'solution' => "Step 1: 2/12 = 1/6; 3/12 = 1/4.\nAnswer: (a) 2 turns; (b) 3 turns",
            ],
            [
                'name' => '[Board S5] Q23. How many minutes does the minute hand move in: (a) 1/12 of a full turn; and (b) 4/12 of a full turn?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 5 minutes; (b) 20 minutes', true],
                    ['(a) 10 minutes; (b) 30 minutes', false],
                    ['(a) 5 minutes; (b) 15 minutes', false],
                    ['(a) 12 minutes; (b) 24 minutes', false],
                ],
                'solution' => "Step 1: 1/12 of 60 = 5 min; 4/12 of 60 = 20 min.\nAnswer: (a) 5 minutes; (b) 20 minutes",
            ],
            [
                'name' => '[Board S5] Q24. Which direction will a child face starting South and turning 1 right angle clockwise?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['West', true],
                    ['East', false],
                    ['North', false],
                    ['South', false],
                ],
                'solution' => "Step 1: 1/4 turn clockwise from South faces West.\nAnswer: West",
            ],
            [
                'name' => '[Board S5] Q25. Name one object from page 33 that makes less than a 1/4 turn and one that makes more than a 1/4 turn.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Less than 1/4 turn: clothes clip (or tongs/scissors); More than 1/4 turn: door with hinge (or file cover)', true],
                    ['Less than 1/4 turn: door with hinge; More than 1/4 turn: clothes clip', false],
                    ['Both: clothes clip and tongs', false],
                    ['Both: door with hinge and file cover', false],
                ],
                'solution' => "Step 1: Clothes clip/tongs/scissors < 1/4 turn; door/file cover > 1/4 turn.\nAnswer: Less than 1/4 turn: clothes clip (or tongs/scissors); More than 1/4 turn: door with hinge (or file cover)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Classify these three angles by their turns: (a) 1/4 turn; (b) 3/8 turn; (c) 1/2 turn.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Right angle; (b) Obtuse angle; (c) Straight angle', true],
                    ['(a) Acute angle; (b) Right angle; (c) Obtuse angle', false],
                    ['(a) Right angle; (b) Acute angle; (c) Straight angle', false],
                    ['(a) Straight angle; (b) Obtuse angle; (c) Right angle', false],
                ],
                'solution' => "Step 1: 1/4 = right; 1/4 < 3/8 < 1/2 = obtuse; 1/2 = straight.\nAnswer: (a) Right angle; (b) Obtuse angle; (c) Straight angle",
            ],
            [
                'name' => '[Board S5] Q27. Find the turn of the minute hand for: (a) 10 minutes; (b) 30 minutes; and (c) 60 minutes.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1/6 turn; (b) 1/2 turn; (c) 1 full turn', true],
                    ['(a) 1/12 turn; (b) 1/4 turn; (c) 1/2 turn', false],
                    ['(a) 1/6 turn; (b) 1/4 turn; (c) 1 full turn', false],
                    ['(a) 1/4 turn; (b) 1/2 turn; (c) 3/4 turn', false],
                ],
                'solution' => "Step 1: 10/60 = 1/6; 30/60 = 1/2; 60/60 = 1.\nAnswer: (a) 1/6 turn; (b) 1/2 turn; (c) 1 full turn",
            ],
            [
                'name' => '[Board S5] Q28. A child faces North, turns 1 right angle clockwise, then 3 right angles clockwise. Which direction does the child face?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['North (1 + 3 = 4 right angles clockwise = 1 full turn)', true],
                    ['South', false],
                    ['East', false],
                    ['West', false],
                ],
                'solution' => "Step 1: 1 + 3 = 4 right angles = 1 full turn back to North.\nAnswer: North (1 + 3 = 4 right angles clockwise = 1 full turn)",
            ],
            [
                'name' => '[Board S5] Q29. Explain how Pragya’s straw model (page 33) demonstrates acute, right, obtuse, and straight angles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Keep green straw steady and turn yellow straw: < 1/4 turn = acute, 1/4 turn = right, between 1/4 and 1/2 turn = obtuse, 1/2 turn = straight', true],
                    ['Turn both straws together in the same direction without separating', false],
                    ['Break the straws into 12 pieces', false],
                    ['Only right angles can be shown with straws', false],
                ],
                'solution' => "Step 1: Keeping one arm fixed and rotating the other shows how angles arise from turns.\nAnswer: Keep green straw steady and turn yellow straw: < 1/4 turn = acute, 1/4 turn = right, between 1/4 and 1/2 turn = obtuse, 1/2 turn = straight",
            ],
            [
                'name' => '[Board S5] Q30. Identify the angles in quadrilateral G’F’GF (page 38c) and rhombus DED’E’ (page 38b): how many acute angles are in each?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['G’F’GF has 1 acute angle (F); DED’E’ has 2 acute angles (D, D’)', true],
                    ['G’F’GF has 2 acute angles; DED’E’ has 4 acute angles', false],
                    ['Both have 0 acute angles', false],
                    ['G’F’GF has 3 acute angles; DED’E’ has 1 acute angle', false],
                ],
                'solution' => "Step 1: G’F’GF has 2 right, 1 obtuse, 1 acute; DED’E’ has 2 acute, 2 obtuse.\nAnswer: G’F’GF has 1 acute angle (F); DED’E’ has 2 acute angles (D, D’)",
            ],
            [
                'name' => '[Board S5] Q31. What is the difference between a 1/6 turn and a 1/12 turn, and how can you make a 1/12 tool from a 1/6 tool?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1/6 turn is twice a 1/12 turn (2/12 − 1/12 = 1/12); fold a 1/6 sector in half to get 1/12', true],
                    ['1/12 turn is twice a 1/6 turn; fold 1/12 in half', false],
                    ['They are equal turns', false],
                    ['1/6 turn is 6 times a 1/12 turn', false],
                ],
                'solution' => "Step 1: 1/6 = 2/12, so half of 1/6 is 1/12.\nAnswer: 1/6 turn is twice a 1/12 turn (2/12 − 1/12 = 1/12); fold a 1/6 sector in half to get 1/12",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. Complete the 5-row compass turn table (page 41): (a) North + 2 right angles clockwise; (b) South + 2 right angles anti-clockwise; (c) East + 4 right angles anti-clockwise; (d) West + 4 right angles clockwise; (e) North + 5 right angles clockwise.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) South; (b) North; (c) East; (d) West; (e) East', true],
                    ['(a) North; (b) South; (c) West; (d) East; (e) West', false],
                    ['(a) South; (b) North; (c) East; (d) West; (e) South', false],
                    ['(a) East; (b) West; (c) East; (d) West; (e) East', false],
                ],
                'solution' => "Step 1: 2 right angles = half turn; 4 right angles = full turn; 5 right angles = full + 1 right angle.\nAnswer: (a) South; (b) North; (c) East; (d) West; (e) East",
            ],
            [
                'name' => '[Board S5] Q33. Classify all 8 turns from page 39 Q5: 1/2, 1/4, 2/4, 1/6, 4/6, 3/12, 1/2 + 1/4, and 1/8 + 1/6.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Acute: 1/6; Right: 1/4, 3/12; Obtuse: 1/8+1/6 (=7/24); Straight: 1/2, 2/4; > Straight: 4/6, 1/2+1/4 (=3/4)', true],
                    ['Acute: 1/6, 3/12; Right: 1/4, 2/4; Straight: 1/2, 4/6', false],
                    ['All 8 turns are acute or right angles', false],
                    ['Obtuse: 4/6; Straight: 3/4; Right: 1/6', false],
                ],
                'solution' => "Step 1: 1/6 < 1/4; 1/4 = 3/12; 7/24 between 6/24 and 12/24; 1/2 = 2/4; 4/6 and 3/4 > 1/2.\nAnswer: Acute: 1/6; Right: 1/4, 3/12; Obtuse: 1/8+1/6 (=7/24); Straight: 1/2, 2/4; > Straight: 4/6, 1/2+1/4 (=3/4)",
            ],
            [
                'name' => '[Board S5] Q34. Explain the "Angle Measuring Tool" activity (pages 36–37): how do you make the 8-part tool and the 6-part/12-part tool, and why do we paste 1/8, 2/8, 1/6, and 2/6 sectors on thicker board?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Fold circle in half 3 times for 1/8 sectors, and fold in half then thirds for 1/6 (and half of 1/6 for 1/12); pasting on thick board makes sturdy reusable wedges to measure any angle by combining turns', true],
                    ['Paste whole circles on board only to draw straight lines', false],
                    ['Cut random triangles that cannot measure turns', false],
                    ['Only 1/2 sectors are useful for measuring', false],
                ],
                'solution' => "Step 1: Sturdy sectors let students align and combine 1/8, 1/6, 1/12 wedges to measure turns accurately.\nAnswer: Fold circle in half 3 times for 1/8 sectors, and fold in half then thirds for 1/6 (and half of 1/6 for 1/12); pasting on thick board makes sturdy reusable wedges to measure any angle by combining turns",
            ],
            [
                'name' => '[Board S5] Q35. Using the Statue game (page 32), Padma’s market scene (page 41), and clock hands (pages 39–40), explain how turns work in both clockwise and anti-clockwise directions.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Clockwise follows clock hands (e.g., 12→3→6→9); anti-clockwise goes opposite (e.g., 12→9→6→3); a half turn (2 right angles) reaches the opposite side in either direction, while a full turn (4 right angles) returns to the start', true],
                    ['Clockwise and anti-clockwise always land on different places after a half turn', false],
                    ['A quarter turn is a full rotation', false],
                    ['Anti-clockwise is the same direction as clock hands', false],
                ],
                'solution' => "Step 1: Half turn = opposite direction regardless of clockwise/anti-clockwise; full turn = back to start.\nAnswer: Clockwise follows clock hands (e.g., 12→3→6→9); anti-clockwise goes opposite (e.g., 12→9→6→3); a half turn (2 right angles) reaches the opposite side in either direction, while a full turn (4 right angles) returns to the start",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Gymnasts’ Angles (Page 36):\nFive gymnasts form different angles between their legs, from narrowest (1st) to widest (5th).\n(i) Which gymnast forms a right angle?\n(ii) Which gymnasts form obtuse angles?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 2nd gymnast; (ii) 3rd and 4th gymnasts', true],
                    ['(i) 1st gymnast; (ii) 2nd and 5th gymnasts', false],
                    ['(i) 3rd gymnast; (ii) 1st and 2nd gymnasts', false],
                    ['(i) 5th gymnast; (ii) 1st and 3rd gymnasts', false],
                ],
                'solution' => "Step 1: 1st = acute, 2nd = right, 3rd & 4th = obtuse, 5th = straight.\nAnswer: (i) 2nd gymnast; (ii) 3rd and 4th gymnasts",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Clock Minute Hand Turns (Pages 39–40):\nA clock’s minute hand starts at 12.\n(i) How many minutes does it move in 1/4 turn and 1/2 turn?\n(ii) How many minutes does it move in 4/12 turn?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 15 minutes and 30 minutes; (ii) 20 minutes', true],
                    ['(i) 10 minutes and 20 minutes; (ii) 40 minutes', false],
                    ['(i) 15 minutes and 45 minutes; (ii) 25 minutes', false],
                    ['(i) 5 minutes and 30 minutes; (ii) 12 minutes', false],
                ],
                'solution' => "Step 1: 1/4×60 = 15, 1/2×60 = 30, 4/12×60 = 20.\nAnswer: (i) 15 minutes and 30 minutes; (ii) 20 minutes",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Everyday Turns (Pages 33 & 40):\nStudents observe turns on a giant wheel, a water tap, and a hinged door.\n(i) Which direction do you turn a water tap to open it?\n(ii) How many quarter turns make a full turn on the giant wheel?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Anti-clockwise; (ii) 4 quarter turns', true],
                    ['(i) Clockwise; (ii) 2 quarter turns', false],
                    ['(i) Anti-clockwise; (ii) 2 quarter turns', false],
                    ['(i) Clockwise; (ii) 4 quarter turns', false],
                ],
                'solution' => "Step 1: Opening a tap is anti-clockwise; 4 quarter turns = 1 full turn.\nAnswer: (i) Anti-clockwise; (ii) 4 quarter turns",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Angles as Turns, Board Set-5',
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
