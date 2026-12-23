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

class Class6MathsChapter5PrimeTimeBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. In the Idli-Vada game (multiples of 3 and 5), how many times is "idli" said (including "idli-vada") when playing from 1 to 90?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 times', true],
                    ['18 times', false],
                    ['6 times', false],
                    ['24 times', false],
                ],
                'solution' => "Step 1: 90 ÷ 3 = 30.\nAnswer: 30 times",
            ],
            [
                'name' => '[Board S5] Q2. How many times is "vada" said (including "idli-vada") when playing from 1 to 90?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18 times', true],
                    ['30 times', false],
                    ['6 times', false],
                    ['12 times', false],
                ],
                'solution' => "Step 1: 90 ÷ 5 = 18.\nAnswer: 18 times",
            ],
            [
                'name' => '[Board S5] Q3. In the Jump Jackpot game, Grumpy places a treasure on 24. Which list contains ALL factors (divisors) of 24?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 2, 3, 4, 6, 8, 12, 24', true],
                    ['1, 2, 3, 4, 6, 12, 24', false],
                    ['2, 3, 4, 6, 8, 12', false],
                    ['1, 2, 4, 6, 8, 16, 24', false],
                ],
                'solution' => "Step 1: All 8 factors of 24 are 1, 2, 3, 4, 6, 8, 12, 24.\nAnswer: 1, 2, 3, 4, 6, 8, 12, 24",
            ],
            [
                'name' => '[Board S5] Q4. What are the common factors of 20 and 28?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1, 2, and 4', true],
                    ['1 and 2 only', false],
                    ['1, 4, and 5', false],
                    ['1, 2, 4, and 7', false],
                ],
                'solution' => "Step 1: Common divisors of 20 and 28 are 1, 2, 4.\nAnswer: 1, 2, and 4",
            ],
            [
                'name' => '[Board S5] Q5. Which of the following is NOT a prime number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['91', true],
                    ['71', false],
                    ['73', false],
                    ['97', false],
                ],
                'solution' => "Step 1: 91 = 7 × 13 (composite).\nAnswer: 91",
            ],
            [
                'name' => '[Board S5] Q6. What is the smallest difference between two successive prime numbers (from 1 to 100)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1 (between 2 and 3)', true],
                    ['2 (between 3 and 5)', false],
                    ['4 (between 7 and 11)', false],
                    ['0', false],
                ],
                'solution' => "Step 1: 3 − 2 = 1 is the smallest difference between two primes.\nAnswer: 1 (between 2 and 3)",
            ],
            [
                'name' => '[Board S5] Q7. Which reversible pair of primes up to 100 has digits 7 and 9?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['79 and 97', true],
                    ['77 and 99', false],
                    ['37 and 73', false],
                    ['17 and 71', false],
                ],
                'solution' => "Step 1: Both 79 and 97 are prime.\nAnswer: 79 and 97",
            ],
            [
                'name' => '[Board S5] Q8. How many pages would it take to print the largest known prime number (page 114 Fun fact)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Around 6,500 pages', true],
                    ['Around 65 pages', false],
                    ['Around 100 pages', false],
                    ['Around 10 pages', false],
                ],
                'solution' => "Step 1: Page 114 notes it would take around 6,500 pages to write down.\nAnswer: Around 6,500 pages",
            ],
            [
                'name' => '[Board S5] Q9. Which pair of numbers is co-prime?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4 and 15', true],
                    ['15 and 39', false],
                    ['20 and 55', false],
                    ['30 and 45', false],
                ],
                'solution' => "Step 1: 4 = 2×2 and 15 = 3×5 share no common factor other than 1.\nAnswer: 4 and 15",
            ],
            [
                'name' => '[Board S5] Q10. What is the prime factorisation of 7 itself (a prime number)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Just 7', true],
                    ['1 × 7', false],
                    ['2 × 3 + 1', false],
                    ['It has no prime factorisation', false],
                ],
                'solution' => "Step 1: Page 118 states the prime factorisation of a prime like 7 is just 7.\nAnswer: Just 7",
            ],
            [
                'name' => '[Board S5] Q11. What is the prime factorisation of 141?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 × 47', true],
                    ['3 × 43', false],
                    ['7 × 21', false],
                    ['141 is prime', false],
                ],
                'solution' => "Step 1: 141 = 3 × 47 (both 3 and 47 are prime).\nAnswer: 3 × 47",
            ],
            [
                'name' => '[Board S5] Q12. What is the prime factorisation of 1,000?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 × 2 × 2 × 5 × 5 × 5', true],
                    ['2 × 2 × 5 × 5', false],
                    ['10 × 10 × 10', false],
                    ['2 × 2 × 2 × 2 × 5 × 5', false],
                ],
                'solution' => "Step 1: 1,000 = 8 × 125 = 2^3 × 5^3.\nAnswer: 2 × 2 × 2 × 5 × 5 × 5",
            ],
            [
                'name' => '[Board S5] Q13. Using prime factorisation, is 96 divisible by 24?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Yes, because 96 = 2^5 × 3 includes 24 = 2^3 × 3', true],
                    ['No, because 96 has five 2s', false],
                    ['No, because 24 has 3', false],
                    ['Yes, because 96 ends in 6', false],
                ],
                'solution' => "Step 1: 96 = 24 × 4, so 2^3 × 3 is included in 2^5 × 3.\nAnswer: Yes, because 96 = 2^5 × 3 includes 24 = 2^3 × 3",
            ],
            [
                'name' => '[Board S5] Q14. Numbers divisible by 5 must end with:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0 or 5', true],
                    ['5 only', false],
                    ['0 only', false],
                    ['2 or 5', false],
                ],
                'solution' => "Step 1: Multiples of 5 always end in 0 or 5.\nAnswer: 0 or 5",
            ],
            [
                'name' => '[Board S5] Q15. Which of the following numbers is divisible by 4?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4,028', true],
                    ['4,022', false],
                    ['4,014', false],
                    ['4,018', false],
                ],
                'solution' => "Step 1: Last two digits 28 ÷ 4 = 7.\nAnswer: 4,028",
            ],
            [
                'name' => '[Board S5] Q16. Which of these numbers is divisible by 8 (page 125)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['7,648', true],
                    ['7,644', false],
                    ['7,612', false],
                    ['7,620', false],
                ],
                'solution' => "Step 1: 648 ÷ 8 = 81 (exact).\nAnswer: 7,648",
            ],
            [
                'name' => '[Board S5] Q17. In the 2×2 box {9, 16, 25, 43} (page 126), why did Gurupreet say 9 is special?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because 9 is the only number that is a multiple of 3 (and Karnawati noted it is the only single-digit number)', true],
                    ['Because 9 is the only even number', false],
                    ['Because 9 is the only prime number', false],
                    ['Because 9 is the only multiple of 5', false],
                ],
                'solution' => "Step 1: Page 126 quotes Gurupreet: '9 is special because it is the only number that is a multiple of 3.'\nAnswer: Because 9 is the only number that is a multiple of 3 (and Karnawati noted it is the only single-digit number)",
            ],
            [
                'name' => '[Board S5] Q18. What is the remainder when 980 is divided by (a) 10, (b) 5, and (c) 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['0, 0, and 0', true],
                    ['8, 3, and 0', false],
                    ['0, 3, and 1', false],
                    ['9, 4, and 0', false],
                ],
                'solution' => "Step 1: 980 ends in 0, so it is divisible by 10, 5, and 2 (all remainders = 0).\nAnswer: 0, 0, and 0",
            ],
            [
                'name' => "[Board S5] Q19. Assertion (A): For every prime number other than 2, the very next counting number is composite.\nReason (R): Every prime other than 2 is odd, so the next number is an even number greater than 2, which is divisible by 2.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: After (2, 3), every odd prime p is followed by even p+1 > 2, which is composite.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S5] Q20. Assertion (A): 999 is divisible by 99.\nReason (R): 99 = 3 × 3 × 11, and 999 = 3 × 3 × 3 × 37 does not include the prime factor 11.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: 999 does not contain prime factor 11, so it is not divisible by 99 (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S5] Q21. Write the common factors of 35 and 50, and of 5, 15, and 25.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Common factors of 35 and 50: 1, 5; Common factors of 5, 15, and 25: 1, 5', true],
                    ['Common factors of 35 and 50: 1, 7; Common factors of 5, 15, 25: 1, 3, 5', false],
                    ['Common factors of 35 and 50: 5, 10; Common factors of 5, 15, 25: 5, 15', false],
                    ['Common factors: 1 only in both', false],
                ],
                'solution' => "Step 1: Both pairs share 1 and 5.\nAnswer: Common factors of 35 and 50: 1, 5; Common factors of 5, 15, and 25: 1, 5",
            ],
            [
                'name' => '[Board S5] Q22. How many prime numbers and how many composite numbers lie from 21 to 30? List the primes.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 prime numbers (23 and 29) and 8 composite numbers', true],
                    ['3 prime numbers (21, 23, 29) and 7 composite numbers', false],
                    ['2 prime numbers (23 and 27) and 8 composite numbers', false],
                    ['1 prime number (29) and 9 composite numbers', false],
                ],
                'solution' => "Step 1: Solution [26]: 2 primes (23, 29) and 8 composites.\nAnswer: 2 prime numbers (23 and 29) and 8 composite numbers",
            ],
            [
                'name' => '[Board S5] Q23. Find the prime factorisation of 198 and 105.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['198 = 2 × 3 × 3 × 11; 105 = 3 × 5 × 7', true],
                    ['198 = 2 × 9 × 11; 105 = 3 × 35', false],
                    ['198 = 2 × 2 × 3 × 11; 105 = 3 × 5 × 7', false],
                    ['198 = 2 × 3 × 3 × 13; 105 = 5 × 7 × 7', false],
                ],
                'solution' => "Step 1: 198 = 2×3×3×11; 105 = 3×5×7.\nAnswer: 198 = 2 × 3 × 3 × 11; 105 = 3 × 5 × 7",
            ],
            [
                'name' => '[Board S5] Q24. Check if 18 and 35 are co-prime, and if 81 and 18 are co-prime (page 116).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['18 and 35 are co-prime; 81 and 18 are NOT co-prime (they share factors 3 and 9)', true],
                    ['Both pairs are co-prime', false],
                    ['Neither pair is co-prime', false],
                    ['81 and 18 are co-prime; 18 and 35 are not', false],
                ],
                'solution' => "Step 1: 18=2×3×3 and 35=5×7 → co-prime. 81 and 18 share 3 and 9 → not co-prime.\nAnswer: 18 and 35 are co-prime; 81 and 18 are NOT co-prime (they share factors 3 and 9)",
            ],
            [
                'name' => '[Board S5] Q25. Find the remainders when 2,345 is divided by (a) 10, (b) 5, and (c) 2.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 5, (b) 0, (c) 1', true],
                    ['(a) 0, (b) 5, (c) 1', false],
                    ['(a) 5, (b) 0, (c) 0', false],
                    ['(a) 2, (b) 3, (c) 1', false],
                ],
                'solution' => "Step 1: 2345 mod 10 = 5, mod 5 = 0, mod 2 = 1.\nAnswer: (a) 5, (b) 0, (c) 1",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S5] Q26. Find all numbers between 330 and 340, between 1730 and 1740, and between 2030 and 2040 that are divisible by 4 (page 124).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['332, 336; 1732, 1736; 2032, 2036 (all end in 32 or 36, which are divisible by 4)', true],
                    ['334, 338; 1734, 1738; 2034, 2038', false],
                    ['330, 334, 338; 1730, 1734, 1738', false],
                    ['Only 336, 1736, 2036', false],
                ],
                'solution' => "Step 1: Between _30 and _40, only _32 and _36 are multiples of 4.\nAnswer: 332, 336; 1732, 1736; 2032, 2036 (all end in 32 or 36, which are divisible by 4)",
            ],
            [
                'name' => '[Board S5] Q27. Find the prime factorisation of: (a) 64, (b) 1,728, and (c) 1,024.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2^6 (six 2s); (b) 2^6 × 3^3; (c) 2^10 (ten 2s)', true],
                    ['(a) 2^5; (b) 2^5 × 3^3; (c) 2^9', false],
                    ['(a) 2^6; (b) 2^3 × 3^6; (c) 2^10', false],
                    ['(a) 4^3; (b) 12^3; (c) 32^2', false],
                ],
                'solution' => "Step 1: 64 = 2^6; 1728 = 64×27 = 2^6×3^3; 1024 = 2^10.\nAnswer: (a) 2^6 (six 2s); (b) 2^6 × 3^3; (c) 2^10 (ten 2s)",
            ],
            [
                'name' => '[Board S5] Q28. Using prime factorisation, explain why 42 is NOT divisible by 12, whereas 168 IS divisible by 12 (page 121–122).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['12 = 2×2×3; 42 = 2×3×7 has only one 2 (so 12 is not included), whereas 168 = 2×2×2×3×7 includes 2×2×3', true],
                    ['42 has prime factor 7, which 168 does not have', false],
                    ['12 = 3×4 and 42 has no 3', false],
                    ['Both 42 and 168 are divisible by 12', false],
                ],
                'solution' => "Step 1: Inclusion of 2×2×3 requires at least two 2s and one 3.\nAnswer: 12 = 2×2×3; 42 = 2×3×7 has only one 2 (so 12 is not included), whereas 168 = 2×2×2×3×7 includes 2×2×3",
            ],
            [
                'name' => '[Board S5] Q29. Check whether 5600, 6000, and 2352 are divisible by all of 2, 4, 5, 8, and 10 (page 126, Q6).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['5600 and 6000 are divisible by all five; 2352 is divisible by 2, 4, and 8, but NOT by 5 or 10', true],
                    ['All three are divisible by all five', false],
                    ['Only 6000 is divisible by all five', false],
                    ['None of them is divisible by 8', false],
                ],
                'solution' => "Step 1: 2352 does not end in 0 or 5, so it fails 5 and 10; 5600 and 6000 pass all five.\nAnswer: 5600 and 6000 are divisible by all five; 2352 is divisible by 2, 4, and 8, but NOT by 5 or 10",
            ],
            [
                'name' => '[Board S5] Q30. In the four-number boxes on page 127, explain how each number in {27, 3, 123, 31} is special compared to the other three.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['27: only cube (3^3); 3: only 1-digit prime; 123: only 3-digit number (and = 3×41); 31: only 2-digit prime (not a multiple of 3)', true],
                    ['All four are multiples of 3', false],
                    ['27 is prime and 31 is composite', false],
                    ['123 is a 2-digit prime', false],
                ],
                'solution' => "Step 1: 27=3^3, 3=single-digit prime, 123=only 3-digit number, 31=only non-multiple of 3 (2-digit prime).\nAnswer: 27: only cube (3^3); 3: only 1-digit prime; 123: only 3-digit number (and = 3×41); 31: only 2-digit prime (not a multiple of 3)",
            ],
            [
                'name' => '[Board S5] Q31. Why is it impossible to have a prime number whose units digit is 4, or a composite number with only 2 factors?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Any number ending in 4 is an even number > 2 (divisible by 2, hence composite); a number with only 2 factors is prime by definition, not composite', true],
                    ['Numbers ending in 4 are always odd', false],
                    ['Composite numbers have 0 factors', false],
                    ['14 and 24 are actually prime numbers', false],
                ],
                'solution' => "Step 1: Units digit 4 → even > 2 → divisible by 2. Composite means > 2 factors.\nAnswer: Any number ending in 4 is an even number > 2 (divisible by 2, hence composite); a number with only 2 factors is prime by definition, not composite",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S5] Q32. Using the Sieve of Eratosthenes (page 113), list all 25 prime numbers from 1 to 100 and identify: (a) the only even prime, and (b) all twin prime pairs.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Primes: 2,3,5,7,11,13,17,19,23,29,31,37,41,43,47,53,59,61,67,71,73,79,83,89,97; (a) 2; (b) (3,5),(5,7),(11,13),(17,19),(29,31),(41,43),(59,61),(71,73)', true],
                    ['Primes include 1, 51, 91', false],
                    ['There are 26 primes including 1', false],
                    ['Only 4 twin prime pairs exist', false],
                ],
                'solution' => "Step 1: List all 25 circled numbers from the sieve on page 113.\nStep 2: Only even prime = 2; 8 twin prime pairs.\nAnswer: Primes: 2,3,5,7,11,13,17,19,23,29,31,37,41,43,47,53,59,61,67,71,73,79,83,89,97; (a) 2; (b) (3,5),(5,7),(11,13),(17,19),(29,31),(41,43),(59,61),(71,73)",
            ],
            [
                'name' => '[Board S5] Q33. Find the prime factorisation of each product without multiplying first (page 120, Q4): (a) 56 × 25, (b) 108 × 75, and (c) 1000 × 81.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 2^3 × 5^2 × 7; (b) 2^2 × 3^4 × 5^2; (c) 2^3 × 3^4 × 5^3', true],
                    ['(a) 2^2 × 5^2 × 7; (b) 2^2 × 3^3 × 5^2; (c) 2^3 × 3^3 × 5^3', false],
                    ['(a) 2^3 × 5 × 7; (b) 2 × 3^4 × 5^2; (c) 2^4 × 3^4 × 5^4', false],
                    ['(a) 56 × 5 × 5; (b) 108 × 3 × 25', false],
                ],
                'solution' => "Step 1: Factorise each part and combine.\nAnswer: (a) 2^3 × 5^2 × 7; (b) 2^2 × 3^4 × 5^2; (c) 2^3 × 3^4 × 5^3",
            ],
            [
                'name' => '[Board S5] Q34. Explain how prime factorisation helps solve two major problems (Section 5.4): (1) checking if two numbers are co-prime, and (2) checking if one number is divisible by another, giving an example of each.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1) Co-prime iff no common prime factor (e.g., 40=2^3×5 and 231=3×7×11 are co-prime); 2) A is divisible by B iff B\'s full prime factorisation is included in A\'s (e.g., 168=2^3×3×7 includes 12=2^2×3)', true],
                    ['1) Co-prime iff they share at least one prime; 2) Divisible iff they have no common prime', false],
                    ['Prime factorisation cannot test divisibility', false],
                    ['42 is divisible by 12 because both contain 2 and 3', false],
                ],
                'solution' => "Step 1: State both rules from pages 120–122 with concrete examples.\nAnswer: 1) Co-prime iff no common prime factor (e.g., 40=2^3×5 and 231=3×7×11 are co-prime); 2) A is divisible by B iff B's full prime factorisation is included in A's (e.g., 168=2^3×3×7 includes 12=2^2×3)",
            ],
            [
                'name' => '[Board S5] Q35. Find the remainders when 78, 99, 173, 572, 980, 1111, and 2345 are divided by (a) 10, (b) 5, and (c) 2 (Solution [33]), and explain the shortcut using the units digit.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Units digit d gives mod 10 = d, mod 5 = d (or d−5 if d≥5), mod 2 = 0 if d even else 1; Remainders: 78(8,3,0), 99(9,4,1), 173(3,3,1), 572(2,2,0), 980(0,0,0), 1111(1,1,1), 2345(5,0,1)', true],
                    ['Remainders for 99 are (9, 0, 1); for 2345 are (5, 5, 1)', false],
                    ['Units digit only determines remainder by 2, not by 5 or 10', false],
                    ['Remainders for 78 are (8, 3, 1)', false],
                ],
                'solution' => "Step 1: Since 10 is divisible by 10, 5, and 2, only the units digit determines all three remainders.\nAnswer: Units digit d gives mod 10 = d, mod 5 = d (or d−5 if d≥5), mod 2 = 0 if d even else 1; Remainders: 78(8,3,0), 99(9,4,1), 173(3,3,1), 572(2,2,0), 980(0,0,0), 1111(1,1,1), 2345(5,0,1)",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S5] Q36. Case Study 1 — Jump Jackpot Treasure Hunt (Pages 109–110):\nGrumpy places two treasures on 14 and 36. Jumpy starts at 0 and must stick to one jump size.\n(i) Jumpy tries jump size 7. Why does he fail to get both treasures?\n(ii) Which jump sizes will land Jumpy on BOTH 14 and 36?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) He lands on 14 (7×2) but skips over 36 (35 → 42); (ii) Jump sizes 1 or 2 (the common factors of 14 and 36)', true],
                    ['(i) He skips 14; (ii) Jump sizes 1, 2, 7', false],
                    ['(i) He lands on 36 but misses 14; (ii) Jump size 6', false],
                    ['(i) 7 lands on both; (ii) Jump sizes 1, 2, 3, 7', false],
                ],
                'solution' => "Step 1: Factors of 14: 1,2,7,14. Factors of 36: 1,2,3,4,6,9,12,18,36.\nStep 2: Common factors = 1, 2.\nAnswer: (i) He lands on 14 (7×2) but skips over 36 (35 → 42); (ii) Jump sizes 1 or 2 (the common factors of 14 and 36)",
            ],
            [
                'name' => "[Board S5] Q37. Case Study 2 — Prime Puzzle Grid (Page 127):\nIn the solved 3×3 prime puzzle on page 127, Row 1 has (5, 5, 3 → 75), Row 2 has (2, 3, 7 → 42), and Row 3 has (17, 2, 3 → 102).\n(i) Verify the column products from this grid.\n(ii) What is the smallest number whose prime factorisation uses 3 different primes (like Row 2)?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Col 1: 5×2×17 = 170, Col 2: 5×3×2 = 30, Col 3: 3×7×3 = 63; (ii) 30 (2 × 3 × 5)', true],
                    ['(i) 170, 30, 63; (ii) 42 (2 × 3 × 7)', false],
                    ['(i) 75, 42, 102; (ii) 210', false],
                    ['(i) 170, 40, 63; (ii) 30', false],
                ],
                'solution' => "Step 1: Multiply each column vertically: 170, 30, 63.\nStep 2: Smallest product of 3 distinct primes = 2×3×5 = 30.\nAnswer: (i) Col 1: 5×2×17 = 170, Col 2: 5×3×2 = 30, Col 3: 3×7×3 = 63; (ii) 30 (2 × 3 × 5)",
            ],
            [
                'name' => "[Board S5] Q38. Case Study 3 — Perfect Number & Factors (Page 111):\nA number is 'perfect' if the sum of all its factors equals twice the number. For example, 28 has factors 1, 2, 4, 7, 14, 28 summing to 56.\n(i) Check whether 6 is a perfect number by listing and summing all its factors.\n(ii) Check whether 12 is a perfect number.",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) Yes, factors of 6 are 1, 2, 3, 6 and 1+2+3+6 = 12 = 2×6; (ii) No, factors of 12 (1,2,3,4,6,12) sum to 28 ≠ 24', true],
                    ['(i) No, 6 is not perfect; (ii) Yes, 12 is perfect', false],
                    ['(i) Yes; (ii) Yes', false],
                    ['(i) No; (ii) No', false],
                ],
                'solution' => "Step 1: Sum of factors of 6 = 1+2+3+6 = 12 = 2×6 (perfect).\nStep 2: Sum of factors of 12 = 1+2+3+4+6+12 = 28 ≠ 24 (not perfect).\nAnswer: (i) Yes, factors of 6 are 1, 2, 3, 6 and 1+2+3+6 = 12 = 2×6; (ii) No, factors of 12 (1,2,3,4,6,12) sum to 28 ≠ 24",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Prime Time, Board Set-5',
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
