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

class Class6MathsChapter2LinesAndAnglesBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Which of the following is the best model for a point?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The pointed end of a needle', true],
                    ['A stretched rubber band', false],
                    ['A beam of light from a torch', false],
                    ['A rectangular sheet of paper', false],
                ],
                'solution' => "Step 1: The pointed end of a needle, tip of a compass, and sharpened pencil tip are models for a point.\nAnswer: The pointed end of a needle",
            ],
            [
                'name' => '[Board S3] Q2. A line segment AB can also be denoted as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['BA', true],
                    ['Ray AB', false],
                    ['Point A', false],
                    ['∠AB', false],
                ],
                'solution' => "Step 1: Line segment AB has end points A and B, so it is the same as line segment BA.\nAnswer: BA",
            ],
            [
                'name' => '[Board S3] Q3. Which of the following is a model for a ray?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A beam of light from a lighthouse', true],
                    ['A folded paper crease', false],
                    ['The tip of a compass', false],
                    ['A square tile', false],
                ],
                'solution' => "Step 1: Light from a lighthouse starts at a source and travels endlessly in one direction.\nAnswer: A beam of light from a lighthouse",
            ],
            [
                'name' => '[Board S3] Q4. How many end points does a ray have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 (only the starting point)', true],
                    ['2', false],
                    ['0', false],
                    ['Infinitely many', false],
                ],
                'solution' => "Step 1: A ray has one starting (initial) point and extends endlessly in the other direction.\nAnswer: 1 (only the starting point)",
            ],
            [
                'name' => '[Board S3] Q5. How many end points does a line have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0 (none)', true],
                    ['1', false],
                    ['2', false],
                    ['3', false],
                ],
                'solution' => "Step 1: A line extends forever in both directions and has no end points.\nAnswer: 0 (none)",
            ],
            [
                'name' => '[Board S3] Q6. Two rays OP and OM with common starting point O form an angle named:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['∠POM or ∠MOP', true],
                    ['∠OPM', false],
                    ['∠PMO', false],
                    ['Line PM', false],
                ],
                'solution' => "Step 1: With vertex O in the middle, the angle is ∠POM or ∠MOP.\nAnswer: ∠POM or ∠MOP",
            ],
            [
                'name' => '[Board S3] Q7. If two angles are superimposed so that their vertices and both rays lie on top of each other, then:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The two angles are equal in size', true],
                    ['One angle is twice the other', false],
                    ['Both angles must be 90°', false],
                    ['One angle is reflex and the other is acute', false],
                ],
                'solution' => "Step 1: Exact overlap of vertex and both arms means equal rotation, so equal angles.\nAnswer: The two angles are equal in size",
            ],
            [
                'name' => '[Board S3] Q8. Vidya opens her book cover by a half turn so it lies flat on her table. What kind of angle is formed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A straight angle (180°)', true],
                    ['A right angle (90°)', false],
                    ['An acute angle', false],
                    ['A reflex angle', false],
                ],
                'solution' => "Step 1: A half turn places the two arms in a straight line, forming a straight angle (180°).\nAnswer: A straight angle (180°)",
            ],
            [
                'name' => '[Board S3] Q9. Which letter of the English alphabet most closely resembles a right angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['L', true],
                    ['O', false],
                    ['S', false],
                    ['C', false],
                ],
                'solution' => "Step 1: A right angle resembles the shape of an 'L'.\nAnswer: L",
            ],
            [
                'name' => '[Board S3] Q10. An angle of 1° is obtained by dividing a full circle at the centre into how many equal parts?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360 equal parts', true],
                    ['180 equal parts', false],
                    ['90 equal parts', false],
                    ['100 equal parts', false],
                ],
                'solution' => "Step 1: A full turn is divided into 360 equal parts, each measuring 1°.\nAnswer: 360 equal parts",
            ],
            [
                'name' => '[Board S3] Q11. An angle containing 30 unit parts of 1° has a measure of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['15°', false],
                    ['330°', false],
                ],
                'solution' => "Step 1: 30 units of 1° equal 30°.\nAnswer: 30°",
            ],
            [
                'name' => '[Board S3] Q12. A circle is divided into 6 equal parts from the centre. What is the degree measure of each angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60°', true],
                    ['45°', false],
                    ['72°', false],
                    ['30°', false],
                ],
                'solution' => "Step 1: 360° ÷ 6 = 60°.\nAnswer: 60°",
            ],
            [
                'name' => '[Board S3] Q13. Which angle measure is an obtuse angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['112°', true],
                    ['75°', false],
                    ['90°', false],
                    ['195°', false],
                ],
                'solution' => "Step 1: 112° is between 90° and 180°, so it is obtuse.\nAnswer: 112°",
            ],
            [
                'name' => '[Board S3] Q14. Which angle measure is a reflex angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['258°', true],
                    ['179°', false],
                    ['102°', false],
                    ['89°', false],
                ],
                'solution' => "Step 1: 258° is greater than 180° and less than 360°, so it is a reflex angle.\nAnswer: 258°",
            ],
            [
                'name' => '[Board S3] Q15. In the Rigveda (Verse 1.164.48), a wheel is described as having how many spokes?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360 spokes', true],
                    ['180 spokes', false],
                    ['90 spokes', false],
                    ['24 spokes', false],
                ],
                'solution' => "Step 1: The Rigveda speaks of a wheel with 360 spokes.\nAnswer: 360 spokes",
            ],
            [
                'name' => '[Board S3] Q16. What is the angle between the clock hands at 6 o\'clock?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['180° (a straight angle)', true],
                    ['90° (a right angle)', false],
                    ['120°', false],
                    ['360°', false],
                ],
                'solution' => "Step 1: At 6 o'clock, the hands point in opposite directions: 6 × 30° = 180°.\nAnswer: 180° (a straight angle)",
            ],
            [
                'name' => '[Board S3] Q17. When folding a handmade paper protractor, 1/8 of a full circle corresponds to what angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45°', true],
                    ['22.5°', false],
                    ['90°', false],
                    ['60°', false],
                ],
                'solution' => "Step 1: 1/8 of 360° = 45°.\nAnswer: 45°",
            ],
            [
                'name' => '[Board S3] Q18. If ∠PTW = 102°, what is the measure of the reflex angle ∠WTP?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['258°', true],
                    ['78°', false],
                    ['180°', false],
                    ['202°', false],
                ],
                'solution' => "Step 1: 360° − 102° = 258°.\nAnswer: 258°",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): A 90° angle is exactly half of a straight angle.\nReason (R): A straight angle measures 180°, and half of 180° is 90°.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Half of 180° is 90°, so two right angles form a straight angle.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): Comparing 89° and 91° by eye alone without superimposing or measuring is always reliable.\nReason (R): Angles very close in measure can look nearly identical unless measured or superimposed.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: 89° and 91° are hard to distinguish by sight alone (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. State the difference between a line segment and a ray.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['A line segment has 2 end points and fixed length; a ray has 1 starting point and extends endlessly in one direction', true],
                    ['A line segment has 0 end points; a ray has 2 end points', false],
                    ['Both have 2 end points', false],
                    ['A ray is shorter than a line segment', false],
                ],
                'solution' => "Step 1: Line segment has two end points; ray has one initial point and goes endlessly in one direction.\nAnswer: A line segment has 2 end points and fixed length; a ray has 1 starting point and extends endlessly in one direction",
            ],
            [
                'name' => '[Board S3] Q22. Classify the following angles: 40°, 90°, 134°, 260°.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['40°: Acute, 90°: Right, 134°: Obtuse, 260°: Reflex', true],
                    ['40°: Acute, 90°: Straight, 134°: Reflex, 260°: Obtuse', false],
                    ['40°: Obtuse, 90°: Right, 134°: Acute, 260°: Straight', false],
                    ['40°: Right, 90°: Acute, 134°: Obtuse, 260°: Reflex', false],
                ],
                'solution' => "Step 1: Classify by range: 0–90 acute, 90 right, 90–180 obtuse, 180–360 reflex.\nAnswer: 40°: Acute, 90°: Right, 134°: Obtuse, 260°: Reflex",
            ],
            [
                'name' => '[Board S3] Q23. Find the degree measure of each part when a circle is divided into (a) 3 equal parts and (b) 9 equal parts.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 120°; (b) 40°', true],
                    ['(a) 90°; (b) 30°', false],
                    ['(a) 120°; (b) 45°', false],
                    ['(a) 60°; (b) 40°', false],
                ],
                'solution' => "Step 1: 360° ÷ 3 = 120°; 360° ÷ 9 = 40°.\nAnswer: (a) 120°; (b) 40°",
            ],
            [
                'name' => '[Board S3] Q24. What is the measure of the angle formed by bisecting (a) a straight angle (180°) and (b) a right angle (90°)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 90°; (b) 45°', true],
                    ['(a) 45°; (b) 22.5°', false],
                    ['(a) 180°; (b) 90°', false],
                    ['(a) 60°; (b) 30°', false],
                ],
                'solution' => "Step 1: Bisecting halves the angle: 180° ÷ 2 = 90°, 90° ÷ 2 = 45°.\nAnswer: (a) 90°; (b) 45°",
            ],
            [
                'name' => '[Board S3] Q25. In Game #2 (angle drawing), Team 1 announces 34° and Team 2 draws an angle measured as 25°. How many points does Team 2 score?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['9 points (34° − 25° = 9)', true],
                    ['59 points (34° + 25° = 59)', false],
                    ['25 points', false],
                    ['34 points', false],
                ],
                'solution' => "Step 1: Score = absolute difference = |34 − 25| = 9 points.\nAnswer: 9 points (34° − 25° = 9)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. Describe how to draw rough figures for: (a) lines OP and OQ meeting at O, (b) lines XY and PQ intersecting at M, and (c) line l containing points E and F but not D.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Two double-arrow lines crossing at O, labelled P and Q on each; (b) Two lines crossing at M; (c) Line l with dots E, F on it and dot D off the line', true],
                    ['(a) Two parallel lines that never meet; (b) Three lines meeting at X; (c) Point D on line l', false],
                    ['(a) One point O only; (b) A triangle; (c) A circle around D', false],
                    ['(a) Two segments ending at P and Q without meeting', false],
                ],
                'solution' => "Step 1: Draw lines with arrows on both ends and place the required points accurately.\nAnswer: (a) Two double-arrow lines crossing at O, labelled P and Q on each; (b) Two lines crossing at M; (c) Line l with dots E, F on it and dot D off the line",
            ],
            [
                'name' => '[Board S3] Q27. Explain why increasing or decreasing the length of the arms of an angle does not change the angle\'s measure.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['An angle is formed by rays that extend endlessly, and its size is the amount of turn/rotation at the vertex, which stays unchanged when drawn segments are trimmed', true],
                    ['Because arms of an angle are measured in degrees', false],
                    ['Because trimming arms actually doubles the angle', false],
                    ['Because a protractor stretches the arms', false],
                ],
                'solution' => "Step 1: An angle measures the turn between two rays at the vertex, independent of how long the rays are drawn.\nAnswer: An angle is formed by rays that extend endlessly, and its size is the amount of turn/rotation at the vertex, which stays unchanged when drawn segments are trimmed",
            ],
            [
                'name' => '[Board S3] Q28. Using the rotating-arms cardboard slit activity (page 26), explain the three cases when placing different rotating arms over the slit.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1) Slit angle > arms angle: will not pass; 2) Slit angle < arms angle: will not pass; 3) Slit angle = arms angle: passes through the slit', true],
                    ['All three cases pass through the slit', false],
                    ['Only arms longer than the slit pass through', false],
                    ['Slit angle > arms angle passes through', false],
                ],
                'solution' => "Step 1: Only the rotating arms whose angle equals the slit angle align with and pass through the slit.\nAnswer: 1) Slit angle > arms angle: will not pass; 2) Slit angle < arms angle: will not pass; 3) Slit angle = arms angle: passes through the slit",
            ],
            [
                'name' => '[Board S3] Q29. Write the steps to measure an angle ∠AOB directly with a labelled protractor without needing subtraction.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Place protractor centre on vertex O; align one arm (OB) with the 0° mark; read the degree mark where the other arm (OA) crosses on the scale starting from 0°', true],
                    ['Place protractor anywhere on OB and read any scale', false],
                    ['Align OB with 90° and multiply by 2', false],
                    ['Place vertex at the 180° edge mark', false],
                ],
                'solution' => "Step 1: Centre on vertex O. Step 2: One arm on 0°. Step 3: Read the scale that starts at 0° on that arm.\nAnswer: Place protractor centre on vertex O; align one arm (OB) with the 0° mark; read the degree mark where the other arm (OA) crosses on the scale starting from 0°",
            ],
            [
                'name' => '[Board S3] Q30. In Fig. 2.21 (page 43), students measure all three angles of three different triangles and add them. What conjecture do they observe, and does it hold for acute, right, and obtuse triangles?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['The sum of the three angles of every triangle is always 180°, holding for all triangles', true],
                    ['The sum is 360° for obtuse triangles and 90° for acute triangles', false],
                    ['The sum changes depending on the side lengths', false],
                    ['The sum is 180° only for equilateral triangles', false],
                ],
                'solution' => "Step 1: Measuring and summing the three angles of each triangle yields 180° in every case.\nAnswer: The sum of the three angles of every triangle is always 180°, holding for all triangles",
            ],
            [
                'name' => '[Board S3] Q31. On a dot grid with horizontal segment AB (page 30), explain how to join A to another dot to form (a) a straight angle and (b) a right angle.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Extend horizontally left from A along the same dot row to form 180°; (b) Join A vertically straight up or straight down along the dot column to form 90°', true],
                    ['(a) Join A to a dot directly above; (b) Join A to B', false],
                    ['(a) Join A diagonally; (b) Join A horizontally left', false],
                    ['Neither straight nor right angles can be made on a dot grid', false],
                ],
                'solution' => "Step 1: Opposite horizontal direction gives 180° (straight angle); vertical grid direction perpendicular to horizontal AB gives 90° (right angle).\nAnswer: (a) Extend horizontally left from A along the same dot row to form 180°; (b) Join A vertically straight up or straight down along the dot column to form 90°",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. Explain how to get a crease perpendicular to a given slanting crease by paper folding. How many right angles are formed, and how can you verify they are exact right angles?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Fold the paper so the slanting crease overlaps onto itself; the new crease is perpendicular, forming 4 right angles at the intersection, verified by superimposition (each is 1/4 of a full turn = 90°)', true],
                    ['Fold the paper along any edge; 2 right angles are formed', false],
                    ['Draw a circle and cut out 3 wedges', false],
                    ['Fold without overlapping the crease; 3 right angles are formed', false],
                ],
                'solution' => "Step 1: Fold the slanting crease onto itself.\nStep 2: Unfold to see 4 angles around the intersection; folding shows all 4 overlap equally, so each is 360°÷4 = 90°.\nAnswer: Fold the paper so the slanting crease overlaps onto itself; the new crease is perpendicular, forming 4 right angles at the intersection, verified by superimposition (each is 1/4 of a full turn = 90°)",
            ],
            [
                'name' => '[Board S3] Q33. On page 42 (Q6), find ∠BXE, ∠CXE, ∠AXB, and ∠BXC from the protractor diagram, and classify each of those four angles.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['∠BXE = 115° (Obtuse), ∠CXE = 85° (Acute), ∠AXB = 65° (Acute), ∠BXC = 30° (Acute)', true],
                    ['∠BXE = 65° (Acute), ∠CXE = 95° (Obtuse), ∠AXB = 115° (Obtuse), ∠BXC = 30° (Acute)', false],
                    ['∠BXE = 115° (Reflex), ∠CXE = 85° (Right), ∠AXB = 65° (Acute), ∠BXC = 20° (Acute)', false],
                    ['∠BXE = 120°, ∠CXE = 90°, ∠AXB = 60°, ∠BXC = 30°', false],
                ],
                'solution' => "Step 1: From the solution on page [8]: ∠BXE = 115° (obtuse), ∠CXE = 85° (acute), ∠AXB = 65° (acute), ∠BXC = 30° (acute).\nAnswer: ∠BXE = 115° (Obtuse), ∠CXE = 85° (Acute), ∠AXB = 65° (Acute), ∠BXC = 30° (Acute)",
            ],
            [
                'name' => '[Board S3] Q34. Explain the historical and practical reasons why a full turn is divided into 360 degrees (Section 2.9, "A pinch of history").',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['360 is the smallest number evenly divisible by 1, 2, 3, 4, 5, 6, 8, 9, 10 (all up to 10 except 7) plus 12 and 24; historically, Rigveda describes a 360-spoke wheel, ancient calendars used 360-day years, and Babylonians used base-60/360', true],
                    ['360 is divisible by 7 and 11, and was invented in 2024', false],
                    ['Only because a circle has 360 corners', false],
                    ['Because 360 is the largest number known in ancient times', false],
                ],
                'solution' => "Step 1: Mathematical practicality: divisible by 1–6, 8–10, 12, 24.\nStep 2: Historical: Rigveda 1.164.48 (360 spokes), ancient 360-day calendars (India, Persia, Babylonia, Egypt), Babylonian base-60.\nAnswer: 360 is the smallest number evenly divisible by 1, 2, 3, 4, 5, 6, 8, 9, 10 (all up to 10 except 7) plus 12 and 24; historically, Rigveda describes a 360-spoke wheel, ancient calendars used 360-day years, and Babylonians used base-60/360",
            ],
            [
                'name' => '[Board S3] Q35. On page 52 (Q2), the measured angles are ∠PTR = 30°, ∠PTQ = 60°, ∠PTW = 102°, and ∠WTP (reflex) = 258°. Classify each angle and find ∠RTQ and ∠QTW.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['∠PTR=30° (Acute), ∠PTQ=60° (Acute), ∠PTW=102° (Obtuse), ∠WTP=258° (Reflex); ∠RTQ = 30°, ∠QTW = 42°', true],
                    ['∠PTR=30° (Acute), ∠PTQ=60° (Acute), ∠PTW=102° (Reflex), ∠WTP=258° (Obtuse); ∠RTQ = 90°, ∠QTW = 162°', false],
                    ['∠RTQ = 45°, ∠QTW = 45°', false],
                    ['∠RTQ = 20°, ∠QTW = 52°', false],
                ],
                'solution' => "Step 1: Classifications: 30° acute, 60° acute, 102° obtuse, 258° reflex.\nStep 2: ∠RTQ = 60° − 30° = 30°; ∠QTW = 102° − 60° = 42°.\nAnswer: ∠PTR=30° (Acute), ∠PTQ=60° (Acute), ∠PTW=102° (Obtuse), ∠WTP=258° (Reflex); ∠RTQ = 30°, ∠QTW = 42°",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Three Points vs Four Points:\nA teacher asks students to mark points on paper so no three points lie on the same line, and draw all lines passing through pairs of points.\n(i) How many lines are formed with 3 non-collinear points A, B, C?\n(ii) How many lines and how many angles are formed with 4 points A, B, C, D (no three collinear)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3 lines (AB, BC, CA); (ii) 6 lines and 12 angles', true],
                    ['(i) 2 lines; (ii) 4 lines and 4 angles', false],
                    ['(i) 3 lines; (ii) 8 lines and 8 angles', false],
                    ['(i) 6 lines; (ii) 12 lines and 6 angles', false],
                ],
                'solution' => "Step 1: 3 points → 3 lines (AB, BC, CA).\nStep 2: 4 points → 6 lines (AB, BC, CD, DA, AC, BD) and 12 angles (3 at each vertex).\nAnswer: (i) 3 lines (AB, BC, CA); (ii) 6 lines and 12 angles",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Angle Bisector in Paper Protractor:\nIn Fig. 2.19 (page 39–40), a semicircle representing 180° is folded in half repeatedly to create 8 equal parts: ∠AOB, ∠BOC, ∠COD, ∠DOE, ∠EOF, ∠FOG, ∠GOH, ∠HOI.\n(i) What is the measure of ∠AOE (half of 180°)?\n(ii) What is the measure of each of the 8 equal parts, and what is the line dividing an angle into two equal halves called?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 90°; (ii) 22.5°, and the dividing line is called an angle bisector', true],
                    ['(i) 45°; (ii) 15°, called a perpendicular ray', false],
                    ['(i) 90°; (ii) 30°, called a straight line', false],
                    ['(i) 120°; (ii) 22.5°, called a reflex line', false],
                ],
                'solution' => "Step 1: Half of 180° is 90°.\nStep 2: 180° ÷ 8 = 22.5°. The line dividing an angle into two equal halves is the angle bisector.\nAnswer: (i) 90°; (ii) 22.5°, and the dividing line is called an angle bisector",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Insect Rotation & Real-Life Angles:\nOn page 46 (Q5), an insect is shown on a horizontal line and then rotated upward.\n(i) How can angles be used to describe the insect's rotation?\n(ii) Name the vertex and arms of this rotation angle.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) The angle measures the amount of turn from the initial horizontal position to the rotated position; (ii) Vertex is the pivot point touching the line, arms are the horizontal line and the rotated insect axis', true],
                    ['(i) Angles measure the weight of the insect; (ii) There is no vertex', false],
                    ['(i) Angles only apply to triangles, not insects; (ii) Both arms are invisible', false],
                    ['(i) The rotation is always 360°; (ii) Vertex is at the sun', false],
                ],
                'solution' => "Step 1: Rotation from the horizontal reference line to the new orientation forms an angle.\nStep 2: The pivot point is the vertex, and the initial horizontal line and final orientation form the arms.\nAnswer: (i) The angle measures the amount of turn from the initial horizontal position to the rotated position; (ii) Vertex is the pivot point touching the line, arms are the horizontal line and the rotated insect axis",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Lines and Angles, Board Set-3',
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
