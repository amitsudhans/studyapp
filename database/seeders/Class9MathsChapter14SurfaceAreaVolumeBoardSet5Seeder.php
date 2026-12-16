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

class Class9MathsChapter14SurfaceAreaVolumeBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 14: Math of Space: Surface Area and Volume.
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
                'name' => 'Chapter 14: Math of Space: Surface Area and Volume',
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
                'name' => '[Board S5] What is the volume of a cube whose total surface area is 24 cm²?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6a² = 24 ⇒ a² = 4 ⇒ a = 2 cm. Volume = a³ = 8 cm³.',
                'options' => [
                    ['8 cm³', true],
                    ['4 cm³', false],
                    ['16 cm³', false],
                    ['12 cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] How many faces, edges, and vertices does a cuboid have?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cuboid has 6 rectangular faces, 12 edges, and 8 vertices.',
                'options' => [
                    ['6 faces, 12 edges, 8 vertices', true],
                    ['6 faces, 8 edges, 12 vertices', false],
                    ['4 faces, 12 edges, 8 vertices', false],
                    ['8 faces, 12 edges, 6 vertices', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the volume of a cylinder with base area 154 cm² and height 10 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Volume = area of base × height = 154 × 10 = 1540 cm³.',
                'options' => [
                    ['1540 cm³', true],
                    ['770 cm³', false],
                    ['3080 cm³', false],
                    ['154 cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] A cylinder and a cone have equal radii and equal volumes. If the height of the cylinder is 5 cm, what is the height of the cone?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'πr²(5) = (1/3)πr²h_cone ⇒ h_cone = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['5 cm', false],
                    ['10 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the curved surface area of a solid hemisphere of diameter 2r?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Radius is r, so curved surface area = 2πr².',
                'options' => [
                    ['2πr²', true],
                    ['3πr²', false],
                    ['4πr²', false],
                    ['8πr²', false],
                ],
            ],
            [
                'name' => '[Board S5] A solid sphere of radius r is cut into two equal hemispheres. By how much does the total surface area increase?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Original SA = 4πr². Two solid hemispheres have total SA = 2 × 3πr² = 6πr². Increase = 2πr² (two new circular faces).',
                'options' => [
                    ['2πr²', true],
                    ['πr²', false],
                    ['4πr²', false],
                    ['3πr²', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the volume of a cone of height 9 cm and base radius 4 cm in terms of π?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V = (1/3)π(4²)(9) = 3 × 16π = 48π cm³.',
                'options' => [
                    ['48π cm³', true],
                    ['144π cm³', false],
                    ['36π cm³', false],
                    ['24π cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following is the correct conversion between m³ and litres?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 m³ = 1000 litres (1 kilolitre).',
                'options' => [
                    ['1 m³ = 1000 litres', true],
                    ['1 m³ = 100 litres', false],
                    ['1 m³ = 10 litres', false],
                    ['1 m³ = 10,000 litres', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the total surface area of a cone with radius 6 cm and slant height 14 cm in terms of π?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'TSA = πr(l + r) = π × 6 × (14 + 6) = 120π cm².',
                'options' => [
                    ['120π cm²', true],
                    ['84π cm²', false],
                    ['96π cm²', false],
                    ['144π cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] For a sphere of radius r, what is the ratio of its volume to its surface area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V / SA = [(4/3)πr³] / [4πr²] = r / 3.',
                'options' => [
                    ['r / 3', true],
                    ['3 / r', false],
                    ['r / 2', false],
                    ['r / 4', false],
                ],
            ],
            [
                'name' => '[Board S5] A rectangular sheet of paper 44 cm × 18 cm is rolled along its length to form a cylinder. What is the circumference of the cylinder’s base?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'When rolled along its length, the length (44 cm) becomes the circumference of the circular base.',
                'options' => [
                    ['44 cm', true],
                    ['18 cm', false],
                    ['22 cm', false],
                    ['7 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the volume of the largest cone that can fit inside a cylinder of radius 3 cm and height 7 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V = (1/3)πr²h = (1/3) × (22/7) × 9 × 7 = 66 cm³.',
                'options' => [
                    ['66 cm³', true],
                    ['198 cm³', false],
                    ['44 cm³', false],
                    ['132 cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] A painted 3 cm × 3 cm × 3 cm cube is cut into 27 unit cubes. How many unit cubes have NO face painted?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Interior unpainted cubes = (n − 2)³ = (3 − 2)³ = 1³ = 1.',
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['6', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S5] How many unit cubes in a painted 3 cm × 3 cm × 3 cm cube have 3 faces painted?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every cube has 8 corners, so 8 unit cubes always have 3 faces painted (for n ≥ 2).',
                'options' => [
                    ['8', true],
                    ['6', false],
                    ['12', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S5] If the height of a cone is halved and its base radius is doubled, how does its volume change?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V_new = (1/3)π(2r)²(h/2) = 2 × (1/3)πr²h = 2V (it doubles).',
                'options' => [
                    ['Doubles', true],
                    ['Remains unchanged', false],
                    ['Quadruples', false],
                    ['Halves', false],
                ],
            ],
            [
                'name' => '[Board S5] A cuboid of volume 120 cm³ has length 6 cm and width 4 cm. What is its height?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'h = V / (l × w) = 120 / 24 = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['6 cm', false],
                    ['4 cm', false],
                    ['10 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A solid cone has base radius 1 cm and height 1 cm. What is its slant height?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'l = √(1² + 1²) = √2 cm.',
                'options' => [
                    ['√2 cm', true],
                    ['2 cm', false],
                    ['1 cm', false],
                    ['√3 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] Approximately how many litres are in 1 cubic foot (1 ft³)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 ft³ ≈ 28.3 litres (since 1 ft = 30.48 cm, 30.48³ ≈ 28,317 cm³ ≈ 28.3 L).',
                'options' => [
                    ['28.3 litres', true],
                    ['10 litres', false],
                    ['100 litres', false],
                    ['15.9 litres', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): The volume of a pyramid with a square base of side s and height h is (1/3)s²h. Reason (R): The volume of any pyramid is one-third the product of its base area and vertical height.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R directly explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): Cutting a solid sphere into two equal hemispheres keeps the total surface area unchanged. Reason (R): When a sphere is cut in half, two new flat circular surfaces are exposed.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Cutting exposes two new circles of area πr² each, increasing total surface area from 4πr² to 6πr². Thus A is false and R is true.',
                'options' => [
                    ['A is false, but R is true.', true],
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Find the volume of a cylindrical tank of radius 1.4 m and height 5 m. (Use π = 22/7)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'V = (22/7) × 1.4 × 1.4 × 5 = 22 × 0.2 × 7 = 30.8 m³.',
                'options' => [
                    ['30.8 m³', true],
                    ['44.0 m³', false],
                    ['15.4 m³', false],
                    ['61.6 m³', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the curved surface area of a cone with diameter 14 cm and height 24 cm. (Use π = 22/7)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r = 7 cm, h = 24 cm. l = √(7² + 24²) = 25 cm. CSA = (22/7) × 7 × 25 = 550 cm².',
                'options' => [
                    ['550 cm²', true],
                    ['704 cm²', false],
                    ['528 cm²', false],
                    ['440 cm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A sphere and a hemisphere have the same total surface area. If the sphere has radius r, what is the ratio of their radii (r_sphere : r_hemisphere)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4πr² = 3πR² ⇒ r² / R² = 3 / 4 ⇒ r / R = √3 / 2.',
                'options' => [
                    ['√3 : 2', true],
                    ['3 : 4', false],
                    ['2 : √3', false],
                    ['1 : 2', false],
                ],
            ],
            [
                'name' => '[Board S5] A cuboid has dimensions 6 cm × 4 cm × 3 cm. Find the length of its longest internal rod (space diagonal).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'd = √(6² + 4² + 3²) = √(36 + 16 + 9) = √61 cm.',
                'options' => [
                    ['√61 cm', true],
                    ['13 cm', false],
                    ['√52 cm', false],
                    ['√72 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A hemispherical dome has inner radius 7 m. Find the area to be whitewashed inside it. (Use π = 22/7)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Inner CSA = 2πr² = 2 × (22/7) × 7 × 7 = 308 m².',
                'options' => [
                    ['308 m²', true],
                    ['462 m²', false],
                    ['616 m²', false],
                    ['154 m²', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] A rectangular sheet of paper 44 cm × 18 cm is rolled along its length to form an open cylinder. Find the volume of the cylinder formed. (Use π = 22/7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2πr = 44 ⇒ r = 7 cm, h = 18 cm. V = (22/7) × 7² × 18 = 154 × 18 = 2772 cm³.',
                'options' => [
                    ['2772 cm³', true],
                    ['1386 cm³', false],
                    ['792 cm³', false],
                    ['2156 cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] A solid cube of edge 8 cm is cut into 8 equal smaller cubes. What is the ratio of the surface area of the large cube to the surface area of ONE smaller cube?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each small cube has edge 8 / 2 = 4 cm. SA_large / SA_small = 8² / 4² = 64 / 16 = 4 : 1.',
                'options' => [
                    ['4 : 1', true],
                    ['8 : 1', false],
                    ['2 : 1', false],
                    ['1 : 4', false],
                ],
            ],
            [
                'name' => '[Board S5] The curved surface area of a cone is 188.4 m² and its base radius is 6 m. Find its vertical height. (Use π = 3.14)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'πrl = 188.4 ⇒ 3.14 × 6 × l = 188.4 ⇒ 18.84l = 188.4 ⇒ l = 10 m. Height h = √(10² − 6²) = √64 = 8 m.',
                'options' => [
                    ['8 m', true],
                    ['10 m', false],
                    ['6 m', false],
                    ['9 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A cylindrical bucket 32 cm high and with radius of base 18 cm is filled with sand. The bucket is emptied on the ground and a conical heap of height 24 cm is formed. Find the radius of the conical heap.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'π(18²)(32) = (1/3)πR²(24) ⇒ 324 × 32 = 8R² ⇒ R² = 324 × 4 = 1296 ⇒ R = 36 cm.',
                'options' => [
                    ['36 cm', true],
                    ['18 cm', false],
                    ['24 cm', false],
                    ['30 cm', false],
                ],
            ],
            [
                'name' => '[Board S5] A solid metallic sphere of radius 3 cm is melted and recast into a thin cylindrical wire of diameter 2 mm. Find the length of the wire in metres.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Wire radius r = 1 mm = 0.1 cm. V_sphere = (4/3)π(27) = 36π cm³. V_wire = π(0.1)²h = 0.01πh. Equating: h = 36 / 0.01 = 3600 cm = 36 m.',
                'options' => [
                    ['36 m', true],
                    ['3.6 m', false],
                    ['72 m', false],
                    ['18 m', false],
                ],
            ],
            [
                'name' => '[Board S5] A hemispherical bowl has outer radius 5.25 cm and thickness 0.25 cm. Find the outer curved surface area of the bowl. (Use π = 22/7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Outer radius R = 5.25 cm = 21/4 cm. Outer CSA = 2 × (22/7) × (21/4) × (21/4) = 173.25 cm².',
                'options' => [
                    ['173.25 cm²', true],
                    ['86.625 cm²', false],
                    ['157.50 cm²', false],
                    ['192.50 cm²', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A wooden box (with a lid) has external dimensions 36 cm × 25 cm × 16.5 cm and is made of wood 1.5 cm thick. Find the internal volume of the box.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Subtract 2 × 1.5 = 3 cm from each dimension: internal length = 33 cm, internal width = 22 cm, internal height = 13.5 cm. Internal volume = 33 × 22 × 13.5 = 9801 cm³.',
                'options' => [
                    ['9801 cm³', true],
                    ['14,850 cm³', false],
                    ['8640 cm³', false],
                    ['10,240 cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] A medicine capsule is in the shape of a cylinder with two hemispheres stuck to each of its ends. The length of the entire capsule is 14 mm and the diameter is 5 mm. Find its total surface area. (Use π = 22/7)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Radius r = 2.5 mm. Height of cylinder h = 14 − 2(2.5) = 9 mm. Total SA = 2πrh + 4πr² = 2πr(h + 2r) = 2 × (22/7) × 2.5 × (9 + 5) = 2 × (22/7) × 2.5 × 14 = 220 mm².',
                'options' => [
                    ['220 mm²', true],
                    ['180 mm²', false],
                    ['240 mm²', false],
                    ['198 mm²', false],
                ],
            ],
            [
                'name' => '[Board S5] A right circular cone of radius 8 cm and height 15 cm is melted and recast into small spheres each of radius 2 cm. How many complete spheres can be made?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'V_cone = (1/3)π(8²)(15) = 320π cm³. V_sphere = (4/3)π(2³) = (32/3)π cm³. Number of spheres = 320π / (32π/3) = 10 × 3 = 30 spheres.',
                'options' => [
                    ['30 spheres', true],
                    ['15 spheres', false],
                    ['24 spheres', false],
                    ['40 spheres', false],
                ],
            ],
            [
                'name' => '[Board S5] The curved surface area of a cylindrical pillar is 264 m² and its volume is 924 m³. Find the ratio of its diameter to its height (d : h).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'V / CSA = (πr²h) / (2πrh) = r / 2 = 924 / 264 = 3.5 ⇒ r = 7 m (diameter d = 14 m). From 2πrh = 264: 2 × (22/7) × 7 × h = 264 ⇒ h = 6 m. Ratio d : h = 14 : 6 = 7 : 3.',
                'options' => [
                    ['7 : 3', true],
                    ['7 : 6', false],
                    ['3 : 7', false],
                    ['2 : 1', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study — Rainwater Harvesting Tank: A flat roof of area 200 m² receives 5 cm (0.05 m) of rainfall. All collected water drains into a cylindrical tank of radius 2 m. Ignoring wastage, approximately how high does the water rise in the tank? (Use π = 3.14)',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Volume of rain = 200 × 0.05 = 10 m³. Tank base area = 3.14 × 2² = 12.56 m². Rise in height h = 10 / 12.56 ≈ 0.80 m (80 cm).',
                'options' => [
                    ['About 0.80 m (80 cm)', true],
                    ['About 1.60 m', false],
                    ['About 0.40 m', false],
                    ['About 1.25 m', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study — Wooden Pencil Stand: A solid wooden cuboid of dimensions 15 cm × 10 cm × 3.5 cm has 4 identical conical depressions of radius 0.5 cm and depth 1.4 cm drilled out to hold pens. What is the volume of wood removed? (Use π = 22/7)',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Volume of 1 cone = (1/3) × (22/7) × (0.5)² × 1.4 = 1.1/3 ≈ 0.367 cm³. Volume of 4 cones = 4 × 1.1/3 = 4.4/3 ≈ 1.47 cm³.',
                'options' => [
                    ['1.47 cm³', true],
                    ['4.40 cm³', false],
                    ['0.37 cm³', false],
                    ['2.93 cm³', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study — Comparing Solids of Equal Volume: Cube A has edge 6 cm, while Cuboid B has dimensions 9 cm × 6 cm × 4 cm. Which solid requires less wrapping paper and by how many cm²?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Both have volume 216 cm³. SA of Cube A = 6 × 6² = 216 cm². SA of Cuboid B = 2(9×6 + 6×4 + 9×4) = 2(54 + 24 + 36) = 228 cm². Cube A requires 12 cm² less wrapping paper.',
                'options' => [
                    ['Cube A, by 12 cm²', true],
                    ['Cuboid B, by 12 cm²', false],
                    ['Both require the exact same area', false],
                    ['Cube A, by 24 cm²', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Math of Space: Surface Area and Volume, Board Set-5',
            $questionsData
        );
    }

    /**
     * @param  array<int, array{name: string, description: string, marks: int, solution: string, options: array<int, array{0: string, 1: bool}>, preserve_order?: bool}>  $questionsData
     */
    private function seedExam(
        User $admin,
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
                    'standard_id' => $standard->id,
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
