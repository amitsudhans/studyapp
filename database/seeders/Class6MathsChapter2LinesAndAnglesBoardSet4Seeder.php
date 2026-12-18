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

class Class6MathsChapter2LinesAndAnglesBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. How are points distinguished and denoted on a piece of paper?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['By single capital letters such as Z, P, T', true],
                    ['By lowercase letters only with arrows', false],
                    ['By three-letter combinations', false],
                    ['By degree symbols', false],
                ],
                'solution' => "Step 1: Points are denoted by single capital letters like Z, P, T.\nAnswer: By single capital letters such as Z, P, T",
            ],
            [
                'name' => '[Board S4] Q2. In a line segment AB, what are points A and B called?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['End points', true],
                    ['Vertices', false],
                    ['Rays', false],
                    ['Bisectors', false],
                ],
                'solution' => "Step 1: A and B are the end points of line segment AB.\nAnswer: End points",
            ],
            [
                'name' => '[Board S4] Q3. Sometimes a line is denoted by a single small letter such as:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['l or m', true],
                    ['A or B', false],
                    ['∠O', false],
                    ['360°', false],
                ],
                'solution' => "Step 1: A line is often denoted by a small letter like l or m.\nAnswer: l or m",
            ],
            [
                'name' => '[Board S4] Q4. Which of the following is NOT a model for a ray?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The sharpened tip of a pencil', true],
                    ['Sun rays', false],
                    ['Ray of light from a torch', false],
                    ['Beam of light from a lighthouse', false],
                ],
                'solution' => "Step 1: A sharpened pencil tip is a model for a point, not a ray.\nAnswer: The sharpened tip of a pencil",
            ],
            [
                'name' => '[Board S4] Q5. Two rays BD and BE sharing common starting point B form ∠DBE. What are BD and BE called?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Arms of the angle', true],
                    ['Vertices of the angle', false],
                    ['End points', false],
                    ['Perpendiculars', false],
                ],
                'solution' => "Step 1: The two rays forming an angle are called its arms.\nAnswer: Arms of the angle",
            ],
            [
                'name' => '[Board S4] Q6. Which of the following is true about an angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['When naming an angle with three letters, the vertex is always the middle letter', true],
                    ['The vertex is always written first', false],
                    ['The vertex is always written last', false],
                    ['An angle has two vertices', false],
                ],
                'solution' => "Step 1: In ∠DBE, B is the vertex and is always written in the middle.\nAnswer: When naming an angle with three letters, the vertex is always the middle letter",
            ],
            [
                'name' => '[Board S4] Q7. A transparent circular sheet used to compare two angles without tracing must have its centre placed on:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The vertex of each angle', true],
                    ['The tip of one arm', false],
                    ['Outside the angle', false],
                    ['The midpoint of the page', false],
                ],
                'solution' => "Step 1: Placing the circle's centre on the vertex lets the edge mark the angular opening.\nAnswer: The vertex of each angle",
            ],
            [
                'name' => '[Board S4] Q8. What is the degree measure of a full turn (whole angle)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360°', true],
                    ['180°', false],
                    ['90°', false],
                    ['270°', false],
                ],
                'solution' => "Step 1: One full turn measures 360°.\nAnswer: 360°",
            ],
            [
                'name' => '[Board S4] Q9. An angle measuring 90° is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Right angle', true],
                    ['Straight angle', false],
                    ['Acute angle', false],
                    ['Obtuse angle', false],
                ],
                'solution' => "Step 1: 90° is a right angle.\nAnswer: Right angle",
            ],
            [
                'name' => '[Board S4] Q10. An angle measuring 1° more than a right angle (91°) is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An obtuse angle', true],
                    ['An acute angle', false],
                    ['A right angle', false],
                    ['A reflex angle', false],
                ],
                'solution' => "Step 1: 91° is greater than 90° and less than 180°, so it is obtuse.\nAnswer: An obtuse angle",
            ],
            [
                'name' => '[Board S4] Q11. An angle measuring 1° less than a right angle (89°) is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An acute angle', true],
                    ['An obtuse angle', false],
                    ['A right angle', false],
                    ['A straight angle', false],
                ],
                'solution' => "Step 1: 89° is greater than 0° and less than 90°, so it is acute.\nAnswer: An acute angle",
            ],
            [
                'name' => '[Board S4] Q12. A circle is divided into 4 equal parts from the centre. Each part measures:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['45°', false],
                    ['60°', false],
                    ['120°', false],
                ],
                'solution' => "Step 1: 360° ÷ 4 = 90°.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S4] Q13. In a handmade paper protractor, 1/16 of a full circle gives an angle of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['22.5°', true],
                    ['45°', false],
                    ['15°', false],
                    ['30°', false],
                ],
                'solution' => "Step 1: 360° ÷ 16 = 22.5° (half of 45°).\nAnswer: 22.5°",
            ],
            [
                'name' => '[Board S4] Q14. What is the angle between the hands of a clock at 9 o\'clock (smaller angle)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['180°', false],
                    ['120°', false],
                    ['60°', false],
                ],
                'solution' => "Step 1: Between 9 and 12 there are 3 hour divisions: 3 × 30° = 90° (reflex angle is 270°).\nAnswer: 90°",
            ],
            [
                'name' => '[Board S4] Q15. On page 53 ("Let\'s Explore"), ∠REB = 180° and ∠TER = 80°. What is ∠BET?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100°', true],
                    ['80°', false],
                    ['90°', false],
                    ['10°', false],
                ],
                'solution' => "Step 1: ∠BET = 180° − 80° = 100°.\nAnswer: 100°",
            ],
            [
                'name' => '[Board S4] Q16. On page 53, ∠SER = 90° and ∠TER = 80° (with ray ET inside ∠SER). What is ∠SET?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10°', true],
                    ['80°', false],
                    ['100°', false],
                    ['170°', false],
                ],
                'solution' => "Step 1: ∠SET = 90° − 80° = 10°.\nAnswer: 10°",
            ],
            [
                'name' => '[Board S4] Q17. In the Ashoka Chakra (24 spokes), how many spoke-intervals make up the largest acute angle (75°)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 spoke-intervals', true],
                    ['6 spoke-intervals', false],
                    ['4 spoke-intervals', false],
                    ['3 spoke-intervals', false],
                ],
                'solution' => "Step 1: Each interval is 15°; 5 × 15° = 75° (6 × 15° = 90° is right, not acute).\nAnswer: 5 spoke-intervals",
            ],
            [
                'name' => '[Board S4] Q18. Why did ancient Babylonian mathematicians frequently use 60 and 360?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Due to their use of sexagesimal numbers and counting by 60s', true],
                    ['Because they only had 60 days in a year', false],
                    ['Because they used base-1000 only', false],
                    ['Because they did not know circles', false],
                ],
                'solution' => "Step 1: Babylonians used sexagesimal (base-60) numbers and 360-day calendars.\nAnswer: Due to their use of sexagesimal numbers and counting by 60s",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): An angle of 195° is a reflex angle.\nReason (R): Any angle greater than 180° and less than 360° is called a reflex angle.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: 180° < 195° < 360°, so 195° is a reflex angle.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): A rectangular window frame has 4 right angles.\nReason (R): Adjacent sides of a rectangle meet at 90° (perpendicular lines).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: A rectangle has 4 corners where perpendicular edges meet at 90°.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. Write the number of lines that can pass through: (a) one given point, and (b) two given distinct points.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Infinitely many lines; (b) Exactly 1 unique line', true],
                    ['(a) 1 line; (b) Infinitely many lines', false],
                    ['(a) 2 lines; (b) 2 lines', false],
                    ['(a) 4 lines; (b) 1 line', false],
                ],
                'solution' => "Step 1: Infinite lines pass through 1 point; 1 unique line passes through 2 points.\nAnswer: (a) Infinitely many lines; (b) Exactly 1 unique line",
            ],
            [
                'name' => '[Board S4] Q22. Identify the vertex and arms of ∠TIN.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Vertex: I; Arms: rays IT and IN', true],
                    ['Vertex: T; Arms: rays TI and TN', false],
                    ['Vertex: N; Arms: rays NI and NT', false],
                    ['Vertex: I; Arms: segment TN only', false],
                ],
                'solution' => "Step 1: Middle letter I is the vertex; IT and IN are the two rays (arms).\nAnswer: Vertex: I; Arms: rays IT and IN",
            ],
            [
                'name' => '[Board S4] Q23. Find the degree measure of each part when a circle is divided into (a) 2 equal parts and (b) 6 equal parts.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 180°; (b) 60°', true],
                    ['(a) 90°; (b) 30°', false],
                    ['(a) 180°; (b) 45°', false],
                    ['(a) 120°; (b) 60°', false],
                ],
                'solution' => "Step 1: 360° ÷ 2 = 180°; 360° ÷ 6 = 60°.\nAnswer: (a) 180°; (b) 60°",
            ],
            [
                'name' => '[Board S4] Q24. On a protractor, ray OT is at 20° and ray OS is at 55° on the outer scale. Find ∠TOS.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['35° (55° − 20°)', true],
                    ['75° (55° + 20°)', false],
                    ['20°', false],
                    ['55°', false],
                ],
                'solution' => "Step 1: Subtract the two readings: 55° − 20° = 35°.\nAnswer: 35° (55° − 20°)",
            ],
            [
                'name' => '[Board S4] Q25. Give two examples from everyday life where angles arise by rotation or turn (from Section 2.5).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Opening a pair of scissors; turning the arms of a compass/divider (or opening a book cover / door)', true],
                    ['Measuring weight on a balance; pouring water into a cup', false],
                    ['Reading a page number; counting pencils', false],
                    ['A stationary dot on a wall', false],
                ],
                'solution' => "Step 1: Compass/divider arms, scissors blades, book cover, and door hinges all form angles by rotation.\nAnswer: Opening a pair of scissors; turning the arms of a compass/divider (or opening a book cover / door)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. In Fig. 2.4, five points L, M, P, Q, R are connected by segments LM, MP, PQ, QR. Which points lie on (a) one segment, and (b) two segments?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Points L and R lie on one segment; (b) Points M, P, and Q lie on two segments', true],
                    ['(a) Points M and P lie on one segment; (b) L and R lie on two segments', false],
                    ['All five points lie on two segments', false],
                    ['Only P lies on two segments', false],
                ],
                'solution' => "Step 1: L is only an endpoint of LM; R is only an endpoint of QR. M, P, Q are shared endpoints of two segments.\nAnswer: (a) Points L and R lie on one segment; (b) Points M, P, and Q lie on two segments",
            ],
            [
                'name' => '[Board S4] Q27. Explain how to draw an angle of 110° named ∠ABC using a protractor and ruler.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Draw base ray BC; place protractor centre on B and align BC with 0°; mark point A at 110°; join B to A with a ruler', true],
                    ['Draw ray BC; place protractor at C and mark 70°', false],
                    ['Draw two perpendicular lines and add 45°', false],
                    ['Align BC with 90° and mark 110°', false],
                ],
                'solution' => "Step 1: Base ray BC, centre on vertex B, align BC to 0°, mark A at 110° on that scale, join BA.\nAnswer: Draw base ray BC; place protractor centre on B and align BC with 0°; mark point A at 110°; join B to A with a ruler",
            ],
            [
                'name' => '[Board S4] Q28. Describe what happens to the angle between two arms of a pair of scissors or a rotating-arm straw model when you (a) open the blades wider, and (b) cut the straws shorter without rotating them.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Opening wider increases rotation, making the angle larger; (b) Cutting the straws shorter does NOT change the angle', true],
                    ['(a) Opening wider makes the angle smaller; (b) Cutting straws halves the angle', false],
                    ['Both actions leave the angle unchanged', false],
                    ['Cutting straws makes an obtuse angle acute', false],
                ],
                'solution' => "Step 1: Greater rotation = larger angle. Shortening arms does not change rotation.\nAnswer: (a) Opening wider increases rotation, making the angle larger; (b) Cutting the straws shorter without rotating them leaves the angle unchanged",
            ],
            [
                'name' => '[Board S4] Q29. On page 32 (Q3), why were the words "acute" (sharp) and "obtuse" (blunt) chosen to name those angle types?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Acute angles have a smaller, narrower opening (< 90°) that looks sharp like a point; obtuse angles have a wider opening (> 90°) that looks blunt', true],
                    ['Acute angles are always 90° and obtuse are 360°', false],
                    ['Acute means long arms and obtuse means short arms', false],
                    ['They were named after two cities', false],
                ],
                'solution' => "Step 1: Narrower openings (< 90°) look sharp (acute); wider openings (between 90° and 180°) look blunt (obtuse).\nAnswer: Acute angles have a smaller, narrower opening (< 90°) that looks sharp like a point; obtuse angles have a wider opening (> 90°) that looks blunt",
            ],
            [
                'name' => '[Board S4] Q30. Explain how to measure a reflex angle of 260° when your protractor only goes up to 180°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Measure the inner (unmarked) angle between the two arms (100°) and subtract from 360°: 360° − 100° = 260°', true],
                    ['Measure 180° and guess the rest', false],
                    ['Subtract 100° from 180° to get 80°', false],
                    ['Add 100° + 180° = 280°', false],
                ],
                'solution' => "Step 1: Full angle = 360°. Reflex angle = 360° − inner angle = 360° − 100° = 260°.\nAnswer: Measure the inner (unmarked) angle between the two arms (100°) and subtract from 360°: 360° − 100° = 260°",
            ],
            [
                'name' => '[Board S4] Q31. In the nested triangles pattern (page 32, Q4), the acute angle counts are 3, 12, 21. Find the next two counts and state the pattern rule.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Next two counts: 30 and 39; each inner triangle adds 9 acute angles (+9 each step)', true],
                    ['Next two counts: 24 and 27; +3 each step', false],
                    ['Next two counts: 36 and 45; +9 each step', false],
                    ['Next two counts: 42 and 84; ×2 each step', false],
                ],
                'solution' => "Step 1: 3, 12, 21, 30, 39 (adding 9 acute angles per inner triangle).\nAnswer: Next two counts: 30 and 39; each inner triangle adds 9 acute angles (+9 each step)",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. Using the labelled protractor readings on page 36 (POQ = 35°, POR = 95°, POS = 125°, POT = 160°, POU = 180°), find the measures of ∠POQ, ∠QOR, ∠ROS, ∠SOT, and ∠TOU, and verify that their sum is 180°.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['∠POQ=35°, ∠QOR=60°, ∠ROS=30°, ∠SOT=35°, ∠TOU=20°; Sum = 35+60+30+35+20 = 180°', true],
                    ['∠POQ=35°, ∠QOR=65°, ∠ROS=30°, ∠SOT=30°, ∠TOU=20°; Sum = 180°', false],
                    ['∠POQ=35°, ∠QOR=95°, ∠ROS=125°, ∠SOT=160°, ∠TOU=180°', false],
                    ['∠POQ=30°, ∠QOR=60°, ∠ROS=30°, ∠SOT=30°, ∠TOU=30°; Sum = 180°', false],
                ],
                'solution' => "Step 1: Individual adjacent angles: 35°, 60°, 30°, 35°, 20°.\nStep 2: 35 + 60 + 30 + 35 + 20 = 180° (straight angle ∠POU).\nAnswer: ∠POQ=35°, ∠QOR=60°, ∠ROS=30°, ∠SOT=35°, ∠TOU=20°; Sum = 35+60+30+35+20 = 180°",
            ],
            [
                'name' => '[Board S4] Q33. Explain how to draw a figure that has 3 acute angles, 1 right angle, and 2 obtuse angles (page 53, Q3), and describe the angles in a 6-sided example.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Draw a 6-vertex closed polygon ABCDEF where ∠A, ∠B, ∠C are < 90° (acute), ∠E = 90° (right), and ∠D, ∠F are between 90° and 180° (obtuse)', true],
                    ['Draw a triangle with 6 angles', false],
                    ['Draw a square, which has 3 acute and 1 right angle', false],
                    ['Draw a straight line with 6 dots', false],
                ],
                'solution' => "Step 1: A 6-sided polygon (like the star-like hexagon on solution page [11]) has 6 interior angles: 3 sharp tips (< 90°), 1 square corner (90°), and 2 wide corners (> 90°).\nAnswer: Draw a 6-vertex closed polygon ABCDEF where ∠A, ∠B, ∠C are < 90° (acute), ∠E = 90° (right), and ∠D, ∠F are between 90° and 180° (obtuse)",
            ],
            [
                'name' => '[Board S4] Q34. Explain the rules of "Let\'s Play a Game #1" and "Let\'s Play a Game #2" (pages 48–49) and why estimation games are helpful in geometry.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Game #1: Team 1 draws a secret angle, Team 2 guesses its degrees; Game #2: Team 1 announces a degree measure, Team 2 draws it freehand. In both, score = |guess − actual| (lowest wins), building intuition for angle sizes', true],
                    ['Both games forbid using a protractor even for checking, and highest score wins', false],
                    ['Game #1 is about drawing circles and Game #2 is about counting dots', false],
                    ['The winner is the team that draws the longest line segment', false],
                ],
                'solution' => "Step 1: Game #1 builds visual estimation of drawn angles; Game #2 builds freehand drawing accuracy.\nStep 2: Lowest total absolute error wins.\nAnswer: Game #1: Team 1 draws a secret angle, Team 2 guesses its degrees; Game #2: Team 1 announces a degree measure, Team 2 draws it freehand. In both, score = |guess − actual| (lowest wins), building intuition for angle sizes",
            ],
            [
                'name' => '[Board S4] Q35. Explain how to find the angle between the hands of a clock for 1 o\'clock, 2 o\'clock, 3 o\'clock, 4 o\'clock, and 6 o\'clock, and find the larger (reflex) angle at 9 o\'clock.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1 o\'clock = 30°, 2 o\'clock = 60°, 3 o\'clock = 90°, 4 o\'clock = 120°, 6 o\'clock = 180°; larger (reflex) angle at 9 o\'clock = 270°', true],
                    ['1 o\'clock = 15°, 2 o\'clock = 30°, 3 o\'clock = 45°, 4 o\'clock = 60°, 6 o\'clock = 90°; 9 o\'clock = 135°', false],
                    ['1 o\'clock = 30°, 2 o\'clock = 60°, 3 o\'clock = 90°, 4 o\'clock = 120°, 6 o\'clock = 180°; 9 o\'clock reflex = 90°', false],
                    ['All clock angles are 90°', false],
                ],
                'solution' => "Step 1: 360° ÷ 12 = 30° per hour mark.\nStep 2: Multiply by hours: 30°, 60°, 90°, 120°, 180°. At 9 o'clock clockwise from 12 to 9: 9 × 30° = 270°.\nAnswer: 1 o'clock = 30°, 2 o'clock = 60°, 3 o'clock = 90°, 4 o'clock = 120°, 6 o'clock = 180°; larger (reflex) angle at 9 o'clock = 270°",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Origami Paper Craft Angles:\nIn Q8 (page 43), students follow 8 origami steps to fold a square sheet into a rabbit face, then unfold it fully to inspect the creases.\n(i) What geometric figure does each straight crease represent?\n(ii) If two creases meet at a corner and overlap when folded onto each other, what angle do they form?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) A line segment; (ii) A right angle (90°)', true],
                    ['(i) A circle; (ii) A reflex angle (270°)', false],
                    ['(i) A point; (ii) A straight angle (180°)', false],
                    ['(i) A curve; (ii) An obtuse angle (135°)', false],
                ],
                'solution' => "Step 1: A crease from edge to edge is a line segment.\nStep 2: Folding a straight crease onto itself creates a 90° right angle.\nAnswer: (i) A line segment; (ii) A right angle (90°)",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Dividing a Circle Equally:\nA pizza/wheel is divided into equal wedges from the centre.\n(i) If it is divided into 5 equal wedges, what is the angle of each wedge?\n(ii) If it is divided into 9 equal wedges, what is the angle of each wedge?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 72°; (ii) 40°', true],
                    ['(i) 60°; (ii) 45°', false],
                    ['(i) 72°; (ii) 36°', false],
                    ['(i) 90°; (ii) 30°', false],
                ],
                'solution' => "Step 1: 360° ÷ 5 = 72°.\nStep 2: 360° ÷ 9 = 40°.\nAnswer: (i) 72°; (ii) 40°",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Triangle Angle Sum Investigation:\nIn Fig. 2.21 (page 43), a student draws three different triangles: one acute, one equilateral-looking, and one obtuse, and measures all three angles of each with a protractor.\n(i) What should the sum of the three angles be in each triangle?\n(ii) If two angles of a triangle measure 50° and 70°, what must the third angle measure?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 180° in each triangle; (ii) 60° (180° − 50° − 70°)', true],
                    ['(i) 360° in each triangle; (ii) 240°', false],
                    ['(i) 90° in each triangle; (ii) 30°', false],
                    ['(i) 180° only in right triangles; (ii) 80°', false],
                ],
                'solution' => "Step 1: The three angles of any triangle sum to 180°.\nStep 2: 180° − (50° + 70°) = 60°.\nAnswer: (i) 180° in each triangle; (ii) 60° (180° − 50° − 70°)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Lines and Angles, Board Set-4',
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
