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

class Class8MathsChapter2ArithmeticExpressionsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 2: Arithmetic Expressions.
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
                'name' => '[Board S3] What is the value of the arithmetic expression 18 ÷ 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Divide 18 by 3.\nStep 2: 3 × 6 = 18, so 18 ÷ 3 = 6.\nAnswer: 6.",
                'options' => [
                    ['6', true],
                    ['15', false],
                    ['54', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following expressions has the greatest value?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate each expression:\n- 67 − 19 = 48\n- 67 − 20 = 47\n- 5 × 11 = 55\n- 35 + 25 = 60\nStep 2: 60 is the greatest.\nAnswer: 35 + 25.",
                'options' => [
                    ['35 + 25', true],
                    ['5 × 11', false],
                    ['67 − 19', false],
                    ['67 − 20', false],
                ],
            ],
            [
                'name' => '[Board S3] What are the terms of 2 − 10 + 4 × 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Convert subtraction to addition of the inverse: 2 + (−10) + (4 × 6).\nStep 2: The parts separated by '+' are 2, −10, and 4 × 6.\nAnswer: 2, −10, and 4 × 6.",
                'options' => [
                    ['2, −10, and 4 × 6', true],
                    ['2, 10, 4, and 6', false],
                    ['2, −10, 4, and 6', false],
                    ['2, 10, and 4 × 6', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate: 39 − 2 × 6 + 11',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Identify the terms: 39, −(2 × 6), and 11.\nStep 2: Evaluate the multiplication term: 2 × 6 = 12.\nStep 3: Combine: 39 − 12 + 11 = 27 + 11 = 38.\nAnswer: 38.",
                'options' => [
                    ['38', true],
                    ['233', false],
                    ['16', false],
                    ['42', false],
                ],
            ],
            [
                'name' => '[Board S3] Which expression describes "3 more than 5 × 2"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Start with 5 × 2.\nStep 2: '3 more than' means add 3: 5 × 2 + 3 (= 13).\nAnswer: 5 × 2 + 3.",
                'options' => [
                    ['5 × 2 + 3', true],
                    ['5 × (2 + 3)', false],
                    ['(5 + 3) × 2', false],
                    ['3 × 5 + 2', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the value of 5 × 12 − 6?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiply first: 5 × 12 = 60.\nStep 2: Subtract 6: 60 − 6 = 54.\nAnswer: 54.",
                'options' => [
                    ['54', true],
                    ['30', false],
                    ['66', false],
                    ['48', false],
                ],
            ],
            [
                'name' => '[Board S3] Given 53 + (−16) = 37, what is 52 + (−16)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 52 is 1 less than 53, while −16 stays the same.\nStep 2: Therefore, the value is 1 less than 37: 37 − 1 = 36.\nAnswer: 36.",
                'options' => [
                    ['36', true],
                    ['38', false],
                    ['37', false],
                    ['35', false],
                ],
            ],
            [
                'name' => '[Board S3] Given 53 + (−16) = 37, what is 53 + (−17)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: −17 is 1 less than −16, while 53 stays the same.\nStep 2: Therefore, the value is 1 less than 37: 37 − 1 = 36.\nAnswer: 36.",
                'options' => [
                    ['36', true],
                    ['38', false],
                    ['37', false],
                    ['35', false],
                ],
            ],
            [
                'name' => '[Board S3] Fill in the blank: 24 − (6 + 4) = 24 ____ 6 − 4',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Removing brackets preceded by '−' changes the sign of every term inside.\nStep 2: +6 becomes −6, and +4 becomes −4.\nStep 3: Thus 24 − (6 + 4) = 24 − 6 − 4.\nAnswer: −.",
                'options' => [
                    ['−', true],
                    ['+', false],
                    ['×', false],
                    ['÷', false],
                ],
            ],
            [
                'name' => '[Board S3] What is 14 + (12 − 10) without brackets?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Since '+' precedes the bracket, keep the signs inside unchanged.\nStep 2: 14 + (12 − 10) = 14 + 12 − 10.\nAnswer: 14 + 12 − 10.",
                'options' => [
                    ['14 + 12 − 10', true],
                    ['14 − 12 + 10', false],
                    ['14 + 12 + 10', false],
                    ['14 − 12 − 10', false],
                ],
            ],
            [
                'name' => '[Board S3] Which expression is equal to 73 − 14 − 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Subtracting 14 and then subtracting 1 is the same as subtracting their sum (14 + 1).\nStep 2: Check: 73 − (14 + 1) = 73 − 14 − 1.\nAnswer: 73 − (14 + 1).",
                'options' => [
                    ['73 − (14 + 1)', true],
                    ['73 − (14 − 1)', false],
                    ['73 + (−14 + 1)', false],
                    ['73 + (14 + 1)', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following equals 10 × 98 + 3 × 98?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Factor out the common multiplier 98 using the distributive property.\nStep 2: 10 × 98 + 3 × 98 = (10 + 3) × 98 = 13 × 98.\nAnswer: (10 + 3) × 98.",
                'options' => [
                    ['(10 + 3) × 98', true],
                    ['(10 × 3) + 98', false],
                    ['10 × (98 + 3)', false],
                    ['(10 − 3) × 98', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following equals 14 × 10 − 6 × 10?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Factor out the common multiplier 10 using the distributive property.\nStep 2: 14 × 10 − 6 × 10 = (14 − 6) × 10 = 8 × 10 = 80.\nAnswer: (14 − 6) × 10.",
                'options' => [
                    ['(14 − 6) × 10', true],
                    ['(14 + 6) × 10', false],
                    ['14 × (10 − 6)', false],
                    ['(14 − 10) × 6', false],
                ],
            ],
            [
                'name' => '[Board S3] Fill in the blank: 5 × (9 − 2) = 5 × 9 − 5 × ____',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Apply the distributive property: 5 × (9 − 2) = 5 × 9 − 5 × 2.\nStep 2: The missing number is 2.\nAnswer: 2.",
                'options' => [
                    ['2', true],
                    ['7', false],
                    ['9', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S3] Compare: 49 − 7 + 8 ____ 49 − 7 + 8',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Both the left-hand side and right-hand side are identical expressions (both equal 50).\nStep 2: Therefore, they are equal.\nAnswer: =.",
                'options' => [
                    ['=', true],
                    ['<', false],
                    ['>', false],
                    ['≠', false],
                ],
            ],
            [
                'name' => '[Board S3] Compare: 25 × (42 + 16) ____ 25 × (43 + 15)',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Compare the sums inside the brackets: 42 + 16 = 58 and 43 + 15 = 58.\nStep 2: Both multiply 25 by 58, so they are equal.\nAnswer: =.",
                'options' => [
                    ['=', true],
                    ['<', false],
                    ['>', false],
                    ['≠', false],
                ],
            ],
            [
                'name' => '[Board S3] Compare: 36 × (28 − 16) ____ 35 × (27 − 15)',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate the brackets: 28 − 16 = 12 and 27 − 15 = 12.\nStep 2: Compare 36 × 12 with 35 × 12.\nStep 3: Since 36 > 35, 36 × 12 > 35 × 12.\nAnswer: >.",
                'options' => [
                    ['>', true],
                    ['<', false],
                    ['=', false],
                    ['≤', false],
                ],
            ],
            [
                'name' => '[Board S3] Which expression is equal to (87 − 46) + 109?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Removing the brackets in (87 − 46) + 109 keeps all signs unchanged.\nStep 2: This gives 87 − 46 + 109.\nAnswer: 87 − 46 + 109.",
                'options' => [
                    ['87 − 46 + 109', true],
                    ['87 + 46 − 109', false],
                    ['87 − (46 + 109)', false],
                    ['87 − 46 − 109', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): 27 − (18 + 4) = 27 + (−18 − 4). Reason (R): Subtracting (18 + 4) is the same as adding −18 and −4.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Evaluate LHS: 27 − (18 + 4) = 27 − 22 = 5.\nStep 2: Evaluate RHS: 27 + (−18 − 4) = 27 − 18 − 4 = 5.\nStep 3: Both A and R are true, and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): 319 − 537 and −537 + 319 have the same value. Reason (R): Both expressions consist of the same terms 319 and −537.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Rewrite 319 − 537 as 319 + (−537).\nStep 2: By the commutative property of addition, 319 + (−537) = (−537) + 319 = −537 + 319.\nStep 3: Both A and R are true, and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Fill in the blanks with numbers and operation signs: (a) 27 − (8 + 3) = 27 __ 8 __ 3, and (b) 27 − (__ __ __) = 27 − 8 + 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), removing brackets preceded by '−' flips +8 to −8 and +3 to −3: 27 − 8 − 3.\nStep 2: For (b), to get 27 − 8 + 3 after removing brackets preceded by '−', the signs inside must be +8 and −3: 27 − (8 − 3).\nAnswer: (a) 27 − 8 − 3, (b) 27 − (8 − 3).",
                'options' => [
                    ['(a) 27 − 8 − 3, (b) 27 − (8 − 3)', true],
                    ['(a) 27 − 8 + 3, (b) 27 − (8 + 3)', false],
                    ['(a) 27 − 8 − 3, (b) 27 − (8 + 3)', false],
                    ['(a) 27 + 8 − 3, (b) 27 − (8 − 3)', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate (6 + 10) − 2 and 6 + (10 − 2), and state whether they are equal.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (6 + 10) − 2 = 16 − 2 = 14.\nStep 2: 6 + (10 − 2) = 6 + 8 = 14.\nStep 3: Both equal 14, so they are equal.\nAnswer: Both equal 14 (Equal).",
                'options' => [
                    ['Both equal 14 (Equal)', true],
                    ['14 and 12 (Not equal)', false],
                    ['16 and 14 (Not equal)', false],
                    ['Both equal 12 (Equal)', false],
                ],
            ],
            [
                'name' => '[Board S3] Fill in the blanks using the distributive property: (a) (13 + 6) × 4 = 13 × 4 + ____ × ____, and (b) (____ − ____) × 7 = 15 × 7 − 6 × 7.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), (13 + 6) × 4 = 13 × 4 + 6 × 4.\nStep 2: For (b), 15 × 7 − 6 × 7 = (15 − 6) × 7.\nAnswer: (a) 6 × 4, (b) 15 − 6.",
                'options' => [
                    ['(a) 6 × 4, (b) 15 − 6', true],
                    ['(a) 13 × 6, (b) 15 + 6', false],
                    ['(a) 6 × 4, (b) 15 − 7', false],
                    ['(a) 4 × 13, (b) 15 − 6', false],
                ],
            ],
            [
                'name' => '[Board S3] Write four different ways to make 14 in the form a × (b + c) = 14 using positive integers.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Factor 14 as 2 × 7 or 7 × 2.\nStep 2: Using 2 × 7: 2 × (1 + 6), 2 × (2 + 5), 2 × (3 + 4).\nStep 3: Using 7 × 2: 7 × (1 + 1).\nAnswer: 2×(1+6), 2×(2+5), 2×(3+4), 7×(1+1).",
                'options' => [
                    ['2×(1+6), 2×(2+5), 2×(3+4), 7×(1+1)', true],
                    ['2×(1+7), 2×(3+5), 7×(1+2), 3×(2+4)', false],
                    ['2×(4+4), 2×(1+6), 7×(2+1), 2×(3+4)', false],
                    ['3×(2+3), 2×(1+6), 7×(1+1), 2×(2+5)', false],
                ],
            ],
            [
                'name' => '[Board S3] Evaluate 23 × 48 − 35 and 23 × (48 − 35), and state which is greater without full multiplication if possible.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Notice 23 × (48 − 35) = 23 × 48 − 23 × 35.\nStep 2: On the LHS we subtract only 35 from 23 × 48, whereas on the RHS we subtract 23 × 35 (= 805).\nStep 3: Therefore, 23 × 48 − 35 > 23 × (48 − 35) (1069 > 299).\nAnswer: 23 × 48 − 35 is greater (1069 > 299).",
                'options' => [
                    ['23 × 48 − 35 is greater (1069 > 299)', true],
                    ['23 × (48 − 35) is greater', false],
                    ['Both are equal', false],
                    ['23 × 48 − 35 = 299', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] Evaluate −87 + (−16) and −97 + (−26) using reasoning about how terms change.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Compute −87 + (−16) = −(87 + 16) = −103.\nStep 2: Compare −97 + (−26) with −87 + (−16): −97 is 10 less than −87, and −26 is 10 less than −16.\nStep 3: Total change = −10 + (−10) = −20.\nStep 4: Therefore, −103 − 20 = −123.\nAnswer: −103 and −123.",
                'options' => [
                    ['−103 and −123', true],
                    ['−103 and −113', false],
                    ['−93 and −123', false],
                    ['−103 and −83', false],
                ],
            ],
            [
                'name' => '[Board S3] Compare using reasoning: (a) 23 × (17 − 9) ____ 23 × 17 + 23 × 9, and (b) (76 − 53) × 88 ____ 88 × (53 − 76).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), 23 × (17 − 9) = 23 × 17 − 23 × 9, which is clearly less than 23 × 17 + 23 × 9 (<).\nStep 2: For (b), (76 − 53) is positive (+23), while (53 − 76) is negative (−23).\nStep 3: Multiplying by 88 keeps LHS positive and RHS negative, so LHS > RHS (>).\nAnswer: (a) <, (b) >.",
                'options' => [
                    ['(a) <, (b) >', true],
                    ['(a) >, (b) >', false],
                    ['(a) <, (b) <', false],
                    ['(a) =, (b) >', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following expressions are equal to 83 − 37 − 12: (i) 84 − 38 − 12, (ii) 84 − (37 + 12), (iii) 83 − 38 − 13, (iv) −37 + 83 − 12?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Check (i): 84 − 38 − 12 has 84 (+1) and −38 (−1) compared to 83 − 37, so net change = 0 (Equal: 34).\nStep 2: Check (ii): 84 − 37 − 12 = 35 (Not equal).\nStep 3: Check (iii): 83 − 38 − 13 = 32 (Not equal).\nStep 4: Check (iv): −37 + 83 − 12 has the exact same terms as 83 − 37 − 12 (Equal: 34).\nAnswer: (i) and (iv).",
                'options' => [
                    ['(i) and (iv)', true],
                    ['(i) and (ii)', false],
                    ['(ii) and (iv)', false],
                    ['(iii) and (iv)', false],
                ],
            ],
            [
                'name' => '[Board S3] Verify whether 15 + (−8) + 5 + 12 gives the same value in two different orders: Order 1: (15 + (−8)) + 5 + 12, Order 2: ((15 + 5) + 12) + (−8).',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Order 1: (15 + (−8)) + 5 + 12 = (7 + 5) + 12 = 12 + 12 = 24.\nStep 2: Order 2: ((15 + 5) + 12) + (−8) = (20 + 12) + (−8) = 32 − 8 = 24.\nStep 3: Both orders give 24 by commutative and associative properties of addition.\nAnswer: Both give 24.",
                'options' => [
                    ['Both give 24', true],
                    ['Order 1 gives 24, Order 2 gives 40', false],
                    ['Both give 40', false],
                    ['Order 1 gives 14, Order 2 gives 24', false],
                ],
            ],
            [
                'name' => '[Board S3] Write two different expressions for paying ₹432 using notes/coins, one starting with 40 × 10 + ... and identify its terms.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Split 432 into tens and ones: 430 + 2 = 40 × 10 + 3 × 10 + 2 × 1.\nStep 2: Verify: 400 + 30 + 2 = 432.\nStep 3: The terms are 40 × 10, 3 × 10, and 2 × 1.\nAnswer: 40 × 10 + 3 × 10 + 2 × 1; terms: 40×10, 3×10, 2×1.",
                'options' => [
                    ['40 × 10 + 3 × 10 + 2 × 1; terms: 40×10, 3×10, 2×1', true],
                    ['40 × 10 + 3 × 1 + 2 × 10; terms: 40×10, 3×1, 2×10', false],
                    ['4 × 100 + 32 × 10; terms: 4×100, 32×10', false],
                    ['40 × 10 + 3 × 10 + 2 × 1; terms: 40, 10, 3, 2', false],
                ],
            ],
            [
                'name' => '[Board S3] Using the distributive property, find 98 × 7 and 103 × 9.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: 98 × 7 = (100 − 2) × 7 = 700 − 14 = 686.\nStep 2: 103 × 9 = (100 + 3) × 9 = 900 + 27 = 927.\nAnswer: 686 and 927.",
                'options' => [
                    ['686 and 927', true],
                    ['714 and 927', false],
                    ['686 and 873', false],
                    ['696 and 927', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] Find the values of (a) 28 − 7 + 8, (b) 39 − 2 × 6 + 11, (c) 40 − 10 + 10 + 10, (d) 48 − 10 × 2 + 16 ÷ 2, and (e) 6 × 3 − 4 × 8 × 5.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 28 − 7 + 8 = 29.\nStep 2: (b) 39 − 12 + 11 = 38.\nStep 3: (c) 40 − 10 + 10 + 10 = 50.\nStep 4: (d) 48 − 20 + 8 = 36.\nStep 5: (e) 18 − 160 = −142.\nAnswer: 29, 38, 50, 36, −142.",
                'options' => [
                    ['29, 38, 50, 36, −142', true],
                    ['29, 38, 30, 36, −142', false],
                    ['13, 38, 50, 36, 142', false],
                    ['29, 233, 50, 46, −142', false],
                ],
            ],
            [
                'name' => '[Board S3] Explain why 100 − (15 + 56) = 100 − 15 − 56 using Irfan’s shopping example (biscuits ₹15, toor dal ₹56, paid ₹100).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Method 1 (total first): Total cost = 15 + 56 = ₹71. Change = 100 − 71 = ₹29.\nStep 2: Method 2 (subtract one by one): After paying for biscuits, remaining = 100 − 15 = ₹85.\nStep 3: Then subtract the cost of toor dal: 85 − 56 = ₹29.\nStep 4: Since both methods give ₹29, 100 − (15 + 56) = 100 − 15 − 56.\nAnswer: Both equal ₹29.",
                'options' => [
                    ['Both equal ₹29', true],
                    ['Method 1 gives ₹29, Method 2 gives ₹141', false],
                    ['Both equal ₹141', false],
                    ['Method 1 gives ₹71, Method 2 gives ₹29', false],
                ],
            ],
            [
                'name' => '[Board S3] Using the numbers 0 to 9 or 3s: verify three expressions made using three 3s: (3 + 3)/3, 3 + 3 − 3, and 3 × 3 + 3. What are their values?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (3 + 3) / 3 = 6 / 3 = 2.\nStep 2: 3 + 3 − 3 = 6 − 3 = 3.\nStep 3: 3 × 3 + 3 = 9 + 3 = 12.\nAnswer: 2, 3, and 12.",
                'options' => [
                    ['2, 3, and 12', true],
                    ['2, 6, and 12', false],
                    ['3, 3, and 18', false],
                    ['2, 3, and 18', false],
                ],
            ],
            [
                'name' => '[Board S3] Check which pairs of expressions are equal: (a) 16 − (8 − 3) and (16 − 8) − 3; (b) 27 − (18 + 4) and 27 + (−18 − 4); (c) 5 × 4 + 3 and 5 × (4 + 3).',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 16 − (8 − 3) = 11 while (16 − 8) − 3 = 5 → NOT equal.\nStep 2: (b) 27 − (18 + 4) = 5 and 27 + (−18 − 4) = 5 → EQUAL.\nStep 3: (c) 5 × 4 + 3 = 23 while 5 × (4 + 3) = 35 → NOT equal.\nAnswer: (a) Not equal, (b) Equal, (c) Not equal.",
                'options' => [
                    ['(a) Not equal, (b) Equal, (c) Not equal', true],
                    ['(a) Equal, (b) Equal, (c) Not equal', false],
                    ['(a) Not equal, (b) Not equal, (c) Not equal', false],
                    ['(a) Equal, (b) Not equal, (c) Equal', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study — Yellow and Blue Squares: An arrangement has 2 columns, each containing 5 yellow squares and 3 blue squares. Write an expression using brackets and an equivalent expanded expression for the total squares.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Each column has (5 + 3) = 8 squares.\nStep 2: For 2 columns: 2 × (5 + 3) = 2 × 8 = 16 squares.\nStep 3: Expanding by distributivity: 5 × 2 + 3 × 2 = 10 + 6 = 16 squares.\nAnswer: 2 × (5 + 3) = 5 × 2 + 3 × 2 = 16.",
                'options' => [
                    ['2 × (5 + 3) = 5 × 2 + 3 × 2 = 16', true],
                    ['5 × 2 + 3 = 13', false],
                    ['2 × 5 + 3 = 13', false],
                    ['5 × (2 + 3) = 25', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study — Hira’s Coin Collection: Hira has 28 rare coins in one bag and 35 in another. She gifts 10 coins from the second bag to her friend. Write the expression with and without brackets and find the remaining coins.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Coins in first bag = 28; coins left in second bag = 35 − 10.\nStep 2: Expression with brackets: 28 + (35 − 10).\nStep 3: Removing brackets after '+': 28 + 35 − 10 = 63 − 10 = 53 coins.\nAnswer: 28 + (35 − 10) = 28 + 35 − 10 = 53 coins.",
                'options' => [
                    ['28 + (35 − 10) = 28 + 35 − 10 = 53 coins', true],
                    ['28 − (35 − 10) = 3 coins', false],
                    ['28 + 35 + 10 = 73 coins', false],
                    ['(28 − 10) − 35 = −17 coins', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study — Library Storybooks: A library had 89 books on its shelves. The librarian bought 21 new books, and later 10 books were borrowed by students. Write the expression and find how many books remain.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Start with 89 books, add 21 new books, subtract 10 borrowed books: 89 + 21 − 10.\nStep 2: 89 + 21 = 110.\nStep 3: 110 − 10 = 100 books remain.\nAnswer: 89 + 21 − 10 = 100 books.",
                'options' => [
                    ['89 + 21 − 10 = 100 books', true],
                    ['89 − 21 + 10 = 78 books', false],
                    ['89 + 21 + 10 = 120 books', false],
                    ['89 − 21 − 10 = 58 books', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Arithmetic Expressions, Board Set-3',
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
