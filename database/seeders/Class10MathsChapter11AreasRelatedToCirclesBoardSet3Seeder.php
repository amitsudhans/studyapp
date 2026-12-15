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

class Class10MathsChapter11AreasRelatedToCirclesBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 11: Areas Related to Circles.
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
                'name' => '[Board S3] The area of a sector of a circle of radius 7 cm and angle 90° (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/4)(154) = 38.5 cm².',
                'options' => [
                    ['38.5 cm²', true],
                    ['77 cm²', false],
                    ['154 cm²', false],
                    ['19.25 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] The arc length of a quadrant of a circle of radius 7 cm (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/4) × 44 = 11 cm.',
                'options' => [
                    ['11 cm', true],
                    ['22 cm', false],
                    ['44 cm', false],
                    ['7 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] The perimeter of a quadrant of a circle of radius 7 cm (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(7) + 11 = 25 cm.',
                'options' => [
                    ['25 cm', true],
                    ['11 cm', false],
                    ['18 cm', false],
                    ['22 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] The angle swept by a clock\'s minute hand in 20 minutes is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '20 × 6° = 120°.',
                'options' => [
                    ['120°', true],
                    ['60°', false],
                    ['90°', false],
                    ['150°', false],
                ],
            ],
            [
                'name' => '[Board S3] The area of a major sector of angle 270° in a circle of radius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(270/360)πr² = (3/4)πr².',
                'options' => [
                    ['(3/4)πr²', true],
                    ['(1/4)πr²', false],
                    ['(1/2)πr²', false],
                    ['(2/3)πr²', false],
                ],
            ],
            [
                'name' => '[Board S3] If a wire in the shape of a circle of radius 42 cm is bent into a square, the side of the square is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Circumference = 2 × (22/7) × 42 = 264 cm. Side = 264/4 = 66 cm.',
                'options' => [
                    ['66 cm', true],
                    ['44 cm', false],
                    ['88 cm', false],
                    ['56 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If the area of a circle equals the sum of the areas of two circles of radii 3 cm and 4 cm, its radius is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'R = √(3² + 4²) = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['7 cm', false],
                    ['6 cm', false],
                    ['12 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If the circumference of a circle equals the sum of circumferences of two circles of radii 8 cm and 6 cm, its radius is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'R = 8 + 6 = 14 cm.',
                'options' => [
                    ['14 cm', true],
                    ['10 cm', false],
                    ['12 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] The diameter of a wheel making 1 revolution to cover 44 m (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'πd = 44 → d = 14 m.',
                'options' => [
                    ['14 m', true],
                    ['7 m', false],
                    ['21 m', false],
                    ['28 m', false],
                ],
            ],
            [
                'name' => '[Board S3] A sector of radius 6 cm has area 6π cm². Its central angle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(θ/360)(36π) = 6π → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['30°', false],
                    ['90°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S3] If the arc length of a sector is 2π cm in a circle of radius 6 cm, its central angle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(θ/360)(12π) = 2π → θ = 60°.',
                'options' => [
                    ['60°', true],
                    ['45°', false],
                    ['90°', false],
                    ['30°', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the area of a minor sector of a circle with radius 10 cm and angle 180°? (π = 3.14)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2)(3.14)(100) = 157 cm².',
                'options' => [
                    ['157 cm²', true],
                    ['314 cm²', false],
                    ['78.5 cm²', false],
                    ['100 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A circular ring with outer radius 7 cm and inner radius 3.5 cm has area: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '154 − 38.5 = 115.5 cm².',
                'options' => [
                    ['115.5 cm²', true],
                    ['77 cm²', false],
                    ['154 cm²', false],
                    ['38.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] When a chord divides a circle into two unequal segments, the smaller one is called the:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 11.1: minor segment.',
                'options' => [
                    ['minor segment', true],
                    ['major segment', false],
                    ['minor sector', false],
                    ['major sector', false],
                ],
            ],
            [
                'name' => '[Board S3] If the area of a circle is 154 cm², its circumference is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 7 cm → C = 44 cm.',
                'options' => [
                    ['44 cm', true],
                    ['22 cm', false],
                    ['88 cm', false],
                    ['77 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If the central angle of a sector is tripled while keeping the radius constant, its area becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Area is directly proportional to θ → 3 times.',
                'options' => [
                    ['3 times', true],
                    ['9 times', false],
                    ['1/3 times', false],
                    ['unchanged', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the area of a triangle formed by two radii of 10 cm and a chord subtending 90° at the centre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2)(10)(10) = 50 cm².',
                'options' => [
                    ['50 cm²', true],
                    ['100 cm²', false],
                    ['25 cm²', false],
                    ['78.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] In Section 11.1 Remark, when we write "sector" or "segment" without specifying minor or major, we mean:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 11.1 Remark: the minor sector and the minor segment.',
                'options' => [
                    ['minor sector and minor segment', true],
                    ['major sector and major segment', false],
                    ['semicircle and quadrant', false],
                    ['full circle', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The area of a semicircle of radius r is πr²/2. Reason (R): A semicircle is a sector of central angle 180°.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and (180/360)πr² = πr²/2.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S3] Assertion (A): The area of a segment is always greater than the area of the corresponding sector. Reason (R): Area of minor segment = Area of minor sector − Area of corresponding triangle.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (minor segment is smaller than minor sector). R is true.',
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
                'name' => '[Board S3] Find the area of a sector of radius 21 cm and angle 120° (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/3)(22/7)(441) = 462 cm².',
                'options' => [
                    ['462 cm²', true],
                    ['231 cm²', false],
                    ['693 cm²', false],
                    ['441 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the arc length of a sector of radius 28 cm and central angle 45° (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/8) × 2 × (22/7) × 28 = 22 cm.',
                'options' => [
                    ['22 cm', true],
                    ['44 cm', false],
                    ['11 cm', false],
                    ['33 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A sector of radius 14 cm has perimeter 50 cm. Find its arc length and area.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'l = 50 − 28 = 22 cm. Area = (1/2)(22)(14) = 154 cm².',
                'options' => [
                    ['l = 22 cm, area = 154 cm²', true],
                    ['l = 22 cm, area = 308 cm²', false],
                    ['l = 24 cm, area = 168 cm²', false],
                    ['l = 20 cm, area = 140 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the area swept by a 7 cm minute hand in 20 minutes (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/3)(154) = 154/3 cm².',
                'options' => [
                    ['154/3 cm²', true],
                    ['77/3 cm²', false],
                    ['154 cm²', false],
                    ['51 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A circle of radius 10 cm has a chord subtending 90° at the centre. Find the area of the major sector (π = 3.14).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(3/4)(314) = 235.5 cm².',
                'options' => [
                    ['235.5 cm²', true],
                    ['78.5 cm²', false],
                    ['285.5 cm²', false],
                    ['214 cm²', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Find the area of the shaded ring between concentric circles of radii 14 cm and 7 cm (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '616 − 154 = 462 cm².',
                'options' => [
                    ['462 cm²', true],
                    ['308 cm²', false],
                    ['440 cm²', false],
                    ['512 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A sector of radius 20 cm has central angle 72° (π = 3.14). Find its area and perimeter.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Area = (1/5)(1256) = 251.2 cm². Arc = (1/5)(125.6) = 25.12 cm. Perimeter = 40 + 25.12 = 65.12 cm.',
                'options' => [
                    ['Area = 251.2 cm², perimeter = 65.12 cm', true],
                    ['Area = 251.2 cm², perimeter = 25.12 cm', false],
                    ['Area = 125.6 cm², perimeter = 65.12 cm', false],
                    ['Area = 251.2 cm², perimeter = 45.12 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In a circle of radius 10 cm, a chord subtends 60° at the centre. Find the area of the minor segment (π = 3.14, √3 = 1.73).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sector = 314/6 = 52.33 cm². Triangle = 25 × 1.73 = 43.25 cm². Segment = 52.33 − 43.25 = 9.08 cm².',
                'options' => [
                    ['9.08 cm²', true],
                    ['11.08 cm²', false],
                    ['7.08 cm²', false],
                    ['14.08 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] The length of the minute hand of a clock is 10 cm. Find the area swept between 9:00 a.m. and 9:35 a.m. (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '35 min = 210°. Area = (7/12)(22/7)(100) = 2200/12 = 550/3 cm².',
                'options' => [
                    ['550/3 cm²', true],
                    ['154 cm²', false],
                    ['1100/3 cm²', false],
                    ['275/3 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A circular park of radius 21 m has a 7 m wide uniform path around it. Find the area of the path (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'π(28² − 21²) = (22/7)(784 − 441) = (22/7)(343) = 22 × 49 = 1078 m².',
                'options' => [
                    ['1078 m²', true],
                    ['1050 m²', false],
                    ['988 m²', false],
                    ['1178 m²', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the radius of a circle whose sector of angle 120° has area 462 cm² (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1/3)(22/7)r² = 462 → r² = 441 → r = 21 cm.',
                'options' => [
                    ['21 cm', true],
                    ['14 cm', false],
                    ['28 cm', false],
                    ['18 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] A square plot of side 20 m has four identical quadrants of radius 7 m removed from its four corners for flower beds (π = 22/7). Find the remaining area of the plot.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '4 quadrants = 1 full circle of r = 7 m = 154 m². Remaining = 400 − 154 = 246 m².',
                'options' => [
                    ['246 m²', true],
                    ['254 m²', false],
                    ['236 m²', false],
                    ['154 m²', false],
                ],
            ],
            [
                'name' => '[Board S3] Three horses are tied at the three corners of a triangular field of sides 15 m, 16 m, 17 m with ropes of length 7 m each (π = 22/7). Find the total area grazed by the three horses.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sum of triangle angles = 180° → 3 sectors combine to 1 semicircle of r = 7 m. Area = (1/2)(154) = 77 m².',
                'options' => [
                    ['77 m²', true],
                    ['154 m²', false],
                    ['38.5 m²', false],
                    ['115.5 m²', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the area of the minor segment of a circle of radius 20 cm whose chord subtends 90° at the centre (π = 3.14).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sector = (1/4)(1256) = 314 cm². Triangle = 200 cm². Minor segment = 114 cm².',
                'options' => [
                    ['114 cm²', true],
                    ['200 cm²', false],
                    ['314 cm²', false],
                    ['124 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A bicycle wheel makes 5000 revolutions in moving 11 km (π = 22/7). Find the diameter of the wheel.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Circumference = 11000/5000 = 2.2 m. Diameter = 2.2 × 7/22 = 0.7 m = 70 cm.',
                'options' => [
                    ['70 cm', true],
                    ['35 cm', false],
                    ['84 cm', false],
                    ['60 cm', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Umbrella Design): A circular umbrella of radius 35 cm has 10 equally spaced ribs (π = 22/7). Find: (i) central angle between two consecutive ribs, (ii) area between two consecutive ribs.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 360°/10 = 36°. (ii) (1/10)(22/7)(1225) = 385 cm².',
                'options' => [
                    ['(i) 36°, (ii) 385 cm²', true],
                    ['(i) 36°, (ii) 3850 cm²', false],
                    ['(i) 45°, (ii) 385 cm²', false],
                    ['(i) 36°, (ii) 192.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Grazing Corner): A cow is tied at a corner of a square field of side 20 m with a 14 m rope (π = 22/7). Find: (i) grazing area, (ii) remaining ungrazed area.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (1/4)(616) = 154 m². (ii) 400 − 154 = 246 m².',
                'options' => [
                    ['(i) 154 m², (ii) 246 m²', true],
                    ['(i) 154 m², (ii) 254 m²', false],
                    ['(i) 308 m², (ii) 92 m²', false],
                    ['(i) 77 m², (ii) 323 m²', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Clock Dial): A circular clock dial has radius 14 cm (π = 22/7). Find: (i) area of the entire dial, (ii) area swept by the hour hand from 12:00 to 3:00.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 616 cm². (ii) 3 hours = 90° → 616/4 = 154 cm².',
                'options' => [
                    ['(i) 616 cm², (ii) 154 cm²', true],
                    ['(i) 616 cm², (ii) 77 cm²', false],
                    ['(i) 154 cm², (ii) 38.5 cm²', false],
                    ['(i) 616 cm², (ii) 308 cm²', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Areas Related to Circles, Board Set-3', $questionsData);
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
