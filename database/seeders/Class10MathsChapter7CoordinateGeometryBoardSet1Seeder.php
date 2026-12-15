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

class Class10MathsChapter7CoordinateGeometryBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 7: Coordinate Geometry.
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
                'name' => '[Board S1] The distance of a point from the y-axis is called its: (Section 7.1)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.1: Distance from the y-axis is the x-coordinate, or abscissa.',
                'options' => [
                    ['x-coordinate (abscissa)', true],
                    ['y-coordinate (ordinate)', false],
                    ['origin', false],
                    ['distance from origin', false],
                ],
            ],
            [
                'name' => '[Board S1] The coordinates of any point lying on the x-axis are of the form:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every point on the x-axis has y-coordinate 0, so its form is (x, 0).',
                'options' => [
                    ['(x, 0)', true],
                    ['(0, y)', false],
                    ['(x, y)', false],
                    ['(y, 0)', false],
                ],
            ],
            [
                'name' => '[Board S1] The distance between two points P(x₁, y₁) and Q(x₂, y₂) is given by the distance formula:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.2: PQ = √[(x₂ − x₁)² + (y₂ − y₁)²].',
                'options' => [
                    ['√[(x₂ − x₁)² + (y₂ − y₁)²]', true],
                    ['√[(x₂ + x₁)² + (y₂ + y₁)²]', false],
                    ['√[(x₂ − x₁)² − (y₂ − y₁)²]', false],
                    ['(x₂ − x₁) + (y₂ − y₁)', false],
                ],
            ],
            [
                'name' => '[Board S1] The distance of a point P(x, y) from the origin O(0, 0) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'OP = √[(x − 0)² + (y − 0)²] = √(x² + y²).',
                'options' => [
                    ['√(x² + y²)', true],
                    ['x + y', false],
                    ['√(x² − y²)', false],
                    ['x² + y²', false],
                ],
            ],
            [
                'name' => '[Board S1] The distance between the points (2, 3) and (4, 1) (Ex 7.1, Q1(i)) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√[(4 − 2)² + (1 − 3)²] = √(4 + 4) = √8 = 2√2 units.',
                'options' => [
                    ['2√2', true],
                    ['2', false],
                    ['4', false],
                    ['√2', false],
                ],
            ],
            [
                'name' => '[Board S1] The distance between (−5, 7) and (−1, 3) (Ex 7.1, Q1(ii)) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√[(−1 + 5)² + (3 − 7)²] = √(16 + 16) = √32 = 4√2 units.',
                'options' => [
                    ['4√2', true],
                    ['2√2', false],
                    ['4', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S1] The distance between (a, b) and (−a, −b) (Ex 7.1, Q1(iii)) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√[(−2a)² + (−2b)²] = √(4a² + 4b²) = 2√(a² + b²).',
                'options' => [
                    ['2√(a² + b²)', true],
                    ['√(a² + b²)', false],
                    ['2(a + b)', false],
                    ['4√(a² + b²)', false],
                ],
            ],
            [
                'name' => '[Board S1] The distance between (0, 0) and (36, 15) (Ex 7.1, Q2) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(36² + 15²) = √(1296 + 225) = √1521 = 39 units.',
                'options' => [
                    ['39', true],
                    ['41', false],
                    ['35', false],
                    ['51', false],
                ],
            ],
            [
                'name' => '[Board S1] The distance between A(4, 0) and B(6, 0) on the x-axis (Fig. 7.2) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB = |6 − 4| = 2 units.',
                'options' => [
                    ['2 units', true],
                    ['4 units', false],
                    ['6 units', false],
                    ['10 units', false],
                ],
            ],
            [
                'name' => '[Board S1] The distance between C(0, 3) and D(0, 8) on the y-axis (Fig. 7.2) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'CD = |8 − 3| = 5 units.',
                'options' => [
                    ['5 units', true],
                    ['3 units', false],
                    ['8 units', false],
                    ['11 units', false],
                ],
            ],
            [
                'name' => '[Board S1] The distance between P(4, 6) and Q(6, 8) (Fig. 7.3) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'PQ = √[(6 − 4)² + (8 − 6)²] = √(4 + 4) = 2√2 units.',
                'options' => [
                    ['2√2 units', true],
                    ['4 units', false],
                    ['2 units', false],
                    ['√10 units', false],
                ],
            ],
            [
                'name' => '[Board S1] The distance between P(6, 4) and Q(−5, −3) (Fig. 7.4) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'PQ = √[(−5 − 6)² + (−3 − 4)²] = √(121 + 49) = √170 units.',
                'options' => [
                    ['√170 units', true],
                    ['√130 units', false],
                    ['13 units', false],
                    ['√146 units', false],
                ],
            ],
            [
                'name' => '[Board S1] The mid-point of the line segment joining P(x₁, y₁) and Q(x₂, y₂) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Special case of section formula with m₁ : m₂ = 1 : 1: ((x₁ + x₂)/2, (y₁ + y₂)/2).',
                'options' => [
                    ['((x₁ + x₂)/2, (y₁ + y₂)/2)', true],
                    ['((x₂ − x₁)/2, (y₂ − y₁)/2)', false],
                    ['(x₁ + x₂, y₁ + y₂)', false],
                    ['((x₁ + y₁)/2, (x₂ + y₂)/2)', false],
                ],
            ],
            [
                'name' => '[Board S1] The coordinates of the point dividing the join of (4, −3) and (8, 5) internally in the ratio 3 : 1 (Example 6) are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = (3×8 + 1×4)/4 = 28/4 = 7; y = (3×5 + 1×(−3))/4 = 12/4 = 3 → (7, 3).',
                'options' => [
                    ['(7, 3)', true],
                    ['(6, 2)', false],
                    ['(5, 1)', false],
                    ['(3, 7)', false],
                ],
            ],
            [
                'name' => '[Board S1] The coordinates of the point dividing the join of (−1, 7) and (4, −3) internally in the ratio 2 : 3 (Ex 7.2, Q1) are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = (2×4 + 3×(−1))/5 = 5/5 = 1; y = (2×(−3) + 3×7)/5 = 15/5 = 3 → (1, 3).',
                'options' => [
                    ['(1, 3)', true],
                    ['(3, 1)', false],
                    ['(2, 3)', false],
                    ['(1, 2)', false],
                ],
            ],
            [
                'name' => '[Board S1] What type of triangle is formed by the points (5, −2), (6, 4), and (7, −2)? (Ex 7.1, Q4)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AB = √(1 + 36) = √37, BC = √(1 + 36) = √37, AC = 2. Since AB = BC, it is an isosceles triangle.',
                'options' => [
                    ['Isosceles triangle', true],
                    ['Equilateral triangle', false],
                    ['Right-angled triangle', false],
                    ['Scalene triangle', false],
                ],
            ],
            [
                'name' => '[Board S1] If P(x, y) divides the join of A(x₁, y₁) and B(x₂, y₂) internally in the ratio k : 1, then its coordinates are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.3: ((kx₂ + x₁)/(k + 1), (ky₂ + y₁)/(k + 1)).',
                'options' => [
                    ['((kx₂ + x₁)/(k + 1), (ky₂ + y₁)/(k + 1))', true],
                    ['((kx₁ + x₂)/(k + 1), (ky₁ + y₂)/(k + 1))', false],
                    ['((kx₂ − x₁)/(k − 1), (ky₂ − y₁)/(k − 1))', false],
                    ['(kx₂ + x₁, ky₂ + y₁)', false],
                ],
            ],
            [
                'name' => '[Board S1] The graph of a linear equation ax + by + c = 0 (a, b not simultaneously zero) is always a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.1: A linear equation in two variables represents a straight line.',
                'options' => [
                    ['straight line', true],
                    ['parabola', false],
                    ['circle', false],
                    ['triangle', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The point (0, 9) is equidistant from A(6, 5) and B(−4, 3). Reason (R): Any point equidistant from A and B lies on the perpendicular bisector of AB.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R explains A (Example 5: AP = BP = √52).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): The points (1, 5), (2, 3), and (−2, −11) are collinear. Reason (R): Three points A, B, C are collinear if AB + BC = AC (for B between A and C).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (Ex 7.1, Q3: AB = √5, BC = √212, AC = √265; they do not satisfy collinearity). R is true.',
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
                'name' => '[Board S1] Find the point on the x-axis which is equidistant from (2, −5) and (−2, 9). (Ex 7.1, Q7)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Let P(x, 0). (x − 2)² + 25 = (x + 2)² + 81 → −4x + 29 = 4x + 85 → 8x = −56 → x = −7. Point is (−7, 0).',
                'options' => [
                    ['(−7, 0)', true],
                    ['(7, 0)', false],
                    ['(−6, 0)', false],
                    ['(0, −7)', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the values of y for which the distance between P(2, −3) and Q(10, y) is 10 units. (Ex 7.1, Q8)',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(10 − 2)² + (y + 3)² = 100 → 64 + (y + 3)² = 100 → (y + 3)² = 36 → y + 3 = ±6 → y = 3 or −9.',
                'options' => [
                    ['3 or −9', true],
                    ['−3 or 9', false],
                    ['3 or 9', false],
                    ['−3 or −9', false],
                ],
            ],
            [
                'name' => '[Board S1] Find a relation between x and y such that (x, y) is equidistant from (7, 1) and (3, 5). (Example 4)',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x − 7)² + (y − 1)² = (x − 3)² + (y − 5)² → −14x − 2y + 50 = −6x − 10y + 34 → 8x − 8y = 16 → x − y = 2.',
                'options' => [
                    ['x − y = 2', true],
                    ['x + y = 2', false],
                    ['x − y = −2', false],
                    ['2x − y = 2', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the coordinates of point A, where AB is a diameter of a circle with centre (2, −3) and B(1, 4). (Ex 7.2, Q7)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Centre is mid-point of AB: (x + 1)/2 = 2 → x = 3; (y + 4)/2 = −3 → y = −10. So A(3, −10).',
                'options' => [
                    ['(3, −10)', true],
                    ['(3, 10)', false],
                    ['(−3, −10)', false],
                    ['(1, −10)', false],
                ],
            ],
            [
                'name' => '[Board S1] If A(6, 1), B(8, 2), C(9, 4), and D(p, 3) are the vertices of a parallelogram taken in order, find p. (Example 10)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Mid-point of AC = Mid-point of BD → (6 + 9)/2 = (8 + p)/2 → 15 = 8 + p → p = 7.',
                'options' => [
                    ['7', true],
                    ['6', false],
                    ['8', false],
                    ['5', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] In what ratio does the point (−4, 6) divide the line segment joining A(−6, 10) and B(3, −8)? (Example 7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Let ratio be k : 1. −4 = (3k − 6)/(k + 1) → −4k − 4 = 3k − 6 → 7k = 2 → k : 1 = 2 : 7.',
                'options' => [
                    ['2 : 7', true],
                    ['7 : 2', false],
                    ['2 : 5', false],
                    ['3 : 7', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the ratio in which the y-axis divides the line segment joining (5, −6) and (−1, −4), and find the point of intersection. (Example 9)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x = (−k + 5)/(k + 1) = 0 → k = 5 (ratio 5 : 1). y = (−4(5) − 6)/6 = −26/6 = −13/3 → (0, −13/3).',
                'options' => [
                    ['5 : 1 and (0, −13/3)', true],
                    ['1 : 5 and (0, −13/3)', false],
                    ['5 : 1 and (0, 13/3)', false],
                    ['5 : 1 and (−13/3, 0)', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the ratio in which the x-axis divides the join of A(1, −5) and B(−4, 5), and find the point of division. (Ex 7.2, Q5)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'y = (5k − 5)/(k + 1) = 0 → k = 1 (ratio 1 : 1). x = (−4 + 1)/2 = −3/2 → (−3/2, 0).',
                'options' => [
                    ['1 : 1 and (−3/2, 0)', true],
                    ['1 : 1 and (3/2, 0)', false],
                    ['1 : 2 and (−3/2, 0)', false],
                    ['1 : 1 and (0, −3/2)', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the ratio in which the line segment joining (−3, 10) and (6, −8) is divided by (−1, 6). (Ex 7.2, Q4)',
                'description' => $secC,
                'marks' => 3,
                'solution' => '−1 = (6k − 3)/(k + 1) → −k − 1 = 6k − 3 → 7k = 2 → ratio is 2 : 7.',
                'options' => [
                    ['2 : 7', true],
                    ['2 : 5', false],
                    ['7 : 2', false],
                    ['1 : 3', false],
                ],
            ],
            [
                'name' => '[Board S1] If (1, 2), (4, y), (x, 6), and (3, 5) are the vertices of a parallelogram taken in order, find x and y. (Ex 7.2, Q6)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Mid-point of AC = mid-point of BD: (1 + x)/2 = (4 + 3)/2 → x = 6; (2 + 6)/2 = (y + 5)/2 → y = 3.',
                'options' => [
                    ['x = 6, y = 3', true],
                    ['x = 3, y = 6', false],
                    ['x = 6, y = 4', false],
                    ['x = 5, y = 3', false],
                ],
            ],
            [
                'name' => '[Board S1] Find a relation between x and y such that (x, y) is equidistant from (3, 6) and (−3, 4). (Ex 7.1, Q10)',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x − 3)² + (y − 6)² = (x + 3)² + (y − 4)² → −6x − 12y + 45 = 6x − 8y + 25 → 12x + 4y = 20 → 3x + y − 5 = 0.',
                'options' => [
                    ['3x + y − 5 = 0', true],
                    ['3x − y − 5 = 0', false],
                    ['3x + y + 5 = 0', false],
                    ['x + 3y − 5 = 0', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Find the coordinates of the points of trisection of the line segment joining A(2, −2) and B(−7, 4). (Example 8)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'P divides in 1 : 2: ((−7 + 4)/3, (4 − 4)/3) = (−1, 0). Q divides in 2 : 1: ((−14 + 2)/3, (8 − 2)/3) = (−4, 2).',
                'options' => [
                    ['(−1, 0) and (−4, 2)', true],
                    ['(1, 0) and (−4, 2)', false],
                    ['(−1, 0) and (4, −2)', false],
                    ['(−2, 1) and (−5, 3)', false],
                ],
            ],
            [
                'name' => '[Board S1] If Q(0, 1) is equidistant from P(5, −3) and R(x, 6), find the values of x and the distances QR and PR (for x = 4). (Ex 7.1, Q9)',
                'description' => $secD,
                'marks' => 5,
                'solution' => '25 + 16 = x² + 25 → x² = 16 → x = ±4. QR = √(16 + 25) = √41. For x = 4, PR = √[(4 − 5)² + (6 + 3)²] = √82.',
                'options' => [
                    ['x = ±4; QR = √41, PR = √82 (for x = 4)', true],
                    ['x = ±4; QR = √41, PR = √41', false],
                    ['x = 4 only; QR = √41, PR = 9', false],
                    ['x = ±3; QR = √34, PR = √82', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the area of a rhombus whose vertices are (3, 0), (4, 5), (−1, 4), and (−2, −1) taken in order. (Ex 7.2, Q10)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'd₁ = AC = √[(−4)² + 4²] = 4√2; d₂ = BD = √[(−6)² + (−6)²] = 6√2. Area = (1/2) d₁ d₂ = (1/2)(4√2)(6√2) = 24 sq. units.',
                'options' => [
                    ['24 sq. units', true],
                    ['48 sq. units', false],
                    ['12 sq. units', false],
                    ['36 sq. units', false],
                ],
            ],
            [
                'name' => '[Board S1] Show what type of quadrilateral is formed by (1, 7), (4, 2), (−1, −1), and (−4, 4) (Example 2), and state the side and diagonal lengths.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'All four sides AB = BC = CD = DA = √34; both diagonals AC = BD = √68. Therefore it is a square.',
                'options' => [
                    ['Square; side = √34, diagonal = √68', true],
                    ['Rhombus (not square); side = √34, diagonal = √68', false],
                    ['Rectangle; side = √34, diagonal = √52', false],
                    ['Square; side = √34, diagonal = √50', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Sports Day Flags, Ex 7.2, Q3): Lines are drawn 1 m apart with 100 flower pots 1 m apart along AD. Niharika runs 1/4 of AD on the 2nd line (green flag) and Preet runs 1/5 of AD on the 8th line (red flag). Find: (i) coordinates of both flags, (ii) distance between them, and (iii) position of Rashmi\'s blue flag halfway between them.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) G(2, 25) and R(8, 20). (ii) GR = √[(8 − 2)² + (20 − 25)²] = √(36 + 25) = √61 m. (iii) Mid-point = (5, 22.5), i.e. 5th line at 22.5 m.',
                'options' => [
                    ['(i) (2, 25) & (8, 20), (ii) √61 m, (iii) (5, 22.5)', true],
                    ['(i) (2, 25) & (8, 20), (ii) √61 m, (iii) (5, 22)', false],
                    ['(i) (2, 20) & (8, 25), (ii) 6 m, (iii) (5, 22.5)', false],
                    ['(i) (2, 25) & (8, 20), (ii) √41 m, (iii) (5, 22.5)', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Classroom Seating, Example 3 — Fig. 7.6): Ashima, Bharti, and Camella sit at A(3, 1), B(6, 4), and C(8, 6). Find: (i) AB, (ii) BC, (iii) AC, and (iv) whether they are seated in a line.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) AB = √18 = 3√2. (ii) BC = √8 = 2√2. (iii) AC = √50 = 5√2. (iv) AB + BC = 5√2 = AC → Yes, collinear.',
                'options' => [
                    ['(i) 3√2, (ii) 2√2, (iii) 5√2, (iv) Yes, collinear', true],
                    ['(i) 3√2, (ii) 2√2, (iii) 6√2, (iv) No', false],
                    ['(i) 2√2, (ii) 3√2, (iii) 5√2, (iv) Yes, collinear', false],
                    ['(i) 3, (ii) 2, (iii) 5, (iv) Yes, collinear', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Relay Tower Placement, Section 7.3 — Fig. 7.9): Town A is at origin O(0, 0) and Town B is at (36, 15). A relay tower P lies on AB such that PB = 2·PA (ratio 1 : 2). Find: (i) distance AB, (ii) coordinates of P.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) AB = √(36² + 15²) = 39 km. (ii) P divides OB in 1 : 2 → x = 36/3 = 12, y = 15/3 = 5 → P(12, 5).',
                'options' => [
                    ['(i) 39 km, (ii) (12, 5)', true],
                    ['(i) 39 km, (ii) (24, 10)', false],
                    ['(i) 41 km, (ii) (12, 5)', false],
                    ['(i) 39 km, (ii) (18, 7.5)', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Coordinate Geometry, Board Set-1', $questionsData);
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
