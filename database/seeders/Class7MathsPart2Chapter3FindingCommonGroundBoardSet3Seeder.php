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

class Class7MathsPart2Chapter3FindingCommonGroundBoardSet3Seeder extends Seeder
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
                'name' => '[Board S3] Q1. Another name for Highest Common Factor (HCF) is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Greatest Common Divisor (GCD)', true],
                    ['Lowest Common Multiple (LCM)', false],
                    ['Prime Factorisation', false],
                    ['Co-prime Factor', false],
                ],
                'solution' => "Step 1: HCF is also known as the Greatest Common Divisor (GCD).\nAnswer: Greatest Common Divisor (GCD)",
            ],
            [
                'name' => '[Board S3] Q2. Find the HCF of 140 and 275.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['1', false],
                    ['25', false],
                    ['11', false],
                ],
                'solution' => "Step 1: 140 = 2² × 5 × 7 and 275 = 5² × 11.\nStep 2: Common prime factor is 5 (once), so HCF = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S3] Q3. Find the LCM of 222 and 370.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1110', true],
                    ['74', false],
                    ['2220', false],
                    ['370', false],
                ],
                'solution' => "Step 1: 222 = 2 × 3 × 37 and 370 = 2 × 5 × 37.\nStep 2: LCM = 2 × 3 × 5 × 37 = 1110.\nAnswer: 1110",
            ],
            [
                'name' => '[Board S3] Q4. What is the prime factorisation of a prime number p?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The prime number p itself', true],
                    ['1 × p', false],
                    ['p × p', false],
                    ['It has no prime factorisation', false],
                ],
                'solution' => "Step 1: Since 1 is not prime, the prime factorisation of a prime number is the prime number itself.\nAnswer: The prime number p itself",
            ],
            [
                'name' => '[Board S3] Q5. Find the HCF of 30 and 50.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['10', true],
                    ['5', false],
                    ['150', false],
                    ['2', false],
                ],
                'solution' => "Step 1: 30 = 2 × 3 × 5 and 50 = 2 × 5 × 5.\nStep 2: HCF = 2 × 5 = 10.\nAnswer: 10",
            ],
            [
                'name' => '[Board S3] Q6. Which method is used to list all primes between 1 and 100?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Sieve of Eratosthenes', true],
                    ['Euclid’s Algorithm only', false],
                    ['Long division by 10', false],
                    ['Pascal’s Triangle', false],
                ],
                'solution' => "Step 1: As recalled in Section 3.1, the Sieve of Eratosthenes is the classic method to list all primes from 1 to 100.\nAnswer: Sieve of Eratosthenes",
            ],
            [
                'name' => '[Board S3] Q7. Find the LCM of 7 and 11.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['77', true],
                    ['1', false],
                    ['18', false],
                    ['154', false],
                ],
                'solution' => "Step 1: 7 and 11 are distinct primes, so LCM(7, 11) = 7 × 11 = 77.\nAnswer: 77",
            ],
            [
                'name' => '[Board S3] Q8. Is 3 × 3 × 3 = 27 a factor of 840 (= 2 × 2 × 2 × 3 × 5 × 7)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because 840 has only one 3 in its prime factorisation', true],
                    ['Yes, because 3 divides 840', false],
                    ['Yes, because 27 < 840', false],
                    ['No, because 27 is even', false],
                ],
                'solution' => "Step 1: Every factor of 840 must be a subpart of 2 × 2 × 2 × 3 × 5 × 7.\nStep 2: Since 840 has only one 3, 3 × 3 × 3 cannot be a subpart.\nAnswer: No, because 840 has only one 3 in its prime factorisation",
            ],
            [
                'name' => '[Board S3] Q9. If two numbers are 14 × 6 and 14 × 9, what is their HCF?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['42', true],
                    ['14', false],
                    ['21', false],
                    ['126', false],
                ],
                'solution' => "Step 1: Both share 14, and 6 = 2 × 3, 9 = 3 × 3 also share a factor of 3.\nStep 2: HCF = 14 × 3 = 42.\nAnswer: 42",
            ],
            [
                'name' => '[Board S3] Q10. Does a largest common multiple of 6 and 8 exist?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['No, because common multiples (24, 48, 72, ...) go on infinitely', true],
                    ['Yes, it is 48', false],
                    ['Yes, it is 24', false],
                    ['Yes, it is 6 × 8 = 48', false],
                ],
                'solution' => "Step 1: Multiples of 24 are infinite (24, 48, 72, ...), so there is no largest common multiple.\nAnswer: No, because common multiples (24, 48, 72, ...) go on infinitely",
            ],
            [
                'name' => '[Board S3] Q11. Find the HCF of 84 and 180.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['6', false],
                    ['24', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 84 = 2² × 3 × 7 and 180 = 2² × 3² × 5.\nStep 2: HCF = 2² × 3 = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S3] Q12. What is the HCF of any two even numbers?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['At least 2 (always an even number)', true],
                    ['Always 1', false],
                    ['Always 4', false],
                    ['Always an odd number', false],
                ],
                'solution' => "Step 1: Since both numbers are even, 2 divides both, so their HCF is always a multiple of 2 (at least 2).\nAnswer: At least 2 (always an even number)",
            ],
            [
                'name' => '[Board S3] Q13. Find the LCM of 15 and 25.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['75', true],
                    ['5', false],
                    ['375', false],
                    ['150', false],
                ],
                'solution' => "Step 1: 15 = 3 × 5 and 25 = 5 × 5.\nStep 2: LCM = 3 × 5 × 5 = 75.\nAnswer: 75",
            ],
            [
                'name' => '[Board S3] Q14. If the product of two numbers is 1800 and their HCF is 15, what is their LCM?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['120', true],
                    ['150', false],
                    ['90', false],
                    ['27000', false],
                ],
                'solution' => "Step 1: LCM = Product ÷ HCF = 1800 ÷ 15 = 120.\nAnswer: 120",
            ],
            [
                'name' => '[Board S3] Q15. Which of the following is a factor of 840 (= 2 × 2 × 2 × 3 × 5 × 7)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 × 7 = 14', true],
                    ['3 × 3 = 9', false],
                    ['5 × 5 = 25', false],
                    ['7 × 7 = 49', false],
                ],
                'solution' => "Step 1: 2 × 7 is a subpart of 2 × 2 × 2 × 3 × 5 × 7, whereas 9, 25, and 49 are not.\nAnswer: 2 × 7 = 14",
            ],
            [
                'name' => '[Board S3] Q16. Find the HCF of 630 and 770.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['70', true],
                    ['10', false],
                    ['7', false],
                    ['6930', false],
                ],
                'solution' => "Step 1: 630 = 70 × 9 and 770 = 70 × 11.\nStep 2: Since 9 and 11 are co-prime, HCF = 70.\nAnswer: 70",
            ],
            [
                'name' => '[Board S3] Q17. What is the LCM of two multiples of 3, say 3a and 3b?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['Always a multiple of 3', true],
                    ['Always 3', false],
                    ['Never divisible by 3', false],
                    ['Always equal to 3ab', false],
                ],
                'solution' => "Step 1: Any common multiple of 3a and 3b must be divisible by 3a, hence divisible by 3.\nAnswer: Always a multiple of 3",
            ],
            [
                'name' => '[Board S3] Q18. Find the HCF of 7 and 11.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['77', false],
                    ['7', false],
                    ['11', false],
                ],
                'solution' => "Step 1: 7 and 11 are distinct primes, so their HCF is 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S3] Q19. Assertion (A): The HCF of 10 × 38 and 10 × 21 is 10. Reason (R): 38 and 21 are co-prime numbers.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: 38 = 2 × 19 and 21 = 3 × 7 share no common prime factor, so they are co-prime (R is true).\nStep 2: Thus HCF(10 × 38, 10 × 21) = 10 × 1 = 10 (A is true and R explains A).\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S3] Q20. Assertion (A): 1 is a prime number. Reason (R): A prime number is greater than 1 and has only 1 and itself as factors.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: By definition, primes must be greater than 1 (having exactly 2 distinct factors). Thus R is true and A is false.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S3] Q21. List all 12 factors of 90 using its prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['1, 2, 3, 5, 6, 9, 10, 15, 18, 30, 45, 90', true],
                    ['1, 2, 3, 5, 6, 9, 15, 18, 30, 45, 90', false],
                    ['1, 2, 3, 5, 6, 10, 15, 30, 45, 90', false],
                    ['2, 3, 5, 6, 9, 10, 15, 18, 30, 45, 90', false],
                ],
                'solution' => "Step 1: 90 = 2 × 3 × 3 × 5.\nStep 2: Subparts: 1; 2, 3, 5; 6, 9, 10, 15; 18, 30, 45; 90.\nAnswer: 1, 2, 3, 5, 6, 9, 10, 15, 18, 30, 45, 90",
            ],
            [
                'name' => '[Board S3] Q22. Find the HCF and LCM of 45 and 36 in prime factorised form.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['HCF = 3 × 3 (= 9); LCM = 2 × 2 × 3 × 3 × 5 (= 180)', true],
                    ['HCF = 3 (= 3); LCM = 2 × 3 × 3 × 5 (= 90)', false],
                    ['HCF = 3 × 5 (= 15); LCM = 2 × 2 × 3 × 5 (= 60)', false],
                    ['HCF = 2 × 3 (= 6); LCM = 2 × 2 × 3 × 3 × 5 (= 180)', false],
                ],
                'solution' => "Step 1: 45 = 3 × 3 × 5 and 36 = 2 × 2 × 3 × 3.\nStep 2: HCF = 3 × 3 = 9; LCM = 2 × 2 × 3 × 3 × 5 = 180.\nAnswer: HCF = 3 × 3 (= 9); LCM = 2 × 2 × 3 × 3 × 5 (= 180)",
            ],
            [
                'name' => '[Board S3] Q23. Find the HCF of: (a) 28 and 42; (b) 300 and 150.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 14 and (b) 150', true],
                    ['(a) 7 and (b) 50', false],
                    ['(a) 14 and (b) 300', false],
                    ['(a) 28 and (b) 150', false],
                ],
                'solution' => "Step 1: (a) 28 = 2 × 2 × 7 and 42 = 2 × 3 × 7 ⇒ HCF = 2 × 7 = 14.\nStep 2: (b) 150 divides 300 ⇒ HCF = 150.\nAnswer: (a) 14 and (b) 150",
            ],
            [
                'name' => '[Board S3] Q24. Two numbers have HCF = 12 and LCM = 144. If one number is 36, find the other number.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['48', true],
                    ['24', false],
                    ['72', false],
                    ['36', false],
                ],
                'solution' => "Step 1: Other number = (HCF × LCM) ÷ Given number = (12 × 144) ÷ 36 = 144 ÷ 3 = 48.\nAnswer: 48",
            ],
            [
                'name' => '[Board S3] Q25. Explain why doubling two numbers also doubles their HCF.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Doubling both numbers adds one extra factor of 2 to both prime factorisations, so 2 enters the largest common subpart (HCF)', true],
                    ['Doubling adds 2 to the HCF, not multiplies by 2', false],
                    ['HCF only doubles when both numbers are odd', false],
                    ['HCF stays unchanged when numbers are doubled', false],
                ],
                'solution' => "Step 1: Multiplying both numbers by 2 appends an extra factor of 2 to each prime factorisation.\nStep 2: This extra 2 is common to both, so it multiplies the HCF by 2.\nAnswer: Doubling both numbers adds one extra factor of 2 to both prime factorisations, so 2 enters the largest common subpart (HCF)",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S3] Q26. Find the common factors and HCF of: (a) 50 and 60; (b) 140 and 275.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Common: 1, 2, 5, 10 (HCF = 10); (b) Common: 1, 5 (HCF = 5)', true],
                    ['(a) Common: 1, 2, 5 (HCF = 5); (b) Common: 1, 5 (HCF = 5)', false],
                    ['(a) Common: 1, 2, 5, 10 (HCF = 10); (b) Common: 1, 11 (HCF = 11)', false],
                    ['(a) HCF = 20; (b) HCF = 25', false],
                ],
                'solution' => "Step 1: (a) 50 = 2 × 5² and 60 = 2² × 3 × 5. Common subparts: 1, 2, 5, 10; HCF = 10.\nStep 2: (b) 140 = 2² × 5 × 7 and 275 = 5² × 11. Common subparts: 1, 5; HCF = 5.\nAnswer: (a) Common: 1, 2, 5, 10 (HCF = 10); (b) Common: 1, 5 (HCF = 5)",
            ],
            [
                'name' => '[Board S3] Q27. Using the division method, find the HCF and LCM of 84 and 180.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['HCF = 12 and LCM = 1260', true],
                    ['HCF = 6 and LCM = 2520', false],
                    ['HCF = 12 and LCM = 630', false],
                    ['HCF = 24 and LCM = 1260', false],
                ],
                'solution' => "Step 1: Divide 84, 180 by 2 → 42, 90; by 2 → 21, 45; by 3 → 7, 15 (no common prime factors).\nStep 2: HCF = 2 × 2 × 3 = 12.\nStep 3: LCM = 12 × 7 × 15 = 1260.\nAnswer: HCF = 12 and LCM = 1260",
            ],
            [
                'name' => '[Board S3] Q28. Make general statements for the HCF of: (a) two consecutive even numbers; (b) two consecutive odd numbers; (c) two consecutive numbers.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) 2; (b) 1; (c) 1', true],
                    ['(a) 4; (b) 1; (c) 2', false],
                    ['(a) 2; (b) 3; (c) 1', false],
                    ['(a) 1; (b) 1; (c) 1', false],
                ],
                'solution' => "Step 1: (a) Consecutive even numbers differ by 2, so their greatest common divisor is 2.\nStep 2: (b) Consecutive odd numbers differ by 2 and are odd, so no factor > 1 divides both ⇒ HCF = 1.\nStep 3: (c) Consecutive numbers differ by 1 ⇒ HCF = 1.\nAnswer: (a) 2; (b) 1; (c) 1",
            ],
            [
                'name' => '[Board S3] Q29. Check whether 96 = 2⁵ × 3 and 121 = 11² disprove Anshu’s conjecture, and explain what a conjecture and a counterexample are.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yes: 121 > 96 yet 121 has 2 prime factors vs 6 for 96; a conjecture is an unproven claim and a counterexample is one case proving it false', true],
                    ['No: 121 has more factors than 96', false],
                    ['A conjecture is a proven theorem', false],
                    ['One counterexample is not enough to disprove a conjecture', false],
                ],
                'solution' => "Step 1: A conjecture is a claim made without proof. A counterexample is a single example where the claim fails.\nStep 2: 121 > 96, but 121 = 11 × 11 (length 2) is shorter than 96 = 2⁵ × 3 (length 6), disproving the conjecture.\nAnswer: Yes: 121 > 96 yet 121 has 2 prime factors vs 6 for 96; a conjecture is an unproven claim and a counterexample is one case proving it false",
            ],
            [
                'name' => '[Board S3] Q30. Three bells ring at intervals of 12, 18, and 24 minutes. If they ring together at 8:00 am, when will they next ring together?',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['9:12 am (after 72 minutes)', true],
                    ['8:36 am (after 36 minutes)', false],
                    ['8:54 am (after 54 minutes)', false],
                    ['10:00 am (after 120 minutes)', false],
                ],
                'solution' => "Step 1: Find LCM(12, 18, 24): 12 = 2²×3, 18 = 2×3², 24 = 2³×3.\nStep 2: LCM = 2³ × 3² = 8 × 9 = 72 minutes = 1 hour 12 minutes.\nStep 3: 8:00 am + 1 hr 12 min = 9:12 am.\nAnswer: 9:12 am (after 72 minutes)",
            ],
            [
                'name' => '[Board S3] Q31. Find the HCF and LCM of 105 and 95, and verify that 105 × 95 = LCM × HCF.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['HCF = 5, LCM = 1995; 5 × 1995 = 9975 = 105 × 95', true],
                    ['HCF = 15, LCM = 665; product = 9975', false],
                    ['HCF = 5, LCM = 995; product = 4975', false],
                    ['HCF = 1, LCM = 9975; product = 9975', false],
                ],
                'solution' => "Step 1: 105 = 3 × 5 × 7 and 95 = 5 × 19.\nStep 2: HCF = 5; LCM = 3 × 5 × 7 × 19 = 1995.\nStep 3: 5 × 1995 = 9975 and 105 × 95 = 9975.\nAnswer: HCF = 5, LCM = 1995; 5 × 1995 = 9975 = 105 × 95",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S3] Q32. Using the prime factorisation method, list all 24 factors of 360 (= 2 × 2 × 2 × 3 × 3 × 5) grouped by how many prime factors are combined.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1, 2, 3, 4, 5, 6, 8, 9, 10, 12, 15, 18, 20, 24, 30, 36, 40, 45, 60, 72, 90, 120, 180, 360', true],
                    ['1, 2, 3, 4, 5, 6, 8, 9, 10, 12, 15, 18, 20, 24, 30, 36, 45, 60, 72, 90, 120, 180, 360', false],
                    ['1, 2, 3, 4, 5, 6, 8, 9, 12, 15, 18, 24, 30, 36, 40, 60, 72, 90, 120, 180, 360', false],
                    ['Only 12 factors exist for 360', false],
                ],
                'solution' => "Step 1: 360 = 2³ × 3² × 5.\nStep 2: Multiples of 5 (or not): factors of 72 (= 2³ × 3²) are 1, 2, 3, 4, 6, 8, 9, 12, 18, 24, 36, 72 (12 factors).\nStep 3: Multiply each of those 12 factors by 5: 5, 10, 15, 20, 30, 40, 45, 60, 90, 120, 180, 360.\nStep 4: Combining both lists gives all 24 factors in order: 1, 2, 3, 4, 5, 6, 8, 9, 10, 12, 15, 18, 20, 24, 30, 36, 40, 45, 60, 72, 90, 120, 180, 360.\nAnswer: 1, 2, 3, 4, 5, 6, 8, 9, 10, 12, 15, 18, 20, 24, 30, 36, 40, 45, 60, 72, 90, 120, 180, 360",
            ],
            [
                'name' => '[Board S3] Q33. Find the smallest 4-digit number that is divisible by 18, 24, and 32.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['1152', true],
                    ['1008', false],
                    ['288', false],
                    ['1440', false],
                ],
                'solution' => "Step 1: Prime factorise: 18 = 2 × 3², 24 = 2³ × 3, 32 = 2⁵.\nStep 2: LCM(18, 24, 32) = 2⁵ × 3² = 32 × 9 = 288.\nStep 3: Multiples of 288: 288, 576, 864, 1152, ...\nStep 4: The smallest 4-digit multiple is 1152.\nAnswer: 1152",
            ],
            [
                'name' => '[Board S3] Q34. Three tankers contain 403 litres, 434 litres, and 465 litres of diesel respectively. Find the maximum capacity of a container that can measure the diesel of the three tankers an exact number of times.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['31 litres', true],
                    ['13 litres', false],
                    ['62 litres', false],
                    ['15 litres', false],
                ],
                'solution' => "Step 1: Prime factorise each quantity: 403 = 13 × 31, 434 = 2 × 7 × 31, 465 = 3 × 5 × 31.\nStep 2: The maximum capacity is HCF(403, 434, 465) = 31 litres.\nAnswer: 31 litres",
            ],
            [
                'name' => '[Board S3] Q35. Check whether HCF × LCM = Product holds for the three numbers 6, 10, and 15. Show all steps.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Does NOT hold: HCF = 1, LCM = 30, HCF × LCM = 30 ≠ 6 × 10 × 15 = 900', true],
                    ['Holds: HCF = 1, LCM = 900, HCF × LCM = 900', false],
                    ['Does NOT hold: HCF = 2, LCM = 30, HCF × LCM = 60 ≠ 900', false],
                    ['Holds: HCF = 3, LCM = 300', false],
                ],
                'solution' => "Step 1: 6 = 2 × 3, 10 = 2 × 5, 15 = 3 × 5.\nStep 2: No prime is common to all three, so HCF(6, 10, 15) = 1.\nStep 3: LCM(6, 10, 15) = 2 × 3 × 5 = 30.\nStep 4: HCF × LCM = 1 × 30 = 30, whereas Product = 6 × 10 × 15 = 900. Since 30 ≠ 900, the property does not hold for 3 numbers.\nAnswer: Does NOT hold: HCF = 1, LCM = 30, HCF × LCM = 30 ≠ 6 × 10 × 15 = 900",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S3] Q36. Case Study (Jump Jackpot): Grumpy places treasures at 28 and 42, and Jumpy starts at 0. (a) What is the longest jump size Jumpy can use to land on both? (b) How many jumps will Jumpy take to reach 42?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 14; (b) 3 jumps', true],
                    ['(a) 7; (b) 6 jumps', false],
                    ['(a) 14; (b) 2 jumps', false],
                    ['(a) 2; (b) 21 jumps', false],
                ],
                'solution' => "Step 1: (a) Longest jump size = HCF(28, 42) = 14.\nStep 2: (b) Jumps to reach 42 = 42 ÷ 14 = 3 jumps (0 → 14 → 28 → 42).\nAnswer: (a) 14; (b) 3 jumps",
            ],
            [
                'name' => '[Board S3] Q37. Case Study (Morning Walk): Three friends step off together for a morning walk. Their steps measure 60 cm, 72 cm, and 90 cm. (a) What is the minimum distance each should walk so that all can cover the same distance in complete steps? (b) How many steps does the first friend take?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 360 cm; (b) 6 steps', true],
                    ['(a) 180 cm; (b) 3 steps', false],
                    ['(a) 720 cm; (b) 12 steps', false],
                    ['(a) 360 cm; (b) 5 steps', false],
                ],
                'solution' => "Step 1: (a) Minimum distance = LCM(60, 72, 90) = 360 cm (60 = 2²×3×5, 72 = 2³×3², 90 = 2×3²×5 ⇒ 2³×3²×5 = 360).\nStep 2: (b) First friend's steps = 360 ÷ 60 = 6 steps.\nAnswer: (a) 360 cm; (b) 6 steps",
            ],
            [
                'name' => '[Board S3] Q38. Case Study (Ancient Indian Fractions): Mahaviracharya (850 CE) posed adding 8/15 + 1/20 + 7/36 + 11/63 + 1/21. (a) What is the LCM of 15, 20, and 36? (b) What is the final sum of all five fractions?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 180; (b) 1', true],
                    ['(a) 360; (b) 1', false],
                    ['(a) 180; (b) 1/2', false],
                    ['(a) 60; (b) 1', false],
                ],
                'solution' => "Step 1: (a) 15 = 3×5, 20 = 2²×5, 36 = 2²×3² ⇒ LCM(15, 20, 36) = 2² × 3² × 5 = 180.\nStep 2: (b) With overall LCM 1260, the five fractions sum to (672 + 63 + 245 + 220 + 60)/1260 = 1260/1260 = 1.\nAnswer: (a) 180; (b) 1",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Finding Common Ground, Board Set-3',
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
