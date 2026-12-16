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

class Class9MathsChapter6PerimeterAreaBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 6: Measuring Space: Perimeter and Area.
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
                'name' => 'Chapter 6: Measuring Space: Perimeter and Area',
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
                'name' => '[Board S2] What is the Greek word from which the symbol π is derived (p. 123)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'π is the first letter of perimetros (meaning perimeter).',
                'options' => [
                    ['perimetros', true],
                    ['polyhedra', false],
                    ['pythagoras', false],
                    ['parallelogram', false],
                ],
            ],
            [
                'name' => '[Board S2] Which approximation of π was given by Ptolemy of Alexandria (c. 150 CE)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.2: 377/120 ≈ 3.14167.',
                'options' => [
                    ['377/120 ≈ 3.14167', true],
                    ['355/113 ≈ 3.14159', false],
                    ['22/7 ≈ 3.1428', false],
                    ['25/8 = 3.125', false],
                ],
            ],
            [
                'name' => '[Board S2] Which approximation of π was called the "Yuelü" (Approximate Ratio) by Zu Chongzhi?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.2: Yuelü = 22/7; Miü = 355/113.',
                'options' => [
                    ['22/7', true],
                    ['355/113', false],
                    ['3.1416', false],
                    ['√10', false],
                ],
            ],
            [
                'name' => '[Board S2] In 499 CE, Āryabhaṭa gave π ≈ 62832/20000 = 3.1416 and called it:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.2: asanna (approaching / approximate).',
                'options' => [
                    ['asanna (approximate)', true],
                    ['exact', false],
                    ['rational', false],
                    ['miü', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of the Babylonian approximation for the area of a circle in terms of its circumference C (Section 6.10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.10: C² : A ≈ 12 : 1 ⇒ A ≈ C² / 12.',
                'options' => [
                    ['C² / 12', true],
                    ['C² / 4', false],
                    ['C² / 6', false],
                    ['C² / 16', false],
                ],
            ],
            [
                'name' => '[Board S2] Which Indian mathematician gave the visual proof rearranging circular slices into a parallelogram (Fig. 6.37)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 146: Nīlakaṇṭha Somayājī (c. 1500) in his commentary on the Āryabhaṭīya.',
                'options' => [
                    ['Nīlakaṇṭha Somayājī', true],
                    ['Baudhāyana', false],
                    ['Brahmagupta', false],
                    ['Ramanujan', false],
                ],
            ],
            [
                'name' => '[Board S2] In the mnemonic "How I wish I could recollect pi" (p. 124), which digits of π are obtained?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Letter counts: 3, 1, 4, 1, 5, 9, 2 → 3.141592.',
                'options' => [
                    ['3.141592', true],
                    ['3.141593', false],
                    ['3.142857', false],
                    ['3.141600', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the area of a semicircular disc of radius r (Fig. 6.39)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.10.1: (1/2)πr².',
                'options' => [
                    ['(1/2)πr²', true],
                    ['πr', false],
                    ['(1/4)πr²', false],
                    ['2πr', false],
                ],
            ],
            [
                'name' => '[Board S2] A region bounded by an arc and the chord joining its endpoints is called a (p. 147):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 147: Segment of a circle.',
                'options' => [
                    ['Segment', true],
                    ['Sector', false],
                    ['Quadrant', false],
                    ['Semicircle', false],
                ],
            ],
            [
                'name' => '[Board S2] A region bounded by an arc and the two radii to its endpoints is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.10.1: Sector of a circle.',
                'options' => [
                    ['Sector', true],
                    ['Segment', false],
                    ['Chord', false],
                    ['Diameter', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the ratio P² : A for ALL equilateral triangles (Section 6.10)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(3a)² : (√3/4)a² = 9 : (√3/4) = 36 : √3.',
                'options' => [
                    ['36 : √3', true],
                    ['16 : 1', false],
                    ['9 : √3', false],
                    ['12 : 1', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the area formula for a triangle in terms of its sides a, b, c and inradius r (Fig. 6.26)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 136: r(a + b + c) / 2 = rs.',
                'options' => [
                    ['r(a + b + c) / 2', true],
                    ['abc / (4r)', false],
                    ['r(a + b + c)', false],
                    ['2r(a + b + c)', false],
                ],
            ],
            [
                'name' => '[Board S2] What does the mathematical symbol "∴" mean (p. 135)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Note on p. 135: "therefore".',
                'options' => [
                    ['Therefore', true],
                    ['Because', false],
                    ['Approximately equal', false],
                    ['Not equal', false],
                ],
            ],
            [
                'name' => '[Board S2] In a rectangle with fixed perimeter 40 units (Think and Reflect p. 134), which dimensions give the LARGEST area?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A square of side 40/4 = 10 units gives maximum area 10 × 10 = 100 sq. units.',
                'options' => [
                    ['10 units × 10 units (square)', true],
                    ['15 units × 5 units', false],
                    ['12 units × 8 units', false],
                    ['19 units × 1 unit', false],
                ],
            ],
            [
                'name' => '[Board S2] In a circle of radius r, what is the area of a right-angled triangle with legs equal to r and the circumference 2πr (Archimedes, p. 145)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(1/2) × r × 2πr = πr².',
                'options' => [
                    ['πr²', true],
                    ['2πr²', false],
                    ['πr', false],
                    ['(1/2)πr²', false],
                ],
            ],
            [
                'name' => '[Board S2] Calculate the circumference of a circle of radius 10 cm (correct to 3 significant figures, Ex Set 6.1 Q2ii, π ≈ 3.14).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 3.1416 × 10 = 62.8 cm.',
                'options' => [
                    ['62.8 cm', true],
                    ['31.4 cm', false],
                    ['62.0 cm', false],
                    ['63.8 cm', false],
                ],
            ],
            [
                'name' => '[Board S2] In parallelogram ABCD, P and Q are any two points on side AB (Ex Set 6.2 Q6). What is the ratio area(△PCD) : area(△QCD)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both triangles share the same base CD and lie between the same parallels AB and CD (equal height), so the ratio is 1 : 1.',
                'options' => [
                    ['1 : 1', true],
                    ['2 : 1', false],
                    ['1 : 2', false],
                    ['Depends on P and Q', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 6.33 (Ex Set 6.2 Q10), P is any point inside square ABCD. What is the ratio of [area(△PAB) + area(△PCD)] to [area(△PBC) + area(△PDA)]?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Each pair sums to half the area of the square, so the ratio is 1 : 1.',
                'options' => [
                    ['1 : 1', true],
                    ['2 : 1', false],
                    ['1 : 3', false],
                    ['Depends on P', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): The area of a square is a special case of the area of a rectangle. Reason (R): Setting b = a in A = ab yields A = a².',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains A (p. 139).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S2] Assertion (A): If two rectangles have the same area and the same perimeter, they cannot be congruent. Reason (R): Knowing both sum (l + b) and product (lb) uniquely determines the unordered pair of dimensions {l, b}.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (they MUST be congruent!). R is true (End-of-Chapter Ex Q10).',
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
                'name' => '[Board S2] Calculate the arc length of a circle of radius 6.3 m and central angle 120° (Ex Set 6.1 Q3ii, π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 × (22/7) × 6.3 × (120/360) = 2 × 22 × 0.9 × (1/3) = 44 × 0.3 = 13.2 m.',
                'options' => [
                    ['13.2 m', true],
                    ['6.6 m', false],
                    ['26.4 m', false],
                    ['19.8 m', false],
                ],
            ],
            [
                'name' => '[Board S2] A bicycle wheel has diameter 60 cm. How far does the cyclist travel after 100 rotations (End-of-Chapter Ex Q7, π = 22/7)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => '100 × (22/7) × 60 cm = 132000/7 cm = 1320/7 m ≈ 188.57 m.',
                'options' => [
                    ['1320/7 m (≈ 188.57 m)', true],
                    ['660/7 m (≈ 94.29 m)', false],
                    ['2640/7 m (≈ 377.14 m)', false],
                    ['180 m', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the area of a quadrant of a circle whose circumference is 66 cm (End-of-Chapter Ex Q8, π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '2 × (22/7) × r = 66 ⇒ r = 21/2 = 10.5 cm. Area = (1/4) × (22/7) × (21/2)² = 693/8 = 86.625 cm².',
                'options' => [
                    ['86.625 cm²', true],
                    ['173.25 cm²', false],
                    ['346.5 cm²', false],
                    ['43.3125 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] Verify Heron’s formula for an equilateral triangle of side a units (Example 3).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 's = 3a/2 ⇒ Area = √[(3a/2)(a/2)(a/2)(a/2)] = (√3/4)a² sq. units.',
                'options' => [
                    ['(√3/4)a²', true],
                    ['(√3/2)a²', false],
                    ['(1/2)a²', false],
                    ['(3/4)a²', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the area of a triangle with sides 3, 4, and 5 units (Example 5).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 's = 6 ⇒ √[6(3)(2)(1)] = √36 = 6 sq. units (also (1/2)×3×4 = 6).',
                'options' => [
                    ['6 sq. units', true],
                    ['12 sq. units', false],
                    ['7.5 sq. units', false],
                    ['10 sq. units', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] A car has two non-overlapping wipers, each of blade length 28 cm sweeping through 120°. Find the total area cleaned in one sweep (Ex Set 6.3 Q6, π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2 × (22/7) × 28 × 28 × (120/360) = 2 × 22 × 4 × 28 × (1/3) = 4928/3 cm² ≈ 1642.67 cm².',
                'options' => [
                    ['4928/3 cm² (≈ 1642.67 cm²)', true],
                    ['2464/3 cm² (≈ 821.33 cm²)', false],
                    ['1642 cm²', false],
                    ['4928 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] A chord of a circle of radius 10 cm subtends 90° at the centre. Find the areas of the minor and major sectors (Ex Set 6.3 Q4, π = 3.14).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Minor = 3.14 × 100 × (1/4) = 78.5 cm². Major = 3.14 × 100 × (3/4) = 235.5 cm².',
                'options' => [
                    ['78.5 cm² and 235.5 cm²', true],
                    ['78.5 cm² and 314 cm²', false],
                    ['50 cm² and 264 cm²', false],
                    ['157 cm² and 157 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] A triangle has sides in the ratio 2 : 3 : 4 and perimeter 45 cm. Find its area (End-of-Chapter Ex Q5).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sides are 10, 15, 20 cm. s = 22.5 = 45/2. Area = √[(45/2)(25/2)(15/2)(5/2)] = (75√15)/4 cm².',
                'options' => [
                    ['(75√15)/4 cm²', true],
                    ['75√15 cm²', false],
                    ['(75√15)/2 cm²', false],
                    ['(25√15)/4 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the area of a triangle with sides 7 cm, 24 cm, and 25 cm (End-of-Chapter Ex Q6).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '7² + 24² = 49 + 576 = 625 = 25² (right triangle). Area = (1/2) × 7 × 24 = 84 cm² (matches Heron’s formula with s = 28).',
                'options' => [
                    ['84 cm²', true],
                    ['168 cm²', false],
                    ['87.5 cm²', false],
                    ['42 cm²', false],
                ],
            ],
            [
                'name' => '[Board S2] The diameter of a car tyre is 56 cm. How far does the car travel in one revolution (Ex Set 6.1 Q6i, π = 22/7)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'C = (22/7) × 56 = 22 × 8 = 176 cm = 1.76 m.',
                'options' => [
                    ['176 cm (1.76 m)', true],
                    ['88 cm (0.88 m)', false],
                    ['352 cm (3.52 m)', false],
                    ['156 cm (1.56 m)', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 6.15A (Ex Set 6.1 Q7i), a 4-petalled flower is formed inside a square of side 14 cm by drawing semicircles centered at the midpoints of the sides. Find the total perimeter of all petals (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each of the 4 semicircles has diameter 14 cm (radius 7 cm). Total perimeter = 4 × πr = 4 × (22/7) × 7 = 88 cm.',
                'options' => [
                    ['88 cm', true],
                    ['44 cm', false],
                    ['176 cm', false],
                    ['56 cm', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] An equilateral triangle is inscribed in a circle of radius r (Ex Set 6.3 Q8). What is the ratio of the area of the triangle to the area of the circle?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Side = r√3, area of triangle = (√3/4)(3r²) = (3√3/4)r². Ratio to πr² = (3√3) / (4π) ≈ 0.413.',
                'options' => [
                    ['3√3 / (4π) ≈ 0.413', true],
                    ['3√3 / (2π) ≈ 0.827', false],
                    ['2 / π ≈ 0.637', false],
                    ['√3 / π ≈ 0.551', false],
                ],
            ],
            [
                'name' => '[Board S2] A regular hexagon is inscribed in a circle of radius r (Ex Set 6.3 Q10). What is the ratio of the area of the hexagon to the area of the circle?',
                'description' => $secD,
                'marks' => 5,
                'solution' => '6 equilateral triangles of side r have total area 6 × (√3/4)r² = (3√3/2)r². Ratio to πr² = 3√3 / (2π) ≈ 0.827 (exactly twice Q8!).',
                'options' => [
                    ['3√3 / (2π) ≈ 0.827', true],
                    ['3√3 / (4π) ≈ 0.413', false],
                    ['2 / π ≈ 0.637', false],
                    ['3 / π ≈ 0.955', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 6.50 (End-of-Chapter Ex Q22), four semicircles are drawn inside a square of side 2 units with centres at the midpoints of the sides, forming a 4-petalled flower. Find the perimeter and area of the flower.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Radius r = 1 unit. Perimeter = 4 × π(1) = 4π units. Sum of areas of 4 semicircles = 2π(1)² = 2π; subtract square area 4 ⇒ flower area = (2π − 4) sq. units.',
                'options' => [
                    ['Perimeter = 4π, Area = 2π − 4', true],
                    ['Perimeter = 2π, Area = 2π − 4', false],
                    ['Perimeter = 4π, Area = 4 − π', false],
                    ['Perimeter = 8π, Area = 4π − 4', false],
                ],
            ],
            [
                'name' => '[Board S2] In Fig. 6.51 (End-of-Chapter Ex Q23), two concentric circles have common centre O. A chord BC of length l of the larger circle touches the smaller circle at A. What is the area of the shaded ring between the circles?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'By Baudhāyana–Pythagoras Theorem, R² − r² = (l/2)² = l²/4. Area of ring = π(R² − r²) = (1/4)πl².',
                'options' => [
                    ['(1/4)πl²', true],
                    ['πl²', false],
                    ['(1/2)πl²', false],
                    ['(1/8)πl²', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study 1 (Car Wheel Revolutions, End-of-Chapter Ex Q9): A car wheel has outer radius 28 cm. Find the distance covered in 1 turn and approximately how many turns it makes in 1 km (π = 22/7).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Circumference = 2 × (22/7) × 28 = 176 cm = 1.76 m. In 1000 m: 1000 / 1.76 ≈ 568.18 ≈ 568 turns.',
                'options' => [
                    ['176 cm per turn; ≈ 568 turns in 1 km', true],
                    ['88 cm per turn; ≈ 1136 turns in 1 km', false],
                    ['176 cm per turn; ≈ 500 turns in 1 km', false],
                    ['154 cm per turn; ≈ 649 turns in 1 km', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 2 (Circles Fitted in a Rectangle, End-of-Chapter Ex Q17 & Q18): Three identical circles of radius r are fitted side-by-side in a rectangle of length 6r and width 2r. What fraction of the rectangle is covered by the circles?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Total circle area = 3πr². Rectangle area = 6r × 2r = 12r². Fraction = 3πr² / 12r² = π/4 (always π/4 for any n circles!).',
                'options' => [
                    ['π / 4', true],
                    ['π / 3', false],
                    ['π / 2', false],
                    ['3π / 4', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study 3 (Semicircles on a Right Triangle, Fig. 6.52 Ex Q24): Semicircles A, B, and C are drawn on the two legs a, b and hypotenuse c of a right-angled triangle. How do their areas compare?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Area(A) + Area(B) = (π/8)(a² + b²) = (π/8)c² = Area(C).',
                'options' => [
                    ['Area(A) + Area(B) = Area(C)', true],
                    ['Area(A) + Area(B) > Area(C)', false],
                    ['Area(A) + Area(B) < Area(C)', false],
                    ['Area(A) = Area(B) = Area(C)', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Measuring Space: Perimeter and Area, Board Set-2', $questionsData);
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
