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

class Class7MathsPart2Chapter3FindingCommonGroundBoardSet5Seeder extends Seeder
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
                'name' => '[Board S5] Q1. Find the HCF of 48 and 72.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['144', false],
                    ['8', false],
                ],
                'solution' => "Step 1: 48 = 2⁴ × 3 and 72 = 2³ × 3².\nStep 2: Common primes: 2³ × 3 = 8 × 3 = 24.\nAnswer: 24",
            ],
            [
                'name' => '[Board S5] Q2. Find the LCM of 15 and 20.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['60', true],
                    ['5', false],
                    ['300', false],
                    ['40', false],
                ],
                'solution' => "Step 1: 15 = 3 × 5 and 20 = 2² × 5.\nStep 2: LCM = 2² × 3 × 5 = 60.\nAnswer: 60",
            ],
            [
                'name' => '[Board S5] Q3. What is the HCF of 13 and 17?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1', true],
                    ['221', false],
                    ['13', false],
                    ['4', false],
                ],
                'solution' => "Step 1: 13 and 17 are distinct prime numbers, so their HCF is 1.\nAnswer: 1",
            ],
            [
                'name' => '[Board S5] Q4. What is the prime factorisation of 180?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2 × 2 × 3 × 3 × 5', true],
                    ['2 × 3 × 3 × 5', false],
                    ['2 × 2 × 3 × 5', false],
                    ['4 × 9 × 5', false],
                ],
                'solution' => "Step 1: 180 = 18 × 10 = (2 × 3 × 3) × (2 × 5) = 2 × 2 × 3 × 3 × 5.\nAnswer: 2 × 2 × 3 × 3 × 5",
            ],
            [
                'name' => '[Board S5] Q5. Find the LCM of 8 and 32.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['32', true],
                    ['8', false],
                    ['256', false],
                    ['16', false],
                ],
                'solution' => "Step 1: Since 32 is a multiple of 8, LCM(8, 32) = 32.\nAnswer: 32",
            ],
            [
                'name' => '[Board S5] Q6. Which of the following is the HCF of 25 and 35?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['5', true],
                    ['175', false],
                    ['1', false],
                    ['10', false],
                ],
                'solution' => "Step 1: 25 = 5 × 5 and 35 = 5 × 7.\nStep 2: HCF = 5.\nAnswer: 5",
            ],
            [
                'name' => '[Board S5] Q7. What is the LCM of 9 and 12?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['36', true],
                    ['3', false],
                    ['108', false],
                    ['24', false],
                ],
                'solution' => "Step 1: 9 = 3² and 12 = 2² × 3.\nStep 2: LCM = 2² × 3² = 36.\nAnswer: 36",
            ],
            [
                'name' => '[Board S5] Q8. If HCF(x, y) = 9 and LCM(x, y) = 180, what is x × y?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['1620', true],
                    ['189', false],
                    ['20', false],
                    ['810', false],
                ],
                'solution' => "Step 1: x × y = HCF × LCM = 9 × 180 = 1620.\nAnswer: 1620",
            ],
            [
                'name' => '[Board S5] Q9. Find the HCF of 24, 36, and 60.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12', true],
                    ['6', false],
                    ['24', false],
                    ['360', false],
                ],
                'solution' => "Step 1: 24 = 2³×3, 36 = 2²×3², 60 = 2²×3×5.\nStep 2: Common primes: 2² × 3 = 12.\nAnswer: 12",
            ],
            [
                'name' => '[Board S5] Q10. Find the LCM of 3, 5, and 7.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['105', true],
                    ['15', false],
                    ['21', false],
                    ['35', false],
                ],
                'solution' => "Step 1: Since 3, 5, and 7 are distinct primes, LCM = 3 × 5 × 7 = 105.\nAnswer: 105",
            ],
            [
                'name' => '[Board S5] Q11. What is the HCF of any two consecutive even numbers 2n and 2n + 2?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['4', false],
                    ['1', false],
                    ['2n', false],
                ],
                'solution' => "Step 1: Factor out 2: 2(n) and 2(n + 1). Since n and n + 1 are consecutive, HCF(n, n + 1) = 1.\nStep 2: Therefore HCF(2n, 2n + 2) = 2.\nAnswer: 2",
            ],
            [
                'name' => '[Board S5] Q12. Which of the following is a factor of 225 (= 3 × 3 × 5 × 5)?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['45', true],
                    ['30', false],
                    ['50', false],
                    ['125', false],
                ],
                'solution' => "Step 1: 45 = 3 × 3 × 5 is a subpart of 3 × 3 × 5 × 5.\nAnswer: 45",
            ],
            [
                'name' => '[Board S5] Q13. Find the HCF of 45 and 105.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['15', true],
                    ['5', false],
                    ['3', false],
                    ['315', false],
                ],
                'solution' => "Step 1: 45 = 3² × 5 and 105 = 3 × 5 × 7.\nStep 2: HCF = 3 × 5 = 15.\nAnswer: 15",
            ],
            [
                'name' => '[Board S5] Q14. In the ‘Idli-Vada’ game with 7 and 11, what is the first number for which ‘idli-vada’ is called?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['77', true],
                    ['18', false],
                    ['1', false],
                    ['154', false],
                ],
                'solution' => "Step 1: LCM(7, 11) = 7 × 11 = 77.\nAnswer: 77",
            ],
            [
                'name' => '[Board S5] Q15. If a number is divisible by both 4 and 6, it must be divisible by:',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['12 (their LCM)', true],
                    ['24 only', false],
                    ['10', false],
                    ['8', false],
                ],
                'solution' => "Step 1: Any common multiple of 4 and 6 is a multiple of LCM(4, 6) = 12.\nAnswer: 12 (their LCM)",
            ],
            [
                'name' => '[Board S5] Q16. Find the LCM of 42 and 63.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['126', true],
                    ['21', false],
                    ['252', false],
                    ['63', false],
                ],
                'solution' => "Step 1: 42 = 2 × 3 × 7 and 63 = 3² × 7.\nStep 2: LCM = 2 × 3² × 7 = 126.\nAnswer: 126",
            ],
            [
                'name' => '[Board S5] Q17. What is the smallest prime number?',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['2', true],
                    ['1', false],
                    ['3', false],
                    ['0', false],
                ],
                'solution' => "Step 1: 2 is the smallest prime number (and the only even prime).\nAnswer: 2",
            ],
            [
                'name' => '[Board S5] Q18. Find the HCF of 120 and 144.',
                'description' => $secA,
                'marks' => 1,
                'options' => [
                    ['24', true],
                    ['12', false],
                    ['48', false],
                    ['6', false],
                ],
                'solution' => "Step 1: 120 = 2³ × 3 × 5 and 144 = 2⁴ × 3².\nStep 2: HCF = 2³ × 3 = 24.\nAnswer: 24",
            ],
            [
                'name' => '[Board S5] Q19. Assertion (A): The HCF of 630 and 770 is 70. Reason (R): Dividing 630 and 770 by 70 gives 9 and 11, which have no common prime factors.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', true],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', false],
                ],
                'solution' => "Step 1: 630 ÷ 70 = 9 and 770 ÷ 70 = 11. Since 9 and 11 are co-prime, 70 is indeed the HCF. Both A and R are true and R explains A.\nAnswer: Both A and R are true, and R is the correct explanation of A.",
            ],
            [
                'name' => '[Board S5] Q20. Assertion (A): The HCF of two numbers can be greater than the smaller number. Reason (R): A factor of a positive integer is always less than or equal to the integer itself.',
                'description' => $secA,
                'marks' => 1,
                'preserve_order' => true,
                'options' => [
                    ['Both A and R are true, and R is the correct explanation of A.', false],
                    ['Both A and R are true, but R is not the correct explanation of A.', false],
                    ['A is true, but R is false.', false],
                    ['A is false, but R is true.', true],
                ],
                'solution' => "Step 1: Because HCF is a factor of both numbers, it must be ≤ the smaller number. Thus A is false and R is true.\nAnswer: A is false, but R is true.",
            ],

            // Section B: 5 VSA (2 marks each = 10 marks)
            [
                'name' => '[Board S5] Q21. Find the HCF and LCM of 54 and 72 using prime factorisation.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['HCF = 18 and LCM = 216', true],
                    ['HCF = 9 and LCM = 432', false],
                    ['HCF = 18 and LCM = 432', false],
                    ['HCF = 6 and LCM = 216', false],
                ],
                'solution' => "Step 1: 54 = 2 × 3³ and 72 = 2³ × 3².\nStep 2: HCF = 2 × 3² = 18.\nStep 3: LCM = 2³ × 3³ = 8 × 27 = 216.\nAnswer: HCF = 18 and LCM = 216",
            ],
            [
                'name' => '[Board S5] Q22. Find the prime factorisation of 270 and 50, and hence find their HCF.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['270 = 2 × 3 × 3 × 3 × 5, 50 = 2 × 5 × 5; HCF = 10', true],
                    ['HCF = 5', false],
                    ['HCF = 25', false],
                    ['HCF = 2', false],
                ],
                'solution' => "Step 1: 270 = 2 × 3 × 3 × 3 × 5 and 50 = 2 × 5 × 5.\nStep 2: Common primes: 2 × 5 = 10.\nAnswer: 270 = 2 × 3 × 3 × 3 × 5, 50 = 2 × 5 × 5; HCF = 10",
            ],
            [
                'name' => '[Board S5] Q23. Check if 2 × 2 × 2 = 8 is a factor of 840 (= 2 × 2 × 2 × 3 × 5 × 7), and find what 8 should be multiplied by to get 840.',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['Yes, it is a factor; multiply 8 by 105 (= 3 × 5 × 7) to get 840', true],
                    ['No, it is not a factor', false],
                    ['Yes, multiply 8 by 120', false],
                    ['Yes, multiply 8 by 70', false],
                ],
                'solution' => "Step 1: 2 × 2 × 2 is a subpart of 840 = (2 × 2 × 2) × (3 × 5 × 7).\nStep 2: Remaining product = 3 × 5 × 7 = 105, so 8 × 105 = 840.\nAnswer: Yes, it is a factor; multiply 8 by 105 (= 3 × 5 × 7) to get 840",
            ],
            [
                'name' => '[Board S5] Q24. What is the HCF of: (a) 18 and 35; (b) 15 and 60?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['(a) 1 and (b) 15', true],
                    ['(a) 3 and (b) 15', false],
                    ['(a) 1 and (b) 5', false],
                    ['(a) 6 and (b) 60', false],
                ],
                'solution' => "Step 1: (a) 18 = 2 × 3² and 35 = 5 × 7 (co-prime) ⇒ HCF = 1.\nStep 2: (b) 15 divides 60 ⇒ HCF = 15.\nAnswer: (a) 1 and (b) 15",
            ],
            [
                'name' => '[Board S5] Q25. Three traffic lights change every 24 s, 36 s, and 48 s. If they change together at 9:00:00 am, after how many seconds will they change together again?',
                'description' => $secB,
                'marks' => 2,
                'options' => [
                    ['144 seconds (at 9:02:24 am)', true],
                    ['72 seconds', false],
                    ['96 seconds', false],
                    ['12 seconds', false],
                ],
                'solution' => "Step 1: 24 = 2³×3, 36 = 2²×3², 48 = 2⁴×3.\nStep 2: LCM(24, 36, 48) = 2⁴ × 3² = 144 seconds.\nAnswer: 144 seconds (at 9:02:24 am)",
            ],

            // Section C: 6 SA (3 marks each = 18 marks)
            [
                'name' => '[Board S5] Q26. Find the common factors and HCF of: (a) 36 and 48; (b) 20, 28, and 36.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['(a) Common: 1, 2, 3, 4, 6, 12 (HCF = 12); (b) Common: 1, 2, 4 (HCF = 4)', true],
                    ['(a) HCF = 6; (b) HCF = 2', false],
                    ['(a) HCF = 12; (b) HCF = 6', false],
                    ['(a) HCF = 24; (b) HCF = 4', false],
                ],
                'solution' => "Step 1: (a) 36 = 2²×3² and 48 = 2⁴×3 ⇒ HCF = 12; common factors are factors of 12: 1, 2, 3, 4, 6, 12.\nStep 2: (b) 20 = 2²×5, 28 = 2²×7, 36 = 2²×3² ⇒ HCF = 4; common factors: 1, 2, 4.\nAnswer: (a) Common: 1, 2, 3, 4, 6, 12 (HCF = 12); (b) Common: 1, 2, 4 (HCF = 4)",
            ],
            [
                'name' => '[Board S5] Q27. Using the division method, find the HCF and LCM of 108 and 180.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['HCF = 36 and LCM = 540', true],
                    ['HCF = 18 and LCM = 1080', false],
                    ['HCF = 36 and LCM = 1080', false],
                    ['HCF = 12 and LCM = 540', false],
                ],
                'solution' => "Step 1: Divide 108 and 180 by 36 (2, 2, 3, 3) to get 3 and 5 (co-prime).\nStep 2: HCF = 36; LCM = 36 × 3 × 5 = 540.\nAnswer: HCF = 36 and LCM = 540",
            ],
            [
                'name' => '[Board S5] Q28. Find the smallest number which when increased by 7 is divisible by 12, 18, and 24.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['65', true],
                    ['72', false],
                    ['79', false],
                    ['29', false],
                ],
                'solution' => "Step 1: Find LCM(12, 18, 24) = 72.\nStep 2: Required number + 7 = 72 ⇒ Required number = 72 – 7 = 65.\nAnswer: 65",
            ],
            [
                'name' => '[Board S5] Q29. Determine whether 72 is a common multiple of 6, 8, and 9, and whether it is their LCM.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['Yes, 72 is a common multiple and is indeed the LCM of 6, 8, and 9', true],
                    ['Yes, it is a common multiple, but the LCM is 36', false],
                    ['No, 72 is not divisible by 8', false],
                    ['No, the LCM is 432', false],
                ],
                'solution' => "Step 1: 6 = 2×3, 8 = 2³, 9 = 3².\nStep 2: LCM(6, 8, 9) = 2³ × 3² = 8 × 9 = 72.\nStep 3: Thus 72 is both a common multiple and the lowest common multiple.\nAnswer: Yes, 72 is a common multiple and is indeed the LCM of 6, 8, and 9",
            ],
            [
                'name' => '[Board S5] Q30. Check if two numbers can have 14 as their HCF and 204 as their LCM. Give a reason.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['No, because the HCF must always be a factor of the LCM, and 14 does not divide 204', true],
                    ['Yes, because 14 < 204', false],
                    ['Yes, 14 and 204 are both even', false],
                    ['No, because 204 is not a multiple of 7 only', false],
                ],
                'solution' => "Step 1: The HCF of two numbers is always a factor of their LCM.\nStep 2: Divide 204 by 14: 204 = 14 × 14 + 8 (remainder 8 ≠ 0).\nStep 3: Since 14 does not divide 204, no such pair of numbers exists.\nAnswer: No, because the HCF must always be a factor of the LCM, and 14 does not divide 204",
            ],
            [
                'name' => '[Board S5] Q31. Find the HCF and LCM of 195 and 65, and verify HCF × LCM = 195 × 65.',
                'description' => $secC,
                'marks' => 3,
                'options' => [
                    ['HCF = 65, LCM = 195; 65 × 195 = 12675 = 195 × 65', true],
                    ['HCF = 13, LCM = 975; product = 12675', false],
                    ['HCF = 5, LCM = 2535; product = 12675', false],
                    ['HCF = 65, LCM = 390; product = 25350', false],
                ],
                'solution' => "Step 1: Notice 195 = 65 × 3, so 65 is a factor of 195.\nStep 2: Hence HCF = 65 and LCM = 195.\nStep 3: Clearly 65 × 195 = 195 × 65 = 12675.\nAnswer: HCF = 65, LCM = 195; 65 × 195 = 12675 = 195 × 65",
            ],

            // Section D: 4 LA (5 marks each = 20 marks)
            [
                'name' => '[Board S5] Q32. A farmer has 140 apples, 210 oranges, and 350 pears. He wants to pack them into identical fruit baskets so each basket has the same number of apples, the same number of oranges, and the same number of pears, using the maximum possible number of baskets. How many baskets can he make, and how many of each fruit will be in one basket?',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['70 baskets; each basket has 2 apples, 3 oranges, and 5 pears', true],
                    ['35 baskets; each basket has 4 apples, 6 oranges, and 10 pears', false],
                    ['70 baskets; each basket has 3 apples, 2 oranges, and 5 pears', false],
                    ['10 baskets; each basket has 14 apples, 21 oranges, and 35 pears', false],
                ],
                'solution' => "Step 1: Maximum number of baskets = HCF(140, 210, 350).\nStep 2: 140 = 70 × 2, 210 = 70 × 3, 350 = 70 × 5 (2, 3, 5 are co-prime).\nStep 3: Thus HCF = 70 baskets.\nStep 4: Each basket gets 2 apples, 3 oranges, and 5 pears.\nAnswer: 70 baskets; each basket has 2 apples, 3 oranges, and 5 pears",
            ],
            [
                'name' => '[Board S5] Q33. A rectangular courtyard is 18 m 72 cm long and 13 m 20 cm wide. It is to be paved with square tiles of the same size. Find the largest possible side of such a tile (in cm) and the minimum number of tiles required.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Tile side = 24 cm; Number of tiles = 4290', true],
                    ['Tile side = 12 cm; Number of tiles = 17160', false],
                    ['Tile side = 24 cm; Number of tiles = 3960', false],
                    ['Tile side = 48 cm; Number of tiles = 1072', false],
                ],
                'solution' => "Step 1: Convert to cm: Length = 1872 cm, Width = 1320 cm.\nStep 2: 1872 = 2⁴ × 3² × 13 and 1320 = 2³ × 3 × 5 × 11.\nStep 3: Largest tile side = HCF(1872, 1320) = 2³ × 3 = 24 cm.\nStep 4: Number of tiles = (1872 ÷ 24) × (1320 ÷ 24) = 78 × 55 = 4290 tiles.\nAnswer: Tile side = 24 cm; Number of tiles = 4290",
            ],
            [
                'name' => '[Board S5] Q34. Find the smallest number of 5 digits that is exactly divisible by 16, 24, 36, and 54.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['10368', true],
                    ['10080', false],
                    ['10800', false],
                    ['10008', false],
                ],
                'solution' => "Step 1: 16 = 2⁴, 24 = 2³×3, 36 = 2²×3², 54 = 2×3³.\nStep 2: LCM = 2⁴ × 3³ = 16 × 27 = 432.\nStep 3: Divide smallest 5-digit number 10000 by 432: 10000 = 432 × 23 + 64.\nStep 4: Next multiple = 432 × 24 = 10368.\nAnswer: 10368",
            ],
            [
                'name' => '[Board S5] Q35. Compare the prime-factorisation method and the common-factor division method for finding HCF and LCM using 96 and 360.',
                'description' => $secD,
                'marks' => 5,
                'options' => [
                    ['Both methods give HCF = 24 and LCM = 1440 (96 = 2⁵×3, 360 = 2³×3²×5; division by 24 leaves co-prime quotients 4 and 15)', true],
                    ['Prime factorisation gives HCF = 12, division gives HCF = 24', false],
                    ['HCF = 24 and LCM = 720', false],
                    ['Division method can only find HCF, not LCM', false],
                ],
                'solution' => "Step 1: Prime factorisation: 96 = 2⁵ × 3 and 360 = 2³ × 3² × 5.\nStep 2: HCF = 2³ × 3 = 24; LCM = 2⁵ × 3² × 5 = 1440.\nStep 3: Division method: divide 96 and 360 by 24 (2×2×2×3) → quotients 4 and 15 (co-prime).\nStep 4: HCF = 24; LCM = 24 × 4 × 15 = 1440. Both methods agree.\nAnswer: Both methods give HCF = 24 and LCM = 1440 (96 = 2⁵×3, 360 = 2³×3²×5; division by 24 leaves co-prime quotients 4 and 15)",
            ],

            // Section E: 3 Case Study-Based (4 marks each = 12 marks)
            [
                'name' => '[Board S5] Q36. Case Study (Karnataka Folklore — Cowherd’s Herd): A cowherd’s cows pass evenly through 3 gates, then 5 gates, then 7 gates. (a) What is the smallest possible number of cows? (b) If he had between 200 and 350 cows instead, how many cows would he have?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 105 cows; (b) 210 or 315 cows', true],
                    ['(a) 15 cows; (b) 210 cows', false],
                    ['(a) 105 cows; (b) 250 cows', false],
                    ['(a) 210 cows; (b) 315 cows', false],
                ],
                'solution' => "Step 1: (a) LCM(3, 5, 7) = 105 cows.\nStep 2: (b) Multiples of 105 are 105, 210, 315, 420, ... Those between 200 and 350 are 210 and 315.\nAnswer: (a) 105 cows; (b) 210 or 315 cows",
            ],
            [
                'name' => '[Board S5] Q37. Case Study (Dog & Rabbit Chase): A rabbit has a 150-foot head start. Each time the rabbit jumps 7 feet, the dog jumps 9 feet. (a) After 30 leaps, how many feet has the dog gained on the rabbit? (b) How many total leaps are needed to catch up?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 60 feet gained; (b) 75 leaps', true],
                    ['(a) 270 feet gained; (b) 50 leaps', false],
                    ['(a) 60 feet gained; (b) 150 leaps', false],
                    ['(a) 90 feet gained; (b) 75 leaps', false],
                ],
                'solution' => "Step 1: (a) Gain per leap = 9 – 7 = 2 feet. In 30 leaps, gain = 30 × 2 = 60 feet.\nStep 2: (b) Total leaps to gain 150 feet = 150 ÷ 2 = 75 leaps.\nAnswer: (a) 60 feet gained; (b) 75 leaps",
            ],
            [
                'name' => '[Board S5] Q38. Case Study (Library Book Bundling): A librarian has 120 Maths books and 168 Science books to tie into equal-sized single-subject bundles with as few bundles as possible. (a) How many books should be in each bundle? (b) How many bundles of each subject are formed?',
                'description' => $secE,
                'marks' => 4,
                'options' => [
                    ['(a) 24 books per bundle; (b) 5 Maths bundles and 7 Science bundles', true],
                    ['(a) 12 books per bundle; (b) 10 Maths and 14 Science bundles', false],
                    ['(a) 24 books per bundle; (b) 6 Maths and 8 Science bundles', false],
                    ['(a) 48 books per bundle; (b) 3 Maths and 4 Science bundles', false],
                ],
                'solution' => "Step 1: (a) 120 = 2³ × 3 × 5 and 168 = 2³ × 3 × 7 ⇒ HCF = 2³ × 3 = 24 books per bundle.\nStep 2: (b) Maths bundles = 120 ÷ 24 = 5; Science bundles = 168 ÷ 24 = 7.\nAnswer: (a) 24 books per bundle; (b) 5 Maths bundles and 7 Science bundles",
            ],
        ];

        $this->seedExam(
            $syllabus,
            $standard,
            $subject,
            $chapter,
            $admin,
            'Finding Common Ground, Board Set-5',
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
