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

class Class8MathsPart2Chapter3ProportionalReasoning2BoardSet2Seeder extends Seeder
{
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part-II Chapter 3: Proportional Reasoning-2', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion-Reason
            [
                'name' => '[Board S2] Q1. What does RF stand for in cartography (maps)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Representative Fraction', true],
                    ['Ratio Factor', false],
                    ['Regional Formula', false],
                    ['Relative Frequency', false],
                ],
                'solution' => "Step 1: RF stands for Representative Fraction, the ratio between a distance on a map and the corresponding actual distance on the ground.\nAnswer: Representative Fraction",
            ],
            [
                'name' => '[Board S2] Q2. If a map has RF 1 : 60,00,000, what actual geographical distance corresponds to 4.5 cm on the map?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['270 km', true],
                    ['27 km', false],
                    ['2700 km', false],
                    ['135 km', false],
                ],
                'solution' => "Step 1: 1 cm = 60 km, so 4.5 cm = 4.5 × 60 = 270 km.\nAnswer: 270 km",
            ],
            [
                'name' => '[Board S2] Q3. In a classroom map-making activity with scale 1 : 50, a blackboard of actual length 250 cm will be drawn with what length on paper?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 cm', true],
                    ['50 cm', false],
                    ['12.5 cm', false],
                    ['2.5 cm', false],
                ],
                'solution' => "Step 1: Drawing length = 250 ÷ 50 = 5 cm.\nAnswer: 5 cm",
            ],
            [
                'name' => '[Board S2] Q4. Which ratio is proportional to 8 : 4 : 2 : 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 : 2 : 1 : 0.5', true],
                    ['4 : 2 : 1 : 1', false],
                    ['16 : 8 : 4 : 1', false],
                    ['6 : 2 : 1 : 0.5', false],
                ],
                'solution' => "Step 1: Dividing each term of 8 : 4 : 2 : 1 by 2 gives 4 : 2 : 1 : 0.5.\nAnswer: 4 : 2 : 1 : 0.5",
            ],
            [
                'name' => '[Board S2] Q5. When a quantity x is divided in the ratio a : b : c, the first part is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['x × a / (a + b + c)', true],
                    ['x × (a + b + c) / a', false],
                    ['x × a / (b + c)', false],
                    ['x / (a × b × c)', false],
                ],
                'solution' => "Step 1: Each part equals x multiplied by that term divided by the sum of all ratio terms.\nAnswer: x × a / (a + b + c)",
            ],
            [
                'name' => '[Board S2] Q6. If Red : Blue : White :: 2 : 3 : 5 and Yasmin uses 6 litres of blue paint, what is the total volume of purple paint?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 litres', true],
                    ['10 litres', false],
                    ['15 litres', false],
                    ['30 litres', false],
                ],
                'solution' => "Step 1: 3 parts = 6 litres ⇒ 1 part = 2 litres.\nStep 2: Total parts = 2 + 3 + 5 = 10 ⇒ 10 × 2 = 20 litres.\nAnswer: 20 litres",
            ],
            [
                'name' => '[Board S2] Q7. A triangle has angles in the ratio 1 : 3 : 5. What is the smallest angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20°', true],
                    ['30°', false],
                    ['40°', false],
                    ['15°', false],
                ],
                'solution' => "Step 1: Smallest angle = 180° × 1 / (1 + 3 + 5) = 180° / 9 = 20°.\nAnswer: 20°",
            ],
            [
                'name' => '[Board S2] Q8. If two triangles both have side lengths in the ratio 3 : 4 : 5, then they are:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Not necessarily congruent, though they have the same shape (similar)', true],
                    ['Always congruent to each other', false],
                    ['Always equilateral', false],
                    ['Impossible to construct', false],
                ],
                'solution' => "Step 1: Side ratios 3:4:5 can give triangles like (3,4,5) and (6,8,10), which have different sizes and hence are not congruent.\nAnswer: Not necessarily congruent, though they have the same shape (similar)",
            ],
            [
                'name' => '[Board S2] Q9. In a pie chart of TV channel viewers, Entertainment = 50%, Sports = 25%, News = 15%, Information = 10%. What is the central angle for News?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['54°', true],
                    ['36°', false],
                    ['72°', false],
                    ['45°', false],
                ],
                'solution' => "Step 1: 15% of 360° = (15/100) × 360° = 54°.\nAnswer: 54°",
            ],
            [
                'name' => '[Board S2] Q10. In a pie chart of 40 students, Grade B has 10 students. What is its central angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['108°', false],
                    ['72°', false],
                    ['54°', false],
                ],
                'solution' => "Step 1: (10 / 40) × 360° = (1/4) × 360° = 90°.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S2] Q11. When a : b :: c : d is a direct proportion, which formula gives d?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['d = bc / a', true],
                    ['d = ab / c', false],
                    ['d = ac / b', false],
                    ['d = a / (bc)', false],
                ],
                'solution' => "Step 1: From a × d = b × c, dividing by a gives d = bc / a.\nAnswer: d = bc / a",
            ],
            [
                'name' => '[Board S2] Q12. Which table represents an inverse proportion between x and y?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['x: 40, 80, 25, 16; y: 20, 10, 32, 50', true],
                    ['x: 40, 80, 25, 16; y: 20, 10, 12.5, 8', false],
                    ['x: 10, 20, 30; y: 5, 10, 15', false],
                    ['x: 2, 4, 6; y: 6, 12, 18', false],
                ],
                'solution' => "Step 1: Check xy: 40×20 = 800, 80×10 = 800, 25×32 = 800, 16×50 = 800. Constant product = 800.\nAnswer: x: 40, 80, 25, 16; y: 20, 10, 32, 50",
            ],
            [
                'name' => '[Board S2] Q13. If x and y are inversely proportional, and x = 16 when y = 9, what is y when x = 12?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['16', false],
                    ['6', false],
                    ['24', false],
                ],
                'solution' => "Step 1: xy = 16 × 9 = 144.\nStep 2: When x = 12, y = 144 ÷ 12 = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S2] Q14. Three workers can paint a fence in 4 days. If 1 more worker joins, how many days will it take them?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 days', true],
                    ['5 days', false],
                    ['2 days', false],
                    ['4 days', false],
                ],
                'solution' => "Step 1: Total workers = 3 + 1 = 4. Inverse proportion: 3 × 4 = 4 × x ⇒ x = 3 days.\nAnswer: 3 days",
            ],
            [
                'name' => '[Board S2] Q15. A school has 8 periods a day, each of 45 minutes. If it changes to 9 periods a day with the same total school hours, how long is each period?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40 minutes', true],
                    ['50 minutes', false],
                    ['35 minutes', false],
                    ['42 minutes', false],
                ],
                'solution' => "Step 1: Total time = 8 × 45 = 360 minutes.\nStep 2: Duration per period = 360 ÷ 9 = 40 minutes.\nAnswer: 40 minutes",
            ],
            [
                'name' => '[Board S2] Q16. If x and y are directly proportional, then:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['x₁/y₁ = x₂/y₂ = k', true],
                    ['x₁y₁ = x₂y₂ = k', false],
                    ['x₁ + y₁ = x₂ + y₂', false],
                    ['x₁/x₂ = y₂/y₁', false],
                ],
                'solution' => "Step 1: In direct proportion, the quotient x/y remains constant.\nAnswer: x₁/y₁ = x₂/y₂ = k",
            ],
            [
                'name' => '[Board S2] Q17. When Puneeth’s father increases his speed from 5 km/h (walking) to 15 km/h (bicycle), his travel time changes by what factor?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', true],
                    ['3', false],
                    ['1/2', false],
                    ['1/4', false],
                ],
                'solution' => "Step 1: Speed increases by factor 3 (5 to 15), so in inverse proportion, time changes by factor 1/3 (18 h to 6 h).\nAnswer: 1/3",
            ],
            [
                'name' => '[Board S2] Q18. Two quantities are in direct proportion. Which of the following is an example?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Length of cloth bought and price paid at a fixed rate per metre', true],
                    ['Number of taps filling a tank and time taken to fill it', false],
                    ['Number of painters and days needed to paint a wall of fixed size', false],
                    ['Speed of a car and time taken for a fixed distance', false],
                ],
                'solution' => "Step 1: More cloth costs proportionally more money at a fixed rate per metre, so it is direct proportion.\nAnswer: Length of cloth bought and price paid at a fixed rate per metre",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): In a direct proportion a : b :: c : d, if a doubles, then b also doubles (for fixed c and d? No, when comparing x and y, both change by the same factor).\nLet us state clearly: Assertion (A): When the number of taps filling a tank is doubled, the time taken to fill the tank is halved.\nReason (R): Number of taps and time taken to fill a tank are in inverse proportion.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Doubling the number of identical taps halves the filling time because taps and time are inversely proportional.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): The ratio 12 : 10 : 8 : 6 : 4 in simplest form is 6 : 5 : 4 : 3 : 2.\nReason (R): Dividing all terms of a ratio by their HCF gives the simplest form of the ratio.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: The HCF of 12, 10, 8, 6, 4 is 2. Dividing all terms by 2 gives 6 : 5 : 4 : 3 : 2.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Convert a map Representative Fraction (RF) distance of 60,00,000 cm into kilometres, and find the ground distance for 3 cm on such a map.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['60 km; 180 km for 3 cm', true],
                    ['600 km; 1800 km for 3 cm', false],
                    ['6 km; 18 km for 3 cm', false],
                    ['60 km; 20 km for 3 cm', false],
                ],
                'solution' => "Step 1: 60,00,000 cm ÷ 1,00,000 = 60 km.\nStep 2: 3 cm on map = 3 × 60 = 180 km.\nAnswer: 60 km; 180 km for 3 cm",
            ],
            [
                'name' => '[Board S2] Q22. Check whether x and y are in inverse proportion for: x = 30, 90, 150, 10 and y = 15, 5, 3, 45.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, because xy = 450 is constant for every pair', true],
                    ['No, because 30 × 15 ≠ 10 × 45', false],
                    ['Yes, because x/y = 2 is constant', false],
                    ['No, because x and y both increase', false],
                ],
                'solution' => "Step 1: 30×15 = 450, 90×5 = 450, 150×3 = 450, 10×45 = 450.\nStep 2: Since xy = 450 is constant, x and y are in inverse proportion.\nAnswer: Yes, because xy = 450 is constant for every pair",
            ],
            [
                'name' => '[Board S2] Q23. Find the central angles for a pie chart of TV viewers: Entertainment 50%, Sports 25%, News 15%, Information 10%.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['180°, 90°, 54°, 36°', true],
                    ['180°, 90°, 45°, 45°', false],
                    ['160°, 100°, 60°, 40°', false],
                    ['180°, 72°, 54°, 54°', false],
                ],
                'solution' => "Step 1: 50% of 360° = 180°; 25% of 360° = 90°; 15% of 360° = 54°; 10% of 360° = 36°.\nAnswer: 180°, 90°, 54°, 36°",
            ],
            [
                'name' => '[Board S2] Q24. Divide ₹720 in the ratio 2 : 3 : 4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹160, ₹240, ₹320', true],
                    ['₹180, ₹240, ₹300', false],
                    ['₹120, ₹240, ₹360', false],
                    ['₹200, ₹240, ₹280', false],
                ],
                'solution' => "Step 1: Sum of parts = 2 + 3 + 4 = 9. 720 ÷ 9 = ₹80.\nStep 2: Parts are 2×80 = ₹160, 3×80 = ₹240, 4×80 = ₹320.\nAnswer: ₹160, ₹240, ₹320",
            ],
            [
                'name' => '[Board S2] Q25. If x and y are inversely proportional and x₁ = 16, y₁ = 9, find x when y = 48 and find y when x = 36.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['x = 3 when y = 48; y = 4 when x = 36', true],
                    ['x = 4 when y = 48; y = 3 when x = 36', false],
                    ['x = 6 when y = 48; y = 2 when x = 36', false],
                    ['x = 3 when y = 48; y = 6 when x = 36', false],
                ],
                'solution' => "Step 1: Constant k = 16 × 9 = 144.\nStep 2: When y = 48, x = 144 ÷ 48 = 3. When x = 36, y = 144 ÷ 36 = 4.\nAnswer: x = 3 when y = 48; y = 4 when x = 36",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. In a spice mix, coriander : chillies : toor dal : fenugreek :: 8 : 4 : 2 : 1. If a chef uses 6 spoons of toor dal, how many spoons of the other three ingredients are needed?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['24 coriander, 12 chillies, 3 fenugreek', true],
                    ['16 coriander, 8 chillies, 2 fenugreek', false],
                    ['24 coriander, 12 chillies, 4 fenugreek', false],
                    ['12 coriander, 6 chillies, 3 fenugreek', false],
                ],
                'solution' => "Step 1: Toor dal is 2 parts = 6 spoons ⇒ 1 part = 3 spoons.\nStep 2: Coriander = 8×3 = 24, Chillies = 4×3 = 12, Fenugreek = 1×3 = 3 spoons.\nAnswer: 24 coriander, 12 chillies, 3 fenugreek",
            ],
            [
                'name' => '[Board S2] Q27. A triangle has angles in the ratio 2 : 3 : 4. Find all three angles of the triangle.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['40°, 60°, 80°', true],
                    ['30°, 60°, 90°', false],
                    ['20°, 60°, 100°', false],
                    ['45°, 60°, 75°', false],
                ],
                'solution' => "Step 1: Sum of parts = 2 + 3 + 4 = 9. 180° ÷ 9 = 20°.\nStep 2: Angles = 2×20° = 40°, 3×20° = 60°, 4×20° = 80°.\nAnswer: 40°, 60°, 80°",
            ],
            [
                'name' => '[Board S2] Q28. A small pump fills a tank in 3 hours and a large pump fills it in 2 hours. How long will it take if both pumps work together?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1 hour 12 minutes (6/5 hours)', true],
                    ['1 hour 30 minutes (3/2 hours)', false],
                    ['2 hours 30 minutes', false],
                    ['50 minutes (5/6 hour)', false],
                ],
                'solution' => "Step 1: Combined 1-hour work = 1/3 + 1/2 = 5/6.\nStep 2: Time = 6/5 hours = 1.2 hours = 1 hour 12 minutes.\nAnswer: 1 hour 12 minutes (6/5 hours)",
            ],
            [
                'name' => '[Board S2] Q29. A hostel has food for 120 students for 20 days. If 40 more students join, how many days will the food last?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['15 days', true],
                    ['16 days', false],
                    ['12 days', false],
                    ['18 days', false],
                ],
                'solution' => "Step 1: Total students = 120 + 40 = 160.\nStep 2: Inverse proportion: 120 × 20 = 160 × x ⇒ x = 2400 / 160 = 15 days.\nAnswer: 15 days",
            ],
            [
                'name' => '[Board S2] Q30. In a school transport pie chart (Bus 120°, Walk 90°, Cycle 60°, Two-wheeler 60°, Car 30°), if 240 students took part in the survey, how many students use Bus and how many use Cycle?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Bus: 80 students, Cycle: 40 students', true],
                    ['Bus: 60 students, Cycle: 40 students', false],
                    ['Bus: 80 students, Cycle: 60 students', false],
                    ['Bus: 120 students, Cycle: 60 students', false],
                ],
                'solution' => "Step 1: Bus = (120/360) × 240 = (1/3) × 240 = 80 students.\nStep 2: Cycle = (60/360) × 240 = (1/6) × 240 = 40 students.\nAnswer: Bus: 80 students, Cycle: 40 students",
            ],
            [
                'name' => '[Board S2] Q31. A car covers a journey in 4 hours at 50 km/h. What speed is needed to cover the same journey in 2.5 hours?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['80 km/h', true],
                    ['75 km/h', false],
                    ['100 km/h', false],
                    ['62.5 km/h', false],
                ],
                'solution' => "Step 1: Distance = 50 × 4 = 200 km.\nStep 2: Required speed = 200 ÷ 2.5 = 80 km/h.\nAnswer: 80 km/h",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. A concrete mixture of 220 units is made with cement : sand : gravel :: 1 : 1.5 : 3. Find the units of cement, sand, and gravel needed. If only 15 units of cement are available, how much total concrete can be made in the same ratio?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['For 220 units: 40 cement, 60 sand, 120 gravel; With 15 cement: 82.5 units total concrete', true],
                    ['For 220 units: 40 cement, 60 sand, 120 gravel; With 15 cement: 75 units total concrete', false],
                    ['For 220 units: 20 cement, 30 sand, 60 gravel; With 15 cement: 82.5 units total concrete', false],
                    ['For 220 units: 44 cement, 66 sand, 110 gravel; With 15 cement: 90 units total concrete', false],
                ],
                'solution' => "Step 1: Sum of parts = 1 + 1.5 + 3 = 5.5. For 220 units, multiplier = 220 ÷ 5.5 = 40.\nStep 2: Cement = 40, Sand = 60, Gravel = 120.\nStep 3: With 15 units of cement (multiplier 15): total concrete = 15 × 5.5 = 82.5 units.\nAnswer: For 220 units: 40 cement, 60 sand, 120 gravel; With 15 cement: 82.5 units total concrete",
            ],
            [
                'name' => '[Board S2] Q33. A survey of 180 students recorded their favourite subjects: Maths = 45, Science = 40, Language = 35, Social Science = 30, Arts = 30. Reduce the ratio to simplest form and find the central angle for each subject in a pie chart.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Simplest ratio 9:8:7:6:6; Angles: 90°, 80°, 70°, 60°, 60°', true],
                    ['Simplest ratio 9:8:7:6:6; Angles: 90°, 70°, 80°, 60°, 60°', false],
                    ['Simplest ratio 15:13:11:10:10; Angles: 90°, 80°, 70°, 60°, 60°', false],
                    ['Simplest ratio 9:8:7:6:6; Angles: 100°, 80°, 70°, 55°, 55°', false],
                ],
                'solution' => "Step 1: HCF of 45, 40, 35, 30, 30 is 5. Simplest ratio = 9 : 8 : 7 : 6 : 6 (sum = 36).\nStep 2: 360° ÷ 36 = 10° per part.\nStep 3: Maths = 90°, Science = 80°, Language = 70°, Social Science = 60°, Arts = 60°.\nAnswer: Simplest ratio 9:8:7:6:6; Angles: 90°, 80°, 70°, 60°, 60°",
            ],
            [
                'name' => '[Board S2] Q34. Explain the difference between direct proportion and inverse proportion with their algebraic equations (x₁, x₂, y₁, y₂). Using these, solve: (a) 15 notebooks cost ₹225; find the cost of 24 notebooks. (b) 15 workers build a wall in 12 days; how many workers are needed to build it in 9 days?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Direct: x₁/y₁ = x₂/y₂, Inverse: x₁y₁ = x₂y₂; (a) ₹360; (b) 20 workers', true],
                    ['Direct: x₁y₁ = x₂y₂, Inverse: x₁/y₁ = x₂/y₂; (a) ₹360; (b) 20 workers', false],
                    ['Direct: x₁/y₁ = x₂/y₂, Inverse: x₁y₁ = x₂y₂; (a) ₹320; (b) 18 workers', false],
                    ['Direct: x₁/y₁ = x₂/y₂, Inverse: x₁y₁ = x₂y₂; (a) ₹360; (b) 11.25 workers', false],
                ],
                'solution' => "Step 1: Direct proportion: x₁/y₁ = x₂/y₂ (both change by same factor). Inverse proportion: x₁y₁ = x₂y₂ (one changes by n, other by 1/n).\nStep 2: (a) 15/225 = 24/y ⇒ y = (24 × 225)/15 = ₹360.\nStep 3: (b) 15 × 12 = x × 9 ⇒ x = 180/9 = 20 workers.\nAnswer: Direct: x₁/y₁ = x₂/y₂, Inverse: x₁y₁ = x₂y₂; (a) ₹360; (b) 20 workers",
            ],
            [
                'name' => '[Board S2] Q35. Pipe A can fill a cistern in 4 hours and Pipe B can fill it in 6 hours. If both pipes are opened together, find the work done in 1 hour and the total time taken to fill the cistern.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['5/12 of cistern in 1 hour; Time = 12/5 hours (2 hours 24 minutes)', true],
                    ['5/12 of cistern in 1 hour; Time = 5 hours', false],
                    ['2/10 of cistern in 1 hour; Time = 5 hours', false],
                    ['7/12 of cistern in 1 hour; Time = 12/7 hours', false],
                ],
                'solution' => "Step 1: In 1 hour, Pipe A fills 1/4 and Pipe B fills 1/6.\nStep 2: Together in 1 hour = 1/4 + 1/6 = 3/12 + 2/12 = 5/12.\nStep 3: Time = 12/5 hours = 2.4 hours = 2 hours 24 minutes.\nAnswer: 5/12 of cistern in 1 hour; Time = 12/5 hours (2 hours 24 minutes)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study (Classroom Map Making Activity):\nStudents draw a map of their rectangular classroom at a scale (RF) of 1 : 50. The actual classroom is 8 m long and 6 m wide, and the teacher’s desk is 1.5 m long.\n(a) What are the length and width of the classroom on the paper map (in cm)?\n(b) What is the length of the teacher’s desk on the map (in cm)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Classroom: 16 cm × 12 cm; Desk: 3 cm', true],
                    ['Classroom: 160 cm × 120 cm; Desk: 30 cm', false],
                    ['Classroom: 8 cm × 6 cm; Desk: 1.5 cm', false],
                    ['Classroom: 40 cm × 30 cm; Desk: 7.5 cm', false],
                ],
                'solution' => "Step 1: 8 m = 800 cm ⇒ 800 ÷ 50 = 16 cm; 6 m = 600 cm ⇒ 600 ÷ 50 = 12 cm.\nStep 2: Desk = 1.5 m = 150 cm ⇒ 150 ÷ 50 = 3 cm.\nAnswer: Classroom: 16 cm × 12 cm; Desk: 3 cm",
            ],
            [
                'name' => "[Board S2] Q37. Case Study (Animal Sleep Pie Charts):\nAverage daily sleep hours out of 24 hours are represented on a 24-hour pie chart for different animals: Human = 8 h, Cat = 13 h, Bat = 20 h, Giraffe = 2.5 h.\n(a) What central angle represents a Human’s 8-hour sleep?\n(b) What central angle represents a Bat’s 20-hour sleep?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Human: 120°, Bat: 300°', true],
                    ['Human: 120°, Bat: 240°', false],
                    ['Human: 90°, Bat: 300°', false],
                    ['Human: 100°, Bat: 280°', false],
                ],
                'solution' => "Step 1: 1 hour = 360° ÷ 24 = 15°.\nStep 2: Human (8 h) = 8 × 15° = 120°; Bat (20 h) = 20 × 15° = 300°.\nAnswer: Human: 120°, Bat: 300°",
            ],
            [
                'name' => "[Board S2] Q38. Case Study (School Library Book Ratio):\nA school library has books in Odiya, Hindi, and English in the ratio 3 : 2 : 1.\n(a) If the library has 450 books in total, how many books are in each language?\n(b) If 60 more English books are added, what is the new ratio Odiya : Hindi : English in simplest form?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['225 Odiya, 150 Hindi, 75 English; New ratio 5 : 10/3 : 3 → 15 : 10 : 9', true],
                    ['225 Odiya, 150 Hindi, 75 English; New ratio 3 : 2 : 2', false],
                    ['200 Odiya, 150 Hindi, 100 English; New ratio 5 : 3 : 4', false],
                    ['225 Odiya, 150 Hindi, 75 English; New ratio 9 : 6 : 5', false],
                ],
                'solution' => "Step 1: Sum = 3+2+1 = 6; 450 ÷ 6 = 75. Odiya = 225, Hindi = 150, English = 75.\nStep 2: Adding 60 English books gives 75 + 60 = 135 English books.\nStep 3: Ratio 225 : 150 : 135 divided by HCF = 15 gives 15 : 10 : 9.\nAnswer: 225 Odiya, 150 Hindi, 75 English; New ratio 5 : 10/3 : 3 → 15 : 10 : 9",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Proportional Reasoning-2, Board Set-2',
            $questionsData
        );
    }

    private function seedExam(
        Syllabus $syllabus,
        Standard $standard,
        Subject $subject,
        Chapter $chapter,
        User $admin,
        string $examName,
        array $questionsData
    ): void {
        DB::transaction(function () use ($syllabus, $standard, $subject, $chapter, $admin, $examName, $questionsData): void {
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
