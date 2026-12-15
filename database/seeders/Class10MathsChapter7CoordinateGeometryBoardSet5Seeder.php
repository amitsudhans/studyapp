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

class Class10MathsChapter7CoordinateGeometryBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 7: Coordinate Geometry.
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
                'name' => '[Board S5] The distance of the point (−8, −6) from the origin is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(64 + 36) = √100 = 10.',
                'options' => [
                    ['10', true],
                    ['14', false],
                    ['8', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S5] The distance between (2, 7) and (2, −3) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '|−3 − 7| = 10 units.',
                'options' => [
                    ['10', true],
                    ['4', false],
                    ['7', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S5] The distance between (−4, 9) and (5, 9) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '|5 − (−4)| = 9 units.',
                'options' => [
                    ['9', true],
                    ['1', false],
                    ['5', false],
                    ['13', false],
                ],
            ],
            [
                'name' => '[Board S5] The mid-point of A(2, −8) and B(−6, 4) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '((2 − 6)/2, (−8 + 4)/2) = (−2, −2).',
                'options' => [
                    ['(−2, −2)', true],
                    ['(2, 2)', false],
                    ['(−4, −2)', false],
                    ['(−2, 2)', false],
                ],
            ],
            [
                'name' => '[Board S5] In which quadrant does the point (5, −2) lie?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Positive x, negative y → Quadrant IV.',
                'options' => [
                    ['Quadrant IV', true],
                    ['Quadrant I', false],
                    ['Quadrant II', false],
                    ['Quadrant III', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the distance between (3, 0) and (0, −4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(9 + 16) = √25 = 5.',
                'options' => [
                    ['5', true],
                    ['7', false],
                    ['1', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S5] If A(0, 0), B(6, 0), and C(0, 8) are the vertices of a triangle, its hypotenuse length is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'BC = √(6² + 8²) = 10.',
                'options' => [
                    ['10', true],
                    ['14', false],
                    ['8', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S5] The point which divides the join of (1, 1) and (5, 5) in the ratio 1 : 3 internally is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = (5 + 3)/4 = 2; y = (5 + 3)/4 = 2 → (2, 2).',
                'options' => [
                    ['(2, 2)', true],
                    ['(3, 3)', false],
                    ['(4, 4)', false],
                    ['(2.5, 2.5)', false],
                ],
            ],
            [
                'name' => '[Board S5] The distance between (cos θ, sin θ) and (sin θ, cos θ) when θ = 0° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Points are (1, 0) and (0, 1). Distance = √(1 + 1) = √2.',
                'options' => [
                    ['√2', true],
                    ['1', false],
                    ['2', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S5] The centroid of △ABC with A(−3, 0), B(3, 0), and C(0, 6) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '((−3 + 3 + 0)/3, (0 + 0 + 6)/3) = (0, 2).',
                'options' => [
                    ['(0, 2)', true],
                    ['(0, 3)', false],
                    ['(2, 0)', false],
                    ['(1, 2)', false],
                ],
            ],
            [
                'name' => '[Board S5] If (2, 4) is the mid-point of A(−2, 6) and B(x, 2), then x equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(−2 + x)/2 = 2 → −2 + x = 4 → x = 6.',
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['2', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S5] The foot of the perpendicular from (−5, 7) to the y-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'On the y-axis, x = 0, so (0, 7).',
                'options' => [
                    ['(0, 7)', true],
                    ['(−5, 0)', false],
                    ['(0, −5)', false],
                    ['(7, 0)', false],
                ],
            ],
            [
                'name' => '[Board S5] If the distance between (k, 1) and (2, 5) is 5, the positive value of k is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(k − 2)² + 16 = 25 → (k − 2)² = 9 → k − 2 = ±3 → k = 5 or −1.',
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S5] The ratio in which the x-axis divides the segment joining (1, −3) and (4, 6) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = (6k − 3)/(k + 1) = 0 → k = 1/2 → ratio 1 : 2.',
                'options' => [
                    ['1 : 2', true],
                    ['2 : 1', false],
                    ['1 : 3', false],
                    ['3 : 1', false],
                ],
            ],
            [
                'name' => '[Board S5] A point equidistant from A(−4, 0) and B(4, 0) always lies on the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Perpendicular bisector of (−4, 0) and (4, 0) is the y-axis (x = 0).',
                'options' => [
                    ['y-axis', true],
                    ['x-axis', false],
                    ['line y = x', false],
                    ['line x = 4', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the area of a triangle with vertices (0, 0), (8, 0), and (0, 6)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area = (1/2)(8)(6) = 24 sq. units.',
                'options' => [
                    ['24 sq. units', true],
                    ['48 sq. units', false],
                    ['14 sq. units', false],
                    ['20 sq. units', false],
                ],
            ],
            [
                'name' => '[Board S5] The distance between (1, 2) and (4, 6) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(3² + 4²) = 5.',
                'options' => [
                    ['5', true],
                    ['7', false],
                    ['6', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S5] The section formula gives the coordinates of a point P dividing A(x₁, y₁) and B(x₂, y₂) internally in ratio m₁ : m₂ as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.3: ((m₁x₂ + m₂x₁)/(m₁ + m₂), (m₁y₂ + m₂y₁)/(m₁ + m₂)).',
                'options' => [
                    ['((m₁x₂ + m₂x₁)/(m₁ + m₂), (m₁y₂ + m₂y₁)/(m₁ + m₂))', true],
                    ['((m₁x₁ + m₂x₂)/(m₁ + m₂), (m₁y₁ + m₂y₂)/(m₁ + m₂))', false],
                    ['((m₁x₂ − m₂x₁)/(m₁ − m₂), (m₁y₂ − m₂y₁)/(m₁ − m₂))', false],
                    ['((x₁ + x₂)/2, (y₁ + y₂)/2)', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The point (3, 0) lies on the x-axis. Reason (R): The y-coordinate of any point on the x-axis is 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): Distance between any two distinct points in a plane can be negative. Reason (R): The distance formula uses the positive square root of a sum of squares.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (distance is always non-negative, Section 7.2). R is true.',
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
                'name' => '[Board S5] Find the coordinates of the point which divides the line segment joining (3, −5) and (−4, 9) in the ratio 3 : 4 internally.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x = (−12 + 12)/7 = 0; y = (27 − 20)/7 = 1 → (0, 1).',
                'options' => [
                    ['(0, 1)', true],
                    ['(1, 0)', false],
                    ['(0, −1)', false],
                    ['(−1, 1)', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the distance between (2a, b) and (−a, 5b).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '√[(−3a)² + (4b)²] = √(9a² + 16b²).',
                'options' => [
                    ['√(9a² + 16b²)', true],
                    ['3a + 4b', false],
                    ['√(a² + b²)', false],
                    ['√(9a² − 16b²)', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the point on the x-axis equidistant from (1, 4) and (7, −2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x − 1)² + 16 = (x − 7)² + 4 → −2x + 17 = −14x + 53 → 12x = 36 → x = 3 → (3, 0).',
                'options' => [
                    ['(3, 0)', true],
                    ['(4, 0)', false],
                    ['(2, 0)', false],
                    ['(0, 3)', false],
                ],
            ],
            [
                'name' => '[Board S5] If A(1, 3) and B(5, 7) are endpoints of a diameter of a circle, find its centre and radius.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Centre = (3, 5). Radius = √[(3 − 1)² + (5 − 3)²] = √8 = 2√2.',
                'options' => [
                    ['Centre (3, 5), radius 2√2', true],
                    ['Centre (3, 5), radius 4√2', false],
                    ['Centre (2, 4), radius 2√2', false],
                    ['Centre (3, 5), radius 2', false],
                ],
            ],
            [
                'name' => '[Board S5] Check whether the points (2, 4), (4, 8), and (6, 12) are collinear.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AB = 2√5, BC = 2√5, AC = 4√5 = AB + BC → Yes, collinear.',
                'options' => [
                    ['Yes, collinear (AB + BC = AC)', true],
                    ['No, they form a triangle', false],
                    ['Yes, they form a right triangle', false],
                    ['Cannot be determined', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Find the ratio in which the y-axis divides the segment joining A(−3, 5) and B(9, −1), and find the point of intersection.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'x = (9k − 3)/(k + 1) = 0 → k = 1/3 (ratio 1 : 3). y = (−1 + 15)/4 = 14/4 = 7/2 → (0, 7/2).',
                'options' => [
                    ['1 : 3 and (0, 7/2)', true],
                    ['3 : 1 and (0, 7/2)', false],
                    ['1 : 3 and (0, 3)', false],
                    ['1 : 2 and (0, 7/2)', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the coordinates of the points of trisection of the segment joining A(0, 0) and B(6, 9).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1 : 2 point = (2, 3). 2 : 1 point = (4, 6).',
                'options' => [
                    ['(2, 3) and (4, 6)', true],
                    ['(3, 4.5) and (4, 6)', false],
                    ['(2, 3) and (3, 4.5)', false],
                    ['(1, 2) and (4, 6)', false],
                ],
            ],
            [
                'name' => '[Board S5] Find a relation between x and y if (x, y) is equidistant from (4, 2) and (2, 6).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '−8x − 4y + 20 = −4x − 12y + 40 → 4x − 8y = −20 → x − 2y + 5 = 0.',
                'options' => [
                    ['x − 2y + 5 = 0', true],
                    ['x + 2y − 5 = 0', false],
                    ['2x − y + 5 = 0', false],
                    ['x − 2y − 5 = 0', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the values of y for which the distance between (1, 2) and (4, y) is 5 units.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9 + (y − 2)² = 25 → (y − 2)² = 16 → y − 2 = ±4 → y = 6 or −2.',
                'options' => [
                    ['6 or −2', true],
                    ['−6 or 2', false],
                    ['6 or 2', false],
                    ['4 or −2', false],
                ],
            ],
            [
                'name' => '[Board S5] If A(2, 3), B(6, 3), C(6, 7), and D(x, y) form a square in order, find D and the area of the square.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = (2, 7). Side = 4 → Area = 16 sq. units.',
                'options' => [
                    ['D(2, 7), area 16 sq. units', true],
                    ['D(2, 7), area 8 sq. units', false],
                    ['D(7, 2), area 16 sq. units', false],
                    ['D(2, 6), area 12 sq. units', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the length of the median from B(5, −1) to side AC of △ABC where A(1, 5) and C(−3, 1).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Mid-point of AC is M(−1, 3). BM = √[(−1 − 5)² + (3 + 1)²] = √(36 + 16) = √52 = 2√13.',
                'options' => [
                    ['2√13', true],
                    ['√26', false],
                    ['2√5', false],
                    ['6', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Find the ratio in which the line x − y − 2 = 0 divides the line segment joining A(3, −1) and B(8, 9).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Point is ((8k + 3)/(k + 1), (9k − 1)/(k + 1)). Substitute: (8k + 3) − (9k − 1) − 2(k + 1) = 0 → −3k + 2 = 0 → k = 2/3 → ratio 2 : 3.',
                'options' => [
                    ['2 : 3', true],
                    ['3 : 2', false],
                    ['1 : 2', false],
                    ['2 : 5', false],
                ],
            ],
            [
                'name' => '[Board S5] If P(9a − 2, −b) divides the line segment joining A(3a + 1, −3) and B(8a, 5) in the ratio 3 : 1, find a and b.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'x: 9a − 2 = (24a + 3a + 1)/4 = (27a + 1)/4 → 36a − 8 = 27a + 1 → 9a = 9 → a = 1. y: −b = (15 − 3)/4 = 3 → b = −3.',
                'options' => [
                    ['a = 1, b = −3', true],
                    ['a = 1, b = 3', false],
                    ['a = −1, b = −3', false],
                    ['a = 2, b = −3', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the area of a rhombus whose vertices are (−1, 1), (3, 4), (7, 1), and (3, −2) taken in order.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'd₁ = 8 (horizontal), d₂ = 6 (vertical). Area = (1/2)(8)(6) = 24 sq. units.',
                'options' => [
                    ['24 sq. units', true],
                    ['48 sq. units', false],
                    ['12 sq. units', false],
                    ['30 sq. units', false],
                ],
            ],
            [
                'name' => '[Board S5] Show that the points A(1, 2), B(5, 4), C(3, 8), and D(−1, 6) form a square, and state its side length and diagonal length.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'All sides = √(16 + 4) = √20 = 2√5. Diagonals AC = BD = √(4 + 36) = √40 = 2√10. Therefore it is a square.',
                'options' => [
                    ['Square; side = 2√5, diagonal = 2√10', true],
                    ['Rhombus only; side = 2√5, diagonal = 4√5', false],
                    ['Rectangle; side = 2√5, diagonal = 2√10', false],
                    ['Square; side = √10, diagonal = 2√5', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Bus Route Stops): A bus leaves depot D(0, 0) and travels in a straight line to terminus T(12, 16). Three intermediate stops divide the route into 4 equal parts. Find: (i) total distance DT, (ii) coordinates of the 1st stop.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) DT = √(144 + 256) = √400 = 20 km. (ii) 1st stop divides in 1 : 3 → (3, 4).',
                'options' => [
                    ['(i) 20 km, (ii) (3, 4)', true],
                    ['(i) 20 km, (ii) (6, 8)', false],
                    ['(i) 28 km, (ii) (3, 4)', false],
                    ['(i) 20 km, (ii) (4, 3)', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (School Courtyard): Flagpoles are at A(2, 1) and B(10, 7). A flower pot is placed at the mid-point M of AB. Find: (i) coordinates of M, (ii) distance AB.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) M = (6, 4). (ii) AB = √(64 + 36) = √100 = 10 units.',
                'options' => [
                    ['(i) (6, 4), (ii) 10 units', true],
                    ['(i) (6, 4), (ii) 14 units', false],
                    ['(i) (5, 4), (ii) 10 units', false],
                    ['(i) (6, 3), (ii) 8 units', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Cell Tower Range): A cell tower is located at O(0, 0) with a signal radius of 13 km. Homes are at P(5, 12) and Q(8, 12). Find: (i) distance OP, (ii) distance OQ, and (iii) which home lies on the boundary circle.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) OP = √(25 + 144) = 13 km. (ii) OQ = √(64 + 144) = √208 ≈ 14.42 km. (iii) Home P lies on the boundary circle.',
                'options' => [
                    ['(i) 13 km, (ii) √208 km, (iii) Home P', true],
                    ['(i) 13 km, (ii) √208 km, (iii) Home Q', false],
                    ['(i) 12 km, (ii) √208 km, (iii) Home P', false],
                    ['(i) 13 km, (ii) 14 km, (iii) Both P and Q', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Coordinate Geometry, Board Set-5', $questionsData);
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
