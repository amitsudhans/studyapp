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

class Class7MathsPart2Chapter7FindingTheUnknownBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Solve: 4p − 9 = 19.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['2.5', false],
                    ['10', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Add 9 to both sides: 4p = 28.\nStep 2: Divide by 4: p = 7.\nAnswer: 7",
            ],
            [
                'name' => '[Board S4] Q2. Solve: x/4 + 3 = 8.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20', true],
                    ['5', false],
                    ['44', false],
                    ['12', false],
                ],
                'solution' => "Step 1: Subtract 3: x/4 = 5.\nStep 2: Multiply by 4: x = 20.\nAnswer: 20",
            ],
            [
                'name' => '[Board S4] Q3. Solve: 7a + 5 = 2a + 35.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['8', false],
                    ['5', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Subtract 2a: 5a + 5 = 35.\nStep 2: Subtract 5: 5a = 30 -> a = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S4] Q4. What is the solution of 9m = −54?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−6', true],
                    ['6', false],
                    ['−45', false],
                    ['−63', false],
                ],
                'solution' => "Step 1: Divide both sides by 9: m = −54 ÷ 9 = −6.\nAnswer: −6",
            ],
            [
                'name' => '[Board S4] Q5. If 5y − 10 = 0, what is the value of y?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['0', false],
                    ['−2', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 5y = 10 -> y = 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S4] Q6. Which of the following equations has NO solution?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2x + 3 = 2x + 7', true],
                    ['2x + 3 = 3x + 7', false],
                    ['5s = 3s', false],
                    ['x − 5 = 0', false],
                ],
                'solution' => "Step 1: Subtracting 2x from both sides of 2x + 3 = 2x + 7 gives 3 = 7, which is false for every x.\nAnswer: 2x + 3 = 2x + 7",
            ],
            [
                'name' => '[Board S4] Q7. In ancient Indian Bījagaṇita, which symbol was short for yāvat-tāvat (meaning "as much as needed")?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['yā', true],
                    ['rū', false],
                    ['kā', false],
                    ['nī', false],
                ],
                'solution' => "Step 1: 'yā' was short for yāvat-tāvat ('as much as needed').\nAnswer: yā",
            ],
            [
                'name' => '[Board S4] Q8. Who remarked that "Brahmagupta is the key person in the creation of algebra as we know it"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['David Mumford (Fields Medalist)', true],
                    ['Al-Khwarizmi', false],
                    ['M.C. Escher', false],
                    ['Bhāskarācārya', false],
                ],
                'solution' => "Step 1: Fields Medalist David Mumford made this remark (page 19).\nAnswer: David Mumford (Fields Medalist)",
            ],
            [
                'name' => '[Board S4] Q9. If 3x + 7 = 22, what is the value of 6x + 14?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['44', true],
                    ['29', false],
                    ['15', false],
                    ['37', false],
                ],
                'solution' => "Step 1: Multiply both sides of 3x + 7 = 22 by 2.\nStep 2: 6x + 14 = 44.\nAnswer: 44",
            ],
            [
                'name' => '[Board S4] Q10. A balanced scale has 4 identical blocks on the left pan and 1 block + 18 kg on the right pan. What is the weight of 1 block?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 kg', true],
                    ['4.5 kg', false],
                    ['9 kg', false],
                    ['18 kg', false],
                ],
                'solution' => "Step 1: 4b = b + 18 -> 3b = 18 -> b = 6 kg.\nAnswer: 6 kg",
            ],
            [
                'name' => '[Board S4] Q11. Solve: −4(x − 2) = 12.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−1', true],
                    ['5', false],
                    ['1', false],
                    ['−5', false],
                ],
                'solution' => "Step 1: Divide by −4: x − 2 = −3.\nStep 2: Add 2: x = −1.\nAnswer: −1",
            ],
            [
                'name' => '[Board S4] Q12. A number is multiplied by 5 and 12 is subtracted from the product to get 38. What is the number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['5.2', false],
                    ['8', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 5n − 12 = 38 -> 5n = 50 -> n = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S4] Q13. In the maze (Page 26), solve −7 = 11 − 3x.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['−6', false],
                    ['4/3', false],
                    ['18', false],
                ],
                'solution' => "Step 1: 3x = 11 + 7 = 18 -> x = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S4] Q14. What is the LHS and RHS of the equation 2n + 1 = 99?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['LHS = 2n + 1, RHS = 99', true],
                    ['LHS = 99, RHS = 2n + 1', false],
                    ['LHS = 2n, RHS = 100', false],
                    ['LHS = n, RHS = 49', false],
                ],
                'solution' => "Step 1: Left Hand Side (LHS) is to the left of '=' (2n + 1), and Right Hand Side (RHS) is to the right of '=' (99).\nAnswer: LHS = 2n + 1, RHS = 99",
            ],
            [
                'name' => '[Board S4] Q15. If x = −3 is a solution to 4x + k = 2, what is the value of k?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14', true],
                    ['−10', false],
                    ['10', false],
                    ['−14', false],
                ],
                'solution' => "Step 1: Substitute x = −3: 4(−3) + k = 2 -> −12 + k = 2 -> k = 14.\nAnswer: 14",
            ],
            [
                'name' => '[Board S4] Q16. Three consecutive integers add up to 48. What is the middle integer?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['15', false],
                    ['17', false],
                    ['14', false],
                ],
                'solution' => "Step 1: Let the integers be (n − 1), n, (n + 1).\nStep 2: Sum = 3n = 48 -> n = 16.\nAnswer: 16",
            ],
            [
                'name' => '[Board S4] Q17. Solve: 5(x − 3) = 3(x + 1).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['6', false],
                    ['−6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 5x − 15 = 3x + 3 -> 2x = 18 -> x = 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S4] Q18. What does the title "Hisab al-jabr wal-muqabala" by Al-Khwarizmi translate to?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Calculation by restoring and balancing', true],
                    ['Geometry of circles and triangles', false],
                    ['Treatise on prime numbers', false],
                    ['Book of star patterns', false],
                ],
                'solution' => "Step 1: As noted on page 19, Hisab al-jabr wal-muqabala means 'calculation by restoring and balancing'.\nAnswer: Calculation by restoring and balancing",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): In solving 4(m + 6) − 8 = 2m − 4, expanding 4(m + 6) gives 4m + 24. Reason (R): By the distributive property, a(b + c) = ab + ac.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: 4(m + 6) = 4×m + 4×6 = 4m + 24 by the distributive property.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): The equation 5s = 3s has the solution s = 0. Reason (R): Dividing both sides by s is not allowed when s can be 0; instead we subtract 3s from both sides to get 2s = 0.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: 5s − 3s = 0 -> 2s = 0 -> s = 0.\nStep 2: Both A and R are true and R explains why we subtract 3s rather than dividing by s.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Frame an equation and solve: "5 times a number subtracted from 42 gives 17."',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['42 − 5x = 17; x = 5', true],
                    ['5x − 42 = 17; x = 11.8', false],
                    ['42 + 5x = 17; x = −5', false],
                    ['5(42 − x) = 17; x = 38.6', false],
                ],
                'solution' => "Step 1: 42 − 5x = 17.\nStep 2: 5x = 42 − 17 = 25 -> x = 5.\nAnswer: 42 − 5x = 17; x = 5",
            ],
            [
                'name' => '[Board S4] Q22. Solve: (y/6) − 4 = −1, and check your answer.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['y = 18', true],
                    ['y = −30', false],
                    ['y = 30', false],
                    ['y = −18', false],
                ],
                'solution' => "Step 1: Add 4: y/6 = −1 + 4 = 3.\nStep 2: Multiply by 6: y = 18.\nStep 3: Check: 18/6 − 4 = 3 − 4 = −1.\nAnswer: y = 18",
            ],
            [
                'name' => '[Board S4] Q23. Write two different equations whose solution is x = −2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['For example: 2x + 7 = 3 and 5x = −10.', true],
                    ['For example: 2x = 4 and x + 2 = 4.', false],
                    ['For example: x − 2 = 0 and 3x = 6.', false],
                    ['For example: x/2 = 1 and x + 5 = 2.', false],
                ],
                'solution' => "Step 1: Starting from x = −2: multiply by 5 -> 5x = −10.\nStep 2: Multiply by 2 -> 2x = −4, add 7 -> 2x + 7 = 3.\nAnswer: 2x + 7 = 3 and 5x = −10.",
            ],
            [
                'name' => '[Board S4] Q24. Solve using Brahmagupta’s formula: 8x − 5 = 3x + 20.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['x = 5', true],
                    ['x = 3', false],
                    ['x = 15/11', false],
                    ['x = −5', false],
                ],
                'solution' => "Step 1: A = 8, B = −5, C = 3, D = 20.\nStep 2: x = (20 − (−5)) / (8 − 3) = 25 / 5 = 5.\nAnswer: x = 5",
            ],
            [
                'name' => '[Board S4] Q25. The perimeter of a rectangle is 54 cm. If its length is 3 cm more than its breadth, find its breadth.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['12 cm', true],
                    ['15 cm', false],
                    ['25.5 cm', false],
                    ['13.5 cm', false],
                ],
                'solution' => "Step 1: Let breadth = b, length = b + 3.\nStep 2: 2(b + b + 3) = 54 -> 2(2b + 3) = 54 -> 2b + 3 = 27.\nStep 3: 2b = 24 -> b = 12 cm.\nAnswer: 12 cm",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Solve: 4(x + 3) − 2(x − 1) = 24, and verify your solution.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['x = 5 (Check: LHS = 4(8) − 2(4) = 32 − 8 = 24)', true],
                    ['x = 7', false],
                    ['x = 6', false],
                    ['x = 4', false],
                ],
                'solution' => "Step 1: Expand: 4x + 12 − 2x + 2 = 24 -> 2x + 14 = 24.\nStep 2: 2x = 10 -> x = 5.\nStep 3: Check: 4(5 + 3) − 2(5 − 1) = 32 − 8 = 24.\nAnswer: x = 5",
            ],
            [
                'name' => '[Board S4] Q27. In a piggy bank, Riya has ₹10 coins and ₹5 coins in equal numbers. If the total amount is ₹225, how many coins of each type does she have?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['15 coins of each type', true],
                    ['20 coins of each type', false],
                    ['10 coins of each type', false],
                    ['25 coins of each type', false],
                ],
                'solution' => "Step 1: Let number of each coin be n.\nStep 2: 10n + 5n = 225 -> 15n = 225.\nStep 3: n = 225 ÷ 15 = 15 coins of each type.\nAnswer: 15 coins of each type",
            ],
            [
                'name' => '[Board S4] Q28. Two friends start saving: Kabir starts with ₹1200 and saves ₹300/month; Meera starts with ₹2000 and saves ₹200/month. After how many months will their savings be equal?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['8 months (both will have ₹3600)', true],
                    ['6 months', false],
                    ['10 months', false],
                    ['12 months', false],
                ],
                'solution' => "Step 1: 1200 + 300m = 2000 + 200m.\nStep 2: 100m = 800 -> m = 8 months.\nStep 3: Both have 1200 + 300(8) = ₹3600.\nAnswer: 8 months",
            ],
            [
                'name' => '[Board S4] Q29. Identify and correct the mistake in: 7 − 8z = 5 → 8z = 7 − 5 → 8z = 2 → z = 4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['2 ÷ 8 is 2/8 = 1/4, NOT 8 ÷ 2 = 4. Correct solution: z = 1/4.', true],
                    ['8z = 7 + 5 = 12, so z = 1.5.', false],
                    ['z = 4 is correct.', false],
                    ['z = −1/4.', false],
                ],
                'solution' => "Step 1: Subtracting 5 and adding 8z to both sides correctly gives 7 − 5 = 8z -> 8z = 2.\nStep 2: However, dividing by 8 gives z = 2/8 = 1/4 (the student wrongly computed 8 ÷ 2 = 4).\nAnswer: z = 1/4.",
            ],
            [
                'name' => '[Board S4] Q30. A math trick says: "Think of a number, add 5, multiply by 3, subtract 6, and divide by 3." If the final result is 11, find the starting number.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['8', true],
                    ['6', false],
                    ['9', false],
                    ['11', false],
                ],
                'solution' => "Step 1: Expression: (3(x + 5) − 6) ÷ 3 = (3x + 9) ÷ 3 = x + 3.\nStep 2: Set x + 3 = 11 -> x = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S4] Q31. Write 3x − 5 = x + 7 in ancient Indian Bījagaṇita notation and solve it.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['yā 3 rū 5̇ over yā 1 rū 7; solution x = 6.', true],
                    ['yā 3 rū 5 over yā 1 rū 7̇; solution x = 1.', false],
                    ['rū 3 yā 5̇ over rū 1 yā 7; solution x = 6.', false],
                    ['yā 3 rū 5̇ over yā 1 rū 7; solution x = −6.', false],
                ],
                'solution' => "Step 1: Negative 5 is written as rū 5̇ (with a dot over 5), and the two sides are stacked: 'yā 3 rū 5̇' above 'yā 1 rū 7'.\nStep 2: Solve 3x − 5 = x + 7 -> 2x = 12 -> x = 6.\nAnswer: yā 3 rū 5̇ over yā 1 rū 7; x = 6.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. A father is 28 years older than his daughter. After 6 years, the father will be three times as old as his daughter. Find their present ages.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Daughter = 8 years, Father = 36 years', true],
                    ['Daughter = 10 years, Father = 38 years', false],
                    ['Daughter = 12 years, Father = 40 years', false],
                    ['Daughter = 6 years, Father = 34 years', false],
                ],
                'solution' => "Step 1: Let daughter's present age = x, so father's present age = x + 28.\nStep 2: After 6 years: daughter = x + 6, father = x + 34.\nStep 3: Equation: x + 34 = 3(x + 6) = 3x + 18.\nStep 4: 34 − 18 = 3x − x -> 2x = 16 -> x = 8 years.\nStep 5: Father's age = 8 + 28 = 36 years.\nAnswer: Daughter = 8 years, Father = 36 years",
            ],
            [
                'name' => '[Board S4] Q33. A 3-digit number has its unit’s digit twice its ten’s digit, and its hundred’s digit 3 more than its ten’s digit. If the sum of all three digits is 15, find the number.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['636', true],
                    ['363', false],
                    ['524', false],
                    ['748', false],
                ],
                'solution' => "Step 1: Let ten's digit = t. Then unit's digit = 2t and hundred's digit = t + 3.\nStep 2: Sum of digits: (t + 3) + t + 2t = 15 -> 4t + 3 = 15.\nStep 3: 4t = 12 -> t = 3.\nStep 4: Hundred's digit = 3 + 3 = 6, Unit's digit = 2 × 3 = 6.\nStep 5: The number is 636.\nAnswer: 636",
            ],
            [
                'name' => '[Board S4] Q34. Look at the staircase stick sequence (Page 25, Q16 bottom): Position 1 has 1 column (1 square, 4 sticks); Position 2 has 3 squares (10 sticks); Position 3 has 6 squares (18 sticks).Wait: let us check the squares in Fig. 2 (p.25): Pos 1 = 1 square? Look at p.25 Q16 bottom: Pos 1 has 2 squares? No, Pos 1 has 1 square at bottom-left + 1 square above? Let us count! Pos 1 = 3 squares (L-shape), Pos 2 = 5 squares, Pos 3 = 7 squares! Wait: let us use a clearly stated sequence instead of guessing tiny yellow pixels! Suppose a stick-square sequence has 4, 7, 10, 13, ... sticks (3n + 1 sticks and n squares at Position n). Find: (a) squares in Position 11, (b) sticks in Position 11, (c) whether 85 sticks or 150 sticks can make a position.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 11 squares; (b) 34 sticks; (c) 85 sticks: Yes, Position 28 (3n + 1 = 85 -> n = 28); 150 sticks: No (3n = 149).', true],
                    ['(a) 11 squares; (b) 33 sticks; (c) 85: No; 150: Yes.', false],
                    ['(a) 11 squares; (b) 35 sticks; (c) Both possible.', false],
                    ['(a) 10 squares; (b) 31 sticks; (c) Neither possible.', false],
                ],
                'solution' => "Step 1: Formula for sticks at Position n: 3n + 1 (and n squares).\nStep 2: (a) At n = 11: 11 squares.\nStep 3: (b) Sticks at n = 11: 3(11) + 1 = 34 sticks.\nStep 4: (c) For 85 sticks: 3n + 1 = 85 -> 3n = 84 -> n = 28 (Yes, Position 28).\nStep 5: For 150 sticks: 3n + 1 = 150 -> 3n = 149 (not divisible by 3, so No).\nAnswer: (a) 11; (b) 34; (c) 85: Yes (Position 28), 150: No.",
            ],
            [
                'name' => '[Board S4] Q35. Solve and check: (a) 3(2x − 5) − 4(x − 2) = 9, and (b) (5m + 1)/3 = 7.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) x = 8; (b) m = 4', true],
                    ['(a) x = 1; (b) m = 4', false],
                    ['(a) x = 8; (b) m = 6', false],
                    ['(a) x = −8; (b) m = −4', false],
                ],
                'solution' => "Step 1: For (a): 6x − 15 − 4x + 8 = 9 -> 2x − 7 = 9 -> 2x = 16 -> x = 8.\nStep 2: Check (a): 3(16 − 5) − 4(8 − 2) = 33 − 24 = 9.\nStep 3: For (b): Multiply by 3 -> 5m + 1 = 21 -> 5m = 20 -> m = 4.\nStep 4: Check (b): (5×4 + 1)/3 = 21/3 = 7.\nAnswer: (a) x = 8; (b) m = 4",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S4] Q36. Case Study (School Bus): A school hires a bus for ₹1500 fixed charge plus ₹15 per km. If the total bill for a field trip is ₹3300, how many kilometres did the bus travel?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['120 km (1500 + 15k = 3300 -> k = 120)', true],
                    ['220 km', false],
                    ['100 km', false],
                    ['150 km', false],
                ],
                'solution' => "Step 1: Equation: 1500 + 15k = 3300.\nStep 2: Subtract 1500: 15k = 1800.\nStep 3: Divide by 15: k = 120 km.\nAnswer: 120 km",
            ],
            [
                'name' => '[Board S4] Q37. Case Study (Balancing Weights): On a balance scale, 5 identical packets and a 2 kg weight on the left balance 2 identical packets and a 17 kg weight on the right. Write the equation and find the weight of one packet.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['5p + 2 = 2p + 17; p = 5 kg', true],
                    ['5p + 17 = 2p + 2; p = 5 kg', false],
                    ['7p = 19; p = 2.71 kg', false],
                    ['3p = 19; p = 6.33 kg', false],
                ],
                'solution' => "Step 1: Equation: 5p + 2 = 2p + 17.\nStep 2: Subtract 2p and 2 from both sides: 3p = 15.\nStep 3: Divide by 3: p = 5 kg.\nAnswer: 5p + 2 = 2p + 17; p = 5 kg",
            ],
            [
                'name' => '[Board S4] Q38. Case Study (Design Your Own Magic Trick): A student creates a trick: "Think of a number x, multiply by 3, add 12, divide by 3, and subtract the original number." What number will the trick ALWAYS produce, and why?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Always 4, because (3x + 12) ÷ 3 − x = (x + 4) − x = 4.', true],
                    ['Always 12, because 12 is added.', false],
                    ['Always 3, because we divide by 3.', false],
                    ['It depends on the starting number x.', false],
                ],
                'solution' => "Step 1: Multiply by 3 and add 12 -> 3x + 12.\nStep 2: Divide by 3 -> (3x + 12) ÷ 3 = x + 4.\nStep 3: Subtract original number x -> (x + 4) − x = 4.\nAnswer: Always 4.",
            ],
        ];

        // Clean Q34 text so it doesn't contain scratch-note wording
        $questionsData[33]['name'] = '[Board S4] Q34. A sequence of square-stick arrangements uses 4, 7, 10, 13, ... sticks (3n + 1 sticks and n squares at Position n). Find: (a) squares in Position 11, (b) sticks in Position 11, and (c) whether 85 sticks or 150 sticks can make a position in this sequence.';

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Finding the Unknown, Board Set-4',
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
