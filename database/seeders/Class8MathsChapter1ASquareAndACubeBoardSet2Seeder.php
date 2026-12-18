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

class Class8MathsChapter1ASquareAndACubeBoardSet2Seeder extends Seeder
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
            ['name' => 'Chapter 1: A Square and A Cube', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S2] Q1. Why does locker #36 remain open in the 100-locker puzzle?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because 36 has an odd number of factors (factor 6 pairs with itself: 6 × 6).', true],
                    ['Because 36 is an even number.', false],
                    ['Because 36 is a prime number.', false],
                    ['Because 36 is a multiple of 6.', false],
                ],
                'solution' => "Step 1: Factors of 36 are 1, 2, 3, 4, 6, 9, 12, 18, 36 (9 factors — odd).\nStep 2: Thus locker #36 is toggled 9 times and remains open.\nAnswer: Because 36 has an odd number of factors (factor 6 pairs with itself: 6 × 6).",
            ],
            [
                'name' => '[Board S2] Q2. What is the square of 3/5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9/25', true],
                    ['6/10', false],
                    ['9/5', false],
                    ['3/25', false],
                ],
                'solution' => "Step 1: (3/5)² = (3/5) × (3/5) = 9/25.\nAnswer: 9/25",
            ],
            [
                'name' => '[Board S2] Q3. Which of the following numbers ends in 1 when squared?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['29', true],
                    ['23', false],
                    ['27', false],
                    ['24', false],
                ],
                'solution' => "Step 1: Numbers with 1 or 9 in the units place have squares ending in 1 (9² = 81).\nAnswer: 29",
            ],
            [
                'name' => '[Board S2] Q4. What is 22²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['484', true],
                    ['441', false],
                    ['529', false],
                    ['444', false],
                ],
                'solution' => "Step 1: 22 × 22 = 484.\nAnswer: 484",
            ],
            [
                'name' => '[Board S2] Q5. If a number is odd, what can you say about its square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Its square is always odd.', true],
                    ['Its square is always even.', false],
                    ['Its square can be even or odd.', false],
                    ['Its square always ends in 5.', false],
                ],
                'solution' => "Step 1: The product of two odd numbers is always odd, so the square of an odd number is always odd.\nAnswer: Its square is always odd.",
            ],
            [
                'name' => '[Board S2] Q6. Which of the following cannot be a perfect square solely based on its trailing zeros?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64000', true],
                    ['490000', false],
                    ['1600', false],
                    ['810000', false],
                ],
                'solution' => "Step 1: A perfect square can only have an even number of trailing zeros.\nStep 2: 64000 has 3 zeros (odd), so it cannot be a perfect square.\nAnswer: 64000",
            ],
            [
                'name' => '[Board S2] Q7. What is the 15th odd natural number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['29', true],
                    ['31', false],
                    ['27', false],
                    ['15', false],
                ],
                'solution' => "Step 1: The n-th odd natural number is 2n − 1.\nStep 2: For n = 15: 2(15) − 1 = 29.\nAnswer: 29",
            ],
            [
                'name' => '[Board S2] Q8. How many unit cubes of side 1 cm are needed to build a cube of side 4 cm?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64', true],
                    ['16', false],
                    ['27', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 4³ = 4 × 4 × 4 = 64 unit cubes.\nAnswer: 64",
            ],
            [
                'name' => '[Board S2] Q9. Which of the following is NOT a perfect cube?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['500', true],
                    ['343', false],
                    ['729', false],
                    ['1728', false],
                ],
                'solution' => "Step 1: 500 = 2 × 2 × 5 × 5 × 5 cannot be split into three identical groups.\nStep 2: 343 = 7³, 729 = 9³, and 1728 = 12³.\nAnswer: 500",
            ],
            [
                'name' => '[Board S2] Q10. What is (4/6)³?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['64/216 (or 8/27)', true],
                    ['12/18', false],
                    ['16/36', false],
                    ['64/36', false],
                ],
                'solution' => "Step 1: (4/6)³ = 4³/6³ = 64/216 = 8/27.\nAnswer: 64/216 (or 8/27)",
            ],
            [
                'name' => '[Board S2] Q11. What is the positive square root of 81 using repeated subtraction of odd numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9 (reaches 0 at the 9th step)', true],
                    ['8 (reaches 0 at the 8th step)', false],
                    ['10', false],
                    ['7', false],
                ],
                'solution' => "Step 1: Subtracting 1, 3, 5, 7, 9, 11, 13, 15, 17 from 81 reaches 0 in 9 steps.\nStep 2: Hence √81 = 9.\nAnswer: 9 (reaches 0 at the 9th step)",
            ],
            [
                'name' => '[Board S2] Q12. Who compiled the first known lists of perfect squares and perfect cubes around 1700 BCE on clay tablets?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The Babylonians', true],
                    ['The Greeks', false],
                    ['The Romans', false],
                    ['The Chinese', false],
                ],
                'solution' => "Step 1: The Babylonians compiled lists of perfect squares and cubes on clay tablets around 1700 BCE.\nAnswer: The Babylonians",
            ],
            [
                'name' => '[Board S2] Q13. In Sanskrit mathematical works, what was the fourth power called?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['varga-varga', true],
                    ['ghana-mula', false],
                    ['varga-mula', false],
                    ['pada', false],
                ],
                'solution' => "Step 1: Square = varga, Cube = ghana, Fourth power = varga-varga.\nAnswer: varga-varga",
            ],
            [
                'name' => '[Board S2] Q14. What are the two integer square roots of 64?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['+8 and −8', true],
                    ['+8 only', false],
                    ['+4 and −4', false],
                    ['+32 and −32', false],
                ],
                'solution' => "Step 1: Both 8² = 64 and (−8)² = 64.\nStep 2: Thus √64 = ±8.\nAnswer: +8 and −8",
            ],
            [
                'name' => '[Board S2] Q15. Between which two consecutive integers does √250 lie?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15 and 16 (15² = 225, 16² = 256)', true],
                    ['14 and 15', false],
                    ['16 and 17', false],
                    ['12 and 13', false],
                ],
                'solution' => "Step 1: 15² = 225 < 250 < 256 = 16².\nStep 2: So 15 < √250 < 16 (and √250 is closer to 16).\nAnswer: 15 and 16 (15² = 225, 16² = 256)",
            ],
            [
                'name' => '[Board S2] Q16. What is the cube of 15?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3375', true],
                    ['225', false],
                    ['2744', false],
                    ['4096', false],
                ],
                'solution' => "Step 1: 15³ = 15 × 15 × 15 = 225 × 15 = 3375.\nAnswer: 3375",
            ],
            [
                'name' => '[Board S2] Q17. What is ∛1000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['100', false],
                    ['31.6', false],
                    ['30', false],
                ],
                'solution' => "Step 1: 10³ = 1000, so ∛1000 = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S2] Q18. Look at the Square Pairs sequence: 3, 6, 10, 15, 1. Why does this arrangement work?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because every pair of adjacent numbers sums to a perfect square (9, 16, 25, 16).', true],
                    ['Because every pair sums to a cube.', false],
                    ['Because all numbers are prime.', false],
                    ['Because the difference is always 3.', false],
                ],
                'solution' => "Step 1: 3 + 6 = 9 (3²), 6 + 10 = 16 (4²), 10 + 15 = 25 (5²), 15 + 1 = 16 (4²).\nAnswer: Because every pair of adjacent numbers sums to a perfect square (9, 16, 25, 16).",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): 38 is not a perfect square. Reason (R): When we successively subtract odd numbers 1, 3, 5, 7, 9, 11, 13 from 38, we cross over 0 (2 − 13 = −11) without hitting 0.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Every perfect square reduces to exactly 0 by subtracting consecutive odd numbers from 1.\nStep 2: 38 leaves 2 − 13 = −11, proving it is not a square.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): The number 1729 is a taxicab number. Reason (R): 1729 can be written as 1³ + 12³ and also as 9³ + 10³.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: 1³ + 12³ = 1 + 1728 = 1729, and 9³ + 10³ = 729 + 1000 = 1729.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S2] Q21. Write the next two squares after 29² that end in 1 (from the sequence 1², 9², 11², 19², 21², 29²).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['31² (= 961) and 39² (= 1521)', true],
                    ['30² and 40²', false],
                    ['33² and 37²', false],
                    ['31² and 41²', false],
                ],
                'solution' => "Step 1: Numbers ending in 1 or 9 have squares ending in 1.\nStep 2: After 29², the next two are 31² = 961 and 39² = 1521.\nAnswer: 31² (= 961) and 39² (= 1521)",
            ],
            [
                'name' => '[Board S2] Q22. Find the cube root of 10648 using prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['22', true],
                    ['24', false],
                    ['18', false],
                    ['32', false],
                ],
                'solution' => "Step 1: 10648 = 2 × 2 × 2 × 11 × 11 × 11 = 2³ × 11³.\nStep 2: ∛10648 = 2 × 11 = 22.\nAnswer: 22",
            ],
            [
                'name' => '[Board S2] Q23. Find how many natural numbers lie between the squares of 25 and 26.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['50', true],
                    ['51', false],
                    ['49', false],
                    ['25', false],
                ],
                'solution' => "Step 1: Between n² and (n + 1)², there are 2n numbers.\nStep 2: For n = 25: 2 × 25 = 50.\nAnswer: 50",
            ],
            [
                'name' => '[Board S2] Q24. Compute the value of (13.08)³? No — compute the cube of (−1.2) and (2/3).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(−1.2)³ = −1.728 and (2/3)³ = 8/27', true],
                    ['(−1.2)³ = 1.728 and (2/3)³ = 6/9', false],
                    ['(−1.2)³ = −1.44 and (2/3)³ = 4/9', false],
                    ['(−1.2)³ = −3.6 and (2/3)³ = 8/9', false],
                ],
                'solution' => "Step 1: (−1.2)³ = (−1.2) × (−1.2) × (−1.2) = −1.728.\nStep 2: (2/3)³ = 2³/3³ = 8/27.\nAnswer: (−1.2)³ = −1.728 and (2/3)³ = 8/27",
            ],
            [
                'name' => '[Board S2] Q25. Name the Arabic and Latin words emulated from the Sanskrit word mula (root) for square/cube roots.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Arabic: jidhr; Latin: radix.', true],
                    ['Arabic: al-jabr; Latin: varga.', false],
                    ['Arabic: ghana; Latin: pada.', false],
                    ['Arabic: krti; Latin: bīja.', false],
                ],
                'solution' => "Step 1: As noted on page 16, the Sanskrit term 'mula' was emulated in Arabic as 'jidhr' and in Latin as 'radix'.\nAnswer: Arabic: jidhr; Latin: radix.",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S2] Q26. Find the square root of 1764 using prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['42', true],
                    ['38', false],
                    ['44', false],
                    ['48', false],
                ],
                'solution' => "Step 1: Prime factorise 1764: 1764 = 2 × 2 × 3 × 3 × 7 × 7.\nStep 2: Group into pairs: 1764 = (2 × 3 × 7)² = 42².\nStep 3: √1764 = 42.\nAnswer: 42",
            ],
            [
                'name' => '[Board S2] Q27. Find the smallest number by which 500 must be multiplied to make it a perfect cube, and find the cube root of the new number.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Multiply by 2; cube root = 10 (1000 = 10³).', true],
                    ['Multiply by 5; cube root = 15.', false],
                    ['Multiply by 4; cube root = 20.', false],
                    ['Multiply by 10; cube root = 50.', false],
                ],
                'solution' => "Step 1: 500 = 2 × 2 × 5 × 5 × 5 = 2² × 5³.\nStep 2: We need one more 2 to form 2³.\nStep 3: Multiply by 2: 500 × 2 = 1000 = 10³ -> Cube root = 10.\nAnswer: Multiply by 2; cube root = 10.",
            ],
            [
                'name' => '[Board S2] Q28. Check whether 25 is a perfect square by successively subtracting consecutive odd numbers starting from 1, and state √25.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['25 − 1 = 24, 24 − 3 = 21, 21 − 5 = 16, 16 − 7 = 9, 9 − 9 = 0 (5 steps, so √25 = 5).', true],
                    ['Takes 6 steps, so √25 = 6.', false],
                    ['Does not reach 0, so 25 is not a square.', false],
                    ['Takes 4 steps, so √25 = 4.', false],
                ],
                'solution' => "Step 1: 25 − 1 = 24.\nStep 2: 24 − 3 = 21.\nStep 3: 21 − 5 = 16.\nStep 4: 16 − 7 = 9.\nStep 5: 9 − 9 = 0.\nStep 6: Since 0 is reached at the 5th step, 25 = 5² and √25 = 5.\nAnswer: 5 steps, so √25 = 5.",
            ],
            [
                'name' => '[Board S2] Q29. Express 6³ = 216 and 7³ = 343 as sums of consecutive odd numbers using the pattern on Page 14.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6³ = 31 + 33 + 35 + 37 + 39 + 41; 7³ = 43 + 45 + 47 + 49 + 51 + 53 + 55.', true],
                    ['6³ = 21 + 23 + 25 + 27 + 29; 7³ = 31 + 33 + 35 + 37 + 39 + 41.', false],
                    ['6³ = 1 + 3 + 5 + 7 + 9 + 11; 7³ = 13 + 15 + 17 + 19 + 21 + 23 + 25.', false],
                    ['6³ = 33 + 35 + 37 + 39 + 41 + 43; 7³ = 45 + 47 + 49 + 51 + 53 + 55 + 57.', false],
                ],
                'solution' => "Step 1: 5³ ends at 29, so 6³ is the sum of the next 6 odd numbers: 31 + 33 + 35 + 37 + 39 + 41 = 216.\nStep 2: 7³ is the sum of the next 7 odd numbers: 43 + 45 + 47 + 49 + 51 + 53 + 55 = 343.\nAnswer: 6³ = 31+33+35+37+39+41; 7³ = 43+45+47+49+51+53+55.",
            ],
            [
                'name' => '[Board S2] Q30. Write the prime factorisation of 12 (2 × 2 × 3) and then write the prime factorisation of 12³ = 1728 in triplet form.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['12³ = 2³ × 2³ × 3³ (or 2⁶ × 3³)', true],
                    ['12³ = 2² × 3³', false],
                    ['12³ = 2³ × 3²', false],
                    ['12³ = 2⁴ × 3⁴', false],
                ],
                'solution' => "Step 1: 12 = 2 × 2 × 3.\nStep 2: Each prime factor appears three times in 12³: 12³ = (2×2×2) × (2×2×2) × (3×3×3) = 2³ × 2³ × 3³ = 1728.\nAnswer: 12³ = 2³ × 2³ × 3³",
            ],
            [
                'name' => '[Board S2] Q31. Estimate √600 between two consecutive whole numbers and identify which whole number it is closer to.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Between 24 and 25 (24² = 576, 25² = 625); slightly closer to 24 (576 is 24 away, 625 is 25 away).', true],
                    ['Between 23 and 24; closer to 23.', false],
                    ['Between 25 and 26; closer to 25.', false],
                    ['Between 20 and 21; closer to 21.', false],
                ],
                'solution' => "Step 1: 24² = 576 and 25² = 625, so 24 < √600 < 25.\nStep 2: Distance from 576 is 600 − 576 = 24; distance from 625 is 625 − 600 = 25.\nStep 3: Thus √600 is slightly closer to 24.\nAnswer: Between 24 and 25; closer to 24.",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S2] Q32. Using the table of squares from 1² to 30², find how many perfect squares lie in each block of 100 from 1 to 1000: 1–100, 101–200, 201–300, 301–400, 401–500, 501–600, 601–700, 701–800, 801–900, 901–1000.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['10, 4, 3, 3, 2, 2, 2, 2, 2, 1 (total 31 squares from 1² to 31² = 961).', true],
                    ['10, 5, 4, 3, 3, 2, 2, 2, 1, 1.', false],
                    ['10, 4, 4, 3, 2, 2, 2, 1, 1, 1.', false],
                    ['9, 4, 3, 3, 2, 2, 2, 2, 2, 1.', false],
                ],
                'solution' => "Step 1: 1–100: 1²..10² (10).\nStep 2: 101–200: 11²..14² (4).\nStep 3: 201–300: 15²..17² (3).\nStep 4: 301–400: 18²..20² (3).\nStep 5: 401–500: 21²,22² (2); 501–600: 23²,24² (2); 601–700: 25²,26² (2); 701–800: 27²,28² (2); 801–900: 29²,30² (2); 901–1000: 31² (1).\nAnswer: 10, 4, 3, 3, 2, 2, 2, 2, 2, 1.",
            ],
            [
                'name' => '[Board S2] Q33. Find the smallest square number divisible by 6, 9, and 15, and find its square root.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['900; square root = 30', true],
                    ['90; square root = 9.49', false],
                    ['3600; square root = 60', false],
                    ['8100; square root = 90', false],
                ],
                'solution' => "Step 1: Find LCM(6, 9, 15): 6 = 2×3, 9 = 3², 15 = 3×5 -> LCM = 2 × 3² × 5 = 90.\nStep 2: In 90, prime factors 2 and 5 are unpaired.\nStep 3: Multiply 90 by 2 × 5 = 10 -> 90 × 10 = 900.\nStep 4: √900 = 30.\nAnswer: 900; square root = 30",
            ],
            [
                'name' => '[Board S2] Q34. Find the cube root of 13824 by prime factorisation, and verify by estimation.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['24', true],
                    ['26', false],
                    ['22', false],
                    ['18', false],
                ],
                'solution' => "Step 1: Prime factorise 13824: 13824 = 2⁹ × 3³ = (2³ × 3)³ = (8 × 3)³ = 24³.\nStep 2: Thus ∛13824 = 24.\nStep 3: Estimation check: 20³ = 8000 < 13824 < 27000 = 30³, and 13824 ends in 4 (4³ = 64 ends in 4) -> 24.\nAnswer: 24",
            ],
            [
                'name' => '[Board S2] Q35. Compare the successive difference levels of perfect squares (1, 4, 9, 16, 25, 36) and perfect cubes (1, 8, 27, 64, 125, 216). State at which level each becomes constant and what the constant values are.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Squares become constant at Level 2 (constant = 2); Cubes become constant at Level 3 (constant = 6).', true],
                    ['Squares become constant at Level 1 (constant = 3); Cubes at Level 2 (constant = 6).', false],
                    ['Both become constant at Level 2.', false],
                    ['Squares at Level 2 (constant = 4); Cubes at Level 3 (constant = 12).', false],
                ],
                'solution' => "Step 1: Squares (1, 4, 9, 16, 25, 36): Level 1 = 3, 5, 7, 9, 11; Level 2 = 2, 2, 2, 2.\nStep 2: Cubes (1, 8, 27, 64, 125, 216): Level 1 = 7, 19, 37, 61, 91; Level 2 = 12, 18, 24, 30; Level 3 = 6, 6, 6.\nAnswer: Squares: Level 2 (constant 2); Cubes: Level 3 (constant 6).",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S2] Q36. Case Study (Square Pairs Puzzle): The numbers 3, 6, 10, 15, 1 have every adjacent pair summing to a square (9, 16, 25, 16). Find a 6-number arrangement using 1, 2, 3, 6, 8, 10 (or check which pairs sum to squares) — specifically, in the sequence 8, 1, 15, 10, 6, 3, what are the sums of the adjacent pairs?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['9, 16, 25, 16, 9 (all are perfect squares: 3², 4², 5², 4², 3²).', true],
                    ['9, 15, 25, 16, 9.', false],
                    ['8, 16, 25, 16, 9.', false],
                    ['9, 16, 24, 16, 9.', false],
                ],
                'solution' => "Step 1: Compute each adjacent sum: 8 + 1 = 9 = 3².\nStep 2: 1 + 15 = 16 = 4².\nStep 3: 15 + 10 = 25 = 5².\nStep 4: 10 + 6 = 16 = 4².\nStep 5: 6 + 3 = 9 = 3².\nAnswer: 9, 16, 25, 16, 9 (all perfect squares).",
            ],
            [
                'name' => '[Board S2] Q37. Case Study (Aribam and Bijou’s Square Root Game): Aribam says 25 → Bijou says 5; Bijou says 81 → Aribam says 9; Aribam says 250 → Bijou must estimate. Why can’t Bijou give an exact integer, and which integer is √250 closest to?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['250 is not a perfect square (ends in a single zero); √250 lies between 15 and 16 and is closer to 16 (since 16² = 256 is 6 away, while 15² = 225 is 25 away).', true],
                    ['250 is not a perfect square; √250 is closer to 15.', false],
                    ['250 is a perfect square with root 25.', false],
                    ['√250 lies between 16 and 17.', false],
                ],
                'solution' => "Step 1: 250 ends in 1 zero (odd number of zeros), so it cannot be a perfect square.\nStep 2: 15² = 225 and 16² = 256, so 15 < √250 < 16.\nStep 3: 256 − 250 = 6 < 250 − 225 = 25, so √250 is much closer to 16.\nAnswer: Not a square; closest to 16.",
            ],
            [
                'name' => '[Board S2] Q38. Case Study (Sanskrit & Historical Terms): Match the ancient terms/scholars: (i) Aryabhata (499 CE) — varga, (ii) Brahmagupta (628 CE) — pada of a krti, (iii) ghana-mula, (iv) Babylonians (1700 BCE).',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Square figure/power; (ii) Root of a square; (iii) Cube root; (iv) First known square & cube tables on clay tablets.', true],
                    ['(i) Cube root; (ii) Fourth power; (iii) Square; (iv) Paper books.', false],
                    ['(i) Prime factor; (ii) Cube; (iii) Square root; (iv) Taxicab numbers.', false],
                    ['(i) Cube; (ii) Cube root; (iii) Fourth power; (iv) Algebra.', false],
                ],
                'solution' => "Step 1: Aryabhata (499 CE) defined varga as a square figure/area/product of two equal quantities.\nStep 2: Brahmagupta (628 CE) explained pada (root) of a krti (square).\nStep 3: ghana-mula means cube root; Babylonians (1700 BCE) left square/cube lists on clay tablets.\nAnswer: (i) Square; (ii) Square root; (iii) Cube root; (iv) Clay-tablet square & cube tables.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'A Square and A Cube, Board Set-2',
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
