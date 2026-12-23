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

class Class6MathsChapter5PrimeTimeBoardSet1Seeder extends Seeder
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
            ['name' => 'Class 6', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Chapter 5: Prime Time', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S1] Q1. In the Idli-Vada game (multiples of 3 = "idli", multiples of 5 = "vada"), at what number is "idli-vada" said for the 10th time?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['150', true],
                    ['135', false],
                    ['100', false],
                    ['165', false],
                ],
                'solution' => "Step 1: Common multiples of 3 and 5 are multiples of 15.\nStep 2: 10th multiple of 15 = 10 × 15 = 150.\nAnswer: 150",
            ],
            [
                'name' => '[Board S1] Q2. If the Idli-Vada game (for 3 and 5) is played from 1 to 90, how many times would the children say "idli-vada"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6 times', true],
                    ['18 times', false],
                    ['30 times', false],
                    ['15 times', false],
                ],
                'solution' => "Step 1: Multiples of 15 up to 90 are 15, 30, 45, 60, 75, 90 → 6 times.\nAnswer: 6 times",
            ],
            [
                'name' => '[Board S1] Q3. Which perfect number lies between 1 and 10 (where the sum of all its factors equals twice the number)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['8', false],
                    ['9', false],
                ],
                'solution' => "Step 1: Factors of 6 are 1, 2, 3, 6; their sum = 1 + 2 + 3 + 6 = 12 = 2 × 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S1] Q4. What is the smallest number that is a multiple of ALL numbers from 1 to 10 (except 7)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360', true],
                    ['2,520', false],
                    ['180', false],
                    ['720', false],
                ],
                'solution' => "Step 1: LCM of 1,2,3,4,5,6,8,9,10 is 360.\nAnswer: 360",
            ],
            [
                'name' => '[Board S1] Q5. What is the smallest number that is a multiple of ALL numbers from 1 to 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,520', true],
                    ['360', false],
                    ['1,260', false],
                    ['5,040', false],
                ],
                'solution' => "Step 1: Multiply 360 × 7 = 2,520.\nAnswer: 2,520",
            ],
            [
                'name' => '[Board S1] Q6. Which number is neither a prime number nor a composite number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['4', false],
                    ['3', false],
                ],
                'solution' => "Step 1: 1 has only one factor (itself), so it is neither prime nor composite.\nAnswer: 1",
            ],
            [
                'name' => '[Board S1] Q7. Which is the ONLY even prime number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['6', false],
                    ['0', false],
                ],
                'solution' => "Step 1: Every even number greater than 2 has 2 as a factor, so 2 is the only even prime.\nAnswer: 2",
            ],
            [
                'name' => '[Board S1] Q8. Who developed the "Sieve of Eratosthenes" method for finding prime numbers around 2,200 years ago?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Eratosthenes (a Greek mathematician)', true],
                    ['Euclid', false],
                    ['D.R. Kaprekar', false],
                    ['Lothar Collatz', false],
                ],
                'solution' => "Step 1: Eratosthenes, a Greek mathematician ~2200 years ago, developed the sieve.\nAnswer: Eratosthenes (a Greek mathematician)",
            ],
            [
                'name' => '[Board S1] Q9. How many prime numbers are there from 21 to 30?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 (23 and 29)', true],
                    ['3 (21, 23, 29)', false],
                    ['1 (23 only)', false],
                    ['4', false],
                ],
                'solution' => "Step 1: Only 23 and 29 are prime between 21 and 30.\nAnswer: 2 (23 and 29)",
            ],
            [
                'name' => '[Board S1] Q10. Which of the following numbers is the product of exactly THREE distinct prime numbers (page 115)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['105 (3 × 5 × 7)', true],
                    ['45 (3 × 3 × 5)', false],
                    ['91 (7 × 13)', false],
                    ['330 (2 × 3 × 5 × 11)', false],
                ],
                'solution' => "Step 1: 105 = 3 × 5 × 7 has three distinct primes.\nAnswer: 105 (3 × 5 × 7)",
            ],
            [
                'name' => '[Board S1] Q11. Two numbers that have no common factor other than 1 are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Co-prime numbers', true],
                    ['Twin primes', false],
                    ['Perfect numbers', false],
                    ['Composite numbers', false],
                ],
                'solution' => "Step 1: Numbers with no common factor other than 1 are co-prime.\nAnswer: Co-prime numbers",
            ],
            [
                'name' => '[Board S1] Q12. Which of the following pairs of numbers is co-prime?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18 and 35', true],
                    ['15 and 39', false],
                    ['30 and 415', false],
                    ['81 and 18', false],
                ],
                'solution' => "Step 1: 18 = 2×3×3 and 35 = 5×7 share no common prime factor, so they are co-prime.\nAnswer: 18 and 35",
            ],
            [
                'name' => '[Board S1] Q13. What is the smallest number whose prime factorisation has three DIFFERENT prime numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 (2 × 3 × 5)', true],
                    ['12 (2 × 2 × 3)', false],
                    ['42 (2 × 3 × 7)', false],
                    ['210 (2 × 3 × 5 × 7)', false],
                ],
                'solution' => "Step 1: Multiply the three smallest primes: 2 × 3 × 5 = 30.\nAnswer: 30 (2 × 3 × 5)",
            ],
            [
                'name' => '[Board S1] Q14. A number is divisible by 4 if:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The number formed by its last two digits is divisible by 4', true],
                    ['Its last digit alone is 4 or 8', false],
                    ['Its first digit is 4', false],
                    ['Its last digit is 0 or 5', false],
                ],
                'solution' => "Step 1: Divisibility by 4 depends on the number formed by the last two digits.\nAnswer: The number formed by its last two digits is divisible by 4",
            ],
            [
                'name' => '[Board S1] Q15. Which of the following numbers is divisible by 8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8,552', true],
                    ['8,562', false],
                    ['1,124', false],
                    ['3,130', false],
                ],
                'solution' => "Step 1: Last three digits 552 ÷ 8 = 69 (exact), so 8,552 is divisible by 8.\nAnswer: 8,552",
            ],
            [
                'name' => '[Board S1] Q16. To check if 14,560 is divisible by ALL of 2, 4, 5, 8, and 10, which two numbers are sufficient to check (page 126, Q5)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5 and 8', true],
                    ['2 and 4', false],
                    ['2 and 5', false],
                    ['4 and 10', false],
                ],
                'solution' => "Step 1: Divisibility by 8 guarantees divisibility by 2 and 4; divisibility by 5 and 8 (even) guarantees divisibility by 10.\nAnswer: 5 and 8",
            ],
            [
                'name' => '[Board S1] Q17. Find two numbers whose product is 10,000 such that NEITHER number has 0 as its units digit (page 126, Q7).',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16 and 625', true],
                    ['100 and 100', false],
                    ['20 and 500', false],
                    ['8 and 1,250', false],
                ],
                'solution' => "Step 1: 10,000 = 2^4 × 5^4 = 16 × 625 (neither ends in 0).\nAnswer: 16 and 625",
            ],
            [
                'name' => '[Board S1] Q18. From the year 2024 till 2099 (inclusive), how many leap years are there (page 125, Q1(b))?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['19 leap years', true],
                    ['20 leap years', false],
                    ['18 leap years', false],
                    ['25 leap years', false],
                ],
                'solution' => "Step 1: Multiples of 4 from 2024 to 2096: (2096 − 2024)/4 + 1 = 19 leap years.\nAnswer: 19 leap years",
            ],
            [
                'name' => "[Board S1] Q19. Assertion (A): 40 and 231 are co-prime numbers.\nReason (R): Their prime factorisations (40 = 2×2×2×5 and 231 = 3×7×11) have no common prime factor.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Two numbers with no common prime factor are co-prime.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S1] Q20. Assertion (A): 42 is divisible by 12 because all prime factors of 12 (2 and 3) also appear in 42.\nReason (R): For 42 to be divisible by 12, the entire prime factorisation of 12 (2×2×3, with two 2s) must be included in 42 (2×3×7).",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: 12 needs two 2s, while 42 has only one 2, so 42 is not divisible by 12 (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S1] Q21. Find all multiples of 40 that lie between 310 and 410 (page 110, Q1).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['320, 360, and 400', true],
                    ['310, 350, and 390', false],
                    ['320 and 360 only', false],
                    ['340, 380, and 420', false],
                ],
                'solution' => "Step 1: 40×8 = 320, 40×9 = 360, 40×10 = 400.\nAnswer: 320, 360, and 400",
            ],
            [
                'name' => '[Board S1] Q22. Find the common factors of: (a) 20 and 28, and (b) 35 and 50.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 1, 2, 4; (b) 1, 5', true],
                    ['(a) 1, 2, 5; (b) 1, 7', false],
                    ['(a) 1, 4; (b) 1, 10', false],
                    ['(a) 2, 4; (b) 5', false],
                ],
                'solution' => "Step 1: Factors of 20: 1,2,4,5,10,20; 28: 1,2,4,7,14,28 → common: 1, 2, 4.\nStep 2: Factors of 35: 1,5,7,35; 50: 1,2,5,10,25,50 → common: 1, 5.\nAnswer: (a) 1, 2, 4; (b) 1, 5",
            ],
            [
                'name' => '[Board S1] Q23. Write three numbers that are multiples of 25 but NOT multiples of 50.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['25, 75, 125 (or 175)', true],
                    ['50, 100, 150', false],
                    ['25, 50, 75', false],
                    ['15, 35, 55', false],
                ],
                'solution' => "Step 1: Odd multiples of 25 (25×1, 25×3, 25×5 = 25, 75, 125) are not divisible by 50.\nAnswer: 25, 75, 125 (or 175)",
            ],
            [
                'name' => '[Board S1] Q24. What number has a prime factorisation with one 2, two 3s, and one 11 (page 120, Q2)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['198 (2 × 3 × 3 × 11)', true],
                    ['66 (2 × 3 × 11)', false],
                    ['396', false],
                    ['132', false],
                ],
                'solution' => "Step 1: 2 × 3 × 3 × 11 = 18 × 11 = 198.\nAnswer: 198 (2 × 3 × 3 × 11)",
            ],
            [
                'name' => '[Board S1] Q25. Find the remainders when 78 and 173 are divided by (a) 10, (b) 5, and (c) 2 (page 126, Q4).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['78 → (a) 8, (b) 3, (c) 0; 173 → (a) 3, (b) 3, (c) 1', true],
                    ['78 → (a) 8, (b) 2, (c) 1; 173 → (a) 3, (b) 2, (c) 0', false],
                    ['78 → (a) 0, (b) 3, (c) 0; 173 → (a) 3, (b) 0, (c) 1', false],
                    ['78 → (a) 8, (b) 8, (c) 0', false],
                ],
                'solution' => "Step 1: 78 = 7×10+8 = 15×5+3 = 39×2+0; 173 = 17×10+3 = 34×5+3 = 86×2+1.\nAnswer: 78 → (a) 8, (b) 3, (c) 0; 173 → (a) 3, (b) 3, (c) 1",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S1] Q26. In the Jump Jackpot game, Grumpy places treasures on 28 and 70 (page 111, Q7). What jump sizes will land Jumpy on BOTH numbers (starting from 0)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Jump sizes 1, 2, 7, and 14 (the common factors of 28 and 70)', true],
                    ['Jump sizes 1, 2, 4, and 7', false],
                    ['Jump sizes 1, 5, 7, and 14', false],
                    ['Jump sizes 14 and 28 only', false],
                ],
                'solution' => "Step 1: Factors of 28: 1,2,4,7,14,28. Factors of 70: 1,2,5,7,10,14,35,70.\nStep 2: Common factors = 1, 2, 7, 14.\nAnswer: Jump sizes 1, 2, 7, and 14 (the common factors of 28 and 70)",
            ],
            [
                'name' => '[Board S1] Q27. Find the prime factorisations of 104, 105, and 141.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['104 = 2×2×2×13; 105 = 3×5×7; 141 = 3×47', true],
                    ['104 = 2×2×26; 105 = 3×35; 141 = 3×47', false],
                    ['104 = 2×2×2×13; 105 = 5×21; 141 = 7×21', false],
                    ['104 = 2×2×2×2×13; 105 = 3×5×7; 141 = 3×43', false],
                ],
                'solution' => "Step 1: 104 = 8×13 = 2×2×2×13; 105 = 15×7 = 3×5×7; 141 = 3×47.\nAnswer: 104 = 2×2×2×13; 105 = 3×5×7; 141 = 3×47",
            ],
            [
                'name' => '[Board S1] Q28. Find the prime factorisation of (a) 56 × 25 and (b) 108 × 75 WITHOUT multiplying them first (page 120, Q4).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2×2×2×7×5×5; (b) 2×2×3×3×3×3×5×5', true],
                    ['(a) 2×2×7×5×5; (b) 2×3×3×3×5×5', false],
                    ['(a) 2×2×2×7×5; (b) 2×2×3×3×5×5', false],
                    ['(a) 8×7×25; (b) 4×27×25', false],
                ],
                'solution' => "Step 1: 56=2×2×2×7 and 25=5×5 → 2×2×2×5×5×7.\nStep 2: 108=2×2×3×3×3 and 75=3×5×5 → 2×2×3×3×3×3×5×5.\nAnswer: (a) 2×2×2×7×5×5; (b) 2×2×3×3×3×3×5×5",
            ],
            [
                'name' => '[Board S1] Q29. Use prime factorisation to check whether (a) 57 and 85 are co-prime, and (b) 225 is divisible by 27 (page 122).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Yes, co-prime (57=3×19, 85=5×17, no common prime); (b) No, not divisible (225=3×3×5×5 lacks a third 3 from 27=3×3×3)', true],
                    ['(a) No; (b) Yes', false],
                    ['(a) Yes; (b) Yes', false],
                    ['(a) No; (b) No', false],
                ],
                'solution' => "Step 1: 57=3×19 and 85=5×17 → co-prime.\nStep 2: 225 has two 3s, 27 needs three 3s → not divisible.\nAnswer: (a) Yes, co-prime (57=3×19, 85=5×17, no common prime); (b) No, not divisible (225=3×3×5×5 lacks a third 3 from 27=3×3×3)",
            ],
            [
                'name' => '[Board S1] Q30. List all eight twin-prime pairs between 1 and 100 (page 114, Q8 & Solution [27]).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(3,5), (5,7), (11,13), (17,19), (29,31), (41,43), (59,61), (71,73)', true],
                    ['(2,3), (3,5), (5,7), (11,13), (17,19), (23,29)', false],
                    ['(3,5), (7,11), (13,17), (19,23), (31,37)', false],
                    ['(3,5), (5,7), (11,13), (17,19), (29,31), (41,43), (59,61), (89,91)', false],
                ],
                'solution' => "Step 1: Twin primes are prime pairs differing by 2.\nAnswer: (3,5), (5,7), (11,13), (17,19), (29,31), (41,43), (59,61), (71,73)",
            ],
            [
                'name' => '[Board S1] Q31. Which of the following numbers are divisible by ALL of 2, 4, 5, 8, and 10: 572, 2352, 5600, 6000, 77622160 (page 126, Q6)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5600, 6000, and 77622160', true],
                    ['2352, 5600, and 6000', false],
                    ['5600 and 6000 only', false],
                    ['572, 2352, and 5600', false],
                ],
                'solution' => "Step 1: Must end in 0 (for 5 & 10) and have last 3 digits divisible by 8: 600÷8=75, 000÷8=0, 160÷8=20.\nAnswer: 5600, 6000, and 77622160",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S1] Q32. Explain the Sieve of Eratosthenes step-by-step to find all primes from 1 to 100, and answer: (a) smallest and largest difference between two successive primes ≤ 100, and (b) seven consecutive composite numbers between 1 and 100.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Cross 1; circle 2 and cross its multiples; repeat with next uncrossed (3, 5, 7, ...); (a) smallest diff = 1 (3−2), largest diff = 8 (97−89); (b) 90, 91, 92, 93, 94, 95, 96', true],
                    ['Circle 1; cross 2; (a) smallest diff = 2, largest = 10; (b) 20,21,22,23,24,25,26', false],
                    ['Cross 1; (a) smallest diff = 1, largest = 6; (b) 80..86', false],
                    ['Only multiples of 2 are crossed out', false],
                ],
                'solution' => "Step 1: Describe the sieve steps (p. 113).\nStep 2: From primes ≤ 100: min gap = 3−2 = 1, max gap = 97−89 = 8.\nStep 3: 90, 91, 92, 93, 94, 95, 96 are all composite.\nAnswer: Cross 1; circle 2 and cross its multiples; repeat with next uncrossed (3, 5, 7, ...); (a) smallest diff = 1 (3−2), largest diff = 8 (97−89); (b) 90, 91, 92, 93, 94, 95, 96",
            ],
            [
                'name' => '[Board S1] Q33. Identify whether each statement is True or False with explanation (page 115, Q9): (a) There is no prime number with units digit 4; (b) A product of primes can also be prime; (c) Prime numbers have no factors; (d) All even numbers are composite; (e) After (2, 3), the next number after any prime is composite.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) True (units digit 4 is even > 2); (b) False (product has > 2 factors); (c) False (primes have 2 factors: 1 and itself); (d) False (2 is even and prime); (e) True (next number after an odd prime is even > 2)', true],
                    ['All five statements are True', false],
                    ['All five statements are False', false],
                    ['(a) False; (b) True; (c) False; (d) True; (e) False', false],
                ],
                'solution' => "Step 1: Verify each of the 5 statements as in Solution [27].\nAnswer: (a) True (units digit 4 is even > 2); (b) False (product has > 2 factors); (c) False (primes have 2 factors: 1 and itself); (d) False (2 is even and prime); (e) True (next number after an odd prime is even > 2)",
            ],
            [
                'name' => '[Board S1] Q34. In the prime puzzle on page 127 (right-hand solved grid: Row products 75, 42, 102; Column products 170, 30, 63), verify the 3×3 grid of prime numbers and solve the bottom-left puzzle (Row products 105, 20, 30; Column products 28, 125, 18).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Solved grid: (5,5,3), (2,3,7), (17,2,3); Bottom-left puzzle: Row 1: (7,5,3 → 105), Row 2: (2,5,2 → 20), Row 3: (2,5,3 → 30), giving columns 7×2×2=28, 5×5×5=125, 3×2×3=18', true],
                    ['Bottom-left: Row 1: (3,5,7), Row 2: (5,2,2), Row 3: (2,3,5)', false],
                    ['Bottom-left: Row 1: (1,5,21), Row 2: (4,5,1), Row 3: (2,5,3)', false],
                    ['No prime numbers can solve the bottom-left puzzle', false],
                ],
                'solution' => "Step 1: Column 2 = 125 = 5×5×5, so middle column is all 5s.\nStep 2: Row 1 = 105 = 7×5×3; Row 2 = 20 = 2×5×2; Row 3 = 30 = 2×5×3.\nStep 3: Check columns: 7×2×2=28, 5×5×5=125, 3×2×3=18.\nAnswer: Solved grid: (5,5,3), (2,3,7), (17,2,3); Bottom-left puzzle: Row 1: (7,5,3 → 105), Row 2: (2,5,2 → 20), Row 3: (2,5,3 → 30), giving columns 7×2×2=28, 5×5×5=125, 3×2×3=18",
            ],
            [
                'name' => '[Board S1] Q35. Explain Anshu\'s mistake when checking if 56 and 63 are co-prime (page 117), and show how prime factorisation systematically decides whether (a) 80 and 63 are co-prime, and (b) 168 is divisible by 12.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Anshu used one partial factorisation (56=14×4, 63=21×3) that hid common factor 7; Prime factorisation reveals all prime factors: (a) 80=2^4×5 and 63=3^2×7 share none (co-prime); (b) 168=2×2×2×3×7 includes 12=2×2×3 (divisible)', true],
                    ['Anshu was right that 56 and 63 are co-prime', false],
                    ['80 and 63 are not co-prime', false],
                    ['168 is not divisible by 12', false],
                ],
                'solution' => "Step 1: Partial factorisations can hide common factors.\nStep 2: Prime factorisation is unique and reveals all prime factors.\nAnswer: Anshu used one partial factorisation (56=14×4, 63=21×3) that hid common factor 7; Prime factorisation reveals all prime factors: (a) 80=2^4×5 and 63=3^2×7 share none (co-prime); (b) 168=2×2×2×3×7 includes 12=2×2×3 (divisible)",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S1] Q36. Case Study 1 — Idli-Vada Game Analysis (Page 108):\nStudents play the Idli-Vada game from 1 to 90 (saying 'idli' for multiples of 3, 'vada' for multiples of 5, and 'idli-vada' for common multiples).\n(i) How many times do they say 'idli' (including 'idli-vada') and how many times 'vada' (including 'idli-vada') up to 90?\n(ii) If the game is played up to 900, how many times will 'idli-vada' be said?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) "idli" 30 times, "vada" 18 times; (ii) "idli-vada" 60 times up to 900', true],
                    ['(i) "idli" 18 times, "vada" 30 times; (ii) 60 times', false],
                    ['(i) "idli" 30 times, "vada" 18 times; (ii) 90 times', false],
                    ['(i) "idli" 24 times, "vada" 12 times; (ii) 60 times', false],
                ],
                'solution' => "Step 1: 90÷3 = 30 ('idli'), 90÷5 = 18 ('vada').\nStep 2: 900÷15 = 60 ('idli-vada').\nAnswer: (i) \"idli\" 30 times, \"vada\" 18 times; (ii) \"idli-vada\" 60 times up to 900",
            ],
            [
                'name' => "[Board S1] Q37. Case Study 2 — Co-prime Thread Art (Pages 116–117):\nStudents tie threads around a circle of pegs using a fixed thread-gap: Diagram 1 has 12 pegs with gap 4; Diagram 2 has 13 pegs with gap 3.\n(i) In which of these two diagrams does the thread touch EVERY peg, and why?\n(ii) Will the thread touch every peg for 10 pegs with gap 7, and for 15 pegs with gap 10?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Diagram 2 (13 and 3 are co-prime, while 12 and 4 share factor 4); (ii) Yes for (10, 7) since co-prime; No for (15, 10) since they share factor 5', true],
                    ['(i) Diagram 1; (ii) Yes for both', false],
                    ['(i) Diagram 2; (ii) No for both', false],
                    ['(i) Both touch every peg; (ii) Yes for (15, 10)', false],
                ],
                'solution' => "Step 1: Thread visits all pegs iff (pegs, gap) are co-prime.\nStep 2: (10,7) are co-prime → yes; (15,10) share 5 → no.\nAnswer: (i) Diagram 2 (13 and 3 are co-prime, while 12 and 4 share factor 4); (ii) Yes for (10, 7) since co-prime; No for (15, 10) since they share factor 5",
            ],
            [
                'name' => "[Board S1] Q38. Case Study 3 — Special Numbers Box (Page 126):\nFour numbers are placed in a 2×2 box: 9, 16, 25, 43. Guna's classmates each explain why one number is special.\n(i) Why did Murugan say 16 is special, and why did Yadnyikee say 43 is special?\n(ii) Give one reason why 9 is special and one reason why 25 is special in this box.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 16 is the only even number (and only multiple of 4); 43 is the only prime number (and only non-square); (ii) 9 is the only single-digit number (and only multiple of 3); 25 is the only multiple of 5', true],
                    ['(i) 16 is the only prime; 43 is the only square', false],
                    ['(i) 16 is odd; 43 is even', false],
                    ['(ii) 9 is the only even number; 25 is single-digit', false],
                ],
                'solution' => "Step 1: Match each classmate's observation from page 126.\nAnswer: (i) 16 is the only even number (and only multiple of 4); 43 is the only prime number (and only non-square); (ii) 9 is the only single-digit number (and only multiple of 3); 25 is the only multiple of 5",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Prime Time, Board Set-1',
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
