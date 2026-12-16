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

class Class9MathsChapter1CoordinatesBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 1: Orienting Yourself: The Use of Coordinates.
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
                'name' => '[Board S3] The vertical line in the Cartesian plane is called the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y-axis.',
                'options' => [
                    ['y-axis', true],
                    ['x-axis', false],
                    ['Origin', false],
                    ['Diagonal', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following points lies in Quadrant III?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Quadrant III has (−, −) → (−7, −2).',
                'options' => [
                    ['(−7, −2)', true],
                    ['(−7, 2)', false],
                    ['(7, −2)', false],
                    ['(7, 2)', false],
                ],
            ],
            [
                'name' => '[Board S3] The point (0, 8) lies on:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = 0, y = 8 > 0 → positive y-axis.',
                'options' => [
                    ['Positive y-axis', true],
                    ['Positive x-axis', false],
                    ['Quadrant I', false],
                    ['Quadrant II', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the distance between (−4, 3) and (4, 3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '|4 − (−4)| = 8 units.',
                'options' => [
                    ['8 units', true],
                    ['0 units', false],
                    ['6 units', false],
                    ['4 units', false],
                ],
            ],
            [
                'name' => '[Board S3] The distance between (5, 0) and (0, 12) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(25 + 144) = √169 = 13 units.',
                'options' => [
                    ['13 units', true],
                    ['17 units', false],
                    ['7 units', false],
                    ['15 units', false],
                ],
            ],
            [
                'name' => '[Board S3] If x = −2 and y = 6, then the point (x, y) is in:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(−, +) → Quadrant II.',
                'options' => [
                    ['Quadrant II', true],
                    ['Quadrant I', false],
                    ['Quadrant III', false],
                    ['Quadrant IV', false],
                ],
            ],
            [
                'name' => '[Board S3] The reflection of (−6, −4) in the y-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Negate x: (6, −4).',
                'options' => [
                    ['(6, −4)', true],
                    ['(−6, 4)', false],
                    ['(6, 4)', false],
                    ['(−4, −6)', false],
                ],
            ],
            [
                'name' => '[Board S3] The reflection of (8, 3) in the x-axis is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Negate y: (8, −3).',
                'options' => [
                    ['(8, −3)', true],
                    ['(−8, 3)', false],
                    ['(−8, −3)', false],
                    ['(3, 8)', false],
                ],
            ],
            [
                'name' => '[Board S3] The first mathematician to solve algebraic problems using geometry by interpreting them as coordinates in a plane was:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.1: Ömar Khayyām (c. 1100 CE).',
                'options' => [
                    ['Ömar Khayyām', true],
                    ['Ptolemy', false],
                    ['Baudhāyana', false],
                    ['Hipparchus', false],
                ],
            ],
            [
                'name' => '[Board S3] In Greek geography, Ujjayinī was referred to by Ptolemy as:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.1: "Ozine".',
                'options' => [
                    ['Ozine', true],
                    ['Arin', false],
                    ['Sindhind', false],
                    ['Celestia', false],
                ],
            ],
            [
                'name' => '[Board S3] The midpoint of (−2, 6) and (6, −2) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '((−2+6)/2, (6−2)/2) = (2, 2).',
                'options' => [
                    ['(2, 2)', true],
                    ['(4, 4)', false],
                    ['(0, 0)', false],
                    ['(2, −2)', false],
                ],
            ],
            [
                'name' => '[Board S3] If P(x, y) is equidistant from the x-axis and the y-axis in Quadrant I, then:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = y (both positive).',
                'options' => [
                    ['x = y', true],
                    ['x = −y', false],
                    ['x = 2y', false],
                    ['x + y = 0', false],
                ],
            ],
            [
                'name' => '[Board S3] The distance between (1, 1) and (4, 5) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(9 + 16) = 5 units.',
                'options' => [
                    ['5 units', true],
                    ['7 units', false],
                    ['√7 units', false],
                    ['4 units', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the y-coordinate of any point on the x-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '0.',
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['x', false],
                    ['−1', false],
                ],
            ],
            [
                'name' => '[Board S3] Without negative numbers, a 2-D coordinate grid with origin (0, 0) could only locate points in:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Ex Q5: Only Quadrant I (and the positive axes).',
                'options' => [
                    ['Quadrant I only (and non-negative axes)', true],
                    ['All four quadrants', false],
                    ['Quadrants I and II', false],
                    ['Quadrants III and IV', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of these points is closest to the origin O(0, 0)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Distances²: (1,2)→5, (3,0)→9, (2,2)→8, (−1,−3)→10. Closest is (1, 2).',
                'options' => [
                    ['(1, 2)', true],
                    ['(3, 0)', false],
                    ['(2, 2)', false],
                    ['(−1, −3)', false],
                ],
            ],
            [
                'name' => '[Board S3] In Reiaan\'s room floor map (Fig. 1.1), why could the position of windows NOT be marked?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A 2-D floor map only shows horizontal (x, y) positions, not height (3rd dimension).',
                'options' => [
                    ['It only represents the 2-D floor (no height information)', true],
                    ['Windows are always on the floor', false],
                    ['The scale was too large', false],
                    ['Quadrants were missing', false],
                ],
            ],
            [
                'name' => '[Board S3] If the distance between (0, 0) and (x, 0) is 9 units, then x can be:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '|x| = 9 → x = 9 or −9.',
                'options' => [
                    ['9 or −9', true],
                    ['Only 9', false],
                    ['Only −9', false],
                    ['3 or −3', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The distance between (x, 0) and (0, y) is √(x² + y²). Reason (R): The axes meet at a right angle, so the Baudhāyana–Pythagoras Theorem applies.',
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
                'name' => '[Board S3] Assertion (A): The point (3, 3) lies in Quadrant II. Reason (R): Points in Quadrant I have both x- and y-coordinates positive.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false ((3, 3) is in Quadrant I). R is true.',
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
                'name' => '[Board S3] Find the distance between A(−1, 2) and B(5, 10).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '√(6² + 8²) = √100 = 10 units.',
                'options' => [
                    ['10 units', true],
                    ['14 units', false],
                    ['8 units', false],
                    ['√28 units', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the coordinates of the midpoint of P(5, −3) and Q(−1, 7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '((5−1)/2, (−3+7)/2) = (2, 2).',
                'options' => [
                    ['(2, 2)', true],
                    ['(3, 2)', false],
                    ['(2, −2)', false],
                    ['(4, 4)', false],
                ],
            ],
            [
                'name' => '[Board S3] If (3, y) is at distance 5 units from the origin, find the possible values of y.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9 + y² = 25 → y² = 16 → y = ±4.',
                'options' => [
                    ['4 or −4', true],
                    ['Only 4', false],
                    ['2 or −2', false],
                    ['5 or −5', false],
                ],
            ],
            [
                'name' => '[Board S3] A point moves 4 units left and 3 units down from the origin. Write its final coordinates and distance from the origin.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Final position (−4, −3); distance = √(16 + 9) = 5 units.',
                'options' => [
                    ['(−4, −3); 5 units', true],
                    ['(−4, 3); 5 units', false],
                    ['(4, −3); 5 units', false],
                    ['(−4, −3); 7 units', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the area of the right triangle with vertices (0, 0), (6, 0), and (0, 8).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/2) × 6 × 8 = 24 sq units.',
                'options' => [
                    ['24 sq units', true],
                    ['48 sq units', false],
                    ['14 sq units', false],
                    ['10 sq units', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Find the value of k if P(2, −3) and Q(10, k) are 10 units apart.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '64 + (k + 3)² = 100 → (k + 3)² = 36 → k + 3 = ±6 → k = 3 or −9.',
                'options' => [
                    ['3 or −9', true],
                    ['3 or 9', false],
                    ['−3 or 9', false],
                    ['6 or −6', false],
                ],
            ],
            [
                'name' => '[Board S3] Check whether A(−2, 1), B(2, 5), and C(6, 9) are collinear.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB = √(16+16) = 4√2; BC = √(16+16) = 4√2; AC = √(64+64) = 8√2. AB + BC = AC → Yes, collinear.',
                'options' => [
                    ['Yes, collinear (AB = BC = 4√2, AC = 8√2)', true],
                    ['No, not collinear', false],
                    ['They form a right triangle', false],
                    ['They form an equilateral triangle', false],
                ],
            ],
            [
                'name' => '[Board S3] If M(4, 2) is the midpoint of AB and A = (1, −3), find B.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1+x)/2 = 4 → x = 7; (−3+y)/2 = 2 → y = 7. So B = (7, 7).',
                'options' => [
                    ['(7, 7)', true],
                    ['(5, 5)', false],
                    ['(7, −1)', false],
                    ['(3, 5)', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the point on the x-axis equidistant from (5, 3) and (−3, 3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Equal y-coordinates (3), so x = midpoint of 5 and −3 = (5 − 3)/2 = 1. Point is (1, 0).',
                'options' => [
                    ['(1, 0)', true],
                    ['(4, 0)', false],
                    ['(0, 1)', false],
                    ['(−1, 0)', false],
                ],
            ],
            [
                'name' => '[Board S3] Prove whether ΔABC with A(0, 0), B(4, 0), C(2, 4) is isosceles and find its area.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB = 4, BC = √(4+16) = √20, CA = √(4+16) = √20 → isosceles. Area = (1/2)×4×4 = 8 sq units.',
                'options' => [
                    ['Isosceles; area = 8 sq units', true],
                    ['Equilateral; area = 8 sq units', false],
                    ['Isosceles; area = 16 sq units', false],
                    ['Scalene; area = 6 sq units', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the coordinates of the fourth vertex D of rectangle ABCD given A(−2, −1), B(5, −1), and C(5, 4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'D shares x with A (−2) and y with C (4) → D = (−2, 4).',
                'options' => [
                    ['(−2, 4)', true],
                    ['(4, −2)', false],
                    ['(5, −1)', false],
                    ['(−2, 5)', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Show that A(0, 0), B(3, 4), C(7, 1), and D(4, −3) form a square, and find its side length and area.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AB = BC = CD = DA = √(9+16) = 5. Diagonals AC = BD = √(49+1) = √50. Square of side 5, area = 25 sq units.',
                'options' => [
                    ['Square; side = 5 units, area = 25 sq units', true],
                    ['Rhombus; area = 20 sq units', false],
                    ['Rectangle; area = 25 sq units', false],
                    ['Square; side = √50 units, area = 50 sq units', false],
                ],
            ],
            [
                'name' => '[Board S3] Check whether points A(5, 0), B(4, 3), and C(−3, −4) lie on a circle centred at the origin O(0, 0). Find the radius and check if D(3, 4) lies on it.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'OA = 5, OB = √(16+9) = 5, OC = √(9+16) = 5 → all lie on circle r = 5. OD = √(9+16) = 5 → Yes, D lies on the circle.',
                'options' => [
                    ['r = 5; D lies on the circle', true],
                    ['r = 5; D lies inside the circle', false],
                    ['r = 5; D lies outside the circle', false],
                    ['r = √26; D lies inside the circle', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the points of trisection P and Q of the segment joining A(2, −1) and B(11, 8).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'P = ((2×2 + 11)/3, (2×(−1) + 8)/3) = (5, 2). Q = midpoint of PB = ((5+11)/2, (2+8)/2) = (8, 5).',
                'options' => [
                    ['P(5, 2) and Q(8, 5)', true],
                    ['P(6, 3) and Q(9, 6)', false],
                    ['P(4, 1) and Q(8, 5)', false],
                    ['P(5, 3) and Q(8, 6)', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the coordinates of the vertices of ΔABC if the midpoints of its sides are D(1, 0), E(3, 2), and F(1, 4).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'D+E+F = (5, 6). A = (5−6, 6−4) = (−1, 2), B = (5−2, 6−8) = (3, −2), C = (5−2, 6−0) = (3, 6).',
                'options' => [
                    ['(−1, 2), (3, −2), (3, 6)', true],
                    ['(1, 2), (3, 0), (3, 6)', false],
                    ['(−1, 0), (3, 2), (1, 6)', false],
                    ['(0, 2), (2, −2), (4, 6)', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (School Campus Grid): Origin is at the Main Gate O(0, 0). Library is at L(4, 3), Lab at S(4, −3), and Canteen at C(−4, 3). Find: (i) distance OL, (ii) distance LS, (iii) mirror image of L across y-axis.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) OL = √(16+9) = 5 units. (ii) LS = |−3 − 3| = 6 units. (iii) Reflection of L(4,3) across y-axis is C(−4, 3).',
                'options' => [
                    ['5 units, 6 units, C(−4, 3)', true],
                    ['5 units, 8 units, C(−4, 3)', false],
                    ['7 units, 6 units, S(4, −3)', false],
                    ['5 units, 6 units, (−4, −3)', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Garden Plot Coordinates): Four corners of a rectangular garden are A(1, 2), B(9, 2), C(9, 8), and D(1, 8) (scale 1 unit = 1 m). Find: (i) area of garden, (ii) diagonal AC.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 8 × 6 = 48 m². (ii) AC = √(8² + 6²) = 10 m.',
                'options' => [
                    ['48 m² and 10 m', true],
                    ['28 m² and 10 m', false],
                    ['48 m² and 14 m', false],
                    ['54 m² and 10 m', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Drone Navigation): A drone starts at origin O(0, 0), flies to A(6, 0), then to B(6, 8). Find: (i) total flight distance O → A → B, (ii) direct return distance B → O.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) OA + AB = 6 + 8 = 14 units. (ii) OB = √(36 + 64) = 10 units.',
                'options' => [
                    ['14 units and 10 units', true],
                    ['10 units and 14 units', false],
                    ['14 units and 12 units', false],
                    ['12 units and 10 units', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Orienting Yourself: The Use of Coordinates, Board Set-3', $questionsData);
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
