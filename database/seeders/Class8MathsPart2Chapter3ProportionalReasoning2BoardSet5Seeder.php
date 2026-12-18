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

class Class8MathsPart2Chapter3ProportionalReasoning2BoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. When two or more related quantities change by the same factor, the relationship is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['A proportional relationship', true],
                    ['An exponential relationship', false],
                    ['An additive relationship', false],
                    ['A random relationship', false],
                ],
                'solution' => "Step 1: When related quantities change by the same factor, they are in a proportional relationship.\nAnswer: A proportional relationship",
            ],
            [
                'name' => '[Board S5] Q2. If a map has RF 1 : 30,00,000, how many kilometres does 1 cm on the map represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 km', true],
                    ['3 km', false],
                    ['300 km', false],
                    ['3000 km', false],
                ],
                'solution' => "Step 1: 30,00,000 cm ÷ 1,00,000 = 30 km.\nAnswer: 30 km",
            ],
            [
                'name' => '[Board S5] Q3. On a classroom map with scale 1 : 50, a wall is 500 cm long in reality. What is its length on the map?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 cm', true],
                    ['5 cm', false],
                    ['100 cm', false],
                    ['25 cm', false],
                ],
                'solution' => "Step 1: 500 ÷ 50 = 10 cm.\nAnswer: 10 cm",
            ],
            [
                'name' => '[Board S5] Q4. If 2 : 3 : 5 :: x : 9 : 15, what is x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['8', false],
                    ['3', false],
                ],
                'solution' => "Step 1: 9 ÷ 3 = 3 and 15 ÷ 5 = 3, so x = 2 × 3 = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S5] Q5. Divide 100 in the ratio 2 : 3.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40 and 60', true],
                    ['30 and 70', false],
                    ['20 and 80', false],
                    ['45 and 55', false],
                ],
                'solution' => "Step 1: 100 ÷ (2 + 3) = 20 ⇒ 2×20 = 40 and 3×20 = 60.\nAnswer: 40 and 60",
            ],
            [
                'name' => '[Board S5] Q6. A triangle has angles in the ratio 2 : 2 : 5. What is the largest angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100°', true],
                    ['40°', false],
                    ['80°', false],
                    ['120°', false],
                ],
                'solution' => "Step 1: 180° × 5 / (2+2+5) = 180° × 5/9 = 100°.\nAnswer: 100°",
            ],
            [
                'name' => '[Board S5] Q7. Which of the following side-length ratios CANNOT form a triangle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 : 3 : 6', true],
                    ['3 : 4 : 5', false],
                    ['5 : 12 : 13', false],
                    ['4 : 5 : 6', false],
                ],
                'solution' => "Step 1: 2 + 3 = 5 < 6, violating the triangle inequality.\nAnswer: 2 : 3 : 6",
            ],
            [
                'name' => '[Board S5] Q8. In a pie chart, a sector has a central angle of 180°. What percentage of the total does it represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['50%', true],
                    ['25%', false],
                    ['75%', false],
                    ['40%', false],
                ],
                'solution' => "Step 1: (180° / 360°) × 100% = 50%.\nAnswer: 50%",
            ],
            [
                'name' => '[Board S5] Q9. In a pie chart of 40 students, Grade D has 6 students. What is its central angle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['54°', true],
                    ['36°', false],
                    ['72°', false],
                    ['90°', false],
                ],
                'solution' => "Step 1: (6 / 40) × 360° = 54°.\nAnswer: 54°",
            ],
            [
                'name' => '[Board S5] Q10. The ‘rule of three’ (a : b :: c : d ⇒ d = bc/a) applies to:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Direct proportions', true],
                    ['Inverse proportions', false],
                    ['Non-proportional quantities', false],
                    ['Pie chart angles only', false],
                ],
                'solution' => "Step 1: The rule of three applies to direct proportions a : b :: c : d.\nAnswer: Direct proportions",
            ],
            [
                'name' => '[Board S5] Q11. If x and y are inversely proportional, when x is multiplied by 4, y is multiplied by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/4', true],
                    ['4', false],
                    ['1/2', false],
                    ['2', false],
                ],
                'solution' => "Step 1: In inverse proportion, multiplying one quantity by n multiplies the other by 1/n = 1/4.\nAnswer: 1/4",
            ],
            [
                'name' => '[Board S5] Q12. If 10 workers can complete a job in 6 days, how many days will 15 workers take?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 days', true],
                    ['9 days', false],
                    ['5 days', false],
                    ['3 days', false],
                ],
                'solution' => "Step 1: 10 × 6 = 15 × x ⇒ x = 60 ÷ 15 = 4 days.\nAnswer: 4 days",
            ],
            [
                'name' => '[Board S5] Q13. A cyclist rides at 15 km/h for 6 hours. How long will a motorcyclist take for the same distance at 30 km/h?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 hours', true],
                    ['12 hours', false],
                    ['2 hours', false],
                    ['4 hours', false],
                ],
                'solution' => "Step 1: 15 × 6 = 30 × x ⇒ x = 90 ÷ 30 = 3 hours.\nAnswer: 3 hours",
            ],
            [
                'name' => '[Board S5] Q14. If 12 pens cost ₹180, how much do 8 pens cost?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹120', true],
                    ['₹140', false],
                    ['₹100', false],
                    ['₹270', false],
                ],
                'solution' => "Step 1: Cost of 1 pen = 180 ÷ 12 = ₹15. Cost of 8 pens = 8 × 15 = ₹120.\nAnswer: ₹120",
            ],
            [
                'name' => '[Board S5] Q15. If x and y are inversely proportional and x = 40 when y = 20, what is x when y = 50?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['25', false],
                    ['100', false],
                    ['10', false],
                ],
                'solution' => "Step 1: xy = 40 × 20 = 800.\nStep 2: When y = 50, x = 800 ÷ 50 = 16.\nAnswer: 16",
            ],
            [
                'name' => '[Board S5] Q16. Quantity of work done and time taken to complete it (at a constant rate) are:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Directly proportional', true],
                    ['Inversely proportional', false],
                    ['Unrelated', false],
                    ['Equal', false],
                ],
                'solution' => "Step 1: At a constant work rate, more work requires proportionally more time (direct proportion).\nAnswer: Directly proportional",
            ],
            [
                'name' => '[Board S5] Q17. In a pie chart of modes of transport, Bus has central angle 120°. What fraction of children travel by Bus?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', true],
                    ['1/4', false],
                    ['1/6', false],
                    ['1/2', false],
                ],
                'solution' => "Step 1: 120° / 360° = 1/3.\nAnswer: 1/3",
            ],
            [
                'name' => '[Board S5] Q18. What is the HCF of 12, 10, 8, 6, and 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['6', false],
                ],
                'solution' => "Step 1: The highest common factor of 12, 10, 8, 6, and 4 is 2.\nAnswer: 2",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): A triangle with side lengths in the ratio 3 : 4 : 5 is not necessarily congruent to every other triangle with side lengths in the ratio 3 : 4 : 5.\nReason (R): Multiplying all sides by different scale factors produces triangles of different sizes, such as (3, 4, 5) and (6, 8, 10).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why triangles with the same side ratio are similar but not necessarily congruent.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): In direct proportion, the product xy remains constant.\nReason (R): In direct proportion, the quotient x/y remains constant.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true but R is not the correct explanation of A', false],
                    ['A is true but R is false', false],
                    ['A is false but R is true', true],
                ],
                'solution' => "Step 1: A is false because xy = constant is for inverse proportion.\nStep 2: R is true because in direct proportion x/y = constant.\nAnswer: A is false but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Check whether the ratios 8 : 14 and 12 : 21 are proportional using cross-multiplication.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, proportional because 8 × 21 = 168 and 14 × 12 = 168', true],
                    ['No, because 8 × 12 = 96 and 14 × 21 = 294', false],
                    ['No, because 14 − 8 ≠ 21 − 12', false],
                    ['Yes, because 8 + 12 = 20', false],
                ],
                'solution' => "Step 1: 8 × 21 = 168 and 14 × 12 = 168.\nStep 2: Since both products are equal, the ratios are proportional.\nAnswer: Yes, proportional because 8 × 21 = 168 and 14 × 12 = 168",
            ],
            [
                'name' => '[Board S5] Q22. A concrete mixture uses cement : sand : gravel in the ratio 1 : 1.5 : 3. If 4 bags of cement are used, how many bags of sand, gravel, and total concrete are made?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6 bags sand, 12 bags gravel, 22 bags total concrete', true],
                    ['6 bags sand, 12 bags gravel, 18 bags total concrete', false],
                    ['4 bags sand, 8 bags gravel, 16 bags total concrete', false],
                    ['5.5 bags sand, 12 bags gravel, 21.5 bags total concrete', false],
                ],
                'solution' => "Step 1: Multiply each term by 4: sand = 1.5×4 = 6, gravel = 3×4 = 12.\nStep 2: Total concrete = 4 + 6 + 12 = 22 bags.\nAnswer: 6 bags sand, 12 bags gravel, 22 bags total concrete",
            ],
            [
                'name' => '[Board S5] Q23. Divide 120 ml of paint in the ratio 2 : 3 : 5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['24 ml, 36 ml, 60 ml', true],
                    ['20 ml, 40 ml, 60 ml', false],
                    ['30 ml, 40 ml, 50 ml', false],
                    ['24 ml, 48 ml, 48 ml', false],
                ],
                'solution' => "Step 1: Sum = 2+3+5 = 10; 120 ÷ 10 = 12 ml.\nStep 2: Parts = 24 ml, 36 ml, 60 ml.\nAnswer: 24 ml, 36 ml, 60 ml",
            ],
            [
                'name' => '[Board S5] Q24. 14 workers can complete a task in 9 days. How many days will 6 workers take to complete the same task?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['21 days', true],
                    ['18 days', false],
                    ['15 days', false],
                    ['24 days', false],
                ],
                'solution' => "Step 1: 14 × 9 = 6 × x ⇒ x = 126 ÷ 6 = 21 days.\nAnswer: 21 days",
            ],
            [
                'name' => '[Board S5] Q25. 30 chairs are arranged in 10 rows. How many chairs per row would there be if the same chairs are arranged in 15 rows?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['20 chairs per row', true],
                    ['45 chairs per row', false],
                    ['15 chairs per row', false],
                    ['25 chairs per row', false],
                ],
                'solution' => "Step 1: Total chairs = 30 × 10 = 300.\nStep 2: Chairs per row in 15 rows = 300 ÷ 15 = 20 chairs.\nAnswer: 20 chairs per row",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. A library has books in Odiya, Hindi, and English in the ratio 3 : 2 : 1. If it has 144 Hindi books, how many Odiya and English books does it have?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['216 Odiya books and 72 English books', true],
                    ['72 Odiya books and 216 English books', false],
                    ['288 Odiya books and 96 English books', false],
                    ['180 Odiya books and 60 English books', false],
                ],
                'solution' => "Step 1: 2 parts = 144 ⇒ 1 part = 72.\nStep 2: Odiya = 3 × 72 = 216; English = 1 × 72 = 72.\nAnswer: 216 Odiya books and 72 English books",
            ],
            [
                'name' => '[Board S5] Q27. In a pie chart of 120 students’ favourite fruits: Mango = 50, Apple = 30, Banana = 25, Orange = 15. Find the central angle for each fruit.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mango: 150°, Apple: 90°, Banana: 75°, Orange: 45°', true],
                    ['Mango: 150°, Apple: 75°, Banana: 90°, Orange: 45°', false],
                    ['Mango: 120°, Apple: 90°, Banana: 90°, Orange: 60°', false],
                    ['Mango: 140°, Apple: 90°, Banana: 80°, Orange: 50°', false],
                ],
                'solution' => "Step 1: 360° ÷ 120 = 3° per student.\nStep 2: Mango = 150°, Apple = 90°, Banana = 75°, Orange = 45°.\nAnswer: Mango: 150°, Apple: 90°, Banana: 75°, Orange: 45°",
            ],
            [
                'name' => '[Board S5] Q28. 9 workers can paint a building in 16 days. How many days will 12 workers take to paint the same building?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['12 days', true],
                    ['14 days', false],
                    ['10 days', false],
                    ['21.3 days', false],
                ],
                'solution' => "Step 1: 9 × 16 = 12 × x ⇒ x = 144 ÷ 12 = 12 days.\nAnswer: 12 days",
            ],
            [
                'name' => '[Board S5] Q29. A car takes 3 hours to cover a distance at 50 km/h. How long will it take at 75 km/h?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2 hours', true],
                    ['4.5 hours', false],
                    ['1.5 hours', false],
                    ['2.5 hours', false],
                ],
                'solution' => "Step 1: Distance = 50 × 3 = 150 km.\nStep 2: Time at 75 km/h = 150 ÷ 75 = 2 hours.\nAnswer: 2 hours",
            ],
            [
                'name' => '[Board S5] Q30. A tank is filled by 3 identical pumps in 10 hours. How long will it take if 2 more identical pumps are added?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6 hours', true],
                    ['16.67 hours', false],
                    ['5 hours', false],
                    ['8 hours', false],
                ],
                'solution' => "Step 1: Total pumps = 3 + 2 = 5.\nStep 2: 3 × 10 = 5 × x ⇒ x = 30 ÷ 5 = 6 hours.\nAnswer: 6 hours",
            ],
            [
                'name' => '[Board S5] Q31. Pipe X can fill a pool in 6 hours and Pipe Y can fill it in 3 hours. If both are opened together, how long will it take to fill the pool?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2 hours', true],
                    ['4.5 hours', false],
                    ['1.5 hours', false],
                    ['3 hours', false],
                ],
                'solution' => "Step 1: Combined 1-hour work = 1/6 + 1/3 = 1/6 + 2/6 = 3/6 = 1/2.\nStep 2: Time = 2 hours.\nAnswer: 2 hours",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. A 180-minute workshop is divided into Introduction : Lecture : Group Activity : Q&A :: 1 : 4 : 5 : 2. Find the duration of each part, and find the central angle for each part if represented in a pie chart.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Durations: 15, 60, 75, 30 min; Angles: 30°, 120°, 150°, 60°', true],
                    ['Durations: 15, 60, 75, 30 min; Angles: 25°, 125°, 150°, 60°', false],
                    ['Durations: 20, 60, 70, 30 min; Angles: 40°, 120°, 140°, 60°', false],
                    ['Durations: 15, 45, 90, 30 min; Angles: 30°, 90°, 180°, 60°', false],
                ],
                'solution' => "Step 1: Sum = 1+4+5+2 = 12; 180 ÷ 12 = 15 min per part.\nStep 2: Durations = 15, 60, 75, 30 minutes.\nStep 3: 360° ÷ 12 = 30° per part ⇒ Angles = 30°, 120°, 150°, 60°.\nAnswer: Durations: 15, 60, 75, 30 min; Angles: 30°, 120°, 150°, 60°",
            ],
            [
                'name' => '[Board S5] Q33. A bag has 160 coins in the ratio ₹10 : ₹5 : ₹2 : ₹1 :: 1 : 2 : 3 : 2. Find the number of coins of each denomination and the total value of the coins.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['20 (₹10), 40 (₹5), 60 (₹2), 40 (₹1); Total = ₹560', true],
                    ['20 (₹10), 40 (₹5), 60 (₹2), 40 (₹1); Total = ₹520', false],
                    ['40 (₹10), 20 (₹5), 60 (₹2), 40 (₹1); Total = ₹660', false],
                    ['20 (₹10), 40 (₹5), 60 (₹2), 40 (₹1); Total = ₹600', false],
                ],
                'solution' => "Step 1: Sum = 1+2+3+2 = 8 ⇒ 160 ÷ 8 = 20 coins per part.\nStep 2: ₹10 = 20, ₹5 = 40, ₹2 = 60, ₹1 = 40.\nStep 3: Total = 20×10 + 40×5 + 60×2 + 40×1 = 200 + 200 + 120 + 40 = ₹560.\nAnswer: 20 (₹10), 40 (₹5), 60 (₹2), 40 (₹1); Total = ₹560",
            ],
            [
                'name' => '[Board S5] Q34. In a school survey of 360 students: Walk = 90, Bus = 120, Cycle = 60, Two-wheeler = 60, Car = 30. (a) Reduce the ratio to simplest form. (b) Find the central angle and percentage for each mode of transport.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Ratio 3:4:2:2:1; Angles: 90°, 120°, 60°, 60°, 30°; Percentages: 25%, 33.33%, 16.67%, 16.67%, 8.33%', true],
                    ['Ratio 3:4:2:2:1; Angles: 90°, 120°, 60°, 60°, 30°; Percentages: 30%, 40%, 10%, 10%, 10%', false],
                    ['Ratio 9:12:6:6:3; Angles: 100°, 120°, 60°, 50°, 30°', false],
                    ['Ratio 3:4:2:2:1; Angles: 60°, 120°, 90°, 60°, 30°', false],
                ],
                'solution' => "Step 1: HCF of 90, 120, 60, 60, 30 is 30 ⇒ Ratio = 3 : 4 : 2 : 2 : 1.\nStep 2: Angles = 90°, 120°, 60°, 60°, 30°.\nStep 3: Percentages = 25%, 33.33%, 16.67%, 16.67%, 8.33%.\nAnswer: Ratio 3:4:2:2:1; Angles: 90°, 120°, 60°, 60°, 30°; Percentages: 25%, 33.33%, 16.67%, 16.67%, 8.33%",
            ],
            [
                'name' => '[Board S5] Q35. Rohan takes 2 hours to mow a lawn and Sohan takes 3 hours to mow the same lawn. (a) Find the fraction of the lawn each mows in 1 hour. (b) Find the fraction they mow together in 1 hour. (c) How long will they take to mow the lawn together?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Rohan: 1/2, Sohan: 1/3; (b) 5/6; (c) 6/5 hours (1 hour 12 minutes)', true],
                    ['(a) Rohan: 1/2, Sohan: 1/3; (b) 5/6; (c) 2.5 hours', false],
                    ['(a) Rohan: 1/2, Sohan: 1/3; (b) 2/5; (c) 5/2 hours', false],
                    ['(a) Rohan: 1/3, Sohan: 1/2; (b) 5/6; (c) 5/6 hour', false],
                ],
                'solution' => "Step 1: In 1 hour, Rohan mows 1/2 and Sohan mows 1/3.\nStep 2: Together in 1 hour = 1/2 + 1/3 = 5/6.\nStep 3: Time = 6/5 hours = 1 hour 12 minutes.\nAnswer: (a) Rohan: 1/2, Sohan: 1/3; (b) 5/6; (c) 6/5 hours (1 hour 12 minutes)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study (Purple Paint Mixing):\nA painter mixes Red, Blue, and White paint in the ratio 2 : 3 : 5.\n(a) If the painter needs 150 ml of purple paint, how many ml of each colour are needed?\n(b) If the painter has 20 litres of white paint, how many litres of red and blue paint should be added?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['For 150 ml: 30 ml red, 45 ml blue, 75 ml white; For 20 L white: 8 L red, 12 L blue', true],
                    ['For 150 ml: 30 ml red, 45 ml blue, 75 ml white; For 20 L white: 4 L red, 6 L blue', false],
                    ['For 150 ml: 20 ml red, 30 ml blue, 100 ml white; For 20 L white: 8 L red, 12 L blue', false],
                    ['For 150 ml: 40 ml red, 50 ml blue, 60 ml white; For 20 L white: 8 L red, 12 L blue', false],
                ],
                'solution' => "Step 1: For 150 ml (sum = 10): 1 part = 15 ml ⇒ Red = 30 ml, Blue = 45 ml, White = 75 ml.\nStep 2: For 20 L white (5 parts = 20 ⇒ 1 part = 4 L): Red = 2×4 = 8 L, Blue = 3×4 = 12 L.\nAnswer: For 150 ml: 30 ml red, 45 ml blue, 75 ml white; For 20 L white: 8 L red, 12 L blue",
            ],
            [
                'name' => "[Board S5] Q37. Case Study (Toy Factory Production):\nA toy factory uses 42 machines to produce an order of toys in 63 days.\n(a) What is the constant product (machine-days) required for the order?\n(b) If the factory wants to complete the same order in 49 days, how many machines are needed?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['2646 machine-days; 54 machines needed for 49 days', true],
                    ['2646 machine-days; 48 machines needed for 49 days', false],
                    ['2520 machine-days; 50 machines needed for 49 days', false],
                    ['2646 machine-days; 36 machines needed for 49 days', false],
                ],
                'solution' => "Step 1: Constant k = 42 × 63 = 2646 machine-days.\nStep 2: For 49 days: 2646 ÷ 49 = 54 machines.\nAnswer: 2646 machine-days; 54 machines needed for 49 days",
            ],
            [
                'name' => "[Board S5] Q38. Case Study (Direct vs Inverse Proportion in Daily Life):\nA car consumes 5 litres of petrol to travel 75 km.\n(a) How far can it travel on 12 litres of petrol?\n(b) If the car covers a 180 km trip at 45 km/h, how long does it take, and how long would it take at 60 km/h?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['180 km on 12 L; 4 hours at 45 km/h, 3 hours at 60 km/h', true],
                    ['150 km on 12 L; 4 hours at 45 km/h, 3 hours at 60 km/h', false],
                    ['180 km on 12 L; 3 hours at 45 km/h, 4 hours at 60 km/h', false],
                    ['200 km on 12 L; 4 hours at 45 km/h, 3 hours at 60 km/h', false],
                ],
                'solution' => "Step 1: Direct proportion: 75 ÷ 5 = 15 km/L ⇒ 12 × 15 = 180 km.\nStep 2: At 45 km/h: 180 ÷ 45 = 4 hours.\nStep 3: At 60 km/h: 180 ÷ 60 = 3 hours.\nAnswer: 180 km on 12 L; 4 hours at 45 km/h, 3 hours at 60 km/h",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Proportional Reasoning-2, Board Set-5',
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
