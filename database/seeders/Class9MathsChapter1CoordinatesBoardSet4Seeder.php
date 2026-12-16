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

class Class9MathsChapter1CoordinatesBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 1: Orienting Yourself: The Use of Coordinates.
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
                'name' => '[Board S4] Which point lies on both the x-axis and the y-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The origin (0, 0).',
                'options' => [
                    ['(0, 0)', true],
                    ['(1, 1)', false],
                    ['(1, 0)', false],
                    ['(0, 1)', false],
                ],
            ],
            [
                'name' => '[Board S4] The distance of the point (7, −24) from the origin is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(49 + 576) = √625 = 25 units.',
                'options' => [
                    ['25 units', true],
                    ['31 units', false],
                    ['17 units', false],
                    ['24 units', false],
                ],
            ],
            [
                'name' => '[Board S4] The point (−3, 5) lies in:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x < 0, y > 0 → Quadrant II.',
                'options' => [
                    ['Quadrant II', true],
                    ['Quadrant I', false],
                    ['Quadrant III', false],
                    ['Quadrant IV', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the perpendicular distance of (9, −5) from the x-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '|−5| = 5 units.',
                'options' => [
                    ['5 units', true],
                    ['9 units', false],
                    ['−5 units', false],
                    ['14 units', false],
                ],
            ],
            [
                'name' => '[Board S4] The distance between (x, y₁) and (x, y₂) on a line parallel to the y-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '|y₂ − y₁|.',
                'options' => [
                    ['|y₂ − y₁|', true],
                    ['|x₂ − x₁|', false],
                    ['y₁ + y₂', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S4] The signs of coordinates in Quadrant IV are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(+, −).',
                'options' => [
                    ['(+, −)', true],
                    ['(−, +)', false],
                    ['(+, +)', false],
                    ['(−, −)', false],
                ],
            ],
            [
                'name' => '[Board S4] Which point is the mirror image of (−5, 2) in the x-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Negate y → (−5, −2).',
                'options' => [
                    ['(−5, −2)', true],
                    ['(5, 2)', false],
                    ['(5, −2)', false],
                    ['(2, −5)', false],
                ],
            ],
            [
                'name' => '[Board S4] The midpoint of (0, 6) and (8, 0) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(4, 3).',
                'options' => [
                    ['(4, 3)', true],
                    ['(3, 4)', false],
                    ['(8, 6)', false],
                    ['(4, 0)', false],
                ],
            ],
            [
                'name' => '[Board S4] Baudhāyana (c. 800 BCE) used East–West and North–South lines primarily for:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.1: Deep geometric constructions (leading to the Baudhāyana–Pythagoras Theorem).',
                'options' => [
                    ['Geometric constructions', true],
                    ['Building steel bridges', false],
                    ['Designing computer graphics', false],
                    ['Printing currency', false],
                ],
            ],
            [
                'name' => '[Board S4] If A(2, 3) and B(2, 9), then the length of segment AB is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '|9 − 3| = 6 units.',
                'options' => [
                    ['6 units', true],
                    ['12 units', false],
                    ['4 units', false],
                    ['0 units', false],
                ],
            ],
            [
                'name' => '[Board S4] A point with x = 4 and y = 0 lies on the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Positive x-axis.',
                'options' => [
                    ['Positive x-axis', true],
                    ['Positive y-axis', false],
                    ['Quadrant I', false],
                    ['Quadrant IV', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following pairs represents two DIFFERENT points on the xy-plane?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since 3 ≠ 7, (3, 7) ≠ (7, 3).',
                'options' => [
                    ['(3, 7) and (7, 3)', true],
                    ['(4, 4) and (4, 4)', false],
                    ['(0, 0) and (0, 0)', false],
                    ['(−2, −2) and (−2, −2)', false],
                ],
            ],
            [
                'name' => '[Board S4] The distance between (1, −2) and (4, 2) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(9 + 16) = 5 units.',
                'options' => [
                    ['5 units', true],
                    ['7 units', false],
                    ['3 units', false],
                    ['4 units', false],
                ],
            ],
            [
                'name' => '[Board S4] If the midpoint of (a, 4) and (6, b) is (4, 5), then (a, b) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a + 6 = 8 → a = 2; 4 + b = 10 → b = 6.',
                'options' => [
                    ['(2, 6)', true],
                    ['(6, 2)', false],
                    ['(2, 4)', false],
                    ['(4, 6)', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the shape of a plot whose opposite sides are parallel to the x-axis and y-axis with unequal adjacent sides?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A rectangle.',
                'options' => [
                    ['Rectangle', true],
                    ['Square', false],
                    ['Circle', false],
                    ['Equilateral triangle', false],
                ],
            ],
            [
                'name' => '[Board S4] The distance between (−3, −4) and (0, 0) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(9 + 16) = 5 units.',
                'options' => [
                    ['5 units', true],
                    ['−5 units', false],
                    ['7 units', false],
                    ['1 unit', false],
                ],
            ],
            [
                'name' => '[Board S4] Which point is the reflection of (0, 6) in the x-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(0, −6).',
                'options' => [
                    ['(0, −6)', true],
                    ['(6, 0)', false],
                    ['(−6, 0)', false],
                    ['(0, 6)', false],
                ],
            ],
            [
                'name' => '[Board S4] If a point lies in Quadrant I and its perpendicular distance from the y-axis is 7 and from the x-axis is 2, its coordinates are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = distance from y-axis = 7; y = distance from x-axis = 2 → (7, 2).',
                'options' => [
                    ['(7, 2)', true],
                    ['(2, 7)', false],
                    ['(−7, 2)', false],
                    ['(7, −2)', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): The distance between any two distinct points in the Cartesian plane is always positive. Reason (R): The distance formula takes the non-negative square root of a sum of squares, which is positive for distinct points.',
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
                'name' => '[Board S4] Assertion (A): The point (5, 0) lies on the y-axis. Reason (R): Any point with x-coordinate 0 lies on the y-axis.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false ((5, 0) has y = 0, so it lies on the x-axis). R is true.',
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
                'name' => '[Board S4] Find the distance between (3, −5) and (−1, −2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '√[(−4)² + 3²] = √25 = 5 units.',
                'options' => [
                    ['5 units', true],
                    ['7 units', false],
                    ['√17 units', false],
                    ['4 units', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the midpoint of the segment joining (−4, 9) and (10, −3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '((−4+10)/2, (9−3)/2) = (3, 3).',
                'options' => [
                    ['(3, 3)', true],
                    ['(7, 6)', false],
                    ['(3, 6)', false],
                    ['(−3, 3)', false],
                ],
            ],
            [
                'name' => '[Board S4] A square has three vertices at (0, 0), (5, 0), and (5, 5). Find the fourth vertex and its area.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Fourth vertex (0, 5); area = 5² = 25 sq units.',
                'options' => [
                    ['(0, 5); 25 sq units', true],
                    ['(5, 0); 25 sq units', false],
                    ['(0, 5); 20 sq units', false],
                    ['(−5, 5); 25 sq units', false],
                ],
            ],
            [
                'name' => '[Board S4] Write the coordinates of a point on the x-axis at distance 6 units to the left of the origin, and find its distance from (0, 8).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Point (−6, 0). Distance from (0, 8) = √(36 + 64) = 10 units.',
                'options' => [
                    ['(−6, 0); 10 units', true],
                    ['(6, 0); 10 units', false],
                    ['(0, −6); 14 units', false],
                    ['(−6, 0); 14 units', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the reflection of triangle with vertices (1, 2), (4, 1), (3, 5) in the x-axis.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Negate y-coordinates: (1, −2), (4, −1), (3, −5).',
                'options' => [
                    ['(1, −2), (4, −1), (3, −5)', true],
                    ['(−1, 2), (−4, 1), (−3, 5)', false],
                    ['(−1, −2), (−4, −1), (−3, −5)', false],
                    ['(2, 1), (1, 4), (5, 3)', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Find the value of y if the distance between (4, y) and (1, 2) is 5 units.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '9 + (y − 2)² = 25 → (y − 2)² = 16 → y − 2 = ±4 → y = 6 or −2.',
                'options' => [
                    ['6 or −2', true],
                    ['6 or 2', false],
                    ['4 or −4', false],
                    ['5 or −3', false],
                ],
            ],
            [
                'name' => '[Board S4] Prove whether the points (1, 1), (4, 5), and (7, 9) are collinear.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'd(1,1 to 4,5) = 5; d(4,5 to 7,9) = 5; d(1,1 to 7,9) = 10. 5 + 5 = 10 → Yes, collinear.',
                'options' => [
                    ['Yes, collinear (5 + 5 = 10)', true],
                    ['No, not collinear', false],
                    ['They form a right triangle', false],
                    ['They lie on a circle of radius 5', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the point on the y-axis that is equidistant from (−4, 1) and (4, 7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '16 + (y−1)² = 16 + (y−7)² → y = (1+7)/2 = 4. Point is (0, 4).',
                'options' => [
                    ['(0, 4)', true],
                    ['(4, 0)', false],
                    ['(0, 3)', false],
                    ['(0, 5)', false],
                ],
            ],
            [
                'name' => '[Board S4] If the midpoint of A(−3, 5) and B(x, y) is M(2, −1), find B.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '−3 + x = 4 → x = 7; 5 + y = −2 → y = −7. So B = (7, −7).',
                'options' => [
                    ['(7, −7)', true],
                    ['(−7, 7)', false],
                    ['(5, −6)', false],
                    ['(7, 3)', false],
                ],
            ],
            [
                'name' => '[Board S4] Verify whether the triangle with vertices A(0, 0), B(6, 0), and C(3, 4) is isosceles and find its perimeter.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB = 6, AC = √(9+16) = 5, BC = √(9+16) = 5 → isosceles. Perimeter = 6 + 5 + 5 = 16 units.',
                'options' => [
                    ['Isosceles; perimeter = 16 units', true],
                    ['Equilateral; perimeter = 15 units', false],
                    ['Isosceles; perimeter = 14 units', false],
                    ['Scalene; perimeter = 16 units', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the distance between the point P(−6, 8) and its reflection in the x-axis.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Reflection is (−6, −8). Distance = |8 − (−8)| = 16 units.',
                'options' => [
                    ['16 units', true],
                    ['12 units', false],
                    ['8 units', false],
                    ['20 units', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Show that A(−2, 3), B(2, 3), C(2, −1), and D(−2, −1) form a square, and find its diagonal length and area.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Side = 4 units. Diagonal = √(16 + 16) = 4√2 units. Area = 16 sq units.',
                'options' => [
                    ['Square; diagonal = 4√2, area = 16 sq units', true],
                    ['Square; diagonal = 8, area = 16 sq units', false],
                    ['Rectangle; area = 12 sq units', false],
                    ['Rhombus; area = 20 sq units', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the points of trisection P and Q of segment AB joining A(−3, 6) and B(6, −3).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'P = ((−6 + 6)/3, (12 − 3)/3) = (0, 3). Q = ((0 + 6)/2, (3 − 3)/2) = (3, 0).',
                'options' => [
                    ['P(0, 3) and Q(3, 0)', true],
                    ['P(1, 2) and Q(4, −1)', false],
                    ['P(3, 0) and Q(0, 3)', false],
                    ['P(0, 2) and Q(2, 0)', false],
                ],
            ],
            [
                'name' => '[Board S4] Given circle K centred at O(0, 0) passing through (3, 4), determine its radius and classify A(0, 5), B(−2, 4), and C(4, 4) as inside, on, or outside K.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'r = 5. OA = 5 (on), OB = √20 < 5 (inside), OC = √32 > 5 (outside).',
                'options' => [
                    ['r = 5; A on, B inside, C outside', true],
                    ['r = 5; A inside, B on, C outside', false],
                    ['r = 5; all lie on the circle', false],
                    ['r = 7; A inside, B inside, C on', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the relation between x and y such that (x, y) is equidistant from (7, 1) and (3, 5).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(x−7)² + (y−1)² = (x−3)² + (y−5)² → −14x − 2y + 50 = −6x − 10y + 34 → 8x − 8y = 16 → x − y = 2.',
                'options' => [
                    ['x − y = 2', true],
                    ['x + y = 2', false],
                    ['x − y = 4', false],
                    ['y − x = 2', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (City Streets Grid): A city has N–S and E–W streets 200 m apart. Fire station is at (2, 3) and hospital is at (5, 7). Find: (i) grid distance in units, (ii) actual straight-line distance in metres.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) √(3² + 4²) = 5 units. (ii) 5 × 200 = 1000 m (1 km).',
                'options' => [
                    ['5 units and 1000 m', true],
                    ['7 units and 1400 m', false],
                    ['5 units and 500 m', false],
                    ['6 units and 1200 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Classroom Seating Plan): Origin at front-left corner. Aarav sits at (3, 2) and Meera sits at (9, 2). If Kabir sits at the exact midpoint, find: (i) Kabir\'s seat coordinates, (ii) distance between Aarav and Meera.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) ((3+9)/2, 2) = (6, 2). (ii) 9 − 3 = 6 units.',
                'options' => [
                    ['(6, 2) and 6 units', true],
                    ['(5, 2) and 6 units', false],
                    ['(6, 2) and 12 units', false],
                    ['(6, 4) and 6 units', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Circular Radar Screen): Radar origin is O(0, 0) with detection range 10 units. Planes are at P(6, 8) and Q(8, 7). Find: (i) distance OP, (ii) distance OQ and whether Q is inside range.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) OP = √(36+64) = 10 (on boundary). (ii) OQ = √(64+49) = √113 > 10 (outside range).',
                'options' => [
                    ['OP = 10, OQ = √113; Q is outside range', true],
                    ['OP = 10, OQ = √113; Q is inside range', false],
                    ['OP = 14, OQ = 15; both outside', false],
                    ['OP = 10, OQ = 9; Q is inside range', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Orienting Yourself: The Use of Coordinates, Board Set-4', $questionsData);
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
