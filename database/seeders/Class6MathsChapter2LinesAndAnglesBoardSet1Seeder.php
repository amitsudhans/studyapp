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

class Class6MathsChapter2LinesAndAnglesBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. Which geometric idea determines a precise location and has no length, breadth, or height?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Point', true],
                    ['Line segment', false],
                    ['Ray', false],
                    ['Angle', false],
                ],
                'solution' => "Step 1: A point determines a precise location and has no length, breadth, or height.\nAnswer: Point",
            ],
            [
                'name' => '[Board S1] Q2. The shortest path between two points A and B (including A and B) is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Line segment AB', true],
                    ['Ray AB', false],
                    ['Angle AB', false],
                    ['Reflex AB', false],
                ],
                'solution' => "Step 1: The shortest path connecting two end points A and B is the line segment AB.\nAnswer: Line segment AB",
            ],
            [
                'name' => '[Board S1] Q3. How many different lines can be drawn passing through two given distinct points?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Exactly 1', true],
                    ['2', false],
                    ['4', false],
                    ['Infinitely many', false],
                ],
                'solution' => "Step 1: Any two distinct points determine a unique line passing through both of them.\nAnswer: Exactly 1",
            ],
            [
                'name' => '[Board S1] Q4. How many lines can be drawn passing through a single given point on a sheet of paper?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Infinitely many (uncountable)', true],
                    ['Only 1', false],
                    ['Only 2', false],
                    ['Only 4', false],
                ],
                'solution' => "Step 1: Infinitely many lines can pass through a single point.\nAnswer: Infinitely many (uncountable)",
            ],
            [
                'name' => '[Board S1] Q5. A portion of a line that starts at one point and goes on endlessly in one direction is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Ray', true],
                    ['Line segment', false],
                    ['Vertex', false],
                    ['Polygon', false],
                ],
                'solution' => "Step 1: A ray has one starting (initial) point and extends endlessly in one direction.\nAnswer: Ray",
            ],
            [
                'name' => '[Board S1] Q6. In naming the angle ∠DBE, which letter represents the vertex of the angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['B', true],
                    ['D', false],
                    ['E', false],
                    ['Both D and E', false],
                ],
                'solution' => "Step 1: When naming an angle with three letters, the vertex is always written as the middle letter (B).\nAnswer: B",
            ],
            [
                'name' => '[Board S1] Q7. The size of an angle depends on:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The amount of rotation or turn between its two arms', true],
                    ['The length of its arms', false],
                    ['The thickness of the pencil used', false],
                    ['The colour of the paper', false],
                ],
                'solution' => "Step 1: An angle's size is the amount of rotation needed about the vertex to move one arm to the other.\nAnswer: The amount of rotation or turn between its two arms",
            ],
            [
                'name' => '[Board S1] Q8. What is the degree measure of a straight angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['360°', false],
                    ['45°', false],
                ],
                'solution' => "Step 1: A straight angle is a half turn = 1/2 of 360° = 180°.\nAnswer: 180°",
            ],
            [
                'name' => '[Board S1] Q9. A right angle represents what fraction of a full turn?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4 of a full turn', true],
                    ['1/2 of a full turn', false],
                    ['1/8 of a full turn', false],
                    ['1/3 of a full turn', false],
                ],
                'solution' => "Step 1: 90° out of 360° is 90/360 = 1/4 of a full turn.\nAnswer: 1/4 of a full turn",
            ],
            [
                'name' => '[Board S1] Q10. Two lines that meet at a right angle (90°) are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Perpendicular lines', true],
                    ['Parallel lines', false],
                    ['Reflex lines', false],
                    ['Curved lines', false],
                ],
                'solution' => "Step 1: Lines that intersect at 90° are called perpendicular lines.\nAnswer: Perpendicular lines",
            ],
            [
                'name' => '[Board S1] Q11. An angle measuring 65° is classified as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An acute angle', true],
                    ['A right angle', false],
                    ['An obtuse angle', false],
                    ['A reflex angle', false],
                ],
                'solution' => "Step 1: Angles greater than 0° and less than 90° are acute angles.\nAnswer: An acute angle",
            ],
            [
                'name' => '[Board S1] Q12. An angle measuring 130° is classified as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An obtuse angle', true],
                    ['An acute angle', false],
                    ['A right angle', false],
                    ['A straight angle', false],
                ],
                'solution' => "Step 1: Angles greater than 90° and less than 180° are obtuse angles.\nAnswer: An obtuse angle",
            ],
            [
                'name' => '[Board S1] Q13. An angle measuring 260° is classified as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A reflex angle', true],
                    ['An obtuse angle', false],
                    ['A straight angle', false],
                    ['An acute angle', false],
                ],
                'solution' => "Step 1: Angles greater than 180° and less than 360° are reflex angles.\nAnswer: A reflex angle",
            ],
            [
                'name' => '[Board S1] Q14. A circle is divided into 8 equal parts from the centre. What is the degree measure of each angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45°', true],
                    ['36°', false],
                    ['60°', false],
                    ['30°', false],
                ],
                'solution' => "Step 1: 360° ÷ 8 = 45°.\nAnswer: 45°",
            ],
            [
                'name' => '[Board S1] Q15. On a standard protractor, if one ray of an angle passes through 20° and the other passes through 55° on the outer scale, what is the measure of the angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35°', true],
                    ['75°', false],
                    ['20°', false],
                    ['55°', false],
                ],
                'solution' => "Step 1: 55° − 20° = 35°.\nAnswer: 35°",
            ],
            [
                'name' => '[Board S1] Q16. What is the angle between the hour and minute hands of a clock at 4 o\'clock?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120°', true],
                    ['90°', false],
                    ['60°', false],
                    ['150°', false],
                ],
                'solution' => "Step 1: Each hour mark is 360° ÷ 12 = 30°. At 4 o'clock, 4 × 30° = 120°.\nAnswer: 120°",
            ],
            [
                'name' => '[Board S1] Q17. In the Ashoka Chakra with 24 equally spaced spokes, what is the angle between two adjacent spokes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15°', true],
                    ['12°', false],
                    ['24°', false],
                    ['30°', false],
                ],
                'solution' => "Step 1: 360° ÷ 24 = 15°.\nAnswer: 15°",
            ],
            [
                'name' => '[Board S1] Q18. A line that divides a given angle into two equal halves is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An angle bisector', true],
                    ['A straight angle', false],
                    ['A reflex arm', false],
                    ['A diameter', false],
                ],
                'solution' => "Step 1: Bisecting an angle divides it into two equal parts; the dividing line is the angle bisector.\nAnswer: An angle bisector",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): Shortening the arms of an angle with scissors does not change the measure of the angle.\nReason (R): The size of an angle depends on the amount of rotation between the two rays, not on the lengths drawn for its arms.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Cutting the arms shorter leaves the rotation between the arms unchanged.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): Ray OA and ray AO represent the exact same ray.\nReason (R): Ray OA starts at O and goes through A, whereas ray AO starts at A and goes through O.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Ray OA and ray AO have different starting points and opposite directions, so they are different rays (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. Why is it impossible to draw a complete picture of a line on paper?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Because a line extends forever in both directions without any end', true],
                    ['Because a line has two fixed end points', false],
                    ['Because a line has no direction', false],
                    ['Because a line is always curved', false],
                ],
                'solution' => "Step 1: A line extends endlessly in both directions, so only a portion with arrows can be drawn.\nAnswer: Because a line extends forever in both directions without any end",
            ],
            [
                'name' => '[Board S1] Q22. Give two real-life models for a point and two real-life models for a ray.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Point: tip of a compass, sharpened end of a pencil; Ray: beam from a lighthouse, ray of light from a torch', true],
                    ['Point: ruler edge, folded paper crease; Ray: closed triangle, square frame', false],
                    ['Point: sun rays, torch light; Ray: tip of a needle, dot on paper', false],
                    ['Point: full circle, protractor; Ray: window corner, door hinge', false],
                ],
                'solution' => "Step 1: Models for a point include compass tip, sharpened pencil end, needle tip. Models for a ray include lighthouse beam, torch light, sun rays.\nAnswer: Point: tip of a compass, sharpened end of a pencil; Ray: beam from a lighthouse, ray of light from a torch",
            ],
            [
                'name' => '[Board S1] Q23. In Fig. 2.7, ray OA starts at O and passes through B and A. Can it also be named ray OB? Why?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, because O is still the starting point and B lies on the same endless path toward A', true],
                    ['No, because B is closer to O than A', false],
                    ['No, because a ray can only have one letter', false],
                    ['Yes, and it can also be named ray BA', false],
                ],
                'solution' => "Step 1: Both OA and OB have starting point O and go endlessly in the same direction.\nAnswer: Yes, because O is still the starting point and B lies on the same endless path toward A",
            ],
            [
                'name' => '[Board S1] Q24. Find the degree measure of each angle when a circle is divided into (a) 5 equal parts and (b) 12 equal parts.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 72°; (b) 30°', true],
                    ['(a) 60°; (b) 36°', false],
                    ['(a) 75°; (b) 24°', false],
                    ['(a) 90°; (b) 45°', false],
                ],
                'solution' => "Step 1: (a) 360° ÷ 5 = 72°; (b) 360° ÷ 12 = 30°.\nAnswer: (a) 72°; (b) 30°",
            ],
            [
                'name' => '[Board S1] Q25. In the figure on page 53, ∠REB is a straight angle (180°), ∠SER = 90°, and ∠TER = 80°. Find ∠BET and ∠SET.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∠BET = 100° and ∠SET = 10°', true],
                    ['∠BET = 80° and ∠SET = 20°', false],
                    ['∠BET = 90° and ∠SET = 10°', false],
                    ['∠BET = 100° and ∠SET = 80°', false],
                ],
                'solution' => "Step 1: ∠BET = 180° − 80° = 100°.\nStep 2: ∠SET = 90° − 80° = 10°.\nAnswer: ∠BET = 100° and ∠SET = 10°",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. You mark three points A, B, C not on the same line and draw all possible lines through pairs of them. How many lines do you get, and how many angles can you name using A, B, C?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3 lines (AB, BC, CA) and 3 angles (∠ABC, ∠BCA, ∠CAB)', true],
                    ['2 lines and 2 angles', false],
                    ['6 lines and 12 angles', false],
                    ['3 lines and 6 angles', false],
                ],
                'solution' => "Step 1: Pairs of 3 non-collinear points give 3 lines: AB, BC, CA.\nStep 2: They form 3 interior angles: ∠ABC, ∠BCA, ∠CAB.\nAnswer: 3 lines (AB, BC, CA) and 3 angles (∠ABC, ∠BCA, ∠CAB)",
            ],
            [
                'name' => '[Board S1] Q27. Explain why ∠APB in Fig. 2.9 (where rays PA, PB, and PC meet at P) cannot simply be labelled as ∠P.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Because multiple angles share vertex P (∠APB, ∠BPC, ∠APC), so ∠P would be ambiguous', true],
                    ['Because P is not a capital letter', false],
                    ['Because ∠APB is a reflex angle', false],
                    ['Because P lies on a straight line only', false],
                ],
                'solution' => "Step 1: When more than one angle shares the same vertex P, single-letter naming (∠P) does not specify which two arms form the angle.\nAnswer: Because multiple angles share vertex P (∠APB, ∠BPC, ∠APC), so ∠P would be ambiguous",
            ],
            [
                'name' => '[Board S1] Q28. Describe how to compare two angles using (a) superimposition and (b) a transparent circle without tracing the angles.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Overlap vertices and one arm to see which other arm opens wider; (b) Place circle centre on first vertex, mark arm crossings, then place on second vertex aligning one mark', true],
                    ['(a) Measure arm lengths with a ruler; (b) Fold the circle into 3 parts', false],
                    ['(a) Compare colours of the rays; (b) Place circle anywhere away from the vertex', false],
                    ['(a) Add the two angles; (b) Multiply by 360°', false],
                ],
                'solution' => "Step 1: Superimposition aligns vertices and one pair of rays.\nStep 2: Using a transparent circle centred at the vertex transfers the arc opening between arms to compare with the second angle.\nAnswer: (a) Overlap vertices and one arm to see which other arm opens wider; (b) Place circle centre on first vertex, mark arm crossings, then place on second vertex aligning one mark",
            ],
            [
                'name' => '[Board S1] Q29. Explain how to get a right angle from a straight angle ∠AOB on a rectangular sheet of paper by folding, and justify why the two angles formed are equal.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Fold the paper through O so ray OB overlaps ray OA; the two angles overlap each other completely, so they are equal right angles (90° each)', true],
                    ['Fold the paper randomly without matching OA and OB', false],
                    ['Cut the paper into three triangles', false],
                    ['Fold the paper twice along the same edge without opening', false],
                ],
                'solution' => "Step 1: Folding OB onto OA creates a crease OC through O.\nStep 2: Since the two parts superimpose exactly when folded, the two angles are equal halves of 180°, i.e. 90° each.\nAnswer: Fold the paper through O so ray OB overlaps ray OA; the two angles overlap each other completely, so they are equal right angles (90° each)",
            ],
            [
                'name' => '[Board S1] Q30. Write the steps to draw ∠TIN = 30° using a protractor and a ruler.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw base ray IN; place protractor centre on I and align IN with 0°; mark point T at 30°; join I to T with a ruler', true],
                    ['Draw base ray TI; place protractor at N; mark 150°; join N to T', false],
                    ['Draw a circle of radius 30 cm and cut it in half', false],
                    ['Align IN with 90° and mark T at 30°', false],
                ],
                'solution' => "Step 1: Draw base ray IN.\nStep 2: Place protractor centre on vertex I and align IN with 0°.\nStep 3: Count to 30°, mark point T, and join I to T.\nAnswer: Draw base ray IN; place protractor centre on I and align IN with 0°; mark point T at 30°; join I to T with a ruler",
            ],
            [
                'name' => '[Board S1] Q31. Why have mathematicians continued to use 360° for a full turn? Give two mathematical/historical reasons mentioned in the chapter.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['360 is the smallest number divisible by 1, 2, 3, 4, 5, 6, 8, 9, 10 (all up to 10 except 7) and also by 12 and 24; historically used in Rigveda (360 spokes) and ancient 360-day calendars/Babylonian base-60', true],
                    ['360 is a prime number that cannot be divided by 2 or 3', false],
                    ['Because there are 360 minutes in an hour', false],
                    ['Because a protractor only has 360 grams of plastic', false],
                ],
                'solution' => "Step 1: 360 divides evenly by 1–6, 8–10, 12, and 24, giving whole-number degree measures.\nStep 2: Historically linked to Rigveda's 360-spoked wheel, ancient 360-day calendars, and Babylonian base-60 counting.\nAnswer: 360 is the smallest number divisible by 1, 2, 3, 4, 5, 6, 8, 9, 10 (all up to 10 except 7) and also by 12 and 24; historically used in Rigveda (360 spokes) and ancient 360-day calendars/Babylonian base-60",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. Define and distinguish between: (a) Point, (b) Line segment, (c) Line, (d) Ray, and (e) Angle, giving the standard notation for each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Point: exact location (P); Line segment: shortest path with 2 end points (AB̄); Line: extends endlessly both ways (AB↔ or m); Ray: starts at one point, endless one way (AP→); Angle: 2 rays from common vertex (∠DBE)', true],
                    ['Line segment extends endlessly both ways; Line has 2 end points; Ray has 2 end points', false],
                    ['Angle is a single ray; Point has length and breadth', false],
                    ['All five terms mean the exact same thing', false],
                ],
                'solution' => "Step 1: State the definition and standard symbol/notation for each of the five basic geometric terms.\nAnswer: Point: exact location (P); Line segment: shortest path with 2 end points (AB̄); Line: extends endlessly both ways (AB↔ or m); Ray: starts at one point, endless one way (AP→); Angle: 2 rays from common vertex (∠DBE)",
            ],
            [
                'name' => '[Board S1] Q33. Classify the five types of angles by their degree measures and turns, and give one example measure for each: Straight, Right, Acute, Obtuse, and Reflex.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Acute: 0°–90° (e.g., 40°); Right: 90° (1/4 turn); Obtuse: 90°–180° (e.g., 130°); Straight: 180° (1/2 turn); Reflex: 180°–360° (e.g., 260°)', true],
                    ['Acute: 90°; Right: 180°; Obtuse: 360°; Straight: 45°; Reflex: 60°', false],
                    ['Acute: 180°–360°; Obtuse: 0°–90°; Reflex: 90°', false],
                    ['Right: 45°; Straight: 90°; Whole: 180°', false],
                ],
                'solution' => "Step 1: Acute (between 0° and 90°), Right (90°), Obtuse (between 90° and 180°), Straight (180°), Reflex (between 180° and 360°).\nAnswer: Acute: 0°–90° (e.g., 40°); Right: 90° (1/4 turn); Obtuse: 90°–180° (e.g., 130°); Straight: 180° (1/2 turn); Reflex: 180°–360° (e.g., 260°)",
            ],
            [
                'name' => '[Board S1] Q34. Explain how to make a handmade paper protractor by folding a circle in halves repeatedly, and list the degree marks obtained after 1, 2, 3, and 4 folds.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Fold 1 (semicircle): 0°, 180°; Fold 2 (quarter): 90°; Fold 3 (1/8 circle): 45°, 135°; Fold 4 (1/16 circle): 22.5°, 67.5°, 112.5°, 157.5°', true],
                    ['Fold 1: 90°; Fold 2: 30°; Fold 3: 15°; Fold 4: 5°', false],
                    ['Fold 1: 120°; Fold 2: 60°; Fold 3: 30°; Fold 4: 15°', false],
                    ['Fold 1: 180°; Fold 2: 100°; Fold 3: 50°; Fold 4: 25°', false],
                ],
                'solution' => "Step 1: Semicircle gives 0° and 180°.\nStep 2: Quarter circle gives 90°.\nStep 3: 1/8 circle gives 45° and 135°.\nStep 4: 1/16 circle gives 22.5°, 67.5°, 112.5°, 157.5°.\nAnswer: Fold 1 (semicircle): 0°, 180°; Fold 2 (quarter): 90°; Fold 3 (1/8 circle): 45°, 135°; Fold 4 (1/16 circle): 22.5°, 67.5°, 112.5°, 157.5°",
            ],
            [
                'name' => '[Board S1] Q35. Solve the chapter puzzle: "I am an acute angle. If you double, triple, or quadruple my measure, you still get an acute angle. If you multiply my measure by 5, you get an obtuse angle. What are the whole-number possibilities for my measure?"',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['19°, 20°, 21°, and 22° (since 4x < 90° gives x < 22.5°, and 5x > 90° gives x > 18°)', true],
                    ['15°, 16°, 17°, and 18°', false],
                    ['23°, 24°, 25°, and 26°', false],
                    ['10°, 12°, 14°, and 16°', false],
                ],
                'solution' => "Step 1: 4x < 90° ⇒ x < 22.5°.\nStep 2: 90° < 5x < 180° ⇒ 18° < x < 36°.\nStep 3: Whole numbers between 18° and 22.5° are 19°, 20°, 21°, 22°.\nAnswer: 19°, 20°, 21°, and 22° (since 4x < 90° gives x < 22.5°, and 5x > 90° gives x > 18°)",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Reading a Labelled Protractor:\nIn Fig. on page 42 (Q6), rays XA and XE form a straight line through the protractor's 0°–180° base, ray XB passes through 65° from A (115° from E), and ray XC passes through 95° from A (85° from E).\n(i) Find the measures of ∠AXB and ∠CXE.\n(ii) Find the measure of ∠BXC.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) ∠AXB = 65°, ∠CXE = 85°; (ii) ∠BXC = 30°', true],
                    ['(i) ∠AXB = 115°, ∠CXE = 95°; (ii) ∠BXC = 20°', false],
                    ['(i) ∠AXB = 65°, ∠CXE = 85°; (ii) ∠BXC = 45°', false],
                    ['(i) ∠AXB = 85°, ∠CXE = 65°; (ii) ∠BXC = 30°', false],
                ],
                'solution' => "Step 1: From the protractor readings: ∠AXB = 65°, ∠CXE = 85°, ∠BXE = 115°.\nStep 2: ∠BXC = 115° − 85° = 30° (or 95° − 65° = 30°).\nAnswer: (i) ∠AXB = 65°, ∠CXE = 85°; (ii) ∠BXC = 30°",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Ashoka Chakra Spokes:\nThe Ashoka Chakra has 24 equally spaced spokes radiating from its centre.\n(i) What is the degree measure of the angle between two spokes next to each other?\n(ii) What is the largest acute angle formed between any two spokes?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 15°; (ii) 75° (5 × 15°)', true],
                    ['(i) 15°; (ii) 90° (6 × 15°)', false],
                    ['(i) 12°; (ii) 84°', false],
                    ['(i) 30°; (ii) 60°', false],
                ],
                'solution' => "Step 1: 360° ÷ 24 = 15° between adjacent spokes.\nStep 2: Multiples of 15° less than 90°: 15°, 30°, 45°, 60°, 75°. Largest acute angle = 75°.\nAnswer: (i) 15°; (ii) 75° (5 × 15°)",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Clock Hand Angles:\nA wall clock has 12 equal hour divisions around its circular face of 360°.\n(i) Why is the angle between the hands at 1 o'clock equal to 30°?\n(ii) What are the angles between the hands at 2 o'clock and 6 o'clock?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 360° ÷ 12 = 30° per hour space; (ii) 60° at 2 o\'clock and 180° at 6 o\'clock', true],
                    ['(i) 360° ÷ 60 = 6°; (ii) 40° and 120°', false],
                    ['(i) 180° ÷ 12 = 15°; (ii) 30° and 90°', false],
                    ['(i) 360° ÷ 12 = 30°; (ii) 90° at 2 o\'clock and 150° at 6 o\'clock', false],
                ],
                'solution' => "Step 1: 360° ÷ 12 = 30°.\nStep 2: At 2 o'clock: 2 × 30° = 60°; at 6 o'clock: 6 × 30° = 180°.\nAnswer: (i) 360° ÷ 12 = 30° per hour space; (ii) 60° at 2 o'clock and 180° at 6 o'clock",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Lines and Angles, Board Set-1',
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
