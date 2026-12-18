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

class Class7MathsPart2Chapter7FindingTheUnknownBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Solve: 2y = 60.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', true],
                    ['120', false],
                    ['58', false],
                    ['20', false],
                ],
                'solution' => "Step 1: Divide both sides by 2: y = 60 ÷ 2 = 30.\nAnswer: 30",
            ],
            [
                'name' => '[Board S3] Q2. Solve: −8 = 5x − 3.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['−11/5', false],
                    ['−5', false],
                ],
                'solution' => "Step 1: Add 3 to both sides: −5 = 5x.\nStep 2: Divide by 5: x = −1.\nAnswer: −1",
            ],
            [
                'name' => '[Board S3] Q3. Solve: 3n = 10 + n.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['2.5', false],
                    ['10', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Subtract n from both sides: 2n = 10.\nStep 2: Divide by 2: n = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S3] Q4. Given 4k + 1 = 13, what is the value of 4k − 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11', true],
                    ['12', false],
                    ['13', false],
                    ['10', false],
                ],
                'solution' => "Step 1: Subtract 2 from both sides of 4k + 1 = 13.\nStep 2: 4k − 1 = 13 − 2 = 11.\nAnswer: 11",
            ],
            [
                'name' => '[Board S3] Q5. Solve: 5(r + 2) = 10.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0', true],
                    ['2', false],
                    ['−2', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Divide both sides by 5: r + 2 = 2.\nStep 2: Subtract 2: r = 0.\nAnswer: 0",
            ],
            [
                'name' => '[Board S3] Q6. Solve: 2(x − 4) = −16.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−4', true],
                    ['4', false],
                    ['−12', false],
                    ['−8', false],
                ],
                'solution' => "Step 1: Divide both sides by 2: x − 4 = −8.\nStep 2: Add 4: x = −4.\nAnswer: −4",
            ],
            [
                'name' => '[Board S3] Q7. Solve: 3 − 7s = 7 − 3s.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['0', false],
                    ['−4', false],
                ],
                'solution' => "Step 1: Add 7s to both sides: 3 = 7 + 4s.\nStep 2: Subtract 7: −4 = 4s -> s = −1.\nAnswer: −1",
            ],
            [
                'name' => '[Board S3] Q8. Solve: 2x + 1 = 6 − (2x − 3).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['0.5', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Simplify RHS: 6 − 2x + 3 = 9 − 2x.\nStep 2: 2x + 1 = 9 − 2x -> 4x = 8 -> x = 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S3] Q9. Which equation has x = −2 as its solution?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3x + 10 = 4', true],
                    ['3x − 10 = 4', false],
                    ['2x + 4 = 8', false],
                    ['x − 2 = 0', false],
                ],
                'solution' => "Step 1: Substitute x = −2 into 3x + 10 = 4: 3(−2) + 10 = −6 + 10 = 4.\nAnswer: 3x + 10 = 4",
            ],
            [
                'name' => '[Board S3] Q10. A machine subtracts 4 and then subtracts 4 again to give −11. What was the input?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−3', true],
                    ['−19', false],
                    ['3', false],
                    ['−7', false],
                ],
                'solution' => "Step 1: x − 4 − 4 = −11 -> x − 8 = −11.\nStep 2: Add 8: x = −3.\nAnswer: −3",
            ],
            [
                'name' => '[Board S3] Q11. In Brahmagupta’s formula for Ax + B = Cx + D, what is x equal to?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(D − B) / (A − C)', true],
                    ['(B − D) / (A − C)', false],
                    ['(D + B) / (A + C)', false],
                    ['(A − C) / (D − B)', false],
                ],
                'solution' => "Step 1: Ax − Cx = D − B -> (A − C)x = D − B -> x = (D − B)/(A − C).\nAnswer: (D − B) / (A − C)",
            ],
            [
                'name' => '[Board S3] Q12. In ancient Indian notation, what does yā 2 rū 8̇ represent?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2x − 8', true],
                    ['2x + 8', false],
                    ['8x − 2', false],
                    ['−2x + 8', false],
                ],
                'solution' => "Step 1: yā 2 = 2x, and rū 8̇ (with a dot over 8) = −8.\nStep 2: Together, yā 2 rū 8̇ = 2x − 8.\nAnswer: 2x − 8",
            ],
            [
                'name' => '[Board S3] Q13. In the maze (Page 26), solve −2x = −42.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21', true],
                    ['−21', false],
                    ['−44', false],
                    ['84', false],
                ],
                'solution' => "Step 1: Divide both sides by −2: x = (−42) ÷ (−2) = 21.\nAnswer: 21",
            ],
            [
                'name' => '[Board S3] Q14. In the maze (Page 26), solve 15 = 19 − 4x.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['−1', false],
                    ['8.5', false],
                    ['−4', false],
                ],
                'solution' => "Step 1: 4x = 19 − 15 = 4 -> x = 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S3] Q15. Solve: 2x + 3 = x + 5.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['−2', false],
                    ['8', false],
                    ['2/3', false],
                ],
                'solution' => "Step 1: Subtract x: x + 3 = 5 -> x = 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S3] Q16. Solve: 2(x + 1) − 10 = 18.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13', true],
                    ['14', false],
                    ['3', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Add 10: 2(x + 1) = 28.\nStep 2: Divide by 2: x + 1 = 14 -> x = 13.\nAnswer: 13",
            ],
            [
                'name' => '[Board S3] Q17. Solve: 2x + 5 = 3(x − 1).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['2', false],
                    ['4', false],
                    ['−8', false],
                ],
                'solution' => "Step 1: Expand RHS: 2x + 5 = 3x − 3.\nStep 2: 5 + 3 = 3x − 2x -> x = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S3] Q18. Why was the trial-and-error method replaced by systematic equation solving?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because trial and error can be slow and inefficient, especially for fractional or negative solutions.', true],
                    ['Because trial and error never gives integer solutions.', false],
                    ['Because equations cannot be checked by substitution.', false],
                    ['Because systematic solving only works for 2-digit numbers.', false],
                ],
                'solution' => "Step 1: Guessing solutions like x = 11/5 or x = −13/5 by trial and error is tedious and inefficient.\nAnswer: Because trial and error can be slow and inefficient, especially for fractional or negative solutions.",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): Solving 5x + 4 = 3x + 8 using Brahmagupta’s formula gives x = 2. Reason (R): With A = 5, B = 4, C = 3, D = 8, (D − B)/(A − C) = (8 − 4)/(5 − 3) = 4/2 = 2.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Check 5(2) + 4 = 14 and 3(2) + 8 = 14.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): The chain of equations y + 1 = 6 → −y − 1 = −6 → −1 = −6 + y → 5 = y all have the exact same solution y = 5. Reason (R): Each step applies the same valid operation to both sides of the equation.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Multiplying by −1, adding y, and adding 6 on both sides preserves the solution y = 5 at every step.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Solve: −53w = −15, and leave your answer in simplest fractional form.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['w = 15/53', true],
                    ['w = −15/53', false],
                    ['w = 53/15', false],
                    ['w = 38', false],
                ],
                'solution' => "Step 1: Divide both sides by −53: w = (−15) ÷ (−53) = 15/53.\nAnswer: w = 15/53",
            ],
            [
                'name' => '[Board S3] Q22. Given (35/113) × 24 × 14 × (8/9) = 94080/1017, find the value of (35/113) × 24 × 14 without multiplying.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['11760/113', true],
                    ['94080/113', false],
                    ['11760/1017', false],
                    ['35/113', false],
                ],
                'solution' => "Step 1: Divide both sides by 8/9 (i.e., multiply by 9/8).\nStep 2: (94080/1017) × (9/8) = (94080 ÷ 8) / (1017 ÷ 9) = 11760/113.\nAnswer: 11760/113",
            ],
            [
                'name' => '[Board S3] Q23. Write two distinct equations whose solution is u = 6.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['For example: 2u + 3 = 15 and u/3 = 2.', true],
                    ['For example: u + 6 = 6 and 2u = 6.', false],
                    ['For example: u − 6 = 6 and 3u = 9.', false],
                    ['For example: 6u = 1 and u + 1 = 6.', false],
                ],
                'solution' => "Step 1: Start from u = 6. Multiply by 2 -> 2u = 12, add 3 -> 2u + 3 = 15.\nStep 2: Or divide by 3 -> u/3 = 2.\nAnswer: 2u + 3 = 15 and u/3 = 2 (both satisfied by u = 6).",
            ],
            [
                'name' => '[Board S3] Q24. Identify the mistake in: 2v − 4 = 6 → v − 4 = 6 − 2 → v − 4 = 4 → v = 8, and solve correctly.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2v was reduced to v by dividing by 2 (or subtracting v), while −4 was left untouched and 2 was subtracted from 6. Correct: 2v = 10 -> v = 5.', true],
                    ['v = 8 is correct.', false],
                    ['Correct: 2v = 2 -> v = 1.', false],
                    ['Correct: v = 6.', false],
                ],
                'solution' => "Step 1: You cannot divide only 2v by 2 and subtract 2 from RHS.\nStep 2: Correct: add 4 to both sides -> 2v = 10 -> divide by 2 -> v = 5.\nAnswer: Correct solution is v = 5.",
            ],
            [
                'name' => '[Board S3] Q25. Solve using Brahmagupta’s formula: 3x − 6 = 2x + 4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['x = 10', true],
                    ['x = −2', false],
                    ['x = 2', false],
                    ['x = −10', false],
                ],
                'solution' => "Step 1: Here A = 3, B = −6, C = 2, D = 4.\nStep 2: x = (D − B)/(A − C) = (4 − (−6))/(3 − 2) = 10/1 = 10.\nAnswer: x = 10",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Identify and correct the mistakes in: (a) 6x + 9 = 66 → x + 9 = 11 → x = 2; (b) 14y + 24 = 36 → 7y + 12 = 18 → 7y = 6 → y = 6/7.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Mistake: 9 was not divided by 6; correct: 6x = 57 -> x = 19/2. (b) No mistake; y = 6/7 is completely correct.', true],
                    ['Both (a) and (b) are wrong.', false],
                    ['Both (a) and (b) are correct.', false],
                    ['(a) is correct; (b) is wrong.', false],
                ],
                'solution' => "Step 1: In (a), dividing LHS by 6 requires dividing BOTH 6x and 9 by 6 (x + 3/2 = 11). Better: 6x = 66 − 9 = 57 -> x = 57/6 = 19/2.\nStep 2: In (b), dividing every term by 2 gives 7y + 12 = 18 -> 7y = 6 -> y = 6/7, which is valid.\nAnswer: (a) x = 19/2; (b) y = 6/7 is correct.",
            ],
            [
                'name' => '[Board S3] Q27. Identify and correct the mistakes in: 15w − 4w = 26 → 15w = 26 + 4w → 15w = 30 → w = 2.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mistake: 26 + 4w was wrongly added as 30 (dropping w). Correct: combine like terms 11w = 26 -> w = 26/11.', true],
                    ['Mistake: 15w − 4w = 19w.', false],
                    ['w = 2 is correct.', false],
                    ['Correct: w = 11/26.', false],
                ],
                'solution' => "Step 1: 26 (a constant) and 4w (a variable term) are unlike terms and cannot be added to give 30.\nStep 2: Combine like terms on LHS: 15w − 4w = 11w.\nStep 3: 11w = 26 -> w = 26/11.\nAnswer: Combine like terms to get 11w = 26, so w = 26/11.",
            ],
            [
                'name' => '[Board S3] Q28. Identify and correct the mistakes in: 3x + 1 = −12 → x + 1 = −12/3 → x + 1 = −4 → x = −5.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Mistake: divided 3x and −12 by 3 without dividing +1 by 3. Correct: 3x = −13 -> x = −13/3.', true],
                    ['Mistake: −12 ÷ 3 = +4.', false],
                    ['x = −5 is correct.', false],
                    ['Correct: 3x = −11 -> x = −11/3.', false],
                ],
                'solution' => "Step 1: When dividing both sides by 3, every term must be divided by 3.\nStep 2: Easier: subtract 1 first -> 3x = −12 − 1 = −13 -> x = −13/3.\nAnswer: Correct solution is x = −13/3.",
            ],
            [
                'name' => '[Board S3] Q29. Solve the maze equations (Page 26): (a) 2x − 9 = 3 − x, and (b) 30 = 4 − 50n.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) x = 4; (b) n = −13/25', true],
                    ['(a) x = −4; (b) n = 13/25', false],
                    ['(a) x = 12; (b) n = −26/50', false],
                    ['(a) x = 2; (b) n = 26/50', false],
                ],
                'solution' => "Step 1: For (a): 2x + x = 3 + 9 -> 3x = 12 -> x = 4.\nStep 2: For (b): 50n = 4 − 30 = −26 -> n = −26/50 = −13/25.\nAnswer: (a) x = 4; (b) n = −13/25",
            ],
            [
                'name' => '[Board S3] Q30. Write the ancient Indian Bījagaṇita notation for: (a) 3x + 4 = 2x + 8, and solve for x.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['yā 3 rū 4 placed above yā 2 rū 8; solution x = 4.', true],
                    ['yā 3 rū 4̇ placed above yā 2 rū 8; solution x = 12.', false],
                    ['rū 3 yā 4 = rū 2 yā 8; solution x = 2.', false],
                    ['yā 3 rū 4 = yā 2 rū 8; solution x = −4.', false],
                ],
                'solution' => "Step 1: In ancient Indian notation, the two sides were written one below the other: 'yā 3 rū 4' over 'yā 2 rū 8'.\nStep 2: Solving 3x + 4 = 2x + 8: 3x − 2x = 8 − 4 -> x = 4.\nAnswer: yā 3 rū 4 over yā 2 rū 8; x = 4.",
            ],
            [
                'name' => '[Board S3] Q31. Given 4k + 1 = 13, find the values of (a) 4k, (b) k, and (c) 4k − 1 without solving for k first for (a) and (c).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 12; (b) 3; (c) 11', true],
                    ['(a) 14; (b) 3.5; (c) 12', false],
                    ['(a) 12; (b) 4; (c) 11', false],
                    ['(a) 10; (b) 2.5; (c) 9', false],
                ],
                'solution' => "Step 1: Subtract 1 from both sides -> 4k = 12.\nStep 2: Divide by 4 -> k = 3.\nStep 3: Subtract 2 from 4k + 1 = 13 -> 4k − 1 = 11.\nAnswer: (a) 12; (b) 3; (c) 11",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. Compare the three methods used in Example 10 to solve 28(x + 4) + 300 = 1000, and show that all three give x = 21.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Method 1: subtract 300 then divide by 28; Method 2: divide all terms by 4 first to get 7(x + 4) + 75 = 250; Method 3: expand 28x + 112 + 300 = 1000. All give x = 21.', true],
                    ['Method 1 gives 21, Method 2 gives 25, Method 3 gives 17.', false],
                    ['Only Method 3 works when parentheses are present.', false],
                    ['Dividing by 4 changes the solution to 84.', false],
                ],
                'solution' => "Step 1 (Method 1): 28(x + 4) = 700 -> x + 4 = 25 -> x = 21.\nStep 2 (Method 2): Divide by 4 -> 7(x + 4) + 75 = 250 -> 7(x + 4) = 175 -> 7x + 28 = 175 -> 7x = 147 -> x = 21.\nStep 3 (Method 3): 28x + 412 = 1000 -> 28x = 588 -> x = 21.\nAnswer: All three valid methods yield x = 21.",
            ],
            [
                'name' => '[Board S3] Q33. Identify and correct ALL mistakes in: (a) 4x − 5 = 9x + 8 → 4x = 9x + 8 − 5 → −5x = 3 → x = −5/3; (b) 3(7y + 4) = 9 + 5y → 7y + 4 = 9/3 + 5y → 2y = 4 − 3 → y = 1/2.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) −5 moves as +5 (8 + 5 = 13) and −5x = 13 gives x = −13/5; (b) 5y was not divided by 3, and 4 moves as −4 (3 − 4 = −1); correct: 21y + 12 = 9 + 5y -> 16y = −3 -> y = −3/16.', true],
                    ['(a) x = −3/5; (b) y = −1/2.', false],
                    ['Both (a) and (b) are already correct.', false],
                    ['(a) x = 13/5; (b) y = 3/16.', false],
                ],
                'solution' => "Step 1: In (a), 4x − 5 = 9x + 8 -> 4x − 9x = 8 + 5 -> −5x = 13 -> x = −13/5.\nStep 2: In (b), expanding LHS gives 21y + 12 = 9 + 5y -> 21y − 5y = 9 − 12 -> 16y = −3 -> y = −3/16.\nAnswer: (a) x = −13/5; (b) y = −3/16.",
            ],
            [
                'name' => '[Board S3] Q34. Look at the stick sequence 1 (Page 25, Q16 top: arrows made of 1 square + 2 triangle sticks, 2 squares + 2 triangle sticks, etc.): Position 1 has 1 square (6 sticks), Position 2 has 2 squares (9 sticks), Position 3 has 3 squares (12 sticks). Find: (a) squares in Position 11, (b) sticks in Position 11, (c) whether 85 sticks or 150 sticks can make a position in this sequence.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 11 squares; (b) 36 sticks (3n + 3); (c) 85 sticks: No (3n + 3 = 85 -> 3n = 82); 150 sticks: Yes, Position 49 (3n + 3 = 150 -> n = 49).', true],
                    ['(a) 11 squares; (b) 33 sticks; (c) Both 85 and 150 are possible.', false],
                    ['(a) 12 squares; (b) 39 sticks; (c) 85 sticks: Yes; 150 sticks: No.', false],
                    ['(a) 11 squares; (b) 36 sticks; (c) Neither 85 nor 150 is possible.', false],
                ],
                'solution' => "Step 1: Position n has n squares and 3n + 3 sticks (check: n=1 -> 6, n=2 -> 9, n=3 -> 12).\nStep 2: (a) At n = 11: 11 squares.\nStep 3: (b) Sticks at n = 11: 3(11) + 3 = 36 sticks.\nStep 4: (c) For 85 sticks: 3n + 3 = 85 -> 3n = 82 (not divisible by 3, so No). For 150 sticks: 3n + 3 = 150 -> 3n = 147 -> n = 49 (Yes, Position 49).\nAnswer: (a) 11; (b) 36; (c) 85: No, 150: Yes (Position 49).",
            ],
            [
                'name' => '[Board S3] Q35. State the three general rules for transposing terms/factors/divisors across an equation (Page 10) and demonstrate each with an example.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) Added/subtracted term moves as its additive inverse (2y + 7 = 21 -> 2y = 21 − 7); (b) Multiplying factor moves as a divisor (2y = 14 -> y = 14 ÷ 2); (c) Divisor moves as a multiplier (u/15 = 6 -> u = 6 × 15).', true],
                    ['(a) Added term stays positive; (b) Factor stays a multiplier.', false],
                    ['All terms and factors always multiply by −1.', false],
                    ['Only divisors can move across the equal sign.', false],
                ],
                'solution' => "Step 1: Addition/Subtraction: removing +7 from LHS places its additive inverse −7 on RHS (2y + 7 = 21 -> 2y = 21 − 7).\nStep 2: Multiplication: removing factor 2 from LHS divides RHS by 2 (2y = 14 -> y = 14 ÷ 2).\nStep 3: Division: removing divisor 15 from LHS multiplies RHS by 15 (u/15 = 6 -> u = 6 × 15).\nAnswer: Additive inverse for +/-, division for ×, multiplication for ÷.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S3] Q36. Case Study (Tile Sequence): Ranjana’s T-shaped tile sequence uses 4, 7, 10, 13 tiles in Steps 1, 2, 3, 4 (formula 3k + 1). How many tiles are needed for Step 25, and can she make a pattern with 75 tiles?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Step 25 needs 76 tiles; No, 75 tiles is impossible because 3k + 1 = 75 gives 3k = 74 (not divisible by 3).', true],
                    ['Step 25 needs 75 tiles; Yes, 75 tiles is Step 25.', false],
                    ['Step 25 needs 76 tiles; Yes, 75 tiles is Step 24.', false],
                    ['Step 25 needs 100 tiles; No, 75 is odd.', false],
                ],
                'solution' => "Step 1: At k = 25: 3(25) + 1 = 75 + 1 = 76 tiles.\nStep 2: For 75 tiles: 3k + 1 = 75 -> 3k = 74, and 74 is not divisible by 3, so no step has 75 tiles.\nAnswer: 76 tiles; No, 3k = 74 has no whole-number solution.",
            ],
            [
                'name' => '[Board S3] Q37. Case Study (Two Ways to Frame an Equation): In Madhubanti’s party (₹25/plate + ₹50 delivery, budget ₹500, 5 family members), Mahesh wrote 25p + 50 = 500 and Srikanth wrote 25(f + 5) = 450. Explain what p and f represent and verify both give the same number of friends.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['p = total people (18) and f = number of friends (13); both give 13 friends since p = f + 5.', true],
                    ['p = friends (18) and f = family members (5).', false],
                    ['Mahesh gets 18 friends and Srikanth gets 13 friends.', false],
                    ['Both p and f equal 18.', false],
                ],
                'solution' => "Step 1: Mahesh's p is total people attending: 25p = 450 -> p = 18 people -> 18 − 5 = 13 friends.\nStep 2: Srikanth's f is number of friends: 25(f + 5) = 450 -> f + 5 = 18 -> f = 13 friends.\nStep 3: Both equations represent the exact same situation and give 13 friends.\nAnswer: p = total people (18), f = friends (13); both give 13 friends.",
            ],
            [
                'name' => '[Board S3] Q38. Case Study (Equation Chain): Starting from 3y = 15, we add 6 to get 3y + 6 = 21, divide by 3 to get y + 2 = 7, and subtract 2 to get y = 5. How would you reverse the operations to go from y = 5 back to 3y = 15?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['Add 2 (y + 2 = 7), multiply by 3 (3y + 6 = 21), then subtract 6 (3y = 15).', true],
                    ['Subtract 2, divide by 3, then add 6.', false],
                    ['Multiply by 3 directly, then add 6.', false],
                    ['Divide by 3, then subtract 2.', false],
                ],
                'solution' => "Step 1: Reverse 'subtract 2' -> Add 2 to both sides of y = 5: y + 2 = 7.\nStep 2: Reverse 'divide by 3' -> Multiply both sides by 3: 3y + 6 = 21.\nStep 3: Reverse 'add 6' -> Subtract 6 from both sides: 3y = 15.\nAnswer: Add 2, multiply by 3, then subtract 6.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Finding the Unknown, Board Set-3',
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
