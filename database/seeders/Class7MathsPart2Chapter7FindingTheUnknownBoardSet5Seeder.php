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

class Class7MathsPart2Chapter7FindingTheUnknownBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. Solve: 8x − 12 = 20.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['1', false],
                    ['8', false],
                    ['32', false],
                ],
                'solution' => "Step 1: Add 12: 8x = 32.\nStep 2: Divide by 8: x = 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S5] Q2. Solve: (n / 7) = −3.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−21', true],
                    ['21', false],
                    ['−10', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Multiply both sides by 7: n = −3 × 7 = −21.\nAnswer: −21",
            ],
            [
                'name' => '[Board S5] Q3. If 6x + 5 = 4x + 19, what is x?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['12', false],
                    ['2.4', false],
                    ['14', false],
                ],
                'solution' => "Step 1: 6x − 4x = 19 − 5 -> 2x = 14 -> x = 7.\nAnswer: 7",
            ],
            [
                'name' => '[Board S5] Q4. What is the process of finding the value of the letter-number that makes LHS = RHS called?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Solving the equation', true],
                    ['Bisecting the equation', false],
                    ['Tiling the equation', false],
                    ['Estimating the range', false],
                ],
                'solution' => "Step 1: Finding the value(s) of the unknown for which LHS = RHS is called solving the equation.\nAnswer: Solving the equation",
            ],
            [
                'name' => '[Board S5] Q5. If a = 4, which of the following equations is satisfied?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3a − 5 = 7', true],
                    ['2a + 1 = 10', false],
                    ['5a − 4 = 12', false],
                    ['a/2 + 3 = 6', false],
                ],
                'solution' => "Step 1: Substitute a = 4 into 3a − 5 = 7: 3(4) − 5 = 12 − 5 = 7.\nAnswer: 3a − 5 = 7",
            ],
            [
                'name' => '[Board S5] Q6. In ancient India, besides yā (yāvat-tāvat), which symbols were used for additional unknowns?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['First letters of colour names like kā (kālaka), nī (nīlaka), pī, lo', true],
                    ['Greek letters α, β, γ', false],
                    ['Roman numerals I, V, X', false],
                    ['Only geometric shapes', false],
                ],
                'solution' => "Step 1: Symbols like kā (kālaka = black) and nī (nīlaka = blue) were derived from colour names.\nAnswer: First letters of colour names like kā (kālaka), nī (nīlaka), pī, lo",
            ],
            [
                'name' => '[Board S5] Q7. Which Indian mathematician first proposed a systematic method for solving single-unknown equations in 499 CE (later outlined by Brahmagupta in 628 CE)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Aryabhata', true],
                    ['Bhāskarācārya', false],
                    ['Gaṇeṣa', false],
                    ['Al-Khwarizmi', false],
                ],
                'solution' => "Step 1: As noted on page 21, Aryabhata (499 CE) first proposed the systematic method later outlined by Brahmagupta (628 CE).\nAnswer: Aryabhata",
            ],
            [
                'name' => '[Board S5] Q8. Solve: 4(p − 3) = 20.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['2', false],
                    ['5.75', false],
                    ['11', false],
                ],
                'solution' => "Step 1: Divide by 4: p − 3 = 5.\nStep 2: Add 3: p = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S5] Q9. If 2x − 1 = 9, what is the value of 6x − 3?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['27', true],
                    ['18', false],
                    ['30', false],
                    ['24', false],
                ],
                'solution' => "Step 1: Notice 6x − 3 = 3(2x − 1).\nStep 2: Multiply both sides by 3: 3 × 9 = 27.\nAnswer: 27",
            ],
            [
                'name' => '[Board S5] Q10. A number multiplied by 7 and decreased by 9 gives 40. What is the number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['4.43', false],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 7x − 9 = 40 -> 7x = 49 -> x = 7.\nAnswer: 7",
            ],
            [
                'name' => '[Board S5] Q11. Solve: 18 − 2t = 6.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['12', false],
                    ['−6', false],
                    ['3', false],
                ],
                'solution' => "Step 1: 2t = 18 − 6 = 12 -> t = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S5] Q12. A balanced scale has 2 identical bags on the left and 1 bag + 9 kg on the right. What is the weight of 1 bag?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 kg', true],
                    ['4.5 kg', false],
                    ['3 kg', false],
                    ['18 kg', false],
                ],
                'solution' => "Step 1: 2b = b + 9 -> b = 9 kg.\nAnswer: 9 kg",
            ],
            [
                'name' => '[Board S5] Q13. In the matchstick sequence 2n + 1, how many sticks are needed for the 30th arrangement?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['61', true],
                    ['60', false],
                    ['59', false],
                    ['31', false],
                ],
                'solution' => "Step 1: 2(30) + 1 = 60 + 1 = 61 sticks.\nAnswer: 61",
            ],
            [
                'name' => '[Board S5] Q14. Solve: 3(y + 1) = 2(y + 5).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['13', false],
                    ['4', false],
                    ['−7', false],
                ],
                'solution' => "Step 1: 3y + 3 = 2y + 10 -> y = 7.\nAnswer: 7",
            ],
            [
                'name' => '[Board S5] Q15. If half of a number is 4 more than one-third of the same number, what is the number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['18', false],
                    ['36', false],
                ],
                'solution' => "Step 1: x/2 = x/3 + 4 -> x/2 − x/3 = 4.\nStep 2: x/6 = 4 -> x = 24.\nAnswer: 24",
            ],
            [
                'name' => '[Board S5] Q16. What is the solution to x + 10 = x + 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Every number is a solution (infinitely many solutions)', true],
                    ['No solution', false],
                    ['Only x = 10', false],
                    ['Only x = 0', false],
                ],
                'solution' => "Step 1: LHS and RHS are identical expressions, so x + 10 = x + 10 holds true for every number x.\nAnswer: Every number is a solution (infinitely many solutions)",
            ],
            [
                'name' => '[Board S5] Q17. Solve: −5x = 35.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−7', true],
                    ['7', false],
                    ['−30', false],
                    ['40', false],
                ],
                'solution' => "Step 1: x = 35 ÷ (−5) = −7.\nAnswer: −7",
            ],
            [
                'name' => '[Board S5] Q18. Why does algebra (Bījagaṇita) help us justify claims like "the sum of two odd numbers is always even"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because letter symbols let us generalise patterns for all numbers at once.', true],
                    ['Because we can test 2 or 3 examples only.', false],
                    ['Because odd numbers cannot be added.', false],
                    ['Because algebra only uses even numbers.', false],
                ],
                'solution' => "Step 1: Using letter symbols (e.g., (2a + 1) + (2b + 1) = 2(a + b + 1)) proves the claim for ALL odd numbers.\nAnswer: Because letter symbols let us generalise patterns for all numbers at once.",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): Checking your solution by substituting the value back into LHS and RHS confirms whether the answer is correct. Reason (R): A value is a solution to an equation if and only if it makes LHS = RHS.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Substitution verifies directly whether LHS equals RHS.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): In solving 3x + 4 = 2x + 8 using Brahmagupta’s formula, A = 3, B = 4, C = 2, D = 8 gives x = 4. Reason (R): x = (D − B)/(A − C) = (8 − 4)/(3 − 2) = 4/1 = 4.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Check 3(4) + 4 = 16 and 2(4) + 8 = 16.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Solve: 9x − 7 = 5x + 13, and check your answer.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['x = 5', true],
                    ['x = 1.5', false],
                    ['x = 4', false],
                    ['x = 6', false],
                ],
                'solution' => "Step 1: Subtract 5x: 4x − 7 = 13.\nStep 2: Add 7: 4x = 20 -> x = 5.\nStep 3: Check: LHS = 45 − 7 = 38; RHS = 25 + 13 = 38.\nAnswer: x = 5",
            ],
            [
                'name' => '[Board S5] Q22. Frame an equation that has no solution and explain why it has no solution.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['For example, x + 4 = x + 5; subtracting x gives 4 = 5, which is impossible.', true],
                    ['For example, 2x = 10; subtracting 2 gives x = 8.', false],
                    ['For example, 5s = 3s; subtracting 3s gives s = 0.', false],
                    ['For example, x + 1 = 1 + x; it has no solution.', false],
                ],
                'solution' => "Step 1: Take any number x: 4 more than x (x + 4) can never equal 5 more than x (x + 5).\nStep 2: Subtracting x from both sides gives 4 = 5 (false), so no value of x satisfies it.\nAnswer: x + 4 = x + 5 has no solution because 4 ≠ 5.",
            ],
            [
                'name' => '[Board S5] Q23. Solve: (3m − 2)/4 = 7.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['m = 10', true],
                    ['m = 8.67', false],
                    ['m = 26/3', false],
                    ['m = 9', false],
                ],
                'solution' => "Step 1: Multiply both sides by 4: 3m − 2 = 28.\nStep 2: Add 2: 3m = 30 -> m = 10.\nAnswer: m = 10",
            ],
            [
                'name' => '[Board S5] Q24. A chocolate costs ₹12 more than a candy. If 3 chocolates and 5 candies cost ₹100, frame an equation and find the cost of one candy.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['3(c + 12) + 5c = 100; candy = ₹8', true],
                    ['3c + 5(c + 12) = 100; candy = ₹5', false],
                    ['8c + 12 = 100; candy = ₹11', false],
                    ['3c + 5c = 100; candy = ₹12.50', false],
                ],
                'solution' => "Step 1: Let candy cost ₹c, so chocolate costs ₹(c + 12).\nStep 2: 3(c + 12) + 5c = 100 -> 8c + 36 = 100.\nStep 3: 8c = 64 -> c = ₹8.\nAnswer: 3(c + 12) + 5c = 100; candy = ₹8",
            ],
            [
                'name' => '[Board S5] Q25. Solve using Brahmagupta’s formula: 12x + 7 = 7x + 42.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['x = 7', true],
                    ['x = 5', false],
                    ['x = 9.8', false],
                    ['x = −7', false],
                ],
                'solution' => "Step 1: A = 12, B = 7, C = 7, D = 42.\nStep 2: x = (42 − 7) / (12 − 7) = 35 / 5 = 7.\nAnswer: x = 7",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Solve: 5(2x − 3) − 3(3x − 7) = 5, and verify your answer.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['x = −1 (Check: 5(−5) − 3(−10) = −25 + 30 = 5)', true],
                    ['x = 1', false],
                    ['x = −11', false],
                    ['x = 11', false],
                ],
                'solution' => "Step 1: Expand: 10x − 15 − 9x + 21 = 5 -> x + 6 = 5.\nStep 2: Subtract 6: x = −1.\nStep 3: Check: 5(−2 − 3) − 3(−3 − 7) = −25 + 30 = 5.\nAnswer: x = −1",
            ],
            [
                'name' => '[Board S5] Q27. Two numbers are in the ratio 3 : 5 (i.e., 3x and 5x). If their sum is 96, find the two numbers.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['36 and 60', true],
                    ['32 and 64', false],
                    ['40 and 56', false],
                    ['30 and 66', false],
                ],
                'solution' => "Step 1: Let the numbers be 3x and 5x.\nStep 2: 3x + 5x = 96 -> 8x = 96 -> x = 12.\nStep 3: Numbers are 3 × 12 = 36 and 5 × 12 = 60.\nAnswer: 36 and 60",
            ],
            [
                'name' => '[Board S5] Q28. A rectangle has length (2x + 5) cm and breadth (x + 1) cm. If its perimeter is 48 cm, find x and the dimensions of the rectangle.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['x = 6; Length = 17 cm, Breadth = 7 cm', true],
                    ['x = 7; Length = 19 cm, Breadth = 8 cm', false],
                    ['x = 5; Length = 15 cm, Breadth = 6 cm', false],
                    ['x = 14; Length = 33 cm, Breadth = 15 cm', false],
                ],
                'solution' => "Step 1: Perimeter = 2[(2x + 5) + (x + 1)] = 48 -> 2(3x + 6) = 48.\nStep 2: 3x + 6 = 24 -> 3x = 18 -> x = 6.\nStep 3: Length = 2(6) + 5 = 17 cm; Breadth = 6 + 1 = 7 cm.\nAnswer: x = 6; Length = 17 cm, Breadth = 7 cm",
            ],
            [
                'name' => '[Board S5] Q29. A shopkeeper has 4000 g of flour in one bag + 4 small packets on the left pan, and 1000 g + 10 small packets on the right pan. If the scale is balanced, find the weight of 1 small packet.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['500 g', true],
                    ['300 g', false],
                    ['750 g', false],
                    ['250 g', false],
                ],
                'solution' => "Step 1: 4000 + 4p = 1000 + 10p.\nStep 2: 4000 − 1000 = 10p − 4p -> 3000 = 6p.\nStep 3: p = 3000 ÷ 6 = 500 g.\nAnswer: 500 g",
            ],
            [
                'name' => '[Board S5] Q30. Identify and correct the mistake in: 6(x − 2) = 18 → 6x − 2 = 18 → 6x = 20 → x = 10/3.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6 must multiply −2 as well (6x − 12 = 18). Correct solution: 6x = 30 -> x = 5.', true],
                    ['6x = 16 -> x = 8/3.', false],
                    ['x = 10/3 is correct.', false],
                    ['x = 3.', false],
                ],
                'solution' => "Step 1: Expanding 6(x − 2) gives 6x − 12, not 6x − 2.\nStep 2: Correct steps: 6x − 12 = 18 -> 6x = 30 -> x = 5 (or divide both sides by 6 first: x − 2 = 3 -> x = 5).\nAnswer: x = 5.",
            ],
            [
                'name' => '[Board S5] Q31. Give a real-life situation that can be modelled by the equation 50x + 120 = 470, and solve for x.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Buying 50 notebooks at ₹x each plus ₹120 delivery for a total of ₹470; x = ₹7.', true],
                    ['Buying 120 notebooks at ₹50 each; x = ₹470.', false],
                    ['Buying 50 notebooks for ₹470 without delivery; x = ₹9.40.', false],
                    ['Buying 50 notebooks at ₹x each; x = ₹11.80.', false],
                ],
                'solution' => "Step 1: 50 can represent the number of items, ₹x the cost per item, ₹120 a fixed charge, and ₹470 the total cost.\nStep 2: 50x = 470 − 120 = 350 -> x = 350 ÷ 50 = ₹7.\nAnswer: 50 items at ₹x each + ₹120 fixed fee = ₹470; x = ₹7.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. There are 35 animals in a farm (ducks and goats). Together they have 96 legs. Frame an equation and find the number of ducks and goats.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['13 goats and 22 ducks', true],
                    ['22 goats and 13 ducks', false],
                    ['15 goats and 20 ducks', false],
                    ['12 goats and 23 ducks', false],
                ],
                'solution' => "Step 1: Let number of goats = g, so number of ducks = 35 − g.\nStep 2: Goats have 4 legs, ducks have 2 legs: 4g + 2(35 − g) = 96.\nStep 3: 4g + 70 − 2g = 96 -> 2g + 70 = 96.\nStep 4: 2g = 26 -> g = 13 goats.\nStep 5: Ducks = 35 − 13 = 22 ducks.\nAnswer: 13 goats and 22 ducks",
            ],
            [
                'name' => '[Board S5] Q33. Solve the ancient Bījagaṇita problem variation: Person A has ₹500 and 4 cows; Person B has 9 cows and a debt of ₹250. If both are equally rich and every cow costs the same, find the price of one cow.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['₹150', true],
                    ['₹100', false],
                    ['₹50', false],
                    ['₹200', false],
                ],
                'solution' => "Step 1: Let price of 1 cow = ₹x.\nStep 2: Equation: 500 + 4x = 9x − 250.\nStep 3: Add 250 to both sides: 750 + 4x = 9x.\nStep 4: Subtract 4x: 750 = 5x -> x = 750 ÷ 5 = ₹150.\nAnswer: ₹150",
            ],
            [
                'name' => '[Board S5] Q34. Solve both equations step by step and check: (a) 35(y − 2) + 150 = 500, and (b) 7(2k + 3) − 5(k − 1) = 44.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) y = 12; (b) k = 2', true],
                    ['(a) y = 10; (b) k = 3', false],
                    ['(a) y = 12; (b) k = 4', false],
                    ['(a) y = 8; (b) k = 2', false],
                ],
                'solution' => "Step 1: For (a): 35(y − 2) = 350 -> y − 2 = 10 -> y = 12.\nStep 2: Check (a): 35(10) + 150 = 350 + 150 = 500.\nStep 3: For (b): 14k + 21 − 5k + 5 = 44 -> 9k + 26 = 44 -> 9k = 18 -> k = 2.\nStep 4: Check (b): 7(7) − 5(1) = 49 − 5 = 44.\nAnswer: (a) y = 12; (b) k = 2",
            ],
            [
                'name' => '[Board S5] Q35. A triangular plot has angles (2x)°, (3x − 10)°, and (x + 10)°. Find x and all three angles, and classify the triangle by its angles.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['x = 30; angles are 60°, 80°, 40° (acute-angled triangle)', true],
                    ['x = 30; angles are 60°, 90°, 30° (right-angled triangle)', false],
                    ['x = 25; angles are 50°, 65°, 35°', false],
                    ['x = 35; angles are 70°, 95°, 45°', false],
                ],
                'solution' => "Step 1: Sum of angles = 180°: 2x + (3x − 10) + (x + 10) = 180.\nStep 2: Combine like terms: 6x = 180 -> x = 30.\nStep 3: Angles are 2(30) = 60°, 3(30) − 10 = 80°, and 30 + 10 = 40°.\nStep 4: Since all three angles are < 90°, it is an acute-angled triangle.\nAnswer: x = 30; angles 60°, 80°, 40° (acute-angled triangle)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S5] Q36. Case Study (Bakhshālī Manuscript Sharing): ₹330 is distributed among 4 people so that the 2nd gets twice the 1st, the 3rd gets thrice the 2nd, and the 4th gets four times the 3rd. How much does each person get?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['1st = ₹10, 2nd = ₹20, 3rd = ₹60, 4th = ₹240', true],
                    ['1st = ₹15, 2nd = ₹30, 3rd = ₹90, 4th = ₹195', false],
                    ['1st = ₹12, 2nd = ₹24, 3rd = ₹72, 4th = ₹222', false],
                    ['1st = ₹8, 2nd = ₹16, 3rd = ₹48, 4th = ₹258', false],
                ],
                'solution' => "Step 1: Let 1st person's share = x. Then 2nd = 2x, 3rd = 6x, 4th = 24x.\nStep 2: x + 2x + 6x + 24x = 330 -> 33x = 330 -> x = ₹10.\nStep 3: Shares are ₹10, ₹20, ₹60, and ₹240.\nAnswer: ₹10, ₹20, ₹60, ₹240",
            ],
            [
                'name' => '[Board S5] Q37. Case Study (Function Machine): A two-branch machine computes 5x along one branch and (2x + 6) along the other, then outputs their difference: Output = 5x − (2x + 6). Find the input x if the output is 39.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['x = 15', true],
                    ['x = 11', false],
                    ['x = 13', false],
                    ['x = 17', false],
                ],
                'solution' => "Step 1: Simplify rule: 5x − (2x + 6) = 3x − 6.\nStep 2: Set 3x − 6 = 39 -> 3x = 45 -> x = 15.\nAnswer: x = 15",
            ],
            [
                'name' => '[Board S5] Q38. Case Study (Historical Algebra): Arrange the following milestones of algebra in chronological order: (i) Al-Khwarizmi’s Hisab al-jabr wal-muqabala, (ii) Brahmagupta’s Brāhmasphuṭasiddhānta, (iii) Bhāskarācārya’s Bījgaṇita, (iv) Aryabhata’s systematic method.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(iv) Aryabhata (499 CE) → (ii) Brahmagupta (628 CE) → (i) Al-Khwarizmi (~825 CE) → (iii) Bhāskarācārya (1150 CE)', true],
                    ['(ii) Brahmagupta → (iv) Aryabhata → (i) Al-Khwarizmi → (iii) Bhāskarācārya', false],
                    ['(i) Al-Khwarizmi → (ii) Brahmagupta → (iii) Bhāskarācārya → (iv) Aryabhata', false],
                    ['(iii) Bhāskarācārya → (i) Al-Khwarizmi → (ii) Brahmagupta → (iv) Aryabhata', false],
                ],
                'solution' => "Step 1: Aryabhata (499 CE) -> Brahmagupta (628 CE) -> Al-Khwarizmi (~825 CE) -> Bhāskarācārya (1150 CE).\nAnswer: (iv) → (ii) → (i) → (iii)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Finding the Unknown, Board Set-5',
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
