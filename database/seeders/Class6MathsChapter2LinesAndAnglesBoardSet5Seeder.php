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

class Class6MathsChapter2LinesAndAnglesBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. Which geometric figure has no length, breadth, or height, and represents an exact location?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A point', true],
                    ['A line', false],
                    ['A ray', false],
                    ['A line segment', false],
                ],
                'solution' => "Step 1: A point determines a precise location and has no length, breadth, or height.\nAnswer: A point",
            ],
            [
                'name' => '[Board S5] Q2. If a line segment AB is extended beyond A in one direction and beyond B in the other direction without any end, it forms:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Line AB', true],
                    ['Ray AB', false],
                    ['Angle AB', false],
                    ['Point AB', false],
                ],
                'solution' => "Step 1: Extending endlessly in both directions gives line AB.\nAnswer: Line AB",
            ],
            [
                'name' => '[Board S5] Q3. A ray denoted by DP has its starting (initial) point at:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['D', true],
                    ['P', false],
                    ['Midpoint of DP', false],
                    ['No starting point', false],
                ],
                'solution' => "Step 1: In ray DP, the first letter D is the starting point.\nAnswer: D",
            ],
            [
                'name' => '[Board S5] Q4. An angle is formed by two rays having:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A common starting point (vertex)', true],
                    ['No common point', false],
                    ['Four end points', false],
                    ['Curved arms', false],
                ],
                'solution' => "Step 1: Two rays with a common starting point (vertex) form an angle.\nAnswer: A common starting point (vertex)",
            ],
            [
                'name' => '[Board S5] Q5. To indicate an angle in a diagram (as in Fig. 2.9), we draw:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A small curve (arc) at the vertex between the two arms', true],
                    ['A circle far away from the vertex', false],
                    ['A dotted square on one arm', false],
                    ['A capital letter outside the page', false],
                ],
                'solution' => "Step 1: A small curve at the vertex marks the angle.\nAnswer: A small curve (arc) at the vertex between the two arms",
            ],
            [
                'name' => '[Board S5] Q6. Which of the following is NOT an example of angles formed by rotation?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A single stationary marble on a flat table', true],
                    ['Opening a pair of scissors', false],
                    ['Opening the cover of a book', false],
                    ['Turning the arms of a compass', false],
                ],
                'solution' => "Step 1: Scissors, book covers, and compasses involve turning one arm relative to another.\nAnswer: A single stationary marble on a flat table",
            ],
            [
                'name' => '[Board S5] Q7. A half of a full turn measures:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['360°', false],
                    ['45°', false],
                ],
                'solution' => "Step 1: 1/2 × 360° = 180°.\nAnswer: 180°",
            ],
            [
                'name' => '[Board S5] Q8. Two right angles placed together at a common vertex and arm form:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A straight angle (180°)', true],
                    ['An acute angle', false],
                    ['A reflex angle', false],
                    ['A full turn (360°)', false],
                ],
                'solution' => "Step 1: 90° + 90° = 180° (a straight angle).\nAnswer: A straight angle (180°)",
            ],
            [
                'name' => '[Board S5] Q9. Which of the following is an acute angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35°', true],
                    ['90°', false],
                    ['140°', false],
                    ['195°', false],
                ],
                'solution' => "Step 1: 35° lies between 0° and 90°.\nAnswer: 35°",
            ],
            [
                'name' => '[Board S5] Q10. Which of the following is an obtuse angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['134°', true],
                    ['82°', false],
                    ['180°', false],
                    ['260°', false],
                ],
                'solution' => "Step 1: 134° lies between 90° and 180°.\nAnswer: 134°",
            ],
            [
                'name' => '[Board S5] Q11. What tool is used to measure and draw angles in degrees?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Protractor', true],
                    ['Divider only', false],
                    ['Beam balance', false],
                    ['Thermometer', false],
                ],
                'solution' => "Step 1: A protractor measures and draws angles in degrees.\nAnswer: Protractor",
            ],
            [
                'name' => '[Board S5] Q12. A circle is divided into 3 equal parts from the centre. What is the angle of each part?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120°', true],
                    ['90°', false],
                    ['60°', false],
                    ['72°', false],
                ],
                'solution' => "Step 1: 360° ÷ 3 = 120°.\nAnswer: 120°",
            ],
            [
                'name' => '[Board S5] Q13. In a handmade paper protractor, folding a quarter circle (90°) in half gives:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45°', true],
                    ['30°', false],
                    ['22.5°', false],
                    ['60°', false],
                ],
                'solution' => "Step 1: Half of 90° is 45°.\nAnswer: 45°",
            ],
            [
                'name' => '[Board S5] Q14. In Fig. 2.20, folding a 180° semicircle into 8 equal parts creates creases at 0°, 22.5°, 45°, 67.5°, 90°, 112.5°, 135°, 157.5°, 180°. What is 180° − 45°?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['135°', true],
                    ['125°', false],
                    ['145°', false],
                    ['157.5°', false],
                ],
                'solution' => "Step 1: 180° − 45° = 135°.\nAnswer: 135°",
            ],
            [
                'name' => '[Board S5] Q15. At 1 o\'clock, what is the angle between the hour and minute hands of a clock?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30°', true],
                    ['15°', false],
                    ['60°', false],
                    ['45°', false],
                ],
                'solution' => "Step 1: 360° ÷ 12 = 30°.\nAnswer: 30°",
            ],
            [
                'name' => '[Board S5] Q16. On page 53 (Q4), the letter "M" is drawn with two side angles of 40° each and a middle angle of 60°. What is the sum of these three angles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['140°', true],
                    ['100°', false],
                    ['180°', false],
                    ['120°', false],
                ],
                'solution' => "Step 1: 40° + 60° + 40° = 140°.\nAnswer: 140°",
            ],
            [
                'name' => '[Board S5] Q17. In the Ashoka Chakra (24 spokes), what is the largest acute angle between two spokes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['75°', true],
                    ['60°', false],
                    ['85°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: Spokes are 15° apart; 5 × 15° = 75° is the largest multiple less than 90°.\nAnswer: 75°",
            ],
            [
                'name' => '[Board S5] Q18. What is the smallest whole-number angle x (in degrees) that satisfies the chapter puzzle (4x is acute, 5x is obtuse)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['19°', true],
                    ['18°', false],
                    ['20°', false],
                    ['22°', false],
                ],
                'solution' => "Step 1: 5x > 90° ⇒ x > 18°, so the smallest whole-number possibility is 19°.\nAnswer: 19°",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): Two lines that meet at 90° are called perpendicular lines.\nReason (R): A 90° angle is a right angle.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Lines meeting at a right angle (90°) are perpendicular.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): An angle of 180° is an obtuse angle.\nReason (R): Obtuse angles are strictly greater than 90° and strictly less than 180°.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: 180° is a straight angle, not an obtuse angle (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. Explain what "angle bisector" means and how paper folding produces one.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['An angle bisector divides an angle into two equal halves; folding one arm onto the other creates the crease as the bisector', true],
                    ['An angle bisector doubles an angle; folding perpendicular to one arm creates it', false],
                    ['An angle bisector is always 180°', false],
                    ['Paper folding cannot bisect angles', false],
                ],
                'solution' => "Step 1: Folding one arm of an angle onto the other divides the angle into two equal halves along the crease.\nAnswer: An angle bisector divides an angle into two equal halves; folding one arm onto the other creates the crease as the bisector",
            ],
            [
                'name' => '[Board S5] Q22. Classify these angles: (a) 75°, (b) 102°, (c) 180°, (d) 258°.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Acute, (b) Obtuse, (c) Straight, (d) Reflex', true],
                    ['(a) Acute, (b) Right, (c) Obtuse, (d) Reflex', false],
                    ['(a) Obtuse, (b) Acute, (c) Straight, (d) Full', false],
                    ['(a) Acute, (b) Obtuse, (c) Reflex, (d) Straight', false],
                ],
                'solution' => "Step 1: 75° < 90° (Acute); 90° < 102° < 180° (Obtuse); 180° (Straight); 180° < 258° < 360° (Reflex).\nAnswer: (a) Acute, (b) Obtuse, (c) Straight, (d) Reflex",
            ],
            [
                'name' => '[Board S5] Q23. Find the degree measure of each angle when a circle is divided into (a) 8 equal parts and (b) 10 equal parts.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 45°; (b) 36°', true],
                    ['(a) 40°; (b) 30°', false],
                    ['(a) 45°; (b) 30°', false],
                    ['(a) 60°; (b) 36°', false],
                ],
                'solution' => "Step 1: 360° ÷ 8 = 45°; 360° ÷ 10 = 36°.\nAnswer: (a) 45°; (b) 36°",
            ],
            [
                'name' => '[Board S5] Q24. On page 30 (Q4), name the angles marked in the figure where rays TP, TQ, TR share vertex T.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠RTQ and ∠RTP (or ∠QTR and ∠PTR)', true],
                    ['∠TQR and ∠TPR', false],
                    ['∠PQR only', false],
                    ['∠T only', false],
                ],
                'solution' => "Step 1: Vertex T is the middle letter for the marked angles ∠RTQ and ∠RTP.\nAnswer: ∠RTQ and ∠RTP (or ∠QTR and ∠PTR)",
            ],
            [
                'name' => '[Board S5] Q25. Why is a 360-part circle useful for dividing into 12 or 24 equal parts?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because 360 is evenly divisible by both 12 (giving 30°) and 24 (giving 15°), matching months in a year and hours in a day', true],
                    ['Because 360 ÷ 12 = 12° and 360 ÷ 24 = 24°', false],
                    ['Because 360 is an odd number', false],
                    ['Because 360 is only divisible by 10', false],
                ],
                'solution' => "Step 1: 360 ÷ 12 = 30 and 360 ÷ 24 = 15, both exact whole numbers.\nAnswer: Because 360 is evenly divisible by both 12 (giving 30°) and 24 (giving 15°), matching months in a year and hours in a day",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. Describe how to compare two angles ∠ABC and ∠PQR by superimposition and tell when one is larger or both are equal.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Place ∠ABC over ∠PQR so vertices B and Q overlap and arm BC lies on QR; if BA lies inside ∠PQR then ∠PQR is larger, and if BA overlaps QP then both are equal', true],
                    ['Compare the lengths of BA and QP with a ruler', false],
                    ['Place the vertices far apart and compare heights', false],
                    ['Superimposition only works for 90° angles', false],
                ],
                'solution' => "Step 1: Align vertices and one pair of rays. The ray that rotates further gives the larger angle; overlapping both rays means equal angles.\nAnswer: Place ∠ABC over ∠PQR so vertices B and Q overlap and arm BC lies on QR; if BA lies inside ∠PQR then ∠PQR is larger, and if BA overlaps QP then both are equal",
            ],
            [
                'name' => '[Board S5] Q27. Explain why the sum of the three angles of the letter "Y" (150°, 60°, 150°) equals 360°, and why the middle of "M" (60°) and side angles (40°, 40°) do not need to add to 360°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['In "Y", the three angles meet around a single vertex forming a full turn (360°); in "M", the three angles are at three separate vertices', true],
                    ['In "Y", the angles form a triangle; in "M", they form a circle', false],
                    ['Angles at a single vertex always add to 180°', false],
                    ['Because "M" has 40° + 60° + 40° = 360°', false],
                ],
                'solution' => "Step 1: Angles around one point make a full turn = 360°. Angles at different vertices do not share a single full turn.\nAnswer: In \"Y\", the three angles meet around a single vertex forming a full turn (360°); in \"M\", the three angles are at three separate vertices",
            ],
            [
                'name' => '[Board S5] Q28. On page 38 (Q2), you are asked to draw angles of 110°, 40°, 75°, 112°, and 134°. Classify all five angles before drawing them.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Acute: 40°, 75°; Obtuse: 110°, 112°, 134°', true],
                    ['Acute: 40°, 75°, 110°; Obtuse: 112°, 134°', false],
                    ['Right: 75°; Obtuse: 110°, 112°, 134°; Acute: 40°', false],
                    ['All five are obtuse angles', false],
                ],
                'solution' => "Step 1: < 90°: 40°, 75° (acute). Between 90° and 180°: 110°, 112°, 134° (obtuse).\nAnswer: Acute: 40°, 75°; Obtuse: 110°, 112°, 134°",
            ],
            [
                'name' => '[Board S5] Q29. In Fig. 2.23 (page 49), lines AB and CD are crossed by three slanted lines forming angles such as ∠CAP, ∠ACD, ∠APL, ∠DLP, ∠PRS, ∠LSR, ∠BRS. Explain how you would estimate and then verify these angles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['First estimate visually by comparing to 90° (acute < 90°, obtuse > 90°), then place protractor centre at each vertex and align one arm with 0° to record actual degree measures', true],
                    ['Measure line lengths with a ruler and call them degrees', false],
                    ['Assume every angle in Fig. 2.23 is 90°', false],
                    ['Only measure ∠CAP and copy that number for all angles', false],
                ],
                'solution' => "Step 1: Estimate against benchmarks (45°, 90°, 135°), then measure with a protractor.\nAnswer: First estimate visually by comparing to 90° (acute < 90°, obtuse > 90°), then place protractor centre at each vertex and align one arm with 0° to record actual degree measures",
            ],
            [
                'name' => '[Board S5] Q30. Explain why a paper protractor with only 22.5°, 45°, 67.5°, 90°, 112.5°, 135°, 157.5°, 180° markings cannot give exact readings for angles like 42° and 116° (page 41, Q3).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because 42° and 116° are not multiples of 22.5°, so they fall between the folded creases and require 1° subdivisions on a standard protractor', true],
                    ['Because paper protractors cannot measure acute angles', false],
                    ['Because 42° is a reflex angle', false],
                    ['Because a standard protractor only measures multiples of 45°', false],
                ],
                'solution' => "Step 1: The handmade folded protractor only marks multiples of 22.5°, whereas 42° and 116° require 1° markings.\nAnswer: Because 42° and 116° are not multiples of 22.5°, so they fall between the folded creases and require 1° subdivisions on a standard protractor",
            ],
            [
                'name' => '[Board S5] Q31. On page 46 (Q4), a toy has slanting slabs attached to its sides so balls roll down. How do angles describe the slopes of the slabs, and what are the arms of each angle?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Larger angle means steeper slope (faster roll); one arm is the visible slab edge and the other arm is the vertical side or horizontal reference line', true],
                    ['Smaller angle means steeper slope; there are no arms', false],
                    ['Only the ball is an arm of the angle', false],
                    ['Angles cannot describe slopes', false],
                ],
                'solution' => "Step 1: Slope is described by the angle between the slab edge (visible arm) and the reference edge/horizontal.\nAnswer: Larger angle means steeper slope (faster roll); one arm is the visible slab edge and the other arm is the vertical side or horizontal reference line",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. Using the Summary of Chapter 2 (page 54), write clear definitions for: (a) Point, (b) Line segment, (c) Line, (d) Ray, and (e) Angle (including vertex and arms).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Point: location (capital letter); Line segment: shortest distance between 2 points (ST̄); Line: segment extended endlessly both ways (ST↔); Ray: starts at D, endless one way (DP→); Angle: 2 rays OP→, OM→ from common vertex O (arms OP→, OM→)', true],
                    ['Line segment extends endlessly; Line has 2 end points; Ray has 2 vertices', false],
                    ['Angle has 1 ray and 2 vertices', false],
                    ['Point has length 1 cm; Line has length 10 cm', false],
                ],
                'solution' => "Step 1: State each summary definition accurately with its notation.\nAnswer: Point: location (capital letter); Line segment: shortest distance between 2 points (ST̄); Line: segment extended endlessly both ways (ST↔); Ray: starts at D, endless one way (DP→); Angle: 2 rays OP→, OM→ from common vertex O (arms OP→, OM→)",
            ],
            [
                'name' => '[Board S5] Q33. Explain how to construct a handmade protractor from a circle of paper, showing the fraction of a full turn and the degree measure at each of the first 4 folding steps.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Step 1 (1/2 turn): 180°; Step 2 (1/4 turn): 90°; Step 3 (1/8 turn): 45° and 135°; Step 4 (1/16 turn): 22.5°, 67.5°, 112.5°, 157.5°', true],
                    ['Step 1: 90°; Step 2: 60°; Step 3: 30°; Step 4: 15°', false],
                    ['Step 1: 180°; Step 2: 120°; Step 3: 60°; Step 4: 30°', false],
                    ['Step 1: 360°; Step 2: 90°; Step 3: 10°; Step 4: 1°', false],
                ],
                'solution' => "Step 1: Halving 360° repeatedly gives 180°, 90°, 45°, 22.5°, and their complements in 180°.\nAnswer: Step 1 (1/2 turn): 180°; Step 2 (1/4 turn): 90°; Step 3 (1/8 turn): 45° and 135°; Step 4 (1/16 turn): 22.5°, 67.5°, 112.5°, 157.5°",
            ],
            [
                'name' => '[Board S5] Q34. Explain why the puzzle on page 54 ("4 times my measure is acute, 5 times my measure is obtuse") gives the exact whole-number answers 19°, 20°, 21°, 22°, and check each one.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['19° (4×19=76° acute, 5×19=95° obtuse); 20° (80°, 100°); 21° (84°, 105°); 22° (88°, 110°); 18° fails (5×18=90° right) and 23° fails (4×23=92° obtuse)', true],
                    ['18°, 19°, 20°, 21° all work because 90° is obtuse', false],
                    ['23°, 24°, 25° work because 4×23 = 92° is acute', false],
                    ['Only 20° works', false],
                ],
                'solution' => "Step 1: Check 18° (5×18=90° right, fails), 19°–22° (4x<90 and 90<5x<180, all pass), 23° (4×23=92° obtuse, fails).\nAnswer: 19° (4×19=76° acute, 5×19=95° obtuse); 20° (80°, 100°); 21° (84°, 105°); 22° (88°, 110°); 18° fails (5×18=90° right) and 23° fails (4×23=92° obtuse)",
            ],
            [
                'name' => '[Board S5] Q35. On page 50 (Q3), explain the step-by-step method to copy an existing angle ∠IHJ using a protractor and ruler so that the new angle has the exact same degree measure.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1) Measure ∠IHJ with a protractor (say 116°); 2) Draw a new base ray; 3) Place protractor centre at its vertex, align 0°; 4) Mark a dot at 116°; 5) Join vertex to the dot with a ruler', true],
                    ['1) Measure the lengths of HI and HJ in cm; 2) Draw two segments of those lengths at any angle', false],
                    ['1) Guess the angle by eye; 2) Draw freehand', false],
                    ['1) Cut the textbook page with scissors', false],
                ],
                'solution' => "Step 1: Measure the given angle with a protractor, then use the protractor and ruler to construct an angle of that exact degree measure.\nAnswer: 1) Measure ∠IHJ with a protractor (say 116°); 2) Draw a new base ray; 3) Place protractor centre at its vertex, align 0°; 4) Mark a dot at 116°; 5) Join vertex to the dot with a ruler",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Straight & Right Angles in a Figure:\nIn the 'Let's Explore' figure on page 53, points B, E, R lie on a straight line, ray ES is perpendicular to BR (∠SER = 90°), and ray ET makes ∠TER = 80°.\n(i) Find ∠BET and classify it.\n(ii) Find ∠SET and classify it.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ∠BET = 100° (Obtuse angle); (ii) ∠SET = 10° (Acute angle)', true],
                    ['(i) ∠BET = 80° (Acute); (ii) ∠SET = 20° (Acute)', false],
                    ['(i) ∠BET = 100° (Reflex); (ii) ∠SET = 10° (Right)', false],
                    ['(i) ∠BET = 90° (Right); (ii) ∠SET = 80° (Acute)', false],
                ],
                'solution' => "Step 1: ∠BET = 180° − 80° = 100° (obtuse).\nStep 2: ∠SET = 90° − 80° = 10° (acute).\nAnswer: (i) ∠BET = 100° (Obtuse angle); (ii) ∠SET = 10° (Acute angle)",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Protractor Readings on Page 42:\nIn Q7 on page 42, rays QP, QR, QS, QT start from vertex Q, with ∠PQR = 45°, ∠PQS = 100°, and ∠PQT = 150°.\n(i) Classify ∠PQR, ∠PQS, and ∠PQT.\n(ii) Find the angle ∠RQT between rays QR and QT.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ∠PQR = 45° (Acute), ∠PQS = 100° (Obtuse), ∠PQT = 150° (Obtuse); (ii) ∠RQT = 105° (150° − 45°)', true],
                    ['(i) All three are acute; (ii) ∠RQT = 195°', false],
                    ['(i) ∠PQR is acute, ∠PQS is right, ∠PQT is reflex; (ii) ∠RQT = 55°', false],
                    ['(i) ∠PQR is acute, ∠PQS & ∠PQT are obtuse; (ii) ∠RQT = 50°', false],
                ],
                'solution' => "Step 1: 45° is acute; 100° and 150° are obtuse.\nStep 2: ∠RQT = ∠PQT − ∠PQR = 150° − 45° = 105°.\nAnswer: (i) ∠PQR = 45° (Acute), ∠PQS = 100° (Obtuse), ∠PQT = 150° (Obtuse); (ii) ∠RQT = 105° (150° − 45°)",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Bicycle Frame Angles:\nIn Figure it Out Q1 (page 19), a bicycle frame has vertices A, B, C, D where metal rods meet at angles such as ∠BDC.\n(i) For ∠BDC, name its vertex and its two arms.\n(ii) If the bicycle frame is drawn smaller on a notebook page without changing its shape, what happens to the measure of ∠BDC?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Vertex is D, arms are rays DC and DB; (ii) The measure of ∠BDC stays the same because arm length does not affect angle size', true],
                    ['(i) Vertex is B, arms are BC and BD; (ii) The angle becomes smaller', false],
                    ['(i) Vertex is C; (ii) The angle becomes 0°', false],
                    ['(i) Vertex is D; (ii) The angle doubles', false],
                ],
                'solution' => "Step 1: In ∠BDC, D is the vertex and DC, DB are the arms.\nStep 2: Scaling down rod lengths keeps the angle measure unchanged.\nAnswer: (i) Vertex is D, arms are rays DC and DB; (ii) The measure of ∠BDC stays the same because arm length does not affect angle size",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Lines and Angles, Board Set-5',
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
