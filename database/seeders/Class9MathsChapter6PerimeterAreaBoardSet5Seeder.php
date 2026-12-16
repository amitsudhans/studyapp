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

class Class9MathsChapter6PerimeterAreaBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 6: Measuring Space: Perimeter and Area.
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
                'name' => '[Board S5] What is the perimeter of an equilateral triangle of side 11 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 × 11 = 33 cm.',
                'options' => [
                    ['33 cm', true],
                    ['22 cm', false],
                    ['44 cm', false],
                    ['121 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] In the 4 × 100 m relay race (Fig. 6.1), what is the distance between starting points of adjacent lanes called?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 118: Stagger.',
                'options' => [
                    ['Stagger', true],
                    ['Arc', false],
                    ['Segment', false],
                    ['Chord', false],
                ],
            ],
            [
                'name' => '[Board S5] Which fraction is closest to π among the following (p. 122)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Zu Chongzhi’s 355/113 ≈ 3.1415929 is accurate to 6 decimal places.',
                'options' => [
                    ['355/113', true],
                    ['22/7', false],
                    ['377/120', false],
                    ['25/8', false],
                ],
            ],
            [
                'name' => '[Board S5] Who discovered the infinite series π/4 = 1 − 1/3 + 1/5 − 1/7 + … (p. 122)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Mādhava of Sangamagrāma.',
                'options' => [
                    ['Mādhava of Sangamagrāma', true],
                    ['Archimedes', false],
                    ['Ptolemy', false],
                    ['Heron', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following correctly compares π and 22/7 (p. 124)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'π ≈ 22/7 and π ≠ 22/7 (close but not equal).',
                'options' => [
                    ['π ≈ 22/7 and π ≠ 22/7', true],
                    ['π = 22/7 exactly', false],
                    ['π > 22/7', false],
                    ['π = 3.14 exactly', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the arc length of a circle of radius r subtending θ° at the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.4: 2πr × (θ° / 360°).',
                'options' => [
                    ['2πr × (θ° / 360°)', true],
                    ['πr² × (θ° / 360°)', false],
                    ['2πr × (θ° / 180°)', false],
                    ['πr × (θ° / 360°)', false],
                ],
            ],
            [
                'name' => '[Board S5] What fraction of a circle’s area is a sector with central angle 120°?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '120° / 360° = 1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/4', false],
                    ['1/6', false],
                    ['2/3', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the area of a sector with central angle 180° and radius r?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '180° / 360° = 1/2 ⇒ (1/2)πr².',
                'options' => [
                    ['(1/2)πr²', true],
                    ['(1/4)πr²', false],
                    ['πr²', false],
                    ['πr', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the area of a rhombus whose diagonals are 8 cm and 12 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2) × 8 × 12 = 48 cm².',
                'options' => [
                    ['48 cm²', true],
                    ['96 cm²', false],
                    ['20 cm²', false],
                    ['40 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the height of an equilateral triangle of side 6 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = (√3/2) × 6 = 3√3 cm.',
                'options' => [
                    ['3√3 cm', true],
                    ['6√3 cm', false],
                    ['3 cm', false],
                    ['9√3 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the area of a right-angled triangle with legs 9 cm and 40 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2) × 9 × 40 = 180 cm².',
                'options' => [
                    ['180 cm²', true],
                    ['360 cm²', false],
                    ['49 cm²', false],
                    ['200 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the area of a circle whose area in m² is numerically equal to its circumference in m (r > 0)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'πr² = 2πr ⇒ r = 2 m.',
                'options' => [
                    ['4π m² (r = 2 m)', true],
                    ['π m² (r = 1 m)', false],
                    ['9π m² (r = 3 m)', false],
                    ['2π m²', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the area of a square whose perimeter is 20 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Side = 5 cm ⇒ Area = 25 cm².',
                'options' => [
                    ['25 cm²', true],
                    ['20 cm²', false],
                    ['100 cm²', false],
                    ['16 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] If two circles have radii in the ratio 2 : 3, what is the ratio of their areas?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area ratio = 2² : 3² = 4 : 9.',
                'options' => [
                    ['4 : 9', true],
                    ['2 : 3', false],
                    ['8 : 27', false],
                    ['9 : 4', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 6.22, AD is a median of △ABC with BC = 2a and height h. What is the area of △ABD?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 133: (1/2) × a × h = ah / 2.',
                'options' => [
                    ['ah / 2', true],
                    ['ah', false],
                    ['2ah', false],
                    ['ah / 4', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the area of a triangle with sides 6 cm, 8 cm, and 10 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Right triangle: (1/2) × 6 × 8 = 24 cm².',
                'options' => [
                    ['24 cm²', true],
                    ['48 cm²', false],
                    ['30 cm²', false],
                    ['40 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] What does the phrase "to square a rectangle" mean in Baudhāyana’s Śhulbasūtra (Section 6.9)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 140: Construct a square equal in area to the given rectangle.',
                'options' => [
                    ['Construct a square equal in area to the rectangle', true],
                    ['Double the perimeter of the rectangle', false],
                    ['Cut the rectangle into 4 squares', false],
                    ['Multiply its area by itself', false],
                ],
            ],
            [
                'name' => '[Board S5] Which identity is a generalisation of (a + b)² = a² + 2ab + b² (p. 139)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 139: (a + b + c)² = a² + b² + c² + 2ab + 2bc + 2ca (put c = 0 to recover (a + b)²).',
                'options' => [
                    ['(a + b + c)² = a² + b² + c² + 2ab + 2bc + 2ca', true],
                    ['(a − b)² = a² − 2ab + b²', false],
                    ['a² − b² = (a + b)(a − b)', false],
                    ['a² + b² = c²', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): In a circle, the area of a minor sector of angle θ° is proportional to θ. Reason (R): By rotational symmetry, equal central angles enclose equal sector areas.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains the sector area formula (Section 6.10.1).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): Every cyclic quadrilateral has the same area if its four side lengths are fixed. Reason (R): Brahmagupta’s formula gives area = √[(s − a)(s − b)(s − c)(s − d)] uniquely from a, b, c, d.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 6.8.1).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Find the area of a semicircle of diameter 28 cm (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r = 14 cm. Area = (1/2) × (22/7) × 196 = 308 cm².',
                'options' => [
                    ['308 cm²', true],
                    ['616 cm²', false],
                    ['154 cm²', false],
                    ['44 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the perimeter of a semicircular protractor of diameter 14 cm (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'πr + 2r = 22 + 14 = 36 cm.',
                'options' => [
                    ['36 cm', true],
                    ['22 cm', false],
                    ['44 cm', false],
                    ['29 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the area of a triangle with sides 9 cm, 12 cm, and 15 cm.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '9² + 12² = 225 = 15² ⇒ right triangle. Area = (1/2) × 9 × 12 = 54 cm².',
                'options' => [
                    ['54 cm²', true],
                    ['108 cm²', false],
                    ['60 cm²', false],
                    ['45 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the arc length of a sector of radius 10.5 cm and central angle 120° (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 × (22/7) × 10.5 × (1/3) = 2 × 22 × 1.5 × (1/3) = 22 cm.',
                'options' => [
                    ['22 cm', true],
                    ['44 cm', false],
                    ['11 cm', false],
                    ['33 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A trapezium has parallel sides 15 cm and 25 cm, and height 10 cm. Find its area.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/2)(15 + 25) × 10 = 20 × 10 = 200 cm².',
                'options' => [
                    ['200 cm²', true],
                    ['400 cm²', false],
                    ['150 cm²', false],
                    ['250 cm²', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Find the area of a sector of radius 14 cm and central angle 90° (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1/4) × (22/7) × 196 = 154 cm².',
                'options' => [
                    ['154 cm²', true],
                    ['77 cm²', false],
                    ['308 cm²', false],
                    ['616 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the area of a circle whose circumference is 88 cm (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2 × (22/7) × r = 88 ⇒ r = 14 cm. Area = (22/7) × 196 = 616 cm².',
                'options' => [
                    ['616 cm²', true],
                    ['308 cm²', false],
                    ['154 cm²', false],
                    ['1232 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] An equilateral triangle has area 16√3 cm². Find its perimeter.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(√3/4)a² = 16√3 ⇒ a² = 64 ⇒ a = 8 cm. Perimeter = 3 × 8 = 24 cm.',
                'options' => [
                    ['24 cm', true],
                    ['16 cm', false],
                    ['32 cm', false],
                    ['12 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Two concentric circles have radii 21 cm and 14 cm. Find the area of the ring between them (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'π(21² − 14²) = (22/7)(441 − 196) = (22/7) × 245 = 22 × 35 = 770 cm².',
                'options' => [
                    ['770 cm²', true],
                    ['616 cm²', false],
                    ['1386 cm²', false],
                    ['385 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A rhombus has perimeter 40 cm and one diagonal 12 cm. Find its area.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Side = 10 cm, half-diagonal = 6 cm ⇒ other half-diagonal = √(10² − 6²) = 8 cm ⇒ d₂ = 16 cm. Area = (1/2) × 12 × 16 = 96 cm².',
                'options' => [
                    ['96 cm²', true],
                    ['48 cm²', false],
                    ['192 cm²', false],
                    ['60 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the area of a triangle with sides 10 cm, 24 cm, and 26 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '10² + 24² = 676 = 26² ⇒ right triangle. Area = (1/2) × 10 × 24 = 120 cm².',
                'options' => [
                    ['120 cm²', true],
                    ['240 cm²', false],
                    ['130 cm²', false],
                    ['60 cm²', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A wheel of diameter 70 cm makes 500 revolutions. How far does it travel in kilometres (π = 22/7)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'C = (22/7) × 70 = 220 cm = 2.2 m. Distance = 500 × 2.2 = 1100 m = 1.1 km.',
                'options' => [
                    ['1.1 km', true],
                    ['2.2 km', false],
                    ['0.55 km', false],
                    ['11 km', false],
                ],
            ],
            [
                'name' => '[Board S5] A cyclic quadrilateral has sides 10, 10, 10, and 22 (an isosceles trapezium). Find its area using Brahmagupta’s formula.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 's = (10 + 10 + 10 + 22)/2 = 26. Area = √[16 × 16 × 16 × 4] = 16 × 8 = 128 sq. units.',
                'options' => [
                    ['128 sq. units', true],
                    ['160 sq. units', false],
                    ['96 sq. units', false],
                    ['256 sq. units', false],
                ],
            ],
            [
                'name' => '[Board S5] In a circle of radius 21 cm, an arc subtends 60° at the centre. Find: (i) arc length, and (ii) area of the sector (π = 22/7).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Arc length = 2 × (22/7) × 21 × (1/6) = 22 cm. Sector area = (22/7) × 441 × (1/6) = 231 cm².',
                'options' => [
                    ['Arc length = 22 cm, Sector area = 231 cm²', true],
                    ['Arc length = 44 cm, Sector area = 462 cm²', false],
                    ['Arc length = 22 cm, Sector area = 462 cm²', false],
                    ['Arc length = 11 cm, Sector area = 231 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] In Fig. 6.34 (Ex Set 6.2 Q11), D is the midpoint of AB in △ABC, P is on BC, and CQ ∥ PD. Why is Area(△BPQ) = (1/2) Area(△ABC)?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Since CQ ∥ PD, △PDC and △PDQ lie on the same base PD between the same parallels, so Area(△PDC) = Area(△PDQ). Adding Area(△BPD) gives Area(△BPQ) = Area(△BCD) = (1/2) Area(△ABC) since CD is a median.',
                'options' => [
                    ['Area(△PDC) = Area(△PDQ) because CQ ∥ PD, so Area(△BPQ) = Area(△BCD) = (1/2) Area(△ABC)', true],
                    ['Because Q is always the midpoint of AB', false],
                    ['Because P is always the midpoint of BC', false],
                    ['Because △BPQ is similar to △ABC', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Archimedes’s Inscribed & Circumscribed Hexagons, Fig. 6.7): For a circle of radius r = 1, the inscribed regular hexagon has perimeter 6 and the circumscribed regular hexagon has perimeter 4√3. Dividing by diameter d = 2, what bounds on π follow?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '6/2 < π < 4√3/2 ⇒ 3 < π < 2√3 (≈ 3.46).',
                'options' => [
                    ['3 < π < 2√3', true],
                    ['6 < π < 4√3', false],
                    ['3 < π < 4', false],
                    ['2 < π < 3', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Concentric Rings & Square Formula): If the outer circle has radius 10 cm and inner circle has radius 6 cm, find the area of the ring in terms of π.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'π(10² − 6²) = π(100 − 36) = 64π cm².',
                'options' => [
                    ['64π cm²', true],
                    ['16π cm²', false],
                    ['136π cm²', false],
                    ['4π cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Fitting Congruent Circles in a Rectangle, Ex Q18): Suppose 50 identical circles of radius r are lined up in a single row inside a rectangle of length 100r and width 2r. What fraction of the rectangle’s area is covered by the circles?',
                'description' => $secE,
                'marks' => 4,
                'solution' => '50πr² / (100r × 2r) = 50πr² / 200r² = π/4 (independent of the number of circles!).',
                'options' => [
                    ['π / 4', true],
                    ['π / 2', false],
                    ['π / 50', false],
                    ['50π / 100', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Measuring Space: Perimeter and Area, Board Set-5', $questionsData);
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
