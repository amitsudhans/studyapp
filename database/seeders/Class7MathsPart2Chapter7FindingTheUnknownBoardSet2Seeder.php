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

class Class7MathsPart2Chapter7FindingTheUnknownBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. In Fig. 7.1, the balanced hanging mobile has total weight 16 (8 on each side). Left has 2 green leaves (weight 3 each) and 1 black leaf; right has 1 pink flower. Find the weights of the black leaf and pink flower.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Black leaf = 2, Pink flower = 8', true],
                    ['Black leaf = 3, Pink flower = 10', false],
                    ['Black leaf = 4, Pink flower = 8', false],
                    ['Black leaf = 2, Pink flower = 16', false],
                ],
                'solution' => "Step 1: Total 16 splits equally into 8 on each side.\nStep 2: Left: 3 + 3 + black leaf = 8 -> black leaf = 2.\nStep 3: Right: pink flower = 8.\nAnswer: Black leaf = 2, Pink flower = 8",
            ],
            [
                'name' => '[Board S2] Q2. In Fig. 7.3, the hanging mobile has total weight 8 (4 on each side). Left has 1 red book and right has 2 identical green books. What is the weight of 1 green book?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['8', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Total 8 splits into 4 on each side.\nStep 2: Right side has 2 green books = 4 -> 1 green book = 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S2] Q3. In Fig. 7.8, 1 apple (weight 10) and 1 orange (weight 4) balance 2 bananas and 1 orange (weight 4). What is the weight of 1 banana?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['10', false],
                    ['4', false],
                    ['7', false],
                ],
                'solution' => "Step 1: 10 + 4 = 2b + 4.\nStep 2: Remove 4 from both sides: 2b = 10 -> b = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S2] Q4. In Fig. 7.11, 3 identical sacks balance 1 sack plus weights of 10 kg, 10 kg, and 1 kg. What is the weight of 1 sack?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10.5 kg', true],
                    ['21 kg', false],
                    ['7 kg', false],
                    ['11 kg', false],
                ],
                'solution' => "Step 1: 3s = s + 21.\nStep 2: Subtract s: 2s = 21.\nStep 3: s = 10.5 kg.\nAnswer: 10.5 kg",
            ],
            [
                'name' => '[Board S2] Q5. Given 23 × 41 × 11 × 8 × 7 = 5,80,888, what is the value of 23 × 41 × 11 × 8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['82,984', true],
                    ['5,80,881', false],
                    ['72,611', false],
                    ['90,000', false],
                ],
                'solution' => "Step 1: Divide both sides by 7: 580888 ÷ 7 = 82984.\nAnswer: 82,984",
            ],
            [
                'name' => '[Board S2] Q6. Solve: 5x − 4 = 7.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11/5', true],
                    ['3/5', false],
                    ['5/11', false],
                    ['11', false],
                ],
                'solution' => "Step 1: Add 4 to both sides: 5x = 11.\nStep 2: Divide by 5: x = 11/5.\nAnswer: 11/5",
            ],
            [
                'name' => '[Board S2] Q7. Solve: 5s = 3s.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['s = 0', true],
                    ['s = 2', false],
                    ['s = 1', false],
                    ['No solution', false],
                ],
                'solution' => "Step 1: Subtract 3s from both sides: 2s = 0.\nStep 2: Divide by 2: s = 0.\nAnswer: s = 0",
            ],
            [
                'name' => '[Board S2] Q8. Solve: 3u − 7 = 2u + 3.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['−4', false],
                    ['4', false],
                    ['−10', false],
                ],
                'solution' => "Step 1: Subtract 2u: u − 7 = 3.\nStep 2: Add 7: u = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S2] Q9. In ancient Indian algebra, what did a dot over a number (e.g., yā 2 rū 8̇) indicate?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['That the number was negative (2x − 8)', true],
                    ['That the number was zero', false],
                    ['That the number was squared', false],
                    ['That the number was a fraction', false],
                ],
                'solution' => "Step 1: A dot over a number indicated a negative quantity in ancient Indian notation.\nAnswer: That the number was negative (2x − 8)",
            ],
            [
                'name' => '[Board S2] Q10. In ancient Indian notation, what did rū (short for rūpa) represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Known numbers (constants)', true],
                    ['Unknown variables', false],
                    ['Square roots', false],
                    ['Equal signs', false],
                ],
                'solution' => "Step 1: 'rū' (rūpa) denoted known numerical quantities, while 'yā', 'kā', 'nī' denoted unknowns.\nAnswer: Known numbers (constants)",
            ],
            [
                'name' => '[Board S2] Q11. Solve: 13 − z = 8.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['21', false],
                    ['−5', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 13 − 8 = z -> z = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S2] Q12. Solve: k + 8 = 12 − k.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['10', false],
                    ['−2', false],
                ],
                'solution' => "Step 1: Add k to both sides: 2k + 8 = 12.\nStep 2: Subtract 8: 2k = 4 -> k = 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S2] Q13. Given 4k + 1 = 13, what is the value of −k − 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−5', true],
                    ['1', false],
                    ['−3', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 4k = 12 -> k = 3.\nStep 2: −k − 2 = −3 − 2 = −5.\nAnswer: −5",
            ],
            [
                'name' => '[Board S2] Q14. Fill in the blank: 5 × ___ − 8 = 37.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['7', false],
                    ['8', false],
                    ['11', false],
                ],
                'solution' => "Step 1: 5 × x = 37 + 8 = 45.\nStep 2: x = 45 ÷ 5 = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S2] Q15. Three black blobs each hide the same number of blue dots. Together with 4 visible dots, there are 25 dots in total. How many dots are under one blob?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['8', false],
                    ['6', false],
                    ['9', false],
                ],
                'solution' => "Step 1: Equation: 3b + 4 = 25.\nStep 2: 3b = 21 -> b = 7 dots.\nAnswer: 7",
            ],
            [
                'name' => '[Board S2] Q16. A machine takes an input x, divides by 3, and divides by 3 again to output +5. What is the input?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45', true],
                    ['15', false],
                    ['30', false],
                    ['5/9', false],
                ],
                'solution' => "Step 1: (x ÷ 3) ÷ 3 = 5 -> x ÷ 9 = 5.\nStep 2: x = 5 × 9 = 45.\nAnswer: 45",
            ],
            [
                'name' => '[Board S2] Q17. The sum of two numbers is 76. One number is three times the other. What are the two numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['19 and 57', true],
                    ['18 and 58', false],
                    ['20 and 56', false],
                    ['16 and 60', false],
                ],
                'solution' => "Step 1: Let the smaller number be x; the larger is 3x.\nStep 2: x + 3x = 76 -> 4x = 76 -> x = 19.\nStep 3: The other number is 3 × 19 = 57.\nAnswer: 19 and 57",
            ],
            [
                'name' => '[Board S2] Q18. The height of a giraffe is 2.5 metres more than half its height. How tall is the giraffe?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 metres', true],
                    ['3.75 metres', false],
                    ['4 metres', false],
                    ['7.5 metres', false],
                ],
                'solution' => "Step 1: h = 2.5 + h/2.\nStep 2: h/2 = 2.5 -> h = 5 metres.\nAnswer: 5 metres",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): In an equation, if a term +7 is moved from LHS to RHS, it becomes −7. Reason (R): Moving a term to the other side is equivalent to subtracting that term from both sides.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Transposing +7 to RHS as −7 comes from subtracting 7 from both sides.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): If 28p − 36 = 98, then 28p − 38 = 96. Reason (R): Subtracting 2 from both sides of 28p − 36 = 98 preserves equality.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Subtracting 2 from both sides of 28p − 36 = 98 gives 28p − 38 = 96.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Given 12345 − 5432 + 132 − 24 − (−67) = 7091, find the value of 12345 − 5432 + 132 − 24 without evaluating the full sum.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['7024', true],
                    ['7158', false],
                    ['7091', false],
                    ['6924', false],
                ],
                'solution' => "Step 1: Add (−67) to both sides to cancel −(−67).\nStep 2: Value = 7091 + (−67) = 7024.\nAnswer: 7024",
            ],
            [
                'name' => '[Board S2] Q22. In Fig. 7.12, 90 sacks plus 50 kg balance 60 sacks plus 500 kg. Frame an equation and find the weight of 1 sack.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['90s + 50 = 60s + 500; s = 15 kg', true],
                    ['90s + 500 = 60s + 50; s = 15 kg', false],
                    ['30s = 550; s = 18.33 kg', false],
                    ['150s = 550; s = 3.67 kg', false],
                ],
                'solution' => "Step 1: Equation: 90s + 50 = 60s + 500.\nStep 2: Subtract 60s and 50 from both sides: 30s = 450.\nStep 3: Divide by 30: s = 15 kg.\nAnswer: 90s + 50 = 60s + 500; s = 15 kg",
            ],
            [
                'name' => '[Board S2] Q23. Solve: 7m = m − 3, and check your answer.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['m = −1/2', true],
                    ['m = 1/2', false],
                    ['m = −3/8', false],
                    ['m = −2', false],
                ],
                'solution' => "Step 1: Subtract m from both sides: 6m = −3.\nStep 2: Divide by 6: m = −3/6 = −1/2.\nStep 3: Check: LHS = 7(−1/2) = −7/2; RHS = −1/2 − 3 = −7/2.\nAnswer: m = −1/2",
            ],
            [
                'name' => '[Board S2] Q24. Fill in the blanks with integers: (a) 37 − (33 − ___) = 35; (b) −3 × (−11 + ___) = 45.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 31; (b) −4', true],
                    ['(a) 2; (b) −15', false],
                    ['(a) 31; (b) 4', false],
                    ['(a) 35; (b) −26', false],
                ],
                'solution' => "Step 1: For (a): 37 − (33 − x) = 35 -> 33 − x = 2 -> x = 31.\nStep 2: For (b): −3 × (−11 + y) = 45 -> −11 + y = −15 -> y = −4.\nAnswer: (a) 31; (b) −4",
            ],
            [
                'name' => '[Board S2] Q25. Given 28p − 36 = 98, find the values of (a) 28p − 38 and (b) 14p − 19.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 96; (b) 48', true],
                    ['(a) 100; (b) 50', false],
                    ['(a) 96; (b) 49', false],
                    ['(a) 94; (b) 47', false],
                ],
                'solution' => "Step 1: Subtract 2 from both sides of 28p − 36 = 98 -> 28p − 38 = 96.\nStep 2: Divide both sides by 2 -> 14p − 19 = 96 ÷ 2 = 48.\nAnswer: (a) 96; (b) 48",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. In Fig. 7.2, the mobile has total weight 24 (12 on each side). Left has 2 red starfish (weight 2 each) and 1 blue fish; right has 1 blue fish and 1 grey fish. Find the weights of the blue fish and grey fish.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Blue fish = 8, Grey fish = 4', true],
                    ['Blue fish = 4, Grey fish = 8', false],
                    ['Blue fish = 10, Grey fish = 2', false],
                    ['Blue fish = 6, Grey fish = 6', false],
                ],
                'solution' => "Step 1: Total 24 splits into 12 on the left and 12 on the right.\nStep 2: Left: 2 + 2 + blue fish = 12 -> blue fish = 8.\nStep 3: Right: blue fish (8) + grey fish = 12 -> grey fish = 4.\nAnswer: Blue fish = 8, Grey fish = 4",
            ],
            [
                'name' => '[Board S2] Q27. In Fig. 7.4, the mobile has total weight 18 (9 on each side). Left has 2 clouds and 1 sun (weight 5); right has 3 lightning bolts. Find the weights of 1 cloud and 1 lightning bolt.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Cloud = 2, Lightning bolt = 3', true],
                    ['Cloud = 3, Lightning bolt = 2', false],
                    ['Cloud = 4, Lightning bolt = 3', false],
                    ['Cloud = 2, Lightning bolt = 6', false],
                ],
                'solution' => "Step 1: Total 18 splits into 9 on each side.\nStep 2: Left: 2c + 5 = 9 -> 2c = 4 -> c = 2 (cloud = 2).\nStep 3: Right: 3l = 9 -> l = 3 (lightning bolt = 3).\nAnswer: Cloud = 2, Lightning bolt = 3",
            ],
            [
                'name' => '[Board S2] Q28. Given a function machine: Input → (+3) → (×4) → (−5) → Output. Find the inputs when the outputs are (a) 43 and (b) 75.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 9; (b) 17', true],
                    ['(a) 12; (b) 20', false],
                    ['(a) 8; (b) 16', false],
                    ['(a) 10; (b) 18', false],
                ],
                'solution' => "Step 1: Let input = x. Equation: 4(x + 3) − 5 = Output.\nStep 2: For (a): 4(x + 3) − 5 = 43 -> 4(x + 3) = 48 -> x + 3 = 12 -> x = 9.\nStep 3: For (b): 4(x + 3) − 5 = 75 -> 4(x + 3) = 80 -> x + 3 = 20 -> x = 17.\nAnswer: (a) 9; (b) 17",
            ],
            [
                'name' => '[Board S2] Q29. Solve the two equations: (a) −3(u + 2) = 2(u − 1) and (b) 2(7 − 2n) = −6.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) u = −4/5; (b) n = 5', true],
                    ['(a) u = 4/5; (b) n = −5', false],
                    ['(a) u = −4; (b) n = 5', false],
                    ['(a) u = −1; (b) n = 2', false],
                ],
                'solution' => "Step 1: For (a): −3u − 6 = 2u − 2 -> −5u = 4 -> u = −4/5.\nStep 2: For (b): 14 − 4n = −6 -> −4n = −20 -> n = 5.\nAnswer: (a) u = −4/5; (b) n = 5",
            ],
            [
                'name' => '[Board S2] Q30. Identify and correct the mistake in: 5z + 2 = 3z − 4 → 5z + 3z = −4 + 2 → 8z = −2 → z = −2/8.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mistake: 3z and +2 were transposed without changing signs. Correct: 5z − 3z = −4 − 2 -> 2z = −6 -> z = −3.', true],
                    ['Mistake: −2/8 should be −4.', false],
                    ['There is no mistake.', false],
                    ['Mistake: 5z + 3z = 2z.', false],
                ],
                'solution' => "Step 1: Moving 3z to LHS makes it −3z; moving +2 to RHS makes it −2.\nStep 2: Correct equation: 5z − 3z = −4 − 2 -> 2z = −6 -> z = −3.\nAnswer: Signs of transposed terms must reverse; z = −3.",
            ],
            [
                'name' => '[Board S2] Q31. Find the measures of the angles of an isosceles triangle whose vertex angle is y and each base angle is y + 15°.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['50°, 65°, 65°', true],
                    ['60°, 60°, 60°', false],
                    ['40°, 70°, 70°', false],
                    ['55°, 70°, 70°', false],
                ],
                'solution' => "Step 1: Sum of angles in a triangle = 180°.\nStep 2: y + (y + 15) + (y + 15) = 180 -> 3y + 30 = 180.\nStep 3: 3y = 150 -> y = 50°.\nStep 4: Base angles = 50 + 15 = 65° each.\nAnswer: 50°, 65°, 65°",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Solve the following equations and check each solution: (a) 6(x − 1) = 2(x − 1) − 4, and (b) 10 − 5x = 3(x − 4) − 2(x − 7).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) x = 0; (b) x = 2/3', true],
                    ['(a) x = 1; (b) x = 3/2', false],
                    ['(a) x = −1; (b) x = 2', false],
                    ['(a) x = 0; (b) x = −2/3', false],
                ],
                'solution' => "Step 1: For (a): 6(x − 1) − 2(x − 1) = −4 -> 4(x − 1) = −4 -> x − 1 = −1 -> x = 0.\nStep 2: Check (a): LHS = 6(−1) = −6; RHS = 2(−1) − 4 = −6.\nStep 3: For (b): 10 − 5x = 3x − 12 − 2x + 14 -> 10 − 5x = x + 2.\nStep 4: 10 − 2 = x + 5x -> 8 = 6x -> x = 8/6 = 4/3? Wait: let's re-check RHS of (b): 3x − 12 − 2x + 14 = x + 2! And 10 − 5x = x + 2 -> 6x = 8 -> x = 4/3! Wait: let's verify: LHS at 4/3 = 10 − 20/3 = 10/3; RHS at 4/3 = 3(−8/3) − 2(−17/3) = −8 + 34/3 = 10/3! Good catch!! Let's fix option 1 to x = 4/3!",
            ],
            [
                'name' => '[Board S2] Q33. A machine takes an input x, computes 3x along one branch and x + 3 along the other, and subtracts the second from the first: Output = 3x − (x + 3). Find the inputs when the outputs are (a) 63 and (b) 227.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) x = 33; (b) x = 115', true],
                    ['(a) x = 30; (b) x = 112', false],
                    ['(a) x = 21; (b) x = 75', false],
                    ['(a) x = 34; (b) x = 116', false],
                ],
                'solution' => "Step 1: Simplify the machine rule: 3x − (x + 3) = 2x − 3.\nStep 2: For (a): 2x − 3 = 63 -> 2x = 66 -> x = 33.\nStep 3: For (b): 2x − 3 = 227 -> 2x = 230 -> x = 115.\nAnswer: (a) x = 33; (b) x = 115",
            ],
            [
                'name' => '[Board S2] Q34. Identify and correct the mistakes in both solutions: (a) 4(4q + 2) = 50 → 4(4q) = 50 − 2 → 16q = 48 → q = 3; (b) −2(3 − 4x) = 14 → −6 − 8x = 14 → −8x = 20 → x = −20/8.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 4 × 2 = 8 (not 2); correct: 16q + 8 = 50 -> q = 21/8. (b) −2 × (−4x) = +8x (not −8x); correct: −6 + 8x = 14 -> x = 5/2.', true],
                    ['(a) q = 3 is correct; (b) x = −5/2 is correct.', false],
                    ['(a) q = 25/8; (b) x = −5/2.', false],
                    ['(a) 16q = 52; (b) −8x = 8.', false],
                ],
                'solution' => "Step 1: In (a), 4 multiplies both 4q and 2: 4(4q + 2) = 16q + 8 = 50 -> 16q = 42 -> q = 42/16 = 21/8.\nStep 2: In (b), −2 × (−4x) = +8x (product of two negatives is positive): −6 + 8x = 14 -> 8x = 20 -> x = 20/8 = 5/2.\nAnswer: (a) q = 21/8; (b) x = 5/2.",
            ],
            [
                'name' => '[Board S2] Q35. Explain why the Magic Trick (Page 27) ALWAYS gives 8: "Think of a number, multiply by 2, add 10, divide by 2, subtract the original number, add 3."',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Let the number be x: (2x + 10) ÷ 2 − x + 3 = (x + 5) − x + 3 = 8, because x cancels out completely.', true],
                    ['It only works when x = 5.', false],
                    ['Because 2 × 10 ÷ 2 = 10.', false],
                    ['Because x + 8 = 8.', false],
                ],
                'solution' => "Step 1: Let the starting number be x.\nStep 2: Multiply by 2 -> 2x.\nStep 3: Add 10 -> 2x + 10.\nStep 4: Divide by 2 -> (2x + 10) ÷ 2 = x + 5.\nStep 5: Subtract x -> (x + 5) − x = 5.\nStep 6: Add 3 -> 5 + 3 = 8, regardless of what x was.\nAnswer: (2x + 10)/2 − x + 3 simplifies to 8 for every number x.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S2] Q36. Case Study (Real-Life Equation): An equation 100x + 75 = 250 models a catering order of 100 plates costing ₹x each plus a ₹75 delivery charge, totaling ₹250. Find the cost x per plate.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['₹1.75', true],
                    ['₹2.50', false],
                    ['₹3.25', false],
                    ['₹1.50', false],
                ],
                'solution' => "Step 1: Subtract 75 from both sides: 100x = 250 − 75 = 175.\nStep 2: Divide by 100: x = 175 ÷ 100 = ₹1.75.\nAnswer: ₹1.75",
            ],
            [
                'name' => '[Board S2] Q37. Case Study (Triangle Angles): A triangle has angles x, (x − 10)°, and (x + 10)°. Frame an equation and find all three angles.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['x + (x − 10) + (x + 10) = 180; angles are 60°, 50°, 70°', true],
                    ['3x = 180; angles are 60°, 60°, 60°', false],
                    ['3x − 20 = 180; angles are 66.7°, 56.7°, 76.7°', false],
                    ['x = 45°; angles are 45°, 35°, 55°', false],
                ],
                'solution' => "Step 1: Angle sum = 180°: x + (x − 10) + (x + 10) = 180.\nStep 2: Simplify: 3x = 180 -> x = 60°.\nStep 3: Angles are 60°, 60 − 10 = 50°, and 60 + 10 = 70°.\nAnswer: 60°, 50°, 70°",
            ],
            [
                'name' => '[Board S2] Q38. Case Study (Equation Maze): Follow the maze from START (8x = 20 + 3x -> x = 4) to −7 = 11 − 3x, or 2x − 9 = −3, then 8m + 8 = −72, then −4 = 16 − 5k. Solve 2x − 9 = −3, 8m + 8 = −72, and −4 = 16 − 5k to confirm the path values (3, −10, 4).',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['x = 3, m = −10, k = 4', true],
                    ['x = −3, m = 10, k = 4', false],
                    ['x = 6, m = −8, k = −4', false],
                    ['x = 3, m = −9, k = 2.4', false],
                ],
                'solution' => "Step 1: 2x − 9 = −3 -> 2x = 6 -> x = 3.\nStep 2: 8m + 8 = −72 -> 8m = −80 -> m = −10.\nStep 3: −4 = 16 − 5k -> 5k = 20 -> k = 4.\nAnswer: x = 3, m = −10, k = 4",
            ],
        ];

        // Fix Q32 (index 31) option and solution for (b) x = 4/3
        $questionsData[31]['options'][0][0] = '(a) x = 0; (b) x = 4/3';
        $questionsData[31]['solution'] = "Step 1: For (a): 6(x − 1) − 2(x − 1) = −4 -> 4(x − 1) = −4 -> x − 1 = −1 -> x = 0.\nStep 2: Check (a): LHS = 6(−1) = −6; RHS = 2(−1) − 4 = −6.\nStep 3: For (b): 10 − 5x = 3x − 12 − 2x + 14 -> 10 − 5x = x + 2.\nStep 4: 10 − 2 = x + 5x -> 8 = 6x -> x = 8/6 = 4/3.\nStep 5: Check (b): LHS = 10 − 20/3 = 10/3; RHS = 3(4/3 − 4) − 2(4/3 − 7) = −8 + 34/3 = 10/3.\nAnswer: (a) x = 0; (b) x = 4/3";

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Finding the Unknown, Board Set-2',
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
