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

class Class10MathsChapter11AreasRelatedToCirclesBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 11: Areas Related to Circles.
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
                'name' => 'Chapter 11: Areas Related to Circles',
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
                'name' => '[Board S1] The portion of a circular region enclosed by two radii and the corresponding arc is called a: (Section 11.1)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 11.1: sector of the circle.',
                'options' => [
                    ['sector', true],
                    ['segment', false],
                    ['chord', false],
                    ['secant', false],
                ],
            ],
            [
                'name' => '[Board S1] The portion of a circular region enclosed between a chord and the corresponding arc is called a: (Section 11.1)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 11.1: segment of the circle.',
                'options' => [
                    ['segment', true],
                    ['sector', false],
                    ['quadrant', false],
                    ['semicircle only', false],
                ],
            ],
            [
                'name' => '[Board S1] If the angle of a minor sector is θ, then the angle of the corresponding major sector is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 11.1: 360° − θ.',
                'options' => [
                    ['360° − θ', true],
                    ['180° − θ', false],
                    ['90° − θ', false],
                    ['360° + θ', false],
                ],
            ],
            [
                'name' => '[Board S1] The area of a sector of angle θ (in degrees) of a circle with radius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 11.1: (θ/360) × πr².',
                'options' => [
                    ['(θ/360) × πr²', true],
                    ['(θ/360) × 2πr', false],
                    ['(θ/180) × πr²', false],
                    ['(θ/180) × 2πr', false],
                ],
            ],
            [
                'name' => '[Board S1] The length of an arc of a sector of angle θ (in degrees) of a circle with radius r is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 11.1: (θ/360) × 2πr.',
                'options' => [
                    ['(θ/360) × 2πr', true],
                    ['(θ/360) × πr²', false],
                    ['(θ/180) × 2πr', false],
                    ['(θ/720) × 2πr', false],
                ],
            ],
            [
                'name' => '[Board S1] Area of a sector of angle p (in degrees) of a circle with radius R is: (Ex 11.1, Q14)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(p/720) × 2πR² simplifies to (p/360) × πR².',
                'options' => [
                    ['(p/720) × 2πR²', true],
                    ['(p/180) × 2πR', false],
                    ['(p/180) × πR²', false],
                    ['(p/360) × 2πR', false],
                ],
            ],
            [
                'name' => '[Board S1] The area of a sector of a circle with radius 6 cm and angle 60° (Ex 11.1, Q1, use π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(60/360) × (22/7) × 36 = 132/7 cm².',
                'options' => [
                    ['132/7 cm²', true],
                    ['66/7 cm²', false],
                    ['132/14 cm²', false],
                    ['36/7 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] The area of a quadrant of a circle whose circumference is 22 cm (Ex 11.1, Q2, use π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2πr = 22 → r = 7/2 cm. Quadrant area = (1/4)(22/7)(7/2)² = 77/8 cm².',
                'options' => [
                    ['77/8 cm²', true],
                    ['77/4 cm²', false],
                    ['77/2 cm²', false],
                    ['11/8 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] The angle described by the minute hand of a clock in 5 minutes is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(5/60) × 360° = 30°.',
                'options' => [
                    ['30°', true],
                    ['60°', false],
                    ['15°', false],
                    ['45°', false],
                ],
            ],
            [
                'name' => '[Board S1] The length of the minute hand of a clock is 14 cm. The area swept by the minute hand in 5 minutes (Ex 11.1, Q3, π = 22/7) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Angle = 30°. Area = (30/360) × (22/7) × 14 × 14 = 154/3 cm².',
                'options' => [
                    ['154/3 cm²', true],
                    ['154 cm²', false],
                    ['77/3 cm²', false],
                    ['308/3 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] Area of a minor segment APB of a circle with centre O equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 11.1: Area of corresponding minor sector − Area of △OAB.',
                'options' => [
                    ['Area of minor sector OAPB − Area of △OAB', true],
                    ['Area of circle − Area of minor sector OAPB', false],
                    ['Area of minor sector OAPB + Area of △OAB', false],
                    ['Area of circle − Area of △OAB', false],
                ],
            ],
            [
                'name' => '[Board S1] Area of a major segment AQB of a circle equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 11.1 Note: πr² − Area of minor segment APB.',
                'options' => [
                    ['πr² − Area of minor segment APB', true],
                    ['πr² + Area of minor segment APB', false],
                    ['Area of sector OAPB − Area of △OAB', false],
                    ['πr² / 2', false],
                ],
            ],
            [
                'name' => '[Board S1] If the central angle of a sector is 90°, the sector is called a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '90°/360° = 1/4 of a circle, which is a quadrant.',
                'options' => [
                    ['quadrant', true],
                    ['semicircle', false],
                    ['major sector', false],
                    ['segment', false],
                ],
            ],
            [
                'name' => '[Board S1] If the central angle of a sector is 180°, the sector is a:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '180°/360° = 1/2 of a circle (semicircle).',
                'options' => [
                    ['semicircle', true],
                    ['quadrant', false],
                    ['minor segment', false],
                    ['full circle', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the length of the arc of a circle of radius 21 cm subtending an angle of 60° at the centre? (Ex 11.1, Q5(i), π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'l = (60/360) × 2 × (22/7) × 21 = 22 cm.',
                'options' => [
                    ['22 cm', true],
                    ['44 cm', false],
                    ['11 cm', false],
                    ['21 cm', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the area of the sector formed by an arc of radius 21 cm and angle 60°? (Ex 11.1, Q5(ii), π = 22/7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(60/360) × (22/7) × 21 × 21 = 231 cm².',
                'options' => [
                    ['231 cm²', true],
                    ['220 cm²', false],
                    ['462 cm²', false],
                    ['154 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] The perimeter of a sector of a circle of radius r and arc length l is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Two radii plus the arc length: 2r + l.',
                'options' => [
                    ['2r + l', true],
                    ['r + l', false],
                    ['2r × l', false],
                    ['πr² + l', false],
                ],
            ],
            [
                'name' => '[Board S1] In a circle of radius r, if the area of a sector is A and its arc length is l, then A equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A = (θ/360)πr² = (1/2)r × [(θ/360)2πr] = (1/2)lr.',
                'options' => [
                    ['(1/2)lr', true],
                    ['lr', false],
                    ['2lr', false],
                    ['(1/4)lr', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The area of a major sector is always equal to πr² minus the area of its corresponding minor sector. Reason (R): The minor sector and major sector together partition the entire circular region of area πr².',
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
                'name' => '[Board S1] Assertion (A): The minute hand of a clock sweeps an angle of 6° every minute. Reason (R): A minute hand completes 180° in 60 minutes.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is true (360°/60 = 6° per minute). R is false (it completes 360° in 60 minutes).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', true],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Find the area of the minor sector and major sector of a circle of radius 4 cm and angle 30° (Example 1, use π = 3.14).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Minor = (30/360) × 3.14 × 16 = 4.19 cm². Major = 50.24 − 4.19 = 46.05 ≈ 46.1 cm².',
                'options' => [
                    ['4.19 cm² and 46.05 cm² (≈ 46.1 cm²)', true],
                    ['4.19 cm² and 50.24 cm²', false],
                    ['8.38 cm² and 41.86 cm²', false],
                    ['4.19 cm² and 42.10 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the area of a segment formed by a chord of a circle of radius 21 cm subtending 60° at the centre (Ex 11.1, Q5(iii), π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Sector = 231 cm². Triangle (equilateral of side 21) = (√3/4)(21²) = (441√3)/4 cm². Segment = (231 − 441√3/4) cm².',
                'options' => [
                    ['(231 − 441√3/4) cm²', true],
                    ['(231 + 441√3/4) cm²', false],
                    ['(462 − 441√3/4) cm²', false],
                    ['(231 − 441/4) cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A chord of a circle of radius 10 cm subtends a right angle at the centre. Find the area of the minor segment and major sector (Ex 11.1, Q4, use π = 3.14).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Minor sector = (1/4)(314) = 78.5 cm². Triangle = (1/2)(10)(10) = 50 cm². Minor segment = 78.5 − 50 = 28.5 cm². Major sector = 314 − 78.5 = 235.5 cm².',
                'options' => [
                    ['Minor segment = 28.5 cm², major sector = 235.5 cm²', true],
                    ['Minor segment = 78.5 cm², major sector = 235.5 cm²', false],
                    ['Minor segment = 28.5 cm², major sector = 285.5 cm²', false],
                    ['Minor segment = 38.5 cm², major sector = 235.5 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] An umbrella has 8 equally spaced ribs. Assuming it is a flat circle of radius 45 cm, find the area between two consecutive ribs (Ex 11.1, Q10, π = 22/7).',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Area = (1/8) × (22/7) × 45 × 45 = (11 × 2025) / 28 = 22275/28 cm².',
                'options' => [
                    ['22275/28 cm²', true],
                    ['22275/14 cm²', false],
                    ['22275/56 cm²', false],
                    ['11137/28 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] To warn ships for underwater rocks, a lighthouse spreads red light over a sector of 80° to a distance of 16.5 km. Find the area of sea warned (Ex 11.1, Q12, use π = 3.14).',
                'description' => $secB,
                'marks' => 2,
                'solution' => '(80/360) × 3.14 × 16.5 × 16.5 = (2/9) × 3.14 × 272.25 = 189.97 km².',
                'options' => [
                    ['189.97 km²', true],
                    ['179.97 km²', false],
                    ['199.97 km²', false],
                    ['169.97 km²', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Find the area of segment AYB of a circle of radius 21 cm if ∠AOB = 120° (Example 2, use π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sector = (120/360)(22/7)(441) = 462 cm². Triangle = (441√3)/4 cm². Segment = (462 − 441√3/4) cm² = (21/4)(88 − 21√3) cm².',
                'options' => [
                    ['(21/4)(88 − 21√3) cm²', true],
                    ['(21/4)(88 + 21√3) cm²', false],
                    ['(21/2)(88 − 21√3) cm²', false],
                    ['462 − 441√3/2 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A chord of a circle of radius 15 cm subtends an angle of 60° at the centre. Find the areas of the corresponding minor and major segments (Ex 11.1, Q6, use π = 3.14, √3 = 1.73).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sector = (1/6)(3.14)(225) = 117.75 cm². Triangle = (1.73/4)(225) = 97.3125 cm². Minor segment = 20.4375 cm². Major segment = 706.5 − 20.4375 = 686.0625 cm².',
                'options' => [
                    ['20.4375 cm² and 686.0625 cm²', true],
                    ['20.4375 cm² and 588.75 cm²', false],
                    ['22.4375 cm² and 684.0625 cm²', false],
                    ['18.4375 cm² and 688.0625 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A chord of a circle of radius 12 cm subtends an angle of 120° at the centre. Find the area of the corresponding segment (Ex 11.1, Q7, use π = 3.14, √3 = 1.73).',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Sector = (1/3)(3.14)(144) = 150.72 cm². Triangle = (1/2)(12²)(sin 120°) = 72 × (1.73/2) = 62.28 cm². Segment = 150.72 − 62.28 = 88.44 cm².',
                'options' => [
                    ['88.44 cm²', true],
                    ['84.44 cm²', false],
                    ['92.44 cm²', false],
                    ['62.28 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A car has two wipers that do not overlap. Each wiper blade is 25 cm long and sweeps through 115°. Find the total area cleaned at each sweep (Ex 11.1, Q11, π = 22/7).',
                'description' => $secC,
                'marks' => 3,
                'solution' => '2 × (115/360) × (22/7) × 625 = (23 × 11 × 625) / (18 × 7) = 158125/126 cm².',
                'options' => [
                    ['158125/126 cm²', true],
                    ['158125/252 cm²', false],
                    ['158125/63 cm²', false],
                    ['158125/18 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] The perimeter of a sector of a circle of radius 5.2 cm is 16.4 cm. Find the area of the sector.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'l = 16.4 − 2(5.2) = 6 cm. Area = (1/2)lr = (1/2)(6)(5.2) = 15.6 cm².',
                'options' => [
                    ['15.6 cm²', true],
                    ['16.4 cm²', false],
                    ['31.2 cm²', false],
                    ['13.0 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the area of a sector of a circle of radius 14 cm whose arc length is 22 cm.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Area = (1/2)lr = (1/2)(22)(14) = 154 cm².',
                'options' => [
                    ['154 cm²', true],
                    ['308 cm²', false],
                    ['77 cm²', false],
                    ['144 cm²', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] A horse is tied to a peg at one corner of a 15 m square grass field with a 5 m rope (Ex 11.1, Q8 — Fig. 11.8, π = 3.14). Find: (i) grazing area, (ii) increase in grazing area if the rope were 10 m long instead of 5 m.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) (1/4)(3.14)(25) = 19.625 m². (ii) New area = (1/4)(3.14)(100) = 78.5 m². Increase = 78.5 − 19.625 = 58.875 m².',
                'options' => [
                    ['(i) 19.625 m², (ii) 58.875 m²', true],
                    ['(i) 19.625 m², (ii) 78.5 m²', false],
                    ['(i) 25 m², (ii) 58.875 m²', false],
                    ['(i) 19.625 m², (ii) 48.875 m²', false],
                ],
            ],
            [
                'name' => '[Board S1] A brooch is made with silver wire as a circle of diameter 35 mm and 5 diameters dividing it into 10 equal sectors (Ex 11.1, Q9 — Fig. 11.9, π = 22/7). Find: (i) total silver wire required, (ii) area of each sector.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(i) πd + 5d = 110 + 175 = 285 mm. (ii) (1/10)(22/7)(35/2)² = 385/4 mm².',
                'options' => [
                    ['(i) 285 mm, (ii) 385/4 mm²', true],
                    ['(i) 285 mm, (ii) 385/2 mm²', false],
                    ['(i) 250 mm, (ii) 385/4 mm²', false],
                    ['(i) 110 mm, (ii) 385/4 mm²', false],
                ],
            ],
            [
                'name' => '[Board S1] A round table cover of radius 28 cm has six equal designs around its border (Ex 11.1, Q13 — Fig. 11.11, use √3 = 1.7, π = 22/7). Find the cost of making the designs at ₹0.35 per cm².',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Total area of 6 segments = πr² − 6 × (√3/4)r² = 2464 − 6(1.7/4)(784) = 2464 − 1999.2 = 464.8 cm². Cost = 464.8 × 0.35 = ₹162.68.',
                'options' => [
                    ['₹162.68', true],
                    ['₹152.68', false],
                    ['₹172.68', false],
                    ['₹184.50', false],
                ],
            ],
            [
                'name' => '[Board S1] A pendulum swings through an angle of 30° and describes an arc of 8.8 cm (use π = 22/7). Find the length of the pendulum and the area swept.',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(30/360) × 2 × (22/7) × r = 8.8 → r = 16.8 cm. Area = (1/2)lr = (1/2)(8.8)(16.8) = 73.92 cm².',
                'options' => [
                    ['Length = 16.8 cm, area = 73.92 cm²', true],
                    ['Length = 16.8 cm, area = 147.84 cm²', false],
                    ['Length = 8.4 cm, area = 36.96 cm²', false],
                    ['Length = 14 cm, area = 61.6 cm²', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Clock Minute Hand): A wall clock has a minute hand of length 7 cm (π = 22/7). Find: (i) angle swept in 15 minutes, (ii) area swept in 15 minutes.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (15/60) × 360° = 90°. (ii) (1/4)(22/7)(49) = 38.5 cm².',
                'options' => [
                    ['(i) 90°, (ii) 38.5 cm²', true],
                    ['(i) 90°, (ii) 77 cm²', false],
                    ['(i) 60°, (ii) 38.5 cm²', false],
                    ['(i) 90°, (ii) 154 cm²', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Sprinkler Coverage): A lawn sprinkler sprays water up to a radius of 14 m over a sector of 90° (π = 22/7). Find: (i) area of lawn watered, (ii) length of the curved boundary arc.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) (1/4)(22/7)(196) = 154 m². (ii) (1/4) × 2 × (22/7) × 14 = 22 m.',
                'options' => [
                    ['(i) 154 m², (ii) 22 m', true],
                    ['(i) 154 m², (ii) 44 m', false],
                    ['(i) 308 m², (ii) 22 m', false],
                    ['(i) 77 m², (ii) 22 m', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Pizza Slice): A circular pizza of diameter 28 cm is cut into 8 equal slices (π = 22/7). Find: (i) central angle of each slice, (ii) area of each slice.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) 360°/8 = 45°. (ii) r = 14 cm → (1/8)(22/7)(196) = 77 cm².',
                'options' => [
                    ['(i) 45°, (ii) 77 cm²', true],
                    ['(i) 45°, (ii) 154 cm²', false],
                    ['(i) 60°, (ii) 77 cm²', false],
                    ['(i) 45°, (ii) 66 cm²', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Areas Related to Circles, Board Set-1', $questionsData);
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
