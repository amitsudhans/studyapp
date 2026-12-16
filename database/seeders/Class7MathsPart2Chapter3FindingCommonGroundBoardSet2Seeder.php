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

class Class7MathsPart2Chapter3FindingCommonGroundBoardSet2Seeder extends Seeder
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
                'name' => '[Board S2] Q1. What is the prime factorisation of 105?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 × 5 × 7', true],
                    ['3 × 35', false],
                    ['5 × 21', false],
                    ['1 × 3 × 5 × 7', false],
                ],
                'solution' => "Step 1: Divide 105 by 3: 105 ÷ 3 = 35.\nStep 2: Divide 35 by 5: 35 ÷ 5 = 7 (prime).\nStep 3: 105 = 3 × 5 × 7.\nAnswer: 3 × 5 × 7",
            ],
            [
                'name' => '[Board S2] Q2. Find the HCF of 24 and 180.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['6', false],
                    ['24', false],
                    ['360', false],
                ],
                'solution' => "Step 1: 24 = 2³ × 3 and 180 = 2² × 3² × 5.\nStep 2: Common primes: 2² × 3 = 4 × 3 = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S2] Q3. What is the LCM of 36 and 54?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['108', true],
                    ['18', false],
                    ['216', false],
                    ['1944', false],
                ],
                'solution' => "Step 1: 36 = 2² × 3² and 54 = 2 × 3³.\nStep 2: Maximum powers: 2² × 3³ = 4 × 27 = 108.\nAnswer: 108",
            ],
            [
                'name' => '[Board S2] Q4. What is the HCF of two consecutive odd numbers (e.g., 13 and 15)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['2', false],
                    ['3', false],
                    ['15', false],
                ],
                'solution' => "Step 1: Two consecutive odd numbers differ by 2, and neither is divisible by 2.\nStep 2: Hence their only common factor is 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S2] Q5. Find the HCF of 81 and 243.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['81', true],
                    ['27', false],
                    ['9', false],
                    ['243', false],
                ],
                'solution' => "Step 1: Notice 243 = 81 × 3, so 81 is a factor of 243.\nStep 2: When one number is a factor of the other, the smaller number (81) is the HCF.\nAnswer: 81",
            ],
            [
                'name' => '[Board S2] Q6. What is the LCM of 3 and 24?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24', true],
                    ['3', false],
                    ['72', false],
                    ['12', false],
                ],
                'solution' => "Step 1: Since 24 is a multiple of 3, the LCM of 3 and 24 is 24.\nAnswer: 24",
            ],
            [
                'name' => '[Board S2] Q7. Find the HCF of 50 and 60.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['5', false],
                    ['300', false],
                    ['2', false],
                ],
                'solution' => "Step 1: 50 = 10 × 5 and 60 = 10 × 6.\nStep 2: Since 5 and 6 are co-prime, HCF = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S2] Q8. How many factors does 225 have?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['9', true],
                    ['8', false],
                    ['6', false],
                    ['12', false],
                ],
                'solution' => "Step 1: 225 = 3² × 5².\nStep 2: Factors are 1, 3, 5, 9, 15, 25, 45, 75, 225 (9 factors).\nAnswer: 9",
            ],
            [
                'name' => '[Board S2] Q9. If 840 = 2 × 2 × 2 × 3 × 5 × 7, what must 28 (= 2 × 2 × 7) be multiplied by to get 840?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['30', true],
                    ['15', false],
                    ['20', false],
                    ['42', false],
                ],
                'solution' => "Step 1: Remaining prime factors are 2 × 3 × 5 = 30.\nStep 2: 28 × 30 = 840.\nAnswer: 30",
            ],
            [
                'name' => '[Board S2] Q10. Find the LCM of 96 and 360.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1440', true],
                    ['24', false],
                    ['720', false],
                    ['360', false],
                ],
                'solution' => "Step 1: 96 = 2⁵ × 3 and 360 = 2³ × 3² × 5.\nStep 2: LCM = 2⁵ × 3² × 5 = 32 × 9 × 5 = 1440.\nAnswer: 1440",
            ],
            [
                'name' => '[Board S2] Q11. What is the HCF of 400 and 2500?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['100', true],
                    ['200', false],
                    ['400', false],
                    ['50', false],
                ],
                'solution' => "Step 1: Divide both by 100 to get 4 and 25, which are co-prime.\nStep 2: Therefore, HCF(400, 2500) = 100.\nAnswer: 100",
            ],
            [
                'name' => '[Board S2] Q12. In mathematics, a statement or claim made without proof or verification is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Conjecture', true],
                    ['Factor', false],
                    ['Multiple', false],
                    ['Prime', false],
                ],
                'solution' => "Step 1: Unproven claims or patterns observed in mathematics are called conjectures.\nAnswer: Conjecture",
            ],
            [
                'name' => '[Board S2] Q13. Find the HCF of 5 × 13 and 5 × 20.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['65', false],
                    ['100', false],
                    ['1', false],
                ],
                'solution' => "Step 1: Since 13 and 20 have no common factor other than 1, HCF(5 × 13, 5 × 20) = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S2] Q14. What is the LCM of two consecutive numbers (e.g., 8 and 9)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Their product (72)', true],
                    ['1', false],
                    ['Half their product (36)', false],
                    ['Their sum (17)', false],
                ],
                'solution' => "Step 1: Consecutive numbers are always co-prime (HCF = 1), so their LCM equals their product.\nAnswer: Their product (72)",
            ],
            [
                'name' => '[Board S2] Q15. Find the HCF of 77 and 725.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['7', false],
                    ['11', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 77 = 7 × 11 and 725 = 5 × 5 × 29.\nStep 2: No common prime factors ⇒ HCF = 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S2] Q16. If HCF(a, b) = 15 and LCM(a, b) = 315, what is the product a × b?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['4725', true],
                    ['330', false],
                    ['21', false],
                    ['4500', false],
                ],
                'solution' => "Step 1: Product a × b = HCF × LCM = 15 × 315 = 4725.\nAnswer: 4725",
            ],
            [
                'name' => '[Board S2] Q17. Find the LCM of 630 and 770.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6930', true],
                    ['70', false],
                    ['6300', false],
                    ['3465', false],
                ],
                'solution' => "Step 1: Divide both by 10 to get 63 and 77, then by 7 to get 9 and 11 (co-prime).\nStep 2: LCM = 10 × 7 × 9 × 11 = 6930.\nAnswer: 6930",
            ],
            [
                'name' => '[Board S2] Q18. What is the prime factorisation of 1200?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 × 2 × 2 × 2 × 3 × 5 × 5', true],
                    ['2 × 2 × 2 × 3 × 5 × 5', false],
                    ['2 × 2 × 2 × 2 × 3 × 5', false],
                    ['4 × 4 × 3 × 25', false],
                ],
                'solution' => "Step 1: 1200 = 12 × 100 = (2² × 3) × (2² × 5²) = 2⁴ × 3 × 5².\nAnswer: 2 × 2 × 2 × 2 × 3 × 5 × 5",
            ],
            [
                'name' => '[Board S2] Q19. Assertion (A): The LCM of two numbers is never less than either of the two numbers. Reason (R): A multiple of a positive number is always greater than or equal to the number itself.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Since the LCM is a common positive multiple of both numbers, it must be ≥ each number. Both A and R are true, and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S2] Q20. Assertion (A): The property HCF × LCM = Product of the numbers always holds for 3 numbers as well. Reason (R): For 2, 4, and 6, HCF = 2 and LCM = 12.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: Check Reason (R): HCF(2, 4, 6) = 2 and LCM(2, 4, 6) = 12, so R is true.\nStep 2: Notice HCF × LCM = 2 × 12 = 24, whereas 2 × 4 × 6 = 48. Thus A is false.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S2] Q21. Find the HCF of 225 and 750 using prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['75', true],
                    ['25', false],
                    ['15', false],
                    ['2250', false],
                ],
                'solution' => "Step 1: 225 = 3 × 3 × 5 × 5 and 750 = 2 × 3 × 5 × 5 × 5.\nStep 2: Common primes: one 3 and two 5s ⇒ HCF = 3 × 5 × 5 = 75.\nAnswer: 75",
            ],
            [
                'name' => '[Board S2] Q22. Find the HCF of: (a) 18 × 10 and 18 × 15; (b) 12 × 16 and 12 × 20.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 90 and (b) 48', true],
                    ['(a) 18 and (b) 12', false],
                    ['(a) 54 and (b) 48', false],
                    ['(a) 90 and (b) 24', false],
                ],
                'solution' => "Step 1: (a) HCF(10, 15) = 5, so HCF = 18 × 5 = 90.\nStep 2: (b) HCF(16, 20) = 4, so HCF = 12 × 4 = 48.\nAnswer: (a) 90 and (b) 48",
            ],
            [
                'name' => '[Board S2] Q23. In the ‘Idli-Vada’ game, find the first number for which ‘idli-vada’ is called out for: (a) 14 and 30; (b) 15 and 55.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 210 and (b) 165', true],
                    ['(a) 420 and (b) 825', false],
                    ['(a) 2 and (b) 5', false],
                    ['(a) 210 and (b) 330', false],
                ],
                'solution' => "Step 1: (a) LCM(14, 30) = 2 × 7 × 3 × 5 = 210.\nStep 2: (b) LCM(15, 55) = 3 × 5 × 11 = 165.\nAnswer: (a) 210 and (b) 165",
            ],
            [
                'name' => '[Board S2] Q24. Find the HCF and LCM of 90 and 150 using the common-factor division method.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['HCF = 30 and LCM = 450', true],
                    ['HCF = 15 and LCM = 450', false],
                    ['HCF = 30 and LCM = 900', false],
                    ['HCF = 10 and LCM = 1350', false],
                ],
                'solution' => "Step 1: Divide 90 and 150 by 30 to get 3 and 5 (co-prime).\nStep 2: HCF = 30; LCM = 30 × 3 × 5 = 450.\nAnswer: HCF = 30 and LCM = 450",
            ],
            [
                'name' => '[Board S2] Q25. For number pairs where one number is the HCF: (a) if m is one number, what could the other be? (b) if 7k is one number, what could the other be?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) Any positive multiple c × m; (b) Any positive multiple c × 7k (or a factor of 7k if 7k is the larger)', true],
                    ['(a) Only m + 1; (b) Only 7k + 1', false],
                    ['(a) Only 2m; (b) Only 7', false],
                    ['No such numbers exist', false],
                ],
                'solution' => "Step 1: One number is the HCF when it is a factor of the other number (or the other is a multiple of it).\nStep 2: (a) Any multiple c × m (e.g., 2m, 3m). (b) Any multiple of 7k (e.g., 14k) or any factor of 7k (e.g., 7 or k).\nAnswer: (a) Any positive multiple c × m; (b) Any positive multiple c × 7k (or a factor of 7k if 7k is the larger)",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S2] Q26. List all 12 factors of 132 using its prime factorisation.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['1, 2, 3, 4, 6, 11, 12, 22, 33, 44, 66, 132', true],
                    ['1, 2, 3, 4, 6, 11, 12, 24, 33, 44, 66, 132', false],
                    ['1, 2, 3, 6, 11, 12, 22, 33, 66, 132', false],
                    ['1, 2, 3, 4, 8, 11, 12, 22, 33, 44, 66, 132', false],
                ],
                'solution' => "Step 1: 132 = 2 × 2 × 3 × 11.\nStep 2: Subparts: 1; 2, 3, 11; 4, 6, 22, 33; 12, 44, 66; 132.\nStep 3: Total 12 factors: 1, 2, 3, 4, 6, 11, 12, 22, 33, 44, 66, 132.\nAnswer: 1, 2, 3, 4, 6, 11, 12, 22, 33, 44, 66, 132",
            ],
            [
                'name' => '[Board S2] Q27. Find the HCF and LCM of (3 × 3 × 5 × 7 × 7) and (12 × 7 × 11), leaving your answers in prime factorised form.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['HCF = 3 × 7; LCM = 2 × 2 × 3 × 3 × 5 × 7 × 7 × 11', true],
                    ['HCF = 3 × 7 × 7; LCM = 2 × 2 × 3 × 5 × 7 × 11', false],
                    ['HCF = 3 × 3 × 7; LCM = 2 × 3 × 3 × 5 × 7 × 7 × 11', false],
                    ['HCF = 7; LCM = 2 × 2 × 3 × 3 × 5 × 7 × 11', false],
                ],
                'solution' => "Step 1: Write 12 × 7 × 11 in prime factorised form: (2 × 2 × 3) × 7 × 11.\nStep 2: Common primes (minimum powers): one 3 and one 7 ⇒ HCF = 3 × 7.\nStep 3: Maximum powers of all primes: 2 × 2 × 3 × 3 × 5 × 7 × 7 × 11.\nAnswer: HCF = 3 × 7; LCM = 2 × 2 × 3 × 3 × 5 × 7 × 7 × 11",
            ],
            [
                'name' => '[Board S2] Q28. Children are playing ‘Fire in the Mountain’. When 6 was called out, no one got out. When 9 was called out, no one got out. When 10 was called out, some got out. Which of 72, 90, 45, 3, 36 could be the initial number of children?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['72 or 36 (multiples of LCM(6, 9) = 18 that are NOT multiples of 10)', true],
                    ['90 only', false],
                    ['45 or 90', false],
                    ['3 or 45', false],
                ],
                'solution' => "Step 1: No one got out at 6 and 9, so the number must be a common multiple of 6 and 9, i.e., a multiple of LCM(6, 9) = 18.\nStep 2: Some got out at 10, so the number is NOT a multiple of 10.\nStep 3: Among 72, 90, 45, 3, 36: 72 and 36 are multiples of 18 and not divisible by 10 (90 is divisible by 10).\nAnswer: 72 or 36 (multiples of LCM(6, 9) = 18 that are NOT multiples of 10)",
            ],
            [
                'name' => '[Board S2] Q29. Find the HCF and LCM of 275 and 352, and verify that 275 × 352 = HCF × LCM.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['HCF = 11, LCM = 8800; 11 × 8800 = 96800 = 275 × 352', true],
                    ['HCF = 5, LCM = 19360; product = 96800', false],
                    ['HCF = 11, LCM = 4400; product = 48400', false],
                    ['HCF = 22, LCM = 4400; product = 96800', false],
                ],
                'solution' => "Step 1: 275 = 5 × 5 × 11 and 352 = 2⁵ × 11.\nStep 2: HCF = 11.\nStep 3: LCM = 2⁵ × 5² × 11 = 32 × 25 × 11 = 8800.\nStep 4: 11 × 8800 = 96800 and 275 × 352 = 96800.\nAnswer: HCF = 11, LCM = 8800; 11 × 8800 = 96800 = 275 × 352",
            ],
            [
                'name' => '[Board S2] Q30. Make general statements for the LCM of: (a) two consecutive numbers; (b) two consecutive even numbers; (c) two co-prime numbers.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Product of the two numbers; (b) Half the product of the two numbers; (c) Product of the two numbers', true],
                    ['(a) Sum of the two numbers; (b) Product; (c) 1', false],
                    ['(a) Product; (b) Product; (c) Sum', false],
                    ['(a) 1; (b) 2; (c) 1', false],
                ],
                'solution' => "Step 1: (a) Consecutive numbers are co-prime, so LCM = their product.\nStep 2: (b) Consecutive even numbers (2k and 2k+2) have HCF = 2, so LCM = (product) ÷ 2.\nStep 3: (c) Co-prime numbers have HCF = 1, so LCM = their product.\nAnswer: (a) Product of the two numbers; (b) Half the product of the two numbers; (c) Product of the two numbers",
            ],
            [
                'name' => '[Board S2] Q31. Find the HCF and LCM of 84 and 132 using the efficient division method.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['HCF = 12 and LCM = 924', true],
                    ['HCF = 6 and LCM = 1848', false],
                    ['HCF = 12 and LCM = 462', false],
                    ['HCF = 4 and LCM = 2772', false],
                ],
                'solution' => "Step 1: Divide 84 and 132 by 12 (or 2, 2, 3) to get 7 and 11 (co-prime).\nStep 2: HCF = 12.\nStep 3: LCM = 12 × 7 × 11 = 924.\nAnswer: HCF = 12 and LCM = 924",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S2] Q32. Prove why HCF(a, b) × LCM(a, b) = a × b using the distribution of common and non-common prime factors in the prime factorisations of a and b.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['For every prime p appearing e₁ times in a and e₂ times in b, HCF takes min(e₁, e₂) and LCM takes max(e₁, e₂); since min(e₁, e₂) + max(e₁, e₂) = e₁ + e₂, HCF × LCM has the exact same prime powers as a × b', true],
                    ['Because HCF is always 1 and LCM is always a × b', false],
                    ['Because primes only appear in one number', false],
                    ['Because min(e₁, e₂) × max(e₁, e₂) = e₁ + e₂', false],
                ],
                'solution' => "Step 1: Write a and b in prime factorised form. For each prime p, let it appear e₁ times in a and e₂ times in b.\nStep 2: HCF includes p the minimum number of times, min(e₁, e₂).\nStep 3: LCM includes p the maximum number of times, max(e₁, e₂).\nStep 4: In HCF × LCM, p appears min(e₁, e₂) + max(e₁, e₂) = e₁ + e₂ times — the exact same count as in a × b.\nStep 5: Since this holds for every prime p, HCF × LCM = a × b.\nAnswer: For every prime p appearing e₁ times in a and e₂ times in b, HCF takes min(e₁, e₂) and LCM takes max(e₁, e₂); since min(e₁, e₂) + max(e₁, e₂) = e₁ + e₂, HCF × LCM has the exact same prime powers as a × b",
            ],
            [
                'name' => '[Board S2] Q33. Find the HCF and LCM of 240 and 378 using prime factorisation, and verify HCF × LCM = 240 × 378.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['HCF = 6, LCM = 15120; 6 × 15120 = 90720 = 240 × 378', true],
                    ['HCF = 12, LCM = 7560; product = 90720', false],
                    ['HCF = 6, LCM = 7560; product = 45360', false],
                    ['HCF = 18, LCM = 5040; product = 90720', false],
                ],
                'solution' => "Step 1: 240 = 2⁴ × 3 × 5 and 378 = 2 × 3³ × 7.\nStep 2: HCF = 2 × 3 = 6.\nStep 3: LCM = 2⁴ × 3³ × 5 × 7 = 16 × 27 × 35 = 15120.\nStep 4: Verify: 6 × 15120 = 90720 and 240 × 378 = 90720.\nAnswer: HCF = 6, LCM = 15120; 6 × 15120 = 90720 = 240 × 378",
            ],
            [
                'name' => '[Board S2] Q34. In two rows of stars, Row 1 repeats its colours every 5 stars (blue at 5, 10, 15, ...) and Row 2 repeats every 6 stars (blue at 6, 12, 18, ...). (a) When will the blue stars meet next? (b) How many times will they meet in the first 100 positions?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) At position 30; (b) 3 times (positions 30, 60, 90)', true],
                    ['(a) At position 11; (b) 9 times', false],
                    ['(a) At position 30; (b) 4 times', false],
                    ['(a) At position 60; (b) 1 time', false],
                ],
                'solution' => "Step 1: (a) Blue stars occur at multiples of 5 in Row 1 and multiples of 6 in Row 2.\nStep 2: They meet at common multiples of 5 and 6; the first is LCM(5, 6) = 30.\nStep 3: (b) Multiples of 30 up to 100 are 30, 60, and 90 — so 3 times.\nAnswer: (a) At position 30; (b) 3 times (positions 30, 60, 90)",
            ],
            [
                'name' => '[Board S2] Q35. Explain why the LCM of two numbers is never greater than their product, and demonstrate using 45 and 105 that Product = HCF × LCM.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Because the product a × b is itself a common multiple of a and b, so the lowest common multiple ≤ a × b; for 45 and 105, HCF = 15, LCM = 315, and 15 × 315 = 4725 = 45 × 105', true],
                    ['Because LCM is always strictly less than the product', false],
                    ['For 45 and 105, HCF = 5 and LCM = 945', false],
                    ['Because product is a factor of LCM', false],
                ],
                'solution' => "Step 1: Since a × b is divisible by both a and b, a × b is a common multiple of a and b.\nStep 2: The LCM is the smallest positive common multiple, so LCM ≤ a × b always.\nStep 3: For 45 = 3² × 5 and 105 = 3 × 5 × 7: HCF = 3 × 5 = 15 and LCM = 3² × 5 × 7 = 315.\nStep 4: 15 × 315 = 4725 = 45 × 105.\nAnswer: Because the product a × b is itself a common multiple of a and b, so the lowest common multiple ≤ a × b; for 45 and 105, HCF = 15, LCM = 315, and 15 × 315 = 4725 = 45 × 105",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S2] Q36. Case Study (Toran Stitching): Anshu uses 6 cm cloth strips and Guna uses 8 cm cloth strips to stitch torans of equal length. (a) What is the shortest equal length they can make? (b) How many strips does each need for this shortest toran?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 24 cm; (b) Anshu needs 4 strips, Guna needs 3 strips', true],
                    ['(a) 48 cm; (b) Anshu needs 8 strips, Guna needs 6 strips', false],
                    ['(a) 24 cm; (b) Anshu needs 3 strips, Guna needs 4 strips', false],
                    ['(a) 14 cm; (b) Anshu needs 2 strips, Guna needs 2 strips', false],
                ],
                'solution' => "Step 1: (a) Shortest equal length = LCM(6, 8) = 24 cm.\nStep 2: (b) Anshu's strips = 24 ÷ 6 = 4 strips; Guna's strips = 24 ÷ 8 = 3 strips.\nAnswer: (a) 24 cm; (b) Anshu needs 4 strips, Guna needs 3 strips",
            ],
            [
                'name' => '[Board S2] Q37. Case Study (Fast Division Method): Guna divides 300 and 150 directly by 50 to get 6 and 3, then divides by 3 to get 2 and 1. (a) What are the HCF and LCM of 300 and 150? (b) Why is dividing by a composite common factor like 50 valid?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) HCF = 150, LCM = 300; (b) Dividing by 50 is equivalent to dividing by its prime factors 2, 5, 5 at once', true],
                    ['(a) HCF = 50, LCM = 300; (b) It only works for multiples of 10', false],
                    ['(a) HCF = 150, LCM = 150; (b) It gives an approximate HCF', false],
                    ['(a) HCF = 3, LCM = 300; (b) Composite factors cannot be used', false],
                ],
                'solution' => "Step 1: (a) HCF = 50 × 3 = 150; LCM = 50 × 3 × 2 × 1 = 300.\nStep 2: (b) 50 = 2 × 5 × 5 is a product of common prime factors, so dividing by 50 simply combines three prime-division steps into one.\nAnswer: (a) HCF = 150, LCM = 300; (b) Dividing by 50 is equivalent to dividing by its prime factors 2, 5, 5 at once",
            ],
            [
                'name' => '[Board S2] Q38. Case Study (Prime Discoveries): The chapter mentions that the largest known prime (discovered on October 12, 2024) has 4,10,24,320 digits. (a) How many factors does any prime number have? (b) What is the HCF of any two distinct prime numbers?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) Exactly 2 factors (1 and itself); (b) 1', true],
                    ['(a) 1 factor; (b) 2', false],
                    ['(a) Infinitely many factors; (b) Their product', false],
                    ['(a) 2 factors; (b) The smaller prime', false],
                ],
                'solution' => "Step 1: (a) By definition, a prime number > 1 has exactly 2 factors: 1 and the number itself.\nStep 2: (b) Two distinct primes share no factor other than 1, so their HCF is 1.\nAnswer: (a) Exactly 2 factors (1 and itself); (b) 1",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Finding Common Ground, Board Set-2',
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
