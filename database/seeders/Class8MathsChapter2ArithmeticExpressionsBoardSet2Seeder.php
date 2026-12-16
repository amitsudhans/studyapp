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

class Class8MathsChapter2ArithmeticExpressionsBoardSet2Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 2 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 8 -> Mathematics -> Chapter 2: Arithmetic Expressions.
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
                'name' => '[Board S2] Which symbol correctly compares: 13 − 2 ____ 4 × 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Evaluate the left-hand side: 13 − 2 = 11.\nStep 2: Evaluate the right-hand side: 4 × 3 = 12.\nStep 3: Since 11 < 12, use '<'.\nAnswer: <.",
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['≥', false],
                ],
            ],
            [
                'name' => '[Board S2] Fill in the blank: 34 − ____ = 25',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: We need a number that, when subtracted from 34, gives 25.\nStep 2: Subtract 25 from 34: 34 − 25 = 9.\nAnswer: 9.",
                'options' => [
                    ['9', true],
                    ['8', false],
                    ['11', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S2] Which symbol correctly compares: 124 + 245 ____ 129 + 245?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Both expressions add 245.\nStep 2: Compare the remaining numbers: 124 < 129.\nStep 3: Therefore, 124 + 245 < 129 + 245.\nAnswer: <.",
                'options' => [
                    ['<', true],
                    ['>', false],
                    ['=', false],
                    ['≥', false],
                ],
            ],
            [
                'name' => '[Board S2] What are the terms of the expression −18 − 3?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Convert subtraction into addition of the additive inverse: −18 − 3 = (−18) + (−3).\nStep 2: The parts separated by '+' are −18 and −3.\nAnswer: −18 and −3.",
                'options' => [
                    ['−18 and −3', true],
                    ['18 and 3', false],
                    ['−18 and 3', false],
                    ['18 and −3', false],
                ],
            ],
            [
                'name' => '[Board S2] Madhu’s drone goes 6 m up and then 4 m down from a terrace. Which expression shows its final height as a sum of terms?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Going 6 m up is +6.\nStep 2: Going 4 m down is −4.\nStep 3: As a sum of terms: 6 + (−4) = 2 m.\nAnswer: 6 + (−4).",
                'options' => [
                    ['6 + (−4)', true],
                    ['6 + 4', false],
                    ['−6 + 4', false],
                    ['6 × (−4)', false],
                ],
            ],
            [
                'name' => '[Board S2] Which property states that "grouping terms differently in addition does not change the sum"?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: (Term 1 + Term 2) + Term 3 = Term 1 + (Term 2 + Term 3).\nStep 2: This is the associative property of addition.\nAnswer: Associative property of addition.",
                'options' => [
                    ['Associative property of addition', true],
                    ['Commutative property of addition', false],
                    ['Distributive property', false],
                    ['Inverse property', false],
                ],
            ],
            [
                'name' => '[Board S2] In 6 × 5 + 3, how many terms are there?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Terms are separated by '+' signs (not inside multiplications).\nStep 2: Here the '+' separates (6 × 5) and 3.\nStep 3: Therefore, there are 2 terms.\nAnswer: 2.",
                'options' => [
                    ['2', true],
                    ['3', false],
                    ['1', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate: 28 − 7 + 8',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write as a sum of terms: 28 + (−7) + 8.\nStep 2: Add 28 and 8 first: 28 + 8 = 36.\nStep 3: Add −7: 36 − 7 = 29.\nAnswer: 29.",
                'options' => [
                    ['29', true],
                    ['13', false],
                    ['27', false],
                    ['43', false],
                ],
            ],
            [
                'name' => '[Board S2] Evaluate: 40 − 10 + 10 + 10',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write as a sum of terms: 40 + (−10) + 10 + 10.\nStep 2: Notice (−10) + 10 = 0.\nStep 3: Remaining sum = 40 + 10 = 50.\nAnswer: 50.",
                'options' => [
                    ['50', true],
                    ['10', false],
                    ['30', false],
                    ['70', false],
                ],
            ],
            [
                'name' => '[Board S2] What is 28 + (35 − 10) when written without brackets?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The brackets are preceded by a '+' sign.\nStep 2: Removing brackets after a '+' sign keeps all signs inside unchanged.\nStep 3: 28 + (35 − 10) = 28 + 35 − 10 (= 53).\nAnswer: 28 + 35 − 10.",
                'options' => [
                    ['28 + 35 − 10', true],
                    ['28 + 35 + 10', false],
                    ['28 − 35 − 10', false],
                    ['28 − 35 + 10', false],
                ],
            ],
            [
                'name' => '[Board S2] Given 53 + (−16) = 37, what is 53 + (−15)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Compare −15 with −16: −15 is 1 MORE than −16.\nStep 2: Since 53 stays the same and the second term increases by 1, the sum increases by 1.\nStep 3: 37 + 1 = 38.\nAnswer: 38.",
                'options' => [
                    ['38', true],
                    ['36', false],
                    ['37', false],
                    ['39', false],
                ],
            ],
            [
                'name' => '[Board S2] Remove the brackets from 14 − (−12 − 10).',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: The brackets are preceded by a minus (−) sign.\nStep 2: Removing the brackets changes the sign of every term inside: −12 becomes +12 and −10 becomes +10.\nStep 3: Result: 14 + 12 + 10.\nAnswer: 14 + 12 + 10.",
                'options' => [
                    ['14 + 12 + 10', true],
                    ['14 − 12 − 10', false],
                    ['14 + 12 − 10', false],
                    ['14 − 12 + 10', false],
                ],
            ],
            [
                'name' => '[Board S2] Which expression is equal to 73 − 14 + 1?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Rewrite 73 − 14 + 1 by factoring out a minus sign from (−14 + 1): 73 − (14 − 1).\nStep 2: Verify by removing brackets: 73 − (14 − 1) = 73 − 14 + 1.\nAnswer: 73 − (14 − 1).",
                'options' => [
                    ['73 − (14 − 1)', true],
                    ['73 − (14 + 1)', false],
                    ['73 + (−14 − 1)', false],
                    ['73 + (14 − 1)', false],
                ],
            ],
            [
                'name' => '[Board S2] Whenever Jasoda has to subtract 9 from a number (like 36 − 9), she subtracts 10 and adds 1 (26 + 1 = 27). Why does this always work?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Write 9 as (10 − 1).\nStep 2: Subtracting 9 means − (10 − 1) = −10 + 1.\nStep 3: Thus, subtracting 10 and adding 1 always equals subtracting 9.\nAnswer: Because −(10 − 1) = −10 + 1.",
                'options' => [
                    ['Because −(10 − 1) = −10 + 1', true],
                    ['Because −(10 + 1) = −10 + 1', false],
                    ['Because 10 − 1 = 11', false],
                    ['It only works for 36', false],
                ],
            ],
            [
                'name' => '[Board S2] Fill in the blank: 3 × (____ + ____) = 3 × 5 + 3 × 2',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Use the distributive property: a × (b + c) = a × b + a × c.\nStep 2: Here a = 3, b = 5, and c = 2.\nStep 3: So the missing numbers are 5 and 2.\nAnswer: 5 and 2.",
                'options' => [
                    ['5 and 2', true],
                    ['3 and 5', false],
                    ['3 and 2', false],
                    ['15 and 6', false],
                ],
            ],
            [
                'name' => '[Board S2] Fill in the blank: (____ − ____) × ____ = 17 × 7 − 9 × 7',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Both terms on the RHS are multiplied by 7, so 7 is the common factor outside the bracket.\nStep 2: The remaining numbers 17 and 9 go inside: (17 − 9) × 7.\nAnswer: (17 − 9) × 7.",
                'options' => [
                    ['(17 − 9) × 7', true],
                    ['(17 − 7) × 9', false],
                    ['(7 − 9) × 17', false],
                    ['(17 + 9) × 7', false],
                ],
            ],
            [
                'name' => '[Board S2] Compare without evaluating: (8 − 3) × 29 ____ (3 − 8) × 29',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: On the LHS, 8 − 3 = +5 (positive), so (+5) × 29 is positive.\nStep 2: On the RHS, 3 − 8 = −5 (negative), so (−5) × 29 is negative.\nStep 3: Any positive number is greater than any negative number.\nAnswer: >.",
                'options' => [
                    ['>', true],
                    ['<', false],
                    ['=', false],
                    ['≤', false],
                ],
            ],
            [
                'name' => '[Board S2] What is the value of 1 − 1 + 1 − 1 + 1 − 1 + 1 − 1 + 1 − 1 (five pairs of 1 − 1)?',
                'description' => $secA,
                'marks' => 1,
                'solution' => "Step 1: Group into pairs: (1 − 1) + (1 − 1) + (1 − 1) + (1 − 1) + (1 − 1).\nStep 2: Each pair equals 0.\nStep 3: 0 + 0 + 0 + 0 + 0 = 0.\nAnswer: 0.",
                'options' => [
                    ['0', true],
                    ['1', false],
                    ['−1', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): 5 × (4 + 3) = (3 + 4) × 5. Reason (R): Addition and multiplication are both commutative.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): 5 × (4 + 3) = 5 × 7 = 35, and (3 + 4) × 5 = 7 × 5 = 35. So A is true.\nStep 2: Check Reason (R): Commutativity of addition swaps 4 + 3 to 3 + 4, and commutativity of multiplication swaps 5 × (3 + 4) to (3 + 4) × 5. So R is true and explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
            ],
            [
                'name' => '[Board S2] Assertion (A): Wearing socks and then shoes gives the same result as wearing shoes and then socks. Reason (R): Not all everyday actions are commutative.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'solution' => "Step 1: Check Assertion (A): Wearing shoes first and then socks over them is uncomfortable and completely different from socks then shoes. So A is false.\nStep 2: Check Reason (R): Indeed, some actions (like socks and shoes) depend on order, so not all actions are commutative. Thus R is true.\nAnswer: A is false, but R is true.",
                'options' => [
                    ['A is false, but R is true.', true],
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                ],
            ],

            // Section B: 5 Very Short Answer Questions (2 Marks each = 10 Marks)
            [
                'name' => '[Board S2] Write the terms of (a) 4 + 15 − 9 and (b) 28 + 19 − 8, and find the value of each.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), 4 + 15 − 9 = 4 + 15 + (−9), so terms are 4, 15, −9; value = 19 − 9 = 10.\nStep 2: For (b), 28 + 19 − 8 = 28 + 19 + (−8), so terms are 28, 19, −8; value = 47 − 8 = 39.\nAnswer: (a) 10, (b) 39.",
                'options' => [
                    ['(a) 10, (b) 39', true],
                    ['(a) 28, (b) 55', false],
                    ['(a) 10, (b) 37', false],
                    ['(a) 12, (b) 39', false],
                ],
            ],
            [
                'name' => '[Board S2] Four friends ordered 4 dosas at ₹23 each and tipped ₹5. If the number of friends increases to 7 (with 1 dosa each and the same ₹5 tip), write the expression and find the total bill.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: Cost of 7 dosas at ₹23 each = 7 × 23 = ₹161.\nStep 2: Add the ₹5 tip: 7 × 23 + 5 = 161 + 5 = ₹166.\nAnswer: 7 × 23 + 5 = ₹166.",
                'options' => [
                    ['7 × 23 + 5 = ₹166', true],
                    ['7 × (23 + 5) = ₹196', false],
                    ['4 × 23 + 5 = ₹97', false],
                    ['7 × 23 − 5 = ₹156', false],
                ],
            ],
            [
                'name' => '[Board S2] Given −87 + (−16) = −103, use reasoning (without direct addition) to find −88 + (−15) and −86 + (−18).',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For −88 + (−15): −88 is 1 less than −87 (−1) and −15 is 1 more than −16 (+1). Net change = 0, so the sum stays −103.\nStep 2: For −86 + (−18): −86 is 1 more than −87 (+1) and −18 is 2 less than −16 (−2). Net change = −1, so −103 − 1 = −104.\nAnswer: −103 and −104.",
                'options' => [
                    ['−103 and −104', true],
                    ['−102 and −104', false],
                    ['−103 and −102', false],
                    ['−105 and −104', false],
                ],
            ],
            [
                'name' => '[Board S2] Remove the brackets and simplify: (a) 14 − (12 + 10), and (b) 14 − (12 − 10).',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), 14 − (12 + 10) = 14 − 12 − 10 = −8.\nStep 2: For (b), 14 − (12 − 10) = 14 − 12 + 10 = 12.\nAnswer: (a) −8, (b) 12.",
                'options' => [
                    ['(a) −8, (b) 12', true],
                    ['(a) 12, (b) −8', false],
                    ['(a) −8, (b) −8', false],
                    ['(a) 16, (b) 12', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the values of: (a) 89 + 21 − 10, and (b) 4 × 9 + 2 × 6.',
                'description' => $secB,
                'marks' => 2,
                'solution' => "Step 1: For (a), 89 + 21 = 110; 110 − 10 = 100.\nStep 2: For (b), evaluate the two multiplication terms: 4 × 9 = 36 and 2 × 6 = 12.\nStep 3: Add: 36 + 12 = 48.\nAnswer: (a) 100, (b) 48.",
                'options' => [
                    ['(a) 100, (b) 48', true],
                    ['(a) 100, (b) 456', false],
                    ['(a) 120, (b) 48', false],
                    ['(a) 100, (b) 36', false],
                ],
            ],

            // Section C: 6 Short Answer Questions (3 Marks each = 18 Marks)
            [
                'name' => '[Board S2] Compare without evaluating: (a) 213 − 77 ____ 214 − 76, (b) 15 + 9 × 18 ____ (15 + 9) × 18, (c) (34 − 28) × 42 ____ 34 × 42 − 28 × 42.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), 213 < 214 and we subtract MORE on the LHS (77 > 76), so 213 − 77 < 214 − 76.\nStep 2: For (b), LHS is 15 + 9×18 whereas RHS is 15×18 + 9×18; since 15 < 15×18, LHS < RHS.\nStep 3: For (c), by the distributive property, (34 − 28) × 42 = 34 × 42 − 28 × 42, so LHS = RHS.\nAnswer: (a) <, (b) <, (c) =.",
                'options' => [
                    ['(a) <, (b) <, (c) =', true],
                    ['(a) >, (b) <, (c) =', false],
                    ['(a) <, (b) >, (c) =', false],
                    ['(a) =, (b) <, (c) =', false],
                ],
            ],
            [
                'name' => '[Board S2] Lhamo and Norbu each ordered a vegetable cutlet (₹43) and a rasgulla (₹24). If a third friend Sangmu joins them and orders the same items, write the total cost using brackets and find the amount.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Cost for 1 person = 43 + 24 = ₹67.\nStep 2: For 3 people (Lhamo, Norbu, and Sangmu), expression = 3 × (43 + 24).\nStep 3: Evaluate: 3 × 67 = ₹201.\nAnswer: 3 × (43 + 24) = ₹201.",
                'options' => [
                    ['3 × (43 + 24) = ₹201', true],
                    ['3 × 43 + 24 = ₹153', false],
                    ['2 × (43 + 24) = ₹134', false],
                    ['3 × (43 − 24) = ₹57', false],
                ],
            ],
            [
                'name' => '[Board S2] Identify which expressions are equal to 93 + 37 × 44 + 76 without computing: (i) 37 + 93 × 44 + 76, (ii) 93 + 37 × 76 + 44, (iii) (93 + 37) × (44 + 76), (iv) 37 × 44 + 93 + 76.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Identify the three terms of 93 + 37 × 44 + 76: they are 93, (37 × 44), and 76.\nStep 2: Check each option:\n- (i) has term 93 × 44 (different)\n- (ii) has term 37 × 76 (different)\n- (iii) multiplies sums (different)\n- (iv) has terms (37 × 44), 93, and 76 — exact same terms in a different order!\nAnswer: Only (iv).",
                'options' => [
                    ['Only (iv)', true],
                    ['(i) and (iv)', false],
                    ['(ii) and (iv)', false],
                    ['(iii) and (iv)', false],
                ],
            ],
            [
                'name' => '[Board S2] Compare the pairs using reasoning: (a) 83 × 42 − 18 ____ 83 × 40 − 18, (b) 145 − 17 × 8 ____ 145 − 17 × 6, (c) (16 − 11) × 12 ____ −11 × 12 + 16 × 12.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: For (a), 83 × 42 > 83 × 40 and both subtract 18, so LHS > RHS.\nStep 2: For (b), both start at 145, but LHS subtracts 17 × 8 (larger) while RHS subtracts 17 × 6 (smaller), so LHS < RHS.\nStep 3: For (c), by distributivity (16 − 11) × 12 = 16 × 12 − 11 × 12 = −11 × 12 + 16 × 12, so LHS = RHS.\nAnswer: (a) >, (b) <, (c) =.",
                'options' => [
                    ['(a) >, (b) <, (c) =', true],
                    ['(a) <, (b) >, (c) =', false],
                    ['(a) >, (b) >, (c) =', false],
                    ['(a) >, (b) <, (c) >', false],
                ],
            ],
            [
                'name' => '[Board S2] Using the numbers 2, 3, and 5 with + and − (and brackets if needed), which of the following values can be obtained: −4, 10, 4, −6?',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: 3 − 2 − 5 = −4.\nStep 2: 5 + 2 + 3 = 10.\nStep 3: 5 + 2 − 3 = 4.\nStep 4: 2 − (3 + 5) = 2 − 8 = −6.\nStep 5: All four values (−4, 10, 4, −6) can be obtained!\nAnswer: All four (−4, 10, 4, and −6).",
                'options' => [
                    ['All four (−4, 10, 4, and −6)', true],
                    ['Only 10 and 4', false],
                    ['Only −4, 10, and 4', false],
                    ['Only 4 and −6', false],
                ],
            ],
            [
                'name' => '[Board S2] Kannan has to pay ₹432 using coins of ₹1 and ₹5, and notes of ₹10, ₹20, ₹50, and ₹100. Verify that both 4×100 + 1×20 + 1×10 + 2×1 and 8×50 + 1×10 + 4×5 + 2×1 equal ₹432, and state how many terms each expression has.',
                'description' => $secC,
                'marks' => 3,
                'solution' => "Step 1: Way 1 = 400 + 20 + 10 + 2 = 432; it has 4 terms (4×100, 1×20, 1×10, 2×1).\nStep 2: Way 2 = 400 + 10 + 20 + 2 = 432; it also has 4 terms (8×50, 1×10, 4×5, 2×1).\nAnswer: Both equal ₹432 and each has 4 terms.",
                'options' => [
                    ['Both equal ₹432 and each has 4 terms', true],
                    ['Both equal ₹432 and each has 8 terms', false],
                    ['Only Way 1 equals ₹432', false],
                    ['Way 1 has 4 terms and Way 2 has 3 terms', false],
                ],
            ],

            // Section D: 4 Long Answer Questions (5 Marks each = 20 Marks)
            [
                'name' => '[Board S2] Rahim supplies 9 kg of mangoes each day and Shyam supplies 11 kg each day to the Begur market, which operates all 7 days of the week. Write an expression for the total mangoes supplied in a week and find its value.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Mangoes supplied per day together = 9 + 11 = 20 kg.\nStep 2: Number of days in a week = 7.\nStep 3: Expression using brackets = 7 × (9 + 11) (or 7 × 9 + 7 × 11).\nStep 4: Evaluate: 7 × 20 = 140 kg.\nAnswer: 7 × (9 + 11) = 140 kg.",
                'options' => [
                    ['7 × (9 + 11) = 140 kg', true],
                    ['7 × 9 + 11 = 74 kg', false],
                    ['9 × (7 + 11) = 162 kg', false],
                    ['7 × (11 − 9) = 14 kg', false],
                ],
            ],
            [
                'name' => '[Board S2] Melvin reads a two-page story every day except on Tuesdays and Saturdays. How many stories does he complete in 8 weeks, and which two expressions describe the total number of stories?',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: There are 7 days in a week. Melvin skips 2 days (Tuesday and Saturday), so he reads on 7 − 2 = 5 days per week.\nStep 2: In 8 weeks, total stories = (7 − 2) × 8 = 5 × 8 = 40 stories.\nStep 3: By the distributive property, (7 − 2) × 8 = 7 × 8 − 2 × 8 = 56 − 16 = 40 stories.\nAnswer: 40 stories; expressions (7 − 2) × 8 and 7 × 8 − 2 × 8.",
                'options' => [
                    ['40 stories; (7 − 2) × 8 and 7 × 8 − 2 × 8', true],
                    ['80 stories; 5 × 2 × 8 and 7 × 2 × 8', false],
                    ['56 stories; 8 × 7 and 7 × 5 − 2', false],
                    ['16 stories; (7 − 5) × 8 and 7 × 8 − 2 × 8', false],
                ],
            ],
            [
                'name' => '[Board S2] Find the sum of the numbers in a 3×3 grid having five 4s (at corners and centre) and four 8s (at edge midpoints) in two different ways.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Way 1 (count by number value): there are five 4s and four 8s.\nStep 2: Expression: (5 × 4) + (4 × 8) = 20 + 32 = 52.\nStep 3: Way 2 (add row by row): top and bottom rows are each (4 + 8 + 4) = 16, and middle row is (8 + 4 + 8) = 20.\nStep 4: Expression: 2 × (4 + 8 + 4) + (8 + 4 + 8) = 32 + 20 = 52.\nAnswer: 52.",
                'options' => [
                    ['52', true],
                    ['48', false],
                    ['56', false],
                    ['60', false],
                ],
            ],
            [
                'name' => '[Board S2] Using four 4s along with +, −, ×, ÷ and brackets, verify which expressions give values 1, 2, 15, and 20.',
                'description' => $secD,
                'marks' => 5,
                'solution' => "Step 1: Check 1 = (4 + 4) ÷ (4 + 4) = 8 ÷ 8 = 1.\nStep 2: Check 2 = (4 ÷ 4) + (4 ÷ 4) = 1 + 1 = 2.\nStep 3: Check 15 = 4 × 4 − (4 ÷ 4) = 16 − 1 = 15.\nStep 4: Check 20 = 4 × (4 + 4 ÷ 4) = 4 × 5 = 20.\nStep 5: All four expressions use four 4s and evaluate accurately!\nAnswer: (4+4)÷(4+4)=1, (4÷4)+(4÷4)=2, 4×4−(4÷4)=15, 4×(4+4÷4)=20.",
                'options' => [
                    ['(4+4)÷(4+4)=1, (4÷4)+(4÷4)=2, 4×4−(4÷4)=15, 4×(4+4÷4)=20', true],
                    ['4×4+4+4=20, 4÷4+4=2, 4×4−4=15, 4−4+4=1', false],
                    ['(4+4)÷4=1, 4+4÷4=2, 4×4+4=15, 4×4+4=20', false],
                    ['4×4÷4÷4=2, 4+4+4+4=15, 4×4−4=1, 4×4+4=20', false],
                ],
            ],

            // Section E: 3 Case Study-Based Questions (4 Marks each = 12 Marks)
            [
                'name' => '[Board S2] Case Study — Fire in the Mountain Game: 33 students are playing "Fire in the mountain". When the teacher calls out 5, Ruby writes 6 × 5 + 3. What would Ruby write if the teacher called out (a) 4, and (b) 7?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Total students playing = 33.\nStep 2: If group size is 4: 33 = 8 × 4 + 1 (8 groups of 4, and 1 student left out).\nStep 3: If group size is 7: 33 = 4 × 7 + 5 (4 groups of 7, and 5 students left out).\nAnswer: (a) 8 × 4 + 1, (b) 4 × 7 + 5.",
                'options' => [
                    ['(a) 8 × 4 + 1, (b) 4 × 7 + 5', true],
                    ['(a) 7 × 4 + 5, (b) 5 × 7 − 2', false],
                    ['(a) 8 × 4 + 2, (b) 4 × 7 + 4', false],
                    ['(a) 9 × 4 − 3, (b) 5 × 7 − 2', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study — 4×4 Number Grid: A 4×4 grid has eight 5s (at corners and centre 2×2) and eight 6s (at the remaining border positions). Write two equivalent expressions for the sum of all 16 numbers and find the total.',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Way 1 (count 5s and 6s separately): (8 × 5) + (8 × 6) = 40 + 48 = 88.\nStep 2: Way 2 (use the distributive property): 8 × (5 + 6) = 8 × 11 = 88.\nAnswer: (8 × 5) + (8 × 6) = 8 × (5 + 6) = 88.",
                'options' => [
                    ['(8 × 5) + (8 × 6) = 8 × (5 + 6) = 88', true],
                    ['(6 × 5) + (10 × 6) = 90', false],
                    ['(8 × 5) + (6 × 6) = 76', false],
                    ['4 × (5 + 6) = 44', false],
                ],
            ],
            [
                'name' => '[Board S2] Case Study — Subtraction Shortcut Strategy: Jasoda subtracts 9 by subtracting 10 and adding 1. Using a similar strategy, how can you compute 55 − 8 mentally?',
                'description' => $secE,
                'marks' => 4,
                'solution' => "Step 1: Write 8 as (10 − 2).\nStep 2: Subtracting 8 is the same as subtracting 10 and adding 2: 55 − 8 = 55 − (10 − 2) = 55 − 10 + 2.\nStep 3: Evaluate: 45 + 2 = 47.\nAnswer: Subtract 10 and add 2: 55 − 10 + 2 = 47.",
                'options' => [
                    ['Subtract 10 and add 2: 55 − 10 + 2 = 47', true],
                    ['Subtract 10 and subtract 2: 55 − 10 − 2 = 43', false],
                    ['Subtract 10 and add 1: 55 − 10 + 1 = 46', false],
                    ['Add 10 and subtract 2: 55 + 10 − 2 = 63', false],
                ],
            ],
        ];

        $this->seedExam(
            $admin,
            $syllabus,
            $standard,
            $subject,
            $chapter,
            'Arithmetic Expressions, Board Set-2',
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
