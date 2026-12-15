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

class Class10MathsChapter5ArithmeticProgressionsBoardSet3Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 3 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 5: Arithmetic Progressions.
     */
    public function run(): void
    {
        $admin = User::whereHas('profile', fn ($q) => $q->where('type', 3))->first()
            ?? User::find(2);

        if (! $admin) {
            return;
        }

        $syllabus = Syllabus::firstOrCreate(['name' => 'CBSE/NCERT']);
        $standard = Standard::firstOrCreate(
            ['name' => 'Class 10', 'syllabus_id' => $syllabus->id],
            ['created_by' => $admin->id, 'status' => 1]
        );
        $subject = Subject::firstOrCreate(
            ['name' => 'Mathematics', 'syllabus_id' => $syllabus->id]
        );
        $chapter = Chapter::firstOrCreate(
            [
                'name' => 'Chapter 5: Arithmetic Progressions',
                'subject_id' => $subject->id,
                'standard_id' => $standard->id,
            ],
            ['syllabus_id' => $syllabus->id]
        );

        $secA = 'Section A: Multiple Choice & Assertion–Reason Questions (20 × 1 = 20 Marks)';
        $secB = 'Section B: Very Short Answer (VSA) Questions (5 × 2 = 10 Marks)';
        $secC = 'Section C: Short Answer (SA) Questions (6 × 3 = 18 Marks)';
        $secD = 'Section D: Long Answer (LA) Questions (4 × 5 = 20 Marks)';
        $secE = 'Section E: Case Study-Based Questions (3 × 4 = 12 Marks)';

        $questionsData = [
            // Section A: 18 MCQs + 2 Assertion–Reason (1 Mark each = 20 Marks)
            [
                'name' => '[Board S3] For the AP 1/3, 5/3, 9/3, 13/3, ..., the common difference d is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 5/3 − 1/3 = 4/3.',
                'options' => [
                    ['4/3', true],
                    ['1/3', false],
                    ['5/3', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S3] If the nth term of an AP is aₙ = 9 − 5n, then its common difference is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₁ = 4, a₂ = −1 → d = −1 − 4 = −5 (coefficient of n).',
                'options' => [
                    ['−5', true],
                    ['5', false],
                    ['9', false],
                    ['4', false],
                ],
            ],
            [
                'name' => '[Board S3] Which of the following sequences has common difference equal to 0?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'In −1/2, −1/2, −1/2, −1/2, ..., every consecutive difference is 0.',
                'options' => [
                    ['−1/2, −1/2, −1/2, −1/2, ...', true],
                    ['−1, 0, 1, 2, ...', false],
                    ['2, 4, 6, 8, ...', false],
                    ['−2, 2, −2, 2, ...', false],
                ],
            ],
            [
                'name' => '[Board S3] If the common difference of an AP is 5, what is a₁₈ − a₁₃?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₁₈ − a₁₃ = (18 − 13)d = 5 × 5 = 25.',
                'options' => [
                    ['25', true],
                    ['5', false],
                    ['20', false],
                    ['30', false],
                ],
            ],
            [
                'name' => '[Board S3] Two APs have the same common difference. The difference between their 100th terms is 100. What is the difference between their 1000th terms? (Ex 5.2, Q12)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For APs with the same d, the difference between corresponding nth terms is always constant (a₁ − b₁ = 100).',
                'options' => [
                    ['100', true],
                    ['1000', false],
                    ['900', false],
                    ['10', false],
                ],
            ],
            [
                'name' => '[Board S3] Which term of the AP 121, 117, 113, ... is its first negative term? (Ex 5.4, Q1)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '121 + (n − 1)(−4) < 0 → 125 < 4n → n > 31.25 → n = 32 (32nd term, which is −3).',
                'options' => [
                    ['32nd term', true],
                    ['31st term', false],
                    ['30th term', false],
                    ['33rd term', false],
                ],
            ],
            [
                'name' => '[Board S3] The nth term from the end of an AP with last term l and common difference d is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Counting backward from l with step −d gives l − (n − 1)d.',
                'options' => [
                    ['l − (n − 1)d', true],
                    ['l + (n − 1)d', false],
                    ['a − (n − 1)d', false],
                    ['l − nd', false],
                ],
            ],
            [
                'name' => '[Board S3] If a = 3.5, d = 0, and n = 101, then aₙ is (Ex 5.2, Q1):',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₁₀₁ = 3.5 + 100(0) = 3.5.',
                'options' => [
                    ['3.5', true],
                    ['104.5', false],
                    ['0', false],
                    ['350', false],
                ],
            ],
            [
                'name' => '[Board S3] In an AP, if a = 2 and d = 8, and Sₙ = 90, then n is (Ex 5.3, Q3(vi)):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '90 = (n/2)[4 + 8(n − 1)] = n(4n − 2) → 4n² − 2n − 90 = 0 → 2n² − n − 45 = 0 → (n − 5)(2n + 9) = 0 → n = 5.',
                'options' => [
                    ['5', true],
                    ['6', false],
                    ['4', false],
                    ['9', false],
                ],
            ],
            [
                'name' => '[Board S3] The 4th term of the AP √2, √8, √18, ... is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AP is √2, 2√2, 3√2, ... so the 4th term is 4√2 = √32.',
                'options' => [
                    ['√32', true],
                    ['√28', false],
                    ['√24', false],
                    ['√36', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the sum of the first 20 even natural numbers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2 + 4 + ... + 40 = 2(1 + 2 + ... + 20) = 2 × 20 × 21 / 2 = 420.',
                'options' => [
                    ['420', true],
                    ['400', false],
                    ['440', false],
                    ['210', false],
                ],
            ],
            [
                'name' => '[Board S3] If Sₙ = 3n² + 5n for an AP, then its first term a₁ is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₁ = S₁ = 3(1)² + 5(1) = 8.',
                'options' => [
                    ['8', true],
                    ['5', false],
                    ['3', false],
                    ['6', false],
                ],
            ],
            [
                'name' => '[Board S3] The sum 7 + 10½ + 14 + ... + 84 (Ex 5.3, Q2(i)) equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '84 = 7 + (n − 1)(7/2) → 77 = (7/2)(n − 1) → n − 1 = 22 → n = 23. S₂₃ = (23/2)(7 + 84) = (23 × 91)/2 = 2093/2 = 1046.5.',
                'options' => [
                    ['1046.5', true],
                    ['1040.5', false],
                    ['1056.5', false],
                    ['1026.5', false],
                ],
            ],
            [
                'name' => '[Board S3] In an AP, if l = 28, S = 144, and there are total 9 terms, then a is (Ex 5.3, Q3(x)):',
                'description' => $secA,
                'marks' => 1,
                'solution' => '144 = (9/2)(a + 28) → 32 = a + 28 → a = 4.',
                'options' => [
                    ['4', true],
                    ['6', false],
                    ['2', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S3] For what value of x are 2x, x + 10, and 3x + 2 three consecutive terms of an AP?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '2(x + 10) = 2x + (3x + 2) → 2x + 20 = 5x + 2 → 3x = 18 → x = 6.',
                'options' => [
                    ['6', true],
                    ['4', false],
                    ['8', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S3] The 10th term of the AP √3, √12, √27, ... is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AP is √3, 2√3, 3√3, ... → a₁₀ = 10√3 = √300.',
                'options' => [
                    ['√300', true],
                    ['√270', false],
                    ['√100', false],
                    ['√330', false],
                ],
            ],
            [
                'name' => '[Board S3] If the first term of an AP is 2 and the common difference is 4, then the sum of its first 40 terms is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₄₀ = 20[2(2) + 39(4)] = 20(4 + 156) = 20 × 160 = 3200.',
                'options' => [
                    ['3200', true],
                    ['3000', false],
                    ['3100', false],
                    ['3280', false],
                ],
            ],
            [
                'name' => '[Board S3] What is the sum of all terms of the AP (−5) + (−8) + (−11) + ... + (−230)? (Ex 5.3, Q2(iii))',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−230 = −5 + (n − 1)(−3) → −225 = −3(n − 1) → n − 1 = 75 → n = 76. S₇₆ = 38(−5 − 230) = 38(−235) = −8930.',
                'options' => [
                    ['−8930', true],
                    ['−8900', false],
                    ['−8830', false],
                    ['−9030', false],
                ],
            ],
            [
                'name' => '[Board S3] Assertion (A): The 10th term from the end of an AP 4, 9, 14, ..., 254 is 209. Reason (R): The nth term from the end of an AP is l − (n − 1)d.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R gives 254 − 9(5) = 254 − 45 = 209.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S3] Assertion (A): The sequence of terms aₙ = n² + 1 forms an Arithmetic Progression. Reason (R): For an AP, aₖ₊₁ − aₖ is independent of k.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false since aₖ₊₁ − aₖ = (k+1)² − k² = 2k + 1 (depends on k). R is true.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', false],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', true],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S3] Find the sum of the first 15 terms of the sequence defined by aₙ = 3 + 4n. (Ex 5.3, Q10(i))',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a₁ = 7, d = 4. S₁₅ = (15/2)[14 + 14(4)] = (15/2)(70) = 15 × 35 = 525.',
                'options' => [
                    ['525', true],
                    ['515', false],
                    ['535', false],
                    ['505', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the sum of the first 15 terms of the sequence defined by aₙ = 9 − 5n. (Ex 5.3, Q10(ii))',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a₁ = 4, d = −5. S₁₅ = (15/2)[8 + 14(−5)] = (15/2)(−62) = 15 × (−31) = −465.',
                'options' => [
                    ['−465', true],
                    ['−455', false],
                    ['−475', false],
                    ['465', false],
                ],
            ],
            [
                'name' => '[Board S3] In an AP, given a = 5, d = 3, aₙ = 50, find n and Sₙ. (Ex 5.3, Q3(i))',
                'description' => $secB,
                'marks' => 2,
                'solution' => '50 = 5 + 3(n − 1) → n − 1 = 15 → n = 16. S₁₆ = 8(5 + 50) = 8 × 55 = 440.',
                'options' => [
                    ['n = 16, S₁₆ = 440', true],
                    ['n = 15, S₁₅ = 412.5', false],
                    ['n = 16, S₁₆ = 420', false],
                    ['n = 17, S₁₇ = 467.5', false],
                ],
            ],
            [
                'name' => '[Board S3] In an AP, given a = 7, a₁₃ = 35, find d and S₁₃. (Ex 5.3, Q3(ii))',
                'description' => $secB,
                'marks' => 2,
                'solution' => '35 = 7 + 12d → d = 28/12 = 7/3. S₁₃ = (13/2)(7 + 35) = 13 × 21 = 273.',
                'options' => [
                    ['d = 7/3, S₁₃ = 273', true],
                    ['d = 3/7, S₁₃ = 273', false],
                    ['d = 7/3, S₁₃ = 263', false],
                    ['d = 2, S₁₃ = 260', false],
                ],
            ],
            [
                'name' => '[Board S3] Find the missing terms in the AP: ___, 13, ___, 3. (Ex 5.2, Q3(ii))',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a₂ = 13, a₄ = 3 → 2d = −10 → d = −5. So a₁ = 13 + 5 = 18 and a₃ = 13 − 5 = 8.',
                'options' => [
                    ['18 and 8', true],
                    ['17 and 7', false],
                    ['18 and 7', false],
                    ['19 and 8', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S3] In an AP, given a₁₂ = 37, d = 3, find a and S₁₂. (Ex 5.3, Q3(iii))',
                'description' => $secC,
                'marks' => 3,
                'solution' => '37 = a + 11(3) → a = 4. S₁₂ = 6(4 + 37) = 6 × 41 = 246.',
                'options' => [
                    ['a = 4, S₁₂ = 246', true],
                    ['a = 4, S₁₂ = 240', false],
                    ['a = 3, S₁₂ = 240', false],
                    ['a = 5, S₁₂ = 252', false],
                ],
            ],
            [
                'name' => '[Board S3] In an AP, given a₃ = 15, S₁₀ = 125, find d and a₁₀. (Ex 5.3, Q3(iv))',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a + 2d = 15 and 5(2a + 9d) = 125 → 2a + 9d = 25. Solving: 2(15 − 2d) + 9d = 25 → 5d = −5 → d = −1, a = 17. a₁₀ = 17 + 9(−1) = 8.',
                'options' => [
                    ['d = −1, a₁₀ = 8', true],
                    ['d = 1, a₁₀ = 26', false],
                    ['d = −1, a₁₀ = 9', false],
                    ['d = −2, a₁₀ = 1', false],
                ],
            ],
            [
                'name' => '[Board S3] In an AP, given d = 5, S₉ = 75, find a and a₉. (Ex 5.3, Q3(v))',
                'description' => $secC,
                'marks' => 3,
                'solution' => '(9/2)(2a + 40) = 75 → 9(a + 20) = 75 → a + 20 = 25/3 → a = −35/3. a₉ = −35/3 + 40 = 85/3.',
                'options' => [
                    ['a = −35/3, a₉ = 85/3', true],
                    ['a = −35/3, a₉ = 75/3', false],
                    ['a = 35/3, a₉ = 85/3', false],
                    ['a = −25/3, a₉ = 95/3', false],
                ],
            ],
            [
                'name' => '[Board S3] In an AP, given a = 8, aₙ = 62, Sₙ = 210, find n and d. (Ex 5.3, Q3(vii))',
                'description' => $secC,
                'marks' => 3,
                'solution' => '210 = (n/2)(8 + 62) = 35n → n = 6. 62 = 8 + 5d → 5d = 54 → d = 54/5.',
                'options' => [
                    ['n = 6, d = 54/5', true],
                    ['n = 6, d = 52/5', false],
                    ['n = 7, d = 9', false],
                    ['n = 6, d = 10', false],
                ],
            ],
            [
                'name' => '[Board S3] In an AP, given aₙ = 4, d = 2, Sₙ = −14, find n and a. (Ex 5.3, Q3(viii))',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a = 4 − 2(n − 1) = 6 − 2n. −14 = (n/2)(6 − 2n + 4) = n(5 − n) → n² − 5n − 14 = 0 → (n − 7)(n + 2) = 0 → n = 7, a = 6 − 14 = −8.',
                'options' => [
                    ['n = 7, a = −8', true],
                    ['n = 7, a = −6', false],
                    ['n = 6, a = −6', false],
                    ['n = 8, a = −10', false],
                ],
            ],
            [
                'name' => '[Board S3] The sum of the third and seventh terms of an AP is 6 and their product is 8. Find the sum of the first 16 terms of the AP (for d > 0). (Ex 5.4, Q2)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a + 2d + a + 6d = 6 → a + 4d = 3 (so a₅ = 3). Let a₃ = 3 − 2d, a₇ = 3 + 2d → (3 − 2d)(3 + 2d) = 8 → 9 − 4d² = 8 → d² = 1/4 → d = 1/2 (since d > 0), a = 1. S₁₆ = 8[2 + 15(1/2)] = 8(19/2) = 76.',
                'options' => [
                    ['76', true],
                    ['20', false],
                    ['64', false],
                    ['84', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S3] The houses of a row are numbered consecutively from 1 to 49. Show there is a value of x such that the sum of the numbers of the houses preceding x equals the sum of the numbers of the houses following it. Find x. (Ex 5.4, Q4)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sₓ₋₁ = S₄₉ − Sₓ → x(x − 1)/2 = 49×50/2 − x(x + 1)/2 → x² = 49 × 25 = 1225 → x = 35.',
                'options' => [
                    ['35', true],
                    ['34', false],
                    ['36', false],
                    ['32', false],
                ],
            ],
            [
                'name' => '[Board S3] A spiral is made up of successive semicircles with centres alternately at A and B, of radii 0.5 cm, 1.0 cm, 1.5 cm, 2.0 cm, ... What is the total length of such a spiral made up of 13 consecutive semicircles? (Take π = 22/7) (Ex 5.3, Q18)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Lengths: π(0.5), π(1.0), ..., π(6.5). Total = (22/7) × (13/2)(0.5 + 6.5) = (22/7) × (13/2) × 7 = 11 × 13 = 143 cm.',
                'options' => [
                    ['143 cm', true],
                    ['132 cm', false],
                    ['154 cm', false],
                    ['121 cm', false],
                ],
            ],
            [
                'name' => '[Board S3] A small terrace at a football ground comprises 15 steps, each 50 m long. Each step has a rise of 1/4 m and a tread of 1/2 m. Calculate the total volume of concrete required to build the terrace. (Ex 5.4, Q5)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Volume of 1st step = (1/4)(1/2)(50) = 25/4 m³. Volumes form AP: 25/4, 50/4, 75/4, ... (15 terms). S₁₅ = (15/2)[2(25/4) + 14(25/4)] = (15/2)(16 × 25/4) = (15/2)(100) = 750 m³.',
                'options' => [
                    ['750 m³', true],
                    ['700 m³', false],
                    ['800 m³', false],
                    ['650 m³', false],
                ],
            ],
            [
                'name' => '[Board S3] A ladder has rungs 25 cm apart. The rungs decrease uniformly in length from 45 cm at the bottom to 25 cm at the top. If the top and bottom rungs are 2½ m apart, what is the length of the wood required for the rungs? (Ex 5.4, Q3)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Number of rungs = (250/25) + 1 = 11. Lengths form AP with a = 45, l = 25, n = 11. Total length = (11/2)(45 + 25) = 11 × 35 = 385 cm.',
                'options' => [
                    ['385 cm', true],
                    ['350 cm', false],
                    ['400 cm', false],
                    ['375 cm', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S3] Case Study 1 (Potato Race): A bucket is placed at the starting point, 5 m from the first potato, and other potatoes are 3 m apart in a straight line. There are 10 potatoes. A competitor picks them up one by one and returns each to the bucket (Ex 5.3, Q20). Find: (i) distance run for the 1st potato, (ii) distance run for the 10th potato, and (iii) total distance run.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'Round-trip AP: 10, 16, 22, ... (a = 10, d = 6, n = 10). (i) 2 × 5 = 10 m. (ii) a₁₀ = 10 + 9(6) = 64 m. (iii) S₁₀ = 5(10 + 64) = 370 m.',
                'options' => [
                    ['(i) 10 m, (ii) 64 m, (iii) 370 m', true],
                    ['(i) 5 m, (ii) 32 m, (iii) 185 m', false],
                    ['(i) 10 m, (ii) 64 m, (iii) 360 m', false],
                    ['(i) 10 m, (ii) 58 m, (iii) 340 m', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 2 (Shakila\'s Money Box): Shakila puts ₹100 into her daughter\'s money box when she was 1 year old, and increases the amount by ₹50 every year (Section 5.4 intro). Find: (i) amount put on her 10th birthday, (ii) total amount collected by her 21st birthday.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'AP: 100, 150, 200, ... (a = 100, d = 50). (i) a₁₀ = 100 + 9(50) = ₹550. (ii) S₂₁ = (21/2)[200 + 20(50)] = (21/2)(1200) = 21 × 600 = ₹12,600.',
                'options' => [
                    ['(i) ₹550, (ii) ₹12,600', true],
                    ['(i) ₹550, (ii) ₹12,000', false],
                    ['(i) ₹600, (ii) ₹12,600', false],
                    ['(i) ₹500, (ii) ₹11,550', false],
                ],
            ],
            [
                'name' => '[Board S3] Case Study 3 (Reena\'s Salary): Reena got a job with a starting monthly salary of ₹8000 and an annual increment of ₹500 (Section 5.1). Find: (i) her salary in the 5th year, (ii) her salary in the 15th year, and (iii) her salary in the 25th year.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'AP: 8000, 8500, 9000, ... (a = 8000, d = 500). (i) a₅ = 8000 + 4(500) = ₹10,000. (ii) a₁₅ = 8000 + 14(500) = ₹15,000. (iii) a₂₅ = 8000 + 24(500) = ₹20,000.',
                'options' => [
                    ['(i) ₹10,000, (ii) ₹15,000, (iii) ₹20,000', true],
                    ['(i) ₹10,500, (ii) ₹15,500, (iii) ₹20,500', false],
                    ['(i) ₹10,000, (ii) ₹14,500, (iii) ₹19,500', false],
                    ['(i) ₹9,500, (ii) ₹15,000, (iii) ₹20,000', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Arithmetic Progressions, Board Set-3', $questionsData);
    }

    /**
     * Persist the exam and questions with shuffled MCQ options.
     *
     * @param  array<int, array<string, mixed>>  $questionsData
     */
    private function seedExam(User $admin, Syllabus $syllabus, Standard $standard, Subject $subject, Chapter $chapter, string $examName, array $questionsData): void
    {
        DB::transaction(function () use ($admin, $syllabus, $standard, $subject, $chapter, $examName, $questionsData): void {
            $exam = Exam::updateOrCreate(
                [
                    'name' => $examName,
                    'standard_id' => $standard->id,
                    'subject_id' => $subject->id,
                    'chapter_id' => $chapter->id,
                ],
                [
                    'syllabus_id' => $syllabus->id,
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
