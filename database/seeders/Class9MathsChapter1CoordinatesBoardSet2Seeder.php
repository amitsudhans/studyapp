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

class Class9MathsChapter1CoordinatesBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 1: Orienting Yourself: The Use of Coordinates.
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
                'name' => '[Board S2] The horizontal line in the 2-D Cartesian coordinate plane is called the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.3: x-axis.',
                'options' => [
                    ['x-axis', true],
                    ['y-axis', false],
                    ['Origin', false],
                    ['Quadrant', false],
                ],
            ],
            [
                'name' => '[Board S2] Which point lies in Quadrant I?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Quadrant I has (+, +) → (4, 6).',
                'options' => [
                    ['(4, 6)', true],
                    ['(−4, 6)', false],
                    ['(4, −6)', false],
                    ['(−4, −6)', false],
                ],
            ],
            [
                'name' => '[Board S2] Which point lies on the negative y-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x = 0 and y < 0 → (0, −4.5).',
                'options' => [
                    ['(0, −4.5)', true],
                    ['(−4.5, 0)', false],
                    ['(0, 4.5)', false],
                    ['(4.5, 0)', false],
                ],
            ],
            [
                'name' => '[Board S2] Who replaced Greek "chords" with "sines" and mapped the sky using Celestial Coordinates?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.1: Āryabhaṭa (c. 499 CE).',
                'options' => [
                    ['Āryabhaṭa', true],
                    ['Baudhāyana', false],
                    ['Brahmagupta', false],
                    ['Fermat', false],
                ],
            ],
            [
                'name' => '[Board S2] The Arab scholar who travelled to India, studied the Siddhāntas, and perfected the astrolabe was:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.1: Al-Bīrūnī (c. 1000 CE).',
                'options' => [
                    ['Al-Bīrūnī', true],
                    ['Ömar Khayyām', false],
                    ['Ptolemy', false],
                    ['René Descartes', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 1.2, the point E(−2.9, 0) lies:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'y = 0 and x = −2.9 < 0 → on the x-axis to the left of O.',
                'options' => [
                    ['On the x-axis, 2.9 units to the left of O', true],
                    ['On the y-axis, 2.9 units below O', false],
                    ['In Quadrant II', false],
                    ['In Quadrant III', false],
                ],
            ],
            [
                'name' => '[Board S2] The distance between (2, 5) and (2, −3) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Same x-coordinate → |−3 − 5| = 8 units.',
                'options' => [
                    ['8 units', true],
                    ['2 units', false],
                    ['−8 units', false],
                    ['4 units', false],
                ],
            ],
            [
                'name' => '[Board S2] The distance of the point (6, 8) from the origin O(0, 0) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(6² + 8²) = √100 = 10 units.',
                'options' => [
                    ['10 units', true],
                    ['14 units', false],
                    ['√14 units', false],
                    ['8 units', false],
                ],
            ],
            [
                'name' => '[Board S2] If a point lies in Quadrant II, its coordinates satisfy:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'x < 0 and y > 0.',
                'options' => [
                    ['x < 0, y > 0', true],
                    ['x > 0, y > 0', false],
                    ['x < 0, y < 0', false],
                    ['x > 0, y < 0', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the reflection of (5, −3) across the x-axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Reflection in x-axis negates y: (5, 3).',
                'options' => [
                    ['(5, 3)', true],
                    ['(−5, −3)', false],
                    ['(−5, 3)', false],
                    ['(−3, 5)', false],
                ],
            ],
            [
                'name' => '[Board S2] If a point is at distance 3 units from the y-axis and 5 units from the x-axis in Quadrant IV, its coordinates are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Quadrant IV has (+, −) → (3, −5).',
                'options' => [
                    ['(3, −5)', true],
                    ['(−3, 5)', false],
                    ['(5, −3)', false],
                    ['(−5, −3)', false],
                ],
            ],
            [
                'name' => '[Board S2] The midpoint of the segment joining (4, 2) and (8, 6) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '((4+8)/2, (2+6)/2) = (6, 4).',
                'options' => [
                    ['(6, 4)', true],
                    ['(4, 4)', false],
                    ['(6, 2)', false],
                    ['(12, 8)', false],
                ],
            ],
            [
                'name' => '[Board S2] In the distance formula √[(x₂ − x₁)² + (y₂ − y₁)²], the underlying geometric theorem used in Chapter 1 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.4: Baudhāyana–Pythagoras Theorem.',
                'options' => [
                    ['Baudhāyana–Pythagoras Theorem', true],
                    ['Fundamental Theorem of Arithmetic', false],
                    ['Basic Proportionality Theorem', false],
                    ['Midpoint Theorem', false],
                ],
            ],
            [
                'name' => '[Board S2] How many quadrants do the x-axis and y-axis divide the Cartesian plane into?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Four quadrants (I, II, III, IV).',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S2] A point whose x-coordinate is 0 and y-coordinate is −7 lies:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'On the y-axis, 7 units below the origin.',
                'options' => [
                    ['On the y-axis, below the origin', true],
                    ['On the x-axis, left of the origin', false],
                    ['In Quadrant III', false],
                    ['In Quadrant IV', false],
                ],
            ],
            [
                'name' => '[Board S2] The distance between (−3, 4) and (0, 0) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(9 + 16) = 5 units.',
                'options' => [
                    ['5 units', true],
                    ['7 units', false],
                    ['1 unit', false],
                    ['√7 units', false],
                ],
            ],
            [
                'name' => '[Board S2] Brahmagupta\'s work translated into Arabic became famous under the name:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 1.1: The Sindhind.',
                'options' => [
                    ['Sindhind', true],
                    ['Almagest', false],
                    ['Principia', false],
                    ['Elements', false],
                ],
            ],
            [
                'name' => '[Board S2] The distance between (a, b) and (−a, −b) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√[(−2a)² + (−2b)²] = √(4a² + 4b²) = 2√(a² + b²).',
                'options' => [
                    ['2√(a² + b²)', true],
                    ['√(a² + b²)', false],
                    ['0', false],
                    ['4(a + b)', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): Every point on the y-axis has x-coordinate 0. Reason (R): The y-axis is at a perpendicular distance of 0 units from itself.',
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
                'name' => '[Board S2] Assertion (A): The point (0, −5) lies in Quadrant IV. Reason (R): A point lies in Quadrant IV if and only if x > 0 and y < 0.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false ((0, −5) lies on the negative y-axis, not in Quadrant IV). R is true.',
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
                'name' => '[Board S2] Find the distance between P(−2, 3) and Q(4, −5).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '√[(4 − (−2))² + (−5 − 3)²] = √(36 + 64) = √100 = 10 units.',
                'options' => [
                    ['10 units', true],
                    ['8 units', false],
                    ['√28 units', false],
                    ['14 units', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the midpoint of the segment joining A(−6, 4) and B(2, −8).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '((−6 + 2)/2, (4 − 8)/2) = (−2, −2).',
                'options' => [
                    ['(−2, −2)', true],
                    ['(−4, −4)', false],
                    ['(2, −2)', false],
                    ['(−2, 2)', false],
                ],
            ],
            [
                'name' => '[Board S2] Write the mirror image of (−4, 7) in: (i) the x-axis, (ii) the y-axis.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'In x-axis: (−4, −7). In y-axis: (4, 7).',
                'options' => [
                    ['(−4, −7) and (4, 7)', true],
                    ['(4, 7) and (−4, −7)', false],
                    ['(4, −7) and (−4, 7)', false],
                    ['(7, −4) and (−7, 4)', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the perimeter of the triangle with vertices O(0, 0), A(3, 0), and B(0, 4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'OA = 3, OB = 4, AB = 5 → Perimeter = 3 + 4 + 5 = 12 units.',
                'options' => [
                    ['12 units', true],
                    ['10 units', false],
                    ['14 units', false],
                    ['6 units', false],
                ],
            ],
            [
                'name' => '[Board S2] Identify the quadrant or axis for: (i) (−3, 0), (ii) (0, 5), (iii) (−2, −6).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(−3, 0): negative x-axis; (0, 5): positive y-axis; (−2, −6): Quadrant III.',
                'options' => [
                    ['x-axis, y-axis, Quadrant III', true],
                    ['Quadrant II, y-axis, Quadrant III', false],
                    ['x-axis, Quadrant I, Quadrant IV', false],
                    ['y-axis, x-axis, Quadrant III', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Find the value(s) of x if the distance between (x, 2) and (3, −2) is 5 units.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x − 3)² + 16 = 25 → (x − 3)² = 9 → x − 3 = ±3 → x = 6 or 0.',
                'options' => [
                    ['x = 6 or 0', true],
                    ['x = 6 or −3', false],
                    ['x = 3 or −3', false],
                    ['x = 5 or 1', false],
                ],
            ],
            [
                'name' => '[Board S2] Check whether the points R(−5, −1), B(−2, −5), and C(4, −12) are collinear (Ex Q7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'RB = √(9+16) = 5; BC = √(36+49) = √85 ≈ 9.22; RC = √(81+121) = √202 ≈ 14.21. Since 5 + √85 ≠ √202 (slope RB = −4/3 ≠ slope BC = −7/6), they are NOT collinear.',
                'options' => [
                    ['No, not collinear', true],
                    ['Yes, collinear', false],
                    ['They form an equilateral triangle', false],
                    ['They lie on the x-axis', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the point on the x-axis that is equidistant from (2, −5) and (−2, 9).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(x − 2)² + 25 = (x + 2)² + 81 → −4x + 25 = 4x + 81 → 8x = −56 → x = −7. Point is (−7, 0).',
                'options' => [
                    ['(−7, 0)', true],
                    ['(7, 0)', false],
                    ['(0, −7)', false],
                    ['(−5, 0)', false],
                ],
            ],
            [
                'name' => '[Board S2] Check whether the triangle with vertices A(5, −2), B(6, 4), and C(7, −2) is isosceles.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AB = √(1 + 36) = √37; BC = √(1 + 36) = √37; AC = 2. Since AB = BC, yes, it is isosceles.',
                'options' => [
                    ['Yes, isosceles (AB = BC = √37)', true],
                    ['No, scalene', false],
                    ['Equilateral (all sides 2)', false],
                    ['Right-angled at B', false],
                ],
            ],
            [
                'name' => '[Board S2] Determine whether M(0, −2) is the midpoint of S(−8, 7) and T(6, −3) (Ex Q9).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Midpoint = ((−8 + 6)/2, (7 − 3)/2) = (−1, 2) ≠ (0, −2). So No.',
                'options' => [
                    ['No; actual midpoint is (−1, 2)', true],
                    ['Yes; M is the midpoint', false],
                    ['No; actual midpoint is (1, −2)', false],
                    ['No; actual midpoint is (−2, 2)', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the area of the rectangle formed by points (2, 1), (9, 1), (9, 6), and (2, 6).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Length = 9 − 2 = 7 units; breadth = 6 − 1 = 5 units. Area = 35 sq units.',
                'options' => [
                    ['35 sq units', true],
                    ['24 sq units', false],
                    ['42 sq units', false],
                    ['28 sq units', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Show that the points A(1, 7), B(4, 2), C(−1, −1), and D(−4, 4) are the vertices of a square, and find its area.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AB = BC = CD = DA = √(9+25) = √34. Diagonals AC = BD = √(4+64) = √68. Square of area 34 sq units.',
                'options' => [
                    ['Square; area = 34 sq units', true],
                    ['Rhombus (not square); area = 34 sq units', false],
                    ['Square; area = 68 sq units', false],
                    ['Rectangle; area = 32 sq units', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the point on the y-axis which is equidistant from A(6, 5) and B(−4, 3).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Point (0, y): 36 + (y − 5)² = 16 + (y − 3)² → 61 − 10y = 25 − 6y → 4y = 36 → y = 9. Point is (0, 9).',
                'options' => [
                    ['(0, 9)', true],
                    ['(9, 0)', false],
                    ['(0, 6)', false],
                    ['(0, −9)', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the relation between x and y such that P(x, y) is equidistant from A(3, 6) and B(−3, 4).',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(x−3)² + (y−6)² = (x+3)² + (y−4)² → −6x − 12y + 45 = 6x − 8y + 25 → 12x + 4y = 20 → 3x + y = 5.',
                'options' => [
                    ['3x + y = 5', true],
                    ['3x − y = 5', false],
                    ['x + 3y = 5', false],
                    ['3x + y = 10', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the coordinates of the centre of a circle passing through (6, −6), (3, −7), and (3, 3), and find its radius.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Equating distances from (h, k): (3−h)² + (3−k)² = (3−h)² + (−7−k)² → k = −2. Then (6−h)² + 16 = (3−h)² + 25 → 52 − 12h = 34 − 6h → 6h = 18 → h = 3. Centre (3, −2), r = 5.',
                'options' => [
                    ['Centre (3, −2), radius = 5', true],
                    ['Centre (3, 2), radius = 5', false],
                    ['Centre (−3, −2), radius = 5', false],
                    ['Centre (3, −2), radius = 6', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Bathroom Layout, Ex 1.2 Q3 Fig. 1.5): Reiaan\'s bathroom has corners O(0, 0), F(0, 10), R(−6, 10), and P(−6, 0). Find: (i) width and length of bathroom, (ii) area of the bathroom floor.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Width = 6 ft, length = 10 ft. (ii) Area = 6 × 10 = 60 sq ft.',
                'options' => [
                    ['6 ft × 10 ft; area = 60 sq ft', true],
                    ['6 ft × 12 ft; area = 72 sq ft', false],
                    ['5 ft × 10 ft; area = 50 sq ft', false],
                    ['6 ft × 10 ft; area = 32 sq ft', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Dining Room Table, Ex 1.2 Q4): A dining room has length 18 ft (from P(−6, 0) to A(12, 0)) and width 15 ft extending downward (to y = −15). Find: (i) centre of the dining room, (ii) diagonal length of the dining room.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) Centre = ((−6 + 12)/2, (0 − 15)/2) = (3, −7.5). (ii) Diagonal = √(18² + 15²) = √(324 + 225) = √549 ft.',
                'options' => [
                    ['(3, −7.5) and √549 ft', true],
                    ['(6, −7.5) and √549 ft', false],
                    ['(3, 7.5) and √549 ft', false],
                    ['(3, −7.5) and 33 ft', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Historical Coordinate Map): Using a school grid where Ujjayinī is origin O(0, 0), City A is at (3, 4) and City B is at (−5, 4). Find: (i) distance from O to A, (ii) distance between A and B.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) OA = √(9 + 16) = 5 units. (ii) Same y = 4 → AB = |−5 − 3| = 8 units.',
                'options' => [
                    ['OA = 5 units and AB = 8 units', true],
                    ['OA = 7 units and AB = 8 units', false],
                    ['OA = 5 units and AB = 2 units', false],
                    ['OA = 5 units and AB = 10 units', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Orienting Yourself: The Use of Coordinates, Board Set-2', $questionsData);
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
