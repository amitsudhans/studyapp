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

class Class8MathsChapter8FractionsBoardSet4Seeder extends Seeder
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
            ['name' => 'Chapter 8: Working with Fractions', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S4] Q1. Find the value of 7 × (3/5) as a mixed fraction.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 1/5', true],
                    ['3 4/5', false],
                    ['4 2/5', false],
                    ['2 1/5', false],
                ],
                'solution' => "Step 1: Write the whole number 7 as 7/1.\nStep 2: Multiply the numerators: 7 × 3 = 21.\nStep 3: Multiply the denominators: 1 × 5 = 5, giving the improper fraction 21/5.\nStep 4: Divide 21 by 5: 21 = 4 × 5 + 1, so 21/5 = 4 1/5.\nAnswer: 4 1/5",
            ],
            [
                'name' => '[Board S4] Q2. Calculate: 12/7 × 5/24',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5/14', true],
                    ['7/12', false],
                    ['5/28', false],
                    ['10/14', false],
                ],
                'solution' => "Step 1: Set up the product (12 × 5) / (7 × 24).\nStep 2: Use apavartana (cancellation): divide numerator 12 and denominator 24 by their common factor 12.\nStep 3: 12 ÷ 12 = 1 and 24 ÷ 12 = 2.\nStep 4: Multiply the remaining factors: (1 × 5) / (7 × 2) = 5/14.\nAnswer: 5/14",
            ],
            [
                'name' => '[Board S4] Q3. What is the reciprocal of 3 2/5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5/17', true],
                    ['17/5', false],
                    ['3 5/2', false],
                    ['5/11', false],
                ],
                'solution' => "Step 1: Convert the mixed fraction 3 2/5 into an improper fraction: (3 × 5 + 2) / 5 = 17/5.\nStep 2: The reciprocal of a fraction a/b is b/a.\nStep 3: Swapping numerator and denominator of 17/5 gives 5/17.\nStep 4: Verify: (17/5) × (5/17) = 1.\nAnswer: 5/17",
            ],
            [
                'name' => '[Board S4] Q4. Evaluate: 6 ÷ (1/4)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24', true],
                    ['6/4', false],
                    ['1/24', false],
                    ['10', false],
                ],
                'solution' => "Step 1: Dividing by a fraction is equivalent to multiplying by its reciprocal.\nStep 2: The reciprocal of 1/4 is 4/1 = 4.\nStep 3: Compute 6 × 4 = 24.\nAnswer: 24",
            ],
            [
                'name' => '[Board S4] Q5. Which of the following products is strictly less than both of its factors?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(3/4) × (2/5)', true],
                    ['(5/4) × (3/2)', false],
                    ['(3/4) × (7/5)', false],
                    ['(6/5) × (4/3)', false],
                ],
                'solution' => "Step 1: When both fractions lie strictly between 0 and 1, multiplying them yields a product smaller than both factors.\nStep 2: Check (3/4) × (2/5): both 3/4 < 1 and 2/5 < 1.\nStep 3: Their product is 6/20 = 3/10 = 0.3, which is less than 3/4 (0.75) and less than 2/5 (0.4).\nStep 4: All other options have at least one factor greater than 1.\nAnswer: (3/4) × (2/5)",
            ],
            [
                'name' => '[Board S4] Q6. A tortoise walks at a speed of 1/4 km/hr. How far does it travel in 3 hours?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3/4 km', true],
                    ['4/3 km', false],
                    ['1/12 km', false],
                    ['3 1/4 km', false],
                ],
                'solution' => "Step 1: Distance = Speed × Time.\nStep 2: Substitute Speed = 1/4 km/hr and Time = 3 hours.\nStep 3: Distance = (1/4) × 3 = 3/4 km.\nAnswer: 3/4 km",
            ],
            [
                'name' => '[Board S4] Q7. Evaluate: (4/3) ÷ (3/4)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16/9', true],
                    ['1', false],
                    ['9/16', false],
                    ['12/12', false],
                ],
                'solution' => "Step 1: Rewrite division as multiplication by the reciprocal of the divisor (3/4).\nStep 2: Reciprocal of 3/4 is 4/3.\nStep 3: Multiply: (4/3) × (4/3) = (4 × 4) / (3 × 3) = 16/9.\nAnswer: 16/9",
            ],
            [
                'name' => '[Board S4] Q8. A canal is dug at a rate of 1/8 km per day. What length of the canal is dug in 5 days?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5/8 km', true],
                    ['1/40 km', false],
                    ['8/5 km', false],
                    ['5 1/8 km', false],
                ],
                'solution' => "Step 1: Length dug in 1 day = 1/8 km.\nStep 2: Length dug in 5 days = 5 × (1/8) km.\nStep 3: Multiply: (5 × 1) / 8 = 5/8 km.\nAnswer: 5/8 km",
            ],
            [
                'name' => '[Board S4] Q9. Which ancient Indian mathematician stated the rule a/b × c/d = (a × c)/(b × d) in Brāhmasphuṭasiddhānta (628 CE)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Brahmagupta', true],
                    ['Baudhāyana', false],
                    ['Umasvati', false],
                    ['Śhrīdharāchārya', false],
                ],
                'solution' => "Step 1: Recall the historical development of fraction multiplication in India.\nStep 2: Brahmagupta formulated the general rule for multiplying two fractions in Brāhmasphuṭasiddhānta in 628 CE.\nStep 3: Umasvati discussed cancellation (apavartana), and Baudhāyana wrote the Śhulbasūtra.\nAnswer: Brahmagupta",
            ],
            [
                'name' => '[Board S4] Q10. Find the value of (1/6) ÷ (11/12).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2/11', true],
                    ['11/72', false],
                    ['11/2', false],
                    ['12/11', false],
                ],
                'solution' => "Step 1: Multiply 1/6 by the reciprocal of 11/12, which is 12/11.\nStep 2: (1/6) × (12/11) = 12 / (6 × 11).\nStep 3: Cancel the common factor 6 from 12 and 6: 12 ÷ 6 = 2.\nStep 4: The simplified result is 2/11.\nAnswer: 2/11",
            ],
            [
                'name' => '[Board S4] Q11. What is the area of a rectangle of length 5/4 units and breadth 3/2 units?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15/8 sq. units', true],
                    ['8/6 sq. units', false],
                    ['10/12 sq. units', false],
                    ['15/6 sq. units', false],
                ],
                'solution' => "Step 1: Area of a rectangle = Length × Breadth.\nStep 2: Substitute Length = 5/4 and Breadth = 3/2.\nStep 3: Multiply: (5 × 3) / (4 × 2) = 15/8 sq. units.\nAnswer: 15/8 sq. units",
            ],
            [
                'name' => '[Board S4] Q12. Maria packs 8 kg of rice equally into bags weighing 1/4 kg each. How many bags does she get?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32', true],
                    ['2', false],
                    ['16', false],
                    ['12', false],
                ],
                'solution' => "Step 1: Number of bags = Total weight ÷ Weight of each bag.\nStep 2: Compute 8 ÷ (1/4).\nStep 3: Multiply 8 by the reciprocal of 1/4, which is 4: 8 × 4 = 32 bags.\nAnswer: 32",
            ],
            [
                'name' => '[Board S4] Q13. Evaluate: (14/6) ÷ (7/3)',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['49/9', false],
                    ['2', false],
                    ['7/3', false],
                ],
                'solution' => "Step 1: Notice that 14/6 simplifies to 7/3 when divided by 2.\nStep 2: Alternatively, multiply 14/6 by the reciprocal of 7/3, which is 3/7.\nStep 3: (14 × 3) / (6 × 7) = 42 / 42 = 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S4] Q14. What is the value of (1 − 1/2) × (1 − 1/3) × (1 − 1/4) × (1 − 1/5)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/5', true],
                    ['1/120', false],
                    ['4/5', false],
                    ['1/4', false],
                ],
                'solution' => "Step 1: Simplify each bracket: (1 − 1/2) = 1/2, (1 − 1/3) = 2/3, (1 − 1/4) = 3/4, (1 − 1/5) = 4/5.\nStep 2: Multiply them: (1/2) × (2/3) × (3/4) × (4/5).\nStep 3: Cancel adjacent numerators and denominators (2, 3, and 4).\nStep 4: Only the first numerator 1 and last denominator 5 remain, giving 1/5.\nAnswer: 1/5",
            ],
            [
                'name' => '[Board S4] Q15. If 1/4 kg of flour is needed to make 12 rotis, how much flour is needed to make 6 rotis?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/8 kg', true],
                    ['1/2 kg', false],
                    ['1/6 kg', false],
                    ['1/12 kg', false],
                ],
                'solution' => "Step 1: 6 rotis is half of 12 rotis (6 ÷ 12 = 1/2).\nStep 2: Multiply the flour required for 12 rotis by 1/2.\nStep 3: (1/4) × (1/2) = 1/8 kg.\nAnswer: 1/8 kg",
            ],
            [
                'name' => '[Board S4] Q16. A ribbon of length 1/2 m is cut into 8 equal pieces. What is the length of each piece?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/16 m', true],
                    ['4 m', false],
                    ['1/4 m', false],
                    ['1/10 m', false],
                ],
                'solution' => "Step 1: Length of each piece = Total length ÷ Number of pieces.\nStep 2: Compute (1/2) ÷ 8 = (1/2) × (1/8).\nStep 3: Multiply: 1 / (2 × 8) = 1/16 m.\nAnswer: 1/16 m",
            ],
            [
                'name' => '[Board S4] Q17. Evaluate: (565/465) × (707/676) is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Greater than both 565/465 and 707/676', true],
                    ['Less than both 565/465 and 707/676', false],
                    ['Between 565/465 and 707/676', false],
                    ['Less than 1', false],
                ],
                'solution' => "Step 1: Compare each fraction with 1.\nStep 2: Since 565 > 465, 565/465 > 1. Since 707 > 676, 707/676 > 1.\nStep 3: Multiplying two numbers each greater than 1 always produces a result greater than both factors.\nAnswer: Greater than both 565/465 and 707/676",
            ],
            [
                'name' => '[Board S4] Q18. In ancient Indian coinage, if 1 gold dinar = 12 drammas and 1 dramma = 4 panas, what fraction of a dinar is 1 pana?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/48', true],
                    ['1/16', false],
                    ['1/12', false],
                    ['1/4', false],
                ],
                'solution' => "Step 1: Find how many panas equal 1 gold dinar: 12 × 4 = 48 panas.\nStep 2: Therefore, 1 pana is 1 part out of 48 equal parts of a dinar.\nStep 3: As a fraction, 1 pana = 1/48 of a dinar.\nAnswer: 1/48",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): (1/8) ÷ (1/4) = 1/2. Reason (R): When dividing a fraction by another fraction, the quotient is always less than the dividend.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', true],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Check Assertion (A): (1/8) ÷ (1/4) = (1/8) × 4 = 4/8 = 1/2. So A is true.\nStep 2: Check Reason (R): Notice that the quotient 1/2 is actually greater than the dividend 1/8 (since 1/2 > 1/8).\nStep 3: Whenever we divide by a number between 0 and 1, the quotient is greater than the dividend, so R is false.\nAnswer: A is true, but R is false.",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): (2/3) × (4/5) = (4/5) × (2/3). Reason (R): Multiplication of fractions is commutative.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Check Assertion (A): (2/3) × (4/5) = 8/15 and (4/5) × (2/3) = 8/15. Both sides are equal, so A is true.\nStep 2: Check Reason (R): Multiplication of fractions satisfies a/b × c/d = c/d × a/b, which is the commutative property. So R is true.\nStep 3: R directly explains why changing the order in A gives the same product.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S4] Q21. Tenzin drinks 1/2 glass of milk every day. How many glasses of milk does he drink in a week, and how many in the month of January?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['7/2 glasses in a week; 31/2 glasses in January', true],
                    ['7/2 glasses in a week; 15 glasses in January', false],
                    ['1/14 glasses in a week; 1/62 glasses in January', false],
                    ['4 glasses in a week; 31/2 glasses in January', false],
                ],
                'solution' => "Step 1: Milk drunk in 1 day = 1/2 glass.\nStep 2: There are 7 days in a week, so milk drunk in a week = 7 × (1/2) = 7/2 = 3 1/2 glasses.\nStep 3: January has 31 days, so milk drunk in January = 31 × (1/2) = 31/2 = 15 1/2 glasses.\nAnswer: 7/2 glasses in a week; 31/2 glasses in January",
            ],
            [
                'name' => '[Board S4] Q22. Simplify using cancellation (apavartana): (14/15) × (25/42)',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5/9', true],
                    ['7/9', false],
                    ['5/18', false],
                    ['10/9', false],
                ],
                'solution' => "Step 1: Write as a single fraction: (14 × 25) / (15 × 42).\nStep 2: Divide 14 and 42 by their common factor 14: 14 ÷ 14 = 1 and 42 ÷ 14 = 3.\nStep 3: Divide 25 and 15 by their common factor 5: 25 ÷ 5 = 5 and 15 ÷ 5 = 3.\nStep 4: Multiply the remaining factors: (1 × 5) / (3 × 3) = 5/9.\nAnswer: 5/9",
            ],
            [
                'name' => '[Board S4] Q23. Find the area of a rectangular plot whose length is 9 3/5 ft and breadth is 3 3/4 ft.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['36 sq. ft', true],
                    ['27 9/20 sq. ft', false],
                    ['32 sq. ft', false],
                    ['40 sq. ft', false],
                ],
                'solution' => "Step 1: Convert both mixed fractions into improper fractions: 9 3/5 = 48/5 ft and 3 3/4 = 15/4 ft.\nStep 2: Area = Length × Breadth = (48/5) × (15/4).\nStep 3: Cancel common factors: 48 ÷ 4 = 12 and 15 ÷ 5 = 3.\nStep 4: Multiply: 12 × 3 = 36 sq. ft.\nAnswer: 36 sq. ft",
            ],
            [
                'name' => '[Board S4] Q24. Evaluate: (3 2/3) ÷ (1 3/8)',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8/3', true],
                    ['3/8', false],
                    ['11/4', false],
                    ['4/3', false],
                ],
                'solution' => "Step 1: Convert mixed fractions to improper fractions: 3 2/3 = 11/3 and 1 3/8 = 11/8.\nStep 2: Rewrite division as multiplication by the reciprocal: (11/3) × (8/11).\nStep 3: Cancel the common factor 11 from numerator and denominator.\nStep 4: The result is 8/3 (or 2 2/3).\nAnswer: 8/3",
            ],
            [
                'name' => '[Board S4] Q25. Which is heavier: 3/20 of 4 kg or 12/15 of 500 g? Show your comparison.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3/20 of 4 kg (600 g > 400 g)', true],
                    ['12/15 of 500 g (400 g > 300 g)', false],
                    ['Both have the same weight (600 g)', false],
                    ['12/15 of 500 g (450 g > 400 g)', false],
                ],
                'solution' => "Step 1: Convert 4 kg to grams: 4 kg = 4000 g.\nStep 2: Calculate 3/20 of 4000 g: (3/20) × 4000 = 3 × 200 = 600 g.\nStep 3: Calculate 12/15 of 500 g: simplify 12/15 to 4/5, then (4/5) × 500 = 4 × 100 = 400 g.\nStep 4: Compare: 600 g > 400 g, so 3/20 of 4 kg is heavier.\nAnswer: 3/20 of 4 kg (600 g > 400 g)",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S4] Q26. A tap fills 7/10 of a tank in 1 hour. Find the fraction of the tank filled in: (i) 1/3 hour, (ii) 3/4 hour, and (iii) the time needed to fill the full tank.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(i) 7/30, (ii) 21/40, (iii) 10/7 hours', true],
                    ['(i) 7/30, (ii) 21/40, (iii) 7/10 hours', false],
                    ['(i) 3/10, (ii) 21/40, (iii) 10/7 hours', false],
                    ['(i) 7/30, (ii) 7/15, (iii) 7/10 hours', false],
                ],
                'solution' => "Step 1: Part filled in 1 hour = 7/10 of the tank.\nStep 2: (i) In 1/3 hour, part filled = (7/10) × (1/3) = 7/30.\nStep 3: (ii) In 3/4 hour, part filled = (7/10) × (3/4) = 21/40.\nStep 4: (iii) Time to fill 1 full tank = 1 ÷ (7/10) = 10/7 hours (1 3/7 hours).\nAnswer: (i) 7/30, (ii) 21/40, (iii) 10/7 hours",
            ],
            [
                'name' => '[Board S4] Q27. Manju and her two neighbours share 5 litres of milk equally every week. How much milk does each family get in a week, and how much in 4 weeks?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5/3 L in 1 week; 20/3 L in 4 weeks', true],
                    ['5/2 L in 1 week; 10 L in 4 weeks', false],
                    ['3/5 L in 1 week; 12/5 L in 4 weeks', false],
                    ['5/3 L in 1 week; 5/12 L in 4 weeks', false],
                ],
                'solution' => "Step 1: Count the total number of families: Manju's family + 2 neighbours = 3 families.\nStep 2: Milk per family in 1 week = 5 ÷ 3 = 5/3 litres (1 2/3 L).\nStep 3: Milk per family in 4 weeks = 4 × (5/3) = 20/3 litres (6 2/3 L).\nAnswer: 5/3 L in 1 week; 20/3 L in 4 weeks",
            ],
            [
                'name' => '[Board S4] Q28. Tsewang plants 4 saplings in a row in his garden with a distance of 3/4 m between two adjacent saplings. Find the distance between the first and the last sapling.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2 1/4 m', true],
                    ['3 m', false],
                    ['1 1/2 m', false],
                    ['3 3/4 m', false],
                ],
                'solution' => "Step 1: With 4 saplings placed in a row, the number of gaps between adjacent saplings is 4 − 1 = 3 gaps.\nStep 2: Each gap has a length of 3/4 m.\nStep 3: Total distance between the first and last sapling = 3 × (3/4) = 9/4 m.\nStep 4: Convert 9/4 m to a mixed fraction: 2 1/4 m.\nAnswer: 2 1/4 m",
            ],
            [
                'name' => '[Board S4] Q29. Leena pours 1/4 litre of juice equally into 5 cups. How much juice is in each cup? Verify by multiplying back by 5.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1/20 litre per cup', true],
                    ['5/4 litre per cup', false],
                    ['1/9 litre per cup', false],
                    ['1/25 litre per cup', false],
                ],
                'solution' => "Step 1: Total juice = 1/4 litre, distributed equally into 5 cups.\nStep 2: Juice in each cup = (1/4) ÷ 5 = (1/4) × (1/5) = 1/20 litre.\nStep 3: Verification: 5 × (1/20) = 5/20 = 1/4 litre, which matches the original quantity.\nAnswer: 1/20 litre per cup",
            ],
            [
                'name' => '[Board S4] Q30. Mira has a book of 400 pages. She reads 1/5 of the book on Monday and 3/10 of the book on Tuesday. How many pages are left unread?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['200 pages', true],
                    ['150 pages', false],
                    ['240 pages', false],
                    ['100 pages', false],
                ],
                'solution' => "Step 1: Total fraction read = 1/5 + 3/10 = 2/10 + 3/10 = 5/10 = 1/2.\nStep 2: Fraction of the book left unread = 1 − 1/2 = 1/2.\nStep 3: Number of unread pages = (1/2) × 400 = 200 pages.\nAnswer: 200 pages",
            ],
            [
                'name' => '[Board S4] Q31. Mariam made a cake and ate 4/5 of it. She shared the remaining cake equally among her 3 friends. What fraction of the whole cake did each friend get?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1/15', true],
                    ['4/15', false],
                    ['3/5', false],
                    ['1/5', false],
                ],
                'solution' => "Step 1: Whole cake = 1. Fraction eaten by Mariam = 4/5.\nStep 2: Remaining fraction of cake = 1 − 4/5 = 1/5.\nStep 3: Divide the remaining 1/5 equally among 3 friends: (1/5) ÷ 3 = (1/5) × (1/3) = 1/15.\nAnswer: 1/15",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S4] Q32. Somu owned a piece of land. He gave 1/6 of it for a road. From the remaining land, he gave 1/2 to Krishna and 1/3 to Bora, and kept the rest. What fraction of the original land did Krishna, Bora, and Somu each get?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Krishna: 5/12, Bora: 5/18, Somu: 5/36', true],
                    ['Krishna: 1/2, Bora: 1/3, Somu: 1/6', false],
                    ['Krishna: 5/12, Bora: 5/18, Somu: 1/6', false],
                    ['Krishna: 1/12, Bora: 1/18, Somu: 5/36', false],
                ],
                'solution' => "Step 1: Land left after giving 1/6 for the road = 1 − 1/6 = 5/6.\nStep 2: Krishna gets 1/2 of the remaining land = (1/2) × (5/6) = 5/12.\nStep 3: Bora gets 1/3 of the remaining land = (1/3) × (5/6) = 5/18.\nStep 4: Fraction of remaining land kept by Somu = 1 − 1/2 − 1/3 = 1/6 of the remaining land.\nStep 5: Somu's share of the original land = (1/6) × (5/6) = 5/36.\nStep 6: Verify: 1/6 + 5/12 + 5/18 + 5/36 = (6 + 15 + 10 + 5)/36 = 36/36 = 1.\nAnswer: Krishna: 5/12, Bora: 5/18, Somu: 5/36",
            ],
            [
                'name' => '[Board S4] Q33. A problem from Baudhāyana’s Śhulbasūtra (c. 800 BCE): A ritual platform has an area of 7 1/2 sq. units and is tiled with square bricks of side 1/5 unit. How many bricks are needed?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['187.5 bricks (or 375/2)', true],
                    ['37.5 bricks', false],
                    ['150 bricks', false],
                    ['75 bricks', false],
                ],
                'solution' => "Step 1: Convert the platform's area to an improper fraction: 7 1/2 = 15/2 sq. units.\nStep 2: Find the area of one square brick of side 1/5 unit: Area = (1/5) × (1/5) = 1/25 sq. units.\nStep 3: Number of bricks = Platform area ÷ Area of one brick = (15/2) ÷ (1/25).\nStep 4: Multiply by the reciprocal: (15/2) × 25 = 375/2 = 187.5 bricks.\nAnswer: 187.5 bricks (or 375/2)",
            ],
            [
                'name' => '[Board S4] Q34. Four fountains fill a tank independently in 1 day, 1/2 day, 1/4 day, and 1/5 day (problem by Chaturveda Pṛithūdakasvāmī, c. 860 CE). If all four fountains are opened together, in what fraction of a day will the tank be full?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1/12 day', true],
                    ['1/4 day', false],
                    ['12 days', false],
                    ['1/8 day', false],
                ],
                'solution' => "Step 1: Find how many tanks each fountain fills in 1 full day (rate = 1 ÷ time).\nStep 2: Fountain 1 fills 1 ÷ 1 = 1 tank/day.\nStep 3: Fountain 2 fills 1 ÷ (1/2) = 2 tanks/day.\nStep 4: Fountain 3 fills 1 ÷ (1/4) = 4 tanks/day.\nStep 5: Fountain 4 fills 1 ÷ (1/5) = 5 tanks/day.\nStep 6: Together in 1 day they fill 1 + 2 + 4 + 5 = 12 tanks, so 1 tank takes 1/12 day.\nAnswer: 1/12 day",
            ],
            [
                'name' => '[Board S4] Q35. An ant colony builds two tunnels: a Mango tunnel of length 29/32 m and a Sugarcane tunnel of length 3/32 m. (a) Find their combined length. (b) How much longer is the Mango tunnel than the Sugarcane tunnel? (c) How many times as long as the Sugarcane tunnel is the Mango tunnel?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 1 m, (b) 13/16 m, (c) 29/3 times', true],
                    ['(a) 1 m, (b) 26/32 m, (c) 3/29 times', false],
                    ['(a) 31/32 m, (b) 13/16 m, (c) 29/3 times', false],
                    ['(a) 1 m, (b) 11/16 m, (c) 9 1/3 times', false],
                ],
                'solution' => "Step 1: (a) Combined length = 29/32 + 3/32 = 32/32 = 1 m.\nStep 2: (b) Difference in lengths = 29/32 − 3/32 = 26/32 m.\nStep 3: Simplify 26/32 by dividing numerator and denominator by 2: 13/16 m.\nStep 4: (c) Ratio = (29/32) ÷ (3/32) = (29/32) × (32/3) = 29/3 times (9 2/3 times).\nAnswer: (a) 1 m, (b) 13/16 m, (c) 29/3 times",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S4] Q36. Case Study (Moonrise Observation): Safia observes that the Moon sets 5/6 of an hour later each day. On Monday, the Moon sets at 10:00 pm. How much later will it set on Thursday (3 days later), and at what time will it set on Thursday?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['2 1/2 hours later; 12:30 am', true],
                    ['1 2/3 hours later; 11:40 pm', false],
                    ['2 1/2 hours later; 12:00 am', false],
                    ['3 hours later; 1:00 am', false],
                ],
                'solution' => "Step 1: Count the number of days from Monday to Thursday: Tuesday (1), Wednesday (2), Thursday (3) = 3 days.\nStep 2: Daily delay = 5/6 hour.\nStep 3: Total delay over 3 days = 3 × (5/6) = 15/6 = 5/2 = 2 1/2 hours (2 hours 30 minutes).\nStep 4: Add 2 hours 30 minutes to 10:00 pm: 10:00 pm + 2 hr 30 min = 12:30 am (early Friday morning).\nAnswer: 2 1/2 hours later; 12:30 am",
            ],
            [
                'name' => '[Board S4] Q37. Case Study (Car Fuel Efficiency): A car travels 16 km using 1 litre of petrol. How far will the car travel using 2 3/4 litres of petrol? Also find how much petrol is needed to travel 44 km.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['44 km; 2 3/4 litres', true],
                    ['40 km; 2 1/2 litres', false],
                    ['48 km; 3 litres', false],
                    ['36 km; 2 1/4 litres', false],
                ],
                'solution' => "Step 1: Distance per litre = 16 km.\nStep 2: Convert 2 3/4 litres to an improper fraction: (2 × 4 + 3)/4 = 11/4 litres.\nStep 3: Distance travelled = 16 × (11/4) = 4 × 11 = 44 km.\nStep 4: Petrol needed for 44 km = 44 ÷ 16 = 11/4 = 2 3/4 litres.\nAnswer: 44 km; 2 3/4 litres",
            ],
            [
                'name' => '[Board S4] Q38. Case Study (Water Conservation): Amritpal usually spends 5 1/6 hours watering his garden with a hose. By switching to drip irrigation, he saves 1/2 hour each session. How long does watering take now, and how much time does he spend over 6 sessions?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['4 2/3 hours per session; 28 hours for 6 sessions', true],
                    ['4 1/3 hours per session; 26 hours for 6 sessions', false],
                    ['4 2/3 hours per session; 24 hours for 6 sessions', false],
                    ['4 5/6 hours per session; 29 hours for 6 sessions', false],
                ],
                'solution' => "Step 1: Convert 5 1/6 hours to an improper fraction: 31/6 hours.\nStep 2: Subtract the 1/2 hour saved: 31/6 − 1/2 = 31/6 − 3/6 = 28/6 = 14/3 = 4 2/3 hours.\nStep 3: Total time for 6 sessions = 6 × (14/3) = 2 × 14 = 28 hours.\nAnswer: 4 2/3 hours per session; 28 hours for 6 sessions",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Working with Fractions, Board Set-4',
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
