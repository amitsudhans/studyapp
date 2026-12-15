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

class Class10MathsChapter7CoordinateGeometryBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 7: Coordinate Geometry.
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
                'name' => '[Board S4] The distance between (0, 0) and (8, 15) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(64 + 225) = √289 = 17.',
                'options' => [
                    ['17', true],
                    ['15', false],
                    ['19', false],
                    ['23', false],
                ],
            ],
            [
                'name' => '[Board S4] The abscissa of the point (−7, 4) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Abscissa is the x-coordinate: −7.',
                'options' => [
                    ['−7', true],
                    ['4', false],
                    ['7', false],
                    ['−4', false],
                ],
            ],
            [
                'name' => '[Board S4] The ordinate of the point (6, −9) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Ordinate is the y-coordinate: −9.',
                'options' => [
                    ['−9', true],
                    ['6', false],
                    ['9', false],
                    ['−6', false],
                ],
            ],
            [
                'name' => '[Board S4] The distance between (1, −1) and (−2, 3) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√[(−3)² + 4²] = √25 = 5.',
                'options' => [
                    ['5', true],
                    ['7', false],
                    ['√7', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S4] The mid-point of (3, −5) and (−7, 9) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '((3 − 7)/2, (−5 + 9)/2) = (−2, 2).',
                'options' => [
                    ['(−2, 2)', true],
                    ['(2, −2)', false],
                    ['(−2, −2)', false],
                    ['(−4, 4)', false],
                ],
            ],
            [
                'name' => '[Board S4] The point on the x-axis equidistant from (0, 0) and (8, 0) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mid-point of (0, 0) and (8, 0) is (4, 0).',
                'options' => [
                    ['(4, 0)', true],
                    ['(0, 4)', false],
                    ['(2, 0)', false],
                    ['(8, 0)', false],
                ],
            ],
            [
                'name' => '[Board S4] If A(2, 3) and B(6, 7), then the point dividing AB in the ratio 1 : 3 internally is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = (6 + 6)/4 = 3; y = (7 + 9)/4 = 4 → (3, 4).',
                'options' => [
                    ['(3, 4)', true],
                    ['(4, 5)', false],
                    ['(5, 6)', false],
                    ['(3, 5)', false],
                ],
            ],
            [
                'name' => '[Board S4] The distance between (a, 0) and (0, b) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√[(0 − a)² + (b − 0)²] = √(a² + b²).',
                'options' => [
                    ['√(a² + b²)', true],
                    ['a + b', false],
                    ['√(a² − b²)', false],
                    ['a² + b²', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the radius of a circle whose centre is (0, 0) and passes through (7, 24)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(49 + 576) = √625 = 25.',
                'options' => [
                    ['25', true],
                    ['24', false],
                    ['31', false],
                    ['17', false],
                ],
            ],
            [
                'name' => '[Board S4] The points (0, 5), (0, −5), and (12, 0) form a triangle with perimeter:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Sides are 10, 13, and 13. Perimeter = 10 + 13 + 13 = 36.',
                'options' => [
                    ['36', true],
                    ['34', false],
                    ['32', false],
                    ['38', false],
                ],
            ],
            [
                'name' => '[Board S4] In which quadrant does (−4, −6) lie?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both coordinates negative → Quadrant III.',
                'options' => [
                    ['Quadrant III', true],
                    ['Quadrant I', false],
                    ['Quadrant II', false],
                    ['Quadrant IV', false],
                ],
            ],
            [
                'name' => '[Board S4] The distance of the point (p, q) from the y-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Always non-negative: |p|.',
                'options' => [
                    ['|p|', true],
                    ['|q|', false],
                    ['√(p² + q²)', false],
                    ['p + q', false],
                ],
            ],
            [
                'name' => '[Board S4] The coordinates of the centroid of △ABC with A(1, 2), B(4, 5), C(7, 8) are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '((1+4+7)/3, (2+5+8)/3) = (4, 5).',
                'options' => [
                    ['(4, 5)', true],
                    ['(3, 4)', false],
                    ['(5, 6)', false],
                    ['(4, 6)', false],
                ],
            ],
            [
                'name' => '[Board S4] If the mid-point of A(x, 4) and B(2, y) is (3, 5), then x + y equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = 6 − 2 = 4; y = 10 − 4 = 6. Thus x + y = 10.',
                'options' => [
                    ['10', true],
                    ['8', false],
                    ['12', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S4] The ratio in which the y-axis divides the segment joining (−2, 3) and (6, 7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = (6k − 2)/(k + 1) = 0 → k = 1/3 → 1 : 3.',
                'options' => [
                    ['1 : 3', true],
                    ['3 : 1', false],
                    ['1 : 2', false],
                    ['2 : 3', false],
                ],
            ],
            [
                'name' => '[Board S4] The reflection of (4, 3) across the x-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Across the x-axis, sign of y reverses: (4, −3).',
                'options' => [
                    ['(4, −3)', true],
                    ['(−4, 3)', false],
                    ['(−4, −3)', false],
                    ['(3, 4)', false],
                ],
            ],
            [
                'name' => '[Board S4] If P(x, y) is equidistant from (0, 0) and (2, 0), then x equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² + y² = (x − 2)² + y² → 4x = 4 → x = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['2', false],
                    ['−1', false],
                ],
            ],
            [
                'name' => '[Board S4] The graph of the quadratic polynomial y = ax² + bx + c (a ≠ 0) is a: (Section 7.1)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 7.1 notes that the graph of y = ax² + bx + c (a ≠ 0) is a parabola.',
                'options' => [
                    ['parabola', true],
                    ['straight line', false],
                    ['circle', false],
                    ['rectangle', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): The distance between P(x₁, y₁) and Q(x₂, y₂) is equal to √[(x₁ − x₂)² + (y₁ − y₂)²]. Reason (R): Squaring a real number makes (−a)² = a².',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R explains Remark 2 in Section 7.2.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S4] Assertion (A): The point (0, 4) lies on the x-axis. Reason (R): Any point on the x-axis has y-coordinate equal to 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false ((0, 4) lies on the y-axis). R is true.',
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
                'name' => '[Board S4] Find the distance between the points (2√3, 1) and (0, −1).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '√[(2√3)² + 2²] = √(12 + 4) = √16 = 4 units.',
                'options' => [
                    ['4 units', true],
                    ['2√3 units', false],
                    ['2 units', false],
                    ['5 units', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the coordinates of the point dividing the join of (2, 1) and (7, 6) internally in the ratio 3 : 2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x = (21 + 4)/5 = 5; y = (18 + 2)/5 = 4 → (5, 4).',
                'options' => [
                    ['(5, 4)', true],
                    ['(4, 5)', false],
                    ['(5, 3)', false],
                    ['(6, 4)', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the point on the y-axis equidistant from (4, −1) and (−2, 3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '16 + (y + 1)² = 4 + (y − 3)² → 2y + 17 = −6y + 13 → 8y = −4 → y = −1/2 → (0, −1/2).',
                'options' => [
                    ['(0, −1/2)', true],
                    ['(0, 1/2)', false],
                    ['(−1/2, 0)', false],
                    ['(0, −1)', false],
                ],
            ],
            [
                'name' => '[Board S4] If A(−1, 3), B(1, −1), and C(5, 1) are vertices of △ABC, find the length of the median through A.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Mid-point of BC is D(3, 0). AD = √[(3 + 1)² + (0 − 3)²] = √(16 + 9) = 5 units.',
                'options' => [
                    ['5 units', true],
                    ['4 units', false],
                    ['6 units', false],
                    ['√17 units', false],
                ],
            ],
            [
                'name' => '[Board S4] Find k if the point (0, 2) is equidistant from (3, k) and (k, 5).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9 + (k − 2)² = k² + 9 → −4k + 4 = 0 → k = 1.',
                'options' => [
                    ['1', true],
                    ['−1', false],
                    ['2', false],
                    ['3', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Find the ratio in which the point (2, y) divides the line segment joining A(−2, 2) and B(3, 7), and find y.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2 = (3k − 2)/(k + 1) → 2k + 2 = 3k − 2 → k = 4 (ratio 4 : 1). y = (28 + 2)/5 = 6.',
                'options' => [
                    ['4 : 1 and y = 6', true],
                    ['1 : 4 and y = 6', false],
                    ['4 : 1 and y = 5', false],
                    ['3 : 2 and y = 6', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the distance between the points (m, −n) and (−m, n).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '√[(−2m)² + (2n)²] = 2√(m² + n²).',
                'options' => [
                    ['2√(m² + n²)', true],
                    ['√(m² + n²)', false],
                    ['2(m + n)', false],
                    ['4√(m² + n²)', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the fourth vertex D of a rectangle ABCD with A(2, 1), B(6, 1), and C(6, 5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D = A + C − B = (2 + 6 − 6, 1 + 5 − 1) = (2, 5).',
                'options' => [
                    ['(2, 5)', true],
                    ['(5, 2)', false],
                    ['(2, 4)', false],
                    ['(4, 5)', false],
                ],
            ],
            [
                'name' => '[Board S4] If the points A(6, 1), B(p, 2), C(9, 4), and D(7, 3) are the vertices of a parallelogram in order, find p.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Mid-point of AC = mid-point of BD → (6 + 9)/2 = (p + 7)/2 → p = 8.',
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['9', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S4] What type of triangle is formed by the points A(0, 0), B(4, 0), and C(2, 2√3)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB = 4, AC = √(4 + 12) = 4, BC = √(4 + 12) = 4 → Equilateral triangle.',
                'options' => [
                    ['Equilateral triangle', true],
                    ['Right triangle', false],
                    ['Isosceles only', false],
                    ['Scalene triangle', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the coordinates of the point P on the x-axis such that PA = PB where A is (2, 3) and B is (6, −1).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x − 2)² + 9 = (x − 6)² + 1 → −4x + 13 = −12x + 37 → 8x = 24 → x = 3 → (3, 0).',
                'options' => [
                    ['(3, 0)', true],
                    ['(4, 0)', false],
                    ['(2, 0)', false],
                    ['(0, 3)', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Find the coordinates of the points which divide the line segment joining A(−4, 0) and B(0, 6) into four equal parts.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Mid-point Q = (−2, 3). Mid-point of AQ is P = (−3, 3/2). Mid-point of QB is R = (−1, 9/2).',
                'options' => [
                    ['(−3, 3/2), (−2, 3), (−1, 9/2)', true],
                    ['(−3, 1), (−2, 3), (−1, 5)', false],
                    ['(−3, 3/2), (−2, 4), (−1, 9/2)', false],
                    ['(−3, 2), (−2, 3), (−1, 4)', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the area of a rhombus whose vertices are (0, 0), (4, 3), (0, 6), and (−4, 3) taken in order.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Diagonals: d₁ = 6 (vertical), d₂ = 8 (horizontal). Area = (1/2)(6)(8) = 24 sq. units.',
                'options' => [
                    ['24 sq. units', true],
                    ['48 sq. units', false],
                    ['12 sq. units', false],
                    ['20 sq. units', false],
                ],
            ],
            [
                'name' => '[Board S4] If A(−2, −1), B(a, 0), C(4, b), and D(1, 2) are vertices of a parallelogram taken in order, find a and b.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Mid-point of AC = mid-point of BD: (−2 + 4)/2 = (a + 1)/2 → a = 1; (−1 + b)/2 = (0 + 2)/2 → b = 3.',
                'options' => [
                    ['a = 1, b = 3', true],
                    ['a = 3, b = 1', false],
                    ['a = 1, b = 2', false],
                    ['a = 2, b = 3', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the relation between x and y if the point P(x, y) is equidistant from A(5, 1) and B(−1, 5).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(x − 5)² + (y − 1)² = (x + 1)² + (y − 5)² → −10x − 2y + 26 = 2x − 10y + 26 → 12x = 8y → 3x = 2y.',
                'options' => [
                    ['3x = 2y', true],
                    ['2x = 3y', false],
                    ['3x + 2y = 0', false],
                    ['x = y', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Surveyor Plot): A rectangular plot has corners at O(0, 0), A(12, 0), B(12, 5), and C(0, 5). Find: (i) length of diagonal OB, (ii) area of the plot.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) OB = √(12² + 5²) = 13 units. (ii) Area = 12 × 5 = 60 sq. units.',
                'options' => [
                    ['(i) 13 units, (ii) 60 sq. units', true],
                    ['(i) 17 units, (ii) 60 sq. units', false],
                    ['(i) 13 units, (ii) 30 sq. units', false],
                    ['(i) 15 units, (ii) 60 sq. units', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Garden Fountain): A circular garden has diameter AB with A(−3, 2) and B(5, 8). A fountain is placed at the centre C. Find: (i) coordinates of C, (ii) radius of the garden.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) C = ((−3 + 5)/2, (2 + 8)/2) = (1, 5). (ii) Radius CA = √[(1 + 3)² + (5 − 2)²] = √(16 + 9) = 5 units.',
                'options' => [
                    ['(i) (1, 5), (ii) 5 units', true],
                    ['(i) (1, 5), (ii) 10 units', false],
                    ['(i) (4, 3), (ii) 5 units', false],
                    ['(i) (1, 6), (ii) 5 units', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Treasure Map): Two landmarks are at P(2, 3) and Q(10, 7). A clue is hidden at R dividing PQ internally in the ratio 1 : 3. Find: (i) coordinates of R, (ii) distance PR.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) R = ((10 + 6)/4, (7 + 9)/4) = (4, 4). (ii) PR = √[(4 − 2)² + (4 − 3)²] = √5 units.',
                'options' => [
                    ['(i) (4, 4), (ii) √5 units', true],
                    ['(i) (6, 5), (ii) √5 units', false],
                    ['(i) (4, 4), (ii) √10 units', false],
                    ['(i) (8, 6), (ii) 2√5 units', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Coordinate Geometry, Board Set-4', $questionsData);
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
