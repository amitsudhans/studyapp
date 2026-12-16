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

class Class9MathsChapter14SurfaceAreaVolumeBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 14: Math of Space: Surface Area and Volume.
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
                'name' => '[Board S2] What is the total surface area of a cube whose volume is 64 cm³?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Edge a = ∛64 = 4 cm. Total surface area = 6a² = 6 × 16 = 96 cm².',
                'options' => [
                    ['96 cm²', true],
                    ['64 cm²', false],
                    ['48 cm²', false],
                    ['128 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the total surface area of a solid right circular cylinder closed at both ends, with radius r and height h?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'TSA = CSA + 2 × base area = 2πrh + 2πr² = 2πr(h + r).',
                'options' => [
                    ['2πr(h + r)', true],
                    ['πr(2h + r)', false],
                    ['2πrh', false],
                    ['πr²h', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the surface area of a cylindrical can that is open at the top and closed at the bottom?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'CSA + area of 1 circular base = 2πrh + πr² = πr(2h + r).',
                'options' => [
                    ['πr(2h + r)', true],
                    ['2πr(h + r)', false],
                    ['2πrh', false],
                    ['πr(h + r)', false],
                ],
            ],
            [
                'name' => '[Board S2] What shape is obtained when a right circular cylinder is sliced by a plane parallel to its axis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A vertical cross-section parallel to the cylinder’s axis is always a rectangle.',
                'options' => [
                    ['Rectangle', true],
                    ['Circle', false],
                    ['Triangle', false],
                    ['Trapezium', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the total surface area of a solid cone of base radius r and slant height l?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'TSA = CSA + base area = πrl + πr² = πr(l + r).',
                'options' => [
                    ['πr(l + r)', true],
                    ['πrl', false],
                    ['2πr(l + r)', false],
                    ['(1/3)πr²h', false],
                ],
            ],
            [
                'name' => '[Board S2] When the curved surface of a cone of radius r and slant height l is unrolled into a circular sector of central angle θ°, which relation holds?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'The arc length of the sector equals the base circumference: (θ/360) × 2πl = 2πr ⇒ θ°/360° = r/l.',
                'options' => [
                    ['θ° / 360° = r / l', true],
                    ['θ° / 360° = l / r', false],
                    ['θ° / 180° = r / l', false],
                    ['θ° / 360° = h / l', false],
                ],
            ],
            [
                'name' => '[Board S2] Which ancient mathematician discovered that a cone’s volume is one-third of the cylinder with the same base and height?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Archimedes (c. 225 BCE) famously established the volume formulas for cones and spheres.',
                'options' => [
                    ['Archimedes', true],
                    ['Pythagoras', false],
                    ['Euclid', false],
                    ['Apollonius', false],
                ],
            ],
            [
                'name' => '[Board S2] Which formula gives the volume of a sphere of radius r?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V = (1/3) × (surface area) × r = (1/3) × (4πr²) × r = (4/3)πr³.',
                'options' => [
                    ['(4/3)πr³', true],
                    ['(2/3)πr³', false],
                    ['4πr²', false],
                    ['(1/3)πr³', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the volume of a hemisphere of radius r?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Half of a sphere’s volume is (1/2) × (4/3)πr³ = (2/3)πr³.',
                'options' => [
                    ['(2/3)πr³', true],
                    ['(4/3)πr³', false],
                    ['2πr²', false],
                    ['3πr²', false],
                ],
            ],
            [
                'name' => '[Board S2] If the volume of a cube is V, what is its total surface area S in terms of V?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Edge a = V^(1/3), so S = 6a² = 6 V^(2/3).',
                'options' => [
                    ['6 V^(2/3)', true],
                    ['6 V^(1/3)', false],
                    ['V^(2/3)', false],
                    ['(V/6)^(3/2)', false],
                ],
            ],
            [
                'name' => '[Board S2] If the total surface area of a cube is S, what is its volume V in terms of S?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6a² = S ⇒ a = √(S/6) = (S/6)^(1/2). Thus V = a³ = (S/6)^(3/2).',
                'options' => [
                    ['(S/6)^(3/2)', true],
                    ['6 S^(2/3)', false],
                    ['(S/6)^(2/3)', false],
                    ['(S/6)^(1/2)', false],
                ],
            ],
            [
                'name' => '[Board S2] How many unit cubes must be added to a cube of edge a to make a cube of edge (a + 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(a + 1)³ − a³ = (a³ + 3a² + 3a + 1) − a³ = 3a² + 3a + 1.',
                'options' => [
                    ['3a² + 3a + 1', true],
                    ['3a² + 1', false],
                    ['a² + a + 1', false],
                    ['6a²', false],
                ],
            ],
            [
                'name' => '[Board S2] A cuboid has length l, width w, and height h. By how much does its volume increase when its length increases by 1 unit?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'New volume = (l + 1)wh = lwh + wh. Increase = wh.',
                'options' => [
                    ['wh', true],
                    ['lh', false],
                    ['lw', false],
                    ['lwh', false],
                ],
            ],
            [
                'name' => '[Board S2] Which gives more chocolate: Option A — one solid cube of side 50 mm, or Option B — 100 solid cubes each of side 10 mm?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Option A volume = 50³ = 1,25,000 mm³. Option B volume = 100 × 10³ = 1,00,000 mm³. Option A gives more.',
                'options' => [
                    ['Option A (one 50 mm cube)', true],
                    ['Option B (100 cubes of 10 mm)', false],
                    ['Both give the exact same volume', false],
                    ['Cannot be determined', false],
                ],
            ],
            [
                'name' => '[Board S2] A cone has slant height 21 m and base diameter 24 m. What is its radius?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Radius r = diameter / 2 = 24 / 2 = 12 m.',
                'options' => [
                    ['12 m', true],
                    ['24 m', false],
                    ['21 m', false],
                    ['10.5 m', false],
                ],
            ],
            [
                'name' => '[Board S2] A tight rope around the Earth’s equator is lengthened by 1 m and lifted uniformly off the surface. Approximately what is the gap between the rope and the ground?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2π(R + gap) − 2πR = 1 ⇒ gap = 1 / (2π) ≈ 0.159 m ≈ 15.9 cm.',
                'options' => [
                    ['About 15.9 cm', true],
                    ['About 1.59 cm', false],
                    ['About 1 mm', false],
                    ['About 50 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] The gap created when adding 1 m to a tight rope around a sphere is independent of which quantity?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Because gap = ΔC / (2π), the radius R cancels out completely! It is the same for Earth, Jupiter, Moon, or a volleyball.',
                'options' => [
                    ['The radius of the sphere', true],
                    ['The value of π', false],
                    ['The extra length added to the rope', false],
                    ['The units of measurement', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the volume of a solid cylinder of radius 3 cm and height 10 cm in terms of π?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'V = πr²h = π × 3² × 10 = 90π cm³.',
                'options' => [
                    ['90π cm³', true],
                    ['60π cm³', false],
                    ['30π cm³', false],
                    ['180π cm³', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The surface area of a sphere of radius r equals the curved surface area of a cylinder of radius r and height 2r. Reason (R): Both have area 4πr².',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Cylinder CSA = 2πr(2r) = 4πr², which equals the sphere’s surface area 4πr². Both A and R are true, and R explains A.',
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): Doubling the radius of a sphere doubles its volume. Reason (R): The volume of a sphere is proportional to the cube of its radius.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => 'Because V ∝ r³, doubling r multiplies the volume by 2³ = 8, not 2. Thus A is false and R is true.',
                'options' => [
                    ['A is false, but R is true.', true],
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] A hemispherical bowl has radius 3.5 cm. Find the volume of water it can hold. (Use π = 22/7, round to 1 decimal place)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'V = (2/3)πr³ = (2/3) × (22/7) × (3.5)³ = (2/3) × (22/7) × 42.875 ≈ 89.8 cm³.',
                'options' => [
                    ['89.8 cm³', true],
                    ['179.7 cm³', false],
                    ['77.0 cm³', false],
                    ['102.5 cm³', false],
                ],
            ],
            [
                'name' => '[Board S2] Two solid spheres made of the same metal have masses 5920 g and 740 g. If the diameter of the smaller sphere is 5 cm, find the radius of the larger sphere.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Mass ratio = volume ratio = 5920 / 740 = 8 = 2³. So r_large / r_small = 2. Since r_small = 2.5 cm, r_large = 5 cm.',
                'options' => [
                    ['5 cm', true],
                    ['10 cm', false],
                    ['4 cm', false],
                    ['7.5 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the total surface area of a cone with slant height 21 m and base diameter 24 m. (Use π = 22/7)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'r = 12 m, l = 21 m. TSA = πr(l + r) = (22/7) × 12 × (21 + 12) = (22/7) × 12 × 33 = 8712/7 ≈ 1244.57 m².',
                'options' => [
                    ['1244.57 m²', true],
                    ['792.00 m²', false],
                    ['1056.25 m²', false],
                    ['1452.00 m²', false],
                ],
            ],
            [
                'name' => '[Board S2] For two cylinders, r₁ : r₂ = 2 : 3 and h₁ : h₂ = 3 : 2. Find the ratio of their volumes V₁ : V₂ and their curved surface areas CSA₁ : CSA₂.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'V₁/V₂ = (r₁/r₂)² × (h₁/h₂) = (4/9) × (3/2) = 2/3. CSA₁/CSA₂ = (r₁/r₂) × (h₁/h₂) = (2/3) × (3/2) = 1/1.',
                'options' => [
                    ['V₁ : V₂ = 2 : 3 and CSA₁ : CSA₂ = 1 : 1', true],
                    ['V₁ : V₂ = 1 : 1 and CSA₁ : CSA₂ = 2 : 3', false],
                    ['V₁ : V₂ = 4 : 9 and CSA₁ : CSA₂ = 1 : 1', false],
                    ['V₁ : V₂ = 3 : 2 and CSA₁ : CSA₂ = 1 : 1', false],
                ],
            ],
            [
                'name' => '[Board S2] A cylinder has radius r and height h. By how much does its volume increase when its radius increases by 1 unit while height remains constant?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'New V = π(r + 1)²h = π(r² + 2r + 1)h = πr²h + 2πrh + πh. Increase = 2πrh + πh.',
                'options' => [
                    ['2πrh + πh', true],
                    ['πh', false],
                    ['2πrh', false],
                    ['πr²', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] A cone has height 16 cm and base radius 12 cm. Find its slant height, curved surface area, and total surface area. (Use π = 3.14)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l = √(16² + 12²) = √(256 + 144) = √400 = 20 cm. CSA = 3.14 × 12 × 20 = 753.6 cm². TSA = 3.14 × 12 × (20 + 12) = 3.14 × 384 = 1205.76 cm².',
                'options' => [
                    ['l = 20 cm, CSA = 753.6 cm², TSA = 1205.76 cm²', true],
                    ['l = 20 cm, CSA = 602.88 cm², TSA = 1055.04 cm²', false],
                    ['l = 18 cm, CSA = 678.24 cm², TSA = 1130.40 cm²', false],
                    ['l = 20 cm, CSA = 753.6 cm², TSA = 1105.28 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] A right triangle with sides 6 cm, 8 cm, and 10 cm is rotated about the side of length 8 cm to form a cone. Find the volume and curved surface area of the cone. (Use π = 22/7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Here h = 8 cm, r = 6 cm, l = 10 cm. V = (1/3) × (22/7) × 36 × 8 = 96π ≈ 301.71 cm³. CSA = (22/7) × 6 × 10 = 60π ≈ 188.57 cm².',
                'options' => [
                    ['V ≈ 301.71 cm³, CSA ≈ 188.57 cm²', true],
                    ['V ≈ 402.29 cm³, CSA ≈ 251.43 cm²', false],
                    ['V ≈ 301.71 cm³, CSA ≈ 301.71 cm²', false],
                    ['V ≈ 226.29 cm³, CSA ≈ 188.57 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] The radius of a right circular cylinder is increased by 10%. By what percentage should its height be decreased so that its volume remains unchanged?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'New radius = 1.1r, so r² becomes 1.21r². To keep volume unchanged: 1.21(1 − x/100) = 1 ⇒ 1 − x/100 = 100/121 ⇒ x = 2100/121 ≈ 17.36%.',
                'options' => [
                    ['17.36%', true],
                    ['10%', false],
                    ['20%', false],
                    ['15.25%', false],
                ],
            ],
            [
                'name' => '[Board S2] When the radius of a sphere increases by x%, its volume increases by 72.8%. Find the value of x.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(1 + x/100)³ = 1 + 0.728 = 1.728. Since 1.2³ = 1.728, we get 1 + x/100 = 1.2 ⇒ x = 20%.',
                'options' => [
                    ['20%', true],
                    ['15%', false],
                    ['25%', false],
                    ['18%', false],
                ],
            ],
            [
                'name' => '[Board S2] The surface area of a sphere of radius 5 cm is 5 times the curved surface area of a cone of radius 4 cm. Find the volume of the cone.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sphere SA = 4π(5²) = 100π. Cone CSA = 4πl. Given 100π = 5(4πl) = 20πl ⇒ l = 5 cm. Height h = √(5² − 4²) = 3 cm. Volume = (1/3)π(4²)(3) = 16π cm³.',
                'options' => [
                    ['16π cm³', true],
                    ['20π cm³', false],
                    ['48π cm³', false],
                    ['12π cm³', false],
                ],
            ],
            [
                'name' => '[Board S2] Compare the volumes of two swimming pools: Pool A is 8 ft deep, 50 ft long, and 20 ft wide; Pool B is 6 ft deep, 100 ft long, and 15 ft wide. Which pool holds more water and by how many cubic feet?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'V_A = 8 × 50 × 20 = 8000 ft³. V_B = 6 × 100 × 15 = 9000 ft³. Pool B holds 1000 ft³ more water.',
                'options' => [
                    ['Pool B holds 1000 ft³ more', true],
                    ['Pool A holds 1000 ft³ more', false],
                    ['Both pools hold the exact same volume', false],
                    ['Pool B holds 2000 ft³ more', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] A cylindrical wooden log has radius 7 cm and height 30 cm. A conical cavity of the same base radius and height 24 cm is hollowed out from one end. Find the volume of the remaining wood in terms of π.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'V_cylinder = π(7²)(30) = 1470π cm³. V_cone = (1/3)π(7²)(24) = 392π cm³. Remaining wood = 1470π − 392π = 1078π cm³.',
                'options' => [
                    ['1078π cm³', true],
                    ['1470π cm³', false],
                    ['392π cm³', false],
                    ['980π cm³', false],
                ],
            ],
            [
                'name' => '[Board S2] A metallic sphere of radius 6 cm is melted and recast into small spherical pellets each of radius 2 cm. How many pellets are obtained, and what is the ratio of the total surface area of all pellets to the surface area of the original sphere?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Number of pellets = (6/2)³ = 3³ = 27. Original SA = 4π(6²) = 144π. Total SA of pellets = 27 × 4π(2²) = 432π. Ratio = 432π : 144π = 3 : 1.',
                'options' => [
                    ['27 pellets; SA ratio 3 : 1', true],
                    ['9 pellets; SA ratio 3 : 1', false],
                    ['27 pellets; SA ratio 1 : 1', false],
                    ['18 pellets; SA ratio 2 : 1', false],
                ],
            ],
            [
                'name' => '[Board S2] A rectangular water tank has internal dimensions 5 m × 4 m × 3 m. (i) Find its capacity in litres (1 m³ = 1000 L). (ii) Find the cost of waterproofing its inner 4 walls and floor at ₹120 per m².',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Capacity = 5 × 4 × 3 = 60 m³ = 60,000 litres. Area of floor + 4 walls = lw + 2h(l + w) = 20 + 6(9) = 20 + 54 = 74 m². Cost = 74 × 120 = ₹8880.',
                'options' => [
                    ['60,000 L; ₹8880', true],
                    ['60,000 L; ₹11,280', false],
                    ['6000 L; ₹8880', false],
                    ['60,000 L; ₹6480', false],
                ],
            ],
            [
                'name' => '[Board S2] A solid toy is in the form of a hemisphere of radius 7 cm surmounted by a right circular cone of the same radius and height 24 cm. Find the total surface area of the toy. (Use π = 22/7)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Slant height l = √(7² + 24²) = 25 cm. Outer TSA = CSA_cone + CSA_hemisphere = πrl + 2πr² = (22/7)×7×25 + 2×(22/7)×49 = 550 + 308 = 858 cm².',
                'options' => [
                    ['858 cm²', true],
                    ['704 cm²', false],
                    ['1012 cm²', false],
                    ['616 cm²', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study — Rectangular Cuboid Constraints: A cuboid with integer dimensions l, w, h has total surface area 100 cm². Therefore, lw + wh + hl = 50. Which of the following integer triples (l, w, h) satisfies this condition?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Check (1, 2, 16): 1×2 + 2×16 + 1×16 = 2 + 32 + 16 = 50. Thus TSA = 2 × 50 = 100 cm².',
                'options' => [
                    ['(1, 2, 16)', true],
                    ['(2, 3, 10)', false],
                    ['(3, 4, 5)', false],
                    ['(2, 5, 6)', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study — Comparing Planets: The radius of Earth is approximately 6370 km and that of Jupiter is approximately 69,900 km. Roughly how many Earths could fit by volume inside Jupiter?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Radius ratio ≈ 69,900 / 6370 ≈ 10.97. Volume ratio ≈ (10.97)³ ≈ 1320 (about 1321 Earths).',
                'options' => [
                    ['About 1320 Earths', true],
                    ['About 11 Earths', false],
                    ['About 120 Earths', false],
                    ['About 10,000 Earths', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study — Golgappa Vessel Estimation: A cylindrical vessel of radius 10 cm and height 50 cm is filled with pani. Each spherical golgappa has radius 1.5 cm and holds 60% of its volume in pani. Using π = 3.14, approximately how many golgappas can be served?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Vessel volume = π(10²)(50) = 5000π cm³. Pani per golgappa = 0.6 × (4/3)π(1.5)³ = 0.8π × 3.375 = 2.7π cm³. Count = 5000π / (2.7π) ≈ 1851.85 ≈ 1850 golgappas.',
                'options' => [
                    ['About 1850 golgappas', true],
                    ['About 870 golgappas', false],
                    ['About 1110 golgappas', false],
                    ['About 2400 golgappas', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Math of Space: Surface Area and Volume, Board Set-2',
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
