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

class Class8MathsPart2Chapter6AlgebraPlayBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. In the “Think of a Number” trick: think of x, double it, add 4, divide by 2, subtract x. What is the final result?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['x', false],
                    ['0', false],
                ],
                'solution' => "Step 1: (2x + 4)/2 − x = (x + 2) − x = 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S1] Q2. In the date trick (month M, day D), the final expression is 100M + 165 + D. If Mukta’s final answer is 291, what date did she choose?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['26th January (26/01)', true],
                    ['16th February (16/02)', false],
                    ['29th January (29/01)', false],
                    ['12th June (12/06)', false],
                ],
                'solution' => "Step 1: 291 − 165 = 126 = 100(1) + 26 ⇒ M = 1, D = 26 (26th January).\nAnswer: 26th January (26/01)",
            ],
            [
                'name' => '[Board S1] Q3. Using the same date trick (final = 100M + 165 + D), if the final answer is 1390, what is the date?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25th December (25/12)', true],
                    ['13th September (13/09)', false],
                    ['25th November (25/11)', false],
                    ['12th December (12/12)', false],
                ],
                'solution' => "Step 1: 1390 − 165 = 1225 ⇒ M = 12, D = 25 (25th December).\nAnswer: 25th December (25/12)",
            ],
            [
                'name' => '[Board S1] Q4. In a number pyramid where each cell is the sum of the two directly below it, if the bottom row is 1, 9, 4, what is the top number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['23', true],
                    ['14', false],
                    ['19', false],
                    ['27', false],
                ],
                'solution' => "Step 1: Middle row = (1+9, 9+4) = (10, 13).\nStep 2: Top = 10 + 13 = 23.\nAnswer: 23",
            ],
            [
                'name' => '[Board S1] Q5. For a 3-row number pyramid with bottom row a, b, c, what is the algebraic expression for the topmost cell?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a + 2b + c', true],
                    ['a + b + c', false],
                    ['2a + b + 2c', false],
                    ['a + 3b + c', false],
                ],
                'solution' => "Step 1: Middle row = (a + b) and (b + c).\nStep 2: Top = (a + b) + (b + c) = a + 2b + c.\nAnswer: a + 2b + c",
            ],
            [
                'name' => '[Board S1] Q6. Without building the whole 3-row pyramid, what is the top number if the bottom row is 4, 13, 8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['38', true],
                    ['25', false],
                    ['30', false],
                    ['42', false],
                ],
                'solution' => "Step 1: Top = a + 2b + c = 4 + 2(13) + 8 = 4 + 26 + 8 = 38.\nAnswer: 38",
            ],
            [
                'name' => '[Board S1] Q7. In the August 2025 calendar, a 2 × 2 grid has top-left date a. What is the sum of all 4 dates in the 2 × 2 grid?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4a + 16', true],
                    ['4a + 8', false],
                    ['4a + 14', false],
                    ['4a + 28', false],
                ],
                'solution' => "Step 1: The four dates are a, a+1, a+7, a+8.\nStep 2: Sum = 4a + 16.\nAnswer: 4a + 16",
            ],
            [
                'name' => '[Board S1] Q8. If the sum of a 2 × 2 calendar grid is 36, what is the top-left date a?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['6', false],
                    ['4', false],
                    ['7', false],
                ],
                'solution' => "Step 1: 4a + 16 = 36 ⇒ 4a = 20 ⇒ a = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S1] Q9. In an Algebra Grid, Row 1 has 3 blue squares summing to 27, and Row 2 has 2 red circles + 1 blue square summing to 19. What is the value of 1 red circle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['9', false],
                    ['7', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 3 blue squares = 27 ⇒ 1 blue square = 9.\nStep 2: 2 red circles + 9 = 19 ⇒ 2 red circles = 10 ⇒ 1 red circle = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S1] Q10. Using the digits 2, 3, and 5 once each in □□ × □, what is the largest product possible?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32 × 5 = 160', true],
                    ['52 × 3 = 156', false],
                    ['53 × 2 = 106', false],
                    ['35 × 2 = 70', false],
                ],
                'solution' => "Step 1: Using largest digit 5 as the multiplier and 32 as multiplicand gives 32 × 5 = 160 (larger than 52 × 3 = 156).\nAnswer: 32 × 5 = 160",
            ],
            [
                'name' => '[Board S1] Q11. Using the digits 1, 3, and 7 once each in □□ × □, what is the largest product possible?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['31 × 7 = 217', true],
                    ['71 × 3 = 213', false],
                    ['73 × 1 = 73', false],
                    ['17 × 3 = 51', false],
                ],
                'solution' => "Step 1: Place largest digit 7 as multiplier and remaining digits in decreasing order (31): 31 × 7 = 217.\nAnswer: 31 × 7 = 217",
            ],
            [
                'name' => '[Board S1] Q12. A 2-digit number ab (10a + b) is reversed to ba (10b + a). Their difference (ba − ab) is always divisible by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['11', false],
                    ['7', false],
                    ['5', false],
                ],
                'solution' => "Step 1: (10b + a) − (10a + b) = 9(b − a), which is always divisible by 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S1] Q13. If a 2-digit number ab is added to its reverse ba, the sum (ab + ba) is always divisible by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11', true],
                    ['9', false],
                    ['7', false],
                    ['13', false],
                ],
                'solution' => "Step 1: (10a + b) + (10b + a) = 11(a + b), which is always divisible by 11.\nAnswer: 11",
            ],
            [
                'name' => '[Board S1] Q14. For any 3-digit number abc, the cyclic sum abc + bca + cab equals 111(a + b + c). Since 111 = 3 × 37, this sum is always divisible by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Both 37 and 3', true],
                    ['37 only, not 3', false],
                    ['11 only', false],
                    ['7 only', false],
                ],
                'solution' => "Step 1: 111 = 3 × 37, so 111(a + b + c) = 3 × 37 × (a + b + c), divisible by both 37 and 3.\nAnswer: Both 37 and 3",
            ],
            [
                'name' => '[Board S1] Q15. Any 6-digit number of the form abcabc (formed by repeating a 3-digit number abc) is always divisible by 7, 11, and 13 because:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['abcabc = 1001 × abc and 7 × 11 × 13 = 1001', true],
                    ['abcabc = 999 × abc', false],
                    ['abcabc = 111 × abc', false],
                    ['7 + 11 + 13 = 31', false],
                ],
                'solution' => "Step 1: abcabc = 1000(abc) + abc = 1001 × abc, and 7 × 11 × 13 = 1001.\nAnswer: abcabc = 1001 × abc and 7 × 11 × 13 = 1001",
            ],
            [
                'name' => '[Board S1] Q16. A mother is 5 times her daughter’s age. In 6 years, the mother will be 3 times her daughter’s age. How old is the daughter now?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 years', true],
                    ['5 years', false],
                    ['8 years', false],
                    ['10 years', false],
                ],
                'solution' => "Step 1: Let daughter’s age be x, mother’s = 5x.\nStep 2: 5x + 6 = 3(x + 6) ⇒ 5x + 6 = 3x + 18 ⇒ 2x = 12 ⇒ x = 6 years.\nAnswer: 6 years",
            ],
            [
                'name' => '[Board S1] Q17. Evaluate the sequence of fractions: 1/3, (1+3)/(5+7), (1+3+5)/(7+9+11). Each fraction equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', true],
                    ['1/2', false],
                    ['2/3', false],
                    ['1/4', false],
                ],
                'solution' => "Step 1: 1/3 = 1/3; 4/12 = 1/3; 9/27 = 1/3.\nAnswer: 1/3",
            ],
            [
                'name' => '[Board S1] Q18. What is the Virahāṅka-Fibonacci sequence starting from 1, 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 2, 3, 5, 8, 13, ...', true],
                    ['1, 2, 4, 8, 16, ...', false],
                    ['1, 3, 5, 7, 9, ...', false],
                    ['1, 2, 3, 4, 5, ...', false],
                ],
                'solution' => "Step 1: Each term is the sum of the two preceding terms: 1, 2, 3, 5, 8, 13, ...\nAnswer: 1, 2, 3, 5, 8, 13, ...",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): In the “Think of a Number” trick (double, add 4, divide by 2, subtract original), the final answer is always 2.\nReason (R): Algebraically, (2x + 4)/2 − x simplifies to 2, independent of x.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and the algebraic simplification (2x + 4)/2 − x = 2 explains why the result is always 2.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): To get the largest product from digits p < q < r in □□ × □, we should form rq × p.\nReason (R): Expanding qp × r gives 10qr + pr, while rp × q gives 10qr + pq, and pr > pq since r > q.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because the largest product is qp × r (using the largest digit r as the multiplier), not rq × p.\nStep 2: R is true and proves why qp × r is the largest.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. How should you change Step 3 (“Add 4”) in the Think-of-a-Number trick (double, add ___, divide by 2, subtract original) so the final answer is always 5?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Change “Add 4” to “Add 10” (since (2x + 10)/2 − x = 5)', true],
                    ['Change “Add 4” to “Add 5”', false],
                    ['Change “Add 4” to “Add 8”', false],
                    ['Change “Add 4” to “Add 2”', false],
                ],
                'solution' => "Step 1: (2x + k)/2 − x = k/2.\nStep 2: Setting k/2 = 5 gives k = 10, so change “Add 4” to “Add 10”.\nAnswer: Change “Add 4” to “Add 10” (since (2x + 10)/2 − x = 5)",
            ],
            [
                'name' => '[Board S1] Q22. In the date trick (final = 100M + 165 + D), find the dates if the final answers are (i) 394 and (ii) 296.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 29th February (29/02); (ii) 31st January (31/01)', true],
                    ['(i) 9th March; (ii) 6th February', false],
                    ['(i) 29th March; (ii) 31st February', false],
                    ['(i) 19th February; (ii) 21st January', false],
                ],
                'solution' => "Step 1: 394 − 165 = 229 ⇒ M = 2, D = 29 (29th February).\nStep 2: 296 − 165 = 131 ⇒ M = 1, D = 31 (31st January).\nAnswer: (i) 29th February (29/02); (ii) 31st January (31/01)",
            ],
            [
                'name' => '[Board S1] Q23. Fill in the missing bottom middle number c in a 3-row pyramid with top = 60, bottom-left = 12, and bottom-right = 8.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['c = 20 (middle row: 32 and 28)', true],
                    ['c = 40', false],
                    ['c = 10', false],
                    ['c = 16', false],
                ],
                'solution' => "Step 1: Top = a + 2b + c_right = 12 + 2c + 8 = 20 + 2c = 60.\nStep 2: 2c = 40 ⇒ c = 20.\nAnswer: c = 20 (middle row: 32 and 28)",
            ],
            [
                'name' => '[Board S1] Q24. Fill the digits 3, 5, and 9 in □□ × □ to make the largest product possible.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['53 × 9 = 477', true],
                    ['95 × 3 = 285', false],
                    ['93 × 5 = 465', false],
                    ['35 × 9 = 315', false],
                ],
                'solution' => "Step 1: Largest digit 9 is the multiplier; remaining digits in decreasing order give 53.\nStep 2: 53 × 9 = 477.\nAnswer: 53 × 9 = 477",
            ],
            [
                'name' => '[Board S1] Q25. In Mukta’s 2-digit difference trick (dividing |ba − ab| by 9), what is the quotient?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['The positive difference between the two digits, |b − a|', true],
                    ['The sum of the two digits, a + b', false],
                    ['The product of the two digits, ab', false],
                    ['Always 9', false],
                ],
                'solution' => "Step 1: |ba − ab| = 9|b − a|.\nStep 2: Dividing by 9 gives |b − a|, the difference between the two digits.\nAnswer: The positive difference between the two digits, |b − a|",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Write an algebraic expression for the topmost cell of a 4-row number pyramid whose bottom row is a, b, c, d, and use it to find the top number when the bottom row is 8, 19, 21, 13.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['a + 3b + 3c + d; Top = 141', true],
                    ['a + 2b + 2c + d; Top = 101', false],
                    ['a + 3b + 3c + d; Top = 121', false],
                    ['a + 4b + 4c + d; Top = 181', false],
                ],
                'solution' => "Step 1: Row 2: a+b, b+c, c+d. Row 3: a+2b+c, b+2c+d. Row 4 (top): a + 3b + 3c + d.\nStep 2: For 8, 19, 21, 13: 8 + 3(19) + 3(21) + 13 = 8 + 57 + 63 + 13 = 141.\nAnswer: a + 3b + 3c + d; Top = 141",
            ],
            [
                'name' => '[Board S1] Q27. If the first three Virahāṅka-Fibonacci numbers (1, 2, 3) are written in the bottom row of a 3-row pyramid, fill in the pyramid and state whether all numbers in the pyramid are Virahāṅka-Fibonacci numbers.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Middle row: 3, 5; Top: 8; Yes, all numbers (1, 2, 3, 5, 8) are Virahāṅka-Fibonacci numbers', true],
                    ['Middle row: 3, 5; Top: 9; No, 9 is not a Virahāṅka-Fibonacci number', false],
                    ['Middle row: 4, 5; Top: 9; No', false],
                    ['Middle row: 2, 3; Top: 5; Yes', false],
                ],
                'solution' => "Step 1: Bottom row: 1, 2, 3. Middle row: 1+2 = 3 and 2+3 = 5. Top: 3+5 = 8.\nStep 2: Every number (1, 2, 3, 5, 8) is a Virahāṅka-Fibonacci number.\nAnswer: Middle row: 3, 5; Top: 8; Yes, all numbers (1, 2, 3, 5, 8) are Virahāṅka-Fibonacci numbers",
            ],
            [
                'name' => '[Board S1] Q28. A farm has horses and hens. Total heads = 55 and total legs = 150. Find the number of horses and hens.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['20 horses and 35 hens', true],
                    ['25 horses and 30 hens', false],
                    ['15 horses and 40 hens', false],
                    ['30 horses and 25 hens', false],
                ],
                'solution' => "Step 1: Let horses = h, hens = 55 − h.\nStep 2: 4h + 2(55 − h) = 150 ⇒ 2h + 110 = 150 ⇒ 2h = 40 ⇒ h = 20 horses.\nStep 3: Hens = 55 − 20 = 35.\nAnswer: 20 horses and 35 hens",
            ],
            [
                'name' => '[Board S1] Q29. Gauri says to Naina, “You have twice as many cows as I do.” Naina replies, “If I gave you 3 of my cows, we would each have the same number.” How many cows do Gauri and Naina have?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Gauri: 6 cows, Naina: 12 cows', true],
                    ['Gauri: 3 cows, Naina: 6 cows', false],
                    ['Gauri: 8 cows, Naina: 16 cows', false],
                    ['Gauri: 4 cows, Naina: 8 cows', false],
                ],
                'solution' => "Step 1: Let Gauri = g, Naina = 2g.\nStep 2: 2g − 3 = g + 3 ⇒ g = 6.\nStep 3: Gauri has 6 cows and Naina has 12 cows.\nAnswer: Gauri: 6 cows, Naina: 12 cows",
            ],
            [
                'name' => '[Board S1] Q30. Using algebra, explain why (1 + 3 + ... + (2n − 1)) / ((2n + 1) + ... + (4n − 1)) always equals 1/3 for any n ≥ 1.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Numerator = sum of first n odd numbers = n²; Denominator = (sum of first 2n odd numbers) − (sum of first n odd numbers) = (2n)² − n² = 3n²; Ratio = n²/(3n²) = 1/3', true],
                    ['Numerator = 2n; Denominator = 6n; Ratio = 1/3', false],
                    ['Numerator = n; Denominator = 3n; Ratio = 1/3', false],
                    ['Numerator = n²; Denominator = 4n²; Ratio = 1/4', false],
                ],
                'solution' => "Step 1: Sum of the first k odd numbers is k².\nStep 2: Numerator = n². Denominator = (2n)² − n² = 4n² − n² = 3n².\nStep 3: Ratio = n² / (3n²) = 1/3.\nAnswer: Numerator = sum of first n odd numbers = n²; Denominator = (sum of first 2n odd numbers) − (sum of first n odd numbers) = (2n)² − n² = 3n²; Ratio = n²/(3n²) = 1/3",
            ],
            [
                'name' => '[Board S1] Q31. Prove algebraically that for any 3-digit number abc, the sum abc + bca + cab is always divisible by 37 and 3.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['abc + bca + cab = 111a + 111b + 111c = 111(a + b + c) = 3 × 37 × (a + b + c)', true],
                    ['abc + bca + cab = 100(a + b + c)', false],
                    ['abc + bca + cab = 99(a + b + c)', false],
                    ['abc + bca + cab = 37(a + b + c)', false],
                ],
                'solution' => "Step 1: (100a+10b+c) + (100b+10c+a) + (100c+10a+b) = 111a + 111b + 111c = 111(a + b + c).\nStep 2: Since 111 = 3 × 37, the sum is divisible by both 37 and 3.\nAnswer: abc + bca + cab = 111a + 111b + 111c = 111(a + b + c) = 3 × 37 × (a + b + c)",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. A person has some flowers and visits 3 shrines, each with a magical pond that doubles the flowers dipped in it. He dips all flowers in pond 1, places x flowers in shrine 1; dips the rest in pond 2, places x in shrine 2; dips the rest in pond 3, and places all (equal to x) in shrine 3. Find the initial number of flowers (in smallest positive integer form) and x placed in each shrine.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Started with 7 flowers; placed 8 flowers in each shrine (or any multiple 7k and 8k)', true],
                    ['Started with 8 flowers; placed 7 flowers in each shrine', false],
                    ['Started with 5 flowers; placed 6 flowers in each shrine', false],
                    ['Started with 9 flowers; placed 10 flowers in each shrine', false],
                ],
                'solution' => "Step 1: Let initial flowers = f and each shrine receive x.\nStep 2: After shrine 1: 2f − x. After shrine 2: 2(2f − x) − x = 4f − 3x. After pond 3: 2(4f − 3x) = 8f − 6x = x ⇒ 8f = 7x.\nStep 3: Smallest positive integer solution: f = 7 flowers initially, x = 8 flowers per shrine.\nAnswer: Started with 7 flowers; placed 8 flowers in each shrine (or any multiple 7k and 8k)",
            ],
            [
                'name' => '[Board S1] Q33. A dosa cart has daily rent ₹5,000 and ingredient/fuel cost ₹10 per dosa. (i) If 100 dosas are sold in a day, what should the selling price per dosa be to make a profit of ₹2,000? (ii) If customers pay only ₹50 per dosa, how many dosas must be sold in a day to make a profit of ₹2,000?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) ₹80 per dosa; (ii) 175 dosas', true],
                    ['(i) ₹70 per dosa; (ii) 140 dosas', false],
                    ['(i) ₹80 per dosa; (ii) 150 dosas', false],
                    ['(i) ₹60 per dosa; (ii) 200 dosas', false],
                ],
                'solution' => "Step 1: (i) Total cost for 100 dosas = 5000 + 10(100) = ₹6,000. Required revenue = 6000 + 2000 = ₹8,000 ⇒ Price = 8000 ÷ 100 = ₹80.\nStep 2: (ii) Profit per dosa over variable cost = 50 − 10 = ₹40. Needed to cover ₹5,000 rent + ₹2,000 profit = ₹7,000 ⇒ Dosas = 7000 ÷ 40 = 175.\nAnswer: (i) ₹80 per dosa; (ii) 175 dosas",
            ],
            [
                'name' => '[Board S1] Q34. Prove algebraically that for any three digits p < q < r placed in □□ × □, the largest product is qp × r. Verify this for the digits 4, 6, 8.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Among rq×p, rp×q, qp×r, we have rp×q > rq×p (since q > p) and qp×r = 10qr + pr > 10qr + pq = rp×q (since r > q); for 4,6,8: 64 × 8 = 512', true],
                    ['Largest product is rq × p; for 4,6,8: 86 × 4 = 344', false],
                    ['Largest product is rp × q; for 4,6,8: 84 × 6 = 504', false],
                    ['Largest product is pq × r; for 4,6,8: 46 × 8 = 368', false],
                ],
                'solution' => "Step 1: For any multiplier, placing the larger remaining digit in the tens place gives a bigger product, leaving rq×p, rp×q, and qp×r.\nStep 2: Since q > p, rp×q > rq×p. Next, qp×r = 10qr + pr vs rp×q = 10rq + pq; since r > q, pr > pq, so qp×r is largest.\nStep 3: For 4, 6, 8: 64 × 8 = 512 (> 84 × 6 = 504).\nAnswer: Among rq×p, rp×q, qp×r, we have rp×q > rq×p (since q > p) and qp×r = 10qr + pr > 10qr + pq = rp×q (since r > q); for 4,6,8: 64 × 8 = 512",
            ],
            [
                'name' => '[Board S1] Q35. Solve the Algebra Grid: Row 1 has [Blue Square, Blue Square, Red Circle] = 27; Row 2 has [Red Circle, Red Circle, Blue Square] = 21. Find the values of Blue Square and Red Circle, and find the sum of Row 3 = [Red Circle, Blue Square, Red Circle].',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Blue Square = 11, Red Circle = 5; Row 3 sum = 21', true],
                    ['Blue Square = 9, Red Circle = 6; Row 3 sum = 21', false],
                    ['Blue Square = 10, Red Circle = 7; Row 3 sum = 24', false],
                    ['Blue Square = 12, Red Circle = 3; Row 3 sum = 18', false],
                ],
                'solution' => "Step 1: Let Blue Square = s, Red Circle = c. 2s + c = 27 and 2c + s = 21.\nStep 2: Adding gives 3(s + c) = 48 ⇒ s + c = 16.\nStep 3: s = 27 − 16 = 11 and c = 16 − 11 = 5.\nStep 4: Row 3 = c + s + c = 5 + 11 + 5 = 21.\nAnswer: Blue Square = 11, Red Circle = 5; Row 3 sum = 21",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Karim and the Genie:\nKarim meets a genie who says each round around a banyan tree doubles his coins, provided Karim pays the genie 8 coins after each round. After 3 rounds, Karim is left with 8 coins (which he owes the genie) and ends with 0 coins.\n(i) How many coins did Karim initially have?\n(ii) For what cost per round should Karim agree if he wants his coins to increase?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 7 coins initially; (ii) Less than his initial coins (less than 7 coins per round)', true],
                    ['(i) 8 coins initially; (ii) 8 coins per round', false],
                    ['(i) 6 coins initially; (ii) More than 8 coins per round', false],
                    ['(i) 10 coins initially; (ii) Exactly 10 coins per round', false],
                ],
                'solution' => "Step 1: Let initial coins = x. After 3 rounds: 2(2(2x − 8) − 8) − 8 = 8x − 56 = 0 ⇒ 8x = 56 ⇒ x = 7 coins.\nStep 2: After round 1, Karim has 2x − c; for coins to increase, 2x − c > x ⇒ c < x (cost must be less than his initial coins).\nAnswer: (i) 7 coins initially; (ii) Less than his initial coins (less than 7 coins per round)",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Virahāṅka-Fibonacci Number Pyramid:\nA student places the first 4 Virahāṅka-Fibonacci numbers (1, 2, 3, 5) in the bottom row of a 4-row number pyramid.\n(i) Fill in the remaining rows up to the top cell.\n(ii) Are all numbers in the pyramid Virahāṅka-Fibonacci numbers, and what is the top number for an n-row pyramid starting with the first n Virahāṅka-Fibonacci numbers?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Row 2: 3, 5, 8; Row 3: 8, 13; Top: 21; (ii) Yes, all are Virahāṅka-Fibonacci numbers; Top = (2n − 1)th term', true],
                    ['(i) Row 2: 3, 5, 8; Row 3: 8, 12; Top: 20; (ii) No', false],
                    ['(i) Row 2: 2, 3, 5; Row 3: 5, 8; Top: 13; (ii) Yes, nth term', false],
                    ['(i) Row 2: 4, 6, 8; Row 3: 10, 14; Top: 24; (ii) No', false],
                ],
                'solution' => "Step 1: Row 1: 1, 2, 3, 5. Row 2: 3, 5, 8. Row 3: 8, 13. Row 4 (top): 21.\nStep 2: Every entry (1, 2, 3, 5, 8, 13, 21) is a Virahāṅka-Fibonacci number! For n rows, the top is the (2n − 1)th Virahāṅka-Fibonacci number (here 7th = 21).\nAnswer: (i) Row 2: 3, 5, 8; Row 3: 8, 13; Top: 21; (ii) Yes, all are Virahāṅka-Fibonacci numbers; Top = (2n − 1)th term",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Calendar Magic & 6-Digit Divisibility:\nTwo friends play number games: first, a 2 × 2 calendar grid has sum 68; second, a friend picks a 3-digit number 429 and forms 429429.\n(i) Find the 4 dates in the 2 × 2 calendar grid.\n(ii) What is the result of dividing 429429 by 7, then by 11, and finally by 13?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 13, 14, 20, 21; (ii) 429', true],
                    ['(i) 12, 13, 19, 20; (ii) 429', false],
                    ['(i) 13, 14, 20, 21; (ii) 1001', false],
                    ['(i) 14, 15, 21, 22; (ii) 429429', false],
                ],
                'solution' => "Step 1: 4a + 16 = 68 ⇒ 4a = 52 ⇒ a = 13. Dates = 13, 14, 20, 21.\nStep 2: Since 7 × 11 × 13 = 1001 and 429429 = 429 × 1001, dividing by 7, 11, and 13 returns 429.\nAnswer: (i) 13, 14, 20, 21; (ii) 429",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Algebra Play, Board Set-1',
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
