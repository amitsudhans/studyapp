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

class Class6MathsChapter2LinesAndAnglesBoardSet2Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 2: Lines and Angles', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S2] Q1. Folding a piece of paper and unfolding it creates a crease that gives the idea of a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Line segment', true],
                    ['Point', false],
                    ['Reflex angle', false],
                    ['Circle', false],
                ],
                'solution' => "Step 1: A paper crease between two edges has two end points, modelling a line segment.\nAnswer: Line segment",
            ],
            [
                'name' => '[Board S2] Q2. In Fig. 2.4, four line segments LM, MP, PQ, QR are joined end-to-end. Which points lie on exactly ONE of these line segments?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['L and R', true],
                    ['M and P', false],
                    ['P and Q', false],
                    ['M, P, and Q', false],
                ],
                'solution' => "Step 1: L is only on LM and R is only on QR; M, P, Q are shared by two segments.\nAnswer: L and R",
            ],
            [
                'name' => '[Board S2] Q3. In Fig. 2.5, rays TA, TB, TN, and NB are shown. Which ray does NOT have T as its starting point?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Ray NB', true],
                    ['Ray TA', false],
                    ['Ray TB', false],
                    ['Ray TN', false],
                ],
                'solution' => "Step 1: Ray NB starts at N, whereas TA, TB, and TN start at T.\nAnswer: Ray NB",
            ],
            [
                'name' => '[Board S2] Q4. If an angle has arms ST and SR, what is its vertex?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['S', true],
                    ['T', false],
                    ['R', false],
                    ['TR', false],
                ],
                'solution' => "Step 1: Both rays ST and SR start at the common point S, which is the vertex.\nAnswer: S",
            ],
            [
                'name' => '[Board S2] Q5. When you mark 4 points A, B, C, D such that no three lie on one line, how many lines can be drawn through pairs of these points?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['3', false],
                    ['8', false],
                ],
                'solution' => "Step 1: The six lines are AB, BC, CD, DA, AC, and BD.\nAnswer: 6",
            ],
            [
                'name' => '[Board S2] Q6. Which method compares two angles directly by placing one over the other with their vertices overlapping?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Superimposition', true],
                    ['Subtraction only', false],
                    ['Multiplication', false],
                    ['Division', false],
                ],
                'solution' => "Step 1: Placing one figure over another so vertices overlap is called superimposition.\nAnswer: Superimposition",
            ],
            [
                'name' => '[Board S2] Q7. In the "Passing through a slit" activity with rotating straw arms, which rotating arms pass through the cardboard slit?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Only the pair whose angle equals the slit angle (regardless of arm length, if shorter than slit)', true],
                    ['Only the longest pair of arms', false],
                    ['Any pair whose angle is smaller than the slit angle', false],
                    ['Any pair whose angle is larger than the slit angle', false],
                ],
                'solution' => "Step 1: Passing through the slit depends on the angle matching the slit angle.\nAnswer: Only the pair whose angle equals the slit angle (regardless of arm length, if shorter than slit)",
            ],
            [
                'name' => '[Board S2] Q8. How many right angles make a straight angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 90° + 90° = 180° (two right angles make a straight angle).\nAnswer: 2",
            ],
            [
                'name' => '[Board S2] Q9. When two perpendicular creases cross on a sheet of paper, how many right angles are formed at their intersection?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['1', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Two perpendicular lines/creases form 4 right angles (4 × 90° = 360°).\nAnswer: 4",
            ],
            [
                'name' => '[Board S2] Q10. What do the words "acute" and "obtuse" literally mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Acute means sharp and obtuse means blunt', true],
                    ['Acute means straight and obtuse means full', false],
                    ['Acute means large and obtuse means tiny', false],
                    ['Acute means perpendicular and obtuse means curved', false],
                ],
                'solution' => "Step 1: Acute means sharp (smaller opening) and obtuse means blunt (wider opening).\nAnswer: Acute means sharp and obtuse means blunt",
            ],
            [
                'name' => '[Board S2] Q11. An angle greater than 90° and less than 180° corresponds to:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['More than a quarter turn and less than a half turn', true],
                    ['Less than a quarter turn', false],
                    ['Exactly a half turn', false],
                    ['More than a half turn', false],
                ],
                'solution' => "Step 1: 90° is a quarter turn and 180° is a half turn, so an obtuse angle is between 1/4 and 1/2 turn.\nAnswer: More than a quarter turn and less than a half turn",
            ],
            [
                'name' => '[Board S2] Q12. A circle is divided into 10 equal parts from the centre. What is the degree measure of each angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36°', true],
                    ['30°', false],
                    ['40°', false],
                    ['45°', false],
                ],
                'solution' => "Step 1: 360° ÷ 10 = 36°.\nAnswer: 36°",
            ],
            [
                'name' => '[Board S2] Q13. On an unlabelled semicircular protractor, there is a long mark for every 10° and a medium-sized mark after every:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5°', true],
                    ['1°', false],
                    ['2°', false],
                    ['15°', false],
                ],
                'solution' => "Step 1: Medium marks appear at 5° intervals between the 10° long marks.\nAnswer: 5°",
            ],
            [
                'name' => '[Board S2] Q14. Why does a standard labelled protractor have two sets of numbers (0°–180° inner and outer)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['So angles can be measured easily whether the base arm points to the left or to the right', true],
                    ['Because one scale is for length in cm and the other is for degrees', false],
                    ['Because one scale measures reflex angles above 360°', false],
                    ['So two students can guess at the same time', false],
                ],
                'solution' => "Step 1: Having scales increasing from both right-to-left and left-to-right lets you align 0° with either side.\nAnswer: So angles can be measured easily whether the base arm points to the left or to the right",
            ],
            [
                'name' => '[Board S2] Q15. If an unmarked angle inside a reflex turn measures 100°, what is the measure of the marked reflex angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['260°', true],
                    ['80°', false],
                    ['180°', false],
                    ['280°', false],
                ],
                'solution' => "Step 1: 360° − 100° = 260°.\nAnswer: 260°",
            ],
            [
                'name' => '[Board S2] Q16. When you measure all three angles of any triangle and add them up (Fig. 2.21), what sum do you get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['270°', false],
                    ['360°', false],
                ],
                'solution' => "Step 1: The three angles of any triangle add up to 180°.\nAnswer: 180°",
            ],
            [
                'name' => '[Board S2] Q17. In the letter "Y" drawn with angles 150°, 60°, and 150° around a central point, what is the sum of these three angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360°', true],
                    ['180°', false],
                    ['270°', false],
                    ['300°', false],
                ],
                'solution' => "Step 1: 150° + 60° + 150° = 360° (a full turn around the point).\nAnswer: 360°",
            ],
            [
                'name' => '[Board S2] Q18. In the nested triangle sequence on page 32 (1 triangle, then 1 inner triangle, then 2 inner triangles), the number of acute angles goes 3, 12, 21, ... What is the next number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', true],
                    ['24', false],
                    ['27', false],
                    ['36', false],
                ],
                'solution' => "Step 1: Each inner triangle adds 9 acute angles: 3, 12, 21, 30.\nAnswer: 30",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): An angle of 180° is called a straight angle.\nReason (R): Its two arms lie along a straight line in opposite directions from the vertex.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: A straight angle (180°) has its two arms forming a straight line.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): 360° is divisible by every counting number from 1 to 10.\nReason (R): 360 is not evenly divisible by 7.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: 360 is divisible by 1,2,3,4,5,6,8,9,10, but NOT by 7 (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. Write the correct symbol/notation for: (a) line segment joining S and T, and (b) line passing through S and T.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) ST with a bar on top; (b) ST with a double-headed arrow on top', true],
                    ['(a) ∠ST; (b) ST with one arrow', false],
                    ['(a) ST with a double arrow; (b) ST with a bar', false],
                    ['(a) Point ST; (b) Ray TS', false],
                ],
                'solution' => "Step 1: Line segment uses a bar above ST; line uses a double-headed arrow above ST.\nAnswer: (a) ST with a bar on top; (b) ST with a double-headed arrow on top",
            ],
            [
                'name' => '[Board S2] Q22. Classify each angle as acute, right, obtuse, straight, or reflex: (a) 82°, (b) 195°, (c) 140°, (d) 90°.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Acute, (b) Reflex, (c) Obtuse, (d) Right', true],
                    ['(a) Obtuse, (b) Acute, (c) Reflex, (d) Straight', false],
                    ['(a) Acute, (b) Obtuse, (c) Reflex, (d) Right', false],
                    ['(a) Right, (b) Reflex, (c) Straight, (d) Acute', false],
                ],
                'solution' => "Step 1: 82° < 90° (Acute); 180° < 195° < 360° (Reflex); 90° < 140° < 180° (Obtuse); 90° (Right).\nAnswer: (a) Acute, (b) Reflex, (c) Obtuse, (d) Right",
            ],
            [
                'name' => '[Board S2] Q23. When a semicircle (180°) is folded into 8 equal parts (Fig. 2.19), what is the measure of each equal angle ∠AOB = ∠BOC = ... = ∠HOI?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['22.5° (since 180° ÷ 8 = 22.5°)', true],
                    ['45° (since 180° ÷ 4 = 45°)', false],
                    ['15° (since 180° ÷ 12 = 15°)', false],
                    ['30° (since 180° ÷ 6 = 30°)', false],
                ],
                'solution' => "Step 1: Dividing a straight angle (180°) into 8 equal parts gives 180° ÷ 8 = 22.5°.\nAnswer: 22.5° (since 180° ÷ 8 = 22.5°)",
            ],
            [
                'name' => '[Board S2] Q24. Find the angle between the hands of a clock at (a) 2 o\'clock and (b) 3 o\'clock.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 60°; (b) 90°', true],
                    ['(a) 30°; (b) 60°', false],
                    ['(a) 60°; (b) 120°', false],
                    ['(a) 45°; (b) 90°', false],
                ],
                'solution' => "Step 1: 2 × 30° = 60°; 3 × 30° = 90°.\nAnswer: (a) 60°; (b) 90°",
            ],
            [
                'name' => '[Board S2] Q25. In Game #1 (angle guessing), Team 1 creates an angle of 49° and Team 2 guesses 39°. How many points does Team 2 score, and does a higher or lower score win?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10 points (|49° − 39°|); the team with the lowest score wins', true],
                    ['88 points; the team with the highest score wins', false],
                    ['10 points; the team with the highest score wins', false],
                    ['49 points; the team with the lowest score wins', false],
                ],
                'solution' => "Step 1: Score = |49 − 39| = 10 points. Lowest score wins.\nAnswer: 10 points (|49° − 39°|); the team with the lowest score wins",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. In Fig. 2.6, line DE passes through D, E, O, B, with ray OC branching from O and another ray going up from O. Name five points, one line, and four rays.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Five points: D, E, O, B, C; Line: DE (or DB/OB); Four rays: OC, OB, OE, OD', true],
                    ['Five points: A, B, C, D, E; Line: AC; Four rays: AB, BC, CD, DA', false],
                    ['Five points: D, E, O, B, C; Line: OC; Four rays: DE, ED, BC, CB', false],
                    ['Only two points D and B exist', false],
                ],
                'solution' => "Step 1: Points: D, E, O, B, C. Line: DE (or DO, DB, EO, EB, OB). Rays: OC, OB, OE, OD.\nAnswer: Five points: D, E, O, B, C; Line: DE (or DB/OB); Four rays: OC, OB, OE, OD",
            ],
            [
                'name' => '[Board S2] Q27. In Fig. on page 23 (Q2), rays OA, OX, OY, OB, OC start from O in clockwise order (with ∠AOB being the full span from OA to OB, containing X and Y). Which angle is greater: (a) ∠AOB or ∠XOY, (b) ∠AOB or ∠XOB, (c) ∠XOB or ∠XOC?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) ∠AOB; (b) ∠AOB; (c) Neither, ∠XOB = ∠XOC (since B and C lie on the same ray)', true],
                    ['(a) ∠XOY; (b) ∠XOB; (c) ∠XOC', false],
                    ['(a) ∠AOB; (b) ∠XOB; (c) ∠XOB', false],
                    ['(a) Equal; (b) Equal; (c) ∠XOC', false],
                ],
                'solution' => "Step 1: ∠AOB = ∠AOX + ∠XOY + ∠YOB > ∠XOY and > ∠XOB.\nStep 2: Rays OB and OC are the same ray, so ∠XOB = ∠XOC.\nAnswer: (a) ∠AOB; (b) ∠AOB; (c) Neither, ∠XOB = ∠XOC (since B and C lie on the same ray)",
            ],
            [
                'name' => '[Board S2] Q28. Explain how to find the measure of a reflex angle (such as 260°) using a standard 180° semicircular protractor.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Measure the smaller unmarked angle between the arms (e.g., 100°) and subtract it from 360° (360° − 100° = 260°)', true],
                    ['Read the 180° protractor directly as 260°', false],
                    ['Add 90° to the unmarked angle', false],
                    ['Subtract the unmarked angle from 180°', false],
                ],
                'solution' => "Step 1: A full turn around the vertex is 360°.\nStep 2: Measure the inner (unmarked) angle with the 180° protractor and compute 360° − (inner angle).\nAnswer: Measure the smaller unmarked angle between the arms (e.g., 100°) and subtract it from 360° (360° − 100° = 260°)",
            ],
            [
                'name' => '[Board S2] Q29. On page 35 (unlabelled protractor), ∠KAL = 30°, ∠WAL = 50°, and ∠TAK = 120°. Explain how you read an angle on an unlabelled protractor.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Place vertex at protractor centre and count the 1° units between the two arms using 10° long marks and 5° medium marks', true],
                    ['Measure the distance between the tips of the arms in centimetres', false],
                    ['Always assume every angle is 90°', false],
                    ['Count only the 10° marks and ignore the arms', false],
                ],
                'solution' => "Step 1: Align the vertex with the centre of the protractor.\nStep 2: Count the 1° subdivisions between the two arms (using 10° long marks and 5° medium marks).\nAnswer: Place vertex at protractor centre and count the 1° units between the two arms using 10° long marks and 5° medium marks",
            ],
            [
                'name' => '[Board S2] Q30. Identify the angles in real-life situations from page 45–46: (a) opening a door, (b) swinging on a swing, (c) slanting slabs on a ball-rolling toy.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Vertex at hinge, arms along door edge and wall; (b) Vertex at top support, arms between initial & peak swing positions; (c) Arms are the slab edge and vertical/horizontal reference', true],
                    ['None of these involve angles because there are no protractors attached', false],
                    ['Only the door involves a 180° angle at all times', false],
                    ['The swing angle is measured in kilograms', false],
                ],
                'solution' => "Step 1: Each real-life situation models an angle via rotation or slope between a reference direction and a turned arm.\nAnswer: (a) Vertex at hinge, arms along door edge and wall; (b) Vertex at top support, arms between initial & peak swing positions; (c) Arms are the slab edge and vertical/horizontal reference",
            ],
            [
                'name' => '[Board S2] Q31. On page 42 (Q7), rays QP, QR, QS, QT start from Q. If ∠PQR = 45°, ∠PQS = 100°, and ∠PQT = 150°, find ∠RQS and ∠SQT.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['∠RQS = 55° and ∠SQT = 50°', true],
                    ['∠RQS = 45° and ∠SQT = 100°', false],
                    ['∠RQS = 50° and ∠SQT = 55°', false],
                    ['∠RQS = 145° and ∠SQT = 250°', false],
                ],
                'solution' => "Step 1: ∠RQS = ∠PQS − ∠PQR = 100° − 45° = 55°.\nStep 2: ∠SQT = ∠PQT − ∠PQS = 150° − 100° = 50°.\nAnswer: ∠RQS = 55° and ∠SQT = 50°",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. A circle is divided into 1, 2, 3, 4, 5, 6, 8, 9, 10, and 12 equal parts (page 34). Write the degree measure of one part in each of these 10 cases.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['360°, 180°, 120°, 90°, 72°, 60°, 45°, 40°, 36°, 30°', true],
                    ['360°, 180°, 120°, 90°, 75°, 60°, 45°, 40°, 35°, 30°', false],
                    ['360°, 180°, 90°, 45°, 22.5°, 15°, 10°, 5°, 2°, 1°', false],
                    ['180°, 90°, 60°, 45°, 36°, 30°, 22.5°, 20°, 18°, 15°', false],
                ],
                'solution' => "Step 1: Divide 360° by 1, 2, 3, 4, 5, 6, 8, 9, 10, 12 respectively.\nAnswer: 360°, 180°, 120°, 90°, 72°, 60°, 45°, 40°, 36°, 30°",
            ],
            [
                'name' => '[Board S2] Q33. On page 36, six rays OP, OQ, OR, OS, OT, OU meet at O on a protractor (OP at 0° outer? Wait: OP at 180° outer / 0° inner, OQ at 35° inner, OR at 95° inner, OS at 125° inner, OT at 160° inner, OU at 180° inner). Using the solutions on page [7]: ∠POQ=35°, ∠POR=95°, ∠POS=125°, ∠POT=160°. Find ∠QOR, ∠QOS, ∠ROS, ∠SOT, and ∠TOU.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['∠QOR = 60°, ∠QOS = 90°, ∠ROS = 30°, ∠SOT = 35°, ∠TOU = 20°', true],
                    ['∠QOR = 35°, ∠QOS = 60°, ∠ROS = 90°, ∠SOT = 20°, ∠TOU = 35°', false],
                    ['∠QOR = 55°, ∠QOS = 85°, ∠ROS = 35°, ∠SOT = 30°, ∠TOU = 25°', false],
                    ['∠QOR = 60°, ∠QOS = 95°, ∠ROS = 30°, ∠SOT = 40°, ∠TOU = 20°', false],
                ],
                'solution' => "Step 1: ∠QOR = 95°−35° = 60°; ∠QOS = 125°−35° = 90°; ∠ROS = 125°−95° = 30°; ∠SOT = 160°−125° = 35°; ∠TOU = 180°−160° = 20°.\nAnswer: ∠QOR = 60°, ∠QOS = 90°, ∠ROS = 30°, ∠SOT = 35°, ∠TOU = 20°",
            ],
            [
                'name' => '[Board S2] Q34. Describe four common mistakes students make when using a protractor ("Mind the Mistake, Mend the Mistake!", page 44) and explain how to fix each one.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1) Vertex off centre; 2) Arm not on 0°; 3) Wrong scale (inner/outer); 4) Measuring from edge instead of baseline — fix by aligning centre on vertex, one arm on 0°, and counting from 0°', true],
                    ['1) Using a ruler; 2) Using a pencil; 3) Drawing straight lines; 4) Naming angles with 3 letters', false],
                    ['1) Measuring in degrees; 2) Using 180° for straight angle; 3) Using 90° for right angle', false],
                    ['Protractors never produce mistakes regardless of placement', false],
                ],
                'solution' => "Step 1: Correct protractor usage requires: (a) centre on vertex, (b) one arm on the 0° baseline, (c) reading from the scale that starts at 0° on that arm.\nAnswer: 1) Vertex not placed at protractor centre; 2) Base arm not aligned with 0° line; 3) Reading the wrong scale (inner vs outer); 4) Measuring from the edge instead of the 0° baseline — fix by aligning centre on vertex, one arm on 0°, and counting from that 0°",
            ],
            [
                'name' => '[Board S2] Q35. Four non-collinear points A, B, C, D (no three on a line) are marked on paper and all lines through pairs of points are drawn. List the 6 lines and name at least 8 angles formed.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['6 lines: AB, BC, CD, DA, AC, BD; Angles include ∠BAC, ∠CAD, ∠BAD, ∠ADB, ∠BDC, ∠ADC, ∠DCA, ∠ACB (12 total)', true],
                    ['4 lines: AB, BC, CD, DA; Angles: ∠A, ∠B, ∠C, ∠D only', false],
                    ['6 lines: AA, BB, CC, DD, AB, CD; Angles: 2 total', false],
                    ['3 lines: AB, BC, CA; Angles: 3 total', false],
                ],
                'solution' => "Step 1: 6 lines: AB, BC, CD, DA, AC, BD.\nStep 2: At each of the 4 vertices there are 3 angles (total 12): e.g. ∠BAC, ∠CAD, ∠BAD, ∠ADB, ∠BDC, ∠ADC, ∠DCA, ∠ACB, ∠DCB, ∠CBD, ∠DBA, ∠CBA.\nAnswer: 6 lines: AB, BC, CD, DA, AC, BD; Angles include ∠BAC, ∠CAD, ∠BAD, ∠ADB, ∠BDC, ∠ADC, ∠DCA, ∠ACB (12 total)",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Folding a Rectangular Sheet:\nA student folds a rectangular sheet of paper ABCD along a slanting crease EF (where E is on AB and F is on CD), forming four angles at the crease: ∠AEF, ∠BEF, ∠DFE, and ∠CFE.\n(i) Which two angles are obtuse (larger than 90°) and which two are acute (smaller than 90°) when the fold is slanted?\n(ii) What is the sum of ∠AEF and ∠BEF?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Two angles (e.g., ∠AEF and ∠CFE) are obtuse and the other two (∠BEF and ∠DFE) are acute; (ii) 180° (a straight angle)', true],
                    ['(i) All four are right angles; (ii) 90°', false],
                    ['(i) All four are acute; (ii) 360°', false],
                    ['(i) Two are straight angles; (ii) 100°', false],
                ],
                'solution' => "Step 1: A slanted fold across parallel edges forms two acute and two obtuse angles.\nStep 2: ∠AEF and ∠BEF lie along straight edge AB, so they form a straight angle of 180°.\nAnswer: (i) Two angles (e.g., ∠AEF and ∠CFE) are obtuse and the other two (∠BEF and ∠DFE) are acute; (ii) 180° (a straight angle)",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Nested Triangles Angle Pattern:\nOn page 32 (Q4), Figure 1 is an equilateral-style triangle (3 acute angles). Figure 2 places 1 inverted triangle inside (12 acute angles). Figure 3 places another inner triangle inside the middle triangle (21 acute angles).\n(i) How many acute angles will the 4th figure have?\n(ii) State the rule/pattern for the sequence 3, 12, 21, ...",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 30 acute angles; (ii) Each new inner triangle adds 9 acute angles (3×1, 3×4, 3×7, 3×10, ...)', true],
                    ['(i) 27 acute angles; (ii) Add 6 each time', false],
                    ['(i) 36 acute angles; (ii) Multiply by 2 each time', false],
                    ['(i) 24 acute angles; (ii) Add 3 each time', false],
                ],
                'solution' => "Step 1: 3, 12 (+9), 21 (+9), 30 (+9).\nStep 2: Each inner triangle adds 3×3 = 9 acute angles (3×(3k+1) where k = 0, 1, 2, 3, ...).\nAnswer: (i) 30 acute angles; (ii) Each new inner triangle adds 9 acute angles (3×1, 3×4, 3×7, 3×10, ...)",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Letter 'M' and Letter 'Y' Design:\nIn an art class, students draw capital letters using exact protractor measurements.\n(i) A student draws the letter 'M' with two side angles of 40° each and a middle angle of 60°. Classify all three angles.\n(ii) Another student draws the letter 'Y' with angles 150°, 60°, and 150° around the junction. Classify these three angles.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) All three angles in M (40°, 60°, 40°) are acute; (ii) In Y, 60° is acute and both 150° angles are obtuse', true],
                    ['(i) All three in M are obtuse; (ii) In Y, all three are right angles', false],
                    ['(i) 40° is acute, 60° is right; (ii) 150° is reflex', false],
                    ['(i) 40° and 60° are straight; (ii) 150° is acute', false],
                ],
                'solution' => "Step 1: 40° < 90° and 60° < 90° → acute.\nStep 2: 90° < 150° < 180° → obtuse.\nAnswer: (i) All three angles in M (40°, 60°, 40°) are acute; (ii) In Y, 60° is acute and both 150° angles are obtuse",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Lines and Angles, Board Set-2',
            $questionsData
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
