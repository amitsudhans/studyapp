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

class Class5MathsChapter3AnglesAsTurnsBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. When Ashutosh keeps one foot fixed and rotates to make a complete circle on the ground, what turn has he made?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Quarter turn', false],
                    ['Half turn', false],
                    ['Full turn', true],
                    ['1/8 turn', false],
                ],
                'solution' => "Step 1: Completing a full circle back to the starting position is a full turn.\nAnswer: Full turn",
            ],
            [
                'name' => '[Board S1] Q2. Reema takes two half turns in the same direction on a giant wheel. What turn is this equal to?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Quarter turn', false],
                    ['Half turn', false],
                    ['Full turn', true],
                    ['3/4 turn', false],
                ],
                'solution' => "Step 1: 1/2 + 1/2 = 1 full turn.\nAnswer: Full turn",
            ],
            [
                'name' => '[Board S1] Q3. If Reema takes 2 quarter turns in the same direction, it is like a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Quarter turn', false],
                    ['Half turn', true],
                    ['Full turn', false],
                    ['1/8 turn', false],
                ],
                'solution' => "Step 1: 1/4 + 1/4 = 2/4 = 1/2 (half) turn.\nAnswer: Half turn",
            ],
            [
                'name' => '[Board S1] Q4. What kind of angle is formed by a quarter (1/4) of a full turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Acute angle', false],
                    ['Right angle', true],
                    ['Obtuse angle', false],
                    ['Straight angle', false],
                ],
                'solution' => "Step 1: A 1/4 turn forms a right angle.\nAnswer: Right angle",
            ],
            [
                'name' => '[Board S1] Q5. An angle formed by less than a quarter (1/4) turn is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An acute angle', true],
                    ['A right angle', false],
                    ['An obtuse angle', false],
                    ['A straight angle', false],
                ],
                'solution' => "Step 1: Less than 1/4 turn is an acute angle.\nAnswer: An acute angle",
            ],
            [
                'name' => '[Board S1] Q6. An angle formed by a turn between 1/4 and 1/2 of a full turn is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An acute angle', false],
                    ['A right angle', false],
                    ['An obtuse angle', true],
                    ['A straight angle', false],
                ],
                'solution' => "Step 1: More than a right angle (1/4 turn) and less than a straight angle (1/2 turn) is an obtuse angle.\nAnswer: An obtuse angle",
            ],
            [
                'name' => '[Board S1] Q7. Two quarter turns (1/2 turn) form which angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Acute angle', false],
                    ['Right angle', false],
                    ['Obtuse angle', false],
                    ['Straight angle', true],
                ],
                'solution' => "Step 1: A 1/2 turn forms a straight line, called a straight angle.\nAnswer: Straight angle",
            ],
            [
                'name' => '[Board S1] Q8. Using a circle folded into 8 equal parts, a 1/8 turn is equal to:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Half of a quarter turn', true],
                    ['Two quarter turns', false],
                    ['A full turn', false],
                    ['A straight angle', false],
                ],
                'solution' => "Step 1: Half of 1/4 is 1/8.\nAnswer: Half of a quarter turn",
            ],
            [
                'name' => '[Board S1] Q9. On an 8-part angle measuring tool, a 4/8 turn forms a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Right angle', false],
                    ['Straight angle', true],
                    ['Acute angle', false],
                    ['Full turn', false],
                ],
                'solution' => "Step 1: 4/8 = 1/2 turn = straight angle.\nAnswer: Straight angle",
            ],
            [
                'name' => '[Board S1] Q10. If you fold a 1/6 part of a circle into half, what turn do you get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3 turn', false],
                    ['1/8 turn', false],
                    ['1/12 turn', true],
                    ['1/24 turn', false],
                ],
                'solution' => "Step 1: Half of 1/6 is 1/12.\nAnswer: 1/12 turn",
            ],
            [
                'name' => '[Board S1] Q11. What turn does the minute hand of a clock make when it moves by 15 minutes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/2 turn', false],
                    ['1/4 turn', true],
                    ['3/4 turn', false],
                    ['1/12 turn', false],
                ],
                'solution' => "Step 1: 15 out of 60 minutes = 15/60 = 1/4 turn.\nAnswer: 1/4 turn",
            ],
            [
                'name' => '[Board S1] Q12. When the minute hand of a clock turns by 1/12 of a full turn, how many minutes has it moved?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 minutes', true],
                    ['10 minutes', false],
                    ['15 minutes', false],
                    ['20 minutes', false],
                ],
                'solution' => "Step 1: 1/12 of 60 minutes = 5 minutes.\nAnswer: 5 minutes",
            ],
            [
                'name' => '[Board S1] Q13. The direction in which the hands of a clock move is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Anti-clockwise', false],
                    ['Clockwise', true],
                    ['Vertical', false],
                    ['Horizontal', false],
                ],
                'solution' => "Step 1: Clock hands move in the clockwise direction.\nAnswer: Clockwise",
            ],
            [
                'name' => '[Board S1] Q14. While unscrewing a bottle lid or loosening a nut, which direction do you usually turn it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Clockwise', false],
                    ['Anti-clockwise', true],
                    ['No turn needed', false],
                    ['Full turn only', false],
                ],
                'solution' => "Step 1: Opening a tap, unscrewing a lid, or loosening a nut moves anti-clockwise.\nAnswer: Anti-clockwise",
            ],
            [
                'name' => '[Board S1] Q15. If a child faces North and makes two right-angle turns clockwise, which direction will the child face?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['East', false],
                    ['West', false],
                    ['South', true],
                    ['North', false],
                ],
                'solution' => "Step 1: Two right angles = 1/2 turn. Opposite of North is South.\nAnswer: South",
            ],
            [
                'name' => '[Board S1] Q16. If a child faces East and makes four right-angle turns anti-clockwise, which direction will the child face?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['West', false],
                    ['North', false],
                    ['South', false],
                    ['East', true],
                ],
                'solution' => "Step 1: Four right angles = 1 full turn, returning to East.\nAnswer: East",
            ],
            [
                'name' => '[Board S1] Q17. Which of these everyday objects has a maximum turn LESS than a 1/4 turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Door with hinge', false],
                    ['Clothes clip', true],
                    ['File cover', false],
                    ['Giant wheel', false],
                ],
                'solution' => "Step 1: A clothes clip opens by less than a quarter turn.\nAnswer: Clothes clip",
            ],
            [
                'name' => '[Board S1] Q18. A 1/4 + 1/8 turn together equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/8 turn', false],
                    ['3/8 turn', true],
                    ['5/8 turn', false],
                    ['1/2 turn', false],
                ],
                'solution' => "Step 1: 1/4 = 2/8, so 2/8 + 1/8 = 3/8 turn.\nAnswer: 3/8 turn",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): Taking 4 quarter turns in the same direction brings you back to the starting position.\nReason (R): Four quarter turns equal one full turn (4 × 1/4 = 1).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: 4 × 1/4 = 1 full turn.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): A 3/8 turn forms an obtuse angle.\nReason (R): 3/8 is greater than 1/4 (2/8) and less than 1/2 (4/8).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Since 2/8 < 3/8 < 4/8, a 3/8 turn is between 1/4 and 1/2 turn (obtuse).\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Name the angle formed by: (a) a 1/4 turn; and (b) a 1/2 turn.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Right angle; (b) Straight angle', true],
                    ['(a) Acute angle; (b) Obtuse angle', false],
                    ['(a) Straight angle; (b) Right angle', false],
                    ['(a) Obtuse angle; (b) Full turn', false],
                ],
                'solution' => "Step 1: 1/4 turn = right angle; 1/2 turn = straight angle.\nAnswer: (a) Right angle; (b) Straight angle",
            ],
            [
                'name' => '[Board S1] Q22. How many minutes does the minute hand of a clock move when it turns by: (a) 1/6 of a full turn; and (b) 4/12 of a full turn?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 10 minutes; (b) 20 minutes', true],
                    ['(a) 5 minutes; (b) 15 minutes', false],
                    ['(a) 15 minutes; (b) 30 minutes', false],
                    ['(a) 12 minutes; (b) 24 minutes', false],
                ],
                'solution' => "Step 1: 1/6 of 60 = 10 min; 4/12 of 60 = 20 min.\nAnswer: (a) 10 minutes; (b) 20 minutes",
            ],
            [
                'name' => '[Board S1] Q23. Which direction will a child face if starting South and turning 2 right angles anti-clockwise?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['North', true],
                    ['East', false],
                    ['West', false],
                    ['South', false],
                ],
                'solution' => "Step 1: Two right angles = half turn. Opposite of South is North.\nAnswer: North",
            ],
            [
                'name' => '[Board S1] Q24. Give two examples of everyday objects that involve turns and can open by more than a 1/4 turn.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Door with hinge and file cover', true],
                    ['Clothes clip and tongs', false],
                    ['Ruler and eraser', false],
                    ['Book page only and pencil', false],
                ],
                'solution' => "Step 1: From the table on page 33, door with hinge and file cover open more than 1/4 turn.\nAnswer: Door with hinge and file cover",
            ],
            [
                'name' => '[Board S1] Q25. Can two acute turns together make another acute turn? Give an example.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, e.g., two 1/12 turns make a 2/12 (= 1/6) turn, which is still less than 1/4 turn', true],
                    ['No, two acute turns always make a straight angle', false],
                    ['No, two acute turns always make a full turn', false],
                    ['Yes, two 1/4 turns make an acute turn', false],
                ],
                'solution' => "Step 1: 1/12 + 1/12 = 1/6 < 1/4, so the combined turn is still acute.\nAnswer: Yes, e.g., two 1/12 turns make a 2/12 (= 1/6) turn, which is still less than 1/4 turn",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Classify these turns as acute, right, obtuse, or straight angle: (a) 1/8 turn; (b) 2/8 turn; (c) 3/8 turn.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Acute; (b) Right; (c) Obtuse', true],
                    ['(a) Right; (b) Obtuse; (c) Straight', false],
                    ['(a) Acute; (b) Obtuse; (c) Right', false],
                    ['(a) Obtuse; (b) Right; (c) Acute', false],
                ],
                'solution' => "Step 1: 1/8 < 1/4 (acute); 2/8 = 1/4 (right); 1/4 < 3/8 < 1/2 (obtuse).\nAnswer: (a) Acute; (b) Right; (c) Obtuse",
            ],
            [
                'name' => '[Board S1] Q27. Find the turn of the minute hand of a clock when it moves by: (a) 15 minutes; (b) 30 minutes; and (c) 45 minutes.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 1/4 turn; (b) 1/2 turn; (c) 3/4 turn', true],
                    ['(a) 1/2 turn; (b) 1/4 turn; (c) 1 full turn', false],
                    ['(a) 1/12 turn; (b) 1/6 turn; (c) 1/4 turn', false],
                    ['(a) 1/4 turn; (b) 3/4 turn; (c) 1/2 turn', false],
                ],
                'solution' => "Step 1: 15/60 = 1/4; 30/60 = 1/2; 45/60 = 3/4.\nAnswer: (a) 1/4 turn; (b) 1/2 turn; (c) 3/4 turn",
            ],
            [
                'name' => '[Board S1] Q28. Describe the steps to make a 6-part and 12-part angle measuring tool using a circular tracing paper.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Fold the circle in half, then fold into 3 equal parts (gives 6 parts of 1/6); fold a 1/6 piece in half to get 1/12', true],
                    ['Fold the circle into 4 parts, then 2 parts to get 1/6', false],
                    ['Fold the circle into 5 equal parts to get 1/12', false],
                    ['Cut the circle into squares', false],
                ],
                'solution' => "Step 1: Half (2) × 3 equal folds = 6 parts (1/6 each).\nStep 2: Folding 1/6 in half gives 1/12.\nAnswer: Fold the circle in half, then fold into 3 equal parts (gives 6 parts of 1/6); fold a 1/6 piece in half to get 1/12",
            ],
            [
                'name' => '[Board S1] Q29. A child faces North and takes 5 right-angle turns clockwise. Which direction does the child face at the end? Explain.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['East (4 right angles complete 1 full turn back to North, and 1 more right angle clockwise turns to East)', true],
                    ['West (5 right angles clockwise lands on West)', false],
                    ['South (5 right angles clockwise lands on South)', false],
                    ['North (back to start)', false],
                ],
                'solution' => "Step 1: 4 right angles = 1 full turn (North).\nStep 2: 1 more right angle clockwise from North faces East.\nAnswer: East (4 right angles complete 1 full turn back to North, and 1 more right angle clockwise turns to East)",
            ],
            [
                'name' => '[Board S1] Q30. Identify the angles of the quadrilateral G’F’GF on page 38(c): two corners have square-corner marks at G’ and F’, G is wide, and F is narrow.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['G’ and F’ are right angles; G is obtuse; F is acute', true],
                    ['All four are right angles', false],
                    ['G’ and F’ are acute; G and F are obtuse', false],
                    ['G is acute and F is obtuse', false],
                ],
                'solution' => "Step 1: G’ and F’ are 1/4 turns (right angles); G > 1/4 turn (obtuse); F < 1/4 turn (acute).\nAnswer: G’ and F’ are right angles; G is obtuse; F is acute",
            ],
            [
                'name' => '[Board S1] Q31. On page 38(b), a rhombus DED’E’ has two sharp opposite corners D and D’ and two wide opposite corners E and E’. Classify these four angles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['D and D’ are acute angles; E and E’ are obtuse angles', true],
                    ['D and D’ are obtuse angles; E and E’ are acute angles', false],
                    ['All four are right angles', false],
                    ['D and E are straight angles', false],
                ],
                'solution' => "Step 1: D and D’ are less than 1/4 turn (acute); E and E’ are greater than 1/4 turn (obtuse).\nAnswer: D and D’ are acute angles; E and E’ are obtuse angles",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Explain the four types of angles formed by turns from a fixed arm (acute, right, obtuse, straight) using a paper fan, and state the turn range for each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Acute: < 1/4 turn; Right: 1/4 turn; Obtuse: between 1/4 and 1/2 turn; Straight: 1/2 turn', true],
                    ['Acute: 1/4 turn; Right: 1/2 turn; Obtuse: full turn; Straight: < 1/4 turn', false],
                    ['Acute: > 1/2 turn; Right: 3/4 turn; Obtuse: 1/4 turn; Straight: 1 full turn', false],
                    ['All four angles are equal to 1/4 turn', false],
                ],
                'solution' => "Step 1: Match each angle type to its fraction of a full turn as shown in the table on page 35.\nAnswer: Acute: < 1/4 turn; Right: 1/4 turn; Obtuse: between 1/4 and 1/2 turn; Straight: 1/2 turn",
            ],
            [
                'name' => '[Board S1] Q33. Complete the direction table (page 41): (a) North + 2 right angles clockwise; (b) South + 2 right angles anti-clockwise; (c) East + 4 right angles anti-clockwise; (d) North + 5 right angles clockwise; (e) South + 3 right angles clockwise + 1/2 right angle clockwise + 1/2 right angle clockwise.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) South; (b) North; (c) East; (d) East; (e) South', true],
                    ['(a) North; (b) South; (c) West; (d) West; (e) North', false],
                    ['(a) South; (b) North; (c) East; (d) West; (e) East', false],
                    ['(a) East; (b) West; (c) East; (d) East; (e) South', false],
                ],
                'solution' => "Step 1: 2 right angles = half turn; 4 right angles = full turn; 5 right angles = full + 1 right angle; 3 + 1/2 + 1/2 = 4 right angles.\nAnswer: (a) South; (b) North; (c) East; (d) East; (e) South",
            ],
            [
                'name' => '[Board S1] Q34. Look at the five gymnasts on page 36(d) ordered from narrowest leg angle (top) to widest (bottom): identify each of the 5 angles formed between their legs.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1st: Acute; 2nd: Right; 3rd: Obtuse; 4th: Obtuse (wider); 5th: Straight', true],
                    ['1st: Right; 2nd: Acute; 3rd: Straight; 4th: Obtuse; 5th: Acute', false],
                    ['1st: Acute; 2nd: Acute; 3rd: Right; 4th: Right; 5th: Obtuse', false],
                    ['1st: Straight; 2nd: Obtuse; 3rd: Right; 4th: Acute; 5th: Acute', false],
                ],
                'solution' => "Step 1: Compare each gymnast’s angle diagram against 1/4 turn (right) and 1/2 turn (straight).\nAnswer: 1st: Acute; 2nd: Right; 3rd: Obtuse; 4th: Obtuse (wider); 5th: Straight",
            ],
            [
                'name' => '[Board S1] Q35. Classify the everyday objects from page 33 by maximum possible turn: (a) Clothes clip; (b) Door with hinge; (c) Tongs; (d) Scissors; (e) File cover (less than 1/4 turn vs more than 1/4 turn).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Less than 1/4 turn: Clothes clip, Tongs, Scissors; More than 1/4 turn: Door with hinge, File cover', true],
                    ['Less than 1/4 turn: Door with hinge, File cover; More than 1/4 turn: Clothes clip, Tongs, Scissors', false],
                    ['All five make a full turn', false],
                    ['Less than 1/4 turn: Clothes clip only; More than 1/4 turn: all others', false],
                ],
                'solution' => "Step 1: Hinged doors and file covers open beyond 1/4 turn (up to ~1/2 turn), while clips, tongs, and scissors open less than 1/4 turn.\nAnswer: Less than 1/4 turn: Clothes clip, Tongs, Scissors; More than 1/4 turn: Door with hinge, File cover",
            ],

            // Section E: 3 Case Studies (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Padma at the Market (Page 41):\nPadma is standing in front of the Toy Dukan (toy shop). Behind her is the Ice Cream cart, to her left is the Bookstore, and to her right is Parking.\n(i) Which place will Padma face if she takes a half turn clockwise?\n(ii) What other turn can she take to face the exact same place?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Ice Cream cart; (ii) Half turn anti-clockwise', true],
                    ['(i) Bookstore; (ii) Quarter turn clockwise', false],
                    ['(i) Parking; (ii) Full turn clockwise', false],
                    ['(i) Ice Cream cart; (ii) Quarter turn anti-clockwise', false],
                ],
                'solution' => "Step 1: A half turn (clockwise or anti-clockwise) faces directly behind.\nAnswer: (i) Ice Cream cart; (ii) Half turn anti-clockwise",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Clock Minute Hand (Pages 39–40):\nA clock’s minute hand starts at 12.\n(i) How many minutes does it take to make a 3/4 turn?\n(ii) Where does it point after a 4/12 turn from 12?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 45 minutes; (ii) At 4 (20 minutes)', true],
                    ['(i) 30 minutes; (ii) At 3 (15 minutes)', false],
                    ['(i) 45 minutes; (ii) At 6 (30 minutes)', false],
                    ['(i) 15 minutes; (ii) At 4 (20 minutes)', false],
                ],
                'solution' => "Step 1: 3/4 of 60 = 45 minutes.\nStep 2: 4/12 of 60 = 20 minutes (pointing at 4).\nAnswer: (i) 45 minutes; (ii) At 4 (20 minutes)",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Ashutosh & Sahana’s Circles (Page 32):\nAshutosh and Sahana keep one foot fixed and rotate around one spot.\n(i) Who makes a complete circle, and what turn is it?\n(ii) Who makes a half-moon shape, and what turn is it?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Ashutosh (full turn); (ii) Sahana (half turn)', true],
                    ['(i) Sahana (full turn); (ii) Ashutosh (half turn)', false],
                    ['(i) Ashutosh (quarter turn); (ii) Sahana (full turn)', false],
                    ['(i) Both make a full turn; (ii) Neither makes a half turn', false],
                ],
                'solution' => "Step 1: Full turn = complete circle (Ashutosh); half turn = half-moon (Sahana).\nAnswer: (i) Ashutosh (full turn); (ii) Sahana (half turn)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Angles as Turns, Board Set-1',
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
