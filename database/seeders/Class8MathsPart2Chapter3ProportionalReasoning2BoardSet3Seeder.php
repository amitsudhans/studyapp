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

class Class8MathsPart2Chapter3ProportionalReasoning2BoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. For idli batter, rice and urad dal are mixed in the ratio 2 : 1. If 8 cups of rice are used, how many cups of urad dal are needed?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 cups', true],
                    ['2 cups', false],
                    ['16 cups', false],
                    ['6 cups', false],
                ],
                'solution' => "Step 1: 2 : 1 :: 8 : x ⇒ x = (8 × 1) / 2 = 4 cups.\nAnswer: 4 cups",
            ],
            [
                'name' => '[Board S3] Q2. Does a Representative Fraction (RF) on a map measure road distance or geographical (straight-line) distance?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Geographical (straight-line) distance', true],
                    ['Road distance', false],
                    ['Railway track distance', false],
                    ['Walking path distance', false],
                ],
                'solution' => "Step 1: RF compares map distance to actual geographical distance on the ground, not road distance.\nAnswer: Geographical (straight-line) distance",
            ],
            [
                'name' => '[Board S3] Q3. On a map with scale 1 : 50,00,000, what actual distance does 2 cm represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100 km', true],
                    ['10 km', false],
                    ['50 km', false],
                    ['1000 km', false],
                ],
                'solution' => "Step 1: 2 × 50,00,000 cm = 1,00,00,000 cm = 100 km.\nAnswer: 100 km",
            ],
            [
                'name' => '[Board S3] Q4. If a : b :: c : d, which of the following is equivalent to a × d = b × c?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a/c = b/d', true],
                    ['a/b = d/c', false],
                    ['a × c = b × d', false],
                    ['a + c = b + d', false],
                ],
                'solution' => "Step 1: Dividing a × d = b × c by (c × d) gives a/c = b/d.\nAnswer: a/c = b/d",
            ],
            [
                'name' => '[Board S3] Q5. Divide 60 in the ratio 1 : 2 : 3.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10, 20, 30', true],
                    ['15, 20, 25', false],
                    ['12, 24, 24', false],
                    ['5, 15, 40', false],
                ],
                'solution' => "Step 1: Sum = 1+2+3 = 6; 60 ÷ 6 = 10. Parts = 10, 20, 30.\nAnswer: 10, 20, 30",
            ],
            [
                'name' => '[Board S3] Q6. In a concrete ratio cement : sand : gravel :: 1 : 1.5 : 3, how many parts in total make one batch?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5.5 parts', true],
                    ['4.5 parts', false],
                    ['6 parts', false],
                    ['5 parts', false],
                ],
                'solution' => "Step 1: 1 + 1.5 + 3 = 5.5 parts.\nAnswer: 5.5 parts",
            ],
            [
                'name' => '[Board S3] Q7. A triangle has angles in the ratio 1 : 2 : 3. What kind of triangle is it?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Right-angled triangle (30°, 60°, 90°)', true],
                    ['Equilateral triangle', false],
                    ['Obtuse-angled triangle', false],
                    ['Isosceles triangle', false],
                ],
                'solution' => "Step 1: 180° ÷ (1+2+3) = 30°. Angles are 30°, 60°, 90° (right-angled).\nAnswer: Right-angled triangle (30°, 60°, 90°)",
            ],
            [
                'name' => '[Board S3] Q8. In a pie chart, if a sector has central angle 72°, what percentage of the whole does it represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20%', true],
                    ['25%', false],
                    ['15%', false],
                    ['18%', false],
                ],
                'solution' => "Step 1: (72° / 360°) × 100% = (1/5) × 100% = 20%.\nAnswer: 20%",
            ],
            [
                'name' => '[Board S3] Q9. In a pie chart of 40 students’ grades, Grade E has 4 students. What is its central angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36°', true],
                    ['54°', false],
                    ['72°', false],
                    ['18°', false],
                ],
                'solution' => "Step 1: (4 / 40) × 360° = 36°.\nAnswer: 36°",
            ],
            [
                'name' => '[Board S3] Q10. If x and y are inversely proportional and x₁ = 5, x₂ = 60, y₁ = 18, y₂ = 1.5, what is x₁/x₂ equal to?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['y₂/y₁ (both equal 1/12)', true],
                    ['y₁/y₂ (both equal 12)', false],
                    ['x₂/x₁', false],
                    ['y₁ × y₂', false],
                ],
                'solution' => "Step 1: x₁/x₂ = 5/60 = 1/12, and y₂/y₁ = 1.5/18 = 1/12.\nAnswer: y₂/y₁ (both equal 1/12)",
            ],
            [
                'name' => '[Board S3] Q11. If one quantity changes by a factor n in an inverse proportion, the other quantity changes by the factor:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/n', true],
                    ['n', false],
                    ['n²', false],
                    ['−n', false],
                ],
                'solution' => "Step 1: In inverse proportion, when one quantity is multiplied by n, the other is multiplied by 1/n.\nAnswer: 1/n",
            ],
            [
                'name' => '[Board S3] Q12. Which of the following pairs is in DIRECT proportion?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Distance a car travels and amount of petrol in the tank', true],
                    ['Number of workers and days to finish a fixed job', false],
                    ['Speed of a vehicle and time to cover a fixed distance', false],
                    ['Number of chairs per row and number of rows for a fixed total', false],
                ],
                'solution' => "Step 1: More petrol allows proportionally more distance to be travelled (direct proportion).\nAnswer: Distance a car travels and amount of petrol in the tank",
            ],
            [
                'name' => '[Board S3] Q13. If 15 workers can finish a task in 8 days, how many days will 20 workers take?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 days', true],
                    ['10 days', false],
                    ['12 days', false],
                    ['4 days', false],
                ],
                'solution' => "Step 1: 15 × 8 = 20 × x ⇒ x = 120 ÷ 20 = 6 days.\nAnswer: 6 days",
            ],
            [
                'name' => '[Board S3] Q14. A tap fills 3 tanks in 9 hours. How many tanks can it fill in 15 hours?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 tanks', true],
                    ['6 tanks', false],
                    ['4 tanks', false],
                    ['3 tanks', false],
                ],
                'solution' => "Step 1: Direct proportion: 3/9 = x/15 ⇒ x = 45/9 = 5 tanks.\nAnswer: 5 tanks",
            ],
            [
                'name' => '[Board S3] Q15. If x and y are in inverse proportion and xy = 144, what is y when x = 8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18', true],
                    ['16', false],
                    ['12', false],
                    ['24', false],
                ],
                'solution' => "Step 1: y = 144 ÷ 8 = 18.\nAnswer: 18",
            ],
            [
                'name' => '[Board S3] Q16. A person can do 1/4 of a work in 1 hour. How many hours will they take to finish the entire work?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 hours', true],
                    ['1/4 hour', false],
                    ['2 hours', false],
                    ['8 hours', false],
                ],
                'solution' => "Step 1: Direct proportion between work and time: (1/4) : 1 :: 1 : x ⇒ x = 4 hours.\nAnswer: 4 hours",
            ],
            [
                'name' => '[Board S3] Q17. In a pie chart, the angle for Walk is 90°. What fraction of the total does Walk represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4', true],
                    ['1/3', false],
                    ['1/6', false],
                    ['1/2', false],
                ],
                'solution' => "Step 1: 90° / 360° = 1/4.\nAnswer: 1/4",
            ],
            [
                'name' => '[Board S3] Q18. Reduce the ratio 24 : 36 : 48 to its simplest form.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 : 3 : 4', true],
                    ['4 : 6 : 8', false],
                    ['1 : 2 : 3', false],
                    ['3 : 4 : 6', false],
                ],
                'solution' => "Step 1: HCF of 24, 36, 48 is 12. Dividing by 12 gives 2 : 3 : 4.\nAnswer: 2 : 3 : 4",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): The number of pages in a book and the time required to read it at a fixed reading speed are in direct proportion.\nReason (R): At a constant reading speed, doubling the number of pages doubles the reading time.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true; both quantities change by the same factor when reading speed is fixed.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): The table x = (40, 80, 25, 16) and y = (20, 10, 12.5, 8) is an inverse proportion.\nReason (R): Two quantities x and y are in inverse proportion if xy = k is constant for all corresponding pairs.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
                'solution' => "Step 1: A is false because 40×20 = 800, whereas 25×12.5 = 312.5 ≠ 800.\nStep 2: R is true.\nAnswer: A is false but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Check whether the ratios 9 : 12 and 15 : 20 are proportional using the cross-multiplication method.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, proportional because 9 × 20 = 180 and 12 × 15 = 180', true],
                    ['No, because 9 × 15 = 135 and 12 × 20 = 240', false],
                    ['No, because 12 − 9 ≠ 20 − 15', false],
                    ['Yes, because 9 + 20 = 29', false],
                ],
                'solution' => "Step 1: 9 × 20 = 180 and 12 × 15 = 180.\nStep 2: Since the cross-products are equal, 9 : 12 and 15 : 20 are proportional.\nAnswer: Yes, proportional because 9 × 20 = 180 and 12 × 15 = 180",
            ],
            [
                'name' => '[Board S3] Q22. A map has Representative Fraction 1 : 40,00,000. Find the actual geographical distance between two towns that are 6 cm apart on the map.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['240 km', true],
                    ['24 km', false],
                    ['2400 km', false],
                    ['40 km', false],
                ],
                'solution' => "Step 1: 1 cm = 40,00,000 cm = 40 km.\nStep 2: 6 cm = 6 × 40 = 240 km.\nAnswer: 240 km",
            ],
            [
                'name' => '[Board S3] Q23. Divide 180 in the ratio 4 : 5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['80 and 100', true],
                    ['72 and 108', false],
                    ['60 and 120', false],
                    ['90 and 90', false],
                ],
                'solution' => "Step 1: Sum = 4 + 5 = 9; 180 ÷ 9 = 20.\nStep 2: Parts = 4×20 = 80 and 5×20 = 100.\nAnswer: 80 and 100",
            ],
            [
                'name' => '[Board S3] Q24. A box of sweets is distributed among 24 children so each gets 5 sweets. If the number of children is reduced by 4, how many sweets will each get?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6 sweets', true],
                    ['4 sweets', false],
                    ['8 sweets', false],
                    ['10 sweets', false],
                ],
                'solution' => "Step 1: Remaining children = 24 − 4 = 20.\nStep 2: 24 × 5 = 20 × x ⇒ x = 120 ÷ 20 = 6 sweets.\nAnswer: 6 sweets",
            ],
            [
                'name' => '[Board S3] Q25. 18 notebooks cost ₹270. How much will 25 such notebooks cost?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['₹375', true],
                    ['₹350', false],
                    ['₹400', false],
                    ['₹360', false],
                ],
                'solution' => "Step 1: Cost of 1 notebook = 270 ÷ 18 = ₹15.\nStep 2: Cost of 25 notebooks = 25 × 15 = ₹375.\nAnswer: ₹375",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Purple paint is made by mixing Red : Blue : White :: 2 : 3 : 5. How much of each colour is needed to make 250 ml of purple paint?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['50 ml red, 75 ml blue, 125 ml white', true],
                    ['50 ml red, 100 ml blue, 100 ml white', false],
                    ['40 ml red, 60 ml blue, 150 ml white', false],
                    ['60 ml red, 90 ml blue, 100 ml white', false],
                ],
                'solution' => "Step 1: Sum = 2 + 3 + 5 = 10; 250 ÷ 10 = 25 ml per part.\nStep 2: Red = 50 ml, Blue = 75 ml, White = 125 ml.\nAnswer: 50 ml red, 75 ml blue, 125 ml white",
            ],
            [
                'name' => '[Board S3] Q27. In a pie chart, 180 students chose their favourite sport: Cricket = 75, Football = 45, Badminton = 30, Tennis = 30. Find the central angle for each sport.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Cricket: 150°, Football: 90°, Badminton: 60°, Tennis: 60°', true],
                    ['Cricket: 120°, Football: 90°, Badminton: 75°, Tennis: 75°', false],
                    ['Cricket: 150°, Football: 60°, Badminton: 90°, Tennis: 60°', false],
                    ['Cricket: 140°, Football: 100°, Badminton: 60°, Tennis: 60°', false],
                ],
                'solution' => "Step 1: 360° ÷ 180 = 2° per student.\nStep 2: Cricket = 150°, Football = 90°, Badminton = 60°, Tennis = 60°.\nAnswer: Cricket: 150°, Football: 90°, Badminton: 60°, Tennis: 60°",
            ],
            [
                'name' => '[Board S3] Q28. 6 pipes can fill a tank in 80 minutes. How long will it take if only 5 pipes of the same type are used?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['96 minutes (1 hour 36 minutes)', true],
                    ['66.7 minutes', false],
                    ['90 minutes', false],
                    ['100 minutes', false],
                ],
                'solution' => "Step 1: Inverse proportion: 6 × 80 = 5 × x ⇒ x = 480 ÷ 5 = 96 minutes.\nAnswer: 96 minutes (1 hour 36 minutes)",
            ],
            [
                'name' => '[Board S3] Q29. A farmer has enough food to feed 20 animals in his cattle for 6 days. How long would the food last if there were 10 more animals in his cattle?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 days', true],
                    ['9 days', false],
                    ['3 days', false],
                    ['5 days', false],
                ],
                'solution' => "Step 1: Total animals = 20 + 10 = 30.\nStep 2: 20 × 6 = 30 × x ⇒ x = 120 ÷ 30 = 4 days.\nAnswer: 4 days",
            ],
            [
                'name' => '[Board S3] Q30. A worker is paid ₹1,110 for 6 days. If his total wages during a month are ₹4,625, for how many days did he work?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['25 days', true],
                    ['24 days', false],
                    ['20 days', false],
                    ['28 days', false],
                ],
                'solution' => "Step 1: Daily wage = 1110 ÷ 6 = ₹185.\nStep 2: Days worked = 4625 ÷ 185 = 25 days.\nAnswer: 25 days",
            ],
            [
                'name' => '[Board S3] Q31. Two taps A and B can fill a tank in 6 hours and 4 hours respectively. If both taps are opened together, in how many hours will the tank be filled?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2.4 hours (12/5 hours)', true],
                    ['5 hours', false],
                    ['2.5 hours', false],
                    ['10 hours', false],
                ],
                'solution' => "Step 1: Combined 1-hour work = 1/6 + 1/4 = 2/12 + 3/12 = 5/12.\nStep 2: Time = 12/5 = 2.4 hours (2 hours 24 minutes).\nAnswer: 2.4 hours (12/5 hours)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. A person has 150 coins in the ratio ₹10 : ₹5 : ₹2 : ₹1 :: 2 : 3 : 5 : 5. Find the number of coins of each type and the total value of the money.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['20 (₹10), 30 (₹5), 50 (₹2), 50 (₹1); Total = ₹500', true],
                    ['20 (₹10), 30 (₹5), 50 (₹2), 50 (₹1); Total = ₹450', false],
                    ['30 (₹10), 20 (₹5), 50 (₹2), 50 (₹1); Total = ₹550', false],
                    ['20 (₹10), 30 (₹5), 50 (₹2), 50 (₹1); Total = ₹600', false],
                ],
                'solution' => "Step 1: Sum of parts = 2+3+5+5 = 15 ⇒ 1 part = 150 ÷ 15 = 10 coins.\nStep 2: ₹10 = 20, ₹5 = 30, ₹2 = 50, ₹1 = 50.\nStep 3: Total = 20×10 + 30×5 + 50×2 + 50×1 = 200 + 150 + 100 + 50 = ₹500.\nAnswer: 20 (₹10), 30 (₹5), 50 (₹2), 50 (₹1); Total = ₹500",
            ],
            [
                'name' => '[Board S3] Q33. Can a triangle be constructed with side lengths in the ratio 3 : 4 : 5? Will all triangles drawn with this side ratio be congruent? Can a triangle be constructed with side lengths in the ratio 1 : 3 : 5? Justify your answers.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['3:4:5 yes (3+4 > 5), not congruent (different sizes like 3,4,5 and 6,8,10); 1:3:5 no (1+3 < 5)', true],
                    ['3:4:5 yes, all are congruent; 1:3:5 yes', false],
                    ['3:4:5 no; 1:3:5 yes', false],
                    ['3:4:5 yes, all are congruent; 1:3:5 no (1+3 < 5)', false],
                ],
                'solution' => "Step 1: For 3 : 4 : 5, since 3 + 4 = 7 > 5, a triangle can be constructed. Different scale factors give different-sized triangles (similar, not congruent).\nStep 2: For 1 : 3 : 5, 1 + 3 = 4 < 5, which violates the triangle inequality, so no triangle can be formed.\nAnswer: 3:4:5 yes (3+4 > 5), not congruent (different sizes like 3,4,5 and 6,8,10); 1:3:5 no (1+3 < 5)",
            ],
            [
                'name' => '[Board S3] Q34. In a school, 720 students were surveyed on their favourite subject: Maths = 200, Science = 160, Social Science = 120, Language = 140, Arts = 100. Reduce the ratio to simplest form and calculate the central angle of each slice in a pie chart.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Simplest ratio 10:8:6:7:5; Angles: 100°, 80°, 60°, 70°, 50°', true],
                    ['Simplest ratio 10:8:6:7:5; Angles: 100°, 70°, 60°, 80°, 50°', false],
                    ['Simplest ratio 20:16:12:14:10; Angles: 110°, 80°, 60°, 60°, 50°', false],
                    ['Simplest ratio 10:8:6:7:5; Angles: 90°, 80°, 70°, 70°, 50°', false],
                ],
                'solution' => "Step 1: HCF of 200, 160, 120, 140, 100 is 20. Simplest ratio = 10 : 8 : 6 : 7 : 5 (sum = 36).\nStep 2: 360° ÷ 36 = 10° per part.\nStep 3: Angles = 100°, 80°, 60°, 70°, 50°.\nAnswer: Simplest ratio 10:8:6:7:5; Angles: 100°, 80°, 60°, 70°, 50°",
            ],
            [
                'name' => '[Board S3] Q35. A cyclist travels 120 km at 30 km/h. (a) How long does the journey take? (b) Complete the inverse-proportion table for speeds 15 km/h, 20 km/h, 40 km/h, and 60 km/h. (c) What is the constant of inverse proportionality?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 4 hours; (b) 8 h, 6 h, 3 h, 2 h; (c) k = 120 km', true],
                    ['(a) 4 hours; (b) 2 h, 3 h, 6 h, 8 h; (c) k = 120 km', false],
                    ['(a) 3 hours; (b) 8 h, 6 h, 3 h, 2 h; (c) k = 90 km', false],
                    ['(a) 4 hours; (b) 8 h, 6 h, 4 h, 2 h; (c) k = 120 km', false],
                ],
                'solution' => "Step 1: At 30 km/h, time = 120 ÷ 30 = 4 hours.\nStep 2: For xy = 120: 15 km/h → 8 h, 20 km/h → 6 h, 40 km/h → 3 h, 60 km/h → 2 h.\nStep 3: Constant k = 120 km.\nAnswer: (a) 4 hours; (b) 8 h, 6 h, 3 h, 2 h; (c) k = 120 km",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study (Spice Mix Powder Proportions):\nViswanath makes spice mix powder using coriander seeds : red chillies : toor dal : fenugreek seeds :: 8 : 4 : 2 : 1.\n(a) If he uses 12 spoons of coriander seeds, how many spoons of red chillies, toor dal, and fenugreek seeds does he need?\n(b) What is the total number of spoons of ingredients in this batch?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['6 red chillies, 3 toor dal, 1.5 fenugreek; Total = 22.5 spoons', true],
                    ['6 red chillies, 3 toor dal, 1.5 fenugreek; Total = 15 spoons', false],
                    ['8 red chillies, 4 toor dal, 2 fenugreek; Total = 26 spoons', false],
                    ['6 red chillies, 4 toor dal, 2 fenugreek; Total = 24 spoons', false],
                ],
                'solution' => "Step 1: 8 parts = 12 ⇒ 1 part = 1.5 spoons.\nStep 2: Red chillies = 4×1.5 = 6, Toor dal = 2×1.5 = 3, Fenugreek = 1×1.5 = 1.5.\nStep 3: Total = 12 + 6 + 3 + 1.5 = 22.5 spoons.\nAnswer: 6 red chillies, 3 toor dal, 1.5 fenugreek; Total = 22.5 spoons",
            ],
            [
                'name' => "[Board S3] Q37. Case Study (School Timetable Scheduling):\nA school runs for 6 hours (360 minutes) of classes per day. Currently, there are 8 periods per day.\n(a) How long is each period currently?\n(b) If the school switches to 10 periods per day without changing total class time, how long will each period be?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Currently 45 minutes; With 10 periods: 36 minutes', true],
                    ['Currently 45 minutes; With 10 periods: 40 minutes', false],
                    ['Currently 40 minutes; With 10 periods: 36 minutes', false],
                    ['Currently 48 minutes; With 10 periods: 36 minutes', false],
                ],
                'solution' => "Step 1: 360 ÷ 8 = 45 minutes per period.\nStep 2: With 10 periods: 360 ÷ 10 = 36 minutes per period.\nAnswer: Currently 45 minutes; With 10 periods: 36 minutes",
            ],
            [
                'name' => "[Board S3] Q38. Case Study (Building Water Tank Supply):\nA residential building’s water tank can supply 24 families for 5 days.\n(a) For how many days will the water last if 6 more families move into the building (assuming equal consumption)?\n(b) How many families could the tank supply for 10 days?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['4 days for 30 families; 12 families for 10 days', true],
                    ['3 days for 30 families; 15 families for 10 days', false],
                    ['4 days for 30 families; 10 families for 10 days', false],
                    ['5 days for 30 families; 12 families for 10 days', false],
                ],
                'solution' => "Step 1: Constant k = 24 × 5 = 120 family-days.\nStep 2: For 24 + 6 = 30 families: 120 ÷ 30 = 4 days.\nStep 3: For 10 days: 120 ÷ 10 = 12 families.\nAnswer: 4 days for 30 families; 12 families for 10 days",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Proportional Reasoning-2, Board Set-3',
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
