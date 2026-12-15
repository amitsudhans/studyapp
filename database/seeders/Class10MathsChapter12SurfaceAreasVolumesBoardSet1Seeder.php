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

class Class10MathsChapter12SurfaceAreasVolumesBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 12: Surface Areas and Volumes.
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
                'name' => '[Board S1] The total surface area of a solid formed by attaching two hemispheres to the two ends of a cylinder (Section 12.2, Fig. 12.4) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'TSA = CSA of cylinder + 2 × CSA of hemisphere = 2πrh + 4πr².',
                'options' => [
                    ['CSA of cylinder + 2 × CSA of hemisphere', true],
                    ['TSA of cylinder + 2 × TSA of hemisphere', false],
                    ['CSA of cylinder + CSA of one hemisphere', false],
                    ['Volume of cylinder + Volume of sphere', false],
                ],
            ],
            [
                'name' => '[Board S1] The total surface area of a toy made by placing a cone on top of a hemisphere of the same radius r (Fig. 12.5) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 12.2: CSA of hemisphere + CSA of cone = 2πr² + πrl.',
                'options' => [
                    ['2πr² + πrl', true],
                    ['3πr² + πrl', false],
                    ['4πr² + πrl', false],
                    ['2πr² + 2πrl', false],
                ],
            ],
            [
                'name' => '[Board S1] A test tube (Fig. 12.3) is a combination of which two basic solids?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 12.1: A cylinder and a hemisphere.',
                'options' => [
                    ['A cylinder and a hemisphere', true],
                    ['A cone and a cylinder', false],
                    ['A cuboid and a cone', false],
                    ['A sphere and a cone', false],
                ],
            ],
            [
                'name' => '[Board S1] The curved surface area (CSA) of a hemisphere of radius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2)(4πr²) = 2πr².',
                'options' => [
                    ['2πr²', true],
                    ['3πr²', false],
                    ['4πr²', false],
                    ['πr²', false],
                ],
            ],
            [
                'name' => '[Board S1] The total surface area (TSA) of a solid hemisphere of radius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'CSA (2πr²) + flat circular base (πr²) = 3πr².',
                'options' => [
                    ['3πr²', true],
                    ['2πr²', false],
                    ['4πr²', false],
                    ['πr²', false],
                ],
            ],
            [
                'name' => '[Board S1] The volume of a hemisphere of radius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2) × (4/3)πr³ = (2/3)πr³.',
                'options' => [
                    ['(2/3)πr³', true],
                    ['(4/3)πr³', false],
                    ['(1/3)πr³', false],
                    ['πr³', false],
                ],
            ],
            [
                'name' => '[Board S1] The volume of a right circular cone of radius r and height h is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/3)πr²h.',
                'options' => [
                    ['(1/3)πr²h', true],
                    ['πr²h', false],
                    ['(2/3)πr²h', false],
                    ['πrl', false],
                ],
            ],
            [
                'name' => '[Board S1] If two cubes each of volume 64 cm³ are joined end to end (Ex 12.1, Q1), the surface area of the resulting cuboid is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Side a = 4 cm. Cuboid dimensions: 8 × 4 × 4 cm. SA = 2(32 + 16 + 32) = 160 cm².',
                'options' => [
                    ['160 cm²', true],
                    ['192 cm²', false],
                    ['128 cm²', false],
                    ['144 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A cubical block of side 7 cm is surmounted by a hemisphere (Ex 12.1, Q4). The greatest diameter the hemisphere can have is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The hemisphere can be at most as wide as the edge of the cube: 7 cm.',
                'options' => [
                    ['7 cm', true],
                    ['3.5 cm', false],
                    ['14 cm', false],
                    ['10.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] A solid is in the shape of a cone standing on a hemisphere with both radii = 1 cm and height of the cone = 1 cm (Ex 12.2, Q1). Its volume in terms of π is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2/3)π(1³) + (1/3)π(1²)(1) = π cm³.',
                'options' => [
                    ['π cm³', true],
                    ['2π cm³', false],
                    ['(2/3)π cm³', false],
                    ['(4/3)π cm³', false],
                ],
            ],
            [
                'name' => '[Board S1] When a hemisphere of diameter l is placed on top of a cube of edge l (or cut out as a depression, Ex 12.1, Q5), the net change in surface area compared to the cube\'s TSA is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−πr² + 2πr² = +πr² (increases by πr²).',
                'options' => [
                    ['Increases by πr²', true],
                    ['Decreases by πr²', false],
                    ['Increases by 2πr²', false],
                    ['Remains unchanged', false],
                ],
            ],
            [
                'name' => '[Board S1] The slant height l of a cone of base radius r and vertical height h is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'l = √(r² + h²).',
                'options' => [
                    ['√(r² + h²)', true],
                    ['√(h² − r²)', false],
                    ['r + h', false],
                    ['r² + h²', false],
                ],
            ],
            [
                'name' => '[Board S1] A cylindrical tank has radius r and height h. A hemispherical depression is scooped out at one end (like the bird-bath, Example 4). Its total surface area (excluding the outer base) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2πrh + 2πr² = 2πr(h + r).',
                'options' => [
                    ['2πr(h + r)', true],
                    ['2πrh + πr²', false],
                    ['πr(2h + r)', false],
                    ['2πrh + 3πr²', false],
                ],
            ],
            [
                'name' => '[Board S1] In a cylindrical glass of radius r and height h with a raised hemispherical bottom (Example 6), the actual capacity is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Apparent capacity − volume of hemisphere = πr²h − (2/3)πr³.',
                'options' => [
                    ['πr²h − (2/3)πr³', true],
                    ['πr²h + (2/3)πr³', false],
                    ['πr²h − (1/3)πr³', false],
                    ['πr²h − (4/3)πr³', false],
                ],
            ],
            [
                'name' => '[Board S1] When two basic solids are joined together, the volume of the combined solid is always:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 12.3: Volume of combined solid = sum of the volumes of the constituents.',
                'options' => [
                    ['the sum of the volumes of the two solids', true],
                    ['the difference of their volumes', false],
                    ['less than either solid', false],
                    ['always double the smaller volume', false],
                ],
            ],
            [
                'name' => '[Board S1] The surface area of a sphere of radius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '4πr².',
                'options' => [
                    ['4πr²', true],
                    ['2πr²', false],
                    ['3πr²', false],
                    ['(4/3)πr³', false],
                ],
            ],
            [
                'name' => '[Board S1] The volume of a cuboid of dimensions l × b × h is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'l × b × h.',
                'options' => [
                    ['lbh', true],
                    ['2(lb + bh + hl)', false],
                    ['l + b + h', false],
                    ['(1/3)lbh', false],
                ],
            ],
            [
                'name' => '[Board S1] A medicine capsule has total length 14 mm and diameter 5 mm (Ex 12.1, Q6). The length of its cylindrical middle portion is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'r = 2.5 mm. Two hemispherical ends occupy 2 × 2.5 = 5 mm. Cylinder length = 14 − 5 = 9 mm.',
                'options' => [
                    ['9 mm', true],
                    ['11.5 mm', false],
                    ['4 mm', false],
                    ['10 mm', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The total surface area of a cone mounted on a hemisphere of equal radius is NOT equal to TSA(cone) + TSA(hemisphere). Reason (R): The common circular base where the two solids are joined is hidden inside and not part of the outer surface.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 12.2).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): The volume of a combined solid formed by joining a cone and a hemisphere equals V(cone) + V(hemisphere). Reason (R): When solids are joined without overlapping, their volumes simply add, unlike their surface areas.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (Section 12.3).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] A vessel is a hollow hemisphere mounted by a hollow cylinder of diameter 14 cm and total height 13 cm (Ex 12.1, Q2, π = 22/7). Find the inner surface area of the vessel.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r = 7 cm, cylinder height h = 13 − 7 = 6 cm. Inner SA = 2πrh + 2πr² = 2πr(h + r) = 2 × (22/7) × 7 × 13 = 572 cm².',
                'options' => [
                    ['572 cm²', true],
                    ['528 cm²', false],
                    ['616 cm²', false],
                    ['440 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A toy is a cone of radius 3.5 cm mounted on a hemisphere of the same radius, with total height 15.5 cm (Ex 12.1, Q3, π = 22/7). Find the TSA of the toy.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Cone height = 15.5 − 3.5 = 12 cm. Slant height l = √(3.5² + 12²) = 12.5 cm. TSA = πr(l + 2r) = (22/7)(3.5)(19.5) = 214.5 cm².',
                'options' => [
                    ['214.5 cm²', true],
                    ['204.5 cm²', false],
                    ['224.5 cm²', false],
                    ['192.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A cubical block of side 7 cm is surmounted by a hemisphere of diameter 7 cm (Ex 12.1, Q4, π = 22/7). Find the surface area of the solid.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6a² + πr² = 294 + (22/7)(3.5)² = 294 + 38.5 = 332.5 cm².',
                'options' => [
                    ['332.5 cm²', true],
                    ['294 cm²', false],
                    ['371 cm²', false],
                    ['312.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A hemispherical depression of diameter l is cut from one face of a cube of edge l (Ex 12.1, Q5). The surface area of the remaining solid is:',
                'description' => $secB,
                'marks' => 2,
                'solution' => '6l² + π(l/2)² = (l²/4)(24 + π).',
                'options' => [
                    ['(l²/4)(24 + π)', true],
                    ['(l²/4)(24 − π)', false],
                    ['l²(6 + π)', false],
                    ['(l²/2)(12 + π)', false],
                ],
            ],
            [
                'name' => '[Board S1] A medicine capsule of total length 14 mm and diameter 5 mm consists of a cylinder with two hemispherical ends (Ex 12.1, Q6, π = 22/7). Find its surface area.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r = 2.5 mm, h = 9 mm. SA = 2πrh + 4πr² = 2πr(h + 2r) = 2 × (22/7) × 2.5 × 14 = 220 mm².',
                'options' => [
                    ['220 mm²', true],
                    ['180 mm²', false],
                    ['240 mm²', false],
                    ['200 mm²', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] A decorative block consists of a cube of edge 5 cm surmounted by a hemisphere of diameter 4.2 cm (Example 2, Fig. 12.7, π = 22/7). Find its TSA.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'TSA = 6(5²) + π(2.1)² = 150 + 13.86 = 163.86 cm².',
                'options' => [
                    ['163.86 cm²', true],
                    ['150 cm²', false],
                    ['177.72 cm²', false],
                    ['136.14 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] Mayank\'s bird-bath is a cylinder of height 1.45 m and radius 30 cm with a hemispherical depression at one end (Example 4, Fig. 12.9, π = 22/7). Find its TSA in m².',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2πr(h + r) = 2 × (22/7) × 30 × (145 + 30) = 33,000 cm² = 3.3 m².',
                'options' => [
                    ['3.3 m²', true],
                    ['33 m²', false],
                    ['3.0 m²', false],
                    ['3.6 m²', false],
                ],
            ],
            [
                'name' => '[Board S1] A tent is a cylinder (h = 2.1 m, d = 4 m) surmounted by a cone of slant height 2.8 m (Ex 12.1, Q7, π = 22/7). Find the canvas area and its cost at ₹500 per m².',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r = 2 m. Canvas = 2πrh + πrl = πr(2h + l) = (22/7)(2)(4.2 + 2.8) = 44 m². Cost = 44 × 500 = ₹22,000.',
                'options' => [
                    ['44 m² and ₹22,000', true],
                    ['44 m² and ₹20,000', false],
                    ['48 m² and ₹24,000', false],
                    ['40 m² and ₹20,000', false],
                ],
            ],
            [
                'name' => '[Board S1] From a solid cylinder of height 2.4 cm and diameter 1.4 cm, a conical cavity of the same height and diameter is hollowed out (Ex 12.1, Q8, π = 22/7). Find the TSA to the nearest cm².',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r = 0.7 cm, h = 2.4 cm, l = 2.5 cm. TSA = 2πrh + πr² + πrl = πr(2h + r + l) = 2.2 × (4.8 + 0.7 + 2.5) = 2.2 × 8 = 17.6 ≈ 18 cm².',
                'options' => [
                    ['18 cm²', true],
                    ['16 cm²', false],
                    ['20 cm²', false],
                    ['15 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A wooden article is made by scooping out a hemisphere from each end of a solid cylinder of height 10 cm and radius 3.5 cm (Ex 12.1, Q9, Fig. 12.11, π = 22/7). Find its TSA.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'TSA = 2πrh + 4πr² = 2πr(h + 2r) = 2 × (22/7) × 3.5 × 17 = 374 cm².',
                'options' => [
                    ['374 cm²', true],
                    ['352 cm²', false],
                    ['396 cm²', false],
                    ['330 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] Rachel\'s model is a cylinder with two cones at its ends. Diameter = 3 cm, total length = 12 cm, and each cone height = 2 cm (Ex 12.2, Q2, π = 22/7). Find the volume of air contained.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'r = 1.5 cm, h_cyl = 8 cm, h_cone = 2 cm. V = πr²(8 + 2 × 2/3) = (22/7)(9/4)(28/3) = 66 cm³.',
                'options' => [
                    ['66 cm³', true],
                    ['60 cm³', false],
                    ['72 cm³', false],
                    ['58 cm³', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] A wooden pen stand is a cuboid (15 × 10 × 3.5 cm) with four conical depressions of radius 0.5 cm and depth 1.4 cm (Ex 12.2, Q4, Fig. 12.16, π = 22/7). Find the volume of wood.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Cuboid = 525 cm³. 4 cones = 4 × (1/3)(22/7)(0.25)(1.4) = 1.47 cm³. Wood = 525 − 1.47 = 523.53 cm³.',
                'options' => [
                    ['523.53 cm³', true],
                    ['521.53 cm³', false],
                    ['526.47 cm³', false],
                    ['522.06 cm³', false],
                ],
            ],
            [
                'name' => '[Board S1] An inverted cone vessel of height 8 cm and open radius 5 cm is filled with water to the brim. Spherical lead shots of radius 0.5 cm are dropped until 1/4 of the water flows out (Ex 12.2, Q5). Find the number of lead shots.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Water overflow = (1/4) × (1/3)π(25)(8) = (50/3)π. One shot = (4/3)π(1/8) = (1/6)π. Number of shots = (50/3) / (1/6) = 100.',
                'options' => [
                    ['100', true],
                    ['50', false],
                    ['120', false],
                    ['80', false],
                ],
            ],
            [
                'name' => '[Board S1] A solid consists of a cone (h = 120 cm, r = 60 cm) on a hemisphere (r = 60 cm). It is placed upright in a cylinder (r = 60 cm, h = 180 cm) full of water (Ex 12.2, Q7, π = 22/7). Find the volume of water left in m³.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'V_cyl = π(60²)(180). V_solid = (1/3)π(60²)(120) + (2/3)π(60³) = 80π(60²). Left = 100π(60²) = 360000π cm³ = 0.36π ≈ 1.131 m³.',
                'options' => [
                    ['1.131 m³ (approx.)', true],
                    ['2.262 m³ (approx.)', false],
                    ['0.905 m³ (approx.)', false],
                    ['1.508 m³ (approx.)', false],
                ],
            ],
            [
                'name' => '[Board S1] A solid iron pole has a lower cylinder (h = 220 cm, d = 24 cm) surmounted by an upper cylinder (h = 60 cm, r = 8 cm) (Ex 12.2, Q6, π = 3.14). Find its mass at 8 g per cm³.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'V = 3.14(144×220 + 64×60) = 3.14(31680 + 3840) = 3.14 × 35520 = 111532.8 cm³. Mass = 111532.8 × 8 = 892,262.4 g = 892.26 kg.',
                'options' => [
                    ['892.26 kg', true],
                    ['792.26 kg', false],
                    ['992.26 kg', false],
                    ['842.50 kg', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Juice Glass, Example 6 — Fig. 12.13): A cylindrical glass has inner diameter 5 cm and height 10 cm, with a raised hemispherical bottom (π = 3.14). Find: (i) apparent capacity, (ii) actual capacity.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) π(2.5²)(10) = 196.25 cm³. (ii) Hemisphere = (2/3)π(2.5³) = 32.71 cm³. Actual = 196.25 − 32.71 = 163.54 cm³.',
                'options' => [
                    ['(i) 196.25 cm³, (ii) 163.54 cm³', true],
                    ['(i) 196.25 cm³, (ii) 130.83 cm³', false],
                    ['(i) 186.25 cm³, (ii) 153.54 cm³', false],
                    ['(i) 196.25 cm³, (ii) 173.54 cm³', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Toy & Circumscribing Cylinder, Example 7 — Fig. 12.14): A solid toy is a hemisphere of diameter 4 cm surmounted by a cone of height 2 cm (π = 3.14). Find: (i) volume of the toy, (ii) difference between volumes of the circumscribing cylinder and the toy.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (2/3)π(8) + (1/3)π(4)(2) = 8π = 25.12 cm³. (ii) Cylinder = π(4)(4) = 50.24 cm³ → difference = 25.12 cm³.',
                'options' => [
                    ['(i) 25.12 cm³, (ii) 25.12 cm³', true],
                    ['(i) 25.12 cm³, (ii) 50.24 cm³', false],
                    ['(i) 12.56 cm³, (ii) 37.68 cm³', false],
                    ['(i) 33.49 cm³, (ii) 16.75 cm³', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Industrial Shed, Example 5 — Fig. 12.12): A shed has a cuboidal base 7 m × 15 m × 8 m surmounted by a half-cylinder (π = 22/7). Machinery takes 300 m³ and 20 workers take 0.08 m³ each. Find: (i) total volume of shed, (ii) remaining air volume.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 840 + (1/2)(22/7)(3.5²)(15) = 840 + 288.75 = 1128.75 m³. (ii) 1128.75 − 301.6 = 827.15 m³.',
                'options' => [
                    ['(i) 1128.75 m³, (ii) 827.15 m³', true],
                    ['(i) 1128.75 m³, (ii) 828.75 m³', false],
                    ['(i) 1028.75 m³, (ii) 727.15 m³', false],
                    ['(i) 1128.75 m³, (ii) 800.15 m³', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Surface Areas and Volumes, Board Set-1', $questionsData);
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
