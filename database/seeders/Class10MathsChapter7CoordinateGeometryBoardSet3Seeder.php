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

class Class10MathsChapter7CoordinateGeometryBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 7: Coordinate Geometry.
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
                'name' => '[Board S3] The distance between P(3, 4) and Q(3, −2) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Same x-coordinate → |4 − (−2)| = 6 units.',
                'options' => [
                    ['6', true],
                    ['2', false],
                    ['4', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S3] The distance between (−3, 5) and (5, 5) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Same y-coordinate → |5 − (−3)| = 8 units.',
                'options' => [
                    ['8', true],
                    ['2', false],
                    ['5', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S3] The mid-point of A(−4, 2) and B(6, −8) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '((−4 + 6)/2, (2 − 8)/2) = (1, −3).',
                'options' => [
                    ['(1, −3)', true],
                    ['(−1, 3)', false],
                    ['(2, −3)', false],
                    ['(1, −5)', false],
                ],
            ],
            [
                'name' => '[Board S3] The distance of point (5, −12) from the origin is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(25 + 144) = √169 = 13.',
                'options' => [
                    ['13', true],
                    ['17', false],
                    ['7', false],
                    ['12', false],
                ],
            ],
            [
                'name' => '[Board S3] In which quadrant does the point (−3, 5) lie?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Negative x, positive y → Quadrant II.',
                'options' => [
                    ['Quadrant II', true],
                    ['Quadrant I', false],
                    ['Quadrant III', false],
                    ['Quadrant IV', false],
                ],
            ],
            [
                'name' => '[Board S3] The centroid of a triangle with vertices (0, 0), (6, 0), and (0, 9) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '((0 + 6 + 0)/3, (0 + 0 + 9)/3) = (2, 3).',
                'options' => [
                    ['(2, 3)', true],
                    ['(3, 2)', false],
                    ['(3, 4.5)', false],
                    ['(2, 4.5)', false],
                ],
            ],
            [
                'name' => '[Board S3] The ratio in which the x-axis divides the segment joining (3, −6) and (5, 3) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = (3k − 6)/(k + 1) = 0 → k = 2 → ratio 2 : 1.',
                'options' => [
                    ['2 : 1', true],
                    ['1 : 2', false],
                    ['3 : 5', false],
                    ['1 : 1', false],
                ],
            ],
            [
                'name' => '[Board S3] The distance between (7, 1) and (3, 5) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√[(−4)² + 4²] = √32 = 4√2.',
                'options' => [
                    ['4√2', true],
                    ['4', false],
                    ['2√2', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S3] If the distance between (x, 0) and (0, 4) is 5, then the values of x are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x² + 16 = 25 → x² = 9 → x = ±3.',
                'options' => [
                    ['±3', true],
                    ['3 only', false],
                    ['±4', false],
                    ['±5', false],
                ],
            ],
            [
                'name' => '[Board S3] If P(−1, 1) is the mid-point of A(−3, b) and B(1, b + 4), then b equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(b + b + 4)/2 = 1 → 2b + 4 = 2 → 2b = −2 → b = −1.',
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['−2', false],
                    ['0', false],
                ],
            ],
            [
                'name' => '[Board S3] The point on the x-axis which is closest to (4, −7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Foot of the perpendicular from (4, −7) to x-axis is (4, 0).',
                'options' => [
                    ['(4, 0)', true],
                    ['(0, −7)', false],
                    ['(0, 0)', false],
                    ['(−4, 0)', false],
                ],
            ],
            [
                'name' => '[Board S3] The coordinates of the origin are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Intersection of the x-axis and y-axis is (0, 0).',
                'options' => [
                    ['(0, 0)', true],
                    ['(1, 0)', false],
                    ['(0, 1)', false],
                    ['(1, 1)', false],
                ],
            ],
            [
                'name' => '[Board S3] If (2, 0) and (8, 0) are two endpoints of a diameter of a circle, its radius is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Diameter = 8 − 2 = 6 → radius = 3 units.',
                'options' => [
                    ['3 units', true],
                    ['6 units', false],
                    ['5 units', false],
                    ['4 units', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the distance between (−2, −3) and (2, 3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(4² + 6²) = √52 = 2√13.',
                'options' => [
                    ['2√13', true],
                    ['√26', false],
                    ['2√5', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S3] The reflection of the point (3, −5) across the y-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Across the y-axis, the sign of x reverses: (−3, −5).',
                'options' => [
                    ['(−3, −5)', true],
                    ['(3, 5)', false],
                    ['(−3, 5)', false],
                    ['(−5, 3)', false],
                ],
            ],
            [
                'name' => '[Board S3] The distance between (x, 2) and (3, −6) is 10 units. A positive value of x is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(x − 3)² + 64 = 100 → (x − 3)² = 36 → x − 3 = ±6 → x = 9 or −3.',
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['3', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S3] The points (0, 0), (3, 0), and (0, 4) form a triangle whose area is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Right triangle with legs 3 and 4 → Area = (1/2)(3)(4) = 6 sq. units.',
                'options' => [
                    ['6 sq. units', true],
                    ['12 sq. units', false],
                    ['7 sq. units', false],
                    ['5 sq. units', false],
                ],
            ],
            [
                'name' => '[Board S3] The coordinates of the point dividing the join of (1, 2) and (7, 8) in the ratio 1 : 2 internally are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = (7 + 2)/3 = 3, y = (8 + 4)/3 = 4 → (3, 4).',
                'options' => [
                    ['(3, 4)', true],
                    ['(5, 6)', false],
                    ['(4, 5)', false],
                    ['(2, 3)', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The distance of any point P(x, y) from the origin is √(x² + y²). Reason (R): By the distance formula, OP = √[(x − 0)² + (y − 0)²].',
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
                'name' => '[Board S3] Assertion (A): For a rectangle ABCD, the diagonals AC and BD are equal and bisect each other. Reason (R): The mid-point of AC equals the mid-point of BD.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, though R only explains the bisection property, not equality of lengths.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', true],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Find the coordinates of the point which divides the join of (−1, 4) and (4, −1) internally in the ratio 2 : 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'x = (8 − 3)/5 = 1, y = (−2 + 12)/5 = 2 → (1, 2).',
                'options' => [
                    ['(1, 2)', true],
                    ['(2, 1)', false],
                    ['(1, 3)', false],
                    ['(0, 2)', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the point on the x-axis equidistant from (5, 4) and (−2, 3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(x − 5)² + 16 = (x + 2)² + 9 → −10x + 41 = 4x + 13 → 14x = 28 → x = 2 → (2, 0).',
                'options' => [
                    ['(2, 0)', true],
                    ['(−2, 0)', false],
                    ['(3, 0)', false],
                    ['(0, 2)', false],
                ],
            ],
            [
                'name' => '[Board S3] If the distance between (4, p) and (1, 0) is 5 units, find the values of p.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9 + p² = 25 → p² = 16 → p = ±4.',
                'options' => [
                    ['±4', true],
                    ['4 only', false],
                    ['±3', false],
                    ['±5', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the other endpoint B of a diameter AB of a circle if A is (3, −5) and the centre is (1, −2).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(3 + x)/2 = 1 → x = −1; (−5 + y)/2 = −2 → y = 1 → B(−1, 1).',
                'options' => [
                    ['(−1, 1)', true],
                    ['(1, −1)', false],
                    ['(−1, −1)', false],
                    ['(2, 1)', false],
                ],
            ],
            [
                'name' => '[Board S3] Determine whether the points (1, 1), (4, 4), and (7, 7) are collinear.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AB = 3√2, BC = 3√2, AC = 6√2. Since AB + BC = AC, yes, they are collinear.',
                'options' => [
                    ['Yes, AB + BC = AC = 6√2', true],
                    ['No, they form a triangle', false],
                    ['Yes, because all lie on x-axis', false],
                    ['Cannot be determined', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Find the ratio in which the line segment joining A(2, −3) and B(5, 6) is divided by the x-axis.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'y = (6k − 3)/(k + 1) = 0 → k = 1/2 → ratio is 1 : 2.',
                'options' => [
                    ['1 : 2', true],
                    ['2 : 1', false],
                    ['1 : 3', false],
                    ['3 : 1', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the coordinates of the point of intersection of the diagonals of a parallelogram with vertices (1, 2), (4, 3), (6, 6), and (3, 5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Mid-point of AC = ((1 + 6)/2, (2 + 6)/2) = (7/2, 4).',
                'options' => [
                    ['(7/2, 4)', true],
                    ['(4, 7/2)', false],
                    ['(3, 4)', false],
                    ['(5/2, 4)', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the relation between x and y if (x, y) is equidistant from (6, 1) and (2, 5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x − 6)² + (y − 1)² = (x − 2)² + (y − 5)² → −12x − 2y + 37 = −4x − 10y + 29 → 8x − 8y = 8 → x − y = 1.',
                'options' => [
                    ['x − y = 1', true],
                    ['x + y = 1', false],
                    ['x − y = −1', false],
                    ['2x − y = 1', false],
                ],
            ],
            [
                'name' => '[Board S3] What type of triangle is formed by the points A(0, 0), B(3, √3), and C(3, −√3)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB = √(9 + 3) = √12 = 2√3; AC = √(9 + 3) = 2√3; BC = √(0 + 12) = 2√3. All three sides equal → equilateral triangle.',
                'options' => [
                    ['Equilateral triangle', true],
                    ['Isosceles only', false],
                    ['Right triangle', false],
                    ['Scalene triangle', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the ratio in which P(3, m) divides the segment joining A(2, 3) and B(6, −3), and find m.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '3 = (6k + 2)/(k + 1) → 3k + 3 = 6k + 2 → 3k = 1 → k = 1/3 (ratio 1 : 3). m = (−3 + 9)/4 = 6/4 = 3/2.',
                'options' => [
                    ['1 : 3 and m = 3/2', true],
                    ['3 : 1 and m = 3/2', false],
                    ['1 : 3 and m = −3/2', false],
                    ['1 : 2 and m = 1', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the area of a square whose opposite vertices are (1, 1) and (5, 5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Diagonal d = √(16 + 16) = √32. Area = d²/2 = 32/2 = 16 sq. units.',
                'options' => [
                    ['16 sq. units', true],
                    ['32 sq. units', false],
                    ['20 sq. units', false],
                    ['8 sq. units', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Find the coordinates of the points of trisection of the line segment joining (1, −2) and (−5, 4).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '1 : 2 point: ((−5 + 2)/3, (4 − 4)/3) = (−1, 0). 2 : 1 point: ((−10 + 1)/3, (8 − 2)/3) = (−3, 2).',
                'options' => [
                    ['(−1, 0) and (−3, 2)', true],
                    ['(−1, 0) and (3, −2)', false],
                    ['(1, 0) and (−3, 2)', false],
                    ['(−2, 1) and (−4, 3)', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the ratio in which the line 2x + y − 4 = 0 divides the line segment joining A(2, −2) and B(3, 7).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Point is ((3k + 2)/(k + 1), (7k − 2)/(k + 1)). Substitute into 2x + y − 4 = 0: 6k + 4 + 7k − 2 − 4k − 4 = 0 → 9k = 2 → ratio 2 : 9.',
                'options' => [
                    ['2 : 9', true],
                    ['9 : 2', false],
                    ['2 : 7', false],
                    ['1 : 4', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the centre of a circle passing through the points (6, −6), (3, −7), and (3, 3), and calculate its radius.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Centre is (3, −2). Radius = distance to (3, 3) = √(0² + 5²) = 5 units.',
                'options' => [
                    ['Centre (3, −2), radius 5', true],
                    ['Centre (3, 2), radius 5', false],
                    ['Centre (3, −2), radius 6', false],
                    ['Centre (−3, −2), radius 5', false],
                ],
            ],
            [
                'name' => '[Board S3] Prove what type of quadrilateral is formed by A(−4, −1), B(−2, −4), C(4, 0), and D(2, 3), and find its diagonal length.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AB = CD = √13, BC = DA = √52, and diagonals AC = BD = √65. Therefore it is a rectangle.',
                'options' => [
                    ['Rectangle; diagonal = √65', true],
                    ['Square; diagonal = √65', false],
                    ['Rhombus; diagonal = √52', false],
                    ['Parallelogram only; diagonal = √50', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (City Map): A school is at S(2, 4), a library at L(6, 7), and a hospital at H(10, 10). Find: (i) distance SL, (ii) distance LH, and (iii) whether L is the mid-point of SH.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) SL = √(16 + 9) = 5. (ii) LH = √(16 + 9) = 5. (iii) Mid-point of SH = ((2+10)/2, (4+10)/2) = (6, 7) = L → Yes.',
                'options' => [
                    ['(i) 5, (ii) 5, (iii) Yes, L is the mid-point', true],
                    ['(i) 5, (ii) 5, (iii) No', false],
                    ['(i) 7, (ii) 7, (iii) Yes, L is the mid-point', false],
                    ['(i) 5, (ii) 6, (iii) No', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Bridge Pillars): Two ends of a cable span are anchored at A(0, 0) and B(20, 15). Pillars are placed to divide the span into 4 equal parts. Find: (i) total span AB, (ii) coordinates of the middle pillar.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) AB = √(400 + 225) = √625 = 25 units. (ii) Middle pillar is mid-point (10, 7.5).',
                'options' => [
                    ['(i) 25 units, (ii) (10, 7.5)', true],
                    ['(i) 25 units, (ii) (5, 3.75)', false],
                    ['(i) 30 units, (ii) (10, 7.5)', false],
                    ['(i) 25 units, (ii) (15, 11.25)', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Cricket Field): A batsman is at O(0, 0), a fielder is at F(6, 8), and another at G(−8, 6). Find: (i) distance OF, (ii) distance OG, and (iii) which fielder is closer to the batsman.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) OF = √(36 + 64) = 10. (ii) OG = √(64 + 36) = 10. (iii) Both are equidistant.',
                'options' => [
                    ['(i) 10, (ii) 10, (iii) Both are equidistant', true],
                    ['(i) 10, (ii) 12, (iii) F is closer', false],
                    ['(i) 14, (ii) 14, (iii) Both are equidistant', false],
                    ['(i) 8, (ii) 6, (iii) G is closer', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Coordinate Geometry, Board Set-3', $questionsData);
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
