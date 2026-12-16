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

class Class8MathsChapter8FractionsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 8: Working with Fractions.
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
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 8: Working with Fractions',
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
                'name' => '[Board S1] Aaron’s pet tortoise walks 1/4 km in 1 hour. How far can it walk in 3 hours?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Distance in 1 hour = 1/4 km.\nStep 2: Distance in 3 hours = 3 × 1/4 = 3/4 km.\nAnswer: 3/4 km.",
                'options' => [
                    ['3/4 km', true],
                    ['4/3 km', false],
                    ['1/12 km', false],
                    ['3 1/4 km', false],
                ],
            ],
            [
                'name' => '[Board S1] Aaron walks 3 km in 1 hour. How far can he walk in 2/5 hour?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Distance = (2/5) × 3 = 6/5 km.\nAnswer: 6/5 km.",
                'options' => [
                    ['6/5 km', true],
                    ['3/10 km', false],
                    ['5/6 km', false],
                    ['2/15 km', false],
                ],
            ],
            [
                'name' => '[Board S1] 1 hour of internet time costs ₹8. How much will 1 1/4 hours of internet time cost?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Convert 1 1/4 to improper fraction: 5/4 hours.\nStep 2: Cost = (5/4) × 8 = 5 × 2 = ₹10.\nAnswer: ₹10.",
                'options' => [
                    ['₹10', true],
                    ['₹9', false],
                    ['₹12', false],
                    ['₹8', false],
                ],
            ],
            [
                'name' => '[Board S1] Multiply 7 × 3/5 and express the result as a mixed fraction.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 7 × 3/5 = 21/5.\nStep 2: 21 ÷ 5 = 4 remainder 1, so 21/5 = 4 1/5.\nAnswer: 4 1/5.",
                'options' => [
                    ['4 1/5', true],
                    ['3 1/5', false],
                    ['4 3/5', false],
                    ['2 1/5', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the product 1/12 × 1/18?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiply numerators: 1 × 1 = 1.\nStep 2: Multiply denominators: 12 × 18 = 216.\nStep 3: Product = 1/216.\nAnswer: 1/216.",
                'options' => [
                    ['1/216', true],
                    ['1/30', false],
                    ['1/108', false],
                    ['1/196', false],
                ],
            ],
            [
                'name' => '[Board S1] What is 3/4 × 2/5 in its lowest form?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (3 × 2)/(4 × 5) = 6/20.\nStep 2: Divide numerator and denominator by 2: 3/10.\nAnswer: 3/10.",
                'options' => [
                    ['3/10', true],
                    ['6/9', false],
                    ['5/9', false],
                    ['3/20', false],
                ],
            ],
            [
                'name' => '[Board S1] Multiply 12/7 × 5/24 and express in lowest form.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Cancel common factor 12 from 12 and 24 (giving 1 and 2).\nStep 2: (1 × 5)/(7 × 2) = 5/14.\nAnswer: 5/14.",
                'options' => [
                    ['5/14', true],
                    ['60/168', false],
                    ['5/7', false],
                    ['12/14', false],
                ],
            ],
            [
                'name' => '[Board S1] Who first stated the general formula a/b × c/d = (a × c)/(b × d) in his Brāhmasphuṭasiddhānta (628 CE)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Brahmagupta stated the general rules for multiplying and dividing fractions in his Brāhmasphuṭasiddhānta in 628 CE.\nAnswer: Brahmagupta.",
                'options' => [
                    ['Brahmagupta', true],
                    ['Euclid', false],
                    ['Virahāṅka', false],
                    ['Fibonacci', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the area of a rectangle with sides 1/2 unit and 1/4 unit?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Area = length × breadth = 1/2 × 1/4 = 1/8 square unit.\nAnswer: 1/8 sq. unit.",
                'options' => [
                    ['1/8 sq. unit', true],
                    ['1/6 sq. unit', false],
                    ['3/4 sq. unit', false],
                    ['1/2 sq. unit', false],
                ],
            ],
            [
                'name' => '[Board S1] When both numbers being multiplied are strictly between 0 and 1 (for example, 3/4 × 2/5), how does the product compare with the two numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 3/4 × 2/5 = 3/10 = 0.3, while 3/4 = 0.75 and 2/5 = 0.4.\nStep 2: The product is less than both of the numbers multiplied.\nAnswer: Less than both numbers.",
                'options' => [
                    ['Less than both numbers', true],
                    ['Greater than both numbers', false],
                    ['Between the two numbers', false],
                    ['Equal to 1', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the reciprocal of 3/5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Interchanging the numerator and denominator of 3/5 gives 5/3.\nStep 2: Check: (3/5) × (5/3) = 1.\nAnswer: 5/3.",
                'options' => [
                    ['5/3', true],
                    ['3/5', false],
                    ['−3/5', false],
                    ['2/5', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate: 2/3 ÷ 3/5.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiply 2/3 by the reciprocal of 3/5, which is 5/3.\nStep 2: (2/3) × (5/3) = 10/9.\nAnswer: 10/9.",
                'options' => [
                    ['10/9', true],
                    ['6/15', false],
                    ['9/10', false],
                    ['2/5', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate: 6 ÷ 1/4.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Reciprocal of 1/4 is 4.\nStep 2: 6 × 4 = 24.\nAnswer: 24.",
                'options' => [
                    ['24', true],
                    ['3/2', false],
                    ['1/24', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S1] When a positive number is divided by a divisor between 0 and 1, how does the quotient compare with the dividend?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: For example, 6 ÷ 1/4 = 24 > 6, and 1/8 ÷ 1/4 = 1/2 > 1/8.\nStep 2: Thus the quotient is greater than the dividend.\nAnswer: Greater than the dividend.",
                'options' => [
                    ['Greater than the dividend', true],
                    ['Less than the dividend', false],
                    ['Equal to the dividend', false],
                    ['Always less than 1', false],
                ],
            ],
            [
                'name' => '[Board S1] Maria bought 8 m of lace and used 1/4 m for each bag. Which expression gives the number of bags she decorated?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Number of bags = Total lace ÷ Lace per bag = 8 ÷ 1/4 = 32 bags.\nAnswer: 8 ÷ 1/4.",
                'options' => [
                    ['8 ÷ 1/4', true],
                    ['8 × 1/4', false],
                    ['1/4 ÷ 8', false],
                    ['1/8 × 1/4', false],
                ],
            ],
            [
                'name' => '[Board S1] If 1/4 kg of flour is used to make 12 rotis, how much flour is used to make 6 rotis?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 6 rotis is half of 12 rotis.\nStep 2: Flour needed = (1/4) ÷ 2 = 1/8 kg.\nAnswer: 1/8 kg.",
                'options' => [
                    ['1/8 kg', true],
                    ['1/2 kg', false],
                    ['1/6 kg', false],
                    ['1/12 kg', false],
                ],
            ],
            [
                'name' => '[Board S1] A car runs 16 km using 1 litre of petrol. How far will it go using 2 3/4 litres of petrol?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 2 3/4 = 11/4 litres.\nStep 2: Distance = 16 × 11/4 = 4 × 11 = 44 km.\nAnswer: 44 km.",
                'options' => [
                    ['44 km', true],
                    ['32 km', false],
                    ['48 km', false],
                    ['40 km', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the value of (1 − 1/2) × (1 − 1/3) × (1 − 1/4) × (1 − 1/5)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Rewrite each factor: (1/2) × (2/3) × (3/4) × (4/5).\nStep 2: Cancel adjacent numerators and denominators (2, 3, 4), leaving 1/5.\nAnswer: 1/5.",
                'options' => [
                    ['1/5', true],
                    ['1/4', false],
                    ['1/120', false],
                    ['4/5', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The product (565/465) × (707/676) is greater than both 565/465 and 707/676. Reason (R): Both 565/465 and 707/676 are greater than 1, and multiplying by a number greater than 1 increases the value.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Since both fractions have numerator > denominator, both are > 1, so their product is greater than each factor. Thus A is true.\nStep 2: Check Reason (R): Multiplying a positive number by a number > 1 gives a product greater than the original number. Thus R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): 1/8 ÷ 1/4 is equal to 1/32. Reason (R): Dividing a fraction by a divisor is equivalent to multiplying the dividend by the reciprocal of the divisor.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 1/8 ÷ 1/4 = 1/8 × 4/1 = 4/8 = 1/2, NOT 1/32. Thus A is false.\nStep 2: Check Reason (R): Multiplying by the reciprocal of the divisor is the correct division rule. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Tenzin drinks 1/2 glass of milk every day. How many glasses of milk does he drink in a week, and how many in the month of January (31 days)?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: In 1 week (7 days): 7 × 1/2 = 7/2 = 3 1/2 glasses.\nStep 2: In January (31 days): 31 × 1/2 = 31/2 = 15 1/2 glasses.\nAnswer: 7/2 (3 1/2) glasses in a week; 31/2 (15 1/2) glasses in January.",
                'options' => [
                    ['7/2 (3 1/2) glasses in a week; 31/2 (15 1/2) glasses in January', true],
                    ['7/2 glasses in a week; 15 glasses in January', false],
                    ['3 glasses in a week; 31/2 glasses in January', false],
                    ['14 glasses in a week; 62 glasses in January', false],
                ],
            ],
            [
                'name' => '[Board S1] Multiply and cancel common factors to express 14/15 × 25/42 in its lowest form.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Cancel 14 from 14 and 42 (giving 1 and 3).\nStep 2: Cancel 5 from 25 and 15 (giving 5 and 3).\nStep 3: Multiply remaining factors: (1 × 5)/(3 × 3) = 5/9.\nAnswer: 5/9.",
                'options' => [
                    ['5/9', true],
                    ['350/630', false],
                    ['5/6', false],
                    ['7/9', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the area of a rectangle of sides 3 3/4 ft and 9 3/5 ft.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Convert to improper fractions: 3 3/4 = 15/4 ft and 9 3/5 = 48/5 ft.\nStep 2: Area = (15/4) × (48/5) = (3 × 12) = 36 sq. ft.\nAnswer: 36 sq. ft.",
                'options' => [
                    ['36 sq. ft', true],
                    ['27 9/20 sq. ft', false],
                    ['32 sq. ft', false],
                    ['40 sq. ft', false],
                ],
            ],
            [
                'name' => '[Board S1] Leena used 1/4 litre of milk to make 5 cups of tea. How much milk is in each cup?',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Milk per cup = (1/4) ÷ 5.\nStep 2: Multiply by the reciprocal of 5 (which is 1/5): (1/4) × (1/5) = 1/20 litre.\nAnswer: 1/20 litre.",
                'options' => [
                    ['1/20 litre', true],
                    ['5/4 litres', false],
                    ['1/9 litre', false],
                    ['1/10 litre', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate: (a) 4/3 ÷ 3/4, and (b) 3 2/3 ÷ 1 3/8.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (a) 4/3 ÷ 3/4 = 4/3 × 4/3 = 16/9.\nStep 2: (b) 3 2/3 = 11/3 and 1 3/8 = 11/8. Thus 11/3 ÷ 11/8 = 11/3 × 8/11 = 8/3 = 2 2/3.\nAnswer: 16/9 and 8/3 (2 2/3).",
                'options' => [
                    ['16/9 and 8/3 (2 2/3)', true],
                    ['1 and 8/3', false],
                    ['16/9 and 3/8', false],
                    ['9/16 and 8/3', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Manju and two of her neighbours (3 families in total) buy 5 litres of oil every week and share it equally. How much oil does each family get in 1 week, and how much in 4 weeks?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Share per family in 1 week = 5 ÷ 3 = 5/3 litres (1 2/3 L).\nStep 2: Share per family in 4 weeks = 4 × (5/3) = 20/3 litres (6 2/3 L).\nAnswer: 5/3 litres in 1 week; 20/3 litres in 4 weeks.",
                'options' => [
                    ['5/3 litres in 1 week; 20/3 litres in 4 weeks', true],
                    ['5/2 litres in 1 week; 10 litres in 4 weeks', false],
                    ['3/5 litre in 1 week; 12/5 litres in 4 weeks', false],
                    ['5/3 litres in 1 week; 15/3 litres in 4 weeks', false],
                ],
            ],
            [
                'name' => '[Board S1] A tap fills 7/10 of a water tank in 1 hour. How much of the tank is filled in (a) 1/3 hour, (b) 3/4 hour, and (c) how long will it take to fill the whole tank?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) (1/3) × (7/10) = 7/30 of the tank.\nStep 2: (b) (3/4) × (7/10) = 21/40 of the tank.\nStep 3: (c) Time for 1 full tank = 1 ÷ (7/10) = 10/7 hours (1 3/7 hours).\nAnswer: (a) 7/30, (b) 21/40, (c) 10/7 hours.",
                'options' => [
                    ['(a) 7/30, (b) 21/40, (c) 10/7 hours', true],
                    ['(a) 7/30, (b) 21/40, (c) 7/10 hour', false],
                    ['(a) 21/10, (b) 28/30, (c) 10/7 hours', false],
                    ['(a) 7/13, (b) 10/14, (c) 10/7 hours', false],
                ],
            ],
            [
                'name' => '[Board S1] Which is heavier: 12/15 of 500 grams or 3/20 of 4 kg? Show your calculation.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: 12/15 of 500 g = (4/5) × 500 = 400 g.\nStep 2: Convert 4 kg = 4000 g. Then 3/20 of 4000 g = 3 × 200 = 600 g.\nStep 3: Since 600 g > 400 g, 3/20 of 4 kg is heavier.\nAnswer: 3/20 of 4 kg (600 g > 400 g).",
                'options' => [
                    ['3/20 of 4 kg (600 g > 400 g)', true],
                    ['12/15 of 500 g (400 g > 300 g)', false],
                    ['Both are equal (400 g)', false],
                    ['12/15 of 500 g (600 g > 400 g)', false],
                ],
            ],
            [
                'name' => '[Board S1] Mira is reading a 400-page novel. She read 1/5 of the pages yesterday and 3/10 of the pages today. How many more pages does she need to read to finish the novel?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Pages read yesterday = (1/5) × 400 = 80 pages.\nStep 2: Pages read today = (3/10) × 400 = 120 pages.\nStep 3: Total read = 80 + 120 = 200 pages.\nStep 4: Remaining pages = 400 − 200 = 200 pages.\nAnswer: 200 pages.",
                'options' => [
                    ['200 pages', true],
                    ['160 pages', false],
                    ['240 pages', false],
                    ['120 pages', false],
                ],
            ],
            [
                'name' => '[Board S1] Mariam’s grandmother baked a cake. Mariam and her cousins finished 4/5 of the cake. The remaining cake was shared equally by Mariam’s 3 friends. What fraction of the whole cake did each friend get?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Remaining cake = 1 − 4/5 = 1/5 of the whole cake.\nStep 2: Each of the 3 friends gets (1/5) ÷ 3 = (1/5) × (1/3) = 1/15 of the whole cake.\nAnswer: 1/15.",
                'options' => [
                    ['1/15', true],
                    ['3/5', false],
                    ['1/5', false],
                    ['4/15', false],
                ],
            ],
            [
                'name' => '[Board S1] Solve Śhrīdharāchārya’s problem from Pāṭīgaṇita (9th century CE): find the sum 1 ÷ 1/6 + 1 ÷ 1/10 + 1 ÷ 1/13 + 1 ÷ 1/9 + 1 ÷ 1/2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Dividing 1 by 1/k gives k: 1 ÷ 1/6 = 6, 1 ÷ 1/10 = 10, 1 ÷ 1/13 = 13, 1 ÷ 1/9 = 9, 1 ÷ 1/2 = 2.\nStep 2: Add them: 6 + 10 + 13 + 9 + 2 = 40.\nAnswer: 40.",
                'options' => [
                    ['40', true],
                    ['1/40', false],
                    ['38', false],
                    ['42', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] The government took 1/6 of Somu’s land for a road. Of the remaining land, she gave 1/2 to her daughter Krishna and 1/3 to her son Bora, and kept the rest for herself. Find what fraction of the original land: (a) remained after the road, (b) Krishna got, (c) Bora got, and (d) Somu kept.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Land remaining after road = 1 − 1/6 = 5/6.\nStep 2: Krishna’s share = (1/2) × (5/6) = 5/12.\nStep 3: Bora’s share = (1/3) × (5/6) = 5/18.\nStep 4: Somu’s remaining share = 5/6 − 5/12 − 5/18 = 30/36 − 15/36 − 10/36 = 5/36.\nAnswer: (a) 5/6, (b) 5/12, (c) 5/18, (d) 5/36.",
                'options' => [
                    ['(a) 5/6, (b) 5/12, (c) 5/18, (d) 5/36', true],
                    ['(a) 5/6, (b) 1/2, (c) 1/3, (d) 0', false],
                    ['(a) 5/6, (b) 5/12, (c) 5/18, (d) 1/6', false],
                    ['(a) 5/6, (b) 1/12, (c) 1/18, (d) 5/36', false],
                ],
            ],
            [
                'name' => '[Board S1] Solve the problem from Chaturveda Pṛithūdakasvāmī (860 CE): Four fountains fill a cistern in 1 day, 1/2 day, 1/4 day, and 1/5 day respectively. If all four flow together, how many times do they fill the cistern in 1 day, and how long will it take them to fill it once?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Fountain 1 fills 1 ÷ 1 = 1 time/day.\nStep 2: Fountain 2 fills 1 ÷ 1/2 = 2 times/day.\nStep 3: Fountain 3 fills 1 ÷ 1/4 = 4 times/day.\nStep 4: Fountain 4 fills 1 ÷ 1/5 = 5 times/day.\nStep 5: Together they fill 1 + 2 + 4 + 5 = 12 times/day, so filling once takes 1/12 day.\nAnswer: 12 times in a day; 1/12 day to fill once.",
                'options' => [
                    ['12 times in a day; 1/12 day to fill once', true],
                    ['10 times in a day; 1/10 day to fill once', false],
                    ['12 times in a day; 12 days to fill once', false],
                    ['11 times in a day; 1/11 day to fill once', false],
                ],
            ],
            [
                'name' => '[Board S1] Solve Bhāskarāchārya’s Līlāvatī (1150 CE) miser problem: A miser gave 1/4 of 1/16 of 1/5 of 3/4 of 2/3 of 1/2 of a dramma to a beggar. Given 1 dramma = 1280 cowrie shells, find the fraction of a dramma and the exact number of cowrie shells given.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Multiply all fractions: (1/2) × (2/3) × (3/4) × (1/5) × (1/16) × (1/4).\nStep 2: Cancel 2 with 2, and 3 with 3: (1 × 1 × 1 × 1 × 1 × 1)/(4 × 5 × 16 × 4) = 1/1280 of a dramma.\nStep 3: Number of cowrie shells = (1/1280) × 1280 = 1 cowrie shell.\nAnswer: 1/1280 of a dramma = 1 cowrie shell.",
                'options' => [
                    ['1/1280 of a dramma = 1 cowrie shell', true],
                    ['1/640 of a dramma = 2 cowrie shells', false],
                    ['1/128 of a dramma = 10 cowrie shells', false],
                    ['3/1280 of a dramma = 3 cowrie shells', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate the telescoping products: (a) (1 − 1/2) × (1 − 1/3), (b) (1 − 1/2) × (1 − 1/3) × ... × (1 − 1/10), and (c) write the general formula for (1 − 1/2) × (1 − 1/3) × ... × (1 − 1/n).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) (1/2) × (2/3) = 1/3.\nStep 2: (b) (1/2) × (2/3) × (3/4) × ... × (9/10) = 1/10 (all intermediate numerators and denominators cancel).\nStep 3: (c) By the same cancellation, (1 − 1/2)(1 − 1/3)...(1 − 1/n) = 1/n.\nAnswer: (a) 1/3, (b) 1/10, (c) 1/n.",
                'options' => [
                    ['(a) 1/3, (b) 1/10, (c) 1/n', true],
                    ['(a) 1/6, (b) 1/10, (c) 1/n', false],
                    ['(a) 1/3, (b) 9/10, (c) (n−1)/n', false],
                    ['(a) 2/3, (b) 1/10, (c) 2/n', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (Baudhāyana’s Śhulbasūtra, c. 800 BCE): An altar of total area 7 1/2 square units is to be covered with square bricks, each of side length 1/5 unit. Find the area of one brick and the number of bricks required.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Area of one brick = (1/5) × (1/5) = 1/25 sq. unit.\nStep 2: Total area = 7 1/2 = 15/2 sq. units.\nStep 3: Number of bricks = (15/2) ÷ (1/25) = (15/2) × 25 = 375/2 = 187.5 bricks.\nAnswer: Area of 1 brick = 1/25 sq. unit; bricks required = 375/2 (187.5).",
                'options' => [
                    ['Area of 1 brick = 1/25 sq. unit; bricks required = 375/2 (187.5)', true],
                    ['Area of 1 brick = 1/5 sq. unit; bricks required = 75/2', false],
                    ['Area of 1 brick = 1/25 sq. unit; bricks required = 150', false],
                    ['Area of 1 brick = 2/5 sq. unit; bricks required = 375', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Shaded Region in a Unit Square, Fig. 8.4): A unit square is divided into 4 equal smaller squares (each 1/4). One small square is split by a diagonal into two triangles (each 1/2 of 1/4), and 3/4 of one triangle is shaded. What fraction of the whole square is shaded?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Area of top-right quarter square = 1/4.\nStep 2: Area of the triangle = (1/2) × (1/4) = 1/8.\nStep 3: Shaded fraction = (3/4) × (1/8) = 3/32.\nAnswer: 3/32 of the whole square.",
                'options' => [
                    ['3/32 of the whole square', true],
                    ['3/16 of the whole square', false],
                    ['1/8 of the whole square', false],
                    ['3/8 of the whole square', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Ant Colony Splitting, Fig. 8.7): An ant colony splits equally at junctions as it marches toward a mango tree and a sugarcane field. In the textbook problem (p.198), what fractions of the original colony reach the mango tree and the sugarcane field?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Following the equal splits at each junction along the paths, 29/32 of the colony reaches the mango tree and 3/32 reaches the sugarcane field.\nStep 2: Check: 29/32 + 3/32 = 32/32 = 1 (the whole colony).\nAnswer: Mango tree = 29/32, Sugarcane field = 3/32.",
                'options' => [
                    ['Mango tree = 29/32, Sugarcane field = 3/32', true],
                    ['Mango tree = 1/2, Sugarcane field = 1/2', false],
                    ['Mango tree = 27/32, Sugarcane field = 5/32', false],
                    ['Mango tree = 3/4, Sugarcane field = 1/4', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Working with Fractions, Board Set-1', $questionsData);
    }

    /**
     * Persist exam, questions, answers, and pivots atomically.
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
