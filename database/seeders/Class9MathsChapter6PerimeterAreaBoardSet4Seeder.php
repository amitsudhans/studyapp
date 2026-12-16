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

class Class9MathsChapter6PerimeterAreaBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 6: Measuring Space: Perimeter and Area.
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
                'name' => '[Board S4] What is the perimeter of a square of side 9 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 9 = 36 cm.',
                'options' => [
                    ['36 cm', true],
                    ['81 cm', false],
                    ['18 cm', false],
                    ['27 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the perimeter of a rectangle of length 12 cm and breadth 7 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(12 + 7) = 38 cm.',
                'options' => [
                    ['38 cm', true],
                    ['19 cm', false],
                    ['84 cm', false],
                    ['31 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] If the side of a square is doubled, its perimeter becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.1 (Fig. 6.4): It doubles (4(2a) = 2 × 4a).',
                'options' => [
                    ['Double', true],
                    ['Four times', false],
                    ['Half', false],
                    ['Unchanged', false],
                ],
            ],
            [
                'name' => '[Board S4] If the side of a square is doubled, its area becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2a)² = 4a² (four times).',
                'options' => [
                    ['Four times', true],
                    ['Double', false],
                    ['Eight times', false],
                    ['Half', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the circumference of a circle of diameter 21 cm (π = 22/7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'πd = (22/7) × 21 = 66 cm.',
                'options' => [
                    ['66 cm', true],
                    ['132 cm', false],
                    ['33 cm', false],
                    ['44 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the area of a circle of diameter 14 cm (π = 22/7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 7 cm ⇒ (22/7) × 49 = 154 cm².',
                'options' => [
                    ['154 cm²', true],
                    ['616 cm²', false],
                    ['44 cm²', false],
                    ['77 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] In the 400 m track (Fig. 6.11), what is the length of each straight section?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.4 (p. 127): 84.39 m each.',
                'options' => [
                    ['84.39 m', true],
                    ['100 m', false],
                    ['36.5 m', false],
                    ['1.22 m', false],
                ],
            ],
            [
                'name' => '[Board S4] In the 400 m track (Fig. 6.11), what is the width of each lane?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.4 (p. 127): 1.22 m.',
                'options' => [
                    ['1.22 m', true],
                    ['0.3 m', false],
                    ['2.44 m', false],
                    ['1.5 m', false],
                ],
            ],
            [
                'name' => '[Board S4] In a clock, what angle does the minute hand sweep in 15 minutes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(15/60) × 360° = 90°.',
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['120°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S4] In a circle, what is the perimeter of a quadrant of radius r?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Two radii + quarter arc = 2r + πr/2.',
                'options' => [
                    ['2r + πr/2', true],
                    ['πr/2', false],
                    ['r + πr/2', false],
                    ['2r + πr', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the area of a right-angled triangle with hypotenuse 13 cm and one leg 5 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Other leg = √(13² − 5²) = 12 cm. Area = (1/2) × 5 × 12 = 30 cm².',
                'options' => [
                    ['30 cm²', true],
                    ['60 cm²', false],
                    ['32.5 cm²', false],
                    ['25 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the area of an equilateral triangle of side 4 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(√3/4) × 4² = 4√3 cm².',
                'options' => [
                    ['4√3 cm²', true],
                    ['8√3 cm²', false],
                    ['16√3 cm²', false],
                    ['2√3 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the semi-perimeter of a cyclic quadrilateral with sides 5, 7, 9, and 11?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 's = (5 + 7 + 9 + 11) / 2 = 32 / 2 = 16.',
                'options' => [
                    ['16', true],
                    ['32', false],
                    ['8', false],
                    ['15', false],
                ],
            ],
            [
                'name' => '[Board S4] In what year did Brahmagupta discover the formula for the area of a cyclic 4-gon?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.8.1 (p. 137): 628 CE.',
                'options' => [
                    ['628 CE', true],
                    ['499 CE', false],
                    ['800 BCE', false],
                    ['250 BCE', false],
                ],
            ],
            [
                'name' => '[Board S4] In the Pythagorean identity a² + b² = c², setting a = b gives which special case for isosceles right triangles (p. 139)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'c² = 2a² ⇒ c = a√2.',
                'options' => [
                    ['c = a√2', true],
                    ['c = 2a', false],
                    ['c = a√3', false],
                    ['c = a', false],
                ],
            ],
            [
                'name' => '[Board S4] If a = 4 and b = 5 in a triangle with area 10 and base 5, what is its height?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2) × 5 × h = 10 ⇒ h = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['5', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the area of a parallelogram with base 14 cm and height 6 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '14 × 6 = 84 cm².',
                'options' => [
                    ['84 cm²', true],
                    ['42 cm²', false],
                    ['40 cm²', false],
                    ['20 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the area of a circle whose circumference is 2πr?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'πr².',
                'options' => [
                    ['πr²', true],
                    ['2πr²', false],
                    ['πr', false],
                    ['4πr²', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): An equilateral triangle of any size has P² : A = 36 : √3. Reason (R): For similar shapes, scaling all lengths by k multiplies perimeter by k (so P² by k²) and area by k².',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R explains why P² : A is scale-invariant (Section 6.10).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S4] Assertion (A): Heron’s formula can only be used for right-angled triangles. Reason (R): Heron’s formula computes area from the three side lengths a, b, c via s = (a + b + c)/2.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (Heron’s formula works for ALL triangles). R is true.',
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
                'name' => '[Board S4] Find the area of a sector of radius 21 cm and central angle 120° (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(22/7) × 21 × 21 × (120/360) = 22 × 3 × 21 × (1/3) = 462 cm².',
                'options' => [
                    ['462 cm²', true],
                    ['231 cm²', false],
                    ['924 cm²', false],
                    ['154 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the arc length of a circle of radius 21 cm and central angle 60° (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 × (22/7) × 21 × (60/360) = 132 × (1/6) = 22 cm.',
                'options' => [
                    ['22 cm', true],
                    ['44 cm', false],
                    ['11 cm', false],
                    ['66 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A triangle has sides 13 cm, 14 cm, and 15 cm. Find its semi-perimeter and area using Heron’s formula.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 's = 21 cm. Area = √[21(8)(7)(6)] = √7056 = 84 cm².',
                'options' => [
                    ['s = 21 cm, Area = 84 cm²', true],
                    ['s = 21 cm, Area = 42 cm²', false],
                    ['s = 42 cm, Area = 84 cm²', false],
                    ['s = 21 cm, Area = 90 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the area of a cyclic quadrilateral with sides 6, 8, 6, 8 (a rectangle).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 's = 14 ⇒ √[(8)(6)(8)(6)] = 48 sq. units.',
                'options' => [
                    ['48 sq. units', true],
                    ['28 sq. units', false],
                    ['36 sq. units', false],
                    ['96 sq. units', false],
                ],
            ],
            [
                'name' => '[Board S4] If the ratio of the areas of two circles is 9 : 16, find the ratio of their circumferences.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r₁ : r₂ = √9 : √16 = 3 : 4 ⇒ C₁ : C₂ = 3 : 4.',
                'options' => [
                    ['3 : 4', true],
                    ['9 : 16', false],
                    ['81 : 256', false],
                    ['4 : 3', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] A minute hand of a clock is 14 cm long. Find the area swept by it in 15 minutes (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '15 min = 90° (quarter circle). Area = (1/4) × (22/7) × 196 = 154 cm².',
                'options' => [
                    ['154 cm²', true],
                    ['77 cm²', false],
                    ['308 cm²', false],
                    ['616 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] A triangular park has sides 50 m, 80 m, and 120 m. Find its area using Heron’s formula.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 's = 125 m. Area = √[125(75)(45)(5)] = √2109375 = 375√15 m².',
                'options' => [
                    ['375√15 m²', true],
                    ['375√5 m²', false],
                    ['750√15 m²', false],
                    ['125√15 m²', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the area of a cyclic quadrilateral with sides 5, 5, 12, 12 using Brahmagupta’s formula.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 's = 17. Area = √[12 × 12 × 5 × 5] = 12 × 5 = 60 sq. units.',
                'options' => [
                    ['60 sq. units', true],
                    ['30 sq. units', false],
                    ['65 sq. units', false],
                    ['120 sq. units', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 6.42, a trapezium has parallel sides 12 cm and 20 cm, and area 128 cm². Find its height h.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1/2)(12 + 20) × h = 128 ⇒ 16h = 128 ⇒ h = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['4 cm', false],
                    ['16 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A circle is inscribed in a right-angled triangle of sides 3, 4, and 5 cm. Using Area = r(a + b + c)/2 (Fig. 6.26), find the inradius r.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Area = 6. 6 = r(3 + 4 + 5)/2 = 6r ⇒ r = 1 cm.',
                'options' => [
                    ['1 cm', true],
                    ['2 cm', false],
                    ['1.5 cm', false],
                    ['2.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A circle circumscribes a right-angled triangle of sides 3, 4, and 5 cm. Using Area = abc/(4R) (Fig. 6.26), find the circumradius R.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '6 = (3 × 4 × 5)/(4R) = 60/(4R) = 15/R ⇒ R = 2.5 cm.',
                'options' => [
                    ['2.5 cm', true],
                    ['5 cm', false],
                    ['1 cm', false],
                    ['3 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Verify Brahmagupta’s formula for an isosceles trapezium with parallel sides 2a, 2b (b > a) and non-parallel sides c (Example 7 Fig. 6.29). What expression does it simplify to?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 's = a + b + c. Factors: (c+b−a)(c+a−b)(a+b)(a+b) ⇒ (a + b)√[c² − (b − a)²] = (a + b)h.',
                'options' => [
                    ['(a + b)√[c² − (b − a)²]', true],
                    ['(a + b)√[c² + (b − a)²]', false],
                    ['(1/2)(a + b)√(c² − b²)', false],
                    ['2(a + b)√(c² − a²)', false],
                ],
            ],
            [
                'name' => '[Board S4] In Fig. 6.54 (End-of-Chapter Ex Q26), three triangles of areas A, B, and C lie inside a rectangle with C on the right side. By the formula given in the text, what is the area of the rectangle?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'End-of-Chapter Ex Q26: Area of rectangle = 2(A + C)(B + C) / C.',
                'options' => [
                    ['2(A + C)(B + C) / C', true],
                    ['(A + B + C) / 2', false],
                    ['2(A + B) / C', false],
                    ['(A + C)(B + C) / (2C)', false],
                ],
            ],
            [
                'name' => '[Board S4] A chord of a circle of radius 14 cm subtends 90° at the centre. Find the area of the minor segment (π = 22/7).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sector area = (22/7) × 196 × (1/4) = 154 cm². Triangle area = (1/2) × 14 × 14 = 98 cm². Minor segment = 154 − 98 = 56 cm².',
                'options' => [
                    ['56 cm²', true],
                    ['154 cm²', false],
                    ['98 cm²', false],
                    ['252 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] A rectangular field of dimensions 16 m × 9 m is to be "squared" using Baudhāyana’s method (Section 6.9). Find the side of the square of equal area and the two values HK and BH used in the construction.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'HK = (16 + 9)/2 = 12.5 m; BH = (16 − 9)/2 = 3.5 m; side HP = √(12.5² − 3.5²) = √144 = 12 m (area = 144 m²).',
                'options' => [
                    ['Side = 12 m, HK = 12.5 m, BH = 3.5 m', true],
                    ['Side = 12.5 m, HK = 12 m, BH = 3.5 m', false],
                    ['Side = 12 m, HK = 16 m, BH = 9 m', false],
                    ['Side = 13 m, HK = 12.5 m, BH = 3.5 m', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Area of Regular Polygon & Circle, p. 145–146): Using Nīlakaṇṭha’s parallelogram rearrangement of circular slices (Fig. 6.37), what are the base and height of the limiting parallelogram for a circle of radius r?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Base = half the circumference = πr; height = radius r; area = πr × r = πr².',
                'options' => [
                    ['Base = πr, height = r', true],
                    ['Base = 2πr, height = r', false],
                    ['Base = πr, height = 2r', false],
                    ['Base = r, height = r', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Concentric Circular Path): A circular garden of radius 7 m is surrounded by a path of width 7 m. Find the area of the path (π = 22/7).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Outer radius R = 14 m, inner radius r = 7 m. Area = π(14² − 7²) = (22/7)(196 − 49) = (22/7) × 147 = 22 × 21 = 462 m².',
                'options' => [
                    ['462 m²', true],
                    ['616 m²', false],
                    ['154 m²', false],
                    ['308 m²', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Area Model of Algebraic Identity, Fig. 6.41): A square of side (a + b) is split into squares of areas a² and b² and two rectangles of area ab each. Which identity does this model represent?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'End-of-Chapter Ex Q1: (a + b)² = a² + 2ab + b².',
                'options' => [
                    ['(a + b)² = a² + 2ab + b²', true],
                    ['(a − b)² = a² − 2ab + b²', false],
                    ['a² − b² = (a + b)(a − b)', false],
                    ['(a + b + c)² = a² + b² + c² + 2ab + 2bc + 2ca', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Measuring Space: Perimeter and Area, Board Set-4', $questionsData);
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
