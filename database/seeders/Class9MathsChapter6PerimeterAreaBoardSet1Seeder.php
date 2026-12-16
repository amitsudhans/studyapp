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

class Class9MathsChapter6PerimeterAreaBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 6: Measuring Space: Perimeter and Area.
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
                'name' => 'Chapter 6: Measuring Space: Perimeter and Area',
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
                'name' => '[Board S1] What is the ratio of the perimeter of any square to its side length (Fig. 6.4)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.1: 4a : a = 4 : 1.',
                'options' => [
                    ['4 : 1', true],
                    ['2 : 1', false],
                    ['1 : 4', false],
                    ['3 : 1', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the ratio of the perimeter of any equilateral triangle to its side length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.1: 3a : a = 3 : 1.',
                'options' => [
                    ['3 : 1', true],
                    ['4 : 1', false],
                    ['1 : 3', false],
                    ['6 : 1', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the value of π used by Mesopotamian mathematicians (c. 1900 BCE)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.2: 3 + 1/8 = 3.125.',
                'options' => [
                    ['3 + 1/8 = 3.125', true],
                    ['22/7 ≈ 3.1428', false],
                    ['√10 ≈ 3.1622', false],
                    ['355/113 ≈ 3.14159', false],
                ],
            ],
            [
                'name' => '[Board S1] Using 96-sided polygons, Archimedes trapped π between:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.2: 3 10/71 < π < 3 1/7.',
                'options' => [
                    ['3 10/71 and 3 1/7', true],
                    ['3 and 3.5', false],
                    ['3.14 and 3.15', false],
                    ['22/7 and 355/113', false],
                ],
            ],
            [
                'name' => '[Board S1] Which Chinese mathematician discovered the famous close ratio 355/113 (Miü) for π in 480 CE?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.2: Zu Chongzhi pushed the polygon method to 24,576 sides to get 355/113.',
                'options' => [
                    ['Zu Chongzhi', true],
                    ['Liu Hui', false],
                    ['Ptolemy', false],
                    ['Archimedes', false],
                ],
            ],
            [
                'name' => '[Board S1] What value of π did Brahmagupta (628 CE) suggest for its algebraic elegance?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.2: √10 ≈ 3.1622.',
                'options' => [
                    ['√10 ≈ 3.1622', true],
                    ['22/7', false],
                    ['377/120', false],
                    ['3.1416', false],
                ],
            ],
            [
                'name' => '[Board S1] Who first used the Greek symbol π in 1706 to denote the C/D ratio?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.2 (p. 123): Welsh mathematician William Jones (popularised by Leonhard Euler).',
                'options' => [
                    ['William Jones', true],
                    ['Leonhard Euler', false],
                    ['Johann Lambert', false],
                    ['Archimedes', false],
                ],
            ],
            [
                'name' => '[Board S1] On which date is Pi Approximation Day celebrated in India?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Fun Fact (p. 124–125): 22 July (written 22-7, corresponding to π ≈ 22/7).',
                'options' => [
                    ['22 July', true],
                    ['14 March', false],
                    ['22 December', false],
                    ['14 April', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the arc length of a quarter circle of radius r (Fig. 6.9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.4: 2πr ÷ 4 = πr/2.',
                'options' => [
                    ['πr/2', true],
                    ['πr', false],
                    ['2πr', false],
                    ['πr²/4', false],
                ],
            ],
            [
                'name' => '[Board S1] The perimeter of a circle is 44 cm. What is its radius (Ex Set 6.1 Q1, use π = 22/7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × (22/7) × r = 44 ⇒ r = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['14 cm', false],
                    ['3.5 cm', false],
                    ['22 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] The ratio of the perimeters of two circles is 5 : 4. What is the ratio of their radii (Ex Set 6.1 Q8)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Since C = 2πr, C₁ : C₂ = r₁ : r₂ = 5 : 4.',
                'options' => [
                    ['5 : 4', true],
                    ['25 : 16', false],
                    ['4 : 5', false],
                    ['√5 : 2', false],
                ],
            ],
            [
                'name' => '[Board S1] A median of a triangle divides it into two triangles with (Theorem p. 133):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Theorem (p. 133): Equal area (both have equal base a and equal height h).',
                'options' => [
                    ['Equal area', true],
                    ['Always congruent shapes', false],
                    ['Equal perimeters always', false],
                    ['Area in the ratio 2 : 1', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the semi-perimeter s of a triangle with sides a, b, c in Heron’s formula?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.8.1: s = (a + b + c) / 2.',
                'options' => [
                    ['(a + b + c) / 2', true],
                    ['a + b + c', false],
                    ['(a + b + c) / 3', false],
                    ['abc / 2', false],
                ],
            ],
            [
                'name' => '[Board S1] Which formula gives the area of △ABC in terms of its sides a, b, c and circumradius R (Fig. 6.26)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 136: Area = abc / (4R).',
                'options' => [
                    ['abc / (4R)', true],
                    ['r(a + b + c) / 2', false],
                    ['abc / R', false],
                    ['(a + b + c) / (4R)', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the ratio P² : A for ALL squares of any side length a (Section 6.10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'P = 4a, A = a² ⇒ P² : A = 16a² : a² = 16 : 1.',
                'options' => [
                    ['16 : 1', true],
                    ['4 : 1', false],
                    ['8 : 1', false],
                    ['1 : 16', false],
                ],
            ],
            [
                'name' => '[Board S1] Which ancient Egyptian approximation for the area of a circle of diameter d is given on p. 144?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.10: A ≈ (8d/9)² = (256/81)r².',
                'options' => [
                    ['(8d/9)²', true],
                    ['C² / 12', false],
                    ['(22/7)d²', false],
                    ['3d²/4', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the area of a sector of a circle of radius r and central angle θ° (Section 6.10.1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 147: πr² × (θ° / 360°).',
                'options' => [
                    ['πr² × (θ° / 360°)', true],
                    ['2πr × (θ° / 360°)', false],
                    ['πr² × (θ° / 180°)', false],
                    ['πr × (θ° / 360°)', false],
                ],
            ],
            [
                'name' => '[Board S1] Which formula is a special case of Brahmagupta’s formula √[(s−a)(s−b)(s−c)(s−d)] when d = 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 140: Putting d = 0 gives √[s(s−a)(s−b)(s−c)], which is Heron’s formula!',
                'options' => [
                    ['Heron’s formula', true],
                    ['Area of a trapezium', false],
                    ['Circumference of a circle', false],
                    ['Area of a sector', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The area of a 4-gon cannot be uniquely determined from its four side lengths alone. Reason (R): A rhombus of side 3 units can be flexed to have different areas such as 9, 8.01, and 5.41 sq. units.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Fig. 6.27).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): π is exactly equal to 22/7. Reason (R): π is an irrational number and cannot be written as a ratio of two integers.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (π ≈ 22/7, but π ≠ 22/7). R is true (Section 6.3).',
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
                'name' => '[Board S1] Calculate the arc length of a circle of radius 3.5 cm and central angle 60° (Ex Set 6.1 Q3i, π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 × (22/7) × 3.5 × (60/360) = 22 × (1/6) = 11/3 cm ≈ 3.67 cm.',
                'options' => [
                    ['11/3 cm (≈ 3.67 cm)', true],
                    ['22/3 cm (≈ 7.33 cm)', false],
                    ['7/3 cm (≈ 2.33 cm)', false],
                    ['11 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the area of a sector of radius 7 cm with sector angle 60° (Ex Set 6.3 Q1, π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(22/7) × 49 × (60/360) = 154/6 = 77/3 cm² ≈ 25.67 cm².',
                'options' => [
                    ['77/3 cm² (≈ 25.67 cm²)', true],
                    ['154 cm²', false],
                    ['77 cm²', false],
                    ['11/3 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the area of a quadrant of a circle whose circumference is 44 cm (Ex Set 6.3 Q2, π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r = 7 cm. Area of quadrant = (1/4) × (22/7) × 49 = 77/2 = 38.5 cm².',
                'options' => [
                    ['38.5 cm²', true],
                    ['77 cm²', false],
                    ['154 cm²', false],
                    ['19.25 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] One diagonal of a rhombus is twice the other. If its area is 128 cm², find the shorter diagonal (Ex Set 6.2 Q5).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/2) × d × 2d = 128 ⇒ d² = 128 ⇒ d = √128 = 8√2 cm.',
                'options' => [
                    ['8√2 cm', true],
                    ['8 cm', false],
                    ['16 cm', false],
                    ['4√2 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] In Fig. 6.31 (Ex Set 6.2 Q1), rectangle ABCD has length 10 cm and width 8 cm, and E lies on BC. Find the area of △ADE.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Base AD = 10 cm, height = 8 cm ⇒ Area = (1/2) × 10 × 8 = 40 cm².',
                'options' => [
                    ['40 cm²', true],
                    ['80 cm²', false],
                    ['20 cm²', false],
                    ['36 cm²', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Find the perimeter of a sector of a circle of radius 14 cm and sector angle 75° (Ex Set 6.1 Q4, π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Arc length = 2 × (22/7) × 14 × (75/360) = 88 × (5/24) = 55/3 cm. Perimeter = 28 + 55/3 = 139/3 cm ≈ 46.33 cm.',
                'options' => [
                    ['139/3 cm (≈ 46.33 cm)', true],
                    ['55/3 cm (≈ 18.33 cm)', false],
                    ['42 cm', false],
                    ['111/3 cm (37 cm)', false],
                ],
            ],
            [
                'name' => '[Board S1] The length of the minute hand of a clock is 7 cm. Find the area swept by it in 10 minutes (Ex Set 6.3 Q3, π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Angle in 10 min = (10/60) × 360° = 60°. Area = (22/7) × 49 × (60/360) = 77/3 cm² ≈ 25.67 cm².',
                'options' => [
                    ['77/3 cm² (≈ 25.67 cm²)', true],
                    ['77/6 cm² (≈ 12.83 cm²)', false],
                    ['154/3 cm² (≈ 51.33 cm²)', false],
                    ['77 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the area of a triangle with sides 8 cm, 11 cm, and perimeter 32 cm (Ex Set 6.2 Q3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Third side = 32 − 19 = 13 cm. s = 16. Area = √[16(8)(5)(3)] = √1920 = 8√30 cm².',
                'options' => [
                    ['8√30 cm²', true],
                    ['4√30 cm²', false],
                    ['16√30 cm²', false],
                    ['8√15 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] An isosceles triangle has perimeter 40 cm and equal sides 15 cm each. Find its area (End-of-Chapter Ex Q2).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Base = 10 cm. Half-base = 5 cm. Height = √(15² − 5²) = √200 = 10√2 cm. Area = (1/2) × 10 × 10√2 = 50√2 cm².',
                'options' => [
                    ['50√2 cm²', true],
                    ['100√2 cm²', false],
                    ['25√2 cm²', false],
                    ['75 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] An isosceles triangle has base 10 cm and area 60 cm². Find the length of each equal side (End-of-Chapter Ex Q3).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1/2) × 10 × h = 60 ⇒ h = 12 cm. Equal side = √(5² + 12²) = 13 cm.',
                'options' => [
                    ['13 cm', true],
                    ['12 cm', false],
                    ['15 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] The area of a right-angled triangle is 54 cm² and one leg is 12 cm. Find its perimeter (End-of-Chapter Ex Q4).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1/2) × 12 × b = 54 ⇒ b = 9 cm. Hypotenuse = √(12² + 9²) = 15 cm. Perimeter = 12 + 9 + 15 = 36 cm.',
                'options' => [
                    ['36 cm', true],
                    ['27 cm', false],
                    ['30 cm', false],
                    ['40 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] The parallel sides of a trapezium are 40 cm and 20 cm, and each non-parallel side is 26 cm. Find its area (Ex Set 6.2 Q2).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Horizontal offset on each side = (40 − 20)/2 = 10 cm. Height = √(26² − 10²) = √576 = 24 cm. Area = (1/2)(40 + 20) × 24 = 720 cm².',
                'options' => [
                    ['720 cm²', true],
                    ['600 cm²', false],
                    ['780 cm²', false],
                    ['1440 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] The sides of a triangular plot are in the ratio 3 : 5 : 7 and its perimeter is 300 m. Find its area (Ex Set 6.2 Q4).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sides are 60 m, 100 m, 140 m. s = 150 m. Area = √[150(90)(50)(10)] = √6750000 = 1500√3 m².',
                'options' => [
                    ['1500√3 m²', true],
                    ['1500 m²', false],
                    ['3000√3 m²', false],
                    ['750√3 m²', false],
                ],
            ],
            [
                'name' => '[Board S1] A chord of a circle of radius 15 cm subtends 60° at the centre. Find the areas of the corresponding minor and major segments (Ex Set 6.3 Q5, π = 3.14, √3 = 1.73).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Minor sector = 3.14 × 225 × (1/6) = 117.75 cm². Equilateral △ = (1.73/4) × 225 = 97.3125 cm². Minor segment = 117.75 − 97.3125 = 20.4375 cm². Circle area = 706.5 cm² ⇒ major segment = 686.0625 cm².',
                'options' => [
                    ['20.4375 cm² and 686.0625 cm²', true],
                    ['117.75 cm² and 588.75 cm²', false],
                    ['97.3125 cm² and 609.1875 cm²', false],
                    ['20.4375 cm² and 706.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] In Baudhāyana’s construction for squaring a rectangle of sides a and b (a > b, Fig. 6.30), HP² = HK² − BH². Which algebraic identity does this prove?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'HK = (a + b)/2 and BH = (a − b)/2 ⇒ HP² = ((a + b)/2)² − ((a − b)/2)² = ab.',
                'options' => [
                    ['((a + b)/2)² − ((a − b)/2)² = ab', true],
                    ['(a + b)² + (a − b)² = 2(a² + b²)', false],
                    ['(a + b)(a − b) = a² − b²', false],
                    ['a² + b² = c²', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (400 m Athletics Track, Fig. 6.11): A standard 400 m track has two straights of 84.39 m each, inner semicircle radius 36.5 m, and lane width 1.22 m. What is the difference in total distance (stagger) between lane 2 and lane 1 for one full lap (π = 3.1416)?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Both straight stretches are equal. Difference in circumference = 2π(r + 1.22) − 2πr = 2π × 1.22 = 2 × 3.1416 × 1.22 ≈ 7.67 m.',
                'options' => [
                    ['2π × 1.22 ≈ 7.67 m', true],
                    ['π × 1.22 ≈ 3.83 m', false],
                    ['1.22 m', false],
                    ['4π × 1.22 ≈ 15.33 m', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Equal Arc Lengths Paradox, Example 2 Fig. 6.13): Two paths connect P and Q — Path a is one semicircle of radius a′, while Path b + c + d consists of three semicircles whose diameters sum to PQ. Which path is longer?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '2b′ + 2c′ + 2d′ = 2a′ ⇒ b′ + c′ + d′ = a′ ⇒ π(b′ + c′ + d′) = πa′. Both paths have equal length!',
                'options' => [
                    ['Both paths have equal length', true],
                    ['Path a is longer', false],
                    ['Path b + c + d is longer', false],
                    ['Cannot be determined without numbers', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Two Overlapping Circles, Example 1 Fig. 6.12): Two congruent circles of radius r each pass through the centre of the other. Find the total outer perimeter (red arcs) in terms of r.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '∠CAD = ∠CBD = 120°, so each inner dotted arc is 1/3 of a circle. Each outer red arc is 2/3 of a circle. Total = 2 × (2/3) × 2πr = (8/3)πr.',
                'options' => [
                    ['(8/3)πr', true],
                    ['(4/3)πr', false],
                    ['4πr', false],
                    ['2πr', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Measuring Space: Perimeter and Area, Board Set-1', $questionsData);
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
