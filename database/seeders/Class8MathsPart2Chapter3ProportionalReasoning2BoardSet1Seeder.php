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

class Class8MathsPart2Chapter3ProportionalReasoning2BoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. Two ratios a : b and c : d are proportional if:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a × d = b × c', true],
                    ['a × b = c × d', false],
                    ['a + d = b + c', false],
                    ['a − b = c − d', false],
                ],
                'solution' => "Step 1: By the cross-multiplication method, a : b and c : d are proportional if a × d = b × c.\nAnswer: a × d = b × c",
            ],
            [
                'name' => '[Board S1] Q2. On a map, the Representative Fraction (RF) is 1 : 60,00,000. What actual geographical distance does 1 cm on the map represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60 km', true],
                    ['6 km', false],
                    ['600 km', false],
                    ['6000 km', false],
                ],
                'solution' => "Step 1: 1 cm on map = 60,00,000 cm on ground.\nStep 2: 60,00,000 cm ÷ 1,00,000 = 60 km.\nAnswer: 60 km",
            ],
            [
                'name' => '[Board S1] Q3. Viswanath makes spice mix powder using coriander seeds : red chillies : toor dal : fenugreek seeds in the ratio 8 : 4 : 2 : 1. If Puneet has only 2 red chillies, how many spoons of coriander seeds should he use?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 spoons', true],
                    ['2 spoons', false],
                    ['6 spoons', false],
                    ['16 spoons', false],
                ],
                'solution' => "Step 1: Red chillies are halved from 4 to 2.\nStep 2: Halving coriander seeds gives 8 ÷ 2 = 4 spoons.\nAnswer: 4 spoons",
            ],
            [
                'name' => '[Board S1] Q4. If a : b : c : d :: p : q : r : s, then which of the following is true?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a/p = b/q = c/r = d/s', true],
                    ['a × p = b × q = c × r = d × s', false],
                    ['a + p = b + q = c + r = d + s', false],
                    ['a/b = p/s', false],
                ],
                'solution' => "Step 1: When two multi-term ratios are proportional, corresponding terms have the same ratio: a/p = b/q = c/r = d/s.\nAnswer: a/p = b/q = c/r = d/s",
            ],
            [
                'name' => '[Board S1] Q5. To make purple paint, Red : Blue : White :: 2 : 3 : 5. If Yasmin has 10 litres of white paint, how much red paint should she add?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 litres', true],
                    ['6 litres', false],
                    ['2 litres', false],
                    ['5 litres', false],
                ],
                'solution' => "Step 1: 5 parts = 10 litres ⇒ 1 part = 2 litres.\nStep 2: Red = 2 parts = 2 × 2 = 4 litres.\nAnswer: 4 litres",
            ],
            [
                'name' => '[Board S1] Q6. Divide 12 in the ratio 2 : 1.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 : 4', true],
                    ['6 : 6', false],
                    ['9 : 3', false],
                    ['10 : 2', false],
                ],
                'solution' => "Step 1: Sum of parts = 2 + 1 = 3. 12 ÷ 3 = 4.\nStep 2: Parts are 2 × 4 = 8 and 1 × 4 = 4.\nAnswer: 8 : 4",
            ],
            [
                'name' => '[Board S1] Q7. The angles of a triangle are in the ratio 1 : 3 : 5. What is the measure of the largest angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100°', true],
                    ['60°', false],
                    ['90°', false],
                    ['120°', false],
                ],
                'solution' => "Step 1: Sum of ratio terms = 1 + 3 + 5 = 9.\nStep 2: Largest angle = 180° × (5/9) = 100°.\nAnswer: 100°",
            ],
            [
                'name' => '[Board S1] Q8. Can you construct a triangle with side lengths in the ratio 1 : 3 : 5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because 1 + 3 < 5 (violates triangle inequality)', true],
                    ['Yes, it forms an obtuse triangle', false],
                    ['Yes, it forms a right triangle', false],
                    ['No, because 1 + 3 + 5 = 9 is odd', false],
                ],
                'solution' => "Step 1: For any triangle, the sum of the two shorter sides must exceed the longest side.\nStep 2: Here 1k + 3k = 4k < 5k, so no such triangle can be constructed.\nAnswer: No, because 1 + 3 < 5 (violates triangle inequality)",
            ],
            [
                'name' => '[Board S1] Q9. In a pie chart, what is the total central angle of a circle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360°', true],
                    ['180°', false],
                    ['90°', false],
                    ['100°', false],
                ],
                'solution' => "Step 1: The total central angle of a circle in a pie chart is 360°.\nAnswer: 360°",
            ],
            [
                'name' => '[Board S1] Q10. In a pie chart for TV channel preferences, Sports accounts for 25% of viewers. What is the central angle of the Sports sector?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90°', true],
                    ['45°', false],
                    ['180°', false],
                    ['72°', false],
                ],
                'solution' => "Step 1: 25% of 360° = (25/100) × 360° = 90°.\nAnswer: 90°",
            ],
            [
                'name' => '[Board S1] Q11. What is the simplest form of the ratio 12 : 10 : 8 : 6 : 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 : 5 : 4 : 3 : 2', true],
                    ['3 : 2.5 : 2 : 1.5 : 1', false],
                    ['6 : 5 : 4 : 2 : 1', false],
                    ['4 : 3 : 2 : 1 : 0', false],
                ],
                'solution' => "Step 1: Divide each term by the HCF = 2: 6 : 5 : 4 : 3 : 2.\nAnswer: 6 : 5 : 4 : 3 : 2",
            ],
            [
                'name' => '[Board S1] Q12. Two quantities x and y are in inverse proportion if:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['xy = k (a constant)', true],
                    ['x/y = k (a constant)', false],
                    ['x + y = k (a constant)', false],
                    ['x − y = k (a constant)', false],
                ],
                'solution' => "Step 1: Quantities x and y vary in inverse proportion when their product xy = k remains constant.\nAnswer: xy = k (a constant)",
            ],
            [
                'name' => '[Board S1] Q13. If 5 workers can move 4500 bricks in a day, how many workers are needed to move 18000 bricks in a day?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20 workers', true],
                    ['15 workers', false],
                    ['10 workers', false],
                    ['25 workers', false],
                ],
                'solution' => "Step 1: Direct proportion: 4500 : 18000 :: 5 : x ⇒ x = (18000 × 5) / 4500 = 20 workers.\nAnswer: 20 workers",
            ],
            [
                'name' => '[Board S1] Q14. A school has food provisions for 80 students for 15 days. If 20 more students join, for how many days will the provisions last?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 days', true],
                    ['10 days', false],
                    ['18 days', false],
                    ['14 days', false],
                ],
                'solution' => "Step 1: Inverse proportion: 80 × 15 = 100 × x ⇒ x = 1200 / 100 = 12 days.\nAnswer: 12 days",
            ],
            [
                'name' => '[Board S1] Q15. If 24 pencils cost ₹120, how much will 20 such pencils cost?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹100', true],
                    ['₹144', false],
                    ['₹80', false],
                    ['₹96', false],
                ],
                'solution' => "Step 1: Cost of 1 pencil = 120 / 24 = ₹5.\nStep 2: Cost of 20 pencils = 20 × 5 = ₹100.\nAnswer: ₹100",
            ],
            [
                'name' => '[Board S1] Q16. Which of the following pairs of quantities are in inverse proportion?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The speed of a cyclist and the time taken to cover a fixed route', true],
                    ['The length of cloth bought and the price paid at a fixed rate per metre', false],
                    ['The distance a car can travel and the amount of petrol in the tank', false],
                    ['The number of pages in a book and the time required to read it at a fixed speed', false],
                ],
                'solution' => "Step 1: For a fixed route, Speed × Time = Distance (constant), so speed and time are in inverse proportion.\nAnswer: The speed of a cyclist and the time taken to cover a fixed route",
            ],
            [
                'name' => '[Board S1] Q17. 2 pumps can fill a tank in 18 hours. If 2 more pumps of the same kind are added, how long will it take to fill the tank?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 hours', true],
                    ['36 hours', false],
                    ['6 hours', false],
                    ['12 hours', false],
                ],
                'solution' => "Step 1: Total pumps = 2 + 2 = 4. Inverse proportion: 2 × 18 = 4 × x ⇒ x = 9 hours.\nAnswer: 9 hours",
            ],
            [
                'name' => '[Board S1] Q18. A car takes 2 hours to reach a destination at 60 km/h. How long will it take at 80 km/h?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1.5 hours', true],
                    ['2.5 hours', false],
                    ['1 hour', false],
                    ['2.67 hours', false],
                ],
                'solution' => "Step 1: 60 × 2 = 80 × x ⇒ x = 120 / 80 = 1.5 hours.\nAnswer: 1.5 hours",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): In travelling a fixed distance of 90 km from Lucknow to Kanpur, speed and time taken are in inverse proportion.\nReason (R): As speed increases by a factor n, the time taken decreases by the factor 1/n so that Speed × Time = 90 km remains constant.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why speed and time are inversely proportional (xy = 90 = constant).\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): A triangle can be constructed with side lengths in the ratio 1 : 3 : 5.\nReason (R): In any triangle, the sum of the lengths of any two sides must be greater than the length of the third side.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
                'solution' => "Step 1: A is false because 1 + 3 = 4 < 5, violating the triangle inequality.\nStep 2: R is true.\nAnswer: A is false but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Viswanath mixed 6 cups of rice with 3 cups of urad dal, and Puneet mixed 4 cups of rice with 2 cups of urad dal. Use cross-multiplication to check if the two ratios are proportional.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, proportional because 6 × 2 = 12 and 3 × 4 = 12', true],
                    ['No, because 6 + 3 = 9 and 4 + 2 = 6', false],
                    ['No, because 6 × 4 = 24 and 3 × 2 = 6', false],
                    ['Yes, because 6 − 3 = 3 and 4 − 2 = 2', false],
                ],
                'solution' => "Step 1: Compare 6 : 3 and 4 : 2 by cross-multiplying: 6 × 2 = 12 and 3 × 4 = 12.\nStep 2: Since both products are equal, the ratios are proportional.\nAnswer: Yes, proportional because 6 × 2 = 12 and 3 × 4 = 12",
            ],
            [
                'name' => '[Board S1] Q22. A concrete mixture uses cement : sand : gravel in the ratio 1 : 1.5 : 3. If 3 bags of cement are used, how many bags of sand, gravel, and total concrete are obtained?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4.5 bags sand, 9 bags gravel, 16.5 bags total concrete', true],
                    ['4.5 bags sand, 9 bags gravel, 13.5 bags total concrete', false],
                    ['3 bags sand, 6 bags gravel, 12 bags total concrete', false],
                    ['1.5 bags sand, 3 bags gravel, 7.5 bags total concrete', false],
                ],
                'solution' => "Step 1: Multiply each term by 3: cement = 3, sand = 1.5 × 3 = 4.5, gravel = 3 × 3 = 9.\nStep 2: Total concrete = 3 + 4.5 + 9 = 16.5 bags.\nAnswer: 4.5 bags sand, 9 bags gravel, 16.5 bags total concrete",
            ],
            [
                'name' => '[Board S1] Q23. Divide 50 ml of purple paint into red, blue, and white paint in the ratio 2 : 3 : 5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['10 ml red, 15 ml blue, 25 ml white', true],
                    ['15 ml red, 10 ml blue, 25 ml white', false],
                    ['10 ml red, 20 ml blue, 20 ml white', false],
                    ['12 ml red, 18 ml blue, 20 ml white', false],
                ],
                'solution' => "Step 1: Sum of parts = 2 + 3 + 5 = 10.\nStep 2: Red = 50 × 2/10 = 10 ml; Blue = 50 × 3/10 = 15 ml; White = 50 × 5/10 = 25 ml.\nAnswer: 10 ml red, 15 ml blue, 25 ml white",
            ],
            [
                'name' => '[Board S1] Q24. 20 workers take 4 days to lay a road. How many days will 10 workers take to lay the same road?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8 days', true],
                    ['2 days', false],
                    ['6 days', false],
                    ['10 days', false],
                ],
                'solution' => "Step 1: Inverse proportion: 20 × 4 = 10 × y₂ ⇒ y₂ = 80 / 10 = 8 days.\nAnswer: 8 days",
            ],
            [
                'name' => '[Board S1] Q25. It takes 6 hours to fill 2 tanks of the same size with a pump. How long will it take to fill 5 such tanks with the same pump?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['15 hours', true],
                    ['12 hours', false],
                    ['2.4 hours', false],
                    ['10 hours', false],
                ],
                'solution' => "Step 1: Direct proportion: 2 : 5 :: 6 : x ⇒ x = (5 × 6) / 2 = 15 hours.\nAnswer: 15 hours",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. For a construction project, 110 units of concrete are needed by mixing cement, sand, and gravel in the ratio 1 : 1.5 : 3. Find the required units of cement, sand, and gravel.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['20 units cement, 30 units sand, 60 units gravel', true],
                    ['22 units cement, 33 units sand, 55 units gravel', false],
                    ['10 units cement, 15 units sand, 30 units gravel', false],
                    ['25 units cement, 35 units sand, 50 units gravel', false],
                ],
                'solution' => "Step 1: Sum of ratio terms = 1 + 1.5 + 3 = 5.5.\nStep 2: Multiplier = 110 ÷ 5.5 = 20.\nStep 3: Cement = 1×20 = 20, Sand = 1.5×20 = 30, Gravel = 3×20 = 60 units.\nAnswer: 20 units cement, 30 units sand, 60 units gravel",
            ],
            [
                'name' => '[Board S1] Q27. A school library has books in the ratio Odiya : Hindi : English :: 3 : 2 : 1. If the library has 288 Odiya books, how many Hindi and English books does it have?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['192 Hindi books and 96 English books', true],
                    ['96 Hindi books and 192 English books', false],
                    ['144 Hindi books and 72 English books', false],
                    ['200 Hindi books and 100 English books', false],
                ],
                'solution' => "Step 1: 3 parts = 288 ⇒ 1 part = 288 ÷ 3 = 96 books.\nStep 2: Hindi = 2 × 96 = 192 books; English = 1 × 96 = 96 books.\nAnswer: 192 Hindi books and 96 English books",
            ],
            [
                'name' => '[Board S1] Q28. A group of 360 people voted for their favourite season: 90 liked summer, 120 liked rainy, and the rest liked winter. Find the central angle for each season in a pie chart.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Summer: 90°, Rainy: 120°, Winter: 150°', true],
                    ['Summer: 90°, Rainy: 150°, Winter: 120°', false],
                    ['Summer: 60°, Rainy: 120°, Winter: 180°', false],
                    ['Summer: 100°, Rainy: 120°, Winter: 140°', false],
                ],
                'solution' => "Step 1: Winter votes = 360 − (90 + 120) = 150.\nStep 2: Since total votes = 360, each vote = 360°/360 = 1°.\nStep 3: Summer = 90°, Rainy = 120°, Winter = 150°.\nAnswer: Summer: 90°, Rainy: 120°, Winter: 150°",
            ],
            [
                'name' => '[Board S1] Q29. A building tank has enough water to supply 20 families for 6 days. If 10 more families move in, how many days will the water last?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4 days', true],
                    ['3 days', false],
                    ['9 days', false],
                    ['5 days', false],
                ],
                'solution' => "Step 1: Total families = 20 + 10 = 30.\nStep 2: Inverse proportion (assuming equal daily consumption per family): 20 × 6 = 30 × x ⇒ x = 120 / 30 = 4 days.\nAnswer: 4 days",
            ],
            [
                'name' => '[Board S1] Q30. A given set of chairs is arranged in 25 rows with 12 chairs in each row. If the chairs are rearranged with 20 chairs in each row, how many rows will the new arrangement have?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['15 rows', true],
                    ['16 rows', false],
                    ['20 rows', false],
                    ['10 rows', false],
                ],
                'solution' => "Step 1: Total chairs = 25 × 12 = 300.\nStep 2: New number of rows = 300 ÷ 20 = 15 rows.\nAnswer: 15 rows",
            ],
            [
                'name' => '[Board S1] Q31. A factory requires 42 machines to produce a given number of toys in 63 days. How many machines are required to produce the same number of toys in 54 days?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['49 machines', true],
                    ['36 machines', false],
                    ['48 machines', false],
                    ['56 machines', false],
                ],
                'solution' => "Step 1: Inverse proportion: 42 × 63 = x × 54 ⇒ x = (42 × 63) / 54 = 49 machines.\nAnswer: 49 machines",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. A cricket coach schedules 150-minute practice sessions in the ratio warm-up/cool-down : batting : bowling : fielding :: 3 : 4 : 3 : 5. Find the exact time spent on each activity.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Warm-up: 30 min, Batting: 40 min, Bowling: 30 min, Fielding: 50 min', true],
                    ['Warm-up: 25 min, Batting: 45 min, Bowling: 30 min, Fielding: 50 min', false],
                    ['Warm-up: 30 min, Batting: 50 min, Bowling: 30 min, Fielding: 40 min', false],
                    ['Warm-up: 20 min, Batting: 40 min, Bowling: 40 min, Fielding: 50 min', false],
                ],
                'solution' => "Step 1: Sum of ratio terms = 3 + 4 + 3 + 5 = 15.\nStep 2: 1 part = 150 ÷ 15 = 10 minutes.\nStep 3: Warm-up = 3×10 = 30 min; Batting = 4×10 = 40 min; Bowling = 3×10 = 30 min; Fielding = 5×10 = 50 min.\nAnswer: Warm-up: 30 min, Batting: 40 min, Bowling: 30 min, Fielding: 50 min",
            ],
            [
                'name' => '[Board S1] Q33. A person has 100 coins in the ratio ₹10 coins : ₹5 coins : ₹2 coins : ₹1 coins :: 4 : 3 : 2 : 1. Find the number of coins of each denomination and the total amount of money.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['40 (₹10), 30 (₹5), 20 (₹2), 10 (₹1); Total = ₹600', true],
                    ['40 (₹10), 30 (₹5), 20 (₹2), 10 (₹1); Total = ₹550', false],
                    ['30 (₹10), 40 (₹5), 20 (₹2), 10 (₹1); Total = ₹550', false],
                    ['40 (₹10), 30 (₹5), 20 (₹2), 10 (₹1); Total = ₹650', false],
                ],
                'solution' => "Step 1: Sum of parts = 4 + 3 + 2 + 1 = 10 ⇒ 1 part = 100 ÷ 10 = 10 coins.\nStep 2: ₹10 coins = 40, ₹5 coins = 30, ₹2 coins = 20, ₹1 coins = 10.\nStep 3: Total money = 40×10 + 30×5 + 20×2 + 10×1 = 400 + 150 + 40 + 10 = ₹600.\nAnswer: 40 (₹10), 30 (₹5), 20 (₹2), 10 (₹1); Total = ₹600",
            ],
            [
                'name' => '[Board S1] Q34. The grades scored by 40 students in an assessment are: A = 12, B = 10, C = 8, D = 6, E = 4. Reduce the ratio to simplest form and find the central angle of each grade in a pie chart.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Simplest ratio 6:5:4:3:2; Angles: A=108°, B=90°, C=72°, D=54°, E=36°', true],
                    ['Simplest ratio 6:5:4:3:2; Angles: A=120°, B=90°, C=60°, D=54°, E=36°', false],
                    ['Simplest ratio 12:10:8:6:4; Angles: A=100°, B=90°, C=80°, D=50°, E=40°', false],
                    ['Simplest ratio 6:5:4:3:2; Angles: A=108°, B=72°, C=90°, D=54°, E=36°', false],
                ],
                'solution' => "Step 1: Divide 12 : 10 : 8 : 6 : 4 by HCF = 2 to get 6 : 5 : 4 : 3 : 2 (sum = 20).\nStep 2: 360° ÷ 20 = 18° per part.\nStep 3: A = 6×18 = 108°, B = 5×18 = 90°, C = 4×18 = 72°, D = 3×18 = 54°, E = 2×18 = 36°.\nAnswer: Simplest ratio 6:5:4:3:2; Angles: A=108°, B=90°, C=72°, D=54°, E=36°",
            ],
            [
                'name' => '[Board S1] Q35. Ram takes 1 hour to cut a given quantity of vegetables and Shyam takes 1.5 hours to cut the same quantity. How much work does each do in 1 hour, and how long will they take to finish if they work together?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Ram: 1 unit/h, Shyam: 2/3 unit/h; Together: 5/3 units/h ⇒ 3/5 hour (36 minutes)', true],
                    ['Ram: 1 unit/h, Shyam: 1.5 units/h; Together: 2.5 units/h ⇒ 2/5 hour', false],
                    ['Ram: 1 unit/h, Shyam: 2/3 unit/h; Together: 5/3 units/h ⇒ 5/3 hours', false],
                    ['Together they take (1 + 1.5)/2 = 1.25 hours', false],
                ],
                'solution' => "Step 1: In 1 hour, Ram does 1 unit and Shyam does 1/1.5 = 2/3 unit.\nStep 2: Together in 1 hour they do 1 + 2/3 = 5/3 units.\nStep 3: By direct proportion (5/3 : 1 :: 1 : x), time taken x = 1 / (5/3) = 3/5 hour = 36 minutes.\nAnswer: Ram: 1 unit/h, Shyam: 2/3 unit/h; Together: 5/3 units/h ⇒ 3/5 hour (36 minutes)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study (School Transport Survey Pie Chart):\nA pie chart shows modes of transport used by school children with central angles: Bus = 120°, Walk = 90°, Cycle = 60°, Two-wheeler = 60°, and the remaining angle is Car.\n(a) What is the central angle and fraction of children travelling by Car?\n(b) If 18 children travel by Car, how many children took part in the survey?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Car = 30° (1/12); Total children = 216', true],
                    ['Car = 30° (1/10); Total children = 180', false],
                    ['Car = 45° (1/8); Total children = 144', false],
                    ['Car = 60° (1/6); Total children = 108', false],
                ],
                'solution' => "Step 1: Car angle = 360° − (120° + 90° + 60° + 60°) = 360° − 330° = 30°.\nStep 2: Fraction by Car = 30° / 360° = 1/12.\nStep 3: Total children = 18 × 12 = 216.\nAnswer: Car = 30° (1/12); Total children = 216",
            ],
            [
                'name' => "[Board S1] Q37. Case Study (Lucknow to Kanpur Travel Table):\nPuneeth’s father travels 90 km from Lucknow to Kanpur using different modes:\nWalk: 5 km/h (18 h), Bicycle: 15 km/h (6 h), Motorcycle: 30 km/h (3 h), Car: 60 km/h (1.5 h).\n(a) What is the constant product xy for every mode?\n(b) If a train travels the same route at 90 km/h, how long will it take?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Constant k = 90 km; Train takes 1 hour', true],
                    ['Constant k = 90 km; Train takes 1.5 hours', false],
                    ['Constant k = 60 km; Train takes 2/3 hour', false],
                    ['Constant k = 180 km; Train takes 2 hours', false],
                ],
                'solution' => "Step 1: 5×18 = 15×6 = 30×3 = 60×1.5 = 90 km (constant distance).\nStep 2: At 90 km/h, time = 90 ÷ 90 = 1 hour.\nAnswer: Constant k = 90 km; Train takes 1 hour",
            ],
            [
                'name' => "[Board S1] Q38. Case Study (Filling a Tank with Two Pumps):\nA small pump can fill a tank in 3 hours, while a large pump can fill the same tank in 2 hours.\n(a) What fraction of the tank do both pumps fill together in 1 hour?\n(b) How long will it take to fill the tank if both pumps are used together?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['5/6 of the tank in 1 hour; Time = 6/5 hours (1 hour 12 minutes)', true],
                    ['5/6 of the tank in 1 hour; Time = 5/6 hour (50 minutes)', false],
                    ['1/5 of the tank in 1 hour; Time = 5 hours', false],
                    ['2/5 of the tank in 1 hour; Time = 2.5 hours', false],
                ],
                'solution' => "Step 1: In 1 hour, small pump fills 1/3 and large pump fills 1/2.\nStep 2: Together in 1 hour = 1/3 + 1/2 = 5/6 of the tank.\nStep 3: Time to fill 1 full tank = 6/5 hours = 1.2 hours = 1 hour 12 minutes.\nAnswer: 5/6 of the tank in 1 hour; Time = 6/5 hours (1 hour 12 minutes)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Proportional Reasoning-2, Board Set-1',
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
