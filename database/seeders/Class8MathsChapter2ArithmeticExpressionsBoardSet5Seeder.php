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

class Class8MathsChapter2ArithmeticExpressionsBoardSet5Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 5 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 2: Arithmetic Expressions.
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
                'name' => '[Board S5] What is the value of 12 × 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiply 12 by 5.\nStep 2: 12 × 5 = 60.\nAnswer: 60.",
                'options' => [
                    ['60', true],
                    ['17', false],
                    ['50', false],
                    ['72', false],
                ],
            ],
            [
                'name' => '[Board S5] Which equality sign or comparison symbol is used between an arithmetic expression and its evaluated value?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Every arithmetic expression evaluates to a number.\nStep 2: We use the equality sign '=' to denote the relationship between an expression and its value (e.g., 13 + 2 = 15).\nAnswer: =.",
                'options' => [
                    ['=', true],
                    ['<', false],
                    ['>', false],
                    ['≠', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following expressions equals 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate 24 ÷ 2 = 12.\nStep 2: Check the others: 15 − 2 = 13, 3 × 5 = 15, 10 + 3 = 13.\nAnswer: 24 ÷ 2.",
                'options' => [
                    ['24 ÷ 2', true],
                    ['15 − 2', false],
                    ['3 × 5', false],
                    ['10 + 3', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the additive inverse of 14?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The additive inverse of a number has the opposite sign.\nStep 2: Since 14 + (−14) = 0, the inverse of 14 is −14.\nAnswer: −14.",
                'options' => [
                    ['−14', true],
                    ['14', false],
                    ['0', false],
                    ['−1/14', false],
                ],
            ],
            [
                'name' => '[Board S5] What is 18 − 10 written as a sum of terms?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Replace subtracting 10 with adding its inverse (−10).\nStep 2: 18 − 10 = 18 + (−10).\nAnswer: 18 + (−10).",
                'options' => [
                    ['18 + (−10)', true],
                    ['18 + 10', false],
                    ['−18 + 10', false],
                    ['10 + (−18)', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate: 4 × 23 + 5',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate the multiplication term first: 4 × 23 = 92.\nStep 2: Add 5: 92 + 5 = 97.\nAnswer: 97.",
                'options' => [
                    ['97', true],
                    ['112', false],
                    ['92', false],
                    ['32', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of (−6) + (−8)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Add two negative numbers: 6 + 8 = 14, keeping the negative sign.\nStep 2: (−6) + (−8) = −14.\nAnswer: −14.",
                'options' => [
                    ['−14', true],
                    ['14', false],
                    ['−2', false],
                    ['2', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate: 5 × 2 + 3 × 2',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate each multiplication term: 5 × 2 = 10 and 3 × 2 = 6.\nStep 2: Add: 10 + 6 = 16.\nAnswer: 16.",
                'options' => [
                    ['16', true],
                    ['26', false],
                    ['13', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S5] What happens to the signs of the terms inside brackets when brackets preceded by a NEGATIVE (−) sign are removed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: When removing brackets preceded by a negative sign, every term inside changes its sign (+ becomes −, and − becomes +).\nAnswer: Every term inside changes its sign.",
                'options' => [
                    ['Every term inside changes its sign', true],
                    ['All signs remain unchanged', false],
                    ['Only the first term changes its sign', false],
                    ['All terms become positive', false],
                ],
            ],
            [
                'name' => '[Board S5] What happens to the signs of the terms inside brackets when brackets preceded by a POSITIVE (+) sign are removed?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: When removing brackets NOT preceded by a negative sign (i.e. preceded by '+'), the terms inside keep their original signs.\nAnswer: All signs inside remain unchanged.",
                'options' => [
                    ['All signs inside remain unchanged', true],
                    ['Every term changes its sign', false],
                    ['All terms become negative', false],
                    ['Only the last term changes sign', false],
                ],
            ],
            [
                'name' => '[Board S5] Remove brackets from 14 − (12 − 10).',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: '−' precedes the bracket, so +12 becomes −12 and −10 becomes +10.\nStep 2: 14 − (12 − 10) = 14 − 12 + 10.\nAnswer: 14 − 12 + 10.",
                'options' => [
                    ['14 − 12 + 10', true],
                    ['14 − 12 − 10', false],
                    ['14 + 12 − 10', false],
                    ['14 + 12 + 10', false],
                ],
            ],
            [
                'name' => '[Board S5] Fill in the blank: 3 × (6 + 7) = 3 × 6 + 3 × ____',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Apply the distributive property: 3 × (6 + 7) = 3 × 6 + 3 × 7.\nStep 2: Missing number = 7.\nAnswer: 7.",
                'options' => [
                    ['7', true],
                    ['6', false],
                    ['3', false],
                    ['13', false],
                ],
            ],
            [
                'name' => '[Board S5] Fill in the blank: (8 − 3) × 7 = 8 × 7 ____ 3 × 7',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Apply distributivity over subtraction: (8 − 3) × 7 = 8 × 7 − 3 × 7.\nStep 2: Missing sign = '−'.\nAnswer: −.",
                'options' => [
                    ['−', true],
                    ['+', false],
                    ['×', false],
                    ['÷', false],
                ],
            ],
            [
                'name' => '[Board S5] Which expression equals 98 × (10 + 3)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Apply the distributive property: 98 × (10 + 3) = 98 × 10 + 98 × 3.\nAnswer: 98 × 10 + 98 × 3.",
                'options' => [
                    ['98 × 10 + 98 × 3', true],
                    ['98 × 10 + 3', false],
                    ['98 + 10 × 3', false],
                    ['98 × 10 − 98 × 3', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate: (50 − 1) × 50',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Distribute 50: 50 × 50 − 1 × 50.\nStep 2: 2500 − 50 = 2450.\nAnswer: 2450.",
                'options' => [
                    ['2450', true],
                    ['2550', false],
                    ['2500', false],
                    ['2499', false],
                ],
            ],
            [
                'name' => '[Board S5] Which of the following expressions equals 2 − 3 + 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate 2 − 3 + 5 = −1 + 5 = 4.\nStep 2: Check 5 + 2 − 3 = 7 − 3 = 4 (same terms 2, −3, 5).\nAnswer: 5 + 2 − 3.",
                'options' => [
                    ['5 + 2 − 3', true],
                    ['3 − 2 − 5', false],
                    ['2 − (3 + 5)', false],
                    ['5 + 2 + 3', false],
                ],
            ],
            [
                'name' => '[Board S5] Compare: 87 + 46 − 109 ____ 87 − (46 + 109)',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: LHS = 87 + 46 − 109 = 24.\nStep 2: RHS = 87 − 46 − 109 = −68.\nStep 3: Since 24 > −68, LHS > RHS.\nAnswer: >.",
                'options' => [
                    ['>', true],
                    ['<', false],
                    ['=', false],
                    ['≤', false],
                ],
            ],
            [
                'name' => '[Board S5] What is the value of (10 + 3) × 98?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: 10 × 98 = 980 and 3 × 98 = 294.\nStep 2: Add: 980 + 294 = 1274.\nAnswer: 1274.",
                'options' => [
                    ['1274', true],
                    ['1174', false],
                    ['1374', false],
                    ['994', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): 423 + 419 = 419 + 423. Reason (R): Addition is commutative, so swapping the order of addends does not change the sum.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Both 423 + 419 and 419 + 423 equal 842, so A is true.\nStep 2: Reason (R) states the commutative property of addition, which explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S5] Assertion (A): 23 × (17 − 9) = 23 × 17 + 23 × 9. Reason (R): Multiplication distributes over subtraction as a × (b − c) = a × b − a × c.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 23 × (17 − 9) = 23 × 17 − 23 × 9, NOT + 23 × 9. So A is false.\nStep 2: Check Reason (R): The distributive property over subtraction is indeed a × (b − c) = a × b − a × c. So R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['A is false, but R is true.', true],
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S5] Compare using reasoning: (a) 1023 + 125 ____ 1022 + 128, and (b) 124 + 245 ____ 129 + 245.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), 1023 is 1 more than 1022 (+1), while 125 is 3 less than 128 (−3). Net −2, so LHS < RHS.\nStep 2: For (b), both add 245, and 124 < 129, so LHS < RHS.\nAnswer: (a) <, (b) <.",
                'options' => [
                    ['(a) <, (b) <', true],
                    ['(a) >, (b) <', false],
                    ['(a) <, (b) >', false],
                    ['(a) =, (b) <', false],
                ],
            ],
            [
                'name' => '[Board S5] Fill in the blanks using distributivity: (a) 3 × (10 + 4) = 3 × ____ + 3 × ____, and (b) 5 × (9 − 2) = 5 × ____ − 5 × ____.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), 3 × (10 + 4) = 3 × 10 + 3 × 4.\nStep 2: For (b), 5 × (9 − 2) = 5 × 9 − 5 × 2.\nAnswer: (a) 10, 4; (b) 9, 2.",
                'options' => [
                    ['(a) 10, 4; (b) 9, 2', true],
                    ['(a) 10, 3; (b) 9, 5', false],
                    ['(a) 4, 10; (b) 2, 9', false],
                    ['(a) 14, 4; (b) 7, 2', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate: (a) 14 − (12 − 10), and (b) −14 + (12 − 10).',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), 14 − (12 − 10) = 14 − 2 = 12.\nStep 2: For (b), −14 + (12 − 10) = −14 + 2 = −12.\nAnswer: (a) 12, (b) −12.",
                'options' => [
                    ['(a) 12, (b) −12', true],
                    ['(a) −8, (b) −12', false],
                    ['(a) 12, (b) 12', false],
                    ['(a) −12, (b) 12', false],
                ],
            ],
            [
                'name' => '[Board S5] Write two expressions for paying ₹432: one using 4 notes of ₹100, 1 of ₹20, 1 of ₹10, 2 of ₹1; and another using 8 notes of ₹50, 1 of ₹10, 4 of ₹5, 2 of ₹1. Verify their sum.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Expression 1 = 4×100 + 1×20 + 1×10 + 2×1 = 400 + 20 + 10 + 2 = 432.\nStep 2: Expression 2 = 8×50 + 1×10 + 4×5 + 2×1 = 400 + 10 + 20 + 2 = 432.\nAnswer: Both equal ₹432.",
                'options' => [
                    ['Both equal ₹432', true],
                    ['422 and 432', false],
                    ['432 and 442', false],
                    ['412 and 432', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate: (a) (8 + 3) × 4, and (b) (5 − 2) × 7 using the distributive property.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: (8 + 3) × 4 = 8 × 4 + 3 × 4 = 32 + 12 = 44.\nStep 2: (5 − 2) × 7 = 5 × 7 − 2 × 7 = 35 − 14 = 21.\nAnswer: (a) 44, (b) 21.",
                'options' => [
                    ['(a) 44, (b) 21', true],
                    ['(a) 35, (b) 21', false],
                    ['(a) 44, (b) 33', false],
                    ['(a) 20, (b) 21', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S5] Find the values of: (a) 13 − 2 + 6, (b) 5 + 6 × 3, and (c) 28 + 19 − 8.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 13 − 2 + 6 = 11 + 6 = 17.\nStep 2: (b) 5 + 6 × 3 = 5 + 18 = 23.\nStep 3: (c) 28 + 19 − 8 = 20 + 19 = 39.\nAnswer: 17, 23, and 39.",
                'options' => [
                    ['17, 23, and 39', true],
                    ['5, 33, and 39', false],
                    ['17, 33, and 39', false],
                    ['17, 23, and 41', false],
                ],
            ],
            [
                'name' => '[Board S5] Using reasoning, fill in the blanks: (a) 207 − 68 = 210 − ____, and (b) 53 + (−16) = 54 + ____.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), 210 is 3 more than 207 (+3). To keep the difference equal, subtract 3 more: 68 + 3 = 71.\nStep 2: For (b), 54 is 1 more than 53 (+1). To keep the sum equal to 37, decrease −16 by 1 to −17.\nAnswer: (a) 71, (b) −17.",
                'options' => [
                    ['(a) 71, (b) −17', true],
                    ['(a) 65, (b) −15', false],
                    ['(a) 71, (b) −15', false],
                    ['(a) 65, (b) −17', false],
                ],
            ],
            [
                'name' => '[Board S5] Evaluate using the distributive property: (a) 95 × 8, and (b) 104 × 15.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: 95 × 8 = (100 − 5) × 8 = 800 − 40 = 760.\nStep 2: 104 × 15 = (100 + 4) × 15 = 1500 + 60 = 1560.\nAnswer: 760 and 1560.",
                'options' => [
                    ['760 and 1560', true],
                    ['840 and 1560', false],
                    ['760 and 1440', false],
                    ['720 and 1540', false],
                ],
            ],
            [
                'name' => '[Board S5] Compare: (a) (8 − 3) × 29 ____ (3 − 8) × 29, (b) 15 + 9 × 18 ____ (15 + 9) × 18, and (c) (34 − 28) × 42 ____ 34 × 42 − 28 × 42.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: (a) 5 × 29 > (−5) × 29 ('>').\nStep 2: (b) 15 + 162 < 24 × 18 ('<').\nStep 3: (c) By distributivity, (34 − 28) × 42 = 34 × 42 − 28 × 42 ('=').\nAnswer: (a) >, (b) <, (c) =.",
                'options' => [
                    ['(a) >, (b) <, (c) =', true],
                    ['(a) <, (b) <, (c) =', false],
                    ['(a) >, (b) >, (c) =', false],
                    ['(a) >, (b) <, (c) >', false],
                ],
            ],
            [
                'name' => '[Board S5] Identify which expressions are equal to 87 + 46 − 109: (i) 46 + 87 − 109, (ii) 87 − (46 + 109), (iii) (87 + 46) − 109, (iv) 87 − 46 + 109.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Terms of 87 + 46 − 109 are 87, +46, and −109.\nStep 2: (i) 46 + 87 − 109 has the same terms (Equal: 24).\nStep 3: (ii) 87 − 46 − 109 = −68 (Not equal).\nStep 4: (iii) (87 + 46) − 109 = 24 (Equal).\nStep 5: (iv) 87 − 46 + 109 = 150 (Not equal).\nAnswer: (i) and (iii).",
                'options' => [
                    ['(i) and (iii)', true],
                    ['(i) and (iv)', false],
                    ['(ii) and (iii)', false],
                    ['(iii) and (iv)', false],
                ],
            ],
            [
                'name' => '[Board S5] Find the values of: (a) 23 − 2 × 4 + 16, and (b) 48 − 10 × 2 + 16 ÷ 2.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), 2 × 4 = 8, so 23 − 8 + 16 = 31.\nStep 2: For (b), 10 × 2 = 20 and 16 ÷ 2 = 8, so 48 − 20 + 8 = 36.\nAnswer: (a) 31, (b) 36.",
                'options' => [
                    ['(a) 31, (b) 36', true],
                    ['(a) 100, (b) 36', false],
                    ['(a) 31, (b) 46', false],
                    ['(a) 21, (b) 36', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S5] A snail climbs 3 cm up a 12 cm post during the day and slips down 2 cm at night. On which day will it reach the top of the 12 cm post?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Net progress per full day-and-night cycle = 3 − 2 = 1 cm.\nStep 2: After 9 full days and nights, the snail reaches 9 × (3 − 2) = 9 cm.\nStep 3: On the 10th day during the daytime, it climbs 3 cm from 9 cm: 9 + 3 = 12 cm, reaching the top!\nAnswer: On the 10th day.",
                'options' => [
                    ['On the 10th day', true],
                    ['On the 12th day', false],
                    ['On the 9th day', false],
                    ['On the 11th day', false],
                ],
            ],
            [
                'name' => '[Board S5] Compare without full calculation and explain: (a) 245 + 289 vs 246 + 285; (b) 273 − 145 vs 272 − 144; (c) 364 + 587 vs 363 + 589; (d) 213 − 77 vs 214 − 76.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: (a) 245 − 246 = −1 and 289 − 285 = +4 → net +3, so LHS > RHS ('>').\nStep 2: (b) Both 273 and 145 are 1 more than 272 and 144 → difference unchanged ('=').\nStep 3: (c) 364 − 363 = +1 and 587 − 589 = −2 → net −1, so LHS < RHS ('<').\nStep 4: (d) 213 < 214 and 77 > 76 (subtracting more from a smaller number), so LHS < RHS ('<').\nAnswer: (a) >, (b) =, (c) <, (d) <.",
                'options' => [
                    ['(a) >, (b) =, (c) <, (d) <', true],
                    ['(a) <, (b) =, (c) >, (d) <', false],
                    ['(a) >, (b) >, (c) <, (d) <', false],
                    ['(a) >, (b) =, (c) <, (d) >', false],
                ],
            ],
            [
                'name' => '[Board S5] Write a mathematical expression for: "A family of 3 adults and 2 children buys metro tickets (adult ₹40, child ₹20) and pays ₹300." Calculate the total ticket cost and the change returned.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Total ticket cost = 3 × 40 + 2 × 20 = 120 + 40 = ₹160.\nStep 2: Change returned from ₹300 = 300 − (3 × 40 + 2 × 20) = 300 − 160 = ₹140.\nAnswer: Ticket cost = ₹160; Change = ₹140.",
                'options' => [
                    ['Ticket cost = ₹160; Change = ₹140', true],
                    ['Ticket cost = ₹180; Change = ₹120', false],
                    ['Ticket cost = ₹160; Change = ₹160', false],
                    ['Ticket cost = ₹140; Change = ₹160', false],
                ],
            ],
            [
                'name' => '[Board S5] Using the digits 1, 2, 3, 4, and 5 once each with +, −, and brackets, verify the values of: (a) (5 + 4) − (3 + 2 − 1), (b) 5 × 4 − (3 + 2 + 1), and (c) (5 − 4) + (3 − 2) − 1.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: For (a), (5 + 4) − (3 + 2 − 1) = 9 − 4 = 5.\nStep 2: For (b), 5 × 4 − (3 + 2 + 1) = 20 − 6 = 14.\nStep 3: For (c), (5 − 4) + (3 − 2) − 1 = 1 + 1 − 1 = 1.\nAnswer: 5, 14, and 1.",
                'options' => [
                    ['5, 14, and 1', true],
                    ['5, 14, and 3', false],
                    ['7, 14, and 1', false],
                    ['5, 16, and 1', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S5] Case Study — Hotel Bill with Friends: Lhamo and Norbu each order a cutlet (₹43) and a rasgulla (₹24). Why is 2 × 43 + 24 wrong for their combined bill, and what is the correct expression?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: 2 × 43 + 24 means 2 cutlets and only 1 rasgulla (86 + 24 = ₹110).\nStep 2: Because both friends ordered a rasgulla, we must double the entire sum (43 + 24) using brackets: 2 × (43 + 24) = 2 × 67 = ₹134.\nAnswer: 2 × (43 + 24) = ₹134.",
                'options' => [
                    ['2 × (43 + 24) = ₹134', true],
                    ['2 × 43 + 24 = ₹110', false],
                    ['43 + 2 × 24 = ₹91', false],
                    ['2 × (43 − 24) = ₹38', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study — Long Addition Shortcut: A student added 1342 + 774 + 8611 + 1022 and got 11,749, forgetting to include 9,055. Show how to use the associative property to find the final sum without re-adding all five numbers.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: By the associative and commutative properties of addition, we can group the already-added sum (11,749) and add 9,055 to it.\nStep 2: 11,749 + 9,055 = 20,804.\nAnswer: 11,749 + 9,055 = 20,804.",
                'options' => [
                    ['11,749 + 9,055 = 20,804', true],
                    ['11,749 − 9,055 = 2,694', false],
                    ['11,749 + 9,055 = 20,794', false],
                    ['Must re-add all 5 numbers from scratch', false],
                ],
            ],
            [
                'name' => '[Board S5] Case Study — Orchard Supply & Savings: A fruit seller earns ₹15,000/month and spends ₹4,000 on rent and ₹3,500 on transport each month. Write an expression for his total savings in 6 months and evaluate it.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Monthly expenses = 4,000 + 3,500 = ₹7,500.\nStep 2: Monthly savings = 15,000 − (4,000 + 3,500) = ₹7,500.\nStep 3: Savings in 6 months = 6 × [15,000 − (4,000 + 3,500)] = 6 × 7,500 = ₹45,000.\nAnswer: ₹45,000.",
                'options' => [
                    ['₹45,000', true],
                    ['₹66,000', false],
                    ['₹42,000', false],
                    ['₹54,000', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Arithmetic Expressions, Board Set-5',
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
