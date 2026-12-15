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

class Class10MathsChapter12SurfaceAreasVolumesBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 12: Surface Areas and Volumes.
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
                'name' => '[Board S5] The TSA of a cube of edge 7 cm is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6 × 49 = 294 cm².',
                'options' => [
                    ['294 cm²', true],
                    ['343 cm³', false],
                    ['196 cm²', false],
                    ['245 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] The volume of a sphere of radius 1 cm (in terms of π) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(4/3)π cm³.',
                'options' => [
                    ['(4/3)π cm³', true],
                    ['(2/3)π cm³', false],
                    ['4π cm³', false],
                    ['π cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] The CSA of a cone of radius 4 cm and height 3 cm (in terms of π) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'l = 5 cm → π(4)(5) = 20π cm².',
                'options' => [
                    ['20π cm²', true],
                    ['12π cm²', false],
                    ['16π cm²', false],
                    ['36π cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] The volume of a cone of radius 4 cm and height 3 cm (in terms of π) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/3)π(16)(3) = 16π cm³.',
                'options' => [
                    ['16π cm³', true],
                    ['48π cm³', false],
                    ['20π cm³', false],
                    ['12π cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] A cone and a hemisphere have equal radii r. If the volume of the cone equals the volume of the hemisphere, the height of the cone is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/3)πr²h = (2/3)πr³ → h = 2r.',
                'options' => [
                    ['2r', true],
                    ['r', false],
                    ['3r', false],
                    ['4r', false],
                ],
            ],
            [
                'name' => '[Board S5] The volume of a solid cylinder of diameter 14 cm and height 5 cm is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 7 cm → 154 × 5 = 770 cm³.',
                'options' => [
                    ['770 cm³', true],
                    ['1540 cm³', false],
                    ['385 cm³', false],
                    ['440 cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] The CSA of a cylinder of diameter 14 cm and height 5 cm is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '44 × 5 = 220 cm².',
                'options' => [
                    ['220 cm²', true],
                    ['440 cm²', false],
                    ['528 cm²', false],
                    ['770 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Two cubes each of edge 10 cm are joined end to end. The surface area of the resulting cuboid is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '10 × 10² = 1000 cm².',
                'options' => [
                    ['1000 cm²', true],
                    ['1200 cm²', false],
                    ['800 cm²', false],
                    ['900 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] The surface area of a solid hemisphere of diameter 14 cm is: (π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 7 cm → 3πr² = 462 cm².',
                'options' => [
                    ['462 cm²', true],
                    ['308 cm²', false],
                    ['616 cm²', false],
                    ['154 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] If the radius of a cone is doubled and height is kept constant, its volume becomes:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2² = 4 times.',
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['8 times', false],
                    ['unchanged', false],
                ],
            ],
            [
                'name' => '[Board S5] A solid hemisphere of radius r is cut into two equal quarters of a sphere. Each piece has volume:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/4) × (4/3)πr³ = (1/3)πr³.',
                'options' => [
                    ['(1/3)πr³', true],
                    ['(2/3)πr³', false],
                    ['(1/6)πr³', false],
                    ['πr³', false],
                ],
            ],
            [
                'name' => '[Board S5] The length of the longest rod that can be placed inside a cube of side 10 cm is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Space diagonal = a√3 = 10√3 cm.',
                'options' => [
                    ['10√3 cm', true],
                    ['10√2 cm', false],
                    ['20 cm', false],
                    ['30 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] If two cylinders have equal heights and radii in the ratio 2 : 3, the ratio of their volumes is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2² : 3² = 4 : 9.',
                'options' => [
                    ['4 : 9', true],
                    ['2 : 3', false],
                    ['8 : 27', false],
                    ['9 : 4', false],
                ],
            ],
            [
                'name' => '[Board S5] If two cylinders have equal heights and radii in the ratio 2 : 3, the ratio of their CSAs is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 : 3.',
                'options' => [
                    ['2 : 3', true],
                    ['4 : 9', false],
                    ['8 : 27', false],
                    ['3 : 2', false],
                ],
            ],
            [
                'name' => '[Board S5] A cube has volume 512 cm³. Its edge length is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '8³ = 512 → a = 8 cm.',
                'options' => [
                    ['8 cm', true],
                    ['6 cm', false],
                    ['9 cm', false],
                    ['12 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] The base area of a cone is 154 cm² and its height is 12 cm. Its volume is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/3)(154)(12) = 616 cm³.',
                'options' => [
                    ['616 cm³', true],
                    ['1848 cm³', false],
                    ['308 cm³', false],
                    ['462 cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] A capsule has length 16 mm and diameter 6 mm. The length of its cylindrical middle part is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '16 − 6 = 10 mm.',
                'options' => [
                    ['10 mm', true],
                    ['13 mm', false],
                    ['12 mm', false],
                    ['8 mm', false],
                ],
            ],
            [
                'name' => '[Board S5] The volume of a cuboid is 360 cm³. If its length is 12 cm and breadth is 6 cm, its height is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '360 / 72 = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['6 cm', false],
                    ['4 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The volume of a solid cylinder is πr²h. Reason (R): A cylinder can be viewed as a stack of circular discs each of area πr² piled to height h.',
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
                'name' => '[Board S5] Assertion (A): The CSA of a hemisphere equals the TSA of a solid hemisphere. Reason (R): A solid hemisphere also has a flat circular base of area πr².',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (CSA = 2πr², TSA = 3πr²). R is true.',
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
                'name' => '[Board S5] Find the TSA of a solid capsule of length 16 mm and diameter 6 mm (in terms of π).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r = 3, h = 10. TSA = 2πr(h + 2r) = 2π(3)(16) = 96π mm².',
                'options' => [
                    ['96π mm²', true],
                    ['60π mm²', false],
                    ['78π mm²', false],
                    ['84π mm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the volume of a solid composed of a cylinder (r = 5 cm, h = 8 cm) and a hemisphere (r = 5 cm) on top, in terms of π.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'π(25)(8) + (2/3)π(125) = 200π + (250/3)π = (850/3)π cm³.',
                'options' => [
                    ['(850/3)π cm³', true],
                    ['(750/3)π cm³', false],
                    ['(650/3)π cm³', false],
                    ['300π cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] A cone of radius 6 cm and height 8 cm is mounted on a hemisphere of radius 6 cm. Find its TSA in terms of π.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'l = 10 cm. TSA = 60π + 72π = 132π cm².',
                'options' => [
                    ['132π cm²', true],
                    ['120π cm²', false],
                    ['144π cm²', false],
                    ['96π cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the surface area of a solid sphere of radius 7 cm (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 × (22/7) × 49 = 616 cm².',
                'options' => [
                    ['616 cm²', true],
                    ['308 cm²', false],
                    ['462 cm²', false],
                    ['154 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the volume of a cuboid of dimensions 9 cm × 6 cm × 4 cm and the edge of a cube of equal volume.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'V = 216 cm³ → edge = ∛216 = 6 cm.',
                'options' => [
                    ['V = 216 cm³, edge = 6 cm', true],
                    ['V = 216 cm³, edge = 8 cm', false],
                    ['V = 196 cm³, edge = 6 cm', false],
                    ['V = 216 cm³, edge = 9 cm', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] A vessel is a hollow hemisphere of radius 10 cm mounted by a hollow cylinder of height 8 cm (π = 3.14). Find its inner surface area.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2πr(h + r) = 2 × 3.14 × 10 × 18 = 1130.4 cm².',
                'options' => [
                    ['1130.4 cm²', true],
                    ['1030.4 cm²', false],
                    ['1230.4 cm²', false],
                    ['628.0 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A solid cylinder of radius 7 cm and height 24 cm has a conical cavity of the same radius and height hollowed out (π = 22/7). Find the TSA of the remaining solid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l = 25 cm. TSA = 2πrh + πr² + πrl = 1056 + 154 + 550 = 1760 cm².',
                'options' => [
                    ['1760 cm²', true],
                    ['1606 cm²', false],
                    ['1860 cm²', false],
                    ['1540 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] Two solid cones of radius 3 cm and height 4 cm are attached to the two ends of a cylinder of radius 3 cm and height 10 cm. Find the total volume (in terms of π).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'π(9)(10) + 2 × (1/3)π(9)(4) = 90π + 24π = 114π cm³.',
                'options' => [
                    ['114π cm³', true],
                    ['102π cm³', false],
                    ['126π cm³', false],
                    ['96π cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] A metallic sphere of radius 4.2 cm is melted and recast into a cylinder of radius 6 cm. Find the height of the cylinder.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(4/3)(4.2³) = 36h → 98.784 = 36h → h = 2.744 cm.',
                'options' => [
                    ['2.744 cm', true],
                    ['2.544 cm', false],
                    ['3.044 cm', false],
                    ['2.144 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A solid cuboid (10 × 10 × 5 cm) has a hemisphere of radius 3.5 cm placed on top (π = 22/7). Find its TSA.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Cuboid TSA = 2(100 + 50 + 50) = 400 cm². Add πr² = 38.5 cm². Total = 438.5 cm².',
                'options' => [
                    ['438.5 cm²', true],
                    ['400 cm²', false],
                    ['477 cm²', false],
                    ['428.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A hemispherical depression is scooped out from one end of a solid cylinder of radius 7 cm and height 14 cm (π = 22/7). Find the volume remaining.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2156 − 718.67 = 1437.33 cm³.',
                'options' => [
                    ['1437.33 cm³', true],
                    ['718.67 cm³', false],
                    ['1540.00 cm³', false],
                    ['1237.33 cm³', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A rectangular shed (14 m × 10 m × 6 m) is topped by a half-cylinder of diameter 10 m and length 14 m (π = 22/7). Find the total volume of air it can hold.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Cuboid = 840 m³. Half-cylinder = (1/2)(22/7)(25)(14) = 550 m³. Total = 1390 m³.',
                'options' => [
                    ['1390 m³', true],
                    ['1290 m³', false],
                    ['1490 m³', false],
                    ['1140 m³', false],
                ],
            ],
            [
                'name' => '[Board S5] A wooden toy is a hemisphere of radius 7 cm surmounted by a cone of height 24 cm (π = 22/7). Find its TSA and volume.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'l = 25 cm. TSA = 2πr² + πrl = 308 + 550 = 858 cm². Volume = 718.67 + 1232 = 1950.67 cm³.',
                'options' => [
                    ['TSA = 858 cm², volume = 1950.67 cm³', true],
                    ['TSA = 858 cm², volume = 1850.67 cm³', false],
                    ['TSA = 758 cm², volume = 1950.67 cm³', false],
                    ['TSA = 858 cm², volume = 1900.00 cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] Water flows at 10 m/min through a cylindrical pipe of inner diameter 5 mm into a conical vessel of base diameter 40 cm and depth 24 cm. How long will it take to fill the vessel?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Pipe flow rate/min = π(0.25²)(1000) = 62.5π cm³. Cone V = (1/3)π(400)(24) = 3200π cm³. Time = 3200/62.5 = 51.2 min (51 min 12 s).',
                'options' => [
                    ['51 min 12 s (51.2 min)', true],
                    ['48 min 24 s', false],
                    ['54 min', false],
                    ['45 min 30 s', false],
                ],
            ],
            [
                'name' => '[Board S5] A solid metallic cylinder of radius 6 cm and height 15 cm is melted and recast into toys each consisting of a hemisphere of radius 3 cm surmounted by a cone of height 12 cm. Find the number of toys.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'V_cyl = π(36)(15) = 540π. V_toy = (2/3)π(27) + (1/3)π(9)(12) = 18π + 36π = 54π. Number = 540/54 = 10.',
                'options' => [
                    ['10', true],
                    ['12', false],
                    ['8', false],
                    ['15', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study 1 (Pen Stand): A wooden cuboid (20 × 10 × 4 cm) has 5 conical depressions each of radius 0.7 cm and depth 3 cm (π = 22/7). Find: (i) volume of cuboid, (ii) volume of 5 conical depressions.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 800 cm³. (ii) 5 × (1/3)(22/7)(0.49)(3) = 5 × 1.54 = 7.7 cm³.',
                'options' => [
                    ['(i) 800 cm³, (ii) 7.7 cm³', true],
                    ['(i) 800 cm³, (ii) 15.4 cm³', false],
                    ['(i) 800 cm³, (ii) 1.54 cm³', false],
                    ['(i) 750 cm³, (ii) 7.7 cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 2 (Oil Drum & Dome): A cylindrical storage tank has radius 3.5 m and height 10 m, topped by a hemisphere of radius 3.5 m (π = 22/7). Find: (i) CSA of cylinder, (ii) total curved surface area.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2 × (22/7) × 3.5 × 10 = 220 m². (ii) Dome CSA = 77 m² → Total = 297 m².',
                'options' => [
                    ['(i) 220 m², (ii) 297 m²', true],
                    ['(i) 220 m², (ii) 258.5 m²', false],
                    ['(i) 110 m², (ii) 187 m²', false],
                    ['(i) 220 m², (ii) 374 m²', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study 3 (Glass Test Tube, Fig. 12.3): A test tube is a cylinder of radius 1 cm and height 12 cm closed by a hemisphere of radius 1 cm at the bottom (in terms of π). Find: (i) outer curved surface area, (ii) total liquid capacity.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 2π(1)(12) + 2π(1) = 26π cm². (ii) π(1)(12) + (2/3)π(1) = (38/3)π cm³.',
                'options' => [
                    ['(i) 26π cm², (ii) (38/3)π cm³', true],
                    ['(i) 26π cm², (ii) (34/3)π cm³', false],
                    ['(i) 24π cm², (ii) (38/3)π cm³', false],
                    ['(i) 27π cm², (ii) 12π cm³', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Surface Areas and Volumes, Board Set-5', $questionsData);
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
