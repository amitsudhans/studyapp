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

class Class10MathsChapter12SurfaceAreasVolumesBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 12: Surface Areas and Volumes.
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
                'name' => '[Board S3] The volume of a cube of edge 5 cm is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '5³ = 125 cm³.',
                'options' => [
                    ['125 cm³', true],
                    ['150 cm³', false],
                    ['25 cm³', false],
                    ['75 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] The total surface area of a cube of edge 6 cm is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 36 = 216 cm².',
                'options' => [
                    ['216 cm²', true],
                    ['144 cm²', false],
                    ['180 cm²', false],
                    ['36 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] The volume of a cone of radius 3 cm and height 7 cm is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/3)(22/7)(9)(7) = 66 cm³.',
                'options' => [
                    ['66 cm³', true],
                    ['198 cm³', false],
                    ['33 cm³', false],
                    ['132 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] The CSA of a cone of radius 7 cm and slant height 10 cm is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(22/7)(7)(10) = 220 cm².',
                'options' => [
                    ['220 cm²', true],
                    ['440 cm²', false],
                    ['374 cm²', false],
                    ['154 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] The TSA of a solid cone of radius 7 cm and slant height 10 cm is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '220 + 154 = 374 cm².',
                'options' => [
                    ['374 cm²', true],
                    ['220 cm²', false],
                    ['440 cm²', false],
                    ['308 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] The surface area of a sphere of radius 7 cm is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × 154 = 616 cm².',
                'options' => [
                    ['616 cm²', true],
                    ['308 cm²', false],
                    ['462 cm²', false],
                    ['154 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] The CSA of a hemisphere of radius 7 cm is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 154 = 308 cm².',
                'options' => [
                    ['308 cm²', true],
                    ['462 cm²', false],
                    ['616 cm²', false],
                    ['154 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] The radius of a sphere whose volume is 36π cm³ is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(4/3)πr³ = 36π → r³ = 27 → r = 3 cm.',
                'options' => [
                    ['3 cm', true],
                    ['6 cm', false],
                    ['4.5 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] The volume of the largest right circular cone that can be cut out from a cube of edge 6 cm (in terms of π) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 3, h = 6 → (1/3)π(9)(6) = 18π cm³.',
                'options' => [
                    ['18π cm³', true],
                    ['36π cm³', false],
                    ['54π cm³', false],
                    ['12π cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] The volume of the largest sphere that can be carved out of a cube of edge 6 cm (in terms of π) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 3 → (4/3)π(27) = 36π cm³.',
                'options' => [
                    ['36π cm³', true],
                    ['18π cm³', false],
                    ['72π cm³', false],
                    ['12π cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] If the height of a cylinder is halved and its radius is doubled, its volume becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'π(2r)²(h/2) = 2πr²h (doubles).',
                'options' => [
                    ['2 times', true],
                    ['4 times', false],
                    ['unchanged', false],
                    ['half', false],
                ],
            ],
            [
                'name' => '[Board S3] A metallic sphere of radius r is melted and recast into a solid cone of the same radius r. The height of the cone is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(4/3)πr³ = (1/3)πr²h → h = 4r.',
                'options' => [
                    ['4r', true],
                    ['2r', false],
                    ['3r', false],
                    ['r', false],
                ],
            ],
            [
                'name' => '[Board S3] If a cylinder and a cone have equal radii and equal heights, the ratio V(cylinder) : V(cone) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3 : 1.',
                'options' => [
                    ['3 : 1', true],
                    ['1 : 3', false],
                    ['2 : 1', false],
                    ['1 : 2', false],
                ],
            ],
            [
                'name' => '[Board S3] The lateral surface area of a cube of edge 8 cm is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4a² = 4 × 64 = 256 cm².',
                'options' => [
                    ['256 cm²', true],
                    ['384 cm²', false],
                    ['512 cm²', false],
                    ['192 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] The diagonal of a cube of edge 4 cm is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a√3 = 4√3 cm.',
                'options' => [
                    ['4√3 cm', true],
                    ['4√2 cm', false],
                    ['8 cm', false],
                    ['12 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Two hemispheres of radius r are joined to the ends of a cylinder of radius r and height h. The total volume of the solid is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'πr²h + (4/3)πr³.',
                'options' => [
                    ['πr²h + (4/3)πr³', true],
                    ['πr²h + (2/3)πr³', false],
                    ['2πrh + 4πr²', false],
                    ['πr²h + 4πr³', false],
                ],
            ],
            [
                'name' => '[Board S3] The slant height of a cone of radius 6 cm and height 8 cm is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '√(36 + 64) = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['14 cm', false],
                    ['12 cm', false],
                    ['9 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A solid cuboid has dimensions 4 cm × 5 cm × 6 cm. Its TSA is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(20 + 30 + 24) = 2 × 74 = 148 cm².',
                'options' => [
                    ['148 cm²', true],
                    ['120 cm²', false],
                    ['144 cm²', false],
                    ['74 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): Two cubes of edge 3 cm joined end to end form a cuboid of surface area 90 cm². Reason (R): Two square faces of area 9 cm² each are hidden when joined, so SA = 2(54) − 18 = 90 cm².',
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
                'name' => '[Board S3] Assertion (A): If a solid cylinder has a conical cavity hollowed out of the same radius and height, the TSA decreases. Reason (R): The inner curved surface of the cone adds area πrl while only the top circle πr² is removed.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (since l > r, πrl > πr², so TSA increases). R is true.',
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
                'name' => '[Board S3] Find the volume of a solid sphere of radius 3 cm in terms of π.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(4/3)π(27) = 36π cm³.',
                'options' => [
                    ['36π cm³', true],
                    ['27π cm³', false],
                    ['18π cm³', false],
                    ['72π cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the volume of a cone of radius 6 cm and height 7 cm (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/3)(22/7)(36)(7) = 264 cm³.',
                'options' => [
                    ['264 cm³', true],
                    ['792 cm³', false],
                    ['132 cm³', false],
                    ['528 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] Two cubes each of volume 125 cm³ are joined end to end. Find the surface area of the resulting cuboid.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Side = 5 cm. Cuboid = 10 × 5 × 5 cm. SA = 2(50 + 25 + 50) = 250 cm².',
                'options' => [
                    ['250 cm²', true],
                    ['300 cm²', false],
                    ['225 cm²', false],
                    ['200 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A cylinder of radius 7 cm and height 5 cm has its top covered by a hemisphere of the same radius (π = 22/7). Find the CSA (excluding base).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2πr(h + r) = 2 × (22/7) × 7 × 12 = 528 cm².',
                'options' => [
                    ['528 cm²', true],
                    ['440 cm²', false],
                    ['616 cm²', false],
                    ['308 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A cube of side 10 cm is surmounted by a hemisphere of diameter 10 cm (π = 3.14). Find its TSA.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '600 + 3.14(25) = 678.5 cm².',
                'options' => [
                    ['678.5 cm²', true],
                    ['600 cm²', false],
                    ['757 cm²', false],
                    ['650 cm²', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] A solid cylinder of height 8 cm and radius 6 cm has a conical cavity of the same height and radius hollowed out (π = 3.14). Find the TSA of the remaining solid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l = 10 cm. TSA = 2πrh + πr² + πrl = πr(2h + r + l) = 3.14(6)(32) = 602.88 cm².',
                'options' => [
                    ['602.88 cm²', true],
                    ['502.40 cm²', false],
                    ['628.00 cm²', false],
                    ['542.88 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A solid is formed by scooping out two identical hemispheres from the two ends of a cylinder of radius 7 cm and height 14 cm (π = 22/7). Find the volume of the remaining solid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'V = πr²h − (4/3)πr³ = 2156 − 1437.33 = 718.67 cm³.',
                'options' => [
                    ['718.67 cm³', true],
                    ['1437.33 cm³', false],
                    ['616 cm³', false],
                    ['1078 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] How many spherical lead shots of radius 1 cm can be made from a solid lead cube of edge 11 cm? (π = 22/7, round to nearest whole number)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'V_cube = 1331 cm³. V_shot = 88/21 cm³. Number = 1331 × 21 / 88 = 317.6 → 317 complete shots.',
                'options' => [
                    ['317', true],
                    ['300', false],
                    ['330', false],
                    ['280', false],
                ],
            ],
            [
                'name' => '[Board S3] A tent is a cylinder of radius 7 m and height 4 m surmounted by a cone of height 24 m (π = 22/7). Find the slant height of the cone and total canvas area.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l = √(49 + 576) = 25 m. Canvas = 2π(7)(4) + π(7)(25) = 176 + 550 = 726 m².',
                'options' => [
                    ['l = 25 m, area = 726 m²', true],
                    ['l = 25 m, area = 616 m²', false],
                    ['l = 24 m, area = 704 m²', false],
                    ['l = 25 m, area = 880 m²', false],
                ],
            ],
            [
                'name' => '[Board S3] A cylindrical bucket of radius 14 cm and height 20 cm is filled with water. How many litres of water does it hold? (π = 22/7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'V = 616 × 20 = 12,320 cm³ = 12.32 litres.',
                'options' => [
                    ['12.32 litres', true],
                    ['1.232 litres', false],
                    ['123.2 litres', false],
                    ['6.16 litres', false],
                ],
            ],
            [
                'name' => '[Board S3] A solid metal cube of edge 8 cm is melted and recast into a cuboid of length 16 cm and breadth 4 cm. Find the height of the cuboid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'h = 512 / (16 × 4) = 512 / 64 = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['6 cm', false],
                    ['4 cm', false],
                    ['12 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] A solid toy is a hemisphere of radius 6 cm surmounted by a cone of height 8 cm. A right circular cylinder circumscribes the toy. Find the volume of empty space inside the cylinder (in terms of π).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'V_cyl = π(36)(14) = 504π. V_toy = (2/3)π(216) + (1/3)π(36)(8) = 144π + 96π = 240π. Empty = 264π cm³.',
                'options' => [
                    ['264π cm³', true],
                    ['240π cm³', false],
                    ['288π cm³', false],
                    ['192π cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] A rectangular block of wood (20 × 12 × 5 cm) has two cylindrical holes of radius 3.5 cm drilled completely through its 5 cm thickness (π = 22/7). Find the volume of wood left.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Block = 1200 cm³. 2 holes = 2 × 38.5 × 5 = 385 cm³. Remaining = 1200 − 385 = 815 cm³.',
                'options' => [
                    ['815 cm³', true],
                    ['825 cm³', false],
                    ['785 cm³', false],
                    ['1007.5 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] A conical vessel of radius 6 cm and height 12 cm is completely filled with water. This water is poured into a cylinder of radius 6 cm. Find the height of water in the cylinder.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'V_cone = (1/3)V_cyl → h_water = 12/3 = 4 cm.',
                'options' => [
                    ['4 cm', true],
                    ['6 cm', false],
                    ['3 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A capsule has a cylindrical body of length 10 cm and radius 3.5 cm with hemispherical ends (π = 22/7). Find its TSA and volume.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'TSA = 2πr(h + 2r) = 2 × (22/7) × 3.5 × 17 = 374 cm². Volume = πr²h + (4/3)πr³ = 385 + 179.67 = 564.67 cm³.',
                'options' => [
                    ['TSA = 374 cm², volume = 564.67 cm³', true],
                    ['TSA = 374 cm², volume = 485.67 cm³', false],
                    ['TSA = 352 cm², volume = 564.67 cm³', false],
                    ['TSA = 374 cm², volume = 512.33 cm³', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Ice Cream Cone): A cone of radius 3.5 cm and height 12 cm is filled with ice cream and topped with a hemisphere of the same radius (π = 22/7). Find: (i) slant height of the cone, (ii) total volume of ice cream.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) l = √(12.25 + 144) = 12.5 cm. (ii) (1/3)π(3.5²)(12) + (2/3)π(3.5³) = 154 + 89.83 = 243.83 cm³.',
                'options' => [
                    ['(i) 12.5 cm, (ii) 243.83 cm³', true],
                    ['(i) 12.5 cm, (ii) 154 cm³', false],
                    ['(i) 13 cm, (ii) 243.83 cm³', false],
                    ['(i) 12.5 cm, (ii) 223.83 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Water Tank): A cylindrical tank has radius 7 m and height 10 m, topped by a hemispherical dome (π = 22/7). Find: (i) outer surface area (curved parts only), (ii) total volume of the tank.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2πr(h + r) = 44 × 17 = 748 m². (ii) 1540 + 718.67 = 2258.67 m³.',
                'options' => [
                    ['(i) 748 m², (ii) 2258.67 m³', true],
                    ['(i) 748 m², (ii) 1540 m³', false],
                    ['(i) 594 m², (ii) 2258.67 m³', false],
                    ['(i) 748 m², (ii) 2158.67 m³', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Decorative Pillar): A solid pillar is a cylinder of radius 7 cm and height 20 cm with a flat top and bottom (π = 22/7). Find: (i) CSA, (ii) TSA.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2 × (22/7) × 7 × 20 = 880 cm². (ii) 880 + 308 = 1188 cm².',
                'options' => [
                    ['(i) 880 cm², (ii) 1188 cm²', true],
                    ['(i) 880 cm², (ii) 1034 cm²', false],
                    ['(i) 440 cm², (ii) 748 cm²', false],
                    ['(i) 880 cm², (ii) 1288 cm²', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Surface Areas and Volumes, Board Set-3', $questionsData);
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
