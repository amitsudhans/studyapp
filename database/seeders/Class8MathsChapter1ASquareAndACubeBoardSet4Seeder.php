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

class Class8MathsChapter1ASquareAndACubeBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. Which of the following numbers has an odd number of factors?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['144', true],
                    ['120', false],
                    ['150', false],
                    ['98', false],
                ],
                'solution' => "Step 1: Only perfect squares have an odd number of factors.\nStep 2: 144 = 12², so 144 has an odd number of factors.\nAnswer: 144",
            ],
            [
                'name' => '[Board S4] Q2. What is 25²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['625', true],
                    ['525', false],
                    ['675', false],
                    ['575', false],
                ],
                'solution' => "Step 1: 25 × 25 = 625.\nAnswer: 625",
            ],
            [
                'name' => '[Board S4] Q3. What is the units digit of 74²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['8', false],
                    ['2', false],
                ],
                'solution' => "Step 1: 4² = 16, so 74² ends in 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S4] Q4. What is 16³?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4096', true],
                    ['3375', false],
                    ['4913', false],
                    ['2744', false],
                ],
                'solution' => "Step 1: 16³ = 16 × 16 × 16 = 256 × 16 = 4096.\nAnswer: 4096",
            ],
            [
                'name' => '[Board S4] Q5. What is ∛(−27)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−3', true],
                    ['3', false],
                    ['−9', false],
                    ['Not defined', false],
                ],
                'solution' => "Step 1: (−3) × (−3) × (−3) = −27, so ∛(−27) = −3.\nAnswer: −3",
            ],
            [
                'name' => '[Board S4] Q6. How many zeros are at the end of 700²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 zeros (490000)', true],
                    ['2 zeros', false],
                    ['6 zeros', false],
                    ['3 zeros', false],
                ],
                'solution' => "Step 1: 700 has 2 trailing zeros, so 700² = 490000 has 2 × 2 = 4 trailing zeros.\nAnswer: 4 zeros (490000)",
            ],
            [
                'name' => '[Board S4] Q7. How many zeros are at the end of 20³?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 zeros (8000)', true],
                    ['2 zeros', false],
                    ['6 zeros', false],
                    ['1 zero', false],
                ],
                'solution' => "Step 1: 20 has 1 trailing zero, so 20³ = 8000 has 3 × 1 = 3 trailing zeros.\nAnswer: 3 zeros (8000)",
            ],
            [
                'name' => '[Board S4] Q8. What is the difference between 17² and 16²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['33', true],
                    ['32', false],
                    ['34', false],
                    ['1', false],
                ],
                'solution' => "Step 1: 17² − 16² = 289 − 256 = 33 (also 17 + 16 = 33).\nAnswer: 33",
            ],
            [
                'name' => '[Board S4] Q9. If p and q are two successive perfect squares (p < q), how many natural numbers lie strictly between them?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['q − p − 1', true],
                    ['q − p', false],
                    ['q − p + 1', false],
                    ['q + p − 1', false],
                ],
                'solution' => "Step 1: Strictly between p and q, there are q − p − 1 natural numbers.\nAnswer: q − p − 1",
            ],
            [
                'name' => '[Board S4] Q10. What is the smallest natural number by which 24 must be multiplied to make it a perfect square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['2', false],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 24 = 2 × 2 × 2 × 3 = 2² × 2 × 3.\nStep 2: Multiply by 2 × 3 = 6 to get 144 = 12².\nAnswer: 6",
            ],
            [
                'name' => '[Board S4] Q11. What is the smallest natural number by which 24 must be multiplied to make it a perfect cube?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['3', false],
                    ['6', false],
                    ['2', false],
                ],
                'solution' => "Step 1: 24 = 2³ × 3.\nStep 2: Multiply by 3² = 9 to get 216 = 6³.\nAnswer: 9",
            ],
            [
                'name' => '[Board S4] Q12. What is the cube root of 15³?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['225', false],
                    ['3375', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Cube root is the inverse of cubing, so ∛(n³) = n = 15.\nAnswer: 15",
            ],
            [
                'name' => '[Board S4] Q13. Which of the following is equal to 13 + 15 + 17 + 19?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4³ (= 64)', true],
                    ['4² (= 16)', false],
                    ['3³ (= 27)', false],
                    ['5³ (= 125)', false],
                ],
                'solution' => "Step 1: 13 + 15 + 17 + 19 = 64 = 4³.\nAnswer: 4³ (= 64)",
            ],
            [
                'name' => '[Board S4] Q14. In the pattern 1² + 2² + 2² = 3², 2² + 3² + 6² = 7², 3² + 4² + 12² = 13², what is the missing number in 5² + 6² + (___)² = 31²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', true],
                    ['25', false],
                    ['29', false],
                    ['36', false],
                ],
                'solution' => "Step 1: Third term is the product of the first two bases: 5 × 6 = 30.\nStep 2: Check: 25 + 36 + 900 = 961 = 31².\nAnswer: 30",
            ],
            [
                'name' => '[Board S4] Q15. What is the positive square root of 1600?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['40', true],
                    ['400', false],
                    ['16', false],
                    ['80', false],
                ],
                'solution' => "Step 1: 40 × 40 = 1600, so √1600 = 40.\nAnswer: 40",
            ],
            [
                'name' => '[Board S4] Q16. Which Sanskrit term did Brahmagupta (628 CE) use for the root of a square (krti)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['pada', true],
                    ['ghana', false],
                    ['varga-varga', false],
                    ['bīja', false],
                ],
                'solution' => "Step 1: Brahmagupta explained: 'The pada (root) of a krti (square) is that of which it is a square.'\nAnswer: pada",
            ],
            [
                'name' => '[Board S4] Q17. What is the cube of a negative integer always equal to in sign?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Negative', true],
                    ['Positive', false],
                    ['Zero', false],
                    ['Either positive or negative', false],
                ],
                'solution' => "Step 1: (−) × (−) × (−) = (+ ) × (−) = (−), so the cube of any negative integer is always negative.\nAnswer: Negative",
            ],
            [
                'name' => '[Board S4] Q18. What is the approximate integer closest to √50?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7 (since 7² = 49)', true],
                    ['8 (since 8² = 64)', false],
                    ['6 (since 6² = 36)', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 7² = 49 < 50 < 64 = 8², and 50 is just 1 away from 49.\nAnswer: 7 (since 7² = 49)",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): No 2-digit number has a 3-digit cube. Reason (R): The smallest 2-digit number is 10, and 10³ = 1000 already has 4 digits.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: Since 10³ = 1000 has 4 digits, every 2-digit number ≥ 10 has a cube ≥ 1000 (at least 4 digits).\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): In a square of side 3/5 units, the area is smaller than the side length. Reason (R): (3/5)² = 9/25, and 9/25 < 15/25 (= 3/5).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: For numbers between 0 and 1, squaring makes them smaller: 9/25 < 3/5.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S4] Q21. Write the squares of: 21, 22, 23, 24.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['441, 484, 529, 576', true],
                    ['441, 484, 519, 576', false],
                    ['421, 484, 529, 576', false],
                    ['441, 464, 529, 576', false],
                ],
                'solution' => "Step 1: 21² = 441, 22² = 484, 23² = 529, 24² = 576.\nAnswer: 441, 484, 529, 576",
            ],
            [
                'name' => '[Board S4] Q22. Find the cubes of: 12, 14, 16, 20.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1728, 2744, 4096, 8000', true],
                    ['1728, 2744, 4096, 4000', false],
                    ['1728, 2197, 4096, 8000', false],
                    ['1331, 2744, 4096, 8000', false],
                ],
                'solution' => "Step 1: 12³ = 1728, 14³ = 2744, 16³ = 4096, 20³ = 8000.\nAnswer: 1728, 2744, 4096, 8000",
            ],
            [
                'name' => '[Board S4] Q23. Show that 4104 is a taxicab number by writing it as the sum of two positive cubes in two different ways.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['4104 = 2³ + 16³ (= 8 + 4096) and 4104 = 9³ + 15³ (= 729 + 3375).', true],
                    ['4104 = 1³ + 16³ and 10³ + 14³.', false],
                    ['4104 = 3³ + 16³ and 8³ + 15³.', false],
                    ['4104 = 4³ + 15³ and 12³ + 13³.', false],
                ],
                'solution' => "Step 1: 2³ + 16³ = 8 + 4096 = 4104.\nStep 2: 9³ + 15³ = 729 + 3375 = 4104.\nAnswer: 2³ + 16³ and 9³ + 15³.",
            ],
            [
                'name' => '[Board S4] Q24. Find the number of natural numbers lying between: (i) 12² and 13², and (ii) 50² and 51².',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(i) 24; (ii) 100', true],
                    ['(i) 25; (ii) 101', false],
                    ['(i) 26; (ii) 102', false],
                    ['(i) 12; (ii) 50', false],
                ],
                'solution' => "Step 1: Between n² and (n + 1)², there are 2n numbers.\nStep 2: (i) 2 × 12 = 24; (ii) 2 × 50 = 100.\nAnswer: (i) 24; (ii) 100",
            ],
            [
                'name' => '[Board S4] Q25. Explain why 6400 cannot be a perfect cube, even though it is a perfect square.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6400 ends in 2 zeros (even, so it can be a square 80²), whereas a perfect cube must have trailing zeros in multiples of 3 (3, 6, 9, ...).', true],
                    ['6400 is too large to be a cube.', false],
                    ['Because 64 is not a cube.', false],
                    ['Because 6400 is even.', false],
                ],
                'solution' => "Step 1: 6400 = 80² (2 zeros = even -> square).\nStep 2: 6400 = 2⁸ × 5², so 2 and 5 do not form triplets, and 2 trailing zeros is not a multiple of 3.\nAnswer: Trailing zeros in a cube must be a multiple of 3, whereas 6400 has 2 zeros.",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S4] Q26. Find the square root of 1296 by prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['36', true],
                    ['34', false],
                    ['38', false],
                    ['46', false],
                ],
                'solution' => "Step 1: 1296 = 2⁴ × 3⁴ = (2² × 3²)² = 36².\nStep 2: √1296 = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S4] Q27. Find the cube root of 5832 by prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['18', true],
                    ['16', false],
                    ['22', false],
                    ['28', false],
                ],
                'solution' => "Step 1: 5832 = 2³ × 3⁶ = (2 × 3²)³ = 18³.\nStep 2: ∛5832 = 18.\nAnswer: 18",
            ],
            [
                'name' => '[Board S4] Q28. Estimate √2601 without prime factorisation, showing your interval-narrowing steps.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['51 (between 50² = 2500 and 55² = 3025; last digit 1 -> 51).', true],
                    ['49', false],
                    ['59', false],
                    ['41', false],
                ],
                'solution' => "Step 1: 50² = 2500 < 2601 < 3600 = 60², so 50 < √2601 < 60.\nStep 2: Last digit is 1, so root ends in 1 or 9 (51 or 59).\nStep 3: 55² = 3025 > 2601, so root < 55 -> √2601 = 51.\nAnswer: 51",
            ],
            [
                'name' => '[Board S4] Q29. Find the smallest number by which 1800 must be multiplied to make it a perfect cube, and find the cube root of the resulting cube.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Multiply by 15 (= 3 × 5); cube root = 30 (27000 = 30³).', true],
                    ['Multiply by 3; cube root = 18.', false],
                    ['Multiply by 5; cube root = 20.', false],
                    ['Multiply by 2; cube root = 15.', false],
                ],
                'solution' => "Step 1: 1800 = 2³ × 3² × 5².\nStep 2: To complete triplets for 3 and 5, multiply by 3 × 5 = 15.\nStep 3: 1800 × 15 = 27000 = 30³ -> Cube root = 30.\nAnswer: Multiply by 15; cube root = 30.",
            ],
            [
                'name' => '[Board S4] Q30. Check whether 75 is a perfect square by subtracting consecutive odd numbers starting from 1.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Not a perfect square; after 8 subtractions (1 to 15) we get 11, and 11 − 17 = −6 (crosses 0).', true],
                    ['It is a perfect square (8²).', false],
                    ['Not a perfect square; reaches 0 at step 9.', false],
                    ['It is a perfect square (9²).', false],
                ],
                'solution' => "Step 1: 75−1=74, 74−3=71, 71−5=66, 66−7=59, 59−9=50, 50−11=39, 39−13=26, 26−15=11.\nStep 2: Next subtraction: 11 − 17 = −6 (crosses 0 without hitting 0).\nStep 3: Therefore 75 is not a perfect square.\nAnswer: Not a perfect square (crosses 0 at 11 − 17 = −6).",
            ],
            [
                'name' => '[Board S4] Q31. Find the square of 13.08? No — compute (0.4)² + (0.3)³.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['0.187', true],
                    ['0.1627', false],
                    ['0.25', false],
                    ['0.43', false],
                ],
                'solution' => "Step 1: (0.4)² = 0.4 × 0.4 = 0.16.\nStep 2: (0.3)³ = 0.3 × 0.3 × 0.3 = 0.027.\nStep 3: Sum = 0.16 + 0.027 = 0.187.\nAnswer: 0.187",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S4] Q32. A gardener wants to plant 1521 saplings in a square grid (equal rows and columns). Find the number of rows. If 80 more saplings arrive, how many more saplings are needed to form the next larger square grid?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['39 rows (39² = 1521); next square is 40² = 1600, wait: 1521 + 80 = 1601 (> 1600), so next square after 1601 is 41² = 1681, needing 80 more saplings.', true],
                    ['39 rows; 19 more saplings needed.', false],
                    ['41 rows; 80 more saplings needed.', false],
                    ['37 rows; 100 more saplings needed.', false],
                ],
                'solution' => "Step 1: 1521 = 3² × 13² = 39², so there are 39 rows.\nStep 2: With 80 more saplings: 1521 + 80 = 1601.\nStep 3: Since 40² = 1600 < 1601 < 1681 = 41², the next larger square is 41² = 1681.\nStep 4: Additional saplings needed = 1681 − 1601 = 80 saplings.\nAnswer: 39 rows; 80 more saplings needed for 41 × 41.",
            ],
            [
                'name' => '[Board S4] Q33. Find the smallest number by which 396 must be multiplied to make it a perfect square, and also the smallest number by which 396 must be divided to make it a perfect square.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Multiply by 11 (product = 4356 = 66²); Divide by 11 (quotient = 36 = 6²).', true],
                    ['Multiply by 3; Divide by 2.', false],
                    ['Multiply by 11; Divide by 3.', false],
                    ['Multiply by 22; Divide by 11.', false],
                ],
                'solution' => "Step 1: Prime factorise 396: 396 = 2 × 2 × 3 × 3 × 11 = 2² × 3² × 11.\nStep 2: Only 11 is unpaired.\nStep 3: Multiplying by 11 gives 396 × 11 = 4356 = 66².\nStep 4: Dividing by 11 removes the unpaired 11, giving 396 ÷ 11 = 36 = 6².\nAnswer: Multiply by 11 (66²); Divide by 11 (6²).",
            ],
            [
                'name' => '[Board S4] Q34. Find the cube root of 74088 using prime factorisation, and verify by estimation.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['42', true],
                    ['32', false],
                    ['48', false],
                    ['38', false],
                ],
                'solution' => "Step 1: 74088 = 2³ × 3³ × 7³ = (2 × 3 × 7)³ = 42³.\nStep 2: Thus ∛74088 = 42.\nStep 3: Estimation check: 40³ = 64000 < 74088 < 125000 = 50³, and 74088 ends in 8 (2³ = 8) -> 42.\nAnswer: 42",
            ],
            [
                'name' => '[Board S4] Q35. Prove why a 2-digit number’s cube always has 4, 5, or 6 digits (never 3 digits and never 7 digits).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Smallest 2-digit number is 10 (10³ = 1000, 4 digits) and largest is 99 (99³ = 970,299 < 100³ = 1,000,000, 6 digits).', true],
                    ['Because 10³ = 100 (3 digits) and 99³ = 999,999.', false],
                    ['Because 2 × 3 = 6 only.', false],
                    ['Because 10³ = 1000 and 99³ has 7 digits.', false],
                ],
                'solution' => "Step 1: Every 2-digit natural number n satisfies 10 ≤ n ≤ 99.\nStep 2: Minimum cube: 10³ = 1000 (which has 4 digits, so 3 digits is impossible).\nStep 3: Maximum cube: n < 100 implies n³ < 100³ = 1,000,000 (the smallest 7-digit number).\nStep 4: Specifically, 99³ = 970,299 (6 digits), so 7 or more digits is impossible.\nAnswer: 1000 ≤ n³ ≤ 970,299, so cubes of 2-digit numbers always have 4, 5, or 6 digits.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S4] Q36. Case Study (Cube Layers): A solid cube of edge 5 units is built from 1 × 1 × 1 unit cubes. How many unit cubes are in one horizontal layer, how many layers are there, and what is the total number of unit cubes?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['25 unit cubes per layer, 5 layers, 125 unit cubes in total.', true],
                    ['20 unit cubes per layer, 5 layers, 100 unit cubes in total.', false],
                    ['25 unit cubes per layer, 4 layers, 100 unit cubes in total.', false],
                    ['15 unit cubes per layer, 5 layers, 75 unit cubes in total.', false],
                ],
                'solution' => "Step 1: Each square layer is 5 × 5 = 25 unit cubes.\nStep 2: There are 5 such layers stacked vertically.\nStep 3: Total unit cubes = 25 × 5 = 5³ = 125.\nAnswer: 25 per layer, 5 layers, 125 total.",
            ],
            [
                'name' => '[Board S4] Q37. Case Study (13832 Taxicab Number): Ramanujan’s taxicab number 13832 is the sum of two positive cubes in two different ways: 2³ + 24³ and 18³ + 20³. Verify both sums by calculation.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['2³ + 24³ = 8 + 13824 = 13832; 18³ + 20³ = 5832 + 8000 = 13832.', true],
                    ['2³ + 24³ = 8 + 13824 = 13832; 18³ + 20³ = 4913 + 8000 = 12913.', false],
                    ['2³ + 24³ = 16 + 13816 = 13832; 18³ + 20³ = 5832 + 8000 = 13832.', false],
                    ['Neither sum equals 13832.', false],
                ],
                'solution' => "Step 1: 2³ = 8 and 24³ = 576 × 24 = 13824 -> 8 + 13824 = 13832.\nStep 2: 18³ = 324 × 18 = 5832 and 20³ = 8000 -> 5832 + 8000 = 13832.\nAnswer: Both sums equal 13832.",
            ],
            [
                'name' => '[Board S4] Q38. Case Study (Sanskrit Roots of Algebra & Powers): Match the Sanskrit terms from Section 1.3: varga, ghana, varga-mula, ghana-mula.',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['varga = square, ghana = cube, varga-mula = square root, ghana-mula = cube root.', true],
                    ['varga = cube, ghana = square, varga-mula = cube root, ghana-mula = square root.', false],
                    ['varga = fourth power, ghana = square, varga-mula = root, ghana-mula = factor.', false],
                    ['varga = triangle, ghana = circle, varga-mula = radius, ghana-mula = diameter.', false],
                ],
                'solution' => "Step 1: In ancient Sanskrit works (3rd century BCE onward), varga = square, ghana = cube, varga-mula = square root, and ghana-mula = cube root.\nAnswer: varga = square, ghana = cube, varga-mula = square root, ghana-mula = cube root.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'A Square and A Cube, Board Set-4',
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
