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

class Class10MathsChapter7CoordinateGeometryBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 7: Coordinate Geometry.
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
            ['name' => 'Class 10', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 7: Coordinate Geometry',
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
                'name' => '[Board S2] The distance of a point from the x-axis is called its:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.1: Distance from the x-axis is the y-coordinate, or ordinate.',
                'options' => [
                    ['y-coordinate (ordinate)', true],
                    ['x-coordinate (abscissa)', false],
                    ['origin', false],
                    ['radius', false],
                ],
            ],
            [
                'name' => '[Board S2] The coordinates of any point lying on the y-axis are of the form:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every point on the y-axis has x-coordinate 0, so (0, y).',
                'options' => [
                    ['(0, y)', true],
                    ['(x, 0)', false],
                    ['(y, 0)', false],
                    ['(0, 0) only', false],
                ],
            ],
            [
                'name' => '[Board S2] The distance of the point P(−6, 8) from the origin is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√[(−6)² + 8²] = √(36 + 64) = √100 = 10 units.',
                'options' => [
                    ['10', true],
                    ['8', false],
                    ['6', false],
                    ['14', false],
                ],
            ],
            [
                'name' => '[Board S2] The distance between A(0, 6) and B(0, −2) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '|−2 − 6| = 8 units.',
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['6', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S2] The mid-point of the line segment joining (−5, 7) and (−1, 3) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '((−5 − 1)/2, (7 + 3)/2) = (−3, 5).',
                'options' => [
                    ['(−3, 5)', true],
                    ['(−3, 2)', false],
                    ['(3, −5)', false],
                    ['(−2, 5)', false],
                ],
            ],
            [
                'name' => '[Board S2] The distance between the points (0, 5) and (−5, 0) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√[(−5)² + (−5)²] = √50 = 5√2.',
                'options' => [
                    ['5√2', true],
                    ['5', false],
                    ['10', false],
                    ['2√5', false],
                ],
            ],
            [
                'name' => '[Board S2] The points (−4, 0), (4, 0), and (0, 3) are the vertices of a/an:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB = 8, AC = √(16 + 9) = 5, BC = √(16 + 9) = 5. Two equal sides → isosceles triangle.',
                'options' => [
                    ['isosceles triangle', true],
                    ['equilateral triangle', false],
                    ['right triangle', false],
                    ['scalene triangle', false],
                ],
            ],
            [
                'name' => '[Board S2] AOBC is a rectangle whose three vertices are A(0, 3), O(0, 0), and B(5, 0). The length of its diagonal AB is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB = √(5² + 3²) = √34.',
                'options' => [
                    ['√34', true],
                    ['5', false],
                    ['3', false],
                    ['√16', false],
                ],
            ],
            [
                'name' => '[Board S2] The perimeter of a triangle with vertices (0, 4), (0, 0), and (3, 0) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sides are 4, 3, and √(4² + 3²) = 5. Perimeter = 4 + 3 + 5 = 12.',
                'options' => [
                    ['12', true],
                    ['10', false],
                    ['11', false],
                    ['7 + √5', false],
                ],
            ],
            [
                'name' => '[Board S2] If A(4, 2), B(8, 4), and P(2, 1) are collinear points, then:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AP = √(4 + 1) = √5 and AB = √(16 + 4) = 2√5, so AP = (1/2)AB.',
                'options' => [
                    ['AP = (1/2)AB', true],
                    ['AP = (1/3)AB', false],
                    ['AP = AB', false],
                    ['AP = 2AB', false],
                ],
            ],
            [
                'name' => '[Board S2] If (a/3, 4) is the mid-point of the line segment joining Q(−6, 5) and R(−2, 3), then the value of a is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a/3 = (−6 − 2)/2 = −4 → a = −12.',
                'options' => [
                    ['−12', true],
                    ['−4', false],
                    ['12', false],
                    ['−6', false],
                ],
            ],
            [
                'name' => '[Board S2] The perpendicular bisector of the line segment joining A(1, 5) and B(4, 6) cuts the y-axis at:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Let P(0, y). 1 + (y − 5)² = 16 + (y − 6)² → −10y + 26 = −12y + 52 → 2y = 26 → y = 13 → (0, 13).',
                'options' => [
                    ['(0, 13)', true],
                    ['(0, −13)', false],
                    ['(0, 12)', false],
                    ['(13, 0)', false],
                ],
            ],
            [
                'name' => '[Board S2] The distance between the points (a cos θ, −a sin θ) and (a sin θ, a cos θ) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√[a²(sin θ − cos θ)² + a²(cos θ + sin θ)²] = √[a²(2)] = a√2.',
                'options' => [
                    ['a√2', true],
                    ['a', false],
                    ['2a', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S2] The fourth vertex D of a parallelogram ABCD whose three vertices are A(−2, 3), B(6, 7), and C(8, 3) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'D = A + C − B = (−2 + 8 − 6, 3 + 3 − 7) = (0, −1).',
                'options' => [
                    ['(0, −1)', true],
                    ['(0, 1)', false],
                    ['(−1, 0)', false],
                    ['(1, 0)', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the distance of point P(3, 4) from the x-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Distance from x-axis is |y| = 4 units.',
                'options' => [
                    ['4 units', true],
                    ['3 units', false],
                    ['5 units', false],
                    ['7 units', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the distance of point P(3, 4) from the y-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Distance from y-axis is |x| = 3 units.',
                'options' => [
                    ['3 units', true],
                    ['4 units', false],
                    ['5 units', false],
                    ['1 unit', false],
                ],
            ],
            [
                'name' => '[Board S2] If P(x, y) divides the line segment joining A(x₁, y₁) and B(x₂, y₂) internally in the ratio m₁ : m₂, which similarity criterion is used to derive the section formula? (Section 7.3)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.3 uses AA similarity criterion on △PAQ ~ △BPC.',
                'options' => [
                    ['AA similarity criterion', true],
                    ['SSS similarity criterion', false],
                    ['SAS similarity criterion', false],
                    ['RHS similarity criterion', false],
                ],
            ],
            [
                'name' => '[Board S2] According to "A Note to the Reader" (Section 7.4), when P lies on the line AB OUTSIDE the segment AB with PA : PB = m₁ : m₂, P divides AB:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.4 note: this is called dividing externally.',
                'options' => [
                    ['externally', true],
                    ['internally', false],
                    ['equally', false],
                    ['at the mid-point', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The points (3, 2), (−2, −3), and (2, 3) form a right triangle. Reason (R): Their squared side lengths are PQ² = 50, PR² = 2, and QR² = 52, satisfying PQ² + PR² = QR².',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Example 1).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): The mid-point of any line segment divides it in the ratio 1 : 2. Reason (R): The mid-point is equidistant from both endpoints.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (it divides in ratio 1 : 1). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Find the coordinates of the point P such that AP = (3/7)AB and P lies on segment AB joining A(−2, −2) and B(2, −4). (Ex 7.2, Q8)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AP : PB = 3 : 4. x = (3×2 + 4×(−2))/7 = −2/7; y = (3×(−4) + 4×(−2))/7 = −20/7 → (−2/7, −20/7).',
                'options' => [
                    ['(−2/7, −20/7)', true],
                    ['(−2/7, 20/7)', false],
                    ['(2/7, −20/7)', false],
                    ['(−4/7, −20/7)', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the coordinates of the points of trisection of the line segment joining (4, −1) and (−2, −3). (Ex 7.2, Q2)',
                'description' => $secB,
                'marks' => 2,
                'solution' => '1 : 2 point: ((−2 + 8)/3, (−3 − 2)/3) = (2, −5/3). 2 : 1 point: ((−4 + 4)/3, (−6 − 1)/3) = (0, −7/3).',
                'options' => [
                    ['(2, −5/3) and (0, −7/3)', true],
                    ['(2, 5/3) and (0, −7/3)', false],
                    ['(1, −5/3) and (0, −7/3)', false],
                    ['(2, −5/3) and (0, −5/3)', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the distance between A(4, 0) and C(0, 3) and between B(6, 0) and D(0, 8) (Fig. 7.2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AC = √(4² + 3²) = 5 units; BD = √(6² + 8²) = 10 units.',
                'options' => [
                    ['AC = 5 units, BD = 10 units', true],
                    ['AC = 7 units, BD = 14 units', false],
                    ['AC = 5 units, BD = 12 units', false],
                    ['AC = 4 units, BD = 8 units', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the ratio in which the y-axis divides the line segment joining (2, −3) and (−4, 5).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x = (−4k + 2)/(k + 1) = 0 → k = 1/2 → ratio 1 : 2.',
                'options' => [
                    ['1 : 2', true],
                    ['2 : 1', false],
                    ['3 : 5', false],
                    ['1 : 3', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the point on the y-axis equidistant from (5, −2) and (−3, 2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Let (0, y). 25 + (y + 2)² = 9 + (y − 2)² → 4y + 29 = −4y + 13 → 8y = −16 → y = −2 → (0, −2).',
                'options' => [
                    ['(0, −2)', true],
                    ['(0, 2)', false],
                    ['(−2, 0)', false],
                    ['(0, −4)', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Name the type of quadrilateral formed by (−1, −2), (1, 0), (−1, 2), and (−3, 0). (Ex 7.1, Q6(i))',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'All 4 sides = √(4 + 4) = 2√2; both diagonals = 4. Therefore it is a square.',
                'options' => [
                    ['Square', true],
                    ['Rhombus (not square)', false],
                    ['Rectangle', false],
                    ['Parallelogram only', false],
                ],
            ],
            [
                'name' => '[Board S2] Name the type of quadrilateral formed by (−3, 5), (3, 1), (0, 3), and (−1, −4). (Ex 7.1, Q6(ii))',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Point C(0, 3) is the exact mid-point of A(−3, 5) and B(3, 1), so A, B, C are collinear! Hence NO quadrilateral is formed.',
                'options' => [
                    ['No quadrilateral (three points are collinear)', true],
                    ['Square', false],
                    ['Parallelogram', false],
                    ['Rectangle', false],
                ],
            ],
            [
                'name' => '[Board S2] Name the type of quadrilateral formed by (4, 5), (7, 6), (4, 3), and (1, 2). (Ex 7.1, Q6(iii))',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB = CD = √10, BC = DA = √18, while diagonals AC = 2 and BD = √52 (unequal). Hence it is a parallelogram.',
                'options' => [
                    ['Parallelogram (not rectangle)', true],
                    ['Rectangle', false],
                    ['Square', false],
                    ['No quadrilateral', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the coordinates of the points which divide the line segment joining A(−2, 2) and B(2, 8) into four equal parts. (Ex 7.2, Q9)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Mid-point Q = (0, 5). Mid-point of AQ is P = (−1, 7/2). Mid-point of QB is R = (1, 13/2).',
                'options' => [
                    ['(−1, 7/2), (0, 5), (1, 13/2)', true],
                    ['(−1, 3), (0, 5), (1, 7)', false],
                    ['(−1, 7/2), (0, 4), (1, 13/2)', false],
                    ['(−1, 5/2), (0, 5), (1, 15/2)', false],
                ],
            ],
            [
                'name' => '[Board S2] If the point (x, y) is equidistant from (a + b, b − a) and (a − b, a + b), which relation holds?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Expanding and cancelling x², y², a², b² gives −2x(a+b) − 2y(b−a) = −2x(a−b) − 2y(a+b) → 4bx = 4ay → bx = ay.',
                'options' => [
                    ['bx = ay', true],
                    ['ax = by', false],
                    ['bx + ay = 0', false],
                    ['ax + by = 0', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the value of y if the distance between A(3, −1) and B(11, y) is 10 units.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '64 + (y + 1)² = 100 → (y + 1)² = 36 → y + 1 = ±6 → y = 5 or −7.',
                'options' => [
                    ['5 or −7', true],
                    ['−5 or 7', false],
                    ['5 or 7', false],
                    ['−5 or −7', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Show whether the 4 friends seated at A(3, 4), B(6, 7), C(9, 4), and D(6, 1) (Ex 7.1, Q5 — Fig. 7.8) form a square. Who is correct, Champa (yes) or Chameli (no)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AB = BC = CD = DA = √(9 + 9) = 3√2; diagonals AC = 6 and BD = 6. Therefore ABCD is a square and Champa is correct.',
                'options' => [
                    ['Yes, square (side 3√2, diagonal 6); Champa is correct', true],
                    ['No, rhombus only; Chameli is correct', false],
                    ['Yes, rectangle; Champa is correct', false],
                    ['No, parallelogram only; Chameli is correct', false],
                ],
            ],
            [
                'name' => '[Board S2] If the centre of a circle is (2a, a − 7), find the values of a if the circle passes through (11, −9) and has diameter 10√2 units.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Radius = 5√2 → r² = 50. (2a − 11)² + (a + 2)² = 50 → 5a² − 40a + 75 = 0 → a² − 8a + 15 = 0 → a = 3 or 5.',
                'options' => [
                    ['3 or 5', true],
                    ['2 or 6', false],
                    ['−3 or 5', false],
                    ['4 or 6', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the coordinates of the point equidistant from the three points A(6, −6), B(3, −7), and C(3, 3) (circumcentre).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let O(x, y). OB² = OC² → (y + 7)² = (y − 3)² → 20y = −40 → y = −2. OA² = OC² → (x − 6)² + 16 = (x − 3)² + 25 → −6x + 18 = 0 → x = 3 → O(3, −2).',
                'options' => [
                    ['(3, −2)', true],
                    ['(3, 2)', false],
                    ['(−3, −2)', false],
                    ['(2, −3)', false],
                ],
            ],
            [
                'name' => '[Board S2] The line segment joining A(3, −4) and B(1, 2) is trisected at P(p, −2) and Q(5/3, q). Find p and q.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'P divides AB in 1 : 2 → p = (1×1 + 2×3)/3 = 7/3. Q divides AB in 2 : 1 → q = (2×2 + 1×(−4))/3 = 0.',
                'options' => [
                    ['p = 7/3, q = 0', true],
                    ['p = 5/3, q = 0', false],
                    ['p = 7/3, q = −2', false],
                    ['p = 2, q = 1', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Town Grid): Town A is at (0, 0), Town B is at (36, 15), and Town C is the mid-point of AB. Find: (i) distance AB, (ii) coordinates of C, and (iii) distance AC.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) AB = √(36² + 15²) = 39 km. (ii) C = (18, 7.5). (iii) AC = 39/2 = 19.5 km.',
                'options' => [
                    ['(i) 39 km, (ii) (18, 7.5), (iii) 19.5 km', true],
                    ['(i) 39 km, (ii) (18, 15), (iii) 19.5 km', false],
                    ['(i) 41 km, (ii) (18, 7.5), (iii) 20.5 km', false],
                    ['(i) 39 km, (ii) (12, 5), (iii) 13 km', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Drone Delivery): A drone takes off from warehouse W(2, 3), drops a parcel at house H(8, 11), and lands at hub U(14, 19). Find: (i) distance WH, (ii) distance HU, and (iii) whether W, H, U are collinear.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) WH = √(6² + 8²) = 10. (ii) HU = √(6² + 8²) = 10. (iii) WU = √(12² + 16²) = 20 = WH + HU → Yes, collinear.',
                'options' => [
                    ['(i) 10, (ii) 10, (iii) Yes, collinear', true],
                    ['(i) 10, (ii) 10, (iii) No', false],
                    ['(i) 14, (ii) 14, (iii) Yes, collinear', false],
                    ['(i) 8, (ii) 8, (iii) Yes, collinear', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Rhombus Park): A park in the shape of a rhombus has vertices A(3, 0), B(4, 5), C(−1, 4), and D(−2, −1). Find: (i) length of diagonal AC, (ii) length of diagonal BD, and (iii) area of the park.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) AC = 4√2. (ii) BD = 6√2. (iii) Area = (1/2)(4√2)(6√2) = 24 sq. units.',
                'options' => [
                    ['(i) 4√2, (ii) 6√2, (iii) 24 sq. units', true],
                    ['(i) 4√2, (ii) 6√2, (iii) 48 sq. units', false],
                    ['(i) 6√2, (ii) 8√2, (iii) 48 sq. units', false],
                    ['(i) 4, (ii) 6, (iii) 12 sq. units', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Coordinate Geometry, Board Set-2', $questionsData);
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
