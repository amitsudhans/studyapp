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

class Class7MathsPart2Chapter3FindingCommonGroundBoardSet1Seeder extends Seeder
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
            ['name' => 'Class 7', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]);
        $chapter = Chapter::firstOrCreate(
            ['name' => 'Part II - Chapter 3: Finding Common Ground', 'subject_id' => $subject->id, 'standard_id' => $standard->id],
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
                'name' => '[Board S1] Q1. What is the Highest Common Factor (HCF) of 12 and 16?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['8', false],
                    ['48', false],
                ],
                'solution' => "Step 1: List the factors of 12: 1, 2, 3, 4, 6, 12.\nStep 2: List the factors of 16: 1, 2, 4, 8, 16.\nStep 3: The common factors are 1, 2, and 4, so the highest common factor is 4.\nAnswer: 4",
            ],
            [
                'name' => '[Board S1] Q2. What is the prime factorisation of 90?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 × 3 × 3 × 5', true],
                    ['2 × 3 × 15', false],
                    ['9 × 10', false],
                    ['2 × 2 × 3 × 5', false],
                ],
                'solution' => "Step 1: Break 90 into prime factors: 90 = 9 × 10 = (3 × 3) × (2 × 5).\nStep 2: Write in prime factorised form: 2 × 3 × 3 × 5.\nAnswer: 2 × 3 × 3 × 5",
            ],
            [
                'name' => '[Board S1] Q3. Find the HCF of 45 and 75.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['5', false],
                    ['3', false],
                    ['225', false],
                ],
                'solution' => "Step 1: Prime factorise: 45 = 3 × 3 × 5 and 75 = 3 × 5 × 5.\nStep 2: Common prime factors (minimum occurrences): one 3 and one 5.\nStep 3: HCF = 3 × 5 = 15.\nAnswer: 15",
            ],
            [
                'name' => '[Board S1] Q4. What is the Lowest Common Multiple (LCM) of 6 and 8?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24', true],
                    ['48', false],
                    ['12', false],
                    ['2', false],
                ],
                'solution' => "Step 1: Multiples of 6: 6, 12, 18, 24, ...\nStep 2: Multiples of 8: 8, 16, 24, 32, ...\nStep 3: The smallest common multiple is 24.\nAnswer: 24",
            ],
            [
                'name' => '[Board S1] Q5. What is the HCF of two consecutive numbers (e.g., 14 and 15)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['0', false],
                    ['Their product', false],
                ],
                'solution' => "Step 1: Two consecutive integers share no common factor greater than 1.\nStep 2: Therefore, their HCF is always 1 (they are always co-prime).\nAnswer: 1",
            ],
            [
                'name' => '[Board S1] Q6. What is the HCF of two consecutive even numbers (e.g., 12 and 14)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['6', false],
                ],
                'solution' => "Step 1: Every even number is divisible by 2, so 2 is a common factor.\nStep 2: Two consecutive even numbers differ by 2, so no number larger than 2 can divide both.\nStep 3: Hence, their HCF is always 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S1] Q7. Find the LCM of 14 and 35.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70', true],
                    ['490', false],
                    ['7', false],
                    ['35', false],
                ],
                'solution' => "Step 1: Prime factorise: 14 = 2 × 7 and 35 = 5 × 7.\nStep 2: Take the maximum occurrences of each prime: 2 × 5 × 7 = 70.\nAnswer: 70",
            ],
            [
                'name' => '[Board S1] Q8. For any positive integer n, what is the HCF of n and 5n?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['n', true],
                    ['5', false],
                    ['5n', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Since n is a factor of 5n, the highest common factor of n and 5n is n itself.\nAnswer: n",
            ],
            [
                'name' => '[Board S1] Q9. If two numbers are co-prime, their HCF is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['0', false],
                    ['Their product', false],
                    ['The smaller number', false],
                ],
                'solution' => "Step 1: Co-prime numbers have no common prime factors, so 1 is their only common factor.\nAnswer: 1",
            ],
            [
                'name' => '[Board S1] Q10. Find the HCF of 96 and 275.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['5', false],
                    ['11', false],
                    ['3', false],
                ],
                'solution' => "Step 1: 96 = 2 × 2 × 2 × 2 × 2 × 3 and 275 = 5 × 5 × 11.\nStep 2: They have no common prime factors, so their HCF is 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S1] Q11. What is the LCM of two different prime numbers m and n?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['m × n (greater than both m and n)', true],
                    ['m + n', false],
                    ['1', false],
                    ['Less than m × n', false],
                ],
                'solution' => "Step 1: Since m and n are distinct primes, they have no common prime factors.\nStep 2: Their LCM is their product m × n, which is greater than both m and n.\nAnswer: m × n (greater than both m and n)",
            ],
            [
                'name' => '[Board S1] Q12. Which of the following is a counterexample to Anshu’s conjecture: “The larger a number is, the longer its prime factorisation will be”?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['121 = 11 × 11 (2 primes) vs 96 = 2 × 2 × 2 × 2 × 2 × 3 (6 primes)', true],
                    ['12 = 2 × 2 × 3 vs 6 = 2 × 3', false],
                    ['30 = 2 × 3 × 5 vs 15 = 3 × 5', false],
                    ['100 = 2 × 2 × 5 × 5 vs 10 = 2 × 5', false],
                ],
                'solution' => "Step 1: 121 is larger than 96, yet 121 = 11 × 11 has only 2 prime factors whereas 96 = 2 × 2 × 2 × 2 × 2 × 3 has 6 prime factors.\nStep 2: Thus 121 vs 96 disproves Anshu's conjecture.\nAnswer: 121 = 11 × 11 (2 primes) vs 96 = 2 × 2 × 2 × 2 × 2 × 3 (6 primes)",
            ],
            [
                'name' => '[Board S1] Q13. In the ‘Idli-Vada’ game, ‘idli’ is called on multiples of 4 and ‘vada’ on multiples of 6. What is the first number for which ‘idli-vada’ is called out?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['24', false],
                    ['2', false],
                    ['10', false],
                ],
                'solution' => "Step 1: ‘Idli-vada’ is called on common multiples of 4 and 6.\nStep 2: The first common multiple is LCM(4, 6) = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S1] Q14. Find the HCF of 300 and 800.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100', true],
                    ['2400', false],
                    ['50', false],
                    ['10', false],
                ],
                'solution' => "Step 1: Divide both by 100 to get 3 and 8, which are co-prime.\nStep 2: Hence, HCF(300, 800) = 100.\nAnswer: 100",
            ],
            [
                'name' => '[Board S1] Q15. If the HCF of two numbers is doubled when both numbers are doubled, what is the new HCF if the original HCF of 270 and 50 is 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['20', true],
                    ['10', false],
                    ['40', false],
                    ['5', false],
                ],
                'solution' => "Step 1: Doubling 270 and 50 gives 540 and 100, adding one factor of 2 to both prime factorisations.\nStep 2: Therefore, the HCF doubles from 10 to 2 × 10 = 20.\nAnswer: 20",
            ],
            [
                'name' => '[Board S1] Q16. What is the smallest number that is a multiple of 1, 2, 3, 4, 5, 6, 8, 9, and 10?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['360', true],
                    ['180', false],
                    ['720', false],
                    ['90', false],
                ],
                'solution' => "Step 1: Find the LCM of 1, 2, 3, 4, 5, 6, 8, 9, 10.\nStep 2: Highest powers of primes present: 2³ = 8, 3² = 9, and 5.\nStep 3: LCM = 8 × 9 × 5 = 360.\nAnswer: 360",
            ],
            [
                'name' => '[Board S1] Q17. Find the HCF of 10 × 38 and 10 × 21.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['20', false],
                    ['30', false],
                    ['210', false],
                ],
                'solution' => "Step 1: Check whether 38 and 21 have any common factors: 38 = 2 × 19 and 21 = 3 × 7 (co-prime).\nStep 2: Since 38 and 21 are co-prime, HCF(10 × 38, 10 × 21) = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S1] Q18. Find the largest number that perfectly divides both 306 and 36.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['18', true],
                    ['36', false],
                    ['612', false],
                    ['3', false],
                ],
                'solution' => "Step 1: 306 = 2 × 3 × 3 × 17 and 36 = 2 × 2 × 3 × 3.\nStep 2: Common primes (minimum powers): 2 × 3 × 3 = 18.\nAnswer: 18",
            ],
            [
                'name' => '[Board S1] Q19. Assertion (A): For two numbers 105 and 95, HCF × LCM = 105 × 95. Reason (R): For any two positive integers, HCF × LCM equals the product of the two numbers.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Both A and R are true.\nStep 2: R states the fundamental identity for two numbers (HCF × LCM = Product) that directly explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S1] Q20. Assertion (A): The prime factorisation of 12 is 2 × 6. Reason (R): Every factor in a prime factorisation must be a prime number.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: Check Reason (R): By definition, prime factorisation uses only prime numbers, so R is true.\nStep 2: Check Assertion (A): 6 is composite (2 × 3), not prime, so 2 × 6 is NOT a prime factorisation. A is false.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S1] Q21. List all the factors of 105 using its prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1, 3, 5, 7, 15, 21, 35, 105', true],
                    ['1, 3, 5, 7, 15, 35, 105', false],
                    ['3, 5, 7, 15, 21, 35', false],
                    ['1, 3, 5, 7, 21, 45, 105', false],
                ],
                'solution' => "Step 1: Prime factorisation of 105 = 3 × 5 × 7.\nStep 2: Form all subparts: 1; single primes (3, 5, 7); pairs (3×5=15, 3×7=21, 5×7=35); all three (105).\nStep 3: All 8 factors are 1, 3, 5, 7, 15, 21, 35, 105.\nAnswer: 1, 3, 5, 7, 15, 21, 35, 105",
            ],
            [
                'name' => '[Board S1] Q22. Find the HCF and LCM of 30 and 72 using prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['HCF = 6 and LCM = 360', true],
                    ['HCF = 12 and LCM = 180', false],
                    ['HCF = 6 and LCM = 180', false],
                    ['HCF = 3 and LCM = 360', false],
                ],
                'solution' => "Step 1: 30 = 2 × 3 × 5 and 72 = 2 × 2 × 2 × 3 × 3.\nStep 2: HCF = 2 × 3 = 6.\nStep 3: LCM = 2 × 2 × 2 × 3 × 3 × 5 = 360.\nAnswer: HCF = 6 and LCM = 360",
            ],
            [
                'name' => '[Board S1] Q23. In the ‘Jump Jackpot’ game, find the longest jump size (starting from 0) to land on both numbers: (a) 14 and 30; (b) 28 and 42.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 2 and (b) 14', true],
                    ['(a) 14 and (b) 7', false],
                    ['(a) 2 and (b) 7', false],
                    ['(a) 4 and (b) 14', false],
                ],
                'solution' => "Step 1: The longest jump size is the HCF of the two numbers.\nStep 2: (a) HCF(14, 30) = 2. (b) HCF(28, 42) = 14.\nAnswer: (a) 2 and (b) 14",
            ],
            [
                'name' => '[Board S1] Q24. Find two numbers whose HCF is 1 and LCM is 66.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['6 and 11 (or 2 and 33, 3 and 22, 1 and 66)', true],
                    ['6 and 12', false],
                    ['11 and 22', false],
                    ['2 and 3', false],
                ],
                'solution' => "Step 1: 66 = 2 × 3 × 11. Choose two co-prime factors whose product is 66.\nStep 2: For example, 6 and 11 have HCF(6, 11) = 1 and LCM(6, 11) = 66.\nAnswer: 6 and 11 (or 2 and 33, 3 and 22, 1 and 66)",
            ],
            [
                'name' => '[Board S1] Q25. Consider 72 = 6 × 12 and 144 = 8 × 18. Can one say 72 and 144 have no common factor other than 1? Why not?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['No, because 6, 12, 8, 18 are composite numbers, not primes; their actual HCF is 72', true],
                    ['Yes, because 6, 12 and 8, 18 are all different', false],
                    ['No, because their HCF is 2 only', false],
                    ['Yes, because 72 and 144 are co-prime', false],
                ],
                'solution' => "Step 1: 6, 12, 8, and 18 are composite numbers that share prime factors 2 and 3.\nStep 2: In prime factorisation, 72 = 2³ × 3² and 144 = 2⁴ × 3², so their HCF is 72.\nAnswer: No, because 6, 12, 8, 18 are composite numbers, not primes; their actual HCF is 72",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S1] Q26. Find the common factors and the HCF of: (a) 112 and 84; (b) 370 and 592.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Common factors: 1, 2, 4, 7, 14, 28; HCF = 28; (b) Common factors: 1, 2, 37, 74; HCF = 74', true],
                    ['(a) HCF = 14; (b) HCF = 37', false],
                    ['(a) HCF = 28; (b) HCF = 2', false],
                    ['(a) HCF = 7; (b) HCF = 74', false],
                ],
                'solution' => "Step 1: (a) 112 = 2⁴ × 7 and 84 = 2² × 3 × 7. Common subparts give 1, 2, 4, 7, 14, 28; HCF = 28.\nStep 2: (b) 370 = 2 × 5 × 37 and 592 = 2⁴ × 37. Common subparts give 1, 2, 37, 74; HCF = 74.\nAnswer: (a) Common factors: 1, 2, 4, 7, 14, 28; HCF = 28; (b) Common factors: 1, 2, 37, 74; HCF = 74",
            ],
            [
                'name' => '[Board S1] Q27. Find the HCF of 42, 75, and 24 using prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['3', true],
                    ['6', false],
                    ['1', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 42 = 2 × 3 × 7; 75 = 3 × 5 × 5; 24 = 2 × 2 × 2 × 3.\nStep 2: The only prime factor common to all three numbers is 3 (occurring once in each).\nStep 3: Hence, HCF(42, 75, 24) = 3.\nAnswer: 3",
            ],
            [
                'name' => '[Board S1] Q28. Find the LCM of 105, 195, and 65 using prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1365', true],
                    ['195', false],
                    ['455', false],
                    ['2730', false],
                ],
                'solution' => "Step 1: 105 = 3 × 5 × 7; 195 = 3 × 5 × 13; 65 = 5 × 13.\nStep 2: Collect the maximum power of each prime: 3, 5, 7, 13.\nStep 3: LCM = 3 × 5 × 7 × 13 = 1365.\nAnswer: 1365",
            ],
            [
                'name' => '[Board S1] Q29. Check whether 5 × 7 × 11 × 11 is a multiple or a factor of 5 × 7 × 7 × 11 × 2. Give reasons.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Neither a multiple nor a factor: the first has two 11s (absent in the second), while the second has two 7s and a 2 (absent in the first)', true],
                    ['It is a multiple of the second number', false],
                    ['It is a factor of the second number', false],
                    ['It is both a factor and a multiple', false],
                ],
                'solution' => "Step 1: For A = 5 × 7 × 11 × 11 to be a multiple of B = 5 × 7 × 7 × 11 × 2, A would need to contain two 7s and a 2, which it does not.\nStep 2: For A to be a factor of B, B would need to contain two 11s, which it does not.\nStep 3: Therefore, A is neither a multiple nor a factor of B.\nAnswer: Neither a multiple nor a factor: the first has two 11s (absent in the second), while the second has two 7s and a 2 (absent in the first)",
            ],
            [
                'name' => '[Board S1] Q30. A box has dimensions 12 cm × 18 cm × 36 cm. Which of the following cube sizes can be packed inside without leaving gaps: 9 cm, 6 cm, 4 cm, 3 cm, 2 cm?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['6 cm, 3 cm, and 2 cm', true],
                    ['9 cm, 6 cm, and 3 cm', false],
                    ['4 cm, 3 cm, and 2 cm', false],
                    ['Only 6 cm', false],
                ],
                'solution' => "Step 1: A cube of side s packs without gaps if and only if s is a common factor of 12, 18, and 36.\nStep 2: HCF(12, 18, 36) = 6, so the common factors are 1, 2, 3, and 6.\nStep 3: Among the choices, 6 cm, 3 cm, and 2 cm work (9 does not divide 12; 4 does not divide 18).\nAnswer: 6 cm, 3 cm, and 2 cm",
            ],
            [
                'name' => '[Board S1] Q31. Find the HCF and LCM of 222 and 370, and verify that HCF × LCM = 222 × 370.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['HCF = 74, LCM = 1110; 74 × 1110 = 82140 = 222 × 370', true],
                    ['HCF = 37, LCM = 2220; 37 × 2220 = 82140', false],
                    ['HCF = 74, LCM = 2220; product = 164280', false],
                    ['HCF = 2, LCM = 1110; product = 2220', false],
                ],
                'solution' => "Step 1: 222 = 2 × 3 × 37 and 370 = 2 × 5 × 37.\nStep 2: HCF = 2 × 37 = 74.\nStep 3: LCM = 2 × 3 × 5 × 37 = 1110.\nStep 4: Verify: 74 × 1110 = 82140 and 222 × 370 = 82140.\nAnswer: HCF = 74, LCM = 1110; 74 × 1110 = 82140 = 222 × 370",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S1] Q32. A cowherd took his cows to graze. At a crossing with 3 gates, an equal number of cows passed through each gate. At a second crossing with 5 gates, an equal number passed through each gate; and at a third crossing with 7 gates, an equal number passed through each gate. If he had fewer than 200 cows, how many cows did he have?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['105 cows', true],
                    ['210 cows', false],
                    ['35 cows', false],
                    ['150 cows', false],
                ],
                'solution' => "Step 1: The number of cows must be divisible by 3, 5, and 7, so it is a common multiple of 3, 5, and 7.\nStep 2: Since 3, 5, and 7 are distinct primes, LCM(3, 5, 7) = 3 × 5 × 7 = 105.\nStep 3: The multiples of 105 are 105, 210, 315, ...\nStep 4: Since the cowherd had fewer than 200 cows, he had 105 cows.\nAnswer: 105 cows",
            ],
            [
                'name' => '[Board S1] Q33. Find the smallest number that is divisible by 3, 4, 5, and 7, and leaves a remainder of 10 when divided by 11.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['2100', true],
                    ['420', false],
                    ['840', false],
                    ['1260', false],
                ],
                'solution' => "Step 1: Find LCM(3, 4, 5, 7) = 3 × 4 × 5 × 7 = 420.\nStep 2: Any number divisible by 3, 4, 5, and 7 must be a multiple of 420: 420, 840, 1260, 1680, 2100, ...\nStep 3: Divide each by 11: 420 ÷ 11 gives remainder 2; 840 ÷ 11 gives 4; 1260 ÷ 11 gives 6; 1680 ÷ 11 gives 8; 2100 ÷ 11 = 190 remainder 10.\nStep 4: Therefore, the smallest such number is 2100.\nAnswer: 2100",
            ],
            [
                'name' => '[Board S1] Q34. Solve the problem posed by Mahaviracharya (850 CE): Add together 8/15 + 1/20 + 7/36 + 11/63 + 1/21 efficiently using the LCM of the denominators.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1 (with LCM = 1260)', true],
                    ['11/12 (with LCM = 1260)', false],
                    ['2 (with LCM = 630)', false],
                    ['13/15 (with LCM = 1260)', false],
                ],
                'solution' => "Step 1: Prime factorise the denominators: 15 = 3×5, 20 = 2²×5, 36 = 2²×3², 63 = 3²×7, 21 = 3×7.\nStep 2: LCM = 2² × 3² × 5 × 7 = 1260.\nStep 3: Convert each fraction: 8/15 = 672/1260, 1/20 = 63/1260, 7/36 = 245/1260, 11/63 = 220/1260, 1/21 = 60/1260.\nStep 4: Add numerators: 672 + 63 + 245 + 220 + 60 = 1260.\nStep 5: Sum = 1260/1260 = 1.\nAnswer: 1 (with LCM = 1260)",
            ],
            [
                'name' => '[Board S1] Q35. A dog is chasing a rabbit that has a head start of 150 feet. The dog jumps 9 feet every time the rabbit jumps 7 feet. In how many leaps does the dog catch up with the rabbit?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['75 leaps', true],
                    ['50 leaps', false],
                    ['150 leaps', false],
                    ['25 leaps', false],
                ],
                'solution' => "Step 1: In each leap, the dog covers 9 feet and the rabbit covers 7 feet.\nStep 2: Distance gained by the dog per leap = 9 – 7 = 2 feet.\nStep 3: To cover the 150-foot head start, number of leaps = 150 ÷ 2 = 75 leaps.\nAnswer: 75 leaps",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S1] Q36. Case Study (Floor Tiling): Sameeksha’s room is 12 ft by 16 ft. She wants to cover it with identical square tiles of whole-number side length using as few tiles as possible. (a) What size tile should she buy? (b) How many tiles of this size should she purchase?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 4 ft × 4 ft tiles; (b) 12 tiles', true],
                    ['(a) 2 ft × 2 ft tiles; (b) 48 tiles', false],
                    ['(a) 4 ft × 4 ft tiles; (b) 16 tiles', false],
                    ['(a) 1 ft × 1 ft tiles; (b) 192 tiles', false],
                ],
                'solution' => "Step 1: (a) The side length must be HCF(12, 16) = 4 ft.\nStep 2: (b) Along 12 ft, she needs 12 ÷ 4 = 3 tiles; along 16 ft, she needs 16 ÷ 4 = 4 tiles.\nStep 3: Total tiles = 3 × 4 = 12 tiles.\nAnswer: (a) 4 ft × 4 ft tiles; (b) 12 tiles",
            ],
            [
                'name' => '[Board S1] Q37. Case Study (Rice Packing): Lekhana buys 84 kg of rice from one farm and 108 kg from another. She wants to pack each farm’s rice separately into equal-weight whole-kg bags, using as few bags as possible. (a) What should be the weight of each bag? (b) How many total bags will she need?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 12 kg per bag; (b) 16 bags (7 + 9)', true],
                    ['(a) 6 kg per bag; (b) 32 bags', false],
                    ['(a) 12 kg per bag; (b) 12 bags', false],
                    ['(a) 24 kg per bag; (b) 8 bags', false],
                ],
                'solution' => "Step 1: (a) HCF(84, 108) = 12 kg per bag.\nStep 2: (b) Bags for 84 kg = 84 ÷ 12 = 7; bags for 108 kg = 108 ÷ 12 = 9.\nStep 3: Total bags = 7 + 9 = 16 bags.\nAnswer: (a) 12 kg per bag; (b) 16 bags (7 + 9)",
            ],
            [
                'name' => '[Board S1] Q38. Case Study (Free Gajak Day): A sweet shop gives free gajak every Monday (every 7 days). Today is Monday, and Kabamai visits the shop once every 10 days. (a) After how many days will she next get free gajak? (b) How many visits will she have made by then (including that day)?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 70 days; (b) 7 visits', true],
                    ['(a) 17 days; (b) 10 visits', false],
                    ['(a) 70 days; (b) 10 visits', false],
                    ['(a) 35 days; (b) 5 visits', false],
                ],
                'solution' => "Step 1: (a) We need the LCM of 7 and 10. Since 7 and 10 are co-prime, LCM(7, 10) = 7 × 10 = 70 days.\nStep 2: (b) Since she visits once every 10 days, in 70 days she makes 70 ÷ 10 = 7 visits.\nAnswer: (a) 70 days; (b) 7 visits",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Finding Common Ground, Board Set-1',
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
