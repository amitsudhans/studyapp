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

class Class9MathsChapter1CoordinatesBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 1: Orienting Yourself: The Use of Coordinates.
     */
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 9', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 1: Orienting Yourself: The Use of Coordinates',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 Mark each = 20 Marks)
            [
                'name' => '[Board S1] What are the coordinates of the origin O where the x-axis and y-axis intersect?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.3: The intersection of both axes is the origin O(0, 0).',
                'options' => [
                    ['(0, 0)', true],
                    ['(1, 0)', false],
                    ['(0, 1)', false],
                    ['(1, 1)', false],
                ],
            ],
            [
                'name' => '[Board S1] Which ancient Indian mathematician formalised zero and negative numbers, making the four-quadrant Cartesian plane possible?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.1: Brahmagupta (c. 628 CE).',
                'options' => [
                    ['Brahmagupta', true],
                    ['Baudhāyana', false],
                    ['Āryabhaṭa', false],
                    ['Ptolemy', false],
                ],
            ],
            [
                'name' => '[Board S1] Which mathematician formalised in 1637 CE that any point in a 2-D plane can be defined by two numbers representing distances from two perpendicular axes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.1: René Descartes (1637 CE).',
                'options' => [
                    ['René Descartes', true],
                    ['Al-Bīrūnī', false],
                    ['Ömar Khayyām', false],
                    ['Hipparchus', false],
                ],
            ],
            [
                'name' => '[Board S1] Which ancient Indian city served as the central longitude meridian ("Arin" in Arabic geography)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.1: Ujjayinī.',
                'options' => [
                    ['Ujjayinī', true],
                    ['Pāṭaliputra', false],
                    ['Takṣaśilā', false],
                    ['Vārāṇasī', false],
                ],
            ],
            [
                'name' => '[Board S1] In which quadrant does the point Q(−5, 3) lie (Fig. 1.4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x < 0 and y > 0 corresponds to Quadrant II.',
                'options' => [
                    ['Quadrant II', true],
                    ['Quadrant I', false],
                    ['Quadrant III', false],
                    ['Quadrant IV', false],
                ],
            ],
            [
                'name' => '[Board S1] In which quadrant does the point S(3, −5) lie (Fig. 1.4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x > 0 and y < 0 corresponds to Quadrant IV.',
                'options' => [
                    ['Quadrant IV', true],
                    ['Quadrant I', false],
                    ['Quadrant II', false],
                    ['Quadrant III', false],
                ],
            ],
            [
                'name' => '[Board S1] Every point on the x-axis has coordinates of the form:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.3: Its y-coordinate is 0, so (x, 0).',
                'options' => [
                    ['(x, 0)', true],
                    ['(0, y)', false],
                    ['(x, x)', false],
                    ['(0, x)', false],
                ],
            ],
            [
                'name' => '[Board S1] Every point on the y-axis has its x-coordinate equal to:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.3: Points on the y-axis are (0, y), so x = 0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['y', false],
                    ['−1', false],
                ],
            ],
            [
                'name' => '[Board S1] The point B(4.5, 0) lies (Fig. 1.2):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = 0 and x = 4.5 > 0 → on the positive x-axis (to the right of O).',
                'options' => [
                    ['On the x-axis, 4.5 units to the right of O', true],
                    ['On the x-axis, 4.5 units to the left of O', false],
                    ['On the y-axis, 4.5 units above O', false],
                    ['In Quadrant I', false],
                ],
            ],
            [
                'name' => '[Board S1] The perpendicular distance of the point P(−4, 7) from the y-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Distance from y-axis = |x-coordinate| = |−4| = 4 units.',
                'options' => [
                    ['4 units', true],
                    ['7 units', false],
                    ['−4 units', false],
                    ['11 units', false],
                ],
            ],
            [
                'name' => '[Board S1] The perpendicular distance of the point P(3, −6) from the x-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Distance from x-axis = |y-coordinate| = |−6| = 6 units.',
                'options' => [
                    ['6 units', true],
                    ['3 units', false],
                    ['−6 units', false],
                    ['9 units', false],
                ],
            ],
            [
                'name' => '[Board S1] Ordered pairs (x, y) and (y, x) represent the exact same point if and only if:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Chapter Summary: (x, y) = (y, x) if and only if x = y.',
                'options' => [
                    ['x = y', true],
                    ['x = −y', false],
                    ['x > y', false],
                    ['x + y = 1', false],
                ],
            ],
            [
                'name' => '[Board S1] What are the signs of (x, y) for any point in Quadrant III?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.3: (−, −).',
                'options' => [
                    ['(−, −)', true],
                    ['(+, +)', false],
                    ['(−, +)', false],
                    ['(+, −)', false],
                ],
            ],
            [
                'name' => '[Board S1] The distance between the points (x₁, y) and (x₂, y) lying on a line parallel to the x-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Chapter Summary: |x₂ − x₁|.',
                'options' => [
                    ['|x₂ − x₁|', true],
                    ['|y₂ − y₁|', false],
                    ['x₁ + x₂', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S1] In the Sindhu-Sarasvatī Civilisation, city streets were laid out in North–South and East–West grids at uniform distances of about:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.1: About 10 metres apart.',
                'options' => [
                    ['10 metres apart', true],
                    ['100 metres apart', false],
                    ['2 metres apart', false],
                    ['50 metres apart', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the distance between A(3, 4) and D(7, 1) (Fig. 1.6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√[(7 − 3)² + (1 − 4)²] = √(16 + 9) = √25 = 5 units.',
                'options' => [
                    ['5 units', true],
                    ['7 units', false],
                    ['√7 units', false],
                    ['4 units', false],
                ],
            ],
            [
                'name' => '[Board S1] The mirror image of the point A(3, 4) reflected in the y-axis (Fig. 1.9) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Reflection in the y-axis negates the x-coordinate: (−3, 4).',
                'options' => [
                    ['(−3, 4)', true],
                    ['(3, −4)', false],
                    ['(−3, −4)', false],
                    ['(4, 3)', false],
                ],
            ],
            [
                'name' => '[Board S1] Point W has x-coordinate −5. Any point H on the line through W parallel to the y-axis can lie in (Exercise Q2):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since x = −5 < 0, H lies in Quadrant II (y > 0), on the negative x-axis (y = 0), or in Quadrant III (y < 0).',
                'options' => [
                    ['Quadrant II or Quadrant III (or on the negative x-axis)', true],
                    ['Quadrant I or Quadrant IV', false],
                    ['Quadrant I or Quadrant II', false],
                    ['Only on the y-axis', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The points (2, 5) and (5, 2) represent the same location on the Cartesian plane. Reason (R): Two ordered pairs (x, y) and (y, x) are equal if and only if x = y.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false ((2, 5) ≠ (5, 2)). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): Reflection of ΔADM in the y-axis preserves the lengths of its sides. Reason (R): Distances depend on squares of differences (x₂ − x₁)² and (y₂ − y₁)², which remain unchanged when x-coordinates change sign.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 1.4, Fig. 1.9).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Find the distance between D(7, 1) and M(9, 6) (Fig. 1.7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '√[(9 − 7)² + (6 − 1)²] = √(4 + 25) = √29 units.',
                'options' => [
                    ['√29 units', true],
                    ['√21 units', false],
                    ['7 units', false],
                    ['√40 units', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the distance between M(9, 6) and A(3, 4) (Fig. 1.7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '√[(3 − 9)² + (4 − 6)²] = √(36 + 4) = √40 units.',
                'options' => [
                    ['√40 units', true],
                    ['√29 units', false],
                    ['8 units', false],
                    ['√32 units', false],
                ],
            ],
            [
                'name' => '[Board S1] Reiaan\'s rectangular study table has three feet at (8, 9), (11, 9), and (11, 7) (Ex 1.2 Q1). Find the fourth foot and dimensions (length × width).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Fourth foot is (8, 7). Length = 11 − 8 = 3 ft; width = 9 − 7 = 2 ft.',
                'options' => [
                    ['(8, 7); 3 ft × 2 ft', true],
                    ['(8, 7); 4 ft × 2 ft', false],
                    ['(7, 8); 3 ft × 2 ft', false],
                    ['(9, 7); 2 ft × 2 ft', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the coordinates of the midpoint of segment ST where S = (−3, 0) and T = (3, 0) (End-of-Chapter Ex Q9).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '((−3 + 3)/2, (0 + 0)/2) = (0, 0).',
                'options' => [
                    ['(0, 0)', true],
                    ['(3, 0)', false],
                    ['(−3, 0)', false],
                    ['(0, 3)', false],
                ],
            ],
            [
                'name' => '[Board S1] Using the distance formula, find the distance between G(0, −4.5) and H(0, 4) (Fig. 1.2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '|4 − (−4.5)| = 8.5 units.',
                'options' => [
                    ['8.5 units', true],
                    ['0.5 units', false],
                    ['8 units', false],
                    ['9 units', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Consider quadrilateral RAMP with R(3, 0), A(0, −2), M(−5, −2), and P(−5, 2) (Ex Q3). Which side is parallel to the x-axis, and which two points are mirror images in the x-axis?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'A(0, −2) and M(−5, −2) share y = −2 → AM ∥ x-axis. M(−5, −2) and P(−5, 2) are mirror images in the x-axis.',
                'options' => [
                    ['AM ∥ x-axis; M and P are mirror images in x-axis', true],
                    ['PM ∥ x-axis; R and A are mirror images in y-axis', false],
                    ['RA ∥ x-axis; M and P are mirror images in y-axis', false],
                    ['AM ∥ y-axis; A and P are mirror images in x-axis', false],
                ],
            ],
            [
                'name' => '[Board S1] Check whether M(−3, −4), A(0, 0), and G(6, 8) are collinear using the distance formula (Ex Q6).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'MA = √(9+16) = 5; AG = √(36+64) = 10; MG = √(81+144) = √225 = 15. Since MA + AG = 5 + 10 = 15 = MG, yes, they are collinear.',
                'options' => [
                    ['Yes, collinear (MA = 5, AG = 10, MG = 15)', true],
                    ['No, not collinear (MA = 5, AG = 10, MG = 12)', false],
                    ['Yes, collinear (MA = 4, AG = 8, MG = 12)', false],
                    ['No, they form an equilateral triangle', false],
                ],
            ],
            [
                'name' => '[Board S1] If M(−7, 1) is the midpoint of segment AB with A(3, −4), find the coordinates of B(x, y) (Ex Q10).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(3 + x)/2 = −7 → x = −17; (−4 + y)/2 = 1 → y = 6. So B = (−17, 6).',
                'options' => [
                    ['(−17, 6)', true],
                    ['(−11, −2)', false],
                    ['(17, −6)', false],
                    ['(−17, −6)', false],
                ],
            ],
            [
                'name' => '[Board S1] In a city grid where (2, 5) means 2nd N–S street meeting 5th E–W street (Ex Q14), how many intersections can be called (4, 3) and how many (3, 4)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Ordered pairs uniquely specify locations: only 1 intersection is (4, 3) and only 1 intersection is (3, 4).',
                'options' => [
                    ['Only 1 each (uniquely determined)', true],
                    ['2 each', false],
                    ['4 and 3 respectively', false],
                    ['Infinitely many', false],
                ],
            ],
            [
                'name' => '[Board S1] State whether M is the midpoint of ST for S(2, 3), M(3, 4), T(4, 5) and for S(0, 0), M(0, 5), T(0, −10) (Ex Q9).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'First: ((2+4)/2, (3+5)/2) = (3, 4) → Yes. Second: ((0+0)/2, (0−10)/2) = (0, −5) ≠ (0, 5) → No.',
                'options' => [
                    ['Yes for first; No for second', true],
                    ['Yes for both', false],
                    ['No for both', false],
                    ['No for first; Yes for second', false],
                ],
            ],
            [
                'name' => '[Board S1] Reflect ΔADM with A(3, 4), D(7, 1), M(9, 6) in the y-axis. Write the coordinates of A′, D′, M′ (Fig. 1.9).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Negate x-coordinates: A′(−3, 4), D′(−7, 1), M′(−9, 6).',
                'options' => [
                    ['A′(−3, 4), D′(−7, 1), M′(−9, 6)', true],
                    ['A′(3, −4), D′(7, −1), M′(9, −6)', false],
                    ['A′(−3, −4), D′(−7, −1), M′(−9, −6)', false],
                    ['A′(4, 3), D′(1, 7), M′(6, 9)', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Show that A(2, 1), B(−1, 2), C(−2, −1), and D(1, −2) form a square ABCD and find its side length and area (Ex Q16).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AB = BC = CD = DA = √(9 + 1) = √10 units. Diagonals AC = BD = √(16 + 4) = √20 units. Thus ABCD is a square with area = (√10)² = 10 sq units.',
                'options' => [
                    ['Square; side = √10 units, area = 10 sq units', true],
                    ['Rhombus (not square); side = √10 units, area = 8 sq units', false],
                    ['Square; side = √5 units, area = 5 sq units', false],
                    ['Rectangle; area = 12 sq units', false],
                ],
            ],
            [
                'name' => '[Board S1] Given A(1, −8), B(−4, 7), and C(−7, −4), show they lie on a circle K centred at O(0, 0). Find the radius, and check if D(−5, 6) and E(0, 9) lie inside, on, or outside K (Ex Q12).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'OA = √(1+64) = √65, OB = √(16+49) = √65, OC = √(49+16) = √65 → r = √65. OD = √(25+36) = √61 < √65 (inside). OE = 9 = √81 > √65 (outside).',
                'options' => [
                    ['r = √65; D lies inside, E lies outside', true],
                    ['r = √65; D lies outside, E lies inside', false],
                    ['r = 8; D lies on circle, E lies outside', false],
                    ['r = √65; both lie on the circle', false],
                ],
            ],
            [
                'name' => '[Board S1] Let P and Q be points of trisection of segment AB joining A(4, 7) and B(16, −2), with P closer to A and Q closer to B. Find P and Q (Ex Q11).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'P divides AB in 1:2: ((2×4 + 1×16)/3, (2×7 + 1×(−2))/3) = (8, 4). Q is midpoint of PB: ((8+16)/2, (4−2)/2) = (12, 1).',
                'options' => [
                    ['P(8, 4) and Q(12, 1)', true],
                    ['P(10, 2.5) and Q(13, 0)', false],
                    ['P(12, 1) and Q(8, 4)', false],
                    ['P(8, 5) and Q(12, 2)', false],
                ],
            ],
            [
                'name' => '[Board S1] The midpoints of the sides of ΔABC are D(5, 1), E(6, 5), and F(0, 3) (Ex Q13). Find the coordinates of the vertices A, B, and C.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sum of vertices = D + E + F = (11, 9). Each vertex = (D + E + F) − 2(opposite midpoint): A = (11−12, 9−10) = (−1, −1), B = (11−0, 9−6) = (11, 3), C = (11−10, 9−2) = (1, 7).',
                'options' => [
                    ['(−1, −1), (11, 3), (1, 7)', true],
                    ['(1, 1), (10, 4), (0, 6)', false],
                    ['(−1, 1), (11, −3), (1, 7)', false],
                    ['(2, 0), (10, 4), (0, 6)', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Reiaan\'s Room Doors, Ex 1.1 Fig. 1.3): The room door spans D₁(8, 0) to R₁(11.5, 0) and the bathroom door spans B₁(0, 1.5) to B₂(0, 4). Find: (i) width of room door, (ii) width of bathroom door, (iii) which door is wider.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 11.5 − 8 = 3.5 ft. (ii) 4 − 1.5 = 2.5 ft. (iii) Room door is wider (bathroom door is narrower by 1 ft).',
                'options' => [
                    ['3.5 ft, 2.5 ft; bathroom door is narrower', true],
                    ['3.5 ft, 2.5 ft; bathroom door is wider', false],
                    ['3.0 ft, 2.5 ft; room door is wider', false],
                    ['4.0 ft, 2.0 ft; room door is wider', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Computer Graphics Screen, Ex Q15): Screen is 800 × 600 px (origin at bottom-left). Circle A has centre (100, 150), r = 80; Circle B has centre (250, 230), r = 100. Find: (i) distance AB, (ii) whether the two circles intersect.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) AB = √(150² + 80²) = √(22500 + 6400) = √28900 = 170 px. (ii) Sum of radii = 80 + 100 = 180 px > 170 px → Yes, they intersect (and both lie inside the screen).',
                'options' => [
                    ['AB = 170 px; Yes, they intersect', true],
                    ['AB = 170 px; No, they do not intersect', false],
                    ['AB = 190 px; No, they do not intersect', false],
                    ['AB = 180 px; They touch externally', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Reiaan\'s Room Dimensions, Ex 1.1 & 1.2): Bedroom corners are O(0, 0), A(12, 0), B(12, 10), C(0, 10). Find: (i) area of the bedroom floor, (ii) length of diagonal OB.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 12 × 10 = 120 sq ft. (ii) OB = √(12² + 10²) = √244 ≈ 15.62 ft.',
                'options' => [
                    ['120 sq ft and √244 ft', true],
                    ['44 sq ft and √244 ft', false],
                    ['120 sq ft and 22 ft', false],
                    ['100 sq ft and √200 ft', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Orienting Yourself: The Use of Coordinates, Board Set-1', $questionsData);
    }

    /**
     * Persist the exam and questions with shuffled MCQ options.
     *
     * @param  array<int, array<string, mixed>>  $questionsData
     */
    private function seedExam(User $admin, Syllabus $syllabus, Standard $standard, Subject $subject, Chapter $chapter, string $examName, array $questionsData): void
    {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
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
