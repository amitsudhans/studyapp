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

class Class8MathsPart2Chapter6AlgebraPlayBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. In the trick: think of x, double it, add 10, divide by 2, subtract x. What is the final answer?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['10', false],
                    ['2', false],
                    ['x + 5', false],
                ],
                'solution' => "Step 1: (2x + 10)/2 − x = x + 5 − x = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S3] Q2. In Mukta’s date trick (final = 100M + 165 + D), if the final answer is 680, what date was chosen?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15th May (15/05)', true],
                    ['15th June (15/06)', false],
                    ['20th May (20/05)', false],
                    ['5th June (05/06)', false],
                ],
                'solution' => "Step 1: 680 − 165 = 515 ⇒ M = 5, D = 15 (15th May).\nAnswer: 15th May (15/05)",
            ],
            [
                'name' => '[Board S3] Q3. In a 2-row number pyramid with bottom cells a and b, what is the top cell?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a + b', true],
                    ['a × b', false],
                    ['2a + b', false],
                    ['a − b', false],
                ],
                'solution' => "Step 1: Each cell is the sum of the two cells directly below it, so Top = a + b.\nAnswer: a + b",
            ],
            [
                'name' => '[Board S3] Q4. A 2-row pyramid has bottom cells 6 and 2. What is the top cell?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['12', false],
                    ['4', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 6 + 2 = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S3] Q5. What is the top expression of a 4-row pyramid with bottom row a, b, c, d?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['a + 3b + 3c + d', true],
                    ['a + 2b + 2c + d', false],
                    ['a + b + c + d', false],
                    ['2a + 3b + 3c + 2d', false],
                ],
                'solution' => "Step 1: The binomial coefficients for 4 rows are 1, 3, 3, 1, giving a + 3b + 3c + d.\nAnswer: a + 3b + 3c + d",
            ],
            [
                'name' => '[Board S3] Q6. Which number is the 5th term of the Virahāṅka-Fibonacci sequence 1, 2, 3, 5, ...?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['7', false],
                    ['10', false],
                    ['13', false],
                ],
                'solution' => "Step 1: 1, 2, 3, 5, 8 (since 3 + 5 = 8).\nAnswer: 8",
            ],
            [
                'name' => '[Board S3] Q7. In a calendar, if a 2 × 2 grid has top-left date 10, what is the sum of its 4 dates?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['56', true],
                    ['40', false],
                    ['48', false],
                    ['60', false],
                ],
                'solution' => "Step 1: Sum = 4a + 16 = 4(10) + 16 = 56 (dates: 10, 11, 17, 18).\nAnswer: 56",
            ],
            [
                'name' => '[Board S3] Q8. Using the digits 2, 6, and 8 once each in □□ × □, what is the largest product possible?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['62 × 8 = 496', true],
                    ['86 × 2 = 172', false],
                    ['82 × 6 = 492', false],
                    ['26 × 8 = 208', false],
                ],
                'solution' => "Step 1: Largest digit 8 is the multiplier, and remaining digits in decreasing order give 62: 62 × 8 = 496.\nAnswer: 62 × 8 = 496",
            ],
            [
                'name' => '[Board S3] Q9. If a 2-digit number is 31 and we reverse it to 13, their sum 31 + 13 = 44 is divisible by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11', true],
                    ['9', false],
                    ['7', false],
                    ['3', false],
                ],
                'solution' => "Step 1: 44 = 11 × 4, and in general ab + ba = 11(a + b).\nAnswer: 11",
            ],
            [
                'name' => '[Board S3] Q10. When 12 is added to its reverse 21, what is the quotient when the sum is divided by 11?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3', true],
                    ['1', false],
                    ['2', false],
                    ['9', false],
                ],
                'solution' => "Step 1: (12 + 21) ÷ 11 = 33 ÷ 11 = 3 (equal to 1 + 2).\nAnswer: 3",
            ],
            [
                'name' => '[Board S3] Q11. For the 3-digit number 124, what is the sum 124 + 241 + 412?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['777', true],
                    ['666', false],
                    ['888', false],
                    ['700', false],
                ],
                'solution' => "Step 1: 111 × (1 + 2 + 4) = 111 × 7 = 777.\nAnswer: 777",
            ],
            [
                'name' => '[Board S3] Q12. What is 777 ÷ 37?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21', true],
                    ['7', false],
                    ['11', false],
                    ['37', false],
                ],
                'solution' => "Step 1: 777 = 3 × 37 × 7 = 21 × 37, so 777 ÷ 37 = 21.\nAnswer: 21",
            ],
            [
                'name' => '[Board S3] Q13. A 6-digit number 385385 is divided by 7, then by 11, and then by 13. The final result is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['385', true],
                    ['1001', false],
                    ['77', false],
                    ['143', false],
                ],
                'solution' => "Step 1: 385385 = 385 × 1001 = 385 × (7 × 11 × 13), so dividing by 7, 11, and 13 gives 385.\nAnswer: 385",
            ],
            [
                'name' => '[Board S3] Q14. A farm has 40 heads (horses and hens) and 100 legs. How many horses are on the farm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 horses', true],
                    ['20 horses', false],
                    ['30 horses', false],
                    ['15 horses', false],
                ],
                'solution' => "Step 1: If all 40 were hens, legs = 80. Extra legs = 100 − 80 = 20 ⇒ Horses = 20 ÷ 2 = 10.\nAnswer: 10 horses",
            ],
            [
                'name' => '[Board S3] Q15. In Question 14 (40 heads, 100 legs), how many hens are on the farm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 hens', true],
                    ['10 hens', false],
                    ['20 hens', false],
                    ['25 hens', false],
                ],
                'solution' => "Step 1: Hens = 40 − 10 = 30.\nAnswer: 30 hens",
            ],
            [
                'name' => '[Board S3] Q16. What is the sum of the first n odd numbers: 1 + 3 + 5 + ... + (2n − 1)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['n²', true],
                    ['2n', false],
                    ['n(n + 1)', false],
                    ['2n − 1', false],
                ],
                'solution' => "Step 1: The sum of the first n odd numbers is always n².\nAnswer: n²",
            ],
            [
                'name' => '[Board S3] Q17. Evaluate (1 + 3 + 5) / (7 + 9 + 11):',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1/3', true],
                    ['9/25', false],
                    ['1/2', false],
                    ['3/11', false],
                ],
                'solution' => "Step 1: (1 + 3 + 5) / (7 + 9 + 11) = 9 / 27 = 1/3.\nAnswer: 1/3",
            ],
            [
                'name' => '[Board S3] Q18. Karim starts with 7 coins and pays 8 coins per round around the doubling tree. After Round 2 (doubling and paying 8), how many coins does he have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 coins', true],
                    ['6 coins', false],
                    ['8 coins', false],
                    ['0 coins', false],
                ],
                'solution' => "Step 1: After Round 1: 2(7) − 8 = 6 coins. After Round 2: 2(6) − 8 = 12 − 8 = 4 coins.\nAnswer: 4 coins",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): Any 3-digit number abc repeated as abcabc is divisible by 7, 11, and 13.\nReason (R): abcabc = 1001 × abc and 1001 = 7 × 11 × 13.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'solution' => "Step 1: Both A and R are true, and factoring 1001 = 7 × 11 × 13 proves divisibility.\nAnswer: Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): The cyclic sum abc + bca + cab of any 3-digit number is divisible by 37, but not always by 3.\nReason (R): abc + bca + cab = 111(a + b + c) and 111 = 3 × 37.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'solution' => "Step 1: A is false because 111 = 3 × 37, so 111(a + b + c) is ALWAYS divisible by 3 as well as 37.\nStep 2: R is true.\nAnswer: A is false, but R is true",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S3] Q21. Write a “Think of a Number” trick whose final answer is always 7, and verify it algebraically.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Think of x, double it (2x), add 14 (2x + 14), divide by 2 (x + 7), subtract x → always 7', true],
                    ['Think of x, double it, add 7, divide by 2, subtract x → always 7', false],
                    ['Think of x, add 7, multiply by 2, subtract x → always 7', false],
                    ['Think of x, multiply by 7, divide by 2 → always 7', false],
                ],
                'solution' => "Step 1: (2x + 14)/2 − x = x + 7 − x = 7.\nAnswer: Think of x, double it (2x), add 14 (2x + 14), divide by 2 (x + 7), subtract x → always 7",
            ],
            [
                'name' => '[Board S3] Q22. Using the date trick (final = 100M + 165 + D), find the date when the final answer is 784.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['19th June (19/06)', true],
                    ['19th July (19/07)', false],
                    ['29th June (29/06)', false],
                    ['9th June (09/06)', false],
                ],
                'solution' => "Step 1: 784 − 165 = 619 ⇒ M = 6, D = 19 (19th June).\nAnswer: 19th June (19/06)",
            ],
            [
                'name' => '[Board S3] Q23. Find the topmost number of a 3-row pyramid with bottom row 9, 15, 6 without building the middle row.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['45', true],
                    ['30', false],
                    ['39', false],
                    ['51', false],
                ],
                'solution' => "Step 1: Top = a + 2b + c = 9 + 2(15) + 6 = 9 + 30 + 6 = 45.\nAnswer: 45",
            ],
            [
                'name' => '[Board S3] Q24. Fill the digits 4, 7, and 9 in □□ × □ to get the largest possible product.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['74 × 9 = 666', true],
                    ['97 × 4 = 388', false],
                    ['94 × 7 = 658', false],
                    ['47 × 9 = 423', false],
                ],
                'solution' => "Step 1: Largest digit 9 is the multiplier; remaining digits in decreasing order give 74: 74 × 9 = 666.\nAnswer: 74 × 9 = 666",
            ],
            [
                'name' => '[Board S3] Q25. In a calendar, a 2 × 2 grid has sum 76. Find the four dates in the grid.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['15, 16, 22, 23', true],
                    ['14, 15, 21, 22', false],
                    ['16, 17, 23, 24', false],
                    ['13, 14, 20, 21', false],
                ],
                'solution' => "Step 1: 4a + 16 = 76 ⇒ 4a = 60 ⇒ a = 15.\nStep 2: Dates = 15, 16, 22, 23.\nAnswer: 15, 16, 22, 23",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S3] Q26. Complete the 4-row pyramid where Top = 35, Row 2 right = 7, Bottom-left = 3, and Bottom-second = 5.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Bottom row: 3, 5, 5, 2; Row 2: 8, 10, 7; Row 3: 18, 17; Top: 35', true],
                    ['Bottom row: 3, 5, 4, 3; Row 2: 8, 9, 7; Row 3: 17, 16; Top: 33', false],
                    ['Bottom row: 3, 5, 6, 1; Row 2: 8, 11, 7; Row 3: 19, 18; Top: 37', false],
                    ['Bottom row: 3, 5, 3, 4; Row 2: 8, 8, 7; Row 3: 16, 15; Top: 31', false],
                ],
                'solution' => "Step 1: Let Bottom row be 3, 5, c, d. Since Row 2 right = 7, c + d = 7.\nStep 2: Top = 3 + 3(5) + 3c + d = 18 + 2c + (c + d) = 18 + 2c + 7 = 25 + 2c = 35 ⇒ 2c = 10 ⇒ c = 5, d = 2.\nStep 3: Row 2 = 8, 10, 7; Row 3 = 18, 17; Top = 35.\nAnswer: Bottom row: 3, 5, 5, 2; Row 2: 8, 10, 7; Row 3: 18, 17; Top: 35",
            ],
            [
                'name' => '[Board S3] Q27. In a calendar, choose a 1 × 3 horizontal strip of three consecutive dates with first date a. Write the algebraic sum and find the three dates if the sum is 54.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Sum = 3a + 3; Dates: 17, 18, 19', true],
                    ['Sum = 3a + 6; Dates: 16, 17, 18', false],
                    ['Sum = 3a + 3; Dates: 18, 19, 20', false],
                    ['Sum = 3a + 21; Dates: 11, 18, 25', false],
                ],
                'solution' => "Step 1: Three consecutive horizontal dates are a, a + 1, a + 2.\nStep 2: Sum = 3a + 3 = 54 ⇒ 3a = 51 ⇒ a = 17.\nStep 3: Dates are 17, 18, 19.\nAnswer: Sum = 3a + 3; Dates: 17, 18, 19",
            ],
            [
                'name' => '[Board S3] Q28. Prove algebraically why the sum of any 2-digit number ab and its reverse ba is always divisible by 11, and check it for 49.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(10a + b) + (10b + a) = 11(a + b); For 49: 49 + 94 = 143 = 11 × 13', true],
                    ['(10a + b) + (10b + a) = 9(a + b); For 49: 49 + 94 = 143', false],
                    ['(10a + b) + (10b + a) = 11(a − b); For 49: 49 + 94 = 143', false],
                    ['(10a + b) + (10b + a) = 10(a + b); For 49: 49 + 94 = 130', false],
                ],
                'solution' => "Step 1: ab + ba = (10a + b) + (10b + a) = 11a + 11b = 11(a + b), which is a multiple of 11.\nStep 2: For 49: 49 + 94 = 143 = 11 × 13 = 11 × (4 + 9).\nAnswer: (10a + b) + (10b + a) = 11(a + b); For 49: 49 + 94 = 143 = 11 × 13",
            ],
            [
                'name' => '[Board S3] Q29. A father is 3 times his daughter’s age now. In 12 years, he will be twice his daughter’s age. Find their present ages.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Daughter: 12 years, Father: 36 years', true],
                    ['Daughter: 10 years, Father: 30 years', false],
                    ['Daughter: 14 years, Father: 42 years', false],
                    ['Daughter: 8 years, Father: 24 years', false],
                ],
                'solution' => "Step 1: Let daughter = x, father = 3x.\nStep 2: 3x + 12 = 2(x + 12) ⇒ 3x + 12 = 2x + 24 ⇒ x = 12.\nStep 3: Daughter = 12 years, Father = 36 years.\nAnswer: Daughter: 12 years, Father: 36 years",
            ],
            [
                'name' => '[Board S3] Q30. Two friends A and B have marbles. A says to B, “You have twice as many marbles as I do.” B replies, “If I give you 5 of my marbles, we will each have the same number.” How many marbles do A and B have?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['A: 10 marbles, B: 20 marbles', true],
                    ['A: 5 marbles, B: 10 marbles', false],
                    ['A: 15 marbles, B: 30 marbles', false],
                    ['A: 8 marbles, B: 16 marbles', false],
                ],
                'solution' => "Step 1: Let A = x, B = 2x.\nStep 2: 2x − 5 = x + 5 ⇒ x = 10.\nStep 3: A has 10 marbles and B has 20 marbles.\nAnswer: A: 10 marbles, B: 20 marbles",
            ],
            [
                'name' => '[Board S3] Q31. Explain using the sum of the first n odd numbers why (1 + 3 + 5 + 7 + 9) / (11 + 13 + 15 + 17 + 19) = 1/3.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Numerator = 5² = 25; Denominator = 10² − 5² = 100 − 25 = 75; Ratio = 25/75 = 1/3', true],
                    ['Numerator = 25; Denominator = 50; Ratio = 1/2', false],
                    ['Numerator = 15; Denominator = 45; Ratio = 1/3', false],
                    ['Numerator = 5²; Denominator = 10²; Ratio = 1/4', false],
                ],
                'solution' => "Step 1: Numerator = sum of first 5 odd numbers = 5² = 25.\nStep 2: Denominator = (sum of first 10 odd numbers) − (sum of first 5 odd numbers) = 10² − 5² = 100 − 25 = 75.\nStep 3: 25 / 75 = 1/3.\nAnswer: Numerator = 5² = 25; Denominator = 10² − 5² = 100 − 25 = 75; Ratio = 25/75 = 1/3",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S3] Q32. A person visits 3 shrines with magical doubling ponds. If they place 16 flowers in each shrine and end with 0 flowers after Shrine 3, how many flowers did they start with? Also write the general relation between initial flowers f and flowers placed per shrine x.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Started with 14 flowers; general relation 8f = 7x', true],
                    ['Started with 12 flowers; general relation 8f = 7x', false],
                    ['Started with 16 flowers; general relation 7f = 8x', false],
                    ['Started with 14 flowers; general relation 4f = 3x', false],
                ],
                'solution' => "Step 1: After 3 ponds and 3 shrines: 8f − 7x = 0 ⇒ 8f = 7x.\nStep 2: For x = 16: 8f = 7 × 16 = 112 ⇒ f = 14 flowers.\nAnswer: Started with 14 flowers; general relation 8f = 7x",
            ],
            [
                'name' => '[Board S3] Q33. A dosa cart has daily rent ₹5,000 and cost ₹10 per dosa. (i) If 200 dosas are sold per day, what selling price per dosa gives a profit of ₹3,000? (ii) If the selling price is ₹60 per dosa, how many dosas must be sold per day to earn a profit of ₹3,000?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(i) ₹50 per dosa; (ii) 160 dosas', true],
                    ['(i) ₹45 per dosa; (ii) 150 dosas', false],
                    ['(i) ₹55 per dosa; (ii) 180 dosas', false],
                    ['(i) ₹50 per dosa; (ii) 200 dosas', false],
                ],
                'solution' => "Step 1: (i) Total cost for 200 dosas = 5000 + 10(200) = ₹7,000. Required revenue = 7000 + 3000 = ₹10,000 ⇒ Price = 10000 ÷ 200 = ₹50.\nStep 2: (ii) Margin per dosa = 60 − 10 = ₹50. Needed = 5000 + 3000 = ₹8,000 ⇒ Dosas = 8000 ÷ 50 = 160.\nAnswer: (i) ₹50 per dosa; (ii) 160 dosas",
            ],
            [
                'name' => '[Board S3] Q34. Derive the expression for the topmost cell of a 4-row pyramid (bottom row a, b, c, d), and verify it on the pyramid with bottom row 8, 19, 21, 13.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Top = a + 3b + 3c + d; Formula gives 8 + 57 + 63 + 13 = 141, matching Row 2 (27, 40, 34) → Row 3 (67, 74) → Top (141)', true],
                    ['Top = a + 2b + 2c + d; Formula gives 101', false],
                    ['Top = a + 3b + 3c + d; Formula gives 131', false],
                    ['Top = 2a + 3b + 3c + 2d; Formula gives 162', false],
                ],
                'solution' => "Step 1: Row 2: a+b, b+c, c+d. Row 3: a+2b+c, b+2c+d. Row 4: a + 3b + 3c + d.\nStep 2: Direct build for 8, 19, 21, 13: Row 2 = 27, 40, 34; Row 3 = 67, 74; Top = 141.\nStep 3: Formula = 8 + 3(19) + 3(21) + 13 = 141.\nAnswer: Top = a + 3b + 3c + d; Formula gives 8 + 57 + 63 + 13 = 141, matching Row 2 (27, 40, 34) → Row 3 (67, 74) → Top (141)",
            ],
            [
                'name' => '[Board S3] Q35. Explain how to find the largest product in □□ × □ using any three distinct non-zero digits p < q < r, and apply this rule to: (i) {1, 3, 7}, (ii) {3, 5, 9}, and (iii) {2, 5, 8}.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Put largest digit r as multiplier and remaining digits as qp: (i) 31 × 7 = 217, (ii) 53 × 9 = 477, (iii) 52 × 8 = 416', true],
                    ['Put smallest digit p as multiplier: (i) 73 × 1 = 73, (ii) 95 × 3 = 285, (iii) 85 × 2 = 170', false],
                    ['Put middle digit q as multiplier: (i) 71 × 3 = 213, (ii) 93 × 5 = 465, (iii) 82 × 5 = 410', false],
                    ['Put pq × r: (i) 13 × 7 = 91, (ii) 35 × 9 = 315, (iii) 25 × 8 = 200', false],
                ],
                'solution' => "Step 1: The largest product is always qp × r, where r is the largest digit.\nStep 2: (i) 31 × 7 = 217; (ii) 53 × 9 = 477; (iii) 52 × 8 = 416.\nAnswer: Put largest digit r as multiplier and remaining digits as qp: (i) 31 × 7 = 217, (ii) 53 × 9 = 477, (iii) 52 × 8 = 416",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Algebra Grid Puzzle:\nIn a 3 × 3 grid, shapes represent numbers and the rightmost column shows the sum of each row: Row 1 [Square, Square, Square] = 27; Row 2 [Circle, Circle, Square] = 19.\n(i) Find the value of Square and Circle.\n(ii) What is the sum of a row containing [Square, Circle, Square]?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Square = 9, Circle = 5; (ii) 23', true],
                    ['(i) Square = 9, Circle = 10; (ii) 28', false],
                    ['(i) Square = 8, Circle = 5; (ii) 21', false],
                    ['(i) Square = 9, Circle = 4; (ii) 22', false],
                ],
                'solution' => "Step 1: 3 × Square = 27 ⇒ Square = 9.\nStep 2: 2 × Circle + 9 = 19 ⇒ 2 × Circle = 10 ⇒ Circle = 5.\nStep 3: [Square, Circle, Square] = 9 + 5 + 9 = 23.\nAnswer: (i) Square = 9, Circle = 5; (ii) 23",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Karim and the Genie’s Deal:\nKarim starts with 7 coins and goes around a magical tree that doubles his coins each round, paying c coins to the genie after each round.\n(i) If c = 5, how many coins does Karim have after Round 1 and Round 2?\n(ii) If Karim wants his coins to increase every round, what condition must c satisfy relative to his starting coins?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Round 1: 9 coins, Round 2: 13 coins; (ii) c must be strictly less than his starting coins (c < 7)', true],
                    ['(i) Round 1: 14 coins, Round 2: 28 coins; (ii) c = 7', false],
                    ['(i) Round 1: 9 coins, Round 2: 11 coins; (ii) c > 7', false],
                    ['(i) Round 1: 2 coins, Round 2: 0 coins; (ii) c = 8', false],
                ],
                'solution' => "Step 1: Round 1: 2(7) − 5 = 9 coins. Round 2: 2(9) − 5 = 13 coins.\nStep 2: For 2x − c > x, we need c < x (cost per round must be less than the starting coins).\nAnswer: (i) Round 1: 9 coins, Round 2: 13 coins; (ii) c must be strictly less than his starting coins (c < 7)",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Divisibility by 37 and 3:\nA student takes the 3-digit number 258 and cycles its digits to form 582 and 825.\n(i) Find the sum 258 + 582 + 825.\n(ii) Express this sum in the form 111(a + b + c) and find the quotient when divided by 37.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1665; (ii) 111 × 15, quotient = 45', true],
                    ['(i) 1665; (ii) 111 × 15, quotient = 15', false],
                    ['(i) 1554; (ii) 111 × 14, quotient = 42', false],
                    ['(i) 1665; (ii) 111 × 15, quotient = 37', false],
                ],
                'solution' => "Step 1: 258 + 582 + 825 = 1665.\nStep 2: 111 × (2 + 5 + 8) = 111 × 15 = 1665.\nStep 3: 1665 ÷ 37 = 3 × 15 = 45.\nAnswer: (i) 1665; (ii) 111 × 15, quotient = 45",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Algebra Play, Board Set-3',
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
