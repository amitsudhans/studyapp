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

class Class10MathsChapter12SurfaceAreasVolumesBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 12: Surface Areas and Volumes.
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
                'name' => 'Chapter 12: Surface Areas and Volumes',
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
                'name' => '[Board S2] The volume of a sphere of radius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(4/3)πr³.',
                'options' => [
                    ['(4/3)πr³', true],
                    ['(2/3)πr³', false],
                    ['4πr²', false],
                    ['(1/3)πr³', false],
                ],
            ],
            [
                'name' => '[Board S2] The curved surface area of a right circular cone of radius r and slant height l is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'πrl.',
                'options' => [
                    ['πrl', true],
                    ['2πrl', false],
                    ['πr(l + r)', false],
                    ['(1/3)πr²h', false],
                ],
            ],
            [
                'name' => '[Board S2] The curved surface area of a cylinder of radius r and height h is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2πrh.',
                'options' => [
                    ['2πrh', true],
                    ['πr²h', false],
                    ['2πr(h + r)', false],
                    ['2πr²', false],
                ],
            ],
            [
                'name' => '[Board S2] A surahi (water pot) is a combination of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A sphere and a cylinder.',
                'options' => [
                    ['a sphere and a cylinder', true],
                    ['a cone and a hemisphere', false],
                    ['two cones', false],
                    ['a cuboid and a cone', false],
                ],
            ],
            [
                'name' => '[Board S2] A plumb-line (sahul) used by masons is a combination of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cone and a hemisphere.',
                'options' => [
                    ['a cone and a hemisphere', true],
                    ['a cylinder and a cone', false],
                    ['two hemispheres', false],
                    ['a cube and a sphere', false],
                ],
            ],
            [
                'name' => '[Board S2] Two cubes of edge 5 cm are joined end to end. The length of the resulting cuboid is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5 + 5 = 10 cm (breadth = 5 cm, height = 5 cm).',
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['15 cm', false],
                    ['25 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] The volume of a cylinder of radius r and height r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'πr²(r) = πr³.',
                'options' => [
                    ['πr³', true],
                    ['2πr³', false],
                    ['(1/3)πr³', false],
                    ['(2/3)πr³', false],
                ],
            ],
            [
                'name' => '[Board S2] If the radius of a sphere is doubled, its surface area becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'SA ∝ r², so 2² = 4 times.',
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['8 times', false],
                    ['unchanged', false],
                ],
            ],
            [
                'name' => '[Board S2] If the radius of a sphere is doubled, its volume becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V ∝ r³, so 2³ = 8 times.',
                'options' => [
                    ['8 times', true],
                    ['4 times', false],
                    ['2 times', false],
                    ['6 times', false],
                ],
            ],
            [
                'name' => '[Board S2] A cone, a hemisphere, and a cylinder stand on equal bases and have the same height. The ratio of their volumes is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/3)πr³ : (2/3)πr³ : πr³ = 1 : 2 : 3.',
                'options' => [
                    ['1 : 2 : 3', true],
                    ['1 : 3 : 2', false],
                    ['2 : 1 : 3', false],
                    ['3 : 2 : 1', false],
                ],
            ],
            [
                'name' => '[Board S2] The volume of a cube is 27 cm³. Its total surface area is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 3 cm → TSA = 6(3²) = 54 cm².',
                'options' => [
                    ['54 cm²', true],
                    ['27 cm²', false],
                    ['36 cm²', false],
                    ['72 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] The slant height of a cone with radius 3 cm and height 4 cm is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(9 + 16) = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['7 cm', false],
                    ['6 cm', false],
                    ['4.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] If two identical solid hemispheres of radius r are joined along their flat bases, the TSA of the resulting sphere is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4πr².',
                'options' => [
                    ['4πr²', true],
                    ['6πr²', false],
                    ['3πr²', false],
                    ['2πr²', false],
                ],
            ],
            [
                'name' => '[Board S2] A solid sphere of radius 3 cm is cut into two equal hemispheres. The increase in total surface area is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Two new circular faces: 2πr² = 18π cm².',
                'options' => [
                    ['18π cm²', true],
                    ['9π cm²', false],
                    ['36π cm²', false],
                    ['27π cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] The ratio of the volumes of two spheres whose surface areas are in the ratio 4 : 9 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r₁ : r₂ = 2 : 3 → V₁ : V₂ = 8 : 27.',
                'options' => [
                    ['8 : 27', true],
                    ['4 : 9', false],
                    ['2 : 3', false],
                    ['16 : 81', false],
                ],
            ],
            [
                'name' => '[Board S2] The total surface area of a solid cylinder of radius r and height h is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2πrh + 2πr² = 2πr(h + r).',
                'options' => [
                    ['2πr(h + r)', true],
                    ['2πrh', false],
                    ['πr(h + r)', false],
                    ['πr²h', false],
                ],
            ],
            [
                'name' => '[Board S2] The capacity of 1 litre equals how many cm³?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 L = 1000 cm³.',
                'options' => [
                    ['1000 cm³', true],
                    ['100 cm³', false],
                    ['10 cm³', false],
                    ['10000 cm³', false],
                ],
            ],
            [
                'name' => '[Board S2] The volume of a cuboid is 120 cm³. If its base area is 24 cm², its height is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = 120/24 = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['4 cm', false],
                    ['6 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): A cone, a hemisphere, and a cylinder of equal base radius r and height r have volumes in the ratio 1 : 2 : 3. Reason (R): Their volume formulas are (1/3)πr³, (2/3)πr³, and πr³ respectively.',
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
                'name' => '[Board S2] Assertion (A): When a solid sphere is cut into two equal hemispheres, total surface area remains unchanged. Reason (R): Two new flat circular faces of area πr² each are exposed.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (TSA increases by 2πr², from 4πr² to 6πr²). R is true.',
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
                'name' => '[Board S2] Two cubes each of volume 27 cm³ are joined end to end. Find the surface area of the resulting cuboid.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Side = 3 cm. Cuboid = 6 × 3 × 3 cm. SA = 2(18 + 9 + 18) = 90 cm².',
                'options' => [
                    ['90 cm²', true],
                    ['108 cm²', false],
                    ['72 cm²', false],
                    ['81 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the TSA of a solid hemisphere of radius 7 cm (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '3πr² = 3 × 154 = 462 cm².',
                'options' => [
                    ['462 cm²', true],
                    ['308 cm²', false],
                    ['616 cm²', false],
                    ['154 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] A solid consists of a cone (r = 3 cm, h = 4 cm) standing on a hemisphere of radius 3 cm. Find its volume in terms of π.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/3)π(9)(4) + (2/3)π(27) = 12π + 18π = 30π cm³.',
                'options' => [
                    ['30π cm³', true],
                    ['24π cm³', false],
                    ['36π cm³', false],
                    ['18π cm³', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the CSA of a capsule of length 12 mm and radius 2 mm (in terms of π).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Cylinder height h = 12 − 4 = 8 mm. SA = 2πr(h + 2r) = 2π(2)(12) = 48π mm².',
                'options' => [
                    ['48π mm²', true],
                    ['32π mm²', false],
                    ['40π mm²', false],
                    ['24π mm²', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the volume of a cylinder of radius 7 cm and height 10 cm (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '154 × 10 = 1540 cm³.',
                'options' => [
                    ['1540 cm³', true],
                    ['440 cm³', false],
                    ['770 cm³', false],
                    ['1440 cm³', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Rasheed\'s playing top (lattu) is a cone surmounted by a hemisphere (Example 1, Fig. 12.6). Total height = 5 cm, diameter = 3.5 cm (π = 22/7). Find the area to colour.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r = 1.75 cm, cone h = 3.25 cm, l ≈ 3.7 cm. SA = (22/7)(1.75)(3.5 + 3.7) = 39.6 cm² (approx.).',
                'options' => [
                    ['39.6 cm² (approx.)', true],
                    ['35.6 cm² (approx.)', false],
                    ['42.6 cm² (approx.)', false],
                    ['49.6 cm² (approx.)', false],
                ],
            ],
            [
                'name' => '[Board S2] A tent is a cylinder (r = 3 m, h = 4 m) topped by a cone of slant height 5 m. Find the total canvas area (in terms of π).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2πrh + πrl = 24π + 15π = 39π m².',
                'options' => [
                    ['39π m²', true],
                    ['33π m²', false],
                    ['45π m²', false],
                    ['27π m²', false],
                ],
            ],
            [
                'name' => '[Board S2] A hollow hemispherical vessel has radius 7 cm and is surmounted by a hollow cylinder of height 8 cm (π = 22/7). Find its inner surface area.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2πr(h + r) = 2 × (22/7) × 7 × 15 = 660 cm².',
                'options' => [
                    ['660 cm²', true],
                    ['616 cm²', false],
                    ['704 cm²', false],
                    ['572 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] A cone of height 12 cm and radius 5 cm is attached to a hemisphere of radius 5 cm. Find its TSA in terms of π.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l = 13 cm. TSA = πrl + 2πr² = 65π + 50π = 115π cm².',
                'options' => [
                    ['115π cm²', true],
                    ['90π cm²', false],
                    ['105π cm²', false],
                    ['140π cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] A cylindrical container of radius 10 cm and height 15 cm has a hemispherical depression cut out from its top (π = 3.14). Find its outer TSA including the base.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'πr² + 2πrh + 2πr² = πr(3r + 2h) = 3.14(10)(60) = 1884 cm².',
                'options' => [
                    ['1884 cm²', true],
                    ['1570 cm²', false],
                    ['1256 cm²', false],
                    ['2198 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] A solid wooden toy is a hemisphere of radius 7 cm surmounted by a cone of height 7 cm (π = 22/7). Find its volume.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'V = (2/3)πr³ + (1/3)πr³ = πr³ = (22/7)(343) = 1078 cm³.',
                'options' => [
                    ['1078 cm³', true],
                    ['718.67 cm³', false],
                    ['1437.33 cm³', false],
                    ['539 cm³', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] A wooden toy rocket is a cone (h = 6 cm, d = 5 cm) mounted on a cylinder (total height = 26 cm, d = 3 cm) (Example 3, Fig. 12.8, π = 3.14). Find the area painted orange (cone + exposed ring) and yellow (cylinder + base).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Orange = π[2.5(6.5) + 2.5² − 1.5²] = 3.14 × 20.25 = 63.585 cm². Yellow = π(1.5)(40 + 1.5) = 195.465 cm².',
                'options' => [
                    ['Orange = 63.585 cm², yellow = 195.465 cm²', true],
                    ['Orange = 51.025 cm², yellow = 195.465 cm²', false],
                    ['Orange = 63.585 cm², yellow = 188.40 cm²', false],
                    ['Orange = 70.65 cm², yellow = 195.465 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] A gulab jamun is shaped like a cylinder with two hemispherical ends, length 5 cm and diameter 2.8 cm. It contains syrup up to 30% of its volume (Ex 12.2, Q3, π = 22/7). Find the approximate syrup in 45 gulab jamuns.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'r = 1.4 cm, h_cyl = 2.2 cm. One V = π(1.4²)(2.2 + 4×1.4/3) = 25.05 cm³. 45 V = 1127.28 cm³. 30% syrup ≈ 338 cm³.',
                'options' => [
                    ['338 cm³ (approx.)', true],
                    ['308 cm³ (approx.)', false],
                    ['368 cm³ (approx.)', false],
                    ['238 cm³ (approx.)', false],
                ],
            ],
            [
                'name' => '[Board S2] A spherical glass vessel has a cylindrical neck 8 cm long, 2 cm diameter, and spherical part of diameter 8.5 cm (Ex 12.2, Q8, π = 3.14). A child says its volume is 345 cm³. Find the correct volume.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'V = π(1²)(8) + (4/3)π(4.25³) = 25.12 + 321.39 = 346.51 cm³ (child is incorrect).',
                'options' => [
                    ['346.51 cm³ (child is incorrect)', true],
                    ['345.00 cm³ (child is correct)', false],
                    ['336.51 cm³ (child is incorrect)', false],
                    ['356.51 cm³ (child is incorrect)', false],
                ],
            ],
            [
                'name' => '[Board S2] Three cubes each of edge 6 cm are joined end to end in a row. Find the TSA and volume of the resulting cuboid.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Dimensions: 18 × 6 × 6 cm. TSA = 2(108 + 36 + 108) = 504 cm². Volume = 648 cm³.',
                'options' => [
                    ['TSA = 504 cm², volume = 648 cm³', true],
                    ['TSA = 648 cm², volume = 648 cm³', false],
                    ['TSA = 504 cm², volume = 432 cm³', false],
                    ['TSA = 432 cm², volume = 648 cm³', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Oil Tanker, Fig. 12.2): A tanker truck has a cylindrical body of length 5 m and diameter 2.8 m with hemispherical ends (π = 22/7). Find: (i) total length of the tanker, (ii) curved surface area of the tanker.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'r = 1.4 m. (i) Total length = 5 + 2(1.4) = 7.8 m. (ii) CSA = 2πr(h + 2r) = 2 × (22/7) × 1.4 × 7.8 = 68.64 m².',
                'options' => [
                    ['(i) 7.8 m, (ii) 68.64 m²', true],
                    ['(i) 7.8 m, (ii) 44.00 m²', false],
                    ['(i) 6.4 m, (ii) 68.64 m²', false],
                    ['(i) 7.8 m, (ii) 56.32 m²', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Wooden Scoop Article): A hemisphere of radius 7 cm is scooped out from one face of a solid cube of edge 14 cm (π = 22/7). Find: (i) base area removed, (ii) net surface area of the remaining solid.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) πr² = 154 cm². (ii) 6(196) + 154 = 1176 + 154 = 1330 cm².',
                'options' => [
                    ['(i) 154 cm², (ii) 1330 cm²', true],
                    ['(i) 154 cm², (ii) 1022 cm²', false],
                    ['(i) 308 cm², (ii) 1484 cm²', false],
                    ['(i) 154 cm², (ii) 1176 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Cone-Topped Silo): A grain silo has a cylindrical base of radius 3 m and height 10 m, topped by a cone of height 4 m. Find in terms of π: (i) volume of the cylindrical part, (ii) total volume of the silo.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) π(9)(10) = 90π m³. (ii) Cone = (1/3)π(9)(4) = 12π m³ → Total = 102π m³.',
                'options' => [
                    ['(i) 90π m³, (ii) 102π m³', true],
                    ['(i) 90π m³, (ii) 126π m³', false],
                    ['(i) 30π m³, (ii) 42π m³', false],
                    ['(i) 90π m³, (ii) 112π m³', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Surface Areas and Volumes, Board Set-2', $questionsData);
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
