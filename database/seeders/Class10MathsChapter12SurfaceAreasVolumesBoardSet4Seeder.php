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

class Class10MathsChapter12SurfaceAreasVolumesBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 12: Surface Areas and Volumes.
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
                'name' => '[Board S4] The volume of a hemisphere of radius 3 cm (in terms of π) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2/3)π(27) = 18π cm³.',
                'options' => [
                    ['18π cm³', true],
                    ['36π cm³', false],
                    ['9π cm³', false],
                    ['27π cm³', false],
                ],
            ],
            [
                'name' => '[Board S4] The TSA of a solid hemisphere of radius 3 cm (in terms of π) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3π(9) = 27π cm².',
                'options' => [
                    ['27π cm²', true],
                    ['18π cm²', false],
                    ['36π cm²', false],
                    ['9π cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] The volume of a right circular cylinder of radius 5 cm and height 4 cm (in terms of π) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'π(25)(4) = 100π cm³.',
                'options' => [
                    ['100π cm³', true],
                    ['50π cm³', false],
                    ['40π cm³', false],
                    ['200π cm³', false],
                ],
            ],
            [
                'name' => '[Board S4] The CSA of a cone of radius 5 cm and slant height 13 cm (in terms of π) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'π(5)(13) = 65π cm².',
                'options' => [
                    ['65π cm²', true],
                    ['60π cm²', false],
                    ['90π cm²', false],
                    ['130π cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] Two cubes each of edge 4 cm are joined end to end. The volume of the resulting cuboid is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 64 = 128 cm³.',
                'options' => [
                    ['128 cm³', true],
                    ['64 cm³', false],
                    ['160 cm³', false],
                    ['192 cm³', false],
                ],
            ],
            [
                'name' => '[Board S4] A cylindrical pencil sharpened at one end is a combination of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cone and a cylinder.',
                'options' => [
                    ['a cone and a cylinder', true],
                    ['a sphere and a cylinder', false],
                    ['two cones', false],
                    ['a cuboid and a cone', false],
                ],
            ],
            [
                'name' => '[Board S4] The ratio of the TSA of a solid sphere to the TSA of a solid hemisphere of the same radius is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4πr² : 3πr² = 4 : 3.',
                'options' => [
                    ['4 : 3', true],
                    ['2 : 1', false],
                    ['3 : 4', false],
                    ['1 : 2', false],
                ],
            ],
            [
                'name' => '[Board S4] The ratio of the CSA of a sphere to the CSA of a hemisphere of the same radius is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4πr² : 2πr² = 2 : 1.',
                'options' => [
                    ['2 : 1', true],
                    ['4 : 3', false],
                    ['1 : 2', false],
                    ['3 : 2', false],
                ],
            ],
            [
                'name' => '[Board S4] If the volume and surface area of a sphere are numerically equal, its radius is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(4/3)πr³ = 4πr² → r = 3 units.',
                'options' => [
                    ['3 units', true],
                    ['2 units', false],
                    ['4 units', false],
                    ['6 units', false],
                ],
            ],
            [
                'name' => '[Board S4] The number of spheres of radius 1 cm that can be formed by melting a solid sphere of radius 3 cm is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(3/1)³ = 27.',
                'options' => [
                    ['27', true],
                    ['9', false],
                    ['3', false],
                    ['81', false],
                ],
            ],
            [
                'name' => '[Board S4] A shuttlecock used for playing badminton has the shape of the combination of:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A frustum of a cone and a hemisphere.',
                'options' => [
                    ['a frustum of a cone and a hemisphere', true],
                    ['a cylinder and a sphere', false],
                    ['a cuboid and a cone', false],
                    ['two cubes', false],
                ],
            ],
            [
                'name' => '[Board S4] If a solid cube has TSA = 294 cm², its edge length is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6a² = 294 → a² = 49 → a = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['6 cm', false],
                    ['8 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] The volume of a cuboid of dimensions 10 cm × 8 cm × 5 cm is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 8 × 5 = 400 cm³.',
                'options' => [
                    ['400 cm³', true],
                    ['340 cm³', false],
                    ['200 cm³', false],
                    ['450 cm³', false],
                ],
            ],
            [
                'name' => '[Board S4] A cone of height 12 cm and radius 5 cm has slant height:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(144 + 25) = 13 cm.',
                'options' => [
                    ['13 cm', true],
                    ['17 cm', false],
                    ['11 cm', false],
                    ['15 cm', false],
                ],
            ],
            [
                'name' => '[Board S4] If the base radius of a cylinder is tripled while keeping height constant, its volume becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3² = 9 times.',
                'options' => [
                    ['9 times', true],
                    ['3 times', false],
                    ['6 times', false],
                    ['27 times', false],
                ],
            ],
            [
                'name' => '[Board S4] A cone has radius r and height h. A cylinder has the same radius r and height h. Their CSA ratio is NOT constant unless h/r is fixed, while V(cone)/V(cylinder) is always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1/3.',
                'options' => [
                    ['1/3', true],
                    ['1/2', false],
                    ['2/3', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S4] The total surface area of a solid hemisphere of radius r is equal to how many times the area of a circle of radius r?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3πr² / πr² = 3.',
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['4', false],
                    ['1.5', false],
                ],
            ],
            [
                'name' => '[Board S4] A hemispherical bowl has inner radius 10.5 cm. Its inner curved surface area (π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × (22/7) × 10.5 × 10.5 = 693 cm².',
                'options' => [
                    ['693 cm²', true],
                    ['346.5 cm²', false],
                    ['1039.5 cm²', false],
                    ['1386 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): If a cylinder and a cone have equal base radii and equal heights, the volume of the cylinder is 3 times the volume of the cone. Reason (R): V(cylinder) = πr²h and V(cone) = (1/3)πr²h.',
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
                'name' => '[Board S4] Assertion (A): Two cubes of side 2 cm joined end to end have a volume of 16 cm³ and TSA of 48 cm². Reason (R): Two hidden square faces of area 4 cm² each are removed from the combined surface.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (TSA = 2(24) − 8 = 40 cm², not 48 cm²). R is true.',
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
                'name' => '[Board S4] Find the volume of a solid composed of a hemisphere of radius 3 cm surmounted by a cone of height 6 cm (in terms of π).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(2/3)π(27) + (1/3)π(9)(6) = 18π + 18π = 36π cm³.',
                'options' => [
                    ['36π cm³', true],
                    ['27π cm³', false],
                    ['45π cm³', false],
                    ['18π cm³', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the TSA of a solid cylinder of radius 3.5 cm and height 10 cm (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2πr(h + r) = 2 × (22/7) × 3.5 × 13.5 = 297 cm².',
                'options' => [
                    ['297 cm²', true],
                    ['220 cm²', false],
                    ['275 cm²', false],
                    ['308 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] Two cubes each of edge 7 cm are joined end to end. Find the TSA of the resulting cuboid.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '10 × 7² = 10 × 49 = 490 cm².',
                'options' => [
                    ['490 cm²', true],
                    ['588 cm²', false],
                    ['392 cm²', false],
                    ['441 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] A cylindrical container of radius 7 cm and height 12 cm is filled with juice. Find its capacity in cm³ (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '154 × 12 = 1848 cm³.',
                'options' => [
                    ['1848 cm³', true],
                    ['1540 cm³', false],
                    ['1728 cm³', false],
                    ['1928 cm³', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the curved surface area of a toy made of a hemisphere (r = 5 cm) surmounted by a cone of slant height 13 cm (in terms of π).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2π(25) + π(5)(13) = 50π + 65π = 115π cm².',
                'options' => [
                    ['115π cm²', true],
                    ['90π cm²', false],
                    ['140π cm²', false],
                    ['105π cm²', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] A wooden box is a cuboid of dimensions 12 × 8 × 4 cm with a hemispherical depression of radius 2 cm on top (π = 3.14). Find its outer TSA.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Cuboid TSA = 2(96 + 32 + 48) = 352 cm². Add πr² = 3.14 × 4 = 12.56 cm². Total = 364.56 cm².',
                'options' => [
                    ['364.56 cm²', true],
                    ['352.00 cm²', false],
                    ['339.44 cm²', false],
                    ['377.12 cm²', false],
                ],
            ],
            [
                'name' => '[Board S4] A solid iron sphere of radius 6 cm is melted and recast into small spherical balls of radius 2 cm. How many balls are obtained?',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(6/2)³ = 3³ = 27 balls.',
                'options' => [
                    ['27', true],
                    ['9', false],
                    ['18', false],
                    ['36', false],
                ],
            ],
            [
                'name' => '[Board S4] A tent is a cylinder of radius 6 m and height 5 m topped by a cone of height 8 m (π = 3.14). Find the canvas area required.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l = √(36 + 64) = 10 m. Area = πr(2h + l) = 3.14 × 6 × 20 = 376.8 m².',
                'options' => [
                    ['376.8 m²', true],
                    ['356.8 m²', false],
                    ['396.8 m²', false],
                    ['188.4 m²', false],
                ],
            ],
            [
                'name' => '[Board S4] A hemispherical bowl of radius 9 cm is full of liquid. It is poured into cylindrical bottles of diameter 3 cm and height 4 cm. How many bottles are needed?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Bowl = (2/3)π(729) = 486π. Bottle = π(1.5²)(4) = 9π. Number = 486/9 = 54.',
                'options' => [
                    ['54', true],
                    ['48', false],
                    ['60', false],
                    ['36', false],
                ],
            ],
            [
                'name' => '[Board S4] A cylindrical pipe of radius 7 cm and height 20 cm has a hemispherical depression scooped out at both ends (π = 22/7). Find the volume of the remaining solid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Cylinder = 3080 cm³. Two hemispheres (1 sphere) = 1437.33 cm³. Remaining = 1642.67 cm³.',
                'options' => [
                    ['1642.67 cm³', true],
                    ['1542.67 cm³', false],
                    ['2361.33 cm³', false],
                    ['1437.33 cm³', false],
                ],
            ],
            [
                'name' => '[Board S4] A solid toy is a cylinder (r = 2 cm, h = 6 cm) topped by a cone (r = 2 cm, h = 3 cm). Find its volume in terms of π.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'π(4)(6) + (1/3)π(4)(3) = 24π + 4π = 28π cm³.',
                'options' => [
                    ['28π cm³', true],
                    ['36π cm³', false],
                    ['24π cm³', false],
                    ['32π cm³', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] A metallic sphere of radius 10.5 cm is melted and recast into small cones each of radius 3.5 cm and height 3 cm. Find the number of cones.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'V_sphere = (4/3)π(10.5³). V_cone = (1/3)π(3.5²)(3). Ratio = 4 × (10.5/3.5)² × (10.5/3) = 4 × 9 × 3.5 = 126.',
                'options' => [
                    ['126', true],
                    ['108', false],
                    ['144', false],
                    ['96', false],
                ],
            ],
            [
                'name' => '[Board S4] A well of diameter 7 m is dug 20 m deep and the earth is spread evenly on a rectangular platform of 22 m × 14 m (π = 22/7). Find the height of the platform.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Earth volume = (22/7)(3.5²)(20) = 770 m³. Platform area = 308 m². Height = 770/308 = 2.5 m.',
                'options' => [
                    ['2.5 m', true],
                    ['2.0 m', false],
                    ['3.0 m', false],
                    ['3.5 m', false],
                ],
            ],
            [
                'name' => '[Board S4] A copper rod of diameter 1 cm and length 8 cm is drawn into a wire of length 18 m of uniform thickness. Find the thickness (diameter) of the wire.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'π(0.5²)(8) = πr²(1800) → r² = 2/1800 = 1/900 → r = 1/30 cm → diameter = 1/15 cm (≈ 0.67 mm).',
                'options' => [
                    ['1/15 cm (≈ 0.67 mm)', true],
                    ['1/30 cm (≈ 0.33 mm)', false],
                    ['1/10 cm (1 mm)', false],
                    ['1/20 cm (0.5 mm)', false],
                ],
            ],
            [
                'name' => '[Board S4] A solid cube of side 14 cm has a hemispherical depression of maximum diameter cut out from its top face (π = 22/7). Find the volume of the remaining solid.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Cube = 2744 cm³. Hemisphere (r = 7) = 718.67 cm³. Remaining = 2744 − 718.67 = 2025.33 cm³.',
                'options' => [
                    ['2025.33 cm³', true],
                    ['2125.33 cm³', false],
                    ['1925.33 cm³', false],
                    ['2044.00 cm³', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Juice Glass): A cylindrical glass has radius 3 cm and height 10 cm with a raised hemispherical base of radius 3 cm (π = 3.14). Find: (i) apparent capacity, (ii) actual capacity.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) π(9)(10) = 90π = 282.6 cm³. (ii) Hemisphere = 18π = 56.52 cm³. Actual = 282.6 − 56.52 = 226.08 cm³.',
                'options' => [
                    ['(i) 282.6 cm³, (ii) 226.08 cm³', true],
                    ['(i) 282.6 cm³, (ii) 169.56 cm³', false],
                    ['(i) 272.6 cm³, (ii) 216.08 cm³', false],
                    ['(i) 282.6 cm³, (ii) 236.08 cm³', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Camping Tent): A tent has a cylindrical base of radius 3.5 m and height 4 m topped by a cone of slant height 5 m (π = 22/7). Find: (i) canvas area of cylindrical part, (ii) total canvas area (without base).',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2 × (22/7) × 3.5 × 4 = 88 m². (ii) Cone CSA = (22/7)(3.5)(5) = 55 m² → Total = 143 m².',
                'options' => [
                    ['(i) 88 m², (ii) 143 m²', true],
                    ['(i) 88 m², (ii) 133 m²', false],
                    ['(i) 44 m², (ii) 99 m²', false],
                    ['(i) 88 m², (ii) 154 m²', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Marble & Cylinder): A cylinder of radius 4 cm contains water. Four spherical marbles of radius 1 cm are dropped in and fully submerged. Find: (i) volume of 1 marble (in terms of π), (ii) rise in water level in the cylinder.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (4/3)π cm³. (ii) 4 × (4/3)π = π(16)h → h = 1/3 cm.',
                'options' => [
                    ['(i) (4/3)π cm³, (ii) 1/3 cm', true],
                    ['(i) (4/3)π cm³, (ii) 2/3 cm', false],
                    ['(i) (2/3)π cm³, (ii) 1/6 cm', false],
                    ['(i) 4π cm³, (ii) 1 cm', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Surface Areas and Volumes, Board Set-4', $questionsData);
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
