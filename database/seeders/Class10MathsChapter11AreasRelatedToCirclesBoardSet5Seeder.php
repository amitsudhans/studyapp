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

class Class10MathsChapter11AreasRelatedToCirclesBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 11: Areas Related to Circles.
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
                'name' => 'Chapter 11: Areas Related to Circles',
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
                'name' => '[Board S5] What is the area of a sector of a circle of radius 21 cm and angle 30°? (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/12)(1386) = 115.5 cm².',
                'options' => [
                    ['115.5 cm²', true],
                    ['231 cm²', false],
                    ['77 cm²', false],
                    ['154 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the arc length of a sector of radius 21 cm and angle 30°? (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/12)(132) = 11 cm.',
                'options' => [
                    ['11 cm', true],
                    ['22 cm', false],
                    ['33 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] The angle described by a clock\'s minute hand in 30 minutes is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '30 × 6° = 180°.',
                'options' => [
                    ['180°', true],
                    ['90°', false],
                    ['120°', false],
                    ['360°', false],
                ],
            ],
            [
                'name' => '[Board S5] The area of a circle whose diameter is 28 cm (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 14 cm → 616 cm².',
                'options' => [
                    ['616 cm²', true],
                    ['154 cm²', false],
                    ['308 cm²', false],
                    ['2464 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A circular plate has area 1386 cm². Its radius is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r² = 1386 × 7 / 22 = 441 → r = 21 cm.',
                'options' => [
                    ['21 cm', true],
                    ['14 cm', false],
                    ['28 cm', false],
                    ['18 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If the perimeter of a semicircle is 36 cm (π = 22/7), its radius is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r(22/7 + 2) = r(36/7) = 36 → r = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['14 cm', false],
                    ['3.5 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] The area of a sector is 1/12 of the area of the circle. Its central angle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360°/12 = 30°.',
                'options' => [
                    ['30°', true],
                    ['45°', false],
                    ['60°', false],
                    ['15°', false],
                ],
            ],
            [
                'name' => '[Board S5] If a minor sector has central angle 140°, the major sector has central angle:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360° − 140° = 220°.',
                'options' => [
                    ['220°', true],
                    ['40°', false],
                    ['210°', false],
                    ['230°', false],
                ],
            ],
            [
                'name' => '[Board S5] If the circumference of a circle is 66 cm (π = 22/7), its diameter is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'πd = 66 → d = 66 × 7 / 22 = 21 cm.',
                'options' => [
                    ['21 cm', true],
                    ['10.5 cm', false],
                    ['14 cm', false],
                    ['28 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] The area of a quadrant of a circle of radius 20 cm (π = 3.14) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/4)(1256) = 314 cm².',
                'options' => [
                    ['314 cm²', true],
                    ['628 cm²', false],
                    ['157 cm²', false],
                    ['1256 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the area of a sector with radius 8 cm and arc length 12 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2)(12)(8) = 48 cm².',
                'options' => [
                    ['48 cm²', true],
                    ['96 cm²', false],
                    ['24 cm²', false],
                    ['32 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] If the area of a circle is 100π cm², its circumference is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 10 cm → C = 20π cm.',
                'options' => [
                    ['20π cm', true],
                    ['10π cm', false],
                    ['50π cm', false],
                    ['40π cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If two circles have radii 9 cm and 12 cm, the radius of a circle whose area equals the sum of their areas is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'R = √(81 + 144) = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['21 cm', false],
                    ['18 cm', false],
                    ['14 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A circular disc of radius 7 cm is cut into 7 equal sectors (π = 22/7). The area of each sector is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '154/7 = 22 cm².',
                'options' => [
                    ['22 cm²', true],
                    ['44 cm²', false],
                    ['11 cm²', false],
                    ['77 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] If the radius of a circle is halved, the area of a sector (with the same central angle θ) becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area ∝ r², so halving r makes the area 1/4.',
                'options' => [
                    ['1/4 of original', true],
                    ['1/2 of original', false],
                    ['1/8 of original', false],
                    ['unchanged', false],
                ],
            ],
            [
                'name' => '[Board S5] The arc length of a 120° sector in a circle of radius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(120/360)(2πr) = 2πr/3.',
                'options' => [
                    ['2πr/3', true],
                    ['πr/3', false],
                    ['πr/2', false],
                    ['4πr/3', false],
                ],
            ],
            [
                'name' => '[Board S5] The area of a 120° sector in a circle of radius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(120/360)πr² = πr²/3.',
                'options' => [
                    ['πr²/3', true],
                    ['πr²/6', false],
                    ['2πr²/3', false],
                    ['πr²/4', false],
                ],
            ],
            [
                'name' => '[Board S5] In a circle of radius 10 cm, a sector has central angle 36°. Its arc length (π = 3.14) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/10)(62.8) = 6.28 cm.',
                'options' => [
                    ['6.28 cm', true],
                    ['3.14 cm', false],
                    ['12.56 cm', false],
                    ['31.4 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The area of a quadrant of radius r is πr²/4. Reason (R): A quadrant is a sector with central angle 90°.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and (90/360)πr² = πr²/4.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S5] Assertion (A): The perimeter of a sector equals its arc length l. Reason (R): A sector is bounded by two radii and an arc.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (perimeter = 2r + l, not just l). R is true.',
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
                'name' => '[Board S5] Find the area of a sector of radius 10 cm and central angle 72° (π = 3.14).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/5)(314) = 62.8 cm².',
                'options' => [
                    ['62.8 cm²', true],
                    ['31.4 cm²', false],
                    ['125.6 cm²', false],
                    ['78.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the length of an arc of a circle of radius 35 cm subtending 72° at the centre (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/5)(220) = 44 cm.',
                'options' => [
                    ['44 cm', true],
                    ['22 cm', false],
                    ['55 cm', false],
                    ['35 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A minute hand of length 10.5 cm sweeps through 10 minutes (π = 22/7). Find the area swept.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Angle = 60°. Area = (1/6)(22/7)(10.5)² = 57.75 cm².',
                'options' => [
                    ['57.75 cm²', true],
                    ['115.5 cm²', false],
                    ['38.5 cm²', false],
                    ['63.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the area of a quadrant of a circle whose area is 616 cm².',
                'description' => $secB,
                'marks' => 2,
                'solution' => '616/4 = 154 cm².',
                'options' => [
                    ['154 cm²', true],
                    ['77 cm²', false],
                    ['308 cm²', false],
                    ['124 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A sector has radius 14 cm and arc length 11 cm. Find its area and central angle (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = (1/2)(11)(14) = 77 cm². Circumference = 88 → θ = (11/88) × 360° = 45°.',
                'options' => [
                    ['Area = 77 cm², θ = 45°', true],
                    ['Area = 77 cm², θ = 60°', false],
                    ['Area = 154 cm², θ = 45°', false],
                    ['Area = 77 cm², θ = 90°', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Find the area of a circular ring between concentric circles of diameters 28 cm and 14 cm (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'R = 14, r = 7 → 616 − 154 = 462 cm².',
                'options' => [
                    ['462 cm²', true],
                    ['308 cm²', false],
                    ['1848 cm²', false],
                    ['231 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A chord of a circle of radius 14 cm subtends 60° at the centre. Find the area of the minor segment (π = 22/7, √3 = 1.73).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sector = 308/3 ≈ 102.67 cm². Triangle = 49 × 1.73 = 84.77 cm². Segment ≈ 17.90 cm².',
                'options' => [
                    ['17.90 cm²', true],
                    ['19.90 cm²', false],
                    ['15.90 cm²', false],
                    ['21.90 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A sector of radius 18 cm has central angle 100° (π = 3.14). Find its area.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(100/360)(3.14)(324) = 3.14 × 90 = 282.6 cm².',
                'options' => [
                    ['282.6 cm²', true],
                    ['262.6 cm²', false],
                    ['292.6 cm²', false],
                    ['314 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A wire in the shape of a circle of radius 28 cm is rebent into a square (π = 22/7). Find the area of the square.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Circumference = 176 cm. Side = 44 cm. Area = 44² = 1936 cm².',
                'options' => [
                    ['1936 cm²', true],
                    ['2464 cm²', false],
                    ['1764 cm²', false],
                    ['1600 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A circular pond of diameter 20 m has a 2 m wide footpath running around it (π = 3.14). Find the area of the footpath.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r = 10, R = 12 → 3.14(144 − 100) = 3.14 × 44 = 138.16 m².',
                'options' => [
                    ['138.16 m²', true],
                    ['128.16 m²', false],
                    ['148.16 m²', false],
                    ['157.00 m²', false],
                ],
            ],
            [
                'name' => '[Board S5] A sector of a circle of radius 7 cm has perimeter 25 cm (π = 22/7). Find its area.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l = 25 − 14 = 11 cm. Area = (1/2)(11)(7) = 38.5 cm².',
                'options' => [
                    ['38.5 cm²', true],
                    ['77 cm²', false],
                    ['19.25 cm²', false],
                    ['44 cm²', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A square of side 28 cm has a circle inscribed inside it (π = 22/7). Find the area outside the circle but inside the square.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Square = 784 cm². Circle (r = 14) = 616 cm². Shaded = 784 − 616 = 168 cm².',
                'options' => [
                    ['168 cm²', true],
                    ['154 cm²', false],
                    ['184 cm²', false],
                    ['196 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A car has two non-overlapping wipers, each of length 14 cm, sweeping through 90° (π = 22/7). Find the total area cleaned in one sweep.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '2 × (1/4)(616) = 308 cm².',
                'options' => [
                    ['308 cm²', true],
                    ['154 cm²', false],
                    ['616 cm²', false],
                    ['231 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A wheel of radius 35 cm travels 1.1 km (π = 22/7). How many complete revolutions does it make?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Circumference = 2 × (22/7)(0.35) = 2.2 m. Distance = 1100 m. Revolutions = 1100/2.2 = 500.',
                'options' => [
                    ['500', true],
                    ['400', false],
                    ['600', false],
                    ['1000', false],
                ],
            ],
            [
                'name' => '[Board S5] A pendulum of length 21 cm swings through 60° (π = 22/7). Find the arc length described and the area swept.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Arc = 22 cm. Area = (1/2)(22)(21) = 231 cm².',
                'options' => [
                    ['Arc = 22 cm, area = 231 cm²', true],
                    ['Arc = 44 cm, area = 462 cm²', false],
                    ['Arc = 22 cm, area = 462 cm²', false],
                    ['Arc = 11 cm, area = 115.5 cm²', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Circular Garden): A circular garden of radius 14 m is divided into 4 equal quadrants (π = 22/7). Find: (i) area of one quadrant, (ii) perimeter of one quadrant.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 616/4 = 154 m². (ii) 2(14) + 22 = 50 m.',
                'options' => [
                    ['(i) 154 m², (ii) 50 m', true],
                    ['(i) 154 m², (ii) 22 m', false],
                    ['(i) 308 m², (ii) 50 m', false],
                    ['(i) 154 m², (ii) 36 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Rotating Sprinkler): A sprinkler waters a sector of 120° up to a radius of 21 m (π = 22/7). Find: (i) watered area, (ii) length of curved boundary arc.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (1/3)(1386) = 462 m². (ii) (1/3)(132) = 44 m.',
                'options' => [
                    ['(i) 462 m², (ii) 44 m', true],
                    ['(i) 462 m², (ii) 22 m', false],
                    ['(i) 231 m², (ii) 44 m', false],
                    ['(i) 462 m², (ii) 86 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Pie Chart Sector): A pie chart of radius 7 cm represents a category with 25% share (π = 22/7). Find: (i) central angle of the sector, (ii) area of the sector.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 25% of 360° = 90°. (ii) 154/4 = 38.5 cm².',
                'options' => [
                    ['(i) 90°, (ii) 38.5 cm²', true],
                    ['(i) 90°, (ii) 77 cm²', false],
                    ['(i) 45°, (ii) 38.5 cm²', false],
                    ['(i) 100°, (ii) 38.5 cm²', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Areas Related to Circles, Board Set-5', $questionsData);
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
