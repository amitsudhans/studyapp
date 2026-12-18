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

class Class8MathsChapter1ASquareAndACubeBoardSet1Seeder extends Seeder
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
                'name' => '[Board S1] Q1. In Queen Ratnamanjuri’s 100-locker puzzle, how many lockers remain open at the end?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10 lockers (1, 4, 9, 16, 25, 36, 49, 64, 81, 100)', true],
                    ['50 lockers (all even numbers)', false],
                    ['25 lockers (all prime numbers)', false],
                    ['5 lockers (1, 2, 3, 4, 5)', false],
                ],
                'solution' => "Step 1: A locker remains open only if it is toggled an odd number of times, i.e., if it has an odd number of factors.\nStep 2: Only perfect squares have an odd number of factors.\nStep 3: The perfect squares from 1 to 100 are 1, 4, 9, 16, 25, 36, 49, 64, 81, 100 (10 lockers).\nAnswer: 10 lockers (1, 4, 9, 16, 25, 36, 49, 64, 81, 100)",
            ],
            [
                'name' => '[Board S1] Q2. What is the passcode formed by the first five locker numbers that were toggled exactly twice?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2-3-5-7-11', true],
                    ['1-4-9-16-25', false],
                    ['2-4-6-8-10', false],
                    ['1-2-3-5-7', false],
                ],
                'solution' => "Step 1: Lockers toggled exactly twice have exactly 2 factors (1 and the number itself), which are prime numbers.\nStep 2: The first five prime numbers are 2, 3, 5, 7, 11.\nAnswer: 2-3-5-7-11",
            ],
            [
                'name' => '[Board S1] Q3. Which of the following numbers can NEVER be the units digit of a perfect square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7', true],
                    ['6', false],
                    ['9', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Perfect squares end only in 0, 1, 4, 5, 6, or 9.\nStep 2: They never end in 2, 3, 7, or 8.\nAnswer: 7",
            ],
            [
                'name' => '[Board S1] Q4. Which of the following is a perfect square?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1089', true],
                    ['2032', false],
                    ['2048', false],
                    ['1027', false],
                ],
                'solution' => "Step 1: 2032 (ends in 2), 2048 (ends in 8), and 1027 (ends in 7) cannot be perfect squares.\nStep 2: 1089 = 33 × 33 = 33², so 1089 is a perfect square.\nAnswer: 1089",
            ],
            [
                'name' => '[Board S1] Q5. If a natural number ends with 3 zeros, how many zeros will its square end with?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 zeros', true],
                    ['3 zeros', false],
                    ['9 zeros', false],
                    ['4 zeros', false],
                ],
                'solution' => "Step 1: Squaring a number doubles the number of trailing zeros.\nStep 2: 3 × 2 = 6 zeros.\nAnswer: 6 zeros",
            ],
            [
                'name' => '[Board S1] Q6. Which of the following squares has 6 in its units place?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['46²', true],
                    ['38²', false],
                    ['82²', false],
                    ['75²', false],
                ],
                'solution' => "Step 1: A number ending in 4 or 6 has a square ending in 6 (6 × 6 = 36).\nStep 2: 38² ends in 4, 82² ends in 4, and 75² ends in 5.\nAnswer: 46²",
            ],
            [
                'name' => '[Board S1] Q7. What is the sum of the first 10 odd natural numbers (1 + 3 + 5 + ... + 19)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100', true],
                    ['81', false],
                    ['121', false],
                    ['55', false],
                ],
                'solution' => "Step 1: The sum of the first n odd natural numbers is n².\nStep 2: For n = 10, sum = 10² = 100.\nAnswer: 100",
            ],
            [
                'name' => '[Board S1] Q8. Given 35² = 1225, what is 36² using the odd-number pattern?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1296 (1225 + 71)', true],
                    ['1261 (1225 + 36)', false],
                    ['1295 (1225 + 70)', false],
                    ['1260 (1225 + 35)', false],
                ],
                'solution' => "Step 1: The 36th odd number is 2(36) − 1 = 71.\nStep 2: 36² = 35² + 71 = 1225 + 71 = 1296.\nAnswer: 1296 (1225 + 71)",
            ],
            [
                'name' => '[Board S1] Q9. How many natural numbers lie between 16² and 17²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32', true],
                    ['33', false],
                    ['31', false],
                    ['16', false],
                ],
                'solution' => "Step 1: Between n² and (n + 1)², there are 2n numbers.\nStep 2: Here n = 16, so 2 × 16 = 32 numbers (289 − 256 − 1 = 32).\nAnswer: 32",
            ],
            [
                'name' => '[Board S1] Q10. What is the square of 2.5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6.25', true],
                    ['5.0', false],
                    ['62.5', false],
                    ['4.25', false],
                ],
                'solution' => "Step 1: (2.5)² = 2.5 × 2.5 = 6.25.\nAnswer: 6.25",
            ],
            [
                'name' => '[Board S1] Q11. What is the side length of a square whose area is 441 m²?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['21 m', true],
                    ['19 m', false],
                    ['22 m', false],
                    ['29 m', false],
                ],
                'solution' => "Step 1: Side = √441 = 21 m (since 21 × 21 = 441).\nAnswer: 21 m",
            ],
            [
                'name' => '[Board S1] Q12. What is the Hardy–Ramanujan Number (the smallest taxicab number expressible as the sum of two positive cubes in two different ways)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1729', true],
                    ['4104', false],
                    ['13832', false],
                    ['1331', false],
                ],
                'solution' => "Step 1: 1729 = 1³ + 12³ = 9³ + 10³ is the famous Hardy–Ramanujan Number.\nAnswer: 1729",
            ],
            [
                'name' => '[Board S1] Q13. What is the value of (−6)³?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['−216', true],
                    ['216', false],
                    ['−36', false],
                    ['−18', false],
                ],
                'solution' => "Step 1: (−6)³ = (−6) × (−6) × (−6) = 36 × (−6) = −216.\nAnswer: −216",
            ],
            [
                'name' => '[Board S1] Q14. What is the cube root of 512 (∛512)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['6', false],
                    ['9', false],
                    ['7', false],
                ],
                'solution' => "Step 1: 8 × 8 × 8 = 512, so ∛512 = 8.\nAnswer: 8",
            ],
            [
                'name' => '[Board S1] Q15. Without full calculation, what is the sum 91 + 93 + 95 + 97 + 99 + 101 + 103 + 105 + 107 + 109?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1000 (10³)', true],
                    ['729 (9³)', false],
                    ['1331 (11³)', false],
                    ['500', false],
                ],
                'solution' => "Step 1: There are 10 consecutive odd numbers forming the 10th group in the cube-odd-sum pattern.\nStep 2: Sum = 10³ = 1000.\nAnswer: 1000 (10³)",
            ],
            [
                'name' => '[Board S1] Q16. In ancient Sanskrit mathematics, what did the term varga-mula refer to?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Square root', true],
                    ['Cube root', false],
                    ['Fourth power', false],
                    ['Prime factor', false],
                ],
                'solution' => "Step 1: 'Varga' means square and 'mula' means root, so 'varga-mula' meant square root (and 'ghana-mula' meant cube root).\nAnswer: Square root",
            ],
            [
                'name' => '[Board S1] Q17. Which of the following expressions is the greatest?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['67³ − 66³', true],
                    ['43³ − 42³', false],
                    ['67² − 66²', false],
                    ['43² − 42²', false],
                ],
                'solution' => "Step 1: Differences of consecutive cubes grow much faster than differences of consecutive squares, and larger bases give larger differences.\nStep 2: 67³ − 66³ = 13267 is the greatest.\nAnswer: 67³ − 66³",
            ],
            [
                'name' => '[Board S1] Q18. Can a perfect cube end with exactly two zeros (00)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No; trailing zeros in a perfect cube always occur in multiples of 3 (3, 6, 9, ...).', true],
                    ['Yes; 10³ ends with two zeros.', false],
                    ['Yes; any even number of zeros is possible.', false],
                    ['Only for odd numbers.', false],
                ],
                'solution' => "Step 1: If a number ends in k zeros, its cube ends in 3k zeros.\nStep 2: Since 2 is not a multiple of 3, a perfect cube cannot end with exactly two zeros.\nAnswer: No; trailing zeros in a perfect cube always occur in multiples of 3.",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): 156 is not a perfect square. Reason (R): Its prime factorisation is 2 × 2 × 3 × 13, where 3 and 13 cannot be paired.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: A number is a perfect square only if all its prime factors can be grouped into pairs.\nStep 2: 156 = 2² × 3 × 13 has unpaired 3 and 13.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): 3375 is a perfect cube with cube root 15. Reason (R): Its prime factorisation 3 × 3 × 3 × 5 × 5 × 5 splits into three identical groups of (3 × 5).',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A.', true],
                    ['Both A and R are true but R is not the correct explanation of A.', false],
                    ['A is true but R is false.', false],
                    ['A is false but R is true.', false],
                ],
                'solution' => "Step 1: 3375 = (3 × 5)³ = 15³, so ∛3375 = 15.\nStep 2: Both A and R are true and R explains A.\nAnswer: Both A and R are true and R is the correct explanation of A.",
            ],

            // Section B: 5 VSA (2 marks each)
            [
                'name' => '[Board S1] Q21. Given 125² = 15625, find 126² without direct multiplication.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['15625 + 251 = 15876', true],
                    ['15625 + 126 = 15751', false],
                    ['15625 + 253 = 15878', false],
                    ['15625 + 26² = 16301', false],
                ],
                'solution' => "Step 1: Use (n + 1)² = n² + n + (n + 1) = n² + 2n + 1.\nStep 2: 126² = 125² + 125 + 126 = 15625 + 251 = 15876.\nAnswer: 15625 + 251 = 15876",
            ],
            [
                'name' => '[Board S1] Q22. Find the positive square root of 324 using prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['18', true],
                    ['16', false],
                    ['24', false],
                    ['14', false],
                ],
                'solution' => "Step 1: Prime factorise 324: 324 = 2 × 2 × 3 × 3 × 3 × 3.\nStep 2: Pair the factors: 324 = (2 × 3 × 3) × (2 × 3 × 3) = 18².\nStep 3: Therefore √324 = 18.\nAnswer: 18",
            ],
            [
                'name' => '[Board S1] Q23. Which of 108², 64², 292², 36² have 4 as their last digit?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['108² and 292²', true],
                    ['64² and 36²', false],
                    ['108² and 64²', false],
                    ['292² and 36²', false],
                ],
                'solution' => "Step 1: Numbers ending in 2 or 8 have squares ending in 4 (2² = 4, 8² = 64).\nStep 2: 108 ends in 8 and 292 ends in 2, so 108² and 292² end in 4.\nAnswer: 108² and 292²",
            ],
            [
                'name' => '[Board S1] Q24. Find the cube roots of 27000 and 729.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['∛27000 = 30 and ∛729 = 9', true],
                    ['∛27000 = 300 and ∛729 = 9', false],
                    ['∛27000 = 30 and ∛729 = 27', false],
                    ['∛27000 = 90 and ∛729 = 8', false],
                ],
                'solution' => "Step 1: 27000 = 3³ × 10³ = 30³, so ∛27000 = 30.\nStep 2: 729 = 9 × 9 × 9 = 9³, so ∛729 = 9.\nAnswer: ∛27000 = 30 and ∛729 = 9",
            ],
            [
                'name' => '[Board S1] Q25. What is the largest square less than 1000, and how many numbers lie between 99² and 100²?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Largest square < 1000 is 961 (31²); 198 numbers lie between 99² and 100².', true],
                    ['Largest square < 1000 is 900 (30²); 199 numbers lie between 99² and 100².', false],
                    ['Largest square < 1000 is 961 (31²); 200 numbers lie between 99² and 100².', false],
                    ['Largest square < 1000 is 999; 198 numbers lie between 99² and 100².', false],
                ],
                'solution' => "Step 1: 31² = 961 and 32² = 1024, so 961 is the largest square < 1000.\nStep 2: Between 99² and 100², there are 2 × 99 = 198 natural numbers.\nAnswer: 961 (31²); 198 numbers.",
            ],

            // Section C: 6 SA (3 marks each)
            [
                'name' => '[Board S1] Q26. Using prime factorisation, determine whether 1156 and 2800 are perfect squares.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1156 is a perfect square (2² × 17² = 34²); 2800 is not a perfect square (2⁴ × 5² × 7, 7 is unpaired).', true],
                    ['Both 1156 and 2800 are perfect squares.', false],
                    ['1156 is not a perfect square; 2800 is a perfect square.', false],
                    ['Neither 1156 nor 2800 is a perfect square.', false],
                ],
                'solution' => "Step 1: 1156 = 2 × 2 × 17 × 17 = (2 × 17)² = 34² -> Perfect square.\nStep 2: 2800 = 2 × 2 × 2 × 2 × 5 × 5 × 7 = 2⁴ × 5² × 7 -> 7 is unpaired, so NOT a perfect square.\nAnswer: 1156 is a perfect square (34²); 2800 is not.",
            ],
            [
                'name' => '[Board S1] Q27. Find the smallest square number that is divisible by each of 4, 9, and 10.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['900', true],
                    ['180', false],
                    ['360', false],
                    ['3600', false],
                ],
                'solution' => "Step 1: Find LCM of 4, 9, and 10: LCM = 2² × 3² × 5 = 180.\nStep 2: In 180, prime factor 5 is not paired.\nStep 3: Multiply 180 by 5: 180 × 5 = 900 = 30².\nAnswer: 900",
            ],
            [
                'name' => '[Board S1] Q28. Find the smallest number by which 1323 must be multiplied to make it a perfect cube, and find the cube root of the resulting cube.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Multiply by 7; resulting cube root is 21 (since 9261 = 21³).', true],
                    ['Multiply by 3; resulting cube root is 15.', false],
                    ['Multiply by 49; resulting cube root is 42.', false],
                    ['Multiply by 7; resulting cube root is 14.', false],
                ],
                'solution' => "Step 1: Prime factorise 1323: 1323 = 3 × 3 × 3 × 7 × 7 = 3³ × 7².\nStep 2: To complete the triplet for 7, multiply by 7.\nStep 3: 1323 × 7 = 3³ × 7³ = 21³ = 9261 -> Cube root = 21.\nAnswer: Multiply by 7; cube root = 21.",
            ],
            [
                'name' => '[Board S1] Q29. Estimate √1936 step by step without prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['44 (between 40² = 1600 and 45² = 2025, ending in 6 so units digit is 4).', true],
                    ['46 (between 45² and 50²).', false],
                    ['36', false],
                    ['54', false],
                ],
                'solution' => "Step 1: 1600 (40²) < 1936 < 2500 (50²), so 40 < √1936 < 50.\nStep 2: Last digit of 1936 is 6, so √1936 ends in 4 or 6 (44 or 46).\nStep 3: 45² = 2025 > 1936, so √1936 < 45 -> √1936 = 44.\nAnswer: 44",
            ],
            [
                'name' => '[Board S1] Q30. Express the next two taxicab numbers after 1729 — namely 4104 and 13832 — each as the sum of two positive cubes in two different ways.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['4104 = 2³ + 16³ = 9³ + 15³; 13832 = 2³ + 24³ = 18³ + 20³.', true],
                    ['4104 = 1³ + 16³ = 8³ + 15³; 13832 = 1³ + 24³ = 17³ + 20³.', false],
                    ['4104 = 4³ + 15³ = 10³ + 14³; 13832 = 3³ + 24³ = 16³ + 21³.', false],
                    ['4104 = 2³ + 15³ = 9³ + 16³; 13832 = 2³ + 20³ = 18³ + 24³.', false],
                ],
                'solution' => "Step 1: Check 4104: 2³ + 16³ = 8 + 4096 = 4104; 9³ + 15³ = 729 + 3375 = 4104.\nStep 2: Check 13832: 2³ + 24³ = 8 + 13824 = 13832; 18³ + 20³ = 5832 + 8000 = 13832.\nAnswer: 4104 = 2³ + 16³ = 9³ + 15³; 13832 = 2³ + 24³ = 18³ + 20³.",
            ],
            [
                'name' => '[Board S1] Q31. Fill in the missing numbers in the pattern: 1² + 2² + 2² = 3²; 2² + 3² + 6² = 7²; 3² + 4² + 12² = 13²; 4² + 5² + 20² = (___)²; 9² + 10² + (___)² = (___)².',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['21; 90; 91', true],
                    ['25; 90; 91', false],
                    ['21; 89; 90', false],
                    ['22; 95; 96', false],
                ],
                'solution' => "Step 1: Observe the rule: a² + (a+1)² + (a(a+1))² = (a(a+1) + 1)².\nStep 2: For a = 4: 4² + 5² + 20² = 21².\nStep 3: For a = 9: 9 × 10 = 90, and 90 + 1 = 91 -> 9² + 10² + 90² = 91².\nAnswer: 21; 90; 91",
            ],

            // Section D: 4 LA (5 marks each)
            [
                'name' => '[Board S1] Q32. Find the smallest number by which 9408 must be multiplied so that the product is a perfect square, and find the square root of that product.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Smallest multiplier = 3; product = 28224; square root = 168.', true],
                    ['Smallest multiplier = 7; product = 65856; square root = 256.', false],
                    ['Smallest multiplier = 2; product = 18816; square root = 137.', false],
                    ['Smallest multiplier = 3; product = 28224; square root = 144.', false],
                ],
                'solution' => "Step 1: Prime factorise 9408: 9408 = 2 × 2 × 2 × 2 × 2 × 2 × 3 × 7 × 7 = 2⁶ × 3 × 7².\nStep 2: Prime factor 3 has no pair, so multiply by 3.\nStep 3: New product = 9408 × 3 = 28224 = (2³ × 3 × 7)².\nStep 4: Square root = 8 × 3 × 7 = 168.\nAnswer: Smallest multiplier = 3; square root = 168.",
            ],
            [
                'name' => '[Board S1] Q33. Guess the cube roots of the perfect cubes 1331, 4913, 12167, and 32768 without factorisation, explaining your estimation strategy.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['∛1331 = 11, ∛4913 = 17, ∛12167 = 23, ∛32768 = 32', true],
                    ['∛1331 = 11, ∛4913 = 13, ∛12167 = 27, ∛32768 = 38', false],
                    ['∛1331 = 19, ∛4913 = 17, ∛12167 = 23, ∛32768 = 34', false],
                    ['∛1331 = 11, ∛4913 = 19, ∛12167 = 21, ∛32768 = 32', false],
                ],
                'solution' => "Step 1: 1331 is between 10³ (1000) and 20³ (8000) and ends in 1 -> 11.\nStep 2: 4913 is between 10³ and 20³ and ends in 3 (7³ = 343 ends in 3) -> 17.\nStep 3: 12167 is between 20³ (8000) and 30³ (27000) and ends in 7 (3³ = 27 ends in 7) -> 23.\nStep 4: 32768 is between 30³ (27000) and 40³ (64000) and ends in 8 (2³ = 8) -> 32.\nAnswer: 11, 17, 23, 32",
            ],
            [
                'name' => '[Board S1] Q34. Compute successive differences over levels for the first 6 perfect cubes (1, 8, 27, 64, 125, 216) until all differences at a level are equal. At which level do they become constant, and what is that constant?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Level 3; the constant difference is 6.', true],
                    ['Level 2; the constant difference is 2.', false],
                    ['Level 3; the constant difference is 12.', false],
                    ['Level 4; the constant difference is 24.', false],
                ],
                'solution' => "Step 1: Cubes: 1, 8, 27, 64, 125, 216.\nStep 2: Level 1 differences: 7, 19, 37, 61, 91.\nStep 3: Level 2 differences: 12, 18, 24, 30.\nStep 4: Level 3 differences: 6, 6, 6.\nStep 5: Thus at Level 3, all differences become constant and equal to 6.\nAnswer: Level 3; constant difference = 6.",
            ],
            [
                'name' => '[Board S1] Q35. State whether each statement is True or False, and justify: (i) The cube of any odd number is even. (ii) There is no perfect cube that ends with 8. (iii) The cube of a 2-digit number may be a 3-digit number. (iv) The cube of a 2-digit number may have seven or more digits. (v) Cube numbers have an odd number of factors.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['All five statements (i)–(v) are False.', true],
                    ['(i) and (ii) are False; (iii), (iv), (v) are True.', false],
                    ['Only (v) is True; (i)–(iv) are False.', false],
                    ['All five statements are True.', false],
                ],
                'solution' => "Step 1: (i) False — cube of an odd number is odd (e.g., 3³ = 27).\nStep 2: (ii) False — 2³ = 8 and 12³ = 1728 end with 8.\nStep 3: (iii) False — smallest 2-digit number is 10, and 10³ = 1000 (4 digits).\nStep 4: (iv) False — largest 2-digit number is 99, and 99³ = 970,299 (6 digits, < 100³ = 1,000,000).\nStep 5: (v) False — e.g., 8 = 2³ has 4 factors (1, 2, 4, 8), which is even.\nAnswer: All five statements (i)–(v) are False.",
            ],

            // Section E: 3 Case Study-Based (4 marks each)
            [
                'name' => '[Board S1] Q36. Case Study (Akhil’s Square Cloth): Akhil has a square piece of cloth of area 125 cm². Can he cut out a square handkerchief of side 15 cm? If not, what is the largest square handkerchief with an integer side length he can cut out?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['No (15² = 225 > 125); largest integer side length is 11 cm (11² = 121 ≤ 125 < 144).', true],
                    ['Yes, he can cut 15 cm.', false],
                    ['No; largest integer side length is 12 cm.', false],
                    ['No; largest integer side length is 10 cm.', false],
                ],
                'solution' => "Step 1: A square of side 15 cm needs area 15² = 225 cm², which is greater than 125 cm², so No.\nStep 2: Nearest perfect squares to 125 are 11² = 121 and 12² = 144.\nStep 3: Therefore the largest integer side length is 11 cm.\nAnswer: No; largest integer side length is 11 cm.",
            ],
            [
                'name' => '[Board S1] Q37. Case Study (Tile Mosaic, Page 11): In a 9 × 9 mosaic of square blocks alternating between 3 × 3 diamond blocks (41 blocks) and 2 × 2 grid blocks (40 blocks), how many tiny squares are there in total, and what is the prime factorisation of that total?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['529 tiny squares; prime factorisation = 23 × 23 (23²).', true],
                    ['484 tiny squares; prime factorisation = 2² × 11².', false],
                    ['576 tiny squares; prime factorisation = 2⁶ × 3².', false],
                    ['324 tiny squares; prime factorisation = 2² × 3⁴.', false],
                ],
                'solution' => "Step 1: Tiny squares in 41 diamond blocks = 41 × 9 = 369.\nStep 2: Tiny squares in 40 grid blocks = 40 × 4 = 160.\nStep 3: Total tiny squares = 369 + 160 = 529.\nStep 4: Prime factorisation: 529 = 23 × 23 = 23².\nAnswer: 529 tiny squares; 23 × 23.",
            ],
            [
                'name' => '[Board S1] Q38. Case Study (Triangular & Square Numbers): Triangular numbers are 1, 3, 6, 10, 15, ... Notice that 1 + 3 = 4 = 2², 3 + 6 = 9 = 3², 6 + 10 = 16 = 4². What is the next equation in this pattern, and what general rule does it show?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['10 + 15 = 25 = 5²; adding any two consecutive triangular numbers always gives a perfect square.', true],
                    ['15 + 20 = 35; adding two triangular numbers gives a prime.', false],
                    ['10 + 16 = 26; adding triangular numbers gives an even number.', false],
                    ['15 + 21 = 36 = 6² is the 4th term.', false],
                ],
                'solution' => "Step 1: The 4th and 5th triangular numbers are 10 and 15.\nStep 2: 10 + 15 = 25 = 5².\nStep 3: This illustrates that the sum of any two consecutive triangular numbers is always a perfect square.\nAnswer: 10 + 15 = 25 = 5²; sum of two consecutive triangular numbers is a perfect square.",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'A Square and A Cube, Board Set-1',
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
