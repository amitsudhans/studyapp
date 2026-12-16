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

class Class9MathsChapter14SurfaceAreaVolumeBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 14: Math of Space: Surface Area and Volume.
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
                'name' => '[Board S3] What is the volume of a cube of edge 5 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V = a³ = 5³ = 125 cm³.',
                'options' => [
                    ['125 cm³', true],
                    ['150 cm³', false],
                    ['25 cm³', false],
                    ['75 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the lateral (four-wall) surface area of a cuboid of length l, width w, and height h?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Lateral surface area = perimeter of base × height = 2(l + w)h.',
                'options' => [
                    ['2h(l + w)', true],
                    ['2(lw + wh + hl)', false],
                    ['lwh', false],
                    ['lw', false],
                ],
            ],
            [
                'name' => '[Board S3] A cube has total surface area 150 cm². What is its edge length?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6a² = 150 ⇒ a² = 25 ⇒ a = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['6 cm', false],
                    ['25 cm', false],
                    ['4 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] If the radius of a cylinder is doubled and its height stays the same, its volume becomes how many times the original?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V_new = π(2r)²h = 4πr²h = 4V.',
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['8 times', false],
                    ['Unchanged', false],
                ],
            ],
            [
                'name' => '[Board S3] If the height of a cylinder is doubled and its radius stays the same, its curved surface area becomes how many times the original?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'CSA_new = 2πr(2h) = 2 × (2πrh) = 2 × CSA.',
                'options' => [
                    ['2 times', true],
                    ['4 times', false],
                    ['8 times', false],
                    ['Half', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the slant height of a cone of radius 9 cm and height 12 cm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'l = √(9² + 12²) = √(81 + 144) = √225 = 15 cm.',
                'options' => [
                    ['15 cm', true],
                    ['21 cm', false],
                    ['14 cm', false],
                    ['16 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the curved surface area of a cone with radius 3 cm and slant height 5 cm in terms of π?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'CSA = πrl = π × 3 × 5 = 15π cm².',
                'options' => [
                    ['15π cm²', true],
                    ['12π cm²', false],
                    ['24π cm²', false],
                    ['30π cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A square pyramid has base side 6 cm and height 10 cm. What is its volume?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Base area = 6² = 36 cm². Volume = (1/3) × 36 × 10 = 120 cm³.',
                'options' => [
                    ['120 cm³', true],
                    ['360 cm³', false],
                    ['180 cm³', false],
                    ['60 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the ratio of the total surface area of a solid hemisphere to its curved surface area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'TSA = 3πr² and CSA = 2πr². Ratio = 3πr² : 2πr² = 3 : 2.',
                'options' => [
                    ['3 : 2', true],
                    ['2 : 1', false],
                    ['4 : 3', false],
                    ['3 : 1', false],
                ],
            ],
            [
                'name' => '[Board S3] If the radius of a sphere is tripled, its surface area becomes how many times the original?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'SA ∝ r². Tripling r multiplies SA by 3² = 9.',
                'options' => [
                    ['9 times', true],
                    ['3 times', false],
                    ['27 times', false],
                    ['6 times', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the volume of a sphere of radius 3 cm in terms of π?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V = (4/3)πr³ = (4/3)π(27) = 36π cm³.',
                'options' => [
                    ['36π cm³', true],
                    ['27π cm³', false],
                    ['18π cm³', false],
                    ['108π cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] The edge of a cube is doubled. By what factor does its volume increase?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V_new = (2a)³ = 8a³ = 8V.',
                'options' => [
                    ['8', true],
                    ['4', false],
                    ['2', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S3] A cuboid has dimensions 10 cm × 4 cm × 5 cm. What is its volume?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V = 10 × 4 × 5 = 200 cm³.',
                'options' => [
                    ['200 cm³', true],
                    ['220 cm³', false],
                    ['180 cm³', false],
                    ['100 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] How many cubic centimetres make 1 litre?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '1 litre = 1000 cm³ (also equal to 1 dm³).',
                'options' => [
                    ['1000 cm³', true],
                    ['100 cm³', false],
                    ['10,000 cm³', false],
                    ['1,000,000 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] A sphere is inscribed inside a cube of edge 10 cm. What is the radius of the sphere?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The diameter of the inscribed sphere equals the edge of the cube (10 cm), so radius r = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['10 cm', false],
                    ['2.5 cm', false],
                    ['20 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the diameter of a sphere whose surface area is 154 cm²? (Use π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4 × (22/7) × r² = 154 ⇒ r² = (154 × 7) / 88 = 49/4 ⇒ r = 3.5 cm ⇒ d = 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['3.5 cm', false],
                    ['14 cm', false],
                    ['10.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] The curved surface area of a cone with radius 7 cm is 550 cm². What is its slant height? (Use π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(22/7) × 7 × l = 550 ⇒ 22l = 550 ⇒ l = 25 cm.',
                'options' => [
                    ['25 cm', true],
                    ['24 cm', false],
                    ['20 cm', false],
                    ['18 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A triangular pyramid has base area 24 cm² and height 15 cm. What is its volume?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V = (1/3) × base area × height = (1/3) × 24 × 15 = 120 cm³.',
                'options' => [
                    ['120 cm³', true],
                    ['360 cm³', false],
                    ['180 cm³', false],
                    ['90 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The surface area of a solid hemisphere of radius r is 3πr². Reason (R): A solid hemisphere consists of a curved surface of area 2πr² and a flat circular base of area πr².',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Adding the curved surface (2πr²) and circular base (πr²) gives 3πr². Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): A cone and a cylinder having the same base radius and height have volumes in the ratio 1 : 3. Reason (R): A cone has volume (1/3)πr²h while a cylinder has volume πr²h.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both A and R are true, and R directly explains the 1 : 3 volume ratio.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Find the volume of a right circular cylinder whose base circumference is 44 cm and height is 10 cm. (Use π = 22/7)',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2πr = 44 ⇒ 2 × (22/7) × r = 44 ⇒ r = 7 cm. V = (22/7) × 7² × 10 = 1540 cm³.',
                'options' => [
                    ['1540 cm³', true],
                    ['440 cm³', false],
                    ['770 cm³', false],
                    ['1320 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] A cuboid has length 8 cm, width 5 cm, and height 4 cm. Find its total surface area.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'TSA = 2(lw + wh + hl) = 2(40 + 20 + 32) = 2 × 92 = 184 cm².',
                'options' => [
                    ['184 cm²', true],
                    ['160 cm²', false],
                    ['144 cm²', false],
                    ['200 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A sphere has radius 7 cm. Find its surface area. (Use π = 22/7)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'SA = 4πr² = 4 × (22/7) × 7 × 7 = 616 cm².',
                'options' => [
                    ['616 cm²', true],
                    ['308 cm²', false],
                    ['462 cm²', false],
                    ['154 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the height of a cone of base radius 7 cm and volume 1232 cm³. (Use π = 22/7)',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(1/3) × (22/7) × 49 × h = 1232 ⇒ (154/3)h = 1232 ⇒ h = (1232 × 3) / 154 = 24 cm.',
                'options' => [
                    ['24 cm', true],
                    ['12 cm', false],
                    ['18 cm', false],
                    ['21 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Two cubes each of edge 4 cm are joined face to face. Find the volume and total surface area of the resulting cuboid.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Cuboid dimensions are 8 cm × 4 cm × 4 cm. V = 128 cm³. TSA = 2(32 + 16 + 32) = 160 cm².',
                'options' => [
                    ['V = 128 cm³, TSA = 160 cm²', true],
                    ['V = 128 cm³, TSA = 192 cm²', false],
                    ['V = 64 cm³, TSA = 160 cm²', false],
                    ['V = 128 cm³, TSA = 144 cm²', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] The curved surface area of a right circular cylinder of height 14 cm is 88 cm². Find the diameter of the base of the cylinder. (Use π = 22/7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2πrh = 88 ⇒ 2 × (22/7) × r × 14 = 88 ⇒ 88r = 88 ⇒ r = 1 cm. Therefore diameter = 2 cm.',
                'options' => [
                    ['2 cm', true],
                    ['1 cm', false],
                    ['4 cm', false],
                    ['3 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A closed cylindrical tank has height 1 m and base diameter 140 cm. How many square metres of metal sheet are required to make it? (Use π = 22/7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r = 70 cm = 0.7 m, h = 1 m. TSA = 2πr(h + r) = 2 × (22/7) × 0.7 × (1 + 0.7) = 4.4 × 1.7 = 7.48 m².',
                'options' => [
                    ['7.48 m²', true],
                    ['4.40 m²', false],
                    ['6.16 m²', false],
                    ['8.80 m²', false],
                ],
            ],
            [
                'name' => '[Board S3] A conical pit of top diameter 3.5 m is 12 m deep. What is its capacity in kilolitres? (Use π = 22/7, 1 m³ = 1 kL)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r = 1.75 m = 7/4 m, h = 12 m. V = (1/3) × (22/7) × (7/4)² × 12 = 38.5 m³ = 38.5 kilolitres.',
                'options' => [
                    ['38.5 kL', true],
                    ['115.5 kL', false],
                    ['77.0 kL', false],
                    ['42.0 kL', false],
                ],
            ],
            [
                'name' => '[Board S3] A spherical shot-put has diameter 9.8 cm. Find its volume. (Use π = 22/7, round to 1 decimal place)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r = 4.9 cm. V = (4/3) × (22/7) × (4.9)³ = (4/3) × 22 × 0.7 × 24.01 ≈ 493.0 cm³.',
                'options' => [
                    ['493.0 cm³', true],
                    ['301.7 cm³', false],
                    ['616.0 cm³', false],
                    ['389.2 cm³', false],
                ],
            ],
            [
                'name' => '[Board S3] A road roller has diameter 84 cm and length 1 m. It takes 750 complete revolutions to level a playground. Find the area of the playground in m². (Use π = 22/7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r = 42 cm = 0.42 m, h = 1 m. Area per revolution = 2πrh = 2 × (22/7) × 0.42 × 1 = 2.64 m². For 750 revolutions: 750 × 2.64 = 1980 m².',
                'options' => [
                    ['1980 m²', true],
                    ['1320 m²', false],
                    ['2640 m²', false],
                    ['1650 m²', false],
                ],
            ],
            [
                'name' => '[Board S3] A hemispherical tank is made of 1 cm thick iron sheet. If the inner radius is 1 m, what is the approximate volume of the iron used? (Use π = 3.14, round to 4 decimal places)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Inner radius r = 1 m, outer radius R = 1.01 m. V = (2/3)π(R³ − r³) = (2/3) × 3.14 × (1.030301 − 1) ≈ 2.0933 × 0.030301 ≈ 0.0634 m³.',
                'options' => [
                    ['0.0634 m³', true],
                    ['0.1268 m³', false],
                    ['0.0317 m³', false],
                    ['0.0942 m³', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] A room is 12 m long, 8 m wide, and 4 m high. Find the cost of whitewashing its four walls and ceiling at ₹15 per m², ignoring doors and windows.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Area of 4 walls = 2h(l + w) = 2 × 4 × (12 + 8) = 160 m². Area of ceiling = 12 × 8 = 96 m². Total area = 160 + 96 = 256 m². Cost = 256 × 15 = ₹3840.',
                'options' => [
                    ['₹3840', true],
                    ['₹2400', false],
                    ['₹5280', false],
                    ['₹4320', false],
                ],
            ],
            [
                'name' => '[Board S3] A hollow cylinder is open at both ends. Its external radius is 5 cm, internal radius is 4 cm, and height is 14 cm. Find the total surface area of the hollow cylinder. (Use π = 22/7)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Outer CSA = 2πRh = 2 × (22/7) × 5 × 14 = 440 cm². Inner CSA = 2πrh = 2 × (22/7) × 4 × 14 = 352 cm². Area of 2 circular rings = 2π(R² − r²) = 2 × (22/7) × (25 − 16) = 396/7 ≈ 56.57 cm². Total ≈ 440 + 352 + 56.57 = 848.57 cm².',
                'options' => [
                    ['848.57 cm²', true],
                    ['792.00 cm²', false],
                    ['820.29 cm²', false],
                    ['880.00 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A solid metallic cone of radius 6 cm and height 24 cm is melted and recast into a sphere. Find the radius and surface area of the sphere in terms of π.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'V_cone = (1/3)π(6²)(24) = 288π cm³. Set equal to V_sphere: (4/3)πR³ = 288π ⇒ R³ = 216 ⇒ R = 6 cm. Surface area = 4πR² = 4π(36) = 144π cm².',
                'options' => [
                    ['R = 6 cm, SA = 144π cm²', true],
                    ['R = 6 cm, SA = 72π cm²', false],
                    ['R = 8 cm, SA = 256π cm²', false],
                    ['R = 4 cm, SA = 64π cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] A bus stop is barricaded from the remaining road using 50 hollow cones made of recycled cardboard. Each cone has base diameter 40 cm and height 1 m. If the outer side of each cone is to be painted at ₹12 per m², find the total cost. (Use π = 3.14, √1.04 ≈ 1.02)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'r = 0.2 m, h = 1 m. l = √(1² + 0.2²) = √1.04 ≈ 1.02 m. CSA of 1 cone = 3.14 × 0.2 × 1.02 = 0.64056 m². For 50 cones = 32.028 m². Cost = 32.028 × 12 ≈ ₹384.34.',
                'options' => [
                    ['₹384.34', true],
                    ['₹320.28', false],
                    ['₹412.50', false],
                    ['₹288.40', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study — Classroom Tennis Ball Guesstimate: A classroom measures 30 ft × 30 ft × 15 ft (≈ 900 cm × 900 cm × 450 cm). Using simple cubic grid packing, how many tennis balls of radius 3 cm (diameter 6 cm) can fit inside?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Along 900 cm: 900 / 6 = 150 balls. Along 450 cm: 450 / 6 = 75 balls. Total = 150 × 150 × 75 = 16,87,500 balls.',
                'options' => [
                    ['16,87,500 balls', true],
                    ['33,45,132 balls', false],
                    ['8,43,750 balls', false],
                    ['12,50,000 balls', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study — Grain Storage Silo: A cylindrical grain silo has radius 3.5 m and height 10 m, topped with a conical roof of the same radius and slant height 6 m. Find the total outer surface area to be painted (excluding the floor). (Use π = 22/7)',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'CSA_cylinder = 2 × (22/7) × 3.5 × 10 = 220 m². CSA_cone = (22/7) × 3.5 × 6 = 66 m². Total area = 220 + 66 = 286 m².',
                'options' => [
                    ['286 m²', true],
                    ['220 m²', false],
                    ['324.5 m²', false],
                    ['253 m²', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study — Comparing the Sun and Earth: Earth’s radius is about 6370 km and the Sun’s radius is about 6,95,700 km (roughly 109.2 times larger). Roughly how many Earths would fit inside the Sun by volume?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Volume ratio ≈ (109.2)³ ≈ 13,02,000 (about 1.3 million Earths).',
                'options' => [
                    ['About 13 lakh (1.3 million) Earths', true],
                    ['About 1.1 lakh Earths', false],
                    ['About 12,000 Earths', false],
                    ['About 109 Earths', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Math of Space: Surface Area and Volume, Board Set-3',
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
