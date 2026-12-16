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

class Class7MathsPart2Chapter3FindingCommonGroundBoardSet4Seeder extends Seeder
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
                'name' => '[Board S4] Q1. What is the HCF of 18 and 48?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['6', true],
                    ['12', false],
                    ['3', false],
                    ['144', false],
                ],
                'solution' => "Step 1: 18 = 2 × 3² and 48 = 2⁴ × 3.\nStep 2: Common primes: 2 × 3 = 6.\nAnswer: 6",
            ],
            [
                'name' => '[Board S4] Q2. Find the LCM of 12 and 18.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['6', false],
                    ['72', false],
                    ['216', false],
                ],
                'solution' => "Step 1: 12 = 2² × 3 and 18 = 2 × 3².\nStep 2: LCM = 2² × 3² = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S4] Q3. Which of the following pairs of numbers is co-prime?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15 and 28', true],
                    ['14 and 21', false],
                    ['18 and 24', false],
                    ['25 and 35', false],
                ],
                'solution' => "Step 1: 15 = 3 × 5 and 28 = 2² × 7 share no common prime factor, so HCF(15, 28) = 1.\nAnswer: 15 and 28",
            ],
            [
                'name' => '[Board S4] Q4. What is the prime factorisation of 225?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['3 × 3 × 5 × 5', true],
                    ['3 × 5 × 15', false],
                    ['9 × 25', false],
                    ['3 × 5 × 5', false],
                ],
                'solution' => "Step 1: 225 = 9 × 25 = 3 × 3 × 5 × 5.\nAnswer: 3 × 3 × 5 × 5",
            ],
            [
                'name' => '[Board S4] Q5. Find the HCF of 65 and 117.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['13', true],
                    ['5', false],
                    ['9', false],
                    ['1', false],
                ],
                'solution' => "Step 1: 65 = 5 × 13 and 117 = 3 × 3 × 13.\nStep 2: Common prime factor is 13, so HCF = 13.\nAnswer: 13",
            ],
            [
                'name' => '[Board S4] Q6. If one number is a factor of another number, then their LCM is:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['The larger number', true],
                    ['The smaller number', false],
                    ['1', false],
                    ['Their product', false],
                ],
                'solution' => "Step 1: When a divides b, b is a multiple of both a and b, so LCM(a, b) = b (the larger number).\nAnswer: The larger number",
            ],
            [
                'name' => '[Board S4] Q7. Find the LCM of 20, 25, and 30.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['300', true],
                    ['150', false],
                    ['600', false],
                    ['5', false],
                ],
                'solution' => "Step 1: 20 = 2² × 5, 25 = 5², 30 = 2 × 3 × 5.\nStep 2: LCM = 2² × 3 × 5² = 4 × 3 × 25 = 300.\nAnswer: 300",
            ],
            [
                'name' => '[Board S4] Q8. What is the HCF of 12 × 16 and 12 × 20?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['48', true],
                    ['12', false],
                    ['24', false],
                    ['240', false],
                ],
                'solution' => "Step 1: HCF(16, 20) = 4, so HCF(12 × 16, 12 × 20) = 12 × 4 = 48.\nAnswer: 48",
            ],
            [
                'name' => '[Board S4] Q9. If two numbers are 14 and 21, what is their LCM?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['42', true],
                    ['7', false],
                    ['294', false],
                    ['84', false],
                ],
                'solution' => "Step 1: 14 = 2 × 7 and 21 = 3 × 7.\nStep 2: LCM = 2 × 3 × 7 = 42.\nAnswer: 42",
            ],
            [
                'name' => '[Board S4] Q10. How many prime factors does 121 have in its prime factorisation?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 (11 × 11)', true],
                    ['3', false],
                    ['1', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 121 = 11 × 11, which has 2 prime factors.\nAnswer: 2 (11 × 11)",
            ],
            [
                'name' => '[Board S4] Q11. What is the HCF of 36 and 84?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['6', false],
                    ['18', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 36 = 2² × 3² and 84 = 2² × 3 × 7.\nStep 2: HCF = 2² × 3 = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S4] Q12. A statement describing a pattern or property that holds in all possible cases is called a:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['General statement (generalisation)', true],
                    ['Counterexample', false],
                    ['Factorisation', false],
                    ['Remainder', false],
                ],
                'solution' => "Step 1: In Section 3.3, a statement describing a pattern that holds in all cases is called a general statement (generalisation).\nAnswer: General statement (generalisation)",
            ],
            [
                'name' => '[Board S4] Q13. Find the LCM of 45 and 105.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['315', true],
                    ['15', false],
                    ['630', false],
                    ['105', false],
                ],
                'solution' => "Step 1: 45 = 3² × 5 and 105 = 3 × 5 × 7.\nStep 2: LCM = 3² × 5 × 7 = 315.\nAnswer: 315",
            ],
            [
                'name' => '[Board S4] Q14. If HCF(a, b) = 8 and a × b = 768, what is LCM(a, b)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['96', true],
                    ['6144', false],
                    ['48', false],
                    ['128', false],
                ],
                'solution' => "Step 1: LCM = 768 ÷ 8 = 96.\nAnswer: 96",
            ],
            [
                'name' => '[Board S4] Q15. Which of the following is NOT a factor of 840 (= 2³ × 3 × 5 × 7)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['16', true],
                    ['24', false],
                    ['35', false],
                    ['42', false],
                ],
                'solution' => "Step 1: 840 has only three 2s (2³ = 8), so 16 (= 2⁴) cannot be a factor of 840.\nAnswer: 16",
            ],
            [
                'name' => '[Board S4] Q16. Find the HCF of 100 and 125.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['25', true],
                    ['5', false],
                    ['500', false],
                    ['20', false],
                ],
                'solution' => "Step 1: 100 = 2² × 5² and 125 = 5³.\nStep 2: HCF = 5² = 25.\nAnswer: 25",
            ],
            [
                'name' => '[Board S4] Q17. What is the LCM of two consecutive even numbers 10 and 12?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60', true],
                    ['120', false],
                    ['2', false],
                    ['30', false],
                ],
                'solution' => "Step 1: HCF(10, 12) = 2, so LCM = (10 × 12) ÷ 2 = 60.\nAnswer: 60",
            ],
            [
                'name' => '[Board S4] Q18. Find the HCF of 17 and 51.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['17', true],
                    ['1', false],
                    ['51', false],
                    ['3', false],
                ],
                'solution' => "Step 1: Since 51 = 17 × 3, 17 is a factor of 51, so HCF(17, 51) = 17.\nAnswer: 17",
            ],
            [
                'name' => '[Board S4] Q19. Assertion (A): The HCF of 14 and 15 is 1. Reason (R): Any two consecutive natural numbers are co-prime.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: Both A and R are true, and R explains why consecutive numbers 14 and 15 have HCF = 1.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S4] Q20. Assertion (A): The LCM of 12 and 18 is 216. Reason (R): The LCM of two numbers can never exceed their product.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: LCM(12, 18) = 36, not 216, so A is false.\nStep 2: R is true since the product is always a common multiple.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S4] Q21. Find the prime factorisation of 1200 using the division method.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['2 × 2 × 2 × 2 × 3 × 5 × 5', true],
                    ['2 × 2 × 2 × 3 × 5 × 5', false],
                    ['2 × 2 × 2 × 2 × 3 × 5', false],
                    ['2 × 3 × 3 × 5 × 5', false],
                ],
                'solution' => "Step 1: 1200 ÷ 2 = 600; 600 ÷ 2 = 300; 300 ÷ 2 = 150; 150 ÷ 2 = 75.\nStep 2: 75 ÷ 3 = 25; 25 ÷ 5 = 5.\nStep 3: 1200 = 2 × 2 × 2 × 2 × 3 × 5 × 5.\nAnswer: 2 × 2 × 2 × 2 × 3 × 5 × 5",
            ],
            [
                'name' => '[Board S4] Q22. Find the common factors and HCF of 45 and 75.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Common factors: 1, 3, 5, 15; HCF = 15', true],
                    ['Common factors: 1, 5, 15; HCF = 15', false],
                    ['Common factors: 1, 3, 5; HCF = 5', false],
                    ['Common factors: 1, 3, 15; HCF = 15', false],
                ],
                'solution' => "Step 1: 45 = 3 × 3 × 5 and 75 = 3 × 5 × 5.\nStep 2: Common subparts give 1, 3, 5, and 3 × 5 = 15. HCF = 15.\nAnswer: Common factors: 1, 3, 5, 15; HCF = 15",
            ],
            [
                'name' => '[Board S4] Q23. Find the LCM of 16, 24, and 36.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['144', true],
                    ['72', false],
                    ['288', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 16 = 2⁴, 24 = 2³ × 3, 36 = 2² × 3².\nStep 2: LCM = 2⁴ × 3² = 16 × 9 = 144.\nAnswer: 144",
            ],
            [
                'name' => '[Board S4] Q24. Give an example of two composite numbers whose HCF is 1 (co-prime).',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['8 and 9 (or 96 and 275)', true],
                    ['4 and 6', false],
                    ['9 and 15', false],
                    ['12 and 18', false],
                ],
                'solution' => "Step 1: 8 = 2 × 2 × 2 (composite) and 9 = 3 × 3 (composite).\nStep 2: They share no common prime factor, so HCF(8, 9) = 1.\nAnswer: 8 and 9 (or 96 and 275)",
            ],
            [
                'name' => '[Board S4] Q25. If the LCM of two numbers is 180 and their HCF is 6, and one number is 30, find the other number.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['36', true],
                    ['18', false],
                    ['60', false],
                    ['45', false],
                ],
                'solution' => "Step 1: Other number = (180 × 6) ÷ 30 = 1080 ÷ 30 = 36.\nAnswer: 36",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S4] Q26. Find the largest number that divides 245 and 1029 leaving a remainder of 5 in each case.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['16', true],
                    ['8', false],
                    ['32', false],
                    ['24', false],
                ],
                'solution' => "Step 1: Subtract the remainder 5 from both numbers: 245 – 5 = 240 and 1029 – 5 = 1024.\nStep 2: Find HCF(240, 1024): 240 = 2⁴ × 3 × 5 and 1024 = 2¹⁰.\nStep 3: HCF = 2⁴ = 16.\nAnswer: 16",
            ],
            [
                'name' => '[Board S4] Q27. Find the smallest number which when divided by 12, 16, and 24 leaves a remainder of 5 in each case.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['53', true],
                    ['48', false],
                    ['43', false],
                    ['101', false],
                ],
                'solution' => "Step 1: Find LCM(12, 16, 24) = 2⁴ × 3 = 48.\nStep 2: Add the remainder 5: 48 + 5 = 53.\nAnswer: 53",
            ],
            [
                'name' => '[Board S4] Q28. Two ropes of lengths 90 cm and 150 cm are to be cut into equal pieces of maximum possible length without any wastage. Find the length of each piece and the total number of pieces.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Length = 30 cm; Total pieces = 8 (3 + 5)', true],
                    ['Length = 15 cm; Total pieces = 16', false],
                    ['Length = 30 cm; Total pieces = 5', false],
                    ['Length = 10 cm; Total pieces = 24', false],
                ],
                'solution' => "Step 1: Maximum piece length = HCF(90, 150) = 30 cm.\nStep 2: Pieces from 90 cm = 90 ÷ 30 = 3; pieces from 150 cm = 150 ÷ 30 = 5.\nStep 3: Total pieces = 3 + 5 = 8.\nAnswer: Length = 30 cm; Total pieces = 8 (3 + 5)",
            ],
            [
                'name' => '[Board S4] Q29. Using the efficient division method, find both the HCF and LCM of 300 and 150, and verify HCF × LCM = Product.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['HCF = 150, LCM = 300; 150 × 300 = 45000 = 300 × 150', true],
                    ['HCF = 50, LCM = 900; product = 45000', false],
                    ['HCF = 150, LCM = 150; product = 22500', false],
                    ['HCF = 30, LCM = 1500; product = 45000', false],
                ],
                'solution' => "Step 1: Divide 300 and 150 by 50 → 6, 3; then by 3 → 2, 1.\nStep 2: HCF = 50 × 3 = 150; LCM = 150 × 2 × 1 = 300.\nStep 3: 150 × 300 = 45000 = 300 × 150.\nAnswer: HCF = 150, LCM = 300; 150 × 300 = 45000 = 300 × 150",
            ],
            [
                'name' => '[Board S4] Q30. Write algebraic generalisations for: (a) a pair of numbers whose HCF is m; (b) a pair of numbers whose LCM is 24k.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) m and c × m (for any positive integer c); (b) 24k and any factor of 24k (e.g., k and 24k)', true],
                    ['(a) m and m + 1; (b) 24k and 24k + 1', false],
                    ['(a) m and 2; (b) 24 and k', false],
                    ['Algebra cannot describe HCF or LCM', false],
                ],
                'solution' => "Step 1: (a) If HCF is m, the other number is any multiple c × m.\nStep 2: (b) If LCM is 24k, one number is 24k and the other is any factor of 24k (such as k, 3k, or 8k).\nAnswer: (a) m and c × m (for any positive integer c); (b) 24k and any factor of 24k (e.g., k and 24k)",
            ],
            [
                'name' => '[Board S4] Q31. Find the HCF and LCM of 270 and 50, and verify what happens to both when 270 and 50 are doubled to 540 and 100.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['For 270, 50: HCF = 10, LCM = 1350; for 540, 100: HCF = 20, LCM = 2700 (both double)', true],
                    ['HCF doubles to 20, LCM stays 1350', false],
                    ['HCF stays 10, LCM doubles to 2700', false],
                    ['Both become four times larger', false],
                ],
                'solution' => "Step 1: 270 = 2 × 3³ × 5 and 50 = 2 × 5² ⇒ HCF = 10, LCM = 2 × 27 × 25 = 1350.\nStep 2: For 540 and 100, HCF = 20 and LCM = 2700 (both double).\nAnswer: For 270, 50: HCF = 10, LCM = 1350; for 540, 100: HCF = 20, LCM = 2700 (both double)",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S4] Q32. A school has 156 boys and 208 girls going on a picnic. They must be divided into equal-sized groups such that each group has either only boys or only girls, and the number of groups is as small as possible. Find the size of each group and the total number of groups.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Group size = 52; Total groups = 7 (3 boys\' groups + 4 girls\' groups)', true],
                    ['Group size = 26; Total groups = 14', false],
                    ['Group size = 52; Total groups = 12', false],
                    ['Group size = 13; Total groups = 28', false],
                ],
                'solution' => "Step 1: 156 = 2² × 3 × 13 and 208 = 2⁴ × 13.\nStep 2: Maximum group size = HCF(156, 208) = 2² × 13 = 52.\nStep 3: Boys' groups = 156 ÷ 52 = 3; Girls' groups = 208 ÷ 52 = 4.\nStep 4: Total groups = 3 + 4 = 7.\nAnswer: Group size = 52; Total groups = 7 (3 boys' groups + 4 girls' groups)",
            ],
            [
                'name' => '[Board S4] Q33. Find the greatest 4-digit number that is exactly divisible by 15, 24, and 36.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['9720', true],
                    ['9960', false],
                    ['9360', false],
                    ['9990', false],
                ],
                'solution' => "Step 1: 15 = 3 × 5, 24 = 2³ × 3, 36 = 2² × 3² ⇒ LCM(15, 24, 36) = 2³ × 3² × 5 = 360.\nStep 2: Divide greatest 4-digit number 9999 by 360: 9999 = 360 × 27 + 279.\nStep 3: Subtract remainder: 9999 – 279 = 9720.\nAnswer: 9720",
            ],
            [
                'name' => '[Board S4] Q34. Using prime factorisation, find all 32 factors of 840 (= 2 × 2 × 2 × 3 × 5 × 7) or explain how to count them systematically.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['840 = 2³ × 3¹ × 5¹ × 7¹; choices for powers of 2, 3, 5, 7 are 4 × 2 × 2 × 2 = 32 factors (1, 2, 3, 4, 5, 6, 7, 8, 10, 12, 14, 15, 20, 21, 24, 28, 30, 35, 40, 42, 56, 60, 70, 84, 105, 120, 140, 168, 210, 280, 420, 840)', true],
                    ['840 has 24 factors', false],
                    ['840 has 16 factors', false],
                    ['840 = 2² × 3 × 5 × 7 giving 24 factors', false],
                ],
                'solution' => "Step 1: 840 = 2³ × 3¹ × 5¹ × 7¹.\nStep 2: For any factor, we choose 0, 1, 2, or 3 twos (4 ways), 0 or 1 three (2 ways), 0 or 1 five (2 ways), and 0 or 1 seven (2 ways).\nStep 3: Total factors = 4 × 2 × 2 × 2 = 32.\nStep 4: Listing them gives: 1, 2, 3, 4, 5, 6, 7, 8, 10, 12, 14, 15, 20, 21, 24, 28, 30, 35, 40, 42, 56, 60, 70, 84, 105, 120, 140, 168, 210, 280, 420, 840.\nAnswer: 840 = 2³ × 3¹ × 5¹ × 7¹; choices for powers of 2, 3, 5, 7 are 4 × 2 × 2 × 2 = 32 factors (1, 2, 3, 4, 5, 6, 7, 8, 10, 12, 14, 15, 20, 21, 24, 28, 30, 35, 40, 42, 56, 60, 70, 84, 105, 120, 140, 168, 210, 280, 420, 840)",
            ],
            [
                'name' => '[Board S4] Q35. Four runners start together on a circular track and take 12 s, 15 s, 18 s, and 20 s to complete one lap. (a) After how many seconds will they all meet at the starting point? (b) How many laps will the fastest runner have completed by then?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['(a) 180 seconds (3 minutes); (b) 15 laps', true],
                    ['(a) 120 seconds; (b) 10 laps', false],
                    ['(a) 180 seconds; (b) 9 laps', false],
                    ['(a) 360 seconds; (b) 30 laps', false],
                ],
                'solution' => "Step 1: (a) 12 = 2²×3, 15 = 3×5, 18 = 2×3², 20 = 2²×5.\nStep 2: LCM = 2² × 3² × 5 = 4 × 9 × 5 = 180 seconds.\nStep 3: (b) The fastest runner takes 12 s per lap, so laps = 180 ÷ 12 = 15 laps.\nAnswer: (a) 180 seconds (3 minutes); (b) 15 laps",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S4] Q36. Case Study (Room Tiling Follow-up): Sameeksha’s room is 12 ft by 16 ft. (a) If she did NOT insist on a whole number of feet and allowed fractional lengths (e.g., 12 ft × 16 ft?), could she use a single 12 ft × 12 ft square tile? (b) Why does the HCF problem require whole-number side lengths?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) Still no 12×12 tile fits 16 ft without cutting, though fractional sizes like 4/3 ft or 12/k could tile it if 16/side is an integer — actually 4 ft remains the largest square tile; (b) Because HCF is defined for whole numbers/integers', true],
                    ['(a) Yes, 16 ft × 16 ft fits; (b) HCF works for all decimals too', false],
                    ['(a) Only 1 ft × 1 ft works; (b) HCF is only for primes', false],
                    ['(a) 6 ft × 6 ft tiles fit 12 ft × 16 ft exactly', false],
                ],
                'solution' => "Step 1: (a) For a square of side s to tile 12 ft × 16 ft, both 12/s and 16/s must be whole numbers.\nStep 2: Note 12 ÷ 4 = 3 and 16 ÷ 4 = 4 (co-prime!), so even with fractions, 4 ft is STILL the largest possible square tile (any fraction dividing 12 and 16 evenly must divide 4).\nStep 3: (b) Standard HCF/factors are defined for whole numbers.\nAnswer: (a) Still no 12×12 tile fits 16 ft without cutting, though fractional sizes like 4/3 ft or 12/k could tile it if 16/side is an integer — actually 4 ft remains the largest square tile; (b) Because HCF is defined for whole numbers/integers",
            ],
            [
                'name' => '[Board S4] Q37. Case Study (Mystery Colours 1–100): In the Mystery Colours chart (page 20), primes like 2, 3, 5, 7, 11, 13 have solid single-colour rings, while composite numbers like 6 (2×3), 10 (2×5), 12 (2×2×3), 30 (2×3×5) have segmented rings. (a) What do the colours around a composite number represent? (b) How many distinct prime-factor colours appear around 30?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) Its prime factors; (b) 3 colours (for 2, 3, and 5)', true],
                    ['(a) All of its factors; (b) 8 colours', false],
                    ['(a) Its prime factors; (b) 2 colours', false],
                    ['(a) Random decoration; (b) 4 colours', false],
                ],
                'solution' => "Step 1: (a) Each colour represents a prime factor (green for 2, purple for 3, yellow for 5, blue for 7, red for >7, etc.).\nStep 2: (b) 30 = 2 × 3 × 5 has 3 prime factors, so its ring has 3 colours.\nAnswer: (a) Its prime factors; (b) 3 colours (for 2, 3, and 5)",
            ],
            [
                'name' => '[Board S4] Q38. Case Study (Garden Fencing): A rectangular garden is 48 m long and 36 m wide. Equal-length wooden planks of maximum possible whole-number length are used along all sides without cutting. (a) What is the length of each plank? (b) How many planks are needed around the perimeter?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 12 m; (b) 14 planks', true],
                    ['(a) 6 m; (b) 28 planks', false],
                    ['(a) 12 m; (b) 7 planks', false],
                    ['(a) 24 m; (b) 7 planks', false],
                ],
                'solution' => "Step 1: (a) Plank length = HCF(48, 36) = 12 m.\nStep 2: (b) Perimeter = 2 × (48 + 36) = 168 m.\nStep 3: Number of planks = 168 ÷ 12 = 14 planks.\nAnswer: (a) 12 m; (b) 14 planks",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Finding Common Ground, Board Set-4',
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
