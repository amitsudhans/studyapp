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

class Class9MathsChapter1CoordinatesBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 1: Orienting Yourself: The Use of Coordinates.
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
                'name' => '[Board S5] Another name for the Cartesian plane is the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.3: Coordinate plane or xy-plane.',
                'options' => [
                    ['Coordinate plane (xy-plane)', true],
                    ['Number line', false],
                    ['Histogram plane', false],
                    ['Linear axis', false],
                ],
            ],
            [
                'name' => '[Board S5] Which quadrant has negative x-coordinate and negative y-coordinate?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Quadrant III.',
                'options' => [
                    ['Quadrant III', true],
                    ['Quadrant I', false],
                    ['Quadrant II', false],
                    ['Quadrant IV', false],
                ],
            ],
            [
                'name' => '[Board S5] The distance between (0, 0) and (8, 15) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(64 + 225) = √289 = 17 units.',
                'options' => [
                    ['17 units', true],
                    ['23 units', false],
                    ['15 units', false],
                    ['13 units', false],
                ],
            ],
            [
                'name' => '[Board S5] The point (−8, 0) lies on:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Negative x-axis.',
                'options' => [
                    ['Negative x-axis', true],
                    ['Negative y-axis', false],
                    ['Quadrant II', false],
                    ['Quadrant III', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the perpendicular distance of (−7, 4) from the y-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '|−7| = 7 units.',
                'options' => [
                    ['7 units', true],
                    ['4 units', false],
                    ['−7 units', false],
                    ['11 units', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following points satisfies x = y?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(−5, −5).',
                'options' => [
                    ['(−5, −5)', true],
                    ['(−5, 5)', false],
                    ['(5, −5)', false],
                    ['(0, 5)', false],
                ],
            ],
            [
                'name' => '[Board S5] The reflection of (4, −9) in the y-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(−4, −9).',
                'options' => [
                    ['(−4, −9)', true],
                    ['(4, 9)', false],
                    ['(−4, 9)', false],
                    ['(−9, 4)', false],
                ],
            ],
            [
                'name' => '[Board S5] The midpoint of (−10, 4) and (2, 10) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '((−10+2)/2, (4+10)/2) = (−4, 7).',
                'options' => [
                    ['(−4, 7)', true],
                    ['(−6, 7)', false],
                    ['(−4, 3)', false],
                    ['(4, 7)', false],
                ],
            ],
            [
                'name' => '[Board S5] The distance between (3, 7) and (3, −2) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '|−2 − 7| = 9 units.',
                'options' => [
                    ['9 units', true],
                    ['5 units', false],
                    ['6 units', false],
                    ['3 units', false],
                ],
            ],
            [
                'name' => '[Board S5] Which point lies in Quadrant IV?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(6, −1).',
                'options' => [
                    ['(6, −1)', true],
                    ['(−6, −1)', false],
                    ['(−6, 1)', false],
                    ['(6, 1)', false],
                ],
            ],
            [
                'name' => '[Board S5] The distance of the point (0, −12) from the origin is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '12 units.',
                'options' => [
                    ['12 units', true],
                    ['−12 units', false],
                    ['0 units', false],
                    ['6 units', false],
                ],
            ],
            [
                'name' => '[Board S5] Who formalised the related work in Europe just before Descartes (1636 CE)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.1: Fermat (1636 CE).',
                'options' => [
                    ['Fermat', true],
                    ['Newton', false],
                    ['Gauss', false],
                    ['Euler', false],
                ],
            ],
            [
                'name' => '[Board S5] In a coordinate plane, the plural of "axis" is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Axes.',
                'options' => [
                    ['Axes', true],
                    ['Axises', false],
                    ['Axons', false],
                    ['Axles', false],
                ],
            ],
            [
                'name' => '[Board S5] The distance between (−2, 3) and (1, 7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(9 + 16) = 5 units.',
                'options' => [
                    ['5 units', true],
                    ['7 units', false],
                    ['4 units', false],
                    ['√13 units', false],
                ],
            ],
            [
                'name' => '[Board S5] If A = (1, 0) and B = (9, 0), the midpoint of AB is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(5, 0).',
                'options' => [
                    ['(5, 0)', true],
                    ['(4, 0)', false],
                    ['(0, 5)', false],
                    ['(10, 0)', false],
                ],
            ],
            [
                'name' => '[Board S5] A point moves 5 units right and 0 units vertically from the origin. Its coordinates are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(5, 0).',
                'options' => [
                    ['(5, 0)', true],
                    ['(0, 5)', false],
                    ['(−5, 0)', false],
                    ['(5, 5)', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the angle between the x-axis and the y-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '90° (right angle).',
                'options' => [
                    ['90°', true],
                    ['180°', false],
                    ['60°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S5] If the x-coordinate of a point is negative and y-coordinate is positive, the point lies in:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Quadrant II.',
                'options' => [
                    ['Quadrant II', true],
                    ['Quadrant I', false],
                    ['Quadrant III', false],
                    ['Quadrant IV', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The midpoint of (−3, 0) and (3, 0) is the origin (0, 0). Reason (R): Both points lie symmetrically on opposite sides of the y-axis at equal distance 3 units.',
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
                'name' => '[Board S5] Assertion (A): Reflection in the x-axis changes the sign of the x-coordinate. Reason (R): A point (x, y) reflected across the x-axis maps to (x, −y).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (reflection in x-axis changes the sign of y, not x). R is true.',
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
                'name' => '[Board S5] Find the distance between P(−5, 2) and Q(7, −3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '√(12² + (−5)²) = √169 = 13 units.',
                'options' => [
                    ['13 units', true],
                    ['17 units', false],
                    ['7 units', false],
                    ['12 units', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the midpoint of (8, −6) and (−2, 4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '((8−2)/2, (−6+4)/2) = (3, −1).',
                'options' => [
                    ['(3, −1)', true],
                    ['(5, −1)', false],
                    ['(3, 1)', false],
                    ['(−3, 1)', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the distance of (−9, 12) from the origin.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '√(81 + 144) = √225 = 15 units.',
                'options' => [
                    ['15 units', true],
                    ['21 units', false],
                    ['12 units', false],
                    ['√205 units', false],
                ],
            ],
            [
                'name' => '[Board S5] If A(2, 4) is reflected in the y-axis to A′, find the distance AA′.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'A′ = (−2, 4). AA′ = |2 − (−2)| = 4 units.',
                'options' => [
                    ['4 units', true],
                    ['8 units', false],
                    ['2 units', false],
                    ['6 units', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the area of the rectangle with vertices (0, 0), (8, 0), (8, 5), and (0, 5).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '8 × 5 = 40 sq units.',
                'options' => [
                    ['40 sq units', true],
                    ['26 sq units', false],
                    ['35 sq units', false],
                    ['20 sq units', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Find k if the distance between (k, −1) and (2, 3) is 5 units.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(k − 2)² + 16 = 25 → (k − 2)² = 9 → k − 2 = ±3 → k = 5 or −1.',
                'options' => [
                    ['5 or −1', true],
                    ['5 or 1', false],
                    ['−5 or 1', false],
                    ['3 or −3', false],
                ],
            ],
            [
                'name' => '[Board S5] Check whether A(−1, −1), B(2, 3), and C(5, 7) are collinear.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB = 5, BC = 5, AC = 10 → 5 + 5 = 10 → Yes, collinear.',
                'options' => [
                    ['Yes, collinear (AB = BC = 5, AC = 10)', true],
                    ['No, not collinear', false],
                    ['They form a right triangle', false],
                    ['They form an equilateral triangle', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the point on the x-axis equidistant from (4, −2) and (−2, 4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x−4)² + 4 = (x+2)² + 16 → −8x + 20 = 4x + 20 → 12x = 0 → x = 0. Point is (0, 0).',
                'options' => [
                    ['(0, 0)', true],
                    ['(1, 0)', false],
                    ['(2, 0)', false],
                    ['(−1, 0)', false],
                ],
            ],
            [
                'name' => '[Board S5] If M(−1, 3) is the midpoint of AB and A = (−5, 7), find B.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '−5 + x = −2 → x = 3; 7 + y = 6 → y = −1. So B = (3, −1).',
                'options' => [
                    ['(3, −1)', true],
                    ['(−3, 5)', false],
                    ['(3, 1)', false],
                    ['(1, −3)', false],
                ],
            ],
            [
                'name' => '[Board S5] Prove that the triangle with vertices (0, 0), (5, 0), and (5, 12) is right-angled and find its perimeter.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sides: 5, 12, 13. 5² + 12² = 13² → right-angled. Perimeter = 30 units.',
                'options' => [
                    ['Right-angled; perimeter = 30 units', true],
                    ['Isosceles; perimeter = 30 units', false],
                    ['Right-angled; perimeter = 25 units', false],
                    ['Equilateral; perimeter = 36 units', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the coordinates of the centre of a circle with diameter AB where A = (−4, 2) and B = (6, 8), and find its radius.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Centre = ((−4+6)/2, (2+8)/2) = (1, 5). Radius = √(25+9) = √34.',
                'options' => [
                    ['Centre (1, 5), radius = √34', true],
                    ['Centre (1, 5), radius = 2√34', false],
                    ['Centre (2, 5), radius = √34', false],
                    ['Centre (1, 6), radius = √34', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] Show that A(3, 0), B(6, 4), C(2, 7), and D(−1, 3) form a square, and find its side length and area.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'All sides = √(9+16) = 5. Diagonals AC = BD = √(1+49) = √50. Square of side 5, area = 25 sq units.',
                'options' => [
                    ['Square; side = 5, area = 25 sq units', true],
                    ['Rhombus; area = 20 sq units', false],
                    ['Rectangle; area = 24 sq units', false],
                    ['Square; side = 6, area = 36 sq units', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the points of trisection P and Q of segment AB joining A(−6, 10) and B(3, −8).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'P = ((−12+3)/3, (20−8)/3) = (−3, 4). Q = ((−3+3)/2, (4−8)/2) = (0, −2).',
                'options' => [
                    ['P(−3, 4) and Q(0, −2)', true],
                    ['P(−2, 3) and Q(1, −3)', false],
                    ['P(0, −2) and Q(−3, 4)', false],
                    ['P(−3, 2) and Q(0, −4)', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the coordinates of the vertices of ΔABC if the midpoints of its sides are D(2, 1), E(5, 3), and F(3, 5).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'D+E+F = (10, 9). A = (10−10, 9−6) = (0, 3), B = (10−6, 9−10) = (4, −1), C = (10−4, 9−2) = (6, 7).',
                'options' => [
                    ['(0, 3), (4, −1), (6, 7)', true],
                    ['(1, 3), (4, 0), (6, 7)', false],
                    ['(0, 1), (4, 3), (6, 5)', false],
                    ['(2, 3), (4, −1), (6, 5)', false],
                ],
            ],
            [
                'name' => '[Board S5] A circle is centred at O(0, 0) with radius 10. Check whether A(6, 8), B(−8, 5), and C(7, 8) lie inside, on, or outside the circle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'OA = √100 = 10 (on); OB = √89 < 10 (inside); OC = √113 > 10 (outside).',
                'options' => [
                    ['A on, B inside, C outside', true],
                    ['A inside, B on, C outside', false],
                    ['A on, B outside, C inside', false],
                    ['All lie on the circle', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Park Pathways): A rectangular park has corners O(0, 0), P(16, 0), Q(16, 12), and R(0, 12) (in metres). Find: (i) area of the park, (ii) length of diagonal path OQ.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 16 × 12 = 192 m². (ii) OQ = √(256 + 144) = √400 = 20 m.',
                'options' => [
                    ['192 m² and 20 m', true],
                    ['192 m² and 28 m', false],
                    ['56 m² and 20 m', false],
                    ['180 m² and 20 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Treasure Map): Using a coordinate grid, the clue tree is at T(−3, 4) and the well is at W(5, 4). The treasure is buried at the exact midpoint M. Find: (i) coordinates of M, (ii) distance TW.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) M = ((−3+5)/2, 4) = (1, 4). (ii) TW = 5 − (−3) = 8 units.',
                'options' => [
                    ['(1, 4) and 8 units', true],
                    ['(2, 4) and 8 units', false],
                    ['(1, 4) and 2 units', false],
                    ['(−1, 4) and 8 units', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Mobile Tower Coverage): A tower at T(0, 0) covers a circle of radius 13 km. Town A is at (5, 12) and Town B is at (10, 10). Find: (i) distance TA, (ii) distance TB and whether B is covered.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) TA = √(25+144) = 13 km (on boundary). (ii) TB = √200 ≈ 14.14 km > 13 km (outside coverage).',
                'options' => [
                    ['TA = 13 km, TB = √200 km; B is outside', true],
                    ['TA = 13 km, TB = √200 km; B is covered', false],
                    ['TA = 17 km, TB = 20 km; both outside', false],
                    ['TA = 13 km, TB = 12 km; B is covered', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Orienting Yourself: The Use of Coordinates, Board Set-5', $questionsData);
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
