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

class Class6MathsChapter5PrimeTimeBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. In the Idli-Vada game, one of the two numbers was 4 and nobody ever said just "vada" (everyone said "idli" or "idli-vada"). Which of these could be the other number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['3', false],
                    ['5', false],
                    ['10', false],
                ],
                'solution' => "Step 1: If the other number is 8, every multiple of 8 is also a multiple of 4, so 'idli-vada' is said instead of just 'vada'.\nAnswer: 8",
            ],
            [
                'name' => '[Board S2] Q2. In the Jump Jackpot game (page 110), which jump sizes can land Jumpy on BOTH 14 and 36?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 and 2', true],
                    ['1 and 7', false],
                    ['2 and 6', false],
                    ['3 and 4', false],
                ],
                'solution' => "Step 1: Common factors of 14 and 36 are 1 and 2.\nAnswer: 1 and 2",
            ],
            [
                'name' => '[Board S2] Q3. In the 31–70 table (page 110), shaded numbers are multiples of 3 and circled numbers are multiples of 4. Which numbers are BOTH shaded and circled?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36, 48, and 60', true],
                    ['32, 44, and 56', false],
                    ['33, 45, and 57', false],
                    ['40, 50, and 60', false],
                ],
                'solution' => "Step 1: Common multiples of 3 and 4 in 31–70 are multiples of 12: 36, 48, 60.\nAnswer: 36, 48, and 60",
            ],
            [
                'name' => '[Board S2] Q4. Who am I? "I am a number less than 40. One of my factors is 7. The sum of my digits is 8."',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['35', true],
                    ['28', false],
                    ['14', false],
                    ['49', false],
                ],
                'solution' => "Step 1: Multiples of 7 < 40 are 7, 14, 21, 28, 35; 3 + 5 = 8 → 35.\nAnswer: 35",
            ],
            [
                'name' => '[Board S2] Q5. Who am I? "I am a number less than 100. Two of my factors are 3 and 5. One of my digits is 1 more than the other."',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45', true],
                    ['15', false],
                    ['30', false],
                    ['75', false],
                ],
                'solution' => "Step 1: Multiples of 15 < 100: 15, 30, 45, 60, 75, 90. In 45, 5 = 4 + 1.\nAnswer: 45",
            ],
            [
                'name' => '[Board S2] Q6. Guna wants to pack 7 figs in rectangular arrays. How many different rectangular arrangements (rows × columns) can he make (ignoring rotation)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Only 1 (1 × 7)', true],
                    ['2', false],
                    ['3', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 7 is prime (only factors 1 and 7), so only 1 × 7 is possible.\nAnswer: Only 1 (1 × 7)",
            ],
            [
                'name' => '[Board S2] Q7. Which of the following numbers is PRIME (page 114, Q4)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['37', true],
                    ['51', false],
                    ['26', false],
                    ['21', false],
                ],
                'solution' => "Step 1: 51 = 3×17, 26 = 2×13, 21 = 3×7; 37 is prime.\nAnswer: 37",
            ],
            [
                'name' => '[Board S2] Q8. Which pair of prime numbers up to 100 has the SAME digits reversed, just like 13 and 31?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['17 and 71', true],
                    ['19 and 91', false],
                    ['23 and 32', false],
                    ['29 and 92', false],
                ],
                'solution' => "Step 1: 91=7×13, 32 and 92 are even; 17 and 71 are both prime.\nAnswer: 17 and 71",
            ],
            [
                'name' => '[Board S2] Q9. How many 3-digit prime numbers can you make using EACH of the digits 2, 4, and 5 once (page 115, Q11)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['None (0)', true],
                    ['1', false],
                    ['2', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Any number ending in 2 or 4 is even (>2), and ending in 5 is divisible by 5 (>5), so none can be prime.\nAnswer: None (0)",
            ],
            [
                'name' => '[Board S2] Q10. Which pair of numbers is SAFE in Grumpy\'s treasure game (no jump size > 1 lands on both)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18 and 29', true],
                    ['15 and 39', false],
                    ['20 and 55', false],
                    ['12 and 26', false],
                ],
                'solution' => "Step 1: 18 and 29 are co-prime (no common factor other than 1).\nAnswer: 18 and 29",
            ],
            [
                'name' => '[Board S2] Q11. When two numbers are co-prime, their first common multiple equals:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The product of the two numbers', true],
                    ['The sum of the two numbers', false],
                    ['1', false],
                    ['Half of their product', false],
                ],
                'solution' => "Step 1: Page 116 / Sol [28]: for co-prime numbers, the first common multiple is their product.\nAnswer: The product of the two numbers",
            ],
            [
                'name' => '[Board S2] Q12. What is the prime factorisation of 1,331?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['11 × 11 × 11', true],
                    ['3 × 3 × 11 × 11', false],
                    ['7 × 11 × 17', false],
                    ['11 × 121', false],
                ],
                'solution' => "Step 1: 11 × 11 × 11 = 1,331.\nAnswer: 11 × 11 × 11",
            ],
            [
                'name' => '[Board S2] Q13. Which three prime numbers (all less than 30) multiply to give 1,955 (page 120, Q3)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5, 17, and 23', true],
                    ['5, 13, and 29', false],
                    ['3, 17, and 23', false],
                    ['5, 19, and 23', false],
                ],
                'solution' => "Step 1: 1955 ÷ 5 = 391 = 17 × 23.\nAnswer: 5, 17, and 23",
            ],
            [
                'name' => '[Board S2] Q14. What is the smallest number whose prime factorisation has FOUR different prime numbers (page 120, Q5(b))?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['210 (2 × 3 × 5 × 7)', true],
                    ['30 (2 × 3 × 5)', false],
                    ['420', false],
                    ['105', false],
                ],
                'solution' => "Step 1: 2 × 3 × 5 × 7 = 210.\nAnswer: 210 (2 × 3 × 5 × 7)",
            ],
            [
                'name' => '[Board S2] Q15. Which of the following numbers is divisible by 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8,536', true],
                    ['8,534', false],
                    ['8,522', false],
                    ['8,518', false],
                ],
                'solution' => "Step 1: Last two digits 36 ÷ 4 = 9 (exact).\nAnswer: 8,536",
            ],
            [
                'name' => '[Board S2] Q16. What is the largest number less than 399 that is divisible by 5 (page 123)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['395', true],
                    ['390', false],
                    ['398', false],
                    ['400', false],
                ],
                'solution' => "Step 1: Numbers divisible by 5 end in 0 or 5; the largest < 399 is 395.\nAnswer: 395",
            ],
            [
                'name' => '[Board S2] Q17. "The sum of two odd numbers gives a multiple of 4." This statement is (page 126, Q3(b)):',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Sometimes true (e.g., 1+3=4, but 1+5=6)', true],
                    ['Always true', false],
                    ['Never true', false],
                    ['True only for primes', false],
                ],
                'solution' => "Step 1: 1+3 = 4 (multiple of 4), but 1+5 = 6 (not a multiple of 4).\nAnswer: Sometimes true (e.g., 1+3=4, but 1+5=6)",
            ],
            [
                'name' => '[Board S2] Q18. What is the remainder when 99 is divided by 5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['9', false],
                    ['1', false],
                    ['0', false],
                ],
                'solution' => "Step 1: 99 = 19 × 5 + 4, remainder = 4.\nAnswer: 4",
            ],
            [
                'name' => "[Board S2] Q19. Assertion (A): Any two distinct prime numbers are always co-prime.\nReason (R): A prime number has only 1 and itself as factors, so two different primes have no common factor other than 1.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: Distinct primes share only 1 as a common factor.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S2] Q20. Assertion (A): We can check if a number is divisible by 4 just by looking at its last (units) digit.\nReason (R): 12 and 22 have the same last digit (2), yet 12 is divisible by 4 while 22 is not.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: Divisibility by 4 requires checking the last TWO digits, not just the last digit (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S2] Q21. Write the common factors of: (a) 4, 8, and 12, and (b) 5, 15, and 25.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 1, 2, 4; (b) 1, 5', true],
                    ['(a) 1, 2; (b) 1, 5, 15', false],
                    ['(a) 4, 8; (b) 5, 25', false],
                    ['(a) 1, 4, 8; (b) 1, 3, 5', false],
                ],
                'solution' => "Step 1: Common factors of 4, 8, 12 = 1, 2, 4. Common factors of 5, 15, 25 = 1, 5.\nAnswer: (a) 1, 2, 4; (b) 1, 5",
            ],
            [
                'name' => '[Board S2] Q22. In the Sieve of Eratosthenes from 1 to 100, which decade (row of 10) has the LEAST number of primes, and which decades have the MOST?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Least: 91 to 100 (1 prime: 97); Most: 1 to 10 and 11 to 20 (4 primes each)', true],
                    ['Least: 1 to 10; Most: 91 to 100', false],
                    ['All decades have 3 primes', false],
                    ['Least: 21 to 30; Most: 51 to 60', false],
                ],
                'solution' => "Step 1: 91–100 has only 97 (1 prime); 1–10 (2,3,5,7) and 11–20 (11,13,17,19) have 4 each.\nAnswer: Least: 91 to 100 (1 prime: 97); Most: 1 to 10 and 11 to 20 (4 primes each)",
            ],
            [
                'name' => '[Board S2] Q23. Write three pairs of prime numbers less than 20 whose sum is a multiple of 5 (page 114, Q5).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(2, 3), (3, 7), and (2, 13) — sums are 5, 10, 15', true],
                    ['(2, 5), (3, 5), and (7, 11)', false],
                    ['(3, 5), (5, 7), and (11, 13)', false],
                    ['(1, 4), (2, 8), and (3, 12)', false],
                ],
                'solution' => "Step 1: 2+3=5, 3+7=10, 2+13=15 (all primes < 20, sums divisible by 5).\nAnswer: (2, 3), (3, 7), and (2, 13) — sums are 5, 10, 15",
            ],
            [
                'name' => '[Board S2] Q24. Find all multiples of 2 between 399 and 411 (page 124).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['400, 402, 404, 406, 408, 410', true],
                    ['400, 404, 408', false],
                    ['398, 400, 402, 404, 406, 408, 410, 412', false],
                    ['401, 403, 405, 407, 409', false],
                ],
                'solution' => "Step 1: Even numbers strictly between 399 and 411 are 400, 402, 404, 406, 408, 410.\nAnswer: 400, 402, 404, 406, 408, 410",
            ],
            [
                'name' => '[Board S2] Q25. The first number has prime factorisation 2 × 3 × 7 and the second has 3 × 7 × 11 (page 122, Q3). Are they co-prime? Does one divide the other?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No, they are not co-prime (common prime factors 3 and 7); No, neither divides the other', true],
                    ['Yes, they are co-prime; Yes, first divides second', false],
                    ['No, not co-prime; Yes, second divides first', false],
                    ['Yes, co-prime; No, neither divides the other', false],
                ],
                'solution' => "Step 1: Share 3 and 7 → not co-prime. Neither prime factorisation is contained in the other → neither divides the other.\nAnswer: No, they are not co-prime (common prime factors 3 and 7); No, neither divides the other",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S2] Q26. Anshu and friends play the Idli-Vada game with two numbers smaller than 10, and the first "idli-vada" occurs after 50 (page 111, Q6). Give two possible pairs of numbers.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(7, 8) with first common multiple 56, and (8, 9) with first common multiple 72', true],
                    ['(5, 8) and (6, 9)', false],
                    ['(7, 9) with 21, and (4, 9) with 36', false],
                    ['(3, 5) and (4, 6)', false],
                ],
                'solution' => "Step 1: Both numbers < 10 and LCM > 50: 7 & 8 (56), 8 & 9 (72), or 7 & 9 (63).\nAnswer: (7, 8) with first common multiple 56, and (8, 9) with first common multiple 72",
            ],
            [
                'name' => '[Board S2] Q27. Find the prime factorisations of 64, 243, and 1,000.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['64 = 2×2×2×2×2×2; 243 = 3×3×3×3×3; 1000 = 2×2×2×5×5×5', true],
                    ['64 = 2×2×2×2×2; 243 = 3×3×3×3; 1000 = 2×5×100', false],
                    ['64 = 8×8; 243 = 9×27; 1000 = 10×10×10', false],
                    ['64 = 2^6; 243 = 3^4; 1000 = 2^2×5^4', false],
                ],
                'solution' => "Step 1: 64 = 2^6, 243 = 3^5, 1000 = 2^3 × 5^3.\nAnswer: 64 = 2×2×2×2×2×2; 243 = 3×3×3×3×3; 1000 = 2×2×2×5×5×5",
            ],
            [
                'name' => '[Board S2] Q28. Using prime factorisation, check whether: (a) 96 is divisible by 24, and (b) 999 is divisible by 99 (page 122, Q2).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Yes (96 = 2^5×3 includes 24 = 2^3×3); (b) No (999 = 3^3×37 does not include 11 from 99 = 3^2×11)', true],
                    ['(a) Yes; (b) Yes', false],
                    ['(a) No; (b) No', false],
                    ['(a) No; (b) Yes', false],
                ],
                'solution' => "Step 1: 96 = 24 × 4 (Yes). 999 lacks prime factor 11 of 99 (No).\nAnswer: (a) Yes (96 = 2^5×3 includes 24 = 2^3×3); (b) No (999 = 3^3×37 does not include 11 from 99 = 3^2×11)",
            ],
            [
                'name' => '[Board S2] Q29. Check whether each pair is co-prime using prime factorisation: (a) 121 and 1,331, and (b) 343 and 216 (page 122, Q1).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Not co-prime (121=11×11 and 1331=11×11×11 share 11); (b) Co-prime (343=7^3 and 216=2^3×3^3 share no prime)', true],
                    ['(a) Co-prime; (b) Not co-prime', false],
                    ['Both are co-prime', false],
                    ['Neither is co-prime', false],
                ],
                'solution' => "Step 1: 121 and 1331 share 11; 343 (7s) and 216 (2s and 3s) share none.\nAnswer: (a) Not co-prime (121=11×11 and 1331=11×11×11 share 11); (b) Co-prime (343=7^3 and 216=2^3×3^3 share no prime)",
            ],
            [
                'name' => '[Board S2] Q30. Find the numbers divisible by 8 between: (a) 120 and 140, (b) 1120 and 1140, and (c) 3120 and 3140 (page 125). What pattern do you observe?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 128, 136; (b) 1128, 1136; (c) 3128, 3136 — only the last three digits matter for divisibility by 8', true],
                    ['(a) 124, 132; (b) 1124, 1132; (c) 3124, 3132', false],
                    ['(a) 128, 136; (b) 1120, 1140 only', false],
                    ['No numbers between 3120 and 3140 are divisible by 8', false],
                ],
                'solution' => "Step 1: 1000 is divisible by 8, so adding 1000 or 3000 preserves divisibility by 8.\nAnswer: (a) 128, 136; (b) 1128, 1136; (c) 3128, 3136 — only the last three digits matter for divisibility by 8",
            ],
            [
                'name' => '[Board S2] Q31. Observe that 3 is prime and 2×3 + 1 = 7 is also prime. Give five other primes p for which 2p + 1 is also prime (page 115, Q12).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5 (→11), 11 (→23), 23 (→47), 29 (→59), 41 (→83)', true],
                    ['7 (→15), 13 (→27), 17 (→35), 19 (→39), 31 (→63)', false],
                    ['2 (→5), 3 (→7), 7 (→15), 11 (→23), 13 (→27)', false],
                    ['No other primes have this property', false],
                ],
                'solution' => "Step 1: 2(5)+1=11, 2(11)+1=23, 2(23)+1=47, 2(29)+1=59, 2(41)+1=83 (all prime).\nAnswer: 5 (→11), 11 (→23), 23 (→47), 29 (→59), 41 (→83)",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S2] Q32. Show four different factor-tree paths to find the prime factorisation of 36 (page 118), and explain why all four give the exact same prime factors (2 × 2 × 3 × 3).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['2×18, 3×12, 4×9, and 6×6 all break down to two 2s and two 3s (2×2×3×3); prime factorisation is unique up to the order of factors', true],
                    ['2×18 gives different prime factors from 6×6', false],
                    ['36 = 4×9 cannot be broken down further', false],
                    ['6×6 gives three 2s and one 3', false],
                ],
                'solution' => "Step 1: Break down 2×18, 3×12, 4×9, 6×6 into primes: each yields two 2s and two 3s.\nStep 2: Multiplication is commutative and associative, so order does not change the unique prime factorisation.\nAnswer: 2×18, 3×12, 4×9, and 6×6 all break down to two 2s and two 3s (2×2×3×3); prime factorisation is unique up to the order of factors",
            ],
            [
                'name' => '[Board S2] Q33. State and illustrate the divisibility tests for 10, 5, 2, 4, and 8 with one example each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['10: ends in 0 (e.g., 8560); 5: ends in 0 or 5 (395); 2: ends in 0,2,4,6,8 (682); 4: last 2 digits divisible by 4 (8536); 8: last 3 digits divisible by 8 (8552)', true],
                    ['4: last digit is 4; 8: last digit is 8', false],
                    ['5: sum of digits is 5; 10: sum of digits is 10', false],
                    ['2: ends in 1,3,5,7,9', false],
                ],
                'solution' => "Step 1: Summarize all five divisibility rules from Section 5.5.\nAnswer: 10: ends in 0 (e.g., 8560); 5: ends in 0 or 5 (395); 2: ends in 0,2,4,6,8 (682); 4: last 2 digits divisible by 4 (8536); 8: last 3 digits divisible by 8 (8552)",
            ],
            [
                'name' => '[Board S2] Q34. Find the remainders when each of these five numbers is divided by (a) 10, (b) 5, and (c) 2: 99, 572, 980, 1111, 2345 (page 126, Q4).',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['99→(9,4,1); 572→(2,2,0); 980→(0,0,0); 1111→(1,1,1); 2345→(5,0,1)', true],
                    ['99→(9,4,0); 572→(2,2,1); 980→(0,0,0)', false],
                    ['1111→(1,1,0); 2345→(5,5,1)', false],
                    ['980→(8,3,0)', false],
                ],
                'solution' => "Step 1: Compute remainders mod 10, mod 5, mod 2 from Solution [33].\nAnswer: 99→(9,4,1); 572→(2,2,0); 980→(0,0,0); 1111→(1,1,1); 2345→(5,0,1)",
            ],
            [
                'name' => '[Board S2] Q35. Solve the prime puzzle on page 127 (bottom-right: Row products 8, 105, 70; Column products 30, 70, 28) by finding all 9 prime numbers in the 3×3 grid.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Row 1: (2, 2, 2 → 8); Row 2: (3, 5, 7 → 105); Row 3: (5, 7, 2 → 70), giving columns 2×3×5=30, 2×5×7=70, 2×7×2=28', true],
                    ['Row 1: (2, 2, 2), Row 2: (5, 7, 3), Row 3: (7, 2, 5)', false],
                    ['Row 1: (1, 2, 4), Row 2: (3, 5, 7), Row 3: (5, 7, 2)', false],
                    ['Row 1: (2, 2, 2), Row 2: (3, 7, 5), Row 3: (5, 2, 7)', false],
                ],
                'solution' => "Step 1: Row 1 = 8 = 2×2×2.\nStep 2: Column 1 = 30 = 2×3×5; Column 2 = 70 = 2×5×7; Column 3 = 28 = 2×7×2.\nStep 3: Check rows: 3×5×7=105, 5×7×2=70.\nAnswer: Row 1: (2, 2, 2 → 8); Row 2: (3, 5, 7 → 105); Row 3: (5, 7, 2 → 70), giving columns 2×3×5=30, 2×5×7=70, 2×7×2=28",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S2] Q36. Case Study 1 — Guna's Fig Packing (Page 112):\nGuna wants to pack 12 figs into a rectangular array (rows × columns), while Anshu wants to pack 7 figs.\n(i) List the three rectangular ways Guna can arrange 12 figs (ignoring rotation: 1×12, 2×6, 3×4).\n(ii) Why can Anshu make only one arrangement (1×7), and what type of number is 7 compared to 12?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 1×12, 2×6, 3×4; (ii) 7 has only two factors (1 and 7), so 7 is prime whereas 12 has more than two factors (composite)', true],
                    ['(i) 1×12 and 2×6 only; (ii) 7 is composite and 12 is prime', false],
                    ['(i) 2×5 and 3×4; (ii) 7 is neither prime nor composite', false],
                    ['(i) 1×12 only; (ii) both 7 and 12 are prime', false],
                ],
                'solution' => "Step 1: 12 = 1×12 = 2×6 = 3×4 (composite).\nStep 2: 7 = 1×7 only (prime).\nAnswer: (i) 1×12, 2×6, 3×4; (ii) 7 has only two factors (1 and 7), so 7 is prime whereas 12 has more than two factors (composite)",
            ],
            [
                'name' => "[Board S2] Q37. Case Study 2 — Guna's Venn Diagram Puzzle (Page 111, Q8):\nGuna draws two overlapping circles for multiples of two numbers, leaving only their common multiples 24, 48, 72 visible in the overlap.\n(i) What could the two numbers be?\n(ii) Give two numbers that belong ONLY in the left circle and two that belong ONLY in the right circle.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 3 and 4 (or 3 and 8, or 6 and 8); (ii) For 3 and 4: 3, 6 (only in Multiples of 3) and 4, 8 (only in Multiples of 4)', true],
                    ['(i) 5 and 7; (ii) 5 and 7', false],
                    ['(i) 2 and 5; (ii) 10 and 20', false],
                    ['(i) 3 and 4; (ii) 12 and 24 belong only in the left circle', false],
                ],
                'solution' => "Step 1: 24, 48, 72 are multiples of 3 and 4 (or 3 and 8, etc.).\nStep 2: Multiples of 3 not divisible by 4 (e.g., 3, 6, 9); multiples of 4 not divisible by 3 (e.g., 4, 8, 16).\nAnswer: (i) 3 and 4 (or 3 and 8, or 6 and 8); (ii) For 3 and 4: 3, 6 (only in Multiples of 3) and 4, 8 (only in Multiples of 4)",
            ],
            [
                'name' => "[Board S2] Q38. Case Study 3 — Leap Year Rule (Page 125):\n2024 is a leap year. Leap years occur in years divisible by 4, EXCEPT century years divisible by 100 but not by 400.\n(i) Using this rule, are 2100 and 2400 leap years?\n(ii) How many leap years occur from 2024 till 2099?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 2100 is NOT a leap year (divisible by 100, not 400), whereas 2400 IS a leap year (divisible by 400); (ii) 19 leap years', true],
                    ['(i) Both 2100 and 2400 are leap years; (ii) 20 leap years', false],
                    ['(i) Neither 2100 nor 2400 is a leap year; (ii) 19 leap years', false],
                    ['(i) 2100 is a leap year, 2400 is not; (ii) 18 leap years', false],
                ],
                'solution' => "Step 1: 2100÷400 is not whole → not leap; 2400÷400 = 6 → leap.\nStep 2: 2024 to 2096 gives 19 leap years.\nAnswer: (i) 2100 is NOT a leap year (divisible by 100, not 400), whereas 2400 IS a leap year (divisible by 400); (ii) 19 leap years",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Prime Time, Board Set-2',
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
