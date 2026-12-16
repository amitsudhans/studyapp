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

class Class9MathsChapter14SurfaceAreaVolumeBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 14: Math of Space: Surface Area and Volume.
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
                'name' => '[Board S1] What is the total surface area (TSA) of a cuboid of length l, width w, and height h?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A cuboid has three pairs of identical rectangular faces, so TSA = 2(wl + hl + hw).',
                'options' => [
                    ['2(wl + hl + hw)', true],
                    ['lwh', false],
                    ['wl + hl + hw', false],
                    ['4(l + w + h)', false],
                ],
            ],
            [
                'name' => '[Board S1] If the volume of a cube is 64 cm³, what is the length of its edge?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V = a³ = 64 ⇒ a = ∛64 = 4 cm.',
                'options' => [
                    ['4 cm', true],
                    ['8 cm', false],
                    ['16 cm', false],
                    ['2 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] How many small cubes of side 20 cm can fit inside a cubical box of side 2 m?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 m = 200 cm. Along each edge, 200 / 20 = 10 cubes fit. Total = 10³ = 1000 cubes.',
                'options' => [
                    ['1000', true],
                    ['100', false],
                    ['10', false],
                    ['500', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the curved surface area (CSA) of a right circular cylinder of radius r and height h?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Unrolling the curved surface gives a rectangle of width 2πr and height h, so CSA = 2πrh.',
                'options' => [
                    ['2πrh', true],
                    ['πr²h', false],
                    ['2πr(h + r)', false],
                    ['πrl', false],
                ],
            ],
            [
                'name' => '[Board S1] What shape is obtained when a right circular cylinder is cut by a plane parallel to its base?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Every cross-section parallel to the circular base of a cylinder is a circle of the same radius.',
                'options' => [
                    ['Circle', true],
                    ['Rectangle', false],
                    ['Triangle', false],
                    ['Square', false],
                ],
            ],
            [
                'name' => '[Board S1] A cone has radius r, height h, and slant height l. Which relation always holds?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By the Pythagoras theorem applied to the right triangle formed by r, h, and l: l² = h² + r².',
                'options' => [
                    ['l² = h² + r²', true],
                    ['h² = l² + r²', false],
                    ['r² = l² + h²', false],
                    ['l = h + r', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the volume of a cone in terms of the volume of a cylinder with the same base radius and height?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V_cone = (1/3)πr²h = (1/3) × V_cylinder.',
                'options' => [
                    ['One-third', true],
                    ['One-half', false],
                    ['Two-thirds', false],
                    ['One-fourth', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the volume of a pyramid with base area B and height h?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For any pyramidal shape (triangular, square, or polygonal base), V = (1/3) × B × h.',
                'options' => [
                    ['(1/3) × B × h', true],
                    ['B × h', false],
                    ['(1/2) × B × h', false],
                    ['(2/3) × B × h', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the surface area of a sphere of radius r?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The surface area of a sphere equals the CSA of its tightly enclosing cylinder: 2πr × 2r = 4πr².',
                'options' => [
                    ['4πr²', true],
                    ['2πr²', false],
                    ['3πr²', false],
                    ['(4/3)πr³', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the total surface area of a solid hemisphere of radius r?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A solid hemisphere has a curved surface (2πr²) plus a flat circular base (πr²), giving TSA = 3πr².',
                'options' => [
                    ['3πr²', true],
                    ['2πr²', false],
                    ['4πr²', false],
                    ['(2/3)πr³', false],
                ],
            ],
            [
                'name' => '[Board S1] The diameter of the Moon is approximately one-fourth the diameter of the Earth. What is the ratio of their surface areas (Moon : Earth)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Surface area ∝ r². If r_M / r_E = 1/4, then SA_M / SA_E = (1/4)² = 1/16, so ratio is 1 : 16.',
                'options' => [
                    ['1 : 16', true],
                    ['1 : 4', false],
                    ['1 : 64', false],
                    ['1 : 8', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the surface area of a spherical ball bearing of radius 0.7 cm. (Use π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'SA = 4πr² = 4 × (22/7) × 0.7 × 0.7 = 4 × 22 × 0.07 = 6.16 cm².',
                'options' => [
                    ['6.16 cm²', true],
                    ['3.08 cm²', false],
                    ['1.54 cm²', false],
                    ['12.32 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A cone has slant height 10 cm and base radius 7 cm. What is its curved surface area? (Use π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'CSA = πrl = (22/7) × 7 × 10 = 220 cm².',
                'options' => [
                    ['220 cm²', true],
                    ['154 cm²', false],
                    ['374 cm²', false],
                    ['440 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A cube of side 4 cm is cut into 64 small cubes of side 1 cm each. What is the ratio of the surface area of the original cube to the total surface area of the 64 small cubes?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Original SA = 6 × 4² = 96 cm². New total SA = 64 × (6 × 1²) = 384 cm². Ratio = 96 : 384 = 1 : 4.',
                'options' => [
                    ['1 : 4', true],
                    ['1 : 64', false],
                    ['1 : 16', false],
                    ['4 : 1', false],
                ],
            ],
            [
                'name' => '[Board S1] A conical cup is filled with water to half of its depth. What fraction of the full capacity of the cup is filled?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By similarity, at height h/2 the radius is r/2. Volume = (1/3)π(r/2)²(h/2) = (1/8) × (1/3)πr²h.',
                'options' => [
                    ['1/8', true],
                    ['1/2', false],
                    ['1/4', false],
                    ['1/3', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the volume of a sphere enclosed inside a tight cylinder of radius r and height 2r as a fraction of the cylinder’s volume?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V_sphere / V_cylinder = [(4/3)πr³] / [πr²(2r)] = (4/3) / 2 = 2/3.',
                'options' => [
                    ['2/3', true],
                    ['1/3', false],
                    ['1/2', false],
                    ['3/4', false],
                ],
            ],
            [
                'name' => '[Board S1] A right triangle with sides 5 cm, 12 cm, and 13 cm is rotated about the side 12 cm to form a cone. What is its volume?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Here h = 12 cm and r = 5 cm. V = (1/3)πr²h = (1/3)π(25)(12) = 100π cm³.',
                'options' => [
                    ['100π cm³', true],
                    ['240π cm³', false],
                    ['60π cm³', false],
                    ['300π cm³', false],
                ],
            ],
            [
                'name' => '[Board S1] If the radius of a sphere increases by 10%, by what percentage does its volume increase?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'New radius = 1.1r. New volume = (1.1)³V = 1.331V, which is an increase of 33.1%.',
                'options' => [
                    ['33.1%', true],
                    ['30%', false],
                    ['21%', false],
                    ['10%', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The total surface area of a cube of edge a is 6a². Reason (R): A cube has 6 congruent square faces, each of area a².',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Both Assertion and Reason are true, and Reason correctly explains why the total surface area of a cube is 6a².',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): A cube of edge 6 cm has a smaller surface area than a cuboid of dimensions 9 cm × 6 cm × 4 cm, even though both have the same volume. Reason (R): Among all cuboids of a given volume, the cube has the minimum surface area.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Cube: V = 216 cm³, SA = 216 cm². Cuboid: V = 216 cm³, SA = 2(54 + 36 + 24) = 228 cm². Both A and R are true and R explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] A godown measures 40 m × 25 m × 10 m. Find the maximum number of wooden crates, each measuring 2 m × 1.25 m × 1 m, that can be stored in the godown.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Volume of godown = 40 × 25 × 10 = 10,000 m³. Volume of one crate = 2 × 1.25 × 1 = 2.5 m³. Number of crates = 10,000 / 2.5 = 4000.',
                'options' => [
                    ['4000 crates', true],
                    ['2500 crates', false],
                    ['5000 crates', false],
                    ['3200 crates', false],
                ],
            ],
            [
                'name' => '[Board S1] Two cubes each of volume 125 cm³ are joined end to end to form a cuboid. Find the total surface area of the resulting cuboid.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Side of each cube = ∛125 = 5 cm. Resulting cuboid has dimensions 10 cm × 5 cm × 5 cm. TSA = 2(10×5 + 5×5 + 10×5) = 2(50 + 25 + 50) = 250 cm².',
                'options' => [
                    ['250 cm²', true],
                    ['300 cm²', false],
                    ['200 cm²', false],
                    ['275 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A cylindrical kaleidoscope is made of chart paper of length 25 cm and radius 3.5 cm. What area of chart paper is required to make the curved surface? (Use π = 22/7)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'CSA = 2πrh = 2 × (22/7) × 3.5 × 25 = 22 × 25 = 550 cm².',
                'options' => [
                    ['550 cm²', true],
                    ['275 cm²', false],
                    ['1100 cm²', false],
                    ['440 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the radius of a cone whose height is 15 cm and volume is 1570 cm³. (Use π = 3.14)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'V = (1/3)πr²h ⇒ 1570 = (1/3) × 3.14 × r² × 15 = 15.7 r² ⇒ r² = 100 ⇒ r = 10 cm.',
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['12 cm', false],
                    ['8 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the volume of the largest right circular cylinder that can be carved out of a solid cube of edge r?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'The largest cylinder has diameter = r (so radius = r/2) and height = r. Volume = π(r/2)²r = πr³/4.',
                'options' => [
                    ['πr³/4', true],
                    ['πr³/2', false],
                    ['πr³', false],
                    ['πr³/6', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] The areas of three adjacent faces of a cuboid are 6 cm², 15 cm², and 10 cm². Find the volume of the cuboid.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Let lw = 6, wh = 15, hl = 10. Multiplying all three: (lwh)² = 6 × 15 × 10 = 900. Therefore V = lwh = √900 = 30 cm³.',
                'options' => [
                    ['30 cm³', true],
                    ['60 cm³', false],
                    ['45 cm³', false],
                    ['90 cm³', false],
                ],
            ],
            [
                'name' => '[Board S1] Cylinder B has twice the radius and half the height of cylinder A. Find the ratios CSA_A : CSA_B and V_A : V_B.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'CSA_B = 2π(2r)(h/2) = 2πrh = CSA_A, so CSA_A : CSA_B = 1 : 1. V_B = π(2r)²(h/2) = 2πr²h = 2V_A, so V_A : V_B = 1 : 2.',
                'options' => [
                    ['CSA_A : CSA_B = 1 : 1 and V_A : V_B = 1 : 2', true],
                    ['CSA_A : CSA_B = 1 : 2 and V_A : V_B = 1 : 1', false],
                    ['CSA_A : CSA_B = 1 : 1 and V_A : V_B = 1 : 4', false],
                    ['CSA_A : CSA_B = 2 : 1 and V_A : V_B = 1 : 2', false],
                ],
            ],
            [
                'name' => '[Board S1] The curved surface area of a cone is 308 cm² and its slant height is 14 cm. Find (i) its base radius and (ii) its total surface area. (Use π = 22/7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'CSA = πrl ⇒ 308 = (22/7) × r × 14 = 44r ⇒ r = 7 cm. Base area = πr² = (22/7) × 49 = 154 cm². TSA = 308 + 154 = 462 cm².',
                'options' => [
                    ['r = 7 cm, TSA = 462 cm²', true],
                    ['r = 14 cm, TSA = 924 cm²', false],
                    ['r = 7 cm, TSA = 385 cm²', false],
                    ['r = 6 cm, TSA = 420 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A joker’s cap is in the form of a right circular cone of base radius 7 cm and height 24 cm. Find the area of the sheet required to make 10 such caps. (Use π = 22/7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l = √(7² + 24²) = √(49 + 576) = √625 = 25 cm. CSA of 1 cap = (22/7) × 7 × 25 = 550 cm². Sheet for 10 caps = 10 × 550 = 5500 cm².',
                'options' => [
                    ['5500 cm²', true],
                    ['550 cm²', false],
                    ['4400 cm²', false],
                    ['6600 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] Find (i) the curved surface area and (ii) the total surface area of a solid hemisphere of radius 21 cm. (Use π = 22/7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'CSA = 2πr² = 2 × (22/7) × 21 × 21 = 2772 cm². TSA = 3πr² = 3 × (22/7) × 21 × 21 = 4158 cm².',
                'options' => [
                    ['CSA = 2772 cm², TSA = 4158 cm²', true],
                    ['CSA = 1386 cm², TSA = 2772 cm²', false],
                    ['CSA = 2772 cm², TSA = 5544 cm²', false],
                    ['CSA = 3080 cm², TSA = 4620 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A solid metal cube of side 12 cm is melted and recast into cylindrical rods of radius 2 cm and length 12 cm. How many complete rods can be made? (Use π = 22/7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Volume of cube = 12³ = 1728 cm³. Volume of 1 rod = (22/7) × 4 × 12 = 1056/7 ≈ 150.86 cm³. Number of rods = 1728 / 150.86 ≈ 11.45, so 11 complete rods.',
                'options' => [
                    ['11 complete rods', true],
                    ['12 complete rods', false],
                    ['10 complete rods', false],
                    ['14 complete rods', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] A solid cube of side 5 cm is painted red on all six faces and then cut into 125 smaller cubes of side 1 cm each. Find the number of small cubes with (i) 3 faces painted, (ii) 2 faces painted, (iii) 1 face painted, and (iv) 0 faces painted.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'For an n×n×n cube with n = 5: (i) 3 faces (corners) = 8; (ii) 2 faces (edges) = 12(n − 2) = 12 × 3 = 36; (iii) 1 face (faces) = 6(n − 2)² = 6 × 9 = 54; (iv) 0 faces (interior) = (n − 2)³ = 3³ = 27. Check: 8 + 36 + 54 + 27 = 125.',
                'options' => [
                    ['3 faces: 8, 2 faces: 36, 1 face: 54, 0 faces: 27', true],
                    ['3 faces: 8, 2 faces: 24, 1 face: 54, 0 faces: 39', false],
                    ['3 faces: 6, 2 faces: 36, 1 face: 48, 0 faces: 35', false],
                    ['3 faces: 8, 2 faces: 36, 1 face: 48, 0 faces: 33', false],
                ],
            ],
            [
                'name' => '[Board S1] What length of tarpaulin 3 m wide will be required to make a conical tent of height 8 m and base radius 6 m? Assume that the extra length of material required for stitching margins and wastage is approximately 20 cm. (Use π = 3.14)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Slant height l = √(8² + 6²) = √100 = 10 m. CSA = πrl = 3.14 × 6 × 10 = 188.4 m². Length of 3 m wide tarpaulin = 188.4 / 3 = 62.8 m. Adding 0.2 m (20 cm) for wastage gives 62.8 + 0.2 = 63 m.',
                'options' => [
                    ['63 m', true],
                    ['62.8 m', false],
                    ['60 m', false],
                    ['65 m', false],
                ],
            ],
            [
                'name' => '[Board S1] A hemispherical dome has base circumference 35.2 m. Find the cost of painting its outer curved surface at the rate of ₹10 per 100 cm². (Use π = 22/7)',
                'description' => $secD,
                'marks' => 5,
                'solution' => '2πr = 35.2 ⇒ 2 × (22/7) × r = 35.2 ⇒ r = 5.6 m. CSA = 2πr² = 2 × (22/7) × 5.6 × 5.6 = 197.12 m². Since 1 m² = 10,000 cm², rate ₹10 per 100 cm² = ₹1000 per m². Cost = 197.12 × 1000 = ₹1,97,120.',
                'options' => [
                    ['₹1,97,120', true],
                    ['₹19,712', false],
                    ['₹1,971.20', false],
                    ['₹2,46,400', false],
                ],
            ],
            [
                'name' => '[Board S1] A thirsty crow drops identical spherical marbles of radius 1 cm into a cylindrical glass of radius 4 cm. The water level rises from 16 cm to 20 cm. How many marbles did the crow drop?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Rise in height Δh = 20 − 16 = 4 cm. Volume of water displaced = πr²Δh = π(4²)(4) = 64π cm³. Volume of 1 marble = (4/3)π(1³) = (4/3)π cm³. Number of marbles = 64π / (4π/3) = 64 × 3 / 4 = 48 marbles.',
                'options' => [
                    ['48 marbles', true],
                    ['32 marbles', false],
                    ['64 marbles', false],
                    ['36 marbles', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study — School Milk Distribution: A school serves milk daily to 1600 students in cylindrical glasses of diameter 7 cm and height 12 cm. Assuming each glass is filled completely (use π = 22/7), how many litres of milk are needed per day?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'r = 7/2 = 3.5 cm, h = 12 cm. Volume of 1 glass = (22/7) × 3.5 × 3.5 × 12 = 462 cm³. For 1600 students: 1600 × 462 = 7,39,200 cm³. Since 1000 cm³ = 1 litre, total milk = 739.2 litres.',
                'options' => [
                    ['739.2 litres', true],
                    ['462 litres', false],
                    ['7392 litres', false],
                    ['369.6 litres', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study — Packing Spheres in a Box: 16 identical glass spheres of radius 2 cm are packed tightly into a rectangular box of internal dimensions 16 cm × 8 cm × 8 cm. The empty space is filled with a preservative liquid. Approximately how much liquid is required? (Use π = 22/7, round to the nearest integer)',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Volume of box = 16 × 8 × 8 = 1024 cm³. Volume of 16 spheres = 16 × (4/3) × (22/7) × 2³ = 16 × 33.524 ≈ 536.38 cm³. Liquid needed = 1024 − 536.38 ≈ 487.62 ≈ 488 cm³.',
                'options' => [
                    ['488 cm³', true],
                    ['536 cm³', false],
                    ['424 cm³', false],
                    ['612 cm³', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study — Inscribed Square Pyramid: A square-based pyramid is inscribed inside a right circular cylinder of radius r and height h so that its square base is inscribed in the circular base and its apex touches the top centre. What is the ratio of the volume of the pyramid to the volume of the cylinder?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'The diagonal of the inscribed square equals the diameter 2r, so the square’s area is (1/2) × (2r)² = 2r². V_pyramid = (1/3) × 2r² × h = (2/3)r²h. Ratio to V_cylinder (πr²h) = (2/3) / π = 2 / (3π).',
                'options' => [
                    ['2 / (3π)', true],
                    ['1 / (3π)', false],
                    ['4 / (3π)', false],
                    ['2 / π', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Math of Space: Surface Area and Volume, Board Set-1',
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
