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

class Class8MathsPart2Chapter6AlgebraPlayBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. If a “Think of a Number” trick gives (2x + 16)/2 − x, what is the final result?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['16', false],
                    ['4', false],
                    ['x + 8', false],
                ],
                'solution' => "Step 1: (2x + 16)/2 − x = x + 8 − x = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S4] Q2. In Mukta’s date trick (final = 100M + 165 + D), if the chosen date is 15th August (15/08), what is the final answer?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['980', true],
                    ['815', false],
                    ['965', false],
                    ['1080', false],
                ],
                'solution' => "Step 1: 100(8) + 165 + 15 = 800 + 180 = 980.\nAnswer: 980",
            ],
            [
                'name' => '[Board S4] Q3. In a 3-row number pyramid with bottom row 5, 8, 2, what is the topmost number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['23', true],
                    ['15', false],
                    ['21', false],
                    ['25', false],
                ],
                'solution' => "Step 1: Top = 5 + 2(8) + 2 = 5 + 16 + 2 = 23.\nAnswer: 23",
            ],
            [
                'name' => '[Board S4] Q4. A 4-row pyramid has bottom row 1, 2, 3, 4. What is the topmost number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20', true],
                    ['10', false],
                    ['16', false],
                    ['24', false],
                ],
                'solution' => "Step 1: Top = 1 + 3(2) + 3(3) + 4 = 1 + 6 + 9 + 4 = 20.\nAnswer: 20",
            ],
            [
                'name' => '[Board S4] Q5. What is the 6th term of the Virahāṅka-Fibonacci sequence 1, 2, 3, 5, 8, ...?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13', true],
                    ['11', false],
                    ['12', false],
                    ['21', false],
                ],
                'solution' => "Step 1: 5 + 8 = 13.\nAnswer: 13",
            ],
            [
                'name' => '[Board S4] Q6. In a standard 7-column calendar, if a 2 × 2 grid has sum 80, what is the top-left date?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['15', false],
                    ['17', false],
                    ['20', false],
                ],
                'solution' => "Step 1: 4a + 16 = 80 ⇒ 4a = 64 ⇒ a = 16.\nAnswer: 16",
            ],
            [
                'name' => '[Board S4] Q7. Using the digits 1, 5, and 8 once each in □□ × □, what is the largest product possible?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['51 × 8 = 408', true],
                    ['85 × 1 = 85', false],
                    ['81 × 5 = 405', false],
                    ['15 × 8 = 120', false],
                ],
                'solution' => "Step 1: Place largest digit 8 as multiplier and 51 as multiplicand: 51 × 8 = 408.\nAnswer: 51 × 8 = 408",
            ],
            [
                'name' => '[Board S4] Q8. What is (93 − 39) ÷ 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['5', false],
                    ['9', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 93 − 39 = 54; 54 ÷ 9 = 6 (equal to 9 − 3).\nAnswer: 6",
            ],
            [
                'name' => '[Board S4] Q9. If ab + ba = 132, what is the sum of the digits a + b?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['11', false],
                    ['13', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 11(a + b) = 132 ⇒ a + b = 132 ÷ 11 = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S4] Q10. What is 1001 ÷ 13?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['77', true],
                    ['91', false],
                    ['143', false],
                    ['11', false],
                ],
                'solution' => "Step 1: 1001 = 7 × 11 × 13 ⇒ 1001 ÷ 13 = 7 × 11 = 77.\nAnswer: 77",
            ],
            [
                'name' => '[Board S4] Q11. Which of the following numbers is ALWAYS a factor of abc + bca + cab for any 3-digit number abc?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['37', true],
                    ['7', false],
                    ['11', false],
                    ['13', false],
                ],
                'solution' => "Step 1: abc + bca + cab = 111(a + b + c) = 3 × 37 × (a + b + c), so 37 is always a factor.\nAnswer: 37",
            ],
            [
                'name' => '[Board S4] Q12. A farm has 30 animals (horses and hens) with 84 legs in total. How many horses are there?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 horses', true],
                    ['18 horses', false],
                    ['10 horses', false],
                    ['15 horses', false],
                ],
                'solution' => "Step 1: All-hens legs = 30 × 2 = 60. Extra legs = 84 − 60 = 24 ⇒ Horses = 24 ÷ 2 = 12.\nAnswer: 12 horses",
            ],
            [
                'name' => '[Board S4] Q13. A mother is 5 times her daughter’s age. If the daughter is 6 years old now, in how many years will the mother be 3 times her daughter’s age?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 years', true],
                    ['4 years', false],
                    ['8 years', false],
                    ['10 years', false],
                ],
                'solution' => "Step 1: Mother = 30, Daughter = 6. After y years: 30 + y = 3(6 + y) ⇒ 30 + y = 18 + 3y ⇒ 2y = 12 ⇒ y = 6 years.\nAnswer: 6 years",
            ],
            [
                'name' => '[Board S4] Q14. A dosa cart has ₹5,000 daily rent and ₹10 cost per dosa. What is the total daily cost of making 100 dosas?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['₹6,000', true],
                    ['₹5,010', false],
                    ['₹1,000', false],
                    ['₹7,000', false],
                ],
                'solution' => "Step 1: Total cost = 5000 + 10 × 100 = ₹6,000.\nAnswer: ₹6,000",
            ],
            [
                'name' => '[Board S4] Q15. What is (1 + 3 + 5 + 7) / (9 + 11 + 13 + 15)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', true],
                    ['1/4', false],
                    ['1/2', false],
                    ['16/45', false],
                ],
                'solution' => "Step 1: 16 / 48 = 1/3.\nAnswer: 1/3",
            ],
            [
                'name' => '[Board S4] Q16. In an Algebra Grid, if 2 squares + 1 circle = 27 and 1 square + 2 circles = 21, what is Square + Circle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['12', false],
                    ['24', false],
                    ['18', false],
                ],
                'solution' => "Step 1: Adding both equations gives 3(Square + Circle) = 48 ⇒ Square + Circle = 16.\nAnswer: 16",
            ],
            [
                'name' => '[Board S4] Q17. In the 3-shrine doubling pond problem, if a person starts with 14 flowers, how many flowers do they place in each shrine?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16 flowers', true],
                    ['8 flowers', false],
                    ['14 flowers', false],
                    ['12 flowers', false],
                ],
                'solution' => "Step 1: 8f = 7x ⇒ 8(14) = 7x ⇒ x = 16 flowers.\nAnswer: 16 flowers",
            ],
            [
                'name' => '[Board S4] Q18. If Karim starts with 10 coins and the genie charges 8 coins per round around the doubling tree, how many coins does Karim have after Round 1?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 coins', true],
                    ['10 coins', false],
                    ['20 coins', false],
                    ['2 coins', false],
                ],
                'solution' => "Step 1: 2(10) − 8 = 20 − 8 = 12 coins.\nAnswer: 12 coins",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): In a 2 × 2 calendar grid, the sum of the 4 dates is always 4a + 16, where a is the top-left date.\nReason (R): Each row below is 7 days later than the row above, so the four dates are a, a + 1, a + 7, and a + 8.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and summing a + (a+1) + (a+7) + (a+8) gives 4a + 16.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): The fraction (1 + 3 + 5)/(7 + 9 + 11) equals 1/2.\nReason (R): The sum of the first n odd numbers is n², so the numerator is 3² = 9 and the denominator is 6² − 3² = 27.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because 9 / 27 = 1/3 (not 1/2).\nStep 2: R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. In Mukta’s date trick (final = 100M + 165 + D), find the date when the final answer is 1076.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['11th September (11/09)', true],
                    ['11th October (11/10)', false],
                    ['16th September (16/09)', false],
                    ['10th July (10/07)', false],
                ],
                'solution' => "Step 1: 1076 − 165 = 911 ⇒ M = 9, D = 11 (11th September).\nAnswer: 11th September (11/09)",
            ],
            [
                'name' => '[Board S4] Q22. Find the topmost number of a 3-row pyramid with bottom row 12, 10, 15 without building the middle row.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['47', true],
                    ['37', false],
                    ['42', false],
                    ['52', false],
                ],
                'solution' => "Step 1: Top = 12 + 2(10) + 15 = 12 + 20 + 15 = 47.\nAnswer: 47",
            ],
            [
                'name' => '[Board S4] Q23. Fill the digits 2, 7, and 8 in □□ × □ to obtain the largest product.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['72 × 8 = 576', true],
                    ['87 × 2 = 174', false],
                    ['82 × 7 = 574', false],
                    ['27 × 8 = 216', false],
                ],
                'solution' => "Step 1: Largest digit 8 as multiplier and 72 as multiplicand gives 72 × 8 = 576.\nAnswer: 72 × 8 = 576",
            ],
            [
                'name' => '[Board S4] Q24. Find the quotient when (72 + 27) is divided by 11, and explain why.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['9, because ab + ba = 11(a + b), so dividing by 11 gives 7 + 2 = 9', true],
                    ['5, because 7 − 2 = 5', false],
                    ['11, because 99 ÷ 9 = 11', false],
                    ['14, because 7 × 2 = 14', false],
                ],
                'solution' => "Step 1: 72 + 27 = 99; 99 ÷ 11 = 9 = 7 + 2.\nAnswer: 9, because ab + ba = 11(a + b), so dividing by 11 gives 7 + 2 = 9",
            ],
            [
                'name' => '[Board S4] Q25. A 2 × 2 calendar grid has sum 60. Find its 4 dates.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['11, 12, 18, 19', true],
                    ['10, 11, 17, 18', false],
                    ['12, 13, 19, 20', false],
                    ['13, 14, 20, 21', false],
                ],
                'solution' => "Step 1: 4a + 16 = 60 ⇒ 4a = 44 ⇒ a = 11.\nStep 2: Dates = 11, 12, 18, 19.\nAnswer: 11, 12, 18, 19",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. If you change Shubham’s date trick so that you multiply month M by 5, add 8, multiply by 4, add 3, multiply by 5, and add day D, what expression do you get, and what number must you subtract at the end?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['100M + 175 + D; subtract 175', true],
                    ['100M + 165 + D; subtract 165', false],
                    ['100M + 115 + D; subtract 115', false],
                    ['100M + 55 + D; subtract 55', false],
                ],
                'solution' => "Step 1: 5(4(5M + 8) + 3) + D = 5(20M + 32 + 3) + D = 5(20M + 35) + D = 100M + 175 + D.\nStep 2: Subtract 175 to get 100M + D.\nAnswer: 100M + 175 + D; subtract 175",
            ],
            [
                'name' => '[Board S4] Q27. Find the topmost number of a 4-row pyramid with bottom row 11, 6, 9, 14 without building the intermediate rows.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['70', true],
                    ['40', false],
                    ['60', false],
                    ['80', false],
                ],
                'solution' => "Step 1: Top = a + 3b + 3c + d = 11 + 3(6) + 3(9) + 14 = 11 + 18 + 27 + 14 = 70.\nAnswer: 70",
            ],
            [
                'name' => '[Board S4] Q28. A farm has 65 heads (horses and hens) and 170 legs. Find the number of horses and hens.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['20 horses and 45 hens', true],
                    ['25 horses and 40 hens', false],
                    ['15 horses and 50 hens', false],
                    ['30 horses and 35 hens', false],
                ],
                'solution' => "Step 1: All-hens legs = 65 × 2 = 130. Extra legs = 170 − 130 = 40 ⇒ Horses = 40 ÷ 2 = 20.\nStep 2: Hens = 65 − 20 = 45.\nAnswer: 20 horses and 45 hens",
            ],
            [
                'name' => '[Board S4] Q29. A 3-digit number abc is cycled to bca and cab. If a + b + c = 18, find the sum abc + bca + cab and divide it by 37.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sum = 1998; Quotient when divided by 37 = 54', true],
                    ['Sum = 1998; Quotient = 18', false],
                    ['Sum = 1888; Quotient = 51', false],
                    ['Sum = 1665; Quotient = 45', false],
                ],
                'solution' => "Step 1: Sum = 111(a + b + c) = 111 × 18 = 1998.\nStep 2: 1998 ÷ 37 = 3 × 18 = 54.\nAnswer: Sum = 1998; Quotient when divided by 37 = 54",
            ],
            [
                'name' => '[Board S4] Q30. In a calendar, choose a 3 × 1 vertical strip of 3 dates (top date a). Write the algebraic sum of the 3 dates and find the dates if the sum is 51.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sum = 3a + 21; Dates: 10, 17, 24', true],
                    ['Sum = 3a + 3; Dates: 16, 17, 18', false],
                    ['Sum = 3a + 14; Dates: 12, 19, 26', false],
                    ['Sum = 3a + 21; Dates: 9, 16, 23', false],
                ],
                'solution' => "Step 1: Vertical dates are a, a + 7, a + 14 ⇒ Sum = 3a + 21.\nStep 2: 3a + 21 = 51 ⇒ 3a = 30 ⇒ a = 10.\nStep 3: Dates = 10, 17, 24.\nAnswer: Sum = 3a + 21; Dates: 10, 17, 24",
            ],
            [
                'name' => '[Board S4] Q31. A 6-digit number is formed by repeating a 3-digit number xyz as xyzxyz. Verify with xyz = 704 that dividing by 7, 11, and 13 returns 704.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['704704 ÷ 7 = 100672; 100672 ÷ 11 = 9152; 9152 ÷ 13 = 704', true],
                    ['704704 ÷ 7 = 100672; 100672 ÷ 11 = 9152; 9152 ÷ 13 = 700', false],
                    ['704704 ÷ 1001 = 700', false],
                    ['704704 is not divisible by 13', false],
                ],
                'solution' => "Step 1: 704704 ÷ 7 = 100672.\nStep 2: 100672 ÷ 11 = 9152.\nStep 3: 9152 ÷ 13 = 704.\nAnswer: 704704 ÷ 7 = 100672; 100672 ÷ 11 = 9152; 9152 ÷ 13 = 704",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. A person visits 3 shrines with magical doubling ponds and places 24 flowers in each shrine, finishing with 0 flowers. Find the initial number of flowers and verify step by step.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Started with 21 flowers (Pond 1: 42−24=18; Pond 2: 36−24=12; Pond 3: 24−24=0)', true],
                    ['Started with 24 flowers', false],
                    ['Started with 18 flowers', false],
                    ['Started with 28 flowers', false],
                ],
                'solution' => "Step 1: Using 8f = 7x with x = 24: 8f = 7 × 24 = 168 ⇒ f = 21.\nStep 2: Verify: 21 → 42 − 24 = 18 → 36 − 24 = 12 → 24 − 24 = 0.\nAnswer: Started with 21 flowers (Pond 1: 42−24=18; Pond 2: 36−24=12; Pond 3: 24−24=0)",
            ],
            [
                'name' => '[Board S4] Q33. A dosa cart has daily rent ₹5,000 and cost ₹10 per dosa. (i) If 125 dosas are sold in a day, what selling price per dosa gives a profit of ₹2,500? (ii) If customers pay ₹70 per dosa, how many dosas must be sold in a day to make a profit of ₹2,500?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) ₹70 per dosa; (ii) 125 dosas', true],
                    ['(i) ₹60 per dosa; (ii) 150 dosas', false],
                    ['(i) ₹75 per dosa; (ii) 100 dosas', false],
                    ['(i) ₹80 per dosa; (ii) 125 dosas', false],
                ],
                'solution' => "Step 1: (i) Total cost = 5000 + 10(125) = ₹6,250. Required revenue = 6250 + 2500 = ₹8,750 ⇒ Price = 8750 ÷ 125 = ₹70.\nStep 2: (ii) Margin per dosa = 70 − 10 = ₹60. Needed = 5000 + 2500 = ₹7,500 ⇒ Dosas = 7500 ÷ 60 = 125.\nAnswer: (i) ₹70 per dosa; (ii) 125 dosas",
            ],
            [
                'name' => '[Board S4] Q34. In a 2-row, 3-row, and 4-row number pyramid with bottom rows (a, b), (a, b, c), and (a, b, c, d), write the algebraic expressions for the top cell in each case and explain the pattern of coefficients.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['2-row: a+b (coeffs 1,1); 3-row: a+2b+c (coeffs 1,2,1); 4-row: a+3b+3c+d (coeffs 1,3,3,1) — Pascal’s triangle coefficients', true],
                    ['2-row: a+b; 3-row: a+b+c; 4-row: a+b+c+d (all coefficients 1)', false],
                    ['2-row: 2a+2b; 3-row: 3a+3b+3c; 4-row: 4a+4b+4c+4d', false],
                    ['2-row: ab; 3-row: abc; 4-row: abcd', false],
                ],
                'solution' => "Step 1: 2-row top = a + b (coefficients 1, 1).\nStep 2: 3-row top = a + 2b + c (coefficients 1, 2, 1).\nStep 3: 4-row top = a + 3b + 3c + d (coefficients 1, 3, 3, 1).\nStep 4: Each row’s coefficients are formed by adding adjacent coefficients from the row above (Pascal’s triangle).\nAnswer: 2-row: a+b (coeffs 1,1); 3-row: a+2b+c (coeffs 1,2,1); 4-row: a+3b+3c+d (coeffs 1,3,3,1) — Pascal’s triangle coefficients",
            ],
            [
                'name' => '[Board S4] Q35. Solve the Algebra Grid: Row 1 = [Star, Star, Triangle] = 26; Row 2 = [Triangle, Triangle, Star] = 22. Find the values of Star and Triangle, and find the sum of Row 3 = [Star, Triangle, Star].',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Star = 10, Triangle = 6; Row 3 sum = 26', true],
                    ['Star = 9, Triangle = 8; Row 3 sum = 26', false],
                    ['Star = 11, Triangle = 4; Row 3 sum = 26', false],
                    ['Star = 8, Triangle = 7; Row 3 sum = 23', false],
                ],
                'solution' => "Step 1: 2s + t = 26 and 2t + s = 22.\nStep 2: Adding gives 3(s + t) = 48 ⇒ s + t = 16.\nStep 3: s = 26 − 16 = 10 and t = 16 − 10 = 6.\nStep 4: Row 3 = 10 + 6 + 10 = 26.\nAnswer: Star = 10, Triangle = 6; Row 3 sum = 26",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Largest Product Strategy:\nA student has digit cards {2, 6, 9} and must place them in □□ × □.\n(i) List the three candidate products when the larger remaining digit is placed in the tens place.\n(ii) Which arrangement gives the largest product, and what is its value?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 96 × 2 = 192, 92 × 6 = 552, 62 × 9 = 558; (ii) 62 × 9 = 558', true],
                    ['(i) 96 × 2 = 192, 92 × 6 = 552, 62 × 9 = 558; (ii) 92 × 6 = 552', false],
                    ['(i) 26 × 9 = 234, 29 × 6 = 174, 69 × 2 = 138; (ii) 26 × 9 = 234', false],
                    ['(i) 96 × 2 = 192, 92 × 6 = 552, 62 × 9 = 558; (ii) 96 × 2 = 192', false],
                ],
                'solution' => "Step 1: With larger remaining digit in tens place: 96 × 2 = 192, 92 × 6 = 552, and 62 × 9 = 558.\nStep 2: 62 × 9 = 558 is the largest.\nAnswer: (i) 96 × 2 = 192, 92 × 6 = 552, 62 × 9 = 558; (ii) 62 × 9 = 558",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Karim and the Genie:\nKarim starts with 15 coins. Each round around the banyan tree doubles his coins, and the genie charges c coins per round.\n(i) If the genie charges 16 coins per round, how many coins does Karim have after Round 1 and Round 2?\n(ii) How can the genie set c so that Karim loses ALL his coins in exactly 1 round?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Round 1: 14 coins, Round 2: 12 coins; (ii) Set c = 30 coins (twice Karim’s initial 15 coins)', true],
                    ['(i) Round 1: 15 coins, Round 2: 15 coins; (ii) Set c = 15 coins', false],
                    ['(i) Round 1: 14 coins, Round 2: 10 coins; (ii) Set c = 20 coins', false],
                    ['(i) Round 1: 16 coins, Round 2: 18 coins; (ii) Set c = 45 coins', false],
                ],
                'solution' => "Step 1: Round 1: 2(15) − 16 = 14 coins. Round 2: 2(14) − 16 = 12 coins.\nStep 2: To take all coins in 1 round: 2(15) − c = 0 ⇒ c = 30 coins.\nAnswer: (i) Round 1: 14 coins, Round 2: 12 coins; (ii) Set c = 30 coins (twice Karim’s initial 15 coins)",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Age & Cowherd Puzzles:\n(i) A mother is 5 times her daughter’s age. In 6 years, the mother will be 3 times her daughter’s age. Find their present ages.\n(ii) Gauri says to Naina, “You have twice as many cows as I do.” Naina says, “If I give you 4 cows, we’ll have the same number.” How many cows do Gauri and Naina have?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Daughter: 6, Mother: 30; (ii) Gauri: 8 cows, Naina: 16 cows', true],
                    ['(i) Daughter: 5, Mother: 25; (ii) Gauri: 6 cows, Naina: 12 cows', false],
                    ['(i) Daughter: 6, Mother: 30; (ii) Gauri: 4 cows, Naina: 8 cows', false],
                    ['(i) Daughter: 8, Mother: 40; (ii) Gauri: 8 cows, Naina: 16 cows', false],
                ],
                'solution' => "Step 1: 5x + 6 = 3(x + 6) ⇒ 2x = 12 ⇒ x = 6 (Daughter = 6, Mother = 30).\nStep 2: 2g − 4 = g + 4 ⇒ g = 8 (Gauri = 8, Naina = 16).\nAnswer: (i) Daughter: 6, Mother: 30; (ii) Gauri: 8 cows, Naina: 16 cows",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Algebra Play, Board Set-4',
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
