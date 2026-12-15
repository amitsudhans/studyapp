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

class Class10MathsChapter11AreasRelatedToCirclesBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 11: Areas Related to Circles.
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
                'name' => '[Board S4] The area of a sector of a circle with radius 14 cm and angle 60° (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/6)(616) = 308/3 cm².',
                'options' => [
                    ['308/3 cm²', true],
                    ['154/3 cm²', false],
                    ['154 cm²', false],
                    ['308 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] The arc length of a semicircle of radius 14 cm (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'πr = (22/7) × 14 = 44 cm.',
                'options' => [
                    ['44 cm', true],
                    ['88 cm', false],
                    ['22 cm', false],
                    ['72 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] The perimeter of a semicircle of radius 14 cm (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '44 + 28 = 72 cm.',
                'options' => [
                    ['72 cm', true],
                    ['44 cm', false],
                    ['58 cm', false],
                    ['88 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] The angle swept by the minute hand of a clock in 25 minutes is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 × 6° = 150°.',
                'options' => [
                    ['150°', true],
                    ['120°', false],
                    ['135°', false],
                    ['180°', false],
                ],
            ],
            [
                'name' => '[Board S4] If the diameter of a circle is 14 cm, its area is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 7 cm → area = 154 cm².',
                'options' => [
                    ['154 cm²', true],
                    ['616 cm²', false],
                    ['44 cm²', false],
                    ['77 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] If the area of a sector is 1/4 of the area of the circle, its central angle is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360°/4 = 90°.',
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['45°', false],
                    ['120°', false],
                ],
            ],
            [
                'name' => '[Board S4] The ratio of the areas of two circles with radii in the ratio 3 : 5 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3² : 5² = 9 : 25.',
                'options' => [
                    ['9 : 25', true],
                    ['3 : 5', false],
                    ['6 : 10', false],
                    ['25 : 9', false],
                ],
            ],
            [
                'name' => '[Board S4] The ratio of the circumferences of two circles with radii in the ratio 2 : 7 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 : 7.',
                'options' => [
                    ['2 : 7', true],
                    ['4 : 49', false],
                    ['7 : 2', false],
                    ['1 : 7', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the area of a circle whose circumference is 88 cm? (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 14 cm → area = 616 cm².',
                'options' => [
                    ['616 cm²', true],
                    ['154 cm²', false],
                    ['308 cm²', false],
                    ['1232 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] A minor sector has central angle 110°. Its corresponding major sector has central angle:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360° − 110° = 250°.',
                'options' => [
                    ['250°', true],
                    ['70°', false],
                    ['240°', false],
                    ['260°', false],
                ],
            ],
            [
                'name' => '[Board S4] If the radius of a circle is 21 cm, the length of an arc of central angle 120° (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/3) × 2 × (22/7) × 21 = 44 cm.',
                'options' => [
                    ['44 cm', true],
                    ['22 cm', false],
                    ['66 cm', false],
                    ['88 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A chord of a circle of radius 10 cm passes through the centre. The two segments formed are both:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A diameter divides a circle into two equal semicircles.',
                'options' => [
                    ['semicircles', true],
                    ['quadrants', false],
                    ['minor segments', false],
                    ['major segments', false],
                ],
            ],
            [
                'name' => '[Board S4] If a circle has area 314 cm² (π = 3.14), its radius is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r² = 100 → r = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['100 cm', false],
                    ['5 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] If the arc length of a sector is 10 cm and its radius is 6 cm, the area of the sector is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2)lr = (1/2)(10)(6) = 30 cm².',
                'options' => [
                    ['30 cm²', true],
                    ['60 cm²', false],
                    ['15 cm²', false],
                    ['16 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] A circle is inscribed in a square of side 10 cm. The area of the circle is: (π = 3.14)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 5 cm → area = 3.14 × 25 = 78.5 cm².',
                'options' => [
                    ['78.5 cm²', true],
                    ['314 cm²', false],
                    ['157 cm²', false],
                    ['50 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] A square of side 10 cm has a circle of radius 5 cm inscribed in it. The area of the 4 corners outside the circle is: (π = 3.14)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '100 − 78.5 = 21.5 cm².',
                'options' => [
                    ['21.5 cm²', true],
                    ['25.5 cm²', false],
                    ['18.5 cm²', false],
                    ['31.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] The distance covered by a wheel of radius 14 cm in 1 complete revolution (π = 22/7) is:',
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
                'name' => '[Board S4] If the area of a minor segment is 14 cm² in a circle of area 154 cm², then the area of the major segment is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '154 − 14 = 140 cm².',
                'options' => [
                    ['140 cm²', true],
                    ['168 cm²', false],
                    ['130 cm²', false],
                    ['70 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): If a chord passes through the centre of a circle, the minor and major segments are equal in area. Reason (R): A diameter divides the circle into two congruent semicircles.',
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
                'name' => '[Board S4] Assertion (A): Doubling the radius of a circle doubles the area of a sector with the same central angle. Reason (R): Area of a sector is (θ/360)πr².',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (doubling r quadruples the area because of r²). R is true.',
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
                'name' => '[Board S4] Find the area of a sector of radius 28 cm and central angle 45° (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/8)(22/7)(784) = 308 cm².',
                'options' => [
                    ['308 cm²', true],
                    ['154 cm²', false],
                    ['616 cm²', false],
                    ['231 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the perimeter of a quadrant of a circle of radius 14 cm (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2(14) + (1/4)(88) = 28 + 22 = 50 cm.',
                'options' => [
                    ['50 cm', true],
                    ['22 cm', false],
                    ['36 cm', false],
                    ['44 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the area of the minor segment of a circle of radius 28 cm subtending 90° at the centre (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sector = 616 cm². Triangle = 392 cm². Minor segment = 616 − 392 = 224 cm².',
                'options' => [
                    ['224 cm²', true],
                    ['392 cm²', false],
                    ['616 cm²', false],
                    ['196 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] The arc length of a sector of radius 12 cm is 15 cm. Find the area of the sector.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/2)(15)(12) = 90 cm².',
                'options' => [
                    ['90 cm²', true],
                    ['180 cm²', false],
                    ['45 cm²', false],
                    ['75 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the area of a sector of angle 144° in a circle of radius 10 cm (π = 3.14).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(144/360)(314) = (2/5)(314) = 125.6 cm².',
                'options' => [
                    ['125.6 cm²', true],
                    ['62.8 cm²', false],
                    ['157 cm²', false],
                    ['188.4 cm²', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Find the area of a circular ring whose inner and outer circumferences are 44 cm and 88 cm (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r = 7 cm, R = 14 cm. Area = 616 − 154 = 462 cm².',
                'options' => [
                    ['462 cm²', true],
                    ['308 cm²', false],
                    ['440 cm²', false],
                    ['512 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] A minute hand of length 14 cm sweeps from 10:00 a.m. to 10:15 a.m. Find the area swept and the arc length traced by its tip (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Angle = 90°. Area = 154 cm². Arc length = 22 cm.',
                'options' => [
                    ['Area = 154 cm², arc = 22 cm', true],
                    ['Area = 154 cm², arc = 44 cm', false],
                    ['Area = 77 cm², arc = 22 cm', false],
                    ['Area = 308 cm², arc = 22 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] A sector of angle 60° has radius 14 cm. Find the area of the corresponding major sector (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(300/360)(616) = (5/6)(616) = 1540/3 cm².',
                'options' => [
                    ['1540/3 cm²', true],
                    ['308/3 cm²', false],
                    ['616 cm²', false],
                    ['770/3 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] A circle of radius 10 cm has a chord subtending 90° at the centre. Find the area of the major segment (π = 3.14).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Minor segment = 78.5 − 50 = 28.5 cm². Major segment = 314 − 28.5 = 285.5 cm².',
                'options' => [
                    ['285.5 cm²', true],
                    ['235.5 cm²', false],
                    ['264 cm²', false],
                    ['275.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the central angle of a sector of radius 21 cm whose arc length is 33 cm (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(θ/360)(132) = 33 → θ/360 = 1/4 → θ = 90°.',
                'options' => [
                    ['90°', true],
                    ['60°', false],
                    ['120°', false],
                    ['75°', false],
                ],
            ],
            [
                'name' => '[Board S4] A brooch of radius 14 mm is divided into 12 equal sectors by 6 diameters (π = 22/7). Find the total length of wire used.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Circumference = 88 mm. 6 diameters = 6 × 28 = 168 mm. Total = 256 mm.',
                'options' => [
                    ['256 mm', true],
                    ['228 mm', false],
                    ['284 mm', false],
                    ['168 mm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] A square park of side 30 m has four identical quadrants of radius 10 m inside each corner reserved for flowers (π = 3.14). Find the remaining lawn area.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '4 quadrants = 1 circle of r = 10 m = 314 m². Remaining = 900 − 314 = 586 m².',
                'options' => [
                    ['586 m²', true],
                    ['686 m²', false],
                    ['514 m²', false],
                    ['314 m²', false],
                ],
            ],
            [
                'name' => '[Board S4] A wheel of diameter 84 cm rolls along a straight road. How many revolutions does it make to cover 528 m? (π = 22/7)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Circumference = (22/7)(0.84) = 2.64 m. Revolutions = 528/2.64 = 200.',
                'options' => [
                    ['200', true],
                    ['100', false],
                    ['250', false],
                    ['400', false],
                ],
            ],
            [
                'name' => '[Board S4] A round table cloth of radius 14 cm has 6 equal shaded segments around an inscribed regular hexagon (π = 22/7, √3 = 1.7). Find the total shaded area.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Circle = 616 cm². Hexagon = 6 × (1.7/4)(196) = 6 × 83.3 = 499.8 cm². Shaded = 616 − 499.8 = 116.2 cm².',
                'options' => [
                    ['116.2 cm²', true],
                    ['126.2 cm²', false],
                    ['106.2 cm²', false],
                    ['96.2 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] A chord of a circle of radius 20 cm subtends 120° at the centre. Find the area of the minor segment (π = 3.14, √3 = 1.73).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sector = 1256/3 ≈ 418.67 cm². Triangle = 200 × (1.73/2) = 173 cm². Segment ≈ 245.67 cm².',
                'options' => [
                    ['245.67 cm²', true],
                    ['235.67 cm²', false],
                    ['255.67 cm²', false],
                    ['173 cm²', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Stage Spotlight): A stage spotlight rotates through 60° and illuminates up to a radius of 21 m (π = 22/7). Find: (i) area illuminated, (ii) arc length along the outer edge.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (1/6)(1386) = 231 m². (ii) (1/6)(132) = 22 m.',
                'options' => [
                    ['(i) 231 m², (ii) 22 m', true],
                    ['(i) 231 m², (ii) 44 m', false],
                    ['(i) 462 m², (ii) 22 m', false],
                    ['(i) 154 m², (ii) 22 m', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Goat Grazing): A goat is tied to a corner of a rectangular lawn (18 m × 12 m) with a 7 m rope (π = 22/7). Find: (i) grazing area, (ii) ungrazed area.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (1/4)(154) = 38.5 m². (ii) 216 − 38.5 = 177.5 m².',
                'options' => [
                    ['(i) 38.5 m², (ii) 177.5 m²', true],
                    ['(i) 77 m², (ii) 139 m²', false],
                    ['(i) 38.5 m², (ii) 187.5 m²', false],
                    ['(i) 49 m², (ii) 167 m²', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Decorative Fan): A folding hand fan has radius 21 cm and opens to an angle of 120° (π = 22/7). Find: (i) area of the opened fan, (ii) perimeter of the opened fan.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (1/3)(1386) = 462 cm². (ii) 2(21) + 44 = 86 cm.',
                'options' => [
                    ['(i) 462 cm², (ii) 86 cm', true],
                    ['(i) 462 cm², (ii) 44 cm', false],
                    ['(i) 231 cm², (ii) 86 cm', false],
                    ['(i) 462 cm², (ii) 65 cm', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Areas Related to Circles, Board Set-4', $questionsData);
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
