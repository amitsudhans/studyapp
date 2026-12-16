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

class Class8MathsChapter2ArithmeticExpressionsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 2: Arithmetic Expressions.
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
                'name' => '[Board S1] What is the value of the arithmetic expression 13 + 2?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Identify the operation in 13 + 2, which is addition.\nStep 2: Add 13 and 2: 13 + 2 = 15.\nAnswer: 15.",
                'options' => [
                    ['15', true],
                    ['11', false],
                    ['26', false],
                    ['14', false],
                ],
            ],
            [
                'name' => '[Board S1] Mallika spends ₹25 every day for lunch at school from Monday to Friday (5 days). Which expression gives the total amount she spends in a week?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Number of school days from Monday to Friday = 5.\nStep 2: Amount spent per day = ₹25.\nStep 3: Total amount = 5 times 25 = 5 × 25.\nAnswer: 5 × 25.",
                'options' => [
                    ['5 × 25', true],
                    ['5 + 25', false],
                    ['25 − 5', false],
                    ['25 ÷ 5', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following expressions does NOT have the value 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate each option:\n- 10 + 2 = 12\n- 15 − 3 = 12\n- 3 × 4 = 12\n- 24 ÷ 3 = 8\nStep 2: Only 24 ÷ 3 does not equal 12.\nAnswer: 24 ÷ 3.",
                'options' => [
                    ['24 ÷ 3', true],
                    ['10 + 2', false],
                    ['15 − 3', false],
                    ['3 × 4', false],
                ],
            ],
            [
                'name' => '[Board S1] Fill in the blank: 13 + 4 = ____ + 6',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate the left-hand side: 13 + 4 = 17.\nStep 2: For the right-hand side to equal 17, we need ____ + 6 = 17.\nStep 3: Subtract 6 from 17: 17 − 6 = 11.\nAnswer: 11.",
                'options' => [
                    ['11', true],
                    ['10', false],
                    ['12', false],
                    ['17', false],
                ],
            ],
            [
                'name' => '[Board S1] Which symbol correctly compares: 1023 + 125 ____ 1022 + 128?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Compare the first numbers: 1023 is 1 more than 1022 (+1).\nStep 2: Compare the second numbers: 125 is 3 less than 128 (−3).\nStep 3: Net difference on the left compared to the right is +1 − 3 = −2, so the left side is 2 less than the right side.\nAnswer: <.",
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['≥', false],
                ],
            ],
            [
                'name' => '[Board S1] Which symbol correctly compares: 113 − 25 ____ 112 − 24?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: On the left, 113 is 1 more than 112, and 25 is 1 more than 24.\nStep 2: Increasing both the starting amount and the amount subtracted by 1 keeps the difference unchanged (both equal 88).\nAnswer: =.",
                'options' => [
                    ['=', true],
                    ['<', false],
                    ['>', false],
                    ['≠', false],
                ],
            ],
            [
                'name' => '[Board S1] Mallesh brought 30 marbles and Arun brought 5 bags with 4 marbles in each bag. What is the correct value of 30 + 5 × 4?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Identify the terms separated by '+': 30 and (5 × 4).\nStep 2: Evaluate the multiplication term first: 5 × 4 = 20.\nStep 3: Add the terms: 30 + 20 = 50.\nAnswer: 50.",
                'options' => [
                    ['50', true],
                    ['140', false],
                    ['39', false],
                    ['120', false],
                ],
            ],
            [
                'name' => '[Board S1] Irfan spent ₹15 on biscuits and ₹56 on toor dal, and gave ₹100 to the shopkeeper. Which expression gives his change?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Total cost of items = 15 + 56.\nStep 2: Change returned = 100 minus the total cost.\nStep 3: Use brackets around (15 + 56) so both costs are subtracted from 100: 100 − (15 + 56).\nAnswer: 100 − (15 + 56).",
                'options' => [
                    ['100 − (15 + 56)', true],
                    ['100 − 15 + 56', false],
                    ['(100 − 15) + 56', false],
                    ['15 + 56 − 100', false],
                ],
            ],
            [
                'name' => '[Board S1] What are the terms of the expression 83 − 14?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Convert subtraction into addition of the additive inverse: 83 − 14 = 83 + (−14).\nStep 2: Terms are the parts separated by '+' signs.\nStep 3: Therefore, the terms are 83 and −14.\nAnswer: 83 and −14.",
                'options' => [
                    ['83 and −14', true],
                    ['83 and 14', false],
                    ['−83 and 14', false],
                    ['83 and −1', false],
                ],
            ],
            [
                'name' => '[Board S1] What is the value of (−7) + 10 + (−11)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Group the two negative terms first: (−7) + (−11) = −18.\nStep 2: Add 10 to −18: −18 + 10 = −8.\nAnswer: −8.",
                'options' => [
                    ['−8', true],
                    ['8', false],
                    ['−28', false],
                    ['14', false],
                ],
            ],
            [
                'name' => '[Board S1] Which property states that "swapping terms in an addition expression does not change the sum"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Recall Term 1 + Term 2 = Term 2 + Term 1.\nStep 2: In mathematics, this is called the commutative property of addition.\nAnswer: Commutative property of addition.",
                'options' => [
                    ['Commutative property of addition', true],
                    ['Associative property of addition', false],
                    ['Distributive property', false],
                    ['Closure property', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate: 5 × (3 + 2) + 7 × 8 + 3',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate the bracket first: 3 + 2 = 5.\nStep 2: Evaluate the first term: 5 × 5 = 25.\nStep 3: Evaluate the second term: 7 × 8 = 56.\nStep 4: Add all three terms: 25 + 56 + 3 = 84.\nAnswer: 84.",
                'options' => [
                    ['84', true],
                    ['76', false],
                    ['94', false],
                    ['68', false],
                ],
            ],
            [
                'name' => '[Board S1] What is 200 − (40 + 3) when written without brackets?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Notice the brackets are preceded by a minus (−) sign.\nStep 2: Removing brackets changes the signs of all terms inside: +40 becomes −40 and +3 becomes −3.\nStep 3: Thus, 200 − (40 + 3) = 200 − 40 − 3.\nAnswer: 200 − 40 − 3.",
                'options' => [
                    ['200 − 40 − 3', true],
                    ['200 − 40 + 3', false],
                    ['200 + 40 − 3', false],
                    ['200 + 40 + 3', false],
                ],
            ],
            [
                'name' => '[Board S1] What is 500 − (250 − 100) when written without brackets?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The brackets are preceded by a minus (−) sign.\nStep 2: Removing the brackets changes +250 to −250 and −100 to +100.\nStep 3: Thus, 500 − (250 − 100) = 500 − 250 + 100 (= 350).\nAnswer: 500 − 250 + 100.",
                'options' => [
                    ['500 − 250 + 100', true],
                    ['500 − 250 − 100', false],
                    ['500 + 250 − 100', false],
                    ['500 + 250 + 100', false],
                ],
            ],
            [
                'name' => '[Board S1] Given 53 + (−16) = 37, what is 54 + (−16)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Compare 54 + (−16) with 53 + (−16) = 37.\nStep 2: 54 is 1 more than 53, while −16 is unchanged.\nStep 3: Therefore, the sum increases by 1: 37 + 1 = 38.\nAnswer: 38.",
                'options' => [
                    ['38', true],
                    ['36', false],
                    ['37', false],
                    ['39', false],
                ],
            ],
            [
                'name' => '[Board S1] Which property is shown by 2 × (43 + 24) = 2 × 43 + 2 × 24?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Multiplying 2 by the sum (43 + 24) equals multiplying 2 by each term inside the bracket and adding.\nStep 2: This is the distributive property of multiplication over addition.\nAnswer: Distributive property.",
                'options' => [
                    ['Distributive property', true],
                    ['Commutative property', false],
                    ['Associative property', false],
                    ['Additive identity', false],
                ],
            ],
            [
                'name' => '[Board S1] Given 53 × 18 = 954, find 63 × 18 using the distributive property.',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 63 as 53 + 10.\nStep 2: 63 × 18 = (53 + 10) × 18 = 53 × 18 + 10 × 18.\nStep 3: Substitute 53 × 18 = 954 and 10 × 18 = 180.\nStep 4: Add: 954 + 180 = 1134.\nAnswer: 1134.",
                'options' => [
                    ['1134', true],
                    ['1034', false],
                    ['1144', false],
                    ['972', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following expressions is equal to 83 − 37 − 12?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 83 − 37 − 12 as a sum of terms: 83 + (−37) + (−12).\nStep 2: Swapping the first two terms gives (−37) + 83 + (−12) = −37 + 83 − 12.\nAnswer: −37 + 83 − 12.",
                'options' => [
                    ['−37 + 83 − 12', true],
                    ['84 − (37 + 12)', false],
                    ['83 − 38 − 13', false],
                    ['83 − (37 − 12)', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): 5 × 4 + 3 ≠ 5 × (4 + 3). Reason (R): In 5 × 4 + 3, multiplication (5 × 4) is evaluated before adding 3, giving 23, whereas 5 × (4 + 3) evaluates the bracket first, giving 35.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Evaluate LHS: 5 × 4 + 3 = 20 + 3 = 23.\nStep 2: Evaluate RHS: 5 × (4 + 3) = 5 × 7 = 35.\nStep 3: Since 23 ≠ 35, Assertion (A) is true, and Reason (R) correctly explains why.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): (16 − 8) − 3 = 16 − (8 − 3). Reason (R): Removing brackets preceded by a minus sign gives 16 − (8 − 3) = 16 − 8 + 3 = 11.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Evaluate LHS: (16 − 8) − 3 = 8 − 3 = 5.\nStep 2: Evaluate RHS: 16 − (8 − 3) = 16 − 8 + 3 = 11.\nStep 3: Since 5 ≠ 11, Assertion (A) is false, while Reason (R) is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['A is false, but R is true.', true],
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S1] Fill in the blanks to make both sides equal: (a) 22 + ____ = 6 × 5, and (b) 8 × ____ = 64 ÷ 2.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), evaluate RHS: 6 × 5 = 30. Then 22 + ____ = 30 ⇒ 30 − 22 = 8.\nStep 2: For (b), evaluate RHS: 64 ÷ 2 = 32. Then 8 × ____ = 32 ⇒ 32 ÷ 8 = 4.\nAnswer: (a) 8, (b) 4.",
                'options' => [
                    ['(a) 8, (b) 4', true],
                    ['(a) 8, (b) 8', false],
                    ['(a) 12, (b) 4', false],
                    ['(a) 6, (b) 4', false],
                ],
            ],
            [
                'name' => '[Board S1] Arrange the following expressions in ascending (increasing) order of their values: 67 − 19, 67 − 20, 35 + 25, 5 × 11, 120 ÷ 3.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Evaluate each expression:\n- 120 ÷ 3 = 40\n- 67 − 20 = 47\n- 67 − 19 = 48\n- 5 × 11 = 55\n- 35 + 25 = 60\nStep 2: Order from smallest to largest: 40 < 47 < 48 < 55 < 60.\nAnswer: 120 ÷ 3 < 67 − 20 < 67 − 19 < 5 × 11 < 35 + 25.",
                'options' => [
                    ['120 ÷ 3 < 67 − 20 < 67 − 19 < 5 × 11 < 35 + 25', true],
                    ['67 − 20 < 67 − 19 < 120 ÷ 3 < 5 × 11 < 35 + 25', false],
                    ['120 ÷ 3 < 67 − 19 < 67 − 20 < 5 × 11 < 35 + 25', false],
                    ['120 ÷ 3 < 67 − 20 < 5 × 11 < 67 − 19 < 35 + 25', false],
                ],
            ],
            [
                'name' => '[Board S1] Identify the terms of the expression 23 − 2 × 4 + 16 and find its value.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Rewrite as a sum of terms: 23 + (−2 × 4) + 16.\nStep 2: Terms are 23, −2 × 4, and 16.\nStep 3: Evaluate the multiplication term: −2 × 4 = −8.\nStep 4: Add all terms: 23 − 8 + 16 = 31.\nAnswer: Terms: 23, −2 × 4, 16; Value: 31.",
                'options' => [
                    ['Terms: 23, −2 × 4, 16; Value: 31', true],
                    ['Terms: 23, 2, 4, 16; Value: 100', false],
                    ['Terms: 23, −2 × 4, 16; Value: 21', false],
                    ['Terms: 23, 2 × 4, 16; Value: 47', false],
                ],
            ],
            [
                'name' => '[Board S1] Raghu bought 100 kg of rice and packed it into 2 kg packets. He already had four 2 kg packets. Write an expression for the total number of 2 kg packets he has now and find its value.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Number of packets he already had = 4.\nStep 2: Number of new 2 kg packets from 100 kg = 100 ÷ 2 = 50.\nStep 3: Total packets = 4 + 100/2 = 4 + 50 = 54.\nAnswer: 4 + 100/2 = 54 packets.",
                'options' => [
                    ['4 + 100/2 = 54 packets', true],
                    ['4 × 100/2 = 200 packets', false],
                    ['(4 + 100)/2 = 52 packets', false],
                    ['100 − 4 × 2 = 92 packets', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate 97 × 25 effectively using the distributive property.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Write 97 as 100 − 3.\nStep 2: Apply the distributive property: (100 − 3) × 25 = 100 × 25 − 3 × 25.\nStep 3: Multiply: 2500 − 75 = 2425.\nAnswer: 2425.",
                'options' => [
                    ['2425', true],
                    ['2575', false],
                    ['2325', false],
                    ['2475', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Compare without full calculation: (a) 245 + 289 ____ 246 + 285, (b) 273 − 145 ____ 272 − 144, (c) 364 + 587 ____ 363 + 589.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), 245 is 1 less than 246 (−1) and 289 is 4 more than 285 (+4); net +3 on LHS, so LHS > RHS.\nStep 2: For (b), 273 is 1 more than 272 and 145 is 1 more than 144; both shifted by +1, so LHS = RHS.\nStep 3: For (c), 364 is 1 more than 363 (+1) and 587 is 2 less than 589 (−2); net −1 on LHS, so LHS < RHS.\nAnswer: (a) >, (b) =, (c) <.",
                'options' => [
                    ['(a) >, (b) =, (c) <', true],
                    ['(a) <, (b) =, (c) >', false],
                    ['(a) >, (b) >, (c) <', false],
                    ['(a) =, (b) =, (c) <', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the values of the following expressions by identifying their terms: (a) 48 − 10 × 2 + 16 ÷ 2, and (b) 6 × 3 − 4 × 8 × 5.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), terms are 48, −(10 × 2), and (16 ÷ 2).\nStep 2: Evaluate each term: 48 − 20 + 8 = 36.\nStep 3: For (b), terms are (6 × 3) and −(4 × 8 × 5).\nStep 4: Evaluate each term: 18 − 160 = −142.\nAnswer: (a) 36, (b) −142.",
                'options' => [
                    ['(a) 36, (b) −142', true],
                    ['(a) 46, (b) −142', false],
                    ['(a) 36, (b) 142', false],
                    ['(a) 28, (b) 560', false],
                ],
            ],
            [
                'name' => '[Board S1] Manasa added a long list of numbers and got 11,749, then realised she forgot to include 9,055. Does she need to start over? Find the correct total.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: By the associative and commutative properties of addition, terms can be added in any order.\nStep 2: She does NOT need to start over; she can simply add 9,055 to 11,749.\nStep 3: 11,749 + 9,055 = 20,804.\nAnswer: No; correct sum = 20,804.",
                'options' => [
                    ['No; 20,804', true],
                    ['Yes; 20,804', false],
                    ['No; 20,794', false],
                    ['No; 19,804', false],
                ],
            ],
            [
                'name' => '[Board S1] Add brackets at appropriate places so each expression gives the indicated value: (a) 34 − 9 + 12 = 13, and (b) 56 − 14 − 8 = 34.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), group 9 + 12 inside brackets: 34 − (9 + 12) = 34 − 21 = 13.\nStep 2: For (b), group 56 − 14 inside brackets: (56 − 14) − 8 = 42 − 8 = 34.\nAnswer: 34 − (9 + 12) = 13 and (56 − 14) − 8 = 34.",
                'options' => [
                    ['34 − (9 + 12) = 13 and (56 − 14) − 8 = 34', true],
                    ['(34 − 9) + 12 = 13 and 56 − (14 − 8) = 34', false],
                    ['34 − (9 + 12) = 13 and 56 − (14 − 8) = 34', false],
                    ['(34 − 9) + 12 = 13 and (56 − 14) − 8 = 34', false],
                ],
            ],
            [
                'name' => '[Board S1] Using reasoning on terms, fill in the blanks: (a) 423 + ____ = 419 + ____, and (b) 207 − 68 = 210 − ____.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), by the commutative property of addition: 423 + 419 = 419 + 423.\nStep 2: For (b), notice 210 is 3 more than 207 (+3).\nStep 3: To keep the difference unchanged, we must also subtract 3 more: 68 + 3 = 71.\nStep 4: Check: 207 − 68 = 139 and 210 − 71 = 139.\nAnswer: (a) 419 and 423; (b) 71.",
                'options' => [
                    ['(a) 419, 423; (b) 71', true],
                    ['(a) 419, 423; (b) 65', false],
                    ['(a) 423, 419; (b) 71', false],
                    ['(a) 419, 423; (b) 68', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate using the distributive property: (a) 95 × 8, (b) 104 × 15, and (c) 49 × 50.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: 95 × 8 = (100 − 5) × 8 = 800 − 40 = 760.\nStep 2: 104 × 15 = (100 + 4) × 15 = 1500 + 60 = 1560.\nStep 3: 49 × 50 = (50 − 1) × 50 = 2500 − 50 = 2450.\nAnswer: 760, 1560, and 2450.",
                'options' => [
                    ['760, 1560, and 2450', true],
                    ['760, 1540, and 2450', false],
                    ['840, 1560, and 2550', false],
                    ['720, 1560, and 2400', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Queen Alia gave 100 gold coins to Princess Elsa and 100 gold coins to Princess Anna. Elsa doubled her coins, while Anna spent half of hers. Write an expression for their combined coins, identify its terms, and find the total.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Elsa's coins after doubling = 2 × 100.\nStep 2: Anna's coins after spending half = 100 ÷ 2 (or 100/2).\nStep 3: Combined expression = 2 × 100 + 100/2.\nStep 4: Terms of the expression are 2 × 100 and 100/2.\nStep 5: Evaluate: 200 + 50 = 250 gold coins.\nAnswer: Expression: 2 × 100 + 100/2; Value: 250 gold coins.",
                'options' => [
                    ['Expression: 2 × 100 + 100/2; Value: 250 gold coins', true],
                    ['Expression: 2 × 100 − 100/2; Value: 150 gold coins', false],
                    ['Expression: 100 + 100/2; Value: 150 gold coins', false],
                    ['Expression: 2 × (100 + 100); Value: 400 gold coins', false],
                ],
            ],
            [
                'name' => '[Board S1] Binu earns ₹20,000 per month and spends ₹5,000 on rent, ₹5,000 on food, and ₹2,000 on other expenses each month. Write an expression for her savings at the end of 1 year (12 months) and find the amount.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Monthly earnings = ₹20,000.\nStep 2: Monthly expenses = 5000 + 5000 + 2000 = ₹12,000.\nStep 3: Monthly savings = 20,000 − (5000 + 5000 + 2000) = ₹8,000.\nStep 4: Yearly savings expression = 12 × 20,000 − 12 × (5000 + 5000 + 2000) = 12 × 8,000.\nStep 5: Evaluate: 12 × 8,000 = ₹96,000.\nAnswer: ₹96,000.",
                'options' => [
                    ['₹96,000', true],
                    ['₹1,44,000', false],
                    ['₹84,000', false],
                    ['₹1,08,000', false],
                ],
            ],
            [
                'name' => '[Board S1] During the daytime, a snail climbs 3 cm up a 10 cm post, and during the night it slips down 2 cm. On which day will the snail reach the top?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Net climb in one full day-and-night cycle = 3 − 2 = 1 cm.\nStep 2: After 7 full days and nights, the snail is at 7 × (3 − 2) = 7 cm.\nStep 3: On the 8th day during the daytime, the snail climbs 3 cm up from 7 cm: 7 + 3 = 10 cm.\nStep 4: Since it reaches the top (10 cm) on the 8th day, it gets the treat and does not slip down.\nAnswer: On the 8th day.",
                'options' => [
                    ['On the 8th day', true],
                    ['On the 10th day', false],
                    ['On the 7th day', false],
                    ['On the 9th day', false],
                ],
            ],
            [
                'name' => '[Board S1] Evaluate in two different ways: 1 − 2 + 3 − 4 + 5 − 6 + 7 − 8 + 9 − 10.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Way 1 (pair adjacent terms): (1 − 2) + (3 − 4) + (5 − 6) + (7 − 8) + (9 − 10).\nStep 2: Each pair equals −1, and there are 5 pairs: 5 × (−1) = −5.\nStep 3: Way 2 (group positives and negatives): (1 + 3 + 5 + 7 + 9) + (−2 − 4 − 6 − 8 − 10) = 25 + (−30) = −5.\nAnswer: −5.",
                'options' => [
                    ['−5', true],
                    ['5', false],
                    ['0', false],
                    ['−10', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study — Metro Train Tickets: A metro ticket between two stations costs ₹40 for an adult and ₹20 for a child. Find the total cost for (i) 4 adults and 3 children, and (ii) 2 groups having 3 adults each.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: For (i), expression = 4 × 40 + 3 × 20.\nStep 2: Evaluate (i): 160 + 60 = ₹220.\nStep 3: For (ii), expression = 2 × (3 × 40).\nStep 4: Evaluate (ii): 2 × 120 = ₹240.\nAnswer: (i) ₹220, (ii) ₹240.",
                'options' => [
                    ['(i) ₹220, (ii) ₹240', true],
                    ['(i) ₹200, (ii) ₹240', false],
                    ['(i) ₹220, (ii) ₹180', false],
                    ['(i) ₹240, (ii) ₹220', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study — Republic Day Parade: Boy scouts march in 4 rows of 5 scouts each, and girl guides march in 3 rows of 5 guides each. Write two equivalent expressions for the total number of scouts and guides and find the total.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Count scouts and guides separately: 4 × 5 + 3 × 5 = 20 + 15 = 35.\nStep 2: Or count total rows first and multiply by 5: (4 + 3) × 5 = 7 × 5 = 35.\nStep 3: By the distributive property, 4 × 5 + 3 × 5 = (4 + 3) × 5 = 35.\nAnswer: 4 × 5 + 3 × 5 = (4 + 3) × 5 = 35.",
                'options' => [
                    ['4 × 5 + 3 × 5 = (4 + 3) × 5 = 35', true],
                    ['4 × 3 + 5 = 17', false],
                    ['(4 × 3) × 5 = 60', false],
                    ['4 × 5 − 3 × 5 = 5', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study — Window Grill Measurements: A window has 2 borders of 3 cm each, 6 grill bars of 2 cm each, and 7 gaps of 5 cm each. Write an expression for the total height of the window and calculate it.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Height from 7 gaps of 5 cm = 7 × 5 = 35 cm.\nStep 2: Height from 6 grill bars of 2 cm = 6 × 2 = 12 cm.\nStep 3: Height from 2 borders of 3 cm = 2 × 3 = 6 cm.\nStep 4: Total height expression = 7 × 5 + 6 × 2 + 2 × 3 = 35 + 12 + 6 = 53 cm.\nAnswer: 7 × 5 + 6 × 2 + 2 × 3 = 53 cm.",
                'options' => [
                    ['7 × 5 + 6 × 2 + 2 × 3 = 53 cm', true],
                    ['6 × 5 + 7 × 2 + 2 × 3 = 50 cm', false],
                    ['7 × 5 + 6 × 2 + 3 = 50 cm', false],
                    ['5 × 5 + 6 × 2 + 2 × 3 = 43 cm', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Arithmetic Expressions, Board Set-1',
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
