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

class Class5MathsChapter3AnglesAsTurnsBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. When Sahana makes a half-moon shape by rotating around one spot, what turn has she made?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Quarter turn', false],
                    ['Half turn', true],
                    ['Full turn', false],
                    ['3/4 turn', false],
                ],
                'solution' => "Step 1: A half-moon shape corresponds to a half turn.\nAnswer: Half turn",
            ],
            [
                'name' => '[Board S2] Q2. Reema takes 4 quarter turns in the same direction on a giant wheel. What turn is that?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Half turn', false],
                    ['3/4 turn', false],
                    ['Full turn', true],
                    ['1/8 turn', false],
                ],
                'solution' => "Step 1: 4 × 1/4 = 1 full turn.\nAnswer: Full turn",
            ],
            [
                'name' => '[Board S2] Q3. Which of these describes a 3/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Less than a right angle', false],
                    ['Equal to a straight angle', false],
                    ['More than a straight angle', true],
                    ['Equal to a quarter turn', false],
                ],
                'solution' => "Step 1: 3/4 > 1/2 (straight angle).\nAnswer: More than a straight angle",
            ],
            [
                'name' => '[Board S2] Q4. How many quarter turns make a straight angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['2', true],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 2 quarter turns = 1/2 turn = straight angle.\nAnswer: 2",
            ],
            [
                'name' => '[Board S2] Q5. When Pragya holds one straw steady and turns the other straw by less than 1/4 turn, the angle formed is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Acute angle', true],
                    ['Right angle', false],
                    ['Obtuse angle', false],
                    ['Straight angle', false],
                ],
                'solution' => "Step 1: Less than 1/4 turn = acute angle.\nAnswer: Acute angle",
            ],
            [
                'name' => '[Board S2] Q6. On an 8-part circular angle tool, a 2/8 turn is the same as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2 turn', false],
                    ['1/4 turn (right angle)', true],
                    ['3/4 turn', false],
                    ['1/12 turn', false],
                ],
                'solution' => "Step 1: 2/8 = 1/4 turn = right angle.\nAnswer: 1/4 turn (right angle)",
            ],
            [
                'name' => '[Board S2] Q7. On an 8-part circular angle tool, a 6/8 turn is equal to:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4 turn', false],
                    ['1/2 turn', false],
                    ['3/4 turn', true],
                    ['Full turn', false],
                ],
                'solution' => "Step 1: 6/8 = 3/4 turn.\nAnswer: 3/4 turn",
            ],
            [
                'name' => '[Board S2] Q8. A 1/6 turn of a circle is equal to how many 1/12 turns?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', false],
                    ['2', true],
                    ['3', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 2/12 = 1/6.\nAnswer: 2",
            ],
            [
                'name' => '[Board S2] Q9. Which of the following turns forms a right angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/12 turn', true],
                    ['1/6 turn', false],
                    ['4/6 turn', false],
                    ['1/8 turn', false],
                ],
                'solution' => "Step 1: 3/12 = 1/4 turn = right angle.\nAnswer: 3/12 turn",
            ],
            [
                'name' => '[Board S2] Q10. When the minute hand of a clock moves by 30 minutes, what turn has it made?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4 turn', false],
                    ['1/2 turn', true],
                    ['3/4 turn', false],
                    ['Full turn', false],
                ],
                'solution' => "Step 1: 30/60 = 1/2 turn.\nAnswer: 1/2 turn",
            ],
            [
                'name' => '[Board S2] Q11. When the minute hand of a clock turns by 1/6 of a full turn, how many minutes has it moved?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 minutes', false],
                    ['10 minutes', true],
                    ['15 minutes', false],
                    ['20 minutes', false],
                ],
                'solution' => "Step 1: 1/6 of 60 = 10 minutes.\nAnswer: 10 minutes",
            ],
            [
                'name' => '[Board S2] Q12. How many minutes does the minute hand move in a full circle (full turn)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 minutes', false],
                    ['30 minutes', false],
                    ['45 minutes', false],
                    ['60 minutes', true],
                ],
                'solution' => "Step 1: One full turn of the minute hand = 60 minutes (1 hour).\nAnswer: 60 minutes",
            ],
            [
                'name' => '[Board S2] Q13. The movement opposite to the direction of clock hands is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Clockwise', false],
                    ['Anti-clockwise', true],
                    ['Straight turn', false],
                    ['Full turn', false],
                ],
                'solution' => "Step 1: Opposite to clockwise is anti-clockwise.\nAnswer: Anti-clockwise",
            ],
            [
                'name' => '[Board S2] Q14. A child faces West and takes 4 right-angle turns clockwise. Which direction does the child face?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['East', false],
                    ['North', false],
                    ['South', false],
                    ['West', true],
                ],
                'solution' => "Step 1: 4 right angles = 1 full turn, returning to West.\nAnswer: West",
            ],
            [
                'name' => '[Board S2] Q15. Which direction is 1 right angle clockwise from North?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['East', true],
                    ['West', false],
                    ['South', false],
                    ['North', false],
                ],
                'solution' => "Step 1: On a compass, 1/4 turn clockwise from North faces East.\nAnswer: East",
            ],
            [
                'name' => '[Board S2] Q16. On page 40, the ladybug starts facing left and after one quarter turn faces up. Which direction did it turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Clockwise', true],
                    ['Anti-clockwise', false],
                    ['Half turn', false],
                    ['Full turn', false],
                ],
                'solution' => "Step 1: Turning from 9 o’clock (left) to 12 o’clock (up) is clockwise.\nAnswer: Clockwise",
            ],
            [
                'name' => '[Board S2] Q17. In the cardboard house on page 35, what type of angle is marked at B (the corner where a vertical wall meets a horizontal shelf)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Acute angle', false],
                    ['Right angle', true],
                    ['Obtuse angle', false],
                    ['Straight angle', false],
                ],
                'solution' => "Step 1: Vertical wall meeting horizontal shelf forms a right angle.\nAnswer: Right angle",
            ],
            [
                'name' => '[Board S2] Q18. What is the combined turn of 1/2 turn + 1/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4 turn', false],
                    ['1/2 turn', false],
                    ['3/4 turn', true],
                    ['1 full turn', false],
                ],
                'solution' => "Step 1: 1/2 + 1/4 = 2/4 + 1/4 = 3/4 turn.\nAnswer: 3/4 turn",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): Two half turns in the same direction make a full turn.\nReason (R): 1/2 + 1/2 = 1 whole turn, returning to the starting position.',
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
                'name' => '[Board S2] Q20. Assertion (A): A 4/6 turn is greater than a straight angle.\nReason (R): 4/6 is greater than 3/6 (= 1/2 turn, which is a straight angle).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 4/6 > 3/6 = 1/2 turn.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. State what kind of angle is formed by: (a) less than a 1/4 turn; and (b) between a 1/4 and 1/2 turn.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Acute angle; (b) Obtuse angle', true],
                    ['(a) Right angle; (b) Straight angle', false],
                    ['(a) Obtuse angle; (b) Acute angle', false],
                    ['(a) Acute angle; (b) Right angle', false],
                ],
                'solution' => "Step 1: < 1/4 turn = acute; between 1/4 and 1/2 turn = obtuse.\nAnswer: (a) Acute angle; (b) Obtuse angle",
            ],
            [
                'name' => '[Board S2] Q22. How many minutes does the minute hand move when it turns by: (a) 1/4 of a full turn; and (b) 3/4 of a full turn?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 15 minutes; (b) 45 minutes', true],
                    ['(a) 10 minutes; (b) 30 minutes', false],
                    ['(a) 20 minutes; (b) 40 minutes', false],
                    ['(a) 15 minutes; (b) 30 minutes', false],
                ],
                'solution' => "Step 1: 1/4 of 60 = 15 min; 3/4 of 60 = 45 min.\nAnswer: (a) 15 minutes; (b) 45 minutes",
            ],
            [
                'name' => '[Board S2] Q23. Which direction will you face if you start North and turn 1 right angle anti-clockwise?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['West', true],
                    ['East', false],
                    ['South', false],
                    ['North', false],
                ],
                'solution' => "Step 1: 1/4 turn anti-clockwise from North faces West.\nAnswer: West",
            ],
            [
                'name' => '[Board S2] Q24. On an 8-part circle, how many 1/8 turns equal: (a) a right angle; and (b) a 3/4 turn?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2 turns (2/8); (b) 6 turns (6/8)', true],
                    ['(a) 4 turns; (b) 8 turns', false],
                    ['(a) 1 turn; (b) 3 turns', false],
                    ['(a) 2 turns; (b) 4 turns', false],
                ],
                'solution' => "Step 1: 2/8 = 1/4 (right angle); 6/8 = 3/4.\nAnswer: (a) 2 turns (2/8); (b) 6 turns (6/8)",
            ],
            [
                'name' => '[Board S2] Q25. Name the angle formed by 1/8 + 1/6 of a turn as acute or obtuse.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Obtuse angle (since 1/8 + 1/6 = 7/24, which is > 6/24 = 1/4 and < 12/24 = 1/2)', true],
                    ['Acute angle', false],
                    ['Right angle', false],
                    ['Straight angle', false],
                ],
                'solution' => "Step 1: 1/8 + 1/6 = 3/24 + 4/24 = 7/24.\nStep 2: 6/24 < 7/24 < 12/24, so it is an obtuse angle.\nAnswer: Obtuse angle (since 1/8 + 1/6 = 7/24, which is > 6/24 = 1/4 and < 12/24 = 1/2)",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Classify these turns from page 39 Q5 as acute, right, or straight/greater: (a) 2/4 turn; (b) 1/6 turn; (c) 3/12 turn.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Straight angle; (b) Acute angle; (c) Right angle', true],
                    ['(a) Right angle; (b) Obtuse angle; (c) Acute angle', false],
                    ['(a) Straight angle; (b) Right angle; (c) Acute angle', false],
                    ['(a) Obtuse angle; (b) Acute angle; (c) Right angle', false],
                ],
                'solution' => "Step 1: 2/4 = 1/2 (straight); 1/6 < 1/4 (acute); 3/12 = 1/4 (right).\nAnswer: (a) Straight angle; (b) Acute angle; (c) Right angle",
            ],
            [
                'name' => '[Board S2] Q27. How many minutes does the minute hand move for: (a) 1/12 turn; (b) 1/6 turn; and (c) 4/12 turn?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 5 minutes; (b) 10 minutes; (c) 20 minutes', true],
                    ['(a) 10 minutes; (b) 15 minutes; (c) 20 minutes', false],
                    ['(a) 5 minutes; (b) 12 minutes; (c) 24 minutes', false],
                    ['(a) 1 minute; (b) 6 minutes; (c) 4 minutes', false],
                ],
                'solution' => "Step 1: Multiply each fraction by 60 minutes.\nAnswer: (a) 5 minutes; (b) 10 minutes; (c) 20 minutes",
            ],
            [
                'name' => '[Board S2] Q28. Describe how to fold a circle of tracing paper into 8 equal parts to build an angle measuring tool, and state what 2/8, 4/8, and 8/8 represent.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Fold in half 3 times (2→4→8 parts); 2/8 = 1/4 (right), 4/8 = 1/2 (straight), 8/8 = full turn', true],
                    ['Fold in half 2 times; 2/8 = 1/2, 4/8 = full turn', false],
                    ['Fold into 3 parts twice; 2/8 = 1/3', false],
                    ['Fold into 8 parts; 2/8 = acute, 4/8 = right', false],
                ],
                'solution' => "Step 1: Three halving folds create 8 equal sectors.\nAnswer: Fold in half 3 times (2→4→8 parts); 2/8 = 1/4 (right), 4/8 = 1/2 (straight), 8/8 = full turn",
            ],
            [
                'name' => '[Board S2] Q29. A child faces South and makes 3 right-angle turns clockwise, followed by two 1/2 right-angle turns clockwise. Which direction does the child face?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['South (total = 4 right-angle turns clockwise = 1 full turn)', true],
                    ['North', false],
                    ['East', false],
                    ['West', false],
                ],
                'solution' => "Step 1: 3 + 1/2 + 1/2 = 4 right-angle turns = 1 full turn back to South.\nAnswer: South (total = 4 right-angle turns clockwise = 1 full turn)",
            ],
            [
                'name' => '[Board S2] Q30. Identify whether the following daily actions are clockwise or anti-clockwise: (a) opening a tap; (b) unscrewing a lid; (c) movement of clock hands.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Anti-clockwise; (b) Anti-clockwise; (c) Clockwise', true],
                    ['(a) Clockwise; (b) Clockwise; (c) Anti-clockwise', false],
                    ['(a) Anti-clockwise; (b) Clockwise; (c) Clockwise', false],
                    ['(a) Clockwise; (b) Anti-clockwise; (c) Clockwise', false],
                ],
                'solution' => "Step 1: Standard taps and lids unscrew anti-clockwise; clock hands move clockwise.\nAnswer: (a) Anti-clockwise; (b) Anti-clockwise; (c) Clockwise",
            ],
            [
                'name' => '[Board S2] Q31. On page 35(c), you are asked to draw a 5-sided shape with 2 right angles, 2 obtuse angles, and 1 acute angle. Describe what such a shape looks like.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Like a house/pentagon with a flat base, two vertical sides (2 right angles at base), and a slanted roof (1 acute peak and 2 obtuse eaves—or adjusted so 2 obtuse, 1 acute)', true],
                    ['A regular pentagon with 5 right angles', false],
                    ['A square with 4 right angles', false],
                    ['A triangle with 3 acute angles', false],
                ],
                'solution' => "Step 1: A 5-sided pentagon can have 2 right angles at the base, 2 obtuse angles at the side-roof corners, and 1 acute angle at the pointed top.\nAnswer: Like a house/pentagon with a flat base, two vertical sides (2 right angles at base), and a slanted roof (1 acute peak and 2 obtuse eaves—or adjusted so 2 obtuse, 1 acute)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Using the minute hand of a clock, complete all five parts: (a) 15 min = ___ turn; (b) 30 min = ___ turn; (c) 45 min = ___ turn; (d) 1/12 turn = ___ min; (e) full circle = ___ min.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1/4; (b) 1/2; (c) 3/4; (d) 5 min; (e) 60 min', true],
                    ['(a) 1/2; (b) 1/4; (c) 3/4; (d) 10 min; (e) 60 min', false],
                    ['(a) 1/4; (b) 1/2; (c) 1; (d) 5 min; (e) 12 min', false],
                    ['(a) 1/12; (b) 1/6; (c) 1/4; (d) 5 min; (e) 60 min', false],
                ],
                'solution' => "Step 1: 15/60=1/4, 30/60=1/2, 45/60=3/4, 60/12=5, full=60.\nAnswer: (a) 1/4; (b) 1/2; (c) 3/4; (d) 5 min; (e) 60 min",
            ],
            [
                'name' => '[Board S2] Q33. On page 40, four creatures (ladybug, snail, bee, ant) each make one quarter turn. State the direction (clockwise/anti-clockwise) for each: ladybug (left→up), snail (right→down), bee (left→up), ant (up→right).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['All four creatures turned clockwise', true],
                    ['All four creatures turned anti-clockwise', false],
                    ['Ladybug and snail clockwise; bee and ant anti-clockwise', false],
                    ['Ladybug anti-clockwise; others clockwise', false],
                ],
                'solution' => "Step 1: Left→up, right→down, up→right are all quarter turns in the clockwise direction.\nAnswer: All four creatures turned clockwise",
            ],
            [
                'name' => '[Board S2] Q34. Explain how to make a paper fan (page 34) and how opening it from closed to flat demonstrates acute, right, obtuse, and straight angles.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Fold rectangular paper every 2 cm, paste ice cream sticks on ends; opening < 1/4 turn gives acute, 1/4 turn gives right, between 1/4 and 1/2 gives obtuse, and 1/2 turn (flat) gives straight angle', true],
                    ['Cut paper into circles; opening always gives only right angles', false],
                    ['Fold paper every 10 cm; opening flat gives a full turn', false],
                    ['Paste sticks in the middle; fan only shows acute angles', false],
                ],
                'solution' => "Step 1: Accordion-fold every 2 cm and attach sticks.\nStep 2: Opening the sticks sweeps through acute → right → obtuse → straight angles.\nAnswer: Fold rectangular paper every 2 cm, paste ice cream sticks on ends; opening < 1/4 turn gives acute, 1/4 turn gives right, between 1/4 and 1/2 gives obtuse, and 1/2 turn (flat) gives straight angle",
            ],
            [
                'name' => '[Board S2] Q35. On a giant wheel starting at top position E (page 33), explain what happens after: (a) 1 quarter turn; (b) 2 quarter turns; (c) 2 half turns; and (d) 4 quarter turns in the same direction.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1/4 turn (right angle); (b) Half turn (bottom); (c) Full turn (back to E); (d) Full turn (back to E)', true],
                    ['(a) Half turn; (b) Full turn; (c) Quarter turn; (d) Half turn', false],
                    ['(a) 1/4 turn; (b) 3/4 turn; (c) Half turn; (d) 3/4 turn', false],
                    ['All four bring it back to E', false],
                ],
                'solution' => "Step 1: 1/4 = quarter, 2/4 = 1/2, 2×(1/2) = 1, 4×(1/4) = 1.\nAnswer: (a) 1/4 turn (right angle); (b) Half turn (bottom); (c) Full turn (back to E); (d) Full turn (back to E)",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Compass Directions Game (Page 41):\nChildren in class play a direction game starting facing North.\n(i) Which direction do they face after 2 right-angle turns clockwise?\n(ii) Which direction do they face after 5 right-angle turns clockwise?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) South; (ii) East', true],
                    ['(i) South; (ii) West', false],
                    ['(i) East; (ii) South', false],
                    ['(i) North; (ii) East', false],
                ],
                'solution' => "Step 1: North + 2 right angles = South.\nStep 2: North + 5 right angles (4+1) = East.\nAnswer: (i) South; (ii) East",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Circle Angle Tool (Pages 36–37):\nA student folds one tracing-paper circle into 8 equal parts and another into 6 equal parts.\n(i) How many 1/8 parts equal a right angle?\n(ii) If the student folds one 1/6 part in half, what fraction of a full turn is it?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 2 parts (2/8 = 1/4); (ii) 1/12 turn', true],
                    ['(i) 4 parts; (ii) 1/3 turn', false],
                    ['(i) 2 parts; (ii) 1/8 turn', false],
                    ['(i) 1 part; (ii) 1/12 turn', false],
                ],
                'solution' => "Step 1: 2/8 = 1/4.\nStep 2: Half of 1/6 = 1/12.\nAnswer: (i) 2 parts (2/8 = 1/4); (ii) 1/12 turn",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Everyday Objects (Page 33):\nStudents test how far a clothes clip, tongs, a door with hinge, and a file cover can open.\n(i) Which two items open MORE than a 1/4 turn?\n(ii) Can any of these items make a half turn?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Door with hinge and file cover; (ii) Yes, a door with hinge and a file cover can make a half turn', true],
                    ['(i) Clothes clip and tongs; (ii) No, none can make a half turn', false],
                    ['(i) Door with hinge and scissors; (ii) Only tongs', false],
                    ['(i) All four items; (ii) Only clothes clip', false],
                ],
                'solution' => "Step 1: Hinged doors and file covers can open up to a half turn (1/2 turn).\nAnswer: (i) Door with hinge and file cover; (ii) Yes, a door with hinge and a file cover can make a half turn",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Angles as Turns, Board Set-2',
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
