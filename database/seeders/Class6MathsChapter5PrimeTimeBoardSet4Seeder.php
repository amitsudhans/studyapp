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

class Class6MathsChapter5PrimeTimeBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. In the Idli-Vada game (with 3 and 5), the numbers 15, 30, 45, 60, ... are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Common multiples of 3 and 5', true],
                    ['Common factors of 3 and 5', false],
                    ['Twin primes', false],
                    ['Perfect numbers', false],
                ],
                'solution' => "Step 1: Numbers that are multiples of both 3 and 5 are common multiples of 3 and 5.\nAnswer: Common multiples of 3 and 5",
            ],
            [
                'name' => '[Board S4] Q2. In the Jump Jackpot game with treasures at 28 and 70, which jump size will NOT land on both?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['7', false],
                    ['14', false],
                ],
                'solution' => "Step 1: 4 divides 28, but 4 does not divide 70.\nAnswer: 4",
            ],
            [
                'name' => '[Board S4] Q3. Which of the following numbers is a multiple of 25 but NOT a multiple of 50?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['75', true],
                    ['100', false],
                    ['150', false],
                    ['200', false],
                ],
                'solution' => "Step 1: 75 = 25 × 3, not divisible by 50.\nAnswer: 75",
            ],
            [
                'name' => '[Board S4] Q4. Numbers that have MORE than two factors are called:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Composite numbers', true],
                    ['Prime numbers', false],
                    ['Co-prime numbers', false],
                    ['Odd numbers', false],
                ],
                'solution' => "Step 1: Numbers with more than two factors are composite.\nAnswer: Composite numbers",
            ],
            [
                'name' => '[Board S4] Q5. Which of the following is a prime number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['23', true],
                    ['51', false],
                    ['26', false],
                    ['91', false],
                ],
                'solution' => "Step 1: 23 has only factors 1 and 23 (51=3×17, 26=2×13, 91=7×13).\nAnswer: 23",
            ],
            [
                'name' => '[Board S4] Q6. Which pair of numbers is a reversible prime pair up to 100 (like 13 and 31)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['37 and 73', true],
                    ['14 and 41', false],
                    ['23 and 32', false],
                    ['47 and 74', false],
                ],
                'solution' => "Step 1: Both 37 and 73 are prime.\nAnswer: 37 and 73",
            ],
            [
                'name' => '[Board S4] Q7. What is the largest difference between two successive prime numbers from 1 to 100?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8 (between 89 and 97)', true],
                    ['6 (between 23 and 29)', false],
                    ['4 (between 7 and 11)', false],
                    ['10', false],
                ],
                'solution' => "Step 1: Solution [26]: largest difference up to 100 is 97 − 89 = 8.\nAnswer: 8 (between 89 and 97)",
            ],
            [
                'name' => '[Board S4] Q8. Which pair of numbers is co-prime?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15 and 37', true],
                    ['81 and 18', false],
                    ['56 and 63', false],
                    ['121 and 1331', false],
                ],
                'solution' => "Step 1: 37 is prime and does not divide 15, so 15 and 37 are co-prime.\nAnswer: 15 and 37",
            ],
            [
                'name' => '[Board S4] Q9. In Co-prime Art (page 117), if you have 8 pegs and a thread-gap of 3, will the thread be tied to every peg?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, because 8 and 3 are co-prime', true],
                    ['No, because 8 is even', false],
                    ['No, because 3 is odd', false],
                    ['Only 4 pegs will be touched', false],
                ],
                'solution' => "Step 1: 8 and 3 have no common factor other than 1, so every peg is visited.\nAnswer: Yes, because 8 and 3 are co-prime",
            ],
            [
                'name' => '[Board S4] Q10. What is the prime factorisation of 243?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 × 3 × 3 × 3 × 3', true],
                    ['3 × 3 × 3 × 3', false],
                    ['3 × 81', false],
                    ['9 × 27', false],
                ],
                'solution' => "Step 1: 243 = 3^5.\nAnswer: 3 × 3 × 3 × 3 × 3",
            ],
            [
                'name' => '[Board S4] Q11. What is the prime factorisation of 320?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 × 2 × 2 × 2 × 2 × 2 × 5', true],
                    ['2 × 2 × 2 × 2 × 2 × 5', false],
                    ['2 × 2 × 5 × 16', false],
                    ['2 × 3 × 5 × 11', false],
                ],
                'solution' => "Step 1: 320 = 64 × 5 = 2^6 × 5.\nAnswer: 2 × 2 × 2 × 2 × 2 × 2 × 5",
            ],
            [
                'name' => '[Board S4] Q12. Which of the following pairs is co-prime (page 122, Q1)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['343 and 216', true],
                    ['30 and 45', false],
                    ['121 and 1,331', false],
                    ['15 and 39', false],
                ],
                'solution' => "Step 1: 343 = 7^3 and 216 = 2^3 × 3^3 share no common prime factor.\nAnswer: 343 and 216",
            ],
            [
                'name' => '[Board S4] Q13. Which number is divisible by 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['682', true],
                    ['173', false],
                    ['1,111', false],
                    ['2,345', false],
                ],
                'solution' => "Step 1: 682 ends in 2 (an even digit), so it is divisible by 2.\nAnswer: 682",
            ],
            [
                'name' => '[Board S4] Q14. Is 125 a multiple of 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because its units digit is 5, not 0', true],
                    ['Yes, because it is divisible by 5', false],
                    ['Yes, because 125 > 10', false],
                    ['Yes, because 1+2+5 = 8', false],
                ],
                'solution' => "Step 1: Multiples of 10 must end in 0.\nAnswer: No, because its units digit is 5, not 0",
            ],
            [
                'name' => '[Board S4] Q15. Which of the following numbers is NOT divisible by 8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2,352? Wait: 352÷8=44! Look at 572: 572÷8 is not whole', true],
                    ['5,600', false],
                    ['6,000', false],
                    ['77,622,160', false],
                ],
                'solution' => "Step 1: 572 ÷ 8 = 71.5 (not divisible), while 5600, 6000, and 77622160 are divisible by 8.\nAnswer: 572",
            ],
            [
                'name' => '[Board S4] Q16. In the 2×2 box {9, 16, 25, 43} on page 126, which number is the ONLY square-free (non-square) and ONLY prime number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['43', true],
                    ['9', false],
                    ['16', false],
                    ['25', false],
                ],
                'solution' => "Step 1: 9=3^2, 16=4^2, 25=5^2 are squares and composite; 43 is prime and not a square.\nAnswer: 43",
            ],
            [
                'name' => '[Board S4] Q17. What is the smallest number whose prime factorisation has three DIFFERENT prime numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', true],
                    ['24', false],
                    ['42', false],
                    ['210', false],
                ],
                'solution' => "Step 1: 2 × 3 × 5 = 30.\nAnswer: 30",
            ],
            [
                'name' => '[Board S4] Q18. What is the remainder when 572 is divided by (a) 10, (b) 5, and (c) 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(a) 2, (b) 2, (c) 0', true],
                    ['(a) 2, (b) 0, (c) 2', false],
                    ['(a) 0, (b) 2, (c) 0', false],
                    ['(a) 2, (b) 2, (c) 1', false],
                ],
                'solution' => "Step 1: 572 = 57×10+2 = 114×5+2 = 286×2+0.\nAnswer: (a) 2, (b) 2, (c) 0",
            ],
            [
                'name' => "[Board S4] Q19. Assertion (A): 242 and 195 are co-prime.\nReason (R): 242 = 2×11×11 and 195 = 3×5×13 share no common prime factor.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: No shared prime factor means co-prime.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S4] Q20. Assertion (A): All even numbers are composite numbers.\nReason (R): 2 is an even number that has only two factors (1 and 2), so 2 is prime.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: 2 is even and prime, so not all even numbers are composite (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S4] Q21. List the first five prime numbers and the first five composite numbers.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Primes: 2, 3, 5, 7, 11; Composites: 4, 6, 8, 9, 10', true],
                    ['Primes: 1, 2, 3, 5, 7; Composites: 4, 6, 8, 9, 10', false],
                    ['Primes: 2, 3, 5, 7, 9; Composites: 4, 6, 8, 10, 12', false],
                    ['Primes: 3, 5, 7, 11, 13; Composites: 2, 4, 6, 8, 9', false],
                ],
                'solution' => "Step 1: 1 is neither prime nor composite. Primes start at 2; composites start at 4.\nAnswer: Primes: 2, 3, 5, 7, 11; Composites: 4, 6, 8, 9, 10",
            ],
            [
                'name' => '[Board S4] Q22. Verify that 28 is a perfect number using its factors.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Factors of 28 are 1, 2, 4, 7, 14, 28; Sum = 1+2+4+7+14+28 = 56 = 2 × 28', true],
                    ['Factors of 28 are 1, 2, 4, 7, 14; Sum = 28', false],
                    ['Factors of 28 are 2, 4, 7, 14; Sum = 27', false],
                    ['28 is a prime number', false],
                ],
                'solution' => "Step 1: Sum of all factors of 28 = 56 = twice 28.\nAnswer: Factors of 28 are 1, 2, 4, 7, 14, 28; Sum = 1+2+4+7+14+28 = 56 = 2 × 28",
            ],
            [
                'name' => '[Board S4] Q23. Find the prime factorisation of 56 and 63, and use them to show 56 and 63 are not co-prime.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['56 = 2×2×2×7 and 63 = 3×3×7; since 7 is a common prime factor, they are not co-prime', true],
                    ['56 = 4×14 and 63 = 21×3, so they are co-prime', false],
                    ['56 = 2×2×2×7 and 63 = 3×21; no common factor', false],
                    ['Both share prime factor 2', false],
                ],
                'solution' => "Step 1: 7 appears in both prime factorisations.\nAnswer: 56 = 2×2×2×7 and 63 = 3×3×7; since 7 is a common prime factor, they are not co-prime",
            ],
            [
                'name' => '[Board S4] Q24. Check if 9,876 and 8,536 are divisible by 4 using the last-two-digits rule.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, both are divisible by 4 because 76 ÷ 4 = 19 and 36 ÷ 4 = 9', true],
                    ['Only 8,536 is divisible by 4', false],
                    ['Only 9,876 is divisible by 4', false],
                    ['Neither is divisible by 4', false],
                ],
                'solution' => "Step 1: 76 = 4×19 and 36 = 4×9.\nAnswer: Yes, both are divisible by 4 because 76 ÷ 4 = 19 and 36 ÷ 4 = 9",
            ],
            [
                'name' => '[Board S4] Q25. Explain why you cannot form any 3-digit prime number using the digits 2, 4, and 5 once each.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['If it ends in 2 or 4, it is even (>2) and divisible by 2; if it ends in 5, it is divisible by 5 (>5)', true],
                    ['Because 2+4+5 = 11 is divisible by 3', false],
                    ['Because 245 is prime', false],
                    ['Because 4 is a prime number', false],
                ],
                'solution' => "Step 1: Every permutation ends in 2, 4, or 5, making it divisible by 2 or 5.\nAnswer: If it ends in 2 or 4, it is even (>2) and divisible by 2; if it ends in 5, it is divisible by 5 (>5)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S4] Q26. In the 31–70 table (page 110): shaded = multiples of 3, circled = multiples of 4. List all numbers from 31 to 70 that are (a) shaded and circled, and explain what they are called.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['36, 48, and 60; they are called common multiples of 3 and 4', true],
                    ['32, 36, 40, 44; common multiples of 2 and 4', false],
                    ['36 and 60 only; common factors of 3 and 4', false],
                    ['33, 36, 39, 42; multiples of 3', false],
                ],
                'solution' => "Step 1: Multiples of 12 between 31 and 70 are 36, 48, 60.\nAnswer: 36, 48, and 60; they are called common multiples of 3 and 4",
            ],
            [
                'name' => '[Board S4] Q27. Find seven consecutive composite numbers between 1 and 100 (page 114, Q7) and verify why each is composite.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['90, 91, 92, 93, 94, 95, 96 (90,92,94,96 are even; 91=7×13; 93=3×31; 95=5×19)', true],
                    ['24, 25, 26, 27, 28, 29, 30', false],
                    ['89, 90, 91, 92, 93, 94, 95', false],
                    ['50, 51, 52, 53, 54, 55, 56', false],
                ],
                'solution' => "Step 1: Between primes 89 and 97 lie 7 consecutive composites: 90, 91, 92, 93, 94, 95, 96.\nAnswer: 90, 91, 92, 93, 94, 95, 96 (90,92,94,96 are even; 91=7×13; 93=3×31; 95=5×19)",
            ],
            [
                'name' => '[Board S4] Q28. Use prime factorisation to check whether: (a) 80 and 63 are co-prime, and (b) 17 and 69 are co-prime.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Yes (80=2^4×5, 63=3^2×7, no common prime); (b) Yes (17 is prime, 69=3×23, no common prime)', true],
                    ['(a) No; (b) Yes', false],
                    ['(a) Yes; (b) No', false],
                    ['Neither pair is co-prime', false],
                ],
                'solution' => "Step 1: Neither pair shares any prime factor.\nAnswer: (a) Yes (80=2^4×5, 63=3^2×7, no common prime); (b) Yes (17 is prime, 69=3×23, no common prime)",
            ],
            [
                'name' => '[Board S4] Q29. Check whether each statement is Always true, Sometimes true, or Never true with examples: (a) Sum of two even numbers is a multiple of 4; (b) Sum of two odd numbers is a multiple of 4.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Both are Sometimes true: (a) 2+6=8 (yes) vs 2+4=6 (no); (b) 1+3=4 (yes) vs 1+5=6 (no)', true],
                    ['Both are Always true', false],
                    ['(a) Always true; (b) Never true', false],
                    ['Both are Never true', false],
                ],
                'solution' => "Step 1: Both depend on the remainder mod 4, so both are sometimes true.\nAnswer: Both are Sometimes true: (a) 2+6=8 (yes) vs 2+4=6 (no); (b) 1+3=4 (yes) vs 1+5=6 (no)",
            ],
            [
                'name' => '[Board S4] Q30. In the four-number boxes on page 127, explain how each number in {5, 7, 12, 35} is special compared to the other three.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5: only multiple of 5 that is prime; 7: only prime that is a factor of 35 other than 5 (or largest prime); 12: only even number / not a factor or product of 5 and 7; 35: largest / product of 5 and 7', true],
                    ['All four are prime', false],
                    ['12 is prime and 5 is even', false],
                    ['35 is a prime number', false],
                ],
                'solution' => "Step 1: Distinguish 5, 7, 12, 35 by parity, primality, and factor relationships.\nAnswer: 5: only multiple of 5 that is prime; 7: only prime that is a factor of 35 other than 5 (or largest prime); 12: only even number / not a factor or product of 5 and 7; 35: largest / product of 5 and 7",
            ],
            [
                'name' => '[Board S4] Q31. Why did Guna only need to check divisibility of 14,560 by 5 and 8 to conclude it is divisible by ALL of 2, 4, 5, 8, and 10 (page 126, Q5)?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Divisibility by 8 (560÷8=70) automatically implies divisibility by 2 and 4; divisibility by both 5 and 2 implies divisibility by 10', true],
                    ['Because 5 + 8 = 13', false],
                    ['Because 14,560 is a prime number', false],
                    ['Because 5 × 8 = 40, not 10', false],
                ],
                'solution' => "Step 1: 8 is a multiple of 2 and 4; 5 and 2 are co-prime factors of 10.\nAnswer: Divisibility by 8 (560÷8=70) automatically implies divisibility by 2 and 4; divisibility by both 5 and 2 implies divisibility by 10",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S4] Q32. Solve the prime puzzle on page 128 (right: Row products 343, 66, 44; Column products 28, 154, 231) by finding all 9 prime numbers in the 3×3 grid.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Row 1: (7, 7, 7 → 343); Row 2: (2, 11, 3 → 66); Row 3: (2, 2, 11 → 44), giving columns 7×2×2=28, 7×11×2=154, 7×3×11=231', true],
                    ['Row 1: (7, 7, 7), Row 2: (3, 11, 2), Row 3: (2, 11, 2)', false],
                    ['Row 1: (7, 7, 7), Row 2: (6, 11, 1), Row 3: (4, 11, 1)', false],
                    ['Row 1: (7, 7, 7), Row 2: (11, 2, 3), Row 3: (2, 2, 11)', false],
                ],
                'solution' => "Step 1: Row 1 = 343 = 7×7×7. Col 1 = 28 = 7×2×2 → Row 2 Col 1 = 2, Row 3 Col 1 = 2.\nStep 2: Row 3 = 44 = 2×2×11. Col 2 = 154 = 7×11×2 → Row 2 Col 2 = 11, Row 3 Col 2 = 2.\nStep 3: Row 2 Col 3 = 3, Row 3 Col 3 = 11.\nAnswer: Row 1: (7, 7, 7 → 343); Row 2: (2, 11, 3 → 66); Row 3: (2, 2, 11 → 44), giving columns 7×2×2=28, 7×11×2=154, 7×3×11=231",
            ],
            [
                'name' => '[Board S4] Q33. Using prime factorisation, test all four pairs for co-primality (page 122, Q1): (a) 30 and 45, (b) 57 and 85, (c) 121 and 1,331, (d) 343 and 216.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) No (share 3, 5); (b) Yes (3×19 vs 5×17); (c) No (share 11); (d) Yes (7^3 vs 2^3×3^3)', true],
                    ['(a) Yes; (b) No; (c) Yes; (d) No', false],
                    ['All four pairs are co-prime', false],
                    ['(b) and (c) are co-prime', false],
                ],
                'solution' => "Step 1: Compare prime factors of each pair from Solution [30].\nAnswer: (a) No (share 3, 5); (b) Yes (3×19 vs 5×17); (c) No (share 11); (d) Yes (7^3 vs 2^3×3^3)",
            ],
            [
                'name' => '[Board S4] Q34. Explain the "Idli-Vada" Venn diagram on page 108 (Fig. 5.1, played up to 60 with 3 and 5): list the numbers in the overlap, and explain what happens if played with (a) 2 and 5, and (b) 4 and 6 up to 60.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Overlap for (3,5) up to 60: 15, 30, 45, 60; For (2,5): common multiples are 10, 20, 30, 40, 50, 60; For (4,6): common multiples are 12, 24, 36, 48, 60', true],
                    ['Overlap for (3,5): 15, 30 only; For (4,6): 24, 48 only', false],
                    ['For (2,5): 5, 10, 15, 20; For (4,6): 4, 6, 12', false],
                    ['Overlap is empty for (2,5)', false],
                ],
                'solution' => "Step 1: Common multiples up to 60: (3,5)→multiples of 15; (2,5)→multiples of 10; (4,6)→multiples of 12.\nAnswer: Overlap for (3,5) up to 60: 15, 30, 45, 60; For (2,5): common multiples are 10, 20, 30, 40, 50, 60; For (4,6): common multiples are 12, 24, 36, 48, 60",
            ],
            [
                'name' => '[Board S4] Q35. Summarize the eight key facts from the Chapter 5 Summary (page 128): factor, prime, composite, prime factorisation, uniqueness, co-prime, co-prime test, and divisibility test via prime factorisation.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Factor divides exactly; Primes have 2 factors; Composites > 2; Every n > 1 has a unique prime factorisation (up to order); Co-primes share no prime factor; B divides A iff B\'s prime factorisation is included in A\'s', true],
                    ['Primes have 1 factor; Prime factorisation is different for each factor tree', false],
                    ['1 has prime factorisation 1×1', false],
                    ['Co-primes share at least two prime factors', false],
                ],
                'solution' => "Step 1: State all core definitions and theorems from page 128.\nAnswer: Factor divides exactly; Primes have 2 factors; Composites > 2; Every n > 1 has a unique prime factorisation (up to order); Co-primes share no prime factor; B divides A iff B's prime factorisation is included in A's",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S4] Q36. Case Study 1 — Who Am I? Riddles (Page 111, Q2):\nStudents solve two number riddles:\n(a) 'I am less than 40. One of my factors is 7. The sum of my digits is 8.'\n(b) 'I am less than 100. Two of my factors are 3 and 5. One of my digits is 1 more than the other.'\n(i) Solve riddle (a).\n(ii) Solve riddle (b).",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 35; (ii) 45', true],
                    ['(i) 28; (ii) 30', false],
                    ['(i) 35; (ii) 75', false],
                    ['(i) 14; (ii) 45', false],
                ],
                'solution' => "Step 1: Multiples of 7 < 40: 7, 14, 21, 28, 35 (3+5=8 → 35).\nStep 2: Multiples of 15 < 100: 15, 30, 45, 60, 75, 90 (|4−5|=1 → 45).\nAnswer: (i) 35; (ii) 45",
            ],
            [
                'name' => "[Board S4] Q37. Case Study 2 — Co-prime Pegs in Thread Art (Page 117):\nA student makes thread art with:\n(a) 15 pegs and thread-gap 10\n(b) 10 pegs and thread-gap 7\n(c) 14 pegs and thread-gap 6\n(d) 8 pegs and thread-gap 3\n(i) In which two cases will the thread touch EVERY peg?\n(ii) Explain why the other two cases miss some pegs.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) (b) 10 & 7 and (d) 8 & 3; (ii) (15, 10) share factor 5 and (14, 6) share factor 2, so they are not co-prime', true],
                    ['(i) (a) and (c); (ii) (b) and (d) share factor 2', false],
                    ['(i) Only (d); (ii) 10 and 7 share factor 3', false],
                    ['(i) All four touch every peg', false],
                ],
                'solution' => "Step 1: (10,7) and (8,3) are co-prime → touch every peg.\nStep 2: (15,10) share 5; (14,6) share 2 → miss pegs.\nAnswer: (i) (b) 10 & 7 and (d) 8 & 3; (ii) (15, 10) share factor 5 and (14, 6) share factor 2, so they are not co-prime",
            ],
            [
                'name' => "[Board S4] Q38. Case Study 3 — Divisibility of 10,000 & Factor Pairs (Page 126):\nStudents factorise 10,000 = 2×2×2×2×5×5×5×5.\n(i) How can we write 10,000 as a product of two numbers where NEITHER has 0 as its units digit?\n(ii) Is 10,000 divisible by 8, and why?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 16 × 625 (separating all 2s from all 5s); (ii) Yes, because 10,000 = 8 × 1,250 (or last three digits 000 are divisible by 8)', true],
                    ['(i) 100 × 100; (ii) No, because 000 is not divisible by 8', false],
                    ['(i) 8 × 1,250; (ii) Yes', false],
                    ['(i) 25 × 400; (ii) No', false],
                ],
                'solution' => "Step 1: Put all 2s together (2^4 = 16) and all 5s together (5^4 = 625) so no 2×5 = 10 pairs remain.\nStep 2: 16 is divisible by 8, so 10,000 is divisible by 8.\nAnswer: (i) 16 × 625 (separating all 2s from all 5s); (ii) Yes, because 10,000 = 8 × 1,250 (or last three digits 000 are divisible by 8)",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Prime Time, Board Set-4',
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
