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

class Class10MathsChapter5ArithmeticProgressionsBoardSet1Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 1 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 5: Arithmetic Progressions.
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
                'name' => '[Board S1] In an Arithmetic Progression (AP), the common difference d can be:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'By definition (Section 5.2), the common difference d of an AP can be positive, negative, or zero.',
                'options' => [
                    ['Positive, negative, or zero', true],
                    ['Only positive', false],
                    ['Only negative', false],
                    ['Positive or zero only', false],
                ],
            ],
            [
                'name' => '[Board S1] For the AP 3/2, 1/2, −1/2, −3/2, ..., the first term a and common difference d (Example 1) are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 3/2 and d = 1/2 − 3/2 = −1.',
                'options' => [
                    ['a = 3/2, d = −1', true],
                    ['a = 3/2, d = 1', false],
                    ['a = 1/2, d = −1', false],
                    ['a = 3/2, d = −1/2', false],
                ],
            ],
            [
                'name' => '[Board S1] Which of the following lists of numbers forms an AP?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For −2, 2, −2, 2, d alternates; for 1², 3², 5², differences are 8, 16; for 2, 4, 8, 16, differences are 2, 4, 8. For −1.2, −3.2, −5.2, −7.2, d = −2 consistently.',
                'options' => [
                    ['−1.2, −3.2, −5.2, −7.2, ...', true],
                    ['−2, 2, −2, 2, ...', false],
                    ['2, 4, 8, 16, ...', false],
                    ['1², 3², 5², 7², ...', false],
                ],
            ],
            [
                'name' => '[Board S1] The general (nth) term of an AP with first term a and common difference d is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'aₙ = a + (n − 1)d.',
                'options' => [
                    ['a + (n − 1)d', true],
                    ['a + nd', false],
                    ['a + (n + 1)d', false],
                    ['2a + (n − 1)d', false],
                ],
            ],
            [
                'name' => '[Board S1] The 10th term of the AP 2, 7, 12, ... (Example 3) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 2, d = 5, n = 10 → a₁₀ = 2 + (10 − 1)(5) = 2 + 45 = 47.',
                'options' => [
                    ['47', true],
                    ['52', false],
                    ['42', false],
                    ['45', false],
                ],
            ],
            [
                'name' => '[Board S1] The 30th term of the AP 10, 7, 4, ... (Ex 5.2, Q2(i)) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = 10, d = −3 → a₃₀ = 10 + 29(−3) = 10 − 87 = −77.',
                'options' => [
                    ['−77', true],
                    ['77', false],
                    ['97', false],
                    ['−87', false],
                ],
            ],
            [
                'name' => '[Board S1] The 11th term of the AP −3, −1/2, 2, ... (Ex 5.2, Q2(ii)) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a = −3, d = −1/2 − (−3) = 5/2 → a₁₁ = −3 + 10(5/2) = −3 + 25 = 22.',
                'options' => [
                    ['22', true],
                    ['28', false],
                    ['−38', false],
                    ['−48.5', false],
                ],
            ],
            [
                'name' => '[Board S1] Which term of the AP 3, 8, 13, 18, ... is 78? (Ex 5.2, Q4)',
                'description' => $secA,
                'marks' => 1,
                'solution' => '78 = 3 + (n − 1)(5) → 75 = 5(n − 1) → n − 1 = 15 → n = 16.',
                'options' => [
                    ['16th term', true],
                    ['15th term', false],
                    ['17th term', false],
                    ['14th term', false],
                ],
            ],
            [
                'name' => '[Board S1] If a = 7, d = 3, and n = 8, then the nth term aₙ is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₈ = 7 + (8 − 1)(3) = 7 + 21 = 28.',
                'options' => [
                    ['28', true],
                    ['24', false],
                    ['31', false],
                    ['25', false],
                ],
            ],
            [
                'name' => '[Board S1] In the AP 2, ___, 26 (Ex 5.2, Q3(i)), the missing middle term is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'If a, b, c are in AP, b = (a + c)/2 = (2 + 26)/2 = 14.',
                'options' => [
                    ['14', true],
                    ['12', false],
                    ['16', false],
                    ['13', false],
                ],
            ],
            [
                'name' => '[Board S1] The common difference of an AP for which a₁₈ − a₁₄ = 32 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(a + 17d) − (a + 13d) = 4d = 32 → d = 8.',
                'options' => [
                    ['8', true],
                    ['−8', false],
                    ['4', false],
                    ['−4', false],
                ],
            ],
            [
                'name' => '[Board S1] How many two-digit numbers are divisible by 3? (Example 7)',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AP is 12, 15, ..., 99. 99 = 12 + (n − 1)(3) → 87 = 3(n − 1) → n − 1 = 29 → n = 30.',
                'options' => [
                    ['30', true],
                    ['29', false],
                    ['31', false],
                    ['33', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of the first n positive integers is given by:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Section 5.4: Sₙ = n(n + 1)/2.',
                'options' => [
                    ['n(n + 1)/2', true],
                    ['n(n − 1)/2', false],
                    ['n²/2', false],
                    ['(n + 1)²/2', false],
                ],
            ],
            [
                'name' => '[Board S1] Using Gauss\'s method, the sum of the first 100 positive integers is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₁₀₀ = 100 × 101 / 2 = 5050.',
                'options' => [
                    ['5050', true],
                    ['5000', false],
                    ['5150', false],
                    ['4950', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of the first 10 terms of the AP 2, 7, 12, ... (Ex 5.3, Q1(i)) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₁₀ = (10/2)[2(2) + 9(5)] = 5(4 + 45) = 5 × 49 = 245.',
                'options' => [
                    ['245', true],
                    ['250', false],
                    ['235', false],
                    ['240', false],
                ],
            ],
            [
                'name' => '[Board S1] If Sₙ denotes the sum of the first n terms of an AP, then the nth term aₙ equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For n ≥ 2, aₙ = Sₙ − Sₙ₋₁ (Remark in Section 5.4).',
                'options' => [
                    ['Sₙ − Sₙ₋₁', true],
                    ['Sₙ + Sₙ₋₁', false],
                    ['Sₙ₋₁ − Sₙ', false],
                    ['Sₙ / n', false],
                ],
            ],
            [
                'name' => '[Board S1] If a = −18.9, d = 2.5, and aₙ = 3.6, then the value of n is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '3.6 = −18.9 + (n − 1)(2.5) → 22.5 = 2.5(n − 1) → n − 1 = 9 → n = 10.',
                'options' => [
                    ['10', true],
                    ['9', false],
                    ['11', false],
                    ['8', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of the first 15 multiples of 8 (Ex 5.3, Q13) is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AP: 8, 16, ..., 120. S₁₅ = (15/2)(8 + 120) = (15/2)(128) = 15 × 64 = 960.',
                'options' => [
                    ['960', true],
                    ['920', false],
                    ['980', false],
                    ['1020', false],
                ],
            ],
            [
                'name' => '[Board S1] Assertion (A): The sequence 5, 11, 17, 23, ... does not contain 301 as a term. Reason (R): Solving 301 = 5 + (n − 1)(6) gives n = 151/3, which is not a positive integer.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R is the exact reason why 301 is not a term (Example 6).',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S1] Assertion (A): The list 2, 4, 8, 16, ... is an Arithmetic Progression. Reason (R): Each term is obtained by adding a fixed number to the preceding term.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'A is false because 4−2 = 2, 8−4 = 4, 16−8 = 8 (not constant). R is true as the definition of an AP.',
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
                'name' => '[Board S1] Which term of the AP 21, 18, 15, ... is −81? (Example 4)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = 21, d = −3. Let aₙ = −81 → 21 + (n − 1)(−3) = −81 → −3(n − 1) = −102 → n − 1 = 34 → n = 35. So −81 is the 35th term.',
                'options' => [
                    ['35th term', true],
                    ['34th term', false],
                    ['36th term', false],
                    ['33rd term', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the number of terms in the finite AP 7, 13, 19, ..., 205. (Ex 5.2, Q5(i))',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = 7, d = 6, aₙ = 205 → 205 = 7 + (n − 1)(6) → 198 = 6(n − 1) → n − 1 = 33 → n = 34.',
                'options' => [
                    ['34', true],
                    ['33', false],
                    ['35', false],
                    ['32', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the sum of the first 22 terms of the AP 8, 3, −2, ... (Example 11)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a = 8, d = −5, n = 22. S₂₂ = (22/2)[2(8) + 21(−5)] = 11(16 − 105) = 11(−89) = −979.',
                'options' => [
                    ['−979', true],
                    ['−990', false],
                    ['−968', false],
                    ['979', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the sum of the odd numbers between 0 and 50. (Ex 5.3, Q14)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'AP: 1, 3, 5, ..., 49. n = 25. S₂₅ = (25/2)(1 + 49) = 25 × 25 = 625.',
                'options' => [
                    ['625', true],
                    ['600', false],
                    ['650', false],
                    ['575', false],
                ],
            ],
            [
                'name' => '[Board S1] The 17th term of an AP exceeds its 10th term by 7. Find the common difference d. (Ex 5.2, Q10)',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a₁₇ − a₁₀ = 7 → (a + 16d) − (a + 9d) = 7 → 7d = 7 → d = 1.',
                'options' => [
                    ['1', true],
                    ['7', false],
                    ['−1', false],
                    ['2', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S1] Determine the AP whose 3rd term is 5 and the 7th term is 9. (Example 5)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a + 2d = 5 and a + 6d = 9. Subtracting: 4d = 4 → d = 1. Substituting back: a = 3. The AP is 3, 4, 5, 6, ...',
                'options' => [
                    ['3, 4, 5, 6, ...', true],
                    ['2, 3, 4, 5, ...', false],
                    ['3, 5, 7, 9, ...', false],
                    ['1, 3, 5, 7, ...', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the 11th term from the last term (towards the first term) of the AP 10, 7, 4, ..., −62. (Example 8)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Reversing the AP: first term l = −62, common difference = 3. 11th term from end = −62 + 10(3) = −62 + 30 = −32.',
                'options' => [
                    ['−32', true],
                    ['−29', false],
                    ['−35', false],
                    ['32', false],
                ],
            ],
            [
                'name' => '[Board S1] How many terms of the AP 24, 21, 18, ... must be taken so that their sum is 78? (Example 13)',
                'description' => $secC,
                'marks' => 3,
                'solution' => '78 = (n/2)[48 − 3(n − 1)] → 156 = n(51 − 3n) → 3n² − 51n + 156 = 0 → n² − 17n + 52 = 0 → (n − 4)(n − 13) = 0 → n = 4 or 13.',
                'options' => [
                    ['4 or 13', true],
                    ['4 only', false],
                    ['13 only', false],
                    ['5 or 12', false],
                ],
            ],
            [
                'name' => '[Board S1] If the sum of the first 14 terms of an AP is 1050 and its first term is 10, find the 20th term. (Example 12)',
                'description' => $secC,
                'marks' => 3,
                'solution' => '1050 = 7[20 + 13d] → 150 = 20 + 13d → 13d = 130 → d = 10. Therefore a₂₀ = 10 + 19(10) = 200.',
                'options' => [
                    ['200', true],
                    ['190', false],
                    ['210', false],
                    ['180', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the 31st term of an AP whose 11th term is 38 and the 16th term is 73. (Ex 5.2, Q7)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'a + 10d = 38 and a + 15d = 73 → 5d = 35 → d = 7, a = 38 − 70 = −32. Thus a₃₁ = −32 + 30(7) = 178.',
                'options' => [
                    ['178', true],
                    ['171', false],
                    ['185', false],
                    ['168', false],
                ],
            ],
            [
                'name' => '[Board S1] Find the sum of the first 40 positive integers divisible by 6. (Ex 5.3, Q12)',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AP: 6, 12, ..., 240. S₄₀ = (40/2)(6 + 240) = 20 × 246 = 4920.',
                'options' => [
                    ['4920', true],
                    ['4800', false],
                    ['4980', false],
                    ['4860', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S1] Find the sum of the first 24 terms of the list of numbers whose nth term is given by aₙ = 3 + 2n. (Example 15)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'a₁ = 5, a₂ = 7, a₃ = 9 → AP with a = 5, d = 2. S₂₄ = (24/2)[2(5) + 23(2)] = 12(10 + 46) = 12 × 56 = 672.',
                'options' => [
                    ['672', true],
                    ['648', false],
                    ['696', false],
                    ['624', false],
                ],
            ],
            [
                'name' => '[Board S1] The sum of the 4th and 8th terms of an AP is 24 and the sum of the 6th and 10th terms is 44. Find the first three terms of the AP. (Ex 5.2, Q18)',
                'description' => $secD,
                'marks' => 5,
                'solution' => '(a + 3d) + (a + 7d) = 2a + 10d = 24 → a + 5d = 12. (a + 5d) + (a + 9d) = 2a + 14d = 44 → a + 7d = 22. Subtracting: 2d = 10 → d = 5, a = −13. First three terms: −13, −8, −3.',
                'options' => [
                    ['−13, −8, −3', true],
                    ['−13, −9, −5', false],
                    ['−12, −7, −2', false],
                    ['−10, −5, 0', false],
                ],
            ],
            [
                'name' => '[Board S1] If the sum of the first n terms of an AP is 4n − n², find S₁, a₂, a₁₀, and the nth term aₙ. (Ex 5.3, Q11)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'S₁ = a₁ = 4 − 1 = 3. S₂ = 8 − 4 = 4 → a₂ = S₂ − S₁ = 1. d = 1 − 3 = −2. aₙ = 3 + (n − 1)(−2) = 5 − 2n. a₁₀ = 5 − 20 = −15.',
                'options' => [
                    ['S₁ = 3, a₂ = 1, a₁₀ = −15, aₙ = 5 − 2n', true],
                    ['S₁ = 3, a₂ = 4, a₁₀ = −15, aₙ = 5 − 2n', false],
                    ['S₁ = 3, a₂ = 1, a₁₀ = −17, aₙ = 3 − 2n', false],
                    ['S₁ = 4, a₂ = 1, a₁₀ = −15, aₙ = 5 − 2n', false],
                ],
            ],
            [
                'name' => '[Board S1] 200 logs are stacked such that 20 logs are in the bottom row, 19 in the next row, 18 in the next row, and so on. Find (i) the number of rows and (ii) the number of logs in the top row. (Ex 5.3, Q19)',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'AP: 20, 19, 18, ... with Sₙ = 200. 200 = (n/2)[40 − (n − 1)] → n² − 41n + 400 = 0 → (n − 16)(n − 25) = 0. For n = 25, a₂₅ = −4 (impossible). So n = 16 rows and a₁₆ = 20 − 15 = 5 logs in the top row.',
                'options' => [
                    ['16 rows and 5 logs in the top row', true],
                    ['25 rows and 5 logs in the top row', false],
                    ['15 rows and 6 logs in the top row', false],
                    ['16 rows and 4 logs in the top row', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S1] Case Study 1 (TV Production): A manufacturer produces 600 TV sets in the 3rd year and 700 sets in the 7th year, assuming uniform annual increase (Example 16). Find: (i) production in the 1st year, (ii) production in the 10th year, and (iii) total production in the first 7 years.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a + 2d = 600 and a + 6d = 700 → 4d = 100 → d = 25. (i) a = 550. (ii) a₁₀ = 550 + 9(25) = 775. (iii) S₇ = (7/2)[2(550) + 6(25)] = (7/2)(1250) = 4375.',
                'options' => [
                    ['(i) 550, (ii) 775, (iii) 4375', true],
                    ['(i) 525, (ii) 775, (iii) 4375', false],
                    ['(i) 550, (ii) 750, (iii) 4200', false],
                    ['(i) 550, (ii) 800, (iii) 4500', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 2 (Rose Garden): In a flower bed, there are 23 rose plants in the first row, 21 in the second, 19 in the third, and so on, with 5 rose plants in the last row (Example 10). Find: (i) the common difference, (ii) the number of rows in the flower bed, and (iii) the total number of rose plants.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) d = 21 − 23 = −2. (ii) 5 = 23 + (n − 1)(−2) → −18 = −2(n − 1) → n = 10 rows. (iii) S₁₀ = (10/2)(23 + 5) = 5 × 28 = 140 plants.',
                'options' => [
                    ['(i) −2, (ii) 10 rows, (iii) 140 plants', true],
                    ['(i) −2, (ii) 9 rows, (iii) 126 plants', false],
                    ['(i) 2, (ii) 10 rows, (iii) 140 plants', false],
                    ['(i) −2, (ii) 11 rows, (iii) 154 plants', false],
                ],
            ],
            [
                'name' => '[Board S1] Case Study 3 (Cash Prizes): A sum of ₹700 is to be used to give seven cash prizes to students, with each prize ₹20 less than its preceding prize (Ex 5.3, Q16). Find: (i) the common difference, (ii) the highest prize, and (iii) the lowest prize.',
                'description' => $secE,
                'marks' => 4,
                'solution' => '(i) d = −20. (ii) S₇ = (7/2)[2a + 6(−20)] = 700 → 2a − 120 = 200 → 2a = 320 → a = ₹160. (iii) a₇ = 160 + 6(−20) = ₹40.',
                'options' => [
                    ['(i) −20, (ii) ₹160, (iii) ₹40', true],
                    ['(i) −20, (ii) ₹150, (iii) ₹30', false],
                    ['(i) −20, (ii) ₹140, (iii) ₹20', false],
                    ['(i) 20, (ii) ₹160, (iii) ₹40', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Arithmetic Progressions, Board Set-1', $questionsData);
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
