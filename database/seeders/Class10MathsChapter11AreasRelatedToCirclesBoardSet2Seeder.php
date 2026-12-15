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

class Class10MathsChapter11AreasRelatedToCirclesBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 11: Areas Related to Circles.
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
                'name' => '[Board S2] What is the area of a circle of radius 7 cm? (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(22/7) × 49 = 154 cm².',
                'options' => [
                    ['154 cm²', true],
                    ['44 cm²', false],
                    ['77 cm²', false],
                    ['308 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the circumference of a circle of radius 14 cm? (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × (22/7) × 14 = 88 cm.',
                'options' => [
                    ['88 cm', true],
                    ['44 cm', false],
                    ['154 cm', false],
                    ['616 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] The area of a semicircle of radius 7 cm (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '154/2 = 77 cm².',
                'options' => [
                    ['77 cm²', true],
                    ['154 cm²', false],
                    ['38.5 cm²', false],
                    ['44 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] The perimeter of a protractor (semicircle) of radius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Curved arc πr + diameter 2r = r(π + 2).',
                'options' => [
                    ['πr + 2r', true],
                    ['πr', false],
                    ['2πr', false],
                    ['πr + r', false],
                ],
            ],
            [
                'name' => '[Board S2] The area of a quadrant of a circle of radius 14 cm (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/4)(22/7)(196) = 154 cm².',
                'options' => [
                    ['154 cm²', true],
                    ['77 cm²', false],
                    ['308 cm²', false],
                    ['616 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] If the angle of a minor sector is 72°, what is the angle of its corresponding major sector?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360° − 72° = 288°.',
                'options' => [
                    ['288°', true],
                    ['108°', false],
                    ['270°', false],
                    ['298°', false],
                ],
            ],
            [
                'name' => '[Board S2] The angle swept by the hour hand of a clock in 1 hour is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360°/12 = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['15°', false],
                    ['6°', false],
                ],
            ],
            [
                'name' => '[Board S2] The angle swept by the minute hand of a clock in 10 minutes is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 6° = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['90°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S2] If the circumference and area of a circle are numerically equal, its radius is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2πr = πr² → r = 2 units.',
                'options' => [
                    ['2 units', true],
                    ['π units', false],
                    ['4 units', false],
                    ['7 units', false],
                ],
            ],
            [
                'name' => '[Board S2] The area of a sector is 1/6 of the area of the circle. Its central angle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360°/6 = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['45°', false],
                    ['90°', false],
                ],
            ],
            [
                'name' => '[Board S2] The arc length of a sector of angle 90° in a circle of radius 14 cm (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/4) × 2 × (22/7) × 14 = 22 cm.',
                'options' => [
                    ['22 cm', true],
                    ['44 cm', false],
                    ['11 cm', false],
                    ['88 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] A circle has area 616 cm². Its radius is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r² = 616 × 7 / 22 = 196 → r = 14 cm.',
                'options' => [
                    ['14 cm', true],
                    ['7 cm', false],
                    ['21 cm', false],
                    ['28 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] If the radius of a circle is doubled, its sector area (for the same angle θ) becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area ∝ r², so doubling r multiplies area by 4.',
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['8 times', false],
                    ['unchanged', false],
                ],
            ],
            [
                'name' => '[Board S2] If the radius of a circle is doubled, its arc length (for the same angle θ) becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Arc length ∝ r, so doubling r doubles arc length.',
                'options' => [
                    ['2 times', true],
                    ['4 times', false],
                    ['half', false],
                    ['unchanged', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the area of a sector of radius 10 cm and central angle 36°? (π = 3.14)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(36/360) × 314 = 31.4 cm².',
                'options' => [
                    ['31.4 cm²', true],
                    ['62.8 cm²', false],
                    ['15.7 cm²', false],
                    ['314 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] In a circle of radius 21 cm, an arc of length 44 cm subtends what central angle? (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'θ = (44 × 360) / (2 × (22/7) × 21) = 44 × 360 / 132 = 120°.',
                'options' => [
                    ['120°', true],
                    ['60°', false],
                    ['90°', false],
                    ['150°', false],
                ],
            ],
            [
                'name' => '[Board S2] The ratio of the areas of two sectors of the same circle with angles 60° and 120° is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '60° : 120° = 1 : 2.',
                'options' => [
                    ['1 : 2', true],
                    ['1 : 4', false],
                    ['2 : 1', false],
                    ['1 : 3', false],
                ],
            ],
            [
                'name' => '[Board S2] If the area of a sector of a circle is 5/18 of the area of the circle, then its sector angle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(5/18) × 360° = 100°.',
                'options' => [
                    ['100°', true],
                    ['90°', false],
                    ['120°', false],
                    ['80°', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The area of a sector of radius r and arc length l is (1/2)lr. Reason (R): Area = (θ/360)πr² and arc length l = (θ/360)2πr.',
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
                'name' => '[Board S2] Assertion (A): A minor segment is formed by two radii and an arc. Reason (R): The region between a chord and its corresponding arc is called a segment.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (that describes a sector, not a segment). R is true.',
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
                'name' => '[Board S2] Find the area of a sector of radius 14 cm and angle 45° (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(45/360) × (22/7) × 196 = (1/8) × 616 = 77 cm².',
                'options' => [
                    ['77 cm²', true],
                    ['154 cm²', false],
                    ['38.5 cm²', false],
                    ['115.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the length of an arc of a circle of radius 10.5 cm subtending 60° at the centre (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/6) × 2 × (22/7) × 10.5 = 11 cm.',
                'options' => [
                    ['11 cm', true],
                    ['22 cm', false],
                    ['10.5 cm', false],
                    ['16.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] A clock minute hand is 21 cm long. Find the area it sweeps in 10 minutes (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Angle = 60°. Area = (1/6) × (22/7) × 441 = 231 cm².',
                'options' => [
                    ['231 cm²', true],
                    ['154 cm²', false],
                    ['462 cm²', false],
                    ['115.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the area of a quadrant of a circle whose circumference is 44 cm (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r = 7 cm → quadrant area = 154/4 = 38.5 cm².',
                'options' => [
                    ['38.5 cm²', true],
                    ['77 cm²', false],
                    ['154 cm²', false],
                    ['19.25 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the area of a minor segment of a circle of radius 7 cm whose chord subtends 90° at the centre (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sector = 38.5 cm². Triangle = (1/2)(7)(7) = 24.5 cm². Segment = 38.5 − 24.5 = 14 cm².',
                'options' => [
                    ['14 cm²', true],
                    ['24.5 cm²', false],
                    ['38.5 cm²', false],
                    ['28 cm²', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] A chord of a circle of radius 14 cm subtends a right angle at the centre. Find the area of the minor segment and major segment (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Circle = 616 cm². Sector = 154 cm². Triangle = 98 cm². Minor segment = 56 cm². Major segment = 616 − 56 = 560 cm².',
                'options' => [
                    ['56 cm² and 560 cm²', true],
                    ['56 cm² and 462 cm²', false],
                    ['98 cm² and 518 cm²', false],
                    ['154 cm² and 462 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] In a circle of radius 12 cm, an arc subtends 60° at the centre. Find the area of the sector and the length of the arc (use π = 3.14).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Arc = (1/6)(2)(3.14)(12) = 12.56 cm. Sector = (1/2)(12.56)(12) = 75.36 cm².',
                'options' => [
                    ['Sector = 75.36 cm², arc = 12.56 cm', true],
                    ['Sector = 75.36 cm², arc = 25.12 cm', false],
                    ['Sector = 150.72 cm², arc = 12.56 cm', false],
                    ['Sector = 50.24 cm², arc = 12.56 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] The area of a sector of a circle of radius 35 cm is 385 cm². Find the central angle of the sector (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(θ/360) × (22/7) × 1225 = 385 → (θ/360) × 3850 = 385 → θ = 36°.',
                'options' => [
                    ['36°', true],
                    ['45°', false],
                    ['30°', false],
                    ['60°', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the area of a ring (annulus) between two concentric circles of radii 10 cm and 8 cm (use π = 3.14).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'π(10² − 8²) = 3.14 × 36 = 113.04 cm².',
                'options' => [
                    ['113.04 cm²', true],
                    ['100.48 cm²', false],
                    ['125.60 cm²', false],
                    ['56.52 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the perimeter of a sector of a circle of radius 21 cm and central angle 120° (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Arc = (1/3) × 2 × (22/7) × 21 = 44 cm. Perimeter = 2(21) + 44 = 86 cm.',
                'options' => [
                    ['86 cm', true],
                    ['44 cm', false],
                    ['65 cm', false],
                    ['88 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] A circular field is divided into 12 equal sectors. If its radius is 21 m, find the area of each sector (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1/12) × (22/7) × 441 = 1386/12 = 115.5 m².',
                'options' => [
                    ['115.5 m²', true],
                    ['231 m²', false],
                    ['154 m²', false],
                    ['92.4 m²', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] A square of side 14 cm has a circle inscribed inside it (π = 22/7). Find the area of the shaded region between the square and the circle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Square = 196 cm². Circle (r = 7) = 154 cm². Shaded = 196 − 154 = 42 cm².',
                'options' => [
                    ['42 cm²', true],
                    ['56 cm²', false],
                    ['38 cm²', false],
                    ['49 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] A calf is tied to a peg at a corner of a rectangular field (20 m × 15 m) with a 7 m rope (π = 22/7). Find the area it can graze and the ungrazed area.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Grazed quadrant = (1/4)(154) = 38.5 m². Field = 300 m². Ungrazed = 300 − 38.5 = 261.5 m².',
                'options' => [
                    ['Grazed = 38.5 m², ungrazed = 261.5 m²', true],
                    ['Grazed = 77 m², ungrazed = 223 m²', false],
                    ['Grazed = 38.5 m², ungrazed = 251.5 m²', false],
                    ['Grazed = 49 m², ungrazed = 251 m²', false],
                ],
            ],
            [
                'name' => '[Board S2] A chord of a circle of radius 14 cm subtends an angle of 120° at the centre. Find the area of the corresponding minor segment (π = 22/7, √3 = 1.73).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sector = (1/3)(616) = 205.33 cm². Triangle = (1/2)(196)(√3/2) = 49 × 1.73 = 84.77 cm². Segment = 205.33 − 84.77 = 120.56 cm².',
                'options' => [
                    ['120.56 cm²', true],
                    ['116.56 cm²', false],
                    ['124.56 cm²', false],
                    ['84.77 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] The wheel of a car has diameter 70 cm. How many complete revolutions does it make in 10 minutes when travelling at 66 km/h? (π = 22/7)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Distance in 10 min = 66 × (10/60) = 11 km = 11,000 m. Circumference = (22/7)(0.7) = 2.2 m. Revolutions = 11000/2.2 = 5000.',
                'options' => [
                    ['5000', true],
                    ['4500', false],
                    ['5500', false],
                    ['6000', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Car Wiper Blade): A rear wiper blade of length 21 cm sweeps through an angle of 120° (π = 22/7). Find: (i) area cleaned in one sweep, (ii) arc length traced by the tip.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (1/3)(22/7)(441) = 462 cm². (ii) (1/3) × 2 × (22/7) × 21 = 44 cm.',
                'options' => [
                    ['(i) 462 cm², (ii) 44 cm', true],
                    ['(i) 462 cm², (ii) 22 cm', false],
                    ['(i) 231 cm², (ii) 44 cm', false],
                    ['(i) 693 cm², (ii) 66 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Silver Brooch): A circular brooch has diameter 28 mm and 4 diameters dividing it into 8 equal sectors (π = 22/7). Find: (i) total wire length, (ii) area of each sector.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) πd + 4d = 88 + 112 = 200 mm. (ii) Circle = 616 mm² → each sector = 616/8 = 77 mm².',
                'options' => [
                    ['(i) 200 mm, (ii) 77 mm²', true],
                    ['(i) 200 mm, (ii) 154 mm²', false],
                    ['(i) 172 mm, (ii) 77 mm²', false],
                    ['(i) 88 mm, (ii) 77 mm²', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Lighthouse Sector): A lighthouse warns ships over a sector of 90° up to a radius of 10 km (π = 3.14). Find: (i) sea area warned, (ii) perimeter of the warned sector.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (1/4)(314) = 78.5 km². (ii) 2(10) + (1/4)(62.8) = 20 + 15.7 = 35.7 km.',
                'options' => [
                    ['(i) 78.5 km², (ii) 35.7 km', true],
                    ['(i) 78.5 km², (ii) 15.7 km', false],
                    ['(i) 157 km², (ii) 35.7 km', false],
                    ['(i) 78.5 km², (ii) 45.7 km', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Areas Related to Circles, Board Set-2', $questionsData);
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
