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

class Class6MathsChapter5PrimeTimeBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. In the Idli-Vada game (multiples of 3 = "idli", multiples of 5 = "vada"), what is the FIRST number for which players say "idli-vada"?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['8', false],
                    ['30', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 15 is the smallest common multiple of 3 and 5.\nAnswer: 15",
            ],
            [
                'name' => '[Board S3] Q2. In the Jump Jackpot game, Grumpy places a treasure on 24. Which of these jump sizes will NOT land Jumpy on 24?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['4', false],
                    ['6', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Factors of 24 are 1, 2, 3, 4, 6, 8, 12, 24; 5 does not divide 24.\nAnswer: 5",
            ],
            [
                'name' => '[Board S3] Q3. Why is 28 called a "perfect number" (page 111, Q3)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Because the sum of all its factors (1+2+4+7+14+28 = 56) is equal to twice 28', true],
                    ['Because 28 is a prime number', false],
                    ['Because 28 is divisible by 10', false],
                    ['Because 28 has only 2 factors', false],
                ],
                'solution' => "Step 1: A perfect number equals half the sum of all its factors (or sum of proper divisors).\nAnswer: Because the sum of all its factors (1+2+4+7+14+28 = 56) is equal to twice 28",
            ],
            [
                'name' => '[Board S3] Q4. How many composite numbers are there from 21 to 30 (page 113)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8', true],
                    ['2', false],
                    ['7', false],
                    ['9', false],
                ],
                'solution' => "Step 1: Out of 10 numbers (21–30), 2 are prime (23, 29) and 8 are composite.\nAnswer: 8",
            ],
            [
                'name' => '[Board S3] Q5. Which of the following numbers is COMPOSITE?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['51', true],
                    ['23', false],
                    ['37', false],
                    ['19', false],
                ],
                'solution' => "Step 1: 51 = 3 × 17, so 51 has factors other than 1 and 51.\nAnswer: 51",
            ],
            [
                'name' => '[Board S3] Q6. Which pair of numbers is a TWIN PRIME pair (primes differing by 2)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['59 and 61', true],
                    ['23 and 25', false],
                    ['37 and 39', false],
                    ['89 and 91', false],
                ],
                'solution' => "Step 1: 59 and 61 are both prime and 61 − 59 = 2.\nAnswer: 59 and 61",
            ],
            [
                'name' => '[Board S3] Q7. Which Greek mathematician proved whether there is a largest prime number or infinitely many primes (page 114)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Euclid', true],
                    ['Eratosthenes', false],
                    ['Pythagoras', false],
                    ['Archimedes', false],
                ],
                'solution' => "Step 1: Page 114 mentions Euclid found the answer to whether primes go on without end.\nAnswer: Euclid",
            ],
            [
                'name' => '[Board S3] Q8. Which of the following pairs of numbers is NOT co-prime?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30 and 415', true],
                    ['18 and 35', false],
                    ['15 and 37', false],
                    ['17 and 69', false],
                ],
                'solution' => "Step 1: Both 30 and 415 end in 0 or 5, so they share common factor 5.\nAnswer: 30 and 415",
            ],
            [
                'name' => '[Board S3] Q9. In Co-prime Art (page 116), if a circle has 16 pegs and thread-gap is 6, will the thread touch EVERY peg?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because 16 and 6 are not co-prime (they share factor 2)', true],
                    ['Yes, because 16 is even', false],
                    ['Yes, because 16 and 6 are co-prime', false],
                    ['Yes, for every thread-gap', false],
                ],
                'solution' => "Step 1: 16 and 6 share factor 2, so the thread visits only 8 pegs, not all 16.\nAnswer: No, because 16 and 6 are not co-prime (they share factor 2)",
            ],
            [
                'name' => '[Board S3] Q10. Which number has NO prime factorisation?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['7', false],
                    ['36', false],
                    ['105', false],
                ],
                'solution' => "Step 1: Page 118 states 1 does not have any prime factorisation.\nAnswer: 1",
            ],
            [
                'name' => '[Board S3] Q11. What is the prime factorisation of 729?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 × 3 × 3 × 3 × 3 × 3', true],
                    ['3 × 3 × 3 × 3 × 3', false],
                    ['9 × 9 × 9', false],
                    ['2 × 2 × 2 × 3 × 3 × 3', false],
                ],
                'solution' => "Step 1: 729 = 3^6 = 3×3×3×3×3×3.\nAnswer: 3 × 3 × 3 × 3 × 3 × 3",
            ],
            [
                'name' => '[Board S3] Q12. What is the prime factorisation of 1,024?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 multiplied by itself 10 times (2^10)', true],
                    ['2 multiplied by itself 8 times (2^8)', false],
                    ['4 × 4 × 4 × 4 × 4', false],
                    ['2^5 × 5^2', false],
                ],
                'solution' => "Step 1: 1,024 = 2^10.\nAnswer: 2 multiplied by itself 10 times (2^10)",
            ],
            [
                'name' => '[Board S3] Q13. If 72 = 12 × 6, where 12 = 2×2×3 and 6 = 2×3, what is the prime factorisation of 72?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 × 2 × 2 × 3 × 3', true],
                    ['2 × 2 × 3 × 3', false],
                    ['2 × 3 × 3 × 3', false],
                    ['12 × 2 × 3', false],
                ],
                'solution' => "Step 1: Combine factors of 12 and 6: three 2s and two 3s.\nAnswer: 2 × 2 × 2 × 3 × 3",
            ],
            [
                'name' => '[Board S3] Q14. Is 75 divisible by 21 (using prime factorisation: 75 = 3×5×5 and 21 = 3×7)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because 7 is a prime factor of 21 but not of 75', true],
                    ['Yes, because both share the prime factor 3', false],
                    ['Yes, because 75 > 21', false],
                    ['No, because 5 is not in 21', false],
                ],
                'solution' => "Step 1: All prime factors of 21 (including 7) must appear in 75; 7 does not.\nAnswer: No, because 7 is a prime factor of 21 but not of 75",
            ],
            [
                'name' => '[Board S3] Q15. Which of these numbers is divisible by 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['8,560', true],
                    ['125', false],
                    ['682', false],
                    ['2,345', false],
                ],
                'solution' => "Step 1: Numbers divisible by 10 end with '0'.\nAnswer: 8,560",
            ],
            [
                'name' => '[Board S3] Q16. A number is divisible by 8 if:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The number formed by its last three digits is divisible by 8', true],
                    ['The number formed by its last two digits is divisible by 8', false],
                    ['Its last digit is 8', false],
                    ['Its first digit is 8', false],
                ],
                'solution' => "Step 1: Since 1,000 is divisible by 8, only the last three digits determine divisibility by 8.\nAnswer: The number formed by its last three digits is divisible by 8",
            ],
            [
                'name' => '[Board S3] Q17. "The sum of two even numbers gives a multiple of 4." This statement is (page 126, Q3(a)):',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Sometimes true (e.g., 2+6=8, but 2+4=6)', true],
                    ['Always true', false],
                    ['Never true', false],
                    ['True only for 2-digit numbers', false],
                ],
                'solution' => "Step 1: 2+6=8 (multiple of 4), whereas 2+4=6 (not a multiple of 4).\nAnswer: Sometimes true (e.g., 2+6=8, but 2+4=6)",
            ],
            [
                'name' => '[Board S3] Q18. What is the remainder when 2,345 is divided by (a) 10 and (b) 5?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['(a) 5 and (b) 0', true],
                    ['(a) 0 and (b) 5', false],
                    ['(a) 5 and (b) 5', false],
                    ['(a) 2 and (b) 0', false],
                ],
                'solution' => "Step 1: 2345 = 234×10 + 5 (rem 5) and 469×5 + 0 (rem 0).\nAnswer: (a) 5 and (b) 0",
            ],
            [
                'name' => "[Board S3] Q19. Assertion (A): In the Idli-Vada game for 1 to 900 (with 3 and 5), 'idli' is said 300 times and 'vada' is said 180 times (including 'idli-vada').\nReason (R): 900 ÷ 3 = 300 and 900 ÷ 5 = 180.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', true],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', false],
                ],
                'solution' => "Step 1: 900/3 = 300 multiples of 3; 900/5 = 180 multiples of 5.\nAnswer: (a) Both A and R are true and R is the correct explanation of A",
            ],
            [
                'name' => "[Board S3] Q20. Assertion (A): The number 1 is the smallest prime number.\nReason (R): A prime number must have exactly two factors (1 and itself), whereas 1 has only one factor.",
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['(a) Both A and R are true and R is the correct explanation of A', false],
                    ['(b) Both A and R are true, but R is not the correct explanation of A', false],
                    ['(c) A is true, but R is false', false],
                    ['(d) A is false, but R is true', true],
                ],
                'solution' => "Step 1: 2 is the smallest prime number; 1 is neither prime nor composite (A is false, R is true).\nAnswer: (d) A is false, but R is true",
            ],

            // Section B: 5 VSA Questions (2 marks each)
            [
                'name' => '[Board S3] Q21. What jump sizes can reach BOTH 15 and 30 in the Jump Jackpot game (starting from 0, page 110)?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1, 3, 5, and 15 (the common factors of 15 and 30)', true],
                    ['3 and 5 only', false],
                    ['1, 2, 3, and 5', false],
                    ['15 and 30 only', false],
                ],
                'solution' => "Step 1: Factors of 15 are 1, 3, 5, 15, and all of them also divide 30.\nAnswer: 1, 3, 5, and 15 (the common factors of 15 and 30)",
            ],
            [
                'name' => '[Board S3] Q22. Find all pairs of 2-digit prime numbers up to 100 that have the same digits reversed (other than 13 and 31, page 114, Q6).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(17, 71), (37, 73), and (79, 97)', true],
                    ['(19, 91) and (23, 32)', false],
                    ['(17, 71) and (29, 92)', false],
                    ['(11, 11) and (37, 73) only', false],
                ],
                'solution' => "Step 1: Solution [26]: 17 & 71, 37 & 73, 79 & 97.\nAnswer: (17, 71), (37, 73), and (79, 97)",
            ],
            [
                'name' => '[Board S3] Q23. Find the prime factorisation of 1000 × 81 without multiplying first (page 120, Q4(c)).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 × 2 × 2 × 3 × 3 × 3 × 3 × 5 × 5 × 5', true],
                    ['2 × 2 × 3 × 3 × 5 × 5', false],
                    ['10 × 10 × 10 × 9 × 9', false],
                    ['2 × 2 × 2 × 3 × 3 × 3 × 5 × 5 × 5', false],
                ],
                'solution' => "Step 1: 1000 = 2^3 × 5^3 and 81 = 3^4.\nAnswer: 2 × 2 × 2 × 3 × 3 × 3 × 3 × 5 × 5 × 5",
            ],
            [
                'name' => '[Board S3] Q24. Check if 8,560 is divisible by 10, 5, and 2 without performing long division (page 123–124).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, it is divisible by all three because it ends in 0 (divisible by 10; 0/5 → by 5; even → by 2)', true],
                    ['Divisible by 10 and 5 only, not 2', false],
                    ['Divisible by 2 only', false],
                    ['Not divisible by any of them', false],
                ],
                'solution' => "Step 1: Units digit is 0, so it is divisible by 10, 5, and 2.\nAnswer: Yes, it is divisible by all three because it ends in 0 (divisible by 10; 0/5 → by 5; even → by 2)",
            ],
            [
                'name' => '[Board S3] Q25. Change the last two digits of 8,560 so that the resulting number is a multiple of 8 (page 125).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8,552 (or 8,568, 8,576, 8,504 — since 552 ÷ 8 = 69)', true],
                    ['8,564 (564 is not divisible by 8)', false],
                    ['8,562', false],
                    ['8,550', false],
                ],
                'solution' => "Step 1: Solution [32] gives 8,552 (and 8,576); 552 ÷ 8 = 69.\nAnswer: 8,552 (or 8,568, 8,576, 8,504 — since 552 ÷ 8 = 69)",
            ],

            // Section C: 6 SA Questions (3 marks each)
            [
                'name' => '[Board S3] Q26. Find the prime factorisations of 320, 1,728, and 1,331.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['320 = 2^6×5; 1728 = 2^6×3^3; 1331 = 11^3', true],
                    ['320 = 2^5×5; 1728 = 2^5×3^3; 1331 = 11^3', false],
                    ['320 = 2^6×5; 1728 = 2^4×3^4; 1331 = 11^2×13', false],
                    ['320 = 64×5; 1728 = 12^3; 1331 = 11×121', false],
                ],
                'solution' => "Step 1: 320 = 64×5 = 2^6×5; 1728 = 64×27 = 2^6×3^3; 1331 = 11×11×11.\nAnswer: 320 = 2^6×5; 1728 = 2^6×3^3; 1331 = 11^3",
            ],
            [
                'name' => '[Board S3] Q27. Using prime factorisation, check if: (a) 30 and 45 are co-prime, and (b) 343 is divisible by 17 (page 122).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) No (30=2×3×5 and 45=3×3×5 share 3 and 5); (b) No (343=7×7×7 does not contain 17)', true],
                    ['(a) Yes; (b) Yes', false],
                    ['(a) No; (b) Yes', false],
                    ['(a) Yes; (b) No', false],
                ],
                'solution' => "Step 1: 30 and 45 share prime factors 3 and 5. 343 = 7^3 has no factor 17.\nAnswer: (a) No (30=2×3×5 and 45=3×3×5 share 3 and 5); (b) No (343=7×7×7 does not contain 17)",
            ],
            [
                'name' => '[Board S3] Q28. Check which of these pairs are co-prime: (a) 15 and 39, (b) 4 and 15, (c) 20 and 55 (page 115).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Only (b) 4 and 15 are co-prime; (15, 39) share 3 and (20, 55) share 5', true],
                    ['All three pairs are co-prime', false],
                    ['(a) and (c) are co-prime', false],
                    ['None of the three pairs are co-prime', false],
                ],
                'solution' => "Step 1: 4 = 2×2 and 15 = 3×5 share no prime factor.\nAnswer: Only (b) 4 and 15 are co-prime; (15, 39) share 3 and (20, 55) share 5",
            ],
            [
                'name' => '[Board S3] Q29. Explain Anshu\'s observation in the Idli-Vada game (page 116): when is the first common multiple of two numbers EQUAL to their product, and when is it LESS than their product? Give one example of each.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['When co-prime, first common multiple = product (e.g., 3, 5 → 15); when NOT co-prime, it is less than their product (e.g., 6, 15 → 30 < 90)', true],
                    ['It is always equal to their product', false],
                    ['It is always less than their product', false],
                    ['When co-prime, it is less than their product', false],
                ],
                'solution' => "Step 1: Co-prime numbers have no shared prime factors to cancel, so LCM = product.\nAnswer: When co-prime, first common multiple = product (e.g., 3, 5 → 15); when NOT co-prime, it is less than their product (e.g., 6, 15 → 30 < 90)",
            ],
            [
                'name' => '[Board S3] Q30. Explain why 30 = 2 × 3 × 5 gives the same value regardless of the order in which you multiply 2, 3, and 5 (using the 2×3×5 cuboid diagram on page 119).',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['The cuboid has dimensions 2 × 3 × 5 and contains 30 unit cubes however you orient or group its layers (commutativity and associativity of multiplication)', true],
                    ['Because 2 + 3 + 5 = 10', false],
                    ['Because 30 is a prime number', false],
                    ['Order actually changes 2×3×5 to 60', false],
                ],
                'solution' => "Step 1: Rotating the 2×3×5 block changes the order of multiplication without changing the 30 cubes inside.\nAnswer: The cuboid has dimensions 2 × 3 × 5 and contains 30 unit cubes however you orient or group its layers (commutativity and associativity of multiplication)",
            ],
            [
                'name' => '[Board S3] Q31. In the four-number boxes on page 127, explain how each number in {3, 8, 11, 24} is special compared to the other three.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3: smallest / only prime factor of 24 that is odd; 8: only cube (2^3); 11: only 2-digit prime; 24: largest / multiple of both 3 and 8', true],
                    ['All four numbers are prime', false],
                    ['All four numbers are even', false],
                    ['None of them has any special property', false],
                ],
                'solution' => "Step 1: Identify distinct properties (prime vs composite, cube, odd/even, multiple) for each of 3, 8, 11, 24.\nAnswer: 3: smallest / only prime factor of 24 that is odd; 8: only cube (2^3); 11: only 2-digit prime; 24: largest / multiple of both 3 and 8",
            ],

            // Section D: 4 LA Questions (5 marks each)
            [
                'name' => '[Board S3] Q32. Solve the Idli-Vada game for numbers 1 to 90 (multiples of 3 = "idli", 5 = "vada", both = "idli-vada") and for 1 to 900: state the counts of "idli" (including "idli-vada"), "vada" (including "idli-vada"), and "idli-vada".',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1 to 90: idli = 30, vada = 18, idli-vada = 6; 1 to 900: idli = 300, vada = 180, idli-vada = 60', true],
                    ['1 to 90: idli = 24, vada = 12, idli-vada = 6; 1 to 900: idli = 240, vada = 120, idli-vada = 60', false],
                    ['1 to 90: idli = 30, vada = 18, idli-vada = 9; 1 to 900: idli = 300, vada = 180, idli-vada = 90', false],
                    ['1 to 90: idli = 18, vada = 30, idli-vada = 6', false],
                ],
                'solution' => "Step 1: 90÷3=30, 90÷5=18, 90÷15=6.\nStep 2: Multiply by 10 for 1 to 900: 300, 180, 60.\nAnswer: 1 to 90: idli = 30, vada = 18, idli-vada = 6; 1 to 900: idli = 300, vada = 180, idli-vada = 60",
            ],
            [
                'name' => '[Board S3] Q33. Find the prime factorisation of: 64, 104, 105, 243, and 729.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['64 = 2^6; 104 = 2^3×13; 105 = 3×5×7; 243 = 3^5; 729 = 3^6', true],
                    ['64 = 2^5; 104 = 2^2×26; 105 = 5×21; 243 = 3^4; 729 = 3^5', false],
                    ['64 = 2^6; 104 = 2^4×13; 105 = 3×5×7; 243 = 3^5; 729 = 3^6', false],
                    ['64 = 4^3; 104 = 8×13; 729 = 9^3', false],
                ],
                'solution' => "Step 1: Factorise completely into primes as in Solution [29].\nAnswer: 64 = 2^6; 104 = 2^3×13; 105 = 3×5×7; 243 = 3^5; 729 = 3^6",
            ],
            [
                'name' => '[Board S3] Q34. Solve the prime puzzle on page 128 (left: Row products 63, 27, 190; Column products 45, 42, 171) by finding all 9 prime numbers in the 3×3 grid.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Row 1: (3, 7, 3 → 63); Row 2: (3, 3, 3 → 27); Row 3: (5, 2, 19 → 190), giving columns 3×3×5=45, 7×3×2=42, 3×3×19=171', true],
                    ['Row 1: (7, 3, 3), Row 2: (3, 3, 3), Row 3: (2, 5, 19)', false],
                    ['Row 1: (9, 7, 1), Row 2: (3, 3, 3), Row 3: (5, 2, 19)', false],
                    ['Row 1: (3, 7, 3), Row 2: (3, 3, 3), Row 3: (5, 19, 2)', false],
                ],
                'solution' => "Step 1: Row 2 = 27 = 3×3×3. Row 3 = 190 = 2×5×19. Col 1 = 45 = 3×3×5 → Row 3 Col 1 = 5, Row 1 Col 1 = 3. Col 2 = 42 = 7×3×2 → Row 1 Col 2 = 7, Row 3 Col 2 = 2.\nAnswer: Row 1: (3, 7, 3 → 63); Row 2: (3, 3, 3 → 27); Row 3: (5, 2, 19 → 190), giving columns 3×3×5=45, 7×3×2=42, 3×3×19=171",
            ],
            [
                'name' => '[Board S3] Q35. Explain why checking divisibility by 4 uses the last 2 digits and checking divisibility by 8 uses the last 3 digits, and test 8,536 for divisibility by both 4 and 8.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Because 100 is divisible by 4 (only last 2 digits matter) and 1,000 is divisible by 8 (only last 3 digits matter); 8,536 is divisible by both 4 (36÷4=9) and 8 (536÷8=67)', true],
                    ['8,536 is divisible by 4 but NOT by 8', false],
                    ['8,536 is divisible by 8 but NOT by 4', false],
                    ['100 is divisible by 8 and 1,000 is not', false],
                ],
                'solution' => "Step 1: 100 = 4×25 and 1000 = 8×125.\nStep 2: 36÷4 = 9 and 536÷8 = 67, so 8,536 is divisible by both 4 and 8.\nAnswer: Because 100 is divisible by 4 (only last 2 digits matter) and 1,000 is divisible by 8 (only last 3 digits matter); 8,536 is divisible by both 4 (36÷4=9) and 8 (536÷8=67)",
            ],

            // Section E: 3 Case Study-Based Questions (4 marks each)
            [
                'name' => "[Board S3] Q36. Case Study 1 — Finding 360 and 2,520 (Page 111):\nA teacher asks for the smallest number divisible by: (1) all numbers 1 to 10 except 7, and (2) all numbers 1 to 10.\n(i) What are those two smallest numbers?\n(ii) Why is the second number equal to 7 times the first?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 360 and 2,520; (ii) Because 7 is a prime number that does not divide 360, so 360 must be multiplied by 7', true],
                    ['(i) 180 and 1,260; (ii) Because 7 is composite', false],
                    ['(i) 360 and 3,600; (ii) Because 10 × 360 = 3,600', false],
                    ['(i) 720 and 2,520; (ii) Because 7 divides 720', false],
                ],
                'solution' => "Step 1: 360 = 2^3 × 3^2 × 5 (contains no 7). Multiplying by prime 7 gives 2,520.\nAnswer: (i) 360 and 2,520; (ii) Because 7 is a prime number that does not divide 360, so 360 must be multiplied by 7",
            ],
            [
                'name' => "[Board S3] Q37. Case Study 2 — Checking Divisibility by Prime Factorisation (Page 121–122):\nWithout long division, a student tests whether 168 is divisible by 12, and whether 42 is divisible by 12, using 168 = 2×2×2×3×7, 42 = 2×3×7, and 12 = 2×2×3.\n(i) Why is 168 divisible by 12?\n(ii) Why is 42 NOT divisible by 12 even though both 2 and 3 divide 42?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 12 = 2×2×3 is completely included in 168 (168 = 12×14); (ii) 12 requires two 2s, whereas 42 has only one 2', true],
                    ['(i) Because 168 ends in 8; (ii) Because 42 has no factor 3', false],
                    ['(i) 168 is not divisible by 12; (ii) 42 is divisible by 12', false],
                    ['(ii) Because 7 does not divide 12', false],
                ],
                'solution' => "Step 1: Inclusion of prime factorisation (with multiplicity) determines divisibility.\nAnswer: (i) 12 = 2×2×3 is completely included in 168 (168 = 12×14); (ii) 12 requires two 2s, whereas 42 has only one 2",
            ],
            [
                'name' => "[Board S3] Q38. Case Study 3 — Remainders by 10, 5, and 2 (Page 126, Q4):\nA student tests numbers 78, 572, 980, and 1,111 for remainders when divided by 10, 5, and 2.\n(i) Which of these four numbers leaves remainder 0 for all three divisors (10, 5, and 2)?\n(ii) What remainders does 1,111 leave when divided by 10, 5, and 2?",
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(i) 980; (ii) Remainder 1 for 10, remainder 1 for 5, and remainder 1 for 2', true],
                    ['(i) 572; (ii) Remainder 1, 0, 1', false],
                    ['(i) 980; (ii) Remainder 1, 2, 0', false],
                    ['(i) 78; (ii) Remainder 1, 1, 1', false],
                ],
                'solution' => "Step 1: 980 ends in 0 → divisible by 10, 5, 2 (rem 0).\nStep 2: 1111 = 111×10+1 = 222×5+1 = 555×2+1.\nAnswer: (i) 980; (ii) Remainder 1 for 10, remainder 1 for 5, and remainder 1 for 2",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Prime Time, Board Set-3',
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
