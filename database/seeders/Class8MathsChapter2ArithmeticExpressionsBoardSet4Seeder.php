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

class Class8MathsChapter2ArithmeticExpressionsBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 2: Arithmetic Expressions.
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
                'name' => 'Chapter 2: Arithmetic Expressions',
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
                'name' => '[Board S4] What is the value of the arithmetic expression 20 − 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Subtract 4 from 20.\nStep 2: 20 − 4 = 16.\nAnswer: 16.",
                'options' => [
                    ['16', true],
                    ['24', false],
                    ['5', false],
                    ['80', false],
                ],
            ],
            [
                'name' => '[Board S4] Which symbol correctly compares: 10 + 2 ____ 7 + 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate LHS: 10 + 2 = 12.\nStep 2: Evaluate RHS: 7 + 1 = 8.\nStep 3: Since 12 > 8, use '>'.\nAnswer: >.",
                'options' => [
                    ['>', true],
                    ['<', false],
                    ['=', false],
                    ['≤', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the additive inverse of −14?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The additive inverse of a number has the opposite sign.\nStep 2: Since −14 + 14 = 0, the additive inverse of −14 is 14.\nAnswer: 14.",
                'options' => [
                    ['14', true],
                    ['−14', false],
                    ['0', false],
                    ['1/14', false],
                ],
            ],
            [
                'name' => '[Board S4] What are the terms of 13 − 2 + 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Rewrite as a sum of terms: 13 + (−2) + 6.\nStep 2: The terms separated by '+' are 13, −2, and 6.\nAnswer: 13, −2, and 6.",
                'options' => [
                    ['13, −2, and 6', true],
                    ['13, 2, and 6', false],
                    ['11 and 6', false],
                    ['13 and 4', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of (−4) + (−2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Add two negative integers: combine 4 negative tokens and 2 negative tokens.\nStep 2: Total = 6 negative tokens = −6.\nAnswer: −6.",
                'options' => [
                    ['−6', true],
                    ['6', false],
                    ['−2', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate: 5 + 6 × 3',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Identify the terms: 5 and (6 × 3).\nStep 2: Evaluate multiplication first: 6 × 3 = 18.\nStep 3: Add: 5 + 18 = 23.\nAnswer: 23.",
                'options' => [
                    ['23', true],
                    ['33', false],
                    ['14', false],
                    ['90', false],
                ],
            ],
            [
                'name' => '[Board S4] Fill in the blank: 24 + (6 − 4) = 24 + 6 ____ 4',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Because '+' precedes the bracket, removing brackets keeps signs unchanged.\nStep 2: 24 + (6 − 4) = 24 + 6 − 4.\nAnswer: −.",
                'options' => [
                    ['−', true],
                    ['+', false],
                    ['×', false],
                    ['÷', false],
                ],
            ],
            [
                'name' => '[Board S4] Fill in the blank: 24 − 6 − 4 = 24 − 6 ____ 4 (to keep both sides equal)',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Both sides are identical if we put '−' before 4: 24 − 6 − 4 = 24 − 6 − 4.\nAnswer: −.",
                'options' => [
                    ['−', true],
                    ['+', false],
                    ['×', false],
                    ['÷', false],
                ],
            ],
            [
                'name' => '[Board S4] Which expression is equal to 14 + (12 + 10) without brackets?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: '+' precedes the bracket, so keep all signs inside unchanged.\nStep 2: 14 + (12 + 10) = 14 + 12 + 10.\nAnswer: 14 + 12 + 10.",
                'options' => [
                    ['14 + 12 + 10', true],
                    ['14 − 12 − 10', false],
                    ['14 + 12 − 10', false],
                    ['14 − 12 + 10', false],
                ],
            ],
            [
                'name' => '[Board S4] Which expression is equal to −14 + (12 − 10) without brackets?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: '+' precedes the bracket, so keep +12 and −10 unchanged.\nStep 2: −14 + (12 − 10) = −14 + 12 − 10.\nAnswer: −14 + 12 − 10.",
                'options' => [
                    ['−14 + 12 − 10', true],
                    ['−14 − 12 + 10', false],
                    ['14 + 12 − 10', false],
                    ['−14 + 12 + 10', false],
                ],
            ],
            [
                'name' => '[Board S4] Which expression is equal to 73 − 14 − 1 using addition of terms?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Rewrite 73 − 14 − 1 as 73 + (−14 − 1).\nStep 2: Both equal 58.\nAnswer: 73 + (−14 − 1).",
                'options' => [
                    ['73 + (−14 − 1)', true],
                    ['73 + (−14 + 1)', false],
                    ['73 − (14 − 1)', false],
                    ['73 + (14 − 1)', false],
                ],
            ],
            [
                'name' => '[Board S4] Fill in the blank: 3 × (5 + 8) = 3 × 5 ____ 3 × 8',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: By the distributive property, 3 × (5 + 8) = 3 × 5 + 3 × 8.\nStep 2: The missing operation sign is '+'.\nAnswer: +.",
                'options' => [
                    ['+', true],
                    ['−', false],
                    ['×', false],
                    ['÷', false],
                ],
            ],
            [
                'name' => '[Board S4] Fill in the blank: 5 × (8 − 3) = 5 × 8 ____ 5 × 3',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: By distributivity over subtraction, 5 × (8 − 3) = 5 × 8 − 5 × 3.\nStep 2: The missing sign is '−'.\nAnswer: −.",
                'options' => [
                    ['−', true],
                    ['+', false],
                    ['×', false],
                    ['÷', false],
                ],
            ],
            [
                'name' => '[Board S4] Fill in the blank: (____ + ____) × ____ = 2 × 4 + 3 × 4',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Identify the common factor 4 on the RHS.\nStep 2: Factor out 4: 2 × 4 + 3 × 4 = (2 + 3) × 4.\nAnswer: (2 + 3) × 4.",
                'options' => [
                    ['(2 + 3) × 4', true],
                    ['(2 + 4) × 3', false],
                    ['(3 + 4) × 2', false],
                    ['(4 + 4) × 5', false],
                ],
            ],
            [
                'name' => '[Board S4] What is 2 × (3 + 4) equal to?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate inside the brackets first: 3 + 4 = 7.\nStep 2: Multiply by 2: 2 × 7 = 14.\nAnswer: 14.",
                'options' => [
                    ['14', true],
                    ['10', false],
                    ['11', false],
                    ['24', false],
                ],
            ],
            [
                'name' => '[Board S4] Compare: (8 − 3) × 29 ____ 8 × 29 − 3 × 29',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: By the distributive property of multiplication over subtraction, (8 − 3) × 29 = 8 × 29 − 3 × 29.\nStep 2: Therefore, both sides are equal.\nAnswer: =.",
                'options' => [
                    ['=', true],
                    ['<', false],
                    ['>', false],
                    ['≠', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the value of 3 − (5 − 2)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate inside the brackets first: 5 − 2 = 3.\nStep 2: Subtract from 3: 3 − 3 = 0.\nAnswer: 0.",
                'options' => [
                    ['0', true],
                    ['−4', false],
                    ['4', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S4] Which of the following expressions has the value 26?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate 5 + (3 × 7) = 5 + 21 = 26.\nStep 2: Check the others: (5+3)×7 = 56, 30+4 = 34, 13×3 = 39.\nAnswer: 5 + (3 × 7).",
                'options' => [
                    ['5 + (3 × 7)', true],
                    ['(5 + 3) × 7', false],
                    ['30 + 4', false],
                    ['13 × 3', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): 100 − 15 + 56 is NOT the correct expression for Irfan’s change when he buys items costing ₹15 and ₹56 and pays ₹100. Reason (R): Evaluating 100 − 15 + 56 gives 85 + 56 = ₹141, which is more than the ₹100 he paid.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Without brackets, 100 − 15 + 56 = (100 − 15) + 56 = 85 + 56 = 141.\nStep 2: Getting ₹141 change after paying ₹100 is absurd; the correct expression is 100 − (15 + 56) = 29.\nStep 3: Both A and R are true, and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): 9 × 4 + 2 × 4 = (9 + 2) × 4. Reason (R): The multiple of a sum is the same as the sum of the multiples.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Both sides equal 44 (36 + 8 = 11 × 4 = 44), so A is true.\nStep 2: Reason (R) states the distributive property, which directly explains why A holds.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Write four different arithmetic expressions that each evaluate to 24 using +, −, ×, and ÷.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Addition: 12 + 12 = 24 (or 20 + 4 = 24).\nStep 2: Subtraction: 34 − 10 = 24.\nStep 3: Multiplication: 4 × 6 = 24.\nStep 4: Division: 48 ÷ 2 = 24.\nAnswer: 12 + 12, 34 − 10, 4 × 6, 48 ÷ 2.",
                'options' => [
                    ['12 + 12, 34 − 10, 4 × 6, 48 ÷ 2', true],
                    ['12 + 12, 34 − 12, 4 × 6, 48 ÷ 2', false],
                    ['10 + 14, 30 − 6, 3 × 7, 48 ÷ 2', false],
                    ['12 + 12, 34 − 10, 4 × 5, 48 ÷ 3', false],
                ],
            ],
            [
                'name' => '[Board S4] Verify using 9 + 4 + 6 that grouping terms in two different orders gives the same sum.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Order 1: (9 + 4) + 6 = 13 + 6 = 19.\nStep 2: Order 2: 9 + (4 + 6) = 9 + 10 = 19.\nStep 3: Both groupings give 19 (associative property of addition).\nAnswer: Both give 19.",
                'options' => [
                    ['Both give 19', true],
                    ['Order 1 gives 19, Order 2 gives 20', false],
                    ['Both give 20', false],
                    ['Order 1 gives 18, Order 2 gives 19', false],
                ],
            ],
            [
                'name' => '[Board S4] Fill in the blanks using distributivity: (a) 5 × (12 − ____) = 5 × 12 − 5 × 3, and (b) 5 × (____ − ____) = 5 × 9 − 5 × 4.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), matching 5 × 12 − 5 × 3 gives 5 × (12 − 3).\nStep 2: For (b), matching 5 × 9 − 5 × 4 gives 5 × (9 − 4).\nAnswer: (a) 3, (b) 9 and 4.",
                'options' => [
                    ['(a) 3, (b) 9 and 4', true],
                    ['(a) 5, (b) 9 and 4', false],
                    ['(a) 3, (b) 5 and 4', false],
                    ['(a) 9, (b) 9 and 5', false],
                ],
            ],
            [
                'name' => '[Board S4] Evaluate 49 × 50 quickly using the distributive property.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Write 49 as 50 − 1.\nStep 2: 49 × 50 = (50 − 1) × 50 = 50 × 50 − 1 × 50.\nStep 3: 2500 − 50 = 2450.\nAnswer: 2450.",
                'options' => [
                    ['2450', true],
                    ['2550', false],
                    ['2400', false],
                    ['2350', false],
                ],
            ],
            [
                'name' => '[Board S4] Compare: (a) 16 − (8 − 3) ____ (16 − 8) − 3, and (b) 27 − (18 + 4) ____ 27 + (−18 − 4).',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), 16 − (8 − 3) = 11 and (16 − 8) − 3 = 5, so 11 > 5 ('>').\nStep 2: For (b), 27 − (18 + 4) = 5 and 27 + (−18 − 4) = 5, so they are equal ('=').\nAnswer: (a) >, (b) =.",
                'options' => [
                    ['(a) >, (b) =', true],
                    ['(a) =, (b) =', false],
                    ['(a) <, (b) =', false],
                    ['(a) >, (b) <', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Show that (−6) + (−7) + (−13) gives the same sum under both groupings: ((−6) + (−7)) + (−13) and (−6) + ((−7) + (−13)).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Grouping 1: ((−6) + (−7)) + (−13) = (−13) + (−13) = −26.\nStep 2: Grouping 2: (−6) + ((−7) + (−13)) = (−6) + (−20) = −26.\nStep 3: Both groupings give −26.\nAnswer: Both equal −26.",
                'options' => [
                    ['Both equal −26', true],
                    ['Grouping 1 gives −26, Grouping 2 gives −14', false],
                    ['Both equal −12', false],
                    ['Grouping 1 gives 26, Grouping 2 gives −26', false],
                ],
            ],
            [
                'name' => '[Board S4] Write a situation for 5 × 12 − 6 and evaluate the expression.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Example situation: 5 boxes each contain 12 pencils, and 6 pencils are given away. How many pencils remain?\nStep 2: Evaluate 5 × 12 = 60.\nStep 3: Subtract 6: 60 − 6 = 54.\nAnswer: 54.",
                'options' => [
                    ['54', true],
                    ['30', false],
                    ['66', false],
                    ['48', false],
                ],
            ],
            [
                'name' => '[Board S4] Fill in the blanks with numbers and signs: (a) 38 + (____ ____) = 38 + 9 − 4, and (b) 27 − (8 ____ 3) = 27 − 8 + 3.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), since '+' precedes the bracket, keep the terms as 9 − 4: 38 + (9 − 4) = 38 + 9 − 4.\nStep 2: For (b), since '−' precedes the bracket, the '−3' inside flips to '+3' outside: 27 − (8 − 3) = 27 − 8 + 3.\nAnswer: (a) 9 − 4, (b) −.",
                'options' => [
                    ['(a) 9 − 4, (b) −', true],
                    ['(a) 9 + 4, (b) +', false],
                    ['(a) 9 − 4, (b) +', false],
                    ['(a) 9 + 4, (b) −', false],
                ],
            ],
            [
                'name' => '[Board S4] Identify which expressions are equal to 87 − 46 + 109 without computing: (i) 87 + 46 − 109, (ii) 87 − (46 + 109), (iii) (87 − 46) + 109, (iv) 109 + 87 − 46.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: The terms of 87 − 46 + 109 are 87, −46, and +109.\nStep 2: Check (i): terms are 87, +46, −109 (not equal).\nStep 3: Check (ii): 87 − 46 − 109 (not equal).\nStep 4: Check (iii): 87 − 46 + 109 (equal!).\nStep 5: Check (iv): 109 + 87 − 46 has the exact same terms 87, −46, +109 (equal!).\nAnswer: (iii) and (iv).",
                'options' => [
                    ['(iii) and (iv)', true],
                    ['(i) and (iii)', false],
                    ['(ii) and (iii)', false],
                    ['Only (iii)', false],
                ],
            ],
            [
                'name' => '[Board S4] Using 49 × 5 = (50 − 1) × 5 and 104 × 15 = (100 + 4) × 15, evaluate both products.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: 49 × 5 = 50 × 5 − 1 × 5 = 250 − 5 = 245.\nStep 2: 104 × 15 = 100 × 15 + 4 × 15 = 1500 + 60 = 1560.\nAnswer: 245 and 1560.",
                'options' => [
                    ['245 and 1560', true],
                    ['255 and 1560', false],
                    ['245 and 1440', false],
                    ['240 and 1560', false],
                ],
            ],
            [
                'name' => '[Board S4] For the two expressions 73 − 14 + 1 and 73 − 14 − 1, match each with its equivalent from: (i) 73 − (14 + 1), (ii) 73 − (14 − 1), (iii) 73 + (−14 + 1), (iv) 73 + (−14 − 1).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: 73 − 14 + 1 = 73 − (14 − 1) = 73 + (−14 + 1), which matches (ii) and (iii).\nStep 2: 73 − 14 − 1 = 73 − (14 + 1) = 73 + (−14 − 1), which matches (i) and (iv).\nAnswer: 73−14+1 matches (ii), (iii); 73−14−1 matches (i), (iv).",
                'options' => [
                    ['73−14+1 matches (ii), (iii); 73−14−1 matches (i), (iv)', true],
                    ['73−14+1 matches (i), (iv); 73−14−1 matches (ii), (iii)', false],
                    ['73−14+1 matches (i), (iii); 73−14−1 matches (ii), (iv)', false],
                    ['73−14+1 matches (ii), (iv); 73−14−1 matches (i), (iii)', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] Evaluate 1 − 1 + 1 − 1 + 1 − 1 + 1 − 1 + 1 − 1 in two different ways, showing both groupings.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Way 1 (pair adjacent terms): (1 − 1) + (1 − 1) + (1 − 1) + (1 − 1) + (1 − 1) = 0 + 0 + 0 + 0 + 0 = 0.\nStep 2: Way 2 (group positives and negatives): (1 + 1 + 1 + 1 + 1) + (−1 − 1 − 1 − 1 − 1) = 5 + (−5) = 0.\nStep 3: Both ways give 0.\nAnswer: 0.",
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['−1', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S4] Compare the following four pairs using reasoning: (a) 83×42 − 18 vs 83×40 − 18; (b) 145 − 17×8 vs 145 − 17×6; (c) 25×(42+16) vs 25×(43+15); (d) 36×(28−16) vs 35×(27−15).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 83×42 > 83×40, subtracting 18 from both keeps LHS > RHS ('>').\nStep 2: (b) Subtracting 17×8 leaves less than subtracting 17×6 ('<').\nStep 3: (c) 42 + 16 = 58 and 43 + 15 = 58, so 25×58 = 25×58 ('=').\nStep 4: (d) 28 − 16 = 12 and 27 − 15 = 12, and 36×12 > 35×12 ('>').\nAnswer: (a) >, (b) <, (c) =, (d) >.",
                'options' => [
                    ['(a) >, (b) <, (c) =, (d) >', true],
                    ['(a) <, (b) >, (c) =, (d) >', false],
                    ['(a) >, (b) <, (c) >, (d) =', false],
                    ['(a) >, (b) >, (c) =, (d) <', false],
                ],
            ],
            [
                'name' => '[Board S4] Explain why 5 × 4 + 3 ≠ 5 × (4 + 3), and also check whether 5 × (4 + 3) = 5 × (3 + 4) = (3 + 4) × 5.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Evaluate 5 × 4 + 3: the two terms are (5 × 4) and 3, so (5 × 4) + 3 = 20 + 3 = 23.\nStep 2: Evaluate 5 × (4 + 3): evaluate the bracket first: 5 × 7 = 35.\nStep 3: Since 23 ≠ 35, 5 × 4 + 3 ≠ 5 × (4 + 3).\nStep 4: Check 5 × (4 + 3), 5 × (3 + 4), and (3 + 4) × 5: by commutativity of addition and multiplication, all three equal 35.\nAnswer: 23 ≠ 35; all three bracketed forms equal 35.",
                'options' => [
                    ['23 ≠ 35; all three bracketed forms equal 35', true],
                    ['23 = 35; only two bracketed forms equal 35', false],
                    ['35 ≠ 23; the three bracketed forms are unequal', false],
                    ['20 ≠ 35; all three bracketed forms equal 20', false],
                ],
            ],
            [
                'name' => '[Board S4] A shopkeeper sells 3 notebooks at ₹45 each and 2 pens at ₹15 each. Write an expression for the total cost, identify its terms, and find the change from ₹200.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Cost of 3 notebooks = 3 × 45 = ₹135.\nStep 2: Cost of 2 pens = 2 × 15 = ₹30.\nStep 3: Total cost expression = 3 × 45 + 2 × 15 (terms: 3×45 and 2×15) = 135 + 30 = ₹165.\nStep 4: Change from ₹200 = 200 − (3 × 45 + 2 × 15) = 200 − 165 = ₹35.\nAnswer: Total = ₹165; Change = ₹35.",
                'options' => [
                    ['Total = ₹165; Change = ₹35', true],
                    ['Total = ₹180; Change = ₹20', false],
                    ['Total = ₹165; Change = ₹45', false],
                    ['Total = ₹150; Change = ₹50', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study — Expression Engineer (Four 4s): Using four 4s and arithmetic operations with brackets, verify which expressions evaluate to 3, 4, 8, and 12.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: (4 + 4 + 4) ÷ 4 = 12 ÷ 4 = 3.\nStep 2: 4 + (4 − 4) × 4 = 4 + 0 = 4.\nStep 3: 4 + 4 + 4 − 4 = 8.\nStep 4: (44 + 4) ÷ 4 = 12 (or 4 × (4 − 4 ÷ 4) = 12).\nAnswer: (4+4+4)÷4=3, 4+(4−4)×4=4, 4+4+4−4=8, 4×(4−4÷4)=12.",
                'options' => [
                    ['(4+4+4)÷4=3, 4+(4−4)×4=4, 4+4+4−4=8, 4×(4−4÷4)=12', true],
                    ['(4+4)÷4=3, 4+4=4, 4×4=8, 4×3=12', false],
                    ['4+4−4=3, 4×4÷4=4, 4+4+4=8, 4×4−4=12', false],
                    ['(4+4+4)÷4=4, 4+(4−4)×4=3, 4+4+4−4=12, 4×4=8', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study — Meaning of Punctuation vs Brackets: In language, "Shalini sat next to a friend with toys" vs "Shalini sat next to a friend, with toys" changes meaning via a comma. In math, what changes 30 + 5 × 4 from 140 to 50?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Adding 30 and 5 first gives (30 + 5) × 4 = 35 × 4 = 140.\nStep 2: Multiplying 5 and 4 first gives 30 + (5 × 4) = 30 + 20 = 50.\nStep 3: Just as commas clarify sentences, brackets and the notion of terms clarify the order of operations in arithmetic expressions.\nAnswer: Brackets and the notion of terms (30 + (5 × 4) = 50).",
                'options' => [
                    ['Brackets and the notion of terms (30 + (5 × 4) = 50)', true],
                    ['Changing + to −', false],
                    ['Reversing the digits of 30', false],
                    ['Removing all operators', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study — Classroom Groupings: A class has 36 students. If 4 students sit out and the rest form teams of 5, write the expression for the total 32 playing students and find how many students are left out of a team.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Playing students = 36 − 4 = 32.\nStep 2: Divide 32 into groups of 5: 32 = 6 × 5 + 2.\nStep 3: There are 6 full teams of 5, and 2 students are left out.\nAnswer: 6 × 5 + 2; 2 students left out.",
                'options' => [
                    ['6 × 5 + 2; 2 students left out', true],
                    ['6 × 5 + 4; 4 students left out', false],
                    ['5 × 5 + 7; 7 students left out', false],
                    ['7 × 5 − 3; 3 students left out', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Arithmetic Expressions, Board Set-4',
            $questionsData
        );
    }

    /**
     * @param  array<int, array{name: string, description: string, marks: int, solution: string, options: array<int, array{0: string, 1: bool}>, preserve_order?: bool}>  $questionsData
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
