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

class Class7MathsPart2Chapter7FindingTheUnknownBoardSet1Seeder extends Seeder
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
            ['name' => 'Class 7', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part II - Chapter 7: Finding the Unknown', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S1] Q1. A statement of equality between two algebraic expressions with an "=" sign is called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['An equation', true],
                    ['A term', false],
                    ['An inequality', false],
                    ['A factor', false],
                ],
                'solution' => "Step 1: An equation states that two algebraic expressions have the same value, separated by '='.\nAnswer: An equation",
            ],
            [
                'name' => '[Board S1] Q2. In the balanced weighing scale (Fig. 7.6), 3 slices of bread (each of weight 2) balance 2 fried eggs (weight e each). What is the weight of 1 fried egg?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['2', false],
                    ['6', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Total bread weight = 2 + 2 + 2 = 6.\nStep 2: Equation: 2e = 6.\nStep 3: Divide by 2: e = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S1] Q3. In Fig. 7.7, 4 yellow flowers (weight 4 each) balance 1 yellow flower (4) and 2 red candies (weight y each). What is the value of y?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['8', false],
                    ['12', false],
                ],
                'solution' => "Step 1: Equation: 4 + 2y = 16.\nStep 2: Subtract 4 from both sides: 2y = 12.\nStep 3: Divide by 2: y = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S1] Q4. In Fig. 7.9, one sack plus a 2 kg weight balances 10 kg and 2 kg on the other pan. What is the weight of the sack?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 kg', true],
                    ['12 kg', false],
                    ['8 kg', false],
                    ['14 kg', false],
                ],
                'solution' => "Step 1: Equation: s + 2 = 10 + 2.\nStep 2: Remove 2 kg from both pans: s = 10 kg.\nAnswer: 10 kg",
            ],
            [
                'name' => '[Board S1] Q5. In the matchstick triangle pattern where the n-th arrangement uses 2n + 1 sticks, which position uses 99 sticks?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['49', true],
                    ['50', false],
                    ['48', false],
                    ['99', false],
                ],
                'solution' => "Step 1: Set 2n + 1 = 99.\nStep 2: Subtract 1: 2n = 98.\nStep 3: Divide by 2: n = 49.\nAnswer: 49",
            ],
            [
                'name' => '[Board S1] Q6. Given 14593 − 1459 + 145 − 14 + 88 = 13353, what is the value of 14593 − 1459 + 145 − 14?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13265', true],
                    ['13441', false],
                    ['13353', false],
                    ['13255', false],
                ],
                'solution' => "Step 1: Subtract 88 from both sides.\nStep 2: 13353 − 88 = 13265.\nAnswer: 13265",
            ],
            [
                'name' => '[Board S1] Q7. Solve: 3x − 10 = 35.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['25', false],
                    ['45', false],
                    ['8.33', false],
                ],
                'solution' => "Step 1: Add 10 to both sides: 3x = 45.\nStep 2: Divide by 3: x = 15.\nAnswer: 15",
            ],
            [
                'name' => '[Board S1] Q8. Solve: u / 15 = 6.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['90', true],
                    ['2.5', false],
                    ['21', false],
                    ['9', false],
                ],
                'solution' => "Step 1: Multiply both sides by 15: u = 6 × 15 = 90.\nAnswer: 90",
            ],
            [
                'name' => '[Board S1] Q9. Solve: 6y + 7 = 4y + 21.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['14', false],
                    ['2.8', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Subtract 4y from both sides: 2y + 7 = 21.\nStep 2: Subtract 7: 2y = 14.\nStep 3: Divide by 2: y = 7.\nAnswer: 7",
            ],
            [
                'name' => '[Board S1] Q10. Ranjana’s tile pattern has 3k + 1 tiles in Step k. Which step uses exactly 100 tiles?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Step 33', true],
                    ['Step 34', false],
                    ['Step 30', false],
                    ['Step 99', false],
                ],
                'solution' => "Step 1: 3k + 1 = 100.\nStep 2: 3k = 99.\nStep 3: k = 99 ÷ 3 = 33.\nAnswer: Step 33",
            ],
            [
                'name' => '[Board S1] Q11. In ancient India, algebra was called bījagaṇita. What does the word bīja mean?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Seed', true],
                    ['Tree', false],
                    ['Scale', false],
                    ['Circle', false],
                ],
                'solution' => "Step 1: 'Bīja' means seed — just as a tree is hidden inside a seed, the answer is hidden inside the unknown.\nAnswer: Seed",
            ],
            [
                'name' => '[Board S1] Q12. Who wrote Brāhmasphuṭasiddhānta (628 CE), whose Chapter 18 is one of the earliest known works on algebra?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Brahmagupta', true],
                    ['Bhāskarācārya', false],
                    ['Al-Khwarizmi', false],
                    ['Śrīpati', false],
                ],
                'solution' => "Step 1: Brahmagupta wrote Brāhmasphuṭasiddhānta in 628 CE.\nAnswer: Brahmagupta",
            ],
            [
                'name' => '[Board S1] Q13. The word "algebra" comes from al-jabr in the book Hisab al-jabr wal-muqabala (~825 CE) written by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Al-Khwarizmi', true],
                    ['Brahmagupta', false],
                    ['Aryabhata', false],
                    ['Escher', false],
                ],
                'solution' => "Step 1: Al-Khwarizmi wrote Hisab al-jabr wal-muqabala around 825 CE.\nAnswer: Al-Khwarizmi",
            ],
            [
                'name' => '[Board S1] Q14. In ancient Indian notation, how was the expression 2x + 1 written?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['yā 2 rū 1', true],
                    ['rū 2 yā 1', false],
                    ['kā 2 nī 1', false],
                    ['2 yā 1 rū', false],
                ],
                'solution' => "Step 1: 'yā' denoted the unknown (yāvat-tāvat) and 'rū' denoted known numbers (rūpa), written before the number.\nStep 2: Thus 2x + 1 was written as yā 2 rū 1.\nAnswer: yā 2 rū 1",
            ],
            [
                'name' => '[Board S1] Q15. If 4k + 1 = 13, what is the value of 8k + 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['26', true],
                    ['14', false],
                    ['24', false],
                    ['12', false],
                ],
                'solution' => "Step 1: Notice 8k + 2 = 2(4k + 1).\nStep 2: Since 4k + 1 = 13, 8k + 2 = 2 × 13 = 26.\nAnswer: 26",
            ],
            [
                'name' => '[Board S1] Q16. A brick weighs 1 kg more than half its own weight. What is the weight of the brick?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 kg', true],
                    ['1.5 kg', false],
                    ['3 kg', false],
                    ['4 kg', false],
                ],
                'solution' => "Step 1: Let weight be w. Equation: w = 1 + w/2.\nStep 2: Subtract w/2: w/2 = 1.\nStep 3: Multiply by 2: w = 2 kg.\nAnswer: 2 kg",
            ],
            [
                'name' => '[Board S1] Q17. One quarter of a number increased by 9 gives the same number. What is the number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['36', false],
                    ['9', false],
                    ['16', false],
                ],
                'solution' => "Step 1: n/4 + 9 = n.\nStep 2: 9 = n − n/4 = 3n/4.\nStep 3: n = 9 × 4 ÷ 3 = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S1] Q18. A number increased by 36 is equal to ten times itself. What is the number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['3.6', false],
                    ['6', false],
                    ['9', false],
                ],
                'solution' => "Step 1: x + 36 = 10x.\nStep 2: 36 = 9x.\nStep 3: x = 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): The equation x + 4 = x + 5 has no solution. Reason (R): Subtracting x from both sides gives 4 = 5, which is impossible for any value of x.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: No number can be both 4 more and 5 more than itself.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): Performing the same operation (adding, subtracting, multiplying, or dividing by a non-zero number) on both sides of an equation preserves equality. Reason (R): Both sides of a true equation represent the same value, just like equal weights on a balanced scale.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Equality is preserved when the same operation is applied to both LHS and RHS.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Solve the equation 11y + (−5) = 61 and check your solution.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['y = 6 (Check: 11 × 6 − 5 = 66 − 5 = 61)', true],
                    ['y = 5', false],
                    ['y = 56/11', false],
                    ['y = 7', false],
                ],
                'solution' => "Step 1: Add 5 to both sides: 11y = 61 + 5 = 66.\nStep 2: Divide by 11: y = 6.\nStep 3: Check: LHS = 11(6) + (−5) = 66 − 5 = 61 = RHS.\nAnswer: y = 6",
            ],
            [
                'name' => '[Board S1] Q22. In Fig. 7.10, 2 sacks balance 1 sack + 10 kg + 4 kg. Frame an equation and find the weight of one sack.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2s = s + 14; s = 14 kg', true],
                    ['2s = 14; s = 7 kg', false],
                    ['s + 14 = 2; s = 12 kg', false],
                    ['3s = 14; s = 4.67 kg', false],
                ],
                'solution' => "Step 1: Let each sack weigh s kg. Equation: 2s = s + 10 + 4, i.e., 2s = s + 14.\nStep 2: Remove one sack (subtract s) from both sides: s = 14 kg.\nAnswer: 2s = s + 14; s = 14 kg",
            ],
            [
                'name' => '[Board S1] Q23. Is it possible to make a matchstick arrangement in the 2n + 1 sequence using exactly 200 sticks? Give a reason.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No; 2n + 1 is always odd for any whole number n, whereas 200 is even.', true],
                    ['Yes; at position n = 100.', false],
                    ['Yes; at position n = 99.', false],
                    ['No; because 200 is too large.', false],
                ],
                'solution' => "Step 1: Set 2n + 1 = 200 -> 2n = 199 -> n = 99.5.\nStep 2: Since position number n must be a whole number (1, 2, 3, ...), 2n + 1 is always odd and can never equal 200.\nAnswer: No; 2n + 1 is always odd, whereas 200 is even.",
            ],
            [
                'name' => '[Board S1] Q24. Ranju earns ₹750 a day and is paid in equal numbers of ₹50 and ₹100 notes. How many notes of each denomination does she get?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['5 notes of each (5 × ₹50 + 5 × ₹100 = ₹750)', true],
                    ['10 notes of each', false],
                    ['4 notes of each', false],
                    ['6 notes of each', false],
                ],
                'solution' => "Step 1: Let the number of notes of each type be n.\nStep 2: 50n + 100n = 750 -> 150n = 750.\nStep 3: n = 750 ÷ 150 = 5 notes of each.\nAnswer: 5 notes of each",
            ],
            [
                'name' => '[Board S1] Q25. Use Brahmagupta’s formula x = (D − B)/(A − C) for Ax + B = Cx + D to solve 2x + 3 = 4x + 5.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['x = −1', true],
                    ['x = 1', false],
                    ['x = −4', false],
                    ['x = 2', false],
                ],
                'solution' => "Step 1: Here A = 2, B = 3, C = 4, D = 5.\nStep 2: x = (5 − 3) ÷ (2 − 4) = 2 ÷ (−2) = −1.\nAnswer: x = −1",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Solve: 4(m + 6) − 8 = 2m − 4, and verify your answer.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['m = −10 (Check: LHS = −24, RHS = −24)', true],
                    ['m = 10', false],
                    ['m = −5', false],
                    ['m = −6', false],
                ],
                'solution' => "Step 1: Expand LHS: 4m + 24 − 8 = 2m − 4 -> 4m + 16 = 2m − 4.\nStep 2: Subtract 2m: 2m + 16 = −4.\nStep 3: Subtract 16: 2m = −20 -> m = −10.\nStep 4: Check: LHS = 4(−10 + 6) − 8 = −16 − 8 = −24; RHS = 2(−10) − 4 = −24.\nAnswer: m = −10",
            ],
            [
                'name' => '[Board S1] Q27. Jahnavi starts with ₹4000 and saves ₹650 per month. Sunita starts with ₹5050 and saves ₹500 per month. After how many months will they have equal savings?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['7 months (both will have ₹8550)', true],
                    ['6 months', false],
                    ['8 months', false],
                    ['5 months', false],
                ],
                'solution' => "Step 1: Let m be the number of months. Equation: 4000 + 650m = 5050 + 500m.\nStep 2: Subtract 500m: 4000 + 150m = 5050.\nStep 3: Subtract 4000: 150m = 1050 -> m = 1050 ÷ 150 = 7 months.\nAnswer: 7 months",
            ],
            [
                'name' => '[Board S1] Q28. Ramesh and Suresh have 60 marbles between them. Ramesh has 30 more marbles than Suresh. How many marbles does each boy have?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Suresh = 15 marbles, Ramesh = 45 marbles', true],
                    ['Suresh = 20 marbles, Ramesh = 40 marbles', false],
                    ['Suresh = 10 marbles, Ramesh = 50 marbles', false],
                    ['Suresh = 30 marbles, Ramesh = 30 marbles', false],
                ],
                'solution' => "Step 1: Let Suresh have y marbles, so Ramesh has y + 30 marbles.\nStep 2: Total: y + (y + 30) = 60 -> 2y + 30 = 60.\nStep 3: 2y = 30 -> y = 15.\nStep 4: Suresh has 15 marbles, and Ramesh has 15 + 30 = 45 marbles.\nAnswer: Suresh = 15 marbles, Ramesh = 45 marbles",
            ],
            [
                'name' => '[Board S1] Q29. A 3-digit number has its hundred’s digit 3 less than its ten’s digit, and its ten’s digit 3 less than its unit’s digit. The sum of all three digits is 15. Find the number.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['258', true],
                    ['369', false],
                    ['147', false],
                    ['852', false],
                ],
                'solution' => "Step 1: Let the ten's digit be t. Then hundred's digit = t − 3 and unit's digit = t + 3.\nStep 2: Sum of digits: (t − 3) + t + (t + 3) = 15 -> 3t = 15 -> t = 5.\nStep 3: Hundred's digit = 5 − 3 = 2, Unit's digit = 5 + 3 = 8.\nStep 4: The 3-digit number is 258.\nAnswer: 258",
            ],
            [
                'name' => '[Board S1] Q30. Solve the ancient problem from Bhāskarācārya’s Bījgaṇita (1150 CE): One man has ₹300 and 6 horses. Another man has 10 horses and a debt of ₹100. If they are equally rich, find the price of one horse.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['₹100', true],
                    ['₹50', false],
                    ['₹75', false],
                    ['₹120', false],
                ],
                'solution' => "Step 1: Let price of 1 horse = ₹x.\nStep 2: Equation: 300 + 6x = 10x − 100.\nStep 3: Add 100 to both sides: 400 + 6x = 10x.\nStep 4: Subtract 6x: 400 = 4x -> x = 100.\nAnswer: ₹100",
            ],
            [
                'name' => '[Board S1] Q31. Identify the mistake in the following solution and find the correct value: 4x + 6 = 10 → 4x = 10 + 6 → 4x = 16 → x = 4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mistake: +6 was moved to RHS as +6 instead of −6. Correct solution: 4x = 10 − 6 = 4, so x = 1.', true],
                    ['Mistake: 16 ÷ 4 should be 8.', false],
                    ['There is no mistake; x = 4 is correct.', false],
                    ['Mistake: 4x should become 4 + x.', false],
                ],
                'solution' => "Step 1: To remove +6 from the LHS, we must subtract 6 from both sides (10 − 6), not add 6.\nStep 2: Correct steps: 4x = 10 − 6 -> 4x = 4 -> x = 1.\nAnswer: +6 should be subtracted on RHS (10 − 6 = 4), giving x = 1.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Solve 28(x + 4) + 300 = 1000 using two different systematic methods and check your answer.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['x = 21 (Check: 28(21 + 4) + 300 = 28 × 25 + 300 = 700 + 300 = 1000)', true],
                    ['x = 25', false],
                    ['x = 17', false],
                    ['x = 20', false],
                ],
                'solution' => "Step 1 (Method 1): Subtract 300 -> 28(x + 4) = 700 -> Divide by 28 -> x + 4 = 25 -> x = 21.\nStep 2 (Method 2): Expand LHS -> 28x + 112 + 300 = 1000 -> 28x + 412 = 1000 -> 28x = 588 -> x = 588 ÷ 28 = 21.\nStep 3 (Check): 28(21 + 4) + 300 = 700 + 300 = 1000.\nAnswer: x = 21",
            ],
            [
                'name' => '[Board S1] Q33. In a restaurant, a fruit juice costs ₹15 less than a chocolate milkshake. If 4 fruit juices and 7 chocolate milkshakes cost ₹600, find the cost of each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Chocolate milkshake = ₹60, Fruit juice = ₹45', true],
                    ['Chocolate milkshake = ₹55, Fruit juice = ₹40', false],
                    ['Chocolate milkshake = ₹65, Fruit juice = ₹50', false],
                    ['Chocolate milkshake = ₹50, Fruit juice = ₹35', false],
                ],
                'solution' => "Step 1: Let chocolate milkshake cost ₹m, so fruit juice costs ₹(m − 15).\nStep 2: Equation: 4(m − 15) + 7m = 600.\nStep 3: 4m − 60 + 7m = 600 -> 11m − 60 = 600.\nStep 4: 11m = 660 -> m = ₹60.\nStep 5: Fruit juice = 60 − 15 = ₹45.\nAnswer: Chocolate milkshake = ₹60, Fruit juice = ₹45",
            ],
            [
                'name' => '[Board S1] Q34. Solve the Bakhshālī Manuscript (300 CE) problem: The second person gets twice the first, the third gets thrice the second, and the fourth gets four times the third. If the total amount is 132, find the amount given to each person.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1st = 4, 2nd = 8, 3rd = 24, 4th = 96', true],
                    ['1st = 6, 2nd = 12, 3rd = 36, 4th = 78', false],
                    ['1st = 3, 2nd = 6, 3rd = 18, 4th = 105', false],
                    ['1st = 5, 2nd = 10, 3rd = 30, 4th = 87', false],
                ],
                'solution' => "Step 1: Let 1st person's amount = x.\nStep 2: 2nd = 2x, 3rd = 3(2x) = 6x, 4th = 4(6x) = 24x.\nStep 3: Total: x + 2x + 6x + 24x = 132 -> 33x = 132 -> x = 4.\nStep 4: Amounts are 4, 8, 24, and 96 (check: 4 + 8 + 24 + 96 = 132).\nAnswer: 1st = 4, 2nd = 8, 3rd = 24, 4th = 96",
            ],
            [
                'name' => '[Board S1] Q35. There are some children and donkeys on a beach. Together they have 28 heads and 80 feet. Find the number of donkeys and the number of children.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['12 donkeys and 16 children', true],
                    ['16 donkeys and 12 children', false],
                    ['10 donkeys and 18 children', false],
                    ['14 donkeys and 14 children', false],
                ],
                'solution' => "Step 1: Let number of donkeys = d. Since total heads = 28, number of children = 28 − d.\nStep 2: Each donkey has 4 feet and each child has 2 feet: 4d + 2(28 − d) = 80.\nStep 3: 4d + 56 − 2d = 80 -> 2d + 56 = 80.\nStep 4: 2d = 24 -> d = 12 donkeys.\nStep 5: Children = 28 − 12 = 16 children.\nAnswer: 12 donkeys and 16 children",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S1] Q36. Case Study (Madhubanti’s Party): Snacks cost ₹25 per plate plus ₹50 delivery. Madhubanti has 5 family members (including herself) and a total budget of ₹500. How many friends can she invite?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['13 friends (25(f + 5) + 50 = 500 -> f = 13)', true],
                    ['18 friends', false],
                    ['15 friends', false],
                    ['20 friends', false],
                ],
                'solution' => "Step 1: Let f be the number of friends, so total plates = f + 5.\nStep 2: Equation: 25(f + 5) + 50 = 500 -> 25(f + 5) = 450.\nStep 3: Divide by 25: f + 5 = 18 -> f = 13 friends.\nAnswer: 13 friends",
            ],
            [
                'name' => '[Board S1] Q37. Case Study (Riyaz’s Number Trick): Riyaz tells Akash: "Think of a number x, subtract 3, multiply by 4, add 8, and tell me the result." Akash says 24. Write the algebraic equation and find Akash’s starting number.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['4(x − 3) + 8 = 24 (or 4x − 4 = 24); starting number x = 7', true],
                    ['4x − 3 + 8 = 24; x = 4.75', false],
                    ['4(x + 3) − 8 = 24; x = 5', false],
                    ['4x − 4 = 24; x = 5', false],
                ],
                'solution' => "Step 1: After subtracting 3: x − 3.\nStep 2: Multiply by 4: 4(x − 3) = 4x − 12.\nStep 3: Add 8: 4x − 12 + 8 = 4x − 4.\nStep 4: Set 4x − 4 = 24 -> 4x = 28 -> x = 7.\nAnswer: 4x − 4 = 24; x = 7",
            ],
            [
                'name' => '[Board S1] Q38. Case Study (Taxi Fare): A taxi driver charges a fixed fee of ₹800 per day plus ₹20 per km traveled. If the total cost for a ride is ₹2200, frame an equation and find the distance traveled.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['800 + 20k = 2200; distance k = 70 km', true],
                    ['800k + 20 = 2200; k = 2.75 km', false],
                    ['20k − 800 = 2200; k = 150 km', false],
                    ['800 + 20k = 2200; k = 110 km', false],
                ],
                'solution' => "Step 1: Let distance traveled = k km.\nStep 2: Total cost = Fixed fee + Distance charge: 800 + 20k = 2200.\nStep 3: Subtract 800: 20k = 1400.\nStep 4: Divide by 20: k = 70 km.\nAnswer: 800 + 20k = 2200; 70 km",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Finding the Unknown, Board Set-1',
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
