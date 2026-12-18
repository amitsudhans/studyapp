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

class Class8MathsPart2Chapter6AlgebraPlayBoardSet2Seeder extends Seeder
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
            ['name' => 'Class 8', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part-II Chapter 6: Algebra Play', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S2] Q1. In the “Think of a Number” trick (double, add 6, divide by 2, subtract original), what is the final result?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['6', false],
                    ['2', false],
                    ['x + 3', false],
                ],
                'solution' => "Step 1: (2x + 6)/2 − x = (x + 3) − x = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S2] Q2. In the date trick (multiply month M by 5, add 6, multiply by 4, add 9, multiply by 5, add day D), what is the expression before adding D?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100M + 165', true],
                    ['100M + 150', false],
                    ['20M + 33', false],
                    ['100M + 165D', false],
                ],
                'solution' => "Step 1: 5(4(5M + 6) + 9) = 5(20M + 33) = 100M + 165.\nAnswer: 100M + 165",
            ],
            [
                'name' => '[Board S2] Q3. Using Mukta’s date trick (final = 100M + 165 + D), if the final answer is 1269, what date was chosen?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4th November (04/11)', true],
                    ['11th April (11/04)', false],
                    ['12th June (12/06)', false],
                    ['6th December (06/12)', false],
                ],
                'solution' => "Step 1: 1269 − 165 = 1104 ⇒ M = 11, D = 4 (4th November).\nAnswer: 4th November (04/11)",
            ],
            [
                'name' => '[Board S2] Q4. In a 3-row pyramid with bottom row 3, 4, 3, what is the topmost number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14', true],
                    ['10', false],
                    ['13', false],
                    ['16', false],
                ],
                'solution' => "Step 1: Top = a + 2b + c = 3 + 2(4) + 3 = 14.\nAnswer: 14",
            ],
            [
                'name' => '[Board S2] Q5. In a 4-row pyramid with bottom row 5, 4, 5, 0, what is the topmost number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32', true],
                    ['14', false],
                    ['28', false],
                    ['36', false],
                ],
                'solution' => "Step 1: Top = a + 3b + 3c + d = 5 + 3(4) + 3(5) + 0 = 5 + 12 + 15 + 0 = 32.\nAnswer: 32",
            ],
            [
                'name' => '[Board S2] Q6. Without building the entire pyramid, find the top number of a 3-row pyramid with bottom row 7, 11, 3.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32', true],
                    ['21', false],
                    ['29', false],
                    ['35', false],
                ],
                'solution' => "Step 1: 7 + 2(11) + 3 = 7 + 22 + 3 = 32.\nAnswer: 32",
            ],
            [
                'name' => '[Board S2] Q7. In a calendar, if a 2 × 2 grid has sum 40, what are its four dates?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6, 7, 13, 14', true],
                    ['5, 6, 12, 13', false],
                    ['7, 8, 14, 15', false],
                    ['4, 5, 11, 12', false],
                ],
                'solution' => "Step 1: 4a + 16 = 40 ⇒ 4a = 24 ⇒ a = 6. Dates are 6, 7, 13, 14.\nAnswer: 6, 7, 13, 14",
            ],
            [
                'name' => '[Board S2] Q8. Using the digits 2, 4, and 7 once each in □□ × □, what is the largest product possible?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['42 × 7 = 294', true],
                    ['74 × 2 = 148', false],
                    ['72 × 4 = 288', false],
                    ['24 × 7 = 168', false],
                ],
                'solution' => "Step 1: Use largest digit 7 as multiplier and 42 as multiplicand: 42 × 7 = 294.\nAnswer: 42 × 7 = 294",
            ],
            [
                'name' => '[Board S2] Q9. If a 2-digit number is 47 and we reverse it to 74, what is (74 − 47) ÷ 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['4', false],
                    ['7', false],
                    ['9', false],
                ],
                'solution' => "Step 1: 74 − 47 = 27; 27 ÷ 9 = 3 (which equals 7 − 4).\nAnswer: 3",
            ],
            [
                'name' => '[Board S2] Q10. When 28 is added to its reverse 82, we get 110. What is 110 ÷ 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 (equal to 2 + 8)', true],
                    ['6 (equal to 8 − 2)', false],
                    ['11', false],
                    ['16', false],
                ],
                'solution' => "Step 1: (10a + b) + (10b + a) = 11(a + b). Dividing by 11 gives a + b = 2 + 8 = 10.\nAnswer: 10 (equal to 2 + 8)",
            ],
            [
                'name' => '[Board S2] Q11. What is the product 7 × 11 × 13?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1001', true],
                    ['999', false],
                    ['1010', false],
                    ['1111', false],
                ],
                'solution' => "Step 1: 7 × 11 × 13 = 77 × 13 = 1001.\nAnswer: 1001",
            ],
            [
                'name' => '[Board S2] Q12. A 3-digit number abc is repeated to form 652652. Dividing 652652 by 1001 gives:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['652', true],
                    ['1001', false],
                    ['65', false],
                    ['256', false],
                ],
                'solution' => "Step 1: 652652 = 652 × 1001, so dividing by 1001 gives 652.\nAnswer: 652",
            ],
            [
                'name' => '[Board S2] Q13. In an Algebra Grid, Row 1 has [Circle, Diamond, Diamond] = 18 and Row 2 has [Diamond, Circle, Circle] = 15. What is Circle + Diamond?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11', true],
                    ['10', false],
                    ['12', false],
                    ['9', false],
                ],
                'solution' => "Step 1: Adding both rows gives 3(Circle + Diamond) = 18 + 15 = 33 ⇒ Circle + Diamond = 11.\nAnswer: 11",
            ],
            [
                'name' => '[Board S2] Q14. In Question 13 (Circle + Diamond = 11 and Circle + 2×Diamond = 18), what is the value of Diamond?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['4', false],
                    ['6', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Diamond = 18 − 11 = 7 (and Circle = 4).\nAnswer: 7",
            ],
            [
                'name' => '[Board S2] Q15. What is the sum of the first 6 odd numbers (1 + 3 + 5 + 7 + 9 + 11)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['25', false],
                    ['49', false],
                    ['30', false],
                ],
                'solution' => "Step 1: Sum of first n odd numbers = n² = 6² = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S2] Q16. A 3-row pyramid has bottom row 10, 14, 25. What is the top number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['63', true],
                    ['49', false],
                    ['53', false],
                    ['73', false],
                ],
                'solution' => "Step 1: Top = 10 + 2(14) + 25 = 10 + 28 + 25 = 63.\nAnswer: 63",
            ],
            [
                'name' => '[Board S2] Q17. In the 3-shrine magical pond problem (flowers double at each pond), if a person places x flowers in each shrine, how many flowers did they start with (smallest integer)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['8', false],
                    ['6', false],
                    ['9', false],
                ],
                'solution' => "Step 1: 8f = 7x gives smallest positive integer solution f = 7, x = 8.\nAnswer: 7",
            ],
            [
                'name' => '[Board S2] Q18. Karim starts with 7 coins and pays 8 coins after each round around the doubling tree. How many coins does he have left right after paying for Round 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 coins', true],
                    ['7 coins', false],
                    ['14 coins', false],
                    ['4 coins', false],
                ],
                'solution' => "Step 1: After doubling: 2 × 7 = 14 coins. After paying 8: 14 − 8 = 6 coins.\nAnswer: 6 coins",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): The sum of a 2-digit number ab and its reverse ba is always a multiple of 11.\nReason (R): (10a + b) + (10b + a) = 11a + 11b = 11(a + b).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and 11(a + b) directly proves divisibility by 11.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): In a 2 × 2 calendar grid, the sum of the 4 numbers can be 34.\nReason (R): For top-left date a, the sum of a 2 × 2 calendar grid is 4a + 16, which is always a multiple of 4.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because 34 is not divisible by 4 (4a + 16 = 34 ⇒ 4a = 18, not an integer).\nStep 2: R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Write an algebraic proof for why “Think of a number x, triple it, add 12, divide by 3, subtract x” always gives 4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(3x + 12)/3 − x = (x + 4) − x = 4', true],
                    ['(3x + 12) − x = 2x + 12', false],
                    ['(3x + 4)/3 − x = 4', false],
                    ['3(x + 12)/3 = x + 12', false],
                ],
                'solution' => "Step 1: Triple x → 3x; add 12 → 3x + 12; divide by 3 → x + 4; subtract x → 4.\nAnswer: (3x + 12)/3 − x = (x + 4) − x = 4",
            ],
            [
                'name' => '[Board S2] Q22. Complete a 3-row pyramid whose top cell is 10, middle-left cell is 4, and bottom-left cell is 1.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Middle-right = 6; Bottom row = 1, 3, 3', true],
                    ['Middle-right = 6; Bottom row = 1, 3, 4', false],
                    ['Middle-right = 5; Bottom row = 1, 3, 2', false],
                    ['Middle-right = 6; Bottom row = 1, 4, 2', false],
                ],
                'solution' => "Step 1: Middle-right = 10 − 4 = 6.\nStep 2: Bottom-middle = 4 − 1 = 3; Bottom-right = 6 − 3 = 3.\nAnswer: Middle-right = 6; Bottom row = 1, 3, 3",
            ],
            [
                'name' => '[Board S2] Q23. Find the top number of a 4-row pyramid with bottom row 7, 18, 19, 6 without building the middle rows.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['124', true],
                    ['50', false],
                    ['114', false],
                    ['136', false],
                ],
                'solution' => "Step 1: Top = a + 3b + 3c + d = 7 + 3(18) + 3(19) + 6 = 7 + 54 + 57 + 6 = 124.\nAnswer: 124",
            ],
            [
                'name' => '[Board S2] Q24. What is the difference 83 − 38, and what quotient do you get on dividing by 9?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Difference = 45; Quotient = 5 (equal to 8 − 3)', true],
                    ['Difference = 45; Quotient = 9', false],
                    ['Difference = 36; Quotient = 4', false],
                    ['Difference = 54; Quotient = 6', false],
                ],
                'solution' => "Step 1: 83 − 38 = 45.\nStep 2: 45 ÷ 9 = 5 (which equals 8 − 3).\nAnswer: Difference = 45; Quotient = 5 (equal to 8 − 3)",
            ],
            [
                'name' => '[Board S2] Q25. In a 4-row pyramid with bottom row 9, 7, 5, 11, find the topmost number using a + 3b + 3c + d.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['56', true],
                    ['32', false],
                    ['64', false],
                    ['48', false],
                ],
                'solution' => "Step 1: 9 + 3(7) + 3(5) + 11 = 9 + 21 + 15 + 11 = 56.\nAnswer: 56",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Complete the 4-row pyramid where Top = 50, Row 3 right = 22, Bottom-left = 4, and Bottom-third = 6.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Row 3: 28, 22; Row 2: 13, 15, 7; Bottom row: 4, 9, 6, 1', true],
                    ['Row 3: 28, 22; Row 2: 12, 16, 6; Bottom row: 4, 8, 6, 0', false],
                    ['Row 3: 28, 22; Row 2: 14, 14, 8; Bottom row: 4, 8, 6, 4', false],
                    ['Row 3: 30, 20; Row 2: 15, 15, 5; Bottom row: 4, 11, 6, 1', false],
                ],
                'solution' => "Step 1: Row 3 left = 50 − 22 = 28.\nStep 2: Let Bottom-second = x. Then Row 2 left = 4+x and Row 2 middle = x+6, so (4+x) + (x+6) = 28 ⇒ 2x + 10 = 28 ⇒ x = 9.\nStep 3: Row 2 = 13, 15, 7 (since 22 − 15 = 7) and Bottom-right = 7 − 6 = 1.\nAnswer: Row 3: 28, 22; Row 2: 13, 15, 7; Bottom row: 4, 9, 6, 1",
            ],
            [
                'name' => '[Board S2] Q27. In a 10-column number grid (2, 3, ..., 10 in row 1; 12, 13, ..., 20 in row 2, etc.), a 2 × 2 square has top-left entry a. Write the algebraic sum of its 4 entries and find the entries if the sum is 110.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sum = 4a + 22; Entries: 22, 23, 32, 33', true],
                    ['Sum = 4a + 16; a = 21', false],
                    ['Sum = 4a + 20; a = 20', false],
                    ['Sum = 4a + 44; a = 14', false],
                ],
                'solution' => "Step 1: On a 10-column grid, the 4 entries are a, a+1, a+10, a+11, so Sum = 4a + 22.\nStep 2: Notice 4a + 22 = 110 gives a = 22 (entries 22, 23, 32, 33).\nAnswer: Sum = 4a + 22; For sum 110: a = 22 → 22, 23, 32, 33",
            ],
            [
                'name' => '[Board S2] Q28. Show algebraically why ab − ba = 9(a − b) when a > b, and check it for the number 92.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(10a + b) − (10b + a) = 9a − 9b = 9(a − b); For 92: 92 − 29 = 63 = 9(9 − 2)', true],
                    ['(10a + b) − (10b + a) = 11(a − b); For 92: 92 − 29 = 63', false],
                    ['(10a + b) − (10b + a) = 9(a + b); For 92: 92 − 29 = 99', false],
                    ['(10a + b) − (10b + a) = 10(a − b); For 92: 92 − 29 = 70', false],
                ],
                'solution' => "Step 1: ab = 10a + b and ba = 10b + a.\nStep 2: (10a + b) − (10b + a) = 9a − 9b = 9(a − b).\nStep 3: For 92: 92 − 29 = 63 = 9 × 7 = 9(9 − 2).\nAnswer: (10a + b) − (10b + a) = 9a − 9b = 9(a − b); For 92: 92 − 29 = 63 = 9(9 − 2)",
            ],
            [
                'name' => '[Board S2] Q29. A 3-digit number abc is repeated to make abcabc. Using algebra, prove why dividing abcabc by 7, then 11, then 13 always returns abc.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['abcabc = 1000(abc) + abc = 1001 × abc = (7 × 11 × 13) × abc, so dividing by 7, 11, and 13 leaves abc', true],
                    ['abcabc = 100 × abc + abc = 101 × abc', false],
                    ['abcabc = 999 × abc', false],
                    ['7 + 11 + 13 = 31 divides abcabc', false],
                ],
                'solution' => "Step 1: abcabc = 1000 × abc + abc = 1001 × abc.\nStep 2: Since 7 × 11 × 13 = 1001, dividing abcabc by 7, 11, and 13 divides by 1001 and returns abc.\nAnswer: abcabc = 1000(abc) + abc = 1001 × abc = (7 × 11 × 13) × abc, so dividing by 7, 11, and 13 leaves abc",
            ],
            [
                'name' => '[Board S2] Q30. Solve the Algebra Grid: Row 1 = [Circle, Diamond, Diamond] = 18; Row 2 = [Diamond, Circle, Circle] = 15. Find Circle, Diamond, and the sum of Row 3 = [Diamond, Circle, Circle] (or [Diamond, Diamond, Circle]).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Circle = 4, Diamond = 7; [Diamond, Circle, Circle] = 15 and [Diamond, Diamond, Circle] = 18', true],
                    ['Circle = 7, Diamond = 4; Row 3 = 18', false],
                    ['Circle = 5, Diamond = 6; Row 3 = 16', false],
                    ['Circle = 3, Diamond = 9; Row 3 = 15', false],
                ],
                'solution' => "Step 1: c + 2d = 18 and d + 2c = 15.\nStep 2: Adding gives 3(c + d) = 33 ⇒ c + d = 11.\nStep 3: d = 18 − 11 = 7, c = 11 − 7 = 4.\nAnswer: Circle = 4, Diamond = 7; [Diamond, Circle, Circle] = 15 and [Diamond, Diamond, Circle] = 18",
            ],
            [
                'name' => '[Board S2] Q31. A mother is 4 times her son’s age now. In 8 years, she will be 2.5 times his age. Find their present ages.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Son: 8 years, Mother: 32 years', true],
                    ['Son: 6 years, Mother: 24 years', false],
                    ['Son: 10 years, Mother: 40 years', false],
                    ['Son: 12 years, Mother: 48 years', false],
                ],
                'solution' => "Step 1: Let son = x, mother = 4x.\nStep 2: 4x + 8 = 2.5(x + 8) ⇒ 4x + 8 = 2.5x + 20 ⇒ 1.5x = 12 ⇒ x = 8.\nStep 3: Son = 8 years, Mother = 32 years.\nAnswer: Son: 8 years, Mother: 32 years",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. A farm has horses and hens with 70 heads and 196 legs. Solve this both (a) without letter-numbers (assuming all are hens first) and (b) using algebra.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['28 horses and 42 hens (all-hens legs = 140; extra 56 legs ÷ 2 = 28 horses)', true],
                    ['42 horses and 28 hens', false],
                    ['24 horses and 46 hens', false],
                    ['30 horses and 40 hens', false],
                ],
                'solution' => "Step 1 (Without algebra): If all 70 animals were hens, legs = 70 × 2 = 140. Extra legs = 196 − 140 = 56. Each horse adds 2 extra legs, so horses = 56 ÷ 2 = 28, and hens = 70 − 28 = 42.\nStep 2 (With algebra): 4h + 2(70 − h) = 196 ⇒ 2h + 140 = 196 ⇒ 2h = 56 ⇒ h = 28 horses, 42 hens.\nAnswer: 28 horses and 42 hens (all-hens legs = 140; extra 56 legs ÷ 2 = 28 horses)",
            ],
            [
                'name' => '[Board S2] Q33. A street-food stall has daily rent ₹4,000 and cost ₹15 per plate. (i) If 150 plates are sold per day, what selling price per plate gives a profit of ₹2,000? (ii) If customers pay ₹45 per plate, how many plates must be sold per day to earn ₹2,000 profit?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) ₹55 per plate; (ii) 200 plates', true],
                    ['(i) ₹50 per plate; (ii) 150 plates', false],
                    ['(i) ₹60 per plate; (ii) 180 plates', false],
                    ['(i) ₹55 per plate; (ii) 160 plates', false],
                ],
                'solution' => "Step 1: (i) Total cost for 150 plates = 4000 + 15(150) = ₹6,250. Required revenue = 6250 + 2000 = ₹8,250 ⇒ Price = 8250 ÷ 150 = ₹55.\nStep 2: (ii) Margin per plate = 45 − 15 = ₹30. Needed = 4000 + 2000 = ₹6,000 ⇒ Plates = 6000 ÷ 30 = 200.\nAnswer: (i) ₹55 per plate; (ii) 200 plates",
            ],
            [
                'name' => '[Board S2] Q34. In the 4-row pyramid with the first 4 Virahāṅka-Fibonacci numbers (1, 2, 3, 5) in the bottom row, find all entries. Then state what happens when the first n Virahāṅka-Fibonacci numbers are placed in the bottom row of an n-row pyramid (including n = 29).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Row 2: 3, 5, 8; Row 3: 8, 13; Top: 21; For n rows, every cell is a Virahāṅka-Fibonacci number and the top cell is the (2n − 1)th term (for n = 29, the 57th term)', true],
                    ['Row 2: 3, 5, 8; Row 3: 8, 13; Top: 21; For n = 29, the top cell is the 29th term', false],
                    ['Row 2: 2, 3, 5; Row 3: 5, 8; Top: 13; For n = 29, the top cell is the 58th term', false],
                    ['Only the bottom row contains Virahāṅka-Fibonacci numbers', false],
                ],
                'solution' => "Step 1: Each row shifts the Virahāṅka-Fibonacci sequence by 1 index, so every number in the pyramid belongs to the sequence.\nStep 2: For n = 4, top = 21 (the 7th term = 2×4 − 1). In general, for n rows, the top is the (2n − 1)th term (57th term for n = 29).\nAnswer: Row 2: 3, 5, 8; Row 3: 8, 13; Top: 21; For n rows, every cell is a Virahāṅka-Fibonacci number and the top cell is the (2n − 1)th term (for n = 29, the 57th term)",
            ],
            [
                'name' => '[Board S2] Q35. Suppose Karim starts with c₀ coins and the genie demands k coins after each round around the doubling tree. Write the expression for Karim’s coins after 3 rounds, find c₀ if k = 12 and Karim ends with 0 coins after Round 3, and state how the genie can always take all of Karim’s coins if it knows c₀.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['After 3 rounds: 8c₀ − 7k; For k = 12: c₀ = 10.5 (not integer; for k = 8: c₀ = 7); To take all coins in 3 rounds, genie sets k = 8c₀/7 (or k = 2c₀ to take all in 1 round)', true],
                    ['After 3 rounds: 6c₀ − 3k; To take all coins, genie sets k = c₀', false],
                    ['After 3 rounds: 8c₀ − 3k; To take all coins, genie sets k = 3c₀', false],
                    ['After 3 rounds: 4c₀ − 7k; Genie cannot take all coins', false],
                ],
                'solution' => "Step 1: Round 1: 2c₀ − k. Round 2: 4c₀ − 3k. Round 3: 8c₀ − 7k.\nStep 2: Setting 8c₀ − 7k = 0 gives k = 8c₀/7 for 3 rounds (or k = 2c₀ for 1 round).\nAnswer: After 3 rounds: 8c₀ − 7k; For k = 12: c₀ = 10.5 (not integer; for k = 8: c₀ = 7); To take all coins in 3 rounds, genie sets k = 8c₀/7 (or k = 2c₀ to take all in 1 round)",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Birthday Date Trick:\nShubham asks his friends to take their birth month M and day D, multiply M by 5, add 6, multiply by 4, add 9, multiply by 5, and add D.\n(i) If a friend reports 980, what is their birthday?\n(ii) If Shubham changes “add 9” to “add 5” while keeping all other steps the same, what number must he subtract at the end instead of 165?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 15th August (15/08); (ii) Subtract 145', true],
                    ['(i) 15th August; (ii) Subtract 161', false],
                    ['(i) 19th October; (ii) Subtract 125', false],
                    ['(i) 15th August; (ii) Subtract 170', false],
                ],
                'solution' => "Step 1: 980 − 165 = 815 ⇒ M = 8, D = 15 (15th August).\nStep 2: Changing +9 to +5 gives 5(4(5M + 6) + 5) + D = 5(20M + 29) + D = 100M + 145 + D, so subtract 145.\nAnswer: (i) For 980: 15th August (15/08); (ii) Subtract 145",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Number Pyramid Puzzle:\nA teacher gives a 4-row pyramid with bottom-left cells 5 and 7, bottom-third cell b, Row 3 left = 40, and Row 2 right = 9.\n(i) Find b (the third bottom cell).\n(ii) Find Row 3 right and the top cell.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) b = 21; (ii) Row 3 right = 37, Top = 77', true],
                    ['(i) b = 12; (ii) Top = 60', false],
                    ['(i) b = 15; (ii) Top = 55', false],
                    ['(i) b = 18; (ii) Top = 70', false],
                ],
                'solution' => "Step 1: Row 2 left = 5 + 7 = 12. Since Row 3 left = 40, Row 2 middle = 40 − 12 = 28.\nStep 2: b = 28 − 7 = 21.\nStep 3: Row 3 right = 28 + 9 = 37, so Top = 40 + 37 = 77 (and c = 9 − 21 = −12).\nAnswer: (i) b = 21; (ii) Row 3 right = 37, Top = 77",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Odd-Number Fraction Sequence:\nA student writes the fractions: F₁ = 1/3, F₂ = (1+3)/(5+7), F₃ = (1+3+5)/(7+9+11), F₄ = (1+3+5+7)/(9+11+13+15).\n(i) Evaluate the numerator and denominator of F₄.\n(ii) What is the simplified value of F₄ and Fₙ in general?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Numerator = 16, Denominator = 48; (ii) F₄ = 1/3, and Fₙ = 1/3 for all n ≥ 1', true],
                    ['(i) Numerator = 16, Denominator = 32; (ii) 1/2', false],
                    ['(i) Numerator = 15, Denominator = 45; (ii) 1/3', false],
                    ['(i) Numerator = 16, Denominator = 64; (ii) 1/4', false],
                ],
                'solution' => "Step 1: Numerator of F₄ = 1 + 3 + 5 + 7 = 4² = 16.\nStep 2: Denominator of F₄ = 9 + 11 + 13 + 15 = 8² − 4² = 64 − 16 = 48.\nStep 3: F₄ = 16/48 = 1/3, and in general Fₙ = n² / (3n²) = 1/3.\nAnswer: (i) Numerator = 16, Denominator = 48; (ii) F₄ = 1/3, and Fₙ = 1/3 for all n ≥ 1",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Algebra Play, Board Set-2',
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
