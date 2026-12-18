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

class Class8MathsPart2Chapter6AlgebraPlayBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. In a “Think of a Number” trick: think of x, multiply by 4, add 12, divide by 4, subtract x. What is the final result?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['12', false],
                    ['4', false],
                    ['x + 3', false],
                ],
                'solution' => "Step 1: (4x + 12)/4 − x = (x + 3) − x = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S5] Q2. In Mukta’s date trick (final = 100M + 165 + D), if the final answer is 1185, what date was chosen?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20th October (20/10)', true],
                    ['18th November (18/11)', false],
                    ['25th October (25/10)', false],
                    ['10th December (10/12)', false],
                ],
                'solution' => "Step 1: 1185 − 165 = 1020 ⇒ M = 10, D = 20 (20th October).\nAnswer: 20th October (20/10)",
            ],
            [
                'name' => '[Board S5] Q3. In a 3-row pyramid with bottom row 2, 7, 5, what is the topmost number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21', true],
                    ['14', false],
                    ['19', false],
                    ['24', false],
                ],
                'solution' => "Step 1: Top = 2 + 2(7) + 5 = 2 + 14 + 5 = 21.\nAnswer: 21",
            ],
            [
                'name' => '[Board S5] Q4. A 4-row pyramid has bottom row 2, 5, 3, 4. What is the topmost number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', true],
                    ['14', false],
                    ['26', false],
                    ['34', false],
                ],
                'solution' => "Step 1: Top = 2 + 3(5) + 3(3) + 4 = 2 + 15 + 9 + 4 = 30.\nAnswer: 30",
            ],
            [
                'name' => '[Board S5] Q5. If the first 3 Virahāṅka-Fibonacci numbers (1, 2, 3) are placed in the bottom row of a 3-row pyramid, what is the top number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['5', false],
                    ['13', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Middle row: 3, 5; Top = 3 + 5 = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S5] Q6. In a calendar, if a 2 × 2 grid has top-left date 17, what is the sum of its 4 dates?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['84', true],
                    ['68', false],
                    ['76', false],
                    ['92', false],
                ],
                'solution' => "Step 1: Sum = 4(17) + 16 = 68 + 16 = 84.\nAnswer: 84",
            ],
            [
                'name' => '[Board S5] Q7. Using the digits 4, 5, and 8 once each in □□ × □, what is the largest product possible?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['54 × 8 = 432', true],
                    ['85 × 4 = 340', false],
                    ['84 × 5 = 420', false],
                    ['45 × 8 = 360', false],
                ],
                'solution' => "Step 1: Largest digit 8 as multiplier and 54 as multiplicand gives 54 × 8 = 432.\nAnswer: 54 × 8 = 432",
            ],
            [
                'name' => '[Board S5] Q8. A 2-digit number ab (with a ≠ b) is reversed to ba. Their positive difference |ab − ba| is always a multiple of:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['11', false],
                    ['7', false],
                    ['13', false],
                ],
                'solution' => "Step 1: |ab − ba| = 9|a − b|, always a multiple of 9.\nAnswer: 9",
            ],
            [
                'name' => '[Board S5] Q9. If a 2-digit number is 64 and we add its reverse 46, what is (64 + 46) ÷ 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['2', false],
                    ['11', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 64 + 46 = 110; 110 ÷ 11 = 10 (= 6 + 4).\nAnswer: 10",
            ],
            [
                'name' => '[Board S5] Q10. For any 3-digit number abc, what is abc + bca + cab equal to?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['111(a + b + c)', true],
                    ['100(a + b + c)', false],
                    ['99(a + b + c)', false],
                    ['37(a + b + c)', false],
                ],
                'solution' => "Step 1: (100a+10b+c) + (100b+10c+a) + (100c+10a+b) = 111(a + b + c).\nAnswer: 111(a + b + c)",
            ],
            [
                'name' => '[Board S5] Q11. What is 912912 ÷ 1001?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['912', true],
                    ['1001', false],
                    ['77', false],
                    ['143', false],
                ],
                'solution' => "Step 1: 912912 = 912 × 1001, so dividing by 1001 gives 912.\nAnswer: 912",
            ],
            [
                'name' => '[Board S5] Q12. A farm has 50 heads (horses and hens) and 136 legs. How many horses are on the farm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18 horses', true],
                    ['32 horses', false],
                    ['20 horses', false],
                    ['16 horses', false],
                ],
                'solution' => "Step 1: All-hens legs = 50 × 2 = 100. Extra legs = 136 − 100 = 36 ⇒ Horses = 36 ÷ 2 = 18.\nAnswer: 18 horses",
            ],
            [
                'name' => '[Board S5] Q13. In Question 12 (50 heads, 136 legs), how many hens are on the farm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32 hens', true],
                    ['18 hens', false],
                    ['30 hens', false],
                    ['34 hens', false],
                ],
                'solution' => "Step 1: Hens = 50 − 18 = 32.\nAnswer: 32 hens",
            ],
            [
                'name' => '[Board S5] Q14. A dosa cart has ₹5,000 daily rent and ₹10 cost per dosa. If the selling price is ₹50 per dosa, what is the profit per dosa above variable cost?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹40', true],
                    ['₹50', false],
                    ['₹10', false],
                    ['₹60', false],
                ],
                'solution' => "Step 1: Contribution per dosa = 50 − 10 = ₹40.\nAnswer: ₹40",
            ],
            [
                'name' => '[Board S5] Q15. Evaluate (1 + 3 + 5 + 7 + 9) / (11 + 13 + 15 + 17 + 19):',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', true],
                    ['1/2', false],
                    ['25/85', false],
                    ['1/4', false],
                ],
                'solution' => "Step 1: 25 / 75 = 1/3.\nAnswer: 1/3",
            ],
            [
                'name' => '[Board S5] Q16. In an Algebra Grid, Row 1 = [A, A, A] = 24 and Row 2 = [B, B, A] = 20. What is B?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['8', false],
                    ['4', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 3A = 24 ⇒ A = 8.\nStep 2: 2B + 8 = 20 ⇒ 2B = 12 ⇒ B = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S5] Q17. In the 3-shrine doubling pond puzzle, if a person starts with 7 flowers, how many flowers are in their hand right after dipping in Pond 1 (before placing in Shrine 1)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['14 flowers', true],
                    ['7 flowers', false],
                    ['8 flowers', false],
                    ['6 flowers', false],
                ],
                'solution' => "Step 1: Pond 1 doubles the 7 flowers to 2 × 7 = 14 flowers.\nAnswer: 14 flowers",
            ],
            [
                'name' => '[Board S5] Q18. Karim starts with 7 coins and pays 8 coins per round around the doubling tree. After Round 3 (doubling and paying 8), how many coins does he have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0 coins', true],
                    ['8 coins', false],
                    ['4 coins', false],
                    ['2 coins', false],
                ],
                'solution' => "Step 1: Round 1: 14−8=6; Round 2: 12−8=4; Round 3: 8−8=0 coins.\nAnswer: 0 coins",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): For any n ≥ 1, the ratio (1 + 3 + ... + (2n−1)) / ((2n+1) + ... + (4n−1)) equals 1/3.\nReason (R): The numerator is n² and the denominator is (2n)² − n² = 3n².",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and n²/(3n²) = 1/3 proves A.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): In the date trick (100M + 165 + D), the last two digits after subtracting 165 always give the month M.\nReason (R): Since day D is at most 31 (two digits), 100M shifts M to the hundreds/thousands place and D occupies the last two digits.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because the last two digits give the DAY D, while the digits before them give the MONTH M.\nStep 2: R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S5] Q21. Write an algebraic proof showing that “Think of x, multiply by 5, add 20, divide by 5, subtract x” always gives 4.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(5x + 20)/5 − x = (x + 4) − x = 4', true],
                    ['(5x + 20) − x = 4x + 20', false],
                    ['(5x + 4)/5 − x = 4', false],
                    ['5(x + 20)/5 = x + 20', false],
                ],
                'solution' => "Step 1: (5x + 20)/5 − x = x + 4 − x = 4.\nAnswer: (5x + 20)/5 − x = (x + 4) − x = 4",
            ],
            [
                'name' => '[Board S5] Q22. Find the date if the final answer in Mukta’s date trick (100M + 165 + D) is 479.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['14th March (14/03)', true],
                    ['14th April (14/04)', false],
                    ['24th March (24/03)', false],
                    ['4th March (04/03)', false],
                ],
                'solution' => "Step 1: 479 − 165 = 314 ⇒ M = 3, D = 14 (14th March).\nAnswer: 14th March (14/03)",
            ],
            [
                'name' => '[Board S5] Q23. Find the topmost number of a 3-row pyramid with bottom row 8, 12, 10 without building the middle row.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['42', true],
                    ['30', false],
                    ['40', false],
                    ['44', false],
                ],
                'solution' => "Step 1: Top = 8 + 2(12) + 10 = 8 + 24 + 10 = 42.\nAnswer: 42",
            ],
            [
                'name' => '[Board S5] Q24. Fill the digits 2, 6, and 7 in □□ × □ to get the largest possible product.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['62 × 7 = 434', true],
                    ['76 × 2 = 152', false],
                    ['72 × 6 = 432', false],
                    ['26 × 7 = 182', false],
                ],
                'solution' => "Step 1: Largest digit 7 as multiplier and 62 as multiplicand gives 62 × 7 = 434.\nAnswer: 62 × 7 = 434",
            ],
            [
                'name' => '[Board S5] Q25. In a calendar, a 2 × 2 grid has sum 92. Find the 4 dates in the grid.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['19, 20, 26, 27', true],
                    ['18, 19, 25, 26', false],
                    ['20, 21, 27, 28', false],
                    ['17, 18, 24, 25', false],
                ],
                'solution' => "Step 1: 4a + 16 = 92 ⇒ 4a = 76 ⇒ a = 19.\nStep 2: Dates = 19, 20, 26, 27.\nAnswer: 19, 20, 26, 27",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S5] Q26. Find the topmost number of a 4-row pyramid with bottom row 6, 10, 14, 8 without building the middle rows.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['86', true],
                    ['38', false],
                    ['76', false],
                    ['96', false],
                ],
                'solution' => "Step 1: Top = a + 3b + 3c + d = 6 + 3(10) + 3(14) + 8 = 6 + 30 + 42 + 8 = 86.\nAnswer: 86",
            ],
            [
                'name' => '[Board S5] Q27. In a 10-column number grid (rows increasing by 10), a 2 × 2 square has top-left entry a. Write its algebraic sum and find the 4 entries if the sum is 150.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sum = 4a + 22; Entries: 32, 33, 42, 43', true],
                    ['Sum = 4a + 16; Entries: 33, 34, 43, 44', false],
                    ['Sum = 4a + 22; Entries: 30, 31, 40, 41', false],
                    ['Sum = 4a + 20; Entries: 32, 33, 42, 43', false],
                ],
                'solution' => "Step 1: Entries are a, a+1, a+10, a+11 ⇒ Sum = 4a + 22.\nStep 2: 4a + 22 = 150 ⇒ 4a = 128 ⇒ a = 32.\nStep 3: Entries = 32, 33, 42, 43.\nAnswer: Sum = 4a + 22; Entries: 32, 33, 42, 43",
            ],
            [
                'name' => '[Board S5] Q28. Show algebraically why ab + ba is always divisible by 11, and find the quotient when 85 + 58 is divided by 11.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(10a + b) + (10b + a) = 11(a + b); Quotient = 13 (= 8 + 5)', true],
                    ['(10a + b) + (10b + a) = 9(a + b); Quotient = 13', false],
                    ['(10a + b) + (10b + a) = 11(a − b); Quotient = 3', false],
                    ['(10a + b) + (10b + a) = 11(a + b); Quotient = 11', false],
                ],
                'solution' => "Step 1: (10a + b) + (10b + a) = 11(a + b).\nStep 2: 85 + 58 = 143; 143 ÷ 11 = 13 = 8 + 5.\nAnswer: (10a + b) + (10b + a) = 11(a + b); Quotient = 13 (= 8 + 5)",
            ],
            [
                'name' => '[Board S5] Q29. A farm has 55 heads (horses and hens) and 150 legs. Solve without letter-numbers (starting with all hens) to find the number of horses and hens.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['All-hens legs = 110; Extra legs = 150 − 110 = 40 ⇒ 20 horses and 35 hens', true],
                    ['All-hens legs = 110; Extra legs = 40 ⇒ 40 horses and 15 hens', false],
                    ['All-hens legs = 100; Extra legs = 50 ⇒ 25 horses and 30 hens', false],
                    ['All-hens legs = 120; Extra legs = 30 ⇒ 15 horses and 40 hens', false],
                ],
                'solution' => "Step 1: If all 55 were hens, total legs = 55 × 2 = 110.\nStep 2: Extra legs = 150 − 110 = 40. Each horse adds 2 extra legs, so horses = 40 ÷ 2 = 20.\nStep 3: Hens = 55 − 20 = 35.\nAnswer: All-hens legs = 110; Extra legs = 150 − 110 = 40 ⇒ 20 horses and 35 hens",
            ],
            [
                'name' => '[Board S5] Q30. A father is 6 times his son’s age now. In 5 years, he will be 3.5 times his son’s age. Find their present ages.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Son: 5 years, Father: 30 years', true],
                    ['Son: 4 years, Father: 24 years', false],
                    ['Son: 6 years, Father: 36 years', false],
                    ['Son: 8 years, Father: 48 years', false],
                ],
                'solution' => "Step 1: Let son = x, father = 6x.\nStep 2: 6x + 5 = 3.5(x + 5) ⇒ 6x + 5 = 3.5x + 17.5 ⇒ 2.5x = 12.5 ⇒ x = 5.\nStep 3: Son = 5 years, Father = 30 years.\nAnswer: Son: 5 years, Father: 30 years",
            ],
            [
                'name' => '[Board S5] Q31. Prove algebraically why any 6-digit number abcabc is divisible by 7, 11, and 13, and verify for 215215.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['abcabc = 1001 × abc = 7 × 11 × 13 × abc; 215215 ÷ 7 ÷ 11 ÷ 13 = 215', true],
                    ['abcabc = 999 × abc; 215215 ÷ 1001 = 210', false],
                    ['abcabc = 111 × abc; 215215 ÷ 1001 = 215', false],
                    ['abcabc = 1000 × abc; not divisible by 13', false],
                ],
                'solution' => "Step 1: abcabc = 1000(abc) + abc = 1001 × abc = (7 × 11 × 13) × abc.\nStep 2: 215215 ÷ 7 = 30745; 30745 ÷ 11 = 2795; 2795 ÷ 13 = 215.\nAnswer: abcabc = 1001 × abc = 7 × 11 × 13 × abc; 215215 ÷ 7 ÷ 11 ÷ 13 = 215",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S5] Q32. A person visits 3 shrines with magical doubling ponds and places 32 flowers in each shrine, finishing with 0 flowers. Find the initial number of flowers and trace the flowers after each pond and shrine.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Started with 28 flowers (Pond 1: 56−32=24; Pond 2: 48−32=16; Pond 3: 32−32=0)', true],
                    ['Started with 32 flowers', false],
                    ['Started with 24 flowers', false],
                    ['Started with 30 flowers', false],
                ],
                'solution' => "Step 1: Using 8f = 7x with x = 32: 8f = 7 × 32 = 224 ⇒ f = 28 flowers.\nStep 2: Trace: 28 → 56 − 32 = 24 → 48 − 32 = 16 → 32 − 32 = 0.\nAnswer: Started with 28 flowers (Pond 1: 56−32=24; Pond 2: 48−32=16; Pond 3: 32−32=0)",
            ],
            [
                'name' => '[Board S5] Q33. A dosa cart has daily rent ₹5,000 and cost ₹10 per dosa. (i) If 100 dosas are sold per day, what selling price per dosa gives a profit of ₹2,000? (ii) If customers pay ₹50 per dosa, how many dosas must be sold per day to make a profit of ₹2,000?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) ₹80 per dosa; (ii) 175 dosas', true],
                    ['(i) ₹70 per dosa; (ii) 150 dosas', false],
                    ['(i) ₹80 per dosa; (ii) 140 dosas', false],
                    ['(i) ₹75 per dosa; (ii) 175 dosas', false],
                ],
                'solution' => "Step 1: (i) Cost = 5000 + 10(100) = ₹6,000. Revenue = 6000 + 2000 = ₹8,000 ⇒ Price = 8000 ÷ 100 = ₹80.\nStep 2: (ii) Margin = 50 − 10 = ₹40/dosa. Needed = 5000 + 2000 = ₹7,000 ⇒ Dosas = 7000 ÷ 40 = 175.\nAnswer: (i) ₹80 per dosa; (ii) 175 dosas",
            ],
            [
                'name' => '[Board S5] Q34. Prove algebraically that for any 3-digit number abc, the cyclic sum abc + bca + cab is always divisible by both 37 and 3, and verify for abc = 345.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Sum = 111(a + b + c) = 3 × 37 × (a + b + c); For 345: 345 + 453 + 534 = 1332 = 3 × 37 × 12', true],
                    ['Sum = 100(a + b + c); For 345: 1332', false],
                    ['Sum = 37(a + b + c); For 345: 1221', false],
                    ['Sum = 111(a + b + c), divisible by 37 only', false],
                ],
                'solution' => "Step 1: (100a+10b+c) + (100b+10c+a) + (100c+10a+b) = 111(a + b + c) = 3 × 37 × (a + b + c).\nStep 2: For 345: 345 + 453 + 534 = 1332 = 111 × 12 = 37 × 36 = 3 × 444.\nAnswer: Sum = 111(a + b + c) = 3 × 37 × (a + b + c); For 345: 345 + 453 + 534 = 1332 = 3 × 37 × 12",
            ],
            [
                'name' => '[Board S5] Q35. Solve the Algebra Grid: Row 1 = [Hexagon, Hexagon, Pentagon] = 31; Row 2 = [Pentagon, Pentagon, Hexagon] = 26. Find the values of Hexagon and Pentagon, and find the sum of Row 3 = [Hexagon, Pentagon, Pentagon].',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Hexagon = 12, Pentagon = 7; Row 3 sum = 26', true],
                    ['Hexagon = 10, Pentagon = 11; Row 3 sum = 32', false],
                    ['Hexagon = 13, Pentagon = 5; Row 3 sum = 23', false],
                    ['Hexagon = 11, Pentagon = 9; Row 3 sum = 29', false],
                ],
                'solution' => "Step 1: 2h + p = 31 and 2p + h = 26.\nStep 2: Adding gives 3(h + p) = 57 ⇒ h + p = 19.\nStep 3: h = 31 − 19 = 12 and p = 19 − 12 = 7.\nStep 4: Row 3 = 12 + 7 + 7 = 26.\nAnswer: Hexagon = 12, Pentagon = 7; Row 3 sum = 26",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Customising the Date Trick:\nShubham creates a modified date trick: multiply month M by 5, add 4, multiply by 4, add 7, multiply by 5, and add day D.\n(i) Express the final result algebraically in terms of M and D.\n(ii) If a friend reports 740, what date did they choose?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 100M + 115 + D; (ii) 25th June (25/06)', true],
                    ['(i) 100M + 165 + D; (ii) 25th May (25/05)', false],
                    ['(i) 100M + 55 + D; (ii) 25th July', false],
                    ['(i) 100M + 115 + D; (ii) 15th June (15/06)', false],
                ],
                'solution' => "Step 1: 5(4(5M + 4) + 7) + D = 5(20M + 23) + D = 100M + 115 + D.\nStep 2: 740 − 115 = 625 ⇒ M = 6, D = 25 (25th June).\nAnswer: (i) 100M + 115 + D; (ii) 25th June (25/06)",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Karim and the Genie’s Trap:\nKarim starts with c₀ = 7 coins and goes around the doubling tree 3 times, paying 8 coins each round.\n(i) Track Karim’s coins after Round 1, Round 2, and Round 3.\n(ii) If Karim had started with 9 coins instead of 7 (still paying 8 per round), how many coins would he have after Round 3?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Round 1: 6, Round 2: 4, Round 3: 0; (ii) 16 coins', true],
                    ['(i) Round 1: 6, Round 2: 4, Round 3: 0; (ii) 8 coins', false],
                    ['(i) Round 1: 8, Round 2: 8, Round 3: 8; (ii) 16 coins', false],
                    ['(i) Round 1: 6, Round 2: 2, Round 3: 0; (ii) 20 coins', false],
                ],
                'solution' => "Step 1: For c₀ = 7: Round 1 = 14−8 = 6; Round 2 = 12−8 = 4; Round 3 = 8−8 = 0.\nStep 2: For c₀ = 9: Round 1 = 18−8 = 10; Round 2 = 20−8 = 12; Round 3 = 24−8 = 16 coins (or 8(9) − 7(8) = 72 − 56 = 16).\nAnswer: (i) Round 1: 6, Round 2: 4, Round 3: 0; (ii) 16 coins",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Odd-Number Sum Identity:\nA student explores the fractions F₁ = 1/3, F₂ = (1+3)/(5+7), F₃ = (1+3+5)/(7+9+11), ..., Fₙ.\n(i) Write the numerator and denominator of F₅ in terms of sums of odd numbers and evaluate them.\n(ii) Explain algebraically why Fₙ = 1/3 for every positive integer n.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Numerator = 25, Denominator = 75; (ii) Fₙ = n² / [(2n)² − n²] = n² / (3n²) = 1/3', true],
                    ['(i) Numerator = 25, Denominator = 100; (ii) 1/4', false],
                    ['(i) Numerator = 16, Denominator = 48; (ii) 1/3', false],
                    ['(i) Numerator = 25, Denominator = 50; (ii) 1/2', false],
                ],
                'solution' => "Step 1: Numerator of F₅ = 5² = 25. Denominator of F₅ = 10² − 5² = 100 − 25 = 75.\nStep 2: For any n, Numerator = n² and Denominator = (2n)² − n² = 3n², so Fₙ = n²/(3n²) = 1/3.\nAnswer: (i) Numerator = 25, Denominator = 75; (ii) Fₙ = n² / [(2n)² − n²] = n² / (3n²) = 1/3",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Algebra Play, Board Set-5',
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
