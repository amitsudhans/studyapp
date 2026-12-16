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

class Class9MathsChapter6PerimeterAreaBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 9 -> Mathematics -> Chapter 6: Measuring Space: Perimeter and Area.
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
                'name' => '[Board S3] What is the circumference of a circle of radius 7 cm (Ex Set 6.1 Q2i, π = 22/7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × (22/7) × 7 = 44 cm.',
                'options' => [
                    ['44 cm', true],
                    ['22 cm', false],
                    ['154 cm', false],
                    ['88 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Calculate the circumference of a circle of radius 12 cm, correct to 3 significant figures (Ex Set 6.1 Q2iii, π ≈ 3.1416).',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 × 3.1416 × 12 = 75.398 ≈ 75.4 cm.',
                'options' => [
                    ['75.4 cm', true],
                    ['37.7 cm', false],
                    ['75.0 cm', false],
                    ['72.4 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Who made the Greek symbol π popular after William Jones introduced it in 1706?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 123: Swiss German mathematician Leonhard Euler.',
                'options' => [
                    ['Leonhard Euler', true],
                    ['Johann Lambert', false],
                    ['Archimedes', false],
                    ['Ptolemy', false],
                ],
            ],
            [
                'name' => '[Board S3] Which Chinese mathematician’s "circle-cutting method" (263 CE) laid the groundwork for Zu Chongzhi?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 122: Liu Hui.',
                'options' => [
                    ['Liu Hui', true],
                    ['Zu Chongzhi', false],
                    ['Nīlakaṇṭha', false],
                    ['Mādhava', false],
                ],
            ],
            [
                'name' => '[Board S3] In what year did Johann Lambert prove that π is irrational?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.3: 1761.',
                'options' => [
                    ['1761', true],
                    ['1706', false],
                    ['1914', false],
                    ['1500', false],
                ],
            ],
            [
                'name' => '[Board S3] On which date is Pi Day celebrated each year (p. 124)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'March 14 (written 3-14 in North America).',
                'options' => [
                    ['14 March', true],
                    ['22 July', false],
                    ['31 April', false],
                    ['14 May', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the arc length of a semicircle of radius r (Fig. 6.8)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.4: 2πr ÷ 2 = πr.',
                'options' => [
                    ['πr', true],
                    ['2πr', false],
                    ['πr/2', false],
                    ['(1/2)πr²', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the area of a quarter-circular disc of radius r (Fig. 6.40)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.10.1: (1/4)πr².',
                'options' => [
                    ['(1/4)πr²', true],
                    ['(1/2)πr²', false],
                    ['πr/2', false],
                    ['πr²', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the area of a parallelogram with base b and height h?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.7: bh.',
                'options' => [
                    ['bh', true],
                    ['(1/2)bh', false],
                    ['2(b + h)', false],
                    ['b² + h²', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the area of a triangle with base b and height h?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.8: (1/2)bh.',
                'options' => [
                    ['(1/2)bh', true],
                    ['bh', false],
                    ['b + h', false],
                    ['2bh', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the area of a trapezium with parallel sides a and b and height h (Fig. 6.42)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'End-of-Chapter Ex Q11: (1/2)(a + b)h.',
                'options' => [
                    ['(1/2)(a + b)h', true],
                    ['(a + b)h', false],
                    ['(1/2)abh', false],
                    ['(a − b)h', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the area of a kite with diagonals d₁ and d₂ (End-of-Chapter Ex Q14)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'End-of-Chapter Ex Q14: (1/2)d₁d₂.',
                'options' => [
                    ['(1/2)d₁d₂', true],
                    ['d₁d₂', false],
                    ['2d₁d₂', false],
                    ['(d₁ + d₂)/2', false],
                ],
            ],
            [
                'name' => '[Board S3] If rectangle PQRS has sides 2a and 2b, how many times the area of rectangle ABCD (sides a, b) is it (Ex Q15i)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(2a)(2b) = 4ab = 4 × Area(ABCD).',
                'options' => [
                    ['4 times', true],
                    ['2 times', false],
                    ['6 times', false],
                    ['8 times', false],
                ],
            ],
            [
                'name' => '[Board S3] If △PQR has sides 3a, 3b, 3c, how many times the area of △ABC (sides a, b, c) is it (Ex Q15iii)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Scaling every side by 3 scales the area by 3² = 9 times.',
                'options' => [
                    ['9 times', true],
                    ['3 times', false],
                    ['6 times', false],
                    ['27 times', false],
                ],
            ],
            [
                'name' => '[Board S3] To how many decimal places did Mādhava calculate π using his infinite series (p. 123)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 123: 11 decimal places (3.14159265358).',
                'options' => [
                    ['11 decimal places', true],
                    ['4 decimal places', false],
                    ['6 decimal places', false],
                    ['100 decimal places', false],
                ],
            ],
            [
                'name' => '[Board S3] In the home measurement experiment (p. 120), thread is wrapped tightly around a cotton reel of diameter D exactly 20 times, giving total length L. Which expression estimates π?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Page 120: L / (20D).',
                'options' => [
                    ['L / (20D)', true],
                    ['20L / D', false],
                    ['20D / L', false],
                    ['L / D', false],
                ],
            ],
            [
                'name' => '[Board S3] Which two ancient sources gave the same approximation (256/81)r² for the area of a circle (p. 145)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 6.10: Ancient Egyptians (1500 BCE) and the Baudhāyana Śhulbasūtra (800 BCE).',
                'options' => [
                    ['Ancient Egyptians and Baudhāyana Śhulbasūtra', true],
                    ['Babylonians and Greeks', false],
                    ['Chinese and Mesopotamians', false],
                    ['Mayans and Babylonians', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the area of a circle of radius 14 cm (π = 22/7)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(22/7) × 14 × 14 = 22 × 28 = 616 cm².',
                'options' => [
                    ['616 cm²', true],
                    ['308 cm²', false],
                    ['154 cm²', false],
                    ['88 cm²', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The area of a regular polygon equals (1/2) × perimeter × inradius. Reason (R): Joining the centre to all vertices splits the polygon into congruent triangles of height r (the inradius).',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly explains Archimedes’s formula (Fig. 6.36).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S3] Assertion (A): We can uniquely determine the area of a parallelogram if we know only the lengths of its sides. Reason (R): Changing the angle between two adjacent fixed sides changes the height and hence the area.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false (knowing only side lengths is not enough). R is true (Think and Reflect p. 131–132).',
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
                'name' => '[Board S3] Find the perimeter of Fig. 6.14(i): a rectangle of length 80 m and width 60 m with two semicircles on its 60 m ends (Ex Set 6.1 Q5i, π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Two straight sides: 80 + 80 = 160 m. Two semicircles = 1 circle of diameter 60 m ⇒ C = 60 × 22/7 = 1320/7 ≈ 188.57 m. Total = 160 + 188.57 ≈ 348.57 m.',
                'options' => [
                    ['160 + 1320/7 m (≈ 348.57 m)', true],
                    ['280 + 1320/7 m (≈ 468.57 m)', false],
                    ['160 + 660/7 m (≈ 254.29 m)', false],
                    ['340 m', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the perimeter of Fig. 6.14(iii): a square of side 10 cm with four semicircles drawn on its four sides (Ex Set 6.1 Q5iii, π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '4 semicircles = 2 full circles of diameter 10 cm ⇒ 2 × (22/7) × 10 = 440/7 cm ≈ 62.86 cm.',
                'options' => [
                    ['440/7 cm (≈ 62.86 cm)', true],
                    ['220/7 cm (≈ 31.43 cm)', false],
                    ['40 cm', false],
                    ['880/7 cm (≈ 125.71 cm)', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the area of an isosceles triangle with equal sides a units and base 2b units using Heron’s formula (Example 4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 's = a + b ⇒ Area = √[(a+b)(b)(b)(a−b)] = b√(a² − b²).',
                'options' => [
                    ['b√(a² − b²)', true],
                    ['a√(a² − b²)', false],
                    ['2b√(a² − b²)', false],
                    ['(1/2)b√(a² − b²)', false],
                ],
            ],
            [
                'name' => '[Board S3] A square is inscribed in a circle of radius r (Ex Set 6.3 Q9). Find the ratio of the area of the square to the area of the circle.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Diagonal = 2r ⇒ area of square = (1/2)(2r)² = 2r². Ratio to πr² = 2/π ≈ 0.637.',
                'options' => [
                    ['2 / π ≈ 0.637', true],
                    ['1 / π ≈ 0.318', false],
                    ['4 / π ≈ 1.273', false],
                    ['π / 2 ≈ 1.571', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 6.14(viii) (Ex Set 6.1 Q5viii), one large semicircle of diameter 12 cm arches over three small semicircles of diameter 4 cm each. Find the total perimeter (π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Large semicircle = π(6) = 6π. Three small semicircles = 3 × π(2) = 6π. Total = 12π = 12 × 22/7 = 264/7 cm ≈ 37.71 cm.',
                'options' => [
                    ['12π (≈ 37.71 cm)', true],
                    ['6π (≈ 18.86 cm)', false],
                    ['24π (≈ 75.43 cm)', false],
                    ['10π (≈ 31.43 cm)', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] In Fig. 6.14(ix) (Ex Set 6.1 Q5ix), a circle of diameter 20 cm contains two equal semicircles of diameter 10 cm forming an S-curve dividing it. What is the perimeter of one shaded half?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Outer semicircle (r = 10): 10π. Two inner semicircles (r = 5 each): 5π + 5π = 10π. Total = 20π cm.',
                'options' => [
                    ['20π cm', true],
                    ['10π cm', false],
                    ['30π cm', false],
                    ['15π cm', false],
                ],
            ],
            [
                'name' => '[Board S3] In Fig. 6.15B (Ex Set 6.1 Q7ii), a 6-petalled flower is formed inside a regular hexagon of side 42 cm using circular arcs. Each petal boundary consists of two arcs of radius 42 cm and central angle 60°. Find the total perimeter of all 6 petals (π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Each arc has length 2 × (22/7) × 42 × (60/360) = 44 cm. 6 petals × 2 arcs = 12 arcs ⇒ 12 × 44 = 528 cm.',
                'options' => [
                    ['528 cm', true],
                    ['264 cm', false],
                    ['396 cm', false],
                    ['176 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A car tyre has diameter 56 cm. How many revolutions does it make in travelling 10 km (Ex Set 6.1 Q6ii, π = 22/7)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'C = 176 cm = 1.76 m. 10 km = 10,000 m. Revolutions = 10000 / 1.76 ≈ 5681.8 ≈ 5682.',
                'options' => [
                    ['≈ 5682 revolutions', true],
                    ['≈ 568 revolutions', false],
                    ['≈ 11364 revolutions', false],
                    ['≈ 2841 revolutions', false],
                ],
            ],
            [
                'name' => '[Board S3] In △ABC, D is the midpoint of BC, median AD is drawn, and P is any point on AD (Ex Set 6.2 Q9, Fig. 6.32). Why is area(△ABP) = area(△ACP)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AD is median of △ABC ⇒ area(△ABD) = area(△ACD). PD is median of △PBC ⇒ area(△PBD) = area(△PCD). Subtracting gives area(△ABP) = area(△ACP).',
                'options' => [
                    ['Subtracting equal areas of △PBD and △PCD from equal areas of △ABD and △ACD', true],
                    ['Because △ABP and △ACP are always congruent', false],
                    ['Because AD is always perpendicular to BC', false],
                    ['Because AB = AC always', false],
                ],
            ],
            [
                'name' => '[Board S3] In parallelogram PQRS, O is any point on diagonal PR (Ex Set 6.2 Q7). Why is area(△PSO) = area(△PQO)?',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Diagonals of a parallelogram bisect each other at M. OM is a median of △SOQ, so △SOM and △QOM have equal area; and △SPM = △QPM, so subtracting/adding gives area(△PSO) = area(△PQO).',
                'options' => [
                    ['Triangles share base PO and have equal altitudes from S and Q to diagonal PR', true],
                    ['Because S, O, Q are always collinear', false],
                    ['Because PQRS is always a rectangle', false],
                    ['Because ∠S = ∠Q = 90°', false],
                ],
            ],
            [
                'name' => '[Board S3] Verify Brahmagupta’s formula for a rectangle of sides a and b (Example 6).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 's = (2a + 2b)/2 = a + b. Area = √[(b)(a)(b)(a)] = √(a²b²) = ab.',
                'options' => [
                    ['√[(b)(a)(b)(a)] = ab', true],
                    ['√[(a+b)(a−b)] = a² − b²', false],
                    ['2(a + b)', false],
                    ['(1/2)ab', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Show that a chord of radius r subtending 60° at the centre creates a minor segment of area πr²(1/6 − √3/(4π)) (cf. Ex Set 6.3 Q7). What is the area of the equilateral triangle subtracted from the sector?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sector area = πr² × (60/360) = πr²/6. Since central angle is 60° and both sides are r, the triangle is equilateral with area (√3/4)r². Subtracting gives r²(π/6 − √3/4).',
                'options' => [
                    ['(√3/4)r², leaving r²(π/6 − √3/4)', true],
                    ['(1/2)r², leaving r²(π/6 − 1/2)', false],
                    ['(√3/2)r², leaving r²(π/6 − √3/2)', false],
                    ['(√3/4)r², leaving r²(π/3 − √3/4)', false],
                ],
            ],
            [
                'name' => '[Board S3] Two congruent circles of radius r pass through each other’s centres (Fig. 6.53, End-of-Chapter Ex Q25). Find the area of the overlapping (red) lens region in terms of r.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'The lens consists of 2 identical segments of central angle 120° each. Sector(120°) = πr²/3. Triangle(120°, sides r, r) = (√3/4)r². Lens area = 2(πr²/3 − √3r²/4) = r²(2π/3 − √3/2).',
                'options' => [
                    ['r²(2π/3 − √3/2)', true],
                    ['r²(π/3 − √3/4)', false],
                    ['r²(2π/3 + √3/2)', false],
                    ['r²(π/2 − 1)', false],
                ],
            ],
            [
                'name' => '[Board S3] Nine identical small rectangles (each with length l equal to twice its breadth b) are fitted together to form a large rectangle of area 72 cm² (cf. Fig. 6.47, End-of-Chapter Ex Q19). Find the perimeter of each small rectangle.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total area = 9lb = 72 ⇒ lb = 8 cm². With l = 2b, 2b² = 8 ⇒ b = 2 cm, l = 4 cm. Perimeter of each small rectangle = 2(4 + 2) = 12 cm.',
                'options' => [
                    ['12 cm', true],
                    ['8 cm', false],
                    ['16 cm', false],
                    ['18 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] Prove that joining the midpoints of the sides of any 4-gon in order forms a parallelogram whose area is half the area of the given 4-gon (Ex Set 6.2 Q8).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'A diagonal splits the 4-gon into two triangles. Each corner triangle formed by midpoints has area 1/4 of its half-triangle. So the four corner triangles sum to 1/2 of the 4-gon, leaving 1/2 for the midpoint parallelogram.',
                'options' => [
                    ['The four corner triangles together have half the area of the 4-gon', true],
                    ['Each corner triangle has area 1/8 of the 4-gon', false],
                    ['Because diagonals of every 4-gon are equal', false],
                    ['Because all 4-gons are cyclic', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Quarter Circle & Two Semicircles, Fig. 6.49 Ex Q21): A square of side a contains a quarter circle of radius a and two semicircles on adjacent sides as diameters, forming regions A (overlap of semicircles) and B (rest of quarter circle outside semicircles). Compare Area(A) and Area(B).',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Area of quarter circle = πa²/4. Sum of areas of two semicircles = 2 × (1/2)π(a/2)² = πa²/4. Since both equal πa²/4, removing their common overlap gives Area(A) = Area(B)!',
                'options' => [
                    ['Area(A) = Area(B)', true],
                    ['Area(A) = 2 × Area(B)', false],
                    ['Area(B) = 2 × Area(A)', false],
                    ['Area(A) + Area(B) = a²', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Trisected Triangle Base, Fig. 6.48 Ex Q20): Lines are drawn from the apex of a triangle to the two points of trisection of the opposite side, forming 3 smaller triangles. Compare the areas of the three triangles.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'All three triangles have equal bases (one-third of the original base) and the exact same height h from the apex, so all three have equal area!',
                'options' => [
                    ['All three triangles have equal area', true],
                    ['The middle triangle is larger', false],
                    ['The outer two triangles are twice the middle', false],
                    ['Their areas are in the ratio 1 : 2 : 3', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (School 200 m Track Stagger, Think and Reflect p. 118): A school builds a 200 m oval track instead of a 400 m Olympic track, using the SAME lane width 1.22 m. Is the stagger between lane 1 and lane 2 smaller than the 400 m track stagger?',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'No! Stagger = 2π(r + w) − 2πr = 2πw, which depends ONLY on the lane width w, NOT on the radius r or track length!',
                'options' => [
                    ['No, the stagger is 2πw and depends only on lane width w', true],
                    ['Yes, it is half as large', false],
                    ['Yes, it is one-fourth as large', false],
                    ['No, it is twice as large', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Measuring Space: Perimeter and Area, Board Set-3', $questionsData);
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
