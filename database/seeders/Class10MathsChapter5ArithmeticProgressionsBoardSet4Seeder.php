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

class Class10MathsChapter5ArithmeticProgressionsBoardSet4Seeder extends Seeder
{
    /**
     * Seed CBSE Board-format Set 4 (38 Questions, 80 Marks) under CBSE/NCERT -> Class 10 -> Mathematics -> Chapter 5: Arithmetic Progressions.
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
                'name' => '[Board S4] For the AP 0.6, 1.7, 2.8, 3.9, ..., the common difference is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 1.7 − 0.6 = 1.1.',
                'options' => [
                    ['1.1', true],
                    ['0.9', false],
                    ['1.2', false],
                    ['−1.1', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the 15th term of the AP 5, 9, 13, 17, ...?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₁₅ = 5 + 14(4) = 5 + 56 = 61.',
                'options' => [
                    ['61', true],
                    ['65', false],
                    ['57', false],
                    ['59', false],
                ],
            ],
            [
                'name' => '[Board S4] If the 1st term of an AP is −2 and the common difference is −2, then the first four terms are:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '−2, −4, −6, −8.',
                'options' => [
                    ['−2, −4, −6, −8', true],
                    ['−2, 0, 2, 4', false],
                    ['−2, 4, −8, 16', false],
                    ['−2, −2, −2, −2', false],
                ],
            ],
            [
                'name' => '[Board S4] The 21st term of an AP whose first two terms are −3 and 4 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'd = 4 − (−3) = 7. a₂₁ = −3 + 20(7) = −3 + 140 = 137.',
                'options' => [
                    ['137', true],
                    ['143', false],
                    ['133', false],
                    ['140', false],
                ],
            ],
            [
                'name' => '[Board S4] If a = 4, d = −3, then the 10th term of the AP is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'a₁₀ = 4 + 9(−3) = 4 − 27 = −23.',
                'options' => [
                    ['−23', true],
                    ['−26', false],
                    ['−20', false],
                    ['31', false],
                ],
            ],
            [
                'name' => '[Board S4] Which term of the AP 5, 11, 17, 23, ... is 119?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '119 = 5 + (n − 1)(6) → 114 = 6(n − 1) → n − 1 = 19 → n = 20.',
                'options' => [
                    ['20th term', true],
                    ['19th term', false],
                    ['21st term', false],
                    ['18th term', false],
                ],
            ],
            [
                'name' => '[Board S4] If the 7th term of an AP is 34 and the 13th term is 64, then its common difference is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '6d = 64 − 34 = 30 → d = 5.',
                'options' => [
                    ['5', true],
                    ['6', false],
                    ['4', false],
                    ['3', false],
                ],
            ],
            [
                'name' => '[Board S4] The sum of the first 16 terms of the AP 10, 6, 2, ... is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₁₆ = 8[20 + 15(−4)] = 8(20 − 60) = 8(−40) = −320.',
                'options' => [
                    ['−320', true],
                    ['320', false],
                    ['−352', false],
                    ['−288', false],
                ],
            ],
            [
                'name' => '[Board S4] If Sₙ = n² + 2n, then the 2nd term a₂ of the AP is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₁ = 3, S₂ = 8 → a₂ = S₂ − S₁ = 8 − 3 = 5.',
                'options' => [
                    ['5', true],
                    ['8', false],
                    ['3', false],
                    ['7', false],
                ],
            ],
            [
                'name' => '[Board S4] The arithmetic mean of 14 and 38 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => '(14 + 38)/2 = 52/2 = 26.',
                'options' => [
                    ['26', true],
                    ['24', false],
                    ['28', false],
                    ['22', false],
                ],
            ],
            [
                'name' => '[Board S4] How many two-digit numbers are divisible by 5?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'AP: 10, 15, ..., 95. 95 = 10 + (n − 1)(5) → 85 = 5(n − 1) → n − 1 = 17 → n = 18.',
                'options' => [
                    ['18', true],
                    ['17', false],
                    ['19', false],
                    ['20', false],
                ],
            ],
            [
                'name' => '[Board S4] The 6th term from the end of the AP 17, 14, 11, ..., −40 is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'l = −40, d = −3. 6th term from end = −40 − 5(−3) = −40 + 15 = −25.',
                'options' => [
                    ['−25', true],
                    ['−22', false],
                    ['−28', false],
                    ['25', false],
                ],
            ],
            [
                'name' => '[Board S4] If 18, a, b, −3 are in AP, then a + b equals:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'For 4 terms in AP, sum of middle pair = sum of outer pair: a + b = 18 + (−3) = 15.',
                'options' => [
                    ['15', true],
                    ['11', false],
                    ['19', false],
                    ['21', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the sum of the first 50 positive integers?',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₅₀ = 50 × 51 / 2 = 1275.',
                'options' => [
                    ['1275', true],
                    ['1250', false],
                    ['1300', false],
                    ['1225', false],
                ],
            ],
            [
                'name' => '[Board S4] For an AP, if Sₙ = n(2n + 3), then the common difference d is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'S₁ = 5, S₂ = 14 → a₂ = 9 → d = 9 − 5 = 4.',
                'options' => [
                    ['4', true],
                    ['2', false],
                    ['3', false],
                    ['5', false],
                ],
            ],
            [
                'name' => '[Board S4] Which term of the AP 25, 22, 19, ... is its first negative term?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '25 + (n − 1)(−3) < 0 → 28 < 3n → n > 9.33 → n = 10 (10th term, which is −2).',
                'options' => [
                    ['10th term', true],
                    ['9th term', false],
                    ['11th term', false],
                    ['8th term', false],
                ],
            ],
            [
                'name' => '[Board S4] If aₚ = q and a_q = p (p ≠ q) in an AP, then the common difference d is:',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'aₚ − a_q = (p − q)d = q − p → d = −1.',
                'options' => [
                    ['−1', true],
                    ['1', false],
                    ['0', false],
                    ['p + q', false],
                ],
            ],
            [
                'name' => '[Board S4] What is the sum of the first 10 multiples of 7?',
                'description' => $secA,
                'marks' => 1,
                'solution' => '7(1 + 2 + ... + 10) = 7 × 55 = 385.',
                'options' => [
                    ['385', true],
                    ['350', false],
                    ['392', false],
                    ['375', false],
                ],
            ],
            [
                'name' => '[Board S4] Assertion (A): The common difference of the AP 1/p, (1−p)/p, (1−2p)/p, ... is −1. Reason (R): d = (1−p)/p − 1/p = −p/p = −1.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R directly computes d = −1.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],
            [
                'name' => '[Board S4] Assertion (A): If three numbers a, b, c are in AP, then b = (a + c)/2. Reason (R): In an AP, the common difference between any two consecutive terms is constant.',
                'description' => $secA,
                'marks' => 1,
                'solution' => 'Both A and R are true, and R implies b − a = c − b → 2b = a + c → b = (a + c)/2.',
                'options' => [
                    ['Both A and R are true and R is the correct explanation of A', true],
                    ['Both A and R are true, but R is not the correct explanation of A', false],
                    ['A is true, but R is false', false],
                    ['A is false, but R is true', false],
                ],
                'preserve_order' => true,
            ],

            // Section B: 5 VSA (2 Marks each = 10 Marks)
            [
                'name' => '[Board S4] Check whether 184 is a term of the AP 3, 7, 11, 15, ...',
                'description' => $secB,
                'marks' => 2,
                'solution' => '184 = 3 + (n − 1)(4) → 181 = 4(n − 1) → n − 1 = 45.25 (not a whole number). So 184 is NOT a term.',
                'options' => [
                    ['No, because n = 46.25 is not a natural number', true],
                    ['Yes, it is the 46th term', false],
                    ['Yes, it is the 47th term', false],
                    ['No, because d is negative', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the sum of the first 25 terms of the AP whose nth term is aₙ = 2 − 3n.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'a₁ = −1, a₂₅ = 2 − 75 = −73. S₂₅ = (25/2)(−1 − 73) = (25/2)(−74) = 25 × (−37) = −925.',
                'options' => [
                    ['−925', true],
                    ['−900', false],
                    ['−950', false],
                    ['925', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the middle term of the finite AP 6, 13, 20, ..., 216.',
                'description' => $secB,
                'marks' => 2,
                'solution' => '216 = 6 + (n − 1)(7) → 210 = 7(n − 1) → n = 31. Middle term is the 16th term: a₁₆ = 6 + 15(7) = 111.',
                'options' => [
                    ['111', true],
                    ['104', false],
                    ['118', false],
                    ['108', false],
                ],
            ],
            [
                'name' => '[Board S4] How many three-digit numbers leave a remainder of 1 when divided by 4?',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'Smallest is 101, largest is 997, d = 4. 997 = 101 + (n − 1)(4) → 896 = 4(n − 1) → n − 1 = 224 → n = 225.',
                'options' => [
                    ['225', true],
                    ['224', false],
                    ['226', false],
                    ['220', false],
                ],
            ],
            [
                'name' => '[Board S4] If the sum of the first n terms of an AP is 3n² + 4n, find the common difference d.',
                'description' => $secB,
                'marks' => 2,
                'solution' => 'S₁ = 7, S₂ = 12 + 8 = 20 → a₂ = 20 − 7 = 13 → d = 13 − 7 = 6.',
                'options' => [
                    ['6', true],
                    ['3', false],
                    ['4', false],
                    ['7', false],
                ],
            ],

            // Section C: 6 SA (3 Marks each = 18 Marks)
            [
                'name' => '[Board S4] Find the sum of all two-digit odd positive numbers.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'AP: 11, 13, 15, ..., 99. n = 45. S₄₅ = (45/2)(11 + 99) = 45 × 55 = 2475.',
                'options' => [
                    ['2475', true],
                    ['2450', false],
                    ['2500', false],
                    ['2425', false],
                ],
            ],
            [
                'name' => '[Board S4] The 10th term of an AP is −4 and its 22nd term is −16. Find its 38th term.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '12d = −16 − (−4) = −12 → d = −1. a₃₈ = a₂₂ + 16d = −16 + 16(−1) = −32.',
                'options' => [
                    ['−32', true],
                    ['−30', false],
                    ['−34', false],
                    ['−28', false],
                ],
            ],
            [
                'name' => '[Board S4] Divide 32 into four parts in AP such that the ratio of the product of extremes to the product of means is 7 : 15.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Parts: a − 3d, a − d, a + d, a + 3d. Sum = 4a = 32 → a = 8. (64 − 9d²)/(64 − d²) = 7/15 → 960 − 135d² = 448 − 7d² → 128d² = 512 → d² = 4 → d = ±2. Parts: 2, 6, 10, 14.',
                'options' => [
                    ['2, 6, 10, 14', true],
                    ['4, 6, 10, 12', false],
                    ['1, 5, 11, 15', false],
                    ['3, 7, 9, 13', false],
                ],
            ],
            [
                'name' => '[Board S4] In an AP, the sum of the first n terms is given by Sₙ = 5n²/2 + 3n/2. Find its 20th term.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'S₁ = 4, S₂ = 10 + 3 = 13 → a₂ = 9 → d = 5. a₂₀ = 4 + 19(5) = 99.',
                'options' => [
                    ['99', true],
                    ['94', false],
                    ['104', false],
                    ['96', false],
                ],
            ],
            [
                'name' => '[Board S4] If 7 times the 7th term of an AP equals 11 times its 11th term, find the 18th term of the AP.',
                'description' => $secC,
                'marks' => 3,
                'solution' => '7(a + 6d) = 11(a + 10d) → 4a + 68d = 0 → a + 17d = 0 → a₁₈ = 0.',
                'options' => [
                    ['0', true],
                    ['18', false],
                    ['1', false],
                    ['−1', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the sum of all natural numbers between 100 and 200 which are divisible by 4.',
                'description' => $secC,
                'marks' => 3,
                'solution' => 'Between 100 and 200 (exclusive): 104, 108, ..., 196. n = (196 − 104)/4 + 1 = 24. S₂₄ = 12(104 + 196) = 12 × 300 = 3600.',
                'options' => [
                    ['3600', true],
                    ['3900', false],
                    ['3500', false],
                    ['3700', false],
                ],
            ],

            // Section D: 4 LA (5 Marks each = 20 Marks)
            [
                'name' => '[Board S4] The sum of three numbers in AP is −3 and their product is 8. Find the numbers.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Let the numbers be a − d, a, a + d. Sum = 3a = −3 → a = −1. Product: (−1)(1 − d²) = 8 → d² − 1 = 8 → d² = 9 → d = ±3. Numbers: −4, −1, 2 (or 2, −1, −4).',
                'options' => [
                    ['−4, −1, 2', true],
                    ['−5, −1, 3', false],
                    ['−3, −1, 1', false],
                    ['−6, −1, 4', false],
                ],
            ],
            [
                'name' => '[Board S4] Find the sum of all integers between 1 and 500 which are multiples of 2 or 5 (i.e., divisible by 2 or 5).',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Multiples of 2 (2..498): n = 249, S₂ = (249/2)(500) = 62,250. Multiples of 5 (5..495): n = 99, S₅ = (99/2)(500) = 24,750. Multiples of 10 (10..490): n = 49, S₁₀ = (49/2)(500) = 12,250. By inclusion-exclusion: 62,250 + 24,750 − 12,250 = 74,750.',
                'options' => [
                    ['74,750', true],
                    ['75,250', false],
                    ['74,500', false],
                    ['75,000', false],
                ],
            ],
            [
                'name' => '[Board S4] A man repays a loan of ₹3250 by paying ₹20 in the first month and then increases the payment by ₹15 every month. How long will it take him to clear the loan?',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sₙ = (n/2)[40 + 15(n − 1)] = 3250 → n(15n + 25) = 6500 → 3n² + 5n − 1300 = 0 → (n − 20)(3n + 65) = 0 → n = 20 months.',
                'options' => [
                    ['20 months', true],
                    ['18 months', false],
                    ['22 months', false],
                    ['25 months', false],
                ],
            ],
            [
                'name' => '[Board S4] The ratio of the sums of the first n terms of two APs is (7n + 1) : (4n + 27). Find the ratio of their 9th terms.',
                'description' => $secD,
                'marks' => 5,
                'solution' => 'Sₙ/Sₙ\' = [2a₁ + (n − 1)d₁]/[2a₂ + (n − 1)d₂]. For the 9th terms (a₁ + 8d₁)/(a₂ + 8d₂), set (n − 1)/2 = 8 → n = 17. Ratio = (7×17 + 1)/(4×17 + 27) = 120/95 = 24/19.',
                'options' => [
                    ['24 : 19', true],
                    ['19 : 24', false],
                    ['21 : 17', false],
                    ['23 : 19', false],
                ],
            ],

            // Section E: 3 Case Study-Based (4 Marks each = 12 Marks)
            [
                'name' => '[Board S4] Case Study 1 (Ramkali\'s Savings): Ramkali saved ₹5 in the first week of a year and then increased her weekly savings by ₹1.75 (Ex 5.2, Q20). Find: (i) her saving in the 5th week, (ii) the week n when her weekly saving becomes ₹20.75.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 5, d = 1.75. (i) a₅ = 5 + 4(1.75) = ₹12. (ii) 20.75 = 5 + (n − 1)(1.75) → 15.75 = 1.75(n − 1) → n − 1 = 9 → n = 10th week.',
                'options' => [
                    ['(i) ₹12, (ii) 10th week', true],
                    ['(i) ₹12, (ii) 9th week', false],
                    ['(i) ₹13.75, (ii) 10th week', false],
                    ['(i) ₹11.75, (ii) 11th week', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 2 (Stadium Seating): An auditorium has 20 seats in the 1st row, 24 in the 2nd row, 28 in the 3rd row, and so on, with 30 rows in total. Find: (i) seats in the 30th row, (ii) total seating capacity of the auditorium.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 20, d = 4, n = 30. (i) a₃₀ = 20 + 29(4) = 136 seats. (ii) S₃₀ = 15(20 + 136) = 15 × 156 = 2340 seats.',
                'options' => [
                    ['(i) 136 seats, (ii) 2340 seats', true],
                    ['(i) 140 seats, (ii) 2400 seats', false],
                    ['(i) 136 seats, (ii) 2280 seats', false],
                    ['(i) 132 seats, (ii) 2280 seats', false],
                ],
            ],
            [
                'name' => '[Board S4] Case Study 3 (Road Repair): A highway maintenance crew repaints 120 m of lane markings on Day 1, 135 m on Day 2, 150 m on Day 3, and continues increasing by 15 m each day for 12 days. Find: (i) metres painted on Day 12, (ii) total metres painted in 12 days.',
                'description' => $secE,
                'marks' => 4,
                'solution' => 'a = 120, d = 15, n = 12. (i) a₁₂ = 120 + 11(15) = 285 m. (ii) S₁₂ = 6(120 + 285) = 6 × 405 = 2430 m.',
                'options' => [
                    ['(i) 285 m, (ii) 2430 m', true],
                    ['(i) 300 m, (ii) 2520 m', false],
                    ['(i) 285 m, (ii) 2340 m', false],
                    ['(i) 270 m, (ii) 2340 m', false],
                ],
            ],
        ];

        $this->seedExam($admin, $syllabus, $standard, $subject, $chapter, 'Arithmetic Progressions, Board Set-4', $questionsData);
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
